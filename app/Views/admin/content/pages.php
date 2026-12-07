<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .page-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 20px;
        border-bottom: 2px solid #eef2f6;
        flex-wrap: wrap;
    }
    .page-tab {
        padding: 12px 24px;
        background: #f8fafc;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        border-radius: 8px 8px 0 0;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        position: relative;
    }
    .page-tab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .page-tab.active {
        background: #fff;
        color: #e88a2a;
        border-bottom: 3px solid #e88a2a;
        margin-bottom: -2px;
    }
    .page-tab.dirty::after {
        content: '';
        position: absolute;
        top: 8px;
        right: 8px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .page-panel {
        display: none;
        background: #fff;
        padding: 24px;
        border-radius: 0 0 12px 12px;
    }
    .page-panel.active {
        display: block;
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
        color: #0f172a;
    }
    .form-group label .required {
        color: #ef4444;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #eef2f6;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #e88a2a;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .form-group textarea {
        min-height: 400px;
        font-family: 'Courier New', monospace;
        font-size: 13px;
        line-height: 1.6;
        resize: vertical;
    }
    .form-group .help-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 6px;
    }

    .btn-save {
        background: #e88a2a;
        color: #fff;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-save:hover:not(:disabled) {
        background: #d17a1e;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(232, 138, 42, 0.3);
    }
    .btn-save:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .btn-save.saved {
        background: #22c55e;
    }

    /* 儲存狀態 */
    .save-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 12px;
        font-size: 13px;
        color: #64748b;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .save-status.show {
        opacity: 1;
    }
    .save-status.saving { color: #e88a2a; }
    .save-status.success { color: #22c55e; }
    .save-status.error { color: #ef4444; }

    /* TinyMCE 修正 */
    .tox-tinymce {
        border-radius: 8px !important;
        border-color: #eef2f6 !important;
    }
    .tox-tinymce:focus-within {
        border-color: #e88a2a !important;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1) !important;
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
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 400px;
        cursor: pointer;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-file-alt" style="color:#e88a2a;"></i> 頁面內容管理
    </div>

    <!-- Tabs -->
    <div class="page-tabs">
        <?php $first = true; foreach ($pages as $pageKey => $pageData): ?>
        <button class="page-tab <?= $first ? 'active' : '' ?>" 
                data-tab-key="<?= $pageKey ?>"
                onclick="switchTab('<?= $pageKey ?>', this)">
            <i class="fas <?= $pageData['icon'] ?? 'fa-file' ?>" 
               style="color: <?= $pageData['color'] ?? '#e88a2a' ?>;"></i>
            <?= esc($pageData['title']) ?>
        </button>
        <?php $first = false; endforeach; ?>
    </div>

    <!-- Panels -->
    <?php $first = true; foreach ($pages as $pageKey => $pageData): ?>
    <div class="page-panel <?= $first ? 'active' : '' ?>" 
         id="panel-<?= $pageKey ?>"
         data-page-key="<?= $pageKey ?>">
        <form onsubmit="savePage(event, '<?= $pageKey ?>')" 
              data-page-key="<?= $pageKey ?>">
            <?= csrf_field() ?>
            
            <?php 
            $values = $pageData['values'] ?? [];
            $valuesEn = $pageData['values_en'] ?? [];
            $fields = $pageData['fields'] ?? [];
            ?>
            
            <?php foreach ($fields as $fieldKey => $fieldDef): ?>
                <?php 
                $inputName = "fields[{$fieldKey}]";
                $fieldValue = $values[$fieldKey] ?? '';
                $enValue = $valuesEn[$fieldKey] ?? '';
                $fieldLabel = $fieldDef['label'] ?? $fieldKey;
                $fieldType = $fieldDef['type'] ?? 'text';
                $fieldRows = $fieldDef['rows'] ?? 15;
                $englishEnabled = !in_array($fieldKey, ['map_embed', 'facebook_url'], true);
                
                // ✅ 決定 textarea 的 class
                $textareaClass = ($fieldKey === 'content') ? 'tinymce-editor' : '';
                ?>
                
                <div class="form-group">
                    <label>
                        <?= esc($fieldLabel) ?>
                        <?php if (!empty($fieldDef['required'])): ?>
                        <span class="required">*</span>
                        <?php endif; ?>
                    </label>
                    
                    <?php if ($fieldType === 'textarea'): ?>
                        <textarea name="<?= $inputName ?>" 
                                  class="<?= $textareaClass ?>"
                                  rows="<?= $fieldRows ?>"><?= esc($fieldValue) ?></textarea>
                        <?php if ($fieldKey === 'content'): ?>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> 
                            可使用 HTML 標籤，例如 &lt;h2&gt;、&lt;p&gt;、&lt;ul&gt;、&lt;li&gt; 等
                        </div>
                        <?php elseif ($fieldKey === 'map_embed'): ?>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> 
                            貼上 Google Maps iframe 嵌入碼
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <input type="text" 
                               name="<?= $inputName ?>" 
                               value="<?= esc($fieldValue) ?>">
                    <?php endif; ?>
                </div>

                <?php if ($englishEnabled): ?>
                <div class="form-group">
                    <label>
                        <?= esc($fieldLabel) ?> (English)
                        <span style="font-size:11px; font-weight:500; color:#94a3b8;">留空時前台英文版使用中文</span>
                    </label>

                    <?php if ($fieldType === 'textarea'): ?>
                        <textarea name="fields[<?= $fieldKey ?>_en]" 
                                  class="<?= $textareaClass ?>"
                                  rows="<?= $fieldRows ?>"><?= esc($enValue) ?></textarea>
                    <?php else: ?>
                        <input type="text" 
                               name="fields[<?= $fieldKey ?>_en]" 
                               value="<?= esc($enValue) ?>">
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
            
            <div style="display:flex; align-items:center;">
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> 儲存
                </button>
                <span class="save-status" id="save-status-<?= $pageKey ?>"></span>
            </div>
        </form>
    </div>
    <?php $first = false; endforeach; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>

<!-- ✅ TinyMCE -->
<script src="<?= base_url('assets/js/tinymce/tinymce.min.js?v=1.2') ?>"></script>

<script>
// ============================================================
// 全域狀態
// ============================================================
let formDirty = {};   // { pageKey: true/false }
let currentTab = null;

// ============================================================
// TinyMCE 初始化（只針對 .tinymce-editor）
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    if (typeof tinymce === 'undefined') {
        console.warn('TinyMCE 未載入，改用純文字編輯');
        return;
    }
    
    // 檢查語言檔是否存在
    const langUrl = '<?= base_url("assets/js/tinymce/langs/zh_TW.js") ?>';
    
    tinymce.init({
        selector: 'textarea.tinymce-editor',   // ✅ 只針對 content
        images_file_types: 'jpeg,jpg,jpe,png,gif,bmp,webp,svg',
        height: 500,
        menubar: true,
        language: 'zh_TW',
        language_url: langUrl,
        
        // ✅ 如果語言檔 404，fallback 到英文
        language_load_error: function() {
            console.warn('TinyMCE 中文語言檔載入失敗，改用英文');
            this.settings.language = 'en';
        },
        
        plugins: [
            'advlist','autolink','lists','link','image','charmap','preview','anchor',
            'searchreplace','visualblocks','code','fullscreen','insertdatetime',
            'media','table','help','wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor | ' +
                 'alignleft aligncenter alignright alignjustify | ' +
                 'bullist numlist outdent indent | removeformat | ' +
                 'link image media table | code fullscreen | help',
        
        // ✅ 允許 iframe（map_embed 用）
        extended_valid_elements: 'iframe[src|width|height|frameborder|style|allowfullscreen|loading]',
        
        content_style: `
            body { font-family: "Microsoft JhengHei","PingFang TC",sans-serif;
                   font-size: 15px; line-height: 1.7; color: #334155; padding: 15px; }
            h1, h2, h3 { color: #1a1a2e; }
        `,
        
        // 圖片上傳
        images_upload_handler: function(blobInfo, progress) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '<?= base_url("admin/settings/upload-editor-image") ?>');
                xhr.upload.onprogress = e => progress(e.loaded / e.total * 100);
                xhr.onload = function() {
                    if (xhr.status < 200 || xhr.status >= 300) {
                        return reject('HTTP ' + xhr.status);
                    }
                    try {
                        const json = JSON.parse(xhr.responseText);
                        if (!json || typeof json.location !== 'string') {
                            return reject('Invalid JSON');
                        }
                        resolve(json.location);
                    } catch (e) {
                        reject('JSON parse error');
                    }
                };
                xhr.onerror = () => reject('Upload error');
                
                const fd = new FormData();
                fd.append('file', blobInfo.blob(), blobInfo.filename());
                fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                xhr.send(fd);
            });
        },
        
        // ✅ 初始化完成
        init_instance_callback: function(editor) {
            // 監聽變更
            editor.on('change input undo redo', function() {
                const form = editor.getElement().closest('form');
                if (form) {
                    markDirty(form.dataset.pageKey);
                }
            });
            
            // ✅ Ctrl+S 儲存
            editor.addShortcut('ctrl+s', '儲存頁面', function() {
                const form = editor.getElement().closest('form');
                if (form) {
                    form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                }
            });
        }
    });
});

