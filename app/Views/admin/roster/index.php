<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       核心樣式
    ============================================================ */
    .teacher-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 25px;
        border: 2px solid #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .teacher-section:hover {
        border-color: #ffc107;
        box-shadow: 0 4px 16px rgba(255, 193, 7, 0.15);
    }
    .teacher-section .section-title {
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        color: #1a1a2e;
    }
    .teacher-section .section-title .badge {
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 20px;
    }
    .teacher-section .teacher-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        min-height: 32px;
    }
    
    .teacher-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fff3cd;
        color: #856404;
        padding: 3px 14px 3px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid #ffc107;
        transition: all 0.2s ease;
    }
    .teacher-tag:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }
    .teacher-tag .tag-class {
        font-weight: 400;
        color: #856404;
        opacity: 0.7;
        font-size: 11px;
    }
    
    .empty-teachers {
        color: #999;
        font-size: 13px;
        padding: 6px 0;
    }
    
    /* ============================================================
       篩選區域
    ============================================================ */
    .filter-section {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .filter-section .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 12px;
    }
    .filter-section .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .filter-section .form-select,
    .filter-section .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #fff;
    }
    .filter-section .form-select:focus,
    .filter-section .form-control:focus {
        border-color: #e88a2a;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .filter-section .filter-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: flex-end;
    }
    .filter-section .btn {
        border-radius: 8px;
        font-size: 13px;
        padding: 8px 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    .filter-section .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #eef2f6;
    }
    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e88a2a;
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .filter-tag .remove {
        cursor: pointer;
        opacity: 0.8;
        font-size: 14px;
        line-height: 1;
    }
    .filter-tag .remove:hover {
        opacity: 1;
    }
    
    /* ============================================================
       表格
    ============================================================ */
    .table-container {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .table-container .table {
        margin-bottom: 0;
        font-size: 14px;
    }
    .table-container .table thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid #e9ecef;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table-container .table tbody td {
        padding: 10px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        transition: all 0.2s ease;
    }
    .table-container .table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .table-container .table .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        border-color: #ced4da;
    }
    .table-container .table .form-check-input:checked {
        background-color: #e88a2a;
        border-color: #e88a2a;
    }
    
    .student-name {
        font-weight: 600;
        color: #1a1a2e;
    }
    .student-name .teacher-badge-sm {
        display: inline-block;
        background: #ffc107;
        color: #333;
        font-size: 9px;
        padding: 1px 8px;
        border-radius: 10px;
        font-weight: 600;
        margin-left: 6px;
        vertical-align: middle;
    }
    
    .account-code {
        font-family: 'Courier New', monospace;
        background: #f1f3f5;
        padding: 2px 10px;
        border-radius: 4px;
        font-size: 13px;
        color: #495057;
        letter-spacing: 0.5px;
    }
    
    /* ============================================================
       狀態切換按鈕
    ============================================================ */
    .btn-toggle-status {
        padding: 4px 14px;
        font-size: 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .btn-toggle-status.active {
        background: #d4edda;
        color: #155724;
    }
    .btn-toggle-status.active:hover {
        background: #c3e6cb;
    }
    .btn-toggle-status.inactive {
        background: #f8d7da;
        color: #721c24;
    }
    .btn-toggle-status.inactive:hover {
        background: #f5c6cb;
    }
    .btn-toggle-status:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* ============================================================
       老師切換按鈕
    ============================================================ */
    .btn-toggle-teacher {
        padding: 4px 14px;
        font-size: 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .btn-toggle-teacher.set {
        background: #ffc107;
        color: #333;
    }
    .btn-toggle-teacher.set:hover {
        background: #e0a800;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }
    .btn-toggle-teacher.unset {
        background: #e9ecef;
        color: #666;
    }
    .btn-toggle-teacher.unset:hover {
        background: #dee2e6;
        transform: translateY(-1px);
    }
    .btn-toggle-teacher:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* ============================================================
       批量操作
    ============================================================ */
    .batch-actions {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 2px solid #e9ecef;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .batch-actions .label {
        font-size: 14px;
        color: #6c757d;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .batch-actions .btn {
        border-radius: 6px;
        font-size: 13px;
        padding: 6px 16px;
    }
    .batch-actions .selected-count {
        font-size: 13px;
        color: #999;
        margin-left: auto;
        padding: 4px 12px;
        background: #f1f3f5;
        border-radius: 20px;
        font-weight: 500;
        min-width: 80px;
        text-align: center;
    }
    .batch-actions .selected-count.has-selection {
        background: #fff3cd;
        color: #856404;
    }
    
    /* ============================================================
       Toast
    ============================================================ */
    .toast-message {
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 14px 28px;
        border-radius: 10px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        z-index: 99999;
        box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        animation: slideInRight 0.4s ease;
        max-width: 440px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .toast-message.success { background: linear-gradient(135deg, #28a745, #20c997); }
    .toast-message.error { background: linear-gradient(135deg, #dc3545, #e74c3c); }
    .toast-message.warning { background: linear-gradient(135deg, #ffc107, #fd7e14); color: #333; }
    .toast-message.info { background: linear-gradient(135deg, #17a2b8, #0dcaf0); }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    /* ============================================================
       PIN 彈窗
    ============================================================ */
    .pin-dialog-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .pin-dialog {
        background: #fff;
        border-radius: 16px;
        padding: 32px;
        max-width: 480px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: popIn 0.3s ease;
        max-height: 90vh;
        overflow-y: auto;
    }
    .pin-dialog .pin-icon {
        width: 64px;
        height: 64px;
        background: #fef3c7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px;
    }
    .pin-dialog h3 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 6px;
    }
    .pin-dialog .subtitle {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 24px;
    }
    .pin-dialog .pin-box {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: 2px dashed #f59e0b;
    }
    .pin-dialog .pin-box .pin-label {
        font-size: 12px;
        color: #92400e;
        margin-bottom: 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .pin-dialog .pin-box .pin-value {
        font-family: 'Courier New', monospace;
        font-size: 36px;
        font-weight: 700;
        color: #92400e;
        letter-spacing: 6px;
    }
    .pin-dialog .warning-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #991b1b;
        text-align: left;
    }
    .pin-dialog .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .pin-dialog .btn-copy {
        padding: 10px 24px;
        background: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pin-dialog .btn-copy:hover {
        background: #2563eb;
    }
    .pin-dialog .btn-close-dialog {
        padding: 10px 24px;
        background: #fff;
        color: #64748b;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .pin-dialog .btn-close-dialog:hover {
        background: #f8fafc;
    }
    .pin-dialog .bulk-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .pin-dialog .bulk-table thead {
        background: #f8fafc;
    }
    .pin-dialog .bulk-table th {
        padding: 10px 12px;
        text-align: left;
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
    }
    .pin-dialog .bulk-table td {
        padding: 8px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
    }
    .pin-dialog .bulk-table .pin-cell {
        font-family: 'Courier New', monospace;
        font-size: 18px;
        font-weight: 700;
        color: #e88a2a;
        letter-spacing: 2px;
    }
    @keyframes popIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    
    /* ============================================================
       響應式
    ============================================================ */
    @media (max-width: 992px) {
        .filter-section .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        .filter-section .filter-grid {
            grid-template-columns: 1fr;
        }
        .filter-section .filter-actions {
            justify-content: flex-start;
        }
        .table-container .table {
            font-size: 13px;
        }
        .batch-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .batch-actions .selected-count {
            margin-left: 0;
            text-align: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-users" style="color: #e88a2a;"></i> 名冊管理
        <span class="badge bg-secondary ms-2"><?= count($students ?? []) ?> 位學生</span>
    </div>
    
    <!-- ============================================================
        老師列表區塊
    ============================================================ -->
    <div class="teacher-section">
        <div class="section-title">
            <i class="fas fa-chalkboard-teacher" style="color:#ffc107; font-size:18px;"></i>
            老師列表
            <span class="badge bg-warning text-dark"><?= count($teachers ?? []) ?> 位</span>
            <button type="button" class="btn btn-sm btn-outline-primary ms-auto" 
                    onclick="location.href='<?= base_url('admin/roster/teachers') ?>'"
                    style="border-radius:20px; padding:4px 16px;">
                <i class="fas fa-eye"></i> 查看全部
            </button>
        </div>
        <div class="teacher-tags">
            <?php if (!empty($teachers)): ?>
                <?php foreach ($teachers as $teacher): ?>
                    <span class="teacher-tag">
                        <i class="fas fa-user-graduate"></i> 
                        <?= esc($teacher['name']) ?>
                        <?php if (!empty($teacher['class_name'])): ?>
                            <span class="tag-class">(<?= esc($teacher['class_name']) ?>)</span>
                        <?php endif; ?>
                    </span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="empty-teachers">
                    <i class="fas fa-info-circle"></i> 尚未設定任何老師
                </span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- ============================================================
        篩選區域
    ============================================================ -->
    <div class="filter-section">
        <form method="get" action="<?= base_url('admin/roster') ?>" id="filterForm">
            <div class="filter-grid">
                <!-- 學校 -->
                <div>
                    <label class="form-label">學校</label>
                    <select name="school_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- 所有學校 --</option>
                        <?php foreach ($schools as $school): ?>
                        <option value="<?= $school['id'] ?>" <?= ($selected_school ?? 0) == $school['id'] ? 'selected' : '' ?>>
                            <?= esc($school['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- 班別 -->
                <div>
                    <label class="form-label">班別</label>
                    <select name="class" class="form-select" onchange="this.form.submit()">
                        <option value="">-- 所有班別 --</option>
                        <?php foreach ($classes as $cls): ?>
                        <option value="<?= esc($cls['class_name']) ?>" <?= ($selected_class ?? '') == $cls['class_name'] ? 'selected' : '' ?>>
                            <?= esc($cls['class_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- 帳號狀態 -->
                <div>
                    <label class="form-label">帳號狀態</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">-- 全部狀態 --</option>
                        <option value="active" <?= ($selected_status ?? '') == 'active' ? 'selected' : '' ?>>✅ 啟用</option>
                        <option value="inactive" <?= ($selected_status ?? '') == 'inactive' ? 'selected' : '' ?>>⛔ 停用</option>
                    </select>
                </div>
                
                <!-- 身份 -->
                <div>
                    <label class="form-label">身份</label>
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">-- 全部身份 --</option>
                        <option value="student" <?= ($selected_role ?? '') == 'student' ? 'selected' : '' ?>>👨‍🎓 學生</option>
                        <option value="teacher" <?= ($selected_role ?? '') == 'teacher' ? 'selected' : '' ?>>👨‍🏫 老師</option>
                    </select>
                </div>
                
                <!-- 搜尋 -->
                <div>
                    <label class="form-label">搜尋</label>
                    <input type="text" name="search" class="form-control" 
                           value="<?= esc($search ?? '') ?>" 
                           placeholder="姓名 / 帳號 / 學號">
                </div>
                
                <!-- 操作按鈕 -->
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> 搜尋
                    </button>
                    <?php if (!empty($has_filters)): ?>
                    <button type="button" class="btn btn-outline" onclick="clearRosterFilters()">
                        <i class="fas fa-times"></i> 清除篩選
                    </button>
                    <?php endif; ?>
                    <a href="<?= base_url('admin/roster') ?>" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> 重設
                    </a>
                </div>
            </div>
            
            <!-- 已套用的篩選標籤 -->
            <?php if (!empty($selected_school) || !empty($selected_class) || !empty($selected_status) || !empty($selected_role) || !empty($search)): ?>
            <div class="active-filters">
                <span style="font-size:12px; color:#64748b; align-self:center;">已套用：</span>
                
                <?php if (!empty($selected_school)): 
                    $schoolName = '';
                    foreach ($schools as $s) {
                        if ($s['id'] == $selected_school) {
                            $schoolName = $s['name'];
                            break;
                        }
                    }
                ?>
                <span class="filter-tag">
                    <i class="fas fa-school"></i> <?= esc($schoolName) ?>
                    <span class="remove" onclick="removeFilter('school_id')">&times;</span>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($selected_class)): ?>
                <span class="filter-tag">
                    <i class="fas fa-users"></i> <?= esc($selected_class) ?>
                    <span class="remove" onclick="removeFilter('class')">&times;</span>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($selected_status)): ?>
                <span class="filter-tag">
                    <?= $selected_status === 'active' ? '✅' : '⛔' ?> 
                    <?= $selected_status === 'active' ? '啟用' : '停用' ?>
                    <span class="remove" onclick="removeFilter('status')">&times;</span>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($selected_role)): ?>
                <span class="filter-tag">
                    <?= $selected_role === 'teacher' ? '👨‍🏫' : '👨‍🎓' ?> 
                    <?= $selected_role === 'teacher' ? '老師' : '學生' ?>
                    <span class="remove" onclick="removeFilter('role')">&times;</span>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($search)): ?>
                <span class="filter-tag">
                    <i class="fas fa-search"></i> <?= esc($search) ?>
                    <span class="remove" onclick="removeFilter('search')">&times;</span>
                </span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </form>
        
        <!-- 匯出按鈕 -->
        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:16px; padding-top:16px; border-top:1px solid #eef2f6;">
            <?php if (!empty($selected_school)): 
                $filterQuery = http_build_query(array_filter([
                    'class'  => $selected_class ?? '',
                    'status' => $selected_status ?? '',
                    'role'   => $selected_role ?? '',
                    'search' => $search ?? '',
                ]));
                $filterSuffix = $filterQuery ? '?' . $filterQuery : '';
            ?>
                <a href="<?= base_url('admin/roster/export/' . $selected_school . $filterSuffix) ?>" 
                   class="btn btn-info btn-sm">
                    <i class="fas fa-file-export"></i> 匯出 Excel
                </a>
                <a href="<?= base_url('admin/roster/downloadPin/' . $selected_school . $filterSuffix) ?>" 
                   class="btn btn-warning btn-sm">
                    <i class="fas fa-download"></i> PIN碼 Excel
                </a>
                <a href="<?= base_url('admin/roster/download-pin-pdf/' . $selected_school . $filterSuffix) ?>" 
                   class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> PDF 通告
                </a>
                <a href="<?= base_url('admin/roster/download-pin-pdf-batch/' . $selected_school . $filterSuffix) ?>" 
                   class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> PDF 全部班別
                </a>
            <?php endif; ?>
            
            <?php if (!empty($selected_school)): ?>
            <button type="button" class="btn btn-warning btn-sm" 
                    onclick="openAddTeacherModal()">
                <i class="fas fa-chalkboard-teacher"></i> 新增老師
            </button>
            <?php endif; ?>
            
            <button type="button" class="btn btn-success btn-sm ms-auto" 
                    onclick="location.href='<?= base_url('admin/roster/import' . (!empty($selected_school) ? '?school_id=' . $selected_school : '')) ?>'">
                <i class="fas fa-file-import"></i> 匯入名冊
            </button>
        </div>
    </div>
    
    <!-- ============================================================
        學生列表
    ============================================================ -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table" id="studentTable">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>班別</th>
                        <th>學號</th>
                        <th>姓名</th>
                        <th>帳號</th>
                        <th>狀態</th>
                        <th>身份</th>
                        <th width="220" class="text-center">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <input type="checkbox" class="student-checkbox form-check-input" value="<?= $student['id'] ?>">
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <?= esc($student['class_name'] ?: '未設定') ?>
                            </span>
                        </td>
                        <td><?= esc($student['student_no']) ?></td>
                        <td>
                            <span class="student-name">
                                <?= esc($student['name']) ?>
                                <?php if (!empty($student['is_teacher'])): ?>
                                    <span class="teacher-badge-sm"><i class="fas fa-chalkboard-teacher"></i> 老師</span>
                                <?php endif; ?>
                            </span>
                        </td>
                        <td><span class="account-code"><?= esc($student['account']) ?></span></td>
                        <td>
                            <button type="button" 
                                    class="btn-toggle-status <?= $student['is_active'] ? 'active' : 'inactive' ?>"
                                    onclick="toggleStatus(<?= $student['id'] ?>, this)"
                                    data-student="<?= esc($student['name']) ?>">
                                <?= $student['is_active'] ? '✅ 啟用' : '⛔ 停用' ?>
                            </button>
                        </td>
                        <td>
                            <?php if (!empty($student['is_teacher'])): ?>
                                <span class="identity-badge teacher">
                                    <i class="fas fa-chalkboard-teacher"></i> 老師
                                </span>
                            <?php else: ?>
                                <span class="identity-badge student">
                                    <i class="fas fa-user-graduate"></i> 學生
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div style="display:flex; gap:4px; justify-content:center; flex-wrap:wrap;">
                                <button type="button" 
                                        class="btn-toggle-teacher <?= !empty($student['is_teacher']) ? 'set' : 'unset' ?>" 
                                        onclick="toggleTeacher(<?= $student['id'] ?>, this)"
                                        data-student="<?= esc($student['name']) ?>">
                                    <?= !empty($student['is_teacher']) ? '✅ 取消老師' : '👨‍🏫 設為老師' ?>
                                </button>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning" 
                                        onclick="resetPin(<?= $student['id'] ?>, '<?= esc($student['name']) ?>')"
                                        title="重設 PIN 碼"
                                        style="padding:4px 10px; font-size:12px; border-radius:6px;">
                                    <i class="fas fa-key"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="deleteStudent(<?= $student['id'] ?>, '<?= esc($student['name']) ?>')"
                                        title="刪除學生"
                                        style="padding:4px 10px; font-size:12px; border-radius:6px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state" style="text-align:center; padding:60px 20px;">
                                <i class="fas fa-users" style="font-size:56px; color:#ddd; display:block; margin-bottom:15px;"></i>
                                <h4 style="color:#666; margin-bottom:6px;">
                                    <?= empty($selected_school) ? '請選擇學校' : '尚無學生資料' ?>
                                </h4>
                                <p style="font-size:14px; color:#999;">
                                    <?= empty($selected_school) 
                                        ? '請從上方選擇學校以查看名冊' 
                                        : '此學校尚無學生資料，請點擊「匯入名冊」上傳學生資料' ?>
                                </p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- ============================================================
        批量操作
    ============================================================ -->
    <?php if (!empty($students)): ?>
    <div class="batch-actions">
        <span class="label">
            <i class="fas fa-tasks"></i> 批量操作：
        </span>
        <button type="button" class="btn btn-success btn-sm" onclick="bulkSetTeacher(1)">
            <i class="fas fa-chalkboard-teacher"></i> 設為老師
        </button>
        <button type="button" class="btn btn-warning btn-sm" onclick="bulkSetTeacher(0)">
            <i class="fas fa-user-graduate"></i> 取消老師
        </button>
        <button type="button" class="btn btn-info btn-sm" onclick="bulkToggleStatus(1)">
            <i class="fas fa-check"></i> 批量啟用
        </button>
        <button type="button" class="btn btn-secondary btn-sm" onclick="bulkToggleStatus(0)">
            <i class="fas fa-pause"></i> 批量停用
        </button>
        <button type="button" class="btn btn-warning btn-sm" onclick="bulkResetPin()">
            <i class="fas fa-key"></i> 批量重設 PIN
        </button>
        <button type="button" class="btn btn-danger btn-sm" onclick="bulkDelete()">
            <i class="fas fa-trash"></i> 批量刪除
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="deselectAll()">
            <i class="fas fa-times"></i> 取消選擇
        </button>
        <span class="selected-count" id="selectedCount">未選擇</span>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================
     快速新增老師 Modal
============================================================ -->
<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-chalkboard-teacher" style="color:#ffc107;"></i>
                    快速新增老師
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">姓名 <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="teacherName" 
                           placeholder="例如：陳老師" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">班別/職稱</label>
                    <input type="text" class="form-control" id="teacherClass" 
                           placeholder="例如：Teacher 或 訓導主任" value="Teacher">
                    <small class="text-muted">班別含 "Teacher" 或 "老師" 會自動設為老師</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">班號</label>
                    <input type="number" class="form-control" id="teacherNo" 
                           placeholder="例如：1" value="1" min="1">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">職稱/科目</label>
                    <input type="text" class="form-control" id="teacherRole" 
                           placeholder="例如：中文科老師">
                </div>
                <div class="alert alert-info" style="font-size:13px;">
                    <i class="fas fa-info-circle"></i>
                    帳號和 PIN 碼將自動生成，可在建立後查看
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-warning" onclick="submitAddTeacher()">
                    <i class="fas fa-plus"></i> 新增老師
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ============================================================
// 全選 / 取消全選
// ============================================================
const selectAll = document.getElementById('selectAll');
const studentCheckboxes = document.querySelectorAll('.student-checkbox');
const selectedCount = document.getElementById('selectedCount');

selectAll?.addEventListener('change', function() {
    studentCheckboxes.forEach(cb => {
        cb.checked = this.checked;
    });
    updateSelectedCount();
});

studentCheckboxes.forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const count = document.querySelectorAll('.student-checkbox:checked').length;
    if (selectedCount) {
        if (count > 0) {
            selectedCount.textContent = `✅ 已選 ${count} 人`;
            selectedCount.classList.add('has-selection');
        } else {
            selectedCount.textContent = '未選擇';
            selectedCount.classList.remove('has-selection');
        }
    }
}

// ============================================================
// 快速新增老師
// ============================================================
function openAddTeacherModal() {
    document.getElementById('teacherName').value = '';
    document.getElementById('teacherClass').value = 'Teacher';
    document.getElementById('teacherNo').value = '1';
    document.getElementById('teacherRole').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('addTeacherModal'));
    modal.show();
}

function submitAddTeacher() {
    const name = document.getElementById('teacherName').value.trim();
    const className = document.getElementById('teacherClass').value.trim();
    const studentNo = document.getElementById('teacherNo').value;
    const teacherRole = document.getElementById('teacherRole').value.trim();
    
    if (!name) {
        showToast('warning', '⚠️ 請輸入姓名');
        return;
    }
    
    const formData = new FormData();
    formData.append('school_id', '<?= $selected_school ?? '' ?>');
    formData.append('name', name);
    formData.append('class_name', className);
    formData.append('student_no', studentNo);
    formData.append('teacher_role', teacherRole);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/roster/addTeacher") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('success', '✅ ' + data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', '❌ ' + data.message);
        }
    })
    .catch(err => {
        showToast('error', '網路錯誤：' + err.message);
    });
}

// ============================================================
// 切換老師身份
// ============================================================
function toggleTeacher(studentId, btn) {
    const studentName = btn.dataset.student || '此學生';
    const isCurrentlyTeacher = btn.classList.contains('set');
    const action = isCurrentlyTeacher ? '取消' : '設為';
    
    if (!confirm(`確定要「${action}」${studentName} 的老師身份嗎？`)) return;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 處理中...';
    
    const formData = new FormData();
    formData.append('student_id', studentId);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/roster/toggleTeacher") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast('success', data.data?.message || data.message || '✅ 已更新');
            setTimeout(() => location.reload(), 1000);
        } else {
            btn.disabled = false;
            btn.innerHTML = isCurrentlyTeacher ? '✅ 取消老師' : '👨‍🏫 設為老師';
            showToast('error', data.message || '操作失敗');
        }
    })
    .catch(error => {
        console.error('Toggle teacher error:', error);
        btn.disabled = false;
        btn.innerHTML = isCurrentlyTeacher ? '✅ 取消老師' : '👨‍🏫 設為老師';
        showToast('error', '網路錯誤：' + error.message);
    });
}

// ============================================================
// 切換帳號狀態
// ============================================================
function toggleStatus(studentId, btn) {
    const studentName = btn.dataset.student || '此學生';
    const isCurrentlyActive = btn.classList.contains('active');
    const action = isCurrentlyActive ? '停用' : '啟用';
    
    if (!confirm(`確定要「${action}」${studentName} 的帳號嗎？`)) return;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 處理中...';
    
    fetch('<?= base_url("admin/roster/toggleStatus") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const isActive = (data.data && data.data.is_active) ?? data.is_active;
            btn.innerHTML = isActive ? '✅ 啟用' : '⛔ 停用';
            btn.className = 'btn-toggle-status ' + (isActive ? 'active' : 'inactive');
            btn.disabled = false;
            showToast('success', `已${action}「${studentName}」的帳號`);
        } else {
            btn.disabled = false;
            btn.innerHTML = isCurrentlyActive ? '✅ 啟用' : '⛔ 停用';
            showToast('error', data.message || '操作失敗');
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = isCurrentlyActive ? '✅ 啟用' : '⛔ 停用';
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Toggle status error:', error);
    });
}

// ============================================================
// ✅ 重設 PIN 碼（單一學生）
// ============================================================
function resetPin(studentId, studentName) {
    if (!confirm(`確定要重設「${studentName}」的 PIN 碼嗎？\n\n系統會產生新的隨機 PIN 碼。`)) return;

    const btn = event.target.closest('button');
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    const formData = new FormData();
    formData.append('student_id', studentId);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url("admin/roster/resetPin") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalHTML;

        if (data.success) {
			// ✅ 相容兩種格式
			const newPin = data.pin || data.data?.pin;
			
			if (!newPin) {
				showToast('error', '回應格式錯誤，找不到 PIN');
				console.error('Response:', data);
				return;
			}
			
			showPinDialog(studentName, newPin);
			showToast('success', `已重設「${studentName}」的 PIN 碼`);
		}
		 else {
            showToast('error', data.message || '重設失敗');
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalHTML;
        showToast('error', '網路錯誤：' + error.message);
    });
}

// ============================================================
// ✅ 批量重設 PIN 碼
// ============================================================
function bulkResetPin() {
    const selected = document.querySelectorAll('.student-checkbox:checked');
    if (selected.length === 0) {
        showToast('warning', '⚠️ 請先勾選要重設的學生');
        return;
    }

    if (!confirm(`確定要重設 ${selected.length} 位學生的 PIN 碼嗎？\n\n系統會為每位學生產生新的隨機 PIN。`)) return;

    const studentIds = Array.from(selected).map(cb => cb.value);

    fetch('<?= base_url("admin/roster/bulkResetPin") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_ids: studentIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // ✅ 相容兩種格式：頂層 results 或 data.results
            const results = data.results || (data.data && data.data.results);
            const count = data.count || (data.data && data.data.count) || (results ? Object.keys(results).length : 0);

            if (!results) {
                console.error('無法取得重設結果，回應內容：', data);
                showToast('error', '伺服器回應格式錯誤');
                return;
            }

            showBulkPinDialog(results);
            showToast('success', `已重設 ${count} 位學生的 PIN 碼`);
        } else {
            showToast('error', data.message || '重設失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤：' + error.message);
        console.error('bulkResetPin error:', error);
    });
}

// ============================================================
// ✅ 顯示單一新 PIN 彈窗
// ============================================================
function showPinDialog(studentName, newPin) {
    document.querySelectorAll('.pin-dialog-overlay').forEach(el => el.remove());

    const overlay = document.createElement('div');
    overlay.className = 'pin-dialog-overlay';
    overlay.innerHTML = `
        <div class="pin-dialog">
            <div class="pin-icon">🔑</div>
            <h3>PIN 碼已重設</h3>
            <p class="subtitle">學生：<strong>${studentName}</strong></p>
            <div class="pin-box">
                <div class="pin-label">新 PIN 碼</div>
                <div class="pin-value">${newPin}</div>
            </div>
            <div class="warning-box">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>請立即記錄！</strong>
                關閉後將無法再次查看此 PIN 碼。
            </div>
            <div class="action-buttons">
                <button class="btn-copy" onclick="copyPin('${newPin}')">
                    <i class="fas fa-copy"></i> 複製 PIN
                </button>
                <button class="btn-close-dialog" onclick="this.closest('.pin-dialog-overlay').remove()">
                    關閉
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);
}

// ============================================================
// ✅ 顯示批量 PIN 彈窗
// ============================================================
function showBulkPinDialog(results) {
    document.querySelectorAll('.pin-dialog-overlay').forEach(el => el.remove());

    let rows = '';
    Object.keys(results).forEach(studentId => {
        rows += `
            <tr>
                <td>#${studentId}</td>
                <td class="pin-cell">${results[studentId]}</td>
            </tr>
        `;
    });

    const overlay = document.createElement('div');
    overlay.className = 'pin-dialog-overlay';
    overlay.innerHTML = `
        <div class="pin-dialog" style="max-width: 600px;">
            <div class="pin-icon">🔑</div>
            <h3>批量重設 PIN 碼結果</h3>
            <p class="subtitle">共 ${Object.keys(results).length} 位學生</p>
            <table class="bulk-table">
                <thead>
                    <tr>
                        <th>學生 ID</th>
                        <th>新 PIN 碼</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
            <div class="warning-box">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>請立即記錄！</strong>
                關閉後將無法再次查看這些 PIN 碼。
            </div>
            <div class="action-buttons">
                <button class="btn-copy" onclick="window.print()">
                    <i class="fas fa-print"></i> 列印
                </button>
                <button class="btn-close-dialog" onclick="this.closest('.pin-dialog-overlay').remove()">
                    關閉
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);
}

// ============================================================
// 複製 PIN 到剪貼板
// ============================================================
function copyPin(pin) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(pin).then(() => {
            showToast('success', '✅ PIN 碼已複製到剪貼板');
        }).catch(() => {
            fallbackCopy(pin);
        });
    } else {
        fallbackCopy(pin);
    }
}

