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

    .pkg-item {
        border: 1px solid var(--pkg-border);
        border-radius: 10px;
        padding: 12px;
        margin-top: 10px;
        background: #fff;
    }

    .pkg-item-grid {
        display: grid;
        grid-template-columns: 1.4fr .8fr .9fr .5fr;
        gap: 10px;
    }

    .pkg-specs, .pkg-slots {
        margin-top: 10px;
    }

    .pkg-specs {
        max-height: 160px;
        overflow: auto;
        padding: 8px;
        border: 1px solid var(--pkg-border);
        border-radius: 8px;
        background: var(--pkg-bg);
    }

    .pkg-specs label, .pkg-slot {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 12px;
        margin: 4px 0;
    }

    .pkg-slot select, .pkg-slot input { flex: 1; }

    @media (max-width: 900px) {
        .pkg-form-grid, .pkg-item-grid { grid-template-columns: 1fr; }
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
                    <th>套餐內容</th>
                    <th>價格</th>
                    <th>狀態</th>
                    <th style="text-align:right;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($packages)): ?>
                    <tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:30px;">尚未建立任何套餐</td></tr>
                <?php else: ?>
                    <?php foreach ($packages as $package): ?>
                        <tr>
                            <td>#<?= (int) $package['id'] ?></td>
                            <td>
                                <strong><?= esc($package['display_name'] ?? $package['name']) ?></strong>
                                <?php if (!empty($package['description'])): ?>
                                    <div style="font-size:12px; color:#94a3b8;"><?= esc($package['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $schoolLabel = trim((string) ($package['school_name'] ?? ''));
                                if ($schoolLabel === '') {
                                    $schoolLabel = !empty($package['school_id']) ? ('#' . (int) $package['school_id']) : '全校通用';
                                }
                                ?>
                                <span class="pkg-badge <?= empty($schoolLabel) || $schoolLabel === '全校通用' ? 'global' : '' ?>"><?= esc($schoolLabel) ?></span>
                            </td>
                            <td style="font-size:12px; max-width:360px;"><?= esc($item_summaries[(int) $package['id']] ?? '') ?></td>
                            <td><strong>$<?= number_format((float) $package['price'], 2) ?></strong></td>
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
                <label for="pkgDesc">補充說明（中文，最多 255 字，不是套餐項目）</label>
                <textarea name="description" id="pkgDesc" maxlength="255"></textarea>
            </div>
            <div class="full">
                <label for="pkgDescEn">補充說明（English，最多 255 字）</label>
                <textarea name="description_en" id="pkgDescEn" maxlength="255"></textarea>
            </div>
            <div>
                <label for="pkgSchool">適用學校（可多選）</label>
                <select name="school_ids[]" id="pkgSchool" multiple size="7" style="width:100%;">
                    <option value="global" selected>全校通用</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?= (int) $school['id'] ?>"><?= esc($school['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p style="margin:4px 0 0; color:#64748b; font-size:12px;">可按住 Ctrl／⌘ 多選。選「全校通用」即不分學校；只適用個別學校時請取消「全校通用」再選學校。</p>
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

        <input type="hidden" name="items_present" value="1">
        <div style="margin-top:18px;">
            <label>套餐項目</label>
            <p style="margin:0 0 8px; color:#64748b; font-size:12px;">每一行是一個名額。這裡是設定規格屬於哪個套餐的唯一地方：勾選的規格會歸入本套餐，並用來填這一行；全部取消勾選的規格會變回單張計價。已屬其他套餐的規格不能勾選。相片不用指定套餐。</p>
            <div id="pkgItems"></div>
            <button type="button" class="pkg-btn secondary" style="margin-top:10px;" onclick="addPackageItem()"><i class="fas fa-plus"></i> 新增項目</button>
        </div>

        <div class="pkg-form-actions">
            <button type="submit" class="pkg-btn"><i class="fas fa-save"></i> 儲存套餐</button>
            <button type="button" class="pkg-btn secondary" onclick="resetPackageForm()">清除表單</button>
        </div>
    </form>
</div>

<script>
const packageGetUrl = '<?= base_url('admin/packages/get/') ?>';
const pkgTypes = <?= json_encode(array_map(static function ($type) {
    return ['id' => (int) $type['id'], 'name' => (string) $type['name']];
}, $photo_types ?? []), JSON_UNESCAPED_UNICODE) ?>;
const pkgSpecs = <?= json_encode(array_map(static function ($spec) {
    return [
        'id' => (int) $spec['id'],
        'name' => trim((string) $spec['name'] . (!empty($spec['size']) ? ' ' . $spec['size'] : '')),
        'school_id' => $spec['school_id'] === null ? '' : (string) $spec['school_id'],
        'package_id' => empty($spec['package_id']) ? 0 : (int) $spec['package_id'],
        'package_name' => (string) ($spec['package_name'] ?? ''),
    ];
}, $specs ?? []), JSON_UNESCAPED_UNICODE) ?>;
let pkgItemSeq = 0;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
}

function typeOptions(selected) {
    return pkgTypes.map(function (type) {
        return '<option value="' + type.id + '"' + (Number(selected) === type.id ? ' selected' : '') + '>' + escapeHtml(type.name) + '</option>';
    }).join('');
}

function currentPackageId() {
    return Number(document.getElementById('pkgId').value || 0);
}

function selectedSchoolValues() {
    const el = document.getElementById('pkgSchool');
    if (!el) {
        return [];
    }
    return Array.from(el.selectedOptions || [])
        .map(function (option) { return String(option.value); })
        .filter(function (value) { return value !== '' && value !== 'global'; });
}

function isGlobalSchoolSelected() {
    const el = document.getElementById('pkgSchool');
    if (!el) {
        return false;
    }
    return Array.from(el.selectedOptions || []).some(function (option) { return option.value === 'global'; });
}

function setSchoolSelection(ids) {
    const el = document.getElementById('pkgSchool');
    if (!el) {
        return;
    }
    const wanted = (Array.isArray(ids) ? ids : []).map(String);
    const global = wanted.length === 0 || wanted.indexOf('0') >= 0 || wanted.indexOf('global') >= 0;
    Array.from(el.options).forEach(function (option) {
        if (option.value === 'global') {
            option.selected = global;
        } else {
            option.selected = !global && wanted.indexOf(option.value) >= 0;
        }
    });
}

function specsForSchool() {
    if (isGlobalSchoolSelected()) {
        return pkgSpecs.slice();
    }
    const schools = selectedSchoolValues();
    if (schools.length === 0) {
        return pkgSpecs.slice();
    }
    return pkgSpecs.filter(function (spec) {
        return spec.school_id === '' || schools.indexOf(spec.school_id) >= 0;
    });
}

// '' = can be ticked here (unassigned, or already this package); otherwise the other package's name.
function specForeignOwner(spec) {
    const owner = Number(spec.package_id || 0);
    if (owner <= 0 || owner === currentPackageId()) {
        return '';
    }
    return spec.package_name || ('套餐 #' + owner);
}

function specPickerMessage() {
    if (currentPackageId() <= 0) {
        return '請先儲存套餐，再回來勾選屬於本套餐的規格。';
    }
    return '此學校未有規格';
}
function addPackageItem(data) {
    data = data || { kind: 'included', name: '', photo_type_id: '', limit: 1, spec_ids: [], slots: [] };
    const index = pkgItemSeq++;
    const box = document.createElement('div');
    box.className = 'pkg-item';
    box.dataset.index = String(index);
    const selectedSpecs = (data.spec_ids || []).map(Number);
    const isNewPackage = currentPackageId() <= 0;
    const specHtml = isNewPackage ? '' : specsForSchool().map(function (spec) {
        const foreign = specForeignOwner(spec);
        const checked = selectedSpecs.indexOf(spec.id) >= 0 ? ' checked' : '';
        const disabled = foreign !== '' ? ' disabled' : '';
        const note = foreign !== ''
            ? ' <span style="color:#b45309;">（已屬 ' + escapeHtml(foreign) + '，不能勾選）</span>'
            : (Number(spec.package_id || 0) === 0 ? ' <span style="color:#94a3b8;">（未屬套餐，勾選即歸入本套餐）</span>' : '');
        return '<label' + (foreign !== '' ? ' style="color:#94a3b8;"' : '') + '><input type="checkbox" name="items[' + index + '][spec_ids][]" value="' + spec.id + '"' + checked + disabled + '> ' + escapeHtml(spec.name) + note + '</label>';
    }).join('');
    box.innerHTML = ''
        + '<div class="pkg-item-grid">'
        + '<div><label>項目名稱</label><input type="text" name="items[' + index + '][name]" value="' + escapeHtml(data.name || '') + '" maxlength="150"></div>'
        + '<div><label>種類</label><select name="items[' + index + '][kind]" onchange="toggleItemKind(this)">'
        + '<option value="included"' + (data.kind === 'included' ? ' selected' : '') + '>內含</option>'
        + '<option value="addon"' + (data.kind === 'addon' ? ' selected' : '') + '>加購</option>'
        + '<option value="album"' + (data.kind === 'album' ? ' selected' : '') + '>相冊</option>'
        + '</select></div>'
        + '<div class="item-type"><label>相片分類</label><select name="items[' + index + '][photo_type_id]"><option value="">請選擇</option>' + typeOptions(data.photo_type_id) + '</select></div>'
        + '<div class="item-limit"><label>數量</label><input type="number" name="items[' + index + '][limit_count]" min="1" step="1" value="' + (parseInt(data.limit, 10) || 1) + '"></div>'
        + '</div>'
        + '<div class="pkg-specs"><div style="font-size:12px;font-weight:600;margin-bottom:4px;">本行可用規格（勾選即歸入本套餐）</div>' + (specHtml || '<span style="color:#94a3b8;">' + escapeHtml(specPickerMessage()) + '</span>') + '</div>'
        + '<div class="pkg-slots"><div style="font-size:12px;font-weight:600;">相冊內容</div><div class="slot-list"></div>'
        + '<button type="button" class="pkg-btn secondary small add-slot-btn" style="margin-top:6px;" onclick="addAlbumSlot(this)">新增相冊格</button></div>'
        + '<button type="button" class="pkg-btn danger small" style="margin-top:8px;" onclick="this.parentNode.remove()">移除項目</button>';
    document.getElementById('pkgItems').appendChild(box);
    // Use the dedicated add button: after the first slot, '.pkg-slots button' would match a slot's delete button.
    (data.slots || []).forEach(function (slot) { addAlbumSlot(box.querySelector('.pkg-slots .add-slot-btn'), slot); });
    toggleItemKind(box.querySelector('select[name$="[kind]"]'));
}

function addAlbumSlot(button, data) {
    data = data || { name: '', photo_type_id: '', spec_id: '', limit: 1 };
    const item = button.closest('.pkg-item');
    const index = item.dataset.index;
    const slotIndex = item.querySelectorAll('.pkg-slot').length;
    const specs = currentPackageId() <= 0 ? '' : specsForSchool().map(function (spec) {
        const foreign = specForeignOwner(spec);
        const label = spec.name + (foreign !== '' ? '（已屬 ' + foreign + '，不能選）' : '');
        return '<option value="' + spec.id + '"' + (Number(data.spec_id) === spec.id ? ' selected' : '') + (foreign !== '' ? ' disabled' : '') + '>' + escapeHtml(label) + '</option>';
    }).join('');
    const row = document.createElement('div');
    row.className = 'pkg-slot';
    row.innerHTML = ''
        + '<input type="text" name="items[' + index + '][slots][' + slotIndex + '][name]" value="' + escapeHtml(data.name || '') + '" placeholder="例如：相冊內頁" maxlength="150">'
        + '<select name="items[' + index + '][slots][' + slotIndex + '][photo_type_id]"><option value="">分類</option>' + typeOptions(data.photo_type_id) + '</select>'
        + '<select name="items[' + index + '][slots][' + slotIndex + '][spec_id]"><option value="">' + (currentPackageId() <= 0 ? '請先儲存套餐' : '規格') + '</option>' + specs + '</select>'
        + '<input type="number" name="items[' + index + '][slots][' + slotIndex + '][limit_count]" min="1" step="1" value="' + (parseInt(data.limit, 10) || 1) + '" style="max-width:80px;">'
        + '<button type="button" class="pkg-btn danger small" onclick="this.parentNode.remove()">刪</button>';
    button.closest('.pkg-slots').querySelector('.slot-list').appendChild(row);
}

function toggleItemKind(select) {
    const item = select.closest('.pkg-item');
    const album = select.value === 'album';
    item.querySelector('.pkg-specs').style.display = album ? 'none' : '';
    item.querySelector('.pkg-slots').style.display = album ? '' : 'none';
    item.querySelector('.item-limit').style.display = album ? 'none' : '';
}

function renderPackageItems(items) {
    pkgItemSeq = 0;
    document.getElementById('pkgItems').innerHTML = '';
    const rows = Array.isArray(items) && items.length ? items : [{ kind: 'included', name: '', limit: 1, spec_ids: [], slots: [] }];
    rows.forEach(function (item) { addPackageItem(item); });
}

function resetPackageForm() {
    document.getElementById('packageForm').reset();
    document.getElementById('pkgId').value = '0';
    document.getElementById('pkgPrice').value = '0.00';
    document.getElementById('pkgSort').value = '0';
    document.getElementById('pkgActive').checked = true;
    document.getElementById('packageFormTitle').innerHTML = '<i class="fas fa-gift"></i> 新增套餐';
    renderPackageItems([]);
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
        const schoolIds = Array.isArray(pkg.school_ids) ? pkg.school_ids : (pkg.school_id ? [pkg.school_id] : [0]);
        setSchoolSelection(schoolIds);
        document.getElementById('pkgPrice').value = Number(pkg.price || 0).toFixed(2);
        document.getElementById('pkgSort').value = pkg.sort_order || 0;
        document.getElementById('pkgActive').checked = Number(pkg.is_active) === 1;
        renderPackageItems(res.data.items || []);

        document.getElementById('packageFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    })
    .catch(() => alert('載入失敗，請稍後再試'));
}

document.getElementById('pkgSchool').addEventListener('change', function () {
    const current = [];
    document.querySelectorAll('#pkgItems .pkg-item').forEach(function (item) {
        current.push({
            kind: item.querySelector('select[name$="[kind]"]').value,
            name: item.querySelector('input[name$="[name]"]').value,
            photo_type_id: item.querySelector('select[name$="[photo_type_id]"]').value,
            limit: item.querySelector('input[name$="[limit_count]"]').value,
            spec_ids: Array.from(item.querySelectorAll('.pkg-specs input:checked')).map(function (input) { return Number(input.value); }),
            slots: Array.from(item.querySelectorAll('.pkg-slot')).map(function (slot) {
                return {
                    name: slot.querySelector('input[type="text"]').value,
                    photo_type_id: slot.querySelectorAll('select')[0].value,
                    spec_id: slot.querySelectorAll('select')[1].value,
                    limit: slot.querySelector('input[type="number"]').value
                };
            })
        });
    });
    renderPackageItems(current);
});
renderPackageItems([]);
</script>

<?= $this->endSection() ?>