// ============================================================
// Tab 切換（含 TinyMCE refresh）
// ============================================================
function switchTab(pageKey, btn) {
    document.querySelectorAll('.page-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.page-panel').forEach(p => p.classList.remove('active'));
    
    if (btn) btn.classList.add('active');
    const panel = document.getElementById('panel-' + pageKey);
    if (!panel) return;
    
    panel.classList.add('active');
    
    // ✅ 重新計算 TinyMCE 尺寸（相容 TinyMCE 5/6/7）
    if (typeof tinymce !== 'undefined') {
        setTimeout(function() {
            let editors = [];
            
            if (tinymce.EditorManager && tinymce.EditorManager.editors) {
                const em = tinymce.EditorManager.editors;
                editors = Array.isArray(em) ? em : Object.values(em);
            } else if (tinymce.editors) {
                const ed = tinymce.editors;
                editors = Array.isArray(ed) ? ed : Object.values(ed);
            }
            
            if (!Array.isArray(editors)) return;
            
            editors.forEach(function(editor) {
                if (!editor || !editor.getElement) return;
                const element = editor.getElement();
                if (panel.contains(element) && editor.initialized) {
                    editor.fire('ResizeWindow');
                }
            });
        }, 50);
    }
    
    // 更新 URL hash
    if (history.replaceState) {
        history.replaceState(null, null, '#' + pageKey);
    }
}

