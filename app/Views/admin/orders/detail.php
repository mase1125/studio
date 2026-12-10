<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .order-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }
    
    .order-detail-grid .info-box {
        background: var(--admin-bg);
        padding: 15px 20px;
        border-radius: var(--admin-radius);
    }
    
    .order-detail-grid .info-box .label {
        font-size: 12px;
        color: var(--admin-text-light);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .order-detail-grid .info-box .value {
        font-size: 16px;
        font-weight: 600;
        color: var(--admin-text);
        margin-top: 2px;
    }
    
    .status-update {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        padding: 15px 20px;
        background: var(--admin-bg);
        border-radius: var(--admin-radius);
        margin-top: 20px;
    }
    
    .status-update select {
        padding: 8px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
    }
    
    .status-update select:focus {
        border-color: var(--admin-accent);
        outline: none;
    }
    
    .status-update textarea {
        flex: 1;
        min-width: 200px;
        padding: 8px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        resize: vertical;
        font-family: inherit;
    }

    .refund-form {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    .refund-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .refund-form input {
        padding: 8px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
    }
    .refund-form input:focus {
        border-color: var(--admin-accent);
        outline: none;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-file-invoice"></i> 
        訂單詳情 #<?= $order['order_no'] ?>
        <span class="status-badge" style="background:<?= $status_colors[$order['status']] ?? '#6c757d' ?>20; color:<?= $status_colors[$order['status']] ?? '#6c757d' ?>; margin-left:12px;">
            <?= $status_labels[$order['status']] ?? $order['status'] ?>
        </span>
    </div>
    
    <div style="margin-bottom:15px;">
        <a href="<?= base_url('admin/orders') ?>" class="btn-admin btn-admin-secondary btn-admin-sm">
            <i class="fas fa-arrow-left"></i> 返回訂單列表
        </a>
    </div>
    
    <!-- 訂單資訊 -->
    <div class="order-detail-grid">
        <div class="info-box">
            <div class="label">學生姓名</div>
            <div class="value"><?= $order['student_name'] ?></div>
        </div>
        <div class="info-box">
            <div class="label">班別</div>
            <div class="value"><?= $order['class_name'] ?></div>
        </div>
        <div class="info-box">
            <div class="label">訂購日期</div>
            <div class="value"><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></div>
        </div>
        <div class="info-box">
            <div class="label">付款方式</div>
            <div class="value"><?= $order['payment_method'] ? strtoupper($order['payment_method']) : '-' ?></div>
        </div>
        <?php if ($order['paid_at']): ?>
        <div class="info-box">
            <div class="label">付款日期</div>
            <div class="value"><?= date('Y-m-d H:i', strtotime($order['paid_at'])) ?></div>
        </div>
        <div class="info-box">
            <div class="label">付款金額</div>
            <div class="value">$<?= number_format($order['paid_amount'], 2) ?></div>
        </div>
        <?php endif; ?>
        <?php if (!empty($order['contact_phone'])): ?>
        <div class="info-box">
            <div class="label">聯絡電話</div>
            <div class="value"><?= esc($order['contact_phone']) ?></div>
        </div>
        <?php endif; ?>
        <?php if (!empty($order['shipping_option_name']) || !empty($order['ship_address'])): ?>
        <div class="info-box">
            <div class="label">郵寄方式</div>
            <div class="value">
                <?= esc($order['shipping_option_name'] ?? '-') ?>
                <?php if ((float) ($order['shipping_fee'] ?? 0) > 0): ?>
                    (HK$<?= number_format((float) $order['shipping_fee'], 2) ?>)
                <?php endif; ?>
            </div>
        </div>
        <div class="info-box" style="grid-column:1/-1;">
            <div class="label">郵寄地址</div>
            <div class="value" style="font-weight:normal; font-size:14px;">
                <?= esc($order['ship_name'] ?? '') ?>
                <?php if (!empty($order['ship_phone'])): ?>
                    （<?= esc($order['ship_phone']) ?>）
                <?php endif; ?>
                <br>
                <?= nl2br(esc($order['ship_address'] ?? '')) ?>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($order['notes']): ?>
        <div class="info-box" style="grid-column:1/-1;">
            <div class="label">備註</div>
            <div class="value" style="font-weight:normal; font-size:14px;"><?= nl2br($order['notes']) ?></div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- 訂購項目 -->
    <h4 style="margin-bottom:12px;">訂購項目</h4>
	<div class="table-responsive">
		<table class="admin-table">
			<thead>
				<tr>
					<th>相片編號</th>
					<th>相片名稱</th>
					<th>規格</th>
					<th>單價</th>
					<th style="text-align:center;">數量</th>
					<th style="text-align:right;">小計</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($order['items'] as $item): ?>
                <?php $isFeeRow = (int) ($item['photo_id'] ?? 0) === 0; ?>
				<tr<?= $isFeeRow ? ' style="background:#fff7ed;"' : '' ?>>
					<td>
						<strong style="color:#e88a2a; font-family:monospace;">
							<?= $isFeeRow ? '—' : esc(photo_name_with_class($item['photo_no'] ?? '', $item['class_name'] ?? '')) ?>
						</strong>
					</td>
					<td>
                        <?php if ($isFeeRow): ?>
                            <?= esc($item['package_name'] ?? '套餐費用') ?>
                            <span style="display:inline-block; background:#fff0e0; color:#f26522; font-size:11px; padding:1px 8px; border-radius:10px; margin-left:6px;">套餐</span>
                        <?php else: ?>
                            <?= esc($item['photo_title'] ?? '-') ?>
                            <?php if (!empty($item['package_name'])): ?>
                                <span style="display:inline-block; background:#fff0e0; color:#f26522; font-size:11px; padding:1px 8px; border-radius:10px; margin-left:6px;"><?= esc($item['package_name']) ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
					<td><?= $isFeeRow ? '套餐費用' : esc($item['spec_name'] ?? '-') ?></td>
					<td>$<?= number_format($item['unit_price'] ?? 0, 2) ?></td>
					<td style="text-align:center;"><?= (int)($item['quantity'] ?? 0) ?></td>
					<td style="text-align:right;">$<?= number_format($item['subtotal'] ?? 0, 2) ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr style="font-weight:700; font-size:18px;">
					<td colspan="5" style="text-align:right;">總計</td>
					<td style="text-align:right; color:var(--admin-accent);">
						$<?= number_format($order['total_amount'], 2) ?>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
    
    <?php if (($order['payment_method'] ?? '') === 'kpay' && in_array($order['status'], ['paid', 'processing', 'completed'], true)): ?>
    <form method="post" action="<?= base_url('admin/orders/refund/' . $order['id']) ?>" class="refund-form" onsubmit="return confirm('確定向 KPay 申請全額退款？');">
        <?= csrf_field() ?>
        <div>
            <label for="refund-password">刪除密碼</label>
            <input type="password" id="refund-password" name="refund_password" required autocomplete="off" placeholder="請輸入刪除密碼">
        </div>
        <button type="submit" class="btn-admin btn-admin-secondary">
            <i class="fas fa-undo"></i> KPay 全額退款 $<?= number_format((float)((($order['total_amount'] ?? 0) > 0) ? $order['total_amount'] : ($order['paid_amount'] ?? 0)), 2) ?>
        </button>
    </form>
    <?php endif; ?>

    <!-- 更新狀態 -->
    <div class="status-update">
        <label style="font-weight:600; font-size:14px;">更新狀態：</label>
        <select id="order-status">
            <?php foreach ($status_labels as $key => $label): ?>
            <option value="<?= $key ?>" <?= $order['status'] == $key ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
            <?php endforeach; ?>
        </select>
        <textarea id="status-notes" placeholder="備註 (選填)" rows="1"></textarea>
        <button class="btn-admin btn-admin-primary" onclick="updateOrderStatus(<?= $order['id'] ?>)">
            <i class="fas fa-save"></i> 更新
        </button>
    </div>
</div>

<script>
function updateOrderStatus(orderId) {
    const status = document.getElementById('order-status').value;
    const notes = document.getElementById('status-notes').value;
    
    if (!confirm(`確定要將訂單狀態更新為「${document.getElementById('order-status').selectedOptions[0].text}」嗎？`)) {
        return;
    }
    
    $.ajax({
        url: '<?= base_url("admin/orders/update-status") ?>',
        method: 'POST',
        data: {
            order_id: orderId,
            status: status,
            notes: notes
        },
        success: function(res) {
            if (res.success) {
                alert('訂單狀態已更新');
                location.reload();
            } else {
                alert(res.message || '更新失敗');
            }
        },
        error: function() {
            alert('系統錯誤，請稍後再試');
        }
    });
}
</script>

<?= $this->endSection() ?>