function fallbackCopy(pin) {
    const input = document.createElement('input');
    input.value = pin;
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);
    showToast('success', '✅ PIN 碼已複製');
}

// ============================================================
// 批量設定老師
// ============================================================
function bulkSetTeacher(isTeacher) {
    const selected = document.querySelectorAll('.student-checkbox:checked');
    if (selected.length === 0) {
        showToast('warning', '⚠️ 請先勾選要操作的學生');
        return;
    }
    
    const studentIds = Array.from(selected).map(cb => cb.value);
    const action = isTeacher ? '設為老師' : '取消老師';
    
    if (!confirm(`確定要將 ${selected.length} 位學生${action}嗎？`)) return;
    
    fetch('<?= base_url("admin/roster/bulkSetTeacher") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ 
            student_ids: studentIds,
            is_teacher: isTeacher ? 1 : 0
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', (data.data && data.data.message) || data.message || '已更新');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('error', data.message || '操作失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Bulk set teacher error:', error);
    });
}

// ============================================================
// 批量切換狀態
// ============================================================
function bulkToggleStatus(isActive) {
    const selected = document.querySelectorAll('.student-checkbox:checked');
    if (selected.length === 0) {
        showToast('warning', '⚠️ 請先勾選要操作的學生');
        return;
    }
    
    const studentIds = Array.from(selected).map(cb => cb.value);
    const action = isActive ? '啟用' : '停用';
    
    if (!confirm(`確定要${action} ${selected.length} 位學生的帳號嗎？`)) return;
    
    fetch('<?= base_url("admin/roster/bulkToggleStatus") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ 
            student_ids: studentIds,
            is_active: isActive ? 1 : 0
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', (data.data && data.data.message) || data.message || '已更新');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('error', data.message || '操作失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Bulk toggle status error:', error);
    });
}