// ============================================================
// 表單變更追蹤
// ============================================================
function markDirty(pageKey) {
    if (!pageKey || formDirty[pageKey]) return;
    
    formDirty[pageKey] = true;
    
    // Tab 上加紅點
    const tab = document.querySelector(`.page-tab[data-tab-key="${pageKey}"]`);
    if (tab) tab.classList.add('dirty');
}

// 監聽所有 input 變更
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.page-panel form').forEach(form => {
        const pageKey = form.dataset.pageKey;
        
        // 監聽 input 變更（非 TinyMCE）
        form.querySelectorAll('input, textarea:not(.tinymce-editor), select').forEach(el => {
            el.addEventListener('input', () => markDirty(pageKey));
        });
    });
});

// ============================================================
// 儲存頁面
// ============================================================
function savePage(e, pageKey) {
    e.preventDefault();
    
    const form = e.target;
    const btn = form.querySelector('.btn-save');
    const statusEl = document.getElementById('save-status-' + pageKey);
    const originalText = btn.innerHTML;
    
    // ✅ 同步 TinyMCE 內容到 textarea
    if (typeof tinymce !== 'undefined') {
        tinymce.triggerSave();
    }
    
    // UI: 儲存中
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 儲存中...';
    
    if (statusEl) {
        statusEl.className = 'save-status show saving';
        statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 儲存中...';
    }
    
    const formData = new FormData(form);
    formData.append('page_key', pageKey);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("admin/content/save-page") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => {
        const contentType = r.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return r.json();
        }
        // 非 JSON（通常是 redirect），視為成功
        return { success: true, message: '已儲存' };
    })
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        
        if (data.success) {
            // 清除 dirty 標記
            formDirty[pageKey] = false;
            const tab = document.querySelector(`.page-tab[data-tab-key="${pageKey}"]`);
            if (tab) tab.classList.remove('dirty');
            
            // 顯示成功
            btn.classList.add('saved');
            btn.innerHTML = '<i class="fas fa-check"></i> 已儲存';
            
            if (statusEl) {
                statusEl.className = 'save-status show success';
                statusEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + (data.message || '已儲存');
            }
            
            showToast('success', '✅ ' + (data.message || '已儲存'));
            
            // 2 秒後恢復按鈕
            setTimeout(() => {
                btn.classList.remove('saved');
                btn.innerHTML = originalText;
                if (statusEl) statusEl.classList.remove('show');
            }, 2000);
            
        } else {
            if (statusEl) {
                statusEl.className = 'save-status show error';
                statusEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + (data.message || '儲存失敗');
            }
            showToast('error', '❌ ' + (data.message || '儲存失敗'));
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        console.error('Save error:', err);
        
        if (statusEl) {
            statusEl.className = 'save-status show error';
            statusEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> 網路錯誤';
        }
        showToast('error', '網路錯誤：' + err.message);
    });
}

