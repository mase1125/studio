<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    :root {
        --pkg-primary: #e88a2a;
        --pkg-border: #e8edf3;
        --pkg-muted: #64748b;
        --pkg-bg: #f8fafc;
    }

    .pkg-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        padding: 14px 18px;
        background: #fff;
        border: 1px solid var(--pkg-border);
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .pkg-toolbar input,
    .pkg-toolbar select,
    .pkg-form input,
    .pkg-form select,
    .pkg-form textarea {
        border: 1.5px solid var(--pkg-border);
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13px;
        font-family: inherit;
        background: var(--pkg-bg);
    }

    .pkg-toolbar input:focus,
    .pkg-toolbar select:focus,
    .pkg-form input:focus,
    .pkg-form select:focus,
    .pkg-form textarea:focus {
        border-color: var(--pkg-primary);
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, .1);
    }

    .pkg-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 15px;
        border: 0;
        border-radius: 8px;
        background: var(--pkg-primary);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .pkg-btn.secondary {
        background: #fff;
        color: #334155;
        border: 1px solid var(--pkg-border);
    }

    .pkg-btn.danger {
        background: #ef4444;
    }

    .pkg-btn.small {
        padding: 6px 10px;
        font-size: 12px;
    }

    .admin-table th,
    .admin-table td {
        vertical-align: middle;
    }

    .pkg-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .pkg-badge.active { background: #dcfce7; color: #166534; }
    .pkg-badge.inactive { background: #fee2e2; color: #991b1b; }
    .pkg-badge.global { background: #dbeafe; color: #1e40af; }

    .pkg-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .pkg-form-grid .full { grid-column: 1 / -1; }

    .pkg-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
    }

    .pkg-form input[type="text"],
    .pkg-form input[type="number"],
    .pkg-form select,
    .pkg-form textarea { width: 100%; }

    .pkg-form textarea { min-height: 64px; resize: vertical; }

    .pkg-photo-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
        max-height: 440px;
        overflow-y: auto;
        padding: 12px;
        border: 1px solid var(--pkg-border);
        border-radius: 10px;
        background: #fff;
    }

    .pkg-thumb {
        width: 108px;
        color: #334155;
        text-decoration: none;
        font-size: 11px;
    }

    .pkg-thumb img {
        width: 108px;
        height: 108px;
        object-fit: cover;
        display: block;
        border-radius: 8px;
        border: 1px solid var(--pkg-border);
        background: #f8fafc;
    }

    .pkg-thumb span {
        display: block;
        margin-top: 4px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pkg-photo-empty {
        color: #94a3b8;
        font-size: 13px;
        line-height: 1.5;
    }

    .pkg-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }

    @media (max-width: 900px) {
        .pkg-form-grid { grid-template-columns: 1fr; }
        .pkg-form-grid .full { grid-column: 1; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="pkg-toolbar">
        <form method="get" action="<?= base_url('admin/packages') ?>" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; flex:1;">
            <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="搜尋套餐名稱／描述">
            <select name="school_id">
                <option value="">全部適用範圍</option>
                <option value="global" <?= ($filters['school_id'] ?? '') === 'global' ? 'selected' : '' ?>>全校通用</option>
                <?php foreach ($schools as $school): ?>
                    <option value="<?= (int) $school['id'] ?>" <?= (string) ($filters['school_id'] ?? '') === (string) $school['id'] ? 'selected' : '' ?>>
                        <?= esc($school['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="status">
                <option value="">全部狀態</option>
                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>啟用</option>
                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>停用</option>
            </select>
            <button type="submit" class="pkg-btn secondary"><i class="fas fa-search"></i> 搜尋</button>
        </form>
        <button type="button" class="pkg-btn" onclick="openCreatePackage()">
            <i class="fas fa-plus"></i> 新增套餐
        </button>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>套餐名稱</th>
                    <th>適用學校</th>
                    <th>相片張數</th>
                    <th>價格</th>
                    <th>相片數</th>
                    <th>狀態</th>
                    <th style="text-align:right;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($packages)): ?>
                    <tr><td colspan="8" style="text-align:center; color:#94a3b8; padding:30px;">尚未建立任何套餐</td></tr>
                <?php else: ?>
                    <?php foreach ($packages as $package): ?>
                        <?php $mappedCount = (int) ($photo_counts[(int) $package['id']] ?? 0); ?>
                        <tr>
                            <td>#<?= (int) $package['id'] ?></td>
                            <td>
                                <strong><?= esc($package['display_name'] ?? $package['name']) ?></strong>
                                <?php if (!empty($package['description'])): ?>
                                    <div style="font-size:12px; color:#94a3b8;"><?= esc($package['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (empty($package['school_id'])): ?>
                                    <span class="pkg-badge global">全校通用</span>
                                <?php else: ?>
                                    <?= esc($package['school_name'] ?? ('#' . $package['school_id'])) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= (int) $package['photo_limit'] ?> 張</td>
                            <td><strong>$<?= number_format((float) $package['price'], 2) ?></strong></td>
                            <td><?= $mappedCount ?></td>
                            <td>
                                <span class="pkg-badge <?= (int) $package['is_active'] ? 'active' : 'inactive' ?>">
                                    <?= (int) $package['is_active'] ? '啟用' : '停用' ?>
                                </span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <button type="button" class="pkg-btn secondary small" onclick="editPackage(<?= (int) $package['id'] ?>)">
                                    <i class="fas fa-edit"></i> 編輯
                                </button>
                                <form method="post" action="<?= base_url('admin/packages/toggle/' . (int) $package['id']) ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="pkg-btn secondary small" title="切換狀態">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                </form>
                                <form method="post" action="<?= base_url('admin/packages/delete/' . (int) $package['id']) ?>"
                                      style="display:inline;" onsubmit="return confirmDelete('確定要刪除這個套餐嗎？')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="pkg-btn danger small"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pager) && $pager): ?>
        <div style="margin-top:16px;"><?= $pager->links() ?></div>
    <?php endif; ?>
</div>

<div class="admin-card pkg-form" id="packageFormCard" style="margin-top:18px;">
    <h3 id="packageFormTitle" style="margin-bottom:16px;"><i class="fas fa-gift"></i> 新增套餐</h3>

    <form id="packageForm" method="post" action="<?= base_url('admin/packages/save') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="pkgId" value="0">

        <div class="pkg-form-grid">
            <div>
                <label for="pkgName">套餐名稱（中文） *</label>
                <input type="text" name="name" id="pkgName" required maxlength="100" placeholder="例如：套餐A">
            </div>
            <div>
                <label for="pkgNameEn">套餐名稱（English）</label>
                <input type="text" name="name_en" id="pkgNameEn" maxlength="100" placeholder="e.g. Package A">
            </div>
            <div class="full">
                <label for="pkgDesc">套餐描述（中文）</label>
                <input type="text" name="description" id="pkgDesc" maxlength="255">
            </div>
            <div class="full">
                <label for="pkgDescEn">套餐描述（English）</label>
                <input type="text" name="description_en" id="pkgDescEn" maxlength="255">
            </div>
            <div>
                <label for="pkgSchool">適用學校</label>
                <select name="school_id" id="pkgSchool">
                    <option value="global">全校通用</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?= (int) $school['id'] ?>"><?= esc($school['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="pkgLimit">套餐相片張數 *（可大於 10）</label>
                <input type="number" name="photo_limit" id="pkgLimit" min="1" step="1" value="3" required>
            </div>
            <div>
                <label for="pkgPrice">套餐價格（HK$） *</label>
                <input type="number" name="price" id="pkgPrice" min="0" step="0.01" value="0.00" required>
            </div>
            <div>
                <label for="pkgSort">排序</label>
                <input type="number" name="sort_order" id="pkgSort" step="1" value="0">
            </div>
            <div class="full">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" id="pkgActive" value="1" checked style="width:auto;">
                    啟用此套餐
                </label>
            </div>
        </div>

        <div class="full" style="margin-top:18px;">
            <label>此套餐相片 <span id="pkgPhotoCount"></span></label>
            <div class="pkg-photo-preview" id="pkgPhotoPreview"></div>
            <small style="display:block; margin-top:6px; color:#94a3b8;">
                這裡只顯示縮圖。要加入或移出套餐，請到相片管理打開該相片的編輯頁，在「所屬套餐」設定。
            </small>
        </div>

        <div class="pkg-form-actions">
            <button type="submit" class="pkg-btn"><i class="fas fa-save"></i> 儲存套餐</button>
            <button type="button" class="pkg-btn secondary" onclick="resetPackageForm()">清除表單</button>
        </div>
    </form>
</div>

<script>
const packageGetUrl = '<?= base_url('admin/packages/get/') ?>';

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
}

function renderPackagePhotos(photos, isNew) {
    const box = document.getElementById('pkgPhotoPreview');
    const count = document.getElementById('pkgPhotoCount');
    photos = Array.isArray(photos) ? photos : [];
    count.textContent = isNew ? '' : '（' + photos.length + '）';
    if (!photos.length) {
        box.innerHTML = '<div class="pkg-photo-empty">' + (isNew
            ? '新增套餐後，請到相片管理的編輯頁指定所屬套餐。'
            : '此套餐尚未有相片。請到相片管理的編輯頁，在「所屬套餐」指定。') + '</div>';
        return;
    }
    box.innerHTML = photos.map(function (photo) {
        const label = escapeHtml(photo.label || ('相片 #' + photo.id));
        const title = escapeHtml([photo.label, photo.class_name, photo.title].filter(Boolean).join(' · '));
        const thumb = photo.thumb_url
            ? '<img src="' + escapeHtml(photo.thumb_url) + '" alt="' + label + '">'
            : '<img alt="' + label + '">';
        return '<a class="pkg-thumb" href="' + escapeHtml(photo.edit_url) + '" title="' + title + '">'
            + thumb + '<span>' + label + '</span></a>';
    }).join('');
}

function resetPackageForm() {
    document.getElementById('packageForm').reset();
    document.getElementById('pkgId').value = '0';
    document.getElementById('pkgLimit').value = '3';
    document.getElementById('pkgPrice').value = '0.00';
    document.getElementById('pkgSort').value = '0';
    document.getElementById('pkgActive').checked = true;
    document.getElementById('packageFormTitle').innerHTML = '<i class="fas fa-gift"></i> 新增套餐';
    renderPackagePhotos([], true);
}

function openCreatePackage() {
    resetPackageForm();
    document.getElementById('packageFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.getElementById('pkgName').focus();
}

function editPackage(id) {
    fetch(packageGetUrl + id, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (!res.success) {
            alert('無法載入套餐資料');
            return;
        }

        const pkg = res.data.package || {};

        document.getElementById('packageFormTitle').innerHTML = '<i class="fas fa-edit"></i> 編輯套餐 #' + id;
        document.getElementById('pkgId').value = id;
        document.getElementById('pkgName').value = pkg.name || '';
        document.getElementById('pkgNameEn').value = pkg.name_en || '';
        document.getElementById('pkgDesc').value = pkg.description || '';
        document.getElementById('pkgDescEn').value = pkg.description_en || '';
        document.getElementById('pkgSchool').value = pkg.school_id ? String(pkg.school_id) : 'global';
        document.getElementById('pkgLimit').value = pkg.photo_limit || 1;
        document.getElementById('pkgPrice').value = Number(pkg.price || 0).toFixed(2);
        document.getElementById('pkgSort').value = pkg.sort_order || 0;
        document.getElementById('pkgActive').checked = Number(pkg.is_active) === 1;
        renderPackagePhotos(res.data.photos || [], false);

        document.getElementById('packageFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    })
    .catch(() => alert('載入失敗，請稍後再試'));
}

renderPackagePhotos([], true);
</script>

<?= $this->endSection() ?>
