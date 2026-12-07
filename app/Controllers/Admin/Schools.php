<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\AcademicYearModel;
use App\Models\ProductSpecModel;
use App\Traits\FilterPersistence; 

class Schools extends BaseController
{
	
	use FilterPersistence;
    // ============================================================
    // 學校列表
    // ============================================================
    public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();

		$schoolModel = new SchoolModel();
		$academicYearModel = new AcademicYearModel();

		// ============================================================
		// ✅ 讀取篩選（優先 URL，其次 Session）
		// ============================================================
		$search          = $this->getFilter('search', 'schools');
		$sortBy          = $this->getFilter('sort_by', 'schools', 'id_desc');
		$academicYearId  = $this->getFilter('academic_year_id', 'schools');
		$paymentMethod   = $this->getFilter('payment_method', 'schools');
		$orderStatus     = $this->getFilter('order_status', 'schools');

		// ✅ 分頁
		$page    = (int)($this->request->getGet('page') ?? 1);
		$perPage = (int)($this->request->getGet('per_page') ?? 20);
		$perPage = min(max($perPage, 10), 100);

		// ============================================================
		// ✅ 儲存篩選到 Session（合併模式）
		// ============================================================
		$this->saveFilters('schools', [
			'search'           => $search,
			'sort_by'          => $sortBy,
			'academic_year_id' => $academicYearId,
			'payment_method'   => $paymentMethod,
			'order_status'     => $orderStatus,
		]);

		// ============================================================
		// ✅ 查詢（分頁）
		// ============================================================
		$result = $schoolModel->getAdminSchoolsPaginated([
			'search'           => $search,
			'sort_by'          => $sortBy,
			'academic_year_id' => $academicYearId,
			'payment_method'   => $paymentMethod,
			'order_status'     => $orderStatus,
		], $page, $perPage);

		$schools = $result['schools'];

		// ✅ 為每間學校附加額外資訊
		foreach ($schools as &$school) {
			$school['is_current'] = ($school['is_current'] == 1);
		}
		unset($school);

		// ✅ 摘要統計
		$summaryStats = $schoolModel->getSummaryStats();

		// ✅ 學年選項
		$years = $academicYearModel->getOptions();

		// ✅ 排序選項
		$sortOptions = [
			'id_desc'         => '最新新增',
			'id_asc'          => '最舊新增',
			'name_asc'        => '學校名稱（A→Z）',
			'name_desc'       => '學校名稱（Z→A）',
			'code_asc'        => '學校代碼（A→Z）',
			'student_count_desc' => '學生數（多→少）',
			'student_count_asc'  => '學生數（少→多）',
			'photo_count_desc'   => '相片數（多→少）',
			'photo_count_asc'    => '相片數（少→多）',
			'order_count_desc'   => '訂單數（多→少）',
			'order_count_asc'    => '訂單數（少→多）',
			'created_at_desc'    => '建立時間（新→舊）',
			'created_at_asc'     => '建立時間（舊→新）',
		];

		// ✅ 付款方式選項
		$paymentMethodOptions = [
			''       => '全部付款方式',
			'kpay'   => '💳 KPAY',
			'school' => '🏫 學校收費',
			'both'   => '💳 + 🏫 兩者',
		];

		// ✅ 訂購狀態選項
		$orderStatusOptions = [
			''         => '全部訂購狀態',
			'active'   => '🟢 開放中',
			'expired'  => '🔴 已截止',
			'upcoming' => '🟡 尚未開放',
			'unset'    => '⚪ 未設定',
		];

		// ✅ 分頁 URL 建構器
		$buildPageUrl = function($p) {
			$params = $this->request->getGet();
			$params['page'] = $p;
			return current_url() . '?' . http_build_query($params);
		};

		$data = [
			'page_title'             => '學校管理',
			'schools'                => $schools,
			'years'                  => $years,
			'summary_stats'          => $summaryStats,

			// ✅ 篩選值
			'search'                 => $search,
			'selected_sort'          => $sortBy,
			'selected_academic_year' => $academicYearId,
			'selected_payment'       => $paymentMethod,
			'selected_order_status'  => $orderStatus,

			// ✅ 選項
			'sort_options'           => $sortOptions,
			'payment_method_options' => $paymentMethodOptions,
			'order_status_options'   => $orderStatusOptions,

			// ✅ 分頁
			'pagination' => [
				'total'       => $result['total'],
				'totalPages'  => $result['totalPages'],
				'currentPage' => $result['currentPage'],
				'perPage'     => $result['perPage'],
			],
			'buildPageUrl' => $buildPageUrl,

			// ✅ 是否有篩選
			'has_filters' => $this->hasFilters('schools'),
		];

