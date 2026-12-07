<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .category-card {
        background: #fff;
        border-radius: var(--admin-radius);
        border: 1px solid var(--admin-border);
        overflow: hidden;
        transition: var(--admin-transition);
        margin-bottom: 20px;
    }
    
    .category-card:hover {
        box-shadow: var(--admin-shadow);
    }
    
    .category-card .card-header {
        background: var(--admin-bg);
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--admin-border);
    }
    
    .category-card .card-header .title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }
    
    .category-card .card-body {
        padding: 15px;
    }
    
    .category-card .card-footer {
        padding: 10px 15px;
        border-top: 1px solid var(--admin-border);
        background: var(--admin-bg);
    }
    
    .photo-thumb-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
    }
    
    .photo-thumb {
        position: relative;
        border-radius: 6px;
        overflow: hidden;
        background: #f5f5f5;
        border: 1px solid var(--admin-border);
    }
    
    .photo-thumb img {
        width: 100%;
        height: 80px;
        object-fit: cover;
        display: block;
    }
    
    .photo-thumb .photo-desc {
        font-size: 11px;
        padding: 4px 6px;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        background: #fff;
    }
    
    .photo-thumb .photo-remove {
        position: absolute;
        top: 4px;
        right: 4px;
        background: rgba(220, 53, 69, 0.85);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: var(--admin-transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .photo-thumb .photo-remove:hover {
        background: #dc3545;
        transform: scale(1.1);
    }

    .photo-thumb .photo-edit {
        position: absolute;
        top: 4px;
        left: 4px;
        background: rgba(232, 138, 42, 0.9);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .empty-photos {
        text-align: center;
        padding: 20px;
        color: #999;
        font-size: 14px;
    }
    
    /* 頁面設定區塊 */
    .page-settings {
        background: linear-gradient(135deg, #fff8f0, #fff0e0);
        border: 2px solid #fde8d8;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 25px;
    }
    
    .page-settings .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #e88a2a;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- ============================================================
     ✅ 頁面設定
============================================================ -->
<div class="page-settings">
    <div class="section-title">
        <i class="fas fa-cog"></i> 產品展示頁面設定
    </div>
    
    <form action="<?= base_url('admin/content/update-sample-page') ?>" method="post">
        <?= csrf_field() ?>
        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
            <div>
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">頁面標題</label>
                <input type="text" name="sample_page_title" 
                       value="<?= esc($sample_page_title ?? '產品展示') ?>" 
                       placeholder="產品展示"
                       style="width:100%; padding:10px 14px; border:2px solid #fde8d8; border-radius:8px; font-size:14px; background:#fff;">
            </div>
            <div>
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">頁面副標題</label>
                <input type="text" name="sample_page_subtitle" 
                       value="<?= esc($sample_page_subtitle ?? '瀏覽我們的相片樣本，了解我們的拍攝風格和品質') ?>" 
                       placeholder="瀏覽我們的相片樣本..."
                       style="width:100%; padding:10px 14px; border:2px solid #fde8d8; border-radius:8px; font-size:14px; background:#fff;">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
            <div>
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">頁面標題 (English)</label>
                <input type="text" name="sample_page_title_en" 
                       value="<?= esc($sample_page_title_en ?? 'Portfolio') ?>" 
                       placeholder="Portfolio"
                       style="width:100%; padding:10px 14px; border:2px solid #fde8d8; border-radius:8px; font-size:14px; background:#fff;">
            </div>
            <div>
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">頁面副標題 (English)</label>
                <input type="text" name="sample_page_subtitle_en" 
                       value="<?= esc($sample_page_subtitle_en ?? '') ?>" 
                       placeholder="Browse our portfolio..."
                       style="width:100%; padding:10px 14px; border:2px solid #fde8d8; border-radius:8px; font-size:14px; background:#fff;">
            </div>
        </div>
        
        <button type="submit" class="btn-admin btn-admin-primary">
            <i class="fas fa-save"></i> 儲存頁面設定
        </button>
    </form>
</div>

<!-- ============================================================
     相片樣本管理
============================================================ -->
<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-images"></i> 相片樣本管理 
        <button type="button" class="btn-admin btn-admin-primary btn-sm" onclick="addCategory()" style="float:right;">
            <i class="fas fa-plus"></i> 新增分類
        </button>
    </div>
    
    <?php if (empty($categories)): ?>
    <div style="text-align:center; padding:40px 20px; color:#999;">
        <i class="fas fa-folder-open" style="font-size:40px; display:block; margin-bottom:15px; color:#ddd;"></i>
        <h3 style="color:var(--admin-text);">暫無分類</h3>
        <p>點擊「新增分類」按鈕建立第一個相片分類</p>
    </div>
    <?php else: ?>
    
    <div class="row">
        <?php foreach ($categories as $cat): ?>
        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="card-header">
                    <span class="title"><?= esc($cat['title']) ?></span>
                    <div style="display:flex; gap:6px;">
                        <button type="button" class="btn-admin btn-admin-primary btn-sm" onclick="editCategory(<?= (int)$cat['id'] ?>, <?= htmlspecialchars(json_encode($cat['title'], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn-admin btn-admin-danger btn-sm" onclick="deleteCategory(<?= $cat['id'] ?>, <?= htmlspecialchars(json_encode($cat['title'], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php 
                    $photos = $cat['photos'] ?? [];
                    if (!empty($photos)): 
                    ?>
                    <div class="photo-thumb-grid">
                        <?php foreach ($photos as $photo): ?>
                        <div class="photo-thumb">
                            <img src="<?= sample_photo_url($photo['image'], 'small') ?>" 
                                 alt="<?= esc($photo['desc'] ?? '') ?>"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                            <div class="photo-desc"><?= esc($photo['desc'] ?? '') ?></div>
                            <button type="button" class="photo-edit" onclick="editPhotoDesc(<?= (int)$cat['id'] ?>, <?= (int)$photo['id'] ?>, <?= htmlspecialchars(json_encode($photo['desc'] ?? '', JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)" title="修改說明">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="photo-remove" onclick="deletePhoto(<?= $cat['id'] ?>, <?= $photo['id'] ?>)" title="刪除相片">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-photos">
                        <i class="fas fa-image" style="font-size:30px; display:block; margin-bottom:8px; color:#ddd;"></i>
                        暫無相片
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <button class="btn-admin btn-admin-primary btn-sm" onclick="uploadPhoto(<?= $cat['id'] ?>)">
                        <i class="fas fa-upload"></i> 上傳相片
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php endif; ?>
</div>

<!-- 新增分類 Modal -->
<div id="addCategoryModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:var(--admin-radius); padding:30px; max-width:500px; width:90%;">
        <h3 style="margin-bottom:20px;" id="categoryModalTitle"><i class="fas fa-folder-plus" style="color:var(--admin-accent);"></i> 新增分類</h3>
        <input type="hidden" id="categoryEditId" value="">
        <div class="form-group">
            <label>分類名稱</label>
            <input type="text" id="categoryTitle" placeholder="請輸入分類名稱" style="width:100%; padding:10px 14px; border:2px solid var(--admin-border); border-radius:6px; font-size:14px;">
        </div>
        <div style="display:flex; gap:10px; margin-top:15px;">
            <button class="btn-admin btn-admin-primary" onclick="saveCategory()"><i class="fas fa-save"></i> 確認新增</button>
            <button class="btn-admin btn-admin-secondary" onclick="closeModal('addCategoryModal')">取消</button>
        </div>
    </div>
</div>

<!-- 上傳相片 Modal -->
<div id="uploadPhotoModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:var(--admin-radius); padding:30px; max-width:500px; width:90%;">
        <h3 style="margin-bottom:20px;"><i class="fas fa-upload" style="color:var(--admin-accent);"></i> 上傳相片</h3>
        <form id="uploadPhotoForm" enctype="multipart/form-data">
            <input type="hidden" id="uploadCategoryId" name="category_id">
            <div class="form-group" style="margin-bottom:15px;">
                <label>相片描述</label>
                <input type="text" name="desc" placeholder="請輸入相片描述" style="width:100%; padding:10px 14px; border:2px solid var(--admin-border); border-radius:6px; font-size:14px;">
            </div>
            <div class="form-group" style="margin-bottom:15px;">
                <label>選擇相片 (不可大於5MB)</label>
                <input type="file" name="photo" id="uploadPhotoFile" accept="image/*,.svg,image/svg+xml" style="width:100%; padding:10px 0;">
            </div>
            <?php if (!empty($existing_sample_files)): ?>
            <div class="form-group" style="margin-bottom:15px;">
                <label>或選擇舊網頁已有的相片</label>
                <select id="existingSampleFile" style="width:100%; padding:10px 14px; border:2px solid var(--admin-border); border-radius:6px;">
                    <option value="">不使用舊相片</option>
                    <?php foreach ($existing_sample_files as $existingFile): ?>
                    <option value="<?= esc($existingFile) ?>"><?= esc($existingFile) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-upload"></i> 上傳</button>
                <button type="button" class="btn-admin btn-admin-secondary" onclick="closeModal('uploadPhotoModal')">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
// ===== 分類功能 =====
function addCategory() {
    document.getElementById('categoryTitle').value = '';
    document.getElementById('categoryEditId').value = '';
    document.getElementById('categoryModalTitle').textContent = '新增分類';
    document.getElementById('addCategoryModal').style.display = 'flex';
}

function editCategory(id, title) {
    document.getElementById('categoryTitle').value = title || '';
    document.getElementById('categoryEditId').value = id;
    document.getElementById('categoryModalTitle').textContent = '修改分類';
    document.getElementById('addCategoryModal').style.display = 'flex';
}

function saveCategory() {
    const title = document.getElementById('categoryTitle').value;
    const editId = document.getElementById('categoryEditId').value;
    if (!title.trim()) {
        alert('請輸入分類名稱');
        return;
    }

    const url = editId
        ? '<?= base_url("admin/content/update-category") ?>/' + editId
        : '<?= base_url("admin/content/add-category") ?>';
    
    $.ajax({
        url: url,
        method: 'POST',
        data: {
            title: title,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.message || '新增失敗');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('請求失敗，請稍後再試');
        }
    });
}

function deleteCategory(id, name) {
    if (!confirm(`確定要刪除分類「${name}」及其所有相片嗎？此操作不可復原！`)) return;
    
    $.ajax({
        url: '<?= base_url("admin/content/delete-category") ?>/' + id,
        method: 'POST',
        data: {
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('✅ 分類已刪除');
                location.reload();
            } else {
                alert(response.message || '刪除失敗');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('請求失敗，請稍後再試');
        }
    });
}

// ===== 相片功能 =====
function uploadPhoto(categoryId) {
    document.getElementById('uploadCategoryId').value = categoryId;
    document.getElementById('uploadPhotoForm').reset();
    document.getElementById('uploadPhotoModal').style.display = 'flex';
}

function editPhotoDesc(categoryId, photoId, desc) {
    const next = prompt('相片說明', desc || '');
    if (next === null) return;

    $.ajax({
        url: '<?= base_url("admin/content/update-category-photo") ?>/' + categoryId + '/' + photoId,
        method: 'POST',
        data: {
            desc: next,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.message || '更新失敗');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('請求失敗，請稍後再試');
        }
    });
}

function deletePhoto(categoryId, photoId) {
    if (!confirm('確定要刪除此相片嗎？')) return;
    
    $.ajax({
        url: '<?= base_url("admin/content/delete-category-photo") ?>/' + categoryId + '/' + photoId,
        method: 'POST',
        data: {
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('✅ 相片已刪除');
                location.reload();
            } else {
                alert(response.message || '刪除失敗');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('請求失敗，請稍後再試');
        }
    });
}

// ===== 上傳表單提交 =====
$('#uploadPhotoForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const categoryId = document.getElementById('uploadCategoryId').value;
    const existingFile = document.getElementById('existingSampleFile')?.value || '';
    const hasNewFile = document.getElementById('uploadPhotoFile')?.files?.length > 0;
    
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    if (!hasNewFile && existingFile) {
        formData.append('filename', existingFile);
        $.ajax({
            url: '<?= base_url("admin/content/attach-existing-photo") ?>/' + categoryId,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('已加入舊相片');
                    location.reload();
                } else {
                    alert(response.message || '加入失敗');
                }
            },
            error: function() {
                alert('請求失敗，請稍後再試');
            }
        });
        return;
    }
    if (!hasNewFile) {
        alert('請上傳新相片，或選擇一張舊相片');
        return;
    }
    
    $.ajax({
        url: '<?= base_url("admin/content/upload-category-photo") ?>/' + categoryId,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('✅ 相片上傳成功');
                location.reload();
            } else {
                alert(response.message || '上傳失敗');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('請求失敗，請稍後再試');
        }
    });
});

// ===== 通用關閉 Modal =====
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

// 點擊背景關閉 Modal
document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});
</script>

<?= $this->endSection() ?>