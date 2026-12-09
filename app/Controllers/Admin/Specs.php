<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductSpecModel;
use App\Models\AcademicYearModel;
use App\Traits\FilterPersistence;

class Specs extends BaseController
{
	use FilterPersistence; 
    // ============================================================
    // 列表頁
    // ============================================================
    public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();

		$specModel = new ProductSpecModel();
		$schoolModel = new \App\Models\SchoolModel();

		// ============================================================
		// ✅ 讀取篩選
		// ============================================================
		$search     = $this->getFilter('search', 'specs');
		$sortBy     = $this->getFilter('sort_by', 'specs', 'id_desc');
		$schoolId   = $this->getFilter('school_id', 'specs');
		$status     = $this->getFilter('status', 'specs');
		$size       = $this->getFilter('size', 'specs');
		$type       = $this->getFilter('type', 'specs');
		$priceMin   = $this->getFilter('price_min', 'specs');
		$priceMax   = $this->getFilter('price_max', 'specs');

		// ✅ 分頁
		$page    = (int)($this->request->getGet('page') ?? 1);
		$perPage = (int)($this->request->getGet('per_page') ?? 20);
		$perPage = min(max($perPage, 10), 100);

		// ============================================================
		// ✅ 儲存篩選
		// ============================================================
		$this->saveFilters('specs', [
			'search'    => $search,
			'sort_by'   => $sortBy,
			'school_id' => $schoolId,
			'status'    => $status,
			'size'      => $size,
			'type'      => $type,
			'price_min' => $priceMin,
			'price_max' => $priceMax,
		]);

		// ============================================================
		// ✅ 查詢
		// ============================================================
		$result = $specModel->getAdminSpecsPaginated([
			'search'    => $search,
			'sort_by'   => $sortBy,
			'school_id' => $schoolId,
			'status'    => $status,
			'size'      => $size,
			'type'      => $type,
			'price_min' => $priceMin,
			'price_max' => $priceMax,
		], $page, $perPage);

		$specs = $result['specs'];

		// ✅ 摘要統計
		$summaryStats = $specModel->getSummaryStats();

		// ✅ 篩選選項
		$filterOptions = $specModel->getFilterOptions();

		// ✅ 學校選項
		$schools = $schoolModel->getOptions();
		$db = \Config\Database::connect();
		$packages = $db
			->table('packages')
			->select('packages.id, packages.name, packages.school_id, packages.is_active, schools.name AS school_name')
			->join('schools', 'schools.id = packages.school_id', 'left')
			->orderBy('packages.sort_order', 'ASC')
			->orderBy('packages.id', 'ASC')
			->get()
			->getResultArray();
		$shippingOptions = $db->table('shipping_options so')
			->select('so.id, so.name, so.price, so.school_id, sc.name AS school_name')
			->join('schools sc', 'sc.id = so.school_id', 'left')
			->where('so.is_active', 1)
			->orderBy('so.sort_order', 'ASC')
			->orderBy('so.id', 'ASC')
			->get()
			->getResultArray();
		$specIds = array_map('intval', array_column($specs, 'id'));
		$shippingNames = [];
		if ($specIds !== []) {
			$links = $db->table('product_spec_shipping pss')
				->select('pss.spec_id, so.name')
				->join('shipping_options so', 'so.id = pss.shipping_option_id')
				->whereIn('pss.spec_id', $specIds)
				->orderBy('so.sort_order', 'ASC')
				->get()
				->getResultArray();
			foreach ($links as $link) {
				$shippingNames[(int) $link['spec_id']][] = $link['name'];
			}
		}
		foreach ($specs as &$specRow) {
			$specRow['shipping_names'] = $shippingNames[(int) $specRow['id']] ?? [];
		}
		unset($specRow);

		// ✅ 自訂尺寸（原有功能）
		$customSizes = $this->getCustomSizes($specModel);

		// ✅ 排序選項
		$sortOptions = [
			'id_desc'              => '最新新增',
			'id_asc'               => '最舊新增',
			'name_asc'             => '名稱（A→Z）',
			'name_desc'            => '名稱（Z→A）',
			'size_asc'             => '尺寸（小→大）',
			'size_desc'            => '尺寸（大→小）',
			'price_asc'            => '價格（低→高）',
			'price_desc'           => '價格（高→低）',
			'sort_order_asc'       => '排序值（小→大）',
			'sort_order_desc'      => '排序值（大→小）',
			'photo_usage_count_desc' => '使用相片數（多→少）',
			'order_usage_count_desc' => '被訂購數（多→少）',
		];

