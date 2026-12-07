<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AdminLogin extends BaseController
{
    public function index()
    {
        if (session()->get('is_admin')) {
            return redirect()->to('/admin');
        }

        $data = [
            'page_title' => '管理後台登入'
        ];
        return view('admin/login', $data);
    }

    public function login()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', '請輸入使用者名稱和密碼');
        }

        $adminModel = new AdminModel();
        
        // 除錯：檢查是否找到使用者
        $admin = $adminModel->where('username', $username)->first();
        if (!$admin) {
            log_message('debug', 'Admin not found: ' . $username);
            return redirect()->back()->with('error', '使用者名稱或密碼錯誤');
        }

        // 驗證密碼
        if (!password_verify($password, $admin['password'])) {
            log_message('debug', 'Password mismatch for: ' . $username);
            return redirect()->back()->with('error', '使用者名稱或密碼錯誤');
        }

        // 登入成功
        unset($admin['password']);
        session()->set([
            'admin_id' => $admin['id'],
            'admin_name' => $admin['name'],
            'admin_username' => $admin['username'],
            'admin_role' => $admin['role'],
            'is_admin' => true
        ]);

        return redirect()->to('/admin')->with('success', '歡迎 ' . $admin['name'] . '！');
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin_name', 'admin_username', 'admin_role', 'is_admin']);
        return redirect()->to('/admin/login')->with('success', '已成功登出');
    }
}