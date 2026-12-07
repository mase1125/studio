<?= $this->extend('layout/header') ?>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "<?= setting_lang('site_name', 'Studio One 一號工作室', 'Studio One') ?>",
    "description": "<?= setting_lang('site_description', '專業學校攝影服務', 'Professional School Photography Services') ?>",
    "telephone": "<?= setting('contact_phone', '2385 0522 / 2385 0533') ?>",
    "email": "<?= setting('contact_email', 'cs@studioone.hk') ?>",
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "Tsuen Wan",
        "addressRegion": "Hong Kong",
        "streetAddress": "<?= setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?>"
    },
    "url": "<?= base_url() ?>",
    "logo": "<?= site_logo_url() ?>",
    "image": "<?= base_url('assets/images/og-image.jpg') ?>",
    "openingHours": "Mo-Fr 09:00-18:00",
    "sameAs": [
        <?php if (setting('facebook_url')): ?>"<?= setting('facebook_url') ?>",<?php endif; ?>
        <?php if (setting('instagram_url')): ?>"<?= setting('instagram_url') ?>",<?php endif; ?>
        <?php if (setting('youtube_url')): ?>"<?= setting('youtube_url') ?>"<?php endif; ?>
    ]
}
</script>

<?= $this->section('styles') ?>
<style>
    /* ============================================================
       Hero Slideshow
    ============================================================ */
    .hero-slider-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 0px;
        margin-bottom: 0px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.12);
    }
    
    .hero-slider-wrapper .slide {
        display: none;
        position: relative;
        aspect-ratio: 3 / 1;
    }
    
    .hero-slider-wrapper .slide.active {
        display: block;
        animation: fadeIn 0.8s ease;
    }
    
    .hero-slider-wrapper .slide img,
    .hero-slider-wrapper .slide video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    
    .hero-slider-wrapper .slide .slide-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.3) 60%, transparent 100%);
        color: #fff;
        padding: 60px 40px 40px;
    }
    
    .hero-slider-wrapper .slide .slide-content h2 {
        color: #fff;
        margin-bottom: 8px;
        font-size: 48px;
        font-weight: 700;
        font-family: 'Noto Serif TC', 'Playfair Display', serif;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    
    .hero-slider-wrapper .slide .slide-content p {
        margin: 0;
        font-size: 24px;
        opacity: 0.95;
        max-width: 700px;
        line-height: 1.6;
        text-shadow: 0 1px 4px rgba(0,0,0,0.3);
    }
    
    .hero-slider-wrapper .slide .slide-content .btn-slide {
        display: inline-block;
        margin-top: 16px;
        background: #E88A2A;
        color: #fff;
        padding: 10px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .hero-slider-wrapper .slide .slide-content .btn-slide:hover {
        background: #d17a1e;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(232, 138, 42, 0.4);
    }
    
    .slider-controls {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 20px;
        pointer-events: none;
        z-index: 10;
    }
    
    .slider-controls button {
        pointer-events: auto;
        background: rgba(255,255,255,0.85);
        border: none;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
    
    .slider-controls button:hover {
        background: #fff;
        transform: scale(1.1);
        box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    }
    
    .slider-dots {
        text-align: center;
        margin-top: 16px;
        margin-bottom: 30px;
    }
    
    .slider-dots .dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        background: #ddd;
        border-radius: 50%;
        margin: 0 5px;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        padding: 0;
    }
    
    .slider-dots .dot:hover {
        background: #bbb;
    }
    
    .slider-dots .dot.active {
        background: #E88A2A;
        width: 28px;
        border-radius: 5px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    /* 產品展示連結 */
    .program-item .content h4 a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .program-item .content h4 a:hover {
        color: #E88A2A;
    }
    
    @media (max-width: 768px) {
        .hero-slider-wrapper .slide {
            aspect-ratio: 4 / 3;
        }
        .hero-slider-wrapper .slide .slide-content {
            padding: 30px 20px 20px;
        }
        .hero-slider-wrapper .slide .slide-content h2 {
            font-size: 20px;
        }
        .hero-slider-wrapper .slide .slide-content p {
            font-size: 13px;
        }
        .slider-controls button {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
        .slider-controls {
            padding: 0 10px;
        }
    }
    
    @media (max-width: 480px) {
        .hero-slider-wrapper .slide .slide-content h2 {
            font-size: 24px;
        }
        .hero-slider-wrapper .slide .slide-content p {
            font-size: 18px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ============================================================
     Hero Slideshow
============================================================ -->
<?php if (!empty($slideshow)): ?>

    <div class="hero-slider-wrapper" id="heroSlider">
        <?php foreach ($slideshow as $index => $slide): ?>
        <?php
            $slideFile = $slide['image'] ?? '';
            $ext = strtolower(pathinfo($slideFile, PATHINFO_EXTENSION));
            $isVideo = in_array($ext, ['mp4', 'mov', 'webm'], true);
        ?>
        <div class="slide <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>" data-media="<?= $isVideo ? 'video' : 'image' ?>">
            <?php if ($isVideo): ?>
            <video src="<?= base_url('assets/images/banner/' . $slideFile) ?>"
                   muted playsinline loop
                   <?= $index === 0 ? 'autoplay' : '' ?>
                   onerror="this.style.display='none'"></video>
            <?php else: ?>
            <img src="<?= base_url('assets/images/banner/' . $slideFile) ?>" 
                 alt="<?= esc($slide['title']) ?>"
                 onerror="this.src='<?= base_url('assets/images/placeholder-banner.jpg') ?>'">
            <?php endif; ?>
            <div class="slide-content">
                <?php if (!empty($slide['title'])): ?>
                <h2><?= esc($slide['title']) ?></h2>
                <?php endif; ?>
                <?php if (!empty($slide['desc'])): ?>
                <p><?= esc($slide['desc']) ?></p>
                <?php endif; ?>
                <?php if (!empty($slide['link'])): ?>
                <a href="<?= base_url($slide['link']) ?>" class="btn-slide">
                    <?= esc($slide['btn_text'] ?? t('common.learn_details', '了解詳情')) ?> 
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if (count($slideshow) > 1): ?>
        <div class="slider-controls">
            <button type="button" onclick="changeSlide(-1)" aria-label="<?= esc(t('home.prev_slide', '上一張')) ?>">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" onclick="changeSlide(1)" aria-label="<?= esc(t('home.next_slide', '下一張')) ?>">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if (count($slideshow) > 1): ?>
    <div class="slider-dots">
        <?php foreach ($slideshow as $index => $slide): ?>
        <button class="dot <?= $index === 0 ? 'active' : '' ?>" 
                onclick="goToSlide(<?= $index ?>)"
                aria-label="<?= esc(t('home.slide', '第 {n} 張', ['{n}' => (string) ($index + 1)])) ?>"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

<?php endif; ?>

<!-- ============================================================
     數字統計
============================================================ -->
<section class="talk-counter overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-8">
                <div class="talk-content">
                    <div class="section-title mb-60">
                        <span class="sub-title wow fadeInUp p2-clr"><?= esc($counter_subtitle) ?></span>
                        <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= esc($counter_title) ?></h3>
                        <p class="wow fadeInUp" data-wow-delay=".4s">
                            <?= $counter_desc ?>
                        </p>
                        <?php if (!empty($counter_btn_url)): ?>
                        <a href="<?= base_url($counter_btn_url) ?>" class="theme-btn gra-border2 wow fadeInUp" data-wow-delay=".5s">
                            <span class="black fw-medium"><?= esc($counter_btn) ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".2s">
                <div class="counter-inner">
                    <?php if (isset($counter_items[0])): ?>
                    <div class="counter-talk-items gra-border round10 mb-30">
                        <div class="icon iconbg-v2"><i class="fas fa-calendar-check webfont-icon-sm"></i></div>
                        <div class="content">
                            <h3><span class="count"><?= esc($counter_items[0]['number']) ?></span>+</h3>
                            <p><?= esc($counter_items[0]['label']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($counter_items[1])): ?>
                    <div class="counter-talk-items gra-border round10">
                        <div class="icon iconbg-v4"><i class="fas fa-school webfont-icon-sm"></i></div>
                        <div class="content">
                            <h3><span class="count"><?= esc($counter_items[1]['number']) ?></span>+</h3>
                            <p><?= esc($counter_items[1]['label']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".3s">
                <div class="counter-inner">
                    <?php if (isset($counter_items[2])): ?>
                    <div class="counter-talk-items gra-border round10 mb-30">
                        <div class="icon iconbg-v3"><i class="fas fa-image webfont-icon-sm"></i></div>
                        <div class="content">
                            <h3><span class="count"><?= esc($counter_items[2]['number']) ?></span>K+</h3>
                            <p><?= esc($counter_items[2]['label']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($counter_items[3])): ?>
                    <div class="counter-talk-items gra-border round10">
                        <div class="icon iconbg-v5"><i class="fas fa-smile webfont-icon-sm"></i></div>
                        <div class="content">
                            <h3><span class="count"><?= esc($counter_items[3]['number']) ?></span>%</h3>
                            <p><?= esc($counter_items[3]['label']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     About Section
============================================================ -->
<section class="about-sectionv1 space-top overflow-hidden">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="about-one-thumbs">
                    <div class="thumbs position-relative wow fadeInUp" data-wow-delay="1200">
                        <img src="<?= base_url('assets/images/' . $about_image) ?>?v=1.6" 
                             alt="<?= esc(t('home.team_alt', '攝影團隊')) ?>" class="round10 main-img">
                    </div>
                    <div class="about-one-grow">
                        <div class="academy-box text-center mb-30 wow fadeInUp" data-wow-delay="1400">
                            <i class="fas fa-camera-retro webfont-icon-md"></i>
                            <h4 class="black"><?= esc($about_box1_title) ?></h4>
                            <p class="pra"><?= esc($about_box1_desc) ?></p>
                        </div>
                        <div class="academy-box2 gra-border round10 wow fadeInUp" data-wow-delay="1600">
                            <div class="content">
                                <h3><span class="count"><?= esc($about_box2_number) ?></span>+</h3>
                                <p><?= esc($about_box2_desc) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-6">
                <div class="about-contentv1 ps-xxl-5">
                    <div class="section-title mb-60">
                        <span class="sub-title wow fadeInUp p3-clr"><?= esc($about_subtitle) ?></span>
                        <h3 class="m-title wow fadeInUp black mb-sm-3 mb-2" data-wow-delay=".3s"><?= esc($about_title) ?></h3>
                        <p class="mb-24 wow fadeInUp" data-wow-delay=".4s">
                            <?= $about_desc ?>
                        </p>
                        <?php if (!empty($about_btn_url)): ?>
                        <a href="<?= base_url($about_btn_url) ?>" class="theme-btn gra-border2 wow fadeInUp" data-wow-delay=".5s">
                            <span class="black fw-medium"><?= esc($about_btn) ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     服務項目（✅ 每個服務有獨立連結）
============================================================ -->
<section class="program-sectionv1 overflow-hidden space-bottom position-relative">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-60">
                    <span class="sub-title wow fadeInUp p4-clr"><?= esc($service_subtitle) ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= esc($service_title) ?></h3>
                </div>
            </div>
        </div>
        <div class="row align-items-center g-4">
            <?php foreach ($services as $index => $service): ?>
            <div class="col-lg-6 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay="<?= 0.1 + ($index * 0.1) ?>s">
                <div class="program-item gra-border">
                    <div class="icons gra-border round10 d-center">
                        <i class="fas <?= esc($service['icon']) ?> webfont-icon"></i>
                    </div>
                    <div class="content">
                        <h4>
                            <a href="<?= base_url($service['link']) ?>">
                                <?= esc($service['title']) ?>
                            </a>
                        </h4>
                        <p><?= esc($service['desc']) ?></p>
                        <a href="<?= base_url($service['link']) ?>" 
                           class="readmore d-flex align-items-center gap-2">
                            <?= esc($service['link_text']) ?> 
                            <span class="arrows mt-1"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     產品展示（✅ 支援自選相片 + 顯示數量 + 排序）
============================================================ -->
<section class="protfolio-sectionv1 overflow-hidden space-bottom position-relative" style="background: rgb(255, 248, 235);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-40 pt-60">
                    <span class="sub-title wow fadeInUp p2-clr"><?= esc($portfolio_subtitle) ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= esc($portfolio_title) ?></h3>
                </div>
            </div>
        </div>
        
        <?php if (!empty($sample_photos)): ?>
        <div class="row g-4">
            <?php foreach ($sample_photos as $index => $photo): ?>
            <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay="<?= 0.1 + ($index * 0.05) ?>s">
                <div class="program-item gra-border" style="flex-direction:column; text-align:center; padding:0; overflow:hidden; background:#fff; padding: 20px;">
                    <div style="width:100%; overflow:hidden; position:relative;">
                        <?php 
                        $imgSrc = !empty($photo['filename']) 
						? sample_photo_url($photo['filename'], 'small')
						: base_url('assets/images/placeholder-sample.jpg');
                        ?>
                        <?php
                        $photoLink = trim((string)($photo['link'] ?? ''));
                        if ($photoLink === '') {
                            $photoLink = trim((string)($view_all_samples_url ?? ''));
                        }
                        if ($photoLink === '') {
                            $photoLink = 'sample';
                        }
                        $photoHref = preg_match('#^(https?:)?//#i', $photoLink)
                            ? $photoLink
                            : base_url(ltrim($photoLink, '/'));
                        ?>
                        <img src="<?= $imgSrc ?>" 
                             alt="<?= esc($photo['title']) ?>"
                             loading="lazy"
                             style="width:100%; height:200px; object-fit:cover; transition: transform 0.5s ease;"
                             onerror="this.src='<?= base_url('assets/images/placeholder-sample.jpg') ?>'">
                        <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(242,101,34,0.8); opacity:0; transition: opacity 0.4s ease; display:flex; align-items:center; justify-content:center;"
                             onmouseover="this.style.opacity='1'" 
                             onmouseout="this.style.opacity='0'">
                            <a href="<?= esc($photoHref) ?>" 
                               class="theme-btn p4-bg" style="padding:10px 25px; font-size:13px;">
                                <span><?= t('common.view_details', '查看詳情') ?> <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                    <div class="content" style="padding:0px 20px;">
                        <h4 style="font-size:16px; margin-bottom:5px;">
                            <a href="<?= esc($photoHref) ?>" 
                               style="color:#0e2c53;">
                                <?= esc($photo['title']) ?>
                            </a>
                        </h4>
                        <p style="font-size:13px; color:#707070; margin:0;">
                            <?= esc($portfolio_right_desc) ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($view_all_samples_url)): ?>
        <?php
            $viewAllHref = preg_match('#^(https?:)?//#i', $view_all_samples_url)
                ? $view_all_samples_url
                : base_url(ltrim($view_all_samples_url, '/'));
        ?>
        <div class="load-more text-center mt-4">
            <a href="<?= esc($viewAllHref) ?>" class="theme-btn p4-bg">
                <span><?= esc($view_all_samples) ?></span>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     影片展示（✅「更多影片」連結可改）
============================================================ -->
<section class="program-sectionv2 overflow-hidden space-bottom position-relative">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-60">
                    <span class="sub-title wow fadeInUp p4-clr"><?= esc($video_subtitle) ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= esc($video_title) ?></h3>
                </div>
            </div>
        </div>
        
        <?php if (!empty($videos)): ?>
        <div class="row">
            <?php foreach ($videos as $video): ?>
            <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="program-item gra-border" style="flex-direction:column; text-align:center;">
                    <div style="width:100%; border-radius:10px; overflow:hidden; margin-bottom:15px;">
                        <iframe src="https://www.youtube.com/embed/<?= esc($video['id']) ?>?rel=0&showinfo=0&modestbranding=1" 
                                allowfullscreen loading="lazy"
                                style="width:100%; height:200px; border:none;"></iframe>
                    </div>
                    <div class="content">
                        <h4><?= esc($video['title']) ?></h4>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($more_videos_url)): ?>
        <div class="load-more text-center mt-4">
            <a href="<?= base_url($more_videos_url) ?>" class="theme-btn p5-bg">
                <span><?= esc($more_videos) ?></span>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// ============================================================
// Hero Slideshow
// ============================================================
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slider-wrapper .slide');
const dots = document.querySelectorAll('.slider-dots .dot');
const autoplayDelay = <?= (int)($slideshow_autoplay ?? 5000) ?>;

function showSlide(index) {
    if (slides.length === 0) return;
    
    slides.forEach(s => {
        s.classList.remove('active');
        const v = s.querySelector('video');
        if (v) {
            try { v.pause(); v.currentTime = 0; } catch (e) {}
        }
    });
    dots.forEach(d => d.classList.remove('active'));
    
    if (index < 0) index = slides.length - 1;
    if (index >= slides.length) index = 0;
    
    slides[index].classList.add('active');
    if (dots[index]) dots[index].classList.add('active');
    currentSlide = index;

    const activeVideo = slides[index].querySelector('video');
    if (activeVideo) {
        activeVideo.muted = true;
        const playPromise = activeVideo.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(() => {});
        }
    }
}

function changeSlide(direction) {
    showSlide(currentSlide + direction);
    resetAutoplay();
}

function goToSlide(index) {
    showSlide(index);
    resetAutoplay();
}

let autoplay = null;

function startAutoplay() {
    if (slides.length <= 1) return;
    if (autoplay) clearInterval(autoplay);
    autoplay = setInterval(() => showSlide(currentSlide + 1), autoplayDelay);
}

function resetAutoplay() {
    if (autoplay) clearInterval(autoplay);
    startAutoplay();
}

if (slides.length > 0) {
    // 確保第一張影片會播放
    showSlide(0);
    startAutoplay();
    
    const slider = document.querySelector('.hero-slider-wrapper');
    if (slider) {
        slider.addEventListener('mouseenter', () => {
            if (autoplay) clearInterval(autoplay);
        });
        slider.addEventListener('mouseleave', startAutoplay);
    }
    
    let touchStartX = 0;
    let touchEndX = 0;
    
    if (slider) {
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        slider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) changeSlide(1);
                else changeSlide(-1);
            }
        }, { passive: true });
    }
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') changeSlide(-1);
        if (e.key === 'ArrowRight') changeSlide(1);
    });
}

// WOW 初始化
if (typeof WOW !== 'undefined') new WOW().init();
</script>
<?= $this->endSection() ?>