		// ✅ 狀態選項
		$statusOptions = [
			''         => '全部狀態',
			'active'   => '✅ 啟用',
			'inactive' => '⛔ 停用',
		];

		// ✅ 分頁 URL
		$buildPageUrl = function($p) {
			$params = $this->request->getGet();
			$params['page'] = $p;
			return current_url() . '?' . http_build_query($params);
		};

		$data = [
			'page_title'      => '產品規格管理',
			'specs'           => $specs,
			'schools'         => $schools,
			'packages'        => $packages,
			'shipping_options'=> $shippingOptions,
			'selected_school' => $schoolId,
			'customSizes'     => $customSizes,
			'years'           => [],

			// ✅ 篩選值
			'search'            => $search,
			'selected_sort'     => $sortBy,
			'selected_status'   => $status,
			'selected_size'     => $size,
			'selected_type'     => $type,
			'selected_price_min'=> $priceMin,
			'selected_price_max'=> $priceMax,

			// ✅ 選項
			'sort_options'   => $sortOptions,
			'status_options' => $statusOptions,
			'sizes'          => $filterOptions['sizes'],
			'types'          => $filterOptions['types'],

			// ✅ 統計
			'summary_stats'  => $summaryStats,

			// ✅ 分頁
			'pagination' => [
				'total'       => $result['total'],
				'totalPages'  => $result['totalPages'],
				'currentPage' => $result['currentPage'],
				'perPage'     => $result['perPage'],
			],
			'buildPageUrl' => $buildPageUrl,

			'has_filters' => $this->hasFilters('specs'),
		];

