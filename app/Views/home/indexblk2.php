<?= $this->extend('layout/header') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "<?= setting('site_name', 'Studio One 一號工作室') ?>",
    "description": "<?= setting('site_description', '專業學校攝影服務') ?>",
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
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ===== Banner Section ===== -->
<section class="banner-section banner-1 overflow-hidden">
    <div class="container">
        <div class="banner-wrapperv1 position-relative">
            <div class="row justify-content-lg-between justify-content-center">
                
                <div class="col-lg-3 col-md-4 col-sm-5 order-lg-0 order-1">
                    <div class="banner-shape-thumb1">
                        <img src="<?= base_url('assets/images/banner/' . setting('hero_banner1_image', 'banner1.png')) ?>" 
                             alt="<?= setting('hero_banner1_title', '') ?>">
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="banner-v1-content text-center">
                        <h1 class="wow fadeInDown" data-wow-delay=".6s"> 
                            <span class="title-explore position-relative wow fadeInRight d-inline-block" data-wow-delay=".4s">
                                <img src="<?= base_url('assets/images/text-layer.png') ?>" alt="layer" class="text-layer">
                                <?= setting('hero_banner2_title', '') ?>
                            </span><br>
                            <?= setting('hero_banner1_title', '') ?><br>
                            <span class="text-sount"><?= setting('hero_banner3_title', '') ?></span>
                        </h1>
                        <p class="wow fadeInUp" data-wow-delay=".5s">
                            <?= setting('banner_sub_text', '專為社團學校提供拍攝服務 · 用心捕捉每個珍貴時刻') ?>
                        </p>
                        <a href="<?= base_url('contact') ?>" class="theme-btn p4-bg"><span><?= setting('banner_btn_text', '了解服務') ?></span></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4 col-sm-5">
                    <div class="banner-shape-thumb2">
                        <img src="<?= base_url('assets/images/banner/' . setting('hero_banner2_image', 'banner2.png')) ?>" 
                             alt="<?= setting('hero_banner2_title', '') ?>">
                    </div>
                </div>
                
            </div>
        </div>
        <div class="banner-3">
            <img src="<?= base_url('assets/images/banner/' . setting('hero_banner3_image', 'banner3.png')) ?>" alt="banner-3">
        </div>
    </div>
    <img src="<?= base_url('assets/images/left-ring.png') ?>" alt="" class="left-ring">
    <img src="<?= base_url('assets/images/right-ring.png') ?>" alt="" class="right-ring">
    <img src="<?= base_url('assets/images/upen-element.png') ?>" alt="" class="global-upen">
</section>

<!-- ========== 數字統計 ========== -->
<section class="talk-counter space-top overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-8">
                <div class="talk-content">
                    <div class="section-title mb-60">
                        <span class="sub-title wow fadeInUp p2-clr"><?= setting('counter_subtitle', '我們的承諾') ?></span>
                        <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= setting('counter_title', '用心拍攝 · 留住感動') ?></h3>
                        <p class="wow fadeInUp" data-wow-delay=".4s">
                            <?= setting('counter_desc', '一號工作室擁有超過二十年專業攝影經驗，從團體照、畢業照到證件相、典禮錄影，我們以細緻的服務和頂尖器材，為您呈現最完美的影像。') ?>
                        </p>
                        <a href="<?= base_url('about') ?>" class="theme-btn gra-border2 wow fadeInUp" data-wow-delay=".5s">
                            <span class="black fw-medium"><?= setting('counter_btn', '更多關於我們') ?></span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="counter-inner">
                    <div class="counter-talk-items gra-border round10 mb-30">
                        <div class="icon iconbg-v2"><i class="fas fa-calendar-check webfont-icon-sm"></i></div>
                        <div class="content"><h3><span class="count" data-target="<?= setting('counter1_number', '20') ?>"><?= setting('counter1_number', '20') ?></span>+</h3><p><?= setting('counter1_label', '年經驗') ?></p></div>
                    </div>
                    <div class="counter-talk-items gra-border round10">
                        <div class="icon iconbg-v4"><i class="fas fa-school webfont-icon-sm"></i></div>
                        <div class="content"><h3><span class="count" data-target="<?= setting('counter2_number', '100') ?>"><?= setting('counter2_number', '100') ?></span>+</h3><p><?= setting('counter2_label', '學校合作') ?></p></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="counter-inner">
                    <div class="counter-talk-items gra-border round10 mb-30">
                        <div class="icon iconbg-v3"><i class="fas fa-image webfont-icon-sm"></i></div>
                        <div class="content"><h3><span class="count" data-target="<?= setting('counter3_number', '100') ?>"><?= setting('counter3_number', '100') ?></span>K+</h3><p><?= setting('counter3_label', '拍攝作品') ?></p></div>
                    </div>
                    <div class="counter-talk-items gra-border round10">
                        <div class="icon iconbg-v5"><i class="fas fa-smile webfont-icon-sm"></i></div>
                        <div class="content"><h3><span class="count" data-target="<?= setting('counter4_number', '98') ?>"><?= setting('counter4_number', '98') ?></span>%</h3><p><?= setting('counter4_label', '客戶滿意度') ?></p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== About Section ========== -->
