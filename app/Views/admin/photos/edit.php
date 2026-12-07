<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    :root {
        --edit-primary: #e88a2a;
        --edit-primary-light: #fef3c7;
        --edit-success: #22c55e;
        --edit-danger: #ef4444;
        --edit-info: #3b82f6;
        --edit-purple: #8b5cf6;
        --edit-border: #eef2f6;
        --edit-bg: #f8fafc;
        --edit-text: #0f172a;
        --edit-text-light: #64748b;
        --edit-radius: 12px;
        --edit-shadow: 0 2px 12px rgba(0,0,0,0.06);
        --edit-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .edit-wrapper {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* 左側：預覽卡片 */
    .preview-card {
        background: #fff;
        border-radius: var(--edit-radius);
        box-shadow: var(--edit-shadow);
        border: 1px solid var(--edit-border);
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .preview-card .preview-image {
        width: 100%;
        aspect-ratio: 4/3;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }
    .preview-card .preview-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .preview-card .preview-image:hover img {
        transform: scale(1.05);
    }
    .preview-card .preview-image .preview-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(0,0,0,0.65);
        color: #fff;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }
    .preview-card .preview-info {
        padding: 16px 18px;
    }
    .preview-card .preview-info .filename {
        font-size: 12px;
        color: var(--edit-text-light);
        font-family: 'Courier New', monospace;
        word-break: break-all;
        padding: 6px 10px;
        background: var(--edit-bg);
        border-radius: 6px;
        margin-bottom: 12px;
    }
    .preview-card .preview-info .current-visibility {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }
    .current-visibility.public { background: #dcfce7; color: #166534; }
    .current-visibility.group { background: #dbeafe; color: #1e40af; }
    .current-visibility.teacher { background: #fce7f3; color: #9d174d; }
    .current-visibility.class { background: #fef3c7; color: #92400e; }
    .current-visibility.personal { background: #ede9fe; color: #5b21b6; }
    .current-visibility.grade { background: #e0f2fe; color: #0369a1; }
    .current-visibility.none { background: #f1f5f9; color: #64748b; }

    .quick-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 10px 8px;
        border: 1px solid var(--edit-border);
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
        transition: var(--edit-transition);
        font-size: 11px;
        color: var(--edit-text-light);
        text-decoration: none;
    }
    .quick-action-btn:hover {
        border-color: var(--edit-primary);
        color: var(--edit-primary);
        background: #fefcf7;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.15);
    }
    .quick-action-btn i { font-size: 16px; }

    /* 右側：表單卡片 */
    .form-card {
        background: #fff;
        border-radius: var(--edit-radius);
        box-shadow: var(--edit-shadow);
        border: 1px solid var(--edit-border);
        overflow: hidden;
    }
    .form-card .form-section {
        padding: 22px 26px;
        border-bottom: 1px solid var(--edit-border);
    }
    .form-card .form-section:last-child {
        border-bottom: none;
    }
    .form-card .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: var(--edit-text);
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--edit-primary-light);
    }
    .form-card .section-title .section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        background: var(--edit-primary-light);
        color: var(--edit-primary);
    }
    .form-card .section-title .section-desc {
        font-size: 12px;
        font-weight: 400;
        color: var(--edit-text-light);
        margin-left: auto;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .form-group {
        margin-bottom: 0;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 13px;
        color: var(--edit-text);
    }
    .form-group label .required {
        color: var(--edit-danger);
    }
    .form-group .help-text {
        font-size: 11px;
        color: var(--edit-text-light);
        margin-top: 4px;
        display: block;
        line-height: 1.5;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--edit-border);
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: var(--edit-transition);
        background: #fff;
        color: var(--edit-text);
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--edit-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }
    .char-counter {
        float: right;
        font-size: 11px;
        color: var(--edit-text-light);
        font-weight: 400;
    }
    .char-counter.warning {
        color: var(--edit-danger);
    }

    /* 可見範圍單選題 */
    .visibility-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .visibility-option {
        position: relative;
        cursor: pointer;
        margin: 0;
    }
    .visibility-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    .visibility-option .option-content {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        border: 2px solid var(--edit-border);
        border-radius: 10px;
        background: #fff;
        transition: var(--edit-transition);
        height: 100%;
    }
    .visibility-option:hover .option-content {
        border-color: var(--edit-primary);
        background: #fefcf7;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.1);
    }
    .visibility-option input[type="radio"]:checked + .option-content {
        border-color: var(--edit-primary);
        background: #fefcf7;
        box-shadow: 0 0 0 4px rgba(232, 138, 42, 0.12);
    }
    .visibility-option input[type="radio"]:checked + .option-content::before {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--edit-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 2px 8px rgba(232, 138, 42, 0.4);
    }
    .visibility-option .option-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .visibility-option .option-text {
        flex: 1;
    }
    .visibility-option .option-title {
        font-weight: 700;
        font-size: 14px;
        color: var(--edit-text);
        margin-bottom: 2px;
    }
    .visibility-option .option-desc {
        font-size: 12px;
        color: var(--edit-text-light);
        line-height: 1.4;
    }

    /* 條件式欄位 */
    .conditional-field {
        margin-top: 16px;
        padding: 16px 18px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px dashed var(--edit-border);
        animation: slideDown 0.3s ease;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 班別快速按鈕 */
    .class-quick-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }
    .btn-class {
        padding: 5px 14px;
        font-size: 12px;
        border-radius: 20px;
        border: 1px solid var(--edit-border);
        background: #fff;
        cursor: pointer;
        transition: var(--edit-transition);
        color: var(--edit-text-light);
        font-weight: 500;
    }
    .btn-class:hover {
        border-color: var(--edit-primary);
        color: var(--edit-primary);
        background: #fefcf7;
        transform: translateY(-1px);
    }
    .btn-class.active {
        background: var(--edit-primary);
        border-color: var(--edit-primary);
        color: #fff;
    }
    .btn-class.clear {
        color: var(--edit-danger);
        border-color: #fecaca;
    }
    .btn-class.clear:hover {
        background: #fef2f2;
        border-color: var(--edit-danger);
    }

    /* 規格全選工具列 */
    .spec-toolbar {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
        align-items: center;
        padding: 10px 14px;
        background: var(--edit-bg);
        border-radius: 8px;
        border: 1px solid var(--edit-border);
    }
    .spec-toolbar .spec-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .spec-toolbar .btn-spec-action {
        padding: 4px 12px;
        font-size: 12px;
        border-radius: 6px;
        border: 1px solid var(--edit-border);
        background: #fff;
        color: var(--edit-text-light);
        cursor: pointer;
        transition: var(--edit-transition);
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .spec-toolbar .btn-spec-action:hover {
        border-color: var(--edit-primary);
        color: var(--edit-primary);
        background: #fefcf7;
    }
    .spec-toolbar .spec-count {
        margin-left: auto;
        font-size: 12px;
        color: var(--edit-text-light);
        padding: 3px 10px;
        background: #fff;
        border-radius: 20px;
        border: 1px solid var(--edit-border);
    }
    .spec-toolbar .spec-count strong {
        color: var(--edit-primary);
        font-weight: 700;
    }

    /* 規格選項 */
    .spec-checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 8px;
    }
    .spec-checkbox-grid label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 13px;
        cursor: pointer;
        padding: 10px 14px;
        border: 1.5px solid var(--edit-border);
        border-radius: 8px;
        transition: var(--edit-transition);
        background: #fff;
        color: var(--edit-text);
    }
    .spec-checkbox-grid label:hover {
        border-color: var(--edit-primary);
        background: #fefcf7;
    }
    .spec-checkbox-grid label.checked {
        border-color: var(--edit-primary);
        background: #fefcf7;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.06);
    }
    .spec-checkbox-grid label.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .spec-checkbox-grid label input[type="checkbox"] {
        width: 16px;
        height: 16px;
        cursor: pointer;
        accent-color: var(--edit-primary);
        flex-shrink: 0;
    }
    .spec-checkbox-grid label .spec-name { flex: 1; }
    .spec-checkbox-grid label .spec-size {
        font-size: 10px;
        padding: 1px 8px;
        border-radius: 10px;
        background: var(--edit-bg);
        color: var(--edit-text-light);
    }
    .spec-checkbox-grid label .spec-price {
        color: var(--edit-primary);
        font-weight: 700;
        font-size: 12px;
    }

    /* 套餐設定 */
    .package-options {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        padding: 12px 16px;
        background: var(--edit-bg);
        border-radius: 8px;
        align-items: center;
    }
    .package-options label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 13px;
        cursor: pointer;
        margin: 0;
    }
    .package-options input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--edit-primary);
        cursor: pointer;
    }
    .package-options input[type="number"] {
        width: 70px;
        padding: 6px 10px;
        border: 1.5px solid var(--edit-border);
        border-radius: 6px;
        font-size: 13px;
        text-align: center;
    }

    /* 表單操作按鈕 */
    .form-actions {
        display: flex;
        gap: 12px;
        padding: 20px 26px;
        background: var(--edit-bg);
        border-top: 1px solid var(--edit-border);
        flex-wrap: wrap;
    }
    .form-actions .btn {
        padding: 11px 28px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--edit-transition);
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    .btn-save {
        background: linear-gradient(135deg, var(--edit-primary), #d17a1e);
        color: #fff;
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.25);
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(232, 138, 42, 0.35);
    }
    .btn-save:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    .btn-cancel {
        background: #fff;
        color: var(--edit-text-light);
        border: 1.5px solid var(--edit-border);
    }
    .btn-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: var(--edit-text);
    }

    /* Toast */
    .toast-modern {
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 14px 24px;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        z-index: 99999;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        animation: slideUp 0.4s ease;
        max-width: 420px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
    }
    .toast-modern i { font-size: 20px; }
    .toast-modern.success { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .toast-modern.error { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .toast-modern.warning { background: linear-gradient(135deg, #f59e0b, #d97706); color: #333; }
    .toast-modern.info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 學生查詢結果 */
    .student-search-result {
        margin-top: 10px;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        display: none;
    }
    .student-search-result.show { display: block; }
    .student-search-result.success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }
    .student-search-result.error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    @media (max-width: 992px) {
        .edit-wrapper { grid-template-columns: 1fr; }
        .preview-card { position: relative; top: 0; }
        .preview-card .preview-image { aspect-ratio: 16/9; max-height: 300px; }
        .form-grid { grid-template-columns: 1fr; }
        .visibility-options { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .form-card .form-section { padding: 18px 20px; }
        .form-actions { padding: 16px 20px; flex-direction: column; }
        .form-actions .btn { width: 100%; justify-content: center; }
        .spec-checkbox-grid { grid-template-columns: 1fr; }
        .toast-modern { bottom: 16px; right: 16px; left: 16px; max-width: none; font-size: 13px; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<?php
// ============================================================
// 計算當前可見範圍（未設定時不預選）
// ============================================================
$currentVisibility = '';
if (!empty($photo['is_personal_photo'])) {
    $currentVisibility = 'personal';
} elseif (!empty($photo['is_public'])) {
    $currentVisibility = 'public';
} elseif (!empty($photo['is_class_photo'])) {
    $currentVisibility = 'class';
} elseif (!empty($photo['is_group_photo'])) {
    $currentVisibility = 'grade';
} elseif (!empty($photo['is_teacher_photo'])) {
    $currentVisibility = 'teacher';
}

$visibilityLabels = [
    'public'     => ['label' => '所有人', 'icon' => 'fa-globe', 'color' => '#166534'],
    'teacher'    => ['label' => '只有老師', 'icon' => 'fa-chalkboard-teacher', 'color' => '#9d174d'],
    'class'      => ['label' => '班相', 'icon' => 'fa-graduation-cap', 'color' => '#92400e'],
    'grade'      => ['label' => '級相', 'icon' => 'fa-school', 'color' => '#0369a1'],
    'personal'   => ['label' => '只有本人', 'icon' => 'fa-user', 'color' => '#5b21b6'],
    ''           => ['label' => '未設定', 'icon' => 'fa-question-circle', 'color' => '#64748b'],
];
$currentLabel = $visibilityLabels[$currentVisibility] ?? $visibilityLabels[''];

// ============================================================
// 組合現有班別字串（給 class_names_input 用）
// ============================================================
$existingClassNames = [];
if (!empty($photo['class_name']) && empty($photo['is_group_photo'])) {
    $existingClassNames = array_map('trim', explode(',', $photo['class_name']));
}
if (!empty($photo['restricted_to']) && empty($photo['is_group_photo'])) {
    $restricted = array_map('trim', explode(',', $photo['restricted_to']));
    $existingClassNames = array_unique(array_merge($existingClassNames, $restricted));
}
$existingClassNames = array_values(array_filter($existingClassNames));
$classNamesValue = implode(',', $existingClassNames);

// 級相：該年級學生及老師都可看
$photoModelForGrade = model('App\Models\PhotoModel');
$gradeOptions = $photoModelForGrade->buildGradeOptions($class_options ?? []);
$currentGrades = !empty($photo['is_group_photo']) ? $photoModelForGrade->listGradeLevels($photo) : [];
$gradeLevelsValue = implode(',', $currentGrades);
$currentGrade = implode('、', array_map(function ($g) {
    return $g . '年級';
}, $currentGrades));

// ✅ 基本資訊區顯示
$mainClassName = !empty($photo['is_group_photo'])
    ? ($currentGrade !== '' ? $currentGrade : ($photo['class_name'] ?? ''))
    : $classNamesValue;

// ============================================================
// 取得對應學生資訊（個人相片用）
// ============================================================
$personal_student = null;
if (!empty($photo['personal_student_id'])) {
    $studentModel = model('App\Models\StudentModel');
    $personal_student = $studentModel->find($photo['personal_student_id']);
}
?>

<div class="edit-wrapper">
    <!-- ============================================================
        左側：預覽卡片
    ============================================================ -->
    <div class="preview-card">
        <div class="preview-image">
            <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                 alt="<?= esc($photo['title'] ?? $photo['photo_no']) ?>"
                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
            <span class="preview-badge">
                <i class="fas fa-image"></i> 預覽圖
            </span>
        </div>
        <div class="preview-info">
            <div class="filename">
                <i class="fas fa-file-image"></i> <?= esc($photo['filename']) ?>
            </div>
            
            <span class="current-visibility <?= $currentVisibility !== '' ? $currentVisibility : 'none' ?>">
                <i class="fas <?= $currentLabel['icon'] ?>"></i> 
                <?= $currentLabel['label'] ?>
            </span>
            
            <div class="quick-actions" style="margin-top:12px;">
                <a href="<?= base_url('admin/photos') ?>" class="quick-action-btn">
                    <i class="fas fa-arrow-left"></i>
                    返回列表
                </a>
                <a href="<?= base_url('uploads/photos/' . $photo['filename']) ?>" 
                   target="_blank" class="quick-action-btn">
                    <i class="fas fa-expand"></i>
                    查看原圖
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================================
        右側：表單卡片
    ============================================================ -->
    <div class="form-card">
        <form action="<?= base_url('admin/photos/update/' . $photo['id']) ?>" method="post" id="editForm">
            <?= csrf_field() ?>

            <!-- 基本資訊 -->
            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon"><i class="fas fa-info-circle"></i></span>
                    基本資訊
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>學校 <span class="required">*</span></label>
                        <select name="school_id" required>
                            <option value="">-- 請選擇學校 --</option>
                            <?php foreach ($schools as $id => $name): ?>
                            <option value="<?= $id ?>" <?= $photo['school_id'] == $id ? 'selected' : '' ?>>
                                <?= esc($name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>學年 <span class="required">*</span></label>
                        <select name="academic_year_id" required>
                            <option value="">-- 選擇學年 --</option>
                            <?php foreach ($academic_years as $year): ?>
                            <option value="<?= $year['id'] ?>" <?= ($photo['academic_year_id'] ?? 0) == $year['id'] ? 'selected' : '' ?>>
                                <?= esc($year['name']) ?>
                                <?= $year['is_current'] ? ' (當前)' : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>相片編號 <span class="required">*</span></label>
                        <input type="text" name="photo_no" value="<?= esc($photo['photo_no']) ?>" required>
                        <span class="help-text">建議使用有意義的編號以便識別</span>
                    </div>
                    
                    <div class="form-group">
                        <label>班別</label>
                        <input type="text" 
                               name="class_name" 
                               id="classNameInput"
                               value="<?= esc($mainClassName) ?>" 
                               placeholder="如: 1A (留空表示全校)">
                        <span class="help-text">
                            <i class="fas fa-info-circle"></i>
                            快速設定主班別；如需多班別，請在下方「班級相片」欄位輸入
                        </span>
                    </div>
                </div>
            </div>

            <!-- 相片資訊 -->
            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon"><i class="fas fa-tag"></i></span>
                    相片資訊
                </div>
                
                <div class="form-group" style="margin-bottom:16px;">
                    <label>標題 <span class="char-counter" id="titleCounter">0/200</span></label>
                    <input type="text" name="title" id="titleInput" value="<?= esc($photo['title']) ?>" 
                           placeholder="相片標題" maxlength="200">
                </div>
                
                <div class="form-group">
                    <label>描述 <span class="char-counter" id="descCounter">0/500</span></label>
                    <textarea name="description" id="descInput" rows="3" 
                              placeholder="相片描述" maxlength="500"><?= esc($photo['description']) ?></textarea>
                </div>
            </div>

            <!-- ✅ 誰可以看到這張相片？（4 個選項） -->
            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon"><i class="fas fa-eye"></i></span>
                    誰可以看到這張相片？
                    <span class="section-desc">只能選擇一個選項</span>
                </div>
                
                <div class="visibility-options">
                    <!-- 1. 所有人 -->
                    <label class="visibility-option">
                        <input type="radio" name="visibility" value="public" 
                               <?= $currentVisibility === 'public' ? 'checked' : '' ?>>
                        <div class="option-content">
                            <div class="option-icon" style="background:#dcfce7; color:#166534;">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-title">所有人</div>
                                <div class="option-desc">任何登入的學生和老師都可以看到</div>
                            </div>
                        </div>
                    </label>


                    <!-- 3. 只有老師 -->
                    <label class="visibility-option">
                        <input type="radio" name="visibility" value="teacher"
                               <?= $currentVisibility === 'teacher' ? 'checked' : '' ?>>
                        <div class="option-content">
                            <div class="option-icon" style="background:#fce7f3; color:#9d174d;">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-title">只有老師</div>
                                <div class="option-desc">僅限老師身份的帳號可以看到</div>
                            </div>
                        </div>
                    </label>

                    <!-- 4. 班級相片 -->
                    <label class="visibility-option">
                        <input type="radio" name="visibility" value="class"
                               <?= $currentVisibility === 'class' ? 'checked' : '' ?>>
                        <div class="option-content">
                            <div class="option-icon" style="background:#fef3c7; color:#92400e;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-title">班相</div>
                                <div class="option-desc">
                                    指定一個或多個班級（如 1A、1A,1B）；該班學生及老師可看
                                </div>
                            </div>
                        </div>
                    </label>
                    <!-- 4.5 級相 -->
                    <label class="visibility-option">
                        <input type="radio" name="visibility" value="grade"
                               <?= $currentVisibility === 'grade' ? 'checked' : '' ?>>
                        <div class="option-content">
                            <div class="option-icon" style="background:#e0f2fe; color:#0369a1;">
                                <i class="fas fa-school"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-title">級相</div>
                                <div class="option-desc">
                                    該年級學生及老師都可看（1 → 1A/1B/1C）
                                </div>
                            </div>
                        </div>
                    </label>
                    <!-- 5. 只有本人 -->
                    <label class="visibility-option">
                        <input type="radio" name="visibility" value="personal"
                               <?= $currentVisibility === 'personal' ? 'checked' : '' ?>>
                        <div class="option-content">
                            <div class="option-icon" style="background:#ede9fe; color:#5b21b6;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-title">只有本人（個人相片）</div>
                                <div class="option-desc">只有指定的學生本人可以看到</div>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- ✅ 條件式欄位：班級相片（多班別） -->
                <div class="conditional-field" id="classField"
                     style="<?= $currentVisibility === 'class' ? '' : 'display:none;' ?>">
                    <label style="display:block; font-weight:600; margin-bottom:8px; font-size:13px;">
                        指定班級 <span class="required" style="color:#ef4444;">*</span>
                        <span style="font-size:11px; color:#64748b; font-weight:400;">
                            （多個班別用逗號分隔）
                        </span>
                    </label>
                    <input type="text" 
                           name="class_names_input" 
                           id="classNamesInput"
                           value="<?= esc($classNamesValue) ?>"
                           placeholder="例如：1A,1B,1C">
                    
                    <?php if (!empty($class_options)): ?>
                    <div class="class-quick-buttons">
                        <?php foreach ($class_options as $cls): ?>
                        <button type="button" class="btn-class add-class" data-class="<?= esc($cls) ?>">
                            <?= esc($cls) ?>
                        </button>
                        <?php endforeach; ?>
                        <button type="button" class="btn-class clear" id="clear-class">
                            <i class="fas fa-times"></i> 清空
                        </button>
                    </div>
                    <?php endif; ?>
                    
                    <span class="help-text" style="display:block; margin-top:8px; font-size:11px; color:#64748b;">
                        <i class="fas fa-info-circle"></i> 
                        可點擊上方按鈕快速加入班別，或直接輸入（逗號分隔）
                    </span>
                </div>

                <!-- ✅ 條件式欄位：級相（年級） -->
                <div class="conditional-field" id="gradeField"
                     style="<?= $currentVisibility === 'grade' ? '' : 'display:none;' ?>">
                    <label style="display:block; font-weight:600; margin-bottom:8px; font-size:13px;">
                        指定年級 <span class="required" style="color:#ef4444;">*</span>
                        <span style="font-size:11px; color:#64748b; font-weight:400;">
                            （可多選；老師會一併看到）
                        </span>
                    </label>
                    <input type="hidden" name="grade_level" id="gradeLevelsInput" value="<?= esc($gradeLevelsValue) ?>">
                    <div class="class-quick-buttons" id="gradeQuickButtons">
                        <?php foreach ($gradeOptions as $g): ?>
                        <button type="button" class="btn-class add-grade" data-grade="<?= esc($g) ?>">
                            <?= esc($g) ?> 年級
                        </button>
                        <?php endforeach; ?>
                        <button type="button" class="btn-class clear" id="clear-grades">
                            <i class="fas fa-times"></i> 清空
                        </button>
                    </div>
                    <?php if (empty($gradeOptions)): ?>
                    <div class="help-text" style="margin-top:8px; font-size:12px; color:#b45309;">
                        <i class="fas fa-exclamation-triangle"></i>
                        尚未有班別資料，可手動輸入年級（逗號分隔，例如 1,2）：
                        <input type="text" id="gradeLevelManual" value="<?= esc(implode(',', $currentGrades)) ?>"
                               placeholder="例如：1,2"
                               style="width:120px; margin-left:6px; padding:6px 8px; border:1.5px solid #e2e8f0; border-radius:6px;">
                    </div>
                    <?php endif; ?>
                </div>

                <!-- ✅ 條件式欄位：個人相片 -->
                <div class="conditional-field" id="personalField"
                     style="<?= $currentVisibility === 'personal' ? '' : 'display:none;' ?>">
                    <label style="display:block; font-weight:600; margin-bottom:8px; font-size:13px;">
                        對應學生 <span class="required" style="color:#ef4444;">*</span>
                    </label>
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr auto; gap:10px; align-items:end;">
                        <div>
                            <label style="font-size:12px; color:#64748b; font-weight:400; margin-bottom:4px; display:block;">班別</label>
                            
                            <input type="text" id="personalClass" 
                                   value="<?= esc($personal_student['class_name'] ?? '') ?: esc($photo['class_name'] ?? '') ?>"
                                   placeholder="如：2A" 
                                   style="width:100%; padding:8px 12px; border:1.5px solid #e2e8f0; border-radius:6px; font-size:13px;">
                        </div>
                        <div>
                            <label style="font-size:12px; color:#64748b; font-weight:400; margin-bottom:4px; display:block;">學號</label>
                            <input type="text" id="personalNo" 
                                    value="<?= esc(($personal_student['student_no'] ?? null) ?? '') ?>"
                                   placeholder="如：12"
                                   style="width:100%; padding:8px 12px; border:1.5px solid #e2e8f0; border-radius:6px; font-size:13px;">
                        </div>
                        <button type="button" class="btn-class" onclick="searchStudent()" style="padding:8px 16px;">
                            <i class="fas fa-search"></i> 查詢
                        </button>
                    </div>
                    
                    <input type="hidden" name="personal_student_id" id="personal_studentId" 
                           value="<?= esc($photo['personal_student_id'] ?? '') ?>">
                    
                    <div class="student-search-result <?= !empty($personal_student) ? 'show success' : '' ?>" id="studentResult">
                        <?php if (!empty($personal_student)): ?>
                        <i class="fas fa-check-circle"></i> 已對應：<strong><?= esc($personal_student['name']) ?>（<?= esc($personal_student['class_name']) ?> 班 <?= esc($personal_student['student_no']) ?> 號）</strong>
                        <?php endif; ?>
                    </div>
                    
                    <span class="help-text" style="display:block; margin-top:8px; font-size:11px; color:#64748b;">
                        <i class="fas fa-info-circle"></i> 
                        輸入班別和學號後點「查詢」，系統會自動對應學生
                    </span>
                </div>
            </div>

            <!-- 可用規格 -->
            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon"><i class="fas fa-tags"></i></span>
                    可用規格
                    <span class="section-desc">勾選此相片可用的規格</span>
                </div>
                
                <div class="spec-toolbar">
                    <div class="spec-actions">
                        <button type="button" class="btn-spec-action" onclick="selectAllSpecs()">
                            <i class="fas fa-check-double"></i> 全選
                        </button>
                        <button type="button" class="btn-spec-action" onclick="deselectAllSpecs()">
                            <i class="fas fa-times"></i> 取消全選
                        </button>
                        <button type="button" class="btn-spec-action" onclick="invertSpecs()">
                            <i class="fas fa-exchange-alt"></i> 反選
                        </button>
                    </div>
                    <span class="spec-count">
                        已選 <strong id="specSelectedCount">0</strong> / <span id="specTotalCount">0</span>
                    </span>
                </div>
                <div id="specEmptyWarn" style="display:none; margin-bottom:12px; padding:10px 12px; border:1px solid #fdba74; background:#fff7ed; border-radius:8px; color:#9a3412; font-size:13px;">
                    <i class="fas fa-exclamation-triangle"></i> 這張相片未選擇任何規格，家長打開後沒有規格可選。
                </div>
                
                <div class="spec-checkbox-grid" id="specGrid">
                    <?php foreach ($all_specs as $spec): ?>
                    <?php $isChecked = in_array($spec['id'], $photo_specs ?? []); ?>
                    <label class="<?= $isChecked ? 'checked' : '' ?> <?= !$spec['is_active'] ? 'disabled' : '' ?>">
                        <input type="checkbox" name="specs[]" value="<?= $spec['id'] ?>" 
                               class="spec-checkbox"
                               <?= $isChecked ? 'checked' : '' ?>
                               <?= !$spec['is_active'] ? 'disabled' : '' ?>>
                        <span class="spec-name"><?= esc($spec['name']) ?></span>
                        <span class="spec-size"><?= esc($spec['size']) ?></span>
                        <span class="spec-price">$<?= number_format($spec['price'], 2) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 套餐與排序 -->
            <div class="form-section">
                <div class="section-title">
                    <span class="section-icon"><i class="fas fa-gift"></i></span>
                    套餐與排序
                </div>
                
                <div class="form-group">
                    <label>所屬套餐</label>
                    <select name="package_id">
                        <option value="0">未歸屬套餐（按單張計價）</option>
                        <?php foreach ($packages ?? [] as $package): ?>
                            <?php $selectedPackage = (int) ($current_package_id ?? 0) === (int) $package['id']; ?>
                            <option value="<?= (int) $package['id'] ?>" <?= $selectedPackage ? 'selected' : '' ?>>
                                <?= esc($package['name']) ?>（<?= (int) $package['photo_limit'] ?> 張 ·
                                $<?= number_format((float) $package['price'], 2) ?>）
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="help-text">在這裡指定所屬套餐。一張相片只屬一個套餐；套餐管理只顯示縮圖，不會在那邊改相片歸屬。</span>
                </div>

                <div class="form-group">
                    <label>顯示排序</label>
                    <input type="number" name="sort_order" value="<?= $photo['sort_order'] ?? 0 ?>" min="0" style="max-width:120px;">
                    <span class="help-text">數字越小越靠前顯示</span>
                </div>
            </div>

            <!-- 操作按鈕 -->
            <div class="form-actions">
                <button type="submit" class="btn btn-save" id="saveBtn">
                    <i class="fas fa-save"></i>
                    <span id="saveBtnText">儲存變更</span>
                </button>
                <a href="<?= base_url('admin/photos') ?>" class="btn btn-cancel">
                    <i class="fas fa-times"></i> 取消
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ============================================================
    // 0. 雙向同步防護旗標
    // ============================================================
    let isSyncingClass = false;

    const classNameInput   = document.getElementById('classNameInput');
    const classNamesInput  = document.getElementById('classNamesInput');

    // ============================================================
    // 1. 可見範圍切換
    // ============================================================
    function updateVisibilityFields() {
        const selected = document.querySelector('input[name="visibility"]:checked');
        const classField = document.getElementById('classField');
        const gradeField = document.getElementById('gradeField');
        const personalField = document.getElementById('personalField');
        
        if (classField) classField.style.display = 'none';
        if (gradeField) gradeField.style.display = 'none';
        if (personalField) personalField.style.display = 'none';
        
        if (selected) {
            if (selected.value === 'class' && classField) {
                classField.style.display = 'block';
            } else if (selected.value === 'grade' && gradeField) {
                gradeField.style.display = 'block';
            } else if (selected.value === 'personal' && personalField) {
                personalField.style.display = 'block';
            }
        }
    }
    
    document.querySelectorAll('input[name="visibility"]').forEach(function(radio) {
        radio.addEventListener('change', updateVisibilityFields);
    });
    
    updateVisibilityFields();

    // ============================================================
    // 2. 班別雙向同步（class_name ↔ class_names_input）
    // ============================================================
    if (classNameInput && classNamesInput) {

        // 2.1 class_name → class_names_input
        classNameInput.addEventListener('input', function() {
            if (isSyncingClass) return;
            isSyncingClass = true;

            const mainClass = this.value.trim();

            const currentNames = classNamesInput.value
                .split(',')
                .map(v => v.trim())
                .filter(v => v);

            if (currentNames.length <= 1) {
                // 單班別：直接覆蓋
                classNamesInput.value = mainClass;
            } else {
                // 多班別：只替換第一個，保留其他
                if (mainClass) {
                    currentNames[0] = mainClass;
                    classNamesInput.value = currentNames.join(',');
                } else {
                    currentNames.shift();
                    classNamesInput.value = currentNames.join(',');
                }
            }

            // 更新班別按鈕狀態
            if (typeof updateClassButtonStates === 'function') {
                updateClassButtonStates();
            }

            setTimeout(() => { isSyncingClass = false; }, 0);
        });

        // 2.2 class_names_input → class_name（只取第一個）
        classNamesInput.addEventListener('input', function() {
            if (isSyncingClass) return;
            isSyncingClass = true;

            const names = this.value
                .split(',')
                .map(v => v.trim())
                .filter(v => v);

            classNameInput.value = names[0] || '';

            setTimeout(() => { isSyncingClass = false; }, 0);
        });
    }

    // ============================================================
    // 3. 查詢學生（個人相片用）
    // ============================================================
    window.searchStudent = function() {
        const classInput = document.getElementById('personalClass')?.value.trim() || '';
        const noInput = document.getElementById('personalNo')?.value.trim() || '';
        const schoolSelect = document.querySelector('select[name="school_id"]');
        const schoolId = schoolSelect ? schoolSelect.value : '';
        const resultEl = document.getElementById('studentResult');
        
        if (!resultEl) {
            console.error('找不到 studentResult 元素');
            return;
        }
        
        if (!classInput || !noInput) {
            resultEl.className = 'student-search-result show error';
            resultEl.innerHTML = '<i class="fas fa-times-circle"></i> 請輸入班別和學號';
            return;
        }
        
        if (!schoolId) {
            resultEl.className = 'student-search-result show error';
            resultEl.innerHTML = '<i class="fas fa-times-circle"></i> 請先選擇學校';
            return;
        }
        
        resultEl.className = 'student-search-result show';
        resultEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 查詢中...';
        
        const formData = new FormData();
        formData.append('class', classInput);
        formData.append('student_no', noInput);
        formData.append('school_id', schoolId);
        const yearSelect = document.querySelector('select[name="academic_year_id"]');
        if (yearSelect && yearSelect.value) {
            formData.append('academic_year_id', yearSelect.value);
        }
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        fetch('<?= base_url("admin/photos/search-student") ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(async response => {
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await response.text();
                console.error('非 JSON 回應:', text);
                throw new Error('伺服器回傳非 JSON 格式，請查看 Log');
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success && data.data) {
                const studentIdEl = document.getElementById('personal_studentId');
                if (studentIdEl) {
                    studentIdEl.value = data.data.student_id;
                }
                resultEl.className = 'student-search-result show success';
                resultEl.innerHTML = `<i class="fas fa-check-circle"></i> 
                    已對應：<strong>${data.data.student_name}</strong>
                    （${data.data.class_name} 班 ${data.data.student_no} 號）`;
                toast('success', data.message || '查詢成功');
            } else {
                const studentIdEl = document.getElementById('personal_studentId');
                if (studentIdEl) {
                    studentIdEl.value = '';
                }
                resultEl.className = 'student-search-result show error';
                resultEl.innerHTML = `<i class="fas fa-times-circle"></i> ${data?.message || '查詢失敗'}`;
                toast('error', data?.message || '查詢失敗');
            }
        })
        .catch(error => {
            console.error('searchStudent error:', error);
            resultEl.className = 'student-search-result show error';
            resultEl.innerHTML = `<i class="fas fa-times-circle"></i> 查詢失敗：${error.message}`;
            toast('error', '查詢失敗，請查看 Console');
        });
    };

    // ============================================================
    // 4. 快速添加班別（含同步）
    // ============================================================
    document.querySelectorAll('.add-class').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = classNamesInput;
            var value = this.dataset.class;
            var current = input.value || '';
            
            var values = current ? current.split(',').map(v => v.trim()).filter(v => v) : [];
            if (!values.includes(value)) {
                values.push(value);
            } else {
                values = values.filter(v => v !== value);
            }
            input.value = values.join(',');
            
            // 同步到 class_name
            if (classNameInput && !isSyncingClass) {
                isSyncingClass = true;
                classNameInput.value = values[0] || '';
                setTimeout(() => { isSyncingClass = false; }, 0);
            }
            
            updateClassButtonStates();
        });
    });
    
    function updateClassButtonStates() {
        var input = classNamesInput;
        if (!input) return;
        
        var values = (input.value || '').split(',').map(v => v.trim()).filter(v => v);
        
        document.querySelectorAll('.add-class').forEach(function(btn) {
            btn.classList.toggle('active', values.includes(btn.dataset.class));
        });
    }
    
    document.getElementById('clear-class')?.addEventListener('click', function() {
        if (classNamesInput) classNamesInput.value = '';
        
        if (classNameInput && !isSyncingClass) {
            isSyncingClass = true;
            classNameInput.value = '';
            setTimeout(() => { isSyncingClass = false; }, 0);
        }
        
        updateClassButtonStates();
    });

    function gradeValues() {
        const input = document.getElementById('gradeLevelsInput');
        return input && input.value ? input.value.split(',').map(v => v.trim()).filter(Boolean) : [];
    }

    function setGradeValues(values) {
        const input = document.getElementById('gradeLevelsInput');
        if (input) input.value = values.join(',');
        document.querySelectorAll('.add-grade').forEach(function(btn) {
            btn.classList.toggle('active', values.includes(btn.dataset.grade));
        });
    }

    document.querySelectorAll('.add-grade').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const value = this.dataset.grade;
            let values = gradeValues();
            if (values.includes(value)) {
                values = values.filter(v => v !== value);
            } else {
                values.push(value);
            }
            setGradeValues(values);
        });
    });

    document.getElementById('clear-grades')?.addEventListener('click', function() {
        setGradeValues([]);
        const manual = document.getElementById('gradeLevelManual');
        if (manual) manual.value = '';
    });

    setGradeValues(gradeValues());
    
    updateClassButtonStates();

    // ============================================================
    // 5. 規格全選功能
    // ============================================================
    function getSpecCheckboxes() {
        return document.querySelectorAll('.spec-checkbox');
    }
    
    function updateSpecCount() {
        const checkboxes = getSpecCheckboxes();
        const checked = document.querySelectorAll('.spec-checkbox:checked').length;
        const total = checkboxes.length;
        
        document.getElementById('specSelectedCount').textContent = checked;
        document.getElementById('specTotalCount').textContent = total;
        const specEmptyWarn = document.getElementById('specEmptyWarn');
        if (specEmptyWarn) specEmptyWarn.style.display = checked === 0 ? 'block' : 'none';
        
        checkboxes.forEach(cb => {
            const label = cb.closest('label');
            if (label) label.classList.toggle('checked', cb.checked);
        });
    }
    
    window.selectAllSpecs = function() {
        const checkboxes = getSpecCheckboxes();
        checkboxes.forEach(cb => { if (!cb.disabled) cb.checked = true; });
        updateSpecCount();
        toast('info', `已全選 ${checkboxes.length} 個規格`);
    };
    
    window.deselectAllSpecs = function() {
        getSpecCheckboxes().forEach(cb => cb.checked = false);
        updateSpecCount();
        toast('info', '已取消全選');
    };
    
    window.invertSpecs = function() {
        const checkboxes = getSpecCheckboxes();
        let inverted = 0;
        checkboxes.forEach(cb => {
            if (!cb.disabled) {
                cb.checked = !cb.checked;
                if (cb.checked) inverted++;
            }
        });
        updateSpecCount();
        toast('info', `已反選，目前選中 ${inverted} 個`);
    };
    
    document.querySelectorAll('.spec-checkbox').forEach(cb => {
        cb.addEventListener('change', updateSpecCount);
    });
    
    updateSpecCount();

    // ============================================================
    // 6. 字數統計
    // ============================================================
    function updateCharCounter(inputId, counterId, maxLength) {
        const input = document.getElementById(inputId);
        const counter = document.getElementById(counterId);
        if (!input || !counter) return;
        
        function update() {
            const len = input.value.length;
            counter.textContent = `${len}/${maxLength}`;
            counter.classList.toggle('warning', len > maxLength * 0.9);
        }
        
        input.addEventListener('input', update);
        update();
    }
    
    updateCharCounter('titleInput', 'titleCounter', 200);
    updateCharCounter('descInput', 'descCounter', 500);

    // ============================================================
    // 7. 自動大寫
    // ============================================================
    var photoNoInput = document.querySelector('input[name="photo_no"]');
    if (photoNoInput) {
        photoNoInput.addEventListener('blur', function() {
            this.value = this.value.trim().toUpperCase();
        });
    }

    // ============================================================
    // 8. 表單提交驗證
    // ============================================================
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('saveBtn');
        const btnText = document.getElementById('saveBtnText');
        
        if (document.querySelectorAll('.spec-checkbox:checked').length === 0) {
            if (!confirm('這張相片未選擇任何規格，家長將沒有規格可選。仍要儲存？')) {
                e.preventDefault();
                return false;
            }
        }

        const visibility = document.querySelector('input[name="visibility"]:checked')?.value;
        
        // 驗證：班相必須有班別
        if (visibility === 'class') {
            const classNames = classNamesInput?.value.trim() || '';
            const fallbackName = classNameInput?.value.trim() || '';
            
            if (!classNames && !fallbackName) {
                e.preventDefault();
                toast('warning', '⚠️ 請填寫指定班級');
                return false;
            }
        }

        // 驗證：級相必須有年級
        if (visibility === 'grade') {
            const gradeInput = document.getElementById('gradeLevelsInput');
            const gradeManual = document.getElementById('gradeLevelManual');
            if (gradeManual && gradeInput) {
                const manual = gradeManual.value.trim();
                if (manual) {
                    const current = gradeInput.value ? gradeInput.value.split(',').map(v => v.trim()).filter(Boolean) : [];
                    manual.split(',').map(v => v.trim()).filter(Boolean).forEach(v => {
                        if (!current.includes(v)) current.push(v);
                    });
                    gradeInput.value = current.join(',');
                }
            }
            const raw = (gradeInput?.value || '').split(',').map(v => v.trim()).filter(Boolean);
            const hasGrade = raw.some(v => /^(?:K\d+|\d{1,2})$/i.test(v));
            if (!hasGrade) {
                e.preventDefault();
                toast('warning', '⚠️ 請至少選擇一個年級');
                return false;
            }
        }
        
        // 驗證：個人相片必須有對應學生
        if (visibility === 'personal') {
            const studentId = document.getElementById('personal_studentId').value.trim();
            if (!studentId) {
                e.preventDefault();
                toast('warning', '⚠️ 請先查詢並對應學生');
                return false;
            }
        }
        
        btn.disabled = true;
        btnText.textContent = '儲存中...';
        btn.querySelector('i').className = 'fas fa-spinner fa-spin';
    });

    // ============================================================
    // 9. Toast
    // ============================================================
    function toast(type, msg) {
        document.querySelectorAll('.toast-modern').forEach(el => el.remove());
        
        const el = document.createElement('div');
        el.className = 'toast-modern ' + type;
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        el.innerHTML = '<i class="fas ' + (icons[type] || 'fa-info-circle') + '"></i> ' + msg;
        document.body.appendChild(el);
        
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(10px)';
            el.style.transition = 'all 0.3s';
            setTimeout(() => el.remove(), 400);
        }, 3000);
        
        el.onclick = () => el.remove();
    }
    window.toast = toast;

    // ============================================================
    // 10. 快捷鍵
    // ============================================================
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            document.getElementById('editForm').submit();
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
            const active = document.activeElement;
            if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT')) {
                return;
            }
            e.preventDefault();
            selectAllSpecs();
        }
    });

    console.log('✅ 編輯相片頁面已初始化（含雙向同步）');
});
</script>
<?= $this->endSection() ?>