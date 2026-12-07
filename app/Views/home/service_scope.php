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
    
    .legal-page h3 {
        color: #555;
        font-size: 16px;
        margin: 20px 0 10px;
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
    
    .legal-page strong {
        color: #333;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="legal-page">
        <h1><?= $content['title'] ?? t('pages.scope', '服務範疇') ?></h1>
        
        <?php if (!empty($content['content'])): ?>
            <?= $content['content'] ?>            
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>