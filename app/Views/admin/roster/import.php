<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .import-container {
        max-width: 900px;
        margin: 0 auto;
    }

    /* ============================================================
       學校標籤
    ============================================================ */
    .school-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #e88a2a, #d4741a);
        color: #fff;
        padding: 12px 28px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.3);
        margin-bottom: 20px;
    }
    .school-badge i {
        font-size: 18px;
    }
    .school-badge .code {
        opacity: 0.85;
        font-size: 13px;
        font-weight: 400;
    }

    /* ============================================================
       提示框
    ============================================================ */
    .hint-box {
        background: #e7f5ff;
        border-left: 4px solid #339af0;
        padding: 14px 18px;
        border-radius: 8px;
        font-size: 13px;
        color: #1971c2;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .hint-box i {
        margin-right: 6px;
    }
    .hint-box strong {
        color: #0c4a6e;
    }

    /* ============================================================
       拖曳區
    ============================================================ */
    .drop-zone {
        border: 3px dashed #dee2e6;
        border-radius: 16px;
        padding: 60px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fafbfc;
        margin-bottom: 20px;
        position: relative;
    }
    .drop-zone:hover {
        border-color: #e88a2a;
        background: #fff8f0;
        transform: translateY(-2px);
    }
    .drop-zone.dragover {
        border-color: #e88a2a;
        background: rgba(232, 138, 42, 0.08);
        transform: scale(1.01);
        box-shadow: 0 8px 24px rgba(232, 138, 42, 0.15);
    }
    .drop-zone.has-file {
        border-color: #28a745;
        background: #f0fff4;
        border-style: solid;
        padding: 40px 20px;
    }
    .drop-zone .icon {
        font-size: 64px;
        color: #ccc;
        display: block;
        margin-bottom: 16px;
        transition: all 0.3s ease;
    }
    .drop-zone.has-file .icon {
        color: #28a745;
    }
    .drop-zone .title {
        font-size: 18px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    .drop-zone .hint {
        font-size: 14px;
        color: #999;
    }

    /* ============================================================
       檔案卡片
    ============================================================ */
    .file-card {
        background: #fff;
        border: 2px solid #28a745;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        animation: slideDown 0.3s ease;
    }
    .file-card .file-icon {
        font-size: 36px;
        color: #28a745;
        flex-shrink: 0;
    }
    .file-card .file-info {
        flex: 1;
        min-width: 0;
    }
    .file-card .file-name {
        font-weight: 600;
        font-size: 15px;
        color: #1a1a2e;
        word-break: break-all;
    }
    .file-card .file-meta {
        font-size: 13px;
        color: #999;
        margin-top: 2px;
    }
    .file-card .btn-remove {
        background: none;
        border: none;
        color: #dc3545;
        font-size: 24px;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .file-card .btn-remove:hover {
        background: #fee;
    }

    /* ============================================================
       載入中
    ============================================================ */
    .loading-state {
        text-align: center;
        padding: 40px 20px;
        display: none;
    }
    .loading-state.show {
        display: block;
    }
    .loading-state .spinner {
        display: inline-block;
        width: 48px;
        height: 48px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #e88a2a;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 16px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* ============================================================
       錯誤訊息
    ============================================================ */
    .error-box {
        background: #fff5f5;
        border: 2px solid #fc8181;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 20px;
        display: none;
        animation: slideDown 0.3s ease;
    }
    .error-box.show {
        display: block;
    }
    .error-box.warning {
        background: #fffbeb;
        border-color: #fcd34d;
    }
    .error-box.warning .error-title {
        color: #b45309;
    }
    .error-box.warning .error-title i {
        color: #f59e0b;
    }
    .error-box.warning .error-list li {
        color: #78350f;
        border-bottom-color: #fde68a;
    }
    .error-box.warning .error-list li i {
        color: #f59e0b;
    }
    .error-box .error-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #c53030;
        margin-bottom: 12px;
    }
    .error-box .error-title i {
        font-size: 22px;
    }
    .error-box .error-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .error-box .error-list li {
        padding: 8px 0;
        border-bottom: 1px solid #fed7d7;
        color: #742a2a;
        font-size: 14px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }
    .error-box .error-list li:last-child {
        border-bottom: none;
    }
    .error-box .error-list li i {
        color: #fc8181;
        margin-top: 3px;
        flex-shrink: 0;
    }

    /* ============================================================
       預覽區
    ============================================================ */
    .preview-section {
        display: none;
        margin-bottom: 20px;
    }
    .preview-section.show {
        display: block;
        animation: slideDown 0.3s ease;
    }
    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .preview-header .title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
    }
    .preview-header .count {
        background: #e88a2a;
        color: #fff;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    .preview-table-wrap {
        max-height: 400px;
        overflow: auto;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        background: #fff;
    }
    .preview-table {
        width: 100%;
        font-size: 13px;
        margin-bottom: 0;
        border-collapse: collapse;
    }
    .preview-table th {
        background: #f8f9fa;
        padding: 10px 14px;
        text-align: left;
        font-weight: 600;
        color: #495057;
        position: sticky;
        top: 0;
        z-index: 10;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
    }
    .preview-table td {
        padding: 8px 14px;
        border-bottom: 1px solid #f1f3f5;
    }
    .preview-table tr:hover {
        background: #f8f9fa;
    }
    .preview-table .auto-pin {
        color: #999;
        font-style: italic;
        font-size: 12px;
    }
    .preview-table .teacher-badge {
        background: #ffc107;
        color: #333;
        padding: 1px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
    }

    /* ============================================================
       操作按鈕
    ============================================================ */
    .action-bar {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 24px;
        flex-wrap: wrap;
    }
    .btn-import {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        border: none;
        padding: 16px 48px;
        border-radius: 12px;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(40, 167, 69, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: inherit;
    }
    .btn-import:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(40, 167, 69, 0.4);
    }
    .btn-import:disabled {
        background: #ccc;
        cursor: not-allowed;
        box-shadow: none;
        opacity: 0.6;
    }
    .btn-cancel {
        background: #fff;
        color: #666;
        border: 2px solid #dee2e6;
        padding: 16px 32px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: inherit;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-cancel:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
        color: #333;
        text-decoration: none;
    }

    /* ============================================================
       成功畫面
    ============================================================ */
    .success-screen {
        text-align: center;
        padding: 60px 20px;
    }
    .success-screen .success-icon {
        font-size: 80px;
        color: #28a745;
        margin-bottom: 20px;
        animation: bounceIn 0.5s ease;
    }
    .success-screen h2 {
        color: #1a1a2e;
        margin-bottom: 10px;
        font-size: 28px;
    }
    .success-screen p {
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
    }
    .success-screen .success-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .success-screen .warnings {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 14px 20px;
        margin: 20px auto;
        max-width: 600px;
        text-align: left;
        font-size: 13px;
        color: #78350f;
    }
    .success-screen .warnings ul {
        margin: 8px 0 0 0;
        padding-left: 20px;
    }
    .success-screen .warnings li {
        margin: 4px 0;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounceIn {
        0% { transform: scale(0.5); opacity: 0; }
        60% { transform: scale(1.1); }
        100% { transform: scale(1); opacity: 1; }
    }

    /* ============================================================
       響應式
    ============================================================ */
    @media (max-width: 768px) {
        .drop-zone {
            padding: 40px 16px;
        }
        .drop-zone .icon {
            font-size: 48px;
        }
        .drop-zone .title {
            font-size: 16px;
        }
        .file-card {
            padding: 12px 14px;
            gap: 10px;
        }
        .file-card .file-icon {
            font-size: 28px;
        }
        .btn-import {
            padding: 14px 32px;
            font-size: 15px;
            width: 100%;
            justify-content: center;
        }
        .btn-cancel {
            padding: 14px 24px;
            font-size: 14px;
            width: 100%;
            justify-content: center;
        }
        .action-bar {
            flex-direction: column;
        }
        .success-screen h2 {
            font-size: 22px;
        }
        .success-screen .success-icon {
            font-size: 60px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<?php
// ✅ 如果沒有學校，顯示提示頁面
if (!$selected_school):
?>
    <div class="admin-card">
        <div class="card-title">
            <i class="fas fa-file-import" style="color:#e88a2a;"></i> 匯入名冊
            <a href="<?= base_url('admin/roster') ?>" class="btn btn-sm btn-outline-secondary ms-auto">
                <i class="fas fa-arrow-left"></i> 返回名冊
            </a>
        </div>
        <div style="text-align:center; padding:80px 20px;">
            <i class="fas fa-school" style="font-size:80px; color:#dee2e6; margin-bottom:24px;"></i>
            <h2 style="color:#1a1a2e; margin-bottom:12px;">請先選擇學校</h2>
            <p style="font-size:16px; color:#666; margin-bottom:32px;">
                匯入名冊前，請先返回名冊頁面選擇要匯入的學校。
            </p>
            <a href="<?= base_url('admin/roster') ?>" class="btn-import" style="text-decoration:none;">
                <i class="fas fa-arrow-left"></i> 返回名冊選擇學校
            </a>
        </div>
    </div>
<?php else: ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-file-import" style="color:#e88a2a;"></i> 匯入名冊
        <a href="<?= base_url('admin/roster?school_id=' . $selected_school_id) ?>" 
           class="btn btn-sm btn-outline-secondary ms-auto">
            <i class="fas fa-arrow-left"></i> 返回名冊
        </a>
    </div>

    <div class="import-container" id="importContainer">

        <!-- ============================================================
             學校標籤
        ============================================================ -->
        <div class="school-badge">
            <i class="fas fa-school"></i>
            <?= esc($selected_school['name']) ?>
            <span class="code">(<?= esc($selected_school['code']) ?>)</span>
        </div>

        <!-- ============================================================
             說明提示
        ============================================================ -->
        <div class="hint-box">
            <i class="fas fa-lightbulb"></i>
            <strong>支援格式：</strong>Excel (.xlsx, .xls) 或 CSV (.csv)。<br>
            <strong>必填欄位：</strong>班別、姓名。<br>
            <strong>選填欄位：</strong>班號、學生編號、PIN 碼、職稱。<br>
            <i class="fas fa-info-circle"></i>
            系統會自動偵測表頭，並以「學校 + 帳號」或「學校 + 班別 + 姓名」判斷是否為同一位學生。
        </div>

        <!-- ============================================================
             下載範本
        ============================================================ -->
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:20px; flex-wrap:wrap;">
            <a href="<?= base_url('admin/roster/download-template') ?>" class="btn btn-success btn-sm">
                <i class="fas fa-download"></i> 下載簡化範本
            </a>
            <span style="font-size:13px; color:#999;">
                <i class="fas fa-info-circle"></i>
                範本包含「班別、班號、姓名、學生編號」四個欄位
            </span>
        </div>

        <!-- ============================================================
             拖曳區
        ============================================================ -->
        <div class="drop-zone" id="dropZone">
            <i class="fas fa-cloud-upload-alt icon" id="dropIcon"></i>
            <div class="title" id="dropTitle">拖曳檔案到這裡，或點擊選擇</div>
            <div class="hint" id="dropHint">支援 .xlsx / .xls / .csv，最大 5MB</div>
            <input type="file" id="fileInput" accept=".xlsx,.xls,.csv" style="display:none;">
        </div>

        <!-- ============================================================
             檔案卡片
        ============================================================ -->
        <div class="file-card" id="fileCard" style="display:none;">
            <i class="fas fa-file-excel file-icon"></i>
            <div class="file-info">
                <div class="file-name" id="fileName">-</div>
                <div class="file-meta" id="fileMeta">-</div>
            </div>
            <button type="button" class="btn-remove" id="btnRemove" title="移除檔案">
                <i class="fas fa-times-circle"></i>
            </button>
        </div>

        <!-- ============================================================
             載入中
        ============================================================ -->
        <div class="loading-state" id="loadingState">
            <div class="spinner"></div>
            <div style="color:#666;">正在解析檔案，請稍候...</div>
        </div>

        <!-- ============================================================
             錯誤 / 警告
        ============================================================ -->
        <div class="error-box" id="errorBox">
            <div class="error-title">
                <i class="fas fa-exclamation-circle"></i>
                <span id="errorTitle">解析失敗</span>
            </div>
            <ul class="error-list" id="errorList"></ul>
        </div>

        <!-- ============================================================
             預覽區
        ============================================================ -->
        <div class="preview-section" id="previewSection">
            <div class="preview-header">
                <div class="title">
                    <i class="fas fa-check-circle" style="color:#28a745;"></i>
                    解析成功，請確認資料
                </div>
                <div class="count" id="previewCount">0 筆</div>
            </div>
            <div class="preview-table-wrap">
                <table class="preview-table">
                    <thead id="previewHead"></thead>
                    <tbody id="previewBody"></tbody>
                </table>
            </div>
        </div>

        <!-- ============================================================
             操作按鈕
        ============================================================ -->
        <div class="action-bar">
            <button type="button" class="btn-import" id="btnImport" disabled>
                <i class="fas fa-upload"></i>
                <span id="btnImportText">請先選擇檔案</span>
            </button>
            <a href="<?= base_url('admin/roster?school_id=' . $selected_school_id) ?>" class="btn-cancel">
                <i class="fas fa-times"></i> 取消
            </a>
        </div>

    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 設定
// ============================================================
const SCHOOL_ID   = <?= json_encode($selected_school_id) ?>;
const PARSE_URL   = '<?= base_url("admin/roster/parse-preview") ?>';
const IMPORT_URL  = '<?= base_url("admin/roster/import-submit") ?>';
const ROSTER_URL  = '<?= base_url("admin/roster") ?>';
const CSRF_NAME   = '<?= csrf_token() ?>';
const CSRF_HASH   = '<?= csrf_hash() ?>';

// ============================================================
// DOM 元素
// ============================================================
const dropZone      = document.getElementById('dropZone');
const dropIcon      = document.getElementById('dropIcon');
const dropTitle     = document.getElementById('dropTitle');
const dropHint      = document.getElementById('dropHint');
const fileInput     = document.getElementById('fileInput');
const fileCard      = document.getElementById('fileCard');
const fileName      = document.getElementById('fileName');
const fileMeta      = document.getElementById('fileMeta');
const btnRemove     = document.getElementById('btnRemove');
const loadingState  = document.getElementById('loadingState');
const errorBox      = document.getElementById('errorBox');
const errorTitle    = document.getElementById('errorTitle');
const errorList     = document.getElementById('errorList');
const previewSection= document.getElementById('previewSection');
const previewHead   = document.getElementById('previewHead');
const previewBody   = document.getElementById('previewBody');
const previewCount  = document.getElementById('previewCount');
const btnImport     = document.getElementById('btnImport');
const btnImportText = document.getElementById('btnImportText');

let currentFile = null;
let parsedData  = null;

// ============================================================
// 事件綁定
// ============================================================
if (dropZone) {
    dropZone.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) handleFile(e.target.files[0]);
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) handleFile(e.dataTransfer.files[0]);
    });

    btnRemove.addEventListener('click', resetAll);
    btnImport.addEventListener('click', doImport);
}

