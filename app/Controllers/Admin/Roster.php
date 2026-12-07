<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\SchoolModel;
use App\Models\AcademicYearModel;
use App\Traits\FilterPersistence;  

class Roster extends BaseController
{
	use FilterPersistence;
    
	public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$schoolModel = new SchoolModel();
		$studentModel = new StudentModel();
		$academicYearModel = new AcademicYearModel();

		// ============================================================
		// ✅ 優先 URL，其次 Session（篩選保留）
		// ============================================================
		$schoolId = $this->getFilter('school_id', 'roster');
		$class    = $this->getFilter('class', 'roster');
		$status   = $this->getFilter('status', 'roster');
		$role     = $this->getFilter('role', 'roster');
		$search   = $this->getFilter('search', 'roster');

		// ============================================================
		// ✅ 儲存篩選到 Session
		// ============================================================
		$this->saveFilters('roster', [
			'school_id' => $schoolId,
			'class'     => $class,
			'status'    => $status,
			'role'      => $role,
			'search'    => $search,
		]);

		$schools = $schoolModel->getWithYear();
		$classes = [];
		$students = [];
		$teachers = [];

		if ($schoolId) {
			// 班別列表
			$classes = $studentModel->getClasses($schoolId);

			// 建立學生查詢
			$builder = $studentModel->where('school_id', $schoolId);

			// 當前學年
			$currentYear = $academicYearModel->getCurrent();
			if ($currentYear) {
				$builder->where('academic_year_id', $currentYear['id']);
			}

			// 班別篩選
			if ($class) {
				$builder->where('class_name', $class);
			}

			// 狀態篩選
			if ($status === 'active') {
				$builder->where('is_active', 1);
			} elseif ($status === 'inactive') {
				$builder->where('is_active', 0);
			}

			// 身份篩選
			if ($role === 'teacher') {
				$builder->where('is_teacher', 1);
			} elseif ($role === 'student') {
				$builder->where('is_teacher', 0);
			}

			// 搜尋
			if ($search) {
				$builder->groupStart()
						->like('name', $search)
						->orLike('student_no', $search)
						->orLike('account', $search)
						->groupEnd();
			}

			$students = $builder->orderBy('class_name', 'ASC')
							   ->orderBy('student_no', 'ASC')
							   ->findAll();

			// 獲取老師列表
			$teacherBuilder = $studentModel->where('is_teacher', 1)
										   ->where('is_active', 1)
										   ->where('school_id', $schoolId);
			if ($currentYear) {
				$teacherBuilder->where('academic_year_id', $currentYear['id']);
			}
			$teachers = $teacherBuilder->orderBy('name', 'ASC')->findAll();
		}

		$data = [
			'page_title'       => '名冊管理',
			'schools'          => $schools,
			'classes'          => $classes,
			'students'         => $students,
			'teachers'         => $teachers,
			'selected_school'  => $schoolId,
			'selected_class'   => $class,
			'selected_status'  => $status,
			'selected_role'    => $role,
			'search'           => $search,
			'has_filters'      => $this->hasFilters('roster'),  // ✅ 判斷是否顯示清除按鈕
		];

