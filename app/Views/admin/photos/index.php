<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
        現代化設計變量
    ============================================================ */
    :root {
        --admin-bg-card: #ffffff;
        --admin-border-light: #eef2f6;
        --admin-radius-lg: 12px;
        --admin-shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
        --admin-shadow-md: 0 4px 16px rgba(0,0,0,0.08);
        --admin-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        --primary: #e88a2a;
        --primary-dark: #d17a1e;
        --primary-light: #fef3c7;
        --success: #22c55e;
        --danger: #ef4444;
        --info: #3b82f6;
        --warning: #f59e0b;
        --purple: #8b5cf6;
    }

    /* ============================================================
        工具欄
    ============================================================ */
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding: 16px 20px;
        background: var(--admin-bg-card);
        border-radius: var(--admin-radius-lg);
        box-shadow: var(--admin-shadow-sm);
        border: 1px solid var(--admin-border-light);
    }
    .toolbar .left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex: 1;
    }
    .toolbar .right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .toolbar .search-box {
        position: relative;
        min-width: 220px;
    }
    .toolbar .search-box input {
        width: 100%;
        padding: 8px 14px 8px 36px;
        border: 1px solid var(--admin-border-light);
        border-radius: 8px;
        font-size: 13px;
        transition: var(--admin-transition);
        background: #f8fafc;
    }
    .toolbar .search-box input:focus {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.08);
        outline: none;
    }
    .toolbar .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }
    .toolbar .filter-select {
        padding: 8px 14px;
        border: 1px solid var(--admin-border-light);
        border-radius: 8px;
        font-size: 13px;
        background: #f8fafc;
        transition: var(--admin-transition);
        cursor: pointer;
        min-width: 120px;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }
    .toolbar .filter-select:focus {
        border-color: var(--primary);
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.08);
        outline: none;
    }
    .toolbar .btn {
        border-radius: 8px;
        font-size: 13px;
        padding: 8px 16px;
        font-weight: 500;
        transition: var(--admin-transition);
        white-space: nowrap;
    }
    .toolbar .btn-primary {
        background: var(--primary);
        border: none;
        color: #fff;
    }
    .toolbar .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.3);
    }
    .toolbar .btn-outline {
        background: transparent;
        border: 1px solid var(--admin-border-light);
        color: #475569;
    }
    .toolbar .btn-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: rgba(232, 138, 42, 0.04);
    }
    .toolbar .badge-count {
        background: #f1f5f9;
        color: #475569;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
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
        border-radius: 12px;
        border: 2px solid var(--primary-light);
        margin-bottom: 16px;
        flex-wrap: wrap;
        animation: fadeSlideDown 0.3s ease;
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
        color: #475569;
        font-weight: 600;
    }
    .batch-bar .info strong {
        color: var(--primary);
        font-size: 18px;
        padding: 2px 10px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
        transition: var(--admin-transition);
    }
    .batch-bar .btn-sm:hover {
        transform: translateY(-1px);
    }
    .batch-bar .btn-outline-success {
        border: 1px solid #86efac;
        color: #15803d;
        background: #f0fdf4;
    }
    .batch-bar .btn-outline-success:hover {
        background: #dcfce7;
        border-color: var(--success);
    }
    .batch-bar .btn-outline-warning {
        border: 1px solid #fcd34d;
        color: #b45309;
        background: #fffbeb;
    }
    .batch-bar .btn-outline-warning:hover {
        background: #fef3c7;
        border-color: var(--warning);
    }
    .batch-bar .btn-outline-primary {
        border: 1px solid #93c5fd;
        color: #1d4ed8;
        background: #eff6ff;
    }
    .batch-bar .btn-outline-primary:hover {
        background: #dbeafe;
        border-color: var(--info);
    }
    .batch-bar .btn-outline-info {
        border: 1px solid #67e8f9;
        color: #0e7490;
        background: #ecfeff;
    }
    .batch-bar .btn-outline-info:hover {
        background: #cffafe;
    }
    .batch-bar .btn-outline-danger {
        border: 1px solid #fca5a5;
        color: #b91c1c;
        background: #fef2f2;
    }
    .batch-bar .btn-outline-danger:hover {
        background: #fee2e2;
        border-color: var(--danger);
    }
    .batch-bar .btn-outline-secondary {
        border: 1px solid #cbd5e1;
        color: #475569;
        background: #f8fafc;
    }
    .batch-bar .btn-outline-secondary:hover {
        background: #f1f5f9;
    }
    .badge-type.restricted { background: #dbeafe; color: #1e40af; }

    /* ============================================================
        Dropdown Menu
    ============================================================ */
    .dropdown {
        position: relative;
        display: inline-block;
    }
    .dropdown-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        font-size: 12px;
        font-weight: 500;
        color: #475569;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
    }
    .dropdown-toggle:hover {
        border-color: var(--primary);
        background: #fefcf7;
        color: var(--primary);
    }
    .dropdown-toggle .arrow {
        font-size: 10px;
        transition: transform 0.3s ease;
        color: #94a3b8;
    }
    .dropdown-toggle.active .arrow {
        transform: rotate(180deg);
    }
    .dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        min-width: 220px;
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eef2f6;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.10);
        padding: 6px 0;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-4px) scale(0.98);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        list-style: none;
        margin: 0;
    }
    .dropdown-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 500;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        border: none;
        background: transparent;
        width: 100%;
        text-align: left;
    }
    .dropdown-item:hover {
        background: #f8fafc;
        color: var(--primary);
    }
    .dropdown-item .icon {
        width: 20px;
        text-align: center;
        font-size: 14px;
        color: #94a3b8;
    }
    .dropdown-item:hover .icon {
        color: var(--primary);
    }
    .dropdown-item.danger {
        color: var(--danger);
    }
    .dropdown-item.danger:hover {
        background: #fef2f2;
        color: var(--danger);
    }
    .dropdown-item.danger:hover .icon {
        color: var(--danger);
    }
    .dropdown-divider {
        height: 1px;
        margin: 4px 12px;
        background: #eef2f6;
        border: none;
    }

    /* ============================================================
        表格
    ============================================================ */
    .table-wrap {
        background: var(--admin-bg-card);
        border-radius: var(--admin-radius-lg);
        border: 1px solid var(--admin-border-light);
        overflow: hidden;
        box-shadow: var(--admin-shadow-sm);
    }
    .table-wrap table {
        margin-bottom: 0;
        font-size: 13px;
        width: 100%;
    }
    .table-wrap thead {
        background: #f8fafc;
    }
    .table-wrap thead th {
        padding: 12px 14px;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 1px solid var(--admin-border-light);
        white-space: nowrap;
    }
    .table-wrap tbody td {
        padding: 10px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: var(--admin-transition);
    }
    .table-wrap tbody tr:hover {
        background: #fafbfc;
    }
    .table-wrap tbody tr:last-child td {
        border-bottom: none;
    }
    .photo-thumb {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #f1f5f9;
        transition: var(--admin-transition);
        background: #f8fafc;
    }
    .photo-thumb:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .photo-title {
        font-weight: 600;
        color: #0f172a;
    }
    .photo-sub {
        font-size: 12px;
        color: #94a3b8;
        display: block;
        margin-top: 2px;
    }
    .sort-input {
        width: 56px;
        padding: 4px 6px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        text-align: center;
        background: #f8fafc;
        transition: var(--admin-transition);
    }
    .sort-input:focus {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.08);
        outline: none;
    }
    .badge-type {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        margin: 1px 3px 1px 0;
    }
    .badge-type.public { background: #dcfce7; color: #166534; }
    .badge-type.group { background: #dbeafe; color: #1e40af; }
    .badge-type.class { background: #fef3c7; color: #92400e; }
    .badge-type.teacher { background: #fce7f3; color: #9d174d; }
    .badge-type.package { background: #ede9fe; color: #5b21b6; }
    .badge-type.none { background: #f1f5f9; color: #64748b; }
    .badge-type.personal { background: #ede9fe; color: #5b21b6; }
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 500;
    }
    .badge-status.active { background: #dcfce7; color: #166534; }
    .badge-status.inactive { background: #fee2e2; color: #991b1b; }
    .badge-status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .badge-status.active .dot { background: var(--success); }
    .badge-status.inactive .dot { background: var(--danger); }
    .action-btn-group {
        display: flex;
        gap: 4px;
    }
    .action-btn-group .btn {
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: #94a3b8;
        transition: var(--admin-transition);
        cursor: pointer;
    }
    .action-btn-group .btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .action-btn-group .btn-edit:hover { color: var(--primary); background: #fef3c7; }
    .action-btn-group .btn-package:hover { color: var(--purple); background: #ede9fe; }
    .action-btn-group .btn-delete:hover { color: var(--danger); background: #fee2e2; }
    .form-check-input {
        width: 17px;
        height: 17px;
        cursor: pointer;
        border-radius: 4px;
        border: 2px solid #d1d5db;
        transition: var(--admin-transition);
    }
    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.15);
        border-color: var(--primary);
    }
	/* ============================================================
   提示條
============================================================ */
.alert-hint {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    margin-bottom: 16px;
    background: #eff6ff;
    border: 1px solid #93c5fd;
    border-left: 4px solid #3b82f6;
    border-radius: 10px;
    font-size: 13px;
    color: #1e40af;
    animation: fadeSlideDown 0.3s ease;
}
.alert-hint i {
    color: #3b82f6;
    font-size: 16px;
}
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state .icon {
        font-size: 56px;
        color: #d1d5db;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state h4 {
        color: #1e293b;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .empty-state p {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 16px;
    }

    /* ============================================================
        ✅ 分頁
    ============================================================ */
    .pagination-wrapper {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 20px;
        padding: 16px 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #eef2f6;
    }
    .pagination-info {
        font-size: 13px;
        color: #64748b;
    }
    .pagination-info strong {
        color: var(--primary);
        font-weight: 700;
    }
    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .page-btn {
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
    .page-btn:hover {
        border-color: var(--primary);
        background: #fff8f0;
        color: var(--primary);
    }
    .page-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .page-dots {
        padding: 0 4px;
        color: #94a3b8;
    }
    .pagination-per-page {
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pagination-per-page select {
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        background: #f8fafc;
        cursor: pointer;
    }
    .pagination-per-page select:focus {
        border-color: var(--primary);
        outline: none;
    }

    /* ============================================================
        Modal
    ============================================================ */
    .modal-content {
        border-radius: 14px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    .modal-header {
        border-bottom: 1px solid var(--admin-border-light);
        padding: 18px 24px;
    }
    .modal-body {
        padding: 24px;
    }
    .modal-footer {
        border-top: 1px solid var(--admin-border-light);
        padding: 16px 24px;
    }

    /* 規格全選功能 */
    .spec-toolbar {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
        align-items: center;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #eef2f6;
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
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .spec-toolbar .btn-spec-action:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: #fefcf7;
    }
    .spec-toolbar .spec-count {
        margin-left: auto;
        font-size: 12px;
        color: #64748b;
        padding: 3px 10px;
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
    }
    .spec-toolbar .spec-count strong {
        color: var(--primary);
        font-weight: 700;
    }
    .spec-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        max-height: 300px;
        overflow-y: auto;
        padding: 4px 0;
    }
    .spec-grid .form-check {
        padding: 8px 30px;
        border-radius: 8px;
        transition: var(--admin-transition);
        margin: 0;
        border: 1px solid transparent;
    }
    .spec-grid .form-check:hover {
        background: #f8fafc;
        border-color: #e2e8f0;
    }
    .spec-grid .form-check.checked {
        background: #fefcf7;
        border-color: var(--primary-light);
    }
    .spec-grid .form-check-input {
        margin-top: 2px;
    }
    .spec-grid .form-check-label {
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .spec-grid .form-check-label .price {
        color: var(--primary);
        font-size: 12px;
        font-weight: 600;
        margin-left: auto;
    }
    .spec-grid .form-check-label .size-badge {
        font-size: 10px;
        padding: 1px 6px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
    }

    /* 班別多選 */
    .class-checkbox-area {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        max-height: 300px;
        overflow-y: auto;
        padding: 12px;
        background: #fafbfc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .class-checkbox-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        font-weight: 500;
        user-select: none;
    }
    .class-checkbox-item:hover {
        border-color: var(--primary);
        background: #fff8f0;
    }
    .class-checkbox-item.selected {
        border-color: var(--primary);
        background: #fff8f0;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .class-checkbox-item input[type="checkbox"] {
        accent-color: var(--primary);
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .grade-btn {
        padding: 4px 14px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        color: #475569;
    }
    .grade-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    .grade-btn.active {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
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
    @keyframes fadeSlideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 響應式 */
    @media (max-width: 992px) {
        .toolbar .left { flex: 1 1 100%; }
        .toolbar .right { flex: 1 1 100%; justify-content: flex-start; }
        .toolbar .search-box { min-width: 100%; }
        .spec-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .toolbar { padding: 14px 16px; gap: 8px; }
        .toolbar .filter-select { min-width: 100px; font-size: 12px; padding: 6px 12px; }
        .table-wrap table { font-size: 12px; }
        .table-wrap thead th { font-size: 10px; padding: 8px 10px; }
        .table-wrap tbody td { padding: 8px 10px; }
        .photo-thumb { width: 40px; height: 40px; }
        .batch-bar { padding: 10px 14px; gap: 6px; }
        .batch-bar .info { font-size: 12px; }
        .batch-bar .btn-sm { font-size: 11px; padding: 4px 10px; }
        .action-btn-group .btn { padding: 3px 8px; font-size: 12px; }
        .toast-modern { bottom: 16px; right: 16px; left: 16px; max-width: none; font-size: 13px; }
        .class-checkbox-area { max-height: 200px; }
        .class-checkbox-item { font-size: 13px; padding: 6px 10px; }
        .pagination-wrapper { flex-direction: column; gap: 12px; }
        .page-btn { min-width: 32px; height: 32px; font-size: 13px; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<?php
// ============================================================
// ✅ 準備篩選參數（用於 URL）
// ============================================================
$filterParams = array_filter([
    'school_id' => $selected_school ?? '',
    'class' => $selected_class ?? '',
    'type' => $selected_type ?? '',
    'status' => $selected_status ?? '',
    'academic_year_id' => $selected_academic_year ?? '',
    'search' => $search ?? '',
    'no_spec' => $no_spec ?? '',
    'sort_by' => $sort_by ?? '',
    'sort_dir' => $sort_dir ?? '',
    'per_page' => $pagination['perPage'] ?? 24,
], function($v) { return $v !== '' && $v !== null; });

$filterQuery = http_build_query($filterParams);
$filterSuffix = $filterQuery ? '?' . $filterQuery : '';
?>

<!-- ============================================================
    工具欄
============================================================ -->
<div class="toolbar">
    <div class="left">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="搜尋相片..." value="<?= esc($search ?? '') ?>">
        </div>
        <select class="filter-select" id="schoolFilter" name="school_id">
            <option value="">全部學校</option>
            <?php foreach ($schools as $id => $name): ?>
            <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>><?= esc($name) ?></option>
            <?php endforeach; ?>
        </select>
        <select class="filter-select" id="academicYearFilter" name="academic_year_id">
            <option value="">全部學年</option>
            <?php foreach ($academic_years as $year): ?>
            <option value="<?= $year['id'] ?>" 
                <?= ($selected_academic_year ?? 0) == $year['id'] ? 'selected' : '' ?>>
                <?= esc($year['name']) ?>
                <?= $year['is_current'] ? ' (當前)' : '' ?>
            </option>
            <?php endforeach; ?>
        </select>
        <select class="filter-select" id="specFilter">
			<option value="" <?= empty($no_spec) && empty($selected_spec) ? 'selected' : '' ?>>全部規格狀態</option>
			<option value="none" <?= ($no_spec ?? '') === '1' ? 'selected' : '' ?>>⚠️ 未設定規格</option>
			<option value="" disabled>──────────</option>
			<?php foreach ($all_specs as $spec): ?>
			<option value="<?= $spec['id'] ?>" 
					<?= ($selected_spec ?? 0) == $spec['id'] ? 'selected' : '' ?>>
				📸 <?= esc($spec['name']) ?> (<?= esc($spec['size']) ?>) - $<?= number_format($spec['price'], 2) ?>
			</option>
			<?php endforeach; ?>
		</select>
        <select class="filter-select" id="typeFilter">
            <option value="">全部類型</option>
            <option value="class" <?= ($selected_type ?? '') == 'class' ? 'selected' : '' ?>>📚 班相</option>
            <option value="grade" <?= ($selected_type ?? '') == 'grade' ? 'selected' : '' ?>>🏫 級相</option>
            <option value="teacher" <?= ($selected_type ?? '') == 'teacher' ? 'selected' : '' ?>>👨‍🏫 老師相</option>
            <option value="public" <?= ($selected_type ?? '') == 'public' ? 'selected' : '' ?>>🌍 公共相片</option>
            <option value="package" <?= ($selected_type ?? '') == 'package' ? 'selected' : '' ?>>📦 套餐相片</option>
            <option value="personal" <?= ($selected_type ?? '') == 'personal' ? 'selected' : '' ?>>👤 個人相片</option>
            <option value="uncategorized" <?= ($selected_type ?? '') == 'uncategorized' ? 'selected' : '' ?>>❓ 未分類</option>
        </select>
        <select class="filter-select" id="statusFilter">
            <option value="">全部狀態</option>
            <option value="active" <?= ($selected_status ?? '') == 'active' ? 'selected' : '' ?>>✅ 啟用</option>
            <option value="inactive" <?= ($selected_status ?? '') == 'inactive' ? 'selected' : '' ?>>⛔ 停用</option>
        </select>
		<select class="filter-select" id="sortFilter">
			<option value="">預設排序</option>
			<option value="id_desc" <?= ($sort_by ?? '') === 'id_desc' ? 'selected' : '' ?>>最新新增</option>
			<option value="id_asc" <?= ($sort_by ?? '') === 'id_asc' ? 'selected' : '' ?>>最舊新增</option>
			<option value="created_at_desc" <?= ($sort_by ?? '') === 'created_at_desc' ? 'selected' : '' ?>>上傳時間（新→舊）</option>
			<option value="created_at_asc" <?= ($sort_by ?? '') === 'created_at_asc' ? 'selected' : '' ?>>上傳時間（舊→新）</option>
			<option value="sort_order" <?= ($sort_by ?? '') === 'sort_order' ? 'selected' : '' ?>>排序值</option>
			<option value="photo_no" <?= ($sort_by ?? '') === 'photo_no' ? 'selected' : '' ?>>班別＋編號</option>
			<option value="title" <?= ($sort_by ?? '') === 'title' ? 'selected' : '' ?>>標題</option>
			<option value="class_name" <?= ($sort_by ?? '') === 'class_name' ? 'selected' : '' ?>>班別</option>
		</select>
        <span class="badge-count" id="photoCount">
            共 <?= $pagination['total'] ?? count($photos ?? []) ?> 張
        </span>
    </div>
    <div class="right">
        <?php if (!empty($has_filters)): ?>
        <button class="btn btn-outline" onclick="clearFilters()" title="清除篩選">
            <i class="fas fa-times"></i> 清除篩選
        </button>
        <?php endif; ?>
		<!-- ✅ 全選此類型 -->
		<button class="btn btn-outline" onclick="selectAllByType()" title="全選當前頁面同類型相片">
			<i class="fas fa-check-double"></i> 全選此類型
		</button>
        <a href="<?= base_url('admin/photos/wizard') ?>" class="btn btn-outline">
            <i class="fas fa-wand-magic-sparkles"></i> 分班向導
        </a>
        <a href="<?= base_url('admin/photos/upload?school_id=' . ($selected_school ?? '')) ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> 上傳
        </a>
        <button class="btn btn-outline" onclick="location.reload()" title="重新整理">
            <i class="fas fa-sync-alt"></i>
        </button>
    </div>
</div>
<?php if (empty($selected_school)): ?>
<div class="alert-hint" id="schoolHint">
    <i class="fas fa-info-circle"></i>
    <span>提示：若要使用「指定班別」功能，請先在上方選擇學校。</span>
</div>
<?php endif; ?>
<!-- ============================================================
    批量操作欄
============================================================ -->
<div class="batch-bar" id="batchBar">
    <div class="info">
        <i class="fas fa-check-circle" style="color:var(--primary);"></i>
        已選 <strong id="selectedCount">0</strong> 張
    </div>
    <span class="divider"></span>
    <button class="btn btn-sm btn-outline-success" onclick="bulkAction('activate')">
        <i class="fas fa-check"></i> 啟用
    </button>
    <button class="btn btn-sm btn-outline-warning" onclick="bulkAction('deactivate')">
        <i class="fas fa-pause"></i> 停用
    </button>
    
    <!-- 設為類型 Dropdown -->
    <div class="dropdown">
        <button class="dropdown-toggle" id="dropdownBtn">
            <i class="fas fa-tag"></i> 設為類型
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </button>
        <ul class="dropdown-menu" id="dropdownMenu">
            <li><a class="dropdown-item" data-field="is_class_photo" data-value="1"><span class="icon">📚</span> 班相</a></li>
            <li><a class="dropdown-item" data-field="is_teacher_photo" data-value="1"><span class="icon">👨‍🏫</span> 老師相</a></li>
            <li><a class="dropdown-item" data-field="is_public" data-value="1"><span class="icon">🌍</span> 公共相片</a></li>
            <li><a class="dropdown-item" data-field="is_package_photo" data-value="1"><span class="icon">📦</span> 套餐相片</a></li>
            <li class="dropdown-divider"></li>
            <li><a class="dropdown-item danger" data-field="is_class_photo" data-value="0"><span class="icon">✕</span> 取消班相</a></li>
            <li><a class="dropdown-item danger" data-field="is_group_photo" data-value="0"><span class="icon">✕</span> 取消級相</a></li>
            <li><a class="dropdown-item danger" data-field="is_teacher_photo" data-value="0"><span class="icon">✕</span> 取消老師相</a></li>
            <li><a class="dropdown-item danger" data-field="is_public" data-value="0"><span class="icon">✕</span> 取消公共相片</a></li>
            <li><a class="dropdown-item danger" data-field="is_package_photo" data-value="0"><span class="icon">✕</span> 取消套餐相片</a></li>
        </ul>
    </div>

    <button class="btn btn-sm btn-outline-primary" onclick="openBulkClassModal()">
        <i class="fas fa-users"></i> 指定班別
    </button>

    <button class="btn btn-sm btn-outline-info" onclick="openBulkTypeModal()">
        <i class="fas fa-tags"></i> 指定類型
    </button>

    <button class="btn btn-sm btn-outline-secondary" onclick="openYearModal()">
        <i class="fas fa-calendar-alt"></i> 指定學年
    </button>
    
    <button class="btn btn-sm btn-outline-info" onclick="openSpecModal()">
        <i class="fas fa-tags"></i> 指定規格
    </button>
    <button class="btn btn-sm btn-outline-danger" onclick="bulkAction('delete')">
        <i class="fas fa-trash"></i> 刪除
    </button>
    <button class="btn btn-sm btn-outline-secondary" onclick="bulkAction('export')">
        <i class="fas fa-download"></i> 匯出
    </button>
    <button class="btn btn-sm btn-outline-danger" onclick="clearSelection()">
        <i class="fas fa-times"></i> 清除選擇
    </button>
</div>

<?php if (($no_spec_count ?? 0) > 0): ?>
<?php
    $noSpecLinkParams = $filterParams;
    unset($noSpecLinkParams['spec_id']);
    $noSpecLinkParams['no_spec'] = '1';
    $noSpecLinkParams['page'] = 1;
?>
<div style="margin:0 0 14px; padding:12px 16px; border:1px solid #fdba74; background:#fff7ed; border-radius:10px; color:#9a3412; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
    <span><i class="fas fa-exclamation-triangle"></i> 有 <strong><?= (int)$no_spec_count ?></strong> 張相片未選擇任何規格，家長打開後沒有規格可選。</span>
    <?php if (($no_spec ?? '') !== '1'): ?>
    <a href="<?= base_url('admin/photos') ?>?<?= http_build_query($noSpecLinkParams) ?>" class="btn btn-sm" style="background:#ea580c; color:#fff; border-radius:8px;">查看這些相片</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ============================================================
    相片列表
============================================================ -->
<div class="table-wrap">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="38"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                    <th width="56">縮圖</th>
                    <th class="sortable" data-sort="photo_no">相片資訊 <i class="fas fa-sort"></i></th>
                    <th>相片分類</th>
                    <th>規格</th>
                    <th class="sortable" data-sort="class_name">班別 <i class="fas fa-sort"></i></th>
                    <th class="sortable" data-sort="academic_year_id">學年 <i class="fas fa-sort"></i></th>
                    <th>類型</th>
                    <th class="sortable" data-sort="sort_order">排序 <i class="fas fa-sort"></i></th>
                    <th>狀態</th>
                    <th width="110">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($photos)): ?>
                <?php foreach ($photos as $photo): ?>
                <tr data-id="<?= $photo['id'] ?>"
                    data-type="<?php
                        if (!empty($photo['is_personal_photo'])) echo 'personal';
                        elseif (!empty($photo['is_group_photo'])) echo 'grade';
                        elseif (!empty($photo['is_class_photo'])) echo 'class';
                        elseif (!empty($photo['is_teacher_photo'])) echo 'teacher';
                        elseif (!empty($photo['is_public'])) echo 'public';
                        elseif (!empty($photo['is_package_photo'])) echo 'package';
                        else echo 'uncategorized';
                    ?>">
                    <td><input type="checkbox" class="form-check-input photo-check" value="<?= $photo['id'] ?>"></td>
                    <td>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                             alt="<?= esc($photo['title'] ?? $photo['photo_no']) ?>"
                             class="photo-thumb"
                             loading="lazy"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </td>
                    <td>
                        <div class="photo-title">
                            <?= esc(photo_name_with_class($photo['photo_no'] ?? '', $photo['class_name'] ?? '')) ?>
                            <?php if (!empty($photo['package_name'])): ?>
                            <span class="badge-type package" style="font-size:12px; padding:0 8px;">已屬<?= esc($photo['package_name']) ?></span>
                            <?php elseif (!empty($photo['is_package_photo'])): ?>
                            <span class="badge-type package" style="font-size:12px; padding:0 8px;">套餐</span>
                            <?php endif; ?>
                        </div>
                        <span class="photo-sub">
                            <?= esc($photo['title'] ?? '無標題') ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $photoTypeName = '';
                        foreach ($photo_types ?? [] as $photoType) {
                            if ((int) ($photoType['id'] ?? 0) === (int) ($photo['photo_type_id'] ?? 0)) {
                                $photoTypeName = (string) ($photoType['name'] ?? '');
                                break;
                            }
                        }
                        ?>
                        <?php if ($photoTypeName !== ''): ?>
                        <span class="badge-type package"><?= esc($photoTypeName) ?></span>
                        <?php else: ?>
                        <span class="badge-type none">單張</span>
                        <?php endif; ?>
                    </td>
                    <td style="max-width:220px;">
                        <?php if (empty($photo['spec_labels'])): ?>
                        <span class="badge-type" style="background:#fff7ed; color:#c2410c; border:1px solid #fdba74;">未選規格</span>
                        <?php else: ?>
                            <?php foreach ($photo['spec_labels'] as $specLabel): ?>
                            <span class="badge-type class"><?= esc($specLabel) ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td>
						<?php 
						if (!empty($photo['is_class_photo'])):
							$allClasses = [];
							if (!empty($photo['class_name'])) {
								$allClasses = array_map('trim', explode(',', $photo['class_name']));
							}
							if (!empty($photo['restricted_to'])) {
								$restricted = array_map('trim', explode(',', $photo['restricted_to']));
								$allClasses = array_unique(array_merge($allClasses, $restricted));
							}
							$allClasses = array_values(array_filter($allClasses));
							sort($allClasses);
							?>
							<?php if (empty($allClasses)): ?>
								<span style="color:#999;">-</span>
							<?php else: ?>
								<?php foreach ($allClasses as $cls): ?>
								<span class="badge bg-light text-dark border" style="margin-right:4px;">
									<?= esc($cls) ?>
								</span>
								<?php endforeach; ?>
							<?php endif; ?>
						<?php elseif (!empty($photo['is_group_photo'])):
							$gradeList = model('App\Models\PhotoModel')->listGradeLevels($photo);
							?>
							<?php foreach ($gradeList as $gradeLabel): ?>
							<span class="badge bg-info text-dark border" style="margin-right:4px;">
								<?= esc($gradeLabel) ?> 年級
							</span>
							<?php endforeach; ?>
							<?php if (empty($gradeList)): ?>
							<span style="color:#999;">-</span>
							<?php endif; ?>
						<?php elseif (!empty($photo['is_teacher_photo']) || !empty($photo['is_public'])): ?>
							<span style="color:#94a3b8; font-style:italic;">不用設定</span>
						<?php else:
							$allClasses = [];
							if (!empty($photo['class_name'])) {
								$allClasses = array_map('trim', explode(',', $photo['class_name']));
							}
							if (!empty($photo['restricted_to'])) {
								$restricted = array_map('trim', explode(',', $photo['restricted_to']));
								$allClasses = array_unique(array_merge($allClasses, $restricted));
							}
							$allClasses = array_values(array_filter($allClasses));
							sort($allClasses);
							?>
							<?php if (empty($allClasses)): ?>
								<span style="color:#999;">-</span>
							<?php else: ?>
								<?php foreach ($allClasses as $cls): ?>
								<span class="badge bg-light text-dark border" style="margin-right:4px;">
									<?= esc($cls) ?>
								</span>
								<?php endforeach; ?>
							<?php endif; ?>
						<?php endif; ?>
					</td>
                    <td>
                        <?php 
                        $yearName = '';
                        foreach ($academic_years as $year) {
                            if ($year['id'] == ($photo['academic_year_id'] ?? 0)) {
                                $yearName = $year['name'];
                                break;
                            }
                        }
                        echo esc($yearName ?: '未設定');
                        ?>
                    </td>
                    <td>
                        <?php
                        $visibility = 'none';
                        $visibilityLabel = '未設定';
                        $visibilityClass = 'none';

                        if (!empty($photo['is_personal_photo'])) {
                            $visibility = 'personal';
                            $visibilityLabel = '👤 只有本人';
                            $visibilityClass = 'personal';
                        } elseif (!empty($photo['is_public'])) {
                            $visibility = 'public';
                            $visibilityLabel = '🌍 全校可見';
                            $visibilityClass = 'public';
                        } elseif (!empty($photo['is_group_photo'])) {
                            $visibility = 'grade';
                            $gList = model('App\Models\PhotoModel')->listGradeLevels($photo);
                            $visibilityLabel = '🏫 級相' . (!empty($gList) ? '（' . implode('、', $gList) . '年級）' : '');
                            $visibilityClass = 'class';
                        } elseif (!empty($photo['is_class_photo'])) {
                            $visibility = 'class';
                            $visibilityLabel = '📚 班相';
                            $visibilityClass = 'class';
                        } elseif (!empty($photo['is_teacher_photo'])) {
                            $visibility = 'teacher';
                            $visibilityLabel = '👨‍🏫 老師';
                            $visibilityClass = 'teacher';
                        } elseif (!empty($photo['restricted_to'])) {
                            $visibility = 'restricted';
                            $visibilityLabel = '🔒 特定';
                            $visibilityClass = 'restricted';
                        }
                        ?>
                        <span class="badge-type <?= $visibilityClass ?>"><?= $visibilityLabel ?></span>
                        
                        <?php if (!empty($photo['is_personal_photo'])): ?>
                            <span class="badge-type personal">
                                👤 <?= esc($photo['personal_student_name'] ?? '未知') ?>
                                <?php if (!empty($photo['personal_class_name']) && !empty($photo['personal_student_no'])): ?>
                                （<?= esc($photo['personal_class_name']) ?>-<?= esc($photo['personal_student_no']) ?>）
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <input type="number" class="sort-input" value="<?= $photo['sort_order'] ?? 0 ?>" 
                               data-id="<?= $photo['id'] ?>" min="0" onchange="updateSort(this)">
                    </td>
                    <td>
                        <span class="badge-status <?= $photo['is_active'] ? 'active' : 'inactive' ?>">
                            <span class="dot"></span>
                            <?= $photo['is_active'] ? '啟用' : '停用' ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btn-group">
                            <a href="<?= base_url('admin/photos/edit/' . $photo['id']) ?>" class="btn btn-edit" title="編輯">
                                <i class="fas fa-pen"></i>
                            </a>
                            <button class="btn btn-package" onclick="togglePackage(<?= $photo['id'] ?>, this)" title="切換套餐">
                                <i class="fas <?= $photo['is_package_photo'] ? 'fa-gift' : 'fa-box' ?>"></i>
                            </button>
                            <button class="btn btn-delete" onclick="deletePhoto(<?= $photo['id'] ?>)" title="刪除">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="fas fa-images icon"></i>
                            <h4>尚無相片</h4>
                            <p>點擊右上角「上傳」新增相片</p>
                            <a href="<?= base_url('admin/photos/upload') ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> 上傳相片
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================
     ✅ 分頁
============================================================ -->
<?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
<div class="pagination-wrapper">
    <div class="pagination-info">
        顯示 
        <strong><?= (($pagination['currentPage'] - 1) * $pagination['perPage']) + 1 ?></strong>
        - 
        <strong><?= min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']) ?></strong>
        筆，共 
        <strong><?= $pagination['total'] ?></strong> 
        筆相片
    </div>
    
    <div class="pagination-controls">
        <!-- 第一頁 -->
        <?php if ($pagination['currentPage'] > 1): ?>
        <a href="<?= $buildPageUrl(1) ?>" class="page-btn" title="第一頁">
            <i class="fas fa-angle-double-left"></i>
        </a>
        <?php endif; ?>
        
        <!-- 上一頁 -->
        <?php if ($pagination['currentPage'] > 1): ?>
        <a href="<?= $buildPageUrl($pagination['currentPage'] - 1) ?>" class="page-btn">
            <i class="fas fa-angle-left"></i>
        </a>
        <?php endif; ?>
        
        <!-- 頁碼 -->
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
        
        <!-- 下一頁 -->
        <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
        <a href="<?= $buildPageUrl($pagination['currentPage'] + 1) ?>" class="page-btn">
            <i class="fas fa-angle-right"></i>
        </a>
        <?php endif; ?>
        
        <!-- 最後一頁 -->
        <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
        <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn" title="最後一頁">
            <i class="fas fa-angle-double-right"></i>
        </a>
        <?php endif; ?>
    </div>
    
    <!-- 每頁數量 -->
    <div class="pagination-per-page">
        每頁
        <select onchange="changePerPage(this.value)">
            <option value="12" <?= $pagination['perPage'] == 12 ? 'selected' : '' ?>>12</option>
            <option value="24" <?= $pagination['perPage'] == 24 ? 'selected' : '' ?>>24</option>
            <option value="48" <?= $pagination['perPage'] == 48 ? 'selected' : '' ?>>48</option>
            <option value="96" <?= $pagination['perPage'] == 96 ? 'selected' : '' ?>>96</option>
        </select>
        筆
    </div>
</div>
<?php endif; ?>

<!-- ============================================================
    規格 Modal
============================================================ -->
<div class="modal fade" id="specModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-tags" style="color:var(--primary);"></i> 
                    批量更新規格
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">操作方式</label>
                    <select class="form-select" id="specAction" style="border-radius:8px; font-size:13px;">
                        <option value="replace">🔄 替換（只保留選擇的規格）</option>
                        <option value="add">➕ 新增（保留現有規格）</option>
                        <option value="remove">➖ 移除（只移除選擇的規格）</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">選擇規格</label>
                    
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
                    
                    <div class="spec-grid" id="specGrid">
                        <?php if (!empty($all_specs)): ?>
                            <?php foreach ($all_specs as $spec): ?>
                            <div class="form-check">
                                <input class="form-check-input spec-checkbox" type="checkbox" 
                                       name="spec_ids[]" value="<?= $spec['id'] ?>" 
                                       id="spec_<?= $spec['id'] ?>"
                                       data-price="<?= $spec['price'] ?>"
                                       data-size="<?= esc($spec['size']) ?>">
                                <label class="form-check-label" for="spec_<?= $spec['id'] ?>">
                                    <?= esc($spec['name']) ?>
                                    <span class="size-badge"><?= esc($spec['size']) ?></span>
                                    <span class="price">$<?= number_format($spec['price'], 2) ?></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted" style="grid-column: 1/-1; text-align:center; padding:20px 0;">
                                <i class="fas fa-info-circle"></i> 尚無規格，請先到 <a href="<?= base_url('admin/specs') ?>">規格管理</a> 新增
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="alert alert-light" style="border-radius:8px; font-size:13px; background:#f8fafc; border:1px solid #eef2f6;">
                    <i class="fas fa-info-circle" style="color:var(--primary);"></i>
                    已選 <strong id="modalSelectedCount">0</strong> 張相片
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:8px;">取消</button>
                <button type="button" class="btn btn-primary" onclick="confirmSpecUpdate()" style="border-radius:8px; background:var(--primary); border-color:var(--primary);">
                    <i class="fas fa-check"></i> 確認更新
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
    批次指定班別 Modal
============================================================ -->
<div class="modal fade" id="bulkClassModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#fff8f0,#fff0e0);">
                <h5 class="modal-title">
                    <i class="fas fa-users" style="color:#e88a2a;"></i>
                    批次指定班別
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:13px;">操作方式</label>
                    <select id="bulkClassMode" class="form-select" style="border-radius:8px; font-size:13px;" onchange="onBulkClassModeChange()">
                        <option value="replace">🔄 指定（覆蓋原有班別；該班學生及老師可看）</option>
                        <option value="merge">🔀 合拼設定（合併至現有班別；該班學生及老師可看）</option>
                        <option value="remove">➖ 移除班別</option>
                    </select>
                    <div id="bulkClassModeHint" class="mt-2" style="font-size:12px; color:#64748b; line-height:1.5;">
                        指定班別後，該班學生及老師可選購。老師相仍然只有老師可看。
                    </div>
                </div>

                <div id="classSelectArea">
                    <label class="form-label fw-bold" style="font-size:13px;">
                        選擇班別
                        <span class="text-muted" style="font-size:12px;font-weight:400;">
                            （可多選，例如 F6 可選 6A-6E）
                        </span>
                    </label>

                    <div class="mb-2 d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectAllClasses()">
                            <i class="fas fa-check-double"></i> 全選
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearAllClasses()">
                            <i class="fas fa-times"></i> 取消全選
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="invertClasses()">
                            <i class="fas fa-exchange-alt"></i> 反選
                        </button>
                    </div>

                    <div class="mb-2 d-flex flex-wrap gap-2" id="gradeQuickSelect"></div>

                    <div id="classCheckboxArea" class="class-checkbox-area"></div>

                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:13px;">
                        <i class="fas fa-info-circle" style="color:#e88a2a;"></i>
                        已選 <strong id="selectedClassCount">0</strong> 個班別
                        <span id="selectedClassList" class="text-muted ms-2"></span>
                    </div>
                </div>

                <div class="alert alert-info mt-3 mb-0" style="font-size:13px; border-radius:8px;">
                    <i class="fas fa-image"></i>
                    將影響 <strong id="affectedPhotoCount">0</strong> 張相片
                    <span id="teacherVisibilityNote" class="d-block mt-1" style="color:#1e40af;">
                        <i class="fas fa-chalkboard-teacher"></i> 可看對象：選定班別的學生及老師
                    </span>
                </div>

                <div id="bulkClassError" class="text-danger mt-2" style="font-size:13px;min-height:18px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:8px;">
                    <i class="fas fa-times"></i> 取消
                </button>
                <button type="button" class="btn btn-primary" id="btnConfirmBulkClass"
                        style="background:#e88a2a;border-color:#e88a2a; border-radius:8px;">
                    <i class="fas fa-check"></i> 確認指定
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
    批次指定類型 Modal（與編輯頁「誰可以看到這張相片？」一致）
============================================================ -->
<div class="modal fade" id="bulkTypeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#fff8f0,#fff0e0);">
                <h5 class="modal-title">
                    <i class="fas fa-eye" style="color:#e88a2a;"></i>
                    誰可以看到這些相片？
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:13px;">只能選擇一個選項</label>
                    <div class="d-flex flex-column gap-2">
                        <label class="class-checkbox-item" style="justify-content:flex-start;">
                            <input type="radio" name="bulkType" value="public">
                            <span>🌍 所有人 — 任何登入的學生和老師都可以看到</span>
                        </label>
                        <label class="class-checkbox-item" style="justify-content:flex-start;">
                            <input type="radio" name="bulkType" value="teacher">
                            <span>👨‍🏫 只有老師 — 僅限老師身份的帳號可以看到</span>
                        </label>
                        <label class="class-checkbox-item" style="justify-content:flex-start;">
                            <input type="radio" name="bulkType" value="class">
                            <span>📚 班相 — 指定班級的學生及老師可見</span>
                        </label>
                        <div id="bulkTypeClassArea" style="display:none; margin:4px 0 8px 28px;">
                            <label class="form-label fw-semibold" style="font-size:12px; margin-bottom:6px;">指定班別（可多選）</label>
                            <div id="bulkTypeClassChecks" class="d-flex flex-wrap gap-2"></div>
                        </div>
                        <label class="class-checkbox-item" style="justify-content:flex-start;">
                            <input type="radio" name="bulkType" value="grade">
                            <span>🏫 級相 — 該年級學生及老師都可看</span>
                        </label>
                        <div id="bulkGradeArea" style="display:none; margin:4px 0 8px 28px;">
                            <label class="form-label fw-semibold" style="font-size:12px; margin-bottom:6px;">指定年級（可多選）</label>
                            <div class="d-flex flex-wrap gap-2">
                                <?php
                                $bulkGradeOptions = model('App\Models\PhotoModel')->buildGradeOptions($classes ?? []);
                                foreach ($bulkGradeOptions as $g):
                                ?>
                                <label class="class-checkbox-item" style="justify-content:flex-start;">
                                    <input type="checkbox" class="bulk-grade-check" value="<?= esc($g) ?>">
                                    <?= esc($g) ?>年級
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <label class="class-checkbox-item" style="justify-content:flex-start;">
                            <input type="radio" name="bulkType" value="personal">
                            <span>👤 只有本人 — 個人相片（需於編輯頁對應學生）</span>
                        </label>
                    </div>
                </div>
                <div class="alert alert-light" style="border-radius:8px; font-size:13px; background:#f8fafc; border:1px solid #eef2f6;">
                    <i class="fas fa-info-circle" style="color:var(--primary);"></i>
                    已選 <strong id="typeModalSelectedCount">0</strong> 張相片
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:8px;">取消</button>
                <button type="button" class="btn btn-primary" onclick="confirmBulkType()" 
                        style="border-radius:8px; background:var(--primary); border-color:var(--primary);">
                    <i class="fas fa-check"></i> 確認
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
    批次指定相片分類（套餐／單張）
============================================================ -->
<div class="modal fade" id="photoCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#fff8f0,#fff0e0);">
                <h5 class="modal-title">
                    <i class="fas fa-gift" style="color:#e88a2a;"></i>
                    批次指定相片分類
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-column gap-2">
                    <label class="class-checkbox-item" style="justify-content:flex-start;">
                        <input type="radio" name="bulkPhotoCategory" value="0" checked>
                        <span>單張（不入套餐）</span>
                    </label>
                    <?php foreach ($photo_types ?? [] as $type): ?>
                    <label class="class-checkbox-item" style="justify-content:flex-start;">
                        <input type="radio" name="bulkPhotoCategory" value="<?= (int) $type['id'] ?>">
                        <span><?= esc($type['name']) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="alert alert-light mt-3 mb-0" style="border-radius:8px; font-size:13px; background:#f8fafc; border:1px solid #eef2f6;">
                    已選 <strong id="photoCategorySelectedCount">0</strong> 張。選了套餐使用的分類才會計入套餐，選「單張」就只按規格價錢賣。
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:8px;">取消</button>
                <button type="button" class="btn btn-primary" onclick="confirmPhotoCategory()"
                        style="border-radius:8px; background:#e88a2a; border-color:#e88a2a;">
                    <i class="fas fa-check"></i> 確認
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
    指定學年 Modal
============================================================ -->
<div class="modal fade" id="yearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt" style="color:var(--primary);"></i>
                    批次指定學年
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($current_year)): ?>
                    <div class="alert alert-info" style="border-radius:8px; font-size:13px;">
                        <i class="fas fa-info-circle"></i>
                        目前系統只允許上載到<strong>當前學年</strong>，避免相片掛錯學年。
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">學年</label>
                        <input type="text" class="form-control" 
                               value="<?= esc($current_year['name']) ?>" 
                               readonly
                               style="border-radius:8px; font-size:14px; background:#f8fafc; cursor:not-allowed;">
                        <input type="hidden" id="yearSelect" value="<?= $current_year['id'] ?>">
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        系統尚未設定當前學年，請先至「學校管理 → 學年管理」設定。
                    </div>
                <?php endif; ?>
                
                <div class="alert alert-light" style="border-radius:8px; font-size:13px; background:#f8fafc; border:1px solid #eef2f6;">
                    <i class="fas fa-info-circle" style="color:var(--primary);"></i>
                    已選 <strong id="yearModalSelectedCount">0</strong> 張相片
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:8px;">取消</button>
                <button type="button" class="btn btn-primary" onclick="confirmYearUpdate()" 
                        style="border-radius:8px; background:var(--primary); border-color:var(--primary);"
                        <?= empty($current_year) ? 'disabled' : '' ?>>
                    <i class="fas fa-check"></i> 確認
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
// 狀態
// ============================================================
let selectedIds = [];
let specModalInstance = null;
let bulkClassModalInstance = null;
let bulkTypeModalInstance = null;
let yearModalInstance = null;

const CLASS_OPTIONS = <?= json_encode(array_column($classes ?? [], 'class_name')) ?>;

// ============================================================
// 選擇 / 全選
// ============================================================
const selectAll = document.getElementById('selectAll');
const checks = document.querySelectorAll('.photo-check');

function updateSelection() {
	const currentPageChecked = Array.from(document.querySelectorAll('.photo-check:checked'))
        .map(cb => cb.value);
    selectedIds = currentPageChecked;
    window.selectedIds = selectedIds;
    const count = selectedIds.length;
    const bar = document.getElementById('batchBar');
    const counter = document.getElementById('selectedCount');
    
    if (count > 0) {
        bar.classList.add('show');
        counter.textContent = count;
    } else {
        bar.classList.remove('show');
    }

    if (selectAll) {
        const total = document.querySelectorAll('.photo-check').length;
        selectAll.checked = total > 0 && count === total;
        selectAll.indeterminate = count > 0 && count < total;
    }
}

function clearSelection() {
    document.querySelectorAll('.photo-check').forEach(cb => cb.checked = false);
    if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
    }
    selectedIds = [];
    window.selectedIds = [];
    updateSelection();
}

selectAll?.addEventListener('change', function() {
    checks.forEach(cb => cb.checked = this.checked);
    updateSelection();
});
checks.forEach(cb => cb.addEventListener('change', updateSelection));

// ============================================================
// ✅ Toolbar 篩選參數（與畫面下拉一致）
// ============================================================
function buildToolbarFilterParams(includeSubmitFlag = false) {
    const params = new URLSearchParams();

    const schoolId = document.getElementById('schoolFilter')?.value || '';
    const academicYearId = document.getElementById('academicYearFilter')?.value || '';
    const typeFilter = document.getElementById('typeFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    const sortBy = document.getElementById('sortFilter')?.value || '';
    const search = document.getElementById('searchInput')?.value || '';
    const specFilter = document.getElementById('specFilter')?.value || '';

    if (schoolId) params.set('school_id', schoolId);
    if (academicYearId) params.set('academic_year_id', academicYearId);
    if (typeFilter) params.set('type', typeFilter);
    if (statusFilter) params.set('status', statusFilter);
    if (sortBy) params.set('sort_by', sortBy);
    if (search) params.set('search', search);

    if (specFilter === 'none') {
        params.set('no_spec', '1');
    } else if (specFilter) {
        params.set('spec_id', specFilter);
    } else if (includeSubmitFlag) {
        // 明確清除規格篩選（配合後端 replaceFilters）
        params.set('clear_spec', '1');
    }

    if (includeSubmitFlag) {
        params.set('filter_submit', '1');
        params.set('page', '1');
    }

    return params;
}

function applyToolbarFilters() {
    const params = buildToolbarFilterParams(true);
    window.location.href = '<?= base_url("admin/photos") ?>?' + params.toString();
}

// ============================================================
// ✅ 全選此類型（目前篩選類型；若未篩選則全選當頁同類型）
// ============================================================
function buildPhotoFilterParams() {
    return buildToolbarFilterParams(false);
}

async function selectAllByType() {
    const typeFilter = document.getElementById('typeFilter')?.value || '';
    const params = buildPhotoFilterParams();

    if (typeFilter) {
        params.set('type', typeFilter);
    } else {
        // 未篩選類型時：以第一張勾選／第一列的類型為準
        const firstChecked = document.querySelector('.photo-check:checked');
        const refRow = firstChecked
            ? firstChecked.closest('tr')
            : document.querySelector('tbody tr[data-type]');
        const refType = refRow?.dataset?.type || '';
        if (!refType || refType === 'uncategorized') {
            // 沒有類型參考 → 全選當頁
            document.querySelectorAll('.photo-check').forEach(cb => cb.checked = true);
            if (selectAll) selectAll.checked = true;
            updateSelection();
            toast('info', `已全選當頁 ${document.querySelectorAll('.photo-check').length} 張`);
            return;
        }
        params.set('type', refType === 'grade' ? 'grade' : refType);
    }

    try {
        toast('info', '正在載入此類型全部相片…');
        const res = await fetch('<?= base_url("admin/photos/get-filtered-ids") ?>?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (!data.success) {
            toast('error', data.message || '取得清單失敗');
            return;
        }
        const ids = (data.data?.ids || []).map(String);
        if (ids.length === 0) {
            toast('warning', '此類型沒有相片');
            return;
        }

        // 勾選當頁符合的
        let pageCount = 0;
        document.querySelectorAll('.photo-check').forEach(cb => {
            const on = ids.includes(String(cb.value));
            cb.checked = on;
            if (on) pageCount++;
        });
        selectedIds = ids;
        window.selectedIds = ids;
        const bar = document.getElementById('batchBar');
        const counter = document.getElementById('selectedCount');
        if (bar) bar.classList.add('show');
        if (counter) counter.textContent = ids.length;
        if (selectAll) {
            selectAll.checked = pageCount > 0 && pageCount === document.querySelectorAll('.photo-check').length;
            selectAll.indeterminate = pageCount > 0 && pageCount < document.querySelectorAll('.photo-check').length;
        }
        toast('success', `已選取此類型共 ${ids.length} 張（當頁 ${pageCount} 張）`);
    } catch (err) {
        console.error(err);
        toast('error', '網路錯誤，請稍後再試');
    }
}

// ============================================================
// 分頁：每頁數量切換
// ============================================================
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

// ============================================================
// 更新排序
// ============================================================
function updateSort(input) {
    const id = input.dataset.id;
    const val = parseInt(input.value);
    if (isNaN(val) || val < 0) return;
    
    fetch('<?= base_url("admin/photos/bulk-sort") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ sort_data: [{ id: id, sort_order: val }] })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) toast('success', '✅ 排序已更新');
        else toast('error', d.message || '更新失敗');
    })
    .catch(() => toast('error', '網路錯誤，請稍後再試'));
}

// ============================================================
// 批量操作
// ============================================================
function bulkAction(action, field, value) {
    const pageIds = Array.from(document.querySelectorAll('.photo-check:checked')).map(cb => cb.value);
    // ✅ 若「全選此類型」已載入跨頁 IDs，優先使用
    const selectedIds = (Array.isArray(window.selectedIds) && window.selectedIds.length > pageIds.length)
        ? window.selectedIds.map(String)
        : pageIds;
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    
    if (action === 'type') {
        const labels = {
            'is_class_photo': '班相', 'is_group_photo': '級相', 'is_teacher_photo': '老師相',
            'is_public': '公共相片', 'is_package_photo': '套餐相片'
        };
        const label = labels[field] || field;
        const actionText = value ? '設為' : '取消';
        if (!confirm(`確定要將 ${selectedIds.length} 張相片${actionText}「${label}」嗎？`)) return;
        
        fetch('<?= base_url("admin/photos/bulk-update") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ photo_ids: selectedIds, [field]: value })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                toast('success', data.message);
                setTimeout(() => location.reload(), 1200);
            } else toast('error', data.message || '更新失敗');
        })
        .catch(() => toast('error', '網路錯誤，請稍後再試'));
        return;
    }
    
    if (action === 'activate' || action === 'deactivate') {
        const isActive = action === 'activate' ? 1 : 0;
        const actionText = isActive ? '啟用' : '停用';
        if (!confirm(`確定要${actionText} ${selectedIds.length} 張相片嗎？`)) return;
        
        fetch('<?= base_url("admin/photos/bulk-update") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ photo_ids: selectedIds, is_active: isActive })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                toast('success', data.message);
                setTimeout(() => location.reload(), 1200);
            } else toast('error', data.message || '更新失敗');
        })
        .catch(() => toast('error', '網路錯誤，請稍後再試'));
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`嚴重警告：即將永久刪除 ${selectedIds.length} 張相片。\n\n相片會從資料庫刪除，原圖、縮圖和預覽也會從伺服器刪除，無法復原。\n已有訂單的相片會被跳過。\n\n確定刪除？`)) return;
        fetch('<?= base_url("admin/photos/bulk-delete") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ photo_ids: selectedIds })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                toast('success', data.message);
                setTimeout(() => location.reload(), 1500);
            } else toast('error', data.message || '刪除失敗');
        })
        .catch(() => toast('error', '網路錯誤，請稍後再試'));
        return;
    }
    
    if (action === 'export') {
        toast('info', '⏳ 正在打包檔案...');
        fetch('<?= base_url("admin/photos/bulk-export") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ photo_ids: selectedIds })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                toast('success', data.message);
                window.location.href = data.data.zip_url;
            } else toast('error', data.message || '匯出失敗');
        })
        .catch(() => toast('error', '網路錯誤，請稍後再試'));
        return;
    }
}

// ============================================================
// Dropdown 選單
// ============================================================
document.getElementById('dropdownBtn')?.addEventListener('click', function(e) {
    e.stopPropagation();
    const menu = document.getElementById('dropdownMenu');
    const isOpen = menu.classList.contains('show');
    document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
    document.querySelectorAll('.dropdown-toggle.active').forEach(b => b.classList.remove('active'));
    if (!isOpen) {
        menu.classList.add('show');
        this.classList.add('active');
    }
});

document.querySelectorAll('.dropdown-item[data-field]').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const field = this.dataset.field;
        const value = parseInt(this.dataset.value);
        document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.dropdown-toggle.active').forEach(b => b.classList.remove('active'));
        bulkAction('type', field, value);
    });
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.dropdown-toggle.active').forEach(b => b.classList.remove('active'));
    }
});

