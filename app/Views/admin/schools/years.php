<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .year-form {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr;
        gap: 15px;
        align-items: end;
    }
    .year-form .form-group {
        margin-bottom: 0;
    }
    .year-form .form-group label {
        font-size: 12px;
        color: var(--admin-text-light);
        display: block;
        margin-bottom: 3px;
    }
    .year-form .form-group input,
    .year-form .form-group select {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s;
    }
    .year-form .form-group input:focus,
    .year-form .form-group select:focus {
        border-color: var(--admin-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    .year-card {
        background: #fff;
        border-radius: var(--admin-radius);
        padding: 15px 20px;
        box-shadow: var(--admin-shadow);
        border-left: 4px solid var(--admin-border);
        transition: var(--admin-transition);
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .year-card.current {
        border-left-color: #28a745;
    }
    .year-card .year-name {
        font-size: 16px;
        font-weight: 600;
        color: var(--admin-text);
    }
    .year-card .year-date {
        font-size: 13px;
        color: var(--admin-text-light);
    }
    .year-card .year-status {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .year-card .year-status.current {
        background: #d4edda;
        color: #155724;
    }
    .year-card .year-status.inactive {
        background: #f8f9fa;
        color: #6c757d;
    }
    .year-card .year-actions {
        display: flex;
        gap: 8px;
    }
    .btn-sm {
        padding: 4px 12px;
        font-size: 12px;
    }
    @media (max-width: 768px) {
        .year-form {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 480px) {
        .year-form {
            grid-template-columns: 1fr;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<!-- 新增學年 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-plus-circle"></i> 新增學年</div>
    <form action="<?= base_url('admin/schools/years/add') ?>" method="post">
        <?= csrf_field() ?>
        <div class="year-form">
            <div class="form-group">
                <label>學年名稱 <span style="color:red;">*</span></label>
                <input type="text" name="name" placeholder="如: 2025-2026 年度" required>
            </div>
            <div class="form-group">
                <label>開始日期 <span style="color:red;">*</span></label>
                <input type="date" name="start_date" required>
            </div>
            <div class="form-group">
                <label>結束日期 <span style="color:red;">*</span></label>
                <input type="date" name="end_date" required>
            </div>
            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="fas fa-plus"></i> 新增學年
                </button>
            </div>
        </div>
    </form>
</div>

<!-- 學年列表 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-calendar-alt"></i> 學年列表</div>
    
    <?php if (empty($years)): ?>
    <div style="text-align:center; padding:30px 20px; color:#999;">暫無學年</div>
    <?php else: ?>
    <?php foreach ($years as $year): ?>
    <div class="year-card <?= $year['is_current'] ? 'current' : '' ?>">
        <div>
            <span class="year-name"><?= $year['name'] ?></span>
            <span class="year-date">
                <i class="far fa-calendar-alt"></i> 
                <?= date('Y-m-d', strtotime($year['start_date'])) ?> 
                ~ 
                <?= date('Y-m-d', strtotime($year['end_date'])) ?>
            </span>
        </div>
        <div>
            <span class="year-status <?= $year['is_current'] ? 'current' : 'inactive' ?>">
                <?= $year['is_current'] ? '✅ 當前學年' : '⏳ 非當前' ?>
            </span>
        </div>
        <div class="year-actions">
            <?php if (!$year['is_current']): ?>
            <button class="btn btn-success btn-sm" onclick="setCurrent(<?= $year['id'] ?>)">
                <i class="fas fa-check"></i> 設為當前
            </button>
            <?php endif; ?>
            <button class="btn btn-primary btn-sm" onclick="editYear(<?= $year['id'] ?>)">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-danger btn-sm" onclick="deleteYear(<?= $year['id'] ?>, '<?= $year['name'] ?>')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- 編輯 Modal -->
<div id="editYearModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:var(--admin-radius); padding:30px; max-width:500px; width:90%; max-height:90vh; overflow-y:auto;">
        <h3 style="margin-bottom:20px;"><i class="fas fa-edit" style="color:var(--admin-accent);"></i> 編輯學年</h3>
        <form id="editYearForm" action="" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="edit-year-id">
            <div class="form-group" style="margin-bottom:15px;">
                <label>學年名稱 <span style="color:red;">*</span></label>
                <input type="text" name="name" id="edit-year-name" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:15px;">
                <label>開始日期 <span style="color:red;">*</span></label>
                <input type="date" name="start_date" id="edit-year-start" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:15px;">
                <label>結束日期 <span style="color:red;">*</span></label>
                <input type="date" name="end_date" id="edit-year-end" class="form-control" required>
            </div>
            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> 儲存</button>
                <button type="button" class="btn btn-secondary" onclick="closeEditYearModal()">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
function editYear(id) {
    const card = document.querySelector(`.year-card:has(button[onclick*="editYear(${id})"])`);
    if (!card) return;
    
    const name = card.querySelector('.year-name')?.textContent.trim() || '';
    const dateText = card.querySelector('.year-date')?.textContent || '';
    const dates = dateText.match(/\d{4}-\d{2}-\d{2}/g) || [];
    
    document.getElementById('edit-year-id').value = id;
    document.getElementById('edit-year-name').value = name;
    document.getElementById('edit-year-start').value = dates[0] || '';
    document.getElementById('edit-year-end').value = dates[1] || '';
    
    // 設置表單 action 和 method
    const form = document.getElementById('editYearForm');
    form.action = '<?= base_url("admin/schools/years/edit") ?>/' + id;
    form.method = 'POST';
    
    document.getElementById('editYearModal').style.display = 'flex';
}

function closeEditYearModal() {
    document.getElementById('editYearModal').style.display = 'none';
}
function setCurrent(id) {
    if (!confirm('確定要將此學年設為當前學年嗎？')) return;
    
    // 獲取 CSRF token
    var csrfName = '<?= csrf_token() ?>';
    var csrfHash = '<?= csrf_hash() ?>';
    
    var data = { id: id };
    data[csrfName] = csrfHash;
    
    $.ajax({
        url: '<?= base_url("admin/schools/years/set-current") ?>/' + id,
        method: 'POST',
        data: data,
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || '操作失敗');
            }
        },
        error: function(xhr) {
            var msg = '操作失敗，請稍後再試';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            alert(msg);
        }
    });
}

function deleteYear(id, name) {
    if (!confirm(`確定要刪除「${name}」嗎？此操作不可復原！`)) return;
    
    var csrfName = '<?= csrf_token() ?>';
    var csrfHash = '<?= csrf_hash() ?>';
    
    var data = {};
    data[csrfName] = csrfHash;
    
    $.ajax({
        url: '<?= base_url("admin/schools/years/delete") ?>/' + id,
        method: 'POST',
        data: data,
        dataType: 'json',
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