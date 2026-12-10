<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* ============================================================
       桌面版樣式
    ============================================================ */
    .order-detail-wrapper {
        padding: 30px 0 60px;
    }
    
    .order-detail-wrapper .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .order-detail-wrapper .back-link:hover {
        color: #f26522;
    }
    
    .order-detail-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    
    .order-detail-header {
        padding: 25px 30px;
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .order-detail-header .order-no {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
    }
    
    .order-detail-header .order-no small {
        font-size: 14px;
        font-weight: normal;
        color: #999;
        display: block;
        margin-top: 4px;
    }
    
    .order-detail-body {
        padding: 30px;
    }
    
    .order-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
        padding-bottom: 25px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .order-info-grid .info-item {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    
    .order-info-grid .info-item .label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .order-info-grid .info-item .value {
        font-size: 16px;
        font-weight: 500;
        color: #1a1a2e;
        word-break: break-word;
    }
    
    /* 付款方式徽章 */
    .payment-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }
    .payment-badge.kpay {
        background: #dbeafe;
        color: #1e40af;
    }
    .payment-badge.school {
        background: #d4edda;
        color: #155724;
    }
    .payment-badge.fps {
        background: #cff4fc;
        color: #055160;
    }
    .payment-badge.bank_transfer {
        background: #e9ecef;
        color: #495057;
    }
    
    /* 付款狀態徽章 */
    .payment-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        flex-wrap: wrap;
    }
    .payment-status-badge.paid {
        background: #d4edda;
        color: #155724;
    }
    .payment-status-badge.unpaid {
        background: #f8d7da;
        color: #721c24;
    }
    .payment-status-badge.school-pending {
        background: #fff3cd;
        color: #856404;
    }
    
    /* 訂單項目表格 */
    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0 25px;
    }
    
    .order-items-table th {
        text-align: left;
        padding: 10px 12px;
        background: #f8f9fa;
        font-weight: 600;
        font-size: 13px;
        border-bottom: 2px solid #e9ecef;
        white-space: nowrap;
    }
    
    .order-items-table td {
        padding: 12px;
        border-bottom: 1px solid #e9ecef;
        font-size: 14px;
        word-break: break-word;
    }
    
    .order-items-table .text-right {
        text-align: right;
    }

    .order-items-table .package-fee-row {
        background: #fff7ed;
    }

    .order-items-table .package-badge {
        display: inline-block;
        background: #fff0e0;
        color: #f26522;
        font-size: 11px;
        padding: 1px 8px;
        border-radius: 10px;
        margin-left: 6px;
        font-weight: 600;
    }
    
    .order-total-row {
        font-weight: 700;
        font-size: 18px;
    }
    
    .order-total-row td {
        padding-top: 15px;
        border-top: 2px solid #e9ecef;
    }
    
    .order-total-row .total-amount {
        color: #f26522;
    }
    
    .order-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    
    .order-actions .btn {
        padding: 10px 30px;
    }
    
    .order-status-large {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 24px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .order-status-large.pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .order-status-large.paid {
        background: #cce5ff;
        color: #004085;
    }
    
    .order-status-large.processing {
        background: #e8d5f5;
        color: #6c3483;
    }
    
    .order-status-large.completed {
        background: #d4edda;
        color: #155724;
    }
    
    .order-status-large.cancelled,
    .order-status-large.refunded {
        background: #f8d7da;
        color: #721c24;
    }
    
    .empty-items {
        text-align: center;
        padding: 30px 20px;
        color: #999;
    }
    
    .empty-items i {
        font-size: 48px;
        display: block;
        margin-bottom: 15px;
        color: #ddd;
    }
    
    /* 學校收費提示 */
    .school-payment-notice {
        background: #d4edda;
        border: 1px solid #28a745;
        border-radius: 8px;
        padding: 12px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #155724;
        font-size: 14px;
    }
    .school-payment-notice i {
        font-size: 20px;
        color: #28a745;
        flex-shrink: 0;
    }
    
    /* ============================================================
       ✅ 手機版（重要修正）
    ============================================================ */
    @media (max-width: 768px) {
        .order-detail-wrapper {
            padding: 15px 0 40px;
        }
        
        .order-detail-wrapper .back-link {
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        /* ✅ Header 改為垂直排列 */
        .order-detail-header {
            flex-direction: column;
            align-items: stretch;
            padding: 18px 20px;
            gap: 12px;
            text-align: center;
        }
        
        .order-detail-header .order-no {
            font-size: 18px;
            text-align: center;
        }
        
        .order-detail-header .order-no small {
            font-size: 12px;
            margin-top: 6px;
        }
        
        .order-status-large {
            font-size: 14px;
            padding: 6px 18px;
            justify-content: center;
            align-self: center;
        }
        
        /* ✅ Body padding 縮小 */
        .order-detail-body {
            padding: 20px;
        }
        
        /* ✅ Info Grid 改為單欄 */
        .order-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 20px;
            padding-bottom: 20px;
        }
        
        .order-info-grid .info-item {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #e9ecef;
        }
        
        .order-info-grid .info-item:last-child {
            border-bottom: none;
        }
        
        .order-info-grid .info-item .label {
            font-size: 12px;
            margin-bottom: 0;
            flex-shrink: 0;
            margin-right: 12px;
        }
        
        .order-info-grid .info-item .value {
            font-size: 14px;
            text-align: right;
            flex: 1;
        }
        
        /* ✅ 學校收費提示縮小 */
        .school-payment-notice {
            flex-direction: column;
            text-align: center;
            padding: 12px 15px;
            font-size: 13px;
            gap: 8px;
        }
        
        /* ✅ 訂單項目表格 - 手機版卡片式 */
        .order-items-table thead {
            display: none;
        }
        
        .order-items-table,
        .order-items-table tbody,
        .order-items-table tr,
        .order-items-table td {
            display: block;
            width: 100%;
        }
        
        .order-items-table tr {
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 12px;
            padding: 12px;
            border: 1px solid #e9ecef;
        }
        
        .order-items-table td {
            padding: 6px 0;
            border: none;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        
        .order-items-table td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #64748b;
            font-size: 12px;
            flex-shrink: 0;
        }
        
        .order-items-table td.text-right {
            text-align: right;
        }
        
        /* ✅ 總計行 */
        .order-items-table tfoot tr {
            background: #fff8f0;
            border-color: #fde68a;
        }
        
        .order-items-table tfoot .order-total-row td {
            border: none;
            padding: 8px 0;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
        }
        
        .order-items-table tfoot .order-total-row td::before {
            content: attr(data-label);
        }
        
        .order-items-table tfoot .order-total-row td.text-right::before {
            content: none;
        }
        
        .order-total-row .total-amount {
            font-size: 18px;
        }
        
        /* ✅ 操作按鈕 - 全寬 */
        .order-actions {
            flex-direction: column;
            gap: 10px;
        }
        
        .order-actions .btn {
            width: 100%;
            justify-content: center;
            padding: 12px 20px;
        }
        
        .order-actions > div {
            width: 100%;
            justify-content: center;
        }
        
        /* ✅ 備註縮小 */
        .order-detail-body > div[style*="background"] {
            font-size: 13px;
            padding: 10px 14px;
        }
    }
    
    @media (max-width: 480px) {
        .order-detail-header .order-no {
            font-size: 16px;
        }
        
        .order-detail-body {
            padding: 15px;
        }
        
        .order-info-grid .info-item .label {
            font-size: 11px;
        }
        
        .order-info-grid .info-item .value {
            font-size: 13px;
        }
        
        .payment-badge,
        .payment-status-badge {
            font-size: 12px;
            padding: 3px 10px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container order-detail-wrapper">
    <a href="<?= base_url('product/orders') ?>" class="back-link">
        <i class="fas fa-arrow-left"></i> <?= t('orders.back', '返回訂單列表') ?>
    </a>
    
    <div class="order-detail-card">
        <div class="order-detail-header">
            <div>
                <div class="order-no">
                    #<?= esc($order['order_no'] ?? 'N/A') ?>
                    <small><?= t('orders.ordered_on', '訂購日期: {date}', ['{date}' => isset($order['created_at']) ? date('Y-m-d H:i', strtotime($order['created_at'])) : t('orders.unknown_date', '未知')]) ?></small>
                </div>
            </div>
            <span class="order-status-large <?= esc($order['status'] ?? 'pending') ?>">
                <?php 
                $status = $order['status'] ?? 'pending';
                $statusIcons = [
                    'pending' => '<i class="fas fa-clock"></i> ' . t('status.pending', '待付款'),
                    'paid' => '<i class="fas fa-check-circle"></i> ' . t('status.paid', '已付款'),
                    'processing' => '<i class="fas fa-cog fa-spin"></i> ' . t('status.processing', '處理中'),
                    'completed' => '<i class="fas fa-check-double"></i> ' . t('status.completed', '已完成'),
                    'cancelled' => '<i class="fas fa-times-circle"></i> ' . t('status.cancelled', '已取消'),
                    'refunded' => '<i class="fas fa-undo"></i> ' . t('status.refunded', '已退款')
                ];
                echo $statusIcons[$status] ?? '<i class="fas fa-question-circle"></i> ' . t('status.unknown', '未知狀態');
                ?>
            </span>
        </div>
        
        <div class="order-detail-body">
            <!-- ✅ 學校收費提示 -->
            <?php if (($order['payment_method'] ?? '') === 'school'): ?>
            <div class="school-payment-notice">
                <i class="fas fa-school"></i>
                <div>
                    <strong>🏫 <?= t('orders.school_title', '學校收費') ?></strong>
                    <span style="display:block; font-size:13px; margin-top:2px;">
                        <?= t('orders.school_notice', '此訂單由學校統一處理收費，無需網上付款。如有任何疑問，請聯絡學校。') ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- 訂單資訊 -->
            <div class="order-info-grid">
                <div class="info-item">
                    <span class="label"><?= t('orders.student', '學生姓名') ?></span>
                    <span class="value">
                        <?= esc($order['student_name'] ?? t('orders.not_provided', '未提供')) ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="label"><?= t('orders.class', '班別') ?></span>
                    <span class="value">
                        <?= esc($order['class_name'] ?? t('orders.not_provided', '未提供')) ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="label"><?= t('orders.method', '付款方式') ?></span>
                    <span class="value">
                        <?php 
                        $paymentMethod = $order['payment_method'] ?? 'kpay';
                        $paymentLabels = \App\Models\OrderModel::getPaymentLabels();
                        $paymentIcons = \App\Models\OrderModel::getPaymentIcons();
                        $icon = $paymentIcons[$paymentMethod] ?? 'fa-credit-card';
                        ?>
                        <span class="payment-badge <?= $paymentMethod ?>">
                            <i class="fas <?= $icon ?>"></i>
                            <?= esc(t('pay.' . $paymentMethod, $paymentLabels[$paymentMethod] ?? strtoupper($paymentMethod))) ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
					<span class="label"><?= t('orders.pay_status', '付款狀態') ?></span>
					<span class="value">
						<?php 
						$paymentMethod = $order['payment_method'] ?? 'kpay';
						$isPaid = !empty($order['paid_at']);
						$isSchool = ($paymentMethod === 'school');
						$status = $order['status'] ?? 'pending';
						
						if ($isSchool && $status === 'paid' && $isPaid): ?>
							<span class="payment-status-badge paid">
								<i class="fas fa-check-circle"></i> <?= t('orders.school_received', '學校已收款') ?> ✅
								<span style="font-size:12px; font-weight:400; margin-left:4px; color:#666;">
									(<?= date('Y-m-d H:i', strtotime($order['paid_at'])) ?>)
								</span>
							</span>
						<?php elseif ($isSchool && $status === 'pending' && !$isPaid): ?>
							<span class="payment-status-badge school-pending">
								<i class="fas fa-clock"></i> <?= t('orders.school_processing', '學校處理中') ?> ⏳
								<span style="font-size:12px; font-weight:400; margin-left:4px; color:#856404;">
									(<?= t('orders.await_confirm', '待學校確認收款') ?>)
								</span>
							</span>
						<?php elseif ($isPaid): ?>
							<span class="payment-status-badge paid">
								<i class="fas fa-check-circle"></i> <?= t('orders.paid_mark', '已付款') ?> ✅
								<span style="font-size:12px; font-weight:400; margin-left:4px; color:#666;">
									(<?= date('Y-m-d H:i', strtotime($order['paid_at'])) ?>)
								</span>
							</span>
						<?php else: ?>
							<span class="payment-status-badge unpaid">
								<i class="fas fa-times-circle"></i> <?= t('orders.unpaid', '未付款') ?> ❌
								<?php if ($paymentMethod === 'kpay'): ?>
									<span style="font-size:12px; font-weight:400; margin-left:4px; color:#721c24;">
										(<?= t('orders.please_pay', '請前往付款') ?>)
									</span>
								<?php elseif ($isSchool): ?>
									<span style="font-size:12px; font-weight:400; margin-left:4px; color:#856404;">
										(<?= t('orders.await_school', '待學校確認') ?>)
									</span>
								<?php endif; ?>
							</span>
						<?php endif; ?>
					</span>
				</div>
                <?php if (!empty($order['contact_phone'])): ?>
                <div class="info-item">
                    <span class="label"><?= t('orders.contact_phone', '聯絡電話') ?></span>
                    <span class="value">
                        <i class="fas fa-phone"></i>
                        <?= esc($order['contact_phone']) ?>
                    </span>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['shipping_option_name']) || !empty($order['ship_address'])): ?>
                <div class="info-item">
                    <span class="label"><?= t('orders.shipping_method', '郵寄方式') ?></span>
                    <span class="value">
                        <i class="fas fa-truck"></i>
                        <?= esc($order['shipping_option_name'] ?? '-') ?>
                        <?php if ((float) ($order['shipping_fee'] ?? 0) > 0): ?>
                            (HK$<?= number_format((float) $order['shipping_fee'], 2) ?>)
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-item" style="grid-column:1/-1;">
                    <span class="label"><?= t('orders.shipping_address', '郵寄地址') ?></span>
                    <span class="value">
                        <?= esc($order['ship_name'] ?? '') ?>
                        <?php if (!empty($order['ship_phone'])): ?>
                            <span style="color:var(--text-light); font-weight:400;">(<?= esc($order['ship_phone']) ?>)</span>
                        <?php endif; ?>
                        <br>
                        <?= nl2br(esc($order['ship_address'] ?? '')) ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- 訂單項目 -->
            <h4 style="margin-bottom:10px;"><?= t('orders.items', '訂購項目') ?></h4>
            
            <?php if (!empty($order['items']) && is_array($order['items'])): ?>
                <table class="order-items-table">
					<thead>
						<tr>
							<th><?= t('orders.photo_no', '相片編號') ?></th>
							<th><?= t('orders.photo_name', '相片名稱') ?></th>
							<th><?= t('orders.spec', '規格') ?></th>
							<th><?= t('orders.unit_price', '單價') ?></th>
							<th class="text-right"><?= t('orders.qty', '數量') ?></th>
							<th class="text-right"><?= t('orders.subtotal', '小計') ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($order['items'] as $item): ?>
                        <?php $isFeeRow = (int) ($item['photo_id'] ?? 0) === 0; ?>
						<tr class="<?= $isFeeRow ? 'package-fee-row' : '' ?>">
							<td data-label="<?= esc(t('orders.photo_no', '相片編號')) ?>">
								<?= $isFeeRow ? '—' : esc(photo_name_with_class($item['photo_no'] ?? '', $item['class_name'] ?? '')) ?>
							</td>
							<td data-label="<?= esc(t('orders.photo_name', '相片名稱')) ?>">
								<?php if ($isFeeRow): ?>
                                    <?= esc($item['package_name'] ?? t('orders.package_fee', '套餐費用')) ?>
                                    <span class="package-badge"><?= t('orders.package', '套餐') ?></span>
                                <?php else: ?>
                                    <?= esc($item['photo_title'] ?? t('orders.unnamed', '未命名')) ?>
                                    <?php if (!empty($item['package_name'])): ?>
                                        <span class="package-badge"><?= esc($item['package_name']) ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
							</td>
							<td data-label="<?= esc(t('orders.spec', '規格')) ?>">
								<?= $isFeeRow
                                    ? t('orders.package_fee', '套餐費用')
                                    : esc(spec_label($item['spec_name'] ?? t('spec.unnamed', '未命名項目'))) ?>
							</td>
							<td data-label="<?= esc(t('orders.unit_price', '單價')) ?>">
								$<?= number_format($item['unit_price'] ?? 0, 2) ?>
							</td>
							<td data-label="<?= esc(t('orders.qty', '數量')) ?>" class="text-right">
								<?= (int)($item['quantity'] ?? 0) ?>
							</td>
							<td data-label="<?= esc(t('orders.subtotal', '小計')) ?>" class="text-right">
								$<?= number_format($item['subtotal'] ?? 0, 2) ?>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
					<tfoot>
						<tr class="order-total-row">
							<td colspan="5" class="text-right" data-label="<?= esc(t('orders.grand', '總計')) ?>"><?= t('orders.grand', '總計') ?></td>
							<td class="text-right total-amount">
								$<?= number_format($order['total_amount'] ?? 0, 2) ?>
							</td>
						</tr>
					</tfoot>
				</table>
            <?php else: ?>
                <div class="empty-items">
                    <i class="fas fa-shopping-bag"></i>
                    <p><?= t('orders.no_items', '此訂單沒有商品項目') ?></p>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($order['notes'])): ?>
                <div style="background:var(--light-bg); padding:12px 18px; border-radius:6px; font-size:14px; color:var(--text-light);">
                    <strong><?= t('orders.notes', '備註：') ?></strong> <?= nl2br(esc($order['notes'])) ?>
                </div>
            <?php endif; ?>
            
            <!-- 操作按鈕 -->
            <div class="order-actions">
                <?php if (($order['status'] ?? '') === 'pending' && ($order['payment_method'] ?? '') !== 'school'): ?>
                    <a href="<?= base_url('payment/kpay/' . ($order['id'] ?? 0)) ?>" class="btn btn-primary">
                        <i class="fas fa-credit-card"></i> <?= t('orders.pay_now', '前往付款') ?>
                    </a>
                <?php endif; ?>
                <?php if (($order['payment_method'] ?? '') === 'school' && ($order['status'] ?? '') === 'pending'): ?>
                    <div style="display:inline-flex; align-items:center; gap:8px; padding:8px 20px; background:#fff3cd; border-radius:6px; color:#856404; font-size:14px;">
                        <i class="fas fa-info-circle"></i>
                        <?= t('orders.school_wait', '學校處理中，請稍候') ?>
                    </div>
                <?php endif; ?>
                <a href="<?= base_url('product') ?>" class="btn btn-secondary">
                    <i class="fas fa-images"></i> <?= t('package.continue_shopping', '繼續選購') ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php if (($order['status'] ?? '') === 'pending' && ($order['payment_method'] ?? '') !== 'school'): ?>
<script>
(function () {
    const orderId = <?= (int)($order['id'] ?? 0) ?>;
    let tries = 0;
    const timer = setInterval(async function () {
        tries++;
        if (tries > 10) {
            clearInterval(timer);
            return;
        }
        try {
            const res = await fetch('<?= base_url('payment/kpay/status/') ?>' + orderId, { credentials: 'same-origin' });
            const data = await res.json();
            if (data && data.success && data.data && data.data.status && data.data.status !== 'pending') {
                clearInterval(timer);
                location.reload();
            }
        } catch (e) {}
    }, 3000);
})();
</script>
<?php endif; ?>

<?= $this->endSection() ?>