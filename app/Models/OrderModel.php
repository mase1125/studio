<?php

namespace App\Models;

class OrderModel extends BaseModel
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_no', 'student_id', 'session_id', 'status',
        'total_amount', 'paid_amount', 'payment_method',
        'payment_id', 'paid_at', 'notes', 'contact_phone',
        'shipping_option_id', 'shipping_option_name', 'shipping_fee',
        'ship_name', 'ship_phone', 'ship_address'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'order_no' => 'required|max_length[20]|is_unique[orders.order_no,id,{id}]',
        'student_id' => 'required|integer',
        'total_amount' => 'required|numeric|greater_than_equal_to[0]',
        'status' => 'in_list[pending,paid,processing,completed,cancelled,refunded]'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED = 'refunded';
	
	const PAYMENT_KPAY = 'kpay';
    const PAYMENT_SCHOOL = 'school';


    /**
     * 獲取狀態標籤
     */
    public static function getStatusLabels()
    {
        return [
            self::STATUS_PENDING => '待付款',
            self::STATUS_PAID => '已付款',
            self::STATUS_PROCESSING => '處理中',
            self::STATUS_COMPLETED => '已完成',
            self::STATUS_CANCELLED => '已取消',
            self::STATUS_REFUNDED => '已退款'
        ];
    }


    /**
     * 獲取狀態顏色
     */
    public static function getStatusColors()
    {
        return [
            self::STATUS_PENDING => '#f39c12',
            self::STATUS_PAID => '#3498db',
            self::STATUS_PROCESSING => '#9b59b6',
            self::STATUS_COMPLETED => '#27ae60',
            self::STATUS_CANCELLED => '#e74c3c',
            self::STATUS_REFUNDED => '#c0392b'
        ];
    }
	
	/**
     * ✅ 獲取付款方式標籤
     */
    public static function getPaymentLabels()
    {
        return [
            self::PAYMENT_KPAY => 'KPAY 網上付款',
            self::PAYMENT_SCHOOL => '學校收費'
        ];
    }

    /**
     * ✅ 獲取付款方式顏色
     */
    public static function getPaymentColors()
	{
		return [
			self::PAYMENT_KPAY   => '#3498db',
			self::PAYMENT_SCHOOL => '#28a745',
		];
	}

    /**
     * ✅ 獲取付款方式圖標
     */
    public static function getPaymentIcons()
	{
		return [
			self::PAYMENT_KPAY   => 'fa-credit-card',
			self::PAYMENT_SCHOOL => 'fa-school',
		];
	}

    /**
     * 生成訂單編號
     */
    public function generateOrderNo()
	{
		$prefix = 'SO';
		$date = date('Ymd');
		$random = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);  // ✅ 改為 6 位
		$orderNo = $prefix . $date . $random;
		
		while ($this->where('order_no', $orderNo)->first()) {
			$random = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
			$orderNo = $prefix . $date . $random;
		}
		
		return $orderNo;
	}

    /**
     * 獲取訂單詳情（包含學生和訂單項目）
     */
    public function getOrderDetail($orderId)
	{
		$db = \Config\Database::connect();
		
		// 獲取訂單和學生信息
		$order = $this->select('orders.*, students.name as student_name, students.class_name, students.account')
					  ->join('students', 'students.id = orders.student_id', 'left')
					  ->where('orders.id', $orderId)
					  ->first();
		
		if (!$order) {
			return null;
		}
		
		// 設置默認值
		$order['student_name'] = $order['student_name'] ?? '未提供';
		$order['class_name'] = $order['class_name'] ?? '未提供班級';
		$order['account'] = $order['account'] ?? '未提供帳號';
		
		// ✅ 獲取訂單項目，同時關聯 photos（含班別／類型，供完整相片名）
		$items = $db->table('order_items')
					->select('order_items.*,
						photos.photo_no,
						photos.title as photo_title,
						photos.class_name,
						photos.restricted_to,
						photos.is_class_photo,
						photos.is_group_photo,
						photos.is_teacher_photo,
						photos.is_public,
						photos.is_personal_photo')
					->join('photos', 'photos.id = order_items.photo_id', 'left')
					->where('order_items.order_id', $orderId)
					->orderBy('order_items.id', 'ASC')
					->get()
					->getResultArray();

		helper('photo');
		foreach ($items as &$item) {
			$item['photo_title'] = photo_display_name([
				'title'             => $item['photo_title'] ?? '',
				'photo_no'          => $item['photo_no'] ?? '',
				'class_name'        => $item['class_name'] ?? '',
				'restricted_to'     => $item['restricted_to'] ?? '',
				'is_class_photo'    => $item['is_class_photo'] ?? 0,
				'is_group_photo'    => $item['is_group_photo'] ?? 0,
				'is_teacher_photo'  => $item['is_teacher_photo'] ?? 0,
				'is_public'         => $item['is_public'] ?? 0,
				'is_personal_photo' => $item['is_personal_photo'] ?? 0,
			]);
		}
		unset($item);
		
		$order['items'] = $items;
		
		return $order;
	}

    /**
     * 獲取學生的訂單列表
     */
    public function getByStudent($studentId)
    {
        return $this->where('student_id', $studentId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * 獲取訂單列表（管理員用）
     */
   public function getAdminOrders($filters = [], ?int $page = null, ?int $perPage = null)
	{
		$this->select('orders.*, 
					   students.name as student_name, 
					   students.class_name, 
					   students.student_no,
					   students.account,
					   schools.name as school_name,
					   schools.code as school_code')
			 ->join('students', 'students.id = orders.student_id', 'left')
			 ->join('schools', 'schools.id = students.school_id', 'left');  // ✅ 加入這行
		
		// ============================================================
		// 過濾條件
		// ============================================================
		
		// 狀態
		if (!empty($filters['status'])) {
			$this->where('orders.status', $filters['status']);
		}
		
		// 付款方式
		if (!empty($filters['payment_method'])) {
			$this->where('orders.payment_method', $filters['payment_method']);
		}
		
		// 學校
		if (!empty($filters['school_id'])) {
			$this->where('students.school_id', $filters['school_id']);
		}
		
		// 班別
		if (!empty($filters['class'])) {
			$this->where('students.class_name', $filters['class']);
		}
		
		// ✅ 開始日期（加上時間範圍）
		if (!empty($filters['date_from'])) {
			$this->where('orders.created_at >=', $filters['date_from'] . ' 00:00:00');
		}
		
		// ✅ 結束日期（加上時間範圍）
		if (!empty($filters['date_to'])) {
			$this->where('orders.created_at <=', $filters['date_to'] . ' 23:59:59');
		}
		
		// 搜尋
		if (!empty($filters['search'])) {
			$this->groupStart()
				 ->like('orders.order_no', $filters['search'])
				 ->orLike('students.name', $filters['search'])
				 ->orLike('students.account', $filters['search'])
				 ->groupEnd();
		}
		
		$this->orderBy('orders.created_at', 'DESC');

		if ($perPage === null) {
			return $this->findAll();
		}

		$perPage = max(1, $perPage);
		$page = max(1, (int) $page);
		$total = $this->countAllResults(false);
		$totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
		if ($page > $totalPages) {
			$page = $totalPages;
		}

		return [
			'orders' => $this->findAll($perPage, ($page - 1) * $perPage),
			'total' => $total,
			'totalPages' => $totalPages,
			'currentPage' => $page,
			'perPage' => $perPage,
		];
	}

    /**
     * 更新訂單狀態
     */
    public function updateStatus($orderId, $status, $notes = null)
    {
        $data = ['status' => $status];
        if ($notes) {
            $data['notes'] = $notes;
        }
        if ($status === self::STATUS_PAID) {
            $order = $this->find($orderId);
            $total = (float) ($order['total_amount'] ?? 0);
            $paid  = (float) ($order['paid_amount'] ?? 0);
            // Same as confirm-school-payment: if marked paid but no received amount recorded, fill payable total.
            if ($paid <= 0 && $total > 0) {
                $data['paid_amount'] = $total;
            }
            $data['paid_at'] = !empty($order['paid_at']) ? $order['paid_at'] : date('Y-m-d H:i:s');
        }
        if ($status === self::STATUS_REFUNDED) {
            $this->ensureRefundedStatus();
        }
        return $this->update($orderId, $data);
    }

    public function markRefunded(int $orderId, ?string $notes = null): bool
    {
        $data = [];
        if ($notes !== null) {
            $data['notes'] = $notes;
        }
        try {
            $this->ensureRefundedStatus();
            $data['status'] = self::STATUS_REFUNDED;
            if ($this->update($orderId, $data)) {
                return true;
            }
        } catch (\Throwable $e) {
            log_message('error', 'mark refunded failed: ' . $e->getMessage());
        }
        $data['status'] = self::STATUS_CANCELLED;
        return (bool)$this->update($orderId, $data);
    }

    public function ensureRefundedStatus(): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db = db_connect();
        $row = $db->query("SHOW COLUMNS FROM orders LIKE 'status'")->getRowArray();
        $type = (string)($row['Type'] ?? '');
        if (!str_contains($type, 'refunded')) {
            $db->query("ALTER TABLE orders MODIFY status ENUM('pending','paid','processing','completed','cancelled','refunded') NULL DEFAULT 'pending'");
        }
        $ready = true;
    }

    public function healSuccessfulRefunds(): void
    {
        $rows = db_connect()->table('orders')
            ->select('id, status, notes')
            ->whereIn('status', [self::STATUS_PAID, self::STATUS_PROCESSING, self::STATUS_COMPLETED, self::STATUS_REFUNDED])
            ->like('notes', 'KPay退款')
            ->get()
            ->getResultArray();
        $status = self::STATUS_REFUNDED;
        $statusReady = false;
        foreach ($rows as $row) {
            $notes = (string)($row['notes'] ?? '');
            if (!self::refundNoteSucceeded($notes)) {
                continue;
            }
            $rewritten = self::rewriteRefundCallbackNotes($notes);
            $update = [];
            if ($rewritten !== $notes) {
                $update['notes'] = $rewritten;
            }
            if (($row['status'] ?? '') !== self::STATUS_REFUNDED) {
                if (!$statusReady) {
                    try {
                        $this->ensureRefundedStatus();
                    } catch (\Throwable $e) {
                        log_message('error', 'refunded status column: ' . $e->getMessage());
                        $status = self::STATUS_CANCELLED;
                    }
                    $statusReady = true;
                }
                $update['status'] = $status;
            }
            if ($update !== []) {
                db_connect()->table('orders')->where('id', (int)$row['id'])->update($update);
            }
        }
    }

    public static function rewriteRefundCallbackNotes(string $notes): string
    {
        $lines = preg_split('/\R/u', $notes);
        if (!$lines) {
            return $notes;
        }
        $seenRefund = false;
        foreach ($lines as &$line) {
            if (str_contains($line, 'KPay退款') && preg_match('/成功/u', $line) && !preg_match('/失敗|餘額不足|不成功|原訂單不存在/u', $line)) {
                $seenRefund = true;
                continue;
            }
            if ($seenRefund && str_contains($line, 'KPay 付款成功')) {
                $line = str_replace('KPay 付款成功', 'KPay 退款成功', $line);
            }
        }
        unset($line);
        return implode("\n", $lines);
    }

    public static function refundNoteSucceeded(string $notes): bool
    {
        foreach (preg_split('/\R/u', $notes) ?: [] as $line) {
            if (!str_contains($line, 'KPay退款')) {
                continue;
            }
            if (preg_match('/失敗|餘額不足|不成功|原訂單不存在/u', $line)) {
                continue;
            }
            if (preg_match('/成功/u', $line)) {
                return true;
            }
        }
        return false;
    }

    /**
     * 統計訂單數據
     */
    public function getStats($filters = [])
	{
		$this->select('
			COUNT(*) as total_orders,
			SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_orders,
			SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as paid_orders,
			SUM(CASE WHEN status = "processing" THEN 1 ELSE 0 END) as processing_orders,
			SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_orders,
			SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_orders,
			SUM(CASE WHEN status = "refunded" THEN 1 ELSE 0 END) as refunded_orders,
			SUM(total_amount) as total_amount,
			SUM(CASE WHEN status IN ("paid", "processing", "completed") THEN total_amount ELSE 0 END) as paid_amount
		');
		
		if (!empty($filters['school_id'])) {
			$this->join('students', 'students.id = orders.student_id')
				 ->where('students.school_id', $filters['school_id']);
		}
		
		$result = $this->first();
		
		// ✅ 確保返回的數據包含所有字段，避免 null
		$defaults = [
			'total_orders' => 0,
			'pending_orders' => 0,
			'paid_orders' => 0,
			'processing_orders' => 0,
			'completed_orders' => 0,
			'cancelled_orders' => 0,
			'refunded_orders' => 0,
			'total_amount' => 0,
			'paid_amount' => 0
		];
		
		return array_merge($defaults, (array)$result);
	}

    /**
     * 獲取訂單統計（按日）
     */
    public function getDailyStats($days = 30)
    {
        $dateFrom = date('Y-m-d', strtotime("-$days days"));
        
        return $this->select('
            DATE(created_at) as date,
            COUNT(*) as count,
            SUM(total_amount) as amount
        ')->where('created_at >=', $dateFrom)
          ->groupBy('DATE(created_at)')
          ->orderBy('date', 'ASC')
          ->findAll();
    }
}