// ============================================================
// ✅ 規格全選功能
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
    
    checkboxes.forEach(cb => {
        const parent = cb.closest('.form-check');
        if (parent) {
            if (cb.checked) parent.classList.add('checked');
            else parent.classList.remove('checked');
        }
    });
}

function selectAllSpecs() {
    const checkboxes = getSpecCheckboxes();
    checkboxes.forEach(cb => { if (!cb.disabled) cb.checked = true; });
    updateSpecCount();
    toast('info', `已全選 ${checkboxes.length} 個規格`);
}

function deselectAllSpecs() {
    getSpecCheckboxes().forEach(cb => cb.checked = false);
    updateSpecCount();
    toast('info', '已取消全選');
}

function invertSpecs() {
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
}

document.querySelectorAll('.spec-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSpecCount);
});

// ============================================================
// 規格 Modal
// ============================================================
function openSpecModal() {
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    
    const specCheckboxes = getSpecCheckboxes();
    if (specCheckboxes.length === 0) {
        toast('warning', '⚠️ 尚無規格，請先到規格管理新增');
        return;
    }
    
    document.getElementById('modalSelectedCount').textContent = selectedIds.length;
    specCheckboxes.forEach(cb => cb.checked = false);
    updateSpecCount();
    
    specModalInstance = new bootstrap.Modal(document.getElementById('specModal'));
    specModalInstance.show();
}

