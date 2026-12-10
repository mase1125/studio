<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PhotoModel;
use App\Models\ProductSpecModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\StudentModel;
use App\Models\SchoolModel;
use App\Models\PackageModel;

class Product extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        
        // ===== 對 AJAX 請求關閉 CSRF =====
        $request = \Config\Services::request();
        if ($request->isAJAX()) {
            $this->security = null;
        }
    }
    
    // ============================================
    // 相片詳情頁
    // ============================================
    
    public function detail($id)
	{
		// 檢查登入
		if (!session()->get('is_logged_in')) {
			return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
		}

		$photoModel = new PhotoModel();
		$specModel = new ProductSpecModel();

		// 獲取相片
		$photo = $photoModel->find($id);
		
		if (!$photo) {
			return redirect()->to('/product')->with('error', t('msg.photo_missing', '相片不存在'));
		}

		// ✅ 權限檢查
		$class = session()->get('class_name');
		$studentId = session()->get('student_id');
		$isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);
		
		if (!$photoModel->checkPermission($id, $class, $studentId, $isTeacher, session()->get('school_id'))) {
			return redirect()->to('/product')->with('error', t('msg.no_permission', '您沒有權限查看此相片'));
		}

		// ===== 獲取此相片可用的規格 =====
		$db = \Config\Database::connect();
		$photoSpecsResult = $db->table('photo_specs')
							   ->where('photo_id', $id)
							   ->where('is_active', 1)
							   ->get()
							   ->getResultArray();
		
		$photoSpecs = array_column($photoSpecsResult, 'spec_id');
		$schoolId = session()->get('school_id');
		
		// ✅ 使用學校專屬規格
		if (empty($photoSpecs)) {
			$specs = [];
		} else {
			$specs = $specModel->whereIn('id', $photoSpecs)
							   ->where('is_active', 1)
							   ->groupStart()
								   ->where('school_id', $schoolId)
								   ->orWhere('school_id', null)
							   ->groupEnd()
							   ->orderBy('sort_order', 'ASC')
							   ->findAll();
		}

		$packages = packages_for_school($schoolId);
		$packageProgress = package_progress_for_cart(null, $packages, true);
		$packageNameById = [];
		foreach ($packages as $package) {
			$packageNameById[(int) $package['id']] = package_display_name($package);
		}

		$selectedPhotoIds = [];
		foreach ((session()->get('cart') ?? []) as $cartItem) {
			if (!empty($cartItem['photo_id'])) {
				$selectedPhotoIds[] = (int) $cartItem['photo_id'];
			}
		}

		// 獲取訂購次數
		$orderItemModel = new OrderItemModel();
		$orderCount = $orderItemModel->where('photo_id', $id)->countAllResults();

		helper('photo');
		usort($specs, static function ($a, $b) {
			$size = strnatcasecmp((string)($a['size'] ?? ''), (string)($b['size'] ?? ''));
			if ($size !== 0) {
				return $size;
			}
			$rank = spec_finish_rank($a['type'] ?? '') <=> spec_finish_rank($b['type'] ?? '');
			if ($rank !== 0) {
				return $rank;
			}
			return ((int)($a['sort_order'] ?? 0)) <=> ((int)($b['sort_order'] ?? 0));
		});

		$specQuota = function_exists('package_spec_quota_statuses')
			? package_spec_quota_statuses((int) $photo['id'], array_column($specs, 'id'))
			: [];

		$backParams = array_filter([
			'page' => $this->request->getGet('page'),
			'per_page' => $this->request->getGet('per_page'),
			'type' => $this->request->getGet('type'),
		], static function ($value) {
			return $value !== null && $value !== '';
		});

		$data = [
			'page_title' => photo_display_name($photo),
			'photo' => $photo,
			'specs' => $specs,
			'spec_quota' => $specQuota,
			'list_back_url' => base_url('product') . ($backParams ? '?' . http_build_query($backParams) : ''),
			'photo_specs' => $photoSpecs,
			'order_count' => $orderCount,
			'package_progress' => $packageProgress,
			'photo_package' => null,
			'photo_package_assignment' => null,
			'photo_package_allowed' => true,
			'package_names' => $packageNameById,
			'selected_photo_ids' => $selectedPhotoIds,
			'available_packages' => $packages,
			'photo_package_ids' => [],
			'cart_count' => $this->getCartCount(),
			'is_teacher' => $isTeacher,
			'is_package_photo' => false
		];

		return view('product/detail', $data);
	}

    // ============================================
    // 套餐輔助方法
    // ============================================

    /**
     * The photo's own package (at most one).
     */
    protected function getPackageIdsForPhoto($photoId, array $packages = []): array
    {
        $package = package_for_photo($photoId, session()->get('school_id'));

        return $package ? [(int) $package['id']] : [];
    }

    /**
     * Check whether a package photo can be added. Exceeding the package limit
     * is allowed: the extra photos are simply charged at the single price.
     */
    protected function canAddToPackage($photoId, array $package)
	{
		$studentId = session()->get('student_id');
		if (!$studentId) {
			return ['allowed' => false, 'message' => t('msg.login', '請先登入')];
		}

		$cart     = session()->get('cart') ?? [];
		$progress = package_progress_for_cart($cart, packages_for_school());
		$group    = $progress[(int) $package['id']] ?? [
            'selected'  => 0,
            'limit'     => max(1, (int) $package['photo_limit']),
            'remaining' => max(1, (int) $package['photo_limit']),
        ];

		$selected = (int) $group['selected'] + 1;
		$limit    = (int) $group['limit'];
        $remaining = max(0, $limit - $selected);

        if ($selected < $limit) {
            $message = t('cart.counter', '您已選 {selected}/{limit} 張相片，請再選 {remaining} 張以完成套餐。', [
                '{selected}'  => (string) $selected,
                '{limit}'     => (string) $limit,
                '{remaining}' => (string) $remaining,
            ]);
        } else {
            $message = t('cart.counter_complete', '您已選 {limit}/{limit} 張相片，套餐優惠已生效。', [
                '{limit}' => (string) $limit,
            ]);

            if ($remaining === 0 && $selected > $limit) {
                $message .= ' · ' . t('cart.over_limit', '超出套餐張數，超出部分按單張計價');
            }
        }

        return [
            'allowed'   => true,
            'message'   => $message,
            'selected'  => $selected,
            'limit'     => $limit,
            'remaining' => max(0, $limit - $selected),
        ];
    }

    // ============================================
    // 首頁
    // ============================================

    public function index()
	{
		if (!session()->get('is_logged_in')) {
			return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
		}

		$studentId = session()->get('student_id');
		$schoolId = session()->get('school_id');
		$class = session()->get('class_name');
		$isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);

		// ============================================================
		// 檢查訂購時間
		// ============================================================
		$schoolModel = new SchoolModel();
		$orderCheck = $schoolModel->checkOrderAvailability($schoolId, $isTeacher);

		$canOrder = $orderCheck['can_order'];
		$orderMessage = $orderCheck['message'];
		$daysLeft = $orderCheck['days_left'];
		$closeDate = $orderCheck['close_date'];
		$school = $orderCheck['school'] ?? null;

		// ============================================================
		// ✅ 分頁參數
		// ============================================================
		$page = (int)($this->request->getGet('page') ?? 1);
		$perPage = (int)($this->request->getGet('per_page') ?? 10);
		$perPage = min(max($perPage, 10), 40);  // 限制 20-40 之間
		$typeFilter = $this->request->getGet('type') ?? '';
		$categoryId = (int) ($this->request->getGet('category') ?? 0);

		// ============================================================
		// ✅ 使用分頁查詢
		// ============================================================
		$photoModel = new PhotoModel();
		$result = $photoModel->getAvailablePhotosPaginated(
			$schoolId, 
			$class, 
			$studentId, 
			$isTeacher, 
			$page, 
			$perPage,
			$typeFilter ?: null,
			$categoryId
		);

		$allPhotos = $result['photos'];

		// ============================================================
		// 套餐為相片屬性：讀取所有套餐進度（購物車可同時有多個）
		// ============================================================
		$packages = packages_for_school($schoolId);
		$packageModel = new PackageModel();
		$packagePhotoMap = $packageModel->getPhotoPackageMap($schoolId);
		$blockedPhotoIds = $packageModel->getBlockedPhotoIds($schoolId);
		$selectedPackage = selected_package_record($packages);
		$packageRules = $selectedPackage ? package_rules_for_package((int) $selectedPackage['id']) : [];
		$packageTypeIds = package_photo_type_ids($packageRules);
		$packagePhotoIds = array_map('intval', array_keys($packagePhotoMap));
		$packageProgress = package_progress_for_cart(null, $packages, true);
		$photoTypes = [];
		if (\Config\Database::connect()->tableExists('photo_types')) {
			$photoTypes = \Config\Database::connect()->table('photo_types')
				->where('is_active', 1)
				->orderBy('sort_order', 'ASC')
				->orderBy('id', 'ASC')
				->get()
				->getResultArray();
		}

		// 套餐相片仍沿用原有權限查詢，再依新對應表過濾
		$packagePhotos = $photoModel->getPackagePhotos($schoolId, $class, $isTeacher);
		if (!empty($packagePhotoIds)) {
			$packagePhotos = array_values(array_filter($packagePhotos, static function ($photo) use ($packagePhotoIds) {
				return in_array((int) ($photo['id'] ?? 0), $packagePhotoIds, true);
			}));
		} else {
			$packagePhotos = [];
		}
		
		// 為套餐相片補上 default_spec_id
		if (!empty($packagePhotos)) {
			$db = \Config\Database::connect();
			$packageIds = array_column($packagePhotos, 'id');
			$placeholders = implode(',', array_fill(0, count($packageIds), '?'));
			
			$specs = $db->query("
				SELECT ps.photo_id, MIN(ps.spec_id) as default_spec_id
				FROM photo_specs ps
				INNER JOIN product_specs p ON p.id = ps.spec_id
				WHERE ps.photo_id IN ({$placeholders})
				AND ps.is_active = 1
				AND p.is_active = 1
				GROUP BY ps.photo_id
			", $packageIds)->getResultArray();
			
			$specMap = [];
			foreach ($specs as $s) {
				$specMap[$s['photo_id']] = $s['default_spec_id'];
			}
			
			foreach ($packagePhotos as &$pkgPhoto) {
				$pkgPhoto['default_spec_id'] = $specMap[$pkgPhoto['id']] ?? null;
			}
			unset($pkgPhoto);
		}

		$selectedPhotoIds = [];
		foreach ($packageProgress as $group) {
			foreach ($group['items'] ?? [] as $item) {
				$selectedPhotoIds[] = (int) ($item['photo_id'] ?? 0);
			}
		}

		// ============================================================
		// ✅ 傳到 View
		// ============================================================
		$data = [
			'page_title' => t('nav.order_photos', '訂購相片'),
			'photos' => $allPhotos,
			'package_photos' => $packagePhotos,
			'cart_count' => $this->getCartCount(),
			'package_progress' => $packageProgress,
			'available_packages' => $packages,
			'package_photo_map' => $packagePhotoMap,
			'blocked_photo_ids' => $blockedPhotoIds,
			'selected_photo_ids' => $selectedPhotoIds,
			'photo_types' => $photoTypes,
			'selected_category' => $categoryId,
			'package_type_ids' => $packageTypeIds,
			'selected_package_id' => (int) ($selectedPackage['id'] ?? 0),
			'close_date' => $closeDate,
			'can_order' => $canOrder,
			'order_message' => $orderMessage,
			'days_left' => $daysLeft,
			'school' => $school,
			'selected_type' => $typeFilter,
			
			// ✅ 分頁資料
			'pagination' => [
				'total' => $result['total'],
				'totalPages' => $result['totalPages'],
				'currentPage' => $result['currentPage'],
				'perPage' => $result['perPage'],
			],
			'buildPageUrl' => function($page) use ($typeFilter, $categoryId) {
				$params = $this->request->getGet();
				$params['page'] = $page;
				if (!empty($typeFilter)) {
					$params['type'] = $typeFilter;
				}
				if ($categoryId > 0) {
					$params['category'] = $categoryId;
				}
				return current_url() . '?' . http_build_query($params);
			},
		];

		return view('product/index', $data);
	}

    // ============================================
    // 加入購物車（含套餐邏輯）
    // ============================================

    public function addToCart()
	{
		if (!session()->get('is_logged_in')) {
			return $this->jsonError(t('msg.login', '請先登入'));
		}

		// ✅ 檢查訂購時間
		$schoolModel = new SchoolModel();
		$schoolId = session()->get('school_id');
		$isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);
		$orderCheck = $schoolModel->checkOrderAvailability($schoolId, $isTeacher);

		if (!$orderCheck['can_order']) {
			return $this->jsonError($orderCheck['message']);
		}

		$photoId  = (int) $this->request->getPost('photo_id');
		$specId   = (int) $this->request->getPost('spec_id');
		$quantity = (int) ($this->request->getPost('quantity') ?? 1);
		$packages = packages_for_school($schoolId);

		if (!$photoId || !$specId) {
			return $this->jsonError(t('msg.pick_both', '請選擇相片和規格'));
		}

		if ($quantity < 1) {
			return $this->jsonError(t('msg.qty_invalid', '數量必須為正整數'));
		}
		if ($quantity > 10) {
			return $this->jsonError(t('msg.qty_over_limit', '單次選購不可超過 10 張，系統已自動攔截多餘操作。'));
		}

		$photoModel = new PhotoModel();
		$photo = $photoModel->find($photoId);

		if (!$photo) {
			return $this->jsonError(t('msg.photo_missing', '相片不存在'));
		}

		$class = session()->get('class_name');
		$studentId = session()->get('student_id');

		if (!$photoModel->checkPermission($photoId, $class, $studentId, $isTeacher, $schoolId)) {
			return $this->jsonError(t('msg.no_buy', '您沒有權限選購此相片'));
		}

		$spec = $this->specForPhoto($photoId, $specId, $schoolId);
		if (!$spec) {
			return $this->jsonError(t('msg.spec_mismatch', '此規格不屬於這張相片'));
		}

		$package = null;
		$specPackageId = (int) ($spec['package_id'] ?? 0);
		foreach ($packages as $candidate) {
			if ((int) ($candidate['id'] ?? 0) === $specPackageId) {
				$package = $candidate;
				break;
			}
		}
		$isPackage = $package !== null;
		if ($isPackage) {
			$quantity = 1;
		}

		$cart = $this->currentCart();
		$message = t('msg.added_cart', '已加入購物車');
		$singleKey = null;
		$packageKey = null;
		foreach ($cart as $key => $item) {
			if (!empty($item['is_package_fee'])) {
				continue;
			}
			if ((int) ($item['photo_id'] ?? 0) !== $photoId || (int) ($item['spec_id'] ?? 0) !== $specId) {
				continue;
			}
			if (!empty($item['is_package'])) {
				$packageKey = $key;
			} else {
				$singleKey = $key;
			}
		}

		$beforeCells = 0;
		foreach ($cart as $item) {
			if ((int) ($item['photo_id'] ?? 0) === $photoId && (int) ($item['spec_id'] ?? 0) === $specId && !empty($item['is_package'])) {
				$beforeCells++;
			}
		}

		if ($singleKey !== null) {
			$current = (int) ($cart[$singleKey]['quantity'] ?? 0);
			if ($current >= 10 && $packageKey === null) {
				return $this->jsonError(t('msg.qty_max', '此項目已達數量上限'));
			}
			$cart[$singleKey]['quantity'] = min(10, $current + $quantity);
		} elseif ($packageKey !== null) {
			$cart[$packageKey]['quantity'] = (int) ($cart[$packageKey]['quantity'] ?? 1) + $quantity;
		} else {
		$listPrice = (float) $spec['price'];
		$newItem = [
			'photo_id' => $photoId,
			'photo_no' => $photo['photo_no'],
			'photo_title' => photo_display_name($photo),
			'photo_filename' => $photo['filename'],
			'spec_id' => $specId,
			'spec_name' => $spec['name'],
			'size' => $spec['size'],
			'list_price' => $listPrice,
			// 實際單價／小計由 recalculate_cart_pricing 依套餐是否達標決定
			'unit_price' => $listPrice,
			'quantity' => $quantity,
			'subtotal' => $listPrice * $quantity,
			'is_package' => $isPackage,
			'is_covered' => false,
			'added_at' => date('Y-m-d H:i:s'),
		];

		if ($isPackage) {
			$newItem['package_id']   = (int) $package['id'];
			$newItem['package_name'] = package_display_name($package);
		}

		$cart[] = $newItem;
		}
		$cart = recalculate_cart_pricing($cart, $packages);
		session()->set('cart', $cart);

		$afterCells = 0;
		foreach ($cart as $item) {
			if ((int) ($item['photo_id'] ?? 0) === $photoId && (int) ($item['spec_id'] ?? 0) === $specId && !empty($item['is_package'])) {
				$afterCells++;
			}
		}
		if ($afterCells > $beforeCells) {
			$message = '已計入這個規格的套餐名額。同一張相片仍可再選其他規格。';
		} elseif ($beforeCells > 0 || $singleKey !== null) {
			$message = '這個規格的套餐名額已滿，這次按單張計價。同一張相片仍可再選其他規格。';
		}

		return $this->jsonSuccess([
			'cart_count' => cart_item_count(),
			'package_progress' => package_progress_for_cart($cart, $packages, false),
		], $message);
	}

    public function setPackage()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login');
        }

        $schoolId = session()->get('school_id');
        $packageId = (int) $this->request->getPost('package_id');
        $packages = packages_for_school($schoolId);
        foreach ($packages as $package) {
            if ((int) $package['id'] === $packageId) {
                session()->set('selected_package_id', $packageId);
                break;
            }
        }

        $cart = recalculate_cart_pricing(session()->get('cart') ?? [], $packages);
        session()->set('cart', $cart);

        return redirect()->to('product');
    }

    // ============================================
    // 購物車
    // ============================================

    public function cart()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }

        $packages = packages_for_school(session()->get('school_id'));
        $cart = $this->currentCart();
        $packageProgress = package_progress_for_cart($cart, $packages, false);
        $incompletePackages = incomplete_package_progress($cart, $packages);

        $packageItems   = [];
        $packageFees    = [];
        $extraItems     = [];
        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                $packageFees[$key] = $item;
            } elseif (!empty($item['is_package'])) {
                $packageItems[$key] = $item;
            } else {
                $extraItems[$key] = $item;
            }
        }

        $total = array_sum(array_column($cart, 'subtotal'));

        $data = [
            'page_title' => t('nav.cart', '購物車'),
            'cart' => $cart,
            'package_items' => $packageItems,
            'package_fees' => $packageFees,
            'extra_items' => $extraItems,
            'package_progress' => $packageProgress,
            'available_packages' => $packages,
            'incomplete_packages' => $incompletePackages,
            'checkout_blocked' => $incompletePackages !== [],
            'checkout_block_message' => checkout_block_message($incompletePackages),
            'total' => $total,
            'cart_count' => cart_item_count()
        ];

        return view('product/cart', $data);
    }
    
    /**
     * 更新購物車數量
     */
    public function updateCart()
    {
        if (!session()->get('is_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.login', '請先登入')
            ]);
        }

        $key = $this->request->getPost('key');
        $quantity = (int)$this->request->getPost('quantity');

        if ($key === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.missing_param', '缺少必要參數')
            ]);
        }

        $packages = packages_for_school(session()->get('school_id'));
        $cart = $this->currentCart();

        if (!isset($cart[$key])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.item_missing', '項目不存在')
            ]);
        }

        if (!empty($cart[$key]['is_package']) || !empty($cart[$key]['is_package_fee'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('cart.fixed_qty', '套餐內每張固定 1 份，不可重複')
            ]);
        }

        if ($quantity < 1) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.qty_invalid', '數量必須為正整數')
            ]);
        }
        if ($quantity > 10) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.qty_over_limit', '單次選購不可超過 10 張，系統已自動攔截多餘操作。')
            ]);
        }

        $cart[$key]['quantity'] = $quantity;
        $cart = recalculate_cart_pricing($cart, $packages);
        session()->set('cart', $cart);

        $total = array_sum(array_column($cart, 'subtotal'));

        return $this->response->setJSON([
            'success' => true,
            'item_subtotal' => $cart[$key]['subtotal'] ?? 0,
            'total' => $total,
            'cart_count' => cart_item_count()
        ]);
    }

    /**
     * 從購物車移除項目
     */
    public function removeFromCart()
    {
        if (!session()->get('is_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.login', '請先登入')
            ]);
        }

        $key = $this->request->getPost('key');

        if ($key === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.missing_param', '缺少必要參數')
            ]);
        }

        $packages = packages_for_school(session()->get('school_id'));
        $cart = $this->currentCart();

        if (!isset($cart[$key])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => t('msg.item_missing', '項目不存在')
            ]);
        }

        unset($cart[$key]);

        // 套餐價格列是自動產生的，移除後會依目前張數重新計算。
        $cart = recalculate_cart_pricing($cart, $packages);
        session()->set('cart', $cart);

        $total = array_sum(array_column($cart, 'subtotal'));

        return $this->response->setJSON([
            'success' => true,
            'total' => $total,
            'cart_count' => cart_item_count(),
            'package_progress' => package_progress_for_cart($cart, $packages)
        ]);
    }

    /**
     * AJAX：取得單張相片的可用規格
     */
    public function photoSpecs($photoId)
	{
		helper('lang');

		if (!session()->get('is_logged_in')) {
			return $this->jsonError(t('order.login_required', '請先登入'));
		}
		
		$photoModel = new PhotoModel();
		$photo = $photoModel->find($photoId);
		if (!$photo) {
			return $this->jsonError(t('spec.photo_missing', '相片不存在'));
		}
		
		$class = session()->get('class_name');
		$studentId = session()->get('student_id');
		$isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);
		
		if (!$photoModel->checkPermission($photoId, $class, $studentId, $isTeacher, session()->get('school_id'))) {
			return $this->jsonError(t('spec.no_permission', '您沒有權限查看此相片'));
		}
		
		$db = \Config\Database::connect();
		
		$photoSpecsResult = $db->table('photo_specs')
							   ->where('photo_id', $photoId)
							   ->where('is_active', 1)
							   ->get()
							   ->getResultArray();
		
		$photoSpecIds = array_column($photoSpecsResult, 'spec_id');
		
		if (empty($photoSpecIds)) {
			return $this->jsonSuccess([
				'photo_id' => (int)$photoId,
				'photo_title' => photo_display_name($photo),
				'photo_no' => $photo['photo_no'],
				'specs' => []
			]);
		}
		
		// ✅ 加入學校過濾
		$schoolId = session()->get('school_id');
		$specModel = new ProductSpecModel();
		$specs = $specModel->whereIn('id', $photoSpecIds)
						   ->where('is_active', 1)
						   ->groupStart()
							   ->where('school_id', $schoolId)
							   ->orWhere('school_id', null)
						   ->groupEnd()
						   ->orderBy('sort_order', 'ASC')
						   ->orderBy('id', 'ASC')
						   ->findAll();
		
		$specQuota = function_exists('package_spec_quota_statuses')
			? package_spec_quota_statuses((int) $photoId, array_column($specs, 'id'))
			: [];

		$result = [];
		foreach ($specs as $s) {
			$sid = (int) $s['id'];
			$q = $specQuota[$sid] ?? ['state' => 'none'];
			$result[] = [
				'id' => $sid,
				'name' => spec_label($s['name']),
				'size' => spec_label($s['size']),
				'price' => (float) $s['price'],
				'price_formatted' => '$' . number_format($s['price'], 2),
				'package_quota' => $q,
			];
		}
		
		return $this->jsonSuccess([
			'photo_id' => (int)$photoId,
			'photo_title' => photo_display_name($photo),
			'photo_no' => $photo['photo_no'],
			'specs' => $result
		]);
	}


    /**
     * 規格必須掛在這張相片上，而且屬於這間學校或全校通用。
     */
    protected function specForPhoto($photoId, $specId, $schoolId): ?array
    {
        if (!$photoId || !$specId || !$schoolId) {
            return null;
        }

        $db = \Config\Database::connect();
        $row = $db->table('photo_specs')
            ->select('product_specs.*')
            ->join('product_specs', 'product_specs.id = photo_specs.spec_id')
            ->where('photo_specs.photo_id', (int)$photoId)
            ->where('photo_specs.spec_id', (int)$specId)
            ->where('photo_specs.is_active', 1)
            ->where('product_specs.is_active', 1)
            ->groupStart()
                ->where('product_specs.school_id', $schoolId)
                ->orWhere('product_specs.school_id', null)
            ->groupEnd()
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * 取得相片的默認規格 ID
     */
    protected function getDefaultSpecForPhoto($photoId)
	{
		$schoolId = session()->get('school_id');
		$db = \Config\Database::connect();
		
		$builder = $db->table('photo_specs')
					  ->select('photo_specs.spec_id')
					  ->join('product_specs', 'product_specs.id = photo_specs.spec_id')
					  ->where('photo_specs.photo_id', $photoId)
					  ->where('photo_specs.is_active', 1)
					  ->where('product_specs.is_active', 1);
		
		// ✅ 加入學校過濾
		if ($schoolId) {
			$builder->groupStart()
						->where('product_specs.school_id', $schoolId)
						->orWhere('product_specs.school_id', null)
					->groupEnd();
		} else {
			$builder->where('product_specs.school_id', null);
		}
		
		$result = $builder->orderBy('product_specs.sort_order', 'ASC')
						  ->orderBy('product_specs.id', 'ASC')
						  ->get()
						  ->getRow();
		
		return $result ? (int)$result->spec_id : null;
	}

    // ============================================
    // 結帳
    // ============================================

    public function checkout()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }

        $packages = packages_for_school(session()->get('school_id'));
        $cart = $this->currentCart();

        if (empty($cart)) {
            return redirect()->to('/product')->with('error', t('msg.cart_empty', '購物車是空的'));
        }

        // ✅ 檢查訂購時間
        $schoolModel = new SchoolModel();
        $schoolId = session()->get('school_id');
        $isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);
        $orderCheck = $schoolModel->checkOrderAvailability($schoolId, $isTeacher);

        if (!$orderCheck['can_order']) {
            return redirect()->to('/product')->with('error', $orderCheck['message']);
        }

        // ✅ 取得該學校開放的付款方式
        $schoolModel = new SchoolModel();
		$paymentMethods = $schoolModel->getPaymentMethodOptions($schoolId);
        
        if (empty($paymentMethods)) {
            return redirect()->to('/product')->with('error', t('msg.no_pay', '此學校尚未開放任何付款方式，請聯絡學校'));
        }

        $packageProgress = package_progress_for_cart($cart, $packages, false);
        $incompletePackages = incomplete_package_progress($cart, $packages);

        $studentName = session()->get('student_name');
        $className = session()->get('class_name');
        $schoolName = session()->get('school_name');

        $total = array_sum(array_column($cart, 'subtotal'));

        $shippingOptions = $this->shippingOptionsForCart($cart, $schoolId);
        $hasShippable = $shippingOptions !== [];

        $data = [
            'page_title' => t('checkout.page_title', '結帳'),
            'cart' => $cart,
            'cart_count' => cart_item_count(),
            'package_progress' => $packageProgress,
            'incomplete_packages' => $incompletePackages,
            'checkout_blocked' => $incompletePackages !== [],
            'checkout_block_message' => checkout_block_message($incompletePackages),
            'total' => $total,
            'student_name' => $studentName,
            'class_name' => $className,
            'school_name' => $schoolName,
            'payment_methods' => $paymentMethods,
            'default_payment' => array_key_first($paymentMethods) ?: 'kpay',
            'has_shippable' => $hasShippable,
            'shipping_options' => $shippingOptions,
        ];

        return view('product/checkout', $data);
    }

    // ============================================
    // 處理訂單
    // ============================================

    public function processOrder()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }

        $packages = packages_for_school(session()->get('school_id'));
        $cart = $this->currentCart();

        if (empty($cart)) {
            return redirect()->to('/product')->with('error', t('msg.cart_empty', '購物車是空的'));
        }

        // PPT 要求：已開始但未選足的套餐不得結帳，避免家長誤下未完成套餐。
        $incompletePackages = incomplete_package_progress($cart, $packages);
        if ($incompletePackages !== []) {
            return redirect()->to('product/cart')->with('error', checkout_block_message($incompletePackages));
        }

        // ✅ 檢查訂購時間
        $schoolModel = new SchoolModel();
        $schoolId = session()->get('school_id');
        $isTeacher = in_array(session()->get('is_teacher'), [true, 1, '1'], true);
        $orderCheck = $schoolModel->checkOrderAvailability($schoolId, $isTeacher);

        if (!$orderCheck['can_order']) {
            return redirect()->back()->with('error', $orderCheck['message']);
        }

        $paymentMethod = $this->request->getPost('payment_method') ?? 'kpay';

        // ✅ 驗證付款方式是否開放
        if (!$schoolModel->isPaymentMethodEnabled($schoolId, $paymentMethod)) {
            return redirect()->back()->with('error', t('msg.pay_closed', '此付款方式未開放，請選擇其他付款方式'));
        }

        // ✅ 聯絡電話：所有付款方式都必須填寫，獨立於郵寄收件電話
        $contactPhone = trim((string) ($this->request->getPost('contact_phone') ?? ''));
        if ($contactPhone === '') {
            return redirect()->back()->with('error', t('msg.contact_phone_required', '請填寫聯絡電話'))->withInput();
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $photoModel = new PhotoModel();

        $studentId = session()->get('student_id');
        $class = session()->get('class_name');
        $orderItems = [];
        foreach ($cart as $item) {
            $isPackageFee = !empty($item['is_package_fee']);
            $photoId      = (int) ($item['photo_id'] ?? 0);
            $specId       = (int) ($item['spec_id'] ?? 0);
            $quantity     = (int) ($item['quantity'] ?? 1);

            // 套餐相片與套餐價格列固定 1 份；一般加購單次最多 10 份
            if (!empty($item['is_package'])) {
                $quantity = 1;
            }
            if ($quantity < 1) {
                return redirect()->back()->with('error', t('msg.qty_invalid', '數量必須為正整數'));
            }
            if ($quantity > 10) {
                return redirect()->back()->with('error', t('msg.qty_over_limit', '單次選購不可超過 10 張，系統已自動攔截多餘操作。'));
            }

            // 套餐價格列不是相片，不需要相片／規格權限檢查
            if ($isPackageFee) {
                $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
                $specName  = (string) ($item['spec_name'] ?? t('cart.package_fee', '套餐價格'));
            } else {
                if (!$photoModel->checkPermission($photoId, $class, $studentId, $isTeacher, $schoolId)) {
                    return redirect()->back()->with('error', t('msg.cart_forbidden', '購物車有您不能購買的相片，請移除後再結帳'));
                }
                $spec = $this->specForPhoto($photoId, $specId, $schoolId);
                if (!$spec) {
                    return redirect()->back()->with('error', t('msg.cart_spec', '購物車有不屬於該相片的規格，請移除後再結帳'));
                }

                // 使用購物車價格：套餐相片為 0，加購項目為規格價格
                $unitPrice = max(0, (float) ($item['unit_price'] ?? $spec['price']));
                $specName  = $spec['name'];
            }

            $orderItems[] = [
                'photo_id'     => $photoId,
                'spec_id'      => $specId,
                'spec_name'    => $specName,
                'unit_price'   => $unitPrice,
                'quantity'     => $quantity,
                'subtotal'     => $isPackageFee ? $unitPrice : ($unitPrice * $quantity),
                'package_id'   => !empty($item['package_id']) ? (int) $item['package_id'] : null,
                'package_name' => (string) ($item['package_name'] ?? ''),
                'is_package_fee' => $isPackageFee,
            ];
        }
        $total = array_sum(array_column($orderItems, 'subtotal'));

        // ✅ 郵寄選項（只有購物車含可郵寄規格時才處理）
        $shippingData = [
            'shipping_option_id'   => null,
            'shipping_option_name' => null,
            'shipping_fee'         => 0.00,
            'ship_name'            => null,
            'ship_phone'           => null,
            'ship_address'         => null,
        ];

        $shippingOptionId = (int) ($this->request->getPost('shipping_option_id') ?? 0);
        $allowedShipping = $this->shippingOptionsForCart($cart, $schoolId);
        if ($shippingOptionId > 0 && $allowedShipping !== []) {
            $shippingOption = null;
            foreach ($allowedShipping as $candidate) {
                if ((int) $candidate['id'] === $shippingOptionId) {
                    $shippingOption = $candidate;
                    break;
                }
            }

            if (!$shippingOption) {
                return redirect()->back()->with('error', t('msg.shipping_invalid', '郵寄選項無效，請重新選擇'))->withInput();
            }

            $shipName    = trim((string) $this->request->getPost('ship_name'));
            $shipPhone   = trim((string) $this->request->getPost('ship_phone'));
            $shipAddress = trim((string) $this->request->getPost('ship_address'));

            if ($shipName === '' || $shipPhone === '' || $shipAddress === '') {
                return redirect()->back()->with('error', t('msg.shipping_required', '請填寫收件人、聯絡電話及郵寄地址'))->withInput();
            }

            $shippingData = [
                'shipping_option_id'   => (int) $shippingOption['id'],
                'shipping_option_name' => (string) $shippingOption['name'],
                'shipping_fee'         => (float) $shippingOption['price'],
                'ship_name'            => $shipName,
                'ship_phone'           => $shipPhone,
                'ship_address'         => $shipAddress,
            ];
            $total += (float) $shippingOption['price'];
        }

        // 創建訂單
        $school = $schoolModel->find($schoolId);
        $schoolCode = trim((string)($school['code'] ?? ''));
        $codeLine = $schoolCode !== '' ? "\n學校代碼：{$schoolCode}" : '';

        $orderData = [
            'order_no' => $orderModel->generateOrderNo(),
            'student_id' => $studentId,
            'status' => OrderModel::STATUS_PENDING,
            'total_amount' => $total,
            'payment_method' => $paymentMethod,
            'contact_phone' => $contactPhone,
            'notes' => '透過網站訂購' . $codeLine
        ];

        // ✅ 學校收費：不設定 paid_at，保持 pending 狀態
        if ($paymentMethod === 'school') {
            $orderData['payment_id'] = 'SCHOOL_' . date('YmdHis') . '_' . rand(1000, 9999);
            $orderData['notes'] = '學校收費 - 待學校確認收款' . $codeLine;
        }

        $orderData = array_merge($orderData, $shippingData);

        $orderId = $orderModel->insert($orderData);

        if (!$orderId) {
            return redirect()->back()->with('error', t('msg.order_failed', '訂單建立失敗，請稍後再試'));
        }

        // 建立訂單項目
        foreach ($orderItems as $item) {
            $orderItemModel->insert([
                'order_id'     => $orderId,
                'photo_id'     => $item['photo_id'],
                'spec_id'      => $item['spec_id'],
                'spec_name'    => $item['spec_name'],
                'unit_price'   => $item['unit_price'],
                'quantity'     => $item['quantity'],
                'subtotal'     => $item['subtotal'],
                'package_id'   => $item['package_id'],
                'package_name' => $item['package_name'],
            ]);
        }

        // 套餐進度完全由購物車相片推導，不再寫入學生單一套餐狀態。
        session()->remove('cart');

        // ✅ 根據付款方式重導向
        if ($paymentMethod === 'kpay') {
            return redirect()->to('/payment/kpay/' . $orderId);
        } else {
            // 學校收費：發送訂單確認郵件
            $this->sendOrderConfirmationEmail($orderId);
            return redirect()->to('/product/order/' . $orderId)->with('success', t('msg.order_school', '訂單已建立，學校將統一處理收費事宜'));
        }
    }
    
    /**
     * Shipping methods ticked on package specs in this cart.
     * A spec with no ticks, or no package, does not offer mailing.
     */
    private function shippingOptionsForCart(array $cart, $schoolId): array
    {
        $specIds = [];
        foreach ($cart as $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $specId = (int) ($item['spec_id'] ?? 0);
            if ($specId > 0) {
                $specIds[$specId] = $specId;
            }
        }
        if ($specIds === []) {
            return [];
        }

        $packageSpecIds = array_column(
            db_connect()->table('product_specs')
                ->select('id')
                ->whereIn('id', array_values($specIds))
                ->where('package_id >', 0)
                ->get()
                ->getResultArray(),
            'id'
        );
        if ($packageSpecIds === []) {
            return [];
        }

        return db_connect()->table('shipping_options so')
            ->select('so.id, so.name, so.price, so.sort_order')
            ->join('product_spec_shipping pss', 'pss.shipping_option_id = so.id')
            ->whereIn('pss.spec_id', $packageSpecIds)
            ->where('so.is_active', 1)
            ->groupStart()
                ->where('so.school_id', null)
                ->orWhere('so.school_id', (int) $schoolId)
            ->groupEnd()
            ->groupBy('so.id')
            ->orderBy('so.sort_order', 'ASC')
            ->orderBy('so.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    // ============================================================
    // 建立訂單確認郵件 HTML
    // ============================================================
    private function buildOrderConfirmationEmail($orderData)
    {
        $testBadge = '';
        if ((new \Config\Mail())->test_mode) {
            $testBadge = '<div style="background:#fff3cd; border:1px solid #ffc107; border-radius:8px; padding:12px; margin:15px 0; color:#856404; text-align:center;">
                <strong>🧪 測試模式</strong> - 此郵件為測試版本
            </div>';
        }

        $schoolPaymentBadge = '';
        if ($orderData['is_school_payment'] ?? false) {
            $schoolPaymentBadge = '<div style="background:#d4edda; border:1px solid #28a745; border-radius:8px; padding:12px; margin:15px 0; color:#155724; text-align:center;">
                <i class="fas fa-school" style="margin-right:8px;"></i>
                <strong>🏫 學校收費</strong> - 此訂單由學校統一處理付款，無需網上付款
            </div>';
        }

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>訂單確認</title>
            <style>
                body { font-family: "Microsoft JhengHei", Arial, sans-serif; background: #f5f5f5; padding: 20px; margin: 0; }
                .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { border-bottom: 3px solid #e88a2a; padding-bottom: 15px; text-align: center; }
                .header .icon { font-size: 48px; color: #e88a2a; }
                .header h1 { color: #1a1a2e; margin: 5px 0; font-size: 24px; }
                .success-box { background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 15px; text-align: center; margin: 20px 0; }
                .success-box h2 { color: #155724; margin: 0; font-size: 20px; }
                .order-info { background: #f8f5f2; padding: 15px; border-radius: 6px; margin: 15px 0; }
                .order-info .label { color: #999; font-size: 13px; }
                .order-info .value { font-weight: 600; color: #1a1a2e; }
                .items { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .items th { background: #f8f5f2; padding: 10px; text-align: left; font-size: 13px; }
                .items td { padding: 10px; border-bottom: 1px solid #eee; }
                .total { text-align: right; font-size: 18px; font-weight: 700; color: #e88a2a; padding-top: 15px; border-top: 2px solid #e88a2a; }
                .footer { margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee; color: #999; font-size: 13px; text-align: center; }
                .btn { display: inline-block; padding: 12px 30px; background: #e88a2a; color: #fff; text-decoration: none; border-radius: 50px; }
                .payment-method { display: inline-block; padding: 4px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; }
                .payment-method.kpay { background: #dbeafe; color: #1e40af; }
                .payment-method.school { background: #d4edda; color: #155724; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="icon">📋</div>
                    <h1>' . (!empty($orderData['is_paid_notice']) ? '付款成功' : '訂單確認') . '</h1>
                </div>
                
                <div class="success-box">
                    <h2>🎉 感謝您的訂購！</h2>
                </div>
                
                ' . $testBadge . '
                ' . $schoolPaymentBadge . '
                
                <p>親愛的 ' . htmlspecialchars($orderData['student_name'] ?? '客戶', ENT_QUOTES, 'UTF-8') . '，</p>
                <p>' . (!empty($orderData['is_paid_notice']) ? '我們已收到您的付款，以下是訂單詳情：' : '我們已收到您的訂單，以下是訂單詳情：') . '</p>
                
                <div class="order-info">
                    <div><span class="label">訂單編號：</span><span class="value">#' . htmlspecialchars($orderData['order_no'] ?? '', ENT_QUOTES, 'UTF-8') . '</span></div>
                    <div><span class="label">訂購日期：</span><span class="value">' . date('Y-m-d H:i:s') . '</span></div>
                    <div><span class="label">付款方式：</span>
                        <span class="payment-method ' . ($orderData['is_school_payment'] ? 'school' : 'kpay') . '">
                            ' . ($orderData['is_school_payment'] ? '🏫 學校收費' : '💳 KPAY') . '
                        </span>
                    </div>
                    <div><span class="label">訂單金額：</span><span class="value">$' . number_format($orderData['total_amount'] ?? 0, 2) . '</span></div>
                </div>';

        if (!empty($orderData['items'])) {
            $html .= '
                <table class="items">
                    <thead>
                        <tr>
                            <th>相片編號</th>
                            <th>相片名稱</th>
                            <th>規格</th>
                            <th align="center">數量</th>
                            <th align="right">小計</th>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($orderData['items'] as $item) {
                $photoNo = $item['photo_no'] ?? '-';
                $photoTitle = $item['photo_title'] ?? $item['spec_name'] ?? '相片';
                $specName = $item['spec_name'] ?? '-';
                $qty = $item['quantity'] ?? 0;
                $subtotal = $item['subtotal'] ?? 0;
                
                $html .= '<tr>
                    <td>' . htmlspecialchars($photoNo, ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars($photoTitle, ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars($specName, ENT_QUOTES, 'UTF-8') . '</td>
                    <td align="center">' . $qty . '</td>
                    <td align="right">$' . number_format($subtotal, 2) . '</td>
                </tr>';
            }
            $html .= '
                    </tbody>
                </table>
                <div class="total">總計：$' . number_format($orderData['total_amount'] ?? 0, 2) . '</div>';
        }

        $html .= '
                <p style="margin: 20px 0; text-align:center;">
                    <a href="' . base_url('product/order/' . ($orderData['order_id'] ?? 0)) . '" class="btn">查看訂單詳情</a>
                </p>
                
                <div class="footer">
                    <p>Studio One 一號工作室</p>
                    <p>電話：' . setting('contact_phone', '2385 0522 / 2385 0533') . '</p>
                    <p style="font-size:11px; color:#ccc;">此電郵由系統自動發送，請勿直接回覆</p>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    // ============================================================
    // 建立純文字訂單確認郵件
    // ============================================================
    private function buildPlainTextOrderConfirmationEmail($orderData)
    {
        $text = "📋 訂單確認\n\n";
        $text .= "親愛的 " . ($orderData['student_name'] ?? '客戶') . "，\n";
        $text .= "我們已收到您的訂單！\n\n";
        $text .= "訂單編號: #" . ($orderData['order_no'] ?? '') . "\n";
        $text .= "訂單總額: $" . number_format($orderData['total_amount'] ?? 0, 2) . "\n";
        $text .= "付款方式: " . ($orderData['is_school_payment'] ? '學校收費' : 'KPAY') . "\n\n";
        
        if ($orderData['is_school_payment'] ?? false) {
            $text .= "🏫 此訂單由學校統一處理收費，無需網上付款。\n\n";
        }
        
        $text .= "訂購項目:\n";
        $text .= str_repeat('-', 40) . "\n";
        
        if (!empty($orderData['items'])) {
            foreach ($orderData['items'] as $item) {
                $photoNo = $item['photo_no'] ?? '-';
                $photoTitle = $item['photo_title'] ?? $item['spec_name'] ?? '相片';
                $qty = $item['quantity'] ?? 0;
                $subtotal = $item['subtotal'] ?? 0;
                $text .= "  " . $photoNo . " - " . $photoTitle . " x " . $qty . " = $" . number_format($subtotal, 2) . "\n";
            }
        }
        
        $text .= str_repeat('-', 40) . "\n";
        $text .= "總計: $" . number_format($orderData['total_amount'] ?? 0, 2) . "\n\n";
        $text .= "查看訂單: " . base_url('product/order/' . ($orderData['order_id'] ?? 0)) . "\n\n";
        $text .= "Studio One 一號工作室\n";
        $text .= "電話: " . setting('contact_phone', '2385 0522 / 2385 0533') . "\n";
        $text .= "此電郵由系統自動發送，請勿直接回覆";
        
        return $text;
    }

    /**
     * 發送訂單郵件。$paidNotice 為 true 時是付款成功通知（KPAY）。
     */
    public function sendOrderConfirmationEmail($orderId, $paidNotice = false)
    {
        try {
            helper(['photo', 'setting']);
            $orderModel = new OrderModel();
            $studentModel = new StudentModel();

            $order = $orderModel->find($orderId);
            if (!$order) {
                log_message('error', 'Order not found for confirmation email: ' . $orderId);
                return false;
            }

            if ($paidNotice && str_contains((string)($order['notes'] ?? ''), '付款確認電郵已發送')) {
                return true;
            }

            $db = \Config\Database::connect();
            $items = $db->table('order_items')
                        ->select('order_items.*, photos.photo_no, photos.title as photo_title,
                            photos.class_name, photos.restricted_to,
                            photos.is_class_photo, photos.is_group_photo,
                            photos.is_teacher_photo, photos.is_public, photos.is_personal_photo')
                        ->join('photos', 'photos.id = order_items.photo_id', 'left')
                        ->where('order_items.order_id', $orderId)
                        ->get()
                        ->getResultArray();

            helper('photo');
            foreach ($items as &$emailItem) {
                $emailItem['photo_title'] = photo_display_name([
                    'title'             => $emailItem['photo_title'] ?? '',
                    'photo_no'          => $emailItem['photo_no'] ?? '',
                    'class_name'        => $emailItem['class_name'] ?? '',
                    'restricted_to'     => $emailItem['restricted_to'] ?? '',
                    'is_class_photo'    => $emailItem['is_class_photo'] ?? 0,
                    'is_group_photo'    => $emailItem['is_group_photo'] ?? 0,
                    'is_teacher_photo'  => $emailItem['is_teacher_photo'] ?? 0,
                    'is_public'         => $emailItem['is_public'] ?? 0,
                    'is_personal_photo' => $emailItem['is_personal_photo'] ?? 0,
                ]);
            }
            unset($emailItem);

            $student = $studentModel->find($order['student_id']);

            $orderData = [
                'order_id' => $orderId,
                'order_no' => $order['order_no'],
                'student_name' => $student['name'] ?? '客戶',
                'parent_email' => trim((string)($student['parent_email'] ?? '')),
                'total_amount' => $order['total_amount'],
                'paid_at' => $order['paid_at'] ?? date('Y-m-d H:i:s'),
                'items' => $items,
                'payment_method' => $order['payment_method'] ?? 'school',
                'is_school_payment' => ($order['payment_method'] === 'school'),
                'is_paid_notice' => $paidNotice,
            ];

            $sent = $this->sendOrderConfirmationEmailContent($orderData);
            if ($sent && $paidNotice) {
                $orderModel->update($orderId, [
                    'notes' => ($order['notes'] ?? '') . "\n付款確認電郵已發送：" . date('Y-m-d H:i:s'),
                ]);
            }
            return $sent;

        } catch (\Exception $e) {
            log_message('error', 'sendOrderConfirmationEmail error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 發送訂單確認郵件內容
     */
    private function sendOrderConfirmationEmailContent($orderData)
    {
        $mailConfig = new \Config\Mail();
        $adminEmail = trim((string)($mailConfig->from_email ?? ''));
        if ($adminEmail === '') {
            $adminEmail = 'cs@studioone.hk';
        }
        $to = $mailConfig->test_mode ? $mailConfig->test_email : $adminEmail;

        try {
            require_once ROOTPATH . 'vendor/autoload.php';
            
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host       = $mailConfig->smtp_host;
            $mail->SMTPAuth   = $mailConfig->smtp_auth;
            $mail->Username   = $mailConfig->smtp_username;
            $mail->Password   = $mailConfig->smtp_password;
            $mail->SMTPSecure = $mailConfig->smtp_secure;
            $mail->Port       = $mailConfig->smtp_port;
            
            $mail->CharSet = 'UTF-8';
            
            $mail->setFrom($mailConfig->from_email, $mailConfig->from_name);
            $mail->addAddress($to);

            $parentEmail = trim((string)($orderData['parent_email'] ?? ''));
            if (!$mailConfig->test_mode
                && $parentEmail !== ''
                && strcasecmp($parentEmail, $to) !== 0
                && filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($parentEmail);
            }
            
            if ($mailConfig->bcc_enabled && !empty($mailConfig->bcc_email)
                && strcasecmp($mailConfig->bcc_email, $to) !== 0) {
                $mail->addBCC($mailConfig->bcc_email);
            }

            log_message('info', 'Order email order=' . ($orderData['order_no'] ?? '')
                . ' to=' . $to
                . ' parent=' . ($parentEmail !== '' ? $parentEmail : 'none')
                . ' bcc=' . (($mailConfig->bcc_enabled && !empty($mailConfig->bcc_email)) ? $mailConfig->bcc_email : 'off'));
            
            $subject = !empty($orderData['is_paid_notice'])
                ? '付款成功 #' . $orderData['order_no']
                : '訂單確認 - 學校收費 #' . $orderData['order_no'];
            if ($mailConfig->test_mode) {
                $subject = '[測試] ' . $subject;
            }
            $mail->Subject = $subject;
            
            $mail->isHTML(true);
            $mail->Body = $this->buildOrderConfirmationEmail($orderData);
            $mail->AltBody = $this->buildPlainTextOrderConfirmationEmail($orderData);
            
            return $mail->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Order confirmation email error: ' . $e->getMessage());
            return false;
        }
    }

    // ============================================
    // 購物車數量
    // ============================================

    protected function getCartCount()
    {
        return cart_item_count();
    }

    /**
     * Load the normalized cart with up-to-date package pricing.
     */
    protected function currentCart(): array
    {
        $cart = $this->refreshCartPhotoTitles(session()->get('cart') ?? []);
        $cart = recalculate_cart_pricing($cart, packages_for_school(session()->get('school_id')));
        session()->set('cart', $cart);

        return $cart;
    }

    /**
     * 以最新班別／年級資訊刷新購物車相片顯示名稱
     */
    protected function refreshCartPhotoTitles(array $cart): array
    {
        if (empty($cart)) {
            return $cart;
        }

        $photoModel = new PhotoModel();
        $changed = false;
        foreach ($cart as &$cartItem) {
            if (empty($cartItem['photo_id'])) {
                continue;
            }
            $photo = $photoModel->find($cartItem['photo_id']);
            if (!$photo) {
                continue;
            }
            $newTitle = photo_display_name($photo);
            if (($cartItem['photo_title'] ?? '') !== $newTitle) {
                $cartItem['photo_title'] = $newTitle;
                $changed = true;
            }
        }
        unset($cartItem);

        if ($changed) {
            session()->set('cart', $cart);
        }

        return $cart;
    }

    // ============================================
    // JSON 輔助方法
    // ============================================

    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }
    
    // ============================================
    // 訂單列表
    // ============================================

    public function orders()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }

        $orderModel = new OrderModel();
        $studentId = session()->get('student_id');

        $orders = $orderModel->where('student_id', $studentId)
                             ->orderBy('created_at', 'DESC')
                             ->findAll();

        $data = [
            'page_title' => t('orders.page_title', '我的訂單'),
            'orders' => $orders,
            'cart_count' => $this->getCartCount()
        ];

        return view('product/orders', $data);
    }

    // ============================================
    // 訂單詳情
    // ============================================

    public function orderDetail($orderId)
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }

        $orderModel = new OrderModel();
        $studentId = session()->get('student_id');

        $order = $orderModel->getOrderDetail($orderId);
        
        if (!$order) {
            return redirect()->to('/product/orders')->with('error', t('msg.order_missing', '訂單不存在'));
        }

        if ($order['student_id'] != $studentId) {
            return redirect()->to('/product/orders')->with('error', t('msg.order_forbidden', '您沒有權限查看此訂單'));
        }

        // ============================================================
        // ✅ 若仍是 pending，主動向 KPay 查詢並同步狀態（returnUrl 不經 webhook）
        // ============================================================
        if (($order['status'] ?? '') === OrderModel::STATUS_PENDING
            && ($order['payment_method'] ?? '') !== 'school') {
            try {
                $kpay = new \App\Libraries\KpayPayment();
                $sync = $kpay->syncPaidOrder($order);
                if (!empty($sync['paid'])) {
                    $orderModel->update($orderId, [
                        'status'      => OrderModel::STATUS_PAID,
                        'paid_amount' => $sync['paid_amount'] ?? $order['total_amount'],
                        'paid_at'     => date('Y-m-d H:i:s'),
                        'notes'       => ($order['notes'] ?? '') .
                                         "\n✅ KPay 回站同步付款成功：" . date('Y-m-d H:i:s'),
                    ]);
                    $order = $orderModel->getOrderDetail($orderId);
                    $this->sendOrderConfirmationEmail($orderId, true);
                }
            } catch (\Throwable $e) {
                log_message('warning', 'orderDetail KPay sync failed: ' . $e->getMessage());
            }
        }

        $data = [
            'page_title' => t('orders.detail_title', '訂單詳情 #{no}', ['{no}' => $order['order_no']]),
            'order' => $order,
            'cart_count' => $this->getCartCount()
        ];

        return view('product/order_detail', $data);
    }
}