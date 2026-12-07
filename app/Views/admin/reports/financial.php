<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .fin-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .fin-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border-left: 4px solid #e88a2a;
    }
    .fin-card.receivable { border-left-color: #3b82f6; }
    .fin-card.received   { border-left-color: #22c55e; }
    .fin-card.pending    { border-left-color: #ef4444; }
    .fin-card.fee        { border-left-color: #8b5cf6; }
    .fin-card.net        { border-left-color: #0ea5e9; background: linear-gradient(135deg, #f0f9ff, #e0f2fe); }

    .fin-card .label {
        font-size: 12px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .fin-card .number {
        font-size: 26px;
        font-weight: 700;
        color: #1a1a2e;
    }
    .fin-card .number.blue   { color: #2563eb; }
    .fin-card .number.green  { color: #16a34a; }
    .fin-card .number.red    { color: #dc2626; }
    .fin-card .number.purple { color: #8b5cf6; }
    .fin-card .number.sky    { color: #0ea5e9; }
    .fin-card .sub {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .payment-breakdown {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 28px;
    }
    .payment-box {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #eef2f6;
    }
    .payment-box h4 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .payment-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .payment-row:last-child { border-bottom: none; }
    .payment-row .method {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        font-size: 14px;
    }
    .payment-row .amount {
        font-weight: 700;
        font-size: 16px;
        color: #1a1a2e;
    }
    .payment-row .count {
        font-size: 12px;
        color: #94a3b8;
        margin-left: 6px;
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

    /* 響應式 */
    @media (max-width: 768px) {
        .payment-breakdown {
            grid-template-columns: 1fr;
        }
        .fin-card .number {
            font-size: 22px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-coins" style="color:#e88a2a;"></i> 財務統計
        <?php if ($school && isset($school['name'])): ?>
        <span class="badge bg-secondary ms-2"><?= esc($school['name']) ?></span>
        <?php endif; ?>
        <div class="ms-auto" style="display:flex; gap:8px;">
            <?php if (empty($require_school)): ?>
            <a href="<?= base_url('admin/reports/export/financial?format=excel&date_from=' . ($date_from ?? '') . '&date_to=' . ($date_to ?? '') . '&school_id=' . ($selected_school ?? '') . '&payment_method=' . ($selected_payment ?? '') . '&status=' . ($selected_status ?? '')) ?>"
               class="btn-admin btn-admin-success btn-admin-sm">
                <i class="fas fa-file-excel"></i> 匯出 Excel
            </a>
            <a href="<?= base_url('admin/reports/export/financial?format=csv&date_from=' . ($date_from ?? '') . '&date_to=' . ($date_to ?? '') . '&school_id=' . ($selected_school ?? '') . '&payment_method=' . ($selected_payment ?? '') . '&status=' . ($selected_status ?? '')) ?>"
               class="btn-admin btn-admin-secondary btn-admin-sm">
                <i class="fas fa-file-csv"></i> 匯出 CSV
            </a>
            <?php endif; ?>
            <a href="<?= base_url('admin/reports') ?>" class="btn-admin btn-admin-secondary btn-admin-sm">
                <i class="fas fa-arrow-left"></i> 返回
            </a>
        </div>
    </div>

    <!-- 篩選 -->
    <form method="get" style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end; margin-bottom:24px;">
        <div class="form-group" style="margin-bottom:0;">
            <label>學校</label>
            <select name="school_id" onchange="this.form.submit()">
                <option value="">-- 請選擇學校 --</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
                    <?= esc($name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>開始日期</label>
            <input type="date" name="date_from" value="<?= $date_from ?? date('Y-m-01') ?>">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>結束日期</label>
            <input type="date" name="date_to" value="<?= $date_to ?? date('Y-m-d') ?>">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>付款方式</label>
            <select name="payment_method">
                <option value="">-- 全部 --</option>
                <?php foreach ($payment_labels as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($selected_payment ?? '') == $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-admin btn-admin-primary">
            <i class="fas fa-search"></i> 查詢
        </button>
        <a href="<?= base_url('admin/reports/financial') ?>" class="btn-admin btn-admin-secondary">重設</a>
    </form>

    <?php if (!empty($require_school)): ?>

        <!-- ✅ 請先選擇學校提示 -->
        <div class="require-school-hint">
            <i class="fas fa-school"></i>
            <h3>請先選擇學校</h3>
            <p>為提升查詢效能，請從上方篩選表單選擇一所學校後，再進行報表查詢與匯出。</p>
        </div>

    <?php else: ?>

        <!-- ✅ 核心統計（含 KPay 手續費和淨收款） -->
        <div class="fin-summary">
            <div class="fin-card receivable">
                <div class="label"><i class="fas fa-file-invoice-dollar"></i> 應收（下單日）</div>
                <div class="number blue">$<?= number_format($total_receivable ?? 0, 0) ?></div>
                <div class="sub">共 <?= $order_count ?? 0 ?> 筆訂單</div>
            </div>
            <div class="fin-card received">
                <div class="label"><i class="fas fa-check-circle"></i> 實收（付款日）</div>
                <div class="number green">$<?= number_format($total_received ?? 0, 0) ?></div>
                <div class="sub">範圍內實際入帳金額</div>
            </div>
            <div class="fin-card pending">
                <div class="label"><i class="fas fa-clock"></i> 待收</div>
                <div class="number red">$<?= number_format($total_pending ?? 0, 0) ?></div>
                <div class="sub">應收 - 實收</div>
            </div>
            <div class="fin-card fee">
                <div class="label">
                    <i class="fas fa-percentage"></i> 
                    KPay 手續費 (<?= number_format(($kpay_fee_rate ?? 0.025) * 100, 2) ?>%)
                </div>
                <div class="number purple">-$<?= number_format($kpay_fee_total ?? 0, 0) ?></div>
                <div class="sub">僅 KPay 訂單</div>
            </div>
            <div class="fin-card net">
                <div class="label"><i class="fas fa-hand-holding-usd"></i> 淨收款</div>
                <div class="number sky">$<?= number_format($net_received ?? 0, 0) ?></div>
                <div class="sub">實收 - KPay 手續費</div>
            </div>
        </div>

        <!-- ✅ 付款方式拆分 -->
        <div class="payment-breakdown">
            <div class="payment-box">
                <h4><i class="fas fa-file-invoice" style="color:#3b82f6;"></i> 應收拆分</h4>

                <div class="payment-row">
                    <div class="method">
                        <i class="fas fa-credit-card" style="color:#3b82f6;"></i>
                        KPAY 網上付款
                        <span class="count">(<?= $receivable_by_payment['kpay']['count'] ?? 0 ?> 筆)</span>
                    </div>
                    <div class="amount">$<?= number_format($receivable_by_payment['kpay']['amount'] ?? 0, 0) ?></div>
                </div>

                <div class="payment-row">
                    <div class="method">
                        <i class="fas fa-school" style="color:#22c55e;"></i>
                        學校收費
                        <span class="count">(<?= $receivable_by_payment['school']['count'] ?? 0 ?> 筆)</span>
                    </div>
                    <div class="amount">$<?= number_format($receivable_by_payment['school']['amount'] ?? 0, 0) ?></div>
                </div>
            </div>

            <div class="payment-box">
                <h4><i class="fas fa-hand-holding-usd" style="color:#22c55e;"></i> 實收拆分</h4>

                <div class="payment-row">
                    <div class="method">
                        <i class="fas fa-credit-card" style="color:#3b82f6;"></i>
                        KPAY 網上付款
                        <span class="count">(<?= $received_by_payment['kpay']['count'] ?? 0 ?> 筆)</span>
                    </div>
                    <div class="amount">$<?= number_format($received_by_payment['kpay']['amount'] ?? 0, 0) ?></div>
                </div>

                <div class="payment-row">
                    <div class="method">
                        <i class="fas fa-school" style="color:#22c55e;"></i>
                        學校收費
                        <span class="count">(<?= $received_by_payment['school']['count'] ?? 0 ?> 筆)</span>
                    </div>
                    <div class="amount">$<?= number_format($received_by_payment['school']['amount'] ?? 0, 0) ?></div>
                </div>

                <?php if (($kpay_fee_total ?? 0) > 0): ?>
                <div class="payment-row" style="border-top: 2px solid #eef2f6; margin-top: 8px; padding-top: 12px;">
                    <div class="method">
                        <i class="fas fa-percentage" style="color:#8b5cf6;"></i>
                        KPay 手續費
                    </div>
                    <div class="amount" style="color:#8b5cf6;">-$<?= number_format($kpay_fee_total ?? 0, 0) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ✅ 明細表 -->
        <h4 style="margin:20px 0 12px;"><i class="fas fa-list"></i> 應收明細（按訂單）</h4>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>訂單編號</th>
                        <th>學校</th>
                        <th>班別</th>
                        <th>班號</th>
                        <th>姓名</th>
                        <th>付款方式</th>
						<th style="text-align:right;">應收</th>
						<th style="text-align:right;">實收</th>
						<th style="text-align:right;">手續費</th>
						<th style="text-align:right;">淨額</th>
						<th style="text-align:right;">待收</th>
						<th>狀態</th>
                        <th>下單日</th>
                        <th>付款日</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr><td colspan="12" style="text-align:center; color:#999; padding:40px;">暫無訂單</td></tr>
                    <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?= $order['order_no'] ?></strong></td>
                        <td><?= esc($order['school_name'] ?? '-') ?></td>
                        <td><?= esc($order['class_name'] ?? '-') ?></td>
                        <td><?= esc($order['student_no'] ?? '-') ?></td>
                        <td><?= esc($order['student_name'] ?? '-') ?></td>
                        <td>
                            <?php
                            $m = $order['payment_method'] ?? 'kpay';
                            $icon = $m === 'school' ? 'fa-school' : 'fa-credit-card';
                            $color = $m === 'school' ? '#22c55e' : '#3b82f6';
                            ?>
                            <span style="color:<?= $color ?>;">
                                <i class="fas <?= $icon ?>"></i>
                                <?= $payment_labels[$m] ?? $m ?>
                            </span>
                        </td>
                        <?php
						// ✅ 計算這筆訂單的手續費
						$orderFee = 0;
						if (($order['payment_method'] ?? '') === 'kpay' && ($order['paid_amount'] ?? 0) > 0) {
							$orderFee = (float)$order['paid_amount'] * ($kpay_fee_rate ?? 0.025);
						}
						$orderNet = (float)($order['paid_amount'] ?? 0) - $orderFee;
						?>

						<td style="text-align:right;">$<?= number_format($order['total_amount'], 2) ?></td>
						<td style="text-align:right; color:#22c55e;">$<?= number_format($order['paid_amount'] ?? 0, 2) ?></td>
						<td style="text-align:right; color:#8b5cf6;">
							<?php if ($orderFee > 0): ?>
								-$<?= number_format($orderFee, 2) ?>
							<?php else: ?>
								—
							<?php endif; ?>
						</td>
						<td style="text-align:right; color:#0ea5e9; font-weight:700;">
							$<?= number_format($orderNet, 2) ?>
						</td>
						<td style="text-align:right; color:#ef4444;">$<?= number_format($order['pending_amount'], 2) ?></td>
                        <td>
                            <span class="badge" style="background:<?= ($status_colors[$order['status']] ?? '#6c757d') ?>20; color:<?= $status_colors[$order['status']] ?? '#6c757d' ?>;">
                                <?= $status_labels[$order['status']] ?? $order['status'] ?>
                            </span>
                        </td>
                        <td><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= $order['paid_at'] ? date('Y-m-d H:i', strtotime($order['paid_at'])) : '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>