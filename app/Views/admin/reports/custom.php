<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section("admin_styles") ?>
<style>
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
    }
    .page-header-left h1 { font-size: 22px; margin-bottom: 4px; }
    .page-header-left p { color: #64748b; font-size: 13px; }

    .custom-filter-panel {
        background: #fff; border-radius: 12px; padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 24px;
    }
    .panel-title {
        font-size: 15px; font-weight: 700; color: #334155;
        margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        padding-bottom: 15px; border-bottom: 1px solid #f1f5f9;
    }
    .panel-title i { color: #e88a2a; }

    .filter-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px; margin-bottom: 20px;
    }
    .filter-group label {
        display: block; margin-bottom: 6px; font-size: 13px;
        font-weight: 600; color: #475569;
    }
    .filter-group select,
    .filter-group input {
        width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0;
        border-radius: 8px; font-size: 14px; background: #f8fafc;
        transition: border-color 0.2s;
    }
    .filter-group select:focus,
    .filter-group input:focus {
        outline: none; border-color: #e88a2a; background: #fff;
    }

    .column-picker {
        display: flex; flex-wrap: wrap; gap: 10px;
        padding: 15px; background: #f8fafc; border-radius: 8px;
        border: 1px solid #e2e8f0; margin-bottom: 20px;
    }
    .column-picker label {
        display: flex; align-items: center; gap: 6px;
        font-size: 13px; color: #475569; cursor: pointer;
        padding: 5px 10px; border-radius: 6px; transition: background 0.2s;
        user-select: none;
    }
    .column-picker label:hover { background: #fff3e0; }
    .column-picker label.checked { background: #fff3e0; color: #c2410c; font-weight: 600; }
    .column-picker input[type="checkbox"] { accent-color: #e88a2a; width: 15px; height: 15px; }

    .column-actions {
        display: flex; gap: 8px; margin-left: auto; align-items: center;
    }
    .column-actions button {
        font-size: 12px; padding: 4px 10px; border-radius: 6px;
        border: 1px solid #e2e8f0; background: #fff; cursor: pointer; color: #64748b;
    }
    .column-actions button:hover { border-color: #e88a2a; color: #e88a2a; }

    .filter-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .btn {
        padding: 9px 20px; border-radius: 8px; font-size: 14px; font-weight: 600;
        cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 6px;
        text-decoration: none; transition: all 0.2s;
    }
    .btn-primary { background: #e88a2a; color: #fff; }
    .btn-primary:hover { background: #d97706; }
    .btn-success { background: #22c55e; color: #fff; }
    .btn-success:hover { background: #16a34a; }
    .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .btn-secondary:hover { background: #e2e8f0; }

    .custom-stats {
        display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;
    }
    .custom-stat {
        background: #fff; border-radius: 10px; padding: 16px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center; min-width: 130px;
    }
    .custom-stat .num { font-size: 26px; font-weight: 700; color: #e88a2a; }
    .custom-stat .num.success { color: #22c55e; }
    .custom-stat .num.danger { color: #ef4444; }
    .custom-stat .lbl { font-size: 12px; color: #64748b; margin-top: 4px; }

    .custom-table-wrap {
        background: #fff; border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06); overflow-x: auto;
    }
    .custom-table { width: 100%; border-collapse: collapse; min-width: 800px; }
    .custom-table th {
        background: #f8fafc; padding: 12px 14px; text-align: left;
        font-weight: 600; font-size: 13px; color: #475569;
        border-bottom: 2px solid #e2e8f0; white-space: nowrap;
    }
    .custom-table td {
        padding: 12px 14px; border-bottom: 1px solid #f1f5f9;
        font-size: 13px; color: #334155; white-space: nowrap;
    }
    .custom-table tr:hover td { background: #fffbf5; }
    .items-subtable { width: 100%; border-collapse: collapse; }
    .items-subtable th {
        background: #fff; padding: 4px 8px; font-size: 11px;
        color: #94a3b8; border-bottom: 1px solid #f1f5f9; font-weight: 600;
    }
    .items-subtable td { padding: 4px 8px; border-bottom: 1px dashed #f1f5f9; font-size: 12px; }
    .items-subtable .amount { text-align: right; font-weight: 600; }
    .badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; }
    .empty-state { text-align: center; padding: 50px 20px; color: #94a3b8; }
    .empty-state i { font-size: 40px; margin-bottom: 12px; display: block; }
</style>
<?= $this->endSection() ?>

<?= $this->section("admin_content") ?>

<div class="page-header">
    <div class="page-header-left">
        <h1><i class="fas fa-sliders-h"></i> 自訂報表</h1>
        <p>自由選擇篩選條件與欄位，產生所需的報表</p>
    </div>
</div>

<div class="custom-filter-panel">
    <div class="panel-title">
        <i class="fas fa-filter"></i> 篩選條件與欄位
        <span style="font-size:12px; color:#94a3b8; font-weight:400; margin-left:auto;">
            選擇條件後按「產生報表」
        </span>
    </div>

    <form method="get" action="<?= base_url('admin/reports/custom') ?>" id="customReportForm">
        <div class="filter-grid">
            <div class="filter-group">
                <label><i class="fas fa-school"></i> 學校</label>
                <select name="school_id">
                    <option value="">全部學校</option>
                    <?php foreach (($schools ?? []) as $id => $name): ?>
                    <option value="<?= esc($id) ?>" <?= (string)($selected_school ?? '') === (string)$id ? 'selected' : '' ?>>
                        <?= esc($name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-users"></i> 班級</label>
                <select name="class">
                    <option value="">全部班級</option>
                    <?php foreach (($classes ?? []) as $c): ?>
                    <option value="<?= esc($c) ?>" <?= (string)($selected_class ?? '') === (string)$c ? 'selected' : '' ?>><?= esc($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-credit-card"></i> 付款方式</label>
                <select name="payment_method">
                    <option value="">全部</option>
                    <?php foreach (($payment_labels ?? []) as $val => $label): ?>
                    <option value="<?= esc($val) ?>" <?= (string)($selected_payment ?? '') === (string)$val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-tag"></i> 訂單狀態</label>
                <select name="status">
                    <option value="">全部</option>
                    <?php foreach (($status_labels ?? []) as $val => $label): ?>
                    <option value="<?= esc($val) ?>" <?= (string)($selected_status ?? '') === (string)$val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-calendar"></i> 開始日期</label>
                <input type="date" name="date_from" value="<?= esc($date_from ?? '') ?>">
            </div>

            <div class="filter-group">
                <label><i class="fas fa-calendar"></i> 結束日期</label>
                <input type="date" name="date_to" value="<?= esc($date_to ?? '') ?>">
            </div>

            <div class="filter-group">
                <label><i class="fas fa-search"></i> 搜尋</label>
                <input type="text" name="search" placeholder="訂單號/姓名/學號" value="<?= esc($search ?? '') ?>">
            </div>
        </div>

        <label style="display:inline-flex; align-items:center; gap:10px; padding:10px 12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; margin-bottom:15px; cursor:pointer; max-width:100%;">
            <input type="checkbox" name="hide_unpaid" value="1" <?= !empty($hide_unpaid) ? 'checked' : '' ?> style="width:18px; height:18px; accent-color:#e88a2a; flex-shrink:0;">
            <span style="font-weight:600; color:#334155;">不顯示未收款項目</span>
            <span style="font-size:12px; color:#64748b; line-height:1.7;">勾選後僅顯示實際已收款（已收金額 &gt; $0）的訂單；學校收費未確認收款的訂單將不列入。統計金額也只計入已收款項目。</span>
        </label>

        <div style="margin-bottom:8px; font-size:13px; font-weight:600; color:#475569;">
            <i class="fas fa-columns" style="color:#e88a2a; margin-right:6px;"></i>顯示欄位
        </div>
        <div class="column-picker">
            <?php foreach (($column_definitions ?? []) as $key => $col): ?>
            <label class="<?= in_array($key, $selected_columns ?? []) ? 'checked' : '' ?>">
                <input type="checkbox" name="columns[]" value="<?= esc($key) ?>" class="column-checkbox"
                       <?= in_array($key, $selected_columns ?? []) ? 'checked' : '' ?>>
                <?= esc($col['label'] ?? $key) ?>
            </label>
            <?php endforeach; ?>

            <div class="column-actions">
                <button type="button" onclick="selectAllColumns()"><i class="fas fa-check-double"></i> 全選</button>
                <button type="button" onclick="deselectAllColumns()"><i class="fas fa-times"></i> 全不選</button>
                <button type="button" onclick="resetDefaultColumns()"><i class="fas fa-undo"></i> 預設欄位</button>
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-chart-bar"></i> 產生報表
            </button>
            <a href="<?= base_url('admin/reports/custom') ?>" class="btn btn-secondary">
                <i class="fas fa-undo"></i> 重設
            </a>
            <?php if (!empty($orders)): ?>
            <?php
            $exportParams = [
                'school_id'      => $selected_school ?? '',
                'class'          => $selected_class ?? '',
                'payment_method' => $selected_payment ?? '',
                'status'         => $selected_status ?? '',
                'date_from'      => $date_from ?? '',
                'date_to'        => $date_to ?? '',
                'search'         => $search ?? '',
                'hide_unpaid'    => !empty($hide_unpaid) ? '1' : '',
                'columns'        => implode(',', $selected_columns ?? []),
                'format'         => 'excel',
            ];
            $exportUrl = base_url('admin/reports/export/custom') . '?' . http_build_query($exportParams);
            ?>
            <a href="<?= $exportUrl ?>" class="btn btn-success" style="margin-left:auto;">
                <i class="fas fa-file-excel"></i> 匯出 Excel
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if (!empty($orders)): ?>
<div class="custom-stats">
    <div class="custom-stat">
        <div class="num"><?= (int) ($stats['total_orders'] ?? 0) ?></div>
        <div class="lbl">訂單筆數</div>
    </div>
    <div class="custom-stat">
        <div class="num"><?= (int) ($stats['total_students'] ?? 0) ?></div>
        <div class="lbl">學生人數</div>
    </div>
    <div class="custom-stat">
        <div class="num">$<?= number_format((float) ($stats['total_amount'] ?? 0), 0) ?></div>
        <div class="lbl">總金額</div>
    </div>
    <div class="custom-stat">
        <div class="num success">$<?= number_format((float) ($stats['total_paid'] ?? 0), 0) ?></div>
        <div class="lbl">已收款</div>
    </div>
    <div class="custom-stat">
        <div class="num danger">$<?= number_format((float) ($stats['total_pending'] ?? 0), 0) ?></div>
        <div class="lbl">待收款</div>
    </div>
</div>

<div class="custom-table-wrap">
    <table class="custom-table">
        <thead>
            <tr>
                <?php if (in_array('order_no', $selected_columns ?? [])): ?><th>訂單編號</th><?php endif; ?>
                <?php if (in_array('school_name', $selected_columns ?? [])): ?><th>學校</th><?php endif; ?>
                <?php if (in_array('class_name', $selected_columns ?? [])): ?><th>班級</th><?php endif; ?>
                <?php if (in_array('student_no', $selected_columns ?? [])): ?><th>學號</th><?php endif; ?>
                <?php if (in_array('student_name', $selected_columns ?? [])): ?><th>姓名</th><?php endif; ?>
                <?php if (in_array('total_amount', $selected_columns ?? [])): ?><th style="text-align:right;">總金額</th><?php endif; ?>
                <?php if (in_array('paid_amount', $selected_columns ?? [])): ?><th style="text-align:right;">已收款</th><?php endif; ?>
                <?php if (in_array('pending_amount', $selected_columns ?? [])): ?><th style="text-align:right;">待收款</th><?php endif; ?>
                <?php if (in_array('status', $selected_columns ?? [])): ?><th>狀態</th><?php endif; ?>
                <?php if (in_array('payment_method', $selected_columns ?? [])): ?><th>付款方式</th><?php endif; ?>
                <?php if (in_array('created_at', $selected_columns ?? [])): ?><th>建立時間</th><?php endif; ?>
                <?php if (in_array('items', $selected_columns ?? [])): ?><th>訂單內容</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <?php if (in_array('order_no', $selected_columns ?? [])): ?>
                <td><strong>#<?= esc($order['order_no'] ?? '-') ?></strong></td>
                <?php endif; ?>

                <?php if (in_array('school_name', $selected_columns ?? [])): ?>
                <td><?= esc($order['school_name'] ?? '-') ?></td>
                <?php endif; ?>

                <?php if (in_array('class_name', $selected_columns ?? [])): ?>
                <td><?= esc($order['class_name'] ?? '-') ?></td>
                <?php endif; ?>

                <?php if (in_array('student_no', $selected_columns ?? [])): ?>
                <td><?= esc($order['student_no'] ?? '-') ?></td>
                <?php endif; ?>

                <?php if (in_array('student_name', $selected_columns ?? [])): ?>
                <td><?= esc($order['student_name'] ?? '-') ?></td>
                <?php endif; ?>

                <?php if (in_array('total_amount', $selected_columns ?? [])): ?>
                <td style="text-align:right;">$<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
                <?php endif; ?>

                <?php if (in_array('paid_amount', $selected_columns ?? [])): ?>
                <td style="text-align:right; color:#22c55e;">$<?= number_format((float) ($order['paid_amount'] ?? 0), 2) ?></td>
                <?php endif; ?>

                <?php if (in_array('pending_amount', $selected_columns ?? [])): ?>
                <td style="text-align:right; color:#ef4444;">$<?= number_format((float) ($order['pending_amount'] ?? 0), 2) ?></td>
                <?php endif; ?>

                <?php if (in_array('status', $selected_columns ?? [])): ?>
                <td>
                    <span class="badge" style="background:<?= esc($status_colors[$order['status']] ?? '#6c757d') ?>20; color:<?= esc($status_colors[$order['status']] ?? '#6c757d') ?>;">
                        <?= esc($status_labels[$order['status']] ?? $order['status'] ?? '-') ?>
                    </span>
                </td>
                <?php endif; ?>

                <?php if (in_array('payment_method', $selected_columns ?? [])): ?>
                <td><?= esc($payment_labels[$order['payment_method']] ?? ($order['payment_method'] ?? '-')) ?></td>
                <?php endif; ?>

                <?php if (in_array('created_at', $selected_columns ?? [])): ?>
                <td><?= !empty($order['created_at']) ? esc(date('Y-m-d H:i', strtotime($order['created_at']))) : '-' ?></td>
                <?php endif; ?>

                <?php if (in_array('items', $selected_columns ?? [])): ?>
                <td>
                    <?php if (!empty($order['items'])): ?>
                    <table class="items-subtable">
                        <thead>
                            <tr>
                                <th>照片</th>
                                <th>規格</th>
                                <th>單價</th>
                                <th>數量</th>
                                <th>小計</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($item['photo_no'] ?? '-') ?></strong>
                                    <span style="font-size:10px; color:#cbd5e1; margin-left:4px;">#<?= esc($item['photo_id'] ?? '?') ?></span>
                                    <?php if (!empty($item['photo_title'])): ?>
                                    <br><span style="font-size:10px; color:#94a3b8;"><?= esc($item['photo_title']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($item['spec_label'] ?? (($item['spec_type'] ?? '') !== '' ? $item['spec_type'] : ($item['spec_name'] ?? ''))) ?></td>
                                <td>$<?= number_format((float) ($item['unit_price'] ?? 0), 2) ?></td>
                                <td><?= (int) ($item['quantity'] ?? 0) ?></td>
                                <td class="amount">$<?= number_format((float) ($item['subtotal'] ?? 0), 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <span style="color:#94a3b8; font-size:12px;">無明細</span>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php elseif (!empty($require_school)): ?>
<div class="empty-state">
    <i class="fas fa-school"></i>
    <p>請先選擇學校後再產生報表。</p>
</div>
<?php else: ?>
<div class="empty-state">
    <i class="fas fa-inbox"></i>
    <p>目前沒有符合條件的資料。</p>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section("admin_scripts") ?>
<script>
document.querySelectorAll('.column-checkbox').forEach(function(cb) {
    cb.addEventListener('change', function() {
        var label = this.closest('label');
        if (label) label.classList.toggle('checked', this.checked);
    });
});

function selectAllColumns() {
    document.querySelectorAll('.column-checkbox').forEach(function(cb) {
        cb.checked = true;
        var label = cb.closest('label');
        if (label) label.classList.add('checked');
    });
}

function deselectAllColumns() {
    document.querySelectorAll('.column-checkbox').forEach(function(cb) {
        cb.checked = false;
        var label = cb.closest('label');
        if (label) label.classList.remove('checked');
    });
}

function resetDefaultColumns() {
    var defaultColumns = ['order_no', 'school_name', 'class_name', 'student_no', 'student_name', 'total_amount', 'paid_amount', 'pending_amount', 'status', 'payment_method', 'created_at'];
    document.querySelectorAll('.column-checkbox').forEach(function(cb) {
        var isDefault = defaultColumns.indexOf(cb.value) !== -1;
        cb.checked = isDefault;
        var label = cb.closest('label');
        if (label) label.classList.toggle('checked', isDefault);
    });
}
</script>
<?= $this->endSection() ?>
