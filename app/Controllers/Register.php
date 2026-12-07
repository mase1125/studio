<?php

namespace App\Controllers;

use App\Models\StudentModel;

class Register extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/product');
        }

        $data = [
            'page_title' => '家長註冊'
        ];
        return view('auth/register', $data);
    }

    public function submit()
    {
        $rules = [
            'account' => 'required|min_length[4]|max_length[50]',
            'student_name' => 'required|min_length[2]|max_length[50]',
            'parent_name' => 'required|min_length[2]|max_length[50]',
            'parent_phone' => 'required|min_length[6]|max_length[20]',
            'parent_email' => 'required|valid_email',
            'pin_code' => 'required|min_length[4]|max_length[4]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', '請正確填寫所有欄位')->withInput();
        }

        $studentModel = new StudentModel();
        $student = $studentModel->where('account', $this->request->getPost('account'))
                                ->where('pin_code', $this->request->getPost('pin_code'))
                                ->first();

        if (!$student) {
            return redirect()->back()->with('error', '帳號或PIN碼錯誤，請確認後重新輸入')->withInput();
        }

        // 更新家長資料
        $studentModel->update($student['id'], [
            'parent_name' => $this->request->getPost('parent_name'),
            'parent_phone' => $this->request->getPost('parent_phone'),
            'parent_email' => $this->request->getPost('parent_email')
        ]);

        return redirect()->to('auth/login')->with('success', '註冊成功！請使用學校提供的 PIN 碼登入');
    }

    public function checkAccount()
    {
        $account = $this->request->getPost('account');
        
        if (empty($account)) {
            return $this->jsonError('請輸入帳號');
        }

        $studentModel = new StudentModel();
        $student = $studentModel->where('account', $account)->first();

        if ($student) {
            return $this->jsonSuccess([
                'exists' => true,
                'student_name' => $student['name']
            ], '帳號存在');
        }

        return $this->jsonSuccess([
            'exists' => false
        ], '帳號不存在');
    }
}