<section class="about-sectionv1 space-top overflow-hidden">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="about-one-thumbs">
                    <div class="thumbs position-relative wow fadeInUp" data-wow-delay="1200">
                        <img src="<?= base_url('assets/images/' . setting('about_image', 'about-2.png')) ?>?v=1.6" alt="攝影團隊" class="round10 main-img">
                    </div>
                    <div class="about-one-grow">
                        <div class="academy-box text-center mb-30 wow fadeInUp" data-wow-delay="1400">
                            <i class="fas fa-camera-retro webfont-icon-md"></i>
                            <h4 class="black"><?= setting('about_box1_title', 'Studio One') ?></h4>
                            <p class="pra"><?= setting('about_box1_desc', '專業攝影團隊') ?></p>
                        </div>
                        <div class="academy-box2 gra-border round10 wow fadeInUp" data-wow-delay="1600">
                            <div class="content"><h3><span class="count"><?= setting('about_box2_number', '20') ?></span>+</h3><p><?= setting('about_box2_desc', '年經驗 · 信心保證') ?></p></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-6">
                <div class="about-contentv1 ps-xxl-5">
                    <div class="section-title mb-60">
                        <span class="sub-title wow fadeInUp p3-clr"><?= setting('about_subtitle', '關於我們') ?></span>
                        <h3 class="m-title wow fadeInUp black mb-sm-3 mb-2" data-wow-delay=".3s"><?= setting('about_title', '用心・專業・貼心') ?></h3>
                        <p class="mb-24 wow fadeInUp" data-wow-delay=".4s">
                            <?= setting('about_desc', '創辦人 Ken Lui 擁有二十多年團體照及學士照拍攝經驗，曾於多間知名攝影室任職主攝影師。我們的團隊經驗豐富、禮貌親切，致力為學校及社團提供高質素拍攝服務。') ?>
                        </p>
                        <a href="<?= base_url('about') ?>" class="theme-btn gra-border2 wow fadeInUp" data-wow-delay=".5s">
                            <span class="black fw-medium"><?= setting('about_btn', '了解更多') ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== 服務項目（✅ PDF 要求：連結改為 sample） ========== -->
