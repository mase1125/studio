<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PhotoModel;
use App\Models\SchoolModel;
use App\Models\StudentModel;
use App\Models\ProductSpecModel;
use App\Models\AcademicYearModel;
use App\Models\PackageModel;
use App\Traits\FilterPersistence;

class Photos extends BaseController
{
	use FilterPersistence;
    // ============================================================
    // 相片列表（含篩選和排序）
    // ============================================================
    public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		$photoModel = new PhotoModel();
		$schoolModel = new SchoolModel();
		$academicYearModel = new AcademicYearModel();
		$specModel = new ProductSpecModel();

		$allSpecs = $specModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();

		// ============================================================
		// ✅ 取得篩選條件
		// filter_submit=1：以 toolbar 當下選取值完整覆寫（清空下拉會真正清除）
		// 其餘（分頁／重整）：URL 優先，其次 Session
		// ============================================================
		$isFilterSubmit = $this->request->getGet('filter_submit') === '1';

		if ($isFilterSubmit) {
			$schoolId = $this->request->getGet('school_id');
			if ($schoolId === null || $schoolId === '') {
				$schoolId = $this->request->getGet('school');
			}
			$schoolId       = ($schoolId !== null && $schoolId !== '') ? $schoolId : null;
			$class          = $this->request->getGet('class') ?: null;
			$type           = $this->request->getGet('type') ?: null;
			$status         = $this->request->getGet('status') ?: null;
			$academicYearId = $this->request->getGet('academic_year_id') ?: null;
			$sortBy         = $this->request->getGet('sort_by') ?: 'sort_order';
			$sortDir        = $this->request->getGet('sort_dir') ?: 'ASC';
			$search         = $this->request->getGet('search') ?: null;
			$noSpec         = $this->request->getGet('no_spec') === '1' ? '1' : null;
			$specId         = $this->request->getGet('spec_id') ?: null;
			if ($noSpec === '1') {
				$specId = null;
			}
		} else {
			$schoolId       = $this->getFilter('school_id', 'photos');
			if ($schoolId === null || $schoolId === '') {
				$schoolId = $this->request->getGet('school') ?: null;
			}
			$class          = $this->getFilter('class', 'photos');
			$type           = $this->getFilter('type', 'photos');
			$status         = $this->getFilter('status', 'photos');
			$academicYearId = $this->getFilter('academic_year_id', 'photos');
			$sortBy         = $this->getFilter('sort_by', 'photos', 'sort_order');
			$sortDir        = $this->getFilter('sort_dir', 'photos', 'ASC');
			$search         = $this->getFilter('search', 'photos');
			$noSpec         = $this->getFilter('no_spec', 'photos');
			$specId         = $this->getFilter('spec_id', 'photos');

			// ✅ 規格篩選互斥：未設定規格 ↔ 指定規格（避免 Session 合併殘留）
			$noSpecFromUrl  = $this->request->getGet('no_spec');
			$specIdFromUrl  = $this->request->getGet('spec_id');
			$clearSpecFilter = $this->request->getGet('clear_spec');

			if ($clearSpecFilter === '1' || ($noSpecFromUrl === null && $specIdFromUrl === null && $this->request->getGet('spec_filter') === 'all')) {
				// 僅在明確要求清除時處理；一般分頁不在此清
				if ($clearSpecFilter === '1' || $this->request->getGet('spec_filter') === 'all') {
					$this->clearFilterKey('photos', 'no_spec');
					$this->clearFilterKey('photos', 'spec_id');
					$noSpec = null;
					$specId = null;
				}
			} elseif ($noSpecFromUrl === '1') {
				$this->clearFilterKey('photos', 'spec_id');
				$noSpec = '1';
				$specId = null;
			} elseif ($specIdFromUrl !== null && $specIdFromUrl !== '') {
				$this->clearFilterKey('photos', 'no_spec');
				$specId = $specIdFromUrl;
				$noSpec = null;
			} elseif ($noSpec === '1' && !empty($specId)) {
				$this->clearFilterKey('photos', 'spec_id');
				$specId = null;
			}
		}

		$specBuilder = $specModel->where('is_active', 1);
		if ($schoolId) {
			$specBuilder->groupStart()
							->where('school_id', $schoolId)
							->orWhere('school_id', null)
						->groupEnd();
		}
		$allSpecs = $specBuilder->orderBy('sort_order', 'ASC')->findAll();
		
		// ✅ 分頁參數
		$page = (int)($this->request->getGet('page') ?? 1);
		$perPage = (int)($this->request->getGet('per_page') ?? $this->getFilter('per_page', 'photos', 24));
		$perPage = min(max($perPage, 12), 96);

		// ✅ 儲存篩選（toolbar 送出用覆寫；其餘用合併）
		$filterPayload = [
			'school_id'        => $schoolId,
			'class'            => $class,
			'type'             => $type,
			'status'           => $status,
			'academic_year_id' => $academicYearId,
			'sort_by'          => $sortBy,
			'sort_dir'         => $sortDir,
			'search'           => $search,
			'no_spec'          => $noSpec,
			'per_page'         => $perPage,
			'spec_id'          => $specId,
		];
		if ($isFilterSubmit) {
			$this->replaceFilters('photos', $filterPayload);
		} else {
			$this->saveFilters('photos', $filterPayload);
		}

		// ============================================================
		// ✅ 使用 SQL 分頁查詢（取代 PHP 過濾）
		// ============================================================
		$result = $photoModel->getAdminPhotosPaginated([
			'school_id' => $schoolId,
			'class' => $class,
			'type' => $type,
			'status' => $status,
			'academic_year_id' => $academicYearId,
			'sort_by' => $sortBy,
			'sort_dir' => $sortDir,
			'search' => $search,
			'no_spec' => $noSpec,
			'spec_id' => $specId,
		], $page, $perPage);

		$photos = $result['photos'];
		$photoOwnerNames = [];
		$photoSpecLabels = [];
		$listedPhotoIds = array_values(array_filter(array_map('intval', array_column($photos, 'id'))));
		if ($listedPhotoIds !== []) {
			$db = \Config\Database::connect();
			$ownerRows = $db
				->table('package_photos')
				->select('package_photos.photo_id, packages.name AS package_name')
				->join('packages', 'packages.id = package_photos.package_id', 'left')
				->whereIn('package_photos.photo_id', $listedPhotoIds)
				->get()
				->getResultArray();
			foreach ($ownerRows as $ownerRow) {
				$photoOwnerNames[(int) $ownerRow['photo_id']] = trim((string) ($ownerRow['package_name'] ?? ''));
			}
			$specRows = $db
				->table('photo_specs')
				->select('photo_specs.photo_id, product_specs.name, product_specs.size')
				->join('product_specs', 'product_specs.id = photo_specs.spec_id', 'left')
				->whereIn('photo_specs.photo_id', $listedPhotoIds)
				->where('photo_specs.is_active', 1)
				->orderBy('product_specs.sort_order', 'ASC')
				->orderBy('product_specs.id', 'ASC')
				->get()
				->getResultArray();
			foreach ($specRows as $specRow) {
				$label = trim((string) ($specRow['name'] ?? ''));
				$size = trim((string) ($specRow['size'] ?? ''));
				if ($size !== '' && $label !== '' && mb_strpos($label, $size) === false) {
					$label .= ' ' . $size;
				}
				if ($label === '') {
					continue;
				}
				$photoSpecLabels[(int) $specRow['photo_id']][] = $label;
			}
		}
		foreach ($photos as &$listedPhoto) {
			$photoId = (int) ($listedPhoto['id'] ?? 0);
			$listedPhoto['package_name'] = $photoOwnerNames[$photoId] ?? '';
			$listedPhoto['spec_labels'] = $photoSpecLabels[$photoId] ?? [];
		}
		unset($listedPhoto);
		if ($noSpec === '1') {
			$noSpecCount = (int)$result['total'];
		} else {
			$noSpecCount = (int)$photoModel->getAdminPhotosPaginated([
				'school_id' => $schoolId,
				'class' => $class,
				'type' => $type,
				'status' => $status,
				'academic_year_id' => $academicYearId,
				'sort_by' => $sortBy,
				'sort_dir' => $sortDir,
				'search' => $search,
				'no_spec' => '1',
			], 1, 1)['total'];
		}

		// ============================================================
		// 其他資料
		// ============================================================
		$schools = $schoolModel->getOptions();
		$currentYear = $academicYearModel->getCurrent();
		$academicYears = $currentYear ? [$currentYear] : [];

		$classes = [];
		if ($schoolId) {
			$studentModel = new StudentModel();
			$classes = $studentModel->getClasses($schoolId);
		}

		$hasFilters = false;
		foreach ([$schoolId, $class, $type, $status, $academicYearId, $search, $noSpec, $specId] as $filterValue) {
			if ($filterValue !== null && $filterValue !== '') {
				$hasFilters = true;
				break;
			}
		}
		if (!$hasFilters && !empty($sortBy) && $sortBy !== 'sort_order') {
			$hasFilters = true;
		}

		$data = [
			'page_title' => '相片管理',
			'photos' => $photos,
			'schools' => $schools,
			'academic_years' => $academicYears,
			'current_year' => $currentYear,
			'classes' => $classes,
			'all_specs' => $allSpecs,
			'selected_school' => $schoolId,
			'selected_class' => $class,
			'selected_type' => $type,
			'selected_status' => $status,
			'selected_academic_year' => $academicYearId,
			'sort_by' => $sortBy,
			'sort_dir' => $sortDir,
			'search' => $search,
			'no_spec' => $noSpec,
			'no_spec_count' => $noSpecCount,
			'selected_spec' => $specId,
			'has_filters' => $hasFilters,
			'has_school_selected' => !empty($schoolId),
			'pagination' => [
				'total' => $result['total'],
				'totalPages' => $result['totalPages'],
				'currentPage' => $result['currentPage'],
				'perPage' => $result['perPage'],
			],
			'buildPageUrl' => function($page) {
				$params = $this->request->getGet();
				$params['page'] = $page;
				return current_url() . '?' . http_build_query($params);
			},
			'photo_types' => \Config\Database::connect()->tableExists('photo_types')
				? \Config\Database::connect()->table('photo_types')->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray()
				: [],
			'type_options' => [
				'' => '全部類型',
				'class' => '班相',
				'grade' => '級相',
				'teacher' => '老師相',
				'public' => '公共相片',
				'package' => '套餐相片',
				'personal' => '個人相片',
				'uncategorized' => '未分類',
			],
			'sort_options' => [
				''            => '預設排序',       // ✅ 新增
				'id_desc'     => '最新新增',       // ✅ 新增
				'id_asc'      => '最舊新增',       // ✅ 新增
				'created_at_desc' => '上傳時間（新→舊）',  // ✅ 新增
				'created_at_asc'  => '上傳時間（舊→新）',  // ✅ 新增
				'sort_order' => '排序值',
				'photo_no' => '相片編號',
				'title' => '標題',
				'class_name' => '班別',
			],
		];