// ============================================================
// 刪除學生
// ============================================================
function deleteStudent(studentId, studentName) {
    if (!confirm(`⚠️ 確定要刪除「${studentName}」嗎？此操作無法復原！`)) return;
    
    fetch('<?= base_url("admin/roster/delete") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', (data.data && data.data.message) || data.message || '已刪除');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', data.message || '刪除失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Delete error:', error);
    });
}

// ============================================================
// 批量刪除
// ============================================================
function bulkDelete() {
    const selected = document.querySelectorAll('.student-checkbox:checked');
    if (selected.length === 0) {
        showToast('warning', '⚠️ 請先勾選要刪除的學生');
        return;
    }
    
    if (!confirm(`⚠️ 確定要刪除 ${selected.length} 位學生嗎？此操作無法復原！`)) return;
    
    const studentIds = Array.from(selected).map(cb => cb.value);
    
    fetch('<?= base_url("admin/roster/bulkDelete") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_ids: studentIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.data?.message || data.message || '已刪除');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('error', data.message || '刪除失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Bulk delete error:', error);
    });
}

// ============================================================
// 取消選擇
// ============================================================
function deselectAll() {
    studentCheckboxes.forEach(cb => {
        cb.checked = false;
    });
    if (selectAll) selectAll.checked = false;
    updateSelectedCount();
    showToast('info', '已取消所有選擇');
}

