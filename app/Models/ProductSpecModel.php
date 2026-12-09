<?php

namespace App\Models;

class ProductSpecModel extends BaseModel
{
    protected $table = 'product_specs';
    protected $primaryKey = 'id';
    
    // ✅ 加入 school_id
    protected $allowedFields = [
        'school_id', 'name', 'size', 'type', 'price', 'allow_shipping', 'package_id', 'is_active', 'sort_order'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'name'  => 'required|max_length[50]',
        'size'  => 'required|max_length[20]',
        'price' => 'required|numeric|greater_than_equal_to[0]',
    ];

    // ============================================================
    // ✅ 取得指定學校的規格（含全域規格 fallback）
    // ============================================================
    public function getBySchool($schoolId = null, $onlyActive = true)
    {
        $builder = $this->db->table($this->table);
        
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }
        
        if ($schoolId) {
            // ✅ 學校專屬規格 + 全域規格
            $builder->groupStart()
                        ->where('school_id', $schoolId)
                        ->orWhere('school_id', null)
                    ->groupEnd();
        } else {
            // 只顯示全域規格
            $builder->where('school_id', null);
        }
        
        return $builder->orderBy('sort_order', 'ASC')
                       ->orderBy('size', 'ASC')
                       ->get()
                       ->getResultArray();
    }

    // ============================================================
    // ✅ 取得學校專屬規格（不含全域）
    // ============================================================
    public function getSchoolOnly($schoolId)
    {
        return $this->where('school_id', $schoolId)
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    // ============================================================
    // ✅ 取得規格選項（供下拉選單）
    // ============================================================
    public function getOptionsBySchool($schoolId = null)
    {
        $specs = $this->getBySchool($schoolId);
        
        $options = [];
        foreach ($specs as $spec) {
            $prefix = !empty($spec['school_id']) ? '[學校] ' : '[全域] ';
            $options[$spec['id']] = $prefix . $spec['size'] . ' - ' . $spec['name'] 
                                  . ' ($' . number_format($spec['price'], 2) . ')';
        }
        
        return $options;
    }

    // ============================================================
    // 原本的方法（保留）
    // ============================================================
    public function getGroupedBySize()
    {
        $result = $this->where('is_active', 1)
                       ->orderBy('sort_order', 'ASC')
                       ->findAll();
        
        $grouped = [];
        foreach ($result as $spec) {
            $size = $spec['size'];
            if (!isset($grouped[$size])) {
                $grouped[$size] = [];
            }
            $grouped[$size][] = $spec;
        }
        return $grouped;
    }

    public function getOptions()
    {
        $result = $this->where('is_active', 1)
                       ->orderBy('size', 'ASC')
                       ->orderBy('sort_order', 'ASC')
                       ->findAll();
        
        $options = [];
        foreach ($result as $row) {
            $options[$row['id']] = $row['size'] . ' - ' . $row['name'] 
                                 . ' ($' . number_format($row['price'], 2) . ')';
        }
        return $options;
    }

    public function getSizes()
    {
        return $this->distinct()
                    ->select('size')
                    ->where('is_active', 1)
                    ->orderBy('size', 'ASC')
                    ->findAll();
    }

    public function getPriceRange()
    {
        $result = $this->select('MIN(price) as min_price, MAX(price) as max_price')
                       ->where('is_active', 1)
                       ->first();
        
        return [
            'min' => $result['min_price'] ?? 0,
            'max' => $result['max_price'] ?? 0,
        ];
    }
	
	// ============================================================
	// ✅ 管理員規格列表（支援搜尋、排序、篩選、分頁）
	// ============================================================
	public function getAdminSpecsPaginated($filters = [], $page = 1, $perPage = 20)
	{
		$db = \Config\Database::connect();

		// ============================================================
		// 1. 基礎查詢（含學校名稱 + 使用次數）
		// ============================================================
		$builder = $db->table('product_specs ps')
			->select('
				ps.*,
				sc.name as school_name,
				pk.name as package_name,
				(SELECT COUNT(*) FROM photo_specs psp 
					WHERE psp.spec_id = ps.id AND psp.is_active = 1) as photo_usage_count,
				(SELECT COUNT(*) FROM order_items oi 
					WHERE oi.spec_id = ps.id) as order_usage_count
			')
			->join('schools sc', 'sc.id = ps.school_id', 'left')
			->join('packages pk', 'pk.id = ps.package_id', 'left');

		// ============================================================
		// 2. ✅ 搜尋（名稱、尺寸、類型）
		// ============================================================
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$builder->groupStart()
				->like('ps.name', $search)
				->orLike('ps.size', $search)
				->orLike('ps.type', $search)
				->orLike('ps.description', $search)
			->groupEnd();
		}

		// ============================================================
		// 3. ✅ 學校篩選（global / 學校ID）
		// ============================================================
		if (!empty($filters['school_id'])) {
			if ($filters['school_id'] === 'global') {
				$builder->where('ps.school_id', null);
			} else {
				$builder->groupStart()
					->where('ps.school_id', $filters['school_id'])
					->orWhere('ps.school_id', null)
				->groupEnd();
			}
		}

		// ============================================================
		// 4. ✅ 狀態篩選
		// ============================================================
		if (!empty($filters['status'])) {
			if ($filters['status'] === 'active') {
				$builder->where('ps.is_active', 1);
			} elseif ($filters['status'] === 'inactive') {
				$builder->where('ps.is_active', 0);
			}
		}

		// ============================================================
		// 5. ✅ 尺寸篩選
		// ============================================================
		if (!empty($filters['size'])) {
			$builder->where('ps.size', $filters['size']);
		}

		// ============================================================
		// 6. ✅ 類型篩選
		// ============================================================
		if (!empty($filters['type'])) {
			$builder->where('ps.type', $filters['type']);
		}

		// ============================================================
		// 7. ✅ 價格範圍
		// ============================================================
		if (!empty($filters['price_min'])) {
			$builder->where('ps.price >=', (float)$filters['price_min']);
		}
		if (!empty($filters['price_max'])) {
			$builder->where('ps.price <=', (float)$filters['price_max']);
		}

		// ============================================================
		// 8. ✅ 計算總數
		// ============================================================
		$total = $builder->countAllResults(false);

		// ============================================================
		// 9. ✅ 排序
		// ============================================================
		$sortBy = $filters['sort_by'] ?? 'id_desc';
		$sortDir = 'DESC';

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
		$allowedSortFields = ['id', 'name', 'size', 'type', 'price', 'sort_order', 'photo_usage_count', 'order_usage_count', 'created_at'];
		if (!in_array($sortBy, $allowedSortFields)) {
			$sortBy = 'id';
		}

		// ✅ 使用次數排序要用別名
		if (in_array($sortBy, ['photo_usage_count', 'order_usage_count'])) {
			$builder->orderBy($sortBy, $sortDir);
		} else {
			$builder->orderBy('ps.' . $sortBy, $sortDir);
		}

		// ============================================================
		// 10. ✅ 分頁
		// ============================================================
		$offset = ($page - 1) * $perPage;
		$builder->limit($perPage, $offset);

		$specs = $builder->get()->getResultArray();

		return [
			'specs'       => $specs,
			'total'       => $total,
			'totalPages'  => ceil($total / $perPage),
			'currentPage' => $page,
			'perPage'     => $perPage,
		];
	}

	/**
	 * ✅ 取得規格的篩選選項（尺寸、類型）
	 */
	public function getFilterOptions()
	{
		$db = \Config\Database::connect();

		$sizes = $db->table('product_specs')
			->select('size')
			->distinct()
			->where('size IS NOT NULL')
			->where('size !=', '')
			->orderBy('size', 'ASC')
			->get()
			->getResultArray();
		$sizes = array_column($sizes, 'size');

		$types = $db->table('product_specs')
			->select('type')
			->distinct()
			->where('type IS NOT NULL')
			->where('type !=', '')
			->orderBy('type', 'ASC')
			->get()
			->getResultArray();
		$types = array_column($types, 'type');

		return [
			'sizes' => $sizes,
			'types' => $types,
		];
	}

	/**
	 * ✅ 取得規格統計摘要
	 */
	public function getSummaryStats()
	{
		$db = \Config\Database::connect();

		$total = $db->table('product_specs')->countAllResults();
		$active = $db->table('product_specs')->where('is_active', 1)->countAllResults();
		$inactive = $db->table('product_specs')->where('is_active', 0)->countAllResults();
		$global = $db->table('product_specs')->where('school_id', null)->countAllResults();
		$schoolSpecific = $db->table('product_specs')->where('school_id IS NOT NULL', null, false)->countAllResults();

		return [
			'total'           => $total,
			'active'          => $active,
			'inactive'        => $inactive,
			'global'          => $global,
			'school_specific' => $schoolSpecific,
		];
	}

	/**
	 * ✅ 把全域規格複製為指定學校的專屬規格
	 *
	 * 新增學校時呼叫，只套用啟用中的全域規格。
	 * 已存在同名+同尺寸的學校規格則跳過，避免重複。
	 *
	 * @param int $schoolId
	 * @return int 實際新增筆數
	 */
	public function applyGlobalSpecsToSchool($schoolId)
	{
		$schoolId = (int)$schoolId;
		if ($schoolId <= 0) {
			return 0;
		}

		$db = \Config\Database::connect();

		// ✅ 只複製啟用中的全域規格
		$globalSpecs = $db->table($this->table)
			->where('school_id IS NULL', null, false)
			->where('is_active', 1)
			->orderBy('sort_order', 'ASC')
			->orderBy('id', 'ASC')
			->get()
			->getResultArray();

		if (empty($globalSpecs)) {
			log_message('warning', "applyGlobalSpecsToSchool({$schoolId}): 沒有啟用中的全域規格可套用");
			return 0;
		}

		$existing = $db->table($this->table)
			->where('school_id', $schoolId)
			->get()
			->getResultArray();

		$existingKeys = [];
		foreach ($existing as $row) {
			$key = mb_strtolower(trim($row['name'] ?? '') . '|' . trim($row['size'] ?? ''));
			$existingKeys[$key] = true;
		}

		$copied = 0;
		$now = date('Y-m-d H:i:s');

		foreach ($globalSpecs as $spec) {
			$key = mb_strtolower(trim($spec['name'] ?? '') . '|' . trim($spec['size'] ?? ''));
			if (isset($existingKeys[$key])) {
				continue;
			}

			$insert = [
				'school_id'   => $schoolId,
				'name'        => $spec['name'],
				'size'        => $spec['size'],
				'type'        => $spec['type'] ?? null,
				'price'       => $spec['price'],
				'allow_shipping' => (int) ($spec['allow_shipping'] ?? 0),
				'package_id'  => !empty($spec['package_id']) ? (int) $spec['package_id'] : null,
				'is_active'   => 1,
				'sort_order'  => (int)($spec['sort_order'] ?? 0),
				'is_default'  => (int)($spec['is_default'] ?? 0),
				'description' => $spec['description'] ?? null,
				'created_at'  => $now,
				'updated_at'  => $now,
			];

			if ($db->table($this->table)->insert($insert)) {
				$newId = (int) $db->insertID();
				$links = $db->table('product_spec_shipping')->where('spec_id', (int) $spec['id'])->get()->getResultArray();
				foreach ($links as $link) {
					$db->table('product_spec_shipping')->insert([
						'spec_id' => $newId,
						'shipping_option_id' => (int) $link['shipping_option_id'],
					]);
				}
				$copied++;
				$existingKeys[$key] = true;
			} else {
				log_message('error', 'applyGlobalSpecsToSchool insert failed: ' . json_encode($insert) . ' err=' . json_encode($db->error()));
			}
		}

		log_message('info', "applyGlobalSpecsToSchool({$schoolId}): copied {$copied} / " . count($globalSpecs));
		return $copied;
	}
}