		return view('admin/photos/index', $data);
	}

    // ============================================================
    // 上傳相片頁面
    // ============================================================
	public function upload()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		$schoolModel = new SchoolModel();
		$specModel = new ProductSpecModel();
		$academicYearModel = new AcademicYearModel();

		// ============================================================
		// ✅ 優先 URL，其次 Session（篩選保留）
		// ============================================================
		$schoolId = $this->getFilter('school_id', 'photos_upload');
		$academicYearId = $this->getFilter('academic_year_id', 'photos_upload');

		$selectedSchool = null;
		if ($schoolId) {
			$selectedSchool = $schoolModel->find($schoolId);
		}

		// ============================================================
		// ✅ 儲存篩選到 Session
		// ============================================================
		$this->saveFilters('photos_upload', [
			'school_id' => $schoolId,
			'academic_year_id' => $academicYearId,
		]);

		$schools = $schoolModel->getOptions();
		$academicYears = $academicYearModel->orderBy('start_date', 'DESC')->findAll();
		
		$specBuilder = $specModel->where('is_active', 1);
		if ($schoolId) {
			$specBuilder->groupStart()
							->where('school_id', $schoolId)
							->orWhere('school_id', null)
						->groupEnd();
		}
		$allSpecs = $specBuilder->orderBy('sort_order', 'ASC')->findAll();
		$defaultSpecs = array_column($allSpecs, 'id');

		$db = \Config\Database::connect();
		$photoTypes = $db->tableExists('photo_types')
			? $db->table('photo_types')->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray()
			: [];

		$data = [
			'page_title' => '上傳相片',
			'schools' => $schools,
			'selected_school_id' => $schoolId,
			'selected_school' => $selectedSchool,
			'selected_academic_year_id' => $academicYearId,  // ✅ 傳給 view
			'all_specs' => $allSpecs,
			'default_specs' => $defaultSpecs,
			'academic_years' => $academicYears,
			'current_year' => $academicYearModel->getCurrent(),
			'photo_types' => $photoTypes
		];

		return view('admin/photos/upload', $data);
	}
	
	public function clearFilters()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();
		$pageKey = $this->request->getPost('page_key') ?? 'photos';
		
		// 清除指定頁面的篩選
		$this->clearPageFilters($pageKey);

		return $this->jsonSuccess([], '已清除篩選');
	}
	
	public function uploadSubmit()
	{
		@ini_set('display_errors', '0');
		@ini_set('memory_limit', '1024M');

		$contentLength = (int)($this->request->getServer('CONTENT_LENGTH') ?? 0);
		$postMax = $this->iniToBytes((string)ini_get('post_max_size'));
		if ($postMax > 0 && $contentLength > $postMax) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '這批相片超過伺服器上傳上限，請減少每次張數后再上傳',
			]);
		}

		// ✅ 清除所有已經輸出的內容
		if (ob_get_level()) {
			ob_end_clean();
		}

		header('Content-Type: application/json; charset=utf-8');
		header('X-Content-Type-Options: nosniff');

		ob_start();

		try {
			if (!session()->get('is_admin')) {
				echo json_encode(['success' => false, 'message' => '請先登入管理後台']);
				return;
			}
			session_write_close();

			// ============================================================
			// 1. 基本欄位
			// ============================================================
			$schoolId       = $this->request->getPost('school_id');
			$academicYearId = $this->request->getPost('academic_year_id');
			$sortMode       = $this->request->getPost('sort_mode') ?? 'filename';
			$duplicateMode  = $this->request->getPost('duplicate_mode') ?? 'replace';
			$batchIndex     = (int)($this->request->getPost('batch_index') ?? 1);
			$batchTotal     = (int)($this->request->getPost('batch_total') ?? 1);
			$globalOffset   = (int)($this->request->getPost('global_offset') ?? 0);

			if (empty($schoolId)) {
				echo json_encode(['success' => false, 'message' => '請選擇學校']);
				return;
			}

			if (empty($academicYearId)) {
				$academicYearModel = new AcademicYearModel();
				$currentYear = $academicYearModel->getCurrent();
				$academicYearId = $currentYear ? $currentYear['id'] : null;
			}

			// ============================================================
			// 2. 檢查檔案
			// ============================================================
			if (empty($_FILES['photo_files']) || empty($_FILES['photo_files']['name'][0])) {
				echo json_encode(['success' => false, 'message' => '請選擇要上傳的相片']);
				return;
			}

			$files = $this->request->getFileMultiple('photo_files');
			if (!$files || empty($files)) {
				echo json_encode(['success' => false, 'message' => '無法獲取上傳檔案']);
				return;
			}
			if (!is_array($files)) {
				$files = [$files];
			}

			$validFiles = [];
			$fileErrors = [];
			foreach ($files as $file) {
				if (!$file) continue;

				if (!$file->isValid()) {
					$fileErrors[] = $file->getClientName() . ': ' . $this->getUploadErrorMessage($file->getError());
					continue;
				}

				$validFiles[] = $file;
			}

			if (empty($validFiles)) {
				echo json_encode([
					'success' => false,
					'message' => '沒有有效的上傳檔案',
					'errors'  => $fileErrors
				]);
				return;
			}

			// ============================================================
			// 3. 環境準備
			// ============================================================
			set_time_limit(600);
			ini_set('memory_limit', '1G');

			$photoModel = new PhotoModel();
			$db         = \Config\Database::connect();

			// ✅ 上傳時指定的相片分類（可留空）
			$uploadPhotoTypeId = (int) ($this->request->getPost('upload_photo_type_id') ?? 0);
			if ($uploadPhotoTypeId > 0) {
				$validType = $db->tableExists('photo_types')
					&& $db->table('photo_types')->where('id', $uploadPhotoTypeId)->where('is_active', 1)->countAllResults() > 0;
				if (!$validType) {
					$uploadPhotoTypeId = 0;
				}
			}

			log_message('debug', "上傳批次 {$batchIndex}/{$batchTotal}: schoolId={$schoolId}, duplicateMode={$duplicateMode}");

			$uploadPath = WRITEPATH . '../public/uploads/photos/';
			if (!is_dir($uploadPath)) {
				mkdir($uploadPath, 0755, true);
			}

			// ============================================================
			// 4.5 預先計算本批排序（每校獨立，由 1 起接續）
			// ============================================================
			$baseSort = $photoModel->getNextSortOrderForSchool($schoolId);
			$batchSortMap = []; // index => sort_order
			$studentIndex = $this->buildStudentNoIndex($schoolId, $academicYearId);

			$sortMeta = [];
			foreach ($validFiles as $i => $file) {
				$originalName = $file->getClientName();
				$detected = $photoModel->detectClassAndPhotoNo($originalName);
				$hint = $photoModel->extractSortHint($detected['photo_no'] ?? null, $originalName);
				$sortMeta[] = [
					'index' => $i,
					'hint'  => $hint,
					'name'  => $originalName,
				];
			}

			if ($sortMode === 'filename') {
				usort($sortMeta, static function ($a, $b) {
					if ($a['hint'] !== $b['hint']) {
						return $a['hint'] <=> $b['hint'];
					}
					return strnatcasecmp($a['name'], $b['name']);
				});
			}

			foreach ($sortMeta as $rank => $meta) {
				$batchSortMap[$meta['index']] = $baseSort + $rank;
			}

			// ============================================================
			// 5. 逐張處理
			// ============================================================
			$uploaded   = 0;
			$replaced   = 0;
			$skippedDup = 0;
			$personalLocked = 0;
			$classReady = 0;
			$classReadyClasses = [];
			$personalUnmatched = 0;
			$unrecognized = 0;
			$unrecognizedExamples = [];
			$replacedLog = [];
			$errors     = $fileErrors;

			foreach ($validFiles as $i => $file) {
				try {
					$originalName = $file->getClientName();

					// 生成唯一檔名
					$filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $originalName);

					// ============================================================
					// ✅ 5.1 重複檢測（用 original_filename 精確比對：同校、同學年、未刪除）
					// ============================================================
					$existing = $db->table('photos')
								   ->where('school_id', $schoolId)
								   ->where('academic_year_id', $academicYearId)
								   ->where('original_filename', $originalName)
								   ->where('is_deleted', 0)
								   ->get()
								   ->getRow();

					if ($existing) {
						if ($duplicateMode === 'skip') {
							$errors[] = $originalName . ': 已存在，已跳過';
							$skippedDup++;
							continue;
						}

						// ✅ 取代：原地更新檔案，保留同一筆記錄（photo_id 不變）
						//    - 保留 photo_no、班別、權限、規格與訂單關聯
						//    - 避免刪除有訂單的相片導致外鍵/訂單失效
						$filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $originalName);
						$newPath  = 'uploads/photos/' . $filename;

						if (!$file->move($uploadPath, $filename)) {
							$errors[] = $originalName . ': 移動檔案失敗';
							continue;
						}

						// 刪除舊檔案
						$oldFiles = [
							$uploadPath . $existing->filename,
							$uploadPath . 'thumb_' . $existing->filename,
							$uploadPath . 'preview_' . $existing->filename,
						];
						foreach ($oldFiles as $oldFile) {
							if (file_exists($oldFile)) @unlink($oldFile);
						}

						// 重新生成縮圖 / 預覽
						try {
							$this->makeUploadDerivatives($uploadPath . $filename, $uploadPath . 'thumb_' . $filename, $uploadPath . 'preview_' . $filename);
						} catch (\Throwable $e) {
							log_message('error', '縮圖生成失敗（取代）: ' . $e->getMessage());
						}

						$replaceData = [
							'filename'          => $filename,
							'original_filename' => $originalName,
							'path'              => $newPath,
						];
						if ($uploadPhotoTypeId > 0) {
							$replaceData['photo_type_id'] = $uploadPhotoTypeId;
						}
						$personal = $this->personalFieldsFromFilename($originalName, $studentIndex);
						if ($personal['matched'] && $personal['found']) {
							$replaceData = array_merge($replaceData, $personal['fields']);
							$personalLocked++;
						} elseif ($personal['matched']) {
							$replaceData = array_merge($replaceData, $personal['fields']);
							$errors[] = $originalName . ': 檔名有 NO，但找不到 ' . $personal['label'] . '，未鎖定';
						} else {
							$classOnly = $photoModel->detectClassOnlyAssignment($originalName);
							if ($classOnly) {
								$guess = $this->classOnlyFields($classOnly);
								unset($guess['is_classified'], $guess['photo_no']);
								$replaceData = array_merge($replaceData, $guess);
							}
						}

						$photoModel->update($existing->id, $replaceData);
						$this->noteUploadClassification($originalName, $personal, $photoModel, $classReady, $classReadyClasses, $personalUnmatched, $unrecognized, $unrecognizedExamples);

						log_message('debug', "取代舊檔（原地更新）: {$existing->filename} → {$filename}");
						$replaced++;
						$replacedLog[] = $originalName;
						continue;   // ✅ 不重新 insert
					}

					// ============================================================
					// 5.2 新增相片
					// ============================================================
					if (!$file->move($uploadPath, $filename)) {
						$errors[] = $originalName . ': 移動檔案失敗';
						continue;
					}

					$filePath = 'uploads/photos/' . $filename;

					// 生成縮圖
					try {
						$this->makeUploadDerivatives($uploadPath . $filename, $uploadPath . 'thumb_' . $filename, $uploadPath . 'preview_' . $filename);
					} catch (\Throwable $e) {
						log_message('error', '縮圖生成失敗: ' . $e->getMessage());
					}

					// 偵測班別和相片編號。檔名含 NO（如 1A_NO20_001）則鎖定給該學生。
					$detected   = $photoModel->detectClassAndPhotoNo($originalName);
					$className  = $detected['class'] ?? null;
					$photoNo    = pathinfo($originalName, PATHINFO_FILENAME);
					if ($photoNo === '') {
						$photoNo = $detected['photo_no'] ?? '';
					}
					$personal   = $this->personalFieldsFromFilename($originalName, $studentIndex);
					$isClassPhoto = (!empty($className) && !$personal['matched']) ? 1 : 0;

					// ✅ 每校獨立排序（由 1 起接續；檔名數字只影響同批相對順序）
					$sortOrder = (int)($batchSortMap[$i] ?? $baseSort);

					// 寫入資料庫
					$photoData = [
						'school_id'           => $schoolId,
						'academic_year_id'    => $academicYearId,
						'photo_no'            => $photoNo,
						'class_name'          => $className,
						'title'               => '',
						'description'         => '',
						'filename'            => $filename,
						'original_filename'   => $originalName,
						'path'                => $filePath,
						'is_class_photo'      => $isClassPhoto,
						'is_teacher_photo'    => 0,
						'is_public'           => 0,
						'is_personal_photo'   => 0,
						'personal_student_id' => null,
						'restricted_to'       => null,
						'sort_order'          => $sortOrder,
						'is_package_photo'    => 0,
						'package_sort'        => 0,
						'is_active'           => 1,
						'is_deleted'          => 0,
						'is_classified'       => 0,
					];

					if ($uploadPhotoTypeId > 0) {
						$photoData['photo_type_id'] = $uploadPhotoTypeId;
					}

					if ($personal['matched'] && $personal['found']) {
						$photoData = array_merge($photoData, $personal['fields']);
						$personalLocked++;
					} elseif ($personal['matched']) {
						$photoData = array_merge($photoData, $personal['fields']);
						$errors[] = $originalName . ': 檔名有 NO，但找不到 ' . $personal['label'] . '，未鎖定';
					} else {
						$classOnly = $photoModel->detectClassOnlyAssignment($originalName);
						if ($classOnly) {
							$photoData = array_merge($photoData, $this->classOnlyFields($classOnly));
						}
					}

					$photoId = $photoModel->insert($photoData);

					if ($photoId) {
						// ✅ 上傳後不自動綁定規格；需於編輯／批次「指定規格」後才有規格
						$uploaded++;
						$this->noteUploadClassification($originalName, $personal, $photoModel, $classReady, $classReadyClasses, $personalUnmatched, $unrecognized, $unrecognizedExamples);
					} else {
						$errors[] = $originalName . ': 資料庫寫入失敗';
						@unlink($uploadPath . $filename);
						@unlink($uploadPath . 'thumb_' . $filename);
						@unlink($uploadPath . 'preview_' . $filename);
					}

				} catch (\Exception $e) {
					log_message('error', 'Photo upload error: ' . $e->getMessage());
					$errors[] = $file->getClientName() . ': ' . $e->getMessage();
				}
			}

			// ============================================================
			// 6. 回傳本批結果
			// ============================================================
			ob_end_clean();
			echo json_encode([
				'success'      => true,
				'message'      => "批次 {$batchIndex}/{$batchTotal}：成功上傳 {$uploaded} 張" . ($replaced > 0 ? "，取代舊檔 {$replaced} 張" : '') . ($personalLocked > 0 ? "，本人鎖定 {$personalLocked} 張" : ''),
				'uploaded'     => $uploaded,
				'replaced'     => $replaced,
				'personal_locked' => $personalLocked,
				'class_ready' => $classReady,
				'class_ready_classes' => array_keys($classReadyClasses),
				'personal_unmatched' => $personalUnmatched,
				'unrecognized' => $unrecognized,
				'unrecognized_examples' => $unrecognizedExamples,
				'skipped_dup'  => $skippedDup,
				'replaced_log' => $replacedLog,
				'errors'       => array_slice($errors, 0, 10),
				'total_errors' => count($errors),
				'batch_index'  => $batchIndex,
				'batch_total'  => $batchTotal,
			], JSON_UNESCAPED_UNICODE);

		} catch (\Throwable $e) {
			if (ob_get_level()) ob_end_clean();
			log_message('error', 'Upload submit error: ' . $e->getMessage());
			echo json_encode([
				'success' => false,
				'message' => '上傳處理錯誤: ' . $e->getMessage()
			], JSON_UNESCAPED_UNICODE);
		}
	}


	/**
	 * ✅ 取得上傳錯誤訊息
	 */
	private function getUploadErrorMessage($errorCode)
	{
		$messages = [
			UPLOAD_ERR_INI_SIZE   => '檔案超過伺服器限制 (upload_max_filesize)',
			UPLOAD_ERR_FORM_SIZE  => '檔案超過表單限制 (MAX_FILE_SIZE)',
			UPLOAD_ERR_PARTIAL    => '檔案只有部分上傳成功',
			UPLOAD_ERR_NO_FILE    => '沒有檔案被上傳',
			UPLOAD_ERR_NO_TMP_DIR => '找不到暫存目錄',
			UPLOAD_ERR_CANT_WRITE => '無法寫入暫存目錄',
			UPLOAD_ERR_EXTENSION  => 'PHP 擴充功能阻止了上傳',
		];
		
		return $messages[$errorCode] ?? '未知錯誤 (錯誤碼: ' . $errorCode . ')';
	}

	/**
	 * 同學年在籍學生，以「班別|學號」做索引。學號忽略前導零。
	 */
	private function studentMatchKey($class, $studentNo): ?string
	{
		$classKey = strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string)$class));
		if ($classKey === '') {
			return null;
		}
		$digits = preg_replace('/\D/', '', (string)$studentNo);
		$noKey = ltrim($digits, '0');
		if ($noKey === '') {
			$noKey = '0';
		}

		return $classKey . '|' . $noKey;
	}

	private function buildStudentNoIndex($schoolId, $academicYearId): array
	{
		$studentModel = new StudentModel();
		$rows = $studentModel->where('school_id', (int)$schoolId)->where('is_active', 1)->findAll();

		$index = ['year' => [], 'all' => []];
		foreach ($rows as $row) {
			$key = $this->studentMatchKey($row['class_name'] ?? '', $row['student_no'] ?? '');
			if ($key === null) {
				continue;
			}
			$index['all'][$key][] = $row;
			if (empty($academicYearId) || (string)$row['academic_year_id'] === (string)$academicYearId) {
				$index['year'][$key] = $row;
			}
		}

		return $index;
	}

	private function findStudentForPersonal(array $studentIndex, string $class, string $studentNo): ?array
	{
		$key = $this->studentMatchKey($class, $studentNo);
		if ($key === null) {
			return null;
		}
		if (isset($studentIndex['year'][$key])) {
			return $studentIndex['year'][$key];
		}
		$all = $studentIndex['all'][$key] ?? [];
		if (count($all) === 1) {
			return $all[0];
		}

		return null;
	}

	/**
	 * 檔名含 NO 時組成本人鎖定欄位。找不到學生則 found=false。
	 */
	private function personalFieldsFromFilename(string $originalName, array $studentIndex): array
	{
		$detected = (new PhotoModel())->detectPersonalAssignment($originalName);
		if (!$detected) {
			return ['matched' => false, 'found' => false, 'label' => '', 'fields' => []];
		}

		$label = $detected['class'] . ' ' . $detected['student_no'] . '號';
		$student = $this->findStudentForPersonal($studentIndex, $detected['class'], $detected['student_no']);
		if (!$student) {
			return [
				'matched' => true,
				'found'   => false,
				'label'   => $label,
				'fields'  => [
					'class_name'          => $detected['class'],
					'is_class_photo'      => 0,
					'is_public'           => 0,
					'is_teacher_photo'    => 0,
					'is_group_photo'      => 0,
					'is_personal_photo'   => 0,
					'personal_student_id' => null,
					'restricted_to'       => null,
					'is_classified'       => 0,
				],
			];
		}

		return [
			'matched' => true,
			'found'   => true,
			'label'   => $detected['class'] . ' ' . ($student['student_no'] ?? $detected['student_no']) . ' ' . ($student['name'] ?? ''),
			'fields'  => [
				'class_name'          => $student['class_name'] ?: $detected['class'],
				'is_class_photo'      => 0,
				'is_public'           => 0,
				'is_teacher_photo'    => 0,
				'is_group_photo'      => 0,
				'is_personal_photo'   => 1,
				'personal_student_id' => (int)$student['id'],
				'restricted_to'       => null,
				'is_classified'       => 1,
			],
		];
	}

	private function classOnlyFields(array $detected): array
	{
		return [
			'class_name'          => $detected['class'],
			'is_class_photo'      => 1,
			'is_public'           => 0,
			'is_teacher_photo'    => 0,
			'is_group_photo'      => 0,
			'is_personal_photo'   => 0,
			'personal_student_id' => null,
			'restricted_to'       => null,
			'is_classified'       => 0,
		];
	}

	/**
	 * 上傳結果分類：看出班別的先不當已分類，等分班向導確認。
	 */
	private function noteUploadClassification(
		string $originalName,
		array $personal,
		PhotoModel $photoModel,
		int &$classReady,
		array &$classReadyClasses,
		int &$personalUnmatched,
		int &$unrecognized,
		array &$unrecognizedExamples
	): void {
		if (!empty($personal['matched']) && !empty($personal['found'])) {
			return;
		}
		if (!empty($personal['matched'])) {
			$personalUnmatched++;
			return;
		}

		$detected = $photoModel->detectClassAndPhotoNo($originalName);
		$class = $detected['class'] ?? null;
		if ($class) {
			$classReady++;
			$classReadyClasses[$class] = true;
			return;
		}

		$unrecognized++;
		if (count($unrecognizedExamples) < 8) {
			$unrecognizedExamples[] = $originalName;
		}
	}

    // ============================================================
    // 編輯相片
    // ============================================================
    public function edit($id)
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();
		
		$photoModel = new PhotoModel();
		$schoolModel = new SchoolModel();
		$specModel = new ProductSpecModel();
		$academicYearModel = new AcademicYearModel();
		$studentModel = new StudentModel();

		$photo = $photoModel->find($id);
		if (!$photo) {
			return redirect()->to('/admin/photos')->with('error', '相片不存在');
		}

		// ✅ 取得這張相片所屬的學校 ID
		$schoolId = $photo['school_id'];
		$packageModel = new PackageModel();
		$packages = $packageModel->where('is_active', 1)
								 ->groupStart()
									 ->where('school_id', null)
									 ->orWhere('school_id', $schoolId)
								 ->groupEnd()
								 ->orderBy('sort_order', 'ASC')
								 ->orderBy('id', 'ASC')
								 ->findAll();
		$currentPackageId = $packageModel->getPhotoPackageId((int) $id);
		$usePhotoCategory = false;
		foreach ($packages as $package) {
			if (package_rules_for_package((int) ($package['id'] ?? 0)) !== []) {
				$usePhotoCategory = true;
				break;
			}
		}

		// ============================================================
		// ✅ 可用規格：只顯示「該校專屬」或「全域」
		// ============================================================
		$allSpecs = $specModel->where('is_active', 1)
							  ->groupStart()
								  ->where('school_id', $schoolId)
								  ->orWhere('school_id', null)
							  ->groupEnd()
							  ->orderBy('sort_order', 'ASC')
							  ->findAll();

		// ============================================================
		// ✅ 已關聯規格（photo_specs）
		// ============================================================
		$db = \Config\Database::connect();
		$photoSpecs = $db->table('photo_specs')
						 ->where('photo_id', $id)
						 ->where('is_active', 1)
						 ->get()
						 ->getResultArray();

		$selectedSpecs = array_column($photoSpecs, 'spec_id');
		$photoTypes = $db->tableExists('photo_types')
			? $db->table('photo_types')->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray()
			: [];

		// ============================================================
		// 其他資料
		// ============================================================
		$schools = $schoolModel->getOptions();
		$academicYears = $academicYearModel->orderBy('start_date', 'DESC')->findAll();

		$classes = $studentModel->getClasses($photo['school_id'] ?? 0);
		$classOptions = [];
		foreach ($classes as $cls) {
			$classOptions[] = $cls['class_name'];
		}

		// 個人相片
		$personalStudent = null;
		if (!empty($photo['personal_student_id'])) {
			$personalStudent = $studentModel->find($photo['personal_student_id']);
		}

		$data = [
			'page_title' => '編輯相片',
			'photo' => $photo,
			'personal_student' => $personalStudent,
			'schools' => $schools,
			'academic_years' => $academicYears,
			'all_specs' => $allSpecs,           // ✅ 已過濾學校
			'photo_specs' => $selectedSpecs,
			'class_options' => $classOptions,
			'packages' => $packages,
            'current_package_id' => $currentPackageId,
			'use_photo_category' => $usePhotoCategory,
			'photo_types' => $photoTypes,
		];

		return view('admin/photos/edit', $data);
	}

        // ============================================================
    // 更新相片（完整修正版 - 支援多班別）
    // ============================================================
    public function update($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }
        session_write_close();

        // ============================================================
        // 1. 基本驗證
        // ============================================================
        $rules = [
            'school_id' => 'required|integer',
            'photo_no'  => 'required|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', '請正確填寫所有欄位')->withInput();
        }

        $photoModel = new PhotoModel();
        $photo = $photoModel->find($id);

        if (!$photo) {
            return redirect()->to('/admin/photos')->with('error', '相片不存在');
        }

        // ============================================================
        // 2. 取得可見範圍（未選則保持未分類，不預設班相）
        // ============================================================
        $visibility = trim((string)($this->request->getPost('visibility') ?? ''));
        $schoolId   = (int)$this->request->getPost('school_id');

        // ============================================================
        // 3. 額外驗證
        // ============================================================
        if ($visibility === 'class') {
            $classNamesInput = trim($this->request->getPost('class_names_input') ?? '');
            $classNameFallback = trim($this->request->getPost('class_name') ?? '');

            if ($classNamesInput === '' && $classNameFallback === '') {
                return redirect()->back()
                                 ->with('error', '班級相片必須指定至少一個班別')
                                 ->withInput();
            }
        }

        if ($visibility === 'grade') {
            $raw = trim((string)($this->request->getPost('grade_level') ?? ''));
            $picked = array_values(array_filter(array_map('trim', explode(',', $raw))));
            $split = (new PhotoModel())->partitionGradeSelection($picked);
            if (empty($split['grades'])) {
                return redirect()->back()
                                 ->with('error', '級相請至少選擇一個年級（可多選，例如 1、2）')
                                 ->withInput();
            }
        }

        // ============================================================
        // 4. 準備更新資料（先全部重設為 0 / null）
        // ============================================================
        $photoTypeId = (int) ($this->request->getPost('photo_type_id') ?? 0);
        if ($photoTypeId > 0) {
            $typeDb = \Config\Database::connect();
            $validType = $typeDb->tableExists('photo_types')
                && $typeDb->table('photo_types')->where('id', $photoTypeId)->countAllResults() > 0;
            if (!$validType) {
                $photoTypeId = 0;
            }
        }

        $data = [
            'school_id'           => $schoolId,
            'academic_year_id'    => $this->request->getPost('academic_year_id'),
            'photo_no'            => $this->request->getPost('photo_no'),
            'class_name'          => null,   // 由下面的 switch 決定
            'title'               => $this->request->getPost('title'),
            'description'         => $this->request->getPost('description'),
            'sort_order'          => (int)$this->request->getPost('sort_order'),
            'photo_type_id'       => $photoTypeId > 0 ? $photoTypeId : null,

            // ✅ 權限相關全部重設
            'is_public'           => 0,
            'is_teacher_photo'    => 0,
            'is_class_photo'      => 0,
            'is_group_photo'      => 0,
            'is_personal_photo'   => 0,
            'personal_student_id' => null,
            'restricted_to'       => null,

            // ✅ 有選擇可見範圍才標記已分類
            'is_classified'       => $visibility !== '' ? 1 : 0,
        ];

        // ============================================================
        // 5. 根據可見範圍設定對應欄位
        // ============================================================
        switch ($visibility) {

            // --------------------------------------------------------
            // 所有人
            // --------------------------------------------------------
            case 'public':
                $data['is_public'] = 1;
                break;

            // --------------------------------------------------------
            // 只有老師
            // --------------------------------------------------------
            case 'teacher':
                $data['is_teacher_photo'] = 1;
                break;

            // --------------------------------------------------------
            // 班級相片（支援單班別 / 多班別）
            // --------------------------------------------------------
            case 'class':
                $data['is_class_photo'] = 1;

                $classNamesInput = $this->request->getPost('class_names_input');
                if (empty(trim($classNamesInput ?? ''))) {
                    $classNamesInput = $this->request->getPost('class_name');
                }

                if (!empty($classNamesInput)) {
                    $classNames = array_values(array_unique(array_filter(array_map('trim', explode(',', $classNamesInput)))));
                    if (count($classNames) === 1) {
                        $data['class_name']    = $classNames[0];
                        $data['restricted_to'] = null;
                    } else {
                        $data['class_name']    = $classNames[0];
                        $data['restricted_to'] = implode(',', $classNames);
                    }
                }
                break;

            case 'grade':
                $raw = trim((string)($this->request->getPost('grade_level') ?? ''));
                $picked = array_values(array_filter(array_map('trim', explode(',', $raw))));
                $split = (new PhotoModel())->partitionGradeSelection($picked);
                (new PhotoModel())->fillGradeAssignment($data, $split['grades'], $split['include_teacher']);
                break;
            // --------------------------------------------------------
            // 只有本人（個人相片）
            // --------------------------------------------------------
            case 'personal':
                $personalId = (int)$this->request->getPost('personal_student_id');
                if ($personalId <= 0) {
                    return redirect()->back()->withInput()->with('error', '本人鎖定失敗：請先查出學生再儲存');
                }
                $data['is_personal_photo']   = 1;
                $data['personal_student_id'] = $personalId;
                break;

            // --------------------------------------------------------
            // 未設定／未分類：保持全部 flag = 0
            // --------------------------------------------------------
            default:
                break;
        }

        // ============================================================
        // 6. Debug Log
        // ============================================================
        log_message('debug', '=== Photos::update ===');
        log_message('debug', 'Photo ID: ' . $id);
        log_message('debug', 'Visibility: ' . $visibility);
        log_message('debug', 'Data: ' . json_encode($data, JSON_UNESCAPED_UNICODE));

        // ============================================================
        // 7. 更新相片資料
        // ============================================================
        $photoModel->update($id, $data);

        // ============================================================
        // 8. 更新規格關聯（含學校驗證）
        // ============================================================
        $selectedSpecs = $this->request->getPost('specs') ?? [];
        $db = \Config\Database::connect();

        // ✅ 查出該校可用的規格 ID
        $allowedSpecs = $db->table('product_specs')
                           ->select('id')
                           ->where('is_active', 1)
                           ->groupStart()
                               ->where('school_id', $schoolId)
                               ->orWhere('school_id', null)
                           ->groupEnd()
                           ->get()
                           ->getResultArray();
        $allowedSpecIds = array_column($allowedSpecs, 'id');

        // ✅ 過濾掉不屬於該校的規格
        $selectedSpecs = array_intersect($selectedSpecs, $allowedSpecIds);

        log_message('debug', 'Allowed spec IDs: ' . json_encode($allowedSpecIds));
        log_message('debug', 'Selected (after filter): ' . json_encode($selectedSpecs));

        // 刪除舊關聯
        $db->table('photo_specs')->where('photo_id', $id)->delete();

        // 插入新關聯
        foreach ($selectedSpecs as $specId) {
            $db->table('photo_specs')->insert([
                'photo_id'  => $id,
                'spec_id'   => $specId,
                'is_active' => 1
            ]);
        }

        // ============================================================
        // 9. 清除快取
        // ============================================================
        $cache = \Config\Services::cache();
        $cache->clean();

        return redirect()->to('/admin/photos')->with('success', '相片已更新');
    }


    // ============================================================
    // 刪除相片
    // ============================================================
    public function delete($id)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();
		$photoModel = new PhotoModel();
		$photo = $photoModel->find($id);

		if (!$photo) {
			return $this->jsonError('相片不存在');
		}

		// ✅ 檢查是否有訂單
		if ($photoModel->isOrdered($id)) {
			return $this->jsonError('此相片已有訂購記錄，無法刪除');
		}

		// ✅ 刪除實體檔案
		$uploadPath = WRITEPATH . '../public/uploads/photos/';
		$files = [
			$uploadPath . $photo['filename'],
			$uploadPath . 'thumb_' . $photo['filename'],
			$uploadPath . 'preview_' . $photo['filename']
		];

		foreach ($files as $file) {
			if (file_exists($file)) {
				@unlink($file);
			}
		}

		// ✅ 刪除 photo_specs 關聯
		$db = \Config\Database::connect();
		$db->table('photo_specs')->where('photo_id', $id)->delete();

		// ✅ 刪除相片記錄
		$photoModel->delete($id);

		// ✅ 清除快取
		$cache = \Config\Services::cache();
		$cache->clean();

		return $this->jsonSuccess([], '相片已刪除');
	}

    // ============================================================
    // ✅ 批量更新相片類型
    // ============================================================
    public function bulkUpdate()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $input = $this->request->getJSON(true);
        if (empty($input)) {
            $input = $this->request->getPost();
        }
        if (empty($input)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (!empty($decoded)) {
                    $input = $decoded;
                }
            }
        }

        log_message('debug', 'bulkUpdate input: ' . json_encode($input));

        $photoIds = $input['photo_ids'] ?? [];

        if (is_string($photoIds)) {
            $photoIds = array_map('trim', explode(',', $photoIds));
        }

        $photoIds = is_array($photoIds) ? $photoIds : [];
        $photoIds = array_filter($photoIds);
        $photoIds = array_values($photoIds);

        log_message('debug', 'bulkUpdate photo_ids: ' . json_encode($photoIds));

        if (empty($photoIds)) {
            return $this->jsonError('請選擇相片');
        }

        // ✅ 獲取要更新的字段（含 is_personal_photo）
        $data = [];
        $fields = ['is_class_photo', 'is_teacher_photo', 'is_group_photo', 'is_public', 'is_personal_photo', 'is_active', 'is_package_photo'];

        foreach ($fields as $field) {
            if (array_key_exists($field, $input)) {
                $value = $input[$field];
                if ($value !== null && $value !== '') {
                    $data[$field] = (int)$value;
                }
            }
        }

        if (empty($data)) {
            return $this->jsonError('請選擇要更新的欄位');
        }

        $photoModel = new PhotoModel();
        $result = $photoModel->bulkUpdate($photoIds, $data);

        if ($result) {
            return $this->jsonSuccess(['count' => count($photoIds)], '已更新 ' . count($photoIds) . ' 張相片');
        }

        return $this->jsonError('更新失敗');
    }

    // ============================================================
    // ✅ 批量更新規格
    // ============================================================
    public function bulkUpdateSpecs()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		// ============================================================
		// 1. 取得輸入
		// ============================================================
		$input = $this->request->getJSON(true);
		if (empty($input)) {
			$input = $this->request->getPost();
		}
		if (empty($input)) {
			$rawBody = $this->request->getBody();
			if (!empty($rawBody)) {
				$decoded = json_decode($rawBody, true);
				if (!empty($decoded)) {
					$input = $decoded;
				}
			}
		}

		log_message('debug', 'bulkUpdateSpecs input: ' . json_encode($input));

		$photoIds = $input['photo_ids'] ?? [];
		$specIds  = $input['spec_ids'] ?? [];
		$action   = $input['action'] ?? 'replace';

		// ============================================================
		// 2. 整理 photo_ids 和 spec_ids
		// ============================================================
		if (is_string($photoIds)) {
			$photoIds = array_map('trim', explode(',', $photoIds));
		}
		if (is_string($specIds)) {
			$specIds = array_map('trim', explode(',', $specIds));
		}

		$photoIds = is_array($photoIds) ? array_values(array_filter($photoIds)) : [];
		$specIds  = is_array($specIds) ? array_values(array_filter($specIds)) : [];

		if (empty($photoIds)) {
			return $this->jsonError('請選擇相片');
		}
		if (empty($specIds)) {
			return $this->jsonError('請選擇規格');
		}

		log_message('debug', 'photo_ids: ' . json_encode($photoIds));
		log_message('debug', 'spec_ids: ' . json_encode($specIds));
		log_message('debug', 'action: ' . $action);

		// ============================================================
		// 3. ✅ 查出每張相片所屬的學校
		// ============================================================
		$db = \Config\Database::connect();

		$photos = $db->table('photos')
					 ->select('id, school_id')
					 ->whereIn('id', $photoIds)
					 ->get()
					 ->getResultArray();

		if (empty($photos)) {
			return $this->jsonError('找不到相片');
		}

		$photoSchools = [];
		foreach ($photos as $p) {
			$photoSchools[$p['id']] = $p['school_id'];
		}

		// ============================================================
		// 4. 逐張相片處理（驗證規格合法性）
		// ============================================================
		$count = 0;
		$skipped = 0;
		$skippedDetails = [];

		foreach ($photoIds as $photoId) {
			$schoolId = $photoSchools[$photoId] ?? null;

			if ($schoolId === null) {
				$skipped++;
				$skippedDetails[] = "Photo {$photoId}: 找不到學校";
				continue;
			}

			// ✅ 查出該校可用的規格
			$allowedSpecs = $db->table('product_specs')
							   ->select('id')
							   ->whereIn('id', $specIds)
							   ->where('is_active', 1)
							   ->groupStart()
								   ->where('school_id', $schoolId)
								   ->orWhere('school_id', null)
							   ->groupEnd()
							   ->get()
							   ->getResultArray();
			$allowedSpecIds = array_column($allowedSpecs, 'id');

			if (empty($allowedSpecIds)) {
				$skipped++;
				$skippedDetails[] = "Photo {$photoId}: 沒有可用的規格";
				continue;
			}

			// 檢查是否有規格被過濾掉
			$filteredOut = array_diff($specIds, $allowedSpecIds);
			if (!empty($filteredOut)) {
				log_message('warning', "Photo {$photoId}: 已過濾不屬於該校的規格 " . json_encode($filteredOut));
			}

			// 執行操作
			switch ($action) {
				case 'add':
					foreach ($allowedSpecIds as $specId) {
						$exists = $db->table('photo_specs')
									 ->where('photo_id', $photoId)
									 ->where('spec_id', $specId)
									 ->countAllResults() > 0;
						if (!$exists) {
							$db->table('photo_specs')->insert([
								'photo_id'  => $photoId,
								'spec_id'   => $specId,
								'is_active' => 1
							]);
							$count++;
						}
					}
					break;

				case 'remove':
					// ✅ remove 模式：直接刪除，不做學校過濾
					foreach ($specIds as $specId) {
						$db->table('photo_specs')
						   ->where('photo_id', $photoId)
						   ->where('spec_id', $specId)
						   ->delete();
						$count++;
					}
					break;

				case 'replace':
				default:
					// 先刪除所有關聯
					$db->table('photo_specs')->where('photo_id', $photoId)->delete();

					// 再插入允許的規格
					foreach ($allowedSpecIds as $specId) {
						$db->table('photo_specs')->insert([
							'photo_id'  => $photoId,
							'spec_id'   => $specId,
							'is_active' => 1
						]);
						$count++;
					}
					break;
			}
		}

		// ============================================================
		// 5. 清除快取
		// ============================================================
		$cache = \Config\Services::cache();
		$cache->clean();

		// ============================================================
		// 6. 組合回應
		// ============================================================
		$actionLabels = [
			'add'     => '新增',
			'remove'  => '移除',
			'replace' => '更新',
		];
		$actionLabel = $actionLabels[$action] ?? '更新';

		// ✅ 用「已處理的相片數」作為 count（不是規格關聯數）
		$updatedPhotoCount = count($photoIds) - $skipped;

		$message = "已{$actionLabel} {$updatedPhotoCount} 張相片的規格";
		if ($skipped > 0) {
			$message .= "，{$skipped} 張因故跳過";
		}

		return $this->jsonSuccess([
			'count'          => $updatedPhotoCount,   // ✅ 相片數
			'skipped'        => $skipped,
			'skipped_details'=> $skippedDetails,
			'photo_count'    => count($photoIds),
		], $message);
	}

    // ============================================================
    // ✅ 批量更新排序
    // ============================================================
    public function bulkSort()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $input = $this->request->getJSON(true);
        if (empty($input)) {
            $input = $this->request->getPost();
        }
        if (empty($input)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (!empty($decoded)) {
                    $input = $decoded;
                }
            }
        }

        $sortData = $input['sort_data'] ?? [];
        if (empty($sortData)) {
            return $this->jsonError('請提供排序資料');
        }

        $photoModel = new PhotoModel();
        $count = 0;

        foreach ($sortData as $item) {
            if (isset($item['id']) && isset($item['sort_order'])) {
                $photoModel->update($item['id'], ['sort_order' => (int)$item['sort_order']]);
                $count++;
            }
        }

        return $this->jsonSuccess([
            'count' => $count
        ], "已更新 {$count} 張相片的排序");
    }

    // ============================================================
    // ✅ 批量刪除相片
    // ============================================================
    public function bulkDelete()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $input = $this->request->getJSON(true);
        if (empty($input)) {
            $input = $this->request->getPost();
        }
        if (empty($input)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (!empty($decoded)) {
                    $input = $decoded;
                }
            }
        }

        $photoIds = $input['photo_ids'] ?? [];
        if (is_string($photoIds)) {
            $photoIds = array_map('trim', explode(',', $photoIds));
        }
        $photoIds = is_array($photoIds) ? $photoIds : [];
        $photoIds = array_filter($photoIds);
        $photoIds = array_values($photoIds);

        if (empty($photoIds)) {
            return $this->jsonError('請選擇相片');
        }

        $photoModel = new PhotoModel();
        $db = \Config\Database::connect();
        $deleted = 0;
        $skipped = 0;
        $errors = [];

        foreach ($photoIds as $id) {
            if ($photoModel->isOrdered($id)) {
                $skipped++;
                $photo = $photoModel->find($id);
                $errors[] = ($photo['photo_no'] ?? $id) . ' 已有訂單，無法刪除';
                continue;
            }

            $photo = $photoModel->find($id);
            if ($photo) {
                $uploadPath = WRITEPATH . '../public/uploads/photos/';
                $files = [
                    $uploadPath . $photo['filename'],
                    $uploadPath . 'thumb_' . $photo['filename'],
                    $uploadPath . 'preview_' . $photo['filename']
                ];
                foreach ($files as $file) {
                    if (file_exists($file)) {
                        unlink($file);
                    }
                }

                $db->table('photo_specs')->where('photo_id', $id)->delete();
                $photoModel->delete($id);
                $deleted++;
            }
        }

        $message = "已刪除 {$deleted} 張相片";
        if ($skipped > 0) {
            $message .= "，{$skipped} 張因有訂單而跳過";
        }
        if (!empty($errors)) {
            $message .= "\n錯誤: " . implode('; ', array_slice($errors, 0, 3));
            if (count($errors) > 3) {
                $message .= "... 等 " . count($errors) . " 個錯誤";
            }
        }

        return $this->jsonSuccess([
            'deleted' => $deleted,
            'skipped' => $skipped,
            'errors' => $errors
        ], $message);
    }

    // ============================================================
    // ✅ 批量匯出相片 (ZIP)
    // ============================================================
    public function bulkExport()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $input = $this->request->getJSON(true);
        if (empty($input)) {
            $input = $this->request->getPost();
        }
        if (empty($input)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (!empty($decoded)) {
                    $input = $decoded;
                }
            }
        }

        $photoIds = $input['photo_ids'] ?? [];
        if (is_string($photoIds)) {
            $photoIds = array_map('trim', explode(',', $photoIds));
        }
        $photoIds = is_array($photoIds) ? $photoIds : [];
        $photoIds = array_filter($photoIds);
        $photoIds = array_values($photoIds);

        if (empty($photoIds)) {
            return $this->jsonError('請選擇相片');
        }

        $photoModel = new PhotoModel();
        $photos = $photoModel->whereIn('id', $photoIds)->findAll();

        if (empty($photos)) {
            return $this->jsonError('找不到相片');
        }

        $tempPath = WRITEPATH . 'temp/';
        if (!is_dir($tempPath)) {
            mkdir($tempPath, 0755, true);
        }

        $zipName = 'photos_export_' . date('Ymd_His') . '.zip';
        $zipPath = $tempPath . $zipName;

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return $this->jsonError('無法創建 ZIP 檔案');
        }

        $uploadPath = WRITEPATH . '../public/uploads/photos/';
        $count = 0;

        foreach ($photos as $photo) {
            $filePath = $uploadPath . $photo['filename'];
            if (file_exists($filePath)) {
                $fileName = $photo['photo_no'] . '.' . pathinfo($photo['filename'], PATHINFO_EXTENSION);
                $zip->addFile($filePath, $fileName);
                $count++;
            }
        }

        $zip->close();

        return $this->jsonSuccess([
            'zip_url' => base_url('writable/temp/' . $zipName),
            'zip_name' => $zipName,
            'count' => $count
        ], "已匯出 {$count} 張相片");
    }

    // ============================================================
    // 重新生成縮圖和預覽圖
    // ============================================================
    public function regenerateThumbnail($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $photoModel = new PhotoModel();
        $photo = $photoModel->find($id);

        if (!$photo) {
            return $this->jsonError('相片不存在');
        }

        $uploadPath = WRITEPATH . '../public/uploads/photos/';
        $sourcePath = $uploadPath . $photo['filename'];

        if (!file_exists($sourcePath)) {
            return $this->jsonError('原始檔案不存在');
        }

        try {
            // ✅ 重新生成縮圖
            $this->createThumbnail($sourcePath, $uploadPath . 'thumb_' . $photo['filename']);
            
            // ✅ 重新生成預覽圖（1200×1600）
            $this->createResizedPreview($sourcePath, $uploadPath . 'preview_' . $photo['filename'], 1200, 1600);
            
            return $this->jsonSuccess([], '縮圖和預覽圖已重新生成');
        } catch (\Exception $e) {
            return $this->jsonError('生成失敗: ' . $e->getMessage());
        }
    }

    // ============================================================
    // 重新生成所有縮圖和預覽圖
    // ============================================================
    public function regenerateAllThumbs()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }
		session_write_close();
        $photoModel = new PhotoModel();
        $photos = $photoModel->findAll();

        if (empty($photos)) {
            return redirect()->to('/admin/photos')->with('error', '沒有相片需要重新生成');
        }

        $count = 0;
        $errors = [];
        $uploadPath = WRITEPATH . '../public/uploads/photos/';

        foreach ($photos as $photo) {
            $sourcePath = $uploadPath . $photo['filename'];
            if (!file_exists($sourcePath)) {
                $errors[] = $photo['photo_no'] . ': 原始檔案不存在';
                continue;
            }
            try {
                // ✅ 重新生成縮圖
                $this->createThumbnail($sourcePath, $uploadPath . 'thumb_' . $photo['filename']);
                
                // ✅ 重新生成預覽圖（1200×1600）
                $this->createResizedPreview($sourcePath, $uploadPath . 'preview_' . $photo['filename'], 500, 600);
                
                $count++;
            } catch (\Exception $e) {
                $errors[] = $photo['photo_no'] . ': ' . $e->getMessage();
            }
        }

        $message = "已重新生成 {$count} 張相片的縮圖和預覽圖";
        if (!empty($errors)) {
            $message .= "\n錯誤: " . implode('; ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= ' ...等 ' . count($errors) . ' 張';
            }
        }

        return redirect()->to('/admin/photos')->with('success', $message);
    }

    // ============================================================
    // 快速切換套餐指派（精確指定請使用相片編輯頁）
    // ============================================================
    public function togglePackage($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
        session_write_close();

        $packageModel = new PackageModel();
        $photoModel = new PhotoModel();
        $photo = $photoModel->find($id);
        if (!$photo) {
            return $this->jsonError('相片不存在');
        }

        $currentPackageId = $packageModel->getPhotoPackageId((int) $id);
        if ($currentPackageId) {
            $packageModel->assignPhotoToPackage((int) $id, null);
            return $this->jsonSuccess([
                'is_package_photo' => 0,
                'package_id'       => 0,
            ], '已移除套餐指派');
        }

        $schoolId = (int) ($photo['school_id'] ?? 0);
        $packages = $packageModel->where('is_active', 1)
                                 ->groupStart()
                                     ->where('school_id', null)
                                     ->orWhere('school_id', $schoolId)
                                 ->groupEnd()
                                 ->orderBy('sort_order', 'ASC')
                                 ->orderBy('id', 'ASC')
                                 ->findAll();
        if (empty($packages)) {
            return $this->jsonError('尚無可用套餐，請先建立套餐');
        }

        $package = $packages[0];
        $packageModel->assignPhotoToPackage((int) $id, (int) $package['id']);

        return $this->jsonSuccess([
            'is_package_photo' => 1,
            'package_id'       => (int) $package['id'],
        ], '已指派至套餐：' . ($package['name'] ?? '套餐'));
    }

    // ============================================================
    // AJAX 偵測班別
    // ============================================================
    public function detectClass()
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }
		session_write_close();
        $filename = $this->request->getJSON()->filename ?? '';
        if (empty($filename)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請提供檔案名稱'
            ]);
        }

        $photoModel = new PhotoModel();
        $detectedClass = $photoModel->detectClassFromFilename($filename);

        return $this->response->setJSON([
            'success' => true,
            'class_name' => $detectedClass,
            'filename' => $filename
        ]);
    }

    // ============================================================
    // ✅ 圖片處理輔助方法
    // ============================================================
    
    /**
     * 產生縮圖（400×300 + 浮水印）
     */
    protected function createThumbnail($sourcePath, $targetPath, $width = 400, $height = 300)
    {
        $image = \Config\Services::image();
        $image->withFile($sourcePath)
              ->fit($width, $height, 'center')
              ->save($targetPath, 90);
        $this->addTextWatermark($targetPath, $targetPath, 'SAMPLE');
        return true;
    }

    /**
     * ✅ 產生預覽圖（縮放 + 浮水印）
     * 
     * @param string $sourcePath 原圖路徑
     * @param string $targetPath 輸出路徑
     * @param int $maxWidth 最大寬度
     * @param int $maxHeight 最大高度
     * @return bool
     */
    protected function createResizedPreview($sourcePath, $targetPath, $maxWidth = 1200, $maxHeight = 1600)
    {
        try {
            $image = \Config\Services::image();
            
            // 取得原圖尺寸
            $info = getimagesize($sourcePath);
            if (!$info) return false;
            
            $origWidth = $info[0];
            $origHeight = $info[1];
            
            // 計算縮放後尺寸（保持比例）
            $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
            
            // 如果原圖小於目標尺寸，不放大
            if ($ratio >= 1) {
                $ratio = 1;
            }
            
            $newWidth = (int)($origWidth * $ratio);
            $newHeight = (int)($origHeight * $ratio);
            
            // 縮放並儲存
            $image->withFile($sourcePath)
                  ->resize($newWidth, $newHeight, true, 'auto')
                  ->save($targetPath, 85);
            
            // 加浮水印
            $this->addTextWatermark($targetPath, $targetPath, 'SAMPLE');
            
            log_message('debug', "Preview created: {$newWidth}x{$newHeight} (from {$origWidth}x{$origHeight})");
            
            return true;
            
        } catch (\Exception $e) {
            log_message('error', 'createResizedPreview error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 加入浮水印
     */
    protected function addWatermarkMultiple($sourcePath, $targetPath, $isThumb = false)
	{
		$watermarkImagePath = FCPATH . 'assets/images/watermark.png';
		
		$imageInfo = getimagesize($sourcePath);
		if (!$imageInfo) return false;
		
		$mime = $imageInfo['mime'];
		
		switch ($mime) {
			case 'image/jpeg':
				$image = imagecreatefromjpeg($sourcePath);
				imagealphablending($image, true);
				break;
			case 'image/png':
				$image = imagecreatefrompng($sourcePath);
				imagealphablending($image, true);
				imagesavealpha($image, true);
				break;
			default:
				return false;
		}
		
		$imgWidth = imagesx($image);
		$imgHeight = imagesy($image);
		
		// ============================================================
		// ✅ 載入水印並「強制轉為純白不透明」
		// 忽略 PNG 本身的 alpha 值
		// ============================================================
		$watermarkSrc = imagecreatefrompng($watermarkImagePath);
		if (!$watermarkSrc) {
			imagedestroy($image);
			return false;
		}
		
		$wmWidth = imagesx($watermarkSrc);
		$wmHeight = imagesy($watermarkSrc);
		
		// ✅ 建立「純白 + 不透明」的水印（只保留形狀）
		$watermark = imagecreatetruecolor($wmWidth, $wmHeight);
		imagealphablending($watermark, false);
		imagesavealpha($watermark, true);
		$transparent = imagecolorallocatealpha($watermark, 0, 0, 0, 127);
		imagefill($watermark, 0, 0, $transparent);
		imagealphablending($watermark, true);
		
		// ✅ 逐像素：PNG 有內容的像素 → 純白 + 不透明
		for ($x = 0; $x < $wmWidth; $x++) {
			for ($y = 0; $y < $wmHeight; $y++) {
				$color = imagecolorat($watermarkSrc, $x, $y);
				$a = ($color >> 24) & 0x7F;
				
				// ✅ 寬鬆判斷：只要不是「完全透明」，就當作有內容
				// 客戶 PNG 可能只有 5% 不透明，alpha 約 120
				if ($a < 127) {  // 不是完全透明
					$white = imagecolorallocatealpha($watermark, 255, 255, 255, 0);  // 純白不透明
					imagesetpixel($watermark, $x, $y, $white);
				}
			}
		}
		
		imagedestroy($watermarkSrc);
		
		// ============================================================
		// 縮放
		// ============================================================
		$targetWmWidth = max(100, min(280, $imgWidth * 0.20));
		$scale = $targetWmWidth / $wmWidth;
		$newWmWidth = max(1, (int)($wmWidth * $scale));
		$newWmHeight = max(1, (int)($wmHeight * $scale));
		
		$scaled = imagecreatetruecolor($newWmWidth, $newWmHeight);
		imagealphablending($scaled, false);
		imagesavealpha($scaled, true);
		$transparent = imagecolorallocatealpha($scaled, 0, 0, 0, 127);
		imagefill($scaled, 0, 0, $transparent);
		
		imagecopyresampled($scaled, $watermark, 0, 0, 0, 0, $newWmWidth, $newWmHeight, $wmWidth, $wmHeight);
		imagedestroy($watermark);
		
		// ============================================================
		// 旋轉 45 度
		// ============================================================
		$rotated = imagerotate($scaled, 45, imagecolorallocatealpha($scaled, 0, 0, 0, 127));
		
		if ($rotated === false) {
			$rotated = $scaled;
		} else {
			imagedestroy($scaled);
			imagealphablending($rotated, false);
			imagesavealpha($rotated, true);
		}
		
		$rotatedW = imagesx($rotated);
		$rotatedH = imagesy($rotated);
		
		// ============================================================
		// ✅ 平鋪水印（用 18% 不透明度）
		// ============================================================
		$spacing = max(350, $rotatedW * 2.5);
		$offsetX = (int)($spacing / 2);
		$offsetY = (int)($spacing / 2);
		
		for ($x = -$rotatedW + $offsetX; $x < $imgWidth + $rotatedW; $x += $spacing) {
			for ($y = -$rotatedH + $offsetY; $y < $imgHeight + $rotatedH; $y += $spacing) {
				$this->applyWatermarkWithOpacity(
					$image,
					$rotated,
					$x, $y,
					0, 0,
					$rotatedW,
					$rotatedH,
					0.42
				);
			}
		}
		
		imagedestroy($rotated);
		
		// ============================================================
		// 輸出
		// ============================================================
		switch ($mime) {
			case 'image/jpeg':
				imagejpeg($image, $targetPath, 95);   // 品質 95
				break;
			case 'image/png':
				imagepng($image, $targetPath, 8);
				break;
		}
		
		imagedestroy($image);
		return true;
	}

	protected function applyWatermarkWithOpacity($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $src_w, $src_h, $opacity = 0.18)
{
    $dstW = imagesx($dst_im);
    $dstH = imagesy($dst_im);
    
    // 預先計算 alpha 值
    // 18% 不透明度 → alpha = 127 - (0.18 * 127) = 104
    
    for ($x = 0; $x < $src_w; $x++) {
        $dstX = $dst_x + $x;
        if ($dstX < 0 || $dstX >= $dstW) continue;
        
        for ($y = 0; $y < $src_h; $y++) {
            $dstY = $dst_y + $y;
            if ($dstY < 0 || $dstY >= $dstH) continue;
            
            // 水印像素
            $srcColor = imagecolorat($src_im, $src_x + $x, $src_y + $y);
            $srcA = ($srcColor >> 24) & 0x7F;
            
            // ✅ 完全透明跳過（不會有這個情況，因為我們把水印轉為不透明了）
            if ($srcA >= 127) continue;
            
            // ✅ 水印像素是「純白」（因為前面已轉換）
            $srcR = ($srcColor >> 16) & 0xFF;
            $srcG = ($srcColor >> 8) & 0xFF;
            $srcB = $srcColor & 0xFF;
            
            // 目標像素
            $dstColor = imagecolorat($dst_im, $dstX, $dstY);
            $dstR = ($dstColor >> 16) & 0xFF;
            $dstG = ($dstColor >> 8) & 0xFF;
            $dstB = $dstColor & 0xFF;
            
            // ✅ 用固定的 18% 不透明度合成
            $newR = (int)($srcR * $opacity + $dstR * (1 - $opacity));
            $newG = (int)($srcG * $opacity + $dstG * (1 - $opacity));
            $newB = (int)($srcB * $opacity + $dstB * (1 - $opacity));
            
            $newColor = imagecolorallocate($dst_im, $newR, $newG, $newB);
            imagesetpixel($dst_im, $dstX, $dstY, $newColor);
        }
    }
}
	
	/**
	 * ✅ 保留 PNG 透明通道的 imagecopymerge
	 * 
	 * PHP 的 imagecopymerge 不支援 PNG 透明通道，
	 * 此方法使用 alpha blending 保留透明效果
	 */
	protected function imagecopymerge_alpha($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $src_w, $src_h, $pct)
	{
		// 建立臨時圖層
		$cut = imagecreatetruecolor($src_w, $src_h);
		
		// 複製目標區域
		imagecopy($cut, $dst_im, 0, 0, $dst_x, $dst_y, $src_w, $src_h);
		
		// 複製來源（含 alpha）
		imagecopy($cut, $src_im, 0, 0, $src_x, $src_y, $src_w, $src_h);
		
		// 合併（使用透明度）
		imagecopymerge($dst_im, $cut, $dst_x, $dst_y, 0, 0, $src_w, $src_h, $pct);
		
		imagedestroy($cut);
	}

    // ============================================================
    // JSON 輔助方法
    // ============================================================
    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }

    // ============================================================
    // ✅ 批次指定班別
    // ============================================================
    public function bulkUpdateClass()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		// ============================================================
		// 1. ✅ 安全取得輸入（支援 JSON / FormData / POST）
		// ============================================================
		$contentType = $this->request->getHeaderLine('Content-Type');
		$input = [];

		log_message('debug', 'bulkUpdateClass content-type: ' . $contentType);

		if (strpos($contentType, 'application/json') !== false) {
			// ✅ JSON 格式
			try {
				$jsonInput = $this->request->getJSON(true);
				if (is_array($jsonInput)) {
					$input = $jsonInput;
				}
			} catch (\Throwable $e) {
				log_message('debug', 'bulkUpdateClass JSON parse failed: ' . $e->getMessage());
			}
		} else {
			// ✅ FormData / POST
			$input = $this->request->getPost();
		}

		// ✅ 若都拿不到，嘗試 raw body
		if (empty($input)) {
			$rawBody = $this->request->getBody();
			if (!empty($rawBody)) {
				$decoded = json_decode($rawBody, true);
				if (is_array($decoded)) {
					$input = $decoded;
				}
			}
		}

		log_message('debug', 'bulkUpdateClass input: ' . json_encode($input));

		// ============================================================
		// 2. 解析參數
		// ============================================================
		$photoIds    = $input['photo_ids'] ?? [];
		$classNames  = $input['class_names'] ?? [];
		$mode        = $input['mode'] ?? 'replace';

		// ✅ 向後兼容：單一班別
		if (empty($classNames) && !empty($input['class_name'])) {
			$classNames = [$input['class_name']];
		}

		// ============================================================
		// 3. 處理 photo_ids
		// ============================================================
		if (is_string($photoIds)) {
			$photoIds = array_map('trim', explode(',', $photoIds));
		}
		$photoIds = is_array($photoIds) ? array_filter($photoIds) : [];
		$photoIds = array_values(array_unique($photoIds));

		if (empty($photoIds)) {
			return $this->jsonError('請選擇相片');
		}

		// ============================================================
		// 4. 處理 class_names（多選，字串或陣列）
		// ============================================================
		if (is_string($classNames)) {
			$classNames = array_map('trim', explode(',', $classNames));
		}

		if (is_array($classNames)) {
			$classNames = array_map(function($c) {
				return is_string($c) ? trim($c) : '';
			}, $classNames);
			$classNames = array_filter($classNames);
		} else {
			$classNames = [];
		}

		$classNames = array_values(array_unique($classNames));

		// ✅ 驗證
		if ($mode !== 'remove' && empty($classNames)) {
			return $this->jsonError('請至少選擇一個班別');
		}

		if (count($classNames) > 20) {
			return $this->jsonError('一次最多指定 20 個班別（目前 ' . count($classNames) . ' 個）');
		}

		// ✅ 驗證班級名稱格式
		foreach ($classNames as $cn) {
			if (!is_string($cn)) {
				continue;
			}
			if (!preg_match('/^[A-Za-z0-9_\-\s\x{4e00}-\x{9fff}]+$/u', $cn)) {
				return $this->jsonError('班級名稱包含不合法字元：' . $cn);
			}
			if (mb_strlen($cn) > 20) {
				return $this->jsonError('班級名稱過長（最多 20 字）：' . $cn);
			}
		}

		// ✅ 正規化班別（去重、去空白）
		$normalizeClasses = static function (array $classes): array {
			$map = [];
			foreach ($classes as $c) {
				$c = trim((string)$c);
				if ($c === '') {
					continue;
				}
				$key = mb_strtoupper($c, 'UTF-8');
				if (!isset($map[$key])) {
					$map[$key] = $c;
				}
			}
			$result = array_values($map);
			sort($result, SORT_NATURAL | SORT_FLAG_CASE);
			return $result;
		};
		$classNames = $normalizeClasses($classNames);

		if ($mode !== 'remove' && empty($classNames)) {
			return $this->jsonError('請至少選擇一個班別');
		}

		// ============================================================
		// 5. 驗證 mode
		// ============================================================
		$validModes = ['replace', 'merge', 'remove'];
		if (!in_array($mode, $validModes, true)) {
			return $this->jsonError('無效的操作方式');
		}

		// ============================================================
		// 6. 執行更新
		// ============================================================
		try {
			$photoModel = new PhotoModel();
			$updated = 0;
			$skipped = 0;

			foreach ($photoIds as $photoId) {
				$photo = $photoModel->find($photoId);
				if (!$photo) {
					$skipped++;
					continue;
				}

				if ($mode === 'remove') {
					$photoModel->update($photoId, [
						'class_name'      => null,
						'restricted_to'   => null,
						'is_class_photo'  => 0,
					]);
				} else {
					$finalClasses = $classNames;

					if ($mode === 'merge') {
						$existing = $photoModel->getClassList($photo);
						$finalClasses = $normalizeClasses(array_merge($existing, $classNames));
					}

					if (empty($finalClasses)) {
						$skipped++;
						continue;
					}

					$updateData = [
						'is_public'           => 0,
						'is_teacher_photo'    => 0,
						'is_personal_photo'   => 0,
						'personal_student_id' => null,
						'is_group_photo'      => 0,
						'is_class_photo'      => 1,
						'is_classified'       => 1,
					];

					if (count($finalClasses) === 1) {
						$updateData['class_name']    = $finalClasses[0];
						$updateData['restricted_to'] = null;
					} else {
						$updateData['class_name']    = $finalClasses[0];
						$updateData['restricted_to'] = implode(',', $finalClasses);
					}

					$photoModel->update($photoId, $updateData);
				}
				$updated++;
			}

			// 清除快取
			$cache = \Config\Services::cache();
			$cache->clean();

			// 組合回應
			if ($mode === 'remove') {
				$message = "已移除 {$updated} 張相片的班別";
			} elseif ($mode === 'merge') {
				$classText = implode('、', $classNames);
				$message = "已合拼 {$updated} 張相片的班別（新增「{$classText}」），該班學生及老師可看";
			} else {
				$classText = implode('、', $classNames);
				$message = "已將 {$updated} 張相片的班別設為「{$classText}」（該班學生及老師可看）";
			}

			if ($skipped > 0) {
				$message .= "（{$skipped} 張相片已跳過）";
			}

			return $this->jsonSuccess([
				'count'        => $updated,
				'skipped'      => $skipped,
				'class_names'  => $classNames,
				'mode'         => $mode,
			], $message);

		} catch (\Throwable $e) {
			log_message('error', 'bulkUpdateClass error: ' . $e->getMessage());
			log_message('error', 'Stack: ' . $e->getTraceAsString());
			return $this->jsonError('更新失敗：' . $e->getMessage());
		}
	}
	
	// ============================================================
	// ✅ 批次指定類型（含未分類）
	// ============================================================
	public function getFilteredIds()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$photoModel = new PhotoModel();

		// ✅ 與列表頁一致：URL 參數優先，並相容 school / school_id
		$type = $this->request->getGet('type');
		if ($type === null || $type === '') {
			$type = $this->getFilter('type', 'photos');
		}

		$schoolId = $this->request->getGet('school_id');
		if ($schoolId === null || $schoolId === '') {
			$schoolId = $this->request->getGet('school');
		}
		if ($schoolId === null || $schoolId === '') {
			$schoolId = $this->getFilter('school_id', 'photos');
		}

		$status = $this->request->getGet('status');
		if ($status === null || $status === '') {
			$status = $this->getFilter('status', 'photos');
		}

		$academicYearId = $this->request->getGet('academic_year_id');
		if ($academicYearId === null || $academicYearId === '') {
			$academicYearId = $this->getFilter('academic_year_id', 'photos');
		}

		$search = $this->request->getGet('search');
		if ($search === null || $search === '') {
			$search = $this->getFilter('search', 'photos');
		}

		$noSpec = $this->request->getGet('no_spec');
		if ($noSpec === null || $noSpec === '') {
			$noSpec = $this->getFilter('no_spec', 'photos');
		}

		$specId = $this->request->getGet('spec_id');
		if ($specId === null || $specId === '') {
			$specId = $this->getFilter('spec_id', 'photos');
		}

		$class = $this->request->getGet('class');
		if ($class === null || $class === '') {
			$class = $this->getFilter('class', 'photos');
		}

		$result = $photoModel->getAdminPhotosPaginated([
			'school_id'        => $schoolId,
			'class'            => $class,
			'type'             => $type,
			'status'           => $status,
			'academic_year_id' => $academicYearId,
			'search'           => $search,
			'no_spec'          => $noSpec,
			'spec_id'          => $specId,
		], 1, 10000);

		$ids = array_map('intval', array_column($result['photos'] ?? [], 'id'));

		return $this->jsonSuccess([
			'ids'   => $ids,
			'count' => count($ids),
			'type'  => $type,
		], '取得 ' . count($ids) . ' 張相片');
	}

	// ============================================================
	// 批次指定相片分類（套餐用）。0 = 單張，不入套餐。
	// ============================================================
	public function bulkUpdatePhotoType()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$input = $this->request->getJSON(true) ?? $this->request->getPost();
		$photoIds = $input['photo_ids'] ?? [];
		if (is_string($photoIds)) {
			$photoIds = array_map('trim', explode(',', $photoIds));
		}
		$photoIds = array_values(array_unique(array_filter(array_map('intval', is_array($photoIds) ? $photoIds : []))));
		if ($photoIds === []) {
			return $this->jsonError('請選擇相片');
		}

		$typeId = (int) ($input['photo_type_id'] ?? 0);
		$db = \Config\Database::connect();
		$label = '單張（不入套餐）';
		if ($typeId > 0) {
			$type = $db->table('photo_types')->where('id', $typeId)->where('is_active', 1)->get()->getRowArray();
			if (!$type) {
				return $this->jsonError('找不到這個相片分類');
			}
			$label = (string) $type['name'];
		}

		$db->table('photos')->whereIn('id', $photoIds)->update([
			'photo_type_id' => $typeId > 0 ? $typeId : null,
		]);
		$db->table('package_photos')->whereIn('photo_id', $photoIds)->delete();
		(new PackageModel())->syncAllPhotoFlags();

		return $this->jsonSuccess([
			'count' => count($photoIds),
			'photo_type_id' => $typeId,
		], '已將 ' . count($photoIds) . ' 張相片設為「' . $label . '」');
	}

	// ============================================================
	// ✅ 批次指定類型（含未分類）
	// ============================================================
	public function bulkUpdateType()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();
		
		$input = $this->request->getJSON(true) ?? $this->request->getPost();
		if (empty($input)) {
			$rawBody = $this->request->getBody();
			if (!empty($rawBody)) {
				$decoded = json_decode($rawBody, true);
				if (!empty($decoded)) $input = $decoded;
			}
		}

		$photoIds = $input['photo_ids'] ?? [];
		$type = $input['type'] ?? '';

		if (is_string($photoIds)) {
			$photoIds = array_map('trim', explode(',', $photoIds));
		}
		$photoIds = is_array($photoIds) ? array_filter($photoIds) : [];
		$photoIds = array_values($photoIds);

		if (empty($photoIds)) {
			return $this->jsonError('請選擇相片');
		}

		// ✅ 與編輯頁「誰可以看到這張相片？」一致
		$validTypes = ['public', 'teacher', 'class', 'grade', 'personal'];
		if (!in_array($type, $validTypes)) {
			return $this->jsonError('無效的類型：' . $type);
		}

		$gradeLevel = trim((string)($input['grade_level'] ?? ''));
		$gradeSplit = ['grades' => [], 'include_teacher' => false];
		$classNames = $input['class_names'] ?? [];
		if (is_string($classNames)) {
			$classNames = array_map('trim', explode(',', $classNames));
		}
		$classNames = array_values(array_unique(array_filter(array_map(static function ($name) {
			return trim((string)$name);
		}, is_array($classNames) ? $classNames : []))));
		sort($classNames, SORT_NATURAL | SORT_FLAG_CASE);
		if ($type === 'grade') {
			$picked = array_values(array_filter(array_map('trim', explode(',', $gradeLevel))));
			$gradeSplit = (new PhotoModel())->partitionGradeSelection($picked);
			if (empty($gradeSplit['grades'])) {
				return $this->jsonError('級相請至少選擇一個年級（可多選）');
			}
		}
		if ($type === 'class' && empty($classNames)) {
			return $this->jsonError('班相請至少選擇一個班別（可多選）');
		}

		try {
			$photoModel = new PhotoModel();
			$updated = 0;

			foreach ($photoIds as $photoId) {
				$photo = $photoModel->find($photoId);
				if (!$photo) continue;

				$data = [
					'is_public'           => 0,
					'is_teacher_photo'    => 0,
					'is_class_photo'      => 0,
					'is_group_photo'      => 0,
					'is_personal_photo'   => 0,
					'personal_student_id' => null,
					'restricted_to'       => null,
					'is_classified'       => 1,
				];

				switch ($type) {
					case 'public':
						$data['is_public'] = 1;
						break;
					case 'teacher':
						$data['is_teacher_photo'] = 1;
						break;
					case 'class':
						$data['is_class_photo'] = 1;
						$data['class_name'] = $classNames[0];
						$data['restricted_to'] = count($classNames) > 1 ? implode(',', $classNames) : null;
						break;
					case 'grade':
						(new PhotoModel())->fillGradeAssignment($data, $gradeSplit['grades'], $gradeSplit['include_teacher']);
						break;
					case 'personal':
						$data['is_personal_photo'] = 1;
						unset($data['personal_student_id']);
						break;
				}

				$photoModel->update($photoId, $data);
				$updated++;
			}

			$cache = \Config\Services::cache();
			$cache->clean();

			$typeLabels = [
				'public'   => '所有人',
				'teacher'  => '只有老師',
				'class'    => '班相（' . implode('、', $classNames) . '）',
				'grade'    => '級相（' . implode('、', array_map(static function ($grade) {
					return $grade . '年級';
				}, $gradeSplit['grades'])) . '）',
				'personal' => '只有本人',
			];

			return $this->jsonSuccess([
				'count' => $updated,
				'type' => $type,
				'grade_level' => $gradeLevel,
			], "已將 {$updated} 張相片設為「{$typeLabels[$type]}」");

		} catch (\Throwable $e) {
			log_message('error', 'bulkUpdateType error: ' . $e->getMessage());
			return $this->jsonError('更新失敗：' . $e->getMessage());
		}
	}

    // ============================================================
    // ✅ 批次指定學年
    // ============================================================
    public function bulkUpdateYear()
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }
		session_write_close();
        $input = $this->request->getJSON(true);
        if (empty($input)) {
            $input = $this->request->getPost();
        }
        if (empty($input)) {
            $rawBody = $this->request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (!empty($decoded)) {
                    $input = $decoded;
                }
            }
        }

        $photoIds = $input['photo_ids'] ?? [];
        $academicYearId = (int)($input['academic_year_id'] ?? 0);

        if (is_string($photoIds)) {
            $photoIds = array_map('trim', explode(',', $photoIds));
        }
        $photoIds = is_array($photoIds) ? array_filter($photoIds) : [];
        $photoIds = array_values($photoIds);

        if (empty($photoIds)) {
            return $this->jsonError('請選擇相片');
        }

        if (empty($academicYearId)) {
            return $this->jsonError('請選擇學年');
        }

        try {
            $photoModel = new PhotoModel();
            $photoModel->whereIn('id', $photoIds)
                       ->set(['academic_year_id' => $academicYearId])
                       ->update();

            return $this->jsonSuccess([
                'count' => count($photoIds),
            ], "已更新 " . count($photoIds) . " 張相片的學年");

        } catch (\Throwable $e) {
            log_message('error', 'bulkUpdateYear error: ' . $e->getMessage());
            return $this->jsonError('更新失敗：' . $e->getMessage());
        }
    }

    // ============================================================
    // ✅ 查詢學生（個人相片用）
    // ============================================================
    public function searchStudent()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		// ✅ 相容 JSON / FormData / POST
		$contentType = $this->request->getHeaderLine('Content-Type');
		$input = [];

		if (strpos($contentType, 'application/json') !== false) {
			try {
				$jsonInput = $this->request->getJSON(true);
				if (is_array($jsonInput)) {
					$input = $jsonInput;
				}
			} catch (\Throwable $e) {
				log_message('debug', 'searchStudent JSON parse failed: ' . $e->getMessage());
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

		$class = trim($input['class'] ?? '');
		$studentNo = trim($input['student_no'] ?? '');
		$schoolId = (int)($input['school_id'] ?? 0);
		$yearId = (int)($input['academic_year_id'] ?? 0);

		if (empty($class) || empty($studentNo) || empty($schoolId)) {
			return $this->jsonError('請輸入班別、學號和學校');
		}

		try {
			$studentModel = new StudentModel();
			$wanted = $this->studentMatchKey($class, $studentNo);
			$wantedClass = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $class));

			$builder = $studentModel->where('school_id', $schoolId)->where('is_active', 1);
			if ($yearId > 0) {
				$builder->where('academic_year_id', $yearId);
			}
			$rows = $builder->findAll();

			$matchRow = function (array $list) use ($wanted) {
				$hits = [];
				foreach ($list as $row) {
					if ($this->studentMatchKey($row['class_name'] ?? '', $row['student_no'] ?? '') === $wanted) {
						$hits[] = $row;
					}
				}
				return $hits;
			};

			$hits = $matchRow($rows);
			$student = $hits[0] ?? null;

			if (!$student && $yearId > 0) {
				$all = $studentModel->where('school_id', $schoolId)->where('is_active', 1)->findAll();
				$hits = $matchRow($all);
				if (count($hits) === 1) {
					$student = $hits[0];
				} elseif (count($hits) > 1) {
					return $this->response->setJSON([
						'success' => false,
						'message' => "找到多於一位 {$class} {$studentNo} 號，請把相片學年改成該學生的學年",
					]);
				}
			}

			if (!$student) {
				$classExists = false;
				foreach ($rows as $row) {
					$rowClass = strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string)($row['class_name'] ?? '')));
					if ($rowClass !== '' && $rowClass === $wantedClass) {
						$classExists = true;
						break;
					}
				}
				$message = $classExists
					? "名冊有 {$class}，但沒有 {$studentNo} 號。請核對班號和學年。"
					: "名冊沒有 {$class} {$studentNo} 號。請核對班別是否與學生名單一致。";

				return $this->response->setJSON([
					'success' => false,
					'message' => $message,
				]);
			}

			return $this->jsonSuccess([
				'student_id'   => $student['id'],
				'student_name' => $student['name'],
				'class_name'   => $student['class_name'],
				'student_no'   => $student['student_no'],
			], "找到學生：{$student['name']}");

		} catch (\Throwable $e) {
			log_message('error', 'searchStudent error: ' . $e->getMessage());
			return $this->jsonError('查詢失敗：' . $e->getMessage());
		}
	}
	
	/**
	 * 分班向導頁面
	 * 顯示所有待分類相片（is_classified = 0），按檔名自動分組
	 */
	public function wizard()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		session_write_close();

		$photoModel = new PhotoModel();
		$schoolModel = new SchoolModel();
		$academicYearModel = new AcademicYearModel();

		// 取得篩選參數
		$schoolId = $this->request->getGet('school_id');
		$academicYearId = $this->request->getGet('academic_year_id');

		// 預設使用當前學年
		if (empty($academicYearId)) {
			$current = $academicYearModel->getCurrent();
			$academicYearId = $current ? $current['id'] : null;
		}

		// ============================================================
		// ✅ 如果沒有指定學校，取得「所有有待分類相片的學校」
		// ============================================================
		$schoolsWithPending = [];

		// 先查出哪些學校有待分類相片
		$pendingBuilder = $photoModel->select('school_id, SUM(CASE WHEN is_classified = 0 THEN 1 ELSE 0 END) as pending_count, COUNT(*) as total_count', false)
									 ->where('is_deleted', 0);

		if (!empty($academicYearId)) {
			$pendingBuilder->where('academic_year_id', $academicYearId);
		}

		$pendingBySchool = $pendingBuilder->groupBy('school_id')
										  ->findAll();

		foreach ($pendingBySchool as $row) {
			$schoolsWithPending[$row['school_id']] = [
				'pending_count' => (int)$row['pending_count'],
				'total_count'   => (int)$row['total_count'],
			];
		}

		// ============================================================
		// ✅ 如果沒指定學校，用第一間有待分類相片的學校
		// ============================================================
		if (empty($schoolId) && !empty($schoolsWithPending)) {
			$schoolId = array_key_first($schoolsWithPending);
			foreach ($schoolsWithPending as $sid => $counts) {
				if (($counts['pending_count'] ?? 0) > 0) {
					$schoolId = $sid;
					break;
				}
			}
		}

		// ============================================================
		// ✅ 查詢待分類相片（一定限定學校）
		// ============================================================
		$photos = [];
		$groups = [
			'teacher'       => [],
			'public'        => [],
			'grade'         => [],
			'personal'      => [],
			'class'         => [],
			'uncategorized' => [],
		];

		if (!empty($schoolId)) {
			$builder = $photoModel->where('is_deleted', 0)
								  ->where('school_id', $schoolId);

			if (!empty($academicYearId)) {
				$builder->where('academic_year_id', $academicYearId);
			}

			$photos = $builder->orderBy('class_name', 'ASC')
							  ->orderBy('photo_no', 'ASC')
							  ->findAll();

			$personalIds = array_values(array_unique(array_filter(array_map('intval', array_column($photos, 'personal_student_id')))));
			$studentById = [];
			if (!empty($personalIds)) {
				$studentModel = new StudentModel();
				foreach ($studentModel->whereIn('id', $personalIds)->findAll() as $student) {
					$studentById[(int)$student['id']] = $student;
				}
			}
			foreach ($photos as &$photo) {
				$student = $studentById[(int)($photo['personal_student_id'] ?? 0)] ?? null;
				$photo['personal_student_name'] = $student['name'] ?? '';
				$photo['personal_class_name'] = $student['class_name'] ?? '';
				$photo['personal_student_no'] = $student['student_no'] ?? '';
			}
			unset($photo);

			// 分析分組
			$groups = $this->analyzeGroups($photos);
		}

		// 取得學校選項（只顯示有待分類相片的學校）
		$allSchools = $schoolModel->getOptions();
		$schoolsWithCounts = [];
		foreach ($schoolsWithPending as $sid => $count) {
			if (isset($allSchools[$sid])) {
				$schoolsWithCounts[$sid] = [
					'name' => $allSchools[$sid],
					'pending_count' => (int)($count['pending_count'] ?? 0),
					'total_count' => (int)($count['total_count'] ?? 0),
				];
			}
		}

		$selectedSchool = $schoolId ? $schoolModel->find($schoolId) : null;

		// 有這學年的名冊就只跟名冊分班、分級。沒有名冊才用相片名稱。
		$rosterClasses = [];
		if ($schoolId) {
			$studentModel = new StudentModel();
			$studentModel->distinct()
				->select('class_name')
				->where('school_id', $schoolId)
				->where('is_active', 1);
			if (!empty($academicYearId)) {
				$studentModel->where('academic_year_id', $academicYearId);
			}
			$rosterClasses = array_column($studentModel->orderBy('class_name', 'ASC')->findAll(), 'class_name');
		}
		$rosterClasses = array_values(array_filter(array_map(static function ($name) {
			return trim((string)$name);
		}, $rosterClasses), static function ($name) {
			return $name !== '';
		}));

		if ($rosterClasses !== []) {
			$classOptions = $rosterClasses;
		} else {
			$seenClasses = [];
			foreach ($photos as $photo) {
				$candidates = [
					$photo['class_name'] ?? '',
					$photoModel->classTokenFromFilename($photo['original_filename'] ?? ($photo['photo_no'] ?? '')),
				];
				foreach ($candidates as $name) {
					$name = strtoupper(trim((string)$name));
					if ($name === '' || !preg_match('/[A-Z]/', $name) || isset($seenClasses[$name])) {
						continue;
					}
					$seenClasses[$name] = $name;
				}
			}
			$classOptions = array_values($seenClasses);
			natcasesort($classOptions);
			$classOptions = array_values($classOptions);
		}

		$gradeOptions = $photoModel->buildGradeOptions($classOptions);

		$data = [
			'page_title' => '分班向導',
			'photos' => $photos,
			'groups' => $groups,
			'total_count' => count($photos),
			'schools' => $allSchools,
			'schools_with_pending' => $schoolsWithCounts,
			'selected_school' => $schoolId,
			'selected_academic_year' => $academicYearId,
			'school' => $selectedSchool,
			'class_options' => $classOptions,
			'grade_options' => $gradeOptions,   // ✅ 新增
			'academic_years' => $academicYearModel->orderBy('start_date', 'DESC')->findAll(),
		];

		return view('admin/photos/wizard', $data);
	}
	
	/**
	 * 提交向導分類結果
	 */
	public function wizardSubmit()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();

		$input = $this->request->getPost();
		if (empty($input)) {
			try {
				$input = $this->request->getJSON(true);
			} catch (\Exception $e) {
				$input = [];
			}
		}

		$actionsRaw = $input['actions'] ?? '';

		if (is_string($actionsRaw)) {
			$actions = json_decode($actionsRaw, true);
			if (!is_array($actions)) {
				return $this->jsonError('actions 格式錯誤：' . json_last_error_msg());
			}
		} elseif (is_array($actionsRaw)) {
			$actions = $actionsRaw;
		} else {
			return $this->jsonError('沒有要更新的分類');
		}

		if (empty($actions)) {
			return $this->jsonError('沒有要更新的分類');
		}

		$photoModel = new PhotoModel();
		$db = \Config\Database::connect();
		$updated = 0;
		$reassigned = null;
		$skipped = [];

		$db->transStart();

		try {
			foreach ($actions as $action) {
				if (!is_array($action)) continue;

				$type = $action['type'] ?? '';
				$photoIds = $action['photo_ids'] ?? [];
				$className = $action['class_name'] ?? null;

				if (empty($photoIds) || !is_array($photoIds)) continue;

				if ($type === 'reopen') {
					$photoModel->whereIn('id', $photoIds)->set([
						'is_classified'     => 0,
						'is_class_photo'    => 0,
						'is_group_photo'    => 0,
						'is_teacher_photo'  => 0,
						'is_public'         => 0,
						'is_personal_photo' => 0,
						'class_name'        => null,
						'restricted_to'     => null,
					])->update();
					$updated += count($photoIds);
					continue;
				}

				if ($type === 'keep_personal') {
					$photoModel->whereIn('id', $photoIds)->set([
						'is_classified'    => 1,
						'is_personal_photo'=> 1,
						'is_class_photo'   => 0,
						'is_public'        => 0,
						'is_teacher_photo' => 0,
						'is_group_photo'   => 0,
						'restricted_to'    => null,
					])->update();
					$updated += count($photoIds);
					continue;
				}

				$data = [
					'is_public'           => 0,
					'is_teacher_photo'    => 0,
					'is_class_photo'      => 0,
					'is_group_photo'      => 0,
					'is_personal_photo'   => 0,
					'personal_student_id' => null,
					'restricted_to'       => null,
					'is_classified'       => 1,
				];

				switch ($type) {
					case 'public':
						$data['is_public'] = 1;
						break;
					case 'teacher':
						$data['is_teacher_photo'] = 1;
						break;
					case 'personal':
						$className = strtoupper(trim((string)$className));
						$studentNo = trim((string)($action['student_no'] ?? ''));
						if ($className === '' || $studentNo === '') {
							$skipped = array_merge($skipped, array_map('intval', $photoIds));
							continue 2;
						}
						$photoRows = $db->table('photos')->whereIn('id', $photoIds)->get()->getResultArray();
						$schoolIds = array_unique(array_map('strval', array_column($photoRows, 'school_id')));
						$yearIds = array_unique(array_map('strval', array_column($photoRows, 'academic_year_id')));
						if (count($photoRows) !== count($photoIds) || count($schoolIds) !== 1) {
							throw new \RuntimeException('相片不屬於同一間學校');
						}
						$student = $this->findStudentForPersonal(
							$this->buildStudentNoIndex((int)$schoolIds[0], (int)($yearIds[0] ?? 0)),
							$className,
							$studentNo
						);
						if (!$student) {
							$skipped = array_merge($skipped, array_map('intval', $photoIds));
							continue 2;
						}
						$data['is_personal_photo'] = 1;
						$data['personal_student_id'] = (int)$student['id'];
						$data['class_name'] = $student['class_name'] ?: $className;
						$data['is_classified'] = 1;
						$reassigned = [
							'student_name' => $student['name'] ?? '',
							'class_name'   => $data['class_name'],
							'student_no'   => $student['student_no'] ?? $studentNo,
						];
						break;
					case 'class':
						$data['is_class_photo'] = 1;
						if (is_string($className) && strpos($className, ',') !== false) {
							$classNames = array_values(array_filter(array_map('trim', explode(',', $className))));
							if (count($classNames) === 1) {
								$data['class_name'] = $classNames[0];
								$data['restricted_to'] = null;
							} else {
								$data['class_name'] = $classNames[0];
								$data['restricted_to'] = implode(',', $classNames);
							}
						} else {
							$data['class_name'] = $className;
							$data['restricted_to'] = null;
						}
						break;
					case 'grade':
						$picked = array_values(array_filter(array_map('trim', explode(',', (string)$className))));
						$split = $photoModel->partitionGradeSelection($picked);
						if (empty($split['grades'])) {
							$data['is_group_photo'] = 1;
							unset($data['class_name'], $data['personal_student_id']);
							break;
						}
						$photoModel->fillGradeAssignment($data, $split['grades'], $split['include_teacher']);
						break;
					case 'uncategorized':
					case 'reset':
						$data['is_classified'] = 0;
						$data['class_name'] = null;
						unset($data['is_personal_photo'], $data['personal_student_id']);
						break;
					default:
						continue 2;
				}

				$photoModel->whereIn('id', $photoIds)->set($data)->update();
				$updated += count($photoIds);
			}

			$db->transComplete();

			if ($db->transStatus() === false) {
				return $this->jsonError('更新失敗，請稍後再試');
			}

			if ($updated === 0 && !empty($skipped)) {
				return $this->jsonError('名冊沒有對應學生，這幾張未更改。可改為班相、級相、全校或老師相');
			}

			return $this->jsonSuccess([
				'updated' => $updated,
				'skipped' => array_values(array_unique($skipped)),
				'reassigned' => $reassigned,
			], $reassigned
				? ('已改為 ' . $reassigned['class_name'] . ' ' . $reassigned['student_no'] . ' ' . $reassigned['student_name'])
				: "已成功分類 {$updated} 張相片");

		} catch (\RuntimeException $e) {
			$db->transRollback();
			return $this->jsonError($e->getMessage());
		} catch (\Throwable $e) {
			$db->transRollback();
			log_message('error', 'wizardSubmit error: ' . $e->getMessage());
			return $this->jsonError('更新失敗：' . $e->getMessage());
		}
	}
	
	/**
	 * AJAX 取得待分類統計
	 */
	public function wizardStats()
	{
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}
		session_write_close();
		$schoolId = $this->request->getGet('school_id');
		$academicYearId = $this->request->getGet('academic_year_id');

		$photoModel = new PhotoModel();
		$builder = $photoModel->where('is_deleted', 0)
							  ->where('is_classified', 0);

		if (!empty($schoolId)) {
			$builder->where('school_id', $schoolId);
		}
		if (!empty($academicYearId)) {
			$builder->where('academic_year_id', $academicYearId);
		}

		$photos = $builder->findAll();
		$groups = $this->analyzeGroups($photos);

		return $this->jsonSuccess([
			'total' => count($photos),
			'groups' => [
				'teacher' => count($groups['teacher']),
				'public' => count($groups['public'] ?? []),
				'class' => array_map('count', $groups['class']),
				'unmatched' => count($groups['unmatched'] ?? []),
				'uncategorized' => count($groups['uncategorized']),
			],
		]);
	}
	
	/**
	 * 分析相片分組
	 * 
	 * @param array $photos 相片陣列
	 * @return array
	 */
	protected function analyzeGroups($photos)
	{
		$groups = [
			'teacher'       => [],
			'public'        => [],
			'grade'         => [],
			'personal'      => [],
			'personal_class'=> [],
			'class'         => [],
			'unmatched'     => [],
			'uncategorized' => [],
		];

		$photoModel = new PhotoModel();
		foreach ($photos as $photo) {
			$hasType = !empty($photo['is_personal_photo'])
				|| !empty($photo['is_group_photo'])
				|| !empty($photo['is_teacher_photo'])
				|| !empty($photo['is_public'])
				|| !empty($photo['is_class_photo']);
			if (!$hasType && trim((string)($photo['class_name'] ?? '')) === '') {
				$groups['uncategorized'][] = $photo;
				continue;
			}

			$personal = $photoModel->detectPersonalAssignment($photo['original_filename'] ?? '');
			if ($personal && empty($photo['is_personal_photo'])) {
				$photo['expected_class'] = $personal['class'];
				$photo['expected_no'] = $personal['student_no'];
				$groups['unmatched'][] = $photo;
				continue;
			}

			if (!empty($photo['is_personal_photo'])) {
				$filenamePersonal = $photoModel->detectPersonalAssignment($photo['original_filename'] ?? '');
				if (!$filenamePersonal) {
					$className = strtoupper(trim((string)($photo['class_name'] ?? '')));
					if ($className === '' || !preg_match('/[A-Z]/', $className)) {
						$className = $photoModel->classTokenFromFilename($photo['original_filename'] ?? ($photo['photo_no'] ?? '')) ?: '';
					}
					if ($className !== '') {
						$photo['class_name'] = $className;
						$photo['show_as_pending_class'] = 1;
						$groups['class'][] = $photo;
						continue;
					}
				}
				$personalClass = strtoupper(trim((string)($photo['class_name'] ?? '')));
				if (($personalClass === '' || !preg_match('/[A-Z]/', $personalClass)) && $filenamePersonal) {
					$personalClass = strtoupper($filenamePersonal['class']);
				}
				if ($personalClass !== '' && preg_match('/[A-Z]/', $personalClass)) {
					$photo['class_name'] = $personalClass;
					$groups['personal_class'][] = $photo;
					continue;
				}
				$groups['personal'][] = $photo;
				continue;
			}

			if (!empty($photo['is_group_photo'])) {
				$levels = $photoModel->listGradeLevels($photo);
				$gradeKey = $levels ? implode(',', $levels) : ($photoModel->extractGradeLevel($photo['class_name'] ?? '') ?: '未指定');
				$photo['grade_label'] = $gradeKey;
				$groups['grade'][$gradeKey][] = $photo;
				continue;
			}

			if (!empty($photo['is_teacher_photo'])) {
				$groups['teacher'][] = $photo;
				continue;
			}

			if (!empty($photo['is_public'])) {
				$groups['public'][] = $photo;
				continue;
			}

			$photoNo = strtolower($photo['photo_no'] ?? '');
			$className = strtoupper(trim((string)($photo['class_name'] ?? '')));
			if ($className !== '' && !preg_match('/[A-Z]/', $className)) {
				$className = '';
			}
			if ($className === '') {
				$guessed = $photoModel->classTokenFromFilename($photo['original_filename'] ?? ($photo['photo_no'] ?? ''));
				if ($guessed) {
					$photo['class_name'] = $guessed;
					$className = $guessed;
				}
			}

			// 1. 老師相
			if (stripos($photoNo, 'teacher') !== false 
				|| strpos($photoNo, '老師') !== false 
				|| stripos($photoNo, 'staff') !== false) {
				$groups['teacher'][] = $photo;
				continue;
			}

			// ✅ 2. 移除：小組相偵測

			// 3. 班相（有偵測到班別）
			if (!empty($className)) {
				$groups['class'][] = $photo;
				continue;
			}

			// 4. 待分類
			$groups['uncategorized'][] = $photo;
		}

		// 按班別分組
		$classGroups = [];
		foreach ($groups['class'] as $photo) {
			$cls = strtoupper($photo['class_name']);
			if (!isset($classGroups[$cls])) {
				$classGroups[$cls] = [];
			}
			$classGroups[$cls][] = $photo;
		}
		ksort($classGroups);
		$sortPendingFirst = static function (array $photos): array {
			usort($photos, static function ($a, $b) {
				$doneA = empty($a['show_as_pending_class']) && !empty($a['is_classified']);
				$doneB = empty($b['show_as_pending_class']) && !empty($b['is_classified']);
				$pending = ((int)$doneA) <=> ((int)$doneB);
				if ($pending !== 0) {
					return $pending;
				}
				return strnatcasecmp((string)($a['original_filename'] ?? $a['photo_no'] ?? ''), (string)($b['original_filename'] ?? $b['photo_no'] ?? ''));
			});
			return $photos;
		};
		foreach ($classGroups as $cls => $classPhotos) {
			$classGroups[$cls] = $sortPendingFirst($classPhotos);
		}
		$personalClassGroups = [];
		foreach ($groups['personal_class'] as $photo) {
			$cls = strtoupper($photo['class_name']);
			$personalClassGroups[$cls][] = $photo;
		}
		ksort($personalClassGroups);
		foreach ($personalClassGroups as $cls => $classPhotos) {
			$personalClassGroups[$cls] = $sortPendingFirst($classPhotos);
		}
		$gradeGroups = $groups['grade'];
		ksort($gradeGroups, SORT_NATURAL);
		foreach ($gradeGroups as $gradeKey => $gradePhotos) {
			$gradeGroups[$gradeKey] = $sortPendingFirst($gradePhotos);
		}

		return [
			'teacher'       => $sortPendingFirst($groups['teacher']),
			'public'        => $sortPendingFirst($groups['public']),
			'grade'         => $gradeGroups,
			'personal'      => $sortPendingFirst($groups['personal']),
			'personal_class'=> $personalClassGroups,
			'class'         => $classGroups,
			'unmatched'     => $sortPendingFirst($groups['unmatched']),
			'uncategorized' => $sortPendingFirst($groups['uncategorized']),
		];
	}
	
	/**
	 * ✅ 建立分頁 URL（保留所有篩選參數）
	 */
	protected function buildPageUrl($page)
	{
		$params = $this->request->getGet();
		$params['page'] = $page;
		
		return current_url() . '?' . http_build_query($params);
	}
	
	/**
	 * 由原圖各解碼一次，先做成縮圖和預覽再銷毀。太大就先提高記憶體，避免直接吐出 HTML 錯誤。
	 */
	protected function makeUploadDerivatives(string $sourcePath, string $thumbPath, string $previewPath): void
	{
		$info = @getimagesize($sourcePath);
		if (!$info) {
			throw new \RuntimeException('讀不到圖片尺寸');
		}
		$width = (int)$info[0];
		$height = (int)$info[1];
		$need = $width * $height * 5;
		$limit = $this->iniToBytes((string)ini_get('memory_limit'));
		if ($need + memory_get_usage(true) > $limit * 0.65) {
			$targetMb = (int)ceil(($need + memory_get_usage(true)) / 1048576) + 256;
			if (@ini_set('memory_limit', $targetMb . 'M') === false) {
				throw new \RuntimeException('相片尺寸過大，伺服器記憶體不足');
			}
		}

		$mime = $info['mime'] ?? '';
		switch ($mime) {
			case 'image/jpeg':
				$src = @imagecreatefromjpeg($sourcePath);
				break;
			case 'image/png':
				$src = @imagecreatefrompng($sourcePath);
				break;
			case 'image/webp':
				$src = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false;
				break;
			default:
				$src = false;
		}
		if (!$src) {
			throw new \RuntimeException('無法讀取圖片');
		}

		try {
			$this->gdSaveCover($src, $width, $height, $thumbPath, 400, 300, $mime);
			$this->gdSaveContain($src, $width, $height, $previewPath, 1200, 1600, $mime);
		} finally {
			imagedestroy($src);
		}

		$this->addTextWatermark($thumbPath, $thumbPath, 'SAMPLE');
		$this->addTextWatermark($previewPath, $previewPath, 'SAMPLE');
	}

	protected function iniToBytes(string $value): int
	{
		$value = trim($value);
		if ($value === '' || $value === '-1') {
			return 1024 * 1024 * 1024;
		}
		$unit = strtolower(substr($value, -1));
		$number = (int)$value;
		if ($unit === 'g') {
			return $number * 1024 * 1024 * 1024;
		}
		if ($unit === 'm') {
			return $number * 1024 * 1024;
		}
		if ($unit === 'k') {
			return $number * 1024;
		}
		return (int)$value;
	}

	protected function gdSaveContain($src, int $width, int $height, string $target, int $maxWidth, int $maxHeight, string $mime): void
	{
		$ratio = min($maxWidth / max(1, $width), $maxHeight / max(1, $height), 1);
		$newW = max(1, (int)round($width * $ratio));
		$newH = max(1, (int)round($height * $ratio));
		$dst = imagecreatetruecolor($newW, $newH);
		imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);
		$this->gdWrite($dst, $target, $mime);
		imagedestroy($dst);
	}

	protected function gdSaveCover($src, int $width, int $height, string $target, int $maxWidth, int $maxHeight, string $mime): void
	{
		$ratio = max($maxWidth / max(1, $width), $maxHeight / max(1, $height));
		$cropW = (int)round($maxWidth / $ratio);
		$cropH = (int)round($maxHeight / $ratio);
		$srcX = (int)max(0, ($width - $cropW) / 2);
		$srcY = (int)max(0, ($height - $cropH) / 2);
		$cropW = min($width, $cropW);
		$cropH = min($height, $cropH);
		$dst = imagecreatetruecolor($maxWidth, $maxHeight);
		imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $maxWidth, $maxHeight, $cropW, $cropH);
		$this->gdWrite($dst, $target, $mime);
		imagedestroy($dst);
	}

	protected function gdWrite($image, string $target, string $mime): void
	{
		if ($mime === 'image/png') {
			imagepng($image, $target, 8);
			return;
		}
		if ($mime === 'image/webp' && function_exists('imagewebp')) {
			imagewebp($image, $target, 85);
			return;
		}
		imagejpeg($image, $target, 85);
	}

	protected function addTextWatermark(string $sourcePath, string $targetPath, string $text = 'SAMPLE')
	{
		$imageInfo = getimagesize($sourcePath);
		if (!$imageInfo) return false;

		$mime = $imageInfo['mime'];

		// 載入原圖
		switch ($mime) {
			case 'image/jpeg':
				$img = imagecreatefromjpeg($sourcePath);
				break;
			case 'image/png':
				$img = imagecreatefrompng($sourcePath);
				imagealphablending($img, true);
				imagesavealpha($img, true);
				break;
			default:
				return false;
		}

		$w = imagesx($img);
		$h = imagesy($img);

		// ============================================================
		// 字型路徑
		// ============================================================
		$fontPath = FCPATH . 'assets/fonts/Roboto-Bold.ttf';
		if (!file_exists($fontPath)) {
			$fontPath = FCPATH . 'assets/fonts/NotoSansTC-Bold.otf';
		}
		if (!file_exists($fontPath)) {
			log_message('error', 'Watermark font not found');
			imagedestroy($img);
			return false;
		}

		// ============================================================
		// 動態計算字型大小（讓文字寬度 ≈ 圖片寬度 92%）
		// ============================================================
		$targetWidth = $w * 0.92;
		$fontSize = 30;

		for ($size = 30; $size <= 500; $size += 5) {
			$box = imagettfbbox($size, 0, $fontPath, $text);
			$textW = abs($box[2] - $box[0]);

			if ($textW >= $targetWidth) {
				$fontSize = $size;
				break;
			}
			$fontSize = $size;
		}

		// ============================================================
		// ✅ 顏色：白色 + 更透明
		// alpha: 0 = 不透明, 127 = 完全透明
		// 你附圖約 alpha = 100（更淡）
		// ============================================================
		$alpha = 90;
		$white = imagecolorallocatealpha($img, 255, 255, 255, $alpha);

		// ============================================================
		// 計算文字尺寸
		// ============================================================
		$box = imagettfbbox($fontSize, 0, $fontPath, $text);
		$textW = abs($box[2] - $box[0]);
		$textH = abs($box[7] - $box[1]);

		// 水平置中
		$x = (int)(($w - $textW) / 2);

		// ============================================================
		// ✅ 上下兩層位置（往下偏移）
		// 上層：圖片高度 33% 處（原本 25%，往下移）
		// 下層：圖片高度 83% 處（原本 75%，往下移）
		// ============================================================
		$yTop = (int)($h * 0.33) + (int)($textH / 2);
		$yBottom = (int)($h * 0.83) + (int)($textH / 2);

		// 畫上層
		imagettftext($img, $fontSize, 0, $x, $yTop, $white, $fontPath, $text);

		// 畫下層
		imagettftext($img, $fontSize, 0, $x, $yBottom, $white, $fontPath, $text);

		// ============================================================
		// 輸出
		// ============================================================
		switch ($mime) {
			case 'image/jpeg':
				imagejpeg($img, $targetPath, 95);
				break;
			case 'image/png':
				imagepng($img, $targetPath, 8);
				break;
		}

		imagedestroy($img);
		return true;
	}


}