function confirmSpecUpdate() {
    const specIds = Array.from(document.querySelectorAll('.spec-checkbox:checked')).map(cb => cb.value);
    const action = document.getElementById('specAction').value;
    
    if (specIds.length === 0) {
        toast('warning', '⚠️ 請選擇至少一個規格');
        return;
    }
    
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    
    // ✅ 防止重複點擊
    const btn = event.target.closest('button');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 處理中...';
    }
    
    fetch('<?= base_url("admin/photos/bulk-update-specs") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ 
            photo_ids: selectedIds,    // ✅ 用 selectedIds，不是全選
            spec_ids: specIds, 
            action: action 
        })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            toast('success', d.message);
            specModalInstance?.hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            toast('error', d.message || '更新失敗');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> 確認更新';
            }
        }
    })
    .catch(() => {
        toast('error', '網路錯誤，請稍後再試');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check"></i> 確認更新';
        }
    });
}

// ============================================================
// 批次指定班別
// ============================================================
let selectedClasses = [];

function openBulkClassModal() {
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    
    // ✅ 檢查是否有選學校
    const hasSchoolSelected = <?= !empty($selected_school) ? 'true' : 'false' ?>;
    if (!hasSchoolSelected || CLASS_OPTIONS.length === 0) {
        toast('warning', '⚠️ 請先在上方選擇學校，才能使用「指定班別」功能');
        // 高亮學校下拉選單，引導用戶
        const schoolFilter = document.getElementById('schoolFilter');
        if (schoolFilter) {
            schoolFilter.focus();
            schoolFilter.style.borderColor = '#ef4444';
            schoolFilter.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.15)';
            setTimeout(() => {
                schoolFilter.style.borderColor = '';
                schoolFilter.style.boxShadow = '';
            }, 3000);
        }
        return;
    }
    
    document.getElementById('affectedPhotoCount').textContent = selectedIds.length;
    selectedClasses = [];
    document.getElementById('bulkClassMode').value = 'replace';
    document.getElementById('bulkClassError').textContent = '';
    
    renderClassCheckboxes();
    renderGradeQuickSelect();
    updateSelectedClassStats();
    onBulkClassModeChange();
    
    bulkClassModalInstance = new bootstrap.Modal(document.getElementById('bulkClassModal'));
    bulkClassModalInstance.show();
}

