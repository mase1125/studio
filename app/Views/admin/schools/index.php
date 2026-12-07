<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       學校列表
    ============================================================ */
    .schools-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .school-card {
        background: #fff;
        border: 2px solid var(--admin-border);
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .school-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--admin-accent);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .school-card:hover {
        border-color: var(--admin-accent);
        box-shadow: 0 8px 24px rgba(232, 138, 42, 0.15);
        transform: translateY(-2px);
    }

    .school-card:hover::before {
        opacity: 1;
    }

    /* 卡片標題列 */
    .school-card .card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .school-card .school-name {
        font-size: 17px;
        font-weight: 700;
        color: var(--admin-text);
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .school-card .school-code {
        display: inline-block;
        background: var(--admin-bg);
        color: var(--admin-text-light);
        font-family: monospace;
        font-size: 12px;
        padding: 2px 10px;
        border-radius: 4px;
    }

    /* 學年徽章 */
    .year-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .year-badge.current {
        background: #dcfce7;
        color: #166534;
    }

    .year-badge.normal {
        background: #e0e7ff;
        color: #3730a3;
    }

    /* 付款方式標籤 */
    .payment-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin: 12px 0;
    }

    .payment-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .payment-tag.kpay {
        background: #dbeafe;
        color: #1e40af;
    }

    .payment-tag.fps {
        background: #fef3c7;
        color: #92400e;
    }

    .payment-tag.school {
        background: #d4edda;
        color: #155724;
    }

    /* ✅ 套餐標籤 */
    .payment-tag.package {
        background: #fef3c7;
        color: #92400e;
    }

    .payment-tag.package-disabled {
        background: #f1f5f9;
        color: #94a3b8;
    }

    /* 統計資訊 */
    .school-stats {
        display: flex;
        gap: 20px;
        padding: 12px 0;
        border-top: 1px solid var(--admin-border);
        border-bottom: 1px solid var(--admin-border);
        margin: 12px 0;
    }

    .school-stat {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--admin-text-light);
    }

    .school-stat i {
        color: var(--admin-accent);
        font-size: 15px;
    }

    .school-stat strong {
        color: var(--admin-text);
        font-size: 15px;
    }

    /* 訂購日期 */
    .order-dates {
        font-size: 12px;
        color: var(--admin-text-light);
        margin-bottom: 12px;
    }

    .order-dates .date-row {
        display: flex;
        justify-content: space-between;
        padding: 2px 0;
    }

    .order-dates .date-row.expired {
        color: #dc3545;
    }

    .order-dates .date-row.active {
        color: #28a745;
    }

    /* 操作按鈕 */
    .school-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .school-actions .btn-action {
        flex: 1;
        min-width: 70px;
        padding: 7px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        transition: all 0.2s;
        text-decoration: none;
        font-family: inherit;
    }

    .btn-action.btn-edit {
        background: #3b82f6;
        color: #fff;
    }

    .btn-action.btn-edit:hover {
        background: #2563eb;
    }

    .btn-action.btn-roster {
        background: #6b7280;
        color: #fff;
    }

    .btn-action.btn-roster:hover {
        background: #4b5563;
    }

    .btn-action.btn-photos {
        background: #8b5cf6;
        color: #fff;
    }

    .btn-action.btn-photos:hover {
        background: #7c3aed;
    }

    .btn-action.btn-delete {
        background: #ef4444;
        color: #fff;
    }

    .btn-action.btn-delete:hover {
        background: #dc2626;
    }

    /* 空狀態 */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--admin-bg);
        border-radius: 10px;
        color: var(--admin-text-light);
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 16px;
    }

    .empty-state h3 {
        font-size: 18px;
        margin-bottom: 8px;
        color: var(--admin-text);
    }

    /* ============================================================
       Modal
    ============================================================ */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9998;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-box {
        background: #fff;
        border-radius: 12px;
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalIn 0.3s ease;
    }

    @keyframes modalIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-header {
        padding: 20px 25px;
        border-bottom: 2px solid var(--admin-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 1;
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
        color: var(--admin-text-light);
        cursor: pointer;
        padding: 4px 10px;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .modal-header .close-btn:hover {
        background: var(--admin-bg);
        color: var(--admin-text);
    }

    .modal-body {
        padding: 25px;
    }

    .modal-footer {
        padding: 18px 25px;
        border-top: 2px solid var(--admin-border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        position: sticky;
        bottom: 0;
        background: #fff;
    }

    /* ============================================================
       表單
    ============================================================ */
    .form-section {
        margin-bottom: 25px;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--admin-text);
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--admin-accent);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 13px;
        color: var(--admin-text);
    }

    .form-group label .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-group input[type="text"],
    .form-group input[type="date"],
    .form-group input[type="datetime-local"],
    .form-group input[type="number"],
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s;
        background: #fff;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: var(--admin-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }

    .form-group .help-text {
        font-size: 12px;
        color: var(--admin-text-light);
        margin-top: 4px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    /* 付款方式 / 套餐選項 */
    .payment-options {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .payment-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border: 2px solid var(--admin-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        background: #fff;
    }

    .payment-option:hover {
        border-color: var(--admin-accent);
        background: #fffbf5;
    }

    .payment-option input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin-top: 2px;
        cursor: pointer;
        accent-color: var(--admin-accent);
        flex-shrink: 0;
    }

    .payment-option .option-info {
        flex: 1;
    }

    .payment-option .option-title {
        font-weight: 700;
        font-size: 14px;
        color: var(--admin-text);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 3px;
    }

    .payment-option .option-desc {
        font-size: 12px;
        color: var(--admin-text-light);
    }

    /* 日期勾選框 */
    .date-same-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 6px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 13px;
        color: #0369a1;
        font-weight: 600;
        transition: all 0.2s;
    }

    .date-same-checkbox:hover {
        background: #e0f2fe;
    }

    .date-same-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0284c7;
    }

    /* 載入中 */
    .loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .loading-overlay.active {
        display: flex;
    }

    .loading-spinner {
        text-align: center;
    }

    .loading-spinner i {
        font-size: 42px;
        color: var(--admin-accent);
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* 響應式 */
    @media (max-width: 600px) {
        .schools-grid {
            grid-template-columns: 1fr;
        }
        .form-row {
            grid-template-columns: 1fr;
        }
        .modal-box {
            max-height: 95vh;
        }
    }
	/* ============================================================
	   日期分組
	============================================================ */
	.date-group {
		padding: 16px;
		background: #f8fafc;
		border-radius: 10px;
		border: 1px solid #eef2f6;
	}
	.date-group-title {
		font-weight: 700;
		font-size: 14px;
		color: #1e293b;
		margin-bottom: 12px;
		display: flex;
		align-items: center;
		gap: 8px;
	}
	.date-group-title i {
		color: #e88a2a;
	}
	.required-badge {
		font-size: 10px;
		font-weight: 600;
		padding: 2px 8px;
		border-radius: 10px;
		background: #fee2e2;
		color: #dc2626;
		margin-left: auto;
	}

	/* ============================================================
	   付款方式選項
	============================================================ */
	.payment-options {
		display: flex;
		flex-direction: column;
		gap: 12px;
	}
	.payment-option {
		position: relative;
		cursor: pointer;
		margin: 0;
	}
	.payment-option input[type="checkbox"] {
		position: absolute;
		opacity: 0;
		width: 0;
		height: 0;
	}
	.payment-option-content {
		display: flex;
		align-items: center;
		gap: 14px;
		padding: 14px 18px;
		border: 2px solid #e2e8f0;
		border-radius: 10px;
		background: #fff;
		transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
	}
	.payment-option:hover .payment-option-content {
		border-color: #e88a2a;
		background: #fffcf7;
	}
	.payment-option input:checked + .payment-option-content {
		border-color: #e88a2a;
		background: #fff8f0;
		box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
	}
	.payment-icon {
		width: 44px;
		height: 44px;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 20px;
		flex-shrink: 0;
	}
	.payment-icon.kpay {
		background: #dbeafe;
		color: #1e40af;
	}
	.payment-icon.school {
		background: #d4edda;
		color: #155724;
	}
	.payment-info {
		flex: 1;
	}
	.payment-title {
		font-weight: 600;
		font-size: 14px;
		color: #1e293b;
		margin-bottom: 2px;
	}
	.payment-brand {
		font-weight: 800;
	}
	.payment-desc {
		font-size: 12px;
		color: #64748b;
	}
	.payment-check {
		color: #cbd5e1;
		font-size: 20px;
		opacity: 0;
		transition: all 0.2s;
	}
	.payment-option input:checked + .payment-option-content .payment-check {
		opacity: 1;
		color: #22c55e;
	}

	/* ============================================================
	   套餐選項
	============================================================ */
	.package-enable-option {
		position: relative;
		cursor: pointer;
		margin: 0;
		display: block;
	}
	.package-enable-option input[type="checkbox"] {
		position: absolute;
		opacity: 0;
		width: 0;
		height: 0;
	}
	.package-enable-content {
		display: flex;
		align-items: center;
		gap: 14px;
		padding: 14px 18px;
		border: 2px solid #e2e8f0;
		border-radius: 10px;
		background: #fff;
		transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
	}
	.package-enable-option:hover .package-enable-content {
		border-color: #e88a2a;
		background: #fffcf7;
	}
	.package-enable-option input:checked + .package-enable-content {
		border-color: #e88a2a;
		background: #fff8f0;
		box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
	}
	.package-icon {
		width: 44px;
		height: 44px;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 22px;
		background: #fef3c7;
		flex-shrink: 0;
	}
	.package-info {
		flex: 1;
	}
	.package-title {
		font-weight: 600;
		font-size: 14px;
		color: #1e293b;
		margin-bottom: 2px;
	}
	.package-desc {
		font-size: 12px;
		color: #64748b;
	}
	/* ============================================================
   ✅ 搜尋工具列
============================================================ */
.schools-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    padding: 16px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.schools-toolbar .search-box {
    position: relative;
    min-width: 260px;
    flex: 1;
    max-width: 400px;
}
.schools-toolbar .search-box input {
    width: 100%;
    padding: 9px 14px 9px 38px;
    border: 1.5px solid #eef2f6;
    border-radius: 8px;
    font-size: 13px;
    transition: all 0.2s;
    background: #f8fafc;
}
.schools-toolbar .search-box input:focus {
    border-color: #e88a2a;
    background: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
}
.schools-toolbar .search-box i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}
.schools-toolbar .filter-select {
    padding: 9px 32px 9px 14px;
    border: 1.5px solid #eef2f6;
    border-radius: 8px;
    font-size: 13px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    min-width: 140px;
}
.schools-toolbar .filter-select:focus {
    border-color: #e88a2a;
    background-color: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
}
.schools-toolbar .btn-clear {
    padding: 9px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    background: #fff;
    border: 1.5px solid #eef2f6;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.schools-toolbar .btn-clear:hover {
    border-color: #ef4444;
    color: #ef4444;
    background: #fef2f2;
}
.schools-toolbar .result-count {
    margin-left: auto;
    font-size: 13px;
    color: #64748b;
    padding: 6px 14px;
    background: #f1f5f9;
    border-radius: 20px;
    font-weight: 500;
}
.schools-toolbar .result-count strong {
    color: #e88a2a;
    font-size: 15px;
}

