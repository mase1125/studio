<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .service-detail-hero {
        padding: 80px 0 60px;
        background: linear-gradient(135deg, #1a1a2e 0%, #2d2d44 100%);
        color: #fff;
        text-align: center;
    }
    .service-detail-hero h1 {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 12px;
		color: #fff;
    }
    .service-detail-hero .lead {
        font-size: 17px;
        opacity: 0.8;
        max-width: 700px;
        margin: 0 auto;
    }
    .service-detail-hero .icon {
        font-size: 48px;
        color: #e88a2a;
        margin-bottom: 20px;
    }
    .service-detail-body {
        padding: 60px 0;
    }
    .service-detail-body .content {
        font-size: 15px;
        line-height: 1.9;
        color: #444;
    }
    .service-detail-body .content h2 {
        font-size: 26px;
        color: #1a1a2e;
        margin: 30px 0 15px;
        padding-bottom: 10px;
        border-bottom: 3px solid #e88a2a;
        display: inline-block;
    }
    .service-detail-body .content h3 {
        font-size: 20px;
        color: #1a1a2e;
        margin: 25px 0 12px;
    }
    .service-detail-body .content img {
        max-width: 100%;
        border-radius: 8px;
        margin: 20px 0;
    }
    .service-detail-body .content h1,
    .service-detail-body .content h2,
    .service-detail-body .content h3,
    .service-detail-body .content h4,
    .service-detail-body .content h5,
    .service-detail-body .content h6 {
        text-transform: none;
        font-family: inherit;
        letter-spacing: normal;
    }
    .service-detail-body .content ul,
    .service-detail-body .content ol {
        margin: 12px 0 16px;
        padding-left: 1.4em;
        list-style-position: outside;
    }
    .service-detail-body .content ul {
        list-style: disc;
    }
    .service-detail-body .content ol {
        list-style: decimal;
    }
    .service-detail-body .content ul ul {
        list-style: circle;
        margin: 6px 0;
    }
    .service-detail-body .content ol ol {
        list-style: lower-alpha;
        margin: 6px 0;
    }
    .service-detail-body .content li {
        display: list-item;
        margin: 0 0 8px;
        padding: 0;
    }
    .service-detail-body .content p {
        margin: 0 0 14px;
    }
    .service-detail-body .content strong,
    .service-detail-body .content b {
        font-weight: 700;
        color: #1a1a2e;
    }
    .service-detail-body .content em { font-style: italic; }
    .service-detail-body .content a { color: #e88a2a; }
    .service-detail-body .content blockquote {
        margin: 16px 0;
        padding: 8px 0 8px 14px;
        border-left: 3px solid #e88a2a;
        color: #666;
    }
    .service-detail-body .content table {
        width: 100%;
        border-collapse: collapse;
        margin: 16px 0;
    }
    .service-detail-body .content th,
    .service-detail-body .content td {
        border: 1px solid #e5e5e5;
        padding: 8px 10px;
        text-align: left;
    }
    .service-page-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 8px 0 28px;
    }
    .service-page-links a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 999px;
        background: #fff7ef;
        color: #c56d12;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }
    .service-page-links a:hover { background: #e88a2a; color: #fff; }
    .service-sidebar {
        position: sticky;
        top: 100px;
    }
    .service-sidebar .box {
        background: #f8f6f3;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
    }
    .service-sidebar .box h3 {
        font-size: 17px;
        color: #1a1a2e;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e88a2a;
        display: inline-block;
    }
    .related-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #e5e5e5;
        text-decoration: none;
        color: inherit;
        transition: all 0.25s;
    }
    .related-item:last-child { border-bottom: none; }
    .related-item:hover { padding-left: 6px; color: #e88a2a; }
    .related-item .icon {
        width: 42px;
        height: 42px;
        background: #fff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e88a2a;
        flex-shrink: 0;
    }
    .related-item .title {
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 3px;
    }
    .related-item .desc {
        font-size: 12px;
        color: #999;
        margin: 0;
    }
    .cta-box {
        background: linear-gradient(135deg, #e88a2a, #d17a1e) !important;
        color: #fff;
        text-align: center;
    }
    .cta-box h3 { color: #fff; border-bottom-color: rgba(255,255,255,0.3); }
    .cta-btn {
        display: inline-block;
        background: #fff;
        color: #e88a2a;
        padding: 11px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 10px;
    }
    .cta-btn:hover { background: #1a1a2e; color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero -->
<section class="service-detail-hero">
    <div class="container">
        <div class="icon">
            <i class="fas <?= esc($service['icon'] ?: 'fa-camera') ?>"></i>
        </div>
        <h1><?= esc($service['title']) ?></h1>
        <?php if (!empty($service['subtitle'])): ?>
        <p class="lead"><?= esc($service['subtitle']) ?></p>
        <?php elseif (!empty($service['desc'])): ?>
        <p class="lead"><?= esc($service['desc']) ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- 內容 -->
<section class="service-detail-body">
    <div class="container">
        <div class="row g-5">
            <!-- 側邊欄 -->
            <div class="col-lg-4">
                <aside class="service-sidebar">
                    
                    <!-- 相關服務 -->
                    <?php if (!empty($related_services)): ?>
                    <div class="box">
                        <h3><i class="fas fa-th-large" style="color:#e88a2a;"></i> <?= t('service.other', '其他服務') ?></h3>
                        <?php foreach ($related_services as $related): ?>
                        <a href="<?= base_url('service/' . $related['slug']) ?>" class="related-item">
                            <div class="icon">
                                <i class="fas <?= esc($related['icon'] ?: 'fa-camera') ?>"></i>
                            </div>
                            <div>
                                <h4 class="title"><?= esc($related['title']) ?></h4>
                                <p class="desc"><?= esc($related['desc']) ?></p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- CTA -->
                    <div class="box cta-box">
                        <h3><i class="fas fa-headset"></i> <?= t('service.need_help', '需要協助？') ?></h3>
                        <p style="font-size:14px; line-height:1.7; margin-bottom:15px;">
                            <?= t('service.help_text', '想了解更詳細的服務內容或報價，歡迎隨時聯絡我們') ?>
                        </p>
                        <a href="<?= base_url('contact') ?>" class="cta-btn">
                            <i class="fas fa-envelope"></i> <?= t('service.enquire', '立即查詢') ?>
                        </a>
                    </div>
                    
                </aside>
            </div>
            <!-- 主內容 -->
            <div class="col-lg-8">
                
                <!-- 主視覺圖 -->
                <?php if (!empty($service['hero_image'])): ?>
                <?php 
                $heroPath = FCPATH . 'uploads/service/' . $service['hero_image'];
                $heroSrc = file_exists($heroPath) 
                    ? base_url('uploads/service/' . $service['hero_image'])
                    : '';
                ?>
                <?php if ($heroSrc): ?>
                <div class="mb-4">
                    <img src="<?= $heroSrc ?>" 
                         alt="<?= esc($service['title']) ?>"
                         style="width:100%; border-radius:12px; box-shadow:0 8px 30px rgba(0,0,0,0.1);">
                </div>
                <?php endif; ?>
                <?php endif; ?>

                <!-- HTML 內容 -->
                <div class="content">
                    <?php
                    $contentHtml = (string)($service['content'] ?? '');
                    if ($contentHtml !== '' && strpos($contentHtml, '<') === false && strpos($contentHtml, '&lt;') !== false) {
                        $contentHtml = html_entity_decode($contentHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    }
                    ?>
                    <?php if ($contentHtml !== ''): ?>
                        <?= $contentHtml ?>
                    <?php else: ?>
                        <p><?= t('service.offer', '我們提供專業的「{title}」服務。', ['{title}' => esc($service['title'])]) ?></p>
                        <h2><?= t('service.features', '服務特色') ?></h2>
                        <ul>
                            <li><?= t('service.feature_1', '專業攝影團隊，多年經驗') ?></li>
                            <li><?= t('service.feature_2', '使用頂級攝影器材') ?></li>
                            <li><?= t('service.feature_3', '客製化拍攝方案') ?></li>
                            <li><?= t('service.feature_4', '準時交件，品質保證') ?></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <?php if (!empty($page_links)): ?>
                <div class="service-page-links">
                    <?php foreach ($page_links as $pageLink): ?>
                    <a href="<?= base_url('service/' . $pageLink['slug']) ?>">
                        <i class="fas <?= esc($pageLink['icon'] ?: 'fa-link') ?>"></i>
                        <?= esc($pageLink['title']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($photos)): ?>
                <div class="mb-4">
                    <h2 style="font-size:24px; color:#1a1a2e; margin-bottom:20px; padding-bottom:12px; border-bottom:3px solid #e88a2a; display:inline-block;">
                        <i class="fas fa-images" style="color:#e88a2a;"></i> <?= t('service.portfolio', '作品展示') ?>
                    </h2>
                    <div class="row g-3">
                        <?php foreach ($photos as $photo): ?>
                        <div class="col-6 col-lg-4">
                            <a href="<?= esc($photo['full_url']) ?>" target="_blank" style="display:block; border-radius:8px; overflow:hidden; aspect-ratio:4/3; background:#f8f5f2;">
                                <img src="<?= esc($photo['thumb_url']) ?>"
                                     alt="<?= esc($photo['title'] ?: $photo['photo_no']) ?>"
                                     loading="lazy"
                                     style="width:100%; height:100%; object-fit:cover;">
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
            </div>
            
            
            
        </div>
    </div>
</section>

<?= $this->endSection() ?>