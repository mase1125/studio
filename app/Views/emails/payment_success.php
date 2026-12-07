<?php helper(['lang', 'setting']); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title><?= t('mail.paid_title', '付款成功通知') ?></title>
    <style>
        body { font-family: "Microsoft JhengHei", Arial, sans-serif; background: #f5f5f5; padding: 20px; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 3px solid #28a745; padding-bottom: 15px; margin-bottom: 20px; text-align: center; }
        .header .icon { font-size: 48px; color: #28a745; }
        .header h1 { color: #1a1a2e; margin: 5px 0; font-size: 24px; }
        .success-box { background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 15px; text-align: center; margin: 20px 0; }
        .success-box h2 { color: #155724; margin: 0; font-size: 20px; }
        .order-info { background: #f8f5f2; padding: 15px; border-radius: 6px; margin: 15px 0; }
        .order-info .label { color: #999; font-size: 13px; }
        .order-info .value { font-weight: 600; color: #1a1a2e; }
        .items { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .items th { background: #f8f5f2; padding: 10px; text-align: left; font-size: 13px; }
        .items td { padding: 10px; border-bottom: 1px solid #eee; }
        .total { text-align: right; font-size: 18px; font-weight: 700; color: #f26522; padding-top: 15px; border-top: 2px solid #f26522; }
        .footer { margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee; color: #999; font-size: 13px; text-align: center; }
        .btn { display: inline-block; padding: 12px 30px; background: #f26522; color: #fff; text-decoration: none; border-radius: 50px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1><?= t('mail.paid_heading', '付款成功！') ?></h1>
        </div>
        
        <div class="success-box">
            <h2>🎉 <?= t('mail.paid_thanks', '感謝您的訂購！') ?></h2>
        </div>
        
        <p><?= t('mail.dear', '親愛的 {name}，', ['{name}' => esc($student_name ?? t('mail.customer', '客戶'))]) ?></p>
        <p><?= t('mail.paid_body', '您的付款已成功完成！我們將開始處理您的相片訂單。') ?></p>
        
        <div class="order-info">
            <div><span class="label"><?= t('mail.order_no', '訂單編號：') ?></span><span class="value">#<?= esc($order_no ?? '') ?></span></div>
            <div><span class="label"><?= t('mail.paid_at', '付款時間：') ?></span><span class="value"><?= esc($paid_at ?? date('Y-m-d H:i:s')) ?></span></div>
            <div><span class="label"><?= t('mail.paid_amount', '付款金額：') ?></span><span class="value">$<?= number_format($total_amount ?? 0, 2) ?></span></div>
        </div>
        
        <table class="items">
            <thead>
                <tr>
                    <th><?= t('mail.item', '項目') ?></th>
                    <th align="center"><?= t('mail.qty', '數量') ?></th>
                    <th align="right"><?= t('mail.subtotal', '小計') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items ?? [] as $item): ?>
                <tr>
                    <td><?= esc(spec_label($item['spec_name'] ?? '')) ?></td>
                    <td align="center"><?= $item['quantity'] ?? 0 ?></td>
                    <td align="right">$<?= number_format($item['subtotal'] ?? 0, 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total">
            <?= t('mail.grand', '總計：') ?>$<?= number_format($total_amount ?? 0, 2) ?>
        </div>
        
        <p style="margin: 20px 0;"><?= t('mail.lead_time', '訂單將在 7-14 個工作天內完成製作並寄出。') ?></p>
        
        <p style="margin: 20px 0; text-align:center;">
            <a href="<?= base_url('product/order/' . ($order_id ?? 0)) ?>" class="btn"><?= t('mail.view_order', '查看訂單詳情') ?></a>
        </p>
        
        <div class="footer">
            <p><?= setting_lang('site_name', 'Studio One 一號工作室', 'Studio One') ?></p>
            <p><?= t('mail.phone_label', '電話：') ?><?= setting('contact_phone', '2385 0522 / 2385 0533') ?></p>
            <p style="font-size:11px; color:#ccc;"><?= t('mail.auto_short', '此電郵由系統自動發送，請勿直接回覆') ?></p>
        </div>
    </div>
</body>
</html>