<section class="program-sectionv1 overflow-hidden space-bottom position-relative">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-60">
                    <span class="sub-title wow fadeInUp p4-clr"><?= setting('service_subtitle', '服務範圍') ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= setting('service_title', '專業攝影 · 一站式方案') ?></h3>
                </div>
            </div>
        </div>
        <div class="row align-items-center g-4">
            <?php 
            // ✅ PDF 要求：連結改為 sample（產品展示）
            $services = [
                [
                    'icon' => 'fa-users',
                    'title' => setting('service1_title', '團體及畢業照'),
                    'desc' => setting('service1_desc', '專業拍攝畢業班、社團大合照，提供多種背景及學士袍設計，捕捉珍貴回憶。'),
                    'link' => 'sample'
                ],
                [
                    'icon' => 'fa-id-card',
                    'title' => setting('service2_title', '個人及證件相'),
                    'desc' => setting('service2_desc', '學生證、護照、求職證件相，即影即印，符合各大機構規格。'),
                    'link' => 'sample'
                ],
                [
                    'icon' => 'fa-video',
                    'title' => setting('service3_title', '典禮拍攝及錄影'),
                    'desc' => setting('service3_desc', '畢業典禮、校慶活動，提供藍光碟、高清MP4等格式，留住感動時刻。'),
                    'link' => 'sample'
                ],
                [
                    'icon' => 'fa-credit-card',
                    'title' => setting('service4_title', '智能拍卡學生證'),
                    'desc' => setting('service4_desc', '自家生產PVC拍卡、ID卡，一站式設計製作，安全可靠。'),
                    'link' => 'sample'
                ]
            ];
            ?>
            <?php foreach ($services as $service): ?>
            <div class="col-lg-6 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="program-item gra-border">
                    <div class="icons gra-border round10 d-center"><i class="fas <?= $service['icon'] ?> webfont-icon"></i></div>
                    <div class="content">
                        <h4><a href="<?= base_url($service['link']) ?>"><?= $service['title'] ?></a></h4>
                        <p><?= $service['desc'] ?></p>
                        <a href="<?= base_url($service['link']) ?>" class="readmore d-flex align-items-center gap-2">了解詳情 <span class="arrows mt-1"><i class="fa-solid fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== 產品展示（✅ PDF 要求：字眼統一） ========== -->