/* ============================================================
   ✅ 摘要統計
============================================================ */
.schools-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}
.summary-card {
    background: #fff;
    border-radius: 10px;
    padding: 14px 16px;
    border: 1px solid #eef2f6;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
}
.summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}
.summary-card.active {
    border-color: #e88a2a;
    background: #fff8f0;
    box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
}
.summary-card .number {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a2e;
}
.summary-card.active .number {
    color: #e88a2a;
}
.summary-card .label {
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
}
.summary-card.active .label {
    color: #92400e;
    font-weight: 600;
}

/* ============================================================
   ✅ 分頁
============================================================ */
.schools-pagination {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 20px;
    padding: 16px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #eef2f6;
}
.schools-pagination .pagination-info {
    font-size: 13px;
    color: #64748b;
}
.schools-pagination .pagination-info strong {
    color: #e88a2a;
    font-weight: 700;
}
.schools-pagination .pagination-controls {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
}
.schools-pagination .page-btn {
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
}
.schools-pagination .page-btn:hover {
    border-color: #e88a2a;
    background: #fff8f0;
    color: #e88a2a;
}
.schools-pagination .page-btn.active {
    background: #e88a2a;
    border-color: #e88a2a;
    color: #fff;
}
.schools-pagination .page-dots {
    padding: 0 4px;
    color: #94a3b8;
}
.schools-pagination .per-page {
    font-size: 13px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}
