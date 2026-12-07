<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .legal-page {
        max-width: 850px;
        margin: 0 auto;
        padding: 40px 0;
    }
    
    .legal-page h1 {
        color: #E88A2A;
        text-align: center;
        margin-bottom: 20px;
		font-size:32px;
    }
    
    .legal-page .last-updated {
        text-align: center;
        color: #999;
        font-size: 14px;
        margin-bottom: 30px;
    }
    
    .legal-page h2 {
        color: #333;
        font-size: 20px;
        margin: 30px 0 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #E88A2A;
    }
    
    .legal-page p {
        color: #555;
        line-height: 1.8;
        margin-bottom: 15px;
    }
    
    .legal-page ul {
        color: #555;
        line-height: 1.8;
        padding-left: 25px;
        margin-bottom: 15px;
    }
    
    .legal-page ul li {
        margin-bottom: 5px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="legal-page">
        <h1><?= $content['title'] ?? t('pages.privacy', '私隱政策') ?></h1>
        <?php if (!empty($content['last_updated'])): ?>
		<p class="last-updated"><?= t('pages.updated', '最後更新：{date}', ['{date}' => esc($content['last_updated'])]) ?></p>
		<?php endif; ?>
        <?= $content['content'] ?? '<p>' . t('pages.privacy_empty', '私隱政策內容將在此顯示。') . '</p>' ?>
    </div>
</div>

<?= $this->endSection() ?>