<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\SchoolModel;
use App\Models\AcademicYearModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/product');
        }

        $data = [
            'page_title' => '家長登入'
        ];
        return view('auth/login', $data);
    }

    // ============================================================
    // 登入
    // ============================================================
    public function login()
    {
        $account = $this->request->getPost('account');
        $pin = $this->request->getPost('pin');

        if (empty($account) || empty($pin)) {
            return redirect()->back()->with('error', '請輸入帳號和 PIN 碼')->withInput();
        }

        $account = strtoupper(trim($account));
        $pin = trim($pin);

        // ============================================================
        // ✅ PIN 碼格式驗證（6-8 位數字）
        // ============================================================
        if (!preg_match('/^[0-9]{6,8}$/', $pin)) {
            return redirect()->back()
                ->with('error', 'PIN 碼必須是 6-8 位數字，請參閱學校發出的通告')
                ->withInput();
        }

        $studentModel = new StudentModel();
        $student = $studentModel->validateLogin($account, $pin);

        if (!$student) {
            log_message('info', 'Login failed for account: ' . $account);
            return redirect()->back()->with('error', '帳號或 PIN 碼錯誤，請重新輸入')->withInput();
        }

        // ============================================================
        // ✅ 獲取學年資訊
        // ============================================================
        $academicYearModel = new AcademicYearModel();
        $academicYear = null;
        if (!empty($student['academic_year_id'])) {
            $academicYear = $academicYearModel->find($student['academic_year_id']);
        }
        if (!$academicYear) {
            $academicYear = $academicYearModel->getCurrent();
        }

        // 獲取學校資訊
        $schoolModel = new SchoolModel();
        $school = $schoolModel->find($student['school_id']);

        // ============================================================
        // 設定 Session
        // ============================================================
        session()->set([
            'student_id'          => $student['id'],
            'student_name'        => $student['name'],
            'school_id'           => $student['school_id'],
            'school_name'         => $school ? $school['name'] : '',
            'class_name'          => $student['class_name'],
            'account'             => $student['account'],
            'is_logged_in'        => true,
            'is_teacher' 		=> in_array($student['is_teacher'] ?? null, [true, 1, '1'], true)
                || (new \App\Models\PhotoModel())->isTeacherToken($student['class_name'] ?? ''),
            'academic_year_id'    => $student['academic_year_id'] ?? ($academicYear['id'] ?? null),
            'academic_year_name'  => $academicYear['name'] ?? ''
        ]);

        log_message('info', 'User logged in: ' . $account . ' (academic_year: ' . ($academicYear['name'] ?? 'N/A') . ')');

        return redirect()->to('/product')->with('success', '歡迎 ' . $student['name'] . '！');
    }

    // ============================================================
    // 登出
    // ============================================================
    public function logout()
    {
        $name = session()->get('student_name');
        session()->destroy();
        return redirect()->to('/')->with('success', $name . '，您已成功登出');
    }

    // ============================================================
    // 重設 PIN 碼（忘記密碼）
    // ============================================================
    public function resetPin()
    {
        $account = $this->request->getPost('account');
        $parentPhone = $this->request->getPost('parent_phone');

        if (empty($account) || empty($parentPhone)) {
            return $this->jsonError('請輸入帳號和家長電話');
        }

        $account = strtoupper(trim($account));
        $parentPhone = trim($parentPhone);

        $studentModel = new StudentModel();
        $student = $studentModel->where('account', $account)
                                ->where('parent_phone', $parentPhone)
                                ->first();

        if (!$student) {
            return $this->jsonError('找不到對應的學生資料，請確認帳號和電話是否正確');
        }

        // 重設 PIN 碼（6-8 位隨機）
        $newPin = $studentModel->resetPin($student['id']);

        // 可選：發送 SMS 通知
        // $this->sendSms($student['parent_phone'], '您的 Studio One 新 PIN 碼為: ' . $newPin);

        return $this->jsonSuccess([
            'pin' => $newPin,
            'student_name' => $student['name']
        ], 'PIN 碼已重設');
    }

    // ============================================================
    // 註冊（如果允許家長自行註冊）
    // ============================================================
    public function register()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/product');
        }

        $data = [
            'page_title' => '家長註冊'
        ];
        return view('auth/register', $data);
    }

    public function registerSubmit()
    {
        $rules = [
            'account'      => 'required|min_length[4]|max_length[50]',
            'student_name' => 'required|min_length[2]|max_length[50]',
            'parent_name'  => 'required|min_length[2]|max_length[50]',
            'parent_phone' => 'required|min_length[6]|max_length[20]',
            'parent_email' => 'required|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', '請正確填寫所有欄位')->withInput();
        }

        $account = strtoupper(trim($this->request->getPost('account')));

        $studentModel = new StudentModel();
        $student = $studentModel->where('account', $account)->first();

        if (!$student) {
            return redirect()->back()->with('error', '帳號不存在，請聯絡學校查詢')->withInput();
        }

        $studentModel->update($student['id'], [
            'parent_name'  => $this->request->getPost('parent_name'),
            'parent_phone' => $this->request->getPost('parent_phone'),
            'parent_email' => $this->request->getPost('parent_email')
        ]);

        return redirect()->to('auth/login')->with('success', '註冊成功！請使用學校提供的 PIN 碼登入');
    }

    // ============================================================
    // JSON 輔助方法
    // ============================================================
    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }
}