.schools-pagination .per-page select {
    padding: 6px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    background: #f8fafc;
    cursor: pointer;
}

/* ============================================================
   響應式
============================================================ */
@media (max-width: 768px) {
    .schools-toolbar {
        flex-direction: column;
        align-items: stretch;
    }
    .schools-toolbar .search-box {
        max-width: none;
    }
    .schools-toolbar .filter-select {
        width: 100%;
    }
    .schools-toolbar .result-count {
        margin-left: 0;
        text-align: center;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- ============================================================
     頁面標題 + 新增按鈕
============================================================ -->
<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
        <div class="card-title" style="margin: 0;">
            <i class="fas fa-school"></i> 學校管理
            <span style="font-size: 13px; font-weight: 400; color: var(--admin-text-light); margin-left: 8px;">
                共 <?= number_format($pagination['total']) ?> 所學校
            </span>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('admin/schools/years') ?>" class="btn-admin btn-admin-secondary">
                <i class="fas fa-calendar-alt"></i> 學年管理
            </a>
            <button onclick="openAddModal()" class="btn-admin btn-admin-primary">
                <i class="fas fa-plus"></i> 新增學校
            </button>
        </div>
    </div>

    <!-- ============================================================
         ✅ 搜尋工具列
    ============================================================ -->
    <form method="get" action="<?= base_url('admin/schools') ?>" class="schools-toolbar" id="schoolsFilterForm">
        <!-- 搜尋框 -->
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" 
                   name="search" 
                   id="searchInput"
                   placeholder="搜尋學校名稱、代碼、聯絡人..." 
                   value="<?= esc($search ?? '') ?>"
                   autocomplete="off">
        </div>

        <!-- 排序 -->
        <select name="sort_by" class="filter-select" onchange="this.form.submit()">
            <?php foreach ($sort_options as $key => $label): ?>
            <option value="<?= $key ?>" <?= ($selected_sort ?? '') === $key ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
            <?php endforeach; ?>
        </select>

        <!-- 學年 -->
        <select name="academic_year_id" class="filter-select" onchange="this.form.submit()">
            <option value="">全部學年</option>
            <?php foreach ($years as $id => $name): ?>
            <option value="<?= $id ?>" <?= ($selected_academic_year ?? 0) == $id ? 'selected' : '' ?>>
                <?= esc($name) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <!-- 付款方式 -->
        <select name="payment_method" class="filter-select" onchange="this.form.submit()">
            <?php foreach ($payment_method_options as $key => $label): ?>
            <option value="<?= $key ?>" <?= ($selected_payment ?? '') === $key ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
            <?php endforeach; ?>
        </select>

        <!-- 訂購狀態 -->
        <select name="order_status" class="filter-select" onchange="this.form.submit()">
            <?php foreach ($order_status_options as $key => $label): ?>
            <option value="<?= $key ?>" <?= ($selected_order_status ?? '') === $key ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
            <?php endforeach; ?>
        </select>

        <!-- 清除按鈕（只有有篩選時顯示） -->
        <?php if (!empty($has_filters)): ?>
        <button type="button" class="btn-clear" onclick="clearFilters()">
            <i class="fas fa-times"></i> 清除篩選
        </button>
        <?php endif; ?>

        <!-- 結果數 -->
        <span class="result-count">
            共 <strong><?= number_format($pagination['total']) ?></strong> 所
        </span>
    </form>

    <!-- ============================================================
         ✅ 摘要統計卡片
    ============================================================ -->
    <?php if (!$has_filters): ?>
    <div class="schools-summary">
        <div class="summary-card" onclick="filterByStatus('')">
            <div class="number"><?= number_format($summary_stats['total']) ?></div>
            <div class="label">🏫 全部學校</div>
        </div>
        <div class="summary-card <?= ($selected_order_status ?? '') === 'active' ? 'active' : '' ?>" 
             onclick="filterByStatus('active')">
            <div class="number" style="color:#22c55e;"><?= number_format($summary_stats['active']) ?></div>
            <div class="label">🟢 開放中</div>
        </div>
        <div class="summary-card <?= ($selected_order_status ?? '') === 'expired' ? 'active' : '' ?>" 
             onclick="filterByStatus('expired')">
            <div class="number" style="color:#ef4444;"><?= number_format($summary_stats['expired']) ?></div>
            <div class="label">🔴 已截止</div>
        </div>
        <div class="summary-card <?= ($selected_order_status ?? '') === 'upcoming' ? 'active' : '' ?>" 
             onclick="filterByStatus('upcoming')">
            <div class="number" style="color:#f59e0b;"><?= number_format($summary_stats['upcoming']) ?></div>
            <div class="label">🟡 尚未開放</div>
        </div>
        <div class="summary-card <?= ($selected_order_status ?? '') === 'unset' ? 'active' : '' ?>" 
             onclick="filterByStatus('unset')">
            <div class="number" style="color:#94a3b8;"><?= number_format($summary_stats['unset']) ?></div>
            <div class="label">⚪ 未設定</div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         學校列表
    ============================================================ -->
    <?php if (empty($schools)): ?>
        <div class="empty-state">
            <i class="fas fa-school"></i>
            <h3><?= !empty($has_filters) ? '沒有符合條件的學校' : '還沒有學校' ?></h3>
            <p>
                <?php if (!empty($has_filters)): ?>
                    請嘗試調整篩選條件，或 <a href="javascript:void(0)" onclick="clearFilters()" style="color:#e88a2a;">清除篩選</a>
                <?php else: ?>
                    點擊右上角「新增學校」開始建立第一所學校
                <?php endif; ?>
            </p>
        </div>
    <?php else: ?>
        <div class="schools-grid">
            <?php foreach ($schools as $school): 
                // 計算訂購狀態
                $now = time();
                $studentOpen = $school['student_order_open_date'] ? strtotime($school['student_order_open_date']) : null;
                $studentClose = $school['student_order_close_date'] ? strtotime($school['student_order_close_date']) : null;
                $isStudentActive = $studentOpen && $studentClose && $now >= $studentOpen && $now <= $studentClose;
                $isStudentExpired = $studentClose && $now > $studentClose;
                
            ?>
            <div class="school-card" data-school-id="<?= $school['id'] ?>">
                
                <!-- 標題列 -->
                <div class="card-top">
                    <div style="flex: 1; min-width: 0;">
                        <h3 class="school-name"><?= esc($school['name']) ?></h3>
                        <span class="school-code"><?= esc($school['code']) ?></span>
                    </div>
                    <span class="year-badge <?= $school['is_current'] ? 'current' : 'normal' ?>">
                        <?php if ($school['is_current']): ?>
                            <i class="fas fa-check-circle"></i> 當前學年
                        <?php else: ?>
                            <i class="fas fa-calendar"></i> <?= esc($school['year_name'] ?? '未設定') ?>
                        <?php endif; ?>
                    </span>
                </div>

                <!-- 付款方式 -->
                <div class="payment-tags">
                    <?php if (($school['payment_kpay_enabled'] ?? 1) == 1): ?>
                        <span class="payment-tag kpay">
                            <i class="fas fa-credit-card"></i> KPAY
                        </span>
                    <?php endif; ?>
                    <?php if (($school['payment_fps_enabled'] ?? 0) == 1): ?>
                        <span class="payment-tag fps">
                            <i class="fas fa-bolt"></i> FPS
                        </span>
                    <?php endif; ?>
                    <?php if (($school['payment_school_enabled'] ?? 1) == 1): ?>
                        <span class="payment-tag school">
                            <i class="fas fa-school"></i> 學校收費
                        </span>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('admin/packages?school_id=' . (int) $school['id']) ?>"
                       class="payment-tag package" style="text-decoration:none;"
                       title="在套餐管理設定此學校的套餐">
                        <i class="fas fa-gift"></i> 套餐管理
                    </a>
                </div>

                <!-- 統計 -->
                <div class="school-stats">
                    <div class="school-stat">
                        <i class="fas fa-user-graduate"></i>
                        <div>
                            <strong><?= number_format($school['student_count'] ?? 0) ?></strong>
                            <span>學生</span>
                        </div>
                    </div>
                    <div class="school-stat">
                        <i class="fas fa-images"></i>
                        <div>
                            <strong><?= number_format($school['photo_count'] ?? 0) ?></strong>
                            <span>相片</span>
                        </div>
                    </div>
                </div>

                <!-- 訂購日期 -->
                <div class="order-dates">
                    <?php if ($studentOpen && $studentClose): ?>
                        <div class="date-row <?= $isStudentExpired ? 'expired' : ($isStudentActive ? 'active' : '') ?>">
                            <span><i class="fas fa-clock"></i> 學生訂購</span>
                            <span>
                                <?php if ($isStudentExpired): ?>
                                    已截止
                                <?php elseif ($isStudentActive): ?>
                                    開放中（剩 <?= max(0, ceil(($studentClose - $now) / 86400)) ?> 天）
                                <?php else: ?>
                                    尚未開放
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="date-row" style="font-size: 11px; color: #999;">
                            <span><?= date('Y-m-d H:i', $studentOpen) ?></span>
                            <span>～</span>
                            <span><?= date('Y-m-d H:i', $studentClose) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="date-row">
                            <span><i class="fas fa-clock"></i> 學生訂購</span>
                            <span style="color: #999;">未設定</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 操作按鈕 -->
                <div class="school-actions">
                    <button onclick="editSchool(<?= $school['id'] ?>)" class="btn-action btn-edit">
                        <i class="fas fa-edit"></i> 編輯
                    </button>
                    <a href="<?= base_url('admin/roster?school_id=' . $school['id']) ?>" class="btn-action btn-roster">
                        <i class="fas fa-users"></i> 名冊
                    </a>
                    <a href="<?= base_url('admin/photos?school_id=' . $school['id']) ?>" class="btn-action btn-photos">
                        <i class="fas fa-images"></i> 相片
                    </a>
                    <button onclick="deleteSchool(<?= $school['id'] ?>, '<?= esc($school['name'], 'js') ?>')" class="btn-action btn-delete">
                        <i class="fas fa-trash"></i> 刪除
                    </button>
                </div>

            </div>
            <?php endforeach; ?>
        </div>

        <!-- ============================================================
             ✅ 分頁
        ============================================================ -->
        <?php if ($pagination['totalPages'] > 1): ?>
        <div class="schools-pagination">
            <div class="pagination-info">
                顯示 
                <strong><?= (($pagination['currentPage'] - 1) * $pagination['perPage']) + 1 ?></strong>
                - 
                <strong><?= min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']) ?></strong>
                筆，共 
                <strong><?= number_format($pagination['total']) ?></strong> 
                所學校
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
                筆
            </div>
        </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<!-- ============================================================
     新增/編輯學校 Modal
============================================================ -->
<div class="modal-overlay" id="schoolModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalTitle">
                <i class="fas fa-plus-circle" style="color: var(--admin-accent);"></i>
                <span>新增學校</span>
            </h3>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>

        <form id="schoolForm" onsubmit="submitSchool(event)">
            <?= csrf_field() ?>
            <input type="hidden" id="schoolId" name="id" value="">

            <div class="modal-body">
                
                <!-- ===== 基本資料 ===== -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-info-circle"></i> 基本資料
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>學校名稱 <span class="required">*</span></label>
                            <input type="text" name="name" id="school_name" required 
                                   placeholder="例如：宣道會鄭榮之中學" maxlength="200">
                        </div>
                        <div class="form-group">
                            <label>學校代碼 <span class="required">*</span></label>
                            <input type="text" name="code" id="school_code" required 
                                   placeholder="例如：CACWG" maxlength="100"
                                   style="text-transform: uppercase;">
                            <div class="help-text">用於生成學生帳號前綴，建議英文縮寫</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>學年</label>
                        <select name="academic_year_id" id="school_academic_year_id">
                            <option value="">— 使用當前學年 —</option>
                            <?php foreach ($years as $yearId => $yearName): ?>
                            <option value="<?= $yearId ?>"><?= esc($yearName) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="help-text">留空則自動使用當前學年</div>
                    </div>

                    <div class="form-group">
                        <label>地址</label>
                        <input type="text" name="address" id="school_address" 
                                       placeholder="學校地址" maxlength="500">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>聯絡人</label>
                            <input type="text" name="contact_person" id="school_contact_person" 
                                   placeholder="例如：陳主任" maxlength="250">
                        </div>
                        <div class="form-group">
                            <label>聯絡電話</label>
                            <input type="text" name="contact_phone" id="school_contact_phone" 
                                   placeholder="例如：2385 0522" maxlength="100">
                        </div>
                    </div>
                </div>
				<!-- ============================================================
				 訂購日期設定
				============================================================ -->
                <div class="form-section">
					<div class="section-title">
						<i class="fas fa-calendar-alt"></i>
						訂購日期設定 <span class="text-danger">*</span>
					</div>

					<!-- 學生訂購日期 -->
					<div class="date-group">
						<div class="date-group-title">
							<i class="fas fa-user-graduate"></i> 學生訂購日期
							<span class="required-badge">必填</span>
						</div>
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label">開始日期 <span class="text-danger">*</span></label>
								<input type="datetime-local" 
									   class="form-control" 
									   name="student_order_open_date" 
									   id="studentOrderOpenDate"
									   required>
							</div>
							<div class="col-md-6">
								<label class="form-label">截止日期 <span class="text-danger">*</span></label>
								<input type="datetime-local" 
									   class="form-control" 
									   name="student_order_close_date" 
									   id="studentOrderCloseDate"
									   required>
							</div>
						</div>
					</div>

					<!-- 老師訂購日期 -->
					<div class="date-group" style="margin-top:20px;">
						<div class="date-group-title">
							<i class="fas fa-chalkboard-teacher"></i> 老師訂購日期
							<span class="required-badge">必填</span>
						</div>

						<!-- ✅ 與學生相同 Checkbox -->
						<div class="form-check" style="margin-bottom:12px; padding:10px 14px; background:#f0f9ff; border-radius:8px; border:1px solid #bae6fd;">
							<input type="checkbox" 
								   class="form-check-input" 
								   id="teacherSameAsStudent"
								   name="teacher_same_as_student"
								   value="1">
							<label class="form-check-label" for="teacherSameAsStudent" style="font-weight:600; color:#0369a1; cursor:pointer;">
								<i class="fas fa-copy"></i> 老師訂購日期與學生相同
							</label>
						</div>

						<div class="row g-3" id="teacherDateFields">
							<div class="col-md-6">
								<label class="form-label">開始日期 <span class="text-danger">*</span></label>
								<input type="datetime-local" 
									   class="form-control" 
									   name="teacher_order_open_date" 
									   id="teacherOrderOpenDate"
									   required>
							</div>
							<div class="col-md-6">
								<label class="form-label">截止日期 <span class="text-danger">*</span></label>
								<input type="datetime-local" 
									   class="form-control" 
									   name="teacher_order_close_date" 
									   id="teacherOrderCloseDate"
									   required>
							</div>
						</div>
					</div>
				</div>

                <!-- ============================================================
					 付款方式設定
				============================================================ -->
				<div class="form-section">
					<div class="section-title">
						<i class="fas fa-credit-card"></i>
						付款方式設定 <span class="text-danger">*</span>
					</div>
					<p class="text-muted" style="font-size:13px; margin-bottom:12px;">
						<i class="fas fa-info-circle"></i> 請至少選擇一種付款方式
					</p>

					<div class="payment-options">
						<!-- KPAY -->
						<label class="payment-option">
							<input type="checkbox" 
								   name="payment_kpay_enabled" 
								   id="paymentKpayEnabled"
								   value="1"
								   class="payment-checkbox">
							<div class="payment-option-content">
								<div class="payment-icon kpay">
									<i class="fas fa-mobile-alt"></i>
								</div>
								<div class="payment-info">
									<div class="payment-title">
										<span class="payment-brand">KPAY</span> 網上付款
									</div>
									<div class="payment-desc">學生可透過 KPAY 即時網上付款</div>
								</div>
								<div class="payment-check">
									<i class="fas fa-check-circle"></i>
								</div>
							</div>
						</label>

						<!-- 學校收費 -->
						<label class="payment-option">
							<input type="checkbox" 
								   name="payment_school_enabled" 
								   id="paymentSchoolEnabled"
								   value="1"
								   class="payment-checkbox">
							<div class="payment-option-content">
								<div class="payment-icon school">
									<i class="fas fa-school"></i>
								</div>
								<div class="payment-info">
									<div class="payment-title">
										<span class="payment-brand">🏫</span> 學校收費
									</div>
									<div class="payment-desc">由學校統一處理收費</div>
								</div>
								<div class="payment-check">
									<i class="fas fa-check-circle"></i>
								</div>
							</div>
						</label>
					</div>

					<div id="paymentError" class="text-danger mt-2" style="font-size:13px; min-height:18px;"></div>
				</div>

                <!-- ============================================================
					 套餐設定
				============================================================ -->
				<div class="form-section">
					<div class="section-title">
						<i class="fas fa-gift"></i>
						套餐設定
					</div>
					<div class="package-enable-content">
						<div class="package-icon">🎁</div>
						<div class="package-info">
							<div class="package-title">套餐已由「套餐管理」統一設定</div>
							<div class="package-desc">可新增多個套餐，設定任意相片張數、價格、適用學校及中英文內容。</div>
							<a href="<?= base_url('admin/packages') ?>" class="btn-admin btn-admin-secondary" style="margin-top:10px; display:inline-block;">
								前往套餐管理 <i class="fas fa-arrow-right"></i>
							</a>
						</div>
					</div>
				</div>

            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeModal()" class="btn-admin btn-admin-secondary">
                    取消
                </button>
                <button type="submit" class="btn-admin btn-admin-primary" id="submitBtn">
                    <i class="fas fa-save"></i> 儲存
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     載入中
============================================================ -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner">
        <i class="fas fa-spinner"></i>
        <p style="margin-top: 12px; color: var(--admin-text-light);">處理中...</p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 全域變數
// ============================================================
const BASE_URL = '<?= base_url() ?>';
const CSRF_NAME = '<?= csrf_token() ?>';
const CSRF_HASH = '<?= csrf_hash() ?>';

// ============================================================
// ✅ 搜尋（debounce）
// ============================================================
let searchTimer = null;
document.getElementById('searchInput')?.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        document.getElementById('schoolsFilterForm').submit();
    }, 500);   // 500ms debounce
});

