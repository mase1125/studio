<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoModel extends Model
{
    protected $table = 'photos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
		'school_id', 'academic_year_id', 'photo_no', 'class_name', 'title', 'description',
		'filename', 'original_filename',
		'path', 'is_class_photo', 'is_teacher_photo',
		'is_group_photo', 'is_public', 'restricted_to', 'sort_order',
		'is_active', 'is_deleted', 'is_package_photo', 'package_sort',
		'is_personal_photo', 'personal_student_id',
		'is_classified', 'is_archived', 'photo_type_id',
	];
    protected $useTimestamps = true;

	/**
	 * ✅ 從班別／年級字串抽出年級數字
	 * 例：1A→1、2B→2、12C→12、F1→1、純數字 3→3
	 */
	/**
	 * 前台種類順序：班相、級相、老師相、公共、個人、套餐。
	 */
	protected function frontendTypeOrderSql(): string
	{
		return '(CASE WHEN is_class_photo = 1 THEN 1 WHEN is_group_photo = 1 THEN 2 WHEN is_teacher_photo = 1 THEN 3 WHEN is_public = 1 THEN 4 WHEN is_personal_photo = 1 THEN 5 WHEN is_package_photo = 1 THEN 6 ELSE 7 END)';
	}

	public function extractGradeLevel($classOrGrade): ?string
	{
		$value = strtoupper(trim((string)$classOrGrade));
		if ($value === '') {
			return null;
		}
        if (preg_match('/^(?:K\d+|[1-9]\d?)$/', $value)) {
            return $value;
        }
		// K3、K3A 是幼稚園年級，不和小學 3、3A 合併。
		if (preg_match('/^(K\d+)/', $value, $m)) {
			return $m[1];
		}
		if (preg_match('/^(\d{1,2})(?!\d)/', $value, $m)) {
			return $m[1];
		}
		if (preg_match('/^[A-Z]+(\d{1,2})(?!\d)/', $value, $m)) {
			return $m[1];
		}
		return null;
	}

	/**
	 * ✅ 學生班別是否屬於指定年級（級相）
	 * 例：grade=1 → 1A/1B/1C 可看；grade=2 → 2A/2B
	 */
	public function classBelongsToGrade($studentClass, $grade): bool
	{
		$studentGrade = $this->extractGradeLevel($studentClass);
		$targetGrade = $this->extractGradeLevel($grade);
		return $studentGrade !== null && $targetGrade !== null && $studentGrade === $targetGrade;
	}

	/**
	 * 班別多選裡的「Teacher」選項（老師可看）
	 */
	public function isTeacherToken($value): bool
	{
		$v = trim((string)$value);
		return $v !== '' && (strcasecmp($v, 'Teacher') === 0 || $v === '老師');
	}

	/**
	 * 登入者是否為老師（session 旗標，或班別為 Teacher）
	 */
	public function resolveIsTeacher($isTeacher, $studentClass = null): bool
	{
		if ($isTeacher === true || $isTeacher === 1 || $isTeacher === '1') {
			return true;
		}
		return $this->isTeacherToken($studentClass);
	}

	/**
	 * 從選項拆出年級數字，以及是否加選 Teacher
	 *
	 * @return array{grades: array, include_teacher: bool}
	 */
	public function partitionGradeSelection(array $names): array
	{
		$includeTeacher = false;
		$grades = [];
		foreach ($names as $name) {
			$name = strtoupper(trim((string)$name));
			if ($name === '') {
				continue;
			}
			if ($this->isTeacherToken($name)) {
				$includeTeacher = true;
				continue;
			}
			if (preg_match('/^(?:K\d+|\d+)$/', $name)) {
				$grades[$name] = $name;
			}
		}
		$grades = array_values($grades);
		sort($grades, SORT_NATURAL);
		return [
			'grades' => $grades,
			'include_teacher' => $includeTeacher,
		];
	}

	/**
	 * 讀出級相已指定的年級（可多個）
	 */
	public function listGradeLevels($photo): array
	{
		if (!is_array($photo)) {
			return [];
		}
		$raw = trim((string)($photo['class_name'] ?? ''));
		if (!empty($photo['restricted_to'])) {
			$raw .= ',' . $photo['restricted_to'];
		}
		return $this->partitionGradeSelection(explode(',', $raw))['grades'];
	}

	/**
	 * 寫入級相。class_name 存第一個年級，多個年級整串放 restricted_to。
	 */
	public function fillGradeAssignment(array &$data, array $grades, bool $includeTeacher): void
	{
		$split = $this->partitionGradeSelection($grades);
		$clean = $split['grades'];
		$data['is_group_photo'] = 1;
		$data['is_class_photo'] = 0;
		$data['is_teacher_photo'] = 0;
		if (empty($clean)) {
			$data['class_name'] = null;
			$data['restricted_to'] = null;
			return;
		}
		$data['class_name'] = $clean[0];
		$data['restricted_to'] = count($clean) > 1 ? implode(',', $clean) : null;
	}

	/**
	 * ✅ 從班別清單產生年級選項
	 */
	public function buildGradeOptions(array $classNames): array
	{
		$grades = [];
		foreach ($classNames as $cls) {
			$name = is_array($cls) ? ($cls['class_name'] ?? '') : $cls;
			$g = $this->extractGradeLevel($name);
			if ($g !== null) {
				$grades[$g] = $g;
			}
		}
		ksort($grades, SORT_NATURAL);
		return array_values($grades);
	}

    // ============================================================
    // ✅ 完整權限檢查
    // 
    // 優先順序：
    //   1. 個人相片 → 只有本人
    //   2. 公共相片 → 所有人
    //   3. 班相     → 該班學生可看，老師也可看
    //   4. 級相     → 所選年級的學生可看，老師一律可看
    //   5. 老師相   → 只有老師，學生不可看
    //   6. 特殊限制 → 白名單班級
    // ============================================================
   public function checkPermission($photoId, $studentClass, $studentId = null, $isTeacher = false, $schoolId = null)
	{
		$isTeacher = $this->resolveIsTeacher($isTeacher, $studentClass);
		$studentClass = trim((string)($studentClass ?? ''));
		$photo = $this->find($photoId);
		
		if (!$photo || !$photo['is_active'] || $photo['is_deleted'] || empty($photo['is_classified'])) {
			return false;
		}

		if ($schoolId === null || (int)$photo['school_id'] !== (int)$schoolId) {
			return false;
		}

		$academicYearModel = new AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();
		if ($currentYear && (int)($photo['academic_year_id'] ?? 0) !== (int)$currentYear['id']) {
			return false;
		}
		
		// 0. 個人相片：必須對到這一位學生，未鎖定的不給任何人看
		if (!empty($photo['is_personal_photo'])) {
			return (int)$studentId > 0 && (int)$photo['personal_student_id'] === (int)$studentId;
		}
		
		// 1. 公共相片
		if ($photo['is_public']) {
			return true;
		}

		// 2. 班相 - 指定班別的學生可看，老師也可看
		if ($photo['is_class_photo']) {
			if ($isTeacher) {
				return true;
			}
			if ($photo['class_name'] == $studentClass) {
				return true;
			}
			if (!empty($photo['restricted_to'])) {
				$allowed = array_map('trim', explode(',', $photo['restricted_to']));
				if (in_array($studentClass, $allowed)) {
					return true;
				}
			}
			return false;
		}

		// 2.5 級相：該年級學生可看，老師一律可看
		if (!empty($photo['is_group_photo'])) {
			if ($isTeacher) {
				return true;
			}
			foreach ($this->listGradeLevels($photo) as $grade) {
				if ($this->classBelongsToGrade($studentClass, $grade)) {
					return true;
				}
			}
			return false;
		}
		
		// 4. 老師相
		if ($photo['is_teacher_photo']) {
			return $isTeacher;
		}
		
		// 5. 特殊限制
		if (!empty($photo['restricted_to'])) {
			$allowed = array_map('trim', explode(',', $photo['restricted_to']));
			return in_array($studentClass, $allowed);
		}
		
		return false;
	}

	/**
	 * 學生不可見純老師相；班相即使加選 Teacher 仍可看
	 */
	protected function excludeTeacherOnlyPhotos($builder)
	{
		$builder->groupStart()
			->where('is_teacher_photo', 0)
			->orWhere('is_teacher_photo IS NULL', null, false)
			->orWhere('is_class_photo', 1)
			->orWhere('is_public', 1)
			->orWhere('is_group_photo', 1)
			->orWhere('is_personal_photo', 1)
		->groupEnd();

		return $builder;
	}

	/**
	 * 班別白名單要整段相同。3A 不可對到 K3A、13A。
	 */
	protected function orWhereRestrictedClass($builder, string $class, bool $or = true)
	{
		$class = trim($class);
		if ($class === '') {
			return $builder;
		}

		$db = \Config\Database::connect();
		$escaped = $db->escape($class);
		$sql = "FIND_IN_SET({$escaped}, REPLACE(IFNULL(restricted_to,''), ' ', '')) > 0";
		if ($or) {
			$builder->orWhere($sql, null, false);
		} else {
			$builder->where($sql, null, false);
		}

		return $builder;
	}

	/**
	 * 班別白名單。級相的年級和個人相都不走這裡，避免班名剛好等於年級時被別人看到。
	 */
	protected function orWhereClassWhitelist($builder, string $class)
	{
		$class = trim($class);
		if ($class === '') {
			return $builder;
		}

		$builder->orGroupStart()
			->where('is_personal_photo', 0)
			->where('is_group_photo', 0)
			->where('restricted_to IS NOT NULL', null, false);
		$this->orWhereRestrictedClass($builder, $class, false);
		$builder->groupEnd();

		return $builder;
	}

	/**
	 * 在 builder 上加入級相可見條件（年級可多選）
	 */
	protected function orWhereGradePhotoVisible($builder, $studentClass)
	{
		$grade = $this->extractGradeLevel($studentClass);
		if ($grade === null) {
			return $builder;
		}

		$db = \Config\Database::connect();
		$escaped = $db->escape($grade);

		$builder->orGroupStart()
			->where('is_group_photo', 1)
			->groupStart()
				->where('class_name', $grade)
				->orWhere("FIND_IN_SET({$escaped}, REPLACE(IFNULL(class_name,''), ' ', '')) > 0", null, false)
				->orWhere("FIND_IN_SET({$escaped}, REPLACE(IFNULL(restricted_to,''), ' ', '')) > 0", null, false)
			->groupEnd()
		->groupEnd();

		return $builder;
	}

    // ============================================================
    // ✅ 獲取可用的相片（完整權限版 + 學年過濾）
    // ============================================================
	public function getAvailablePhotos($schoolId, $class, $studentId = null, $isTeacher = false)
	{
		$class = trim((string)($class ?? ''));
		$isTeacher = $this->resolveIsTeacher($isTeacher, $class);
		$db = \Config\Database::connect();
		$academicYearModel = new AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();
		$academicYearId = $currentYear ? $currentYear['id'] : null;
		
		$builder = $db->table('photos')
			->where('school_id', $schoolId)
			->where('is_active', 1)
			->where('is_deleted', 0)
			->where('is_classified', 1);
		
		if ($academicYearId) {
			$builder->where('academic_year_id', $academicYearId);
		}
		
		// 權限群組（單一 groupStart/groupEnd）
		$builder->groupStart();
		if ((int)$studentId > 0) {
			$builder->groupStart()
				->where('is_personal_photo', 1)
				->where('personal_student_id', (int)$studentId)
			->groupEnd()
			->orWhere('is_public', 1);
		} else {
			$builder->where('is_public', 1);
		}

		// 班相：該班學生可看。老師在下方另外看到全部班相。
		if (!$isTeacher && $class !== '') {
			$builder->orGroupStart()
				->where('is_class_photo', 1)
				->groupStart()
					->where('class_name', $class);
			$this->orWhereRestrictedClass($builder, $class);
			$builder->groupEnd()
			->groupEnd();
		}

		// 級相（同年級）
		$this->orWhereGradePhotoVisible($builder, $class);

		if ($class !== '') {
			$this->orWhereClassWhitelist($builder, $class);
		}
		
		if ($isTeacher) {
			$builder->orWhere('is_public', 1)
					->orWhere('is_class_photo', 1)
					->orWhere('is_group_photo', 1)
					->orWhere('is_teacher_photo', 1);
		}
		
		$builder->groupEnd();  // 結束權限群組
		
		if (!$isTeacher) {
			$this->excludeTeacherOnlyPhotos($builder);
		}
		
		return $builder->orderBy($this->frontendTypeOrderSql(), 'ASC', false)
					   ->orderBy('class_name', 'ASC')
					   ->orderBy('photo_no', 'ASC')
					   ->orderBy('sort_order', 'ASC')
					   ->get()
					   ->getResultArray();
	}

    public function getPackagePhotos($schoolId, $class = null, $isTeacher = false)
	{
		$class = trim((string)($class ?? ''));
		$isTeacher = $this->resolveIsTeacher($isTeacher, $class);
		$studentId = session()->get('student_id');
		
		$builder = $this->where('school_id', $schoolId)
						->where('is_active', 1)
						->where('is_deleted', 0)
						->where('is_classified', 1)
						->where('is_package_photo', 1);
		
		$academicYearModel = new AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();
		if ($currentYear) {
			$builder->where('academic_year_id', $currentYear['id']);
		}
		
		// 個人相片：只有本人；未鎖定的不開放
		$builder->groupStart()
			->where('is_personal_photo', 0);
		if ((int)$studentId > 0) {
			$builder->orWhere('personal_student_id', (int)$studentId);
		}
		$builder->groupEnd();
		
		// ✅ 權限群組
		$builder->groupStart()
			// 公共相片
			->where('is_public', 1);

		if (!$isTeacher && $class !== '') {
			$builder->orGroupStart()
				->where('is_class_photo', 1)
				->groupStart()
					->where('class_name', $class);
			$this->orWhereRestrictedClass($builder, $class);
			$builder->groupEnd()
			->groupEnd();
		}

		// 級相（同年級）
		$this->orWhereGradePhotoVisible($builder, $class);

		if ($isTeacher) {
			$builder->orWhere('is_public', 1)
					->orWhere('is_class_photo', 1)
					->orWhere('is_group_photo', 1)
					->orWhere('is_teacher_photo', 1);
		}

		if ($class !== '') {
			$this->orWhereClassWhitelist($builder, $class);
		}

		$builder->groupEnd();

		if (!$isTeacher) {
			$this->excludeTeacherOnlyPhotos($builder);
		}
		
		return $builder->orderBy('package_sort', 'ASC')
					   ->orderBy('sort_order', 'ASC')
					   ->findAll();
	}

    // ============================================================
    // 獲取相片（含權限檢查）
    // ============================================================
    public function getPhotoWithAccess($photoId, $schoolId, $class, $isTeacher = false)
    {
        $photo = $this->find($photoId);
        
        if (!$photo || $photo['school_id'] != $schoolId || !$photo['is_active'] || $photo['is_deleted']) {
            return null;
        }
        
        if ($this->checkPermission($photoId, $class, null, $isTeacher, $schoolId)) {
            return $photo;
        }
        
        return null;
    }

    // ============================================================
    // 管理員功能（可選擇學年）
    // ============================================================
    public function getAdminPhotos($schoolId = null, $class = null, $academicYearId = null)
    {
        $this->select('photos.*, schools.name as school_name, 
                       students.name as personal_student_name, 
                       students.class_name as personal_class_name, 
                       students.student_no as personal_student_no')
             ->join('schools', 'schools.id = photos.school_id')
             ->join('students', 'students.id = photos.personal_student_id', 'left');
        
        if (!empty($schoolId)) {
            $this->where('photos.school_id', $schoolId);
        }
        
        if (!empty($class)) {
            $this->where('photos.class_name', $class);
        }
        
        if ($academicYearId) {
            $this->where('photos.academic_year_id', $academicYearId);
        } else {
            $academicYearModel = new AcademicYearModel();
            $current = $academicYearModel->getCurrent();
            if ($current) {
                $this->where('photos.academic_year_id', $current['id']);
            }
        }
        
        return $this->where('photos.is_deleted', 0)
                    ->orderBy('photos.sort_order', 'ASC')
                    ->orderBy('photos.photo_no', 'ASC')
                    ->findAll();
    }

    // ============================================================
    // 統計
    // ============================================================
    public function getTypeStats($schoolId = null)
    {
        $this->select('
            COUNT(*) as total,
            SUM(is_class_photo) as class_photos,
            SUM(is_teacher_photo) as teacher_photos,
            SUM(is_public) as public_photos
        ');
        
        if ($schoolId) {
            $this->where('school_id', $schoolId);
        }
        
        return $this->first();
    }

    public function getDistinctClasses($schoolId)
    {
        return $this->distinct()
                    ->select('class_name')
                    ->where('school_id', $schoolId)
                    ->where('class_name IS NOT NULL')
                    ->where('class_name !=', '')
                    ->orderBy('class_name', 'ASC')
                    ->findAll();
    }

    /**
     * ✅ 取得一張相片的「完整班別清單」（class_name + restricted_to 的聯集）
     *
     * 修正 CLASS_NAME 與 RESTRICT_TO 的矛盾：
     * 部分相片的 class_name 只存第一個班別，其餘班別放在 restricted_to；
     * 只看 class_name 會漏掉班別，也無法在分班向導中正確分組。
     *
     * @param array $photo 相片資料列
     * @return array 排序後的不重複班別清單，如 ['6A', '6B']
     */
    public function getClassList($photo)
    {
        $classes = [];

        $addClass = function ($value) use (&$classes) {
            if (empty($value)) return;
            foreach (explode(',', $value) as $c) {
                $c = strtoupper(trim($c));
                if ($c !== '' && !in_array($c, $classes)) {
                    $classes[] = $c;
                }
            }
        };

        $addClass($photo['class_name'] ?? '');
        $addClass($photo['restricted_to'] ?? '');

        sort($classes);
        return $classes;
    }

    public function isOrdered($photoId)
    {
        $orderItemModel = new OrderItemModel();
        return $orderItemModel->where('photo_id', $photoId)->countAllResults() > 0;
    }

    public function getOrderCount($photoId)
    {
        $orderItemModel = new OrderItemModel();
        $result = $orderItemModel->select('SUM(quantity) as total')
                                  ->where('photo_id', $photoId)
                                  ->first();
        return $result['total'] ?? 0;
    }

    // ============================================================
    // 批量更新
    // ============================================================
    public function bulkUpdate($photoIds, $data)
    {
        if (empty($photoIds)) {
            return false;
        }
        return $this->whereIn('id', $photoIds)->set($data)->update();
    }

    // ============================================================
    // 檔名解析
    // ============================================================
    /**
     * 檔名開頭的班別。支援 1A、K1、K1A、K3A，以及沒有數字的班如 N、N班。
     */
    public function classTokenFromFilename($filename): ?string
    {
        $name = pathinfo((string)$filename, PATHINFO_FILENAME);
        if (preg_match('/^([A-Za-z]?\d+[A-Za-z]?)(?:班)?(?=[_\-\s]|$)/u', $name, $matches)) {
            $token = strtoupper($matches[1]);
            // 純數字（208、3148）不是班別，避免每張相各自成一班。
            if (preg_match('/[A-Z]/', $token)) {
                return $token;
            }
        }
        if (preg_match('/^([A-Za-z]{1,2})(?:班)?(?=[_\-\s]|$)/u', $name, $matches)) {
            $token = strtoupper($matches[1]);
            if (in_array($token, ['IMG', 'DSC', 'PIC', 'DC', 'MV', 'WA', 'NO'], true)) {
                return null;
            }
            return $token;
        }

        return null;
    }

    public function detectClassFromFilename($filename)
	{
		return $this->classTokenFromFilename($filename);
	}

    public function autoDetectPermissions($filename, $class = null)
    {
        $data = [];
        if (empty($class)) {
            $class = $this->detectClassFromFilename($filename);
        }
        if ($class) {
            $data['class_name'] = $class;
            $data['is_class_photo'] = 1;
        }
        return $data;
    }

    public function detectPhotoNoFromFilename($filename)
    {
        $name = pathinfo($filename, PATHINFO_FILENAME);
        
        $patterns = [
            '/^(?:[A-Za-z]?\d+[A-Za-z]?)[_\-\s](\d+)$/',
            '/^(?:[A-Za-z]?\d+[A-Za-z]?)[_\-\s]([a-zA-Z]+[_\-\s]\d+)$/',
            '/^(?:[A-Za-z]?\d+[A-Za-z]?)[_\-\s](.+)$/',
            '/^([A-Za-z]+[_\-\s]\d+)$/',
            '/^(\d{4}[_\-\s]\d+)$/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $name, $matches)) {
                return $matches[1];
            }
        }
        
        return $name;
    }

    /**
     * 檔名含 NO 時視為本人相片。例：1A_NO20_001.jpg → 1A 班 20 號，相片編號 001。
     */
    public function detectPersonalAssignment($filename)
    {
        $name = pathinfo((string)$filename, PATHINFO_FILENAME);
        $class = $this->classTokenFromFilename($filename);
        if ($class === null) {
            return null;
        }
        $pattern = '/^' . preg_quote($class, '/') . '(?:班)?[_\-\s]+NO[_\-\s]*(\d+)(?:[_\-\s]+(.+))?$/i';
        if (!preg_match($pattern, $name, $matches)) {
            return null;
        }

        $studentNo = ltrim($matches[1], '0');
        if ($studentNo === '') {
            $studentNo = '0';
        }

        $suffix = isset($matches[2]) ? trim($matches[2]) : '';
        if ($suffix !== '' && preg_match('/^\d+$/', $suffix)) {
            $photoNo = $suffix;
        } elseif ($suffix !== '') {
            $photoNo = 'NO' . $matches[1] . '_' . $suffix;
        } else {
            $photoNo = 'NO' . $matches[1];
        }

        return [
            'class'      => $class,
            'student_no' => $studentNo,
            'photo_no'   => $photoNo,
        ];
    }

    /**
     * 沒有 NO 的班別檔名。例：1A_001.jpg → 只入 1A 班相，相片編號 001。
     */
    public function detectClassOnlyAssignment($filename)
    {
        if ($this->detectPersonalAssignment($filename)) {
            return null;
        }

        $class = $this->classTokenFromFilename($filename);
        if ($class === null) {
            return null;
        }
        $name = pathinfo((string)$filename, PATHINFO_FILENAME);
        $pattern = '/^' . preg_quote($class, '/') . '(?:班)?[_\-\s]+(\d+)$/i';
        if (!preg_match($pattern, $name, $matches)) {
            return null;
        }

        return [
            'class'    => $class,
            'photo_no' => $matches[1],
        ];
    }

    public function detectClassAndPhotoNo($filename)
    {
        $name = pathinfo($filename, PATHINFO_FILENAME);
        $result = ['class' => null, 'photo_no' => null];

        $personal = $this->detectPersonalAssignment($filename);
        if ($personal) {
            return [
                'class'    => $personal['class'],
                'photo_no' => $name,
            ];
        }
        
        $result['class'] = $this->classTokenFromFilename($filename);
        
        $result['photo_no'] = $name;
        
        if (!$result['class'] && $result['photo_no']) {
            if (preg_match('/^([A-Za-z]+[_\-\s]\d+)$/', $name, $matches)) {
                $result['photo_no'] = $matches[1];
            }
        }
        
        return $result;
    }

	/**
	 * ✅ 取得該校下一組排序值（每校獨立，由 1 起）
	 *
	 * 忽略異常大的 sort_order（例如 INT 溢位 2147483647），避免新相片接續錯誤值。
	 */
	public function getNextSortOrderForSchool($schoolId)
	{
		$schoolId = (int)$schoolId;
		if ($schoolId <= 0) {
			return 1;
		}

		$db = \Config\Database::connect();

		$row = $db->table($this->table)
			->selectMax('sort_order', 'max_sort')
			->where('school_id', $schoolId)
			->where('is_deleted', 0)
			->where('sort_order <', 1000000)
			->where('sort_order >', 0)
			->get()
			->getRowArray();

		$max = (int)($row['max_sort'] ?? 0);
		if ($max > 0) {
			return $max + 1;
		}

		$count = $db->table($this->table)
			->where('school_id', $schoolId)
			->where('is_deleted', 0)
			->countAllResults();

		return $count + 1;
	}

	/**
	 * 從檔名抽出排序提示數字（僅供同批相對排序，上限避免溢位）
	 */
	public function extractSortHint($photoNo, $originalName)
	{
		$hint = 0;
		if (!empty($photoNo) && preg_match('/(\d+)$/', (string)$photoNo, $matches)) {
			$hint = (int)$matches[1];
		} elseif (preg_match('/_(\d+)\.[^.]+$/', (string)$originalName, $matches)) {
			$hint = (int)$matches[1];
		} elseif (preg_match('/(\d+)/', (string)$originalName, $matches)) {
			$hint = (int)$matches[1];
		}

		if ($hint < 0 || $hint > 999999) {
			return 0;
		}
		return $hint;
	}
	
	/**
	 * ✅ 獲取管理員相片列表（支援分頁 + SQL 篩選）
	 * 
	 * @param array $filters  篩選條件
	 * @param int   $page     頁碼（從 1 開始）
	 * @param int   $perPage  每頁數量
	 * @return array ['photos' => [...], 'total' => int, 'totalPages' => int]
	 */
	public function getAdminPhotosPaginated($filters = [], $page = 1, $perPage = 24)
	{
		$db = \Config\Database::connect();
		
		// ============================================================
		// 1. 建立基礎查詢
		// ============================================================
		$builder = $db->table('photos')
					  ->select('photos.*, schools.name as school_name, 
								students.name as personal_student_name, 
								students.class_name as personal_class_name, 
								students.student_no as personal_student_no,
								(SELECT COUNT(*) FROM photo_specs ps WHERE ps.photo_id = photos.id AND ps.is_active = 1) AS spec_count', false)
					  ->join('schools', 'schools.id = photos.school_id')
					  ->join('students', 'students.id = photos.personal_student_id', 'left')
					  ->where('photos.is_deleted', 0);
		
		// ============================================================
		// 2. ✅ SQL 篩選（不是 PHP）
		// ============================================================
		if (!empty($filters['school_id'])) {
			$builder->where('photos.school_id', $filters['school_id']);
		}
		
		if (!empty($filters['class'])) {
			$builder->where('photos.class_name', $filters['class']);
		}
		
		if (!empty($filters['academic_year_id'])) {
			$builder->where('photos.academic_year_id', $filters['academic_year_id']);
		}
		
		if (!empty($filters['type'])) {
			switch ($filters['type']) {
				case 'class':
					$builder->where('photos.is_class_photo', 1);
					break;
				case 'teacher':
					$builder->where('photos.is_teacher_photo', 1);
					$builder->where('photos.is_group_photo', 0);
					break;
				case 'group':
				case 'grade':
					$builder->where('photos.is_group_photo', 1);
					break;
				case 'public':
					$builder->where('photos.is_public', 1);
					break;
				case 'package':
					$builder->where('photos.is_package_photo', 1);
					break;
				case 'personal':
					$builder->where('photos.is_personal_photo', 1);
					break;
				case 'uncategorized':
					$builder->where('photos.is_classified', 0);
					break;
			}
		}
		
		if (!empty($filters['status'])) {
			if ($filters['status'] === 'active') {
				$builder->where('photos.is_active', 1);
			} elseif ($filters['status'] === 'inactive') {
				$builder->where('photos.is_active', 0);
			}
		}
		
		if (!empty($filters['search'])) {
			$builder->groupStart()
						->like('photos.photo_no', $filters['search'])
						->orLike('photos.title', $filters['search'])
						->orLike('photos.class_name', $filters['search'])
					->groupEnd();
		}
		
		// ✅ 規格篩選
		if (!empty($filters['spec_id'])) {
			$builder->where("EXISTS (
				SELECT 1 FROM photo_specs ps 
				WHERE ps.photo_id = photos.id 
				AND ps.spec_id = " . (int)$filters['spec_id'] . "
				AND ps.is_active = 1
			)", null, false);
		}

		// ✅ 未設定規格篩選
		if (!empty($filters['no_spec']) && $filters['no_spec'] === '1') {
			$builder->where('NOT EXISTS (
				SELECT 1 FROM photo_specs ps 
				WHERE ps.photo_id = photos.id 
				AND ps.is_active = 1
			)', null, false);
		}		
		
		// ============================================================
		// 3. ✅ 計算總數
		// ============================================================
		$total = $builder->countAllResults(false);
		
		// ============================================================
		// 4. ✅ SQL 排序
		// ============================================================
		$sortBy  = $filters['sort_by'] ?? 'sort_order';
		$sortDir = $filters['sort_dir'] ?? 'ASC';

		// ✅ 處理複合排序（如 id_desc、created_at_asc）
		if (strpos($sortBy, '_') !== false) {
			$parts = explode('_', $sortBy);
			$last = end($parts);
			if (in_array($last, ['asc', 'desc'])) {
				$sortDir = strtoupper($last);
				array_pop($parts);
				$sortBy = implode('_', $parts);
			}
		}

		// ✅ 如果 sort_by 是空的，用預設
		if (empty($sortBy)) {
			$sortBy = 'sort_order';
		}

		// ✅ 白名單
		$allowedSortFields = ['id', 'sort_order', 'photo_no', 'title', 'class_name', 'created_at'];
		if (!in_array($sortBy, $allowedSortFields)) {
			$sortBy = 'sort_order';
		}
		if (!in_array(strtoupper($sortDir), ['ASC', 'DESC'])) {
			$sortDir = 'ASC';
		}

		if ($sortBy === 'photo_no') {
			$builder->orderBy('photos.class_name', $sortDir);
		}
		$builder->orderBy('photos.' . $sortBy, $sortDir);
		if ($sortBy === 'class_name') {
			$builder->orderBy('photos.photo_no', 'ASC');
		}
		$builder->orderBy('photos.id', 'ASC');
		
		// ============================================================
		// 5. ✅ SQL 分頁
		// ============================================================
		$offset = ($page - 1) * $perPage;
		$builder->limit($perPage, $offset);
		
		$photos = $builder->get()->getResultArray();
		
		// ============================================================
		// 6. 回傳結果
		// ============================================================
		return [
			'photos' => $photos,
			'total' => $total,
			'totalPages' => ceil($total / $perPage),
			'currentPage' => $page,
			'perPage' => $perPage,
		];
	}
	
	// ============================================================
	// ✅ 獲取可用的相片（分頁版）
	// ============================================================
	public function getAvailablePhotosPaginated($schoolId, $class, $studentId = null, $isTeacher = false, $page = 1, $perPage = 24, $type = null, $categoryId = null)
	{
		$class = trim((string)($class ?? ''));
		$isTeacher = $this->resolveIsTeacher($isTeacher, $class);
		$db = \Config\Database::connect();
		
		$academicYearModel = new AcademicYearModel();
		$currentYear = $academicYearModel->getCurrent();
		$academicYearId = $currentYear ? $currentYear['id'] : null;
		
		$builder = $db->table('photos')
					  ->where('school_id', $schoolId)
					  ->where('is_active', 1)
					  ->where('is_deleted', 0)
					  ->where('is_classified', 1);
		
		if ($academicYearId) {
			$builder->where('academic_year_id', $academicYearId);
		}

		// ✅ 前台類型篩選
		if (!empty($type)) {
			switch ($type) {
				case 'class':
					$builder->where('is_class_photo', 1);
					break;
				case 'grade':
					$builder->where('is_group_photo', 1);
					break;
				case 'teacher':
					$builder->where('is_teacher_photo', 1);
					$builder->where('is_group_photo', 0);
					break;
				case 'public':
					$builder->where('is_public', 1);
					break;
				case 'package':
					$builder->where('is_package_photo', 1);
					break;
				case 'personal':
					$builder->where('is_personal_photo', 1);
					break;
			}
		}

		if ((int) $categoryId > 0) {
			$builder->where('photos.photo_type_id', (int) $categoryId);
		}
		
		// ✅ 權限群組
		$builder->groupStart();
		if ((int)$studentId > 0) {
			$builder->groupStart()
				->where('is_personal_photo', 1)
				->where('personal_student_id', (int)$studentId)
			->groupEnd()
			->orWhere('is_public', 1);
		} else {
			$builder->where('is_public', 1);
		}

		if (!$isTeacher && $class !== '') {
			$builder->orGroupStart()
				->where('is_class_photo', 1)
				->groupStart()
					->where('class_name', $class);
			$this->orWhereRestrictedClass($builder, $class);
			$builder->groupEnd()
			->groupEnd();
		}

		// 級相（同年級字首可看）
		$this->orWhereGradePhotoVisible($builder, $class);

		if ($class !== '') {
			$this->orWhereClassWhitelist($builder, $class);
		}

		// 老師：老師相、全部班相、全部級相
		if ($isTeacher) {
			$builder->orWhere('is_public', 1)
					->orWhere('is_class_photo', 1)
					->orWhere('is_group_photo', 1)
					->orWhere('is_teacher_photo', 1);
		}

		$builder->groupEnd();

		if (!$isTeacher) {
			$this->excludeTeacherOnlyPhotos($builder);
		}
		
		$total = $builder->countAllResults(false);
		
		$offset = ($page - 1) * $perPage;
		
		// 同一種類內先按相片編號，再按 sort_order
		$photos = $builder->orderBy($this->frontendTypeOrderSql(), 'ASC', false)
						  ->orderBy('class_name', 'ASC')
						  ->orderBy('photo_no', 'ASC')
						  ->orderBy('sort_order', 'ASC')
						  ->orderBy('id', 'ASC')
						  ->limit($perPage, $offset)
						  ->get()
						  ->getResultArray();
		
		// 為每張相片加入默認規格 ID
		if (!empty($photos)) {
			$photoIds = array_column($photos, 'id');
			$placeholders = implode(',', array_fill(0, count($photoIds), '?'));
			
			$specs = $db->query("
				SELECT ps.photo_id, MIN(ps.spec_id) as default_spec_id
				FROM photo_specs ps
				INNER JOIN product_specs p ON p.id = ps.spec_id
				WHERE ps.photo_id IN ({$placeholders})
				AND ps.is_active = 1
				AND p.is_active = 1
				GROUP BY ps.photo_id
			", $photoIds)->getResultArray();
			
			$specMap = [];
			foreach ($specs as $s) {
				$specMap[$s['photo_id']] = $s['default_spec_id'];
			}
			
			foreach ($photos as &$photo) {
				$photo['default_spec_id'] = $specMap[$photo['id']] ?? null;
			}
			unset($photo);
		}
		
		return [
			'photos' => $photos,
			'total' => $total,
			'totalPages' => ceil($total / $perPage),
			'currentPage' => $page,
			'perPage' => $perPage,
		];
	}
}