		return view('admin/roster/index', $data);
	}
	
	public function clearFilters()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close(); 
		$this->clearPageFilters('roster');

		return $this->jsonSuccess([], '已清除篩選');
	}

	public function teachers()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $studentModel = new StudentModel();
        $schoolModel = new SchoolModel();

        $schoolId = $this->request->getGet('school_id');
        $search = $this->request->getGet('search');

        $teachers = $studentModel->getTeachers($schoolId, $search);
        $schools = $schoolModel->getOptions();

        $schoolNames = [];
        foreach ($schools as $id => $name) {
            $schoolNames[$id] = $name;
        }

        foreach ($teachers as &$teacher) {
            $teacher['school_name'] = $schoolNames[$teacher['school_id']] ?? '未設定學校';
        }

        $data = [
            'page_title'      => '老師列表',
            'teachers'        => $teachers,
            'schools'         => $schools,
            'selected_school' => $schoolId,
            'teacher_count'   => count($teachers),
            'search'          => $search,
        ];

        return view('admin/roster/teachers', $data);
    }

    // ============================================================
    // ✅ 匯出 Excel (修復版)
    // ============================================================
    public function export($schoolId)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$schoolModel = new SchoolModel();
		$school = $schoolModel->find($schoolId);
		if (!$school) {
			return redirect()->back()->with('error', '學校不存在');
		}

		// ✅ 接收篩選條件
		$class  = $this->request->getGet('class');
		$status = $this->request->getGet('status');
		$role   = $this->request->getGet('role');
		$search = $this->request->getGet('search');

		// ✅ 使用統一的篩選方法
		$students = $this->getFilteredStudents($schoolId, $class, $status, $role, $search);

		if (empty($students)) {
			return redirect()->back()->with('error', '沒有符合條件的學生資料可匯出');
		}

		// ============================================================
		// ✅ 取得開放期間
		// ============================================================
		$studentOpenDate  = !empty($school['student_order_open_date']) 
			? date('Y-m-d', strtotime($school['student_order_open_date'])) : null;
		$studentCloseDate = !empty($school['student_order_close_date']) 
			? date('Y-m-d', strtotime($school['student_order_close_date'])) : null;
		$teacherOpenDate  = !empty($school['teacher_order_open_date']) 
			? date('Y-m-d', strtotime($school['teacher_order_open_date'])) : null;
		$teacherCloseDate = !empty($school['teacher_order_close_date']) 
			? date('Y-m-d', strtotime($school['teacher_order_close_date'])) : null;

		require_once ROOTPATH . 'vendor/autoload.php';
		
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// 標題
		$sheet->setCellValue('A1', '學生名冊');
		$sheet->mergeCells('A1:H1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A2', '學校: ' . $school['name'] . $this->buildFilterText($class, $status, $role, $search));
		$sheet->mergeCells('A2:H2');
		$sheet->getStyle('A2')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A3', '匯出日期: ' . date('Y-m-d H:i:s'));
		$sheet->mergeCells('A3:H3');
		$sheet->getStyle('A3')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// ============================================================
		// ✅ 新增：開放期間
		// ============================================================
		$periodText = '選購開放期間 - 學生：' . 
			($studentOpenDate && $studentCloseDate 
				? $studentOpenDate . ' 至 ' . $studentCloseDate 
				: '未設定');
		
		if ($teacherOpenDate && $teacherCloseDate) {
			$periodText .= ' | 老師：' . $teacherOpenDate . ' 至 ' . $teacherCloseDate;
		}
		
		$sheet->setCellValue('A4', $periodText);
		$sheet->mergeCells('A4:H4');
		$sheet->getStyle('A4')->getFont()->setBold(true)->setSize(12);
		$sheet->getStyle('A4')->getFont()->getColor()->setARGB('FF1971C2');
		$sheet->getStyle('A4')->getFill()
			  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			  ->getStartColor()->setARGB('FFE7F5FF');
		$sheet->getStyle('A4')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// 表頭（往下移一行）
		$headers = ['班別', '學號', '姓名', '家長姓名', '家長電話', '家長電郵', '帳號', 'PIN碼'];
		$columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
		
		foreach ($headers as $index => $header) {
			$col = $columns[$index];
			$sheet->setCellValue($col . '6', $header);  // ✅ 從第 6 行開始
			$sheet->getStyle($col . '6')->getFont()->setBold(true);
			$sheet->getStyle($col . '6')->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFF2D1');
		}

		$rowIndex = 7;  // ✅ 資料從第 7 行開始
		foreach ($students as $student) {
			$sheet->setCellValue('A' . $rowIndex, $student['class_name']);
			$sheet->setCellValue('B' . $rowIndex, $student['student_no']);
			$sheet->setCellValue('C' . $rowIndex, $student['name']);
			$sheet->setCellValue('D' . $rowIndex, $student['parent_name']);
			$sheet->setCellValue('E' . $rowIndex, $student['parent_phone']);
			$sheet->setCellValue('F' . $rowIndex, $student['parent_email']);
			$sheet->setCellValue('G' . $rowIndex, $student['account']);
			$sheet->setCellValue('H' . $rowIndex, $student['pin_code']);
			$rowIndex++;
		}

		foreach (range('A', 'H') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		// ✅ 檔名加入篩選資訊
		$filename = '學生名冊_' . $school['name'] . $this->buildFilenameSuffix($class, $status, $role, $search) . '_' . date('Ymd') . '.xlsx';
		
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

    // ============================================================
    // ✅ 下載 PIN 碼通告 (修復版)
    // ============================================================
    public function downloadPin($schoolId)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$schoolModel = new SchoolModel();
		$school = $schoolModel->find($schoolId);
		if (!$school) {
			return redirect()->back()->with('error', '學校不存在');
		}

		// ✅ 接收篩選條件
		$class  = $this->request->getGet('class');
		$status = $this->request->getGet('status');
		$role   = $this->request->getGet('role');
		$search = $this->request->getGet('search');

		// ✅ 使用統一的篩選方法
		$students = $this->getFilteredStudents($schoolId, $class, $status, $role, $search);

		if (empty($students)) {
			return redirect()->back()->with('error', '沒有符合條件的學生資料可匯出');
		}

		// ============================================================
		// ✅ 取得開放期間
		// ============================================================
		$studentOpenDate  = !empty($school['student_order_open_date']) 
			? date('Y-m-d', strtotime($school['student_order_open_date'])) : null;
		$studentCloseDate = !empty($school['student_order_close_date']) 
			? date('Y-m-d', strtotime($school['student_order_close_date'])) : null;
		$teacherOpenDate  = !empty($school['teacher_order_open_date']) 
			? date('Y-m-d', strtotime($school['teacher_order_open_date'])) : null;
		$teacherCloseDate = !empty($school['teacher_order_close_date']) 
			? date('Y-m-d', strtotime($school['teacher_order_close_date'])) : null;

		require_once ROOTPATH . 'vendor/autoload.php';
		
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// 標題
		$sheet->setCellValue('A1', '學生登入資料通告');
		$sheet->mergeCells('A1:E1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A2', '學校: ' . $school['name'] . $this->buildFilterText($class, $status, $role, $search));
		$sheet->mergeCells('A2:E2');

		$sheet->setCellValue('A3', '');
		$sheet->mergeCells('A3:E3');

		// ============================================================
		// ✅ 新增：開放期間
		// ============================================================
		$periodText = '選購開放期間 - 學生：' . 
			($studentOpenDate && $studentCloseDate 
				? $studentOpenDate . ' 至 ' . $studentCloseDate 
				: '未設定');
		
		if ($teacherOpenDate && $teacherCloseDate) {
			$periodText .= ' | 老師：' . $teacherOpenDate . ' 至 ' . $teacherCloseDate;
		}
		
		$sheet->setCellValue('A4', $periodText);
		$sheet->mergeCells('A4:E4');
		$sheet->getStyle('A4')->getFont()->setBold(true)->setSize(12);
		$sheet->getStyle('A4')->getFont()->getColor()->setARGB('FF1971C2');
		$sheet->getStyle('A4')->getFill()
			  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			  ->getStartColor()->setARGB('FFE7F5FF');
		$sheet->getStyle('A4')->getAlignment()
			  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// 表頭（往下移一行）
		$headers = ['班別', '學號', '姓名', '帳號', 'PIN碼'];
		$columns = ['A', 'B', 'C', 'D', 'E'];
		foreach ($headers as $index => $header) {
			$col = $columns[$index];
			$sheet->setCellValue($col . '6', $header);  // ✅ 從第 6 行開始
			$sheet->getStyle($col . '6')->getFont()->setBold(true);
			$sheet->getStyle($col . '6')->getFill()
				  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setARGB('FFF2D1');
		}

		$rowIndex = 7;  // ✅ 資料從第 7 行開始
		foreach ($students as $student) {
			$sheet->setCellValue('A' . $rowIndex, $student['class_name']);
			$sheet->setCellValue('B' . $rowIndex, $student['student_no']);
			$sheet->setCellValue('C' . $rowIndex, $student['name']);
			$sheet->setCellValue('D' . $rowIndex, $student['account']);
			$sheet->setCellValue('E' . $rowIndex, $student['pin_code']);
			$rowIndex++;
		}

		foreach (range('A', 'E') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		$filename = '登入通告_' . $school['name'] . $this->buildFilenameSuffix($class, $status, $role, $search) . '_' . date('Ymd') . '.xlsx';
		
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

    // ============================================================
    // ✅ 匯入 Excel (修復版)
    // ============================================================
    public function import()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$schoolModel = new SchoolModel();
		$schools = $schoolModel->getOptions();

		// ✅ 接收 URL 帶入的 school_id
		$schoolId = $this->request->getGet('school_id');
		$selectedSchool = null;
		if ($schoolId) {
			$selectedSchool = $schoolModel->find($schoolId);
		}

		$data = [
			'page_title' => '匯入名冊',
			'schools' => $schools,
			'selected_school_id' => $schoolId,
			'selected_school' => $selectedSchool,
		];

		return view('admin/roster/import', $data);
	}
	
	/**
	 * ✅ 預覽解析 API（前端 AJAX 用）
	 * 接收檔案 + school_id，回傳解析結果
	 */
	public function parsePreview()
	{
		// ✅ 確保回傳 JSON
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請先登入管理後台'
			]);
		}

		$file = $this->request->getFile('excel_file');
		$schoolId = $this->request->getPost('school_id');

		if (!$schoolId) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請選擇學校'
			]);
		}

		// ✅ 檢查檔案
		if (!$file) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '沒有收到檔案'
			]);
		}

		if (!$file->isValid()) {
			$errorCode = $file->getError();
			$errorMessages = [
				UPLOAD_ERR_INI_SIZE   => '檔案超過伺服器限制 (upload_max_filesize)',
				UPLOAD_ERR_FORM_SIZE  => '檔案超過表單限制',
				UPLOAD_ERR_PARTIAL    => '檔案只有部分上傳成功，請重試',
				UPLOAD_ERR_NO_FILE    => '沒有檔案被上傳',
				UPLOAD_ERR_NO_TMP_DIR => '找不到暫存目錄',
				UPLOAD_ERR_CANT_WRITE => '無法寫入暫存目錄',
				UPLOAD_ERR_EXTENSION  => 'PHP 擴充功能阻止了上傳',
			];
			return $this->response->setJSON([
				'success' => false,
				'message' => $errorMessages[$errorCode] ?? '檔案上傳失敗: ' . $file->getErrorString()
			]);
		}

		$ext = strtolower($file->getExtension());
		if (!in_array($ext, ['xlsx', 'xls', 'csv'])) {
			return $this->response->setJSON([
				'success' => false,
				'message' => "不支援的檔案格式：.{$ext}，請使用 .xlsx、.xls 或 .csv"
			]);
		}

		try {
			$data = $this->parseExcel($file);

			if (empty($data)) {
				return $this->response->setJSON([
					'success' => false,
					'message' => '檔案中沒有有效的學生資料（請確認有「班別」和「姓名」欄位）'
				]);
			}

			// ✅ 檢查是否有重複帳號（同一檔案內）
			$accountMap = [];
			$duplicates = [];
			foreach ($data as $i => $row) {
				$account = $row['account'] ?? '';
				if ($account && isset($accountMap[$account])) {
					$duplicates[] = "第 " . ($i + 2) . " 行：帳號 {$account} 與第 " . ($accountMap[$account] + 2) . " 行重複";
				} else {
					$accountMap[$account] = $i;
				}
			}

			return $this->response->setJSON([
				'success' => true,
				'message' => '解析成功',
				'data' => [
					'rows'       => $data,
					'count'      => count($data),
					'duplicates' => $duplicates, // ✅ 回傳重複帳號警告
				]
			]);

		} catch (\Throwable $e) {
			log_message('error', 'parsePreview error: ' . $e->getMessage());
			return $this->response->setJSON([
				'success' => false,
				'message' => '解析失敗：' . $e->getMessage()
			]);
		}
	}

	public function importSubmit()
	{
		// ✅ 確保回傳 JSON
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請先登入管理後台'
			]);
		}
		session_write_close(); 
		$schoolId = $this->request->getPost('school_id');
		$file = $this->request->getFile('excel_file');

		if (!$schoolId) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請選擇學校'
			]);
		}

		if (!$file || !$file->isValid()) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '檔案無效：' . ($file ? $file->getErrorString() : '沒有檔案')
			]);
		}

		$ext = strtolower($file->getExtension());
		if (!in_array($ext, ['xlsx', 'xls', 'csv'])) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '只支援 .xlsx, .xls, .csv 格式'
			]);
		}

		try {
			$data = $this->parseExcel($file);

			if (empty($data)) {
				return $this->response->setJSON([
					'success' => false,
					'message' => '檔案為空或格式不正確'
				]);
			}

			$studentModel = new StudentModel();
			$result = $studentModel->importFromExcel($schoolId, $data);

			$imported = (int)($result['imported'] ?? 0);
			$updated  = (int)($result['updated'] ?? 0);
			$skipped  = (int)($result['skipped'] ?? 0);
			$errors   = $result['errors'] ?? [];

			// ✅ 組合訊息
			$message = "新增 {$imported} 人，更新 {$updated} 人";
			if ($skipped > 0) {
				$message .= "，跳過 {$skipped} 人";
			}

			// ✅ 零異動且有錯誤 → 視為失敗（例如缺少學校代碼、格式全錯）
			if ($imported === 0 && $updated === 0 && !empty($errors)) {
				$errorPreview = implode('；', array_slice($errors, 0, 3));
				return $this->response->setJSON([
					'success' => false,
					'message' => '匯入失敗：' . $errorPreview,
					'data'    => $result,
				]);
			}

			return $this->response->setJSON([
				'success' => true,
				'message' => $message,
				'data' => $result
			]);

		} catch (\Throwable $e) {
			log_message('error', 'importSubmit error: ' . $e->getMessage());
			return $this->response->setJSON([
				'success' => false,
				'message' => '匯入失敗：' . $e->getMessage()
			]);
		}
	}

    protected function parseExcel($file)
	{
		require_once ROOTPATH . 'vendor/autoload.php';

		@ini_set('memory_limit', '1024M');

		$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file);
		$reader->setReadDataOnly(true);
		// 名冊只用前面幾欄。欄寬拉到很後面時，不讀那些空欄，避免 200MB 被空白範圍吃光。
		if (method_exists($reader, 'setReadFilter')) {
			$reader->setReadFilter(new class implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter {
				public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
				{
					return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($columnAddress) <= 40;
				}
			});
		}
		$spreadsheet = $reader->load($file);
		$worksheet = $spreadsheet->getActiveSheet();
		$highestColumn = $worksheet->getHighestDataColumn();
		$highestRow = $worksheet->getHighestDataRow();
		$columnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
		if ($columnIndex > 40) {
			$highestColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(40);
		}
		$rows = $worksheet->rangeToArray('A1:' . $highestColumn . $highestRow, null, false, false);
		$spreadsheet->disconnectWorksheets();
		unset($spreadsheet);

		if (empty($rows)) {
			throw new \Exception('檔案為空');
		}

		// ============================================================
		// 偵測表頭行
		// ============================================================
		$headerRow = -1;
		$headerMap = [];

		$fieldPatterns = [
			'class'        => '/^(班別|班号|班級|班级|Class)$/ui',
			'student_no'   => '/^(班號|班号|學號|学号|Student No|No\.?)$/ui',
			'name'         => '/^(姓名|學生姓名|学生姓名|Name|ch_name)$/ui',
			'account'      => '/^(學生編號|学生编号|帳號|账号|Account|Login ID)$/ui',
			'pin'          => '/^(PIN碼|PIN|密码|密碼|Pin Code)$/ui',
			'teacher_role' => '/^(職稱|职称|角色|Role|Teacher Role)$/ui',
			'parent_name'  => '/^(家長姓名|家长姓名|Parent Name)$/ui',
			'parent_phone' => '/^(家長電話|家长电话|Parent Phone|Phone)$/ui',
			'parent_email' => '/^(家長電郵|家长电邮|Parent Email|Email)$/ui',
		];

		foreach ($rows as $rowIndex => $row) {
			$matchedFields = [];
			foreach ($row as $colIndex => $cell) {
				$cell = trim((string)$cell);
				if ($cell === '') continue;
				foreach ($fieldPatterns as $field => $pattern) {
					if (preg_match($pattern, $cell) && !isset($matchedFields[$field])) {
						$matchedFields[$field] = $colIndex;
					}
				}
			}
			if (isset($matchedFields['class']) && isset($matchedFields['name'])) {
				$headerRow = $rowIndex;
				$headerMap = $matchedFields;
				break;
			}
		}

		if ($headerRow < 0) {
			throw new \Exception('找不到有效的表頭行。請確保 Excel 包含「班別」和「姓名」欄位。');
		}

		if (!isset($headerMap['class'])) {
			throw new \Exception('找不到必要欄位：班別');
		}
		if (!isset($headerMap['name'])) {
			throw new \Exception('找不到必要欄位：姓名');
		}

		// ============================================================
		// ✅ 解析資料（安全存取每個欄位）
		// ============================================================
		$data = [];
		for ($i = $headerRow + 1; $i < count($rows); $i++) {
			$row = $rows[$i];
			if (empty(array_filter($row))) continue;

			// ✅ 安全取得欄位值（若無此欄位則回傳空字串）
			$getField = function($fieldName) use ($row, $headerMap) {
				if (!isset($headerMap[$fieldName])) {
					return '';
				}
				return trim((string)($row[$headerMap[$fieldName]] ?? ''));
			};

			$class       = $getField('class');
			$studentNo   = $getField('student_no');
			$name        = $getField('name');
			$account     = $getField('account');
			$pin         = $getField('pin');
			$teacherRole = $getField('teacher_role');
			$parentName  = $getField('parent_name');
			$parentPhone = $getField('parent_phone');
			$parentEmail = $getField('parent_email');

			if (empty($class) || empty($name)) continue;

			$data[] = [
				'class'        => $class,
				'student_no'   => $studentNo,
				'name'         => $name,
				'account'      => $account,
				'pin_code'     => $pin,
				'teacher_role' => $teacherRole,
				'parent_name'  => $parentName,
				'parent_phone' => $parentPhone,
				'parent_email' => $parentEmail,
			];
		}

		if (empty($data)) {
			throw new \Exception('檔案中沒有有效的學生資料');
		}

		return $data;
	}

	
	public function downloadTemplate()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		require_once ROOTPATH . 'vendor/autoload.php';
		
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// 標題
		$sheet->setCellValue('A1', 'STUDIO ONE SCHOOL');
		$sheet->mergeCells('A1:D1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

		// 表頭
		$sheet->setCellValue('A2', '班別');
		$sheet->setCellValue('B2', '班號');
		$sheet->setCellValue('C2', '姓名');
		$sheet->setCellValue('D2', '帳號');
		
		$sheet->getStyle('A2:D2')->getFont()->setBold(true);
		$sheet->getStyle('A2:D2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
		$sheet->getStyle('A2:D2')->getFill()->getStartColor()->setARGB('FFF2D1');

		// 範例數據
		$examples = [
			['1A', '1', '陳小明', ''],
			['1A', '2', '李小英', ''],
			['1B', '1', '王大同', ''],
		];
		
		$row = 3;
		foreach ($examples as $example) {
			$sheet->setCellValue('A' . $row, $example[0]);
			$sheet->setCellValue('B' . $row, $example[1]);
			$sheet->setCellValue('C' . $row, $example[2]);
			$sheet->setCellValue('D' . $row, $example[3]);
			$row++;
		}

		// 提示文字
		$sheet->setCellValue('A' . ($row + 1), '📌 注意事項：');
		$sheet->mergeCells('A' . ($row + 1) . ':D' . ($row + 1));
		$sheet->getStyle('A' . ($row + 1))->getFont()->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_DARKRED));
		
		$sheet->setCellValue('A' . ($row + 2), '1. 班別和姓名為必填');
		$sheet->mergeCells('A' . ($row + 2) . ':D' . ($row + 2));
		$sheet->setCellValue('A' . ($row + 3), '2. 帳號為選填，留空將自動生成（班別+學號）');
		$sheet->mergeCells('A' . ($row + 3) . ':D' . ($row + 3));
		$sheet->setCellValue('A' . ($row + 4), '3. 系統會自動生成 6 位數 PIN 碼');
		$sheet->mergeCells('A' . ($row + 4) . ':D' . ($row + 4));

		foreach (range('A', 'D') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		$filename = '學生名冊_簡化範本.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	private function generatePinCode()
	{
		return str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
	}

    public function resetPin()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		// ============================================================
		// ✅ 安全取得輸入（支援 JSON / FormData / POST）
		// ============================================================
		$contentType = $this->request->getHeaderLine('Content-Type');
		$input = [];

		if (strpos($contentType, 'application/json') !== false) {
			try {
				$jsonInput = $this->request->getJSON(true);
				if (is_array($jsonInput)) {
					$input = $jsonInput;
				}
			} catch (\Throwable $e) {
				log_message('debug', 'resetPin JSON parse failed: ' . $e->getMessage());
			}
		} else {
			$input = $this->request->getPost();
		}

		// 若都拿不到，嘗試 raw body
		if (empty($input)) {
			$rawBody = $this->request->getBody();
			if (!empty($rawBody)) {
				$decoded = json_decode($rawBody, true);
				if (is_array($decoded)) {
					$input = $decoded;
				}
			}
		}

		$studentId = $input['student_id'] ?? null;

		if (!$studentId) {
			return $this->jsonError('缺少學生ID');
		}

		$studentModel = new StudentModel();
		$student = $studentModel->find($studentId);

		if (!$student) {
			return $this->jsonError('學生不存在');
		}

		$newPin = $studentModel->resetPin($studentId);

		return $this->jsonSuccess([
			'pin' => $newPin,
			'student_name' => $student['name'],
		], 'PIN 碼已重設');
	}


    public function bulkResetPin()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		// ============================================================
		// ✅ 安全取得輸入
		// ============================================================
		$contentType = $this->request->getHeaderLine('Content-Type');
		$input = [];

		if (strpos($contentType, 'application/json') !== false) {
			try {
				$jsonInput = $this->request->getJSON(true);
				if (is_array($jsonInput)) {
					$input = $jsonInput;
				}
			} catch (\Throwable $e) {
				log_message('debug', 'bulkResetPin JSON parse failed: ' . $e->getMessage());
			}
		} else {
			$input = $this->request->getPost();
		}

		if (empty($input)) {
			$rawBody = $this->request->getBody();
			if (!empty($rawBody)) {
				$decoded = json_decode($rawBody, true);
				if (is_array($decoded)) {
					$input = $decoded;
				}
			}
		}

		$studentIds = $input['student_ids'] ?? [];

		if (empty($studentIds) || !is_array($studentIds)) {
			return $this->jsonError('請選擇學生');
		}

		$studentModel = new StudentModel();
		$results = $studentModel->bulkResetPin($studentIds);

		return $this->jsonSuccess([
			'results' => $results,
			'count' => count($results),
		], '已重設 ' . count($results) . ' 個學生的 PIN 碼');
	}

    public function toggleStatus()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        // ✅ 支援 JSON 和 POST
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $studentId = $input['student_id'] ?? null;

        if (!$studentId) {
            return $this->jsonError('缺少學生ID');
        }

        $studentModel = new StudentModel();
        $student = $studentModel->find($studentId);

        if (!$student) {
            return $this->jsonError('學生不存在');
        }

        $newStatus = $student['is_active'] == 1 ? 0 : 1;
        $studentModel->update($studentId, ['is_active' => $newStatus]);

        return $this->jsonSuccess([
            'is_active' => $newStatus,
            'student_name' => $student['name'],
        ], $newStatus ? '已啟用帳號' : '已停用帳號');
    }
	
	public function bulkToggleStatus()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $studentIds = $input['student_ids'] ?? [];
        $isActive = (int)($input['is_active'] ?? 0);

        if (empty($studentIds) || !is_array($studentIds)) {
            return $this->jsonError('請選擇學生');
        }

        $studentModel = new StudentModel();
        $count = 0;

        foreach ($studentIds as $id) {
            if ($studentModel->update((int)$id, ['is_active' => $isActive])) {
                $count++;
            }
        }

        $actionText = $isActive ? '啟用' : '停用';
        return $this->jsonSuccess([
            'count' => $count,
            'message' => "✅ 已{$actionText} {$count} 位學生的帳號",
        ], "已{$actionText} {$count} 位學生的帳號");
    }

    public function delete()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $studentId = $input['student_id'] ?? null;

        if (!$studentId) {
            return $this->jsonError('缺少學生ID');
        }

        $studentModel = new StudentModel();

        // 檢查是否有訂單
        $orderModel = model('App\Models\OrderModel');
        $orders = $orderModel->where('student_id', $studentId)->findAll();
        if (!empty($orders)) {
            return $this->jsonError('該學生有訂單記錄，無法刪除');
        }

        $studentModel->delete($studentId);
        return $this->jsonSuccess([], '已刪除');
    }
	
	// ============================================================
    // ✅ 批量刪除學生
    // ============================================================
    public function bulkDelete()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$input = $this->request->getJSON(true) ?? $this->request->getPost();
		$studentIds = array_map('intval', $input['student_ids'] ?? []);

		if (empty($studentIds)) {
			return $this->jsonError('請選擇學生');
		}

		$studentModel = new StudentModel();
		$orderModel = model('App\Models\OrderModel');

		// ✅ 一次查出所有有订单的学生
		$orders = $orderModel->whereIn('student_id', $studentIds)->findAll();
		$idsWithOrders = array_unique(array_column($orders, 'student_id'));

		$idsToDelete = array_values(array_diff($studentIds, $idsWithOrders));
		$deleted = 0;

		if (!empty($idsToDelete)) {
			$db = \Config\Database::connect();
			$db->table('students')->whereIn('id', $idsToDelete)->delete();
			$deleted = $db->affectedRows();
			if ($deleted < 0) {
				$deleted = count($idsToDelete);
			}
		}

		$skipped = count($studentIds) - $deleted;

		$message = "✅ 已刪除 {$deleted} 位學生";
		if ($skipped > 0) {
			$message .= "，{$skipped} 位因有訂單而跳過";
		}

		return $this->jsonSuccess([
			'deleted' => $deleted,
			'skipped' => $skipped,
			'message' => $message,
		], $message);
	}


	/**
     * 切換老師身份 (AJAX)
     */
    public function toggleTeacher()
{
    // ✅ 確保回傳 JSON
    header('Content-Type: application/json');

    if (!session()->get('is_admin')) {
        return $this->response->setJSON([
            'success' => false,
            'message' => '請先登入管理後台'
        ]);
    }

    try {
        // ============================================================
        // ✅ 安全地取得輸入（支援 FormData / JSON / POST）
        // ============================================================
        $studentId = null;

        // 方法 1：嘗試 POST（FormData）
        $postData = $this->request->getPost();
        if (!empty($postData) && isset($postData['student_id'])) {
            $studentId = $postData['student_id'];
        }

        // 方法 2：如果 POST 沒有，嘗試 JSON
        if (empty($studentId)) {
            $contentType = $this->request->getHeaderLine('Content-Type');
            
            // ✅ 只有當 Content-Type 是 JSON 時才呼叫 getJSON
            if (strpos($contentType, 'application/json') !== false) {
                $jsonData = $this->request->getJSON(true);
                if (!empty($jsonData) && isset($jsonData['student_id'])) {
                    $studentId = $jsonData['student_id'];
                }
            }
        }

        // 方法 3：嘗試從原始 body 解析（最後手段）
        if (empty($studentId)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (is_array($decoded) && isset($decoded['student_id'])) {
                    $studentId = $decoded['student_id'];
                }
            }
        }

        log_message('debug', 'toggleTeacher - student_id: ' . ($studentId ?? 'null'));

        if (empty($studentId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '缺少學生ID'
            ]);
        }

        // ============================================================
        // 查詢學生
        // ============================================================
        $studentModel = new StudentModel();
        $student = $studentModel->find($studentId);

        if (!$student) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '學生不存在 (ID: ' . $studentId . ')'
            ]);
        }

        // ============================================================
        // 切換 is_teacher
        // ============================================================
        $newStatus = ($student['is_teacher'] ?? 0) == 1 ? 0 : 1;

        log_message('debug', "toggleTeacher - 學生 {$student['name']} 從 " 
            . ($student['is_teacher'] ?? 0) . " 切換到 {$newStatus}");

        // ✅ 使用 Query Builder 直接更新（避免 Model 驗證問題）
        $db = \Config\Database::connect();
        $result = $db->table('students')
                     ->where('id', $studentId)
                     ->update(['is_teacher' => $newStatus]);

        if (!$result) {
            $error = $db->error();
            log_message('error', 'toggleTeacher DB error: ' . json_encode($error));
            return $this->response->setJSON([
                'success' => false,
                'message' => '更新失敗：' . ($error['message'] ?? '未知錯誤')
            ]);
        }

        // ============================================================
        // 成功
        // ============================================================
        return $this->response->setJSON([
            'success' => true,
            'message' => $newStatus ? '✅ 已設為老師' : '❌ 已取消老師身份',
            'data' => [
                'is_teacher'   => $newStatus,
                'student_name' => $student['name'],
                'message'      => $newStatus ? '✅ 已設為老師' : '❌ 已取消老師身份',
            ]
        ]);

    } catch (\Throwable $e) {
        log_message('error', 'toggleTeacher exception: ' . $e->getMessage());
        log_message('error', 'Stack trace: ' . $e->getTraceAsString());
        
        return $this->response->setStatusCode(500)->setJSON([
            'success' => false,
            'message' => '系統錯誤：' . $e->getMessage(),
            'debug' => ENVIRONMENT === 'development' ? $e->getTraceAsString() : null
        ]);
    }
}
	
	/**
	 * ✅ 快速新增老師
	 */
	public function addTeacher()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$input = $this->request->getPost();
		
		$schoolId    = (int)($input['school_id'] ?? 0);
		$name        = trim($input['name'] ?? '');
		$className   = trim($input['class_name'] ?? 'Teacher');
		$studentNo   = (int)($input['student_no'] ?? 1);
		$teacherRole = trim($input['teacher_role'] ?? '');

		if (empty($schoolId)) {
			return $this->jsonError('請選擇學校');
		}
		if (empty($name)) {
			return $this->jsonError('請輸入姓名');
		}

		// 取得學校代碼
		$schoolModel = new \App\Models\SchoolModel();
		$school = $schoolModel->find($schoolId);
		if (!$school) {
			return $this->jsonError('學校不存在');
		}

		$studentModel = new StudentModel();
		
		// 生成帳號：學校代碼 + Teacher + 班號
		$account = $school['code'] . 'T' . str_pad($studentNo, 3, '0', STR_PAD_LEFT);
		
		// 檢查帳號是否重複，若重複加後綴
		$baseAccount = $account;
		$suffix = 1;
		while ($studentModel->where('account', $account)->first()) {
			$account = $baseAccount . '_' . $suffix;
			$suffix++;
		}

		// 生成 PIN
		$pinCode = $studentModel->generatePin(6);

		// 取得當前學年
		$academicYearModel = new \App\Models\AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();

		$data = [
			'school_id'        => $schoolId,
			'academic_year_id' => $currentYear ? $currentYear['id'] : null,
			'class_name'       => $className,
			'student_no'       => $studentNo,
			'name'             => $name,
			'account'          => $account,
			'pin_code'         => $pinCode,
			'is_active'        => 1,
			'is_teacher'       => 1,   // ✅ 自動設為老師
			'teacher_role'     => $teacherRole ?: '老師',
		];

		try {
			$id = $studentModel->insert($data);
			
			if (!$id) {
				return $this->jsonError('新增失敗：' . json_encode($studentModel->errors()));
			}
			
			return $this->jsonSuccess([
				'id'      => $id,
				'name'    => $name,
				'account' => $account,
				'pin'     => $pinCode,
			], "✅ 已新增老師「{$name}」，帳號：{$account}，PIN：{$pinCode}");
			
		} catch (\Exception $e) {
			log_message('error', 'addTeacher error: ' . $e->getMessage());
			return $this->jsonError('新增失敗：' . $e->getMessage());
		}
	}

    /**
     * 批量設定老師 (AJAX)
     */
    public function bulkSetTeacher()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$input = $this->request->getJSON(true) ?? $this->request->getPost();
		$studentIds = array_map('intval', $input['student_ids'] ?? []);
		$isTeacher = (int)($input['is_teacher'] ?? 0);

		if (empty($studentIds)) {
			return $this->jsonError('請選擇學生');
		}

		$studentModel = new StudentModel();
		$count = $studentModel->whereIn('id', $studentIds)
							  ->set(['is_teacher' => $isTeacher])
							  ->update();

		$actionText = $isTeacher ? '設為老師' : '取消老師身份';
		return $this->jsonSuccess([
			'count' => $count,
		], "已{$actionText} {$count} 人");
	}

    /**
     * 獲取老師列表 (AJAX)
     */
    public function getTeachers()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close(); 
        $schoolId = $this->request->getGet('school_id');
        $studentModel = new StudentModel();
        
        $teachers = $studentModel->where('is_teacher', 1)
                                 ->where('is_active', 1);
        
        if ($schoolId) {
            $teachers->where('school_id', $schoolId);
        }
        
        $teachers = $teachers->orderBy('name', 'ASC')->findAll();

        return $this->jsonSuccess([
            'teachers' => $teachers,
            'count' => count($teachers)
        ]);
    }
	
	/**
     * 匯出 PDF 通知書 - 使用 MPDF (支援中文)
     */
	public function downloadPinPdf($schoolId, $class = null)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$studentModel = new StudentModel();
		$schoolModel = new SchoolModel();

		$school = $schoolModel->find($schoolId);
		if (!$school) {
			return redirect()->back()->with('error', '學校不存在');
		}

		// ✅ URL 的 class 優先，其次 GET 參數
		$class  = $class ?? $this->request->getGet('class');
		$status = $this->request->getGet('status');
		$role   = $this->request->getGet('role');
		$search = $this->request->getGet('search');

		// ✅ 使用統一的篩選方法
		$students = $this->getFilteredStudents($schoolId, $class, $status, $role, $search);

		if (empty($students)) {
			return redirect()->back()->with('error', '沒有符合條件的學生資料可匯出');
		}

		require_once ROOTPATH . 'vendor/autoload.php';

		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'utf-8',
			'format' => 'A4',
			'default_font' => 'notosanstc',
			'default_font_size' => 9,
			'margin_left' => 12,
			'margin_right' => 12,
			'margin_top' => 10,
			'margin_bottom' => 10,
			'tempDir' => WRITEPATH . 'mpdf/tmp',
			'fontDir' => [
				ROOTPATH . 'vendor/mpdf/mpdf/ttfonts',
				WRITEPATH . 'mpdf/fonts'
			],
			'fontdata' => [
				'notosanstc' => [
					'R' => 'NotoSansTC-Regular.ttf',
					'B' => 'NotoSansTC-Bold.ttf',
				],
			],
		]);

		$this->writePinPdf($mpdf, $school, $students);

		$filename = '登入通告_' . $school['name'] . $this->buildFilenameSuffix($class, $status, $role, $search) . '_' . date('Ymd') . '.pdf';
		$mpdf->Output($filename, 'D');
		exit;
	}
	
	 private function buildClassPinPdfHtml($school, $students, $className, $filterText = '')
    {
        $schoolName = $school['name'] ?? '學校';
        $academicYear = date('Y') . '-' . (date('Y') + 1) . ' 學年';

        // ✅ 取得開放期間
        $studentOpenDate  = !empty($school['student_order_open_date']) 
            ? date('Y-m-d', strtotime($school['student_order_open_date'])) : null;
        $studentCloseDate = !empty($school['student_order_close_date']) 
            ? date('Y-m-d', strtotime($school['student_order_close_date'])) : null;
        $teacherOpenDate  = !empty($school['teacher_order_open_date']) 
            ? date('Y-m-d', strtotime($school['teacher_order_open_date'])) : null;
        $teacherCloseDate = !empty($school['teacher_order_close_date']) 
            ? date('Y-m-d', strtotime($school['teacher_order_close_date'])) : null;

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>登入通告 - ' . $schoolName . ' - ' . $className . '</title>
            <style>
                body { 
                    font-family: "notosanstc", "Microsoft JhengHei", "PingFang TC", sans-serif; 
                    padding: 20px;
                }
                .container { max-width: 900px; margin: 0 auto; padding: 20px 30px; }
                .header {
                    text-align: center;
                    border-bottom: 3px solid #e88a2a;
                    padding-bottom: 15px;
                    margin-bottom: 20px;
                }
                .header .logo { font-size: 22px; font-weight: 700; color: #1a1a2e; }
                .header .logo span { color: #e88a2a; }
                .header .school-name { font-size: 18px; font-weight: 600; color: #1a1a2e; margin-top: 4px; }
                .header .year { font-size: 13px; color: #666; margin-top: 2px; }
                .title-section { text-align: center; margin: 10px 0 20px; }
                .title-section h1 { font-size: 18px; color: #1a1a2e; }
                .class-title {
                    background: #f8f5f2;
                    padding: 8px 16px;
                    border-radius: 6px;
                    margin-bottom: 12px;
                    border-left: 4px solid #e88a2a;
                }
                .class-title .class-name { font-size: 16px; font-weight: 600; }
                .class-title .student-count { font-size: 12px; color: #999; float: right; }
                table { width: 100%; border-collapse: collapse; font-size: 11px; }
                table th { background: #f8f5f2; padding: 6px 10px; text-align: left; font-weight: 600; border-bottom: 2px solid #e9ecef; }
                table td { padding: 5px 10px; border-bottom: 1px solid #f1f5f9; }
                .pin-code { font-weight: 700; font-size: 14px; color: #e88a2a; background: #fef3c7; padding: 2px 8px; border-radius: 4px; }
                .account-code { font-family: monospace; font-size: 11px; color: #666; }
                .footer { margin-top: 20px; padding-top: 12px; border-top: 1px solid #e9ecef; text-align: center; color: #999; font-size: 10px; }
                
                /* ✅ 開放期間區塊 */
                .period-box {
                    background: #e7f5ff;
                    border: 1px solid #bee3f8;
                    border-radius: 8px;
                    padding: 12px 16px;
                    margin-top: 15px;
                    font-size: 12px;
                    color: #1971c2;
                }
                .period-box .period-title {
                    font-weight: 700;
                    font-size: 14px;
                    color: #0c4a6e;
                    margin-bottom: 8px;
                    padding-bottom: 6px;
                    border-bottom: 1px dashed #bee3f8;
                }
                .period-box .period-row {
                    margin: 6px 0;
                    display: flex;
                    align-items: center;
                }
                .period-box .period-label {
                    display: inline-block;
                    min-width: 100px;
                    font-weight: 600;
                    color: #1e40af;
                }
                .period-box .period-value {
                    font-weight: 700;
                    color: #0c4a6e;
                }
                
                .notice { 
                    background: #fff8f0; 
                    border: 1px solid #fde68a; 
                    border-radius: 6px; 
                    padding: 10px 15px; 
                    margin-top: 12px; 
                    font-size: 11px; 
                    color: #666; 
                }
                .notice strong { color: #1a1a2e; }
                .notice ul { padding-left: 18px; margin-top: 3px; }
                .notice ul li { margin: 2px 0; }
                .status-active { color: #28a745; font-weight: 600; }
                .status-inactive { color: #dc3545; font-weight: 600; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="logo">Studio <span>One</span></div>
                    <div class="school-name">' . htmlspecialchars($schoolName, ENT_QUOTES, 'UTF-8') . '</div>
                    <div class="year">' . $academicYear . htmlspecialchars($filterText, ENT_QUOTES, 'UTF-8') . '</div>
                </div>
                <div class="title-section">
                    <h1>學生登入資料通告</h1>
                </div>
                <div class="class-title">
                    <span class="class-name">班別：' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '</span>
                    <span class="student-count">共 ' . count($students) . ' 位學生</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>學號</th>
                            <th>姓名</th>
                            <th>帳號</th>
                            <th>PIN 碼</th>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($students as $student) {
            $html .= '
                <tr>
                    <td>' . htmlspecialchars($student['student_no'] ?? '-', ENT_QUOTES, 'UTF-8') . '</td>
                    <td><strong>' . htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') . '</strong></td>
                    <td><span class="account-code">' . htmlspecialchars($student['account'], ENT_QUOTES, 'UTF-8') . '</span></td>
                    <td><span class="pin-code">' . htmlspecialchars($student['pin_code'], ENT_QUOTES, 'UTF-8') . '</span></td>
                </tr>';
        }

        $html .= '
                    </tbody>
                </table>';

        // ✅ 開放期間區塊
        $html .= '
                <div class="period-box">
                    <div class="period-title">選購開放期間</div>
                    <div class="period-row">
                        <span class="period-label">👨‍🎓 學生選購：</span>
                        <span class="period-value">' . 
                            ($studentOpenDate && $studentCloseDate 
                                ? htmlspecialchars($studentOpenDate, ENT_QUOTES, 'UTF-8') . ' 至 ' . htmlspecialchars($studentCloseDate, ENT_QUOTES, 'UTF-8')
                                : '未設定') . 
                        '</span>
                    </div>';

        if ($teacherOpenDate && $teacherCloseDate) {
            $html .= '
                    <div class="period-row">
                        <span class="period-label">👨‍🏫 老師選購：</span>
                        <span class="period-value">' . 
                            htmlspecialchars($teacherOpenDate, ENT_QUOTES, 'UTF-8') . ' 至 ' . htmlspecialchars($teacherCloseDate, ENT_QUOTES, 'UTF-8') . 
                        '</span>
                    </div>';
        }

        $html .= '
                </div>
                
                <div class="notice">
                    <strong>注意事項</strong>
                    <ul>
                        <li>請使用上述 <strong>帳號</strong> 及 <strong>PIN 碼</strong> 登入平台選購相片。</li>
                        <li>首次登入後建議更改 PIN 碼以確保帳戶安全。</li>
                        <li>如忘記 PIN 碼，請聯絡學校或班主任重設。</li>
                        <li>請於開放期間內完成選購，逾期系統將自動關閉。</li>
                    </ul>
                </div>
                <div class="footer">
                    <div>此通告為機密文件，僅供學生及家長使用 · 請妥善保管</div>
                    <div style="margin-top:3px;">Studio One 一號工作室 · 查詢熱線：' . setting('contact_phone', '2385 0522') . '</div>
                    <div style="margin-top:3px; font-size:10px; color:#ccc;">匯出日期：' . date('Y-m-d H:i:s') . ' | 系統自動生成</div>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
	 * 匯出 PDF 通知書 - 按班別分頁
	 */
	public function downloadPinPdfBatch($schoolId)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close(); 
		$schoolModel = new SchoolModel();
		$school = $schoolModel->find($schoolId);
		if (!$school) {
			return redirect()->back()->with('error', '學校不存在');
		}

		// ✅ 接收篩選條件（批量版不處理 class，因為是按班別分頁）
		$status = $this->request->getGet('status');
		$role   = $this->request->getGet('role');
		$search = $this->request->getGet('search');

		$studentModel = new StudentModel();
		$classes = $studentModel->getClasses($schoolId);

		if (empty($classes)) {
			return redirect()->back()->with('error', '沒有班別資料');
		}

		require_once ROOTPATH . 'vendor/autoload.php';

		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'utf-8',
			'format' => 'A4',
			'default_font' => 'notosanstc',
			'default_font_size' => 10,
			'margin_left' => 15,
			'margin_right' => 15,
			'margin_top' => 16,
			'margin_bottom' => 16,
			'tempDir' => WRITEPATH . 'mpdf/tmp',
			'fontDir' => [
				ROOTPATH . 'vendor/mpdf/mpdf/ttfonts',
				WRITEPATH . 'mpdf/fonts'
			],
			'fontdata' => [
				'notosanstc' => [
					'R' => 'NotoSansTC-Regular.ttf',
					'B' => 'NotoSansTC-Bold.ttf',
				],
			],
		]);

		$filterText = $this->buildFilterText(null, $status, $role, $search);
		$first = true;
		$hasData = false;

		foreach ($classes as $classRow) {
			$className = $classRow['class_name'];
			
			// ✅ 使用統一的篩選方法（固定班別）
			$students = $this->getFilteredStudents($schoolId, $className, $status, $role, $search);

			if (empty($students)) continue;

			$hasData = true;

			if (!$first) {
				$mpdf->AddPage();
			}

			$html = $this->buildClassPinPdfHtml($school, $students, $className, $filterText);
			$mpdf->WriteHTML($html);
			$first = false;
		}

		if (!$hasData) {
			return redirect()->back()->with('error', '沒有符合條件的學生資料可匯出');
		}

		$filename = '登入通告_' . $school['name'] . $this->buildFilenameSuffix(null, $status, $role, $search) . '_按班別_' . date('Ymd') . '.pdf';
		$mpdf->Output($filename, 'D');
		exit;
	}

    /**
     * 逐張寫入通知書，避免整校 HTML 超過 pcre.backtrack_limit。
     */
    private function writePinPdf($mpdf, $school, array $students)
	{
		$logoFile = ROOTPATH . 'public/assets/images/logo-print.jpg';
		$hasLogo = is_file($logoFile);
		if ($hasLogo) {
			$mpdf->imageVars['logo'] = (string) file_get_contents($logoFile);
		}
		$qrFile = ROOTPATH . 'public/assets/images/studioone-qr.jpg';
		$hasQr = is_file($qrFile);
		if ($hasQr) {
			$mpdf->imageVars['siteqr'] = (string) file_get_contents($qrFile);
		}
		$mpdf->WriteHTML($this->pinPdfCss(), \Mpdf\HTMLParserMode::HEADER_CSS);
		foreach ($students as $index => $student) {
			$html = '';
			if ($index > 0 && $index % 2 === 0) {
				$html .= '<pagebreak />';
			} elseif ($index > 0) {
				$html .= '<table class="cutline"><tr><td class="arrow">&gt;</td><td class="dash"></td><td class="cuttext">請沿虛線裁切 (Cut along dotted line)</td><td class="dash"></td><td class="arrow">&lt;</td></tr></table>';
			}
			$html .= $this->buildPinSlipHtml($school, $student, $hasLogo, $hasQr);
			$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
		}
	}

	private function pinPdfCss()
	{
		return 'body { font-family: notosanstc, sans-serif; font-size: 9pt; color: #222; }
			.slip { page-break-inside: avoid; }
			.title { text-align: center; font-size: 12pt; font-weight: bold; margin: 0; }
			.subtitle { text-align: center; font-size: 10pt; font-weight: bold; margin: 1px 0 8px; }
			.lead { margin: 0 0 2px; }
			table.info { width: 100%; border-collapse: collapse; margin: 8px 0; }
			table.info th, table.info td { border: 1px solid #bbb; padding: 3px 8px; font-size: 9pt; }
			table.info th { width: 42%; text-align: left; font-weight: normal; background: #fafafa; }
			.block-title { font-weight: bold; margin: 6px 0 2px; }
			.note { margin: 0 0 0; }
			.note-en { margin: 0 0 3px 12px; font-style: italic; font-size: 8pt; color: #333; }
			.notes { width: 100%; margin-top: 2px; }
			.notes td { vertical-align: bottom; border: none; padding: 0; }
			table.sign { border-collapse: collapse; }
			table.sign td { border: none; padding: 0 2px; vertical-align: bottom; text-align: center; }
			.qr-cap { font-size: 7pt; margin-top: 1px; white-space: nowrap; }
			table.cutline { width: 100%; margin: 7px 0 6px; border-collapse: collapse; }
			table.cutline td { border: none; padding: 0; vertical-align: middle; color: #555; font-size: 8pt; }
			table.cutline td.dash { border-bottom: 1px dashed #888; }
			table.cutline td.cuttext { white-space: nowrap; text-align: center; padding: 0 8px; }
			table.cutline td.arrow { width: 12px; text-align: center; }';
	}

	private function buildPinSlipHtml($school, $student, $hasLogo = false, $hasQr = false)
	{
		$schoolName = htmlspecialchars($school['name'] ?? '學校', ENT_QUOTES, 'UTF-8');
		$loginUrl = 'https://www.studioone.hk/auth';
		$phone = htmlspecialchars((string) setting('contact_phone', '2385 0522'), ENT_QUOTES, 'UTF-8');
		$studentOpen = !empty($school['student_order_open_date']) ? date('Y-m-d', strtotime($school['student_order_open_date'])) : '';
		$studentClose = !empty($school['student_order_close_date']) ? date('Y-m-d', strtotime($school['student_order_close_date'])) : '';
		$teacherOpen = !empty($school['teacher_order_open_date']) ? date('Y-m-d', strtotime($school['teacher_order_open_date'])) : '';
		$teacherClose = !empty($school['teacher_order_close_date']) ? date('Y-m-d', strtotime($school['teacher_order_close_date'])) : '';

		$isTeacher = in_array($student['is_teacher'] ?? null, [true, 1, '1'], true);
		$open = $isTeacher && $teacherOpen !== '' ? $teacherOpen : $studentOpen;
		$close = $isTeacher && $teacherClose !== '' ? $teacherClose : $studentClose;
		$openText = $open !== '' ? htmlspecialchars($open, ENT_QUOTES, 'UTF-8') : '未設定';
		$closeText = $close !== '' ? htmlspecialchars($close, ENT_QUOTES, 'UTF-8') : '未設定';
		$heading = $schoolName . ' 相片網上訂購通知書';
		$mark = $hasLogo ? '<img src="var:logo" style="width:58px; height:auto;">' : '';
		$qr = $hasQr ? '<img src="var:siteqr" style="width:56px; height:56px;">' : '';
		$sign = '<table class="sign"><tr>';
		if ($qr !== '') {
			$sign .= '<td width="78" align="center">' . $qr . '<div class="qr-cap">掃描進入網頁</div></td>';
		}
		$sign .= '<td width="86" align="center">' . $mark . '<div class="qr-cap">Studio One 敬啟</div></td></tr></table>';
		$name = htmlspecialchars($student['name'] ?? '', ENT_QUOTES, 'UTF-8');
		$className = htmlspecialchars($student['class_name'] ?? '', ENT_QUOTES, 'UTF-8');
		$account = htmlspecialchars($student['account'] ?? '', ENT_QUOTES, 'UTF-8');
		$pin = htmlspecialchars($student['pin_code'] ?? '', ENT_QUOTES, 'UTF-8');

		return '<div class="slip">
				<p class="title">' . $heading . '</p>
				<p class="subtitle">Graduation Photo Online Ordering Notice</p>
				<p class="lead">致 貴家長與學生 / Dear Parents and Students:</p>
				<p class="lead">本年度相片現已正式上架至專屬網上系統，誠邀 貴家長登入預覽及選購：</p>
				<p class="lead">The graduation photos are now available online for preview and ordering:</p>
				<table class="info">
					<tr><th>項目 / Item</th><th>資料 / Information</th></tr>
					<tr><th>學生姓名 / Student Name</th><td>' . $name . '</td></tr>
					<tr><th>班別 / Class</th><td>' . $className . '</td></tr>
					<tr><th>登入網址 / Login URL</th><td>' . $loginUrl . '</td></tr>
					<tr><th>專屬帳戶 / Account ID</th><td>' . $account . '</td></tr>
					<tr><th>預設密碼 / Password</th><td>' . $pin . '</td></tr>
				</table>
				<p class="block-title">【開放訂購期 / Ordering Period】</p>
				<p class="note">• 由 ' . $openText . ' 至 ' . $closeText . ' 止（逾期恕無法補訂）。</p>
				<p class="note">• From ' . $openText . ' to ' . $closeText . ' (Orders after the above mentioned period will not be accepted).</p>
				<table class="notes"><tr>
					<td>
						<p class="block-title">【溫馨提示 / Important Notes】</p>
						<p class="note">1. 本系統僅供 貴校家長登入，請妥善保管專屬帳戶資料以保障個人隱私。</p>
						<p class="note-en">Please keep your login credentials secure to protect personal privacy.</p>
						<p class="note">2. 訂購期屆滿後，相片將統一安排製作並送交學校發放。</p>
						<p class="note-en">Photos will be shipped to the school after the deadline.</p>
						<p class="note">3. 如有任何查詢，歡迎聯絡 Studio One 客服熱線：' . $phone . '。</p>
						<p class="note-en">For inquiries, please contact Studio One support at ' . $phone . '.</p>
					</td>
					<td width="170" align="center">
						' . $sign . '
					</td>
				</tr></table>
			</div>';
	}


	/**
	 * ✅ 根據篩選條件取得學生列表（匯出用）
	 * 
	 * @param int    $schoolId 學校 ID
	 * @param string $class    班別
	 * @param string $status   active / inactive
	 * @param string $role     student / teacher
	 * @param string $search   搜尋關鍵字
	 * @return array
	 */
	private function getFilteredStudents($schoolId, $class = null, $status = null, $role = null, $search = null)
	{
		$studentModel = new StudentModel();
		$academicYearModel = new AcademicYearModel();

		$builder = $studentModel->where('school_id', $schoolId);

		// 當前學年
		$currentYear = $academicYearModel->getCurrent();
		if ($currentYear) {
			$builder->where('academic_year_id', $currentYear['id']);
		}

		// 班別篩選
		if (!empty($class)) {
			$builder->where('class_name', $class);
		}

		// 狀態篩選
		if ($status === 'active') {
			$builder->where('is_active', 1);
		} elseif ($status === 'inactive') {
			$builder->where('is_active', 0);
		}

		// 身份篩選
		if ($role === 'teacher') {
			$builder->where('is_teacher', 1);
		} elseif ($role === 'student') {
			$builder->where('is_teacher', 0);
		}

		// 搜尋
		if (!empty($search)) {
			$builder->groupStart()
					->like('name', $search)
					->orLike('student_no', $search)
					->orLike('account', $search)
					->groupEnd();
		}

		return $builder->orderBy('class_name', 'ASC')
					   ->orderBy('student_no', 'ASC')
					   ->findAll();
	}
	
	/**
	 * ✅ 建立篩選條件的顯示文字
	 * 
	 * @return string 例如：' | 篩選: 班別=1A, 狀態=啟用'
	 */
	private function buildFilterText($class = null, $status = null, $role = null, $search = null)
	{
		$filters = [];

		if (!empty($class)) {
			$filters[] = '班別=' . $class;
		}

		if ($status === 'active') {
			$filters[] = '狀態=啟用';
		} elseif ($status === 'inactive') {
			$filters[] = '狀態=停用';
		}

		if ($role === 'teacher') {
			$filters[] = '身份=老師';
		} elseif ($role === 'student') {
			$filters[] = '身份=學生';
		}

		if (!empty($search)) {
			$filters[] = '搜尋=' . $search;
		}

		return empty($filters) ? '' : ' | 篩選: ' . implode(', ', $filters);
	}

	/**
	 * ✅ 建立檔名後綴（讓匯出檔名反映篩選條件）
	 * 
	 * @return string 例如：'_1A_啟用' 或 '_搜尋_陳'
	 */
	private function buildFilenameSuffix($class = null, $status = null, $role = null, $search = null)
	{
		$parts = [];

		if (!empty($class)) {
			$parts[] = $class;
		}

		if ($status === 'active') {
			$parts[] = '啟用';
		} elseif ($status === 'inactive') {
			$parts[] = '停用';
		}

		if ($role === 'teacher') {
			$parts[] = '老師';
		} elseif ($role === 'student') {
			$parts[] = '學生';
		}

		if (!empty($search)) {
			// 移除檔名不安全的字元
			$safeSearch = preg_replace('/[\/\\\\:*?"<>|]/', '', $search);
			$parts[] = '搜尋_' . $safeSearch;
		}

		return empty($parts) ? '' : '_' . implode('_', $parts);
	}
}