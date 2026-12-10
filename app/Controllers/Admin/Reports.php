<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\StudentModel;
use App\Models\SchoolModel;
use App\Models\PhotoModel;
use App\Models\AcademicYearModel;
use App\Traits\FilterPersistence; 

class Reports extends BaseController
{
	
	use FilterPersistence; 

    // ============================================================
    // 報表中心首頁
    // ============================================================
    public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		$schoolModel = new SchoolModel();
		$academicYearModel = new AcademicYearModel();
		
		$data = [
			'page_title' => '報表中心',
			'schools' => $schoolModel->getOptions(),
			'academic_years' => $academicYearModel->getOptions(),
			'saved_filters' => $this->loadFilters('reports'),  // ✅ 加入 'reports'
		];

		return view('admin/reports/index', $data);
	}

    // ============================================================
    // 學生訂購總表
    // ============================================================
    public function studentOrders()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		$schoolId      = $this->getFilter('school_id', 'reports');
		$class         = $this->getFilter('class', 'reports');
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');
		$dateFrom      = $this->getFilter('date_from', 'reports');
		$dateTo        = $this->getFilter('date_to', 'reports');
		$viewStatus    = $this->request->getGet('view_status') ?? 'ordered';

		$this->saveFilters('reports', [
			'school_id' => $schoolId,
			'class' => $class,
			'payment_method' => $paymentMethod,
			'status' => $status,
			'date_from' => $dateFrom,
			'date_to' => $dateTo,
		]);

		$schoolModel = new SchoolModel();

		// ✅ 未選學校 → 空資料
		if (empty($schoolId)) {
			return view('admin/reports/student_orders', [
				'page_title' => '學生訂購總表',
				'data'            => [],
				'view_status'     => $viewStatus,
				'pagination' => [
					'total' => 0,
					'totalPages' => 1,
					'currentPage' => 1,
					'perPage' => 50,
				],
				'buildPageUrl' => function($p) {
					$params = $this->request->getGet();
					$params['page'] = $p;
					return current_url() . '?' . http_build_query($params);
				},
				'total_students'       => 0,
				'ordered_students'     => 0,
				'not_ordered_students' => 0,
				'order_rate'           => 0,
				'total_orders'         => 0,
				'total_amount'         => 0,
				'total_paid'           => 0,
				'total_pending'        => 0,
				'school'           => null,
				'class'            => $class,
				'selected_school'  => $schoolId,
				'selected_class'   => $class,
				'selected_payment' => $paymentMethod,
				'selected_status'  => $status,
				'date_from'        => $dateFrom,
				'date_to'          => $dateTo,
				'schools'          => $schoolModel->getOptions(),
				'status_labels'    => OrderModel::getStatusLabels(),
				'payment_labels'   => OrderModel::getPaymentLabels(),
				'status_colors'    => OrderModel::getStatusColors(),
				'require_school' => true,   // ✅
			]);
		}

		// ✅ 有選學校 → 執行原本邏輯
		$page = (int)($this->request->getGet('page') ?? 1);
		$perPage = (int)($this->request->getGet('per_page') ?? 50);
		$perPage = min(max($perPage, 20), 200);

		$db = \Config\Database::connect();
		$schoolModel = new SchoolModel();

		// ============================================================
		// 2. ✅ 建立基礎查詢（學生 + 訂單統計）
		// ============================================================
		$builder = $db->table('students s')
					  ->select('
						  s.id,
						  s.name,
						  s.class_name,
						  s.student_no,
						  s.school_id,
						  sc.name as school_name,
						  COUNT(DISTINCT o.id) as order_count,
						  COALESCE(SUM(o.total_amount), 0) as total_amount,
						  COALESCE(SUM(o.paid_amount), 0) as paid_amount
					  ')
					  ->join('schools sc', 'sc.id = s.school_id', 'left')
					  ->join('orders o', 'o.student_id = s.id', 'left')  // ✅ LEFT JOIN 包含未下單
					  ->where('s.is_active', 1);

		// ✅ 學校篩選
		if ($schoolId) {
			$builder->where('s.school_id', $schoolId);
		}
		
		// ✅ 班別篩選
		if ($class) {
			$builder->where('s.class_name', $class);
		}

		// ✅ 訂單篩選（如果有）
		if ($paymentMethod || $status || $dateFrom || $dateTo) {
			// 把訂單篩選放到 JOIN 條件中（避免影響未下單學生）
			if ($paymentMethod) {
				$builder->where('o.payment_method', $paymentMethod);
			}
			if ($status) {
				$builder->where('o.status', $status);
			}
			if ($dateFrom) {
				$builder->where('o.created_at >=', $dateFrom . ' 00:00:00');
			}
			if ($dateTo) {
				$builder->where('o.created_at <=', $dateTo . ' 23:59:59');
			}
		}

		// ============================================================
		// 3. ✅ 根據 viewStatus 篩選
		// ============================================================
		$builder->groupBy('s.id');

		if ($viewStatus === 'ordered') {
			// 只顯示有訂單
			$builder->having('order_count >', 0);
		} elseif ($viewStatus === 'not_ordered') {
			// 只顯示未下單
			$builder->having('order_count', 0);
		}
		// 'all' = 顯示全部

		// ============================================================
		// 4. ✅ 計算總數
		// ============================================================
		// 因為有 groupBy 和 having，需要子查詢
		$countBuilder = clone $builder;
		$total = $countBuilder->countAllResults();

		// ============================================================
		// 5. ✅ 分頁查詢
		// ============================================================
		$offset = ($page - 1) * $perPage;

		$reportData = $builder->orderBy('s.class_name', 'ASC')
							  ->orderBy('s.student_no', 'ASC')
							  ->limit($perPage, $offset)
							  ->get()
							  ->getResultArray();

		// ============================================================
		// 6. ✅ 為每個學生取得訂單詳情（一次查詢）
		// ============================================================
		if (!empty($reportData)) {
			$studentIds = array_column($reportData, 'id');
			$placeholders = implode(',', array_fill(0, count($studentIds), '?'));

			$ordersBuilder = $db->table('orders')
								->select('id, order_no, student_id, total_amount, paid_amount, status, payment_method, created_at')
								->whereIn('student_id', $studentIds);
			
			// ✅ 訂單篩選也要套用
			if ($paymentMethod) {
				$ordersBuilder->where('payment_method', $paymentMethod);
			}
			if ($status) {
				$ordersBuilder->where('status', $status);
			}
			if ($dateFrom) {
				$ordersBuilder->where('created_at >=', $dateFrom . ' 00:00:00');
			}
			if ($dateTo) {
				$ordersBuilder->where('created_at <=', $dateTo . ' 23:59:59');
			}

			$allOrders = $ordersBuilder->orderBy('created_at', 'DESC')
									   ->get()
									   ->getResultArray();

			// 分組
			$ordersByStudent = [];
			foreach ($allOrders as $o) {
				$ordersByStudent[$o['student_id']][] = $o;
			}

			// 合併到 $reportData
			foreach ($reportData as &$row) {
				$studentOrders = $ordersByStudent[$row['id']] ?? [];
				$row['orders'] = $studentOrders;
				$row['pending_amount'] = (float)$row['total_amount'] - (float)$row['paid_amount'];
				$row['has_orders'] = !empty($studentOrders);
			}
			unset($row);
		}

		// ============================================================
		// 7. ✅ 總體統計（不受 viewStatus 影響）
		// ============================================================
		$statsBuilder = $db->table('students s')
						   ->select('
							   COUNT(DISTINCT s.id) as total_students,
							   SUM(CASE WHEN o.id IS NOT NULL THEN 1 ELSE 0 END) as ordered_count
						   ')
						   ->join('orders o', 'o.student_id = s.id', 'left')
						   ->where('s.is_active', 1);

		if ($schoolId) $statsBuilder->where('s.school_id', $schoolId);
		if ($class)    $statsBuilder->where('s.class_name', $class);

		$stats = $statsBuilder->get()->getRowArray();

		$totalStudents = (int)($stats['total_students'] ?? 0);
		$orderedCount = 0;  // 需要分開計算

		// 計算有訂單的學生數（不重複）
		$orderedBuilder = $db->table('students s')
							 ->select('COUNT(DISTINCT s.id) as cnt')
							 ->join('orders o', 'o.student_id = s.id', 'inner')
							 ->where('s.is_active', 1);
		if ($schoolId) $orderedBuilder->where('s.school_id', $schoolId);
		if ($class)    $orderedBuilder->where('s.class_name', $class);
		$orderedResult = $orderedBuilder->get()->getRowArray();
		$orderedCount = (int)($orderedResult['cnt'] ?? 0);

		$notOrderedCount = $totalStudents - $orderedCount;
		$orderRate = $totalStudents > 0 ? round($orderedCount / $totalStudents * 100, 1) : 0;

		// 與儀表板「學校訂單統計」相同：全校（可再按班別），不含已取消、已退款。
		// 已收款 + 未收款 = 訂單總額。不受訂單狀態、付款方式、日期、分頁影響。
		$amountBuilder = $db->table('orders o')
			->select('
				COALESCE(SUM(o.total_amount), 0) as total_amount,
				COALESCE(SUM(o.paid_amount), 0) as paid_amount
			')
			->join('students s', 's.id = o.student_id', 'inner')
			->whereNotIn('o.status', ['cancelled', 'refunded']);
		if ($schoolId) $amountBuilder->where('s.school_id', $schoolId);
		if ($class)    $amountBuilder->where('s.class_name', $class);
		$amountRow = $amountBuilder->get()->getRowArray();
		$totalAmount = (float)($amountRow['total_amount'] ?? 0);
		$totalPaid = (float)($amountRow['paid_amount'] ?? 0);

		// ============================================================
		// 8. 傳到 View
		// ============================================================
		return view('admin/reports/student_orders', [
			'page_title'      => '學生訂購總表',
			'data'            => $reportData,
			'view_status'     => $viewStatus,

			// ✅ 分頁資料
			'pagination' => [
				'total' => $total,
				'totalPages' => ceil($total / $perPage),
				'currentPage' => $page,
				'perPage' => $perPage,
			],
			'buildPageUrl' => function($p) {
				$params = $this->request->getGet();
				$params['page'] = $p;
				return current_url() . '?' . http_build_query($params);
			},

			// ✅ 統計
			'total_students'       => $totalStudents,
			'ordered_students'     => $orderedCount,
			'not_ordered_students' => $notOrderedCount,
			'order_rate'           => $orderRate,
			'total_orders'         => $total,
			'total_amount'         => $totalAmount,
			'total_paid'           => $totalPaid,
			'total_pending'        => $totalAmount - $totalPaid,

			// ✅ 篩選
			'school'           => $schoolId ? $schoolModel->find($schoolId) : null,
			'class'            => $class,
			'selected_school'  => $schoolId,
			'selected_class'   => $class,
			'selected_payment' => $paymentMethod,
			'selected_status'  => $status,
			'date_from'        => $dateFrom,
			'date_to'          => $dateTo,
			'schools'          => $schoolModel->getOptions(),
			'status_labels'    => OrderModel::getStatusLabels(),
			'payment_labels'   => OrderModel::getPaymentLabels(),
			'status_colors'    => OrderModel::getStatusColors(),
		]);
	}


	// ============================================================
	// 相片數量整合表
	// ============================================================
	public function photoSummary()
	{
    if (!session()->get('is_admin')) {
        return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
    }
	session_write_close();
    (new OrderModel())->healSuccessfulRefunds();
    $schoolId      = $this->getFilter('school_id', 'reports');
    $dateFrom      = $this->getFilter('date_from', 'reports');
    $dateTo        = $this->getFilter('date_to', 'reports');
    $paymentMethod = $this->getFilter('payment_method', 'reports');
    $viewBy        = $this->request->getGet('view_by') ?? 'school';

    $this->saveFilters('reports', [
        'school_id' => $schoolId,
        'date_from' => $dateFrom,
        'date_to'   => $dateTo,
        'payment_method' => $paymentMethod,
    ]);

    $schoolModel = new SchoolModel();

    // ✅ 未選學校 → 空資料
    if (empty($schoolId)) {
        return view('admin/reports/photo_summary', [
            'page_title' => '相片數量整合表',
            'view_by'      => $viewBy,
            'detail_rows'  => [],
            'by_school'    => [],
            'by_spec'      => [],
            'by_class'     => [],
            'by_grade'     => [],
            'total_items'  => 0,
            'total_amount' => 0,
            'school'           => null,
            'schools'          => $schoolModel->getOptions(),
            'selected_school'  => $schoolId,
            'date_from'        => $dateFrom,
            'date_to'          => $dateTo,
            'selected_payment' => $paymentMethod,
            'payment_labels' => \App\Models\OrderModel::getPaymentLabels(),
            'status_labels'  => \App\Models\OrderModel::getStatusLabels(),
            'require_school' => true,   // ✅
        ]);
    }

    // ✅ 有選學校 → 執行原本邏輯
    $statuses = ['paid', 'processing', 'completed'];
    $orderItemModel = new OrderItemModel();
    $items = $orderItemModel->getShippingReport(
        $schoolId, $statuses, $dateFrom, $dateTo, $paymentMethod, true
    );

    // ============================================================
    // 3. 明細彙總（按學校+相片+班別+規格+單價）
    // ============================================================
    $detailRows = $this->buildPhotoSummaryDetailRows($items);

    // ============================================================
    // 4. 按學校彙總
    // ============================================================
    $bySchool = [];
    foreach ($detailRows as $row) {
        $key = $row['school_id'];
        if (!isset($bySchool[$key])) {
            $bySchool[$key] = [
                'school_name'    => $row['school_name'],
                'total_quantity' => 0,
                'total_amount'   => 0,
                'specs'          => [],
            ];
        }
        $bySchool[$key]['total_quantity'] += $row['total_quantity'];
        $bySchool[$key]['total_amount']   += $row['total_amount'];

        $specKey = $row['spec_id'] . '_' . $row['unit_price'];
        if (!isset($bySchool[$key]['specs'][$specKey])) {
            $bySchool[$key]['specs'][$specKey] = [
                'spec_name'      => $row['spec_name'],
                'spec_type'      => $row['spec_type'],
                'unit_price'     => $row['unit_price'],
                'total_quantity' => 0,
                'total_amount'   => 0,
            ];
        }
        $bySchool[$key]['specs'][$specKey]['total_quantity'] += $row['total_quantity'];
        $bySchool[$key]['specs'][$specKey]['total_amount']   += $row['total_amount'];
    }
    $bySchool = array_values($bySchool);
    usort($bySchool, fn($a, $b) => strcmp($a['school_name'], $b['school_name']));

    // ============================================================
    // 5. 按規格彙總
    // ============================================================
    $bySpec = [];
    foreach ($detailRows as $row) {
        $key = $row['spec_id'] . '_' . $row['unit_price'];
        if (!isset($bySpec[$key])) {
            $bySpec[$key] = [
                'spec_name'      => $row['spec_name'],
                'spec_type'      => $row['spec_type'],
                'unit_price'     => $row['unit_price'],
                'total_quantity' => 0,
                'total_amount'   => 0,
                'schools'        => [],
            ];
        }
        $bySpec[$key]['total_quantity'] += $row['total_quantity'];
        $bySpec[$key]['total_amount']   += $row['total_amount'];

        $schoolKey = $row['school_id'];
        if (!isset($bySpec[$key]['schools'][$schoolKey])) {
            $bySpec[$key]['schools'][$schoolKey] = [
                'school_name'    => $row['school_name'],
                'total_quantity' => 0,
            ];
        }
        $bySpec[$key]['schools'][$schoolKey]['total_quantity'] += $row['total_quantity'];
    }
    $bySpec = array_values($bySpec);
    helper('photo');
    usort($bySpec, function ($a, $b) {
        $size = strnatcasecmp((string)($a['spec_size'] ?? $a['spec_name'] ?? ''), (string)($b['spec_size'] ?? $b['spec_name'] ?? ''));
        if ($size !== 0) return $size;
        return spec_finish_rank($a['spec_type'] ?? $a['spec_name'] ?? '') <=> spec_finish_rank($b['spec_type'] ?? $b['spec_name'] ?? '');
    });

    // ============================================================
    // 6. 按班別彙總
    // ============================================================
    $byClass = [];
    foreach ($detailRows as $row) {
        $key = $row['school_id'] . '_' . $row['class_name'];
        if (!isset($byClass[$key])) {
            $byClass[$key] = [
                'school_name'    => $row['school_name'],
                'class_name'     => $row['class_name'],
                'total_quantity' => 0,
                'total_amount'   => 0,
                'items'          => [],
            ];
        }
        $byClass[$key]['total_quantity'] += $row['total_quantity'];
        $byClass[$key]['total_amount']   += $row['total_amount'];

        $byClass[$key]['items'][] = [
            'photo_no'       => $row['photo_no'],
            'spec_name'      => $row['spec_name'],
            'spec_size'      => $row['spec_size'] ?? '',
            'spec_type'      => $row['spec_type'] ?? '',
            'unit_price'     => $row['unit_price'],
            'total_quantity' => $row['total_quantity'],
            'total_amount'   => $row['total_amount'],
        ];
    }
    foreach ($byClass as &$classRow) {
        usort($classRow['items'], function ($a, $b) {
            $photo = strnatcasecmp((string)$a['photo_no'], (string)$b['photo_no']);
            if ($photo !== 0) return $photo;
            $size = strnatcasecmp((string)($a['spec_size'] ?? ''), (string)($b['spec_size'] ?? ''));
            if ($size !== 0) return $size;
            return spec_finish_rank($a['spec_type'] ?? $a['spec_name'] ?? '') <=> spec_finish_rank($b['spec_type'] ?? $b['spec_name'] ?? '');
        });
    }
    unset($classRow);
    $byClass = array_values($byClass);
    usort($byClass, function($a, $b) {
        $cmp = strcmp($a['school_name'], $b['school_name']);
        if ($cmp !== 0) return $cmp;
        return strcmp($a['class_name'], $b['class_name']);
    });

    $byGrade = $this->buildGradePhotoGroups($detailRows);
    $displayRows = $detailRows;
    if ($viewBy === 'grade') {
        $displayRows = array_values(array_filter($detailRows, static function ($row) {
            return !empty($row['is_group_photo']);
        }));
    } elseif ($viewBy === 'school' || $viewBy === '') {
        $displayRows = $this->collapseGradePhotosForSchool($detailRows);
    }

    // ============================================================
    // 7. 學校資訊
    // ============================================================
    $schoolModel = new SchoolModel();
    $school = $schoolId ? $schoolModel->find($schoolId) : null;

    // ============================================================
    // 8. ✅ 傳到 View（加入 payment_labels）
    // ============================================================
    return view('admin/reports/photo_summary', [
        'page_title' => '相片數量整合表',
        'view_by'      => $viewBy,
        'detail_rows'  => $displayRows,
        'by_school'    => $bySchool,
        'by_spec'      => $bySpec,
        'by_class'     => $byClass,
        'by_grade'     => $byGrade,
        'total_items'  => array_sum(array_column($displayRows, 'total_quantity')),
        'total_amount' => array_sum(array_column($displayRows, 'total_amount')),
        'school'           => $schoolModel->find($schoolId),
        'schools'          => $schoolModel->getOptions(),
        'selected_school'  => $schoolId,
        'date_from'        => $dateFrom,
        'date_to'          => $dateTo,
        'selected_payment' => $paymentMethod,
        'payment_labels' => \App\Models\OrderModel::getPaymentLabels(),
        'status_labels'  => \App\Models\OrderModel::getStatusLabels(),
        'require_school' => false,
    ]);
}

    // ============================================================
    // 財務統計
    // ============================================================
     public function financial()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		(new OrderModel())->healSuccessfulRefunds();

		// ✅ 篩選條件
		$schoolId      = $this->getFilter('school_id', 'reports');
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');
		$dateFrom      = $this->getFilter('date_from', 'reports', date('Y-m-01'));
		$dateTo        = $this->getFilter('date_to', 'reports', date('Y-m-d'));

		$this->saveFilters('reports', [
			'school_id'      => $schoolId,
			'payment_method' => $paymentMethod,
			'status'         => $status,
			'date_from'      => $dateFrom,
			'date_to'        => $dateTo,
		]);

		$schoolModel  = new SchoolModel();
		$studentModel = new StudentModel();

		// ============================================================
		// ✅ 未選學校 → 直接回傳空資料
		// ============================================================
		if (empty($schoolId)) {
			return view('admin/reports/financial', [
				'page_title' => '財務統計',
				'orders' => [],

				'total_receivable' => 0,
				'total_received'   => 0,
				'total_pending'    => 0,
				'order_count'      => 0,

				// ✅ KPay 手續費（空資料）
				'kpay_fee_rate'  => (float) setting('kpay_fee_rate', '0.025'),
				'kpay_fee_total' => 0,
				'net_received'   => 0,

				'receivable_by_payment' => [
					'kpay'   => ['count' => 0, 'amount' => 0],
					'school' => ['count' => 0, 'amount' => 0],
				],
				'received_by_payment' => [
					'kpay'   => ['count' => 0, 'amount' => 0],
					'school' => ['count' => 0, 'amount' => 0],
				],
				'receivable_by_status' => [],

				'payment_labels' => OrderModel::getPaymentLabels(),
				'status_labels'  => OrderModel::getStatusLabels(),
				'status_colors'  => OrderModel::getStatusColors(),

				'date_from'        => $dateFrom,
				'date_to'          => $dateTo,
				'selected_school'  => $schoolId,
				'selected_payment' => $paymentMethod,
				'selected_status'  => $status,
				'school'           => null,
				'schools'          => $schoolModel->getOptions(),
				'require_school'   => true,
			]);
		}

		// ✅ 有選學校 → 執行原本的查詢邏輯
		$orderModel = new OrderModel();

		// ============================================================
		// 1. ✅ 應收（按 created_at 統計）
		// ============================================================
		$receivableBuilder = $orderModel
			->where('created_at >=', $dateFrom . ' 00:00:00')
			->where('created_at <=', $dateTo . ' 23:59:59')
			->whereNotIn('status', [OrderModel::STATUS_CANCELLED, OrderModel::STATUS_REFUNDED]);

		if ($schoolId) {
			$studentIds = $studentModel->where('school_id', $schoolId)->findColumn('id');
			if ($studentIds) {
				$receivableBuilder->whereIn('student_id', $studentIds);
			} else {
				$receivableBuilder->where('student_id', 0);
			}
		}
		if ($paymentMethod) $receivableBuilder->where('payment_method', $paymentMethod);
		if ($status)        $receivableBuilder->where('status', $status);

		$receivableOrders = $receivableBuilder->findAll();

		// ============================================================
		// 2. ✅ 實收（按 paid_at 統計）
		// ============================================================
		$receivedBuilder = $orderModel
			->where('paid_at >=', $dateFrom . ' 00:00:00')
			->where('paid_at <=', $dateTo . ' 23:59:59')
			->whereNotIn('status', [OrderModel::STATUS_CANCELLED, OrderModel::STATUS_REFUNDED])
			->where('paid_amount >', 0);

		if ($schoolId) {
			$studentIds = $studentModel->where('school_id', $schoolId)->findColumn('id');
			if ($studentIds) {
				$receivedBuilder->whereIn('student_id', $studentIds);
			} else {
				$receivedBuilder->where('student_id', 0);
			}
		}
		if ($paymentMethod) $receivedBuilder->where('payment_method', $paymentMethod);

		$receivedOrders = $receivedBuilder->findAll();

		// ============================================================
		// 3. ✅ 補上學生 + 學校資訊
		// ============================================================
		$allOrders = array_merge($receivableOrders, $receivedOrders);
		$studentIds = array_unique(array_column($allOrders, 'student_id'));

		$studentsMap = [];
		$schoolsMap  = [];

		if (!empty($studentIds)) {
			$studentList = $studentModel->whereIn('id', $studentIds)->findAll();
			foreach ($studentList as $s) $studentsMap[$s['id']] = $s;

			$schoolIds = array_unique(array_column($studentList, 'school_id'));
			if (!empty($schoolIds)) {
				$schoolList = $schoolModel->whereIn('id', $schoolIds)->findAll();
				foreach ($schoolList as $sc) $schoolsMap[$sc['id']] = $sc['name'];
			}
		}

		// ============================================================
		// 4. ✅ 應收統計
		// ============================================================
		$totalReceivable = 0;
		$receivableByPayment = [
			'kpay'   => ['count' => 0, 'amount' => 0],
			'school' => ['count' => 0, 'amount' => 0],
		];
		$receivableByStatus = [];

		foreach ($receivableOrders as $order) {
			$amount = (float)$order['total_amount'];
			$totalReceivable += $amount;

			// 按付款方式
			$method = $order['payment_method'] ?? 'kpay';
			if (!isset($receivableByPayment[$method])) {
				$receivableByPayment[$method] = ['count' => 0, 'amount' => 0];
			}
			$receivableByPayment[$method]['count']++;
			$receivableByPayment[$method]['amount'] += $amount;

			// 按狀態
			$statusKey = $order['status'] ?? 'pending';
			if (!isset($receivableByStatus[$statusKey])) {
				$receivableByStatus[$statusKey] = ['count' => 0, 'amount' => 0];
			}
			$receivableByStatus[$statusKey]['count']++;
			$receivableByStatus[$statusKey]['amount'] += $amount;
		}

		// ============================================================
		// 5. ✅ 實收統計（KPAY vs 學校）
		// ============================================================
		$totalReceived = 0;
		$receivedByPayment = [
			'kpay'   => ['count' => 0, 'amount' => 0],
			'school' => ['count' => 0, 'amount' => 0],
		];

		foreach ($receivedOrders as $order) {
			$amount = (float)($order['paid_amount'] ?? 0);
			$totalReceived += $amount;

			$method = $order['payment_method'] ?? 'kpay';
			if (!isset($receivedByPayment[$method])) {
				$receivedByPayment[$method] = ['count' => 0, 'amount' => 0];
			}
			$receivedByPayment[$method]['count']++;
			$receivedByPayment[$method]['amount'] += $amount;
		}

		// ============================================================
		// 5.5 ✅ KPay 手續費（新增）
		// ============================================================
		$kpayFeeRate = (float) setting('kpay_fee_rate', '0.025');
		$kpayFeeTotal = 0;

		foreach ($receivedOrders as $order) {
			if (($order['payment_method'] ?? '') === 'kpay') {
				$kpayFeeTotal += (float)($order['paid_amount'] ?? 0) * $kpayFeeRate;
			}
		}

		$netReceived = $totalReceived - $kpayFeeTotal;

		// ============================================================
		// 6. ✅ 待收
		// ============================================================
		$totalPending = $totalReceivable - $totalReceived;

		// ============================================================
		// 7. 組合訂單資料
		// ============================================================
		$statusLabels  = OrderModel::getStatusLabels();
		$paymentLabels = OrderModel::getPaymentLabels();

		foreach ($receivableOrders as &$order) {
			$student = $studentsMap[$order['student_id']] ?? null;
			$order['student_name']   = $student['name'] ?? '-';
			$order['class_name']     = $student['class_name'] ?? '-';
			$order['student_no']     = $student['student_no'] ?? '-';
			$order['school_name']    = $student ? ($schoolsMap[$student['school_id']] ?? '-') : '-';
			$order['pending_amount'] = (float)$order['total_amount'] - (float)($order['paid_amount'] ?? 0);
		}
		unset($order);

		// ============================================================
		// 8. 傳到 View
		// ============================================================
		return view('admin/reports/financial', [
			'page_title' => '財務統計',
			'orders' => $receivableOrders,

			'total_receivable' => $totalReceivable,
			'total_received'   => $totalReceived,
			'total_pending'    => $totalPending,
			'order_count'      => count($receivableOrders),

			// ✅ KPay 手續費
			'kpay_fee_rate'  => $kpayFeeRate,
			'kpay_fee_total' => $kpayFeeTotal,
			'net_received'   => $netReceived,

			'receivable_by_payment' => $receivableByPayment,
			'received_by_payment'   => $receivedByPayment,
			'receivable_by_status'  => $receivableByStatus,

			'payment_labels' => $paymentLabels,
			'status_labels'  => $statusLabels,
			'status_colors'  => OrderModel::getStatusColors(),

			'date_from'        => $dateFrom,
			'date_to'          => $dateTo,
			'selected_school'  => $schoolId,
			'selected_payment' => $paymentMethod,
			'selected_status'  => $status,
			'school'           => $schoolId ? $schoolModel->find($schoolId) : null,
			'schools'          => $schoolModel->getOptions(),
			'require_school'   => false,
		]);
	}

    // ============================================================
    // 自定義報表（✅ 含篩選儲存）
    // ============================================================
    public function custom()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();

		// ✅ 使用 Trait
		$schoolId      = $this->getFilter('school_id', 'reports');
		$class         = $this->getFilter('class', 'reports');
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');
		$dateFrom      = $this->getFilter('date_from', 'reports');
		$dateTo        = $this->getFilter('date_to', 'reports');
		$search        = $this->getFilter('search', 'reports');
		$hideUnpaid    = $this->getFilter('hide_unpaid', 'reports') === '1' ? '1' : '';

		// ✅ 儲存
		$this->saveFilters('reports', [
			'school_id'      => $schoolId,
			'class'          => $class,
			'payment_method' => $paymentMethod,
			'status'         => $status,
			'date_from'      => $dateFrom,
			'date_to'        => $dateTo,
			'search'         => $search,
			'hide_unpaid'    => $hideUnpaid,
		]);

		$schoolModel = new SchoolModel();

		// ============================================================
		// ✅ 欄位定義
		// ============================================================
		$defaultColumns = [
			'order_no', 'school_name', 'class_name', 'student_no',
			'student_name', 'total_amount', 'paid_amount', 'pending_amount',
			'status', 'payment_method', 'created_at'
		];

		$columnDefinitions = [
			'order_no'       => ['label' => '訂單編號', 'default' => true],
			'school_name'    => ['label' => '學校', 'default' => true],
			'class_name'     => ['label' => '班別', 'default' => true],
			'student_no'     => ['label' => '班號', 'default' => true],
			'student_name'   => ['label' => '姓名', 'default' => true],
			'total_amount'   => ['label' => '金額', 'default' => true],
			'paid_amount'    => ['label' => '已付款', 'default' => true],
			'pending_amount' => ['label' => '待付款', 'default' => true],
			'status'         => ['label' => '狀態', 'default' => true],
			'payment_method' => ['label' => '付款方式', 'default' => true],
			'created_at'     => ['label' => '日期', 'default' => true],
			'items'          => ['label' => '訂單內容', 'default' => false],
		];

		// ✅ 欄位選擇
		$columnsParam = $this->request->getGet('columns');
		if (is_string($columnsParam) && !empty($columnsParam)) {
			$selectedColumns = array_map('trim', explode(',', $columnsParam));
		} elseif (is_array($columnsParam) && !empty($columnsParam)) {
			$selectedColumns = $columnsParam;
		} else {
			$selectedColumns = $defaultColumns;
		}

		$validColumns = array_merge($defaultColumns, ['items']);
		$selectedColumns = array_values(array_intersect($selectedColumns, $validColumns));
		if (empty($selectedColumns)) $selectedColumns = $defaultColumns;

		// ============================================================
		// ✅ 未選學校 → 回傳空資料
		// ============================================================
		if (empty($schoolId)) {
			return view('admin/reports/custom', [
				'page_title'         => '自訂報表',
				'orders'             => [],
				'stats'              => [
					'total_orders'   => 0,
					'total_amount'   => 0,
					'total_paid'     => 0,
					'total_students' => 0,
					'total_pending'  => 0,
				],
				'schools'            => $schoolModel->getOptions(),
				'selected_school'    => $schoolId,
				'selected_class'     => $class,
				'selected_payment'   => $paymentMethod,
				'selected_status'    => $status,
				'date_from'          => $dateFrom,
				'date_to'            => $dateTo,
				'search'             => $search,
				'hide_unpaid'        => $hideUnpaid,
				'selected_columns'   => $selectedColumns,
				'column_definitions' => $columnDefinitions,
				'payment_labels'     => OrderModel::getPaymentLabels(),
				'status_labels'      => OrderModel::getStatusLabels(),
				'status_colors'      => OrderModel::getStatusColors(),
				'require_school'     => true,
			]);
		}

		// ============================================================
		// ✅ 有選學校 → 執行查詢
		// ============================================================
		$db = \Config\Database::connect();
		$builder = $db->table('orders o')
					  ->select('o.id, o.order_no, o.total_amount, o.paid_amount, o.status, o.payment_method, o.created_at,
								s.id as student_id, s.name as student_name, s.class_name, s.student_no,
								sc.name as school_name')
					  ->join('students s', 's.id = o.student_id', 'left')
					  ->join('schools sc', 'sc.id = s.school_id', 'left');

		if ($schoolId)      $builder->where('s.school_id', $schoolId);
		if ($class)         $builder->where('s.class_name', $class);
		if ($paymentMethod) $builder->where('o.payment_method', $paymentMethod);
		if ($status)        $builder->where('o.status', $status);
		// "Hide unpaid items": count only actual received money (paid_amount > 0), not status=paid.
		if ($hideUnpaid === '1') $builder->where('o.paid_amount >', 0);
		if ($dateFrom)      $builder->where('o.created_at >=', $dateFrom . ' 00:00:00');
		if ($dateTo)        $builder->where('o.created_at <=', $dateTo . ' 23:59:59');
		if ($search) {
			$builder->groupStart()
						->like('o.order_no', $search)
						->orLike('s.name', $search)
						->orLike('s.student_no', $search)
					->groupEnd();
		}

		$orders = $builder->orderBy('o.created_at', 'DESC')->get()->getResultArray();

		foreach ($orders as &$order) {
			$order['pending_amount'] = $order['total_amount'] - ($order['paid_amount'] ?? 0);
		}
		unset($order);

		// 訂單內容：逐筆列出，規格依 基本、過膠、裱卡
		if (in_array('items', $selectedColumns) && !empty($orders)) {
			helper('photo');
			$orderIds = array_column($orders, 'id');

			$items = $db->table('order_items oi')
						->select($this->customReportItemSelect($db))
						->join('photos p', 'p.id = oi.photo_id', 'inner')
						->join('product_specs ps', 'ps.id = oi.spec_id', 'left')
						->where('p.is_deleted', 0)
						->whereIn('oi.order_id', $orderIds)
						->get()
						->getResultArray();

			$itemsByOrder = [];
			foreach ($items as $item) {
				$item['photo_no'] = photo_name_with_class($item['photo_no'] ?? '', $item['photo_class_name'] ?? '');
				$itemsByOrder[$item['order_id']][] = $item;
			}
			foreach ($itemsByOrder as &$orderItems) {
				$orderItems = $this->sortCustomReportItems($orderItems);
			}
			unset($orderItems);

			foreach ($orders as &$order) {
				$order['items'] = $itemsByOrder[$order['id']] ?? [];
			}
			unset($order);
		}

		// ============================================================
		// 統計
		// ============================================================
		$stats = [
			'total_orders'   => count($orders),
			'total_amount'   => array_sum(array_column($orders, 'total_amount')),
			'total_paid'     => array_sum(array_column($orders, 'paid_amount')),
			'total_students' => count(array_unique(array_column($orders, 'student_id'))),
		];
		$stats['total_pending'] = $stats['total_amount'] - $stats['total_paid'];

		return view('admin/reports/custom', [
			'page_title'         => '自訂報表',
			'orders'             => $orders,
			'stats'              => $stats,
			'schools'            => $schoolModel->getOptions(),
			'selected_school'    => $schoolId,
			'selected_class'     => $class,
			'selected_payment'   => $paymentMethod,
			'selected_status'    => $status,
			'date_from'          => $dateFrom,
			'date_to'            => $dateTo,
			'search'             => $search,
			'hide_unpaid'        => $hideUnpaid,
			'selected_columns'   => $selectedColumns,
			'column_definitions' => $columnDefinitions,
			'payment_labels'     => OrderModel::getPaymentLabels(),
			'status_labels'      => OrderModel::getStatusLabels(),
			'status_colors'      => OrderModel::getStatusColors(),
			'require_school'     => false,
		]);
	}
	
	// ============================================================
	// ✅ 匯出報表
	// ============================================================
	public function export($type = null)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();

		// ✅ 優先從 URL 讀取，fallback 到 Session
		$schoolId = $this->request->getGet('school_id') 
				 ?? $this->getFilter('school_id', 'reports');
		$dateFrom = $this->request->getGet('date_from') 
				 ?? $this->getFilter('date_from', 'reports');
		$dateTo   = $this->request->getGet('date_to') 
				 ?? $this->getFilter('date_to', 'reports');
		$format   = $this->request->getGet('format') ?? 'excel';

		// ✅ 未選學校 → 明確跳回報表頁（不要用 back()）
		if (empty($schoolId) && in_array($type, ['student_orders', 'photo_summary', 'financial'])) {
			return redirect()->to('/admin/reports')->with('error', '請先選擇學校');
		}

		// ✅ 匯出函式也要傳入從 URL 讀的參數
		switch ($type) {
			case 'student_orders':
				return $this->exportStudentOrders($schoolId, $dateFrom, $dateTo, $format);
			case 'photo_summary':
				return $this->exportPhotoSummary($schoolId, $dateFrom, $dateTo, $format);
			case 'financial':
				return $this->exportFinancial($schoolId, $dateFrom, $dateTo, $format);
			case 'custom':
				return $this->exportCustom($format);
			default:
				return redirect()->to('/admin/reports')->with('error', '不支援的報表類型：' . $type);
		}
	}

	// ============================================================
	// 匯出學生訂購總表
	// ============================================================
	protected function exportStudentOrders($schoolId, $dateFrom, $dateTo, $format = 'excel')
	{
		// ✅ 接收所有篩選條件
		$class         = $this->getFilter('class', 'reports');
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');
		$viewStatus    = $this->request->getGet('view_status') ?? 'all';  // all | ordered | not_ordered

		$db = \Config\Database::connect();
		$schoolModel = new SchoolModel();

		// ============================================================
		// 1. ✅ 查所有符合「學生條件」的學生（修正：移除 ... ）
		// ============================================================
		$studentBuilder = $db->table('students s')
							 ->select('s.id, s.name, s.class_name, s.student_no, s.school_id, sc.name as school_name')
							 ->join('schools sc', 'sc.id = s.school_id', 'left')
							 ->where('s.is_active', 1);

		if ($schoolId) $studentBuilder->where('s.school_id', $schoolId);
		if ($class)    $studentBuilder->where('s.class_name', $class);

		$allStudents = $studentBuilder->orderBy('s.class_name', 'ASC')
									  ->orderBy('s.student_no', 'ASC')
									  ->get()
									  ->getResultArray();

		// ✅ 若沒有學生，直接返回（避免 IN () 錯誤）
		if (empty($allStudents)) {
			return redirect()
				->to('/admin/reports/student-orders?school_id=' . $schoolId)
				->with('error', '沒有符合條件的學生資料可匯出');
		}

		// ============================================================
		// 2. ✅ 查這些學生的訂單（修正：加防護 + 移除 ... ）
		// ============================================================
		$studentIds = array_column($allStudents, 'id');

		// ✅ 雙重防護
		if (empty($studentIds)) {
			return redirect()
				->to('/admin/reports/student-orders?school_id=' . $schoolId)
				->with('error', '找不到符合條件的學生');
		}

		$orderBuilder = $db->table('orders')
						   ->select('id, order_no, student_id, total_amount, paid_amount,
									 status, payment_method, created_at, paid_at')
						   ->whereIn('student_id', $studentIds);

		if ($paymentMethod) $orderBuilder->where('payment_method', $paymentMethod);
		if ($status)        $orderBuilder->where('status', $status);
		if ($dateFrom)      $orderBuilder->where('created_at >=', $dateFrom . ' 00:00:00');
		if ($dateTo)        $orderBuilder->where('created_at <=', $dateTo . ' 23:59:59');

		$allOrders = $orderBuilder->orderBy('created_at', 'DESC')->get()->getResultArray();

		// ============================================================
		// 3. 按學生分組
		// ============================================================
		$ordersByStudent = [];
		foreach ($allOrders as $o) {
			$ordersByStudent[$o['student_id']][] = $o;
		}

		// ============================================================
		// 4. ✅ 根據 view_status 過濾學生
		// ============================================================
		$students = [];
		foreach ($allStudents as $s) {
			$hasOrders = !empty($ordersByStudent[$s['id']]);

			if ($viewStatus === 'ordered' && !$hasOrders) continue;
			if ($viewStatus === 'not_ordered' && $hasOrders) continue;

			$students[] = $s;
		}

		if (empty($students)) {
			$msg = $viewStatus === 'not_ordered'
				? '太棒了！所有學生都已下單'
				: '沒有符合條件的學生資料可匯出';
			return redirect()
				->to('/admin/reports/student-orders?school_id=' . $schoolId)
				->with('error', $msg);
		}

		// ============================================================
		// 5. ✅ 未下單檢視：清空訂單資料
		// ============================================================
		if ($viewStatus === 'not_ordered') {
			$ordersByStudent = [];
		}

		// ============================================================
		// 6. 依 format 分派
		// ============================================================
		if ($format === 'csv') {
			return $this->exportStudentOrdersCsv($students, $ordersByStudent, $schoolId, $viewStatus);
		}
		return $this->exportStudentOrdersExcel($students, $ordersByStudent, $schoolId, $viewStatus);
	}

	// ============================================================
	// Excel 匯出（學生訂購總表）
	// ============================================================
	protected function exportStudentOrdersExcel($students, $ordersByStudent, $schoolId, $viewStatus = 'all')
	{
		$schoolModel = new SchoolModel();
		$school = $schoolId ? $schoolModel->find($schoolId) : null;
		$schoolName = $school['name'] ?? '全部學校';

		require_once ROOTPATH . 'vendor/autoload.php';

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// ============================================================
		// 標題
		// ============================================================
		$viewLabel = [
			'all'         => '全部學生',
			'ordered'     => '已下單學生',
			'not_ordered' => '未下單學生',
		][$viewStatus] ?? '全部學生';

		$sheet->setCellValue('A1', '學生訂購總表 — ' . $viewLabel);
		$sheet->mergeCells('A1:H1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A2', '學校: ' . $schoolName);
		$sheet->mergeCells('A2:H2');
		$sheet->getStyle('A2')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A3', '匯出日期: ' . date('Y-m-d H:i:s') . ' | 共 ' . count($students) . ' 位學生');
		$sheet->mergeCells('A3:H3');
		$sheet->getStyle('A3')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// ============================================================
		// 表頭
		// ============================================================
		$headers = ['班別', '學號', '姓名', '訂單數', '總金額', '已付款', '待付款', '狀態'];
		$cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

		foreach ($headers as $i => $h) {
			$col = $cols[$i];
			$sheet->setCellValue($col . '5', $h);
			$sheet->getStyle($col . '5')->getFont()->setBold(true);
			$sheet->getStyle($col . '5')->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFF2D1');
			$sheet->getStyle($col . '5')->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		}

		// ============================================================
		// 資料列
		// ============================================================
		$row = 6;
		$totalAmount = 0;
		$totalPaid = 0;

		foreach ($students as $student) {
			$orders = $ordersByStudent[$student['id']] ?? [];
			$orderCount = count($orders);
			$studentTotal = array_sum(array_column($orders, 'total_amount'));
			$studentPaid  = array_sum(array_column($orders, 'paid_amount'));

			$sheet->setCellValue('A' . $row, $student['class_name']);
			$sheet->setCellValue('B' . $row, $student['student_no']);
			$sheet->setCellValue('C' . $row, $student['name']);
			$sheet->setCellValue('D' . $row, $orderCount);
			$sheet->setCellValue('E' . $row, $studentTotal);
			$sheet->setCellValue('F' . $row, $studentPaid);
			$sheet->setCellValue('G' . $row, $studentTotal - $studentPaid);
			$sheet->setCellValue('H' . $row, $orderCount > 0 ? '有訂單' : '未下單');

			// 金額欄位靠右 + 千分位
			$sheet->getStyle('E' . $row . ':G' . $row)
				  ->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
			$sheet->getStyle('E' . $row . ':G' . $row)
				  ->getNumberFormat()
				  ->setFormatCode('#,##0.00');

			// ✅ 未下單學生整列淡紅色
			if ($orderCount === 0) {
				$sheet->getStyle('A' . $row . ':H' . $row)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFFFF5F5');
			}

			$totalAmount += $studentTotal;
			$totalPaid += $studentPaid;
			$row++;
		}

		// ============================================================
		// 總計行
		// ============================================================
		$sheet->setCellValue('C' . $row, '總計');
		$sheet->setCellValue('D' . $row, count($students));
		$sheet->setCellValue('E' . $row, $totalAmount);
		$sheet->setCellValue('F' . $row, $totalPaid);
		$sheet->setCellValue('G' . $row, $totalAmount - $totalPaid);

		$sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setBold(true);
		$sheet->getStyle('A' . $row . ':H' . $row)->getFill()
			  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			  ->getStartColor()->setARGB('FFE8D8');

		$sheet->getStyle('E' . $row . ':G' . $row)
			  ->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
		$sheet->getStyle('E' . $row . ':G' . $row)
			  ->getNumberFormat()
			  ->setFormatCode('#,##0.00');

		// ============================================================
		// 自動欄寬
		// ============================================================
		foreach (range('A', 'H') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		// ============================================================
		// 輸出
		// ============================================================
		$viewSuffix = [
			'all'         => '',
			'ordered'     => '_已下單',
			'not_ordered' => '_未下單',
		][$viewStatus] ?? '';

		$filename = '學生訂購總表_' . $schoolName . $viewSuffix . '_' . date('Ymd') . '.xlsx';

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	// ============================================================
	// CSV 匯出（學生訂購總表）
	// ============================================================
	protected function exportStudentOrdersCsv($students, $ordersByStudent, $schoolId, $viewStatus = 'all')
	{
		$schoolModel = new SchoolModel();
		$school = $schoolId ? $schoolModel->find($schoolId) : null;
		$schoolName = $school['name'] ?? '全部學校';

		$viewSuffix = [
			'all'         => '',
			'ordered'     => '_已下單',
			'not_ordered' => '_未下單',
		][$viewStatus] ?? '';

		$filename = '學生訂購總表_' . $schoolName . $viewSuffix . '_' . date('Ymd_His') . '.csv';

		header('Content-Type: text/csv; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		// UTF-8 BOM（讓 Excel 正確顯示中文）
		echo "\xEF\xBB\xBF";

		$output = fopen('php://output', 'w');

		// 表頭
		fputcsv($output, ['班別', '學號', '姓名', '訂單數', '總金額', '已付款', '待付款', '狀態']);

		$totalAmount = 0;
		$totalPaid = 0;

		foreach ($students as $student) {
			$orders = $ordersByStudent[$student['id']] ?? [];
			$orderCount = count($orders);
			$studentTotal = array_sum(array_column($orders, 'total_amount'));
			$studentPaid  = array_sum(array_column($orders, 'paid_amount'));

			fputcsv($output, [
				$student['class_name'],
				$student['student_no'],
				$student['name'],
				$orderCount,
				number_format($studentTotal, 2, '.', ''),
				number_format($studentPaid, 2, '.', ''),
				number_format($studentTotal - $studentPaid, 2, '.', ''),
				$orderCount > 0 ? '有訂單' : '未下單',
			]);

			$totalAmount += $studentTotal;
			$totalPaid += $studentPaid;
		}

		// 總計行
		fputcsv($output, [
			'', '', '總計', count($students),
			number_format($totalAmount, 2, '.', ''),
			number_format($totalPaid, 2, '.', ''),
			number_format($totalAmount - $totalPaid, 2, '.', ''),
			''
		]);

		fclose($output);
		exit;
	}

	/**
	 * 相片數量整合表明細。級相的班別是下單學生的班，相片編號仍用相片本身的年級編號。
	 */
	protected function buildPhotoSummaryDetailRows(array $items): array
	{
		helper('photo');
		$detailRows = [];
		foreach ($items as $item) {
			$isFee = !empty($item['is_package_fee']) || (int) ($item['photo_id'] ?? 1) === 0;
			$photoLabel = (string) ($item['photo_no'] ?? '-');
			if ($isFee) {
				$photoLabel = trim($photoLabel);
				if ($photoLabel === '' || $photoLabel === '-') {
					$photoLabel = (string) ($item['spec_name'] ?? '套餐費用');
				}
				if (mb_strpos($photoLabel, '套餐費用') === false) {
					$photoLabel = '套餐費用（' . $photoLabel . '）';
				}
				$className = '套餐';
			} else {
				$labelClass = $item['photo_class_name'] ?? $item['class_name'] ?? '';
				$photoLabel = photo_name_with_class($item['photo_no'] ?? '-', $labelClass);
				$className = trim((string) ($item['class_name'] ?? ''));
				if ($className === '') {
					$className = '全校';
				}
			}

			$key = ($item['school_id'] ?? 0) . '_' . $photoLabel . '_' . $className . '_'
				. ($item['spec_id'] ?? 0) . '_' . ($item['unit_price'] ?? 0) . '_' . ($isFee ? 'fee' : 'photo');

			if (!isset($detailRows[$key])) {
				$detailRows[$key] = [
					'school_id'        => $item['school_id'] ?? 0,
					'school_name'      => $item['school_name'] ?? '-',
					'photo_no'         => $photoLabel,
					'class_name'       => $className,
					'photo_class_name' => $isFee ? '' : trim((string) ($item['photo_class_name'] ?? '')),
					'spec_id'          => $item['spec_id'] ?? 0,
					'spec_name'      => $item['spec_name'] ?? '-',
					'spec_size'      => $isFee ? '套餐' : $this->normalizePhotoSummarySize((string) ($item['spec_size'] ?? '')),
					'spec_type'      => $isFee ? '套餐費用' : ($item['spec_type'] ?? '-'),
					'unit_price'     => (float) ($item['unit_price'] ?? 0),
					'total_quantity' => 0,
					'total_amount'   => 0,
					'is_package_fee' => $isFee,
					'is_group_photo' => !$isFee && !empty($item['is_group_photo']),
				];
			}
			if ($isFee) {
				$detailRows[$key]['total_amount'] += (float) $item['total_amount'];
			} else {
				$detailRows[$key]['total_quantity'] += (int) $item['total_quantity'];
				$detailRows[$key]['total_amount'] += (float) $item['total_amount'];
			}
		}

		return $this->arrangePhotoSummaryRows(array_values($detailRows));
	}

	/**
	 * 按學校不分班。同一張相片、同一規格合併。
	 * TOTAL 按相片編號加尺寸計，基本、裱卡、過膠加在一起。
	 */
	protected function collapseGradePhotosForSchool(array $rows): array
	{
		$merged = [];
		foreach ($rows as $row) {
			$key = ($row['school_id'] ?? 0) . '|' . ($row['photo_no'] ?? '') . '|'
				. (string) ($row['unit_price'] ?? 0) . '|'
				. ($row['spec_size'] ?? '') . '|' . ($row['spec_type'] ?? '') . '|'
				. (!empty($row['is_package_fee']) ? 'fee' : 'photo');
			if (!isset($merged[$key])) {
				$merged[$key] = $row;
				continue;
			}
			$merged[$key]['total_quantity'] += (int) ($row['total_quantity'] ?? 0);
			$merged[$key]['total_amount'] += (float) ($row['total_amount'] ?? 0);
		}

		return $this->arrangePhotoSummaryRows(array_values($merged), true);
	}

	/**
	 * 整合表表面處理順序：基本、裱卡、過膠。
	 */
	protected function photoSummaryFinishRank($name): int
	{
		$name = (string) $name;
		if (mb_strpos($name, '基本') !== false) {
			return 1;
		}
		if (mb_strpos($name, '裱卡') !== false) {
			return 2;
		}
		if (mb_strpos($name, '過膠') !== false) {
			return 3;
		}

		return 9;
	}

	protected function normalizePhotoSummarySize(string $size): string
	{
		return strtoupper(preg_replace('/\s+/', '', trim($size)));
	}

	protected function photoSummarySpecText(array $row): string
	{
		$size = trim((string) ($row['spec_size'] ?? ''));
		$type = trim((string) ($row['spec_type'] ?? ''));
		if ($type === '' || $type === '-') {
			$type = trim((string) ($row['spec_name'] ?? ''));
		}
		$text = trim($size . ' ' . $type);

		return $text !== '' ? $text : '-';
	}

	/**
	 * 級相報表規格，例如 8X16基本。
	 */
	protected function photoSummaryGradeSpec(array $row): string
	{
		return preg_replace('/\s+/u', '', $this->photoSummarySpecText($row)) ?: '-';
	}

	/**
	 * 只取級相，按班別再按相片、尺寸、基本／裱卡／過膠排列。
	 */
	protected function buildGradePhotoGroups(array $detailRows): array
	{
		$rows = array_values(array_filter($detailRows, static function ($row) {
			return !empty($row['is_group_photo']);
		}));
		usort($rows, function ($a, $b) {
			$cmp = strcmp((string) ($a['school_name'] ?? ''), (string) ($b['school_name'] ?? ''));
			if ($cmp !== 0) {
				return $cmp;
			}
			$cmp = strnatcasecmp((string) ($a['class_name'] ?? ''), (string) ($b['class_name'] ?? ''));
			if ($cmp !== 0) {
				return $cmp;
			}
			$cmp = strnatcasecmp((string) ($a['photo_no'] ?? ''), (string) ($b['photo_no'] ?? ''));
			if ($cmp !== 0) {
				return $cmp;
			}
			$cmp = strnatcasecmp($this->photoSummarySizeLabel($a), $this->photoSummarySizeLabel($b));
			if ($cmp !== 0) {
				return $cmp;
			}

			return $this->photoSummaryFinishRank($a['spec_type'] ?? $a['spec_name'] ?? '')
				<=> $this->photoSummaryFinishRank($b['spec_type'] ?? $b['spec_name'] ?? '');
		});

		$groups = [];
		foreach ($rows as $row) {
			$key = ($row['school_id'] ?? 0) . '_' . ($row['class_name'] ?? '');
			if (!isset($groups[$key])) {
				$groups[$key] = [
					'school_name'    => $row['school_name'] ?? '-',
					'class_name'     => $row['class_name'] ?? '-',
					'total_quantity' => 0,
					'items'          => [],
				];
			}
			$groups[$key]['total_quantity'] += (int) ($row['total_quantity'] ?? 0);
			$groups[$key]['items'][] = [
				'photo_no'       => $row['photo_no'] ?? '-',
				'spec_name'      => $this->photoSummaryGradeSpec($row),
				'unit_price'     => (float) ($row['unit_price'] ?? 0),
				'total_quantity' => (int) ($row['total_quantity'] ?? 0),
			];
		}

		return array_values($groups);
	}

	protected function photoSummarySizeLabel(array $row): string
	{
		$size = $this->normalizePhotoSummarySize((string) ($row['spec_size'] ?? ''));
		if ($size !== '') {
			return $size;
		}

		$name = trim((string) ($row['spec_name'] ?? ''));
		if (preg_match('/(\d+\s*[rR])/u', $name, $matches)) {
			return strtoupper(preg_replace('/\s+/', '', $matches[1]));
		}

		return $name !== '' ? $name : '-';
	}

	protected function photoSummaryTypeLabel(array $row): string
	{
		$type = trim((string) ($row['spec_type'] ?? ''));
		if ($type !== '' && $type !== '-') {
			return $type;
		}

		$name = (string) ($row['spec_name'] ?? '');
		foreach (['基本', '裱卡', '過膠'] as $label) {
			if (mb_strpos($name, $label) !== false) {
				return $label;
			}
		}

		return $name !== '' ? $name : '-';
	}

	/**
	 * 按學校、相片編號、尺寸、類型排序。
	 * 按學校的 TOTAL 分組是相片編號 + 尺寸，不含班別，也不按類型拆開。
	 * 該尺寸最後一行顯示基本、裱卡、過膠的數量合計。
	 */
	protected function arrangePhotoSummaryRows(array $rows, bool $ignoreClass = false): array
	{
		usort($rows, function ($a, $b) use ($ignoreClass) {
			$cmp = strcmp((string) ($a['school_name'] ?? ''), (string) ($b['school_name'] ?? ''));
			if ($cmp !== 0) {
				return $cmp;
			}
			$feeA = !empty($a['is_package_fee']) ? 1 : 0;
			$feeB = !empty($b['is_package_fee']) ? 1 : 0;
			if ($feeA !== $feeB) {
				return $feeA <=> $feeB;
			}
			$cmp = strnatcasecmp((string) ($a['photo_no'] ?? ''), (string) ($b['photo_no'] ?? ''));
			if ($cmp !== 0) {
				return $cmp;
			}
			if (!$ignoreClass) {
				$cmp = strnatcasecmp((string) ($a['class_name'] ?? ''), (string) ($b['class_name'] ?? ''));
				if ($cmp !== 0) {
					return $cmp;
				}
			}
			$cmp = strnatcasecmp($this->photoSummarySizeLabel($a), $this->photoSummarySizeLabel($b));
			if ($cmp !== 0) {
				return $cmp;
			}

			return $this->photoSummaryFinishRank($a['spec_type'] ?? $a['spec_name'] ?? '')
				<=> $this->photoSummaryFinishRank($b['spec_type'] ?? $b['spec_name'] ?? '');
		});

		$count = count($rows);
		$groupIndex = -1;
		$i = 0;
		while ($i < $count) {
			$size = $this->photoSummarySizeLabel($rows[$i]);
			$type = $ignoreClass ? '' : $this->photoSummaryTypeLabel($rows[$i]);
			$key = ($rows[$i]['school_name'] ?? '') . '|' . ($rows[$i]['photo_no'] ?? '') . '|'
				. ($ignoreClass ? '' : ($rows[$i]['class_name'] ?? '')) . '|' . $size . '|' . $type;
			$qty = 0;
			$j = $i;
			while ($j < $count) {
				$sizeJ = $this->photoSummarySizeLabel($rows[$j]);
				$typeJ = $ignoreClass ? '' : $this->photoSummaryTypeLabel($rows[$j]);
				$keyJ = ($rows[$j]['school_name'] ?? '') . '|' . ($rows[$j]['photo_no'] ?? '') . '|'
					. ($ignoreClass ? '' : ($rows[$j]['class_name'] ?? '')) . '|' . $sizeJ . '|' . $typeJ;
				if ($keyJ !== $key) {
					break;
				}
				$qty += (int) ($rows[$j]['total_quantity'] ?? 0);
				$j++;
			}
			$groupIndex++;
			for ($k = $i; $k < $j; $k++) {
				$rows[$k]['size_label'] = $size;
				$rows[$k]['type_label'] = $this->photoSummaryTypeLabel($rows[$k]);
				$rows[$k]['group_shade'] = ($groupIndex % 2) === 1;
				$rows[$k]['group_total'] = ($k === $j - 1) ? $qty : null;
			}
			$i = $j;
		}

		return $rows;
	}

	/**
	 * order_items 未必已有套餐拆分欄位，只選資料表裡存在的欄位。
	 */
	protected function customReportItemSelect($db): string
	{
		$fields = array_flip($db->getFieldNames('order_items'));
		$columns = [
			'oi.order_id',
			'oi.photo_id',
			'oi.spec_name',
			'oi.unit_price',
			'oi.quantity',
			'oi.subtotal',
		];
		foreach (['package_name', 'package_item_name', 'charge_kind', 'package_id'] as $field) {
			if (isset($fields[$field])) {
				$columns[] = 'oi.' . $field;
			}
		}
		$columns[] = 'p.photo_no';
		$columns[] = 'p.class_name as photo_class_name';
		$columns[] = 'p.title as photo_title';
		$columns[] = 'ps.size as spec_size';
		$columns[] = 'ps.type as spec_type';

		return implode(', ', $columns);
	}

	protected function customSpecSize(array $item): string
	{
		$size = trim((string) ($item['spec_size'] ?? ''));
		if ($size !== '' && $size !== '-') {
			return $size;
		}

		$name = trim((string) ($item['spec_name'] ?? ''));
		if (preg_match('/(\d+\s*[rR])/u', $name, $matches)) {
			return strtoupper(preg_replace('/\s+/', '', $matches[1]));
		}

		return '';
	}

	protected function customSpecLabel(array $item): string
	{
		$size = $this->customSpecSize($item);
		$type = trim((string) ($item['spec_type'] ?? ''));
		$name = trim((string) ($item['spec_name'] ?? ''));

		if ($type === '' || $type === '-') {
			$type = '';
			foreach (['基本', '過膠', '裱卡'] as $label) {
				if (mb_strpos($name, $label) !== false) {
					$type = $label;
					break;
				}
			}
		}

		if ($size !== '' && $type !== '') {
			return $size . ' ' . $type;
		}
		if ($name !== '') {
			return $name;
		}

		return trim($size . ' ' . $type) !== '' ? trim($size . ' ' . $type) : '-';
	}

	/**
	 * 同一相片先按尺寸，每個尺寸內都是基本、過膠、裱卡。
	 */
	protected function sortCustomReportItems(array $items): array
	{
		helper('photo');
		usort($items, function ($a, $b) {
			$photo = strnatcasecmp((string) ($a['photo_no'] ?? ''), (string) ($b['photo_no'] ?? ''));
			if ($photo !== 0) {
				return $photo;
			}
			$size = strnatcasecmp($this->customSpecSize($a), $this->customSpecSize($b));
			if ($size !== 0) {
				return $size;
			}

			return spec_finish_rank(($a['spec_type'] ?? '') !== '' ? $a['spec_type'] : ($a['spec_name'] ?? ''))
				<=> spec_finish_rank(($b['spec_type'] ?? '') !== '' ? $b['spec_type'] : ($b['spec_name'] ?? ''));
		});

		foreach ($items as &$item) {
			$item['spec_label'] = $this->customSpecLabel($item);
		}
		unset($item);

		return $items;
	}

	protected function customExportCell(array $order, ?array $item, string $colKey, array $statusLabels, array $paymentLabels, bool $csv)
	{
		switch ($colKey) {
			case 'order_no':
				return $order['order_no'];
			case 'school_name':
				return $order['school_name'] ?? '-';
			case 'class_name':
				return $order['class_name'] ?? '-';
			case 'student_no':
				return $order['student_no'] ?? '-';
			case 'student_name':
				return $order['student_name'] ?? '-';
			case 'total_amount':
				return $csv ? number_format($order['total_amount'], 2, '.', '') : $order['total_amount'];
			case 'paid_amount':
				return $csv ? number_format($order['paid_amount'] ?? 0, 2, '.', '') : ($order['paid_amount'] ?? 0);
			case 'pending_amount':
				return $csv ? number_format($order['pending_amount'], 2, '.', '') : $order['pending_amount'];
			case 'status':
				return $statusLabels[$order['status']] ?? $order['status'];
			case 'payment_method':
				return $paymentLabels[$order['payment_method']] ?? $order['payment_method'];
			case 'created_at':
				return date('Y-m-d H:i', strtotime($order['created_at']));
			case 'photo_no':
				return $item['photo_no'] ?? '';
			case 'spec_label':
				return $item['spec_label'] ?? '';
			case 'item_qty':
				return $item['quantity'] ?? '';
		}

		return '';
	}

	// ============================================================
	// 匯出相片數量整合表
	// ============================================================
	protected function exportPhotoSummary($schoolId, $dateFrom, $dateTo, $format = 'excel')
	{
		// ✅ 讀取檢視類型
		$viewBy = $this->request->getGet('view_by') ?? 'school';  

		$orderItemModel = new OrderItemModel();
		$statuses = ['paid', 'processing', 'completed'];
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$items = $orderItemModel->getShippingReport($schoolId, $statuses, $dateFrom, $dateTo, $paymentMethod, true);

		if (empty($items)) {
			return redirect()->back()->with('error', '沒有數據可匯出');
		}

		$schoolModel = new SchoolModel();
		$school = $schoolId ? $schoolModel->find($schoolId) : null;
		$schoolName = $school['name'] ?? '全部學校';

		// ============================================================
		// 1. 明細（按學校+相片+班別+規格+單價）
		// ============================================================
		$detailRows = $this->buildPhotoSummaryDetailRows($items);
		$schoolRows = $this->collapseGradePhotosForSchool($detailRows);
		$byGrade = $this->buildGradePhotoGroups($detailRows);
		if ($viewBy === 'grade' && $byGrade === []) {
			return redirect()->back()->with('error', '沒有級相數據可匯出');
		}

		// ============================================================
		// 2. 按規格彙總
		// ============================================================
		$bySpec = [];
		foreach ($detailRows as $row) {
			$key = $row['spec_id'] . '_' . $row['unit_price'];
			if (!isset($bySpec[$key])) {
				$bySpec[$key] = [
					'spec_name'      => $row['spec_name'],
					'spec_type'      => $row['spec_type'],
					'unit_price'     => $row['unit_price'],
					'total_quantity' => 0,
					'total_amount'   => 0,
					'schools'        => [],
				];
			}
			$bySpec[$key]['total_quantity'] += $row['total_quantity'];
			$bySpec[$key]['total_amount']   += $row['total_amount'];

			$schoolKey = $row['school_id'];
			if (!isset($bySpec[$key]['schools'][$schoolKey])) {
				$bySpec[$key]['schools'][$schoolKey] = [
					'school_name'    => $row['school_name'],
					'total_quantity' => 0,
				];
			}
			$bySpec[$key]['schools'][$schoolKey]['total_quantity'] += $row['total_quantity'];
		}
		$bySpec = array_values($bySpec);
		usort($bySpec, fn($a, $b) => strcmp($a['spec_name'], $b['spec_name']));

		// ============================================================
		// 3. 按班別彙總
		// ============================================================
		$byClass = [];
		foreach ($detailRows as $row) {
			$key = $row['school_id'] . '_' . $row['class_name'];
			if (!isset($byClass[$key])) {
				$byClass[$key] = [
					'school_name'    => $row['school_name'],
					'class_name'     => $row['class_name'],
					'total_quantity' => 0,
					'total_amount'   => 0,
					'items'          => [],
				];
			}
			$byClass[$key]['total_quantity'] += $row['total_quantity'];
			$byClass[$key]['total_amount']   += $row['total_amount'];

			$byClass[$key]['items'][] = [
				'photo_no'       => $row['photo_no'],
				'spec_name'      => $this->photoSummarySpecText($row),
				'unit_price'     => $row['unit_price'],
				'total_quantity' => $row['total_quantity'],
				'total_amount'   => $row['total_amount'],
			];
		}
		$byClass = array_values($byClass);
		usort($byClass, function($a, $b) {
			$cmp = strcmp($a['school_name'], $b['school_name']);
			if ($cmp !== 0) return $cmp;
			return strcmp($a['class_name'], $b['class_name']);
		});

		// ============================================================
		// 4. 根據 view_by 決定匯出內容
		// ============================================================
		$totalQty    = array_sum(array_column($detailRows, 'total_quantity'));
		$totalAmount = array_sum(array_column($detailRows, 'total_amount'));
		if ($viewBy === 'grade') {
			$totalQty = array_sum(array_column($byGrade, 'total_quantity'));
			$totalAmount = 0;
		}

		// ✅ 檔名加入檢視類型與學校
		$viewSuffix = [
			'school' => '_按學校',
			'spec'   => '_按規格',
			'class'  => '_按班別',
			'grade'  => '_按級相',
		][$viewBy] ?? '';

		$dateSuffix = ($dateFrom && $dateTo)
			? '_' . str_replace('-', '', $dateFrom) . '_' . str_replace('-', '', $dateTo)
			: '';

		// ============================================================
		// 5. CSV 匯出
		// ============================================================
		if ($format === 'csv') {
			$filename = '相片數量整合表_' . $schoolName . $viewSuffix . $dateSuffix . '_' . date('Ymd_His') . '.csv';

			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $filename . '"');
			header('Pragma: no-cache');
			header('Expires: 0');
			echo "\xEF\xBB\xBF";

			$output = fopen('php://output', 'w');

			if ($viewBy === 'school') {
				fputcsv($output, ['學校', '相片編號', '尺寸', '類型', '單價', '數量', '金額', 'TOTAL']);
				foreach ($schoolRows as $row) {
					fputcsv($output, [
						$row['school_name'],
						$row['photo_no'],
						$row['size_label'] ?? '',
						$row['type_label'] ?? '',
						number_format($row['unit_price'], 2, '.', ''),
						number_format($row['total_quantity'], 2, '.', ''),
						number_format($row['total_amount'], 2, '.', ''),
						$row['group_total'] === null ? '' : number_format($row['group_total'], 2, '.', ''),
					]);
				}
				fputcsv($output, ['', '', '', '', '總計', number_format($totalQty, 2, '.', ''), number_format($totalAmount, 2, '.', ''), number_format($totalQty, 2, '.', '')]);

			} elseif ($viewBy === 'spec') {
				// 按規格彙總
				fputcsv($output, ['規格', '類型', '單價', '總數量', '總金額', '學校分佈']);
				foreach ($bySpec as $spec) {
					$schoolParts = [];
					foreach ($spec['schools'] as $s) {
						$schoolParts[] = $s['school_name'] . ' (' . $s['total_quantity'] . ')';
					}
					fputcsv($output, [
						$spec['spec_name'],
						$spec['spec_type'],
						number_format($spec['unit_price'], 2, '.', ''),
						$spec['total_quantity'],
						number_format($spec['total_amount'], 2, '.', ''),
						implode('、', $schoolParts),
					]);
				}
				fputcsv($output, ['總計', '', '', $totalQty, number_format($totalAmount, 2, '.', ''), '']);

			} elseif ($viewBy === 'grade') {
				fputcsv($output, ['班別', '相片編號', '規格', '數量']);
				foreach ($byGrade as $cls) {
					$first = true;
					foreach ($cls['items'] as $item) {
						fputcsv($output, [
							$first ? $cls['class_name'] : '',
							$item['photo_no'],
							$item['spec_name'],
							$item['total_quantity'],
						]);
						$first = false;
					}
				}
				fputcsv($output, ['總計', '', '', $totalQty]);

			} else { // class
				// 按班別
				fputcsv($output, ['學校', '班別', '相片編號', '規格', '單價', '數量']);
				foreach ($byClass as $cls) {
					// 班別標題列
					fputcsv($output, [
						$cls['school_name'],
						$cls['class_name'] . '（共 ' . $cls['total_quantity'] . ' 張）',
						'', '', '', ''
					]);
					foreach ($cls['items'] as $item) {
						fputcsv($output, [
							'', '',
							$item['photo_no'],
							$item['spec_name'],
							number_format($item['unit_price'], 2, '.', ''),
							$item['total_quantity'],
						]);
					}
				}
				fputcsv($output, ['', '', '', '總計', '', $totalQty]);
			}

			fclose($output);
			exit;
		}

		// ============================================================
		// 6. Excel 匯出
		// ============================================================
		require_once ROOTPATH . 'vendor/autoload.php';
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		$viewLabel = [
			'school' => '按學校（明細）',
			'spec'   => '按規格（全公司採購彙總）',
			'class'  => '按班別（分班裝袋）',
			'grade'  => '按級相（分班）',
		][$viewBy] ?? '按學校';

		$titleSpan = $viewBy === 'grade' ? 'D' : 'H';

		// ---- 標題 ----
		$sheet->setCellValue('A1', '相片數量整合表 — ' . $viewLabel);
		$sheet->mergeCells('A1:' . $titleSpan . '1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A2', '學校: ' . $schoolName);
		$sheet->mergeCells('A2:' . $titleSpan . '2');
		$sheet->getStyle('A2')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A3', '匯出日期: ' . date('Y-m-d H:i:s'));
		$sheet->mergeCells('A3:' . $titleSpan . '3');
		$sheet->getStyle('A3')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$row = 5;

		if ($viewBy === 'school') {
			// ============================================================
			// 按學校明細
			// ============================================================
			$headers = ['學校', '相片編號', '尺寸', '類型', '單價', '數量', '金額', 'TOTAL'];
			$cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
			$headerRow = $row;
			foreach ($headers as $i => $h) {
				$col = $cols[$i];
				$sheet->setCellValue($col . $row, $h);
				$sheet->getStyle($col . $row)->getFont()->setBold(true);
				$sheet->getStyle($col . $row)->getAlignment()
					  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle($col . $row)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFF2D1');
			}
			$row++;

			foreach ($schoolRows as $r) {
				$sheet->setCellValue('A' . $row, $r['school_name']);
				$sheet->setCellValue('B' . $row, $r['photo_no']);
				$sheet->setCellValue('C' . $row, $r['size_label'] ?? '');
				$sheet->setCellValue('D' . $row, $r['type_label'] ?? '');
				$sheet->setCellValue('E' . $row, $r['unit_price']);
				$sheet->setCellValue('F' . $row, $r['total_quantity']);
				$sheet->setCellValue('G' . $row, $r['total_amount']);
				if ($r['group_total'] !== null) {
					$sheet->setCellValue('H' . $row, $r['group_total']);
				}
				$sheet->getStyle('B' . $row . ':D' . $row)
					  ->getAlignment()
					  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle('E' . $row . ':H' . $row)
					  ->getAlignment()
					  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
				$sheet->getStyle('E' . $row . ':H' . $row)
					  ->getNumberFormat()->setFormatCode('#,##0.00');
				if (!empty($r['group_shade'])) {
					$sheet->getStyle('A' . $row . ':H' . $row)->getFill()
						  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
						  ->getStartColor()->setARGB('FFD9D9D9');
				}
				$row++;
			}

			$sheet->setCellValue('E' . $row, '總計');
			$sheet->setCellValue('F' . $row, $totalQty);
			$sheet->setCellValue('G' . $row, $totalAmount);
			$sheet->setCellValue('H' . $row, $totalQty);
			$sheet->getStyle('E' . $row . ':H' . $row)
				  ->getNumberFormat()->setFormatCode('#,##0.00');
			$sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setBold(true);
			$sheet->getStyle('A' . $row . ':H' . $row)->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFE8D8');

			$sheet->getStyle('A' . $headerRow . ':H' . $row)->getBorders()->getAllBorders()
				  ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
				  ->getColor()->setARGB('FFB0B0B0');

		} elseif ($viewBy === 'spec') {
			// ============================================================
			// 按規格彙總
			// ============================================================
			$headers = ['規格', '類型', '單價', '總數量', '總金額', '學校分佈'];
			$cols = ['A', 'B', 'C', 'D', 'E', 'F'];
			foreach ($headers as $i => $h) {
				$col = $cols[$i];
				$sheet->setCellValue($col . $row, $h);
				$sheet->getStyle($col . $row)->getFont()->setBold(true);
				$sheet->getStyle($col . $row)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFF2D1');
			}
			$row++;

			foreach ($bySpec as $spec) {
				$sheet->setCellValue('A' . $row, $spec['spec_name']);
				$sheet->setCellValue('B' . $row, $spec['spec_type']);
				$sheet->setCellValue('C' . $row, $spec['unit_price']);
				$sheet->setCellValue('D' . $row, $spec['total_quantity']);
				$sheet->setCellValue('E' . $row, $spec['total_amount']);

				$schoolParts = [];
				foreach ($spec['schools'] as $s) {
					$schoolParts[] = $s['school_name'] . ' (' . $s['total_quantity'] . ')';
				}
				$sheet->setCellValue('F' . $row, implode('、', $schoolParts));

				$sheet->getStyle('C' . $row . ':E' . $row)
					  ->getAlignment()
					  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
				$sheet->getStyle('C' . $row . ':E' . $row)
					  ->getNumberFormat()->setFormatCode('#,##0.00');
				$row++;
			}

			$sheet->setCellValue('C' . $row, '總計');
			$sheet->setCellValue('D' . $row, $totalQty);
			$sheet->setCellValue('E' . $row, $totalAmount);
			$sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
			$sheet->getStyle('A' . $row . ':F' . $row)->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFE8D8');

		} elseif ($viewBy === 'grade') {
			$headers = ['班別', '相片編號', '規格', '數量'];
			$cols = ['A', 'B', 'C', 'D'];
			$headerRow = $row;
			foreach ($headers as $i => $h) {
				$col = $cols[$i];
				$sheet->setCellValue($col . $row, $h);
				$sheet->getStyle($col . $row)->getFont()->setBold(true);
				$sheet->getStyle($col . $row)->getAlignment()
					  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle($col . $row)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFF2D1');
			}
			$row++;

			$groupIndex = 0;
			foreach ($byGrade as $cls) {
				$start = $row;
				$count = count($cls['items']);
				foreach ($cls['items'] as $item) {
					$sheet->setCellValue('B' . $row, $item['photo_no']);
					$sheet->setCellValue('C' . $row, $item['spec_name']);
					$sheet->setCellValue('D' . $row, $item['total_quantity']);
					$sheet->getStyle('B' . $row . ':C' . $row)
						  ->getAlignment()
						  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('D' . $row)
						  ->getAlignment()
						  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
					if ($groupIndex % 2 === 1) {
						$sheet->getStyle('A' . $row . ':D' . $row)->getFill()
							  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
							  ->getStartColor()->setARGB('FFD9D9D9');
					}
					$row++;
				}
				if ($count > 0) {
					$sheet->setCellValue('A' . $start, $cls['class_name']);
					if ($count > 1) {
						$sheet->mergeCells('A' . $start . ':A' . ($start + $count - 1));
					}
					$sheet->getStyle('A' . $start)->getAlignment()
						  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
						  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
					$sheet->getStyle('A' . $start)->getFont()->setBold(true);
				}
				$groupIndex++;
			}

			$sheet->setCellValue('C' . $row, '總計');
			$sheet->setCellValue('D' . $row, $totalQty);
			$sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
			$sheet->getStyle('A' . $row . ':D' . $row)->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFE8D8');
			$sheet->getStyle('A' . $headerRow . ':D' . $row)->getBorders()->getAllBorders()
				  ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
				  ->getColor()->setARGB('FFB0B0B0');

		} else { // class
			// ============================================================
			// 按班別
			// ============================================================
			foreach ($byClass as $cls) {
				// 班別標題
				$sheet->setCellValue('A' . $row, $cls['school_name'] . ' — ' . $cls['class_name'] . '（共 ' . $cls['total_quantity'] . ' 張）');
				$sheet->mergeCells('A' . $row . ':E' . $row);
				$sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(13);
				$sheet->getStyle('A' . $row)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFE8D8');
				$row++;

				// 表頭
				$sheet->setCellValue('A' . $row, '相片編號');
				$sheet->setCellValue('B' . $row, '規格');
				$sheet->setCellValue('C' . $row, '單價');
				$sheet->setCellValue('D' . $row, '數量');
				$sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
				$row++;

				foreach ($cls['items'] as $item) {
					$sheet->setCellValue('A' . $row, $item['photo_no']);
					$sheet->setCellValue('B' . $row, $item['spec_name']);
					$sheet->setCellValue('C' . $row, $item['unit_price']);
					$sheet->setCellValue('D' . $row, $item['total_quantity']);
					$sheet->getStyle('C' . $row . ':D' . $row)
						  ->getAlignment()
						  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
					$row++;
				}
				$row++; // 空行
			}

			// 總結
			$sheet->setCellValue('A' . $row, '全公司總計');
			$sheet->setCellValue('D' . $row, $totalQty);
			$sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
			$sheet->getStyle('A' . $row . ':D' . $row)->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFE8D8');
		}

		foreach (range('A', $viewBy === 'grade' ? 'D' : 'H') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		$filename = '相片數量整合表_' . $schoolName . $viewSuffix . $dateSuffix . '_' . date('Ymd') . '.xlsx';

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	// ============================================================
	// 匯出財務統計
	// ============================================================
	protected function exportFinancial($schoolId, $dateFrom, $dateTo, $format = 'excel')
	{
		// ============================================================
		// 1. ✅ 接收所有篩選條件
		// ============================================================
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');

		$orderModel   = new OrderModel();
		$schoolModel  = new SchoolModel();
		$studentModel = new StudentModel();

		// ============================================================
		// 2. ✅ 取得 KPay 手續費率
		// ============================================================
		$kpayFeeRate = (float) setting('kpay_fee_rate', '0.025');

		// ============================================================
		// 3. 查詢訂單（含所有篩選）
		// ============================================================
		$builder = $orderModel
			->where('created_at >=', $dateFrom . ' 00:00:00')
			->where('created_at <=', $dateTo . ' 23:59:59');

		// ✅ 學校篩選
		if ($schoolId) {
			$studentIds = $studentModel->where('school_id', $schoolId)->findColumn('id');
			if ($studentIds) {
				$builder->whereIn('student_id', $studentIds);
			} else {
				$builder->where('student_id', 0);
			}
		}

		// ✅ 付款方式篩選
		if ($paymentMethod) {
			$builder->where('payment_method', $paymentMethod);
		}

		// ✅ 狀態篩選
		if ($status) {
			$builder->where('status', $status);
		}

		$orders = $builder->orderBy('created_at', 'DESC')->findAll();

		if (empty($orders)) {
			return redirect()
				->to('/admin/reports/financial?school_id=' . $schoolId)
				->with('error', '沒有符合條件的訂單資料可匯出');
		}

		// ============================================================
		// 4. ✅ 一次查詢學生 + 學校（避免 N+1）
		// ============================================================
		$studentIds = array_unique(array_column($orders, 'student_id'));
		$studentsMap = [];
		$schoolsMap  = [];

		if (!empty($studentIds)) {
			$studentList = $studentModel->whereIn('id', $studentIds)->findAll();
			foreach ($studentList as $s) {
				$studentsMap[$s['id']] = $s;
			}

			$schoolIds = array_unique(array_column($studentList, 'school_id'));
			if (!empty($schoolIds)) {
				$schoolList = $schoolModel->whereIn('id', $schoolIds)->findAll();
				foreach ($schoolList as $sc) {
					$schoolsMap[$sc['id']] = $sc['name'];
				}
			}
		}

		// ============================================================
		// 5. ✅ 組合訂單資料（補上手續費、淨額）
		// ============================================================
		$statusLabels  = OrderModel::getStatusLabels();
		$paymentLabels = OrderModel::getPaymentLabels();

		// ✅ 統計用變數
		$grandTotalAmount  = 0;
		$grandTotalPaid    = 0;
		$grandTotalPending = 0;
		$grandTotalFee     = 0;
		$grandTotalNet     = 0;

		foreach ($orders as &$order) {
			$student = $studentsMap[$order['student_id']] ?? null;

			$order['student_name'] = $student['name'] ?? '-';
			$order['class_name']   = $student['class_name'] ?? '-';
			$order['student_no']   = $student['student_no'] ?? '-';
			$order['school_name']  = $student
				? ($schoolsMap[$student['school_id']] ?? '-')
				: '-';

			$paidAmount    = (float)($order['paid_amount'] ?? 0);
			$pendingAmount = (float)$order['total_amount'] - $paidAmount;

			$order['pending_amount'] = $pendingAmount;

			// ✅ 計算這筆訂單的 KPay 手續費
			$orderFee = 0;
			if (($order['payment_method'] ?? '') === 'kpay' && $paidAmount > 0) {
				$orderFee = $paidAmount * $kpayFeeRate;
			}
			$order['kpay_fee'] = $orderFee;
			$order['net_amount'] = $paidAmount - $orderFee;

			// ✅ 累加總計
			$grandTotalAmount  += (float)$order['total_amount'];
			$grandTotalPaid    += $paidAmount;
			$grandTotalPending += $pendingAmount;
			$grandTotalFee     += $orderFee;
			$grandTotalNet     += $order['net_amount'];
		}
		unset($order);

		// ============================================================
		// 6. 學校名稱（用於檔名與標題）
		// ============================================================
		$school = $schoolId ? $schoolModel->find($schoolId) : null;
		$schoolName = $school['name'] ?? '全部學校';

		// ============================================================
		// 7. CSV 格式
		// ============================================================
		if ($format === 'csv') {
			$filename = '財務統計_' . $schoolName . '_' . date('Ymd_His') . '.csv';

			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $filename . '"');
			header('Pragma: no-cache');
			header('Expires: 0');

			// UTF-8 BOM
			echo "\xEF\xBB\xBF";

			$output = fopen('php://output', 'w');

			// ✅ 表頭（加入「KPay手續費」「淨額」）
			fputcsv($output, [
				'訂單編號', '學校', '班別', '班號', '姓名',
				'金額', '已付款', 'KPay手續費', '淨額', '待付款',
				'狀態', '付款方式', '日期'
			]);

			foreach ($orders as $order) {
				$feeDisplay = $order['kpay_fee'] > 0
					? '-' . number_format($order['kpay_fee'], 2, '.', '')
					: '';

				fputcsv($output, [
					$order['order_no'],
					$order['school_name'],
					$order['class_name'],
					$order['student_no'],
					$order['student_name'],
					number_format($order['total_amount'], 2, '.', ''),
					number_format($order['paid_amount'] ?? 0, 2, '.', ''),
					$feeDisplay,                                                              // ✅
					number_format($order['net_amount'], 2, '.', ''),                          // ✅
					number_format($order['pending_amount'], 2, '.', ''),
					$statusLabels[$order['status']] ?? $order['status'],
					$paymentLabels[$order['payment_method']] ?? $order['payment_method'],
					date('Y-m-d H:i', strtotime($order['created_at'])),
				]);
			}

			// ✅ 總計行
			fputcsv($output, [
				'', '', '', '', '總計',
				number_format($grandTotalAmount, 2, '.', ''),
				number_format($grandTotalPaid, 2, '.', ''),
				'-' . number_format($grandTotalFee, 2, '.', ''),                              // ✅
				number_format($grandTotalNet, 2, '.', ''),                                    // ✅
				number_format($grandTotalPending, 2, '.', ''),
				'', '', ''
			]);

			fclose($output);
			exit;
		}

		// ============================================================
		// 8. Excel 格式
		// ============================================================
		require_once ROOTPATH . 'vendor/autoload.php';

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// ---- 標題 ----
		$sheet->setCellValue('A1', '財務統計報表');
		$sheet->mergeCells('A1:M1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// ✅ 日期範圍 + 篩選條件
		$dateRangeText = '日期範圍: ' . ($dateFrom ?: '不限') . ' 至 ' . ($dateTo ?: '不限');
		if ($schoolId) {
			$dateRangeText .= ' | 學校: ' . $schoolName;
		}
		if ($paymentMethod) {
			$dateRangeText .= ' | 付款方式: ' . ($paymentLabels[$paymentMethod] ?? $paymentMethod);
		}
		if ($status) {
			$dateRangeText .= ' | 狀態: ' . ($statusLabels[$status] ?? $status);
		}
		$dateRangeText .= ' | KPay手續費率: ' . number_format($kpayFeeRate * 100, 2) . '%';

		$sheet->setCellValue('A2', $dateRangeText);
		$sheet->mergeCells('A2:M2');
		$sheet->getStyle('A2')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A3', '匯出日期: ' . date('Y-m-d H:i:s') . ' | 共 ' . count($orders) . ' 筆訂單');
		$sheet->mergeCells('A3:M3');
		$sheet->getStyle('A3')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// ---- 表頭（13 欄，含 KPay手續費 + 淨額）----
		$headers = [
			'訂單編號', '學校', '班別', '班號', '姓名',
			'金額', '已付款', 'KPay手續費', '淨額', '待付款',
			'狀態', '付款方式', '日期'
		];
		$cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];

		foreach ($headers as $i => $header) {
			$col = $cols[$i];
			$sheet->setCellValue($col . '5', $header);
			$sheet->getStyle($col . '5')->getFont()->setBold(true);
			$sheet->getStyle($col . '5')->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFF2D1');
			$sheet->getStyle($col . '5')->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		}

		// ---- 資料列 ----
		$row = 6;

		foreach ($orders as $order) {
			$feeValue = $order['kpay_fee'] > 0 ? -$order['kpay_fee'] : 0;

			$sheet->setCellValue('A' . $row, $order['order_no']);
			$sheet->setCellValue('B' . $row, $order['school_name']);
			$sheet->setCellValue('C' . $row, $order['class_name']);
			$sheet->setCellValue('D' . $row, $order['student_no']);
			$sheet->setCellValue('E' . $row, $order['student_name']);
			$sheet->setCellValue('F' . $row, $order['total_amount']);
			$sheet->setCellValue('G' . $row, $order['paid_amount'] ?? 0);
			$sheet->setCellValue('H' . $row, $feeValue);                              // ✅
			$sheet->setCellValue('I' . $row, $order['net_amount']);                   // ✅
			$sheet->setCellValue('J' . $row, $order['pending_amount']);
			$sheet->setCellValue('K' . $row, $statusLabels[$order['status']] ?? $order['status']);
			$sheet->setCellValue('L' . $row, $paymentLabels[$order['payment_method']] ?? $order['payment_method']);
			$sheet->setCellValue('M' . $row, date('Y-m-d H:i', strtotime($order['created_at'])));

			// 金額欄位靠右 + 千分位 + 負號格式
			$sheet->getStyle('F' . $row . ':J' . $row)
				  ->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
			$sheet->getStyle('F' . $row . ':J' . $row)
				  ->getNumberFormat()
				  ->setFormatCode('#,##0.00;-#,##0.00');

			// KPay手續費欄位顏色（紫色）
			if ($order['kpay_fee'] > 0) {
				$sheet->getStyle('H' . $row)->getFont()->getColor()->setARGB('FF8B5CF6');
			}

			// 淨額欄位顏色（藍色）
			$sheet->getStyle('I' . $row)->getFont()->getColor()->setARGB('FF0EA5E9');
			$sheet->getStyle('I' . $row)->getFont()->setBold(true);

			$row++;
		}

		// ---- 總計行 ----
		if ($row > 6) {
			$sheet->setCellValue('E' . $row, '總計');
			$sheet->setCellValue('F' . $row, $grandTotalAmount);
			$sheet->setCellValue('G' . $row, $grandTotalPaid);
			$sheet->setCellValue('H' . $row, -$grandTotalFee);                        // ✅
			$sheet->setCellValue('I' . $row, $grandTotalNet);                         // ✅
			$sheet->setCellValue('J' . $row, $grandTotalPending);

			$sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setBold(true);
			$sheet->getStyle('A' . $row . ':M' . $row)->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFE8D8');

			$sheet->getStyle('F' . $row . ':J' . $row)
				  ->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
			$sheet->getStyle('F' . $row . ':J' . $row)
				  ->getNumberFormat()
				  ->setFormatCode('#,##0.00;-#,##0.00');

			// 總計手續費顏色
			$sheet->getStyle('H' . $row)->getFont()->getColor()->setARGB('FF8B5CF6');
			// 總計淨額顏色
			$sheet->getStyle('I' . $row)->getFont()->getColor()->setARGB('FF0EA5E9');
		}

		// ---- 自動欄寬 ----
		foreach (range('A', 'M') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		// ---- 輸出 ----
		$dateSuffix = ($dateFrom && $dateTo)
			? '_' . str_replace('-', '', $dateFrom) . '_' . str_replace('-', '', $dateTo)
			: '';

		$filename = '財務統計_' . $schoolName . $dateSuffix . '_' . date('Ymd') . '.xlsx';

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	// ============================================================
	// 匯出自定義報表
	// ============================================================
	protected function exportCustom($format = 'excel')
	{
		// ============================================================
		// 1. 篩選條件
		// ============================================================
		$schoolId      = $this->getFilter('school_id', 'reports');
		$class         = $this->getFilter('class', 'reports');
		$paymentMethod = $this->getFilter('payment_method', 'reports');
		$status        = $this->getFilter('status', 'reports');
		$dateFrom      = $this->getFilter('date_from', 'reports');
		$dateTo        = $this->getFilter('date_to', 'reports');
		$search        = $this->getFilter('search', 'reports');
		$hideUnpaid    = $this->getFilter('hide_unpaid', 'reports') === '1' ? '1' : '';

		// ============================================================
		// 2. ✅ 讀取 columns 參數
		// ============================================================
		$defaultColumns = [
			'order_no', 'school_name', 'class_name', 'student_no',
			'student_name', 'total_amount', 'paid_amount', 'pending_amount',
			'status', 'payment_method', 'created_at'
		];

		$columnsParam = $this->request->getGet('columns');
		if (is_string($columnsParam) && !empty($columnsParam)) {
			$selectedColumns = array_map('trim', explode(',', $columnsParam));
		} elseif (is_array($columnsParam) && !empty($columnsParam)) {
			$selectedColumns = $columnsParam;
		} else {
			$selectedColumns = $defaultColumns;
		}

		$validColumns = array_merge($defaultColumns, ['items']);
		$selectedColumns = array_values(array_intersect($selectedColumns, $validColumns));
		if (empty($selectedColumns)) $selectedColumns = $defaultColumns;

		// ============================================================
		// 3. 查詢訂單
		// ============================================================
		$db = \Config\Database::connect();
		$builder = $db->table('orders o')
					  ->select('o.id, o.order_no, o.total_amount, o.paid_amount, o.status, o.payment_method, o.created_at,
								s.id as student_id, s.name as student_name, s.class_name, s.student_no,
								sc.name as school_name')
					  ->join('students s', 's.id = o.student_id', 'left')
					  ->join('schools sc', 'sc.id = s.school_id', 'left');

		if ($schoolId)      $builder->where('s.school_id', $schoolId);
		if ($class)         $builder->where('s.class_name', $class);
		if ($paymentMethod) $builder->where('o.payment_method', $paymentMethod);
		if ($status)        $builder->where('o.status', $status);
		// "Hide unpaid items": count only actual received money (paid_amount > 0), not status=paid.
		if ($hideUnpaid === '1') $builder->where('o.paid_amount >', 0);
		if ($dateFrom)      $builder->where('o.created_at >=', $dateFrom . ' 00:00:00');
		if ($dateTo)        $builder->where('o.created_at <=', $dateTo . ' 23:59:59');
		if ($search) {
			$builder->groupStart()
						->like('o.order_no', $search)
						->orLike('s.name', $search)
						->orLike('s.student_no', $search)
					->groupEnd();
		}

		$orders = $builder->orderBy('o.created_at', 'DESC')->get()->getResultArray();

		if (empty($orders)) {
			return redirect()
				->to('/admin/reports/custom')
				->with('error', '沒有數據可匯出');
		}

		// 計算 pending
		foreach ($orders as &$order) {
			$order['pending_amount'] = $order['total_amount'] - ($order['paid_amount'] ?? 0);
		}
		unset($order);

		// ============================================================
		// 4. ✅ 訂單內容（修正版）
		// ============================================================
		if (in_array('items', $selectedColumns) && !empty($orders)) {
			helper('photo');
			$orderIds = array_column($orders, 'id');

			$items = $db->table('order_items oi')
						->select($this->customReportItemSelect($db))
						->join('photos p', 'p.id = oi.photo_id', 'inner')
						->join('product_specs ps', 'ps.id = oi.spec_id', 'left')
						->where('p.is_deleted', 0)
						->whereIn('oi.order_id', $orderIds)
						->get()
						->getResultArray();

			$itemsByOrder = [];
			foreach ($items as $item) {
				$item['photo_no'] = photo_name_with_class($item['photo_no'] ?? '', $item['photo_class_name'] ?? '');
				$itemsByOrder[$item['order_id']][] = $item;
			}
			foreach ($itemsByOrder as &$orderItems) {
				$orderItems = $this->sortCustomReportItems($orderItems);
			}
			unset($orderItems);

			foreach ($orders as &$order) {
				$order['items'] = $itemsByOrder[$order['id']] ?? [];
			}
			unset($order);
		}

		$statusLabels  = OrderModel::getStatusLabels();
		$paymentLabels = OrderModel::getPaymentLabels();

		// ============================================================
		// 5. 動態表頭
		// ============================================================
		$headerLabels = [
			'order_no'       => '訂單編號',
			'school_name'    => '學校',
			'class_name'     => '班別',
			'student_no'     => '班號',
			'student_name'   => '姓名',
			'total_amount'   => '金額',
			'paid_amount'    => '已付款',
			'pending_amount' => '待付款',
			'status'         => '狀態',
			'payment_method' => '付款方式',
			'created_at'     => '日期',
			'items'          => '訂單內容',
			'photo_no'       => '相片編號',
			'spec_label'     => '規格',
			'item_qty'       => '數量',
		];

		$activeColumns = [];
		foreach ($selectedColumns as $colKey) {
			if (isset($headerLabels[$colKey])) $activeColumns[] = $colKey;
		}

		$expandItems = in_array('items', $activeColumns, true);
		$exportColumns = [];
		foreach ($activeColumns as $colKey) {
			if ($colKey === 'items') {
				$exportColumns[] = 'photo_no';
				$exportColumns[] = 'spec_label';
				$exportColumns[] = 'item_qty';
			} else {
				$exportColumns[] = $colKey;
			}
		}

		if ($expandItems) {
			usort($orders, static function ($a, $b) {
				$cmp = strnatcasecmp((string) ($a['school_name'] ?? ''), (string) ($b['school_name'] ?? ''));
				if ($cmp !== 0) {
					return $cmp;
				}
				$cmp = strnatcasecmp((string) ($a['class_name'] ?? ''), (string) ($b['class_name'] ?? ''));
				if ($cmp !== 0) {
					return $cmp;
				}
				$cmp = strnatcasecmp((string) ($a['student_no'] ?? ''), (string) ($b['student_no'] ?? ''));
				if ($cmp !== 0) {
					return $cmp;
				}

				return strnatcasecmp((string) ($a['student_name'] ?? ''), (string) ($b['student_name'] ?? ''));
			});
		}

		// ============================================================
		// 6. CSV 格式
		// ============================================================
		if ($format === 'csv') {
			$filename = '自定義報表_' . date('Ymd_His') . '.csv';
			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $filename . '"');
			echo "\xEF\xBB\xBF";

			$output = fopen('php://output', 'w');

			$headerRow = [];
			foreach ($exportColumns as $colKey) $headerRow[] = $headerLabels[$colKey];
			fputcsv($output, $headerRow);

			foreach ($orders as $order) {
				$itemLines = $expandItems ? ($order['items'] ?? []) : [null];
				if ($itemLines === []) {
					$itemLines = [null];
				}
				foreach ($itemLines as $item) {
					$row = [];
					foreach ($exportColumns as $colKey) {
						$row[] = $this->customExportCell($order, $item, $colKey, $statusLabels, $paymentLabels, true);
					}
					fputcsv($output, $row);
				}
			}

			fclose($output);
			exit;
		}

		// ============================================================
		// 7. Excel 格式
		// ============================================================
		@set_time_limit(180);
		require_once ROOTPATH . 'vendor/autoload.php';
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		$sheet->setCellValue('A1', '自定義報表');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->setCellValue('A2', '匯出日期: ' . date('Y-m-d H:i:s'));
		$sheet->setCellValue('A3', '訂單數量: ' . count($orders));

		$colCount = count($exportColumns);
		$columnLetter = static function (int $index): string {
			$index++;
			$letters = '';
			while ($index > 0) {
				$index--;
				$letters = chr(65 + ($index % 26)) . $letters;
				$index = intdiv($index, 26);
			}

			return $letters;
		};
		$lastLetter = $columnLetter($colCount - 1);

		$col = 0;
		foreach ($exportColumns as $colKey) {
			$letter = $columnLetter($col);
			$sheet->setCellValue($letter . '5', $headerLabels[$colKey]);
			$sheet->getStyle($letter . '5')->getFont()->setBold(true);
			$sheet->getStyle($letter . '5')->getAlignment()
				  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($letter . '5')->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFF2D1');
			$col++;
		}

		$row = 6;
		$totalAmount = 0;
		$totalPaid = 0;
		$studentShade = [];
		$shadeOn = true;

		foreach ($orders as $order) {
			$itemLines = $expandItems ? ($order['items'] ?? []) : [null];
			if ($itemLines === []) {
				$itemLines = [null];
			}
			$studentKey = (string) ($order['student_id'] ?? $order['id']);
			if (!isset($studentShade[$studentKey])) {
				$shadeOn = !$shadeOn;
				$studentShade[$studentKey] = $shadeOn;
			}
			$blockStart = $row;

			foreach ($itemLines as $index => $item) {
				$col = 0;
				foreach ($exportColumns as $colKey) {
					$letter = $columnLetter($col);
					$isItemColumn = in_array($colKey, ['photo_no', 'spec_label', 'item_qty'], true);
					if ($index === 0 || $isItemColumn) {
						$sheet->setCellValue(
							$letter . $row,
							$this->customExportCell($order, $item, $colKey, $statusLabels, $paymentLabels, false)
						);
					}
					$col++;
				}
				$row++;
			}

			$blockEnd = $row - 1;
			if ($expandItems && $blockEnd > $blockStart) {
				$col = 0;
				foreach ($exportColumns as $colKey) {
					if (!in_array($colKey, ['photo_no', 'spec_label', 'item_qty'], true)) {
						$letter = $columnLetter($col);
						$sheet->mergeCells($letter . $blockStart . ':' . $letter . $blockEnd);
						$sheet->getStyle($letter . $blockStart)->getAlignment()
							  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
					}
					$col++;
				}
			}

			if (!empty($studentShade[$studentKey])) {
				$sheet->getStyle('A' . $blockStart . ':' . $lastLetter . $blockEnd)->getFill()
					  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					  ->getStartColor()->setARGB('FFD6E3F0');
			}

			$totalAmount += $order['total_amount'];
			$totalPaid += $order['paid_amount'] ?? 0;
		}

		if (!$expandItems && $row > 6) {
			$col = 0;
			foreach ($exportColumns as $colKey) {
				$letter = $columnLetter($col);
				if ($colKey === 'student_name') {
					$sheet->setCellValue($letter . $row, '總計');
					$sheet->getStyle($letter . $row)->getFont()->setBold(true);
				} elseif ($colKey === 'total_amount') {
					$sheet->setCellValue($letter . $row, number_format($totalAmount, 2));
					$sheet->getStyle($letter . $row)->getFont()->setBold(true);
				} elseif ($colKey === 'paid_amount') {
					$sheet->setCellValue($letter . $row, number_format($totalPaid, 2));
					$sheet->getStyle($letter . $row)->getFont()->setBold(true);
				} elseif ($colKey === 'pending_amount') {
					$sheet->setCellValue($letter . $row, number_format($totalAmount - $totalPaid, 2));
					$sheet->getStyle($letter . $row)->getFont()->setBold(true);
				}
				$col++;
			}
		}

		$dataEnd = $row - 1;
		if ($dataEnd >= 5) {
			$sheet->setAutoFilter('A5:' . $lastLetter . $dataEnd);
			$sheet->getStyle('A5:' . $lastLetter . '5')->getBorders()->getBottom()
				  ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
				  ->getColor()->setARGB('FFD0D0D0');
		}

		$columnWidths = [
			'order_no' => 22, 'school_name' => 18, 'class_name' => 12, 'student_no' => 10,
			'student_name' => 18, 'total_amount' => 12, 'paid_amount' => 12, 'pending_amount' => 12,
			'status' => 12, 'payment_method' => 14, 'created_at' => 18,
			'photo_no' => 28, 'charge_label' => 12, 'spec_label' => 16, 'item_qty' => 10,
		];
		foreach ($exportColumns as $index => $colKey) {
			$sheet->getColumnDimension($columnLetter($index))->setWidth($columnWidths[$colKey] ?? 16);
		}

		$filename = '自定義報表_' . date('Ymd_His') . '.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	public function clearFilters()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();
		// ✅ 使用 Trait 清除
		$this->clearPageFilters('reports');

		return $this->jsonSuccess([], '已清除篩選');
	}
	
	// ============================================================
	// ✅ 儲存常用篩選
	// ============================================================
	public function savePreset()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$name = trim($this->request->getPost('name') ?? '');
		$filters = $this->request->getPost('filters');

		if (empty($name)) {
			return $this->jsonError('請輸入篩選名稱');
		}

		if (empty($filters)) {
			return $this->jsonError('沒有篩選條件可儲存');
		}

		$model = new \App\Models\ReportFilterPresetModel();

		$id = $model->insert([
			'admin_id' => session()->get('admin_id') ?? 0,
			'name' => $name,
			'filters' => json_encode($filters, JSON_UNESCAPED_UNICODE),
		]);

		return $this->jsonSuccess([
			'id' => $id,
		], '已儲存篩選預設');
	}

	// ============================================================
	// ✅ 取得常用篩選
	// ============================================================
	public function getPresets()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$model = new \App\Models\ReportFilterPresetModel();
		$presets = $model->where('admin_id', session()->get('admin_id') ?? 0)
						 ->orderBy('created_at', 'DESC')
						 ->findAll();

		foreach ($presets as &$preset) {
			$preset['filters'] = json_decode($preset['filters'], true);
		}
		unset($preset);

		return $this->jsonSuccess([
			'presets' => $presets,
		]);
	}

	// ============================================================
	// ✅ 刪除常用篩選
	// ============================================================
	public function deletePreset($id)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$model = new \App\Models\ReportFilterPresetModel();
		$preset = $model->find($id);

		if (!$preset || $preset['admin_id'] != session()->get('admin_id')) {
			return $this->jsonError('篩選不存在或無權限');
		}

		$model->delete($id);

		return $this->jsonSuccess([], '已刪除');
	}
}