function onBulkClassModeChange() {
    const mode = document.getElementById('bulkClassMode').value;
    const selectArea = document.getElementById('classSelectArea');
    const hint = document.getElementById('bulkClassModeHint');
    const teacherNote = document.getElementById('teacherVisibilityNote');
    const confirmBtn = document.getElementById('btnConfirmBulkClass');

    if (mode === 'remove') {
        selectArea.style.display = 'none';
        hint.textContent = '將清除班別限制（不會自動改為公共相片）。';
        if (teacherNote) teacherNote.style.display = 'none';
        if (confirmBtn) confirmBtn.innerHTML = '<i class="fas fa-check"></i> 確認移除';
    } else if (mode === 'merge') {
        selectArea.style.display = '';
        hint.innerHTML = '將所選班別<strong>合併</strong>到相片現有班別；該班學生及老師可看。';
        if (teacherNote) teacherNote.style.display = '';
        if (confirmBtn) confirmBtn.innerHTML = '<i class="fas fa-check"></i> 確認合拼';
    } else {
        selectArea.style.display = '';
        hint.textContent = '覆蓋原有班別；選定班別的學生及老師可看。';
        if (teacherNote) teacherNote.style.display = '';
        if (confirmBtn) confirmBtn.innerHTML = '<i class="fas fa-check"></i> 確認指定';
    }
}