// Enter 直接提交
document.getElementById('searchInput')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('schoolsFilterForm').submit();
    }
});

// ============================================================
// ✅ 點擊摘要卡片快速篩選
// ============================================================
function filterByStatus(status) {
    const url = new URL(window.location.href);
    
    if (status) {
        url.searchParams.set('order_status', status);
    } else {
        url.searchParams.delete('order_status');
    }
    
    // 重置分頁
    url.searchParams.set('page', '1');
    
    window.location.href = url.toString();
}

// ============================================================
// ✅ 清除篩選
// ============================================================
async function clearFilters() {
    if (!confirm('確定要清除所有篩選條件嗎？')) return;

    try {
        const res = await fetch('<?= base_url("admin/schools/clear-filters") ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            body: JSON.stringify({})
        });

        const data = await res.json();
        if (data.success) {
            window.location.href = '<?= base_url("admin/schools") ?>';
        } else {
            window.location.href = '<?= base_url("admin/schools") ?>';
        }
    } catch (err) {
        console.error(err);
        window.location.href = '<?= base_url("admin/schools") ?>';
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
// ✅ 快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K 聚焦搜尋
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('searchInput')?.focus();
    }
    // Escape 清除搜尋
    if (e.key === 'Escape') {
        const input = document.getElementById('searchInput');
        if (input && document.activeElement === input) {
            input.value = '';
            document.getElementById('schoolsFilterForm').submit();
        }
    }
});

