<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       變量
    ============================================================ */
    :root {
        --primary: #e88a2a;
        --primary-dark: #d17a1e;
        --primary-light: #fef3c7;
        --success: #22c55e;
        --danger: #ef4444;
        --info: #3b82f6;
        --warning: #f59e0b;
        --purple: #8b5cf6;
        --border: #eef2f6;
        --bg: #f8fafc;
        --text: #0f172a;
        --text-light: #64748b;
        --radius: 12px;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.08);
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ============================================================
       ✅ 搜尋工具列
    ============================================================ */
    .specs-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        padding: 14px 18px;
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
    }
    .specs-toolbar .search-box {
        position: relative;
        min-width: 220px;
        flex: 1;
        max-width: 340px;
    }
    .specs-toolbar .search-box input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        transition: var(--transition);
        background: #f8fafc;
        font-family: inherit;
    }
    .specs-toolbar .search-box input:focus {
        border-color: var(--primary);
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .specs-toolbar .search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }
    .specs-toolbar .filter-select {
        padding: 9px 32px 9px 14px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        background: #f8fafc;
        cursor: pointer;
        transition: var(--transition);
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        min-width: 120px;
        font-family: inherit;
    }
    .specs-toolbar .filter-select:focus {
        border-color: var(--primary);
        background-color: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .specs-toolbar .price-range {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .specs-toolbar .price-range input {
        width: 70px;
        padding: 9px 10px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        background: #f8fafc;
        text-align: center;
        font-family: inherit;
    }
    .specs-toolbar .price-range input:focus {
        border-color: var(--primary);
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .specs-toolbar .price-range span {
        color: #94a3b8;
        font-size: 13px;
    }
    .specs-toolbar .btn-clear {
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        background: #fff;
        border: 1.5px solid var(--border);
        color: #64748b;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
    }
    .specs-toolbar .btn-clear:hover {
        border-color: var(--danger);
        color: var(--danger);
        background: #fef2f2;
    }
    .specs-toolbar .result-count {
        margin-left: auto;
        font-size: 13px;
        color: var(--text-light);
        padding: 6px 14px;
        background: #f1f5f9;
        border-radius: 20px;
        font-weight: 500;
        white-space: nowrap;
    }
    .specs-toolbar .result-count strong {
        color: var(--primary);
        font-size: 15px;
    }

    /* ============================================================
       ✅ 摘要統計卡片
    ============================================================ */
    .specs-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }
    .summary-card {
        background: #fff;
        border-radius: 10px;
        padding: 12px 14px;
        border: 1px solid var(--border);
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
    }
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    }
    .summary-card.active {
        border-color: var(--primary);
        background: #fff8f0;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .summary-card .number {
        font-size: 22px;
        font-weight: 700;
        color: #1a1a2e;
    }
    .summary-card.active .number {
        color: var(--primary);
    }
    .summary-card .label {
        font-size: 11px;
        color: var(--text-light);
        margin-top: 2px;
    }

    /* ============================================================
       新增規格表單
    ============================================================ */
    .add-spec-section {
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }
    .add-spec-section h3 {
        margin: 0 0 16px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .add-spec-form {
        display: grid;
        grid-template-columns: 1.2fr 1.5fr 1fr 0.8fr 1fr auto;
        gap: 12px;
        align-items: end;
    }
    .form-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }
    .form-field-span {
        grid-column: 1 / -1;
    }
    .spec-shipping-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
    }
    .spec-shipping-options label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        cursor: pointer;
    }
    .spec-shipping-options input {
        width: auto;
    }
    .spec-shipping-help {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }
    .spec-shipping-help a {
        color: #e88a2a;
    }
    .form-field label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text);
    }
    .form-field label .required {
        color: var(--danger);
    }
    .form-field input,
    .form-field select {
        padding: 9px 12px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        background: #fff;
        transition: var(--transition);
        font-family: inherit;
        width: 100%;
    }
    .form-field input:focus,
    .form-field select:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .spec-shipping-options input[type="checkbox"] {
        width: auto;
        flex: 0 0 auto;
    }
    .spec-shipping-options label {
        white-space: nowrap;
    }
    .form-field .btn-add {
        padding: 9px 24px;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        font-family: inherit;
    }
    .form-field .btn-add:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.3);
    }
    .form-field .btn-add:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    #customSizeWrap {
        display: none;
        margin-top: 8px;
    }
    #customSizeWrap.show {
        display: block;
    }

    /* ============================================================
       規格列表表格
    ============================================================ */
    .specs-table-wrap {
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow-x: auto;
        box-shadow: var(--shadow-sm);
    }
    .specs-table-wrap table {
        width: 100%;
        margin: 0;
        font-size: 13px;
        border-collapse: collapse;
    }
    .specs-table-wrap thead {
        background: #f8fafc;
    }
    .specs-table-wrap thead th {
        padding: 12px 14px;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
        text-align: left;
    }
    .specs-table-wrap tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: var(--transition);
    }
    .specs-table-wrap tbody tr:hover {
        background: #fafbfc;
    }
    .specs-table-wrap tbody tr:last-child td {
        border-bottom: none;
    }
    .form-check-input {
        width: 17px;
        height: 17px;
        cursor: pointer;
        border-radius: 4px;
        border: 2px solid #d1d5db;
        accent-color: var(--primary);
    }
    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .school-tag {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .school-tag.global {
        background: #e0e7ff;
        color: #3730a3;
    }
    .school-tag.school {
        background: #dbeafe;
        color: #1e40af;
    }
    .school-tag.empty {
        background: #f1f5f9;
        color: #64748b;
    }
    .badge-size {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
    }
    .badge-type {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
        background: #fef3c7;
        color: #92400e;
    }
    .price-tag {
        font-weight: 700;
        color: var(--primary);
        font-size: 14px;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-badge.active {
        background: #dcfce7;
        color: #166534;
    }
    .status-badge.inactive {
        background: #fee2e2;
        color: #991b1b;
    }
    .usage-count {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        color: #64748b;
    }
    .usage-count strong {
        color: #1a1a2e;
    }

    /* ============================================================
       批量操作欄
    ============================================================ */
    .batch-bar {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 14px 20px;
        background: linear-gradient(135deg, #fefcf7, #fff8f0);
        border-radius: var(--radius);
        border: 2px solid var(--primary-light);
        margin-bottom: 16px;
        flex-wrap: wrap;
        animation: slideDown 0.3s ease;
        box-shadow: 0 2px 8px rgba(232, 138, 42, 0.08);
    }
    .batch-bar.show {
        display: flex;
    }
    .batch-bar .info {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-right: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
    }
    .batch-bar .info strong {
        color: var(--primary);
        font-size: 18px;
        padding: 2px 10px;
        background: #fff;
        border-radius: 8px;
    }
    .batch-bar .divider {
        width: 1px;
        height: 28px;
        background: var(--primary-light);
    }
    .batch-bar .btn-sm {
        font-size: 12px;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: var(--transition);
        cursor: pointer;
        border: 1.5px solid transparent;
        font-family: inherit;
        background: #fff;
    }
    .batch-bar .btn-sm:hover {
        transform: translateY(-1px);
    }
    .batch-bar .btn-outline-success {
        border-color: #86efac;
        color: #15803d;
        background: #f0fdf4;
    }
    .batch-bar .btn-outline-success:hover {
        background: #dcfce7;
    }
    .batch-bar .btn-outline-warning {
        border-color: #fcd34d;
        color: #b45309;
        background: #fffbeb;
    }
    .batch-bar .btn-outline-warning:hover {
        background: #fef3c7;
    }
    .batch-bar .btn-outline-danger {
        border-color: #fca5a5;
        color: #b91c1c;
        background: #fef2f2;
    }
    .batch-bar .btn-outline-danger:hover {
        background: #fee2e2;
    }
    .batch-bar .btn-outline-secondary {
        border-color: #cbd5e1;
        color: #475569;
        background: #f8fafc;
    }
    .batch-bar .btn-outline-secondary:hover {
        background: #f1f5f9;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ============================================================
       操作按鈕
    ============================================================ */
    .action-btns {
        display: flex;
        gap: 4px;
    }
    .action-btns .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .action-btns .btn-icon:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .action-btns .btn-edit:hover {
        color: var(--primary);
        background: var(--primary-light);
    }
    .action-btns .btn-toggle:hover {
        color: var(--info);
        background: #dbeafe;
    }
    .action-btns .btn-delete:hover {
        color: var(--danger);
        background: #fee2e2;
    }

    /* ============================================================
       ✅ 分頁
    ============================================================ */
    .specs-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 20px;
        padding: 16px 20px;
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }
    .specs-pagination .pagination-info {
        font-size: 13px;
        color: var(--text-light);
    }
    .specs-pagination .pagination-info strong {
        color: var(--primary);
        font-weight: 700;
    }
    .specs-pagination .pagination-controls {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .specs-pagination .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }
    .specs-pagination .page-btn:hover {
        border-color: var(--primary);
        background: #fff8f0;
        color: var(--primary);
    }
    .specs-pagination .page-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .specs-pagination .page-dots {
        padding: 0 4px;
        color: #94a3b8;
    }
    .specs-pagination .per-page {
        font-size: 13px;
        color: var(--text-light);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .specs-pagination .per-page select {
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        background: #f8fafc;
        cursor: pointer;
        font-family: inherit;
    }

    /* ============================================================
       空狀態
    ============================================================ */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }
    .empty-state i {
        font-size: 56px;
        color: #d1d5db;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state h4 {
        color: var(--text);
        margin-bottom: 6px;
        font-weight: 600;
    }
    .empty-state p {
        color: var(--text-light);
        font-size: 14px;
    }

    /* ============================================================
       Toast
    ============================================================ */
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

    /* ============================================================
       Modal
    ============================================================ */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9998;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }
    .modal-overlay[style*="display: flex"] {
        display: flex !important;
    }
    .modal-box {
        background: #fff;
        border-radius: 12px;
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: modalIn 0.3s ease;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .modal-header {
        padding: 20px 25px;
        border-bottom: 2px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 {
        margin: 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modal-header .close-btn {
        background: none;
        border: none;
        font-size: 22px;
        color: #64748b;
        cursor: pointer;
        padding: 4px 10px;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .modal-header .close-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }
    .modal-body {
        padding: 25px;
    }
    .modal-footer {
        padding: 18px 25px;
        border-top: 2px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    .modal-footer .btn {
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: inherit;
    }
    .modal-footer .btn-outline {
        background: #fff;
        border: 1.5px solid var(--border);
        color: #64748b;
    }
    .modal-footer .btn-outline:hover {
        border-color: #94a3b8;
        color: #0f172a;
    }
    .modal-footer .btn-primary {
        background: var(--primary);
        color: #fff;
    }
    .modal-footer .btn-primary:hover {
        background: var(--primary-dark);
    }

    /* ============================================================
       響應式
    ============================================================ */
    @media (max-width: 992px) {
        .add-spec-form {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 768px) {
        .specs-toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .specs-toolbar .search-box {
            max-width: none;
        }
        .specs-toolbar .filter-select {
            width: 100%;
        }
        .specs-toolbar .result-count {
            margin-left: 0;
            text-align: center;
        }
        .add-spec-form {
            grid-template-columns: 1fr;
        }
        .specs-table-wrap {
            overflow-x: auto;
        }
        .specs-pagination {
            flex-direction: column;
            gap: 12px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- ============================================================
     ✅ 搜尋工具列
============================================================ -->
<form method="get" action="<?= base_url('admin/specs') ?>" class="specs-toolbar" id="specsFilterForm">
    <!-- 搜尋框 -->
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" 
               name="search" 
               id="searchInput"
               placeholder="搜尋規格名稱、尺寸、類型..." 
               value="<?= esc($search ?? '') ?>"
               autocomplete="off">
    </div>

    <!-- 學校 -->
    <select name="school_id" class="filter-select" onchange="this.form.submit()">
        <option value="">全部學校</option>
        <option value="global" <?= ($selected_school ?? '') === 'global' ? 'selected' : '' ?>>
            🌍 僅全域規格
        </option>
        <?php foreach ($schools as $id => $name): ?>
        <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
            <?= esc($name) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <!-- 排序 -->
    <select name="sort_by" class="filter-select" onchange="this.form.submit()">
        <?php foreach ($sort_options as $key => $label): ?>
        <option value="<?= $key ?>" <?= ($selected_sort ?? '') === $key ? 'selected' : '' ?>>
            <?= $label ?>
        </option>
        <?php endforeach; ?>
    </select>

    <!-- 狀態 -->
    <select name="status" class="filter-select" onchange="this.form.submit()">
        <?php foreach ($status_options as $key => $label): ?>
        <option value="<?= $key ?>" <?= ($selected_status ?? '') === $key ? 'selected' : '' ?>>
            <?= $label ?>
        </option>
        <?php endforeach; ?>
    </select>

    <!-- 尺寸 -->
    <select name="size" class="filter-select" onchange="this.form.submit()">
        <option value="">全部尺寸</option>
        <?php foreach ($sizes as $s): ?>
        <option value="<?= esc($s) ?>" <?= ($selected_size ?? '') === $s ? 'selected' : '' ?>>
            <?= esc($s) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <!-- 類型 -->
    <select name="type" class="filter-select" onchange="this.form.submit()">
        <option value="">全部類型</option>
        <?php foreach ($types as $t): ?>
        <option value="<?= esc($t) ?>" <?= ($selected_type ?? '') === $t ? 'selected' : '' ?>>
            <?= esc($t) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <!-- 價格範圍 -->
    <div class="price-range">
        <input type="number" name="price_min" placeholder="最低" 
               value="<?= esc($selected_price_min ?? '') ?>" min="0" step="0.01">
        <span>~</span>
        <input type="number" name="price_max" placeholder="最高" 
               value="<?= esc($selected_price_max ?? '') ?>" min="0" step="0.01">
    </div>

    <!-- 清除篩選 -->
    <?php if (!empty($has_filters)): ?>
    <button type="button" class="btn-clear" onclick="clearFilters()">
        <i class="fas fa-times"></i> 清除
    </button>
    <?php endif; ?>

    <!-- 結果數 -->
    <span class="result-count">
        共 <strong><?= number_format($pagination['total']) ?></strong> 個
    </span>
</form>

<!-- ============================================================
     ✅ 摘要統計卡片
============================================================ -->
<?php if (empty($has_filters)): ?>
<div class="specs-summary">
    <div class="summary-card" onclick="filterByStatus('')">
        <div class="number"><?= number_format($summary_stats['total']) ?></div>
        <div class="label">📋 全部規格</div>
    </div>
    <div class="summary-card <?= ($selected_status ?? '') === 'active' ? 'active' : '' ?>" 
         onclick="filterByStatus('active')">
        <div class="number" style="color:#22c55e;"><?= number_format($summary_stats['active']) ?></div>
        <div class="label">✅ 啟用</div>
    </div>
    <div class="summary-card <?= ($selected_status ?? '') === 'inactive' ? 'active' : '' ?>" 
         onclick="filterByStatus('inactive')">
        <div class="number" style="color:#ef4444;"><?= number_format($summary_stats['inactive']) ?></div>
        <div class="label">⛔ 停用</div>
    </div>
    <div class="summary-card" onclick="filterBySchool('global')">
        <div class="number" style="color:#3b82f6;"><?= number_format($summary_stats['global']) ?></div>
        <div class="label">🌍 全域規格</div>
    </div>
    <div class="summary-card" onclick="filterBySchool('')">
        <div class="number" style="color:#8b5cf6;"><?= number_format($summary_stats['school_specific']) ?></div>
        <div class="label">🏫 學校專屬</div>
    </div>
</div>
<?php endif; ?>

<!-- ============================================================
     批量操作欄
============================================================ -->
<div class="batch-bar" id="batchBar">
    <div class="info">
        <i class="fas fa-check-circle" style="color:var(--primary);"></i>
        已選 <strong id="selectedCount">0</strong> 個
    </div>
    <span class="divider"></span>
    <button type="button" class="btn-sm btn-outline-success" onclick="bulkToggleStatus(1)">
        <i class="fas fa-check"></i> 啟用
    </button>
    <button type="button" class="btn-sm btn-outline-warning" onclick="bulkToggleStatus(0)">
        <i class="fas fa-pause"></i> 停用
    </button>
    <button type="button" class="btn-sm btn-outline-danger" onclick="bulkDeleteSpecs()">
        <i class="fas fa-trash"></i> 刪除
    </button>
    <button type="button" class="btn-sm btn-outline-secondary" onclick="clearAllSpecs()">
        <i class="fas fa-times"></i> 取消選取
    </button>
</div>

<!-- ============================================================
     新增規格
============================================================ -->
<div class="add-spec-section">
    <h3>
        <i class="fas fa-plus-circle" style="color:var(--primary);"></i>
        新增規格
    </h3>
    <form id="addSpecForm" class="add-spec-form" onsubmit="submitAddSpec(event)">
        <?= csrf_field() ?>

        <div class="form-field">
            <label>適用學校 <span class="required">*</span></label>
            <select name="school_id" id="addSpecSchool" required>
                <option value="">全域規格（所有學校）</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
                    <?= esc($name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field">
            <label>規格名稱 <span class="required">*</span></label>
            <input type="text" 
                   name="name" 
                   id="specName" 
                   placeholder="自動填入或手動輸入"
                   maxlength="50"
                   required>
        </div>

        <div class="form-field">
            <label>尺寸 <span class="required">*</span></label>
            <select name="size" id="specSize" onchange="handleSizeChange(this)" required>
                <option value="">-- 選擇 --</option>
                <option value="5R">5R</option>
                <option value="8R">8R</option>
                <option value="8x16">8x16</option>
                <?php foreach ($customSizes as $size): ?>
                <option value="<?= esc($size['name']) ?>"><?= esc($size['name']) ?></option>
                <?php endforeach; ?>
                <option value="__custom__">+ 自訂尺寸</option>
            </select>
            <div id="customSizeWrap">
                <input type="text" 
                       name="custom_size" 
                       id="customSize" 
                       placeholder="輸入自訂尺寸（如 4x6）"
                       maxlength="50">
            </div>
        </div>

        <div class="form-field">
            <label>類型</label>
            <input type="text" 
                   name="type" 
                   id="specType" 
                   placeholder="如：基本"
                   list="typeOptions"
                   maxlength="30"
                   value="基本">
            <datalist id="typeOptions">
                <option value="基本">
                <option value="過膠">
                <option value="裱卡">
                <option value="特殊">
            </datalist>
        </div>

        <div class="form-field">
            <label>價格 (HK$) <span class="required">*</span></label>
            <input type="number" 
                   name="price" 
                   id="specPrice" 
                   placeholder="0.00"
                   step="0.01"
                   min="0"
                   required>
        </div>

        <div class="form-field form-field-span">
            <label>所屬套餐</label>
            <div id="specPackageDisplay" style="padding:8px 10px; border:1px solid #e2e8f0; border-radius:6px; background:#f8fafc; color:#475569; font-size:13px;">不屬套餐（單張計價）</div>
            <p class="spec-shipping-help">只可在「<a href="<?= base_url('admin/packages') ?>">套餐管理</a>」設定規格屬於哪個套餐，這裡只供查看。</p>
        </div>

        <div class="form-field form-field-span">
            <label>郵寄選項</label>
            <p class="spec-shipping-help">預設不選。只限已選所屬套餐的規格。家長在付款時選了才要填收件地址。<a href="<?= base_url('admin/shipping-options') ?>">管理郵寄選項</a></p>
            <?php if (empty($shipping_options)): ?>
                <span style="color:#94a3b8; font-size:13px;">尚未有郵寄選項。</span>
            <?php else: ?>
            <div class="spec-shipping-options">
                <?php foreach ($shipping_options as $option): ?>
                <label>
                    <input type="checkbox" name="shipping_option_ids[]" value="<?= (int) $option['id'] ?>">
                    <span>
                        <?= esc($option['name']) ?>
                        <?php if ((float) $option['price'] > 0): ?>(+HK$<?= number_format((float) $option['price'], 2) ?>)<?php endif; ?>
                        （<?= empty($option['school_id']) ? '全部學校' : esc($option['school_name'] ?? '學校') ?>）
                    </span>
                </label>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <button type="submit" class="btn-add" id="btnAddSpec">
                <i class="fas fa-plus"></i> 新增
            </button>
        </div>
    </form>
</div>

<!-- ============================================================
     規格列表
============================================================ -->
<?php if (empty($specs)): ?>
    <div class="empty-state">
        <i class="fas fa-tags"></i>
        <h4><?= !empty($has_filters) ? '沒有符合條件的規格' : '還沒有規格' ?></h4>
        <p>
            <?php if (!empty($has_filters)): ?>
                請嘗試調整篩選條件，或 <a href="javascript:void(0)" onclick="clearFilters()" style="color:#e88a2a;">清除篩選</a>
            <?php else: ?>
                請使用上方表單新增第一個規格
            <?php endif; ?>
        </p>
    </div>
<?php else: ?>
    <div class="specs-table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="40">
                        <input type="checkbox" 
                               class="form-check-input" 
                               id="selectAll" 
                               onchange="toggleSelectAll(this)">
                    </th>
                    <th width="50">ID</th>
                    <th>適用學校</th>
                    <th>規格名稱</th>
                    <th>所屬套餐</th>
                    <th>尺寸</th>
                    <th>類型</th>
                    <th>價格</th>
                    <th>使用情況</th>
                    <th>狀態</th>
                    <th width="120">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($specs as $spec): ?>
                <tr data-id="<?= $spec['id'] ?>">
                    <td>
                        <input type="checkbox" 
                               class="form-check-input spec-check" 
                               value="<?= $spec['id'] ?>"
                               onchange="updateSelection()">
                    </td>
                    <td><span style="font-size:12px; color:#94a3b8;">#<?= $spec['id'] ?></span></td>
                    <td>
                        <?php if (empty($spec['school_id'])): ?>
                            <span class="school-tag global">
                                <i class="fas fa-globe"></i> 全域
                            </span>
                        <?php else: ?>
                            <span class="school-tag school">
                                <i class="fas fa-school"></i>
                                <?= esc($spec['school_name'] ?? '未知學校') ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="font-weight:600; color:var(--text);">
                            <?= esc($spec['name']) ?>
                        </span>
                        <?php if (!empty($spec['shipping_names'])): ?>
                            <span class="badge" style="display:inline-block; margin-left:6px; padding:1px 8px; border-radius:10px; background:#e0f2fe; color:#0369a1; font-size:11px;">
                                <i class="fas fa-truck"></i> <?= esc(implode('、', $spec['shipping_names'])) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($spec['package_id'])): ?>
                            <span class="badge" style="display:inline-block; padding:2px 8px; border-radius:10px; background:#fff0e0; color:#c2410c; font-size:12px; white-space:nowrap;">
                                <?= esc($spec['package_name'] ?? ('套餐 #' . (int) $spec['package_id'])) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:#94a3b8; font-size:12px;">單張</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge-size"><?= esc($spec['size']) ?></span></td>
                    <td><span class="badge-type"><?= esc($spec['type'] ?? '基本') ?></span></td>
                    <td><span class="price-tag">$<?= number_format($spec['price'], 2) ?></span></td>
                    <td>
                        <div style="display:flex; flex-direction:column; gap:3px;">
                            <span class="usage-count" title="已關聯相片數">
                                <i class="fas fa-images" style="color:#8b5cf6;"></i>
                                <strong><?= number_format($spec['photo_usage_count'] ?? 0) ?></strong> 相片
                            </span>
                            <span class="usage-count" title="被訂購次數">
                                <i class="fas fa-shopping-cart" style="color:#22c55e;"></i>
                                <strong><?= number_format($spec['order_usage_count'] ?? 0) ?></strong> 訂單
                            </span>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge <?= $spec['is_active'] ? 'active' : 'inactive' ?>">
                            <?php if ($spec['is_active']): ?>
                                <i class="fas fa-check-circle"></i> 啟用
                            <?php else: ?>
                                <i class="fas fa-pause-circle"></i> 停用
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button type="button" 
                                    class="btn-icon btn-edit" 
                                    onclick="editSpec(<?= $spec['id'] ?>)"
                                    title="編輯">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button type="button" 
                                    class="btn-icon btn-toggle" 
                                    onclick="toggleStatus(<?= $spec['id'] ?>)"
                                    title="<?= $spec['is_active'] ? '停用' : '啟用' ?>">
                                <i class="fas <?= $spec['is_active'] ? 'fa-pause' : 'fa-play' ?>"></i>
                            </button>
                            <button type="button" 
                                    class="btn-icon btn-delete" 
                                    onclick="deleteSpec(<?= $spec['id'] ?>, '<?= esc($spec['name'], 'js') ?>')"
                                    title="刪除">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ============================================================
         ✅ 分頁
    ============================================================ -->
    <?php if ($pagination['totalPages'] > 1): ?>
    <div class="specs-pagination">
        <div class="pagination-info">
            顯示 
            <strong><?= (($pagination['currentPage'] - 1) * $pagination['perPage']) + 1 ?></strong>
            - 
            <strong><?= min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']) ?></strong>
            筆，共 
            <strong><?= number_format($pagination['total']) ?></strong> 
            個規格
        </div>

        <div class="pagination-controls">
            <?php if ($pagination['currentPage'] > 1): ?>
            <a href="<?= $buildPageUrl(1) ?>" class="page-btn" title="第一頁">
                <i class="fas fa-angle-double-left"></i>
            </a>
            <a href="<?= $buildPageUrl($pagination['currentPage'] - 1) ?>" class="page-btn">
                <i class="fas fa-angle-left"></i>
            </a>
            <?php endif; ?>

            <?php
            $startPage = max(1, $pagination['currentPage'] - 2);
            $endPage = min($pagination['totalPages'], $pagination['currentPage'] + 2);

            if ($startPage > 1): ?>
                <a href="<?= $buildPageUrl(1) ?>" class="page-btn">1</a>
                <?php if ($startPage > 2): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <?php if ($i == $pagination['currentPage']): ?>
                    <span class="page-btn active"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= $buildPageUrl($i) ?>" class="page-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($endPage < $pagination['totalPages']): ?>
                <?php if ($endPage < $pagination['totalPages'] - 1): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
                <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn">
                    <?= $pagination['totalPages'] ?>
                </a>
            <?php endif; ?>

            <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
            <a href="<?= $buildPageUrl($pagination['currentPage'] + 1) ?>" class="page-btn">
                <i class="fas fa-angle-right"></i>
            </a>
            <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn" title="最後一頁">
                <i class="fas fa-angle-double-right"></i>
            </a>
            <?php endif; ?>
        </div>

        <div class="per-page">
            每頁
            <select onchange="changePerPage(this.value)">
                <option value="20" <?= $pagination['perPage'] == 20 ? 'selected' : '' ?>>20</option>
                <option value="40" <?= $pagination['perPage'] == 40 ? 'selected' : '' ?>>40</option>
                <option value="60" <?= $pagination['perPage'] == 60 ? 'selected' : '' ?>>60</option>
                <option value="100" <?= $pagination['perPage'] == 100 ? 'selected' : '' ?>>100</option>
            </select>
            個
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>

<!-- ============================================================
     編輯規格 Modal
============================================================ -->
<div class="modal-overlay" id="editSpecModal" style="display:none;">
    <div class="modal-box" style="max-width:600px;">
        <div class="modal-header">
            <h3>
                <i class="fas fa-edit" style="color:var(--primary);"></i>
                編輯規格
            </h3>
            <button class="close-btn" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editSpecForm" onsubmit="submitEditSpec(event)">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="editSpecId">
            <div class="modal-body">
                <div class="form-field">
                    <label>適用學校</label>
                    <select name="school_id" id="editSpecSchool">
                        <option value="">全域規格</option>
                        <?php foreach ($schools as $id => $name): ?>
                        <option value="<?= $id ?>"><?= esc($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>規格名稱 <span class="required">*</span></label>
                    <input type="text" name="name" id="editSpecName" required maxlength="50">
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>尺寸 <span class="required">*</span></label>
                    <input type="text" name="size" id="editSpecSize" required maxlength="50">
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>類型</label>
                    <input type="text" name="type" id="editSpecType" maxlength="30">
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>價格 (HK$) <span class="required">*</span></label>
                    <input type="number" name="price" id="editSpecPrice" step="0.01" min="0" required>
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>所屬套餐</label>
                    <div id="editSpecPackageDisplay" style="padding:8px 10px; border:1px solid #e2e8f0; border-radius:6px; background:#f8fafc; color:#475569; font-size:13px;">不屬套餐（單張計價）</div>
                    <p class="spec-shipping-help">只可在「<a href="<?= base_url('admin/packages') ?>">套餐管理</a>」設定規格屬於哪個套餐，這裡只供查看。</p>
                </div>
                <div class="form-field" style="margin-top:12px;">
                    <label>郵寄選項</label>
                    <p class="spec-shipping-help">預設不選。只限已選所屬套餐的規格。<a href="<?= base_url('admin/shipping-options') ?>">管理郵寄選項</a></p>
                    <?php if (empty($shipping_options)): ?>
                        <span style="color:#94a3b8; font-size:13px;">尚未有郵寄選項。</span>
                    <?php else: ?>
                    <div class="spec-shipping-options">
                        <?php foreach ($shipping_options as $option): ?>
                        <label>
                            <input type="checkbox" class="edit-shipping-option" name="shipping_option_ids[]" value="<?= (int) $option['id'] ?>">
                            <span>
                                <?= esc($option['name']) ?>
                                <?php if ((float) $option['price'] > 0): ?>(+HK$<?= number_format((float) $option['price'], 2) ?>)<?php endif; ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeEditModal()">取消</button>
                <button type="submit" class="btn btn-primary" id="btnSaveEdit">
                    <i class="fas fa-save"></i> 儲存
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
const specPackageNames = <?= json_encode(array_column(array_map(static function ($p) { return ['id' => (int) $p['id'], 'name' => (string) $p['name']]; }, $packages ?? []), 'name', 'id'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
// ============================================================
// 狀態
// ============================================================
let specNameManuallyEdited = false;
let searchTimer = null;

// ============================================================
// ✅ 搜尋（debounce）
// ============================================================
document.getElementById('searchInput')?.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        document.getElementById('specsFilterForm').submit();
    }, 500);
});

document.getElementById('searchInput')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('specsFilterForm').submit();
    }
});

// ============================================================
// ✅ 快速篩選
// ============================================================
function filterByStatus(status) {
    const url = new URL(window.location.href);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

function filterBySchool(schoolId) {
    const url = new URL(window.location.href);
    if (schoolId) {
        url.searchParams.set('school_id', schoolId);
    } else {
        url.searchParams.delete('school_id');
    }
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

// ============================================================
// ✅ 清除篩選
// ============================================================
async function clearFilters() {
    if (!confirm('確定要清除所有篩選條件嗎？')) return;

    try {
        const res = await fetch('<?= base_url("admin/specs/clear-filters") ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            body: JSON.stringify({})
        });

        const data = await res.json();
        window.location.href = '<?= base_url("admin/specs") ?>';
    } catch (err) {
        console.error(err);
        window.location.href = '<?= base_url("admin/specs") ?>';
    }
}

// ============================================================
// ✅ 每頁數量切換
// ============================================================
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

// ============================================================
// 選取管理
// ============================================================
function toggleSelectAll(checkbox) {
    document.querySelectorAll('.spec-check').forEach(cb => cb.checked = checkbox.checked);
    updateSelection();
}

function updateSelection() {
    const checked = document.querySelectorAll('.spec-check:checked');
    const count = checked.length;

    document.getElementById('selectedCount').textContent = count;

    const batchBar = document.getElementById('batchBar');
    if (count > 0) {
        batchBar.classList.add('show');
    } else {
        batchBar.classList.remove('show');
    }

    const all = document.querySelectorAll('.spec-check');
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.checked = all.length > 0 && count === all.length;
        selectAll.indeterminate = count > 0 && count < all.length;
    }
}

function selectAllSpecs() {
    document.querySelectorAll('.spec-check').forEach(cb => cb.checked = true);
    updateSelection();
}

function clearAllSpecs() {
    document.querySelectorAll('.spec-check').forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAll');
    if (selectAll) selectAll.checked = false;
    updateSelection();
}

function getSelectedIds() {
    return Array.from(document.querySelectorAll('.spec-check:checked'))
                .map(cb => parseInt(cb.value));
}

// ============================================================
// 批量操作
// ============================================================
function bulkToggleStatus(isActive) {
    const ids = getSelectedIds();
    if (ids.length === 0) {
        toast('warning', '請先選擇規格');
        return;
    }

    if (!confirm(`確定要${isActive ? '啟用' : '停用'} ${ids.length} 個規格嗎？`)) return;

    fetch('<?= base_url("admin/specs/bulk-toggle-status") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({
            spec_ids: ids,
            is_active: isActive,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            toast('error', data.message || '操作失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

function bulkDeleteSpecs() {
    const ids = getSelectedIds();
    if (ids.length === 0) {
        toast('warning', '請先選擇規格');
        return;
    }

    if (!confirm(`⚠️ 確定要刪除 ${ids.length} 個規格嗎？\n\n如果有訂單使用，會被跳過。`)) return;

    fetch('<?= base_url("admin/specs/bulk-delete") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({
            spec_ids: ids,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            toast('error', data.message || '刪除失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

// ============================================================
// 自動填入規格名稱（尺寸 + 類型）
// ============================================================
function autoFillSpecName() {
    if (specNameManuallyEdited) return;

    const sizeSelect = document.getElementById('specSize');
    const customSize = document.getElementById('customSize');
    const type = document.getElementById('specType')?.value || '';
    const nameInput = document.getElementById('specName');

    if (!nameInput) return;

    let size = '';
    if (sizeSelect.value === '__custom__') {
        size = customSize?.value?.trim() || '';
    } else {
        size = sizeSelect.value;
    }

    if (size && type) {
        nameInput.value = `${size} ${type}`;
    } else if (size) {
        nameInput.value = size;
    } else if (type) {
        nameInput.value = type;
    }
}

function handleSizeChange(select) {
    const customWrap = document.getElementById('customSizeWrap');
    const customInput = document.getElementById('customSize');

    if (select.value === '__custom__') {
        customWrap.classList.add('show');
        if (customInput) {
            customInput.focus();
            customInput.required = true;
            customInput.addEventListener('input', autoFillSpecName);
        }
    } else {
        customWrap.classList.remove('show');
        if (customInput) {
            customInput.required = false;
            customInput.value = '';
        }
    }

    autoFillSpecName();
}

// ============================================================
// 新增規格
// ============================================================
function submitAddSpec(event) {
    event.preventDefault();

    const form = document.getElementById('addSpecForm');
    const formData = new FormData(form);
    const btn = document.getElementById('btnAddSpec');

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 新增中...';

    fetch('<?= base_url("admin/specs/add") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message || '規格已新增');

            const currentSchool = document.getElementById('addSpecSchool')?.value
                               || data.data?.school_id
                               || '';

            setTimeout(() => {
                const url = new URL(window.location.href);
                if (currentSchool && currentSchool !== 'global') {
                    url.searchParams.set('school_id', currentSchool);
                } else if (currentSchool === 'global') {
                    url.searchParams.set('school_id', 'global');
                } else {
                    url.searchParams.delete('school_id');
                }
                window.location.href = url.toString();
            }, 800);
        } else {
            toast('error', data.message || '新增失敗');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plus"></i> 新增';
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus"></i> 新增';
    });
}

// ============================================================
// 編輯規格
// ============================================================
function editSpec(id) {
    fetch('<?= base_url("admin/specs/get") ?>/' + id, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const spec = data.data;
            document.getElementById('editSpecId').value = spec.id;
            document.getElementById('editSpecSchool').value = spec.school_id || '';
            document.getElementById('editSpecName').value = spec.name;
            document.getElementById('editSpecSize').value = spec.size;
            document.getElementById('editSpecType').value = spec.type || '基本';
            document.getElementById('editSpecPrice').value = spec.price;
            const editPackageDisplay = document.getElementById('editSpecPackageDisplay');
            if (editPackageDisplay) {
                const ownerId = Number(spec.package_id || 0);
                const owner = specPackageNames[ownerId];
                editPackageDisplay.textContent = ownerId > 0 ? ('所屬套餐：' + (owner || ('套餐 #' + ownerId))) : '不屬套餐（單張計價）';
            }
            const selectedShipping = (spec.shipping_option_ids || []).map(String);
            document.querySelectorAll('.edit-shipping-option').forEach(function(input) {
                input.checked = selectedShipping.includes(input.value);
            });

            document.getElementById('editSpecModal').style.display = 'flex';
        } else {
            toast('error', data.message || '載入失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

function closeEditModal() {
    document.getElementById('editSpecModal').style.display = 'none';
}

function submitEditSpec(event) {
    event.preventDefault();

    const form = document.getElementById('editSpecForm');
    const formData = new FormData(form);
    const id = document.getElementById('editSpecId').value;
    const btn = document.getElementById('btnSaveEdit');

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 儲存中...';

    fetch('<?= base_url("admin/specs/edit") ?>/' + id, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message || '已更新');
            closeEditModal();
            setTimeout(() => location.reload(), 800);
        } else {
            toast('error', data.message || '更新失敗');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> 儲存';
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> 儲存';
    });
}

// ============================================================
// 切換狀態
// ============================================================
function toggleStatus(id) {
    fetch('<?= base_url("admin/specs/toggle-status") ?>/' + id, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message || '狀態已更新');
            setTimeout(() => location.reload(), 500);
        } else {
            toast('error', data.message || '操作失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

// ============================================================
// 刪除規格
// ============================================================
function deleteSpec(id, name) {
    if (!confirm(`確定要刪除「${name}」嗎？\n\n如果有訂單使用，將無法刪除。`)) return;

    fetch('<?= base_url("admin/specs/delete") ?>/' + id, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', data.message || '已刪除');
            setTimeout(() => location.reload(), 500);
        } else {
            toast('error', data.message || '刪除失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

// ============================================================
// Toast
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

// ============================================================
// 初始化
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('specType')?.addEventListener('input', autoFillSpecName);
    document.getElementById('specName')?.addEventListener('input', function() {
        specNameManuallyEdited = true;
    });

    updateSelection();
});

// ============================================================
// 快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('searchInput')?.focus();
    }
});

console.log('✅ 產品規格頁面已初始化（含搜尋、排序、篩選、分頁）');
</script>
<?= $this->endSection() ?>