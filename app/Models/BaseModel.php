<?php

namespace App\Models;

use CodeIgniter\Model;

class BaseModel extends Model
{
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $useSoftDeletes = false;

    /**
     * 獲取單筆資料，若無則返回 null
     */
    public function getById($id)
    {
        return $this->find($id);
    }

    /**
     * 獲取所有資料
     */
    public function getAll($orderBy = null, $orderDir = 'ASC')
    {
        if ($orderBy) {
            $this->orderBy($orderBy, $orderDir);
        }
        return $this->findAll();
    }

    /**
     * 新增或更新資料
     */
    public function saveOrUpdate($data, $id = null)
    {
        if ($id) {
            $this->update($id, $data);
            return $id;
        }
        return $this->insert($data);
    }

    /**
     * 批量更新
     */
    public function bulkUpdate($ids, $data)
    {
        if (empty($ids)) {
            return false;
        }
        return $this->whereIn('id', $ids)->set($data)->update();
    }

    /**
     * 啟用/停用
     */
    public function toggleStatus($id, $field = 'is_active')
    {
        $data = $this->find($id);
        if (!$data) {
            return false;
        }
        $newStatus = $data[$field] == 1 ? 0 : 1;
        return $this->update($id, [$field => $newStatus]);
    }
}