// ============================================================
// 通用 JSON fetch（避免 "Unexpected token '<'"）
// ============================================================
async function fetchJSON(url, formData) {
    const res = await fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });

    const contentType = res.headers.get('content-type') || '';

    // ✅ 如果回傳的不是 JSON，顯示原始錯誤
    if (!contentType.includes('application/json')) {
        const text = await res.text();
        console.error('非 JSON 回應 (HTTP ' + res.status + '):', text);
        throw new Error(
            '伺服器回傳非 JSON 格式（HTTP ' + res.status + '）。\n' +
            '請查看 writable/logs/ 中的錯誤記錄。\n' +
            '回應開頭：' + text.substring(0, 200)
        );
    }

    return res.json();
}

// ============================================================
// 處理檔案
// ============================================================
function handleFile(file) {
    // 檢查副檔名
    const ext = '.' + file.name.split('.').pop().toLowerCase();
    if (!['.xlsx', '.xls', '.csv'].includes(ext)) {
        showError('檔案格式錯誤', ['只支援 .xlsx、.xls、.csv 格式，您上傳的是 ' + ext]);
        return;
    }

    // 檢查大小
    if (file.size > 5 * 1024 * 1024) {
        showError('檔案過大', ['檔案大小 ' + (file.size / 1024 / 1024).toFixed(2) + ' MB，超過 5MB 限制']);
        return;
    }

    currentFile = file;
    parsedData = null;

    // 更新 UI
    fileName.textContent = file.name;
    fileMeta.textContent = (file.size / 1024).toFixed(1) + ' KB';
    fileCard.style.display = 'flex';
    dropZone.classList.add('has-file');
    dropIcon.className = 'fas fa-check-circle icon';
    dropTitle.textContent = '檔案已選擇';
    dropHint.textContent = '正在解析...';

    // 呼叫後端解析
    parseFile(file);
}