function renderClassCheckboxes() {
    const area = document.getElementById('classCheckboxArea');
    
    if (CLASS_OPTIONS.length === 0) {
        area.innerHTML = `
            <div style="text-align:center; padding:30px 20px; width:100%;">
                <i class="fas fa-school" style="font-size:42px; color:#cbd5e1; display:block; margin-bottom:14px;"></i>
                <div style="font-size:15px; font-weight:600; color:#475569; margin-bottom:6px;">
                    沒有可用班別
                </div>
                <div style="font-size:13px; color:#94a3b8; margin-bottom:16px;">
                    請先關閉此視窗，在上方選擇「學校」後再試
                </div>
                <button type="button" class="btn-class" onclick="closeAndFocusSchool()" 
                        style="padding:8px 20px; background:#e88a2a; color:#fff; border-color:#e88a2a;">
                    <i class="fas fa-arrow-up"></i> 前往選擇學校
                </button>
            </div>
        `;
        return;
    }
    
    let html = '';
    CLASS_OPTIONS.forEach(cls => {
        const isSelected = selectedClasses.includes(cls);
        html += `
            <label class="class-checkbox-item ${isSelected ? 'selected' : ''}"
                   data-class="${cls}">
                <input type="checkbox" value="${cls}" 
                       ${isSelected ? 'checked' : ''}
                       onchange="toggleClass('${cls}', this.checked)">
                ${cls}
            </label>
        `;
    });
    
    area.innerHTML = html;
}

