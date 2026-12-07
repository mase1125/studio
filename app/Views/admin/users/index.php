<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .user-form {
        display: grid;
        grid-template-columns: 1.1fr 1.2fr 1fr 0.8fr 1fr auto;
        gap: 12px;
        align-items: end;
    }
    .user-form .form-group label {
        font-size: 12px;
        color: var(--admin-text-light);
        display: block;
        margin-bottom: 3px;
    }
    .user-form .form-group input,
    .user-form .form-group select {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
    }
    .user-card {
        background: #fff;
        border-radius: var(--admin-radius);
        padding: 15px 20px;
        box-shadow: var(--admin-shadow);
        border-left: 4px solid var(--admin-border);
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .user-card.inactive { opacity: 0.7; }
    .user-card .user-name { font-size: 16px; font-weight: 600; }
    .user-card .user-meta { font-size: 13px; color: var(--admin-text-light); }
    .role-badge, .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .role-badge.admin { background: #fff3e0; color: #e65100; }
    .role-badge.manager { background: #e3f2fd; color: #1565c0; }
    .role-badge.staff { background: #f3e5f5; color: #6a1b9a; }
    .status-badge.on { background: #d4edda; color: #155724; }
    .status-badge.off { background: #f8d7da; color: #721c24; }
    .user-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }
    .user-modal.show { display: flex; }
    .user-modal .panel {
        background: #fff;
        border-radius: var(--admin-radius);
        padding: 28px;
        max-width: 520px;
        width: 92%;
        max-height: 90vh;
        overflow-y: auto;
    }
    .user-modal .form-group { margin-bottom: 14px; }
    .user-modal label { font-size: 13px; display: block; margin-bottom: 4px; }
    .user-modal input, .user-modal select {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
    }
    @media (max-width: 1100px) {
        .user-form { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 640px) {
        .user-form { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-user-plus"></i> 新增後台用戶</div>
    <form action="<?= base_url('admin/users/add') ?>" method="post">
        <?= csrf_field() ?>
        <div class="user-form">
            <div class="form-group">
                <label>使用者名稱 <span style="color:red;">*</span></label>
                <input type="text" name="username" value="<?= esc(old('username')) ?>" required>
            </div>
            <div class="form-group">
                <label>姓名 <span style="color:red;">*</span></label>
                <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
            </div>
            <div class="form-group">
                <label>電郵 <span style="color:red;">*</span></label>
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
            </div>
            <div class="form-group">
                <label>角色</label>
                <select name="role">
                    <?php foreach ($roles as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= old('role') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>密碼 <span style="color:red;">*</span></label>
                <input type="password" name="password" minlength="6" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label>&nbsp;</label>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> 新增
                </button>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-users-cog"></i> 用戶列表</div>

    <?php if (empty($admins)): ?>
    <div style="text-align:center; padding:30px 20px; color:#999;">尚未有後台用戶</div>
    <?php else: ?>
    <?php foreach ($admins as $admin): ?>
    <div class="user-card <?= (int)$admin['is_active'] === 1 ? '' : 'inactive' ?>">
        <div>
            <div class="user-name">
                <?= esc($admin['name']) ?>
                <?php if ((int)$admin['id'] === (int)$current_id): ?>
                <span style="font-size:12px; color:#e88a2a;">（目前登入）</span>
                <?php endif; ?>
            </div>
            <div class="user-meta">
                <?= esc($admin['username']) ?> · <?= esc($admin['email']) ?>
            </div>
        </div>
        <div>
            <span class="role-badge <?= esc($admin['role']) ?>"><?= esc($roles[$admin['role']] ?? $admin['role']) ?></span>
            <span class="status-badge <?= (int)$admin['is_active'] === 1 ? 'on' : 'off' ?>">
                <?= (int)$admin['is_active'] === 1 ? '啟用' : '停用' ?>
            </span>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="button" class="btn btn-primary btn-sm" onclick='openEdit(<?= json_encode([
                'id' => (int)$admin['id'],
                'username' => $admin['username'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
                'is_active' => (int)$admin['is_active'],
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_TAG) ?>)'>
                <i class="fas fa-edit"></i>
            </button>
            <?php if ((int)$admin['id'] !== (int)$current_id): ?>
            <form action="<?= base_url('admin/users/delete/' . $admin['id']) ?>" method="post" onsubmit="return confirm('確定刪除 <?= esc($admin['name']) ?>？');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<div id="editUserModal" class="user-modal">
    <div class="panel">
        <h3 style="margin-bottom:18px;"><i class="fas fa-edit" style="color:var(--admin-accent);"></i> 編輯用戶</h3>
        <form id="editUserForm" action="" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>使用者名稱 <span style="color:red;">*</span></label>
                <input type="text" name="username" id="edit-username" required>
            </div>
            <div class="form-group">
                <label>姓名 <span style="color:red;">*</span></label>
                <input type="text" name="name" id="edit-name" required>
            </div>
            <div class="form-group">
                <label>電郵 <span style="color:red;">*</span></label>
                <input type="email" name="email" id="edit-email" required>
            </div>
            <div class="form-group">
                <label>角色</label>
                <select name="role" id="edit-role">
                    <?php foreach ($roles as $value => $label): ?>
                    <option value="<?= esc($value) ?>"><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>新密碼</label>
                <input type="password" name="password" id="edit-password" minlength="6" autocomplete="new-password" placeholder="留空表示不更改">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" id="edit-active" style="width:auto;" onchange="document.getElementById('edit-active-value').value = this.checked ? '1' : '0'">
                    啟用此帳號
                </label>
                <input type="hidden" name="is_active" id="edit-active-value" value="1">
            </div>
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeEdit()">取消</button>
                <button type="submit" class="btn btn-primary">儲存</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
function openEdit(user) {
    document.getElementById('editUserForm').action = '<?= base_url('admin/users/edit') ?>/' + user.id;
    document.getElementById('edit-username').value = user.username || '';
    document.getElementById('edit-name').value = user.name || '';
    document.getElementById('edit-email').value = user.email || '';
    document.getElementById('edit-role').value = user.role || 'staff';
    document.getElementById('edit-password').value = '';
    document.getElementById('edit-active').checked = String(user.is_active) === '1';
    document.getElementById('edit-active-value').value = String(user.is_active) === '1' ? '1' : '0';
    document.getElementById('editUserModal').classList.add('show');
}
function closeEdit() {
    document.getElementById('editUserModal').classList.remove('show');
}
document.getElementById('editUserModal').addEventListener('click', function (e) {
    if (e.target === this) closeEdit();
});
</script>
<?= $this->endSection() ?>