// ============================================================
// Modal 控制
// ============================================================
function openAddModal() {
    document.getElementById('modalTitle').innerHTML = 
        '<i class="fas fa-plus-circle" style="color: var(--admin-accent);"></i> <span>新增學校</span>';
    
    const form = document.getElementById('schoolForm');
    form.reset();
    
    document.getElementById('schoolId').value = '';
    
    // ✅ 重設所有欄位（用新版 ID）
    document.getElementById('teacherSameAsStudent').checked = false;
    
    // ✅ 重設付款方式（預設清空）
    document.getElementById('paymentKpayEnabled').checked = false;
    document.getElementById('paymentSchoolEnabled').checked = false;
    
    // ✅ 重設日期
    document.getElementById('studentOrderOpenDate').value = '';
    document.getElementById('studentOrderCloseDate').value = '';
    document.getElementById('teacherOrderOpenDate').value = '';
    document.getElementById('teacherOrderCloseDate').value = '';
    
    // ✅ 觸發 UI 更新
    syncTeacherDates();
    
    document.getElementById('schoolModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('schoolModal').classList.remove('active');
    document.body.style.overflow = '';
}

// ============================================================
// 編輯學校
// ============================================================
function editSchool(id) {
    showLoading();

    fetch(BASE_URL + 'admin/schools/get-school/' + id, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        hideLoading();

        if (!res.success) {
            alert(res.message || '載入失敗');
            return;
        }

        const school = res.data;

        // 標題
        document.getElementById('modalTitle').innerHTML = 
            '<i class="fas fa-edit" style="color: var(--admin-accent);"></i> <span>編輯學校</span>';

        // 基本欄位
        document.getElementById('schoolId').value = school.id;
        document.getElementById('school_name').value = school.name || '';
        document.getElementById('school_code').value = school.code || '';
        document.getElementById('school_academic_year_id').value = school.academic_year_id || '';
        document.getElementById('school_address').value = school.address || '';
        document.getElementById('school_contact_person').value = school.contact_person || '';
        document.getElementById('school_contact_phone').value = school.contact_phone || '';

        // ✅ 訂購日期（用新版 ID）
        document.getElementById('studentOrderOpenDate').value = formatDateTimeForInput(school.student_order_open_date);
        document.getElementById('studentOrderCloseDate').value = formatDateTimeForInput(school.student_order_close_date);
        document.getElementById('teacherOrderOpenDate').value = formatDateTimeForInput(school.teacher_order_open_date);
        document.getElementById('teacherOrderCloseDate').value = formatDateTimeForInput(school.teacher_order_close_date);

        // ✅ 付款方式
        document.getElementById('paymentKpayEnabled').checked = (school.payment_kpay_enabled ?? 1) == 1;
        document.getElementById('paymentSchoolEnabled').checked = (school.payment_school_enabled ?? 1) == 1;

        // ✅ 檢查老師日期是否與學生相同
        const teacherSame = 
            school.teacher_order_open_date === school.student_order_open_date &&
            school.teacher_order_close_date === school.student_order_close_date &&
            school.teacher_order_open_date;
        
        document.getElementById('teacherSameAsStudent').checked = teacherSame;

        // ✅ 觸發 UI 更新
        syncTeacherDates();

        // 顯示 Modal
        document.getElementById('schoolModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    })
    .catch(err => {
        hideLoading();
        console.error(err);
        alert('載入失敗，請稍後再試');
    });
}

// ============================================================
// 提交表單
// ============================================================
function submitSchool(event) {
    event.preventDefault();
    event.stopPropagation();

    const id = document.getElementById('schoolId').value;
    const isEdit = !!id;
    const url = isEdit 
        ? BASE_URL + 'admin/schools/edit/' + id 
        : BASE_URL + 'admin/schools/add';

    const form = document.getElementById('schoolForm');
    const formData = new FormData(form);

    // ✅ 確保 checkbox 未勾選時送出 0
    ['payment_kpay_enabled', 'payment_school_enabled'].forEach(name => {
        if (!formData.has(name)) {
            formData.append(name, '0');
        }
    });

    // ✅ 若老師日期與學生相同，明確送出學生日期
    if (document.getElementById('teacherSameAsStudent').checked) {
        formData.set('teacher_order_open_date', 
            document.getElementById('studentOrderOpenDate').value);
        formData.set('teacher_order_close_date', 
            document.getElementById('studentOrderCloseDate').value);
        formData.set('teacher_same_as_student', '1');
    }

    showLoading();

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        hideLoading();

        if (res.success) {
            alert('✅ ' + (res.message || (isEdit ? '學校已更新' : '學校已新增')));
            location.reload();
        } else {
            alert('❌ ' + (res.message || '操作失敗'));
        }
    })
    .catch(err => {
        hideLoading();
        console.error(err);
        alert('操作失敗，請稍後再試');
    });
}

// ============================================================
// 刪除學校
// ============================================================
function deleteSchool(id, name) {
    const typed = prompt(
        `嚴重警告：即將永久刪除「${name}」\n\n` +
        `刪除後無法復原，以下資料會從資料庫和伺服器清掉：\n` +
        `· 這所學校\n` +
        `· 全部學生帳號\n` +
        `· 全部相片檔（原圖、縮圖、預覽）\n` +
        `· 全部訂單和訂單項目\n` +
        `· 這些訂單的 KPay 付款、退款紀錄\n\n` +
        `報表以後不會再計入這些訂單，也無法再對帳。\n\n` +
        `請輸入學校名稱「${name}」以確認刪除：`
    );
    if (typed === null) {
        return;
    }
    if (typed.trim() !== name) {
        alert('學校名稱不符，已取消刪除。');
        return;
    }

    showLoading();

    fetch(BASE_URL + 'admin/schools/delete/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            [CSRF_NAME]: CSRF_HASH
        })
    })
    .then(r => r.json())
    .then(res => {
        hideLoading();
        if (res.success) {
            alert('✅ 學校及相關資料已刪除');
            location.reload();
        } else {
            alert('❌ ' + (res.message || '刪除失敗'));
        }
    })
    .catch(err => {
        hideLoading();
        console.error(err);
        alert('刪除失敗，請稍後再試');
    });
}

