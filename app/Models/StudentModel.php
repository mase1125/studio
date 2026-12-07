<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'school_id', 'academic_year_id', 'class_name', 'student_no', 'name',
        'parent_name', 'parent_phone', 'parent_email',
        'account', 'pin_code', 'is_active', 'is_teacher', 'teacher_role',
        'package_completed', 'package_selected'
    ];
    protected $useTimestamps = true;

    // ============================================================
    // 帳號 / PIN 碼生成
    // ============================================================

    /**
     * 生成學生帳號
     * 
     * @param string $schoolCode 學校代碼（如 STP）
     * @param string $class      班別（如 1A）
     * @param string $studentNo  班號（如 1）
     * @param string $studentId  學生編號（如 251001），若有則優先使用
     * @return string
     */
    public function generateAccount($schoolCode, $class, $studentNo, $studentId = null)
    {
        // ✅ 若有學生編號，使用「學校代碼 + 學生編號」
        if (!empty($studentId)) {
            return $schoolCode . $studentId;
        }

        // 否則使用「學校代碼 + 班別 + 班號（補零到 2 位）」
        return $schoolCode . $class . str_pad($studentNo, 2, '0', STR_PAD_LEFT);
    }

    /**
     * 生成 PIN 碼
     * 
     * @param int $length PIN 碼長度（6-8 位）
     * @return string
     */
    public function generatePin($length = 6)
    {
        $length = max(6, min(8, $length));
        $min = (int) pow(10, $length - 1);
        $max = (int) pow(10, $length) - 1;
        return str_pad((string) random_int($min, $max), $length, '0', STR_PAD_LEFT);
    }

    /**
     * 生成隨機長度 PIN 碼（6-8 位）
     */
    public function generatePinRandom()
    {
        return $this->generatePin(random_int(6, 8));
    }

    // ============================================================
    // 匯入名冊（核心方法）
    // ============================================================

    /**
	 * 從 Excel 資料匯入學生名冊
	 * 
	 * 比對邏輯（同一學校內）：
	 *   1. 先用「學校 + 帳號」查詢 → 找到就更新
	 *   2. 找不到再用「學校 + 班別 + 姓名」查詢 → 找到就更新
	 *   3. 都找不到 → 新增（並檢查帳號是否重複）
	 * 
	 * 老師自動識別：
	 *   - 班別含 "Teacher" / "老師" / "教师" / "Staff" / "教職員" / "職員"
	 *   - 或 Excel 有填寫「職稱」欄位
	 * 
	 * @param int   $schoolId 學校 ID
	 * @param array $data     解析後的資料陣列
	 * @return array ['imported' => int, 'updated' => int, 'skipped' => int, 'errors' => array]
	 */
	public function importFromExcel($schoolId, $data)
	{
		$imported = 0;
		$updated  = 0;
		$skipped  = 0;
		$errors   = [];
		$updatedItems = [];

		// ============================================================
		// 1. 前置檢查：取得學校代碼
		// ============================================================
		$schoolCode = $this->getSchoolCode($schoolId);
		if (empty($schoolCode)) {
			return [
				'imported' => 0,
				'updated'  => 0,
				'skipped'  => 0,
				'errors'   => ['找不到學校代碼，請先至學校管理設定學校代碼'],
			];
		}

		// ============================================================
		// 2. 取得當前學年
		// ============================================================
		$academicYearModel = new AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();
		$academicYearId = $currentYear ? $currentYear['id'] : null;

		// ============================================================
		// 3. 預先載入該學校所有已存在的帳號（避免重複）
		// ============================================================
		$existingAccounts = $this->where('school_id', $schoolId)
								 ->findColumn('account') ?? [];
		$accountSet = array_flip($existingAccounts);

		// ============================================================
		// 4. 老師自動識別關鍵字
		// ============================================================
		$teacherKeywords = [
			'teacher',
			'老師',
			'教师',
			'staff',
			'教職員',
			'教职员',
			'職員',
			'职员',
			'faculty',
		];

		// ============================================================
		// 5. 逐筆處理
		// ============================================================
		foreach ($data as $index => $row) {
			$rowNum = $index + 2; // Excel 行號（+2 因為表頭佔第 1 行）

			// ---------- 5.1 驗證必要欄位 ----------
			$class = trim((string)($row['class'] ?? ''));
			$name  = trim((string)($row['name'] ?? ''));

			if (empty($class) || empty($name)) {
				$errors[] = "第 {$rowNum} 行：缺少班別或姓名，已跳過";
				$skipped++;
				continue;
			}

			$studentNo   = trim((string)($row['student_no'] ?? ''));
			$teacherRole = trim((string)($row['teacher_role'] ?? ''));
			$studentId   = trim((string)($row['account'] ?? ''));
			$excelPin    = trim((string)($row['pin_code'] ?? ''));

			// ---------- 5.2 偵測是否為老師 ----------
			$isTeacherByClass = false;
			$classLower = strtolower($class);
			
			foreach ($teacherKeywords as $keyword) {
				if (mb_strpos($classLower, mb_strtolower($keyword)) !== false) {
					$isTeacherByClass = true;
					break;
				}
			}

			// 綜合判斷：班別含關鍵字 或 Excel 有填職稱
			$isTeacher = $isTeacherByClass || !empty($teacherRole);

			// ---------- 5.3 決定帳號 ----------
			if (!empty($studentId)) {
				// 使用「學校代碼 + 學生編號」
				$account = $schoolCode . $studentId;
			} else {
				// 使用「學校代碼 + 班別 + 班號（補零到 2 位）」
				$account = $this->generateAccount($schoolCode, $class, $studentNo);
			}

			// ---------- 5.4 決定 PIN 碼 ----------
			$pinCode = !empty($excelPin) ? $excelPin : $this->generatePin(6);

			// ---------- 5.5 查詢是否已存在 ----------
			$existing = null;

			// 5.5.1 先用「學校 + 帳號」查詢
			$existing = $this->where('school_id', $schoolId)
							 ->where('account', $account)
							 ->first();

			// 有學號時用「學校 + 班別 + 學號」。沒有學號、也沒有學生編號時才用姓名。
			// 同名不同學生編號必須各算一人，不能蓋成同一筆。
			if (!$existing && $studentNo !== '') {
				$existing = $this->where('school_id', $schoolId)
								 ->where('class_name', $class)
								 ->where('student_no', $studentNo)
								 ->first();
			}

			if (!$existing && $studentNo === '' && $studentId === '') {
				$existing = $this->where('school_id', $schoolId)
								 ->where('class_name', $class)
								 ->where('name', $name)
								 ->first();
			}

			// ---------- 5.6 更新或新增 ----------
			if ($existing) {
				// ============================================================
				// ✅ 更新現有學生
				// ============================================================
				$updateData = [
					'class_name' => $class,
					'student_no' => $studentNo,
					'name'       => $name,
					'is_active'  => 1,
				];

				// ✅ 若偵測到老師身份 → 更新 is_teacher
				if ($isTeacher) {
					$updateData['is_teacher'] = 1;
					if (!empty($teacherRole)) {
						$updateData['teacher_role'] = $teacherRole;
					} elseif ($isTeacherByClass) {
						$updateData['teacher_role'] = '老師';
					}
				}

				// 若 Excel 有提供 PIN 碼，才更新 PIN
				if (!empty($excelPin)) {
					$updateData['pin_code'] = $pinCode;
				}

				// 若帳號不同，需要更新帳號（並檢查衝突）
				if ($existing['account'] !== $account) {
					$conflict = $this->where('school_id', $schoolId)
									 ->where('account', $account)
									 ->where('id !=', $existing['id'])
									 ->first();

					if ($conflict) {
						// 帳號衝突 → 自動加後綴
						$originalAccount = $account;
						$account = $this->makeUniqueAccount($account, $accountSet);
						$errors[] = "第 {$rowNum} 行：帳號 {$originalAccount} 已被使用，自動改為 {$account}";
					}

					$updateData['account'] = $account;
				}

				$result = $this->update($existing['id'], $updateData);

				if ($result !== false) {
					$updated++;
					$accountSet[$account] = true;
					$changes = [];
					if ((string)($existing['name'] ?? '') !== $name) {
						$changes[] = '姓名 ' . ($existing['name'] ?? '') . '→' . $name;
					}
					if ((string)($existing['class_name'] ?? '') !== $class) {
						$changes[] = '班別 ' . ($existing['class_name'] ?? '') . '→' . $class;
					}
					if ((string)($existing['student_no'] ?? '') !== (string)$studentNo) {
						$changes[] = '學號 ' . ($existing['student_no'] ?? '') . '→' . $studentNo;
					}
					$updatedItems[] = "第 {$rowNum} 行：{$class} {$studentNo} {$name}"
						. ($changes ? '（' . implode('，', $changes) . '）' : '（資料相同）');
				} else {
					$errors[] = "第 {$rowNum} 行：更新失敗（" . implode(', ', $this->errors()) . "）";
					$skipped++;
				}

			} else {
				// ============================================================
				// ✅ 新增學生
				// ============================================================

				// 檢查帳號是否已被使用
				if (isset($accountSet[$account])) {
					$originalAccount = $account;
					$account = $this->makeUniqueAccount($account, $accountSet);
					$errors[] = "第 {$rowNum} 行：帳號 {$originalAccount} 已存在，自動改為 {$account}";
				}

				$insertData = [
					'school_id'        => $schoolId,
					'academic_year_id' => $academicYearId,
					'class_name'       => $class,
					'student_no'       => $studentNo,
					'name'             => $name,
					'account'          => $account,
					'pin_code'         => $pinCode,
					'is_active'        => 1,
					'is_teacher'       => 0,
				];

				// ✅ 若偵測到老師身份 → 設為老師
				if ($isTeacher) {
					$insertData['is_teacher'] = 1;
					if (!empty($teacherRole)) {
						$insertData['teacher_role'] = $teacherRole;
					} elseif ($isTeacherByClass) {
						$insertData['teacher_role'] = '老師';
					}
				}

				try {
					$inserted = $this->insert($insertData);

					if ($inserted) {
						$imported++;
						$accountSet[$account] = true;
					} else {
						$errors[] = "第 {$rowNum} 行：新增失敗（" . implode(', ', $this->errors()) . "）";
						$skipped++;
					}
				} catch (\Exception $e) {
					$errors[] = "第 {$rowNum} 行：新增失敗（" . $e->getMessage() . "）";
					$skipped++;
				}
			}
		}

		return [
			'imported' => $imported,
			'updated'  => $updated,
			'skipped'  => $skipped,
			'errors'   => $errors,
			'updated_items' => $updatedItems,
		];
	}

    // ============================================================
    // 輔助方法
    // ============================================================

    /**
     * 產生唯一帳號（若衝突則加 _1、_2 ... 後綴）
     * 
     * @param string $baseAccount 原始帳號
     * @param array  $accountSet  已存在的帳號集合 ['STP251001' => true, ...]
     * @return string
     */
    private function makeUniqueAccount($baseAccount, $accountSet)
    {
        // 先移除可能已有的後綴
        $cleanBase = preg_replace('/_\d+$/', '', $baseAccount);

        $suffix = 1;
        $newAccount = $baseAccount;

        while (isset($accountSet[$newAccount])) {
            $newAccount = $cleanBase . '_' . $suffix;
            $suffix++;

            // 安全機制：避免無限迴圈
            if ($suffix > 9999) {
                $newAccount = $cleanBase . '_' . uniqid();
                break;
            }
        }

        return $newAccount;
    }

    /**
     * 取得學校代碼
     * 
     * @param int $schoolId
     * @return string
     */
    private function getSchoolCode($schoolId)
    {
        $schoolModel = model('App\Models\SchoolModel');
        $school = $schoolModel->find($schoolId);
        return $school['code'] ?? '';
    }

    // ============================================================
    // 其他原有方法
    // ============================================================

    /**
     * 驗證登入
     */
    public function validateLogin($account, $pin)
    {
        $student = $this->where('account', $account)
                        ->where('pin_code', $pin)
                        ->where('is_active', 1)
                        ->first();

        if (!$student) {
            return null;
        }

        // 若無學年，補上當前學年
        if (empty($student['academic_year_id'])) {
            $academicYearModel = new AcademicYearModel();
            $current = $academicYearModel->getCurrent();
            if ($current) {
                $this->update($student['id'], ['academic_year_id' => $current['id']]);
                $student['academic_year_id'] = $current['id'];
            }
        }

        return $student;
    }

    /**
     * 獲取老師列表
     */
    public function getTeachers($schoolId = null, $search = null)
    {
        $this->where('is_teacher', 1)->where('is_active', 1);

        $academicYearModel = new AcademicYearModel();
        $current = $academicYearModel->getCurrent();
        if ($current) {
            $this->where('academic_year_id', $current['id']);
        }

        if ($schoolId) {
            $this->where('school_id', $schoolId);
        }

        if ($search) {
            $this->groupStart()
                 ->like('name', $search)
                 ->orLike('account', $search)
                 ->orLike('class_name', $search)
                 ->groupEnd();
        }

        return $this->orderBy('name', 'ASC')->findAll();
    }

    /**
     * 切換老師身份
     */
    public function toggleTeacher($studentId)
    {
        $student = $this->find($studentId);
        if (!$student) {
            return false;
        }
        $newStatus = ($student['is_teacher'] ?? 0) == 1 ? 0 : 1;
        return $this->update($studentId, ['is_teacher' => $newStatus]);
    }

    /**
     * 獲取學生列表（不含老師）
     */
    public function getStudentsOnly($schoolId = null, $class = null)
    {
        $this->where('is_teacher', 0)->where('is_active', 1);

        $academicYearModel = new AcademicYearModel();
        $current = $academicYearModel->getCurrent();
        if ($current) {
            $this->where('academic_year_id', $current['id']);
        }

        if ($schoolId) {
            $this->where('school_id', $schoolId);
        }
        if ($class) {
            $this->where('class_name', $class);
        }
        return $this->orderBy('class_name', 'ASC')
                    ->orderBy('student_no', 'ASC')
                    ->findAll();
    }

    /**
     * 獲取班別列表
     */
    public function getClasses($schoolId)
    {
        return $this->distinct()
                    ->select('class_name')
                    ->where('school_id', $schoolId)
                    ->where('is_active', 1)
                    ->orderBy('class_name', 'ASC')
                    ->findAll();
    }

    /**
     * 獲取學校學生列表
     */
    public function getBySchool($schoolId, $class = null)
    {
        $this->where('school_id', $schoolId)->where('is_active', 1);

        $academicYearModel = new AcademicYearModel();
        $current = $academicYearModel->getCurrent();
        if ($current) {
            $this->where('academic_year_id', $current['id']);
        }

        if ($class) {
            $this->where('class_name', $class);
        }

        return $this->orderBy('class_name', 'ASC')
                    ->orderBy('student_no', 'ASC')
                    ->findAll();
    }

    /**
     * 重設 PIN 碼（隨機 6-8 位）
     */
    public function resetPin($studentId)
    {
        $pin = $this->generatePinRandom();
        $this->update($studentId, ['pin_code' => $pin]);
        return $pin;
    }

    /**
     * 批量重設 PIN 碼
     */
    public function bulkResetPin($studentIds)
    {
        $results = [];
        foreach ($studentIds as $id) {
            $results[$id] = $this->resetPin($id);
        }
        return $results;
    }
}