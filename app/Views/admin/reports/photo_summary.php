<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       檢視切換 Tabs
    ============================================================ */
    .view-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 20px;
        border-bottom: 2px solid #eef2f6;
        flex-wrap: wrap;
    }
    .view-tab {
        padding: 12px 24px;
        background: #f8fafc;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        border-radius: 8px 8px 0 0;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .view-tab:hover {
        background: #f1f5f9;
        color: #0f172a;
        text-decoration: none;
    }
    .view-tab.active {
        background: #fff;
        color: #e88a2a;
        border-bottom: 3px solid #e88a2a;
        margin-bottom: -2px;
    }
    .view-tab .badge {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 600;
    }

    /* ============================================================
       統計摘要
    ============================================================ */
    .report-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .report-summary .summary-item {
        background: #f8f9fa;
        padding: 14px 16px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #e9ecef;
        transition: all 0.2s;
    }
    .report-summary .summary-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .report-summary .summary-item .number {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
    }
    .report-summary .summary-item .label {
        font-size: 12px;
        color: #999;
        margin-top: 4px;
    }
    .report-summary .summary-item .number.primary { color: #e88a2a; }
    .report-summary .summary-item .number.success { color: #28a745; }
    .report-summary .summary-item .number.danger  { color: #dc3545; }
    .report-summary .summary-item .number.info    { color: #17a2b8; }

    /* ============================================================
       報表表格
    ============================================================ */
    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
    }
    .report-table thead th {
        background: #f8f5f2;
        padding: 10px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border-bottom: 2px solid #e9ecef;
        white-space: nowrap;
    }
    .report-table tbody td {
        padding: 9px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #1a1a2e;
    }
    .report-table.sheet thead th {
        background: #fff2d1;
        color: #1a1a2e;
        text-align: center;
        text-transform: none;
        letter-spacing: 0;
        border: 1px solid #d0d0d0;
    }
    .report-table.sheet tbody td {
        border: 1px solid #e6e6e6;
    }
    .report-table tbody tr.group-shade td {
        background: #d9d9d9;
    }
    .report-table tbody tr:hover td {
        background: #fafbfc;
    }
    .report-table tbody tr.group-shade:hover td {
        background: #cfcfcf;
    }
    .report-table tbody tr:last-child td {
        border-bottom: none;
    }
    .report-table tfoot td {
        padding: 10px 12px;
        font-weight: 700;
        background: #fafbfc;
        border-top: 2px solid #e9ecef;
        color: #1a1a2e;
    }
    .report-table .num {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .report-table .amount {
        color: #e88a2a;
        font-weight: 600;
    }
    .report-table .qty {
        color: #17a2b8;
        font-weight: 600;
    }

    .class-group-title {
        background: #f8f5f2;
        padding: 10px 14px;
        border-radius: 8px;
        margin: 16px 0 8px;
        border-left: 4px solid #e88a2a;
        font-weight: 600;
        color: #1a1a2e;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .class-group-title .count {
        font-size: 12px;
        color: #999;
        font-weight: 400;
    }

    .filter-form {
        background: #fafbfc;
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        border: 1px solid #eef2f6;
    }
    .filter-form .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .filter-form .form-select,
    .filter-form .form-control {
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    .empty-state i {
        font-size: 48px;
        display: block;
        margin-bottom: 15px;
        color: #ddd;
    }
    .empty-state h4 {
        color: #666;
        margin-bottom: 6px;
    }

    .report-table tr.package-fee-row td {
        background: #fff7ed;
        font-weight: 600;
    }
    .fee-badge {
        display: inline-block;
        margin-left: 6px;
        padding: 1px 8px;
        border-radius: 999px;
        background: #ffedd5;
        color: #c2410c;
        font-size: 11px;
        font-weight: 700;
        vertical-align: middle;
    }
    .table-wrap {
        overflow-x: auto;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        background: #fff;
    }

    /* ✅ 請先選擇學校提示 */
    .require-school-hint {
        text-align: center;
        padding: 80px 20px;
        background: #f8fafc;
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        margin-top: 20px;
    }
    .require-school-hint i {
        font-size: 72px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 20px;
    }
    .require-school-hint h3 {
        font-size: 22px;
        color: #475569;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .require-school-hint p {
        color: #94a3b8;
        font-size: 14px;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.6;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-box-open" style="color:#e88a2a;"></i> 相片數量整合表
        <?php if ($school && isset($school['name'])): ?>
        <span class="badge bg-secondary ms-2"><?= esc($school['name']) ?></span>
        <?php endif; ?>
        <div class="ms-auto" style="display:flex; gap:8px;">
            <?php if (empty($require_school)): ?>
            <?php
			// ✅ 更簡潔的寫法
			$exportParams = array_filter([
				'school_id'      => $selected_school ?? '',
				'date_from'      => $date_from ?? '',
				'date_to'        => $date_to ?? '',
				'payment_method' => $selected_payment ?? '',
				'view_by'        => $view_by ?? 'school',
				'format'         => 'excel',   // 或 csv
			]);
			$exportUrl = base_url('admin/reports/export/photo_summary') . '?' . http_build_query($exportParams);

			$exportParams['format'] = 'csv';
			$csvUrl = base_url('admin/reports/export/photo_summary') . '?' . http_build_query($exportParams);
			?>

			<a href="<?= $exportUrl ?>" class="btn-admin btn-admin-success btn-admin-sm">
				<i class="fas fa-file-excel"></i> Excel
			</a>
			<a href="<?= $csvUrl ?>" class="btn-admin btn-admin-secondary btn-admin-sm">
				<i class="fas fa-file-csv"></i> CSV
			</a>
            <?php endif; ?>
            <a href="<?= base_url('admin/reports') ?>" class="btn-admin btn-admin-secondary btn-admin-sm">
                <i class="fas fa-arrow-left"></i> 返回
            </a>
        </div>
    </div>

    <!-- 篩選表單 -->
    <form method="get" action="<?= base_url('admin/reports/photo-summary') ?>" class="filter-form">
        <input type="hidden" name="view_by" value="<?= esc($view_by ?? 'school') ?>">

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">學校</label>
                <select name="school_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- 所有學校 --</option>
                    <?php foreach ($schools as $id => $name): ?>
                    <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
                        <?= esc($name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">開始日期</label>
                <input type="date" name="date_from" class="form-control"
                       value="<?= esc($date_from ?? '') ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">結束日期</label>
                <input type="date" name="date_to" class="form-control"
                       value="<?= esc($date_to ?? '') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">付款方式</label>
                <select name="payment_method" class="form-select">
                    <option value="">-- 全部 --</option>
                    <?php foreach ($payment_labels as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($selected_payment ?? '') == $key ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    <i class="fas fa-search"></i> 搜尋
                </button>
                <a href="<?= base_url('admin/reports/photo-summary') ?>" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </div>
    </form>

    <?php if (!empty($require_school)): ?>

        <!-- ✅ 請先選擇學校提示 -->
        <div class="require-school-hint">
            <i class="fas fa-school"></i>
            <h3>請先選擇學校</h3>
            <p>為提升查詢效能，請從上方篩選表單選擇一所學校後，再進行報表查詢與匯出。</p>
        </div>

    <?php else: ?>

        <!-- 檢視切換 -->
        <?php
        $baseUrl = base_url('admin/reports/photo-summary');
        $baseParams = http_build_query(array_filter([
            'school_id'      => $selected_school ?? '',
            'date_from'      => $date_from ?? '',
            'date_to'        => $date_to ?? '',
            'payment_method' => $selected_payment ?? '',
        ]));
        $baseParams = $baseParams ? '&' . $baseParams : '';
        ?>
        <div class="view-tabs">
            <a href="<?= $baseUrl ?>?view_by=school<?= $baseParams ?>"
               class="view-tab <?= ($view_by ?? 'school') === 'school' ? 'active' : '' ?>">
                <i class="fas fa-school"></i> 按學校（明細）
            </a>
            <a href="<?= $baseUrl ?>?view_by=spec<?= $baseParams ?>"
               class="view-tab <?= ($view_by ?? '') === 'spec' ? 'active' : '' ?>">
                <i class="fas fa-layer-group"></i> 按規格（採購彙總）
            </a>
            <a href="<?= $baseUrl ?>?view_by=class<?= $baseParams ?>"
               class="view-tab <?= ($view_by ?? '') === 'class' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> 按班別（分班裝袋）
            </a>
            <a href="<?= $baseUrl ?>?view_by=grade<?= $baseParams ?>"
               class="view-tab <?= ($view_by ?? '') === 'grade' ? 'active' : '' ?>">
                <i class="fas fa-graduation-cap"></i> 按級相（分班）
            </a>
        </div>

        <!-- 統計摘要 -->
        <div class="report-summary">
            <div class="summary-item">
                <div class="number primary"><?= number_format($total_items ?? 0) ?></div>
                <div class="label">📦 相片總數量</div>
            </div>
            <div class="summary-item">
                <div class="number success">$<?= number_format($total_amount ?? 0, 2) ?></div>
                <div class="label">💰 總金額</div>
            </div>
            <div class="summary-item">
                <div class="number info"><?= count($detail_rows ?? []) ?></div>
                <div class="label">📋 明細筆數</div>
            </div>
            <div class="summary-item">
                <div class="number"><?= count($by_school ?? []) ?></div>
                <div class="label">🏫 學校數</div>
            </div>
        </div>

        <?php if (empty($detail_rows)): ?>

            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h4>暫無資料</h4>
                <p><?= ($view_by ?? '') === 'grade' ? '這所學校目前沒有已付款的級相訂單。' : '請調整篩選條件，或確認訂單狀態（只統計已付款、處理中、已完成的訂單）' ?></p>
            </div>

        <?php else: ?>

            <?php if (($view_by ?? 'school') === 'school'): ?>
                <!-- 按學校（明細） -->
                <div class="table-wrap">
                    <table class="report-table sheet">
                        <thead>
                            <tr>
                                <th>學校</th>
                                <th>相片編號</th>
                                <th>班別</th>
                                <th>尺寸</th>
                                <th>類型</th>
                                <th class="num">單價</th>
                                <th class="num">數量</th>
                                <th class="num">金額</th>
                                <th class="num">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detail_rows as $row): ?>
                            <tr class="<?= !empty($row['group_shade']) ? 'group-shade' : '' ?><?= !empty($row['is_package_fee']) ? ' package-fee-row' : '' ?>">
                                <td><?= esc($row['school_name'] ?? '-') ?></td>
                                <td><strong><?= esc($row['photo_no'] ?? '-') ?></strong><?php if (!empty($row['is_package_fee'])): ?> <span class="fee-badge">套餐費用</span><?php endif; ?></td>
                                <td><?= esc($row['class_name'] ?? '-') ?></td>
                                <td><?= esc($row['size_label'] ?? '-') ?></td>
                                <td><?= esc($row['type_label'] ?? '-') ?></td>
                                <td class="num"><?= number_format($row['unit_price'] ?? 0, 2) ?></td>
                                <td class="num qty"><?= number_format($row['total_quantity'] ?? 0, 2) ?></td>
                                <td class="num amount"><?= number_format($row['total_amount'] ?? 0, 2) ?></td>
                                <td class="num"><?= $row['group_total'] === null ? '' : number_format($row['group_total'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" style="text-align:right;">總計</td>
                                <td class="num qty"><?= number_format($total_items ?? 0, 2) ?></td>
                                <td class="num amount"><?= number_format($total_amount ?? 0, 2) ?></td>
                                <td class="num"><?= number_format($total_amount ?? 0, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            <?php elseif (($view_by ?? '') === 'spec'): ?>
                <!-- 按規格 -->
                <div class="table-wrap">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>規格</th>
                                <th>類型</th>
                                <th class="num">單價</th>
                                <th class="num">總數量</th>
                                <th class="num">總金額</th>
                                <th>學校分佈</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($by_spec as $spec): ?>
                            <tr>
                                <td><strong><?= esc($spec['spec_name'] ?? '-') ?></strong></td>
                                <td><?= esc($spec['spec_type'] ?? '-') ?></td>
                                <td class="num">$<?= number_format($spec['unit_price'] ?? 0, 2) ?></td>
                                <td class="num qty"><?= number_format($spec['total_quantity'] ?? 0) ?></td>
                                <td class="num amount">$<?= number_format($spec['total_amount'] ?? 0, 2) ?></td>
                                <td style="font-size:12px; color:#64748b;">
                                    <?php
                                    $schoolParts = [];
                                    foreach ($spec['schools'] ?? [] as $s) {
                                        $schoolParts[] = esc($s['school_name']) . ' (' . number_format($s['total_quantity']) . ')';
                                    }
                                    echo implode('、', $schoolParts);
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:right;">總計</td>
                                <td class="num qty"><?= number_format($total_items ?? 0) ?></td>
                                <td class="num amount">$<?= number_format($total_amount ?? 0, 2) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            <?php elseif (($view_by ?? '') === 'class'): ?>
                <!-- 按班別 -->
                <?php foreach ($by_class as $cls): ?>
                <div class="class-group-title">
                    <span>
                        <i class="fas fa-school" style="color:#e88a2a;"></i>
                        <?= esc($cls['school_name'] ?? '-') ?> —
                        <?= esc($cls['class_name'] ?? '-') ?>
                    </span>
                    <span class="count">共 <?= number_format($cls['total_quantity'] ?? 0) ?> 張 · $<?= number_format($cls['total_amount'] ?? 0, 2) ?></span>
                </div>
                <div class="table-wrap" style="margin-bottom:16px;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>相片編號</th>
                                <th>規格</th>
                                <th class="num">單價</th>
                                <th class="num">數量</th>
                                <th class="num">金額</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cls['items'] ?? [] as $item): ?>
                            <tr>
                                <td><strong><?= esc($item['photo_no'] ?? '-') ?></strong></td>
                                <td><?= esc(trim(($item['spec_size'] ?? '') . ' ' . (($item['spec_type'] ?? '') !== '' && ($item['spec_type'] ?? '-') !== '-' ? $item['spec_type'] : ($item['spec_name'] ?? '-')))) ?></td>
                                <td class="num">$<?= number_format($item['unit_price'] ?? 0, 2) ?></td>
                                <td class="num qty"><?= number_format($item['total_quantity'] ?? 0) ?></td>
                                <td class="num amount">$<?= number_format($item['total_amount'] ?? (($item['unit_price'] ?? 0) * ($item['total_quantity'] ?? 0)), 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endforeach; ?>

                <div class="report-summary" style="margin-top:20px;">
                    <div class="summary-item">
                        <div class="number primary"><?= number_format($total_items ?? 0) ?></div>
                        <div class="label">📦 全公司總數量</div>
                    </div>
                    <div class="summary-item">
                        <div class="number success">$<?= number_format($total_amount ?? 0, 2) ?></div>
                        <div class="label">💰 全公司總金額</div>
                    </div>
                </div>

            <?php elseif (($view_by ?? '') === 'grade'): ?>
                <!-- 按級相：班別、相片編號、規格、數量 -->
                <div class="table-wrap">
                    <table class="report-table sheet">
                        <thead>
                            <tr>
                                <th>班別</th>
                                <th>相片編號</th>
                                <th>規格</th>
                                <th class="num">數量</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($by_grade ?? [] as $groupIndex => $cls): ?>
                                <?php $rowCount = count($cls['items'] ?? []); ?>
                                <?php foreach ($cls['items'] ?? [] as $itemIndex => $item): ?>
                                <tr class="<?= ($groupIndex % 2) === 1 ? 'group-shade' : '' ?>">
                                    <?php if ($itemIndex === 0): ?>
                                    <td rowspan="<?= $rowCount ?>" style="vertical-align:middle; font-weight:700; text-align:center;"><?= esc($cls['class_name'] ?? '-') ?></td>
                                    <?php endif; ?>
                                    <td><strong><?= esc($item['photo_no'] ?? '-') ?></strong></td>
                                    <td><?= esc($item['spec_name'] ?? '-') ?></td>
                                    <td class="num qty"><?= number_format($item['total_quantity'] ?? 0) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:right;">總計</td>
                                <td class="num qty"><?= number_format($total_items ?? 0) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
console.log('✅ 相片數量整合表已初始化');
console.log('   檢視：<?= $view_by ?? "school" ?>');
console.log('   需要選學校：<?= !empty($require_school) ? "是" : "否" ?>');
</script>
<?= $this->endSection() ?>