function closeAndFocusSchool() {
    bulkClassModalInstance?.hide();
    setTimeout(() => {
        const schoolFilter = document.getElementById('schoolFilter');
        if (schoolFilter) {
            schoolFilter.focus();
            schoolFilter.scrollIntoView({ behavior: 'smooth', block: 'center' });
            schoolFilter.style.borderColor = '#ef4444';
            schoolFilter.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.15)';
            setTimeout(() => {
                schoolFilter.style.borderColor = '';
                schoolFilter.style.boxShadow = '';
            }, 3000);
        }
    }, 300);
}

function renderGradeQuickSelect() {
    const container = document.getElementById('gradeQuickSelect');
    
    const grades = new Set();
    CLASS_OPTIONS.forEach(cls => {
        const match = cls.match(/^(\d+|[A-Z]+)/);
        if (match) grades.add(match[1]);
    });
    
    if (grades.size === 0) {
        container.innerHTML = '';
        return;
    }
    
    let html = '';
    Array.from(grades).sort().forEach(grade => {
        html += `
            <button type="button" class="grade-btn" 
                    onclick="selectGrade('${grade}')">
                ${grade}
            </button>
        `;
    });
    
    container.innerHTML = html;
}

function toggleClass(cls, checked) {
    if (checked) {
        if (!selectedClasses.includes(cls)) {
            selectedClasses.push(cls);
        }
    } else {
        selectedClasses = selectedClasses.filter(c => c !== cls);
    }
    
    const item = document.querySelector(`.class-checkbox-item[data-class="${cls}"]`);
    if (item) {
        item.classList.toggle('selected', checked);
    }
    
    updateSelectedClassStats();
}

