<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .ship-note {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 16px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
    .ship-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 16px;
    }
    .ship-card h3 {
        margin: 0 0 14px;
        font-size: 15px;
    }
    .ship-add {
        display: grid;
        grid-template-columns: 1.6fr 140px 120px 1.2fr auto;
        gap: 12px;
        align-items: end;
    }
    .ship-add label,
    .ship-table label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .ship-add input,
    .ship-add select,
    .ship-table input,
    .ship-table select {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
    }
    .ship-btn {
        border: none;
        background: #e88a2a;
        color: #fff;
        border-radius: 8px;
        padding: 9px 16px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
    }
    .ship-btn.ghost {
        background: #fff;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }
    .ship-btn.danger {
        background: #fff;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    .ship-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .ship-table th {
        text-align: left;
        font-size: 11px;
        letter-spacing: 0.4px;
        color: #64748b;
        padding: 8px;
        border-bottom: 1px solid #e8e8e8;
    }
    .ship-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .ship-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .ship-check {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        white-space: nowrap;
    }
    @media (max-width: 992px) {
        .ship-add { grid-template-columns: 1fr 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>
<div class="ship-note">
    這裡是結帳時可選的郵寄方式，預設不會選中。規格要在「產品規格」勾選才會出現，而且只限已選所屬套餐的規格。家長選了郵寄方式之後，付款頁才要填收件地址。運費填 0 代表不另收費，例如順豐到付、順豐包郵。
</div>

<div class="ship-card">
    <h3><i class="fas fa-plus" style="color:#e88a2a;"></i> 新增郵寄選項</h3>
    <form method="post" action="<?= base_url('admin/shipping-options/save') ?>" class="ship-add">
        <?= csrf_field() ?>
        <div>
            <label>名稱</label>
            <input type="text" name="name" maxlength="80" required placeholder="例如：順豐到付">
        </div>
        <div>
            <label>運費 (HK$)</label>
            <input type="number" name="price" min="0" step="0.01" value="0" required>
        </div>
        <div>
            <label>排序</label>
            <input type="number" name="sort_order" value="0">
        </div>
        <div>
            <label>適用學校</label>
            <select name="school_id">
                <option value="0">全部學校</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= (int) $id ?>"><?= esc($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="ship-btn">新增</button>
    </form>
</div>

<div class="ship-card">
    <h3>現有選項</h3>
    <?php if (empty($options)): ?>
        <p style="color:#64748b;">還沒有郵寄選項。</p>
    <?php else: ?>
    <table class="ship-table">
        <thead>
            <tr>
                <th>名稱</th>
                <th>運費</th>
                <th>排序</th>
                <th>適用學校</th>
                <th>狀態</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($options as $option): ?>
            <tr>
                <td colspan="6" style="padding:0; border:none;">
                    <form method="post" action="<?= base_url('admin/shipping-options/save') ?>" style="display:grid; grid-template-columns: 1.6fr 140px 120px 1.2fr 90px auto; gap:8px; align-items:center; padding:10px 0; border-bottom:1px solid #f1f5f9;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $option['id'] ?>">
                        <input type="text" name="name" maxlength="80" required value="<?= esc($option['name']) ?>">
                        <input type="number" name="price" min="0" step="0.01" required value="<?= esc($option['price']) ?>">
                        <input type="number" name="sort_order" value="<?= (int) $option['sort_order'] ?>">
                        <select name="school_id">
                            <option value="0">全部學校</option>
                            <?php foreach ($schools as $id => $name): ?>
                            <option value="<?= (int) $id ?>" <?= (int) ($option['school_id'] ?? 0) === (int) $id ? 'selected' : '' ?>><?= esc($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label class="ship-check">
                            <input type="checkbox" name="is_active" value="1" <?= !empty($option['is_active']) ? 'checked' : '' ?>>
                            啟用
                        </label>
                        <div class="ship-actions">
                            <button type="submit" class="ship-btn">儲存</button>
                            <button type="submit" class="ship-btn danger" formaction="<?= base_url('admin/shipping-options/delete/' . (int) $option['id']) ?>" formmethod="post" onclick="return confirm('確定刪除此郵寄選項？')">刪除</button>
                        </div>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
