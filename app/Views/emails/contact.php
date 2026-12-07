<?php helper(['lang', 'setting']); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= t('mail.contact_title', '聯絡我們') ?></title>
    <style>
        body {
            font-family: Arial, 'Microsoft JhengHei', sans-serif;
            background: #f5f5f5;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            border-bottom: 3px solid #f26522;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1a1a2e;
            margin: 0;
            font-size: 24px;
        }
        .header .sub {
            color: #999;
            font-size: 13px;
        }
        .info {
            margin: 15px 0;
            padding: 15px;
            background: #f8f5f2;
            border-radius: 6px;
        }
        .info-item {
            padding: 4px 0;
        }
        .info-item strong {
            color: #f26522;
            display: inline-block;
            min-width: 60px;
        }
        .message-box {
            padding: 15px;
            background: #faf8f6;
            border-radius: 6px;
            border-left: 3px solid #f26522;
            margin: 15px 0;
            white-space: pre-wrap;
            line-height: 1.8;
        }
        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            color: #999;
            font-size: 13px;
            text-align: center;
        }
        .footer .brand {
            color: #f26522;
            font-weight: 600;
        }
        .badge {
            display: inline-block;
            background: #f26522;
            color: #fff;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 <?= t('mail.contact_title', '聯絡我們') ?> <span class="badge"><?= t('mail.new_enquiry', '新查詢') ?></span></h1>
            <div class="sub"><?= t('mail.from_site', '來自 {name} 網站', ['{name}' => esc(setting_lang('site_name', 'Studio One 一號工作室', 'Studio One'))]) ?></div>
        </div>
        
        <div class="info">
            <div class="info-item"><strong><?= t('mail.name', '姓名：') ?></strong> <?= esc($name ?? 'N/A') ?></div>
            <div class="info-item"><strong><?= t('mail.email', '電郵：') ?></strong> <a href="mailto:<?= esc($email ?? '') ?>"><?= esc($email ?? 'N/A') ?></a></div>
            <?php if (!empty($phone)): ?>
            <div class="info-item"><strong><?= t('mail.phone', '電話：') ?></strong> <?= esc($phone) ?></div>
            <?php endif; ?>
            <div class="info-item"><strong><?= t('mail.subject', '主旨：') ?></strong> <?= esc($subject ?? t('mail.subject_web', '網上查詢')) ?></div>
            <div class="info-item"><strong><?= t('mail.time', '時間：') ?></strong> <?= date('Y-m-d H:i:s') ?></div>
        </div>
        
        <h3 style="color: #1a1a2e; margin-bottom: 8px;">📝 <?= t('mail.body', '查詢內容') ?></h3>
        <div class="message-box"><?= esc($message ?? '') ?></div>
        
        <div class="footer">
            <p>
                <?= t('mail.auto', '此電郵由 {name} 網站自動發送', ['{name}' => '<span class="brand">' . esc(setting_lang('site_name', 'Studio One 一號工作室', 'Studio One')) . '</span>']) ?><br>
                <?= t('mail.no_reply', '請勿直接回覆此電郵') ?>
            </p>
            <p style="font-size: 12px; color: #ccc;">
                <?= setting('contact_phone', '2385 0522 / 2385 0533') ?> | 
                <?= setting('contact_email', 'cs@studioone.hk') ?>
            </p>
        </div>
    </div>
</body>
</html>