// ============================================================
// 老師日期與學生同步
// ============================================================
function syncTeacherDates() {
    const teacherSameAsStudent = document.getElementById('teacherSameAsStudent');
    const teacherDateFields = document.getElementById('teacherDateFields');
    const teacherOpenDate = document.getElementById('teacherOrderOpenDate');
    const teacherCloseDate = document.getElementById('teacherOrderCloseDate');
    const studentOpenDate = document.getElementById('studentOrderOpenDate');
    const studentCloseDate = document.getElementById('studentOrderCloseDate');

    if (!teacherSameAsStudent) return;

    if (teacherSameAsStudent.checked) {
        teacherOpenDate.value = studentOpenDate.value;
        teacherCloseDate.value = studentCloseDate.value;
        
        // ✅ 用 disabled 確保不會被送出（避免驗證衝突）
        teacherOpenDate.disabled = true;
        teacherCloseDate.disabled = true;
        
        teacherDateFields.style.opacity = '0.6';
        teacherDateFields.style.pointerEvents = 'none';
    } else {
        teacherOpenDate.disabled = false;
        teacherCloseDate.disabled = false;
        
        teacherDateFields.style.opacity = '1';
        teacherDateFields.style.pointerEvents = 'auto';
    }
}

// ============================================================
// 日期格式轉換
// ============================================================
function formatDateTimeForInput(dateStr) {
    if (!dateStr) return '';
    return String(dateStr).replace(' ', 'T').substring(0, 16);
}

