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
        <h1><?= $content['title'] ?? t('pages.shipping', '送貨及退換貨政策') ?></h1>
        
        <?php if (!empty($content['content'])): ?>
            <?= $content['content'] ?>
        <?php else: ?>
            <h2><?= t('pages.ship_1', '（一）送貨政策') ?></h2>
            <h3><?= t('pages.ship_1a', '1. 學校集體派發（免費）') ?></h3>
            <p><?= t('pages.ship_1a_body') ?></p>
            <h3><?= t('pages.ship_1b', '2. 配送時間說明') ?></h3>
            <p><?= t('pages.ship_1b_body') ?></p>
            <h2><?= t('pages.ship_2', '（二）退換貨與退款政策') ?></h2>
            <p><?= t('pages.ship_2_body') ?></p>
            <h3><?= t('pages.ship_no', '1. 不接受退款／換貨之情況') ?></h3>
            <ul>
                <li><?= t('pages.ship_no_1') ?></li>
                <li><?= t('pages.ship_no_2') ?></li>
                <li><?= t('pages.ship_no_3') ?></li>
                <li><?= t('pages.ship_no_4') ?></li>
            </ul>
            <h3><?= t('pages.ship_yes', '2. 接受免費補印／換貨之情況（售後保障）') ?></h3>
            <p><?= t('pages.ship_yes_body') ?></p>
            <ul>
                <li><?= t('pages.ship_yes_1') ?></li>
                <li><?= t('pages.ship_yes_2') ?></li>
                <li><?= t('pages.ship_yes_3') ?></li>
            </ul>
            <h3><?= t('pages.ship_flow', '3. 瑕疵回報及售後處理流程') ?></h3>
            <ul>
                <li><?= t('pages.ship_flow_1') ?></li>
                <li><?= t('pages.ship_flow_2') ?></li>
                <li><?= t('pages.ship_flow_3') ?></li>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>