		return view('admin/schools/index', $data);
	}

    // ============================================================
    // 新增學校
    // ============================================================
    public function add()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		// ============================================================
		// 1. 驗證規則
		// ============================================================
		$rules = [
			'name' => 'required|min_length[2]|max_length[200]',
			'code' => 'required|min_length[2]|max_length[100]|is_unique[schools.code]',
			'academic_year_id' => 'permit_empty|integer',
			'address' => 'permit_empty|max_length[500]',
			'contact_person' => 'permit_empty|max_length[250]',
			'contact_phone' => 'permit_empty|max_length[100]',
			
			// ✅ 新增：訂購日期必填
			'student_order_open_date'  => 'required|valid_date',
			'student_order_close_date' => 'required|valid_date',
			
			// ✅ 新增：付款方式至少一個
			// （用自訂驗證，見下方）
		];

		if (!$this->validate($rules)) {
			return $this->jsonError('請正確填寫所有欄位：' . implode(', ', $this->validator->getErrors()));
		}

		// ============================================================
		// 2. 日期格式處理
		// ============================================================
		$formatDate = function($dateStr) {
			if (empty($dateStr)) return null;
			$timestamp = strtotime($dateStr);
			return $timestamp ? date('Y-m-d H:i:s', $timestamp) : null;
		};

		$studentOpenDate  = $formatDate($this->request->getPost('student_order_open_date'));
		$studentCloseDate = $formatDate($this->request->getPost('student_order_close_date'));

		// ✅ 驗證：截止 > 開始
		if ($studentOpenDate && $studentCloseDate) {
			if (strtotime($studentCloseDate) <= strtotime($studentOpenDate)) {
				return $this->jsonError('學生訂購的截止日期必須晚於開始日期');
			}
		}

		// ============================================================
		// 3. 老師訂購日期（處理「與學生相同」）
		// ============================================================
		$teacherSameAsStudent = $this->request->getPost('teacher_same_as_student') == '1';
		
		if ($teacherSameAsStudent) {
			$teacherOpenDate  = $studentOpenDate;
			$teacherCloseDate = $studentCloseDate;
		} else {
			$teacherOpenDate  = $formatDate($this->request->getPost('teacher_order_open_date'));
			$teacherCloseDate = $formatDate($this->request->getPost('teacher_order_close_date'));
			
			if (empty($teacherOpenDate) || empty($teacherCloseDate)) {
				return $this->jsonError('請填寫老師訂購的開始和截止日期，或勾選「與學生相同」');
			}
			
			if (strtotime($teacherCloseDate) <= strtotime($teacherOpenDate)) {
				return $this->jsonError('老師訂購的截止日期必須晚於開始日期');
			}
		}

		// ============================================================
		// 4. 付款方式（至少一個）
		// ============================================================
		$kpayEnabled   = $this->request->getPost('payment_kpay_enabled') ? 1 : 0;
		$schoolEnabled = $this->request->getPost('payment_school_enabled') ? 1 : 0;

		if (!$kpayEnabled && !$schoolEnabled) {
			return $this->jsonError('請至少選擇一種付款方式');
		}

		// ============================================================
		// 6. 學年 fallback
		// ============================================================
		$academicYearId = $this->request->getPost('academic_year_id');
		if (empty($academicYearId)) {
			$academicYearModel = new \App\Models\AcademicYearModel();
			$current = $academicYearModel->getCurrent();
			$academicYearId = $current ? $current['id'] : null;
		}

		if (empty($academicYearId)) {
			return $this->jsonError('無法確定學年，請先至「學年管理」設定當前學年');
		}

		// ============================================================
		// 7. 組裝資料
		// ============================================================
		$data = [
			'name' => trim($this->request->getPost('name')),
			'code' => strtoupper(trim($this->request->getPost('code'))),
			'academic_year_id' => $academicYearId,
			'address' => $this->request->getPost('address') ?? '',
			'contact_person' => $this->request->getPost('contact_person') ?? '',
			'contact_phone' => $this->request->getPost('contact_phone') ?? '',
			
			'student_order_open_date'  => $studentOpenDate,
			'student_order_close_date' => $studentCloseDate,
			'teacher_order_open_date'  => $teacherOpenDate,
			'teacher_order_close_date' => $teacherCloseDate,
			
			'payment_kpay_enabled'     => $kpayEnabled,
			'payment_fps_enabled'      => 0,
			'payment_school_enabled'   => $schoolEnabled,
		];

		// ============================================================
		// 8. 寫入 + 套用全域規格
		// ============================================================
		try {
			$schoolModel = new SchoolModel();
			$id = $schoolModel->insert($data);

			if (!$id) {
				return $this->jsonError('新增失敗：' . json_encode($schoolModel->errors()));
			}

			// ✅ 主動把全域規格複製為該校專屬規格
			$specModel = new ProductSpecModel();
			$specsCopied = $specModel->applyGlobalSpecsToSchool($id);

			$message = '學校已新增';
			if ($specsCopied > 0) {
				$message .= "，已套用 {$specsCopied} 個全域規格";
			}

			return $this->jsonSuccess([
				'school' => $schoolModel->find($id),
				'specs_copied' => $specsCopied,
				'redirect_url' => base_url('admin/roster?school_id=' . $id)
			], $message);
		} catch (\Throwable $e) {
			log_message('error', 'School add error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
			return $this->jsonError('新增失敗：' . $e->getMessage());
		}
	}

    // ============================================================
    // ✅ 編輯學校
    // ============================================================
    public function edit($id)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$schoolModel = new SchoolModel();
		$school = $schoolModel->find($id);

		if (!$school) {
			return $this->jsonError('學校不存在');
		}

		// ============================================================
		// 1. 驗證規則
		// ============================================================
		$rules = [
			'name' => 'required|min_length[2]|max_length[200]',
			'code' => "required|min_length[2]|max_length[100]|is_unique[schools.code,id,{$id}]",
			'academic_year_id' => 'permit_empty|integer',
			'address' => 'permit_empty|max_length[500]',
			'contact_person' => 'permit_empty|max_length[250]',
			'contact_phone' => 'permit_empty|max_length[100]',
			'student_order_open_date'  => 'required|valid_date',
			'student_order_close_date' => 'required|valid_date',
		];

		if (!$this->validate($rules)) {
			return $this->jsonError('請正確填寫所有欄位：' . implode(', ', $this->validator->getErrors()));
		}

		// ============================================================
		// 2. 日期格式處理（同 add）
		// ============================================================
		$formatDate = function($dateStr) {
			if (empty($dateStr)) return null;
			$timestamp = strtotime($dateStr);
			return $timestamp ? date('Y-m-d H:i:s', $timestamp) : null;
		};

		$studentOpenDate  = $formatDate($this->request->getPost('student_order_open_date'));
		$studentCloseDate = $formatDate($this->request->getPost('student_order_close_date'));

		if (strtotime($studentCloseDate) <= strtotime($studentOpenDate)) {
			return $this->jsonError('學生訂購的截止日期必須晚於開始日期');
		}

		// ============================================================
		// 3. 老師訂購日期
		// ============================================================
		$teacherSameAsStudent = $this->request->getPost('teacher_same_as_student') == '1';
		
		if ($teacherSameAsStudent) {
			$teacherOpenDate  = $studentOpenDate;
			$teacherCloseDate = $studentCloseDate;
		} else {
			$teacherOpenDate  = $formatDate($this->request->getPost('teacher_order_open_date'));
			$teacherCloseDate = $formatDate($this->request->getPost('teacher_order_close_date'));
			
			if (empty($teacherOpenDate) || empty($teacherCloseDate)) {
				return $this->jsonError('請填寫老師訂購的開始和截止日期，或勾選「與學生相同」');
			}
			
			if (strtotime($teacherCloseDate) <= strtotime($teacherOpenDate)) {
				return $this->jsonError('老師訂購的截止日期必須晚於開始日期');
			}
		}

		// ============================================================
		// 4. 付款方式
		// ============================================================
		$kpayEnabled   = $this->request->getPost('payment_kpay_enabled') ? 1 : 0;
		$schoolEnabled = $this->request->getPost('payment_school_enabled') ? 1 : 0;

		if (!$kpayEnabled && !$schoolEnabled) {
			return $this->jsonError('請至少選擇一種付款方式');
		}

		// ============================================================
		// 6. 學年 fallback
		// ============================================================
		$academicYearId = $this->request->getPost('academic_year_id');
		if (empty($academicYearId)) {
			$academicYearId = $school['academic_year_id'];
		}

		// ============================================================
		// 7. 組裝資料（同 add）
		// ============================================================
		$data = [
			'name' => trim($this->request->getPost('name')),
			'code' => strtoupper(trim($this->request->getPost('code'))),
			'academic_year_id' => $academicYearId,
			'address' => $this->request->getPost('address') ?? '',
			'contact_person' => $this->request->getPost('contact_person') ?? '',
			'contact_phone' => $this->request->getPost('contact_phone') ?? '',
			
			'student_order_open_date'  => $studentOpenDate,
			'student_order_close_date' => $studentCloseDate,
			'teacher_order_open_date'  => $teacherOpenDate,
			'teacher_order_close_date' => $teacherCloseDate,
			
			'payment_kpay_enabled'     => $kpayEnabled,
			'payment_fps_enabled'      => 0,
			'payment_school_enabled'   => $schoolEnabled,
		];

		// ============================================================
		// 8. 更新
		// ============================================================
		try {
			$db = \Config\Database::connect();
			$result = $db->table('schools')->where('id', $id)->update($data);

			if (!$result) {
				log_message('error', 'School update DB error: ' . json_encode($db->error()));
				return $this->jsonError('更新失敗');
			}

			$cache = \Config\Services::cache();
			$cache->clean();

			return $this->jsonSuccess([
				'school' => $schoolModel->find($id)
			], '學校已更新');
		} catch (\Throwable $e) {
			log_message('error', 'School edit error: ' . $e->getMessage());
			return $this->jsonError('更新失敗：' . $e->getMessage());
		}
	}

    // ============================================================
    // 刪除學校（連同學生、相片、訂單）
    // ============================================================
    public function delete($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $schoolModel = new SchoolModel();
        $school = $schoolModel->find($id);

        if (!$school) {
            return $this->jsonError('學校不存在');
        }

        $studentModel   = model('App\Models\StudentModel');
        $photoModel     = model('App\Models\PhotoModel');
        $orderModel     = model('App\Models\OrderModel');
        $orderItemModel = model('App\Models\OrderItemModel');

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // ============================================================
            // 1. 先刪相片（含個人相片 FK → students），再刪學生／訂單
            // ============================================================
            $photos = $photoModel->where('school_id', $id)->findAll();
            $uploadPath = WRITEPATH . '../public/uploads/photos/';

            if (!empty($photos)) {
                $photoIds = array_column($photos, 'id');
                $db->table('photo_specs')->whereIn('photo_id', $photoIds)->delete();

                foreach ($photos as $photo) {
                    $files = [
                        $uploadPath . $photo['filename'],
                        $uploadPath . 'thumb_' . $photo['filename'],
                        $uploadPath . 'preview_' . $photo['filename'],
                    ];
                    foreach ($files as $file) {
                        if (file_exists($file)) {
                            @unlink($file);
                        }
                    }
                }

                $photoModel->where('school_id', $id)->delete();
            }

            // ============================================================
            // 2. 清理學校專屬規格
            // ============================================================
            if ($db->tableExists('product_specs')) {
                $db->table('product_specs')->where('school_id', $id)->delete();
            }

            // ============================================================
            // 3. 刪除該學校所有學生的訂單（含訂單項目）與學生
            // ============================================================
            $studentIds = $studentModel->where('school_id', $id)->findColumn('id');

            if (!empty($studentIds)) {
                $orderIds = $orderModel->whereIn('student_id', $studentIds)->findColumn('id');

                if (!empty($orderIds)) {
                    $orderItemModel->whereIn('order_id', $orderIds)->delete();
                    $orderModel->whereIn('id', $orderIds)->delete();
                }

                $studentModel->where('school_id', $id)->delete();
            }

            // ============================================================
            // 4. 刪除學校本身
            // ============================================================
            $schoolModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->jsonError('刪除失敗，請稍後再試');
            }

            return $this->jsonSuccess([
                'deleted_students' => count($studentIds ?? []),
                'deleted_photos'   => count($photos ?? []),
            ], '學校及相關資料已刪除');

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Delete school error: ' . $e->getMessage());
            return $this->jsonError('刪除失敗: ' . $e->getMessage());
        }
    }

    // ============================================================
    // 設定當前學年
    // ============================================================
    public function setCurrent($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $academicYearModel = new AcademicYearModel();
        $year = $academicYearModel->find($id);

        if (!$year) {
            return $this->jsonError('學年不存在');
        }

        if ($year['is_current'] == 1) {
            return $this->jsonSuccess([], '此學年已是當前學年');
        }

        $result = $academicYearModel->setCurrent($id);

        if ($result) {
            return $this->jsonSuccess([], '已設定為當前學年');
        }

        return $this->jsonError('設定失敗');
    }

    // ============================================================
    // 學年管理
    // ============================================================
    public function years()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $academicYearModel = new AcademicYearModel();
        $years = $academicYearModel->orderBy('start_date', 'DESC')->findAll();

        $data = [
            'page_title' => '學年管理',
            'years' => $years
        ];

        return view('admin/schools/years', $data);
    }

    // ============================================================
    // 新增學年
    // ============================================================
    public function addYear()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $rules = [
            'name' => 'required|max_length[50]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', '請正確填寫所有欄位')->withInput();
        }

        $startDate = strtotime($this->request->getPost('start_date'));
        $endDate = strtotime($this->request->getPost('end_date'));

        if ($endDate <= $startDate) {
            return redirect()->back()->with('error', '結束日期必須在開始日期之後')->withInput();
        }

        $academicYearModel = new AcademicYearModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'is_current' => $this->request->getPost('is_current') ? 1 : 0
        ];

        if ($data['is_current']) {
            $academicYearModel->set('is_current', 0)->update();
        }

        $id = $academicYearModel->insert($data);

        if ($id) {
            return redirect()->to('/admin/schools/years')->with('success', '學年已新增');
        }

        return redirect()->back()->with('error', '新增失敗');
    }

    // ============================================================
    // 編輯學年
    // ============================================================
    public function editYear($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $rules = [
            'name' => 'required|max_length[50]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', '請正確填寫所有欄位')->withInput();
        }

        $startDate = strtotime($this->request->getPost('start_date'));
        $endDate = strtotime($this->request->getPost('end_date'));

        if ($endDate <= $startDate) {
            return redirect()->back()->with('error', '結束日期必須在開始日期之後')->withInput();
        }

        $academicYearModel = new AcademicYearModel();
        $year = $academicYearModel->find($id);

        if (!$year) {
            return redirect()->back()->with('error', '學年不存在');
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'is_current' => $this->request->getPost('is_current') ? 1 : 0
        ];

        if ($data['is_current']) {
            $academicYearModel->set('is_current', 0)->update();
        }

        $result = $academicYearModel->update($id, $data);

        if ($result) {
            return redirect()->to('/admin/schools/years')->with('success', '學年已更新');
        }

        return redirect()->back()->with('error', '更新失敗');
    }

    // ============================================================
    // ✅ 取得單一學校資料（AJAX 用）
    // ============================================================
    public function getSchool($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $schoolModel = new SchoolModel();
        $school = $schoolModel->find($id);

        if (!$school) {
            return $this->jsonError('學校不存在');
        }

        // ✅ 確保付款方式欄位有預設值
        $school['payment_kpay_enabled'] = (int)($school['payment_kpay_enabled'] ?? 1);
        $school['payment_school_enabled'] = (int)($school['payment_school_enabled'] ?? 1);
        $school['payment_fps_enabled'] = (int)($school['payment_fps_enabled'] ?? 0);

        // ✅ 使用標準回應格式
        return $this->response->setJSON([
            'success' => true,
            'message' => '',
            'data'    => $school,
        ]);
    }

    // ============================================================
    // 刪除學年
    // ============================================================
    public function deleteYear($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $academicYearModel = new AcademicYearModel();
        $year = $academicYearModel->find($id);

        if (!$year) {
            return $this->jsonError('學年不存在');
        }

        $schoolModel = new SchoolModel();
        $schoolCount = $schoolModel->where('academic_year_id', $id)->countAllResults();

        if ($schoolCount > 0) {
            return $this->jsonError('有 ' . $schoolCount . ' 所學校使用此學年，無法刪除');
        }

        $academicYearModel->delete($id);

        return $this->jsonSuccess([], '學年已刪除');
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
	// ✅ 清除篩選
	// ============================================================
	public function clearFilters()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$this->clearPageFilters('schools');

		return $this->jsonSuccess([], '已清除篩選');
	}
}