		return view('admin/specs/index', $data);
	}

	// ============================================================
	// ✅ 清除篩選
	// ============================================================
	public function clearFilters()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$this->clearPageFilters('specs');

		return $this->jsonSuccess([], '已清除篩選');
	}
	
	private function getCustomSizes($specModel)
	{
		$sizes = $specModel->select('size as name')
						   ->distinct()
						   ->whereNotIn('size', ['5R', '8R', '8x16'])
						   ->where('is_active', 1)
						   ->orderBy('size', 'ASC')
						   ->findAll();
		
		return $sizes ?? [];
	}
    // ============================================================
    // 新增規格
    // ============================================================
    public function add()
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        // ✅ 處理自訂尺寸
        $size = $this->request->getPost('size');
        if ($size === '__custom__') {
            $size = trim($this->request->getPost('custom_size'));
        }

        // ✅ 驗證（使用處理後的 $size）
        $rules = [
            'name'  => 'required|max_length[50]',
            'price' => 'required|numeric|greater_than_equal_to[0]',
            'type'  => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '欄位驗證失敗：' . implode(', ', $this->validator->getErrors())
            ]);
        }

        if (empty($size)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請選擇或輸入尺寸'
            ]);
        }

        if (mb_strlen($size) > 50) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '尺寸名稱過長（最多 50 字元）'
            ]);
        }

        try {
            $specModel = new ProductSpecModel();
            $data = [
				'school_id' => $this->request->getPost('school_id') ?: null,
                'name'       => $this->request->getPost('name'),
                'size'       => $size,
                'type'       => $this->request->getPost('type') ?: '基本',
                'price'      => (float)$this->request->getPost('price'),
                'allow_shipping' => 0,
                'package_id' => null,
                'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
                'is_active'  => 1,
            ];

            $id = $specModel->insert($data);

            if ($id) {
                $ignoredShipping = $this->syncSpecShipping((int) $id, null);
               return $this->response->setJSON([
					'success' => true,
					'message' => $ignoredShipping
                        ? '規格已新增。郵寄只限套餐，未選所屬套餐所以沒有套用郵寄選項'
                        : '規格已新增',
					'data'    => [
						'spec' => $specModel->find($id),
						'school_id' => $this->request->getPost('school_id') ?: null,   // ✅ 新增
					]
				]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => '新增失敗（資料庫寫入錯誤）'
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'Specs::add error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => '新增失敗：' . $e->getMessage()
            ]);
        }
    }

    // ============================================================
    // 編輯規格
    // ============================================================
    public function edit($id)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->response->setJSON(['success' => false, 'message' => '請先登入管理後台']);
        }

        // ✅ 處理自訂尺寸
        $size = $this->request->getPost('size');
        if ($size === '__custom__') {
            $size = trim($this->request->getPost('custom_size'));
        }

        $rules = [
            'name'  => 'required|max_length[50]',
            'price' => 'required|numeric|greater_than_equal_to[0]',
            'type'  => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '欄位驗證失敗：' . implode(', ', $this->validator->getErrors())
            ]);
        }

        if (empty($size)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請選擇或輸入尺寸'
            ]);
        }

        try {
            $specModel = new ProductSpecModel();
            $spec = $specModel->find($id);

            if (!$spec) {
                return $this->response->setJSON(['success' => false, 'message' => '規格不存在']);
            }

            $data = [
				'school_id' => $this->request->getPost('school_id') ?: null,
                'name'       => $this->request->getPost('name'),
                'size'       => $size,
                'type'       => $this->request->getPost('type') ?: '基本',
                'price'      => (float)$this->request->getPost('price'),
                'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
            ];

            $result = $specModel->update($id, $data);

            if ($result) {
                $storedPackageId = !empty($spec['package_id']) ? (int) $spec['package_id'] : null;
                $ignoredShipping = $this->syncSpecShipping((int) $id, $storedPackageId);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => $ignoredShipping
                        ? '規格已更新。郵寄只限套餐，未選所屬套餐所以沒有套用郵寄選項'
                        : '規格已更新',
                    'data'    => ['spec' => $specModel->find($id)]
                ]);
            }

            return $this->response->setJSON(['success' => false, 'message' => '更新失敗']);

        } catch (\Throwable $e) {
            log_message('error', 'Specs::edit error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => '更新失敗：' . $e->getMessage()]);
        }
    }

    // ============================================================
    // 刪除規格
    // ============================================================
    public function delete($id)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->response->setJSON(['success' => false, 'message' => '請先登入管理後台']);
        }

        try {
            $specModel = new ProductSpecModel();
            $spec = $specModel->find($id);

            if (!$spec) {
                return $this->response->setJSON(['success' => false, 'message' => '規格不存在']);
            }

            // 檢查是否被訂單使用
            $orderItemModel = model('App\Models\OrderItemModel');
            $used = $orderItemModel->where('spec_id', $id)->countAllResults();

            if ($used > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "此規格已被 {$used} 個訂單使用，無法刪除"
                ]);
            }

            $specModel->delete($id);

            return $this->response->setJSON(['success' => true, 'message' => '規格已刪除']);

        } catch (\Throwable $e) {
            log_message('error', 'Specs::delete error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => '刪除失敗：' . $e->getMessage()]);
        }
    }

    // ============================================================
    // 切換狀態
    // ============================================================
    public function toggleStatus($id)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->response->setJSON(['success' => false, 'message' => '請先登入管理後台']);
        }

        try {
            $specModel = new ProductSpecModel();
            $spec = $specModel->find($id);

            if (!$spec) {
                return $this->response->setJSON(['success' => false, 'message' => '規格不存在']);
            }

            $newStatus = $spec['is_active'] == 1 ? 0 : 1;
            $specModel->update($id, ['is_active' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => '狀態已更新',
                'data'    => ['is_active' => $newStatus]
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'Specs::toggleStatus error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => '操作失敗：' . $e->getMessage()]);
        }
    }

    // ============================================================
    // 複製規格
    // ============================================================
    public function duplicate()
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $specIds = $this->request->getPost('spec_ids');
        if (empty($specIds)) {
            return $this->jsonError('請選擇要複製的規格');
        }

        try {
            $specModel = new ProductSpecModel();
            $success = 0;

            foreach ($specIds as $id) {
                $spec = $specModel->find($id);
                if ($spec) {
                    unset($spec['id']);
                    $spec['name'] = $spec['name'] . ' (複製)';
                    // Package membership is assigned only in 套餐管理.
                    $spec['package_id'] = null;
                    $spec['created_at'] = date('Y-m-d H:i:s');
                    $spec['updated_at'] = date('Y-m-d H:i:s');
                    $newId = $specModel->insert($spec);
                    if ($newId) {
                        $this->copySpecShipping((int) $id, (int) $newId);
                        $success++;
                    }
                }
            }

            return $this->jsonSuccess(
                ['count' => $success],
                '成功複製 ' . $success . ' 個規格'
            );

        } catch (\Throwable $e) {
            log_message('error', 'Specs::duplicate error: ' . $e->getMessage());
            return $this->jsonError('複製失敗：' . $e->getMessage());
        }
    }

    // ============================================================
    // JSON 輔助方法
    // ============================================================
    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }
	
	// ============================================================
	// 批量切換啟用狀態
	// ============================================================
	public function bulkToggleStatus()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$input = $this->request->getJSON(true);
		$specIds = $input['spec_ids'] ?? [];
		$isActive = (int)($input['is_active'] ?? 0);

		if (empty($specIds)) {
			return $this->jsonError('請選擇規格');
		}

		$specModel = new ProductSpecModel();
		$count = $specModel->whereIn('id', $specIds)
						   ->set(['is_active' => $isActive])
						   ->update();

		$actionText = $isActive ? '啟用' : '停用';
		return $this->jsonSuccess([
			'count' => $count
		], "已{$actionText} {$count} 個規格");
	}

	// ============================================================
	// 批量刪除規格
	// ============================================================
	public function bulkDelete()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$input = $this->request->getJSON(true);
		$specIds = $input['spec_ids'] ?? [];

		if (empty($specIds)) {
			return $this->jsonError('請選擇規格');
		}

		$specModel = new ProductSpecModel();
		$orderItemModel = model('App\Models\OrderItemModel');
		$deleted = 0;
		$skipped = 0;

		foreach ($specIds as $id) {
			// 檢查是否有訂單使用
			$used = $orderItemModel->where('spec_id', $id)->countAllResults();
			if ($used > 0) {
				$skipped++;
				continue;
			}
			
			$specModel->delete($id);
			$deleted++;
		}

		$message = "已刪除 {$deleted} 個規格";
		if ($skipped > 0) {
			$message .= "，{$skipped} 個因有訂單而跳過";
		}

		return $this->jsonSuccess([
			'deleted' => $deleted,
			'skipped' => $skipped
		], $message);
	}
	
	// ============================================================
	// ✅ 取得單一規格（編輯 Modal 用）
	// ============================================================
    /**
     * Empty means the spec is sold by itself. A positive id must be a real package.
     */
    protected function postedPackageId(): ?int
    {
        $packageId = (int) ($this->request->getPost('package_id') ?? 0);
        if ($packageId <= 0) {
            return null;
        }

        $package = \Config\Database::connect()->table('packages')->where('id', $packageId)->get()->getRowArray();
        if (!$package) {
            throw new \RuntimeException('所屬套餐不存在');
        }

        return $packageId;
    }

	public function get($id)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$specModel = new ProductSpecModel();
		$spec = $specModel->find($id);

		if (!$spec) {
			return $this->jsonError('規格不存在');
		}

        $spec['shipping_option_ids'] = array_map(
            'intval',
            array_column(
                \Config\Database::connect()->table('product_spec_shipping')->select('shipping_option_id')->where('spec_id', (int) $id)->get()->getResultArray(),
                'shipping_option_id'
            )
        );

		return $this->jsonSuccess($spec);
	}

    /**
     * Checked shipping methods are stored on the spec. None checked is the default.
     * Returns true when the admin ticked methods but the spec is not in a package.
     */
    protected function syncSpecShipping(int $specId, ?int $packageId): bool
    {
        $posted = $this->request->getPost('shipping_option_ids');
        $postedIds = is_array($posted) ? array_values(array_unique(array_filter(array_map('intval', $posted)))) : [];
        $db = \Config\Database::connect();
        $db->table('product_spec_shipping')->where('spec_id', $specId)->delete();

        if ($packageId === null || $postedIds === []) {
            $db->table('product_specs')->where('id', $specId)->update(['allow_shipping' => 0]);
            return $packageId === null && $postedIds !== [];
        }

        $valid = $db->table('shipping_options')
            ->select('id')
            ->whereIn('id', $postedIds)
            ->where('is_active', 1)
            ->get()
            ->getResultArray();

        foreach ($valid as $row) {
            $db->table('product_spec_shipping')->insert([
                'spec_id' => $specId,
                'shipping_option_id' => (int) $row['id'],
            ]);
        }

        $db->table('product_specs')->where('id', $specId)->update([
            'allow_shipping' => $valid === [] ? 0 : 1,
        ]);

        return false;
    }

    protected function copySpecShipping(int $fromSpecId, int $toSpecId): void
    {
        $db = \Config\Database::connect();
        $links = $db->table('product_spec_shipping')->where('spec_id', $fromSpecId)->get()->getResultArray();
        foreach ($links as $link) {
            $db->table('product_spec_shipping')->insert([
                'spec_id' => $toSpecId,
                'shipping_option_id' => (int) $link['shipping_option_id'],
            ]);
        }
    }
}