// ============================================================
// 載入動畫
// ============================================================
function showLoading() {
    document.getElementById('loadingOverlay').classList.add('active');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.remove('active');
}

// ============================================================
// 事件綁定（DOMContentLoaded）
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    
    // 老師日期同步 checkbox
    const teacherSameAsStudent = document.getElementById('teacherSameAsStudent');
    if (teacherSameAsStudent) {
        teacherSameAsStudent.addEventListener('change', syncTeacherDates);
    }

    // 學生日期改變時，若勾選同步，自動更新老師日期
    document.getElementById('studentOrderOpenDate')?.addEventListener('change', function() {
        if (teacherSameAsStudent?.checked) {
            document.getElementById('teacherOrderOpenDate').value = this.value;
        }
    });

    document.getElementById('studentOrderCloseDate')?.addEventListener('change', function() {
        if (teacherSameAsStudent?.checked) {
            document.getElementById('teacherOrderCloseDate').value = this.value;
        }
    });

    // 表單提交驗證
    const schoolForm = document.getElementById('schoolForm');
    if (schoolForm) {
        schoolForm.addEventListener('submit', function(e) {
            // 學生日期
            const sOpen = document.getElementById('studentOrderOpenDate').value;
            const sClose = document.getElementById('studentOrderCloseDate').value;
            
            if (!sOpen || !sClose) {
                e.preventDefault();
                alert('請填寫學生訂購的開始和截止日期');
                return false;
            }
            
            if (new Date(sClose) <= new Date(sOpen)) {
                e.preventDefault();
                alert('學生訂購的截止日期必須晚於開始日期');
                return false;
            }

            // 老師日期
            if (!teacherSameAsStudent.checked) {
                const tOpen = document.getElementById('teacherOrderOpenDate').value;
                const tClose = document.getElementById('teacherOrderCloseDate').value;
                
                if (!tOpen || !tClose) {
                    e.preventDefault();
                    alert('請填寫老師訂購的開始和截止日期，或勾選「與學生相同」');
                    return false;
                }
                
                if (new Date(tClose) <= new Date(tOpen)) {
                    e.preventDefault();
                    alert('老師訂購的截止日期必須晚於開始日期');
                    return false;
                }
            }

            // 付款方式
            const paymentChecked = document.querySelectorAll('.payment-checkbox:checked');
            if (paymentChecked.length === 0) {
                e.preventDefault();
                document.getElementById('paymentError').textContent = '請至少選擇一種付款方式';
                alert('請至少選擇一種付款方式');
                return false;
            } else {
                document.getElementById('paymentError').textContent = '';
            }
        });
    }

    // 點擊 Modal 外部關閉
    document.getElementById('schoolModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // ESC 關閉
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
});
</script>
<?= $this->endSection() ?>