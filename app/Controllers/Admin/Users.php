<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Users extends BaseController
{
    private const ROLES = [
        'admin'   => '系統管理員',
        'manager' => '主管',
        'staff'   => '職員',
    ];

    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }
        session_write_close();

        $admins = (new AdminModel())
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($admins as &$admin) {
            unset($admin['password']);
        }

        return view('admin/users/index', [
            'page_title' => '用戶管理',
            'admins'     => $admins,
            'roles'      => self::ROLES,
            'current_id' => (int)session()->get('admin_id'),
        ]);
    }

    public function add()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $data = $this->collectInput(true);
        if ($error = $this->validateInput($data, null)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = new AdminModel();
        $id = $model->createAdmin([
            'username'  => $data['username'],
            'password'  => $data['password'],
            'email'     => $data['email'],
            'name'      => $data['name'],
            'role'      => $data['role'],
            'is_active' => $data['is_active'],
        ]);

        if (!$id) {
            $errors = $model->errors();
            $dbError = \Config\Database::connect()->error();
            $message = $errors ? implode(' ', $errors) : '';
            if ($message === '' && !empty($dbError['message'])) {
                $message = $dbError['message'];
            }
            return redirect()->back()->withInput()->with('error', $message !== '' ? $message : '新增失敗');
        }

        return redirect()->to('/admin/users')->with('success', '已新增用戶 ' . $data['name']);
    }

    public function edit($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $id = (int)$id;
        $model = new AdminModel();
        $admin = $model->find($id);
        if (!$admin) {
            return redirect()->to('/admin/users')->with('error', '找不到此用戶');
        }

        $data = $this->collectInput(false);
        if ($error = $this->validateInput($data, $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        if ((int)session()->get('admin_id') === $id && $data['is_active'] !== 1) {
            return redirect()->back()->with('error', '不能停用自己的帳號');
        }

        $update = [
            'username'  => $data['username'],
            'email'     => $data['email'],
            'name'      => $data['name'],
            'role'      => $data['role'],
            'is_active' => $data['is_active'],
        ];

        if ($model->update($id, $update) === false) {
            return redirect()->back()->withInput()->with('error', '更新失敗');
        }

        if ($data['password'] !== '') {
            $model->updatePassword($id, $data['password']);
        }

        if ((int)session()->get('admin_id') === $id) {
            session()->set([
                'admin_name'     => $data['name'],
                'admin_username' => $data['username'],
                'admin_role'     => $data['role'],
            ]);
        }

        return redirect()->to('/admin/users')->with('success', '已更新用戶 ' . $data['name']);
    }

    public function delete($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $id = (int)$id;
        if ((int)session()->get('admin_id') === $id) {
            return redirect()->to('/admin/users')->with('error', '不能刪除自己的帳號');
        }

        $model = new AdminModel();
        $admin = $model->find($id);
        if (!$admin) {
            return redirect()->to('/admin/users')->with('error', '找不到此用戶');
        }

        $activeCount = $model->where('is_active', 1)->countAllResults();
        if ((int)$admin['is_active'] === 1 && $activeCount <= 1) {
            return redirect()->to('/admin/users')->with('error', '至少要保留一個啟用中的用戶');
        }

        $model->delete($id);

        return redirect()->to('/admin/users')->with('success', '已刪除用戶 ' . $admin['name']);
    }

    private function collectInput(bool $passwordRequired): array
    {
        return [
            'username'  => trim((string)$this->request->getPost('username')),
            'email'     => trim((string)$this->request->getPost('email')),
            'name'      => trim((string)$this->request->getPost('name')),
            'role'      => trim((string)$this->request->getPost('role')),
            'password'  => (string)$this->request->getPost('password'),
            'is_active' => $this->request->getPost('is_active') === '1' ? 1 : 0,
            'password_required' => $passwordRequired,
        ];
    }

    private function validateInput(array $data, ?int $ignoreId): ?string
    {
        if ($data['username'] === '' || $data['name'] === '' || $data['email'] === '') {
            return '請填寫使用者名稱、姓名和電郵';
        }
        if (!isset(self::ROLES[$data['role']])) {
            return '請選擇有效角色';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return '電郵格式不正確';
        }
        if ($data['password_required'] && $data['password'] === '') {
            return '請設定密碼';
        }
        if ($data['password'] !== '' && strlen($data['password']) < 6) {
            return '密碼至少 6 個字元';
        }

        $usernameTaken = (new AdminModel())->where('username', $data['username']);
        if ($ignoreId) {
            $usernameTaken->where('id !=', $ignoreId);
        }
        if ($usernameTaken->first()) {
            return '使用者名稱已被使用';
        }

        $emailTaken = (new AdminModel())->where('email', $data['email']);
        if ($ignoreId) {
            $emailTaken->where('id !=', $ignoreId);
        }
        if ($emailTaken->first()) {
            return '電郵已被使用';
        }

        return null;
    }
}