function selectAllClasses() {
    selectedClasses = [...CLASS_OPTIONS];
    renderClassCheckboxes();
    updateSelectedClassStats();
}

function clearAllClasses() {
    selectedClasses = [];
    renderClassCheckboxes();
    updateSelectedClassStats();
}

function invertClasses() {
    selectedClasses = CLASS_OPTIONS.filter(cls => !selectedClasses.includes(cls));
    renderClassCheckboxes();
    updateSelectedClassStats();
}

function selectGrade(grade) {
    const gradeClasses = CLASS_OPTIONS.filter(cls => {
        const match = cls.match(/^(\d+|[A-Z]+)/);
        return match && match[1] === grade;
    });
    
    const allSelected = gradeClasses.every(cls => selectedClasses.includes(cls));
    
    if (allSelected) {
        selectedClasses = selectedClasses.filter(cls => !gradeClasses.includes(cls));
    } else {
        gradeClasses.forEach(cls => {
            if (!selectedClasses.includes(cls)) {
                selectedClasses.push(cls);
            }
        });
    }
    
    document.querySelectorAll('.grade-btn').forEach(btn => {
        if (btn.textContent.trim() === grade) {
            btn.classList.toggle('active', !allSelected);
        }
    });
    
    renderClassCheckboxes();
    updateSelectedClassStats();
}

function updateSelectedClassStats() {
    const count = selectedClasses.length;
    document.getElementById('selectedClassCount').textContent = count;
    
    const listEl = document.getElementById('selectedClassList');
    if (count > 0 && count <= 10) {
        listEl.textContent = '（' + selectedClasses.join('、') + '）';
    } else if (count > 10) {
        listEl.textContent = '（' + selectedClasses.slice(0, 10).join('、') + ' ...等 ' + count + ' 個）';
    } else {
        listEl.textContent = '';
    }
}

