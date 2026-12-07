<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'email', 'name', 'role', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function validateLogin($username, $password)
    {
        // 先查詢使用者
        $admin = $this->where('username', $username)
                      ->where('is_active', 1)
                      ->first();
        
        if (!$admin) {
            log_message('debug', 'Admin not found: ' . $username);
            return null;
        }

        // 驗證密碼
        if (password_verify($password, $admin['password'])) {
            unset($admin['password']);
            return $admin;
        }

        log_message('debug', 'Password verification failed for: ' . $username);
        return null;
    }

    // 輔助方法：創建管理員（密碼自動加密）
    public function createAdmin($data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->insert($data);
    }

    // 輔助方法：更新密碼
    public function updatePassword($id, $newPassword)
    {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $hashed]);
    }
}