<section class="protfolio-sectionv1 overflow-hidden space-bottom position-relative" style="background: rgb(255, 248, 235);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-40 pt-60">
                    <span class="sub-title wow fadeInUp p2-clr"><?= setting('portfolio_subtitle', '產品展示') ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= setting('portfolio_title', '專業拍攝 · 真實呈現') ?></h3>
                </div>
            </div>
        </div>
        
        <?php if (!empty($sample_photos)): ?>
        <div class="row g-4">
            <?php 
            $displayPhotos = array_slice($sample_photos, 0, 6);
            foreach ($displayPhotos as $index => $photo):
            ?>
            <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay="<?= 0.1 + ($index * 0.05) ?>s">
                <div class="program-item gra-border" style="flex-direction:column; text-align:center; padding:0; overflow:hidden; background:#fff;padding: 20px;">
                    <div style="width:100%; overflow:hidden; position:relative;">
                        <img src="<?= sample_photo_url($photo['filename'], 'small') ?>" 
                             alt="<?= $photo['title'] ?>"
                             loading="lazy"
                             style="width:100%; height:200px; object-fit:cover; transition: transform 0.5s ease;">
                        <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(242,101,34,0.8); opacity:0; transition: opacity 0.4s ease; display:flex; align-items:center; justify-content:center;">
                            <a href="<?= base_url('sample') ?>" class="theme-btn p4-bg" style="padding:10px 25px; font-size:13px;">
                                <span>查看詳情 <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                    <div class="content" style="padding:0px 20px;">
                        <h4 style="font-size:16px; margin-bottom:5px;">
                            <a href="<?= base_url('sample') ?>" style="color:#0e2c53;"><?= $photo['title'] ?></a>
                        </h4>
                        <p style="font-size:13px; color:#707070; margin:0;"><?= setting('portfolio_right_desc', '專業拍攝') ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php 
            $remainingCount = count($displayPhotos);
            if ($remainingCount < 6):
                for ($i = $remainingCount; $i < 6; $i++):
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="<?= 0.1 + ($i * 0.05) ?>s">
                <div class="protfolio-itemv1 position-relative overflow-hidden round10" style="height: 250px;">
                    <img src="<?= base_url('assets/images/placeholder.jpg') ?>" alt="產品展示" style="width:100%; height:100%; object-fit:cover;">
                    <div class="protfolio-content-box p-lg-2 p-1">
                        <div class="box">
                            <h4><a href="<?= base_url('sample') ?>" class="white">更多作品</a></h4>
                            <p class="white">專業拍攝</p>
                        </div>
                        <a href="<?= base_url('sample') ?>" class="prot-arrow"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php 
                endfor;
            endif; 
            ?>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php 
            $defaultImages = [
                ['title' => '專業畢業班合照', 'desc' => '超過20年經驗'],
                ['title' => '大型團體照', 'desc' => '專業燈光及構圖'],
                ['title' => '學士照', 'desc' => '多款背景選擇'],
                ['title' => '證件相', 'desc' => '專業證件拍攝'],
                ['title' => '活動花絮', 'desc' => '捕捉精彩瞬間'],
                ['title' => '校園寫真', 'desc' => '自然光影'],
                ['title' => '幼稚園學士相', 'desc' => '可愛風格'],
                ['title' => '畢業典禮', 'desc' => '珍貴回憶']
            ];
            foreach ($defaultImages as $index => $item):
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="<?= 0.1 + ($index * 0.05) ?>s">
                <div class="protfolio-itemv1 position-relative overflow-hidden round10" style="height: 250px;">
                    <img src="<?= base_url('assets/images/service' . (($index % 4) + 1) . '.jpg') ?>" 
                         alt="<?= $item['title'] ?>"
                         style="width:100%; height:100%; object-fit:cover;">
                    <div class="protfolio-content-box p-lg-2 p-1">
                        <div class="box">
                            <h4><a href="<?= base_url('sample') ?>" class="white"><?= $item['title'] ?></a></h4>
                            <p class="white"><?= $item['desc'] ?></p>
                        </div>
                        <a href="<?= base_url('sample') ?>" class="prot-arrow"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="load-more text-center mt-4">
            <a href="<?= base_url('sample') ?>" class="theme-btn p4-bg">
                <span><?= setting('view_all_samples', '查看全部產品') ?></span>
            </a>
        </div>
    </div>
</section>

<!-- ========== 影片展示 ========== -->
<section class="program-sectionv2 overflow-hidden space-bottom position-relative">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-60">
                    <span class="sub-title wow fadeInUp p4-clr"><?= setting('video_subtitle', '影片展示') ?></span>
                    <h3 class="m-title wow fadeInUp black" data-wow-delay=".3s"><?= setting('video_title', '透過影片了解我們的服務') ?></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            $videos = [
                ['id' => setting('video1_id', '6kJm5J2fVLY'), 'title' => setting('video1_title', '畢業典禮拍攝視頻')],
                ['id' => setting('video2_id', 'Z2mPGRshT1M'), 'title' => setting('video2_title', '幼稚園產品宣傳片')],
                ['id' => setting('video3_id', 'mfK284bzMd0'), 'title' => setting('video3_title', '中學及小學宣傳片')]
            ];
            ?>
            <?php foreach ($videos as $video): ?>
            <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="program-item gra-border" style="flex-direction:column; text-align:center;">
                    <div style="width:100%; border-radius:10px; overflow:hidden; margin-bottom:15px;">
                        <iframe src="https://www.youtube.com/embed/<?= $video['id'] ?>?rel=0&showinfo=0&modestbranding=1" 
                                allowfullscreen loading="lazy"
                                style="width:100%; height:200px; border:none;"></iframe>
                    </div>
                    <div class="content">
                        <h4><?= $video['title'] ?></h4>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="load-more text-center mt-4">
            <a href="#" class="theme-btn p5-bg">
                <span><?= setting('more_videos', '更多影片') ?></span>
            </a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
if (typeof WOW !== 'undefined') new WOW().init();
</script>
<?= $this->endSection() ?>