document.getElementById('btnConfirmBulkClass')?.addEventListener('click', function() {
    const mode = document.getElementById('bulkClassMode').value;
    const errorEl = document.getElementById('bulkClassError');
    
    if (mode !== 'remove' && selectedClasses.length === 0) {
        errorEl.textContent = '請至少選擇一個班別';
        return;
    }
    
    if (selectedClasses.length > 20) {
        errorEl.textContent = '一次最多指定 20 個班別';
        return;
    }
    
    errorEl.textContent = '';
    
    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 處理中...';
    btn.disabled = true;
    
    fetch('<?= base_url("admin/photos/bulk-update-class") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            photo_ids: selectedIds,
            class_names: selectedClasses,
            mode: mode,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bulkClassModalInstance?.hide();
            toast('success', data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            errorEl.textContent = data.message || '操作失敗';
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        errorEl.textContent = '網路錯誤，請稍後再試';
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

// ============================================================
// 批次指定類型
// ============================================================
function openBulkTypeModal() {
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    
    document.getElementById('typeModalSelectedCount').textContent = selectedIds.length;
    document.querySelectorAll('input[name="bulkType"]').forEach(r => r.checked = false);
    const gradeArea = document.getElementById('bulkGradeArea');
    if (gradeArea) gradeArea.style.display = 'none';
    document.querySelectorAll('.bulk-grade-check').forEach(c => { c.checked = false; });
    const classArea = document.getElementById('bulkTypeClassArea');
    if (classArea) classArea.style.display = 'none';
    renderBulkTypeClasses();
    document.querySelectorAll('.bulk-type-class').forEach(c => { c.checked = false; });
    
    bulkTypeModalInstance = new bootstrap.Modal(document.getElementById('bulkTypeModal'));
    bulkTypeModalInstance.show();
}

function renderBulkTypeClasses() {
    const area = document.getElementById('bulkTypeClassChecks');
    if (!area || area.dataset.ready === '1') return;
    area.dataset.ready = '1';
    area.innerHTML = CLASS_OPTIONS.map(cls => {
        const safe = String(cls).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
        return '<label class="class-checkbox-item" style="justify-content:flex-start;"><input type="checkbox" class="bulk-type-class" value="' + safe + '"> ' + safe + '</label>';
    }).join('');
}

document.querySelectorAll('input[name="bulkType"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const gradeArea = document.getElementById('bulkGradeArea');
        const classArea = document.getElementById('bulkTypeClassArea');
        if (gradeArea) gradeArea.style.display = this.value === 'grade' ? 'block' : 'none';
        if (classArea) classArea.style.display = this.value === 'class' ? 'block' : 'none';
    });
});

function confirmBulkType() {
    const typeEl = document.querySelector('input[name="bulkType"]:checked');
    if (!typeEl) {
        toast('warning', '⚠️ 請選擇一個類型');
        return;
    }
    
    const type = typeEl.value;
    let gradeLevel = '';
    let classNames = [];
    if (type === 'grade') {
        const picked = Array.from(document.querySelectorAll('.bulk-grade-check:checked')).map(el => el.value);
        const hasGrade = picked.some(v => /^(?:K\d+|\d{1,2})$/i.test(v));
        if (!hasGrade) {
            toast('warning', '⚠️ 請至少選擇一個年級');
            return;
        }
        gradeLevel = picked.join(',');
    }
    if (type === 'class') {
        classNames = Array.from(document.querySelectorAll('.bulk-type-class:checked')).map(el => el.value);
        if (classNames.length === 0) {
            toast('warning', '⚠️ 請至少選擇一個班別');
            return;
        }
    }
    
    fetch('<?= base_url("admin/photos/bulk-update-type") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ photo_ids: selectedIds, type: type, grade_level: gradeLevel, class_names: classNames })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            bulkTypeModalInstance?.hide();
            toast('success', data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            toast('error', data.message || '更新失敗');
        }
    })
    .catch(() => toast('error', '網路錯誤，請稍後再試'));
}

// ============================================================
// 批次指定相片分類
// ============================================================
let photoCategoryModalInstance = null;

function openPhotoCategoryModal() {
    if (selectedIds.length === 0) {
        toast('warning', '請先選擇相片');
        return;
    }
    document.getElementById('photoCategorySelectedCount').textContent = selectedIds.length;
    const first = document.querySelector('input[name="bulkPhotoCategory"][value="0"]');
    if (first) first.checked = true;
    photoCategoryModalInstance = new bootstrap.Modal(document.getElementById('photoCategoryModal'));
    photoCategoryModalInstance.show();
}

function confirmPhotoCategory() {
    const picked = document.querySelector('input[name="bulkPhotoCategory"]:checked');
    if (!picked) {
        toast('warning', '請選擇相片分類');
        return;
    }
    fetch('<?= base_url("admin/photos/bulk-update-photo-type") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ photo_ids: selectedIds, photo_type_id: Number(picked.value) })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            photoCategoryModalInstance?.hide();
            toast('success', data.message);
            setTimeout(() => location.reload(), 800);
            return;
        }
        toast('error', data.message || '操作失敗');
    })
    .catch(() => toast('error', '網路錯誤，請稍後再試'));
}

// ============================================================
// 批次指定學年
// ============================================================
function openYearModal() {
    if (selectedIds.length === 0) {
        toast('warning', '⚠️ 請先選擇相片');
        return;
    }
    document.getElementById('yearModalSelectedCount').textContent = selectedIds.length;
    yearModalInstance = new bootstrap.Modal(document.getElementById('yearModal'));
    yearModalInstance.show();
}

function confirmYearUpdate() {
    const academicYearId = document.getElementById('yearSelect').value;
    if (!academicYearId) {
        toast('warning', '⚠️ 請選擇學年');
        return;
    }
    if (!confirm(`確定要將 ${selectedIds.length} 張相片指定為此學年嗎？`)) return;
    
    fetch('<?= base_url("admin/photos/bulk-update-year") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ photo_ids: selectedIds, academic_year_id: academicYearId })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            toast('success', d.message);
            yearModalInstance?.hide();
            setTimeout(() => location.reload(), 1200);
        } else toast('error', d.message || '更新失敗');
    })
    .catch(() => toast('error', '網路錯誤，請稍後再試'));
}

// ============================================================
// 刪除單張 / 切換套餐
// ============================================================
function deletePhoto(id) {
    if (!confirm('嚴重警告：這張相片會從資料庫永久刪除，原圖、縮圖和預覽也會從伺服器刪除，無法復原。\n\n已有訂單的相片系統會拒絕刪除。\n\n確定刪除？')) return;
    
    const formData = new FormData();
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/photos/delete") ?>/' + id, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            toast('success', '✅ 已刪除');
            setTimeout(() => location.reload(), 1000);
        } else {
            toast('error', d.message || '刪除失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤，請稍後再試');
    });
}

function togglePackage(id, btn) {
    fetch('<?= base_url("admin/photos/toggle-package") ?>/' + id, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            toast('success', d.message);
            btn.innerHTML = d.data.is_package_photo ? '<i class="fas fa-gift"></i>' : '<i class="fas fa-box"></i>';
        } else toast('error', d.message || '操作失敗');
    })
    .catch(() => toast('error', '網路錯誤，請稍後再試'));
}

// ============================================================
// Toast
// ============================================================
function toast(type, msg) {
    document.querySelectorAll('.toast-modern').forEach(el => el.remove());
    const el = document.createElement('div');
    el.className = 'toast-modern ' + type;
    const icons = {
        success: 'fa-check-circle', error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle', info: 'fa-info-circle'
    };
    el.innerHTML = '<i class="fas ' + (icons[type] || 'fa-info-circle') + '"></i> ' + msg;
    document.body.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(10px)';
        el.style.transition = 'all 0.3s';
        setTimeout(() => el.remove(), 400);
    }, 3500);
    el.onclick = () => el.remove();
}

// ============================================================
// 篩選器自動提交
// ============================================================
let isFilterLoading = false;

document.querySelectorAll('.filter-select').forEach(function(el) {
    el.addEventListener('change', function() {
        if (isFilterLoading) return;
        isFilterLoading = true;
        document.querySelectorAll('.filter-select').forEach(s => s.disabled = true);
        applyToolbarFilters();
    });
});

document.getElementById('searchInput')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        applyToolbarFilters();
    }
});

// ============================================================
// 清除篩選
// ============================================================
function clearFilters() {
    const formData = new FormData();
    formData.append('page_key', 'photos');
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/photos/clear-filters") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(() => window.location.href = '<?= base_url("admin/photos") ?>')
    .catch(() => window.location.href = '<?= base_url("admin/photos") ?>');
}

// ============================================================
// 快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
        const active = document.activeElement;
        if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT')) {
            return;
        }
        e.preventDefault();
        checks.forEach(cb => cb.checked = true);
        if (selectAll) selectAll.checked = true;
        updateSelection();
    }
    if (e.key === 'Escape') {
        checks.forEach(cb => cb.checked = false);
        if (selectAll) selectAll.checked = false;
        updateSelection();
        specModalInstance?.hide();
        bulkClassModalInstance?.hide();
        bulkTypeModalInstance?.hide();
        yearModalInstance?.hide();
    }
});

document.querySelectorAll('.sortable').forEach(th => {
    th.style.cursor = 'pointer';
    th.addEventListener('click', function() {
        const sortBy = this.dataset.sort;
        const url = new URL(window.location.href);
        const currentSortBy = url.searchParams.get('sort_by');
        const currentSortDir = url.searchParams.get('sort_dir') || 'ASC';
        
        let newDir = 'ASC';
        if (currentSortBy === sortBy && currentSortDir === 'ASC') {
            newDir = 'DESC';
        }
        
        url.searchParams.set('sort_by', sortBy);
        url.searchParams.set('sort_dir', newDir);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    });
});

// ============================================================
// 初始化
// ============================================================
updateSelection();
updateSpecCount();
console.log('✅ 相片管理已初始化（含分頁）');
console.log('📋 可用班別:', CLASS_OPTIONS);
</script>
<?= $this->endSection() ?>