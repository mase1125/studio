<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .about-hero {
        background: linear-gradient(135deg, #FFF8F0 0%, #F5EEE6 100%);
        padding: 60px 0;
        border-radius: 12px;
        margin-bottom: 40px;
        text-align: center;
    }
    
    .about-hero h1 {
        font-size: 36px;
        color: #E88A2A;
        margin-bottom: 15px;
    }
    
    .about-hero p {
        font-size: 18px;
        color: #666;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .about-content {
        max-width: 900px;
        margin: 0 auto 40px;
    }
    
    .about-content h3 {
        color: #E88A2A;
        margin: 30px 0 15px;
        font-size: 22px;
        padding-bottom: 8px;
        border-bottom: 2px solid #FFF0E0;
    }
    
    .about-content p {
        color: #555;
        line-height: 1.8;
        margin-bottom: 15px;
        font-size: 16px;
    }
    
    .about-content ul,
    .about-content ol {
        color: #555;
        line-height: 1.8;
        padding-left: 25px;
        margin-bottom: 15px;
    }
    
    .about-content ul li,
    .about-content ol li {
        margin-bottom: 8px;
    }
    
    .about-content strong {
        color: #333;
    }
    
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    
    .value-item {
        background: #fff;
        padding: 25px 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border-top: 4px solid #E88A2A;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .value-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .value-item i {
        font-size: 36px;
        color: #E88A2A;
        margin-bottom: 12px;
    }
    
    .value-item h4 {
        color: #333;
        margin-bottom: 8px;
        font-size: 18px;
    }
    
    .value-item p {
        color: #666;
        font-size: 14px;
        margin: 0;
    }
    
    .cta-box {
        background: #FFF8F0;
        padding: 40px 30px;
        border-radius: 12px;
        margin: 40px 0;
        text-align: center;
    }
    
    .cta-box h3 {
        color: #E88A2A;
        margin-bottom: 10px;
    }
    
    .cta-box p {
        color: #666;
        margin: 10px 0 20px;
    }
    
    @media (max-width: 768px) {
        .about-hero {
            padding: 40px 20px;
        }
        .about-hero h1 {
            font-size: 28px;
        }
        .about-hero p {
            font-size: 15px;
        }
        .values-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    @media (max-width: 480px) {
        .values-grid {
            grid-template-columns: 1fr;
        }
        .about-content h3 {
            font-size: 18px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="about-hero">
        <h1><?= esc($title ?? t('about.title', '關於我們')) ?></h1>
    </div>
    
    <div class="about-content">
        <?= $about_content ?? '' ?>
    </div>
    
    <!-- 行動呼籲 -->
    <div class="cta-box">
        <h3><?= t('about.more_title', '想了解更多？') ?></h3>
        <p><?= t('about.more_text', '歡迎聯絡我們，為您的學校度身訂造最合適的拍攝方案') ?></p>
        <a href="<?= base_url('contact') ?>" class="btn-primary"><?= t('common.contact_us', '聯絡我們') ?></a>
    </div>
</div>


<?= $this->endSection() ?>