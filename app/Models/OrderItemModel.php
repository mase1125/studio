<?php

namespace App\Models;

class OrderItemModel extends BaseModel
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id', 'photo_id', 'spec_id', 'spec_name',
        'package_id', 'package_name',
        'unit_price', 'quantity', 'subtotal'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'order_id' => 'required|integer',
        // 套餐價格列使用 photo_id = 0 / spec_id = 0
        'photo_id' => 'permit_empty|integer|greater_than_equal_to[0]',
        'spec_id' => 'permit_empty|integer|greater_than_equal_to[0]',
        'package_id' => 'permit_empty|integer',
        'package_name' => 'permit_empty|max_length[100]',
        'quantity' => 'required|integer|greater_than_equal_to[1]',
        'unit_price' => 'required|numeric|greater_than_equal_to[0]',
        'subtotal' => 'required|numeric|greater_than_equal_to[0]'
    ];

    /**
     * 獲取訂單的項目
     */
    public function getByOrder($orderId)
    {
        return $this->where('order_id', $orderId)
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }

    /**
     * 批量新增訂單項目
     */
    public function insertBatchItems($orderId, $items)
    {
        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'order_id' => $orderId,
                'photo_id' => $item['photo_id'],
                'spec_id' => $item['spec_id'],
                'spec_name' => $item['spec_name'],
                'package_id' => $item['package_id'] ?? null,
                'package_name' => $item['package_name'] ?? '',
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'] ?? ($item['unit_price'] * $item['quantity'])
            ];
        }
        
        return $this->insertBatch($data);
    }

    /**
     * 獲取相片訂購統計
     */
    public function getPhotoStats($schoolId = null)
    {
        $this->select('
            photos.photo_no,
            photos.title,
            photos.class_name,
            COUNT(DISTINCT order_items.order_id) as order_count,
            SUM(order_items.quantity) as total_quantity,
            SUM(order_items.subtotal) as total_amount
        ')->join('photos', 'photos.id = order_items.photo_id');
        
        if ($schoolId) {
            $this->where('photos.school_id', $schoolId);
        }
        
        return $this->groupBy('order_items.photo_id')
                    ->orderBy('total_quantity', 'DESC')
                    ->findAll();
    }

    /**
     * 獲取規格訂購統計
     */
    public function getSpecStats($schoolId = null)
    {
        $this->select('
            order_items.spec_id,
            order_items.spec_name,
            COUNT(DISTINCT order_items.order_id) as order_count,
            SUM(order_items.quantity) as total_quantity,
            SUM(order_items.subtotal) as total_amount
        ');
        
        if ($schoolId) {
            $this->join('orders', 'orders.id = order_items.order_id')
                 ->join('students', 'students.id = orders.student_id')
                 ->where('students.school_id', $schoolId);
        }
        
        return $this->groupBy('order_items.spec_id')
                    ->orderBy('total_quantity', 'DESC')
                    ->findAll();
    }

    /**
     * ✅ 獲取物流報表（按相片匯總）
     * 
     * @param int    $schoolId    學校 ID
     * @param array  $statuses    訂單狀態
     * @param string $dateFrom    開始日期
     * @param string $dateTo      結束日期
     */
    public function getShippingReport($schoolId = null, $statuses = ['paid', 'processing', 'completed'], $dateFrom = null, $dateTo = null, $paymentMethod = null, $includePackageFees = false)
	{
		$db = \Config\Database::connect();
		
		if (empty($statuses)) {
			$statuses = ['paid', 'processing', 'completed'];
		}
		
		$statusList = "'" . implode("','", $statuses) . "'";

		$filters = '';
		if ($dateFrom) {
			$filters .= " AND o.created_at >= " . $db->escape($dateFrom . ' 00:00:00');
		}
		if ($dateTo) {
			$filters .= " AND o.created_at <= " . $db->escape($dateTo . ' 23:59:59');
		}
		if ($paymentMethod) {
			$filters .= " AND o.payment_method = " . $db->escape($paymentMethod);
		}
		
		// 級相的 class_name 只存年級（例如 6）。分班要按下單學生的班別（6A、6B），
		// 否則各班數量會被加成一筆年級總數。
		$classExpr = "CASE WHEN p.is_group_photo = 1 THEN COALESCE(NULLIF(st.class_name, ''), NULLIF(p.class_name, ''), '級相') ELSE p.class_name END";

		$sql = "
			SELECT 
				p.id as photo_id,
				p.photo_no,
				{$classExpr} as class_name,
				p.class_name as photo_class_name,
				p.is_group_photo,
				p.school_id,
				oi.spec_id,
				oi.spec_name,
				oi.unit_price,
				ps.size as spec_size,
				ps.type as spec_type,
				sc.name as school_name,
				COUNT(DISTINCT o.id) as order_count,
				SUM(oi.quantity) as total_quantity,
				SUM(oi.subtotal) as total_amount,
				0 as is_package_fee
			FROM order_items oi
			INNER JOIN orders o ON o.id = oi.order_id
			INNER JOIN photos p ON p.id = oi.photo_id
			LEFT JOIN students st ON st.id = o.student_id
			LEFT JOIN schools sc ON sc.id = p.school_id
			LEFT JOIN product_specs ps ON ps.id = oi.spec_id
			WHERE o.status IN ({$statusList})
		";
		
		if ($schoolId) {
			$sql .= " AND p.school_id = " . (int)$schoolId;
		}
		$sql .= $filters;
		
		$sql .= " GROUP BY p.id, oi.spec_id, oi.unit_price, ps.size, ps.type, {$classExpr}
				  ORDER BY sc.name ASC, p.photo_no ASC, {$classExpr} ASC, ps.size ASC,
				    CASE
				      WHEN ps.type LIKE '%基本%' OR oi.spec_name LIKE '%基本%' THEN 1
				      WHEN ps.type LIKE '%過膠%' OR oi.spec_name LIKE '%過膠%' THEN 2
				      WHEN ps.type LIKE '%裱卡%' OR oi.spec_name LIKE '%裱卡%' THEN 3
				      ELSE 9
				    END ASC,
				    oi.spec_name ASC";
		
		$rows = $db->query($sql)->getResultArray();

		// 套餐費用列的 photo_id = 0，不可與相片 INNER JOIN。
		// 金額要列入相片整合表，但數量維持 0，避免當成沖印張數。
		if ($includePackageFees) {
			$feeSql = "
				SELECT
					0 as photo_id,
					COALESCE(NULLIF(oi.package_name, ''), NULLIF(oi.spec_name, ''), '套餐費用') as photo_no,
					'套餐' as class_name,
					st.school_id as school_id,
					oi.spec_id,
					COALESCE(NULLIF(oi.spec_name, ''), '套餐費用') as spec_name,
					oi.unit_price,
					'套餐' as spec_size,
					'套餐費用' as spec_type,
					sc.name as school_name,
					COUNT(DISTINCT o.id) as order_count,
					0 as total_quantity,
					SUM(oi.subtotal) as total_amount,
					1 as is_package_fee
				FROM order_items oi
				INNER JOIN orders o ON o.id = oi.order_id
				INNER JOIN students st ON st.id = o.student_id
				LEFT JOIN schools sc ON sc.id = st.school_id
				WHERE o.status IN ({$statusList})
				  AND oi.photo_id = 0
			";
			if ($schoolId) {
				$feeSql .= " AND st.school_id = " . (int)$schoolId;
			}
			$feeSql .= $filters;
			$feeSql .= "
				GROUP BY st.school_id, sc.name, oi.package_id, oi.package_name, oi.spec_id, oi.spec_name, oi.unit_price
				ORDER BY sc.name ASC, oi.package_name ASC
			";
			$feeRows = $db->query($feeSql)->getResultArray();
			if ($feeRows) {
				$rows = array_merge($rows, $feeRows);
			}
		}

		return $rows;
	}
}