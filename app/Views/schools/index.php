<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .school-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .school-form .form-group {
        margin-bottom: 0;
    }
    .school-form .form-group.full-width {
        grid-column: 1 / -1;
    }
    .school-card {
        background: #fff;
        border-radius: var(--admin-radius);
        padding: 20px;
        box-shadow: var(--admin-shadow);
        border-left: 4px solid var(--admin-accent);
        transition: var(--admin-transition);
        margin-bottom: 15px;
    }
    .school-card:hover {
        transform: translateX(4px);
        box-shadow: var(--shadow-hover);
    }
    .school-card .school-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--admin-text);
    }
    .school-card .school-code {
        display: inline-block;
        background: var(--admin-bg);
        padding: 2px 12px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
        color: var(--admin-text-light);
    }
    .school-card .school-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 8px;
        font-size: 13px;
        color: var(--admin-text-light);
    }
    .school-card .school-meta i {
        color: var(--admin-accent);
        width: 18px;
    }
    .school-card .school-actions {
        margin-top: 12px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .current-badge {
        display: inline-block;
        background: #28a745;
        color: #fff;
        padding: 1px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        margin-left: 8px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 4px;
        font-size: 14px;
    }
    .form-group .help-text {
        font-size: 12px;
        color: #999;
        margin-top: 3px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--admin-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- 新增學校 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-plus-circle"></i> 新增學校</div>
    <form action="<?= base_url('admin/schools/add') ?>" method="post">
        <?= csrf_field() ?>
        <div class="school-form">
            <div class="form-group">
                <label>學校名稱 <span style="color:red;">*</span></label>
                <input type="text" name="name" placeholder="如: 聖瑪利亞小學" required>
            </div>
            <div class="form-group">
                <label>學校代碼 <span style="color:red;">*</span></label>
                <input type="text" name="code" placeholder="如: STP" required style="text-transform:uppercase;">
                <span class="help-text">用於生成學生帳號，建議 2-4 個大寫字母</span>
            </div>
            <div class="form-group">
                <label>學年 <span style="color:red;">*</span></label>
                <select name="academic_year_id" required>
                    <option value="">-- 選擇學年 --</option>
                    <?php foreach ($years as $id => $name): ?>
                    <option value="<?= $id ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>聯絡人</label>
                <input type="text" name="contact_person" placeholder="聯絡人姓名">
            </div>
            <div class="form-group">
                <label>聯絡電話</label>
                <input type="text" name="contact_phone" placeholder="聯絡電話">
            </div>
            <div class="form-group full-width">
                <label>地址</label>
                <input type="text" name="address" placeholder="學校地址">
            </div>
            <div class="form-group full-width">
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> 新增學校</button>
            </div>
        </div>
    </form>
</div>

<!-- 學校列表 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-school"></i> 學校列表</div>
    
    <?php if (empty($schools)): ?>
    <div style="text-align:center; padding:30px 20px; color:#999;">暫無學校</div>
    <?php else: ?>
    <?php foreach ($schools as $school): ?>
    <div class="school-card">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
            <div>
                <span class="school-name"><?= $school['name'] ?></span>
                <span class="school-code"><?= $school['code'] ?></span>
                <?php if ($school['is_current']): ?>
                <span class="current-badge"><i class="fas fa-check"></i> 當前學年</span>
                <?php endif; ?>
            </div>
            <div style="font-size:13px; color:var(--admin-text-light);">
                <span><i class="fas fa-calendar-alt"></i> <?= $school['year_name'] ?? '未設定學年' ?></span>
            </div>
        </div>
        
        <div class="school-meta">
            <?php if ($school['contact_person']): ?>
            <span><i class="fas fa-user"></i> <?= $school['contact_person'] ?></span>
            <?php endif; ?>
            <?php if ($school['contact_phone']): ?>
            <span><i class="fas fa-phone"></i> <?= $school['contact_phone'] ?></span>
            <?php endif; ?>
            <?php if ($school['address']): ?>
            <span><i class="fas fa-map-marker-alt"></i> <?= $school['address'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="school-actions">
            <button class="btn btn-primary btn-sm" onclick="editSchool(<?= $school['id'] ?>)">
                <i class="fas fa-edit"></i> 編輯
            </button>
            <a href="<?= base_url('admin/roster?school_id=' . $school['id']) ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-users"></i> 名冊
            </a>
            <a href="<?= base_url('admin/photos?school_id=' . $school['id']) ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-images"></i> 相片
            </a>
            <button class="btn btn-danger btn-sm" onclick="deleteSchool(<?= $school['id'] ?>, '<?= $school['name'] ?>')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- 編輯 Modal -->
<div id="editSchoolModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:var(--admin-radius); padding:30px; max-width:600px; width:90%; max-height:90vh; overflow-y:auto;">
        <h3 style="margin-bottom:20px;"><i class="fas fa-edit" style="color:var(--admin-accent);"></i> 編輯學校</h3>
        <form id="editSchoolForm" action="" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="edit-school-id">
            <div class="school-form">
                <div class="form-group">
                    <label>學校名稱 <span style="color:red;">*</span></label>
                    <input type="text" name="name" id="edit-school-name" required>
                </div>
                <div class="form-group">
                    <label>學校代碼 <span style="color:red;">*</span></label>
                    <input type="text" name="code" id="edit-school-code" required style="text-transform:uppercase;">
                </div>
                <div class="form-group">
                    <label>學年 <span style="color:red;">*</span></label>
                    <select name="academic_year_id" id="edit-school-year" required>
                        <?php foreach ($years as $id => $name): ?>
                        <option value="<?= $id ?>"><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>聯絡人</label>
                    <input type="text" name="contact_person" id="edit-school-contact">
                </div>
                <div class="form-group">
                    <label>聯絡電話</label>
                    <input type="text" name="contact_phone" id="edit-school-phone">
                </div>
                <div class="form-group full-width">
                    <label>地址</label>
                    <input type="text" name="address" id="edit-school-address">
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> 儲存</button>
                <button type="button" class="btn btn-secondary" onclick="closeEditSchoolModal()">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSchool(id) {
    const card = document.querySelector(`.school-card:has(button[onclick*="editSchool(${id})"])`);
    if (!card) return;
    
    const name = card.querySelector('.school-name')?.textContent.trim() || '';
    const code = card.querySelector('.school-code')?.textContent.trim() || '';
    const meta = card.querySelectorAll('.school-meta span');
    
    document.getElementById('edit-school-id').value = id;
    document.getElementById('edit-school-name').value = name;
    document.getElementById('edit-school-code').value = code;
    
    meta.forEach(el => {
        const text = el.textContent.trim();
        if (text.match(/[0-9]{4,}/)) {
            document.getElementById('edit-school-phone').value = text;
        } else if (text.includes('Unit') || text.includes('Road') || text.includes('Street')) {
            document.getElementById('edit-school-address').value = text;
        } else if (text && !text.match(/[0-9]{4,}/)) {
            document.getElementById('edit-school-contact').value = text;
        }
    });
    
    document.getElementById('editSchoolForm').action = '<?= base_url("admin/schools/edit") ?>/' + id;
    document.getElementById('editSchoolModal').style.display = 'flex';
}

function closeEditSchoolModal() {
    document.getElementById('editSchoolModal').style.display = 'none';
}

function deleteSchool(id, name) {
    if (!confirm(`確定要刪除「${name}」嗎？此操作會同時刪除所有相關數據！`)) return;
    
    $.ajax({
        url: '<?= base_url("admin/schools/delete") ?>/' + id,
        method: 'POST',
        success: function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || '刪除失敗');
            }
        }
    });
}
</script>

<?= $this->endSection() ?>