// ============================================================
// 呼叫後端解析 API
// ============================================================
function parseFile(file) {
    hideError();
    previewSection.classList.remove('show');
    loadingState.classList.add('show');
    btnImport.disabled = true;
    btnImportText.textContent = '解析中...';

    const formData = new FormData();
    formData.append('excel_file', file);
    formData.append('school_id', SCHOOL_ID);
    formData.append(CSRF_NAME, CSRF_HASH);

    fetchJSON(PARSE_URL, formData)
        .then(data => {
            loadingState.classList.remove('show');

            if (!data.success) {
                showError('解析失敗', [data.message]);
                dropHint.textContent = '請重新選擇檔案';
                dropIcon.className = 'fas fa-exclamation-triangle icon';
                dropIcon.style.color = '#dc3545';
                return;
            }

            // ✅ 儲存解析結果
            parsedData = data.data;

            // ✅ 顯示預覽
            renderPreview(data.data.rows);
            previewCount.textContent = data.data.count + ' 筆';
            previewSection.classList.add('show');

            // ✅ 顯示重複帳號警告（如果有）
            if (data.data.duplicates && data.data.duplicates.length > 0) {
                showWarning('發現重複帳號', data.data.duplicates);
            }

            // ✅ 匯入按鈕變明顯
            btnImport.disabled = false;
            btnImportText.textContent = `確認匯入 ${data.data.count} 筆資料`;
            dropHint.textContent = '✅ 解析成功，請確認下方資料';
            dropIcon.style.color = '#28a745';

            // 滾動到預覽區
            setTimeout(() => {
                previewSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 200);
        })
        .catch(err => {
            loadingState.classList.remove('show');
            showError('解析失敗', [
                '無法解析伺服器回應',
                err.message
            ]);
            dropHint.textContent = '請重新選擇檔案';
            console.error('Parse error:', err);
        });
}

// ============================================================
// 渲染預覽表格
// ============================================================
function renderPreview(rows) {
    if (!rows || rows.length === 0) return;

    const headers = [
        { key: 'class',        label: '班別' },
        { key: 'student_no',   label: '班號' },
        { key: 'name',         label: '姓名' },
        { key: 'account',      label: '學生編號' },
        { key: 'pin_code',     label: 'PIN 碼' },
        { key: 'teacher_role', label: '職稱' },
    ];

    // 表頭
    previewHead.innerHTML = '<tr>' +
        '<th style="width:50px;">#</th>' +
        headers.map(h => `<th>${h.label}</th>`).join('') +
        '</tr>';

    // 內容（最多 50 筆）
    const maxRows = Math.min(rows.length, 50);
    let html = '';

    for (let i = 0; i < maxRows; i++) {
        const row = rows[i];
        html += '<tr>';
        html += `<td><strong>${i + 1}</strong></td>`;
        headers.forEach(h => {
            let val = row[h.key] || '';

            if (h.key === 'pin_code' && !val) {
                val = '<span class="auto-pin">自動生成</span>';
            } else if (h.key === 'teacher_role' && val) {
                val = `<span class="teacher-badge">${escapeHtml(val)}</span>`;
            } else {
                val = escapeHtml(val);
            }

            html += `<td>${val}</td>`;
        });
        html += '</tr>';
    }

    if (rows.length > maxRows) {
        html += `<tr><td colspan="${headers.length + 1}" style="text-align:center; color:#999; padding:12px; font-style:italic;">
            ... 還有 ${rows.length - maxRows} 筆資料
        </td></tr>`;
    }

    previewBody.innerHTML = html;
}

// ============================================================
// 執行匯入
// ============================================================
function doImport() {
    if (!currentFile || !SCHOOL_ID) {
        showError('無法匯入', ['請先選擇檔案']);
        return;
    }

    if (!confirm(`確定要匯入 ${parsedData?.count || ''} 筆資料嗎？`)) return;

    btnImport.disabled = true;
    btnImportText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 匯入中...';

    const formData = new FormData();
    formData.append('excel_file', currentFile);
    formData.append('school_id', SCHOOL_ID);
    formData.append(CSRF_NAME, CSRF_HASH);

    fetchJSON(IMPORT_URL, formData)
        .then(data => {
            if (data.success) {
                showSuccess(data.message, data.data);
            } else {
                showError('匯入失敗', [data.message]);
                btnImport.disabled = false;
                btnImportText.textContent = '重新匯入';
            }
        })
        .catch(err => {
            showError('匯入失敗', [
                '無法解析伺服器回應',
                err.message
            ]);
            btnImport.disabled = false;
            btnImportText.textContent = '重新匯入';
            console.error('Import error:', err);
        });
}

// ============================================================
// 顯示錯誤
// ============================================================
function showError(title, messages) {
    errorBox.classList.remove('warning');
    errorTitle.textContent = title;

    errorList.innerHTML = messages.map(m =>
        `<li><i class="fas fa-times-circle"></i><span>${escapeHtml(m)}</span></li>`
    ).join('');

    errorBox.classList.add('show');
    errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ============================================================
// 顯示警告（黃色）
// ============================================================
function showWarning(title, messages) {
    errorBox.classList.add('warning');
    errorTitle.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + escapeHtml(title);

    errorList.innerHTML = messages.map(m =>
        `<li><i class="fas fa-exclamation-triangle"></i><span>${escapeHtml(m)}</span></li>`
    ).join('');

    errorBox.classList.add('show');
}

function hideError() {
    errorBox.classList.remove('show');
    errorBox.classList.remove('warning');
}

// ============================================================
// 顯示成功
// ============================================================
function showSuccess(message, data) {
    const container = document.getElementById('importContainer');

    // 組合警告（如果有）
    let warningsHtml = '';
    if (data.errors && data.errors.length > 0) {
        warningsHtml = `
            <div class="warnings">
                <strong><i class="fas fa-exclamation-triangle"></i> 匯入過程中有 ${data.errors.length} 個警告：</strong>
                <ul>
                    ${data.errors.slice(0, 10).map(e => `<li>${escapeHtml(e)}</li>`).join('')}
                    ${data.errors.length > 10 ? `<li>... 還有 ${data.errors.length - 10} 個</li>` : ''}
                </ul>
            </div>
        `;
    }

    let updatedHtml = '';
    const updatedItems = (data.updated_items || []).slice(0, 80);
    if (updatedItems.length > 0) {
        updatedHtml = `
            <div class="warnings">
                <strong><i class="fas fa-user-edit"></i> 已更新 ${data.updated_items.length} 筆：</strong>
                <ul>
                    ${updatedItems.map(e => `<li>${escapeHtml(e)}</li>`).join('')}
                    ${data.updated_items.length > 80 ? `<li>... 還有 ${data.updated_items.length - 80} 筆</li>` : ''}
                </ul>
            </div>
        `;
    }

    container.innerHTML = `
        <div class="success-screen">
            <i class="fas fa-check-circle success-icon"></i>
            <h2>匯入完成！</h2>
            <p>${escapeHtml(message)}</p>
            ${updatedHtml}
            ${warningsHtml}
            <div class="success-actions">
                <a href="${ROSTER_URL}?school_id=${SCHOOL_ID}" class="btn-import" style="text-decoration:none;">
                    <i class="fas fa-users"></i> 查看名冊
                </a>
                <button type="button" class="btn-cancel" onclick="location.reload()">
                    <i class="fas fa-file-import"></i> 繼續匯入
                </button>
            </div>
        </div>
    `;

    // 滾動到頂部
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ============================================================
// 重置
// ============================================================
function resetAll() {
    currentFile = null;
    parsedData = null;
    fileInput.value = '';
    fileCard.style.display = 'none';
    previewSection.classList.remove('show');
    hideError();
    dropZone.classList.remove('has-file');
    dropIcon.className = 'fas fa-cloud-upload-alt icon';
    dropIcon.style.color = '';
    dropTitle.textContent = '拖曳檔案到這裡，或點擊選擇';
    dropHint.textContent = '支援 .xlsx / .xls / .csv，最大 5MB';
    btnImport.disabled = true;
    btnImportText.textContent = '請先選擇檔案';
}

// ============================================================
// HTML 轉義
// ============================================================
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ============================================================
// 初始化
// ============================================================
console.log('✅ 匯入名冊頁面已初始化');
console.log('   學校 ID:', SCHOOL_ID);
console.log('   解析 API:', PARSE_URL);
console.log('   匯入 API:', IMPORT_URL);
</script>
<?= $this->endSection() ?>