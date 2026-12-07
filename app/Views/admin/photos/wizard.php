<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    :root {
        --primary: #e88a2a;
        --success: #22c55e;
        --danger: #ef4444;
        --info: #3b82f6;
        --warning: #f59e0b;
        --purple: #8b5cf6;
        --border: #eef2f6;
        --bg: #f8fafc;
        --text: #0f172a;
        --text-light: #64748b;
    }

    .wizard-wrapper {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 20px;
        align-items: start;
    }

    /* ============================================================
        左側：統計與進度
    ============================================================ */
    .sidebar {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid var(--border);
        position: sticky;
        top: 20px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }
    .sidebar-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #fefcf7, #fff8f0);
        border-radius: 12px 12px 0 0;
    }
    .sidebar-header h3 {
        margin: 0 0 8px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
    }
    .progress-bar-wrap {
        background: #f1f5f9;
        border-radius: 8px;
        height: 8px;
        overflow: hidden;
        margin-top: 8px;
    }
    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), #d17a1e);
        border-radius: 8px;
        transition: width 0.4s ease;
    }
    .progress-text {
        font-size: 12px;
        color: var(--text-light);
        margin-top: 6px;
        text-align: right;
    }

    .sidebar-body {
        padding: 16px;
    }

    .group-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 8px;
        border: 1.5px solid var(--border);
        transition: all 0.2s;
        cursor: pointer;
    }
    .group-stat:hover {
        border-color: var(--primary);
        background: #fefcf7;
    }
    .group-stat.confirmed {
        border-color: var(--success);
        background: #f0fdf4;
    }
    .group-stat .stat-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .group-stat .stat-icon {
        font-size: 18px;
    }
    .group-stat .stat-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }
    .group-stat .stat-count {
        font-size: 12px;
        color: var(--text-light);
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 10px;
    }
    .group-stat.confirmed .stat-count {
        background: #dcfce7;
        color: #166534;
    }
    .unmatched-banner {
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #9a3412;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        line-height: 1.6;
    }
    .unmatched-banner strong {
        color: #c2410c;
    }
    .group-stat.warn {
        border-color: #fdba74;
        background: #fff7ed;
    }
    .group-stat .stat-check {
        color: var(--success);
        font-size: 16px;
        display: none;
    }
    .group-stat.confirmed .stat-check {
        display: inline;
    }

    /* ============================================================
        右側：預覽區
    ============================================================ */
    .main-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .wizard-sort {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 14px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
    }
    .wizard-sort span {
        font-size: 13px;
        color: var(--text-light);
        margin-right: 4px;
    }
    .wizard-sort button {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #334155;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        cursor: pointer;
    }
    .wizard-sort button.active {
        border-color: var(--primary);
        background: #fff7ed;
        color: #9a3412;
        font-weight: 600;
    }

    .photo-group {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid var(--border);
        overflow: hidden;
        scroll-margin-top: 20px;
        transition: all 0.3s;
    }
    .photo-group.confirmed {
        border-color: var(--success);
        background: linear-gradient(to bottom, #f0fdf4, #fff);
    }
    .group-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: #fafbfc;
        flex-wrap: wrap;
        gap: 12px;
    }
    .photo-group.confirmed .group-header {
        background: #f0fdf4;
    }
    .group-header .group-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        flex-wrap: wrap;
    }
    .group-header .group-title .badge {
        font-size: 12px;
        padding: 2px 10px;
        border-radius: 12px;
        background: #f1f5f9;
        color: var(--text-light);
        font-weight: 500;
    }
    .photo-group.confirmed .group-title .badge {
        background: #dcfce7;
        color: #166534;
    }

    .btn-confirm-all[hidden] {
        display: none !important;
    }
    .btn-confirm {
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-confirm.primary {
        background: var(--primary);
        color: #fff;
    }
    .btn-confirm.primary:hover {
        background: #d17a1e;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.3);
    }
    .btn-confirm.success {
        background: var(--success);
        color: #fff;
    }
    .btn-confirm.success:hover {
        background: #16a34a;
    }
    .btn-confirm.outline {
        background: #fff;
        border: 1.5px solid var(--border);
        color: var(--text-light);
    }
    .btn-confirm.outline:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    .btn-confirm:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        padding: 16px 20px;
    }
    .group-stat.active {
        border-color: var(--primary);
        background: #fff7ed;
    }
    .photo-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        border: 2px solid var(--border);
        transition: all 0.2s;
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }
    .photo-item .thumb {
        position: relative;
        aspect-ratio: 1;
        background: #f5f5f5;
    }
    .photo-item:hover {
        border-color: var(--primary);
        transform: scale(1.03);
    }
    .photo-item.selected {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.2);
    }
    .photo-item.confirmed {
        border-color: var(--success);
    }
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .photo-item .checkbox {
        position: absolute;
        top: 6px;
        left: 6px;
        width: 20px;
        height: 20px;
        border-radius: 4px;
        background: rgba(255,255,255,0.9);
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
        color: #fff;
        font-size: 11px;
    }
    .photo-item:hover .checkbox,
    .photo-item.selected .checkbox {
        opacity: 1;
    }
    .photo-item.selected .checkbox {
        background: var(--primary);
        border-color: var(--primary);
    }
    .photo-item .meta {
        padding: 6px 8px 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .photo-item .label {
        color: var(--text);
        font-size: 11px;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .photo-item .btn-one {
        border: none;
        background: var(--primary);
        color: #fff;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 8px;
        cursor: pointer;
    }
    .photo-item .btn-one:hover {
        background: #d17a1e;
    }
    .photo-item.is-done {
        border-color: var(--success);
    }
    .photo-item .state-tag {
        font-size: 11px;
        font-weight: 700;
        color: #b45309;
    }
    .photo-item.is-done .state-tag {
        color: #166534;
    }
    .photo-item .btn-one.btn-reopen {
        background: #fff;
        color: #b45309;
        border: 1px solid #fcd34d;
    }
    .convert-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
        margin-top: 8px;
    }
    .convert-bar .convert-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
    .photo-item .reassign,
    .wizard-assign {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        align-items: center;
    }
    .photo-item .reassign-now {
        width: 100%;
        font-size: 11px;
        line-height: 1.3;
        color: #9a3412;
        font-weight: 700;
    }
    .photo-item .reassign input,
    .wizard-assign input {
        width: 72px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 4px 6px;
        font-size: 12px;
    }
    .photo-item .btn-reassign,
    .wizard-assign button {
        border: none;
        background: #0f172a;
        color: #fff;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 8px;
        cursor: pointer;
    }
    .wizard-assign {
        padding: 10px 14px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        gap: 8px;
    }
    .wizard-assign span {
        font-size: 13px;
        color: var(--text-light);
    }

    /* 待分類操作列 */
    .uncategorized-actions {
        padding: 16px 20px;
        background: #fffbeb;
        border-top: 1px solid #fde68a;
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .uncategorized-actions select {
        padding: 8px 14px;
        border: 1.5px solid #fde68a;
        border-radius: 8px;
        font-size: 13px;
        background: #fff;
        min-width: 140px;
    }
    .uncategorized-actions .selected-count {
        font-size: 13px;
        color: #92400e;
        margin-left: auto;
        font-weight: 600;
    }
    .assign-types {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .assign-types button {
        padding: 8px 14px;
        border: 1.5px solid #fde68a;
        border-radius: 8px;
        background: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .assign-types button.is-on {
        background: #92400e;
        border-color: #92400e;
        color: #fff;
    }
    .uncategorized-actions .assign-extra[hidden] {
        display: none !important;
    }

    /* 班級選擇按鈕（待分類用） */
    .btn-class-picker {
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        border: 1.5px solid #fde68a;
        background: #fff;
        color: #92400e;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-class-picker:hover {
        border-color: #f59e0b;
        background: #fffbeb;
    }
    .btn-class-picker.has-selection {
        border-color: #22c55e;
        background: #f0fdf4;
        color: #166534;
    }
    .btn-class-picker .badge {
        background: #22c55e;
        color: #fff;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
    }

    /* 底部操作列 */
    .bottom-bar {
        position: sticky;
        bottom: 0;
        background: #fff;
        border-top: 2px solid var(--primary);
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
        margin-top: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .bottom-bar .info {
        font-size: 14px;
        color: var(--text-light);
    }
    .bottom-bar .info strong {
        color: var(--primary);
        font-size: 16px;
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
    .toast-modern.success { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .toast-modern.error { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .toast-modern.warning { background: linear-gradient(135deg, #f59e0b, #d97706); color: #333; }
    .toast-modern.info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 空狀態 */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border);
    }
    .empty-state i {
        font-size: 64px;
        color: #d1d5db;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state h3 {
        color: var(--text);
        margin-bottom: 8px;
    }
    .empty-state p {
        color: var(--text-light);
        margin-bottom: 20px;
    }

    /* ============================================================
       ✅ 級別快速選取
    ============================================================ */
    .grade-quick-select {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 20px;
        background: linear-gradient(135deg, #fefcf7, #fff8f0);
        border: 1px solid #fde68a;
        border-radius: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .grade-quick-select .grade-label {
        font-size: 13px;
        font-weight: 700;
        color: #92400e;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .grade-quick-select .grade-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .grade-quick-select .grade-btn {
        padding: 6px 16px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 20px;
        border: 2px solid #fde68a;
        background: #fff;
        color: #92400e;
        cursor: pointer;
        transition: all 0.2s;
    }
    .grade-quick-select .grade-btn:hover {
        background: #fef3c7;
        border-color: #f59e0b;
        transform: translateY(-1px);
    }
    .grade-quick-select .grade-btn.active {
        background: #f59e0b;
        color: #fff;
        border-color: #f59e0b;
    }
    .grade-quick-select .grade-btn.clear {
        color: #dc2626;
        border-color: #fecaca;
    }
    .grade-quick-select .grade-btn.clear:hover {
        background: #fef2f2;
        border-color: #dc2626;
    }

    /* ✅ 班別分組高亮 */
    .photo-group.highlight {
        border: 2px solid #f59e0b;
        background: #fffbeb;
        animation: highlightPulse 0.6s ease;
    }
    @keyframes highlightPulse {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
        50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    /* ✅ 班別選擇按鈕（班相群組） */
    .class-name-btn {
        padding: 4px 12px;
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .class-name-btn:hover {
        border-color: #e88a2a;
        background: #fff8f0;
        color: #e88a2a;
    }

    /* ✅ 合併按鈕 */
    .btn-merge {
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 8px;
    }
    .btn-merge:hover {
        border-color: #3b82f6;
        color: #3b82f6;
        background: #eff6ff;
    }

    /* ============================================================
       ✅ 班級多選 Modal
    ============================================================ */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9998;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }
    .modal-overlay.show {
        display: flex;
    }
    .modal-box {
        background: #fff;
        border-radius: 14px;
        width: 100%;
        max-width: 720px;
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
        border-bottom: 2px solid #eef2f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 {
        margin: 0;
        font-size: 17px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modal-header .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        color: #64748b;
        cursor: pointer;
        padding: 0 10px;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .modal-header .close-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .modal-body {
        padding: 22px 25px;
    }
    .modal-footer {
        padding: 18px 25px;
        border-top: 2px solid #eef2f6;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    /* 快速選取按鈕 */
    .picker-actions {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .picker-actions button {
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }
    .picker-actions button:hover {
        border-color: #e88a2a;
        color: #e88a2a;
        background: #fefcf7;
    }

    /* 級別快速選取 */
    .picker-grades {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
        padding: 10px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #eef2f6;
    }
    .picker-grades button {
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
    }
    .picker-grades button:hover {
        border-color: #e88a2a;
        color: #e88a2a;
        background: #fefcf7;
    }
    .picker-grades button.active {
        background: #e88a2a;
        color: #fff;
        border-color: #e88a2a;
    }

    /* 班級勾選區 */
    .picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 8px;
        max-height: 320px;
        overflow-y: auto;
        padding: 12px;
        background: #fafbfc;
        border-radius: 10px;
        border: 1px solid #eef2f6;
        margin-bottom: 14px;
    }
    .picker-item {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 12px;
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        font-weight: 600;
        user-select: none;
    }
    .picker-item:hover {
        border-color: #e88a2a;
        background: #fff8f0;
    }
    .picker-item.selected {
        border-color: #e88a2a;
        background: #fff8f0;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .picker-item input[type="checkbox"] {
        accent-color: #e88a2a;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* 已選摘要 */
    .picker-summary {
        padding: 12px 16px;
        background: #f0fdf4;
        border: 1px solid #86efac;
        border-radius: 8px;
        font-size: 13px;
        color: #166534;
    }

    @media (max-width: 992px) {
        .wizard-wrapper {
            grid-template-columns: 1fr;
        }
        .sidebar {
            position: relative;
            top: 0;
            max-height: none;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- ============================================================
    頂部資訊
============================================================ -->
<div class="admin-card" style="margin-bottom:20px;">
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <div>
            <h3 style="margin:0; font-size:18px;">
                <i class="fas fa-wand-magic-sparkles" style="color:var(--primary);"></i>
                分班向導
                <?php if ($school): ?>
                <span style="font-size:14px; color:var(--text-light); font-weight:normal; margin-left:8px;">
                    <?= esc($school['name']) ?>
                </span>
                <?php endif; ?>
            </h3>
            <p style="margin:6px 0 0; font-size:13px; color:var(--text-light);">
                每個班同時顯示已分類和未確認。未確認可以逐張確認；已分類可以改回未確認，不用離開向導。
            </p>
        </div>

        <!-- ✅ 學校切換器 -->
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <?php if (count($schools_with_pending) > 1): ?>
            <label style="font-size:13px; font-weight:600; color:var(--text-light);">
                <i class="fas fa-school"></i> 切換學校：
            </label>
            <select id="schoolSwitcher" 
                    style="padding:8px 14px; border:1.5px solid var(--border); border-radius:8px; font-size:13px; min-width:220px;"
                    onchange="switchSchool(this.value)">
                <?php foreach ($schools_with_pending as $sid => $info): ?>
                <option value="<?= $sid ?>" <?= $selected_school == $sid ? 'selected' : '' ?>>
                    <?= esc($info['name']) ?>（待確認 <?= (int)($info['pending_count'] ?? 0) ?> / 共 <?= (int)($info['total_count'] ?? 0) ?>）
                </option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>
            
            <a href="<?= base_url('admin/photos') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> 返回
            </a>
        </div>
    </div>
</div>

<!-- ✅ 級別快速選取 -->
<?php if (!empty($grade_options)): ?>
<div class="grade-quick-select">
    <div class="grade-label">
        <i class="fas fa-layer-group"></i> 快速選取級別：
    </div>
    <div class="grade-buttons">
        <?php foreach ($grade_options as $grade): ?>
        <button type="button" 
                class="grade-btn" 
                data-grade="<?= esc($grade) ?>"
                onclick="selectGrade('<?= esc($grade) ?>')">
            <?= esc($grade) ?> 年級
        </button>
        <?php endforeach; ?>
        <button type="button" class="grade-btn clear" onclick="clearGradeSelection()">
            <i class="fas fa-times"></i> 清除選取
        </button>
    </div>
</div>
<?php endif; ?>

<?php if (empty($photos)): ?>
    <!-- ============================================================
        空狀態
    ============================================================ -->
    <div class="empty-state">
        <i class="fas fa-check-circle" style="color:var(--success);"></i>
        <h3>所有相片都已分類！</h3>
        <p>沒有待分類的相片，全部已處理完畢。</p>
        <a href="<?= base_url('admin/photos') ?>" class="btn btn-primary">
            <i class="fas fa-images"></i> 查看相片列表
        </a>
    </div>
<?php else: ?>
<?php
    $doneCount = 0;
    foreach ($photos as $photo) {
        if (!empty($photo['is_classified'])) {
            $doneCount++;
        }
    }
    $progressPercent = $total_count > 0 ? (int)round($doneCount / $total_count * 100) : 0;
    $wizardSortAttrs = static function (array $photo, string $class = ''): string {
        $class = strtoupper(trim($class !== '' ? $class : (string)($photo['class_name'] ?? $photo['expected_class'] ?? '')));
        $name = (string)($photo['original_filename'] ?? $photo['photo_no'] ?? '');
        $stem = pathinfo($name, PATHINFO_FILENAME);
        $no = $stem;
        if (preg_match('/(\d+)\s*$/u', $stem, $matches)) {
            $no = $matches[1];
        }
        return ' data-sort-class="' . esc($class, 'attr') . '" data-sort-no="' . esc($no, 'attr') . '" data-sort-name="' . esc($stem !== '' ? $stem : $name, 'attr') . '"';
    };
    $wizardReassign = static function (array $photo, string $class = ''): string {
        $locked = !empty($photo['personal_student_id']);
        $classValue = $locked
            ? (string)($photo['personal_class_name'] ?? $class)
            : ($class !== '' ? $class : (string)($photo['expected_class'] ?? $photo['class_name'] ?? ''));
        $noValue = (string)($photo['personal_student_no'] ?? $photo['expected_no'] ?? '');
        $open = $locked || $noValue !== '';
        $html = '<div class="reassign" onclick="event.stopPropagation()"' . ($open ? '' : ' hidden') . '>';
        if ($locked) {
            $who = trim(($photo['personal_class_name'] ?? '') . ' ' . ($photo['personal_student_no'] ?? '') . ' ' . ($photo['personal_student_name'] ?? ''));
            $html .= '<div class="reassign-now">已對應 ' . esc($who !== '' ? $who : '找不到這位學生') . '</div>';
        }
        $html .= '<input class="reassign-class" value="' . esc($classValue, 'attr') . '" placeholder="班別" aria-label="班別">';
        $html .= '<input class="reassign-no" value="' . esc($noValue, 'attr') . '" placeholder="學號" aria-label="學號">';
        $html .= '<button type="button" class="btn-reassign" onclick="event.stopPropagation(); saveReassign(this)">改對應</button>';
        $html .= '</div>';
        if (!$open) {
            $html = '<button type="button" class="btn-reassign" onclick="event.stopPropagation(); toggleReassign(this)">改班號</button>' . $html;
        }
        return $html;
    };
    $convertBar = static function (string $groupKey, string $className = ''): string {
        $grade = '';
        $upper = strtoupper($className);
        if (preg_match('/^(K\d+)/', $upper, $match)) {
            $grade = $match[1];
        } elseif (preg_match('/^(\d{1,2})(?!\d)/', $upper, $match)) {
            $grade = $match[1];
        } elseif (preg_match('/^[A-Z]+(\d{1,2})$/', $upper, $match)) {
            $grade = $match[1];
        }
        $key = esc($groupKey, 'js');
        $classArg = ($className !== '' && !preg_match('/^(?:K\d+|\d{1,2})$/', $upper)) ? ("'" . esc($className, 'js') . "'") : 'null';
        $gradeArg = $grade !== '' ? ("'" . esc($grade, 'js') . "'") : 'null';
        return '<div class="convert-bar"><span class="convert-label">改為</span>'
            . '<button type="button" class="btn-merge" onclick="convertSelected(\'' . $key . '\', \'public\', null)">全校</button>'
            . '<button type="button" class="btn-merge" onclick="convertSelected(\'' . $key . '\', \'grade\', ' . $gradeArg . ')">級相</button>'
            . '<button type="button" class="btn-merge" onclick="convertSelected(\'' . $key . '\', \'class\', ' . $classArg . ')">班相</button>'
            . '<button type="button" class="btn-merge" onclick="convertSelected(\'' . $key . '\', \'personal\', ' . $classArg . ')">個人相</button>'
            . '<button type="button" class="btn-merge" onclick="convertSelected(\'' . $key . '\', \'teacher\', null)">老師相</button></div>';
    };
?>

<div class="wizard-wrapper">
    <!-- ============================================================
        左側：統計與進度
    ============================================================ -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-list-check" style="color:var(--primary);"></i> 分類進度</h3>
            <div class="progress-bar-wrap">
                <div class="progress-bar-fill" id="progressBar" style="width:<?= $progressPercent ?>%;"></div>
            </div>
            <div class="progress-text">
                已確認 <strong id="confirmedCount"><?= $doneCount ?></strong> / <span id="totalCount"><?= $total_count ?></span> 張
            </div>
        </div>
        <div class="sidebar-body">
            <div class="group-stat" data-group="uncategorized" onclick="scrollToGroup('uncategorized')" <?= empty($groups['uncategorized']) ? 'style="display:none;"' : '' ?>>
                <div class="stat-left">
                    <span class="stat-icon">❓</span>
                    <span class="stat-label">待分類</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= count($groups['uncategorized']) ?> 張</span>
                    <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                </div>
            </div>

            <?php if (!empty($groups['unmatched'])): ?>
            <div class="group-stat warn" data-group="unmatched" onclick="scrollToGroup('unmatched')">
                <div class="stat-left">
                    <span class="stat-icon">⚠️</span>
                    <span class="stat-label">對不到學生</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= count($groups['unmatched']) ?> 張</span>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($groups['teacher'])): ?>
            <?php $teacherPending = count(array_filter($groups['teacher'], static function ($photo) { return empty($photo['is_classified']); })); ?>
            <div class="group-stat<?= $teacherPending === 0 ? ' confirmed' : '' ?>" data-group="teacher" onclick="scrollToGroup('teacher')">
                <div class="stat-left">
                    <span class="stat-icon">👩‍🏫</span>
                    <span class="stat-label">老師相</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= $teacherPending === 0 ? '已確認 ' . count($groups['teacher']) : '待確認 ' . $teacherPending . ' / 共 ' . count($groups['teacher']) ?></span>
                    <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                </div>
            </div>
            <?php endif; ?>

            <?php $publicPhotos = $groups['public'] ?? []; ?>
            <?php $publicPending = count(array_filter($publicPhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
            <div class="group-stat<?= ($publicPending === 0 && count($publicPhotos) > 0) ? ' confirmed' : '' ?>" data-group="public" onclick="scrollToGroup('public')">
                <div class="stat-left">
                    <span class="stat-icon">🌐</span>
                    <span class="stat-label">全校相片</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= count($publicPhotos) === 0 ? '0 張' : ($publicPending === 0 ? '已確認 ' . count($publicPhotos) : '待確認 ' . $publicPending . ' / 共 ' . count($publicPhotos)) ?></span>
                    <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                </div>
            </div>

            <?php foreach (($groups['grade'] ?? []) as $gradeName => $gradePhotos): ?>
            <?php if (!is_array($gradePhotos)) continue; ?>
            <?php $gradeLabel = str_replace(',', '、', (string)$gradeName); ?>
            <?php $gradePending = count(array_filter($gradePhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
            <div class="group-stat<?= $gradePending === 0 ? ' confirmed' : '' ?>" data-group="grade-<?= esc($gradeName) ?>" onclick="scrollToGroup('grade-<?= esc($gradeName) ?>')">
                <div class="stat-left">
                    <span class="stat-icon">🎓</span>
                    <span class="stat-label">級相 <?= esc($gradeLabel) ?></span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= $gradePending === 0 ? '已確認 ' . count($gradePhotos) : '待確認 ' . $gradePending . ' / 共 ' . count($gradePhotos) ?></span>
                    <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                </div>
            </div>
            <?php endforeach; ?>

            <?php $personalPhotos = $groups['personal'] ?? []; ?>
            <?php $personalPending = count(array_filter($personalPhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
            <div class="group-stat<?= $personalPending === 0 && !empty($personalPhotos) ? ' confirmed' : '' ?>" data-group="personal" onclick="scrollToGroup('personal')"<?= empty($personalPhotos) ? ' style="display:none;"' : '' ?>>
                <div class="stat-left">
                    <span class="stat-icon">👤</span>
                    <span class="stat-label">個人相</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span class="stat-count"><?= $personalPending === 0 ? '已確認 ' . count($personalPhotos) : '待確認 ' . $personalPending . ' / 共 ' . count($personalPhotos) ?></span>
                    <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                </div>
            </div>

            <?php foreach (($groups['personal_class'] ?? []) as $className => $classPhotos): ?>
                <?php $pendingCount = count(array_filter($classPhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
                <div class="group-stat<?= $pendingCount === 0 ? ' confirmed' : '' ?>" data-group="pclass-<?= esc($className) ?>" onclick="scrollToGroup('pclass-<?= esc($className) ?>')">
                    <div class="stat-left">
                        <span class="stat-icon">👤</span>
                        <span class="stat-label">個人相 <?= esc($className) ?></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <span class="stat-count"><?= $pendingCount === 0 ? '已確認 ' . count($classPhotos) : '待確認 ' . $pendingCount . ' / 共 ' . count($classPhotos) ?></span>
                        <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($groups['class'])): ?>
                <?php foreach ($groups['class'] as $className => $classPhotos): ?>
                <?php $pendingCount = count(array_filter($classPhotos, static function ($photo) {
                    return !empty($photo['show_as_pending_class']) || empty($photo['is_classified']) || empty($photo['is_class_photo']);
                })); ?>
                <div class="group-stat<?= $pendingCount === 0 ? ' confirmed' : '' ?>" data-group="class-<?= esc($className) ?>" onclick="scrollToGroup('class-<?= esc($className) ?>')">
                    <div class="stat-left">
                        <span class="stat-icon">📚</span>
                        <span class="stat-label">班相 <?= esc($className) ?></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <span class="stat-count"><?= $pendingCount === 0 ? '已確認 ' . count($classPhotos) : '待確認 ' . $pendingCount . ' / 共 ' . count($classPhotos) ?></span>
                        <span class="stat-check"><i class="fas fa-check-circle"></i></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
        右側：預覽區
    ============================================================ -->
    <div class="main-content">
        <div id="wizardStepBanner" class="unmatched-banner" style="background:#f8fafc;border-color:#cbd5e1;color:#334155;"></div>
        <div class="wizard-sort" id="wizardSort">
            <span>排序</span>
            <button type="button" data-sort="class" onclick="setWizardSort('class')">班別</button>
            <button type="button" data-sort="no" onclick="setWizardSort('no')">編號</button>
            <button type="button" data-sort="name" onclick="setWizardSort('name')">相片名稱</button>
        </div>
        <div class="wizard-assign">
            <span>所選改對應</span>
            <input id="assignClass" placeholder="班別 CLASS" aria-label="班別">
            <input id="assignNo" placeholder="學號 NO" aria-label="學號">
            <button type="button" onclick="saveSelectedReassign()">套用到所選</button>
        </div>

        <?php if (!empty($groups['unmatched'])): ?>
        <?php
            $missingLabels = [];
            foreach ($groups['unmatched'] as $missingPhoto) {
                $missingLabels[] = ($missingPhoto['expected_class'] ?? '') . ' ' . ($missingPhoto['expected_no'] ?? '') . '號';
            }
            $missingLabels = array_values(array_unique(array_filter($missingLabels)));
        ?>
        <div class="unmatched-banner" id="unmatched-banner">
            <strong>這 <?= count($groups['unmatched']) ?> 張相片檔名有班號，但名冊對不到學生。</strong>
            選取後可以直接指定班別，或設成老師相、公共相片。
            <?php if (!empty($missingLabels)): ?>
            對不到：<?= esc(implode('、', $missingLabels)) ?>。
            <?php endif; ?>
        </div>
        <?php
            $quickClasses = array_values(array_unique(array_map('strval', $class_options ?? [])));
            foreach ($groups['unmatched'] as $missingPhoto) {
                $expectedClass = strtoupper(trim((string) ($missingPhoto['expected_class'] ?? '')));
                if ($expectedClass !== '' && !in_array($expectedClass, $quickClasses, true)) {
                    $quickClasses[] = $expectedClass;
                }
            }
            natcasesort($quickClasses);
            $quickClasses = array_values($quickClasses);
        ?>
        <div class="photo-group" id="group-unmatched" data-group-key="unmatched">
            <div class="group-header">
                <div class="group-title">
                    ⚠️ 對不到學生
                    <span class="badge"><?= count($groups['unmatched']) ?> 張</span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('unmatched')">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($groups['unmatched'] as $photo): ?>
                <?php $done = !empty($photo['is_classified']); ?>
                <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="class" data-confirm-class="<?= esc($photo['expected_class'] ?? '') ?>" data-expected-class="<?= esc($photo['expected_class'] ?? '') ?>"<?= $wizardSortAttrs($photo) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                        <div class="label" title="<?= esc($photo['original_filename'] ?? '') ?>"><?= esc(($photo['expected_class'] ?? '') . ' ' . ($photo['expected_no'] ?? '') . '號') ?> · <?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?php if ($done): ?>
                        <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                        <?php elseif (!empty($photo['expected_class'])): ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'unmatched', 'class', '<?= esc($photo['expected_class']) ?>')">確認這張為 <?= esc($photo['expected_class']) ?> 班相</button>
                        <?php endif; ?>
                        <?= $wizardReassign($photo) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="uncategorized-actions">
                <button type="button" class="btn-confirm primary" onclick="assignSelected('unmatched', 'class')">
                    <i class="fas fa-check"></i> 設為班相（可多選）
                </button>
                <button type="button" class="btn-confirm outline" onclick="assignSelected('unmatched', 'teacher')">老師相</button>
                <button type="button" class="btn-confirm outline" onclick="assignSelected('unmatched', 'public')">公共相片</button>
                <span class="selected-count" id="unmatchedSelectedCount">未選擇</span>
            </div>
        </div>
        <?php endif; ?>

        <!-- 老師相 -->
        <?php if (!empty($groups['teacher'])): ?>
        <div class="photo-group" id="group-teacher" data-group-key="teacher">
            <div class="group-header">
                <div class="group-title">
                    👩‍🏫 老師相
                    <span class="badge"><?= count($groups['teacher']) ?> 張</span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('teacher')">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                    <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmGroup('teacher', 'teacher')"<?= $teacherPending === 0 ? ' hidden' : '' ?>>
                        <i class="fas fa-check"></i> 確認全部為老師相
                    </button>
                    <?= $convertBar('teacher') ?>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($groups['teacher'] as $photo): ?>
                <?php $done = !empty($photo['is_classified']); ?>
                <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="teacher" data-confirm-class=""<?= $wizardSortAttrs($photo) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                        <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?php if ($done): ?>
                        <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                        <?php else: ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'teacher', 'teacher', '')">確認這張為老師相</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- 全校相片 -->
        <div class="photo-group" id="group-public" data-group-key="public" <?= empty($publicPhotos) ? 'style="display:none;"' : '' ?>>
            <div class="group-header">
                <div class="group-title">
                    🌐 全校相片
                    <span class="badge"><?= $publicPending === 0 ? '已確認 ' . count($publicPhotos) : '待確認 ' . $publicPending . ' / 共 ' . count($publicPhotos) ?></span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('public')">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                    <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmGroup('public', 'public')"<?= $publicPending === 0 ? ' hidden' : '' ?>>
                        <i class="fas fa-check"></i> 確認全部為全校相片
                    </button>
                    <?= $convertBar('public') ?>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($publicPhotos as $photo): ?>
                <?php $done = !empty($photo['is_classified']); ?>
                <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="public" data-confirm-class=""<?= $wizardSortAttrs($photo) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                        <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?php if ($done): ?>
                        <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                        <?php else: ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'public', 'public', '')">確認這張為全校相片</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach (($groups['grade'] ?? []) as $gradeName => $gradePhotos): ?>
        <?php if (!is_array($gradePhotos)) continue; ?>
        <?php $gradeLabel = str_replace(',', '、', (string)$gradeName); ?>
        <?php $gradePending = count(array_filter($gradePhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
        <div class="photo-group" id="group-grade-<?= esc($gradeName) ?>" data-group-key="grade-<?= esc($gradeName) ?>">
            <div class="group-header">
                <div class="group-title">
                    🎓 級相 <?= esc($gradeLabel) ?>
                    <span class="badge"><?= $gradePending === 0 ? '已確認 ' . count($gradePhotos) : '待確認 ' . $gradePending . ' / 共 ' . count($gradePhotos) ?></span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('grade-<?= esc($gradeName) ?>')">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                    <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmGroup('grade-<?= esc($gradeName) ?>', 'grade', '<?= esc($gradeName) ?>')"<?= $gradePending === 0 ? ' hidden' : '' ?>>
                        <i class="fas fa-check"></i> 確認全部為 <?= esc($gradeLabel) ?> 級相
                    </button>
                    <?= $convertBar('grade-' . $gradeName, (string)$gradeName) ?>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($gradePhotos as $photo): ?>
                <?php $done = !empty($photo['is_classified']); ?>
                <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="grade" data-confirm-class="<?= esc($gradeName) ?>"<?= $wizardSortAttrs($photo, (string)$gradeName) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                        <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($gradeLabel) ?> 級相 · <?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?php if ($done): ?>
                        <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                        <?php else: ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'grade-<?= esc($gradeName) ?>', 'grade', '<?= esc($gradeName) ?>')">確認這張為 <?= esc($gradeLabel) ?> 級相</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="photo-group" id="group-personal" data-group-key="personal" <?= empty($personalPhotos) ? 'style="display:none;"' : '' ?>>
            <div class="group-header">
                <div class="group-title">
                    👤 個人相
                    <span class="badge"><?= $personalPending === 0 ? '已確認 ' . count($personalPhotos) : '待確認 ' . $personalPending . ' / 共 ' . count($personalPhotos) ?></span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('personal')">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                    <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmGroup('personal', 'keep_personal')"<?= $personalPending === 0 ? ' hidden' : '' ?>>
                        <i class="fas fa-check"></i> 確認全部為個人相
                    </button>
                    <?= $convertBar('personal') ?>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($personalPhotos as $photo): ?>
                <?php $done = !empty($photo['is_classified']); ?>
                <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="keep_personal" data-confirm-class=""<?= $wizardSortAttrs($photo, (string)($photo['class_name'] ?? '')) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                        <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?php if ($done): ?>
                        <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                        <?php else: ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'personal', 'keep_personal', '')">確認這張為個人相</button>
                        <?php endif; ?>
                        <?= $wizardReassign($photo, (string)($photo['class_name'] ?? '')) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach (($groups['personal_class'] ?? []) as $className => $classPhotos): ?>
            <?php $pendingCount = count(array_filter($classPhotos, static function ($photo) { return empty($photo['is_classified']); })); ?>
            <div class="photo-group" id="group-pclass-<?= esc($className) ?>" data-group-key="pclass-<?= esc($className) ?>">
                <div class="group-header">
                    <div class="group-title">
                        👤 個人相
                        <button type="button" class="class-name-btn" onclick="changeGroupClass('pclass-<?= esc($className) ?>', '<?= esc($className) ?>')" title="改班別並確認">
                            <?= esc($className) ?>
                            <i class="fas fa-edit" style="font-size:11px; opacity:0.6;"></i>
                        </button>
                        <span class="badge"><?= $pendingCount === 0 ? '已確認 ' . count($classPhotos) : '待確認 ' . $pendingCount . ' / 共 ' . count($classPhotos) ?></span>
                    </div>
                    <div>
                        <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('pclass-<?= esc($className) ?>')">
                            <i class="fas fa-check-double"></i> 全選
                        </button>
                        <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmPersonalGroup('pclass-<?= esc($className) ?>', '<?= esc($className) ?>')"<?= $pendingCount === 0 ? ' hidden' : '' ?>>
                            <i class="fas fa-check"></i> 確認全部為 <?= esc($className) ?> 個人相
                        </button>
                        <?= $convertBar('pclass-' . $className, (string)$className) ?>
                    </div>
                </div>
                <div class="photo-grid">
                    <?php foreach ($classPhotos as $photo): ?>
                    <?php $done = !empty($photo['is_classified']); ?>
                    <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="keep_personal" data-personal-no="<?= esc($photo['personal_student_no'] ?? $photo['expected_no'] ?? '') ?>"<?= $wizardSortAttrs($photo, (string)$className) ?> onclick="toggleSelect(this)">
                        <div class="thumb">
                            <div class="checkbox"><i class="fas fa-check"></i></div>
                            <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                                 alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                        </div>
                        <div class="meta">
                            <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                            <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                            <?php if ($done): ?>
                            <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                            <?php else: ?>
                            <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmPersonalOne(this, '<?= esc($className) ?>')">確認這張為 <?= esc($className) ?> 個人相</button>
                            <?php endif; ?>
                            <?= $wizardReassign($photo, (string)$className) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- 班相（按班別分組）。檔名沒有 _NO，例如 1A 0001.jpg -->
        <?php if (!empty($groups['class'])): ?>
            <?php foreach ($groups['class'] as $className => $classPhotos): ?>
            <?php $pendingCount = count(array_filter($classPhotos, static function ($photo) {
                return !empty($photo['show_as_pending_class']) || empty($photo['is_classified']) || empty($photo['is_class_photo']);
            })); ?>
            <div class="photo-group" id="group-class-<?= esc($className) ?>" data-group-key="class-<?= esc($className) ?>">
                <div class="group-header">
                    <div class="group-title">
                        📚 班相
                        <button type="button" 
                                class="class-name-btn" 
                                data-class-name="<?= esc($className) ?>"
                                onclick="changeGroupClass('class-<?= esc($className) ?>', '<?= esc($className) ?>')"
                                title="改班別並確認為班相">
                            <?= esc($className) ?>
                            <i class="fas fa-edit" style="font-size:11px; opacity:0.6;"></i>
                        </button>
                        <span class="badge"><?= $pendingCount === 0 ? '已確認 ' . count($classPhotos) : '待確認 ' . $pendingCount . ' / 共 ' . count($classPhotos) ?></span>
                    </div>
                    <div>
                        <button type="button" class="btn-confirm outline" onclick="selectAllInGroup('class-<?= esc($className) ?>')">
                            <i class="fas fa-check-double"></i> 全選
                        </button>
                        <button type="button" class="btn-confirm primary btn-confirm-all" onclick="confirmGroup('class-<?= esc($className) ?>', 'class', '<?= esc($className) ?>')"<?= $pendingCount === 0 ? ' hidden' : '' ?>>
                            <i class="fas fa-check"></i> 確認全部為 <?= esc($className) ?> 班相
                        </button>
                        <?= $convertBar('class-' . $className, (string)$className) ?>
                    </div>
                </div>
                <div class="photo-grid">
                    <?php foreach ($classPhotos as $photo): ?>
                    <?php $done = empty($photo['show_as_pending_class']) && !empty($photo['is_classified']) && !empty($photo['is_class_photo']) && empty($photo['is_personal_photo']); ?>
                    <div class="photo-item<?= $done ? ' is-done' : '' ?>" data-photo-id="<?= $photo['id'] ?>" data-classified="<?= $done ? '1' : '0' ?>" data-confirm-type="class" data-confirm-class="<?= esc($className) ?>"<?= $wizardSortAttrs($photo, (string)$className) ?> onclick="toggleSelect(this)">
                        <div class="thumb">
                            <div class="checkbox"><i class="fas fa-check"></i></div>
                            <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                                 alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                        </div>
                        <div class="meta">
                            <div class="state-tag"><?= $done ? '已分類' : '未確認' ?></div>
                            <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                            <?php if ($done): ?>
                            <button type="button" class="btn-one btn-reopen" onclick="event.stopPropagation(); reopenOne(this)">改回未確認</button>
                            <?php else: ?>
                        <button type="button" class="btn-one" onclick="event.stopPropagation(); confirmOne(this, 'class-<?= esc($className) ?>', 'class', '<?= esc($className) ?>')">確認這張為 <?= esc($className) ?> 班相</button>
                        <?php endif; ?>
                        <?php
                            if (!empty($photo['show_as_pending_class'])) {
                                $photo['personal_student_id'] = null;
                                $photo['personal_student_no'] = '';
                                $photo['personal_student_name'] = '';
                            }
                        ?>
                        <?= $wizardReassign($photo, (string)$className) ?>
                    </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>


        <!-- 待分類 -->
        <div class="photo-group" id="group-uncategorized" data-group-key="uncategorized" <?= empty($groups['uncategorized']) ? 'style="display:none;"' : '' ?>>
            <div class="group-header">
                <div class="group-title">
                    ❓ 待分類
                    <span class="badge"><?= count($groups['uncategorized']) ?> 張</span>
                </div>
                <div>
                    <button type="button" class="btn-confirm outline" onclick="selectAllUncategorized()">
                        <i class="fas fa-check-double"></i> 全選
                    </button>
                </div>
            </div>
            <div class="photo-grid">
                <?php foreach ($groups['uncategorized'] as $photo): ?>
                <div class="photo-item" data-photo-id="<?= $photo['id'] ?>"<?= $wizardSortAttrs($photo) ?> onclick="toggleSelect(this)">
                    <div class="thumb">
                        <div class="checkbox"><i class="fas fa-check"></i></div>
                        <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                             alt="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    </div>
                    <div class="meta">
                        <div class="label" title="<?= esc($photo['original_filename'] ?? $photo['photo_no']) ?>"><?= esc($photo['original_filename'] ?? $photo['photo_no']) ?></div>
                        <?= $wizardReassign($photo) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="uncategorized-actions">
                <span>已選設為</span>
                <div class="assign-types" id="uncatTypeBar">
                    <button type="button" data-type="teacher" onclick="pickUncatType('teacher')">老師相</button>
                    <button type="button" data-type="public" onclick="pickUncatType('public')">全校</button>
                    <button type="button" data-type="grade" onclick="pickUncatType('grade')">級相</button>
                    <button type="button" data-type="class" onclick="pickUncatType('class')">班相</button>
                    <button type="button" data-type="personal" onclick="pickUncatType('personal')">個人相</button>
                </div>
                <?php
                    if (!isset($quickClasses)) {
                        $quickClasses = array_values(array_unique(array_map('strval', $class_options ?? [])));
                        natcasesort($quickClasses);
                        $quickClasses = array_values($quickClasses);
                    }
                    $gradeChoices = array_values(array_filter($grade_options ?? [], static function ($grade) {
                        return preg_match('/^(?:K\d+|\d{1,2})$/i', (string)$grade);
                    }));
                ?>
                <button type="button" id="uncategorizedClassBtn" class="btn-class-picker assign-extra" hidden onclick="openUncategorizedClassPicker()">
                    <i class="fas fa-graduation-cap"></i>
                    <span id="uncategorizedClassLabel">選擇班別（可多選）</span>
                </button>
                <button type="button" id="uncategorizedGradeBtn" class="btn-class-picker assign-extra" hidden onclick="openUncategorizedGradePicker()">
                    <i class="fas fa-school"></i>
                    <span id="uncategorizedGradeLabel">選擇年級（可多選）</span>
                </button>
                <input type="text" id="uncategorizedStudentNo" class="assign-extra" hidden placeholder="學號，多張可留空用檔名號碼" style="padding:8px 12px; border:1.5px solid #fde68a; border-radius:8px;">
                <button type="button" class="btn-confirm primary" onclick="applyToSelected()">
                    <i class="fas fa-check"></i> 儲存
                </button>
                <span class="selected-count" id="uncategorizedSelectedCount">未選擇</span>
            </div>
        </div>

    </div>
</div>

<!-- 底部操作列 -->
<div class="bottom-bar">
    <div class="info">
        <span id="wizardFooterInfo"><?php if ($doneCount >= $total_count): ?>共 <strong><?= $total_count ?></strong> 張，已全部確認<?php else: ?>已確認 <strong><?= $doneCount ?></strong> / 共 <?= $total_count ?> 張，尚有 <?= $total_count - $doneCount ?> 張未確認<?php endif; ?></span>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <button type="button" class="btn-confirm outline" onclick="confirmAll()">
            <i class="fas fa-check-double"></i> 全部確認
        </button>
        <button type="button" class="btn-confirm success" onclick="submitWizard()" id="submitBtn">
            <i class="fas fa-save"></i> 完成並儲存
        </button>
    </div>
</div>

<?php endif; ?>

<!-- ============================================================
     ✅ 班級多選 Modal（移出 if/else，任何情況都可使用）
============================================================ -->
<div class="modal-overlay" id="gradePickerModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fas fa-school" style="color:#0369a1;"></i> 選擇年級（可多選）</h3>
            <button type="button" class="close-btn" onclick="closeGradePicker()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="picker-grid" id="gradePickerGrid"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-confirm outline" onclick="closeGradePicker()">取消</button>
            <button type="button" class="btn-confirm primary" onclick="applyGradePicker()">確認</button>
        </div>
    </div>
</div>
<div class="modal-overlay" id="classPickerModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>
                <i class="fas fa-graduation-cap" style="color:#e88a2a;"></i>
                <span id="pickerTitle">選擇班級（可多選）</span>
            </h3>
            <button type="button" class="close-btn" onclick="closeClassPicker()">&times;</button>
        </div>
        <div class="modal-body">
            <p style="font-size:13px; color:#64748b; margin-bottom:14px;">
                <i class="fas fa-info-circle"></i>
                勾選要套用的班級，完成後按「確認」
            </p>

            <!-- 快速選取按鈕 -->
            <div class="picker-actions">
                <button type="button" onclick="pickerSelectAll()">
                    <i class="fas fa-check-double"></i> 全選
                </button>
                <button type="button" onclick="pickerClearAll()">
                    <i class="fas fa-times"></i> 清除
                </button>
                <button type="button" onclick="pickerInvert()">
                    <i class="fas fa-exchange-alt"></i> 反選
                </button>
            </div>

            <!-- 級別快速選取 -->
            <div class="picker-grades" id="pickerGrades"></div>

            <!-- 班級勾選區 -->
            <div class="picker-grid" id="pickerGrid"></div>

            <!-- 已選摘要 -->
            <div class="picker-summary">
                <i class="fas fa-check-circle" style="color:#22c55e;"></i>
                已選 <strong id="pickerCount">0</strong> 個班級：
                <span id="pickerSelectedList" style="color:#e88a2a; font-weight:600;"></span>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-confirm outline" onclick="closeClassPicker()">
                取消
            </button>
            <button type="button" class="btn-confirm primary" onclick="applyClassPicker()" id="pickerConfirmBtn">
                <i class="fas fa-check"></i> 確認
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 狀態管理
// ============================================================
const confirmedGroups = {};  // { groupKey: { type, className, photoIds: [] } }
const totalPhotos = <?= $total_count ?>;
const CLASS_OPTIONS = <?= json_encode(array_values($class_options ?? [])) ?>;
const GRADE_OPTIONS = <?= json_encode(array_values(array_filter($grade_options ?? [], static function ($grade) {
    return preg_match('/^(?:K\d+|\d{1,2})$/i', (string)$grade);
}))) ?>;

let currentPickerClassName = null;
let pickerSelectedClasses = [];
let uncategorizedPickerMode = false;   // ✅ 是否為「待分類」模式
let uncategorizedSelectedClasses = []; // ✅ 待分類已選班級
let uncategorizedSelectedGrades = [];
let pickerMove = null;
let gradePickerMove = null;
let gradePickerForUncategorized = false;

// ============================================================
// 切換學校
// ============================================================
function switchSchool(schoolId) {
    const url = new URL(window.location.href);
    url.searchParams.set('school_id', schoolId);
    window.location.href = url.toString();
}

// ============================================================
// ✅ 級別快速選取
// ============================================================
function selectGrade(grade) {
    const gradeClasses = CLASS_OPTIONS.filter(cls => {
        const match = cls.match(/^([A-Z]?\d+)/);
        return match && match[1] === grade;
    });

    if (gradeClasses.length === 0) {
        toast('warning', `找不到 ${grade} 年級的班別`);
        return;
    }

    let firstGroup = null;
    gradeClasses.forEach(cls => {
        const groupKey = 'class-' + cls;
        const group = document.getElementById('group-' + groupKey);
        if (group) {
            group.classList.add('highlight');
            if (!firstGroup) firstGroup = group;
        }
    });

    if (firstGroup) {
        firstGroup.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    document.querySelectorAll('.grade-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.grade === grade);
    });

    toast('info', `已選取 ${grade} 年級（${gradeClasses.length} 個班別）`);
}

function clearGradeSelection() {
    document.querySelectorAll('.grade-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.photo-group').forEach(g => g.classList.remove('highlight'));
    toast('info', '已清除選取');
}

// ============================================================
// ✅ 合併班別
// ============================================================
function mergeToClass(sourceClass) {
    const target = prompt(`將「${sourceClass}」的所有相片合併到哪個班別？\n（請輸入目標班別，如 6A）`, '');

    if (!target || target.trim() === '') return;

    const targetClass = target.trim().toUpperCase();

    if (targetClass === sourceClass) {
        toast('warning', '目標班別不能與來源相同');
        return;
    }

    const group = document.getElementById('group-class-' + sourceClass);
    if (!group) return;

    const photoIds = Array.from(group.querySelectorAll('[data-photo-id]'))
                          .map(el => parseInt(el.dataset.photoId));

    if (photoIds.length === 0) {
        toast('warning', '此班別沒有相片');
        return;
    }

    if (!confirm(`確定要將 ${photoIds.length} 張相片從「${sourceClass}」合併到「${targetClass}」嗎？`)) {
        return;
    }

    const formData = new FormData();
    photoIds.forEach(id => formData.append('photo_ids[]', id));
    formData.append('class_names', targetClass);
    formData.append('mode', 'replace');
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url("admin/photos/bulk-update-class") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            toast('success', `已將 ${photoIds.length} 張相片合併到 ${targetClass}`);
            setTimeout(() => location.reload(), 800);
        } else {
            toast('error', data.message || '合併失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

// ============================================================
// 分組確認
// ============================================================
function pendingItems(group) {
    return group ? Array.from(group.querySelectorAll('.photo-item:not(.is-done)')) : [];
}

function personalNoFromItem(item) {
    const typed = (item.querySelector('.reassign-no')?.value || '').trim();
    if (typed) return typed;
    return String(item.dataset.personalNo || '').replace(/^0+(?=\d)/, '');
}

function confirmPersonalItems(items, className) {
    const actions = [];
    const doneItems = [];
    const skipped = [];
    items.forEach(item => {
        const id = parseInt(item.dataset.photoId, 10);
        if (!id) return;
        if (item.querySelector('.reassign-now')) {
            doneItems.push(item);
            return;
        }
        const studentNo = personalNoFromItem(item);
        const itemClass = (item.querySelector('.reassign-class')?.value || className || '').trim();
        if (!itemClass || !studentNo) {
            skipped.push(item);
            return;
        }
        actions.push({ type: 'personal', class_name: itemClass, student_no: studentNo, photo_ids: [id] });
        doneItems.push(item);
    });
    if (doneItems.length > actions.length) {
        actions.push({
            type: 'keep_personal',
            photo_ids: doneItems.filter(item => item.querySelector('.reassign-now')).map(item => parseInt(item.dataset.photoId, 10))
        });
    }
    if (actions.length === 0) {
        toast('warning', '請先填這張相片的班別和學號');
        return;
    }
    const groupKey = items[0]?.closest('.photo-group')?.dataset.groupKey || '';
    saveWizardActions(actions, function (res) {
        const skippedIds = new Set(((res.data && res.data.skipped) || []).map(id => parseInt(id, 10)));
        const savedItems = doneItems.filter(item => !skippedIds.has(parseInt(item.dataset.photoId, 10)));
        savedItems.forEach(item => {
            item.dataset.confirmType = 'keep_personal';
            setItemDone(item);
        });
        if (className && groupKey !== 'pclass-' + className) {
            const dest = ensurePersonalClassGroup(className);
            const grid = dest.querySelector('.photo-grid');
            savedItems.forEach(item => grid.appendChild(item));
            dest.style.display = '';
            refreshGroup('pclass-' + className);
        }
        if (groupKey) refreshGroup(groupKey);
        updateProgress();
        const heldBack = skipped.length + skippedIds.size;
        if (heldBack) {
            toast('warning', '已確認 ' + savedItems.length + ' 張為個人相，' + heldBack + ' 張未對到學生，仍可改為其他類型');
        } else {
            toast('success', '已確認 ' + savedItems.length + ' 張為個人相');
        }
    });
}

function confirmPersonalGroup(groupKey, className) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = Array.from(group.querySelectorAll('.photo-item')).filter(item => !item.querySelector('.reassign-now'));
    if (items.length === 0) {
        toast('info', '這組已是個人相對應');
        return;
    }
    confirmPersonalItems(items, className);
}

function confirmPersonalSelected(groupKey, className) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = Array.from(group.querySelectorAll('.photo-item.selected')).filter(item => !item.querySelector('.reassign-now'));
    if (items.length === 0) {
        toast('warning', '請先點選要改成個人相的相片');
        return;
    }
    confirmPersonalItems(items, className);
}

function confirmPersonalOne(btn, className) {
    const item = btn.closest('.photo-item');
    if (!item) return;
    confirmPersonalItems([item], className);
}

function isGroupMove(groupKey, type, className) {
    if (type === 'public') return groupKey !== 'public';
    if (type === 'teacher') return groupKey !== 'teacher';
    if (type === 'grade') return groupKey !== ('grade-' + String(className || ''));
    if (type === 'class') return groupKey !== ('class-' + String(className || ''));
    return false;
}

function confirmGroup(groupKey, type, className = null) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const moving = isGroupMove(groupKey, type, className);
    let items = moving
        ? Array.from(group.querySelectorAll('.photo-item'))
        : pendingItems(group);
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    if (photoIds.length === 0) {
        toast('info', moving ? '這組沒有相片' : '這組已全部確認');
        if (!moving) showNextWizardStep(groupKey);
        return;
    }
    persistClassification(groupKey, type, className, photoIds, items);
}

function confirmSelected(groupKey, type, className = null) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = Array.from(group.querySelectorAll('.photo-item.selected:not(.is-done)'));
    if (items.length === 0) {
        toast('warning', '請先點選未確認的相片');
        return;
    }
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    persistClassification(groupKey, type, className, photoIds, items);
}

function confirmOne(btn, groupKey, type, className) {
    const item = btn.closest('.photo-item');
    if (!item) return;
    const photoId = parseInt(item.dataset.photoId, 10);
    if (!photoId) return;
    persistClassification(groupKey, type, className, [photoId], [item]);
}

function persistClassification(groupKey, type, className, photoIds, items) {
    const action = { type: type, photo_ids: photoIds };
    if (className) action.class_name = className;
    saveWizardActions([action], function () {
        if (type === 'public' || type === 'grade' || type === 'class' || type === 'teacher' || type === 'keep_personal') {
            const destKey = placeItems(items, type, className);
            refreshGroup(destKey);
        } else {
            items.forEach(item => setItemDone(item));
        }
        rememberConfirmed(groupKey, type, className, photoIds);
        refreshGroup(groupKey);
        const group = groupByKey(groupKey);
        toast('success', '已確認 ' + photoIds.length + ' 張為「' + getTypeLabel(type, className) + '」。');
        if (pendingItems(group).length === 0) {
            showNextWizardStep(groupKey);
        } else {
            showWizardStep(groupKey);
        }
    });
}

function setItemDone(item) {
    item.classList.add('is-done');
    item.dataset.classified = '1';
    const tag = item.querySelector('.state-tag');
    if (tag) tag.textContent = '已分類';
    const btn = item.querySelector('.btn-one');
    if (btn) {
        btn.textContent = '改回未確認';
        btn.classList.add('btn-reopen');
        btn.onclick = function (event) {
            event.stopPropagation();
            reopenOne(btn);
        };
    }
}

function setItemPending(item) {
    item.classList.remove('is-done', 'selected');
    item.dataset.classified = '0';
    const tag = item.querySelector('.state-tag');
    if (tag) tag.textContent = '未確認';
    const btn = item.querySelector('.btn-one');
    const type = item.dataset.confirmType || 'class';
    const className = item.dataset.confirmClass || '';
    const groupKey = item.closest('.photo-group')?.dataset.groupKey || '';
    if (!btn) return;
    btn.classList.remove('btn-reopen');
    btn.textContent = type === 'teacher'
        ? '確認這張為老師相'
        : (type === 'public'
            ? '確認這張為全校相片'
            : (type === 'grade'
                ? '確認這張為級相'
                : (type === 'keep_personal' ? '確認這張為個人相' : ('確認這張為 ' + className))));
    btn.onclick = function (event) {
        event.stopPropagation();
        confirmOne(btn, groupKey, type, className);
    };
}

function reopenOne(btn) {
    const item = btn.closest('.photo-item');
    if (!item) return;
    reopenItems([item]);
}

function reopenItems(items) {
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    if (photoIds.length === 0) return;
    const sourceKey = items[0].closest('.photo-group')?.dataset.groupKey || '';
    saveWizardActions([{ type: 'reopen', photo_ids: photoIds }], function () {
        const dest = document.getElementById('group-uncategorized');
        const grid = dest?.querySelector('.photo-grid');
        items.forEach(item => {
            item.classList.remove('is-done', 'selected', 'confirmed');
            item.dataset.classified = '0';
            item.dataset.confirmType = '';
            item.dataset.confirmClass = '';
            item.querySelector('.state-tag')?.remove();
            item.querySelector('.btn-one')?.remove();
            if (grid) grid.appendChild(item);
        });
        if (dest) dest.style.display = '';
        if (sourceKey && sourceKey !== 'uncategorized') refreshGroup(sourceKey);
        refreshGroup('uncategorized');
        updateProgress();
        showWizardStep('uncategorized');
        toast('success', '已改回未確認，並放到待分類');
    });
}

function groupByKey(groupKey) {
    return document.getElementById('group-' + groupKey)
        || document.querySelector('.photo-group[data-group-key="' + CSS.escape(groupKey) + '"]');
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function toggleReassign(btn) {
    const box = btn.nextElementSibling;
    if (!box) return;
    box.hidden = !box.hidden;
    if (!box.hidden) box.querySelector('.reassign-class')?.focus();
}

function saveReassign(btn) {
    const item = btn.closest('.photo-item');
    const box = btn.closest('.reassign');
    if (!item || !box) return;
    submitReassign(
        [item],
        box.querySelector('.reassign-class')?.value || '',
        box.querySelector('.reassign-no')?.value || ''
    );
}

function saveSelectedReassign() {
    const group = wizardGroups().find(item => item.style.display !== 'none' && item.querySelector('.photo-item'));
    const groupKey = group?.dataset.groupKey || '';
    if (groupKey === 'teacher' || groupKey === 'public') {
        toast('warning', '全校相片和老師相不用改班號');
        return;
    }
    const items = group ? Array.from(group.querySelectorAll('.photo-item.selected')) : [];
    if (items.length === 0) {
        toast('warning', '請先點選要改對應的相片');
        return;
    }
    submitReassign(items, document.getElementById('assignClass')?.value || '', document.getElementById('assignNo')?.value || '');
}

function submitReassign(items, className, studentNo) {
    className = String(className || '').trim();
    studentNo = String(studentNo || '').trim();
    if (!className || !studentNo) {
        toast('warning', '請輸入班別和學號');
        return;
    }
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    if (photoIds.length === 0) return;
    const sourceKeys = items.map(item => item.closest('.photo-group')?.dataset.groupKey).filter(Boolean);
    saveWizardActions([{
        type: 'personal',
        class_name: className,
        student_no: studentNo,
        photo_ids: photoIds
    }], function (data) {
        const info = data.data?.reassigned || {};
        const targetClass = String(info.class_name || className).trim();
        const label = '已對應 ' + targetClass + ' ' + (info.student_no || studentNo) + ' ' + (info.student_name || '');
        const dest = ensureReceiveGroup('class', targetClass);
        const grid = dest.querySelector('.photo-grid');
        items.forEach(item => {
            let box = item.querySelector('.reassign');
            if (!box) {
                const opener = item.querySelector('.btn-reassign');
                box = document.createElement('div');
                box.className = 'reassign';
                box.addEventListener('click', function (event) { event.stopPropagation(); });
                box.innerHTML = '<input class="reassign-class" placeholder="班別" aria-label="班別"><input class="reassign-no" placeholder="學號" aria-label="學號"><button type="button" class="btn-reassign">改對應</button>';
                box.querySelector('.btn-reassign').addEventListener('click', function (event) {
                    event.stopPropagation();
                    saveReassign(this);
                });
                opener ? opener.after(box) : item.querySelector('.meta')?.appendChild(box);
            }
            box.hidden = false;
            let now = box.querySelector('.reassign-now');
            if (!now) {
                now = document.createElement('div');
                now.className = 'reassign-now';
                box.insertBefore(now, box.firstChild);
            }
            now.textContent = label;
            const classInput = box.querySelector('.reassign-class');
            const noInput = box.querySelector('.reassign-no');
            if (classInput) classInput.value = targetClass;
            if (noInput) noInput.value = info.student_no || studentNo;
            item.dataset.confirmType = 'class';
            item.dataset.confirmClass = targetClass;
            item.dataset.sortClass = targetClass;
            setItemDone(item);
            if (grid) grid.appendChild(item);
        });
        const keys = new Set(sourceKeys);
        keys.add('class-' + targetClass);
        keys.forEach(refreshGroup);
        updateProgress();
        const stay = sourceKeys.find(key => groupByKey(key));
        showWizardStep(stay || ('class-' + targetClass));
        toast('success', data.message || label);
    });
}

function saveWizardActions(actions, onOk) {
    const formData = new FormData();
    formData.append('actions', JSON.stringify(actions));
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    fetch('<?= base_url("admin/photos/wizard-submit") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            onOk(data);
        } else {
            toast('error', data.message || '儲存失敗');
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤');
    });
}

function scrubPhotoIds(photoIds) {
    const drop = new Set(photoIds);
    Object.keys(confirmedGroups).forEach(key => {
        confirmedGroups[key].photoIds = confirmedGroups[key].photoIds.filter(id => !drop.has(id));
        if (confirmedGroups[key].photoIds.length === 0) delete confirmedGroups[key];
    });
}

function rememberConfirmed(groupKey, type, className, photoIds) {
    const prev = confirmedGroups[groupKey]?.photoIds || [];
    confirmedGroups[groupKey] = {
        type: type,
        className: className,
        photoIds: Array.from(new Set([...prev, ...photoIds]))
    };
    syncGroupConfirmed(groupKey);
    updateProgress();
}

function syncGroupConfirmed(groupKey) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = group.querySelectorAll('.photo-item');
    const all = items.length > 0 && Array.from(items).every(el => el.classList.contains('confirmed'));
    group.classList.toggle('confirmed', all);
    updateStatCheck(groupKey, all);
}

function refreshGroup(groupKey) {
    const group = groupByKey(groupKey);
    const count = group ? group.querySelectorAll('.photo-item').length : 0;
    const pending = pendingItems(group).length;
    const badge = group?.querySelector('.group-title .badge');
    const countLabel = (groupKey === 'public' && count === 0)
        ? '0 張'
        : (pending === 0 ? ('已確認 ' + count) : ('待確認 ' + pending + ' / 共 ' + count));
    if (badge) badge.textContent = countLabel;
    group?.querySelectorAll('.btn-confirm-all').forEach(btn => {
        btn.hidden = pending === 0;
    });
    const stat = document.querySelector('.group-stat[data-group="' + CSS.escape(groupKey) + '"]');
    if (stat) {
        const statCount = stat.querySelector('.stat-count');
        if (statCount) statCount.textContent = countLabel;
        if (groupKey === 'uncategorized' || groupKey === 'grade' || groupKey === 'personal') {
            stat.style.display = count === 0 ? 'none' : '';
        }
    }
    if (!group) return;
    if (groupKey === 'uncategorized') {
        group.style.display = count === 0 ? 'none' : '';
        return;
    }
    if (count === 0) {
        if (groupKey === 'public' || groupKey === 'grade' || groupKey === 'personal') {
            group.style.display = 'none';
            return;
        }
        group.remove();
        stat?.remove();
        if (groupKey === 'unmatched') document.getElementById('unmatched-banner')?.remove();
    }
}

function appendConvertBar(actions, groupKey, className) {
    if (!actions || actions.querySelector('.convert-bar')) return;
    const upper = String(className || '').split(',')[0].trim().toUpperCase();
    let grade = '';
    const matched = upper.match(/^(K\d+)/) || upper.match(/^(\d{1,2})(?!\d)/) || upper.match(/^[A-Z]+(\d{1,2})$/);
    if (matched) grade = matched[1];
    const classArg = (className && !/^(?:K\d+|\d{1,2})$/.test(upper)) ? String(className).split(',')[0].trim() : null;
    const bar = document.createElement('div');
    bar.className = 'convert-bar';
    bar.innerHTML = '<span class="convert-label">改為</span>';
    [['全校', 'public', null], ['級相', 'grade', grade || null], ['班相', 'class', classArg], ['個人相', 'personal', classArg], ['老師相', 'teacher', null]].forEach(function (spec) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn-merge';
        btn.textContent = spec[0];
        btn.onclick = function () { convertSelected(groupKey, spec[1], spec[2]); };
        bar.appendChild(btn);
    });
    actions.appendChild(bar);
}

function ensureReceiveGroup(kind, className) {
    if (kind === 'public' || kind === 'teacher' || kind === 'grade' || kind === 'personal') {
        const key = kind;
        let group = groupByKey(key);
        if (group) return group;
        const title = key === 'public' ? '🌐 全校相片' : (key === 'grade' ? '🎓 級相' : (key === 'personal' ? '👤 個人相' : '👩‍🏫 老師相'));
        const confirmLabel = key === 'public' ? '確認全部為全校相片' : (key === 'grade' ? '確認全部為級相' : (key === 'personal' ? '確認全部為個人相' : '確認全部為老師相'));
        const icon = key === 'public' ? '🌐' : (key === 'grade' ? '🎓' : (key === 'personal' ? '👤' : '👩‍🏫'));
        group = document.createElement('div');
        group.className = 'photo-group';
        group.id = 'group-' + key;
        group.dataset.groupKey = key;
        group.innerHTML = '<div class="group-header"><div class="group-title">' + title + ' <span class="badge">0 張</span></div><div><button type="button" class="btn-confirm outline" onclick="selectAllInGroup(\'' + key + '\')"><i class="fas fa-check-double"></i> 全選</button> <button type="button" class="btn-confirm primary btn-confirm-all" hidden onclick="confirmGroup(\'' + key + '\', \'' + key + '\')"><i class="fas fa-check"></i> ' + confirmLabel + '</button></div></div><div class="photo-grid"></div>';
        const beforeGroup = document.querySelector('.main-content .photo-group[data-group-key^="class-"]') || document.getElementById('group-uncategorized');
        document.querySelector('.main-content').insertBefore(group, beforeGroup);
        const stat = document.createElement('div');
        stat.className = 'group-stat';
        stat.dataset.group = key;
        stat.onclick = function () { scrollToGroup(key); };
        const statLabel = key === 'public' ? '全校相片' : (key === 'grade' ? '級相' : (key === 'personal' ? '個人相' : '老師相'));
        stat.innerHTML = '<div class="stat-left"><span class="stat-icon">' + icon + '</span><span class="stat-label">' + statLabel + '</span></div><div style="display:flex;align-items:center;gap:6px;"><span class="stat-count">0 張</span><span class="stat-check"><i class="fas fa-check-circle"></i></span></div>';
        const side = document.querySelector('.sidebar-body');
        const firstClass = side.querySelector('.group-stat[data-group^="class-"]');
        if (firstClass) {
            side.insertBefore(stat, firstClass);
        } else {
            side.appendChild(stat);
        }
        return group;
    }

    const key = 'class-' + className;
    let group = groupByKey(key);
    if (group) return group;
    group = document.createElement('div');
    group.className = 'photo-group';
    group.id = 'group-' + key;
    group.dataset.groupKey = key;
    const header = document.createElement('div');
    header.className = 'group-header';
    header.innerHTML = '<div class="group-title">📚 班相 <span>' + escapeHtml(className) + '</span> <span class="badge">0 張</span></div>';
    const actions = document.createElement('div');
    const confirmBtn = document.createElement('button');
    confirmBtn.type = 'button';
    confirmBtn.className = 'btn-confirm primary btn-confirm-all';
    confirmBtn.hidden = true;
    const selectBtn = document.createElement('button');
    selectBtn.type = 'button';
    selectBtn.className = 'btn-confirm outline';
    selectBtn.innerHTML = '<i class="fas fa-check-double"></i> 全選';
    selectBtn.onclick = function () { selectAllInGroup(key); };
    confirmBtn.innerHTML = '<i class="fas fa-check"></i> 確認全部為 ' + escapeHtml(className) + ' 班相';
    confirmBtn.onclick = function () { confirmGroup(key, 'class', className); };
    const selectedBtn = document.createElement('button');
    selectedBtn.type = 'button';
    selectedBtn.className = 'btn-merge';
    selectedBtn.innerHTML = '<i class="fas fa-check"></i> 所選確認為班相';
    selectedBtn.onclick = function () { confirmSelected(key, 'class', className); };
    const cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.className = 'btn-merge';
    cancelBtn.innerHTML = '<i class="fas fa-undo"></i> 所選改回未確認';
    cancelBtn.onclick = function () { unconfirmGroup(key); };
    actions.appendChild(selectBtn);
    actions.appendChild(document.createTextNode(' '));
    actions.appendChild(confirmBtn);
    actions.appendChild(document.createTextNode(' '));
    actions.appendChild(selectedBtn);
    actions.appendChild(document.createTextNode(' '));
    actions.appendChild(cancelBtn);
    appendConvertBar(actions, key, className);
    header.appendChild(actions);
    group.appendChild(header);
    const grid = document.createElement('div');
    grid.className = 'photo-grid';
    group.appendChild(grid);
    document.querySelector('.main-content').insertBefore(group, document.getElementById('group-uncategorized'));

    const stat = document.createElement('div');
    stat.className = 'group-stat';
    stat.dataset.group = key;
    stat.onclick = function () { scrollToGroup(key); };
    stat.innerHTML = '<div class="stat-left"><span class="stat-icon">📚</span><span class="stat-label">班相 ' + escapeHtml(className) + '</span></div><div style="display:flex;align-items:center;gap:6px;"><span class="stat-count">0 張</span><span class="stat-check"><i class="fas fa-check-circle"></i></span></div>';
    const side = document.querySelector('.sidebar-body');
    side.appendChild(stat);
    return group;
}

function makeSelectable(item) {
    item.classList.remove('confirmed', 'selected');
    if (!item.querySelector('.checkbox')) {
        const box = document.createElement('div');
        box.className = 'checkbox';
        box.innerHTML = '<i class="fas fa-check"></i>';
        item.insertBefore(box, item.firstChild);
    }
    item.onclick = function () { toggleSelect(item); };
}

function ensureGradeGroup(gradeName) {
    const key = 'grade-' + gradeName;
    let group = groupByKey(key);
    if (group) return group;
    group = document.createElement('div');
    group.className = 'photo-group';
    group.id = 'group-' + key;
    group.dataset.groupKey = key;
    const gradeLabel = gradeName.replace(/,/g, '、');
    group.innerHTML = '<div class="group-header"><div class="group-title">🎓 級相 ' + escapeHtml(gradeLabel) + ' <span class="badge">0 張</span></div><div><button type="button" class="btn-confirm outline"><i class="fas fa-check-double"></i> 全選</button> <button type="button" class="btn-confirm primary btn-confirm-all" hidden><i class="fas fa-check"></i> 確認全部為 ' + escapeHtml(gradeLabel) + ' 級相</button></div></div><div class="photo-grid"></div>';
    const gradeActions = group.querySelectorAll('.group-header button');
    gradeActions[0].onclick = function () { selectAllInGroup(key); };
    gradeActions[1].onclick = function () { confirmGroup(key, 'grade', gradeName); };
    appendConvertBar(gradeActions[0].parentElement, key, gradeName);
    const beforeGroup = document.querySelector('.main-content .photo-group[data-group-key^="class-"]') || document.getElementById('group-uncategorized');
    document.querySelector('.main-content').insertBefore(group, beforeGroup);
    const stat = document.createElement('div');
    stat.className = 'group-stat';
    stat.dataset.group = key;
    stat.onclick = function () { scrollToGroup(key); };
    stat.innerHTML = '<div class="stat-left"><span class="stat-icon">🎓</span><span class="stat-label">級相 ' + escapeHtml(gradeLabel) + '</span></div><div style="display:flex;align-items:center;gap:6px;"><span class="stat-count">0 張</span><span class="stat-check"><i class="fas fa-check-circle"></i></span></div>';
    const side = document.querySelector('.sidebar-body');
    const firstClass = side.querySelector('.group-stat[data-group^="class-"]');
    if (firstClass) side.insertBefore(stat, firstClass);
    else side.appendChild(stat);
    return group;
}

function placeItems(items, type, className) {
    if (type === 'class' && className) {
        const firstClass = String(className).split(',')[0].trim();
        if (!firstClass) {
            items.forEach(item => setItemDone(item));
            return type;
        }
        const dest = ensureReceiveGroup('class', firstClass);
        const grid = dest.querySelector('.photo-grid');
        items.forEach(item => {
            item.dataset.confirmType = 'class';
            item.dataset.confirmClass = firstClass;
            item.classList.remove('selected');
            setItemDone(item);
            grid.appendChild(item);
        });
        dest.style.display = '';
        return 'class-' + firstClass;
    }
    if (type === 'grade') {
        const gradeName = String(className || '未指定').split(',').map(part => part.trim()).filter(Boolean).join(',') || '未指定';
        const dest = ensureGradeGroup(gradeName);
        const grid = dest.querySelector('.photo-grid');
        items.forEach(item => {
            item.dataset.confirmType = 'grade';
            item.dataset.confirmClass = gradeName;
            item.classList.remove('selected');
            setItemDone(item);
            const label = item.querySelector('.label');
            if (label && label.textContent.indexOf('級相') === -1) {
                label.textContent = gradeName.replace(/,/g, '、') + ' 級相 · ' + label.textContent;
            }
            grid.appendChild(item);
        });
        dest.style.display = '';
        return 'grade-' + gradeName;
    }
    if (type === 'teacher' || type === 'public' || type === 'keep_personal') {
        const key = type === 'keep_personal' ? 'personal' : type;
        const dest = ensureReceiveGroup(key);
        const grid = dest.querySelector('.photo-grid');
        items.forEach(item => {
            item.dataset.confirmType = type === 'keep_personal' ? 'keep_personal' : type;
            item.dataset.confirmClass = type === 'grade' ? (className || '') : '';
            if (type === 'teacher' || type === 'public') {
                item.querySelectorAll('.reassign, .btn-reassign').forEach(node => node.remove());
            }
            item.classList.remove('selected');
            setItemDone(item);
            grid.appendChild(item);
        });
        dest.style.display = '';
        return key;
    }
    items.forEach(item => item.remove());
    return type;
}

function guessGradeToken(text) {
    const upper = String(text || '').toUpperCase();
    let match = upper.match(/^(K\d+)/);
    if (match) return match[1];
    match = upper.match(/^(\d{1,2})(?!\d)/);
    if (match) return match[1];
    match = upper.match(/^[A-Z]+(\d{1,2})$/);
    return match ? match[1] : '';
}

function changeGroupClass(groupKey, className) {
    const isPersonal = groupKey.indexOf('pclass-') === 0;
    const next = window.prompt(isPersonal ? '改到哪個班別？確定後即確認為該班個人相' : '改到哪個班別？確定後即確認為該班班相', className || '');
    if (!next) return;
    const name = next.trim().toUpperCase();
    if (!name || name === String(className || '').toUpperCase()) return;
    const group = groupByKey(groupKey);
    if (!group) return;
    const selected = Array.from(group.querySelectorAll('.photo-item.selected'));
    const items = selected.length ? selected : Array.from(group.querySelectorAll('.photo-item'));
    if (isPersonal) {
        confirmPersonalItems(items, name);
        return;
    }
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    if (photoIds.length === 0) return;
    persistClassification(groupKey, 'class', name, photoIds, items);
}

function ensurePersonalClassGroup(className) {
    const key = 'pclass-' + className;
    let group = groupByKey(key);
    if (group) return group;
    group = document.createElement('div');
    group.className = 'photo-group';
    group.id = 'group-' + key;
    group.dataset.groupKey = key;
    const header = document.createElement('div');
    header.className = 'group-header';
    header.innerHTML = '<div class="group-title">👤 個人相 <span>' + escapeHtml(className) + '</span> <span class="badge">0 張</span></div>';
    const actions = document.createElement('div');
    const selectBtn = document.createElement('button');
    selectBtn.type = 'button';
    selectBtn.className = 'btn-confirm outline';
    selectBtn.innerHTML = '<i class="fas fa-check-double"></i> 全選';
    selectBtn.onclick = function () { selectAllInGroup(key); };
    const confirmBtn = document.createElement('button');
    confirmBtn.type = 'button';
    confirmBtn.className = 'btn-confirm primary btn-confirm-all';
    confirmBtn.hidden = true;
    confirmBtn.innerHTML = '<i class="fas fa-check"></i> 確認全部為 ' + escapeHtml(className) + ' 個人相';
    confirmBtn.onclick = function () { confirmPersonalGroup(key, className); };
    actions.appendChild(selectBtn);
    actions.appendChild(document.createTextNode(' '));
    actions.appendChild(confirmBtn);
    appendConvertBar(actions, key, className);
    header.appendChild(actions);
    group.appendChild(header);
    const grid = document.createElement('div');
    grid.className = 'photo-grid';
    group.appendChild(grid);
    const before = document.querySelector('.main-content .photo-group[data-group-key^="class-"]') || document.getElementById('group-uncategorized');
    document.querySelector('.main-content').insertBefore(group, before);
    const stat = document.createElement('div');
    stat.className = 'group-stat';
    stat.dataset.group = key;
    stat.onclick = function () { scrollToGroup(key); };
    stat.innerHTML = '<div class="stat-left"><span class="stat-icon">👤</span><span class="stat-label">個人相 ' + escapeHtml(className) + '</span></div><div style="display:flex;align-items:center;gap:6px;"><span class="stat-count">0 張</span><span class="stat-check"><i class="fas fa-check-circle"></i></span></div>';
    document.querySelector('.sidebar-body').appendChild(stat);
    return group;
}

function convertSelected(groupKey, type, className = null) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const selected = Array.from(group.querySelectorAll('.photo-item.selected'));
    const items = selected.length ? selected : Array.from(group.querySelectorAll('.photo-item'));
    if (items.length === 0) {
        toast('info', '這組沒有相片');
        return;
    }
    if (type === 'personal') {
        let itemClass = className || (groupKey.indexOf('pclass-') === 0 ? groupKey.replace(/^pclass-/, '') : (groupKey.indexOf('class-') === 0 ? groupKey.replace(/^class-/, '') : ''));
        if (!itemClass) {
            itemClass = window.prompt('改為個人相，請輸入班別', '');
            if (!itemClass) return;
            itemClass = itemClass.trim().toUpperCase();
        }
        confirmPersonalItems(items, itemClass);
        return;
    }
    if (type === 'class') {
        openMoveClassPicker(groupKey, items, className);
        return;
    }
    if (type === 'grade') {
        openMoveGradePicker(groupKey, items, className || guessGradeToken(groupKey.replace(/^class-/, '')));
        return;
    }
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    if (photoIds.length === 0) return;
    persistClassification(groupKey, type, className, photoIds, items);
}

function assignSelected(groupKey, type) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = Array.from(group.querySelectorAll('.photo-item.selected'));
    if (items.length === 0) {
        toast('warning', '請先選擇相片');
        return;
    }
    if (type === 'class') {
        const expected = Array.from(new Set(items
            .map(item => (item.dataset.expectedClass || '').toUpperCase())
            .filter(Boolean)));
        openMoveClassPicker(groupKey, items, expected.length === 1 ? expected[0] : '');
        return;
    }
    const className = null;
    const photoIds = items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    saveWizardActions([{ type: type, class_name: className, photo_ids: photoIds }], function () {
        scrubPhotoIds(photoIds);
        const destKey = placeItems(items, type, className);
        rememberConfirmed(destKey, type, className, photoIds);
        if (destKey === 'class-' + className || destKey === 'teacher' || destKey === 'public') {
            refreshGroup(destKey);
        }
        refreshGroup(groupKey);
        updateSelectedCount(groupKey);
        updateProgress();
        toast('success', '已設為「' + getTypeLabel(type, className) + '」');
    });
}

function selectAllInGroup(groupKey) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = group.querySelectorAll('.photo-item');
    const allSelected = items.length > 0 && Array.from(items).every(item => item.classList.contains('selected'));
    items.forEach(item => item.classList.toggle('selected', !allSelected));
    updateSelectedCount(groupKey);
}

function unconfirmGroup(groupKey) {
    const group = groupByKey(groupKey);
    if (!group) return;
    const items = Array.from(group.querySelectorAll('.photo-item.is-done.selected'));
    if (items.length === 0) {
        toast('warning', '請先點選要改回未確認的相片');
        return;
    }
    reopenItems(items);
}

// ============================================================
// 單張選擇（待分類用）
// ============================================================
function toggleSelect(item) {
    item.classList.toggle('selected');
    const key = item.closest('.photo-group')?.dataset.groupKey;
    if (key) updateSelectedCount(key);
}

function updateSelectedCount(groupKey) {
    const group = groupByKey(groupKey);
    const selected = group ? group.querySelectorAll('.photo-item.selected').length : 0;
    const counter = document.getElementById(groupKey + 'SelectedCount');
    if (counter) counter.textContent = selected > 0 ? '已選 ' + selected + ' 張' : '未選擇';
}

function selectAllUncategorized() {
    const group = document.getElementById('group-uncategorized');
    if (!group) return;

    const items = group.querySelectorAll('.photo-item');
    const allSelected = Array.from(items).every(item => item.classList.contains('selected'));

    items.forEach(item => {
        if (allSelected) {
            item.classList.remove('selected');
        } else {
            item.classList.add('selected');
        }
    });

    updateUncategorizedCount();
}

function updateUncategorizedCount() {
    const group = document.getElementById('group-uncategorized');
    if (!group) return;

    updateSelectedCount('uncategorized');
}

// ============================================================
// 待分類：先選類型，再按儲存
// ============================================================
function pickUncatType(type) {
    document.querySelectorAll('#uncatTypeBar button').forEach(btn => {
        btn.classList.toggle('is-on', btn.dataset.type === type);
    });
    const classBtn = document.getElementById('uncategorizedClassBtn');
    const gradeBtn = document.getElementById('uncategorizedGradeBtn');
    const studentNo = document.getElementById('uncategorizedStudentNo');
    const needsClass = type === 'class' || type === 'personal';
    if (classBtn) classBtn.hidden = !needsClass;
    if (gradeBtn) gradeBtn.hidden = type !== 'grade';
    if (studentNo) studentNo.hidden = type !== 'personal';
}

// ============================================================
// ✅ 待分類：班級多選
// ============================================================
function openUncategorizedClassPicker() {
    uncategorizedPickerMode = true;
    currentPickerClassName = '__uncategorized__';
    pickerSelectedClasses = [...uncategorizedSelectedClasses];

    // 更新 Modal 標題
    document.getElementById('pickerTitle').textContent = '選擇班級（待分類）';

    renderPickerGrid();
    renderPickerGrades();
    updatePickerSummary();

    document.getElementById('classPickerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

// ✅ 更新「選擇班級」按鈕的顯示
function updateUncategorizedClassBtn() {
    const btn = document.getElementById('uncategorizedClassBtn');
    const label = document.getElementById('uncategorizedClassLabel');
    const badge = document.getElementById('uncategorizedClassCount');

    if (!btn) return;

    const count = uncategorizedSelectedClasses.length;

    if (count === 0) {
        label.textContent = '選擇班別（可多選）';
        if (badge) badge.style.display = 'none';
        btn.classList.remove('has-selection');
    } else {
        label.textContent = uncategorizedSelectedClasses.join('、');
        if (badge) {
            badge.textContent = count;
            badge.style.display = 'inline-block';
        }
        btn.classList.add('has-selection');
    }
}

function updateUncategorizedGradeBtn() {
    const label = document.getElementById('uncategorizedGradeLabel');
    if (!label) return;
    label.textContent = uncategorizedSelectedGrades.length
        ? uncategorizedSelectedGrades.map(g => g + '年級').join('、')
        : '選擇年級（可多選）';
}

// ============================================================
// 套用到已選（待分類）
// ============================================================
function applyToSelected() {
    const group = document.getElementById('group-uncategorized');
    if (!group) return;

    const selected = Array.from(group.querySelectorAll('.photo-item.selected'));
    if (selected.length === 0) {
        toast('warning', '請先選擇相片');
        return;
    }

    const type = document.querySelector('#uncatTypeBar button.is-on')?.dataset.type || '';
    if (!type) {
        toast('warning', '請先選擇老師相、全校、級相、班相或個人相');
        return;
    }

    let className = null;
    if (type === 'class' || type === 'personal') {
        if (uncategorizedSelectedClasses.length === 0) {
            toast('warning', '請選擇班別');
            return;
        }
        if (type === 'personal' && uncategorizedSelectedClasses.length !== 1) {
            toast('warning', '個人相請只選一個班別');
            return;
        }
        className = uncategorizedSelectedClasses.join(',');
    } else if (type === 'grade') {
        if (uncategorizedSelectedGrades.length === 0) {
            toast('warning', '請選擇年級');
            return;
        }
        className = uncategorizedSelectedGrades.join(',');
    }

    if (type === 'personal') {
        const typedNo = (document.getElementById('uncategorizedStudentNo')?.value || '').trim();
        selected.forEach(item => {
            const classInput = item.querySelector('.reassign-class');
            const noInput = item.querySelector('.reassign-no');
            if (classInput) classInput.value = className;
            if (noInput && typedNo) noInput.value = typedNo;
        });
        confirmPersonalItems(selected, className);
        return;
    }

    const photoIds = selected.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    saveWizardActions([{ type: type, class_name: className, photo_ids: photoIds }], function () {
        scrubPhotoIds(photoIds);
        const destKey = placeItems(selected, type, className);
        rememberConfirmed(destKey, type, className, photoIds);
        refreshGroup(destKey);
        refreshGroup('uncategorized');
        updateUncategorizedCount();
        updateProgress();
        toast('success', '已將 ' + photoIds.length + ' 張儲存為「' + getTypeLabel(type, className) + '」');
    });
}

function unconfirmUncategorized() {
    const group = document.getElementById('group-uncategorized');
    if (!group) return;
    const confirmed = Array.from(group.querySelectorAll('.photo-item.confirmed'));
    if (confirmed.length === 0) {
        toast('info', '尚未套用');
        return;
    }
    const photoIds = confirmed.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    saveWizardActions([{ type: 'reset', class_name: null, photo_ids: photoIds }], function () {
        confirmed.forEach(item => makeSelectable(item));
        scrubPhotoIds(photoIds);
        updateUncategorizedCount();
        updateProgress();
        toast('success', '已取消，可以重新選擇');
    });
}

// ============================================================
// 全部確認
// ============================================================
function confirmAll() {
    if (!confirm('確定要確認所有分組嗎？未分類的相片將保持待分類狀態。')) return;

    if (document.getElementById('group-teacher')) {
        confirmGroup('teacher', 'teacher');
    }
    document.querySelectorAll('[id^="group-class-"]').forEach(group => {
        const groupKey = group.dataset.groupKey;
        const className = groupKey.replace('class-', '');
        confirmGroup(groupKey, 'class', className);
    });

    toast('info', '已確認所有分組');
}

// ============================================================
// 更新進度
// ============================================================
function updateProgress() {
    const doneIds = new Set();
    document.querySelectorAll('.photo-item.is-done').forEach(item => {
        const id = parseInt(item.dataset.photoId, 10);
        if (id > 0) doneIds.add(id);
    });

    const confirmedCount = doneIds.size;
    const progress = totalPhotos > 0 ? Math.round((confirmedCount / totalPhotos) * 100) : 0;

    const confirmedEl = document.getElementById('confirmedCount');
    if (confirmedEl) confirmedEl.textContent = confirmedCount;
    const bar = document.getElementById('progressBar');
    if (bar) bar.style.width = progress + '%';

    const footer = document.getElementById('wizardFooterInfo');
    if (footer) {
        const pending = Math.max(totalPhotos - confirmedCount, 0);
        footer.innerHTML = pending === 0
            ? '共 <strong>' + totalPhotos + '</strong> 張，已全部確認'
            : '已確認 <strong>' + confirmedCount + '</strong> / 共 ' + totalPhotos + ' 張，尚有 ' + pending + ' 張未確認';
    }

    document.querySelectorAll('.photo-group').forEach(group => {
        const key = group.dataset.groupKey;
        const total = group.querySelectorAll('.photo-item').length;
        if (!key || total === 0) return;
        updateStatCheck(key, group.querySelectorAll('.photo-item:not(.is-done)').length === 0);
    });
}

// ============================================================
// 更新左側統計的打勾
// ============================================================
function updateStatCheck(groupKey, confirmed) {
    const stat = document.querySelector(`.group-stat[data-group="${groupKey}"]`);
    if (!stat) return;

    if (confirmed) {
        stat.classList.add('confirmed');
    } else {
        stat.classList.remove('confirmed');
    }
}

// ============================================================
// 滾動到指定分組
// ============================================================
function wizardGroups() {
    return Array.from(document.querySelectorAll('.main-content .photo-group'));
}

let wizardSortKey = '';
let wizardSortDir = 'asc';

function wizardSortStorageKey() {
    const schoolId = new URLSearchParams(window.location.search).get('school_id') || '0';
    return 'wizardSort:' + schoolId;
}

function compareWizardValue(a, b) {
    return String(a || '').localeCompare(String(b || ''), undefined, { numeric: true, sensitivity: 'base' });
}

function reorderClassGroups(dir) {
    const main = document.querySelector('.main-content');
    const anchor = document.getElementById('group-uncategorized');
    const groups = wizardGroups().filter(group => (group.dataset.groupKey || '').indexOf('class-') === 0);
    groups.sort((a, b) => compareWizardValue(
        (a.dataset.groupKey || '').replace(/^class-/, ''),
        (b.dataset.groupKey || '').replace(/^class-/, '')
    ) * dir);
    groups.forEach(group => {
        if (anchor && anchor.parentNode === main) {
            main.insertBefore(group, anchor);
        } else {
            main.appendChild(group);
        }
    });

    const sidebar = document.querySelector('.sidebar-body');
    if (!sidebar) return;
    const stats = Array.from(sidebar.querySelectorAll('.group-stat')).filter(stat => (stat.dataset.group || '').indexOf('class-') === 0);
    stats.sort((a, b) => compareWizardValue(
        (a.dataset.group || '').replace(/^class-/, ''),
        (b.dataset.group || '').replace(/^class-/, '')
    ) * dir);
    stats.forEach(stat => sidebar.appendChild(stat));
}

function applyWizardSort(key, dir) {
    const sign = dir === 'desc' ? -1 : 1;
    const attr = key === 'class' ? 'sortClass' : (key === 'no' ? 'sortNo' : 'sortName');
    document.querySelectorAll('.photo-grid').forEach(grid => {
        const items = Array.from(grid.querySelectorAll(':scope > .photo-item'));
        items.sort((a, b) => compareWizardValue(a.dataset[attr], b.dataset[attr]) * sign);
        items.forEach(item => grid.appendChild(item));
    });
    reorderClassGroups(key === 'class' ? sign : 1);
    wizardSortKey = key;
    wizardSortDir = dir === 'desc' ? 'desc' : 'asc';
    document.querySelectorAll('#wizardSort button').forEach(button => {
        const active = button.dataset.sort === key;
        button.classList.toggle('active', active);
        const label = button.dataset.label || button.textContent.replace(/ [↑↓]$/, '');
        button.dataset.label = label;
        button.textContent = active ? (label + (wizardSortDir === 'desc' ? ' ↓' : ' ↑')) : label;
    });
    try {
        sessionStorage.setItem(wizardSortStorageKey(), JSON.stringify({ key: wizardSortKey, dir: wizardSortDir }));
    } catch (err) {}
    const activeStat = document.querySelector('.group-stat.active');
    if (activeStat) showWizardStep(activeStat.dataset.group);
}

function setWizardSort(key) {
    const dir = wizardSortKey === key && wizardSortDir === 'asc' ? 'desc' : 'asc';
    applyWizardSort(key, dir);
}

function showWizardStep(groupKey) {
    const groups = wizardGroups().filter(group => group.querySelector('.photo-item') || group.dataset.groupKey === groupKey);
    wizardGroups().forEach(group => {
        group.style.display = group.dataset.groupKey === groupKey ? '' : 'none';
    });
    document.querySelectorAll('.group-stat').forEach(stat => {
        stat.classList.toggle('active', stat.dataset.group === groupKey);
    });
    const assignBar = document.querySelector('.wizard-assign');
    if (assignBar) assignBar.style.display = (groupKey === 'teacher' || groupKey === 'public') ? 'none' : '';
    const group = groupByKey(groupKey);
    const count = group ? group.querySelectorAll('.photo-item').length : 0;
    const pending = pendingItems(group).length;
    const label = group?.querySelector('.group-title .class-name-btn')?.textContent?.trim()
        || group?.querySelector('.group-title')?.childNodes?.[0]?.textContent?.trim()
        || groupKey;
    const banner = document.getElementById('wizardStepBanner');
    const visibleKeys = groups.map(item => item.dataset.groupKey);
    const index = Math.max(0, visibleKeys.indexOf(groupKey));
    if (banner) {
        banner.innerHTML = pending === 0
            ? '而家顯示（' + (index + 1) + ' / ' + Math.max(visibleKeys.length, 1) + '）：<strong>' + escapeHtml(label) + '</strong>，' + count + ' 張已全部確認。'
            : '而家顯示（' + (index + 1) + ' / ' + Math.max(visibleKeys.length, 1) + '）：<strong>' + escapeHtml(label) + '</strong>。還有 ' + pending + ' 張待確認，已確認 ' + (count - pending) + ' 張。';
    }
}

function showNextWizardStep(currentKey) {
    const keys = wizardGroups().map(group => group.dataset.groupKey);
    const start = keys.indexOf(currentKey);
    for (let i = start + 1; i < keys.length; i++) {
        const group = groupByKey(keys[i]);
        if (pendingItems(group).length > 0) {
            showWizardStep(keys[i]);
            return;
        }
    }
    for (let i = 0; i < keys.length; i++) {
        const group = groupByKey(keys[i]);
        if (pendingItems(group).length > 0) {
            showWizardStep(keys[i]);
            return;
        }
    }
    const banner = document.getElementById('wizardStepBanner');
    if (banner) banner.textContent = '這批相片已全部確認。';
}

function scrollToGroup(groupKey) {
    const group = document.getElementById('group-' + groupKey);
    if (!group) return;
    showWizardStep(groupKey);
    group.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ============================================================
// 取得類型標籤
// ============================================================
function getTypeLabel(type, className = null) {
    switch (type) {
        case 'teacher': return '老師相';
        case 'public': return '全校相片';
        case 'class':
            if (className && className.includes(',')) {
                const classes = className.split(',').map(c => c.trim()).filter(c => c);
                return `班相 (${classes.length} 個班級：${classes.join('、')})`;
            }
            return `班相 ${className || ''}`;
        case 'grade':
            return `級相 ${String(className || '').replace(/,/g, '、')}`;
        case 'keep_personal':
            return '個人相';
        default: return '未分類';
    }
}

// ============================================================
// 提交向導
// ============================================================
function submitWizard() {
    const actions = [];

    Object.keys(confirmedGroups).forEach(groupKey => {
        const group = confirmedGroups[groupKey];
        if (group.photoIds.length === 0) return;

        actions.push({
            type: group.type,
            class_name: group.className,
            photo_ids: group.photoIds
        });
    });

    if (actions.length === 0) {
        toast('warning', '⚠️ 還沒有確認任何分組');
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 儲存中...';

    const formData = new FormData();
    formData.append('actions', JSON.stringify(actions));
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url("admin/photos/wizard-submit") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
		if (data.success) {
			toast('success', data.message);
			
			// ✅ 保留當前學校
			const schoolId = <?= json_encode($selected_school ?? 0) ?>;
			const targetUrl = schoolId
				? '<?= base_url("admin/photos") ?>?school_id=' + schoolId
				: '<?= base_url("admin/photos") ?>';
			
			setTimeout(() => {
				window.location.href = targetUrl;
			}, 1500);
		} else {
            toast('error', data.message || '儲存失敗');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> 完成並儲存';
        }
    })
    .catch(err => {
        console.error(err);
        toast('error', '網路錯誤，請稍後再試');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> 完成並儲存';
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
// ✅ 班級多選 Modal（通用）
// ============================================================
function openClassPicker(className) {
    uncategorizedPickerMode = false;
    currentPickerClassName = className;
    pickerSelectedClasses = [];

    // 更新 Modal 標題
    document.getElementById('pickerTitle').textContent = '選擇班級（可多選）';

    // 解析現有班級（逗號分隔）
    if (className && className.includes(',')) {
        pickerSelectedClasses = className.split(',').map(c => c.trim()).filter(c => c);
    } else if (className) {
        pickerSelectedClasses = [className];
    }

    renderPickerGrid();
    renderPickerGrades();
    updatePickerSummary();

    document.getElementById('classPickerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeClassPicker() {
    document.getElementById('classPickerModal').classList.remove('show');
    document.body.style.overflow = '';
    currentPickerClassName = null;
    pickerSelectedClasses = [];
    uncategorizedPickerMode = false;
    pickerMove = null;
}

function openMoveClassPicker(groupKey, items, preset) {
    pickerMove = { groupKey: groupKey, items: items };
    uncategorizedPickerMode = false;
    currentPickerClassName = '__move__';
    pickerSelectedClasses = String(preset || '').split(',').map(c => c.trim().toUpperCase()).filter(Boolean);
    document.getElementById('pickerTitle').textContent = '選擇班別（可多選）';
    renderPickerGrid();
    renderPickerGrades();
    updatePickerSummary();
    document.getElementById('classPickerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function openMoveGradePicker(groupKey, items, preset) {
    gradePickerMove = { groupKey: groupKey, items: items };
    gradePickerForUncategorized = false;
    renderGradePicker(preset);
    document.getElementById('gradePickerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function openUncategorizedGradePicker() {
    gradePickerMove = null;
    gradePickerForUncategorized = true;
    renderGradePicker(uncategorizedSelectedGrades.join(','));
    document.getElementById('gradePickerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function renderGradePicker(preset) {
    const selected = String(preset || '').split(',').map(s => s.trim().toUpperCase()).filter(Boolean);
    const grid = document.getElementById('gradePickerGrid');
    if (!grid) return;
    if (!GRADE_OPTIONS.length) {
        grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:24px;color:#94a3b8;">沒有可用年級</div>';
        return;
    }
    grid.innerHTML = GRADE_OPTIONS.map(grade => {
        const token = String(grade).toUpperCase();
        const on = selected.indexOf(token) !== -1;
        return '<label class="picker-item' + (on ? ' selected' : '') + '">'
            + '<input type="checkbox" class="wizard-grade-check" value="' + token + '"' + (on ? ' checked' : '') + '>'
            + '<span>' + token + '年級</span></label>';
    }).join('');
}

function closeGradePicker() {
    document.getElementById('gradePickerModal').classList.remove('show');
    document.body.style.overflow = '';
    gradePickerMove = null;
    gradePickerForUncategorized = false;
}

function applyGradePicker() {
    const picked = Array.from(document.querySelectorAll('#gradePickerGrid .wizard-grade-check:checked')).map(el => el.value);
    if (picked.length === 0) {
        toast('warning', '請至少選擇一個年級');
        return;
    }
    if (gradePickerForUncategorized) {
        uncategorizedSelectedGrades = picked;
        updateUncategorizedGradeBtn();
        closeGradePicker();
        return;
    }
    const move = gradePickerMove;
    if (!move) return;
    const photoIds = move.items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
    closeGradePicker();
    if (photoIds.length === 0) return;
    persistClassification(move.groupKey, 'grade', picked.join(','), photoIds, move.items);
}

function renderPickerGrid() {
    const grid = document.getElementById('pickerGrid');
    const classes = CLASS_OPTIONS;

    if (classes.length === 0) {
        grid.innerHTML = `
            <div style="grid-column: 1/-1; text-align:center; padding:30px; color:#94a3b8;">
                <i class="fas fa-info-circle"></i> 沒有可用班級
            </div>
        `;
        return;
    }

    let html = '';
    classes.forEach(cls => {
        const isSelected = pickerSelectedClasses.includes(cls);
        html += `
            <label class="picker-item ${isSelected ? 'selected' : ''}" data-class="${cls}">
                <input type="checkbox" value="${cls}" 
                       ${isSelected ? 'checked' : ''}
                       onchange="togglePickerClass('${cls}', this.checked)">
                <span>${cls}</span>
            </label>
        `;
    });
    grid.innerHTML = html;
}

function renderPickerGrades() {
    const grades = new Set();
    CLASS_OPTIONS.forEach(cls => {
        const match = cls.match(/^([A-Z]?\d+)/);
        if (match) grades.add(match[1]);
    });

    const container = document.getElementById('pickerGrades');
    if (grades.size === 0) {
        container.innerHTML = '';
        return;
    }

    let html = '<span style="font-size:12px; color:#64748b; align-self:center; margin-right:6px;">快速選取：</span>';
    Array.from(grades).sort().forEach(grade => {
        html += `<button type="button" onclick="pickerSelectGrade('${grade}')">${grade}</button>`;
    });
    container.innerHTML = html;
}

function togglePickerClass(cls, checked) {
    if (checked) {
        if (!pickerSelectedClasses.includes(cls)) {
            pickerSelectedClasses.push(cls);
        }
    } else {
        pickerSelectedClasses = pickerSelectedClasses.filter(c => c !== cls);
    }

    const item = document.querySelector(`.picker-item[data-class="${cls}"]`);
    if (item) item.classList.toggle('selected', checked);

    updatePickerSummary();
}

function pickerSelectAll() {
    pickerSelectedClasses = [...CLASS_OPTIONS];
    renderPickerGrid();
    updatePickerSummary();
}

function pickerClearAll() {
    pickerSelectedClasses = [];
    renderPickerGrid();
    updatePickerSummary();
}

function pickerInvert() {
    pickerSelectedClasses = CLASS_OPTIONS.filter(c => !pickerSelectedClasses.includes(c));
    renderPickerGrid();
    updatePickerSummary();
}

function pickerSelectGrade(grade) {
    const gradeClasses = CLASS_OPTIONS.filter(cls => {
        const match = cls.match(/^([A-Z]?\d+)/);
        return match && match[1] === grade;
    });

    const allSelected = gradeClasses.every(cls => pickerSelectedClasses.includes(cls));

    if (allSelected) {
        pickerSelectedClasses = pickerSelectedClasses.filter(c => !gradeClasses.includes(c));
    } else {
        gradeClasses.forEach(cls => {
            if (!pickerSelectedClasses.includes(cls)) {
                pickerSelectedClasses.push(cls);
            }
        });
    }

    document.querySelectorAll('.picker-grades button').forEach(btn => {
        if (btn.textContent.trim() === grade) {
            btn.classList.toggle('active', !allSelected);
        }
    });

    renderPickerGrid();
    updatePickerSummary();
}

function updatePickerSummary() {
    document.getElementById('pickerCount').textContent = pickerSelectedClasses.length;
    document.getElementById('pickerSelectedList').textContent = 
        pickerSelectedClasses.length > 0 ? pickerSelectedClasses.join('、') : '（未選擇）';
}

// ✅ 套用班級選擇（通用）
async function applyClassPicker() {
    if (!currentPickerClassName) {
        toast('error', '未選擇要修改的班級');
        return;
    }

    // ============================================================
    // ✅ 待分類模式
    // ============================================================
    if (uncategorizedPickerMode) {
        uncategorizedSelectedClasses = [...pickerSelectedClasses];
        updateUncategorizedClassBtn();
        closeClassPicker();
        return;
    }

    if (pickerMove) {
        if (pickerSelectedClasses.length === 0) {
            toast('warning', '請至少選擇一個班別');
            return;
        }
        const move = pickerMove;
        const names = pickerSelectedClasses.join(',');
        const photoIds = move.items.map(item => parseInt(item.dataset.photoId, 10)).filter(id => id > 0);
        closeClassPicker();
        if (photoIds.length === 0) return;
        persistClassification(move.groupKey, 'class', names, photoIds, move.items);
        return;
    }

    // ============================================================
    // ✅ 班相群組模式
    // ============================================================
    if (pickerSelectedClasses.length === 0) {
        if (!confirm('未選擇任何班級，確定要清空？')) return;
    }

    const oldClassName = currentPickerClassName;
    const newClassNames = pickerSelectedClasses.join(',');

    const group = document.getElementById('group-class-' + oldClassName);
    if (!group) {
        toast('error', '找不到該班級區塊');
        return;
    }

    const photoIds = Array.from(group.querySelectorAll('[data-photo-id]'))
                          .map(el => parseInt(el.dataset.photoId));

    if (photoIds.length === 0) {
        toast('warning', '此班別沒有相片');
        return;
    }

    const btn = document.getElementById('pickerConfirmBtn');
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 處理中...';

    const formData = new FormData();
    photoIds.forEach(id => formData.append('photo_ids[]', id));
    formData.append('class_names', newClassNames);
    formData.append('mode', 'replace');
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    try {
        const res = await fetch('<?= base_url("admin/photos/bulk-update-class") ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const data = await res.json();

        if (data.success) {
            toast('success', `已將 ${photoIds.length} 張相片的班級改為「${newClassNames}」`);
            closeClassPicker();
            setTimeout(() => location.reload(), 1000);
        } else {
            toast('error', data.message || '更新失敗');
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    } catch (err) {
        console.error(err);
        toast('error', '網路錯誤，請稍後再試');
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    }
}

// ✅ 點擊 Modal 外部關閉
document.getElementById('classPickerModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeClassPicker();
});
document.getElementById('gradePickerModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeGradePicker();
});

// ============================================================
// 初始化
// ============================================================
updateProgress();
updateUncategorizedCount();
updateUncategorizedClassBtn();
updateUncategorizedGradeBtn();
try {
    const savedSort = JSON.parse(sessionStorage.getItem(wizardSortStorageKey()) || 'null');
    if (savedSort && ['class', 'no', 'name'].indexOf(savedSort.key) !== -1) {
        applyWizardSort(savedSort.key, savedSort.dir === 'desc' ? 'desc' : 'asc');
    }
} catch (err) {}
const firstWizardGroup = wizardGroups().find(group => group.dataset.groupKey.indexOf('class-') === 0 && pendingItems(group).length > 0)
    || wizardGroups().find(group => pendingItems(group).length > 0)
    || wizardGroups().find(group => group.querySelector('.photo-item'));
if (firstWizardGroup) showWizardStep(firstWizardGroup.dataset.groupKey);
console.log('✅ 分班向導已初始化');
console.log('   班別選項：', CLASS_OPTIONS);
</script>
<?= $this->endSection() ?>