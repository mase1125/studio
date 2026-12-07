<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicYearModel extends Model
{
    protected $table = 'academic_years';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'start_date', 'end_date', 'is_current'];
    protected $useTimestamps = false;

    public function getCurrent()
	{
		// ✅ 如果有明確設定，使用設定的學年
		$current = $this->where('is_current', 1)->first();
		if ($current) {
			return $current;
		}
		
		// ✅ 如果沒有設定，自動根據日期判斷
		return $this->getAutoDetectedYear();
	}

    public function setCurrent($id)
    {
        // 先將所有學年設為非當前（排除自己）
        $this->where('id !=', $id)->set('is_current', 0)->update();
        // 再將指定學年設為當前
        return $this->update($id, ['is_current' => 1]);
    }
	
	public function getAutoDetectedYear()
	{
		$year = date('Y');
		$month = date('n');
		
		if ($month >= 9) {
			$name = $year . '-' . ($year + 1) . ' 學年';
			$start = $year . '-09-01';
			$end = ($year + 1) . '-08-31';
		} else {
			$name = ($year - 1) . '-' . $year . ' 學年';
			$start = ($year - 1) . '-09-01';
			$end = $year . '-08-31';
		}
		
		// 檢查是否已存在
		$existing = $this->where('name', $name)->first();
		if ($existing) {
			// 設為當前
			$this->setCurrent($existing['id']);
			return $existing;
		}
		
		// 創建新學年
		$id = $this->insert([
			'name' => $name,
			'start_date' => $start,
			'end_date' => $end,
			'is_current' => 1
		]);
		
		return $this->find($id);
	}

    public function getOptions()
    {
        $result = $this->orderBy('start_date', 'DESC')->findAll();
        $options = [];
        foreach ($result as $row) {
            $options[$row['id']] = $row['name'] . ($row['is_current'] ? ' (當前)' : '');
        }
        return $options;
    }
}