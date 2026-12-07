<?php

namespace App\Models;

class SchoolModel extends BaseModel
{
    protected $table = 'schools';
    protected $primaryKey = 'id';
    
    // ✅ 加入訂購日期與付款方式欄位
    protected $allowedFields = [
		'academic_year_id',
		'name',
		'code',
		'address',
		'contact_person',
		'contact_phone',
		'student_order_open_date',
		'student_order_close_date',
		'teacher_order_open_date',
		'teacher_order_close_date',
		'payment_kpay_enabled',
		'payment_fps_enabled',
		'payment_school_enabled',
	];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'             => 'required|min_length[2]|max_length[200]',
        'code'             => 'required|min_length[2]|max_length[100]|is_unique[schools.code,id,{id}]',
        'academic_year_id' => 'required|integer',
    ];

    protected $validationMessages = [
        'code' => [
            'is_unique' => '學校代碼已存在，請使用不同的代碼',
        ],
    ];

    // ============================================================
    // 基本查詢方法
    // ============================================================

    /**
     * 獲取學校列表（包含學年資訊）
     */
    public function getWithYear()
    {
        return $this->select('schools.*, academic_years.name as year_name, academic_years.is_current')
                    ->join('academic_years', 'academic_years.id = schools.academic_year_id', 'left')
                    ->orderBy('academic_years.start_date', 'DESC')
                    ->orderBy('schools.name', 'ASC')
                    ->findAll();
    }

    /**
     * 獲取指定學年的學校
     */
    public function getByYear($yearId)
    {
        return $this->where('academic_year_id', $yearId)
                    ->orderBy('name', 'ASC')
                    ->findAll();
    }

    /**
     * 獲取下拉選單選項
     */
    public function getOptions($yearId = null)
    {
        if ($yearId) {
            $this->where('academic_year_id', $yearId);
        }
        
        $result = $this->orderBy('name', 'ASC')->findAll();
        
        $options = [];
        foreach ($result as $row) {
            $options[$row['id']] = $row['name'] . ' (' . $row['code'] . ')';
        }
        
        return $options;
    }

    /**
     * 通過代碼查找學校
     */
    public function findByCode($code)
    {
        return $this->where('code', strtoupper($code))->first();
    }

    // ============================================================
    // ✅ 訂購時間檢查
    // ============================================================

    /**
     * 檢查學校是否開放訂購
     * 
     * @param int    $schoolId  學校 ID
     * @param bool   $isTeacher 是否為老師
     * @return array ['can_order' => bool, 'message' => string, 'days_left' => int|null]
     */
    public function checkOrderAvailability($schoolId, $isTeacher = false)
	{
		$school = $this->find($schoolId);

		helper('lang');

		if (!$school) {
			return [
				'can_order'   => false,
				'message'     => t('order.school_missing', '找不到學校資料'),
				'days_left'   => null,
				'close_date'  => null,  // ✅ 新增
				'open_date'   => null,  // ✅ 新增
				'school'      => null,
			];
		}

		$now = date('Y-m-d H:i:s');
		
		// 根據身份選擇對應的日期
		if ($isTeacher) {
			$openDate  = $school['teacher_order_open_date'] ?? null;
			$closeDate = $school['teacher_order_close_date'] ?? null;
		} else {
			$openDate  = $school['student_order_open_date'] ?? null;
			$closeDate = $school['student_order_close_date'] ?? null;
		}

		$canOrder = true;
		$message = '';
		$daysLeft = null;

		// 檢查是否已開放
		if ($openDate && $now < $openDate) {
			$canOrder = false;
			$message = t('order.opens_on', '訂購將於 {date} 開放', [
				'{date}' => date('Y-m-d H:i', strtotime($openDate)),
			]);
		}
		// 檢查是否已截止
		elseif ($closeDate && $now > $closeDate) {
			$canOrder = false;
			$message = t('order.closed_on', '訂購已於 {date} 截止', [
				'{date}' => date('Y-m-d H:i', strtotime($closeDate)),
			]);
		}
		// 計算剩餘天數
		elseif ($closeDate) {
			$closeTime = strtotime($closeDate);
			$nowTime = time();
			$daysLeft = (int)ceil(($closeTime - $nowTime) / 86400);

			$message = t('order.deadline', '訂購截止日期：{date}（剩餘 {days} 天）', [
				'{date}' => date('Y-m-d H:i', $closeTime),
				'{days}' => (string) $daysLeft,
			]);
		}

		return [
			'can_order'   => $canOrder,
			'message'     => $message,
			'days_left'   => $daysLeft,
			'close_date'  => $closeDate,  // ✅ 新增（ISO 格式）
			'open_date'   => $openDate,   // ✅ 新增
			'school'      => $school,
		];
	}

    // ============================================================
    // ✅ 付款方式檢查
    // ============================================================

    /**
     * 獲取學校開放的付款方式
     * 
     * @param int $schoolId 學校 ID
     * @return array ['kpay' => bool, 'fps' => bool, 'school' => bool]
     */
    public function getEnabledPaymentMethods($schoolId)
    {
        $school = $this->find($schoolId);

        if (!$school) {
            return [
                'kpay'   => true,   // 預設開放
                'fps'    => false,
                'school' => true,
            ];
        }

        return [
            'kpay'   => (int)($school['payment_kpay_enabled'] ?? 1) === 1,
            'fps'    => (int)($school['payment_fps_enabled'] ?? 0) === 1,
            'school' => (int)($school['payment_school_enabled'] ?? 1) === 1,
        ];
    }

    /**
     * 檢查特定付款方式是否開放
     * 
     * @param int    $schoolId 學校 ID
     * @param string $method   付款方式 (kpay/fps/school)
     * @return bool
     */
    public function isPaymentMethodEnabled($schoolId, $method)
    {
        $methods = $this->getEnabledPaymentMethods($schoolId);
        return $methods[$method] ?? false;
    }

    /**
     * 獲取付款方式下拉選項（只顯示已開放的）
     * 
     * @param int $schoolId 學校 ID
     * @return array
     */
    public function getPaymentMethodOptions($schoolId)
    {
        $enabled = $this->getEnabledPaymentMethods($schoolId);
        
        $options = [];
        if ($enabled['kpay']) {
            $options['kpay'] = 'KPAY 網上付款';
        }
        if ($enabled['fps']) {
            $options['fps'] = '轉數快 (FPS)';
        }
        if ($enabled['school']) {
            $options['school'] = '學校收費 (由學校統一處理)';
        }
        
        return $options;
    }

    // ============================================================
    // ✅ 統計相關
    // ============================================================

    /**
     * 獲取學校統計資料
     */
    public function getStats($schoolId)
    {
        $db = \Config\Database::connect();

        $studentCount = $db->table('students')
                           ->where('school_id', $schoolId)
                           ->where('is_active', 1)
                           ->countAllResults();

        $photoCount = $db->table('photos')
                         ->where('school_id', $schoolId)
                         ->where('is_deleted', 0)
                         ->countAllResults();

        $orderCount = $db->table('orders')
                         ->join('students', 'students.id = orders.student_id')
                         ->where('students.school_id', $schoolId)
                         ->countAllResults();

        return [
            'student_count' => $studentCount,
            'photo_count'   => $photoCount,
            'order_count'   => $orderCount,
        ];
    }
	
	// ============================================================
	// ✅ 管理員學校列表（支援搜尋、排序、篩選、分頁）
	// ============================================================
	public function getAdminSchoolsPaginated($filters = [], $page = 1, $perPage = 20)
	{
		$db = \Config\Database::connect();

		// ============================================================
		// 1. 基礎查詢（含統計）
		// ============================================================
		$builder = $db->table('schools s')
			->select('
				s.*,
				ay.name as year_name,
				ay.is_current,
				(SELECT COUNT(*) FROM students st 
					WHERE st.school_id = s.id AND st.is_active = 1) as student_count,
				(SELECT COUNT(*) FROM photos p 
					WHERE p.school_id = s.id AND p.is_deleted = 0) as photo_count,
				(SELECT COUNT(*) FROM students st 
					INNER JOIN orders o ON o.student_id = st.id
					WHERE st.school_id = s.id AND o.status NOT IN (\'cancelled\', \'refunded\')) as order_count
			')
			->join('academic_years ay', 'ay.id = s.academic_year_id', 'left');

		// ============================================================
		// 2. ✅ 搜尋（名稱、代碼、聯絡人、電話）
		// ============================================================
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$builder->groupStart()
				->like('s.name', $search)
				->orLike('s.code', $search)
				->orLike('s.contact_person', $search)
				->orLike('s.contact_phone', $search)
				->orLike('s.address', $search)
			->groupEnd();
		}

		// ============================================================
		// 3. ✅ 學年篩選
		// ============================================================
		if (!empty($filters['academic_year_id'])) {
			$builder->where('s.academic_year_id', $filters['academic_year_id']);
		}

		// ============================================================
		// 5. ✅ 付款方式篩選
		// ============================================================
		if (!empty($filters['payment_method'])) {
			switch ($filters['payment_method']) {
				case 'kpay':
					$builder->where('s.payment_kpay_enabled', 1);
					break;
				case 'school':
					$builder->where('s.payment_school_enabled', 1);
					break;
				case 'both':
					$builder->where('s.payment_kpay_enabled', 1)
							->where('s.payment_school_enabled', 1);
					break;
			}
		}

		// ============================================================
		// 6. ✅ 訂購狀態篩選
		// ============================================================
		if (!empty($filters['order_status'])) {
			$now = date('Y-m-d H:i:s');
			switch ($filters['order_status']) {
				case 'active':
					// 開放中：現在時間在開始與截止之間
					$builder->where('s.student_order_open_date <=', $now)
							->where('s.student_order_close_date >=', $now);
					break;
				case 'expired':
					// 已截止
					$builder->where('s.student_order_close_date <', $now);
					break;
				case 'upcoming':
					// 尚未開放
					$builder->where('s.student_order_open_date >', $now);
					break;
				case 'unset':
					// 未設定
					$builder->groupStart()
						->where('s.student_order_open_date', null)
						->orWhere('s.student_order_close_date', null)
					->groupEnd();
					break;
			}
		}

		// ============================================================
		// 7. ✅ 計算總數（在分頁之前）
		// ============================================================
		$total = $builder->countAllResults(false);

		// ============================================================
		// 8. ✅ 排序
		// ============================================================
		$sortBy = $filters['sort_by'] ?? 'id_desc';
		$sortDir = 'DESC';

		// 解析複合排序（如 id_desc、name_asc）
		if (strpos($sortBy, '_') !== false) {
			$parts = explode('_', $sortBy);
			$last = end($parts);
			if (in_array($last, ['asc', 'desc'])) {
				$sortDir = strtoupper($last);
				array_pop($parts);
				$sortBy = implode('_', $parts);
			}
		}

		// 白名單
		$allowedSortFields = ['id', 'name', 'code', 'student_count', 'photo_count', 'order_count', 'created_at'];
		if (!in_array($sortBy, $allowedSortFields)) {
			$sortBy = 'id';
		}

		$builder->orderBy('s.' . $sortBy, $sortDir);

		// ============================================================
		// 9. ✅ 分頁
		// ============================================================
		$offset = ($page - 1) * $perPage;
		$builder->limit($perPage, $offset);

		$schools = $builder->get()->getResultArray();

		return [
			'schools' => $schools,
			'total' => $total,
			'totalPages' => ceil($total / $perPage),
			'currentPage' => $page,
			'perPage' => $perPage,
		];
	}

	/**
	 * ✅ 取得學校統計總覽（用於頁面頂部摘要）
	 */
	public function getSummaryStats()
	{
		$db = \Config\Database::connect();
		$now = date('Y-m-d H:i:s');

		$total = $db->table('schools')->countAllResults();

		$active = $db->table('schools')
			->where('student_order_open_date <=', $now)
			->where('student_order_close_date >=', $now)
			->countAllResults();

		$expired = $db->table('schools')
			->where('student_order_close_date <', $now)
			->countAllResults();

		$upcoming = $db->table('schools')
			->where('student_order_open_date >', $now)
			->countAllResults();

		$unset = $db->table('schools')
			->groupStart()
				->where('student_order_open_date', null)
				->orWhere('student_order_close_date', null)
			->groupEnd()
			->countAllResults();

		return [
			'total'    => $total,
			'active'   => $active,
			'expired'  => $expired,
			'upcoming' => $upcoming,
			'unset'    => $unset,
		];
	}
}