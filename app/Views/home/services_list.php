<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* ============================================================
       服務列表頁
    ============================================================ */
    .services-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d2d44 100%);
        padding: 80px 0 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .services-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e88a2a' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.6;
    }
    
    .services-hero .container {
        position: relative;
        z-index: 1;
    }
    
    .services-hero .sub-title {
        display: inline-block;
        color: #e88a2a;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    
    .services-hero h1 {
        color: #fff;
        font-size: 42px;
        font-weight: 700;
        font-family: 'Noto Serif TC', 'Playfair Display', serif;
        margin-bottom: 16px;
        line-height: 1.3;
    }
    
    .services-hero p {
        color: rgba(255,255,255,0.7);
        font-size: 16px;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.7;
    }
    
    /* 服務卡片 */
    .services-grid {
        padding: 60px 0 80px;
        background: #f8f6f3;
    }
    
    .service-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid #eee;
        position: relative;
    }
    
    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(232, 138, 42, 0.15);
        border-color: #e88a2a;
    }
    
    .service-card .card-image {
        width: 100%;
        aspect-ratio: 16 / 10;
        background: linear-gradient(135deg, #f5f5f5, #e8e8e8);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .service-card .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    
    .service-card:hover .card-image img {
        transform: scale(1.08);
    }
    
    .service-card .card-image .placeholder-icon {
        font-size: 80px;
        color: rgba(232, 138, 42, 0.3);
        transition: all 0.35s;
    }
    
    .service-card:hover .card-image .placeholder-icon {
        color: rgba(232, 138, 42, 0.6);
        transform: scale(1.1);
    }
    
    .service-card .card-icon-badge {
        position: absolute;
        bottom: -25px;
        right: 25px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #e88a2a;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(232, 138, 42, 0.3);
        z-index: 2;
        transition: all 0.3s;
    }
    
    .service-card:hover .card-icon-badge {
        background: #d17a1e;
        transform: rotate(15deg) scale(1.1);
    }
    
    .service-card .card-body {
        padding: 35px 25px 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .service-card .card-body h3 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 12px;
        font-family: 'Noto Serif TC', serif;
        line-height: 1.4;
    }
    
    .service-card .card-body p {
        font-size: 14px;
        color: #666;
        line-height: 1.7;
        margin-bottom: 20px;
        flex: 1;
    }
    
    .service-card .card-body .readmore {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #e88a2a;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s;
        align-self: flex-start;
    }
    
    .service-card .card-body .readmore:hover {
        gap: 12px;
        color: #d17a1e;
    }
    
    .service-card .card-body .readmore i {
        transition: transform 0.3s;
    }
    
    .service-card:hover .card-body .readmore i {
        transform: translateX(4px);
    }
    
    /* 空狀態 */
    .empty-services {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 12px;
    }
    
    .empty-services i {
        font-size: 72px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .empty-services h3 {
        color: #1a1a2e;
        margin-bottom: 12px;
    }
    
    .empty-services p {
        color: #999;
    }
    
    @media (max-width: 768px) {
        .services-hero {
            padding: 60px 0 40px;
        }
        
        .services-hero h1 {
            font-size: 28px;
        }
        
        .services-hero p {
            font-size: 14px;
        }
        
        .services-grid {
            padding: 40px 0 60px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ============================================================
     Hero
============================================================ -->
<section class="services-hero">
    <div class="container">
        <span class="sub-title"><?= esc($subtitle ?? t('service.scope', '服務範圍')) ?></span>
        <h1><?= esc($title ?? t('service.one_stop', '專業攝影 · 一站式方案')) ?></h1>
        <p><?= t('service.intro', '我們提供全方位的學校攝影服務，從團體照、畢業照到典禮錄影，用心捕捉每個重要時刻。') ?></p>
    </div>
</section>

<!-- ============================================================
     服務列表
============================================================ -->
<section class="services-grid">
    <div class="container">
        <?php if (empty($services)): ?>
        
        <div class="empty-services">
            <i class="fas fa-camera-retro"></i>
            <h3><?= t('service.empty_title', '暫無服務項目') ?></h3>
            <p><?= t('service.empty_text', '服務項目正在籌備中，請稍後再訪') ?></p>
        </div>
        
        <?php else: ?>
        
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="<?= 0.1 * $service['index'] ?>s">
                <a href="<?= base_url('service/' . $service['slug']) ?>" 
                   style="text-decoration: none; color: inherit; display: block; height: 100%;">
                    <div class="service-card">
                        
                        <!-- 圖片區 -->
                        <div class="card-image">
                            <?php 
                            $imageSrc = '';
                            if (!empty($service['image'])) {
                                if (file_exists(FCPATH . 'assets/images/services/' . $service['image'])) {
                                    $imageSrc = base_url('assets/images/services/' . $service['image']);
                                } elseif (file_exists(FCPATH . 'uploads/services/' . $service['image'])) {
                                    $imageSrc = base_url('uploads/services/' . $service['image']);
                                } elseif (file_exists(FCPATH . 'assets/images/' . $service['image'])) {
                                    $imageSrc = base_url('assets/images/' . $service['image']);
                                }
                            }
                            ?>
                            
                            <?php if ($imageSrc): ?>
                                <img src="<?= $imageSrc ?>" 
                                     alt="<?= esc($service['title']) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <i class="fas <?= esc($service['icon']) ?> placeholder-icon"></i>
                            <?php endif; ?>
                            
                            <!-- 圖示徽章 -->
                            <div class="card-icon-badge">
                                <i class="fas <?= esc($service['icon']) ?>"></i>
                            </div>
                        </div>
                        
                        <!-- 內容區 -->
                        <div class="card-body">
                            <h3><?= esc($service['title']) ?></h3>
                            <p><?= esc($service['desc']) ?></p>
                            <span class="readmore">
                                <?= esc($service['link_text'] ?: t('common.learn_details', '了解詳情')) ?>
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                        
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     聯絡 CTA
============================================================ -->
<section style="background: #fff; padding: 60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 style="font-size: 28px; color: #1a1a2e; margin-bottom: 16px; font-family: 'Noto Serif TC', serif;">
                    <?= t('service.more', '想了解更多服務詳情？') ?>
                </h2>
                <p style="color: #666; margin-bottom: 25px; font-size: 16px;">
                    <?= t('service.welcome', '歡迎隨時聯絡我們，我們的團隊將竭誠為您服務') ?>
                </p>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="<?= base_url('contact') ?>" 
                       style="display: inline-flex; align-items: center; gap: 8px; background: #e88a2a; color: #fff; padding: 12px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                       onmouseover="this.style.background='#d17a1e'; this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='#e88a2a'; this.style.transform='translateY(0)'">
                        <i class="fas fa-envelope"></i> <?= t('common.contact_us', '聯絡我們') ?>
                    </a>
                    <a href="<?= base_url() ?>" 
                       style="display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #1a1a2e; padding: 12px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; border: 2px solid #ddd; transition: all 0.3s;"
                       onmouseover="this.style.borderColor='#e88a2a'; this.style.color='#e88a2a'"
                       onmouseout="this.style.borderColor='#ddd'; this.style.color='#1a1a2e'">
                        <i class="fas fa-home"></i> <?= t('common.home', '返回首頁') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>