// ============================================================
// 移除單一篩選
// ============================================================
function removeFilter(filterName) {
    const url = new URL(window.location.href);
    url.searchParams.delete(filterName);
    window.location.href = url.toString();
}

// ============================================================
// 清除篩選
// ============================================================
function clearRosterFilters() {
    const formData = new FormData();
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/roster/clear-filters") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(() => window.location.href = '<?= base_url("admin/roster") ?>')
    .catch(() => window.location.href = '<?= base_url("admin/roster") ?>');
}

// ============================================================
// Toast 提示
// ============================================================
function showToast(type, message) {
    document.querySelectorAll('.toast-message').forEach(el => el.remove());
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    const toast = document.createElement('div');
    toast.className = `toast-message ${type}`;
    toast.innerHTML = `<i class="fas ${icons[type] || 'fa-info-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        toast.style.transition = 'all 0.4s ease';
        setTimeout(() => toast.remove(), 500);
    }, 3500);
    
    toast.addEventListener('click', () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 400);
    });
}

// ============================================================
// 鍵盤快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    // Ctrl + A 全選
    if (e.ctrlKey && e.key === 'a') {
        const activeEl = document.activeElement;
        if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA' || activeEl.tagName === 'SELECT')) {
            return;
        }
        e.preventDefault();
        studentCheckboxes.forEach(cb => cb.checked = true);
        if (selectAll) selectAll.checked = true;
        updateSelectedCount();
        showToast('info', `已全選 ${studentCheckboxes.length} 位學生`);
    }
    
    // Escape 取消選擇 / 關閉彈窗
    if (e.key === 'Escape') {
        const pinDialog = document.querySelector('.pin-dialog-overlay');
        if (pinDialog) {
            pinDialog.remove();
        } else {
            deselectAll();
        }
    }
});

// ============================================================
// 初始化
// ============================================================
updateSelectedCount();
console.log('✅ 名冊管理已初始化');
console.log(`📊 共 ${studentCheckboxes.length} 位學生`);
</script>
<?= $this->endSection() ?>