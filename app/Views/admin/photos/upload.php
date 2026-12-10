<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       上傳進度
    ============================================================ */
    .upload-progress-panel {
        display: none;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
    }
    .upload-progress-panel.show {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    .upload-progress-panel .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .upload-progress-panel .progress-header .title {
        font-weight: 700;
        font-size: 16px;
        color: #1a1a2e;
    }
    .upload-progress-panel .progress-header .percent {
        font-weight: 700;
        font-size: 20px;
        color: #e88a2a;
    }
    .upload-progress-panel .progress-bar-bg {
        background: #e2e8f0;
        height: 14px;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .upload-progress-panel .progress-bar-fill {
        background: linear-gradient(90deg, #e88a2a, #f59e0b);
        height: 100%;
        width: 0;
        transition: width 0.3s ease;
        border-radius: 8px;
    }
    .upload-progress-panel .progress-stats {
        display: flex;
        gap: 20px;
        font-size: 13px;
        flex-wrap: wrap;
    }
    .upload-progress-panel .progress-stats .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .upload-progress-panel .progress-stats .stat-item.success {
        color: #16a34a;
    }
    .upload-progress-panel .progress-stats .stat-item.warning {
        color: #d97706;
    }
    .upload-progress-panel .progress-stats .stat-item.error {
        color: #dc2626;
    }
    .upload-progress-panel .batch-log {
        margin-top: 16px;
        max-height: 200px;
        overflow-y: auto;
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px;
        font-size: 12px;
        font-family: 'Courier New', monospace;
        display: none;
    }
    .upload-progress-panel .batch-log.show {
        display: block;
    }
    .upload-progress-panel .batch-log .log-line {
        padding: 2px 0;
        color: #64748b;
    }
    .upload-progress-panel .batch-log .log-line.success { color: #16a34a; }
    .upload-progress-panel .batch-log .log-line.error   { color: #dc2626; }

    /* ============================================================
       完成卡片
    ============================================================ */
    .upload-complete-card {
        display: none;
        background: #f0fdf4;
        border: 2px solid #86efac;
        border-radius: 12px;
        padding: 24px;
        margin-top: 20px;
        text-align: center;
    }
    .upload-complete-card.show {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    .upload-complete-card .complete-icon {
        font-size: 56px;
        color: #16a34a;
        margin-bottom: 12px;
    }
    .upload-complete-card h3 {
        color: #166534;
        margin-bottom: 8px;
    }
    .upload-complete-card .summary {
        font-size: 15px;
        color: #166534;
        margin-bottom: 20px;
    }
    .upload-complete-card .btn {
        padding: 12px 32px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        margin: 0 6px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ============================================================
       ✅ 圖片預覽區
    ============================================================ */
    .preview-grid {
        margin-top: 16px;
        padding: 14px 16px 16px;
        background: #fafbfc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .preview-classes {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 12px 0;
    }
    .preview-class-chip {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #334155;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .preview-class-chip span {
        font-weight: 600;
        margin-left: 4px;
    }
    .preview-class-chip.is-on {
        background: #e88a2a;
        border-color: #e88a2a;
        color: #fff;
    }
    .preview-photos {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(92px, 1fr));
        gap: 8px;
        max-height: 280px;
        overflow: auto;
    }
    .upload-submit-bar {
        position: sticky;
        bottom: 12px;
        z-index: 20;
        margin-top: 20px;
        text-align: center;
    }

    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        grid-column: 1 / -1;
        padding-bottom: 10px;
        border-bottom: 1px solid #eef2f6;
        margin-bottom: 4px;
    }

    .preview-header .preview-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .preview-header .preview-count {
        font-size: 12px;
        color: #64748b;
        background: #fff;
        padding: 3px 10px;
        border-radius: 12px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    .preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        transition: all 0.2s;
        cursor: pointer;
    }

    .preview-item:hover {
        border-color: #e88a2a;
        transform: scale(1.03);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.2);
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .preview-item .preview-label {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        font-size: 10px;
        padding: 3px 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .preview-item .preview-index {
        position: absolute;
        top: 4px;
        left: 4px;
        background: rgba(232, 138, 42, 0.9);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 10px;
        z-index: 1;
    }

    /* ============================================================
       ✅ 預覽 Modal
    ============================================================ */
    .preview-modal {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.9);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .preview-modal.show {
        display: flex;
    }

    .preview-modal img {
        max-width: 90vw;
        max-height: 90vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .preview-modal .close-preview {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        border: none;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .preview-modal .close-preview:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .preview-modal .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        border: none;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        font-size: 22px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .preview-modal .nav-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-50%) scale(1.1);
    }

    .preview-modal .nav-btn.prev { left: 20px; }
    .preview-modal .nav-btn.next { right: 20px; }

    .preview-modal .preview-counter {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .preview-photos {
            grid-template-columns: repeat(auto-fill, minmax(76px, 1fr));
            max-height: 220px;
        }
        .preview-modal .nav-btn {
            width: 44px;
            height: 44px;
            font-size: 18px;
        }
        .preview-modal .close-preview {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-cloud-upload-alt" style="color:#e88a2a;"></i> 上傳相片
        <a href="<?= base_url('admin/photos') ?>" class="btn btn-sm btn-outline-secondary ms-auto">
            <i class="fas fa-arrow-left"></i> 返回
        </a>
    </div>

    <form id="uploadForm" onsubmit="event.preventDefault(); startUpload();">
        <?= csrf_field() ?>

        <!-- 學校選擇 -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">學校 <span class="text-danger">*</span></label>
                <select name="school_id" id="schoolId" class="form-select" required>
                    <option value="">-- 請選擇學校 --</option>
                    <?php foreach ($schools as $id => $name): ?>
                    <option value="<?= $id ?>" <?= ($selected_school_id ?? 0) == $id ? 'selected' : '' ?>>
                        <?= esc($name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">學年</label>
                <select name="academic_year_id" id="academicYearId" class="form-select">
                    <?php foreach ($academic_years as $year): ?>
                    <option value="<?= $year['id'] ?>" 
                            <?= ($selected_academic_year_id ?? 0) == $year['id'] ? 'selected' : '' ?>>
                        <?= esc($year['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- 相片分類 -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">相片分類</label>
                <select name="upload_photo_type_id" id="uploadPhotoTypeId" class="form-select">
                    <option value="">-- 未分類 --</option>
                    <?php foreach (($photo_types ?? []) as $type): ?>
                    <option value="<?= (int) $type['id'] ?>"><?= esc($type['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted"><i class="fas fa-info-circle"></i> 套用到這批新上傳的相片；可稍後在編輯頁更改。</small>
            </div>
        </div>

        <!-- 排序模式 -->
        <div class="mb-3">
            <label class="form-label fw-bold">排序方式</label>
            <div>
                <label class="me-3">
                    <input type="radio" name="sort_mode" value="filename" checked> 按檔名數字
                </label>
                <label class="me-3">
                    <input type="radio" name="sort_mode" value="upload"> 按上傳順序
                </label>
                <label>
                    <input type="radio" name="sort_mode" value="none"> 不排序
                </label>
            </div>
        </div>

        <!-- 重複檔案處理 -->
        <div class="mb-3">
            <label class="form-label fw-bold">重複檔案處理</label>
            <div>
                <label class="me-3">
                    <input type="radio" name="duplicate_mode" value="replace" checked> 取代舊檔
                </label>
                <label class="me-3">
                    <input type="radio" name="duplicate_mode" value="skip"> 跳過
                </label>
            </div>
            <small class="text-muted">
                <i class="fas fa-info-circle"></i>
                若檔名已存在於同校同學年，選擇「取代」會刪除舊檔重新上傳。
                檔名 <strong>1A_001.jpg</strong> 或 <strong>K3A_001.jpg</strong> 只會設成該班班相。
                檔名 <strong>K3A_NO1_Q.jpg</strong> 會鎖定給該學年 K3A 1 號，只有本人看得到。
            </small>
        </div>

        <!-- 拖曳區 -->
        <div id="dropZone" class="drop-zone" style="border: 3px dashed #dee2e6; border-radius: 16px; padding: 60px 20px; text-align: center; cursor: pointer; background: #fafbfc; transition: all 0.3s;">
            <i class="fas fa-cloud-upload-alt" style="font-size: 64px; color: #ccc; display: block; margin-bottom: 16px;"></i>
            <div style="font-size: 18px; font-weight: 600; color: #1a1a2e; margin-bottom: 8px;">
                拖曳相片到這裡，或點擊選擇
            </div>
            <div style="font-size: 14px; color: #999;">
                支援 JPG / PNG / WebP，可一次選擇多張（建議 200 張以內）
            </div>
            <input type="file" id="fileInput" accept="image/*" multiple style="display:none;">
        </div>

        <!-- 已選檔案摘要 -->
        <div id="fileSummary" style="display:none; margin-top:16px; padding:14px 20px; background:#eff6ff; border:1px solid #93c5fd; border-radius:10px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <div>
                    <i class="fas fa-images" style="color:#3b82f6;"></i>
                    <strong id="fileCount">0</strong> 張相片
                    <span style="color:#64748b; font-size:13px; margin-left:12px;">
                        總大小：<strong id="fileSize">0 MB</strong>
                    </span>
                    <span style="color:#64748b; font-size:13px; margin-left:12px;">
                        預估分批：<strong id="batchEstimate">0</strong> 批
                    </span>
                </div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <button type="submit" id="btnUpload" class="btn btn-primary" disabled>
                        <i class="fas fa-upload"></i> 開始上傳
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="resetFiles()">
                        <i class="fas fa-times"></i> 清除
                    </button>
                </div>
            </div>
        </div>

        <!-- ✅ 圖片預覽區 -->
        <div id="previewGrid" class="preview-grid" style="display:none;"></div>

        <!-- 上傳進度面板 -->
        <div id="progressPanel" class="upload-progress-panel">
            <div class="progress-header">
                <div class="title">
                    <i class="fas fa-spinner fa-spin" id="progressIcon"></i>
                    <span id="progressTitle">正在上傳...</span>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="percent" id="progressPercent">0%</span>
                    <button type="button" id="btnCancelUpload" 
                            class="btn btn-sm btn-outline-danger"
                            style="display:none;"
                            onclick="cancelUpload()">
                        <i class="fas fa-times"></i> 取消
                    </button>
                </div>
            </div>
            <div class="progress-bar-bg">
                <div class="progress-bar-fill" id="progressFill"></div>
            </div>
            <div class="progress-stats">
                <div class="stat-item success">
                    <i class="fas fa-check-circle"></i>
                    <span>成功：<strong id="statSuccess">0</strong></span>
                </div>
                <div class="stat-item warning">
                    <i class="fas fa-exchange-alt"></i>
                    <span>取代：<strong id="statReplaced">0</strong></span>
                </div>
                <div class="stat-item error">
                    <i class="fas fa-times-circle"></i>
                    <span>失敗：<strong id="statError">0</strong></span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-layer-group"></i>
                    <span>批次：<strong id="statBatch">0 / 0</strong></span>
                </div>
            </div>
            <div class="batch-log" id="batchLog"></div>
        </div>

        <!-- 完成卡片 -->
        <div id="completeCard" class="upload-complete-card">
            <div class="complete-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>上傳完成！</h3>
            <div class="summary">
                成功上傳 <strong id="finalSuccess">0</strong> 張
                <span id="finalReplacedWrap" style="display:none;">
                    ，取代舊檔 <strong id="finalReplaced" style="color:#d97706;">0</strong> 張
                </span>
                <span id="finalErrorWrap" style="display:none;">
                    ，失敗 <strong id="finalError" style="color:#dc2626;">0</strong> 張
                </span>
            </div>
            <div id="classifySummary" style="display:none; text-align:left; max-width:640px; margin:16px auto 0; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; font-size:13px; line-height:1.7; color:#334155;"></div>
            <div>
                <a href="#" id="btnViewPhotos" class="btn btn-primary">
                    <i class="fas fa-images"></i> 查看相片
                </a>
                <button type="button" class="btn btn-outline-secondary" onclick="reloadUploadPage()">
                    <i class="fas fa-redo"></i> 繼續上傳
                </button>
            </div>
        </div>

        <!-- 已取消卡片 -->
        <div id="cancelCard" class="upload-complete-card" style="background:#fef2f2; border-color:#fecaca;">
            <div class="complete-icon" style="color:#dc2626;">
                <i class="fas fa-times-circle"></i>
            </div>
            <h3 style="color:#991b1b;">上傳已取消</h3>
            <div class="summary" style="color:#7f1d1d;">
                成功上傳 <strong id="cancelSuccess">0</strong> 張
                <span id="cancelErrorWrap" style="display:none;">
                    ，失敗 <strong id="cancelError" style="color:#dc2626;">0</strong> 張
                </span>
            </div>
            <div>
                <a href="<?= base_url('admin/photos') ?>" class="btn btn-primary">
                    <i class="fas fa-images"></i> 返回相片列表
                </a>
                <button type="button" class="btn btn-outline-secondary" onclick="reloadUploadPage()">
                    <i class="fas fa-redo"></i> 重新上傳
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ✅ 圖片預覽 Modal -->
<div class="preview-modal" id="previewModal" onclick="closePreviewModal(event)">
    <button class="close-preview" onclick="closePreviewModal(event)">
        <i class="fas fa-times"></i>
    </button>
    <button class="nav-btn prev" onclick="navigatePreview(-1, event)">
        <i class="fas fa-chevron-left"></i>
    </button>
    <img id="previewModalImg" src="" alt="預覽">
    <button class="nav-btn next" onclick="navigatePreview(1, event)">
        <i class="fas fa-chevron-right"></i>
    </button>
    <div class="preview-counter" id="previewCounter">1 / 1</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<?php
    $uploadIniBytes = static function (string $value): int {
        $value = trim($value);
        if ($value === '' || $value === '-1') {
            return 0;
        }
        $unit = strtolower(substr($value, -1));
        $number = (float)$value;
        if ($unit === 'g') {
            return (int)($number * 1073741824);
        }
        if ($unit === 'm') {
            return (int)($number * 1048576);
        }
        if ($unit === 'k') {
            return (int)($number * 1024);
        }
        return (int)$number;
    };
    $serverPostMaxBytes = $uploadIniBytes((string)ini_get('post_max_size'));
    $serverUploadMaxBytes = $uploadIniBytes((string)ini_get('upload_max_filesize'));
    $serverBatchMaxBytes = $serverPostMaxBytes > 0 ? (int)floor($serverPostMaxBytes * 0.6) : 8 * 1048576;
    if ($serverUploadMaxBytes > 0) {
        $serverBatchMaxBytes = min($serverBatchMaxBytes, $serverUploadMaxBytes);
    }
?>
<script>
// ============================================================
// ✅ 動態更新「查看相片」按鈕的 URL
// ============================================================
function updateViewPhotosLink() {
    const schoolId = document.getElementById('schoolId')?.value || '';
    const academicYearId = document.getElementById('academicYearId')?.value || '';
    
    const btn = document.getElementById('btnViewPhotos');
    if (!btn) return;
    
    const params = new URLSearchParams();
    if (schoolId) params.set('school_id', schoolId);
    if (academicYearId) params.set('academic_year_id', academicYearId);
    btn.href = '<?= base_url("admin/photos/wizard") ?>' + (params.toString() ? '?' + params.toString() : '');
}

// ============================================================
// 設定
// ============================================================
const BATCH_SIZE     = 15;
const SERVER_POST_MAX_BYTES = <?= (int)$serverPostMaxBytes ?>;
const SERVER_UPLOAD_MAX_BYTES = <?= (int)$serverUploadMaxBytes ?>;
const MAX_BATCH_BYTES = <?= (int)$serverBatchMaxBytes ?>;
const MAX_BATCH_MB   = MAX_BATCH_BYTES / 1024 / 1024;
const UPLOAD_URL     = '<?= base_url("admin/photos/upload/submit") ?>';
const CSRF_NAME      = '<?= csrf_token() ?>';
const CSRF_HASH      = '<?= csrf_hash() ?>';
const WIZARD_URL     = '<?= base_url("admin/photos/wizard") ?>';

// ============================================================
// 狀態
// ============================================================
let selectedFiles = [];
let isUploading   = false;
let cancelRequested = false;
let totalUploaded = 0;
let totalReplaced = 0;
let totalSkippedDup = 0;
let totalErrors   = [];
let totalPersonalLocked = 0;
let totalClassReady = 0;
let totalPersonalUnmatched = 0;
let totalUnrecognized = 0;
let classReadyClasses = [];
let unrecognizedExamples = [];
let uploadAbortController = null;

// ✅ 預覽狀態
let previewUrls = [];
let previewBuckets = new Map();
let activePreviewClass = '';
let currentPreviewIndex = 0;

// ============================================================
// DOM
// ============================================================
const dropZone      = document.getElementById('dropZone');
const fileInput     = document.getElementById('fileInput');
const fileSummary   = document.getElementById('fileSummary');
const fileCount     = document.getElementById('fileCount');
const fileSize      = document.getElementById('fileSize');
const batchEstimate = document.getElementById('batchEstimate');
const btnUpload     = document.getElementById('btnUpload');
const progressPanel = document.getElementById('progressPanel');
const progressFill  = document.getElementById('progressFill');
const progressPct   = document.getElementById('progressPercent');
const progressTitle = document.getElementById('progressTitle');
const statSuccess   = document.getElementById('statSuccess');
const statError     = document.getElementById('statError');
const statBatch     = document.getElementById('statBatch');
const batchLog      = document.getElementById('batchLog');
const completeCard  = document.getElementById('completeCard');
const cancelCard    = document.getElementById('cancelCard');

// ============================================================
// 拖曳 / 選擇
// ============================================================
dropZone.addEventListener('click', () => fileInput.click());

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = '#e88a2a';
    dropZone.style.background = '#fff8f0';
});

dropZone.addEventListener('dragleave', () => {
    dropZone.style.borderColor = '#dee2e6';
    dropZone.style.background = '#fafbfc';
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = '#dee2e6';
    dropZone.style.background = '#fafbfc';

    if (e.dataTransfer.files.length > 0) {
        handleFiles(e.dataTransfer.files);
    }
});

fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        handleFiles(e.target.files);
    }
});

// ============================================================
// 處理選中的檔案
// ============================================================
function handleFiles(files) {
    selectedFiles = Array.from(files);

    // 檢查格式
    const validFiles = [];
    const invalidFiles = [];

    const oversizedFiles = [];

    selectedFiles.forEach(file => {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
            invalidFiles.push(file.name);
            return;
        }
        const fileLimit = SERVER_UPLOAD_MAX_BYTES > 0 ? Math.min(SERVER_UPLOAD_MAX_BYTES, MAX_BATCH_BYTES) : MAX_BATCH_BYTES;
        if (fileLimit > 0 && file.size > fileLimit) {
            oversizedFiles.push(file.name + '（' + (file.size / 1024 / 1024).toFixed(1) + ' MB）');
            return;
        }
        validFiles.push(file);
    });

    if (invalidFiles.length > 0) {
        alert(`以下 ${invalidFiles.length} 個檔案格式不支援，已忽略：\n` + invalidFiles.slice(0, 5).join('\n'));
    }
    if (oversizedFiles.length > 0) {
        alert('以下相片超過伺服器單檔上限，已略過：\n' + oversizedFiles.slice(0, 8).join('\n'));
    }

    if (validFiles.length === 0) {
        alert('沒有有效的圖片檔案');
        return;
    }

    selectedFiles = validFiles;

    // 更新摘要
    const totalSizeMB = selectedFiles.reduce((sum, f) => sum + f.size, 0) / 1024 / 1024;
    const estBatches  = Math.ceil(selectedFiles.length / BATCH_SIZE);

    fileCount.textContent = selectedFiles.length;
    fileSize.textContent = totalSizeMB.toFixed(1) + ' MB';
    batchEstimate.textContent = estBatches;

    fileSummary.style.display = 'block';
    btnUpload.disabled = false;

    // 更新拖曳區
    dropZone.querySelector('i').style.color = '#28a745';
    dropZone.querySelector('div:first-of-type').textContent = `已選擇 ${selectedFiles.length} 張相片`;

    // ✅ 產生預覽
    renderPreview();
}

// ============================================================
// ✅ 產生圖片預覽
// ============================================================
function guessUploadClass(filename) {
    const name = String(filename).replace(/\.[^.]+$/, '');
    let match = name.match(/^([A-Za-z]?\d+[A-Za-z]?)(?:班)?(?=[_\-\s]|$)/);
    if (match && /[A-Za-z]/.test(match[1])) return match[1].toUpperCase();
    match = name.match(/^([A-Za-z]{1,2})(?:班)?(?=[_\-\s]|$)/);
    if (!match) return '';
    const token = match[1].toUpperCase();
    if (['IMG', 'DSC', 'PIC', 'DC', 'MV', 'WA', 'NO'].includes(token)) return '';
    return token;
}

function previewUrlFor(index) {
    if (!previewUrls[index] && selectedFiles[index]) {
        previewUrls[index] = URL.createObjectURL(selectedFiles[index]);
    }
    return previewUrls[index] || '';
}

function renderPreview() {
    const previewGrid = document.getElementById('previewGrid');

    previewUrls.forEach(url => URL.revokeObjectURL(url));
    previewUrls = [];
    previewBuckets = new Map();

    if (selectedFiles.length === 0) {
        previewGrid.style.display = 'none';
        previewGrid.innerHTML = '';
        return;
    }

    selectedFiles.forEach((file, index) => {
        const className = guessUploadClass(file.name) || '未認出班別';
        if (!previewBuckets.has(className)) previewBuckets.set(className, []);
        previewBuckets.get(className).push({ file, index });
    });
    const classNames = Array.from(previewBuckets.keys()).sort((a, b) => {
        if (a === '未認出班別') return 1;
        if (b === '未認出班別') return -1;
        return a.localeCompare(b, undefined, { numeric: true });
    });
    activePreviewClass = classNames[0] || '';

    const chips = classNames.map(className => {
        const count = previewBuckets.get(className).length;
        return `<button type="button" class="preview-class-chip${className === activePreviewClass ? ' is-on' : ''}" data-class="${escUploadText(className)}" onclick="showPreviewClass(this.dataset.class)">${escUploadText(className)} <span>${count}</span></button>`;
    }).join('');

    previewGrid.innerHTML = `
        <div class="preview-header">
            <div class="preview-title">
                <i class="fas fa-images" style="color:#e88a2a;"></i>
                預覽（${selectedFiles.length} 張，${classNames.length} 個班別）
            </div>
            <div class="preview-count">點班別查看相片</div>
        </div>
        <div class="preview-classes">${chips}</div>
        <div class="preview-photos" id="previewPhotos"></div>
    `;
    previewGrid.style.display = 'block';
    showPreviewClass(activePreviewClass);
}

function showPreviewClass(className) {
    activePreviewClass = className;
    document.querySelectorAll('.preview-class-chip').forEach(chip => {
        chip.classList.toggle('is-on', chip.dataset.class === className);
    });
    const box = document.getElementById('previewPhotos');
    if (!box) return;
    const items = previewBuckets.get(className) || [];
    box.innerHTML = items.map(({ file, index }) => `
        <div class="preview-item" onclick="openPreviewModal(${index})">
            <span class="preview-index">${index + 1}</span>
            <img src="${previewUrlFor(index)}" alt="${escUploadText(file.name)}" loading="lazy">
            <div class="preview-label" title="${escUploadText(file.name)}">${escUploadText(file.name)}</div>
        </div>
    `).join('');
    box.scrollTop = 0;
}

// ============================================================
// ✅ 預覽 Modal 操作
// ============================================================
function openPreviewModal(index) {
    if (selectedFiles.length === 0) return;

    currentPreviewIndex = index;
    const modal = document.getElementById('previewModal');
    const img = document.getElementById('previewModalImg');
    const counter = document.getElementById('previewCounter');

    img.src = previewUrlFor(currentPreviewIndex);
    counter.textContent = `${currentPreviewIndex + 1} / ${selectedFiles.length}`;
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closePreviewModal(event) {
    if (event) event.stopPropagation();

    const modal = document.getElementById('previewModal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
}

function navigatePreview(direction, event) {
    if (event) event.stopPropagation();

    if (selectedFiles.length === 0) return;

    currentPreviewIndex += direction;

    // 循環
    if (currentPreviewIndex < 0) {
        currentPreviewIndex = selectedFiles.length - 1;
    }
    if (currentPreviewIndex >= selectedFiles.length) {
        currentPreviewIndex = 0;
    }

    document.getElementById('previewModalImg').src = previewUrlFor(currentPreviewIndex);
    document.getElementById('previewCounter').textContent = `${currentPreviewIndex + 1} / ${selectedFiles.length}`;
}

// ✅ 鍵盤導航
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('previewModal');
    if (!modal || !modal.classList.contains('show')) return;

    if (e.key === 'Escape') {
        closePreviewModal();
    }
    if (e.key === 'ArrowLeft') {
        navigatePreview(-1);
    }
    if (e.key === 'ArrowRight') {
        navigatePreview(1);
    }
});

// ============================================================
// ✅ 清除預覽
// ============================================================
function clearPreview() {
    previewUrls.forEach(url => URL.revokeObjectURL(url));
    previewUrls = [];

    const previewGrid = document.getElementById('previewGrid');
    if (previewGrid) {
        previewGrid.innerHTML = '';
        previewGrid.style.display = 'none';
    }
}

// ============================================================
// 開始上傳
// ============================================================
async function startUpload() {
    if (isUploading) return;
    if (selectedFiles.length === 0) {
        alert('請先選擇相片');
        return;
    }

    const schoolId = document.getElementById('schoolId').value;
    if (!schoolId) {
        alert('請選擇學校');
        return;
    }

    const academicYearId = document.getElementById('academicYearId').value;
    const sortMode = document.querySelector('input[name="sort_mode"]:checked')?.value || 'filename';
    const duplicateMode = document.querySelector('input[name="duplicate_mode"]:checked')?.value || 'replace';

    // 初始化
    isUploading = true;
    cancelRequested = false;
    totalUploaded = 0;
    totalReplaced = 0;
    totalSkippedDup = 0;
    totalErrors = [];
    totalPersonalLocked = 0;
    totalClassReady = 0;
    totalPersonalUnmatched = 0;
    totalUnrecognized = 0;
    classReadyClasses = [];
    unrecognizedExamples = [];

    const replacedStat = document.getElementById('statReplaced');
    if (replacedStat) replacedStat.textContent = '0';
    if (cancelCard) cancelCard.classList.remove('show');

    uploadAbortController = new AbortController();

    btnUpload.disabled = true;
    btnUpload.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 上傳中...';

    progressPanel.classList.add('show');
    completeCard.classList.remove('show');

    const btnCancel = document.getElementById('btnCancelUpload');
    if (btnCancel) btnCancel.style.display = 'inline-flex';

    batchLog.classList.add('show');
    batchLog.innerHTML = '';

    // 分批
    const batches = [];
    let currentBatch = [];
    let currentSize = 0;

    for (const file of selectedFiles) {
        if (
            currentBatch.length >= BATCH_SIZE ||
            (currentSize + file.size) > MAX_BATCH_BYTES
        ) {
            if (currentBatch.length > 0) {
                batches.push(currentBatch);
                currentBatch = [];
                currentSize = 0;
            }
        }

        currentBatch.push(file);
        currentSize += file.size;
    }
    if (currentBatch.length > 0) batches.push(currentBatch);

    const totalBatches = batches.length;
    statBatch.textContent = `0 / ${totalBatches}`;

    addLog(`開始上傳 ${selectedFiles.length} 張相片，共 ${totalBatches} 批`, 'info');
    addLog(`重複處理模式：${duplicateMode === 'replace' ? '取代舊檔' : '跳過'}`, 'info');

    // 逐批上傳
    let globalOffset = 0;
    let cancelled = false;

    for (let batchIndex = 0; batchIndex < totalBatches; batchIndex++) {
        if (cancelled || cancelRequested) break;

        const batch = batches[batchIndex];
        const batchNum = batchIndex + 1;

        addLog(`📦 批次 ${batchNum}/${totalBatches}：${batch.length} 張`, 'info');

        const formData = new FormData();
        formData.append('school_id', schoolId);
        formData.append('academic_year_id', academicYearId);
        formData.append('sort_mode', sortMode);
        formData.append('duplicate_mode', duplicateMode);
        const uploadPhotoTypeId = document.getElementById('uploadPhotoTypeId')?.value || '';
        if (uploadPhotoTypeId) {
            formData.append('upload_photo_type_id', uploadPhotoTypeId);
        }
        formData.append('batch_index', batchNum);
        formData.append('batch_total', totalBatches);
        formData.append('global_offset', globalOffset);
        formData.append(CSRF_NAME, CSRF_HASH);

        batch.forEach(file => {
            formData.append('photo_files[]', file);
        });

        try {
            const res = await fetch(UPLOAD_URL, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: uploadAbortController.signal,
            });

            if (res.status === 413) {
                throw new Error('單批檔案過大（Cloudflare 限制）');
            }

            const text = await res.text();
            const data = extractJSON(text);

            if (!data) {
                console.error(`[批次 ${batchNum}] 無法解析回應:`, text.substring(0, 500));
                throw new Error(`伺服器回應無法解析（HTTP ${res.status}）`);
            }

            if (!data.success) {
                totalErrors.push(`批次 ${batchNum}: ${data.message}`);
                continue;
            }

            totalUploaded += data.uploaded || 0;
            totalReplaced += data.replaced || 0;
            totalSkippedDup += data.skipped_dup || 0;
            totalPersonalLocked += data.personal_locked || 0;
            totalClassReady += data.class_ready || 0;
            totalPersonalUnmatched += data.personal_unmatched || 0;
            totalUnrecognized += data.unrecognized || 0;
            (data.class_ready_classes || []).forEach(name => {
                if (name && classReadyClasses.indexOf(name) === -1) classReadyClasses.push(name);
            });
            (data.unrecognized_examples || []).forEach(name => {
                if (name && unrecognizedExamples.length < 8 && unrecognizedExamples.indexOf(name) === -1) {
                    unrecognizedExamples.push(name);
                }
            });
            globalOffset += batch.length;

            if (data.replaced > 0) {
                addLog(`🔁 批次 ${batchNum}：取代舊檔 ${data.replaced} 張`, 'info');
            }
            if (data.personal_locked > 0) {
                addLog(`🔒 批次 ${batchNum}：本人鎖定 ${data.personal_locked} 張（已分類）`, 'success');
            }
            if (data.class_ready > 0) {
                addLog(`🏫 批次 ${batchNum}：看出班別 ${data.class_ready} 張，尚未確認`, 'info');
            }
            if (data.personal_unmatched > 0) {
                addLog(`⚠️ 批次 ${batchNum}：檔名有 NO 但對不到學生 ${data.personal_unmatched} 張`, 'error');
            }
            if (data.unrecognized > 0) {
                addLog(`❓ 批次 ${batchNum}：看不出班別 ${data.unrecognized} 張`, 'info');
            }
            if (data.skipped_dup > 0) {
                addLog(`⏭️ 批次 ${batchNum}：跳過重複 ${data.skipped_dup} 張`, 'info');
            }

            if (data.errors && data.errors.length > 0) {
                data.errors.forEach(err => totalErrors.push(err));
            } else {
                addLog(`✅ 批次 ${batchNum}：成功 ${data.uploaded} 張`, 'success');
            }

            statSuccess.textContent = totalUploaded;
            if (replacedStat) replacedStat.textContent = totalReplaced;
            statError.textContent = totalErrors.length;
            statBatch.textContent = `${batchNum} / ${totalBatches}`;

            const processedFiles = Math.min(
                (batchIndex + 1) * BATCH_SIZE,
                selectedFiles.length
            );
            const totalFiles = selectedFiles.length || 1;
            const percent = Math.round(processedFiles / totalFiles * 100);

            progressFill.style.width = percent + '%';
            progressPct.textContent = percent + '%';
            progressTitle.textContent = `正在上傳（${processedFiles} / ${selectedFiles.length} 張）`;

        } catch (err) {
            if (err.name === 'AbortError') {
                cancelled = true;
                addLog('⏹️ 使用者已取消上傳', 'error');
                break;
            }

            console.error(`批次 ${batchNum} 失敗:`, err);
            totalErrors.push(`批次 ${batchNum} 失敗：${err.message}`);
            addLog(`❌ 批次 ${batchNum} 失敗：${err.message}`, 'error');
            statError.textContent = totalErrors.length;
        }

        if (batchIndex < totalBatches - 1 && !cancelled && !cancelRequested) {
            await new Promise(r => setTimeout(r, 100));
        }
    }

    // 完成（或取消）
    isUploading = false;
    uploadAbortController = null;
    const wasCancelled = cancelled || cancelRequested;

    if (btnCancel) btnCancel.style.display = 'none';

    if (wasCancelled) {
        progressTitle.innerHTML = '<i class="fas fa-times-circle" style="color:#dc2626;"></i> 已取消上傳';
        document.getElementById('progressIcon').className = 'fas fa-times-circle';
        document.getElementById('progressIcon').style.color = '#dc2626';
        progressPct.textContent = '—';

        addLog(`⏹️ 已取消。成功 ${totalUploaded} 張，失敗 ${totalErrors.length} 張`, 'error');

        document.getElementById('cancelSuccess').textContent = totalUploaded;
        if (totalErrors.length > 0) {
            document.getElementById('cancelErrorWrap').style.display = 'inline';
            document.getElementById('cancelError').textContent = totalErrors.length;
        }

        completeCard.classList.remove('show');
        if (cancelCard) cancelCard.classList.add('show');
        btnUpload.disabled = false;
        btnUpload.innerHTML = '<i class="fas fa-redo"></i> 重新上傳';
        updateViewPhotosLink();
        return;
    }

    progressFill.style.width = '100%';
    progressPct.textContent = '100%';
    progressTitle.innerHTML = '<i class="fas fa-check-circle" style="color:#22c55e;"></i> 上傳完成';
    document.getElementById('progressIcon').className = 'fas fa-check-circle';
    document.getElementById('progressIcon').style.color = '#22c55e';

    addLog(`🎉 全部完成！成功 ${totalUploaded} 張，取代 ${totalReplaced} 張，失敗 ${totalErrors.length} 張`, 
           totalErrors.length > 0 ? 'info' : 'success');

    document.getElementById('finalSuccess').textContent = totalUploaded;
    if (totalReplaced > 0) {
        document.getElementById('finalReplacedWrap').style.display = 'inline';
        document.getElementById('finalReplaced').textContent = totalReplaced;
    }
    if (totalErrors.length > 0) {
        document.getElementById('finalErrorWrap').style.display = 'inline';
        document.getElementById('finalError').textContent = totalErrors.length;
    }

    completeCard.classList.add('show');
    btnUpload.disabled = false;
    btnUpload.innerHTML = '<i class="fas fa-check"></i> 已完成';

    updateViewPhotosLink();
    renderClassifySummary(schoolId);
}

function escUploadText(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function renderClassifySummary(schoolId) {
    const box = document.getElementById('classifySummary');
    if (!box) return;

    const lines = [];
    lines.push('<strong>系統做了這些判斷（相片列表要等你確認，才會顯示已分類）：</strong>');
    if (totalPersonalLocked > 0) {
        lines.push('· 本人鎖定 <strong>' + totalPersonalLocked + '</strong> 張：檔名對到學生，已完成分類。');
    }
    if (totalClassReady > 0) {
        const classes = classReadyClasses.slice(0, 8).map(escUploadText).join('、');
        lines.push('· 看出班別 <strong>' + totalClassReady + '</strong> 張'
            + (classes ? '（' + classes + '）' : '')
            + '：已放進分班向導的對應班別。<strong>還未確認</strong>，所以列表仍顯示未分類。');
    }
    if (totalPersonalUnmatched > 0) {
        lines.push('· 檔名有 NO 但對不到學生 <strong>' + totalPersonalUnmatched + '</strong> 張：在向導的「對不到學生」。');
    }
    if (totalUnrecognized > 0) {
        const examples = unrecognizedExamples.slice(0, 5).map(escUploadText).join('、');
        lines.push('· 看不出班別 <strong>' + totalUnrecognized + '</strong> 張'
            + (examples ? '，例如 ' + examples : '')
            + '。這些在向導的「待分類」，要自己選班。');
    }
    if (lines.length === 1) {
        box.style.display = 'none';
        return;
    }
    lines.push('檔名請用「班別_編號」，例如 <code>1A_001.jpg</code>、<code>K3A_NO5_001.jpg</code>。');
    if (totalClassReady > 0 || totalUnrecognized > 0 || totalPersonalUnmatched > 0) {
        lines.push('<a href="' + WIZARD_URL + '?school_id=' + encodeURIComponent(schoolId) + '">前往分班向導確認</a>');
    }
    box.innerHTML = lines.join('<br>');
    box.style.display = 'block';
}

// ============================================================
// 取消上傳
// ============================================================
function cancelUpload() {
    if (!confirm('確定要取消上傳嗎？\n\n已上傳的相片會保留，未上傳的會被中止。')) {
        return;
    }

    cancelRequested = true;

    if (uploadAbortController) {
        uploadAbortController.abort();
        uploadAbortController = null;
    }

    isUploading = false;

    const btnCancel = document.getElementById('btnCancelUpload');
    if (btnCancel) btnCancel.style.display = 'none';

    progressTitle.innerHTML = '<i class="fas fa-times-circle" style="color:#dc2626;"></i> 已取消';
    document.getElementById('progressIcon').className = 'fas fa-times-circle';
    document.getElementById('progressIcon').style.color = '#dc2626';
    progressPct.textContent = '—';

    btnUpload.disabled = false;
    btnUpload.innerHTML = '<i class="fas fa-redo"></i> 重新上傳';

    addLog('⏹️ 使用者取消上傳', 'error');
}

// ============================================================
// 從任意字串中提取 JSON
// ============================================================
function extractJSON(text) {
    if (!text || typeof text !== 'string') return null;

    try {
        return JSON.parse(text);
    } catch (e) {
        // 繼續嘗試
    }

    const start = text.indexOf('{');
    const end = text.lastIndexOf('}');

    if (start === -1 || end === -1 || end <= start) {
        return null;
    }

    const jsonStr = text.substring(start, end + 1);

    try {
        return JSON.parse(jsonStr);
    } catch (e) {
        console.warn('無法解析提取的 JSON:', jsonStr.substring(0, 200));
        return null;
    }
}

// ============================================================
// 重置
// ============================================================
function resetFiles() {
    selectedFiles = [];
    fileInput.value = '';
    fileSummary.style.display = 'none';
    btnUpload.disabled = true;
    dropZone.querySelector('i').style.color = '#ccc';
    dropZone.querySelector('div:first-of-type').textContent = '拖曳相片到這裡，或點擊選擇';

    // ✅ 清除預覽
    clearPreview();
}

// ============================================================
// 加入 log
// ============================================================
function addLog(message, type = 'info') {
    const line = document.createElement('div');
    line.className = 'log-line ' + type;
    line.textContent = message;
    batchLog.appendChild(line);
    batchLog.scrollTop = batchLog.scrollHeight;
}

// ============================================================
// ✅ 初始化
// ============================================================
function rememberUploadFilters() {
    const schoolId = document.getElementById('schoolId')?.value || '';
    const yearId = document.getElementById('academicYearId')?.value || '';
    const params = new URLSearchParams(location.search);
    if (schoolId) params.set('school_id', schoolId); else params.delete('school_id');
    if (yearId) params.set('academic_year_id', yearId); else params.delete('academic_year_id');
    const query = params.toString();
    history.replaceState(null, '', location.pathname + (query ? '?' + query : ''));
}

function reloadUploadPage() {
    rememberUploadFilters();
    location.reload();
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('schoolId')?.addEventListener('change', function() {
        rememberUploadFilters();
        updateViewPhotosLink();
    });
    
    document.getElementById('academicYearId')?.addEventListener('change', function() {
        rememberUploadFilters();
        updateViewPhotosLink();
    });
    
    updateViewPhotosLink();
    
    console.log('✅ 上傳頁面已初始化');
    console.log(`   每批張數：${BATCH_SIZE}`);
    console.log(`   單批上限：${MAX_BATCH_MB} MB`);
});
</script>
<?= $this->endSection() ?>