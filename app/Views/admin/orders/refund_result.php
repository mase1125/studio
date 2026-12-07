<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_content') ?>
<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-undo"></i> KPay 退款
    </div>

    <div style="padding:28px 8px 12px; text-align:center;">
        <div style="font-size:28px; font-weight:700; line-height:1.4; color:<?= !empty($accepted) ? '#27ae60' : '#c0392b' ?>;">
            <?= esc($message) ?>
        </div>
        <div style="margin-top:18px; color:#555; font-size:15px;">
            訂單 #<?= esc($order['order_no']) ?>　退款金額 $<?= number_format((float)$amount, 2) ?>
        </div>
        <div style="margin-top:10px; color:#555; font-size:14px;">
            <?php if (!empty($refunded)): ?>
            訂單狀態已改為已退款，報表不再計入這張訂單。
            <?php elseif (!empty($accepted)): ?>
            退款已提交，訂單暫時仍是已付款。KPay 確認成功後才會改狀態。
            <?php else: ?>
            退款沒有完成，訂單仍是已付款，報表不會變。
            <?php endif; ?>
        </div>
        <div style="margin-top:8px; color:#777; font-size:13px; word-break:break-all;">
            outRefundNo：<?= esc($outRefundNo) ?>
            <?php if ($managedOutTradeNo !== ''): ?>
            <br>managedOutTradeNo：<?= esc($managedOutTradeNo) ?>
            <?php endif; ?>
            <?php if (!empty($oriOrderNo)): ?>
            <br>oriOrderNo：<?= esc($oriOrderNo) ?>
            <?php endif; ?>
        </div>
        <a href="<?= base_url('admin/orders/detail/' . $order['id']) ?>" class="btn-admin btn-admin-primary" style="margin-top:28px;">
            返回商戶
        </a>
    </div>
</div>
<?= $this->endSection() ?>