// ============================================================
// Toast
// ============================================================
function showToast(type, message) {
    document.querySelectorAll('.toast-modern').forEach(el => el.remove());
    
    const colors = {
        success: 'linear-gradient(135deg, #22c55e, #16a34a)',
        error: 'linear-gradient(135deg, #ef4444, #dc2626)',
        info: 'linear-gradient(135deg, #3b82f6, #2563eb)'
    };
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        info: 'fa-info-circle'
    };
    
    const el = document.createElement('div');
    el.className = 'toast-modern ' + type;
    el.style.background = colors[type] || colors.info;
    el.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i> <span>${message}</span>`;
    document.body.appendChild(el);
    
    // 點擊關閉
    el.addEventListener('click', () => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.3s';
        setTimeout(() => el.remove(), 300);
    });
    
    // 自動關閉
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.3s';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

// ============================================================
// 離開頁面警告（表單未儲存）
// ============================================================
window.addEventListener('beforeunload', function(e) {
    const hasDirty = Object.values(formDirty).some(v => v === true);
    if (hasDirty) {
        e.preventDefault();
        e.returnValue = '您有未儲存的變更，確定要離開嗎？';
        return e.returnValue;
    }
});

// ============================================================
// 全域 Ctrl+S
// ============================================================
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        
        // 找到當前 active 的 panel
        const activePanel = document.querySelector('.page-panel.active');
        if (activePanel) {
            const form = activePanel.querySelector('form');
            if (form) {
                form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            }
        }
    }
});

// ============================================================
// 初始化
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // 支援 URL hash 切換 Tab
    const hash = window.location.hash.replace('#', '');
    if (hash) {
        const tab = document.querySelector(`.page-tab[data-tab-key="${hash}"]`);
        if (tab) {
            switchTab(hash, tab);
        }
    }
    
    // 初始化 formDirty
    document.querySelectorAll('.page-panel form').forEach(form => {
        formDirty[form.dataset.pageKey] = false;
    });
    
    console.log('✅ 頁面內容管理已初始化');
});
</script>

<?= $this->endSection() ?>