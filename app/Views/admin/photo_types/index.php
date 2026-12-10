<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .pt-note {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 16px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
    .pt-add {
        display: grid;
        grid-template-columns: 1.4fr 1.4fr 110px 130px auto;
        gap: 12px;
        align-items: end;
    }
    .pt-add label,
    .pt-table label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #475569;
    }
    .pt-add input[type="text"],
    .pt-add input[type="number"],
    .pt-table input[type="text"],
    .pt-table input[type="number"] {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
    }
    .pt-table td {
        vertical-align: middle;
    }
    .pt-inline {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: flex-end;
        white-space: nowrap;
    }
    .pt-usage {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
    }
    .pt-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .pt-badge.active { background: #dcfce7; color: #166534; }
    .pt-badge.inactive { background: #f1f5f9; color: #64748b; }
    @media (max-width: 900px) {
        .pt-add { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <h3 style="margin-bottom:10px;"><i class="fas fa-tags"></i> 新增相片分類</h3>
    <p class="pt-note">
        相片分類用於套餐項目、相冊格及相片標籤。新增後可即時在相片編輯、上傳及套餐設定中使用。
        不再使用的分類請「停用」，已停用的分類不會出現在新的選單，但舊資料仍會保留。
    </p>

    <form method="post" action="<?= base_url('admin/photo-types/save') ?>" class="pt-add">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div>
            <label>名稱（中文） *</label>
            <input type="text" name="name" maxlength="100" required placeholder="例如：數碼檔案">
        </div>
        <div>
            <label>名稱（English）</label>
            <input type="text" name="name_en" maxlength="100" placeholder="e.g. Digital file">
        </div>
        <div>
            <label>排序</label>
            <input type="number" name="sort_order" step="1" value="0">
        </div>
        <div>
            <label>狀態</label>
            <label style="display:flex; align-items:center; gap:8px; font-weight:500; margin:0; padding:8px 0;">
                <input type="checkbox" name="is_active" value="1" checked> 啟用
            </label>
        </div>
        <div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> 新增</button>
        </div>
    </form>
</div>

<div class="admin-card" style="margin-top:18px;">
    <h3 style="margin-bottom:14px;"><i class="fas fa-list"></i> 現有相片分類</h3>

    <div class="table-responsive">
        <table class="admin-table pt-table">
            <thead>
                <tr>
                    <th style="width:70px;">ID</th>
                    <th>名稱（中文）</th>
                    <th>名稱（English）</th>
                    <th style="width:100px;">排序</th>
                    <th style="width:90px;">狀態</th>
                    <th>使用情況</th>
                    <th style="width:250px; text-align:right;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($types)): ?>
                    <tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:30px;">尚未建立任何相片分類</td></tr>
                <?php else: ?>
                    <?php foreach ($types as $type): ?>
                        <?php
                        $id = (int) $type['id'];
                        $count = $usage[$id] ?? ['photos' => 0, 'items' => 0, 'slots' => 0];
                        $total = (int) $count['photos'] + (int) $count['items'] + (int) $count['slots'];
                        $active = (int) $type['is_active'] === 1;
                        ?>
                        <tr>
                            <td>#<?= $id ?></td>
                            <td colspan="5">
                                <form method="post" action="<?= base_url('admin/photo-types/save') ?>" style="display:grid; grid-template-columns:1.4fr 1.4fr 90px 110px 1fr auto; gap:10px; align-items:end;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $id ?>">
                                    <div>
                                        <label>名稱（中文） *</label>
                                        <input type="text" name="name" maxlength="100" required value="<?= esc($type['name']) ?>">
                                    </div>
                                    <div>
                                        <label>名稱（English）</label>
                                        <input type="text" name="name_en" maxlength="100" value="<?= esc($type['name_en'] ?? '') ?>">
                                    </div>
                                    <div>
                                        <label>排序</label>
                                        <input type="number" name="sort_order" step="1" value="<?= (int) $type['sort_order'] ?>">
                                    </div>
                                    <div>
                                        <label>狀態</label>
                                        <label style="display:flex; align-items:center; gap:8px; font-weight:500; margin:0; padding:8px 0;">
                                            <input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>> 啟用
                                        </label>
                                    </div>
                                    <div class="pt-usage">
                                        相片 <?= (int) $count['photos'] ?>・套餐項目 <?= (int) $count['items'] ?>・相冊格 <?= (int) $count['slots'] ?>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn-admin btn-admin-primary" title="儲存"><i class="fas fa-save"></i></button>
                                    </div>
                                </form>
                            </td>
                            <td style="text-align:right;">
                                <div class="pt-inline">
                                    <span class="pt-badge <?= $active ? 'active' : 'inactive' ?>"><?= $active ? '啟用' : '停用' ?></span>
                                    <form method="post" action="<?= base_url('admin/photo-types/toggle/' . $id) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-admin btn-admin-secondary" title="<?= $active ? '停用' : '啟用' ?>">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </form>
                                    <?php if ($total === 0): ?>
                                    <form method="post" action="<?= base_url('admin/photo-types/delete/' . $id) ?>" onsubmit="return confirm('確定要刪除這個相片分類嗎？');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-admin btn-admin-danger" title="刪除"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
