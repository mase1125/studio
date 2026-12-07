<?php

namespace App\Models;

class SettingModel extends BaseModel
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['key', 'value', 'group'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * 獲取設定值
     * 
     * @param string $key 設定鍵名
     * @param mixed $default 預設值
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $result = $this->where('key', $key)->first();
        return $result ? $result['value'] : $default;
    }

    /**
     * 儲存設定值（新增或更新）
     * 
     * @param string $key 設定鍵名
     * @param mixed $value 設定值
     * @param string $group 分組名稱
     * @return bool|int
     */
    public function saveSetting($key, $value, $group = 'general')
    {
        // 如果 value 是陣列，轉為 JSON
        if (is_array($value)) {
            $value = json_encode($value);
        }

        $existing = $this->where('key', $key)->first();
        
        if ($existing) {
            // 更新現有設定
            return $this->update($existing['id'], [
                'value' => $value,
                'group' => $group
            ]);
        }
        
        // 新增設定
        return $this->insert([
            'key' => $key,
            'value' => $value,
            'group' => $group
        ]);
    }

    /**
     * 批量儲存設定
     * 
     * @param array $settings 設定陣列 ['key' => 'value', ...]
     * @param string $group 分組名稱
     * @return int 成功儲存數量
     */
    public function saveBulk($settings, $group = 'general')
    {
        $success = 0;
        foreach ($settings as $key => $value) {
            if ($this->saveSetting($key, $value, $group)) {
                $success++;
            }
        }
        return $success;
    }

    /**
     * 獲取分組的所有設定
     * 
     * @param string $group 分組名稱
     * @return array
     */
    public function getGroup($group)
    {
        return $this->where('group', $group)->findAll();
    }

    /**
     * 獲取分組的所有設定（鍵值對格式）
     * 
     * @param string $group 分組名稱
     * @return array
     */
    public function getGroupKeyValue($group)
    {
        $result = $this->where('group', $group)->findAll();
        $settings = [];
        foreach ($result as $row) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    }

    /**
     * 獲取所有設定（鍵值對格式）
     * 
     * @return array
     */
    public function getAllKeyValue()
    {
        $result = $this->findAll();
        $settings = [];
        foreach ($result as $row) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    }

    /**
     * 獲取所有設定（按分組整理）
     * 
     * @return array
     */
    public function getAllGrouped()
    {
        $result = $this->findAll();
        $settings = [];
        foreach ($result as $row) {
            if (!isset($settings[$row['group']])) {
                $settings[$row['group']] = [];
            }
            $settings[$row['group']][$row['key']] = $row['value'];
        }
        return $settings;
    }

    /**
     * 刪除設定
     * 
     * @param string $key 設定鍵名
     * @return bool
     */
    public function deleteSetting($key)
    {
        return $this->where('key', $key)->delete();
    }

    /**
     * 刪除分組的所有設定
     * 
     * @param string $group 分組名稱
     * @return bool
     */
    public function deleteGroup($group)
    {
        return $this->where('group', $group)->delete();
    }

    /**
     * 檢查設定是否存在
     * 
     * @param string $key 設定鍵名
     * @return bool
     */
    public function has($key)
    {
        return $this->where('key', $key)->countAllResults() > 0;
    }

    /**
     * 獲取多個設定值
     * 
     * @param array $keys 設定鍵名陣列
     * @return array
     */
    public function getMultiple($keys)
    {
        $result = $this->whereIn('key', $keys)->findAll();
        $settings = [];
        foreach ($result as $row) {
            $settings[$row['key']] = $row['value'];
        }
        // 補上不存在的 key
        foreach ($keys as $key) {
            if (!isset($settings[$key])) {
                $settings[$key] = null;
            }
        }
        return $settings;
    }

    /**
     * 搜尋設定
     * 
     * @param string $keyword 關鍵字
     * @return array
     */
    public function search($keyword)
    {
        return $this->like('key', $keyword)
                    ->orLike('value', $keyword)
                    ->orLike('group', $keyword)
                    ->findAll();
    }

    /**
     * 取得所有分組名稱
     * 
     * @return array
     */
    public function getGroups()
    {
        return $this->distinct()
                    ->select('group')
                    ->findAll();
    }

    /**
     * 取得設定統計
     * 
     * @return array
     */
    public function getStats()
    {
        $total = $this->countAll();
        $groups = $this->getGroups();
        $groupStats = [];
        foreach ($groups as $group) {
            $groupStats[$group['group']] = $this->where('group', $group['group'])->countAllResults();
        }
        
        return [
            'total' => $total,
            'groups' => $groupStats
        ];
    }
}