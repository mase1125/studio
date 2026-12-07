<!DOCTYPE html>
<html lang="<?= site_locale() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title><?= $page_title ?? t('nav.home') ?> - <?= setting_lang('site_name', 'Studio One 一號工作室', 'Studio One') ?></title>
    <meta name="description" content="<?= $meta_description ?? setting_lang('site_description', '專業學校攝影服務') ?>">
    <meta name="keywords" content="<?= setting_lang('site_keywords', '學校攝影,畢業照,團體照,證件相') ?>">
    
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico?v=1.2') ?>">
    <link rel="icon" href="<?= base_url('assets/images/favicon.ico?v=1.2') ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= $page_title ?? t('nav.home') ?>">
    <meta property="og:description" content="<?= $meta_description ?? setting_lang('site_description', '專業學校攝影服務') ?>">
    <meta property="og:locale" content="<?= is_en() ? 'en_US' : 'zh_HK' ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= base_url('assets/images/og-image.jpg') ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $page_title ?? setting_lang('site_name', 'Studio One 一號工作室') ?>">
    <meta name="twitter:description" content="<?= $meta_description ?? setting_lang('site_description', '專業學校攝影服務') ?>">
    <meta name="twitter:image" content="<?= base_url('assets/images/og-image.jpg') ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= current_url() ?>">

    <!-- Robots -->
    <meta name="robots" content="index, follow">
    
    <!-- ============================================================
    ============================================================ -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@400;500;600;700;900&family=Playfair+Display:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    
    <?php
	$cssFiles = [
		'assets/css/bootstrap.min.css',
		'assets/css/all.min.css',
		'assets/css/animate.css',
		'assets/css/icomoon.css',
		'assets/css/magnific-popup.css',
		'assets/css/meanmenu.css',
		'assets/css/swiper-bundle.min.css',
		'assets/css/nice-select.css',
		'assets/css/main.css',
	];

	foreach ($cssFiles as $css):
		$fullPath = FCPATH . $css;
		$version = file_exists($fullPath) ? filemtime($fullPath) : '1.0';
	?>
	<link rel="stylesheet" href="<?= base_url($css) ?>?v=<?= $version ?>">
	<?php endforeach; ?>

    <?= $this->renderSection('styles') ?>
    
    <!-- ============================================================
        自訂樣式
    ============================================================ -->
    <style>
        .header-logo img,
        .offcanvas__logo img,
        .footer-logo img {
            height: 64px;
            width: auto;
            max-width: 220px;
        }
        .banner-v1-content h1,
        .banner-v1-content h1 span,
        .banner-v1-content h1 .text-sount,
        .banner-v1-content h1 .title-explore {
            color: #341a00 !important;
            font-family: 'Noto Serif TC', 'Playfair Display', serif;
        }
        .banner-v1-content h1 {
            font-weight: 700;
            letter-spacing: 1px;
        }
        .banner-v1-content p {
            color: #5a3d2b;
            font-family: 'Noto Serif TC', serif;
        }
        .webfont-icon {
            font-size: 40px;
            color: #ff6b6b;
            line-height: 1;
        }
        .webfont-icon-sm { font-size: 36px; color: #fff; }
        .webfont-icon-md { font-size: 48px; color: #ff6b6b; }
        .webfont-icon-white { color: #fff; }
        .iconbg-v2 .webfont-icon-sm,
        .iconbg-v3 .webfont-icon-sm,
        .iconbg-v4 .webfont-icon-sm,
        .iconbg-v5 .webfont-icon-sm { color: #fff; }
        .program-item .icons {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .academy-box i {
            display: block;
            margin: 0 auto 10px;
        }
        @media (max-width: 768px) {
            .package-reminder {
                font-size: 11px !important;
                padding: 4px 10px !important;
            }
            .package-reminder a {
                display: inline-block;
                margin: 2px 5px !important;
            }
            .banner-shape-thumb1,
            .banner-shape-thumb2 {
                display: flex;
                justify-content: center;
                margin: 20px 0;
            }
            .banner-shape-thumb1 img,
            .banner-shape-thumb2 img {
                max-width: 85%;
                height: auto;
            }
            .banner-v1-content {
                padding: 20px 15px;
            }
            .banner-v1-content h1 {
                font-size: 24px;
                line-height: 1.5;
            }
        }
        .nav-cart-link {
            position: relative;
            color: var(--p3-clr, #1a1a2e) !important;
            font-size: 18px;
            padding: 0 10px !important;
            display: inline-flex !important;
            align-items: center;
            text-decoration: none;
        }
        .nav-cart-link:hover { color: #f26522 !important; }
        .nav-cart-link .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #f26522;
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            padding: 0 5px;
        }
        .navbar.light .nav-cart-link { color: #3b3b3b !important; }
        .navbar.light .nav-cart-link .cart-badge { background: #f26522; color: #fff; }
        .nav-link-orders {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .nav-link-orders .order-badge {
            background: #ffc107;
            color: #000;
            border-radius: 50%;
            font-size: 10px;
            min-width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            padding: 0 5px;
            margin-left: 4px;
        }
        .main-menu ul li a i {
            margin-right: 6px;
            font-size: 14px;
        }
        .search-trigger {
            color: #fff !important;
            font-size: 18px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            text-decoration: none;
        }
        .navbar.light .search-trigger { color: #3b3b3b !important; }
        .search-trigger:hover { color: #f26522 !important; }
        .navbar.light .search-trigger:hover { color: #f26522 !important; }
        .program-item-v2 img,
        .detail-image img,
        .photo-card img,
        .sample-item img,
        .image-wrap img,
        .cart-item img,          
        .cart-product-img img,   
        .cart-table img,       
        .checkout-item img,   
        .order-item-img img,    
        .mini-cart img {      
            -webkit-user-drag: none !important;
            user-drag: none !important;
            -webkit-touch-callout: none !important;
            -webkit-user-select: none !important;
            user-select: none !important;
            pointer-events: auto !important;
        }
        
        img {
            -webkit-user-drag: none !important;
            user-drag: none !important;
            -webkit-touch-callout: none !important;
            -webkit-user-select: none !important;
            user-select: none !important;
            pointer-events: auto !important;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateX(-50%) translateY(30px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideOutRight {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(40px); }
        }
        .offcanvas-user-menu .user-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .offcanvas-user-menu .user-info .user-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .offcanvas-user-menu .user-info .btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .offcanvas-user-menu .user-info .btn-group .btn {
            font-size: 13px;
            padding: 5px 12px;
        }
        .lang-switch {
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 30px;
            overflow: hidden;
            margin-left: 12px;
            font-size: 13px;
            line-height: 1;
        }
        .lang-switch a {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 2px;
            color: #3b3b3b !important;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .lang-switch a.active {
            background: #f26522;
            color: #fff !important;
        }
        .lang-switch a:hover:not(.active) {
            background: rgba(242, 101, 34, 0.12);
        }
        .offcanvas__lang-switch {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
        .offcanvas__lang-switch .label {
            font-size: 14px;
            color: #666;
        }
        @media (max-width: 991px) {
            .header-right .lang-switch { display: none; }
        }
    </style>
    <script>
    window.SITE_LANG = <?= json_encode(current_lang()) ?>;
    <?php if (is_en()): ?>
    window.UI_DICT = <?= json_encode(ui_dictionary('en'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.UI_KEYS = Object.keys(window.UI_DICT).sort(function (a, b) { return b.length - a.length; });
    window.translateUI = function (text) {
        if (text === null || text === undefined || !window.UI_DICT) {
            return text;
        }

        var value = String(text);
        var keys = window.UI_KEYS;
        var output = '';

        for (var i = 0; i < value.length;) {
            var hit = null;

            for (var k = 0; k < keys.length; k++) {
                if (value.substr(i, keys[k].length) === keys[k]) {
                    hit = keys[k];
                    break;
                }
            }

            if (hit !== null) {
                output += window.UI_DICT[hit];
                i += hit.length;
            } else {
                output += value.charAt(i);
                i++;
            }
        }

        return output;
    };
    (function () {
        var nativeAlert = window.alert;
        var nativeConfirm = window.confirm;

        window.alert = function (message) {
            return nativeAlert.call(window, window.translateUI(message));
        };

        window.confirm = function (message) {
            return nativeConfirm.call(window, window.translateUI(message));
        };
    })();
    <?php else: ?>
    window.translateUI = function (text) { return text; };
    <?php endif; ?>
    </script>
</head>

<body>

    <!-- ============================================================
        Offcanvas Area Start
    ============================================================ -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-4 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="<?= base_url() ?>">
                                <img src="<?= site_logo_url() ?>" alt="Studio One Logo">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    
                    <?php if (setting('lang_switch_enabled', '1') == 1): ?>
                    <div class="offcanvas__lang-switch">
                        <span class="label"><i class="fas fa-globe"></i> <?= t('lang.menu', '語言') ?></span>
                        <div class="lang-switch" style="margin-left:0;">
                            <a href="<?= lang_switch_url('zh') ?>" class="<?= is_zh() ? 'active' : '' ?>"><?= t('lang.option_zh', '中') ?></a>
                            <a href="<?= lang_switch_url('en') ?>" class="<?= is_en() ? 'active' : '' ?>"><?= t('lang.option_en', 'EN') ?></a>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (session()->get('is_logged_in')): ?>
                    <div class="offcanvas-user-menu">
                        <div class="user-info">
                            <div class="user-name">
                                <i class="fas fa-user-circle" style="font-size:20px; color:#f26522;"></i>
                                <?= session()->get('student_name') ?? t('common.member') ?>
                            </div>
                            <div class="btn-group">
                                <a href="<?= base_url('product/orders') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-receipt"></i> <?= t('nav.my_orders') ?>
                                    
                                </a>
                                <a href="<?= base_url('product/cart') ?>" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-shopping-cart"></i> <?= t('nav.cart') ?>
                                    <?php if (!empty($cart_count) && $cart_count > 0): ?>
                                        <span class="badge bg-danger"><?= $cart_count ?></span>
                                    <?php endif; ?>
                                </a>
                                <a href="<?= base_url('auth/logout') ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-sign-out-alt"></i> <?= t('nav.logout') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="offcanvas-user-menu">
                        <div class="user-info">
                            <div class="btn-group">
                                <a href="<?= base_url('auth/login') ?>" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-sign-in-alt"></i> <?= t('nav.login_register') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mobile-menu fix mb-3"></div>
                    
                    <div class="offcanvas__contact">
                        <h4><?= t('footer.contact_info') ?></h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon"><i class="fas fa-location-dot"></i></div>
                                <div class="offcanvas__contact-text"><a target="_blank" href="#"><?= setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?></a></div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15"><i class="fas fa-envelope"></i></div>
                                <div class="offcanvas__contact-text"><a href="mailto:<?= setting('contact_email', 'cs@studioone.hk') ?>"><?= setting('contact_email', 'cs@studioone.hk') ?></a></div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15"><i class="fas fa-phone"></i></div>
                                <div class="offcanvas__contact-text"><a href="tel:<?= preg_replace('/[^0-9]/', '', setting('contact_phone', '23850522')) ?>"><?= setting('contact_phone', '2385 0522 / 2385 0533') ?></a></div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">
                            <a href="<?= base_url('product') ?>" class="theme-btn p2-bg text-center">
                                <span><?= t('nav.order_photos') ?> <span class="ani-arrow"><i class="fa-solid fa-arrow-right-long"></i></span></span>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <?php if (setting('facebook_url')): ?>
                            <a href="<?= setting('facebook_url') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <?php endif; ?>
                            <?php if (setting('instagram_url')): ?>
                            <a href="<?= setting('instagram_url') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                            <?php endif; ?>
                            <?php if (setting('youtube_url')): ?>
                            <a href="<?= setting('youtube_url') ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                            <?php endif; ?>
                            <?php if (setting('whatsapp_enabled', 1) && setting('whatsapp_phone')): ?>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', setting('whatsapp_phone')) ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- ============================================================
        Header Top Section
    ============================================================ -->
    <div class="header-top-section d-lg-block d-none">
        <div class="container">
            <div class="header-top-wrapper">
                <ul class="contact-list">
                    <li><i class="fas fa-phone-alt"></i> <?= setting('contact_phone', '2385 0522 / 2385 0533') ?></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:<?= setting('contact_email', 'cs@studioone.hk') ?>" class="link"><?= setting('contact_email', 'cs@studioone.hk') ?></a></li>
                    <li><i class="fas fa-location-dot"></i> <a href="#" class="link"><?= setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?></a></li>
                </ul>
                <div class="social-wrapper d-flex align-items-center">
                    <?php if (setting('facebook_url')): ?>
                    <a href="<?= setting('facebook_url') ?>" target="_blank" class="white"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if (setting('instagram_url')): ?>
                    <a href="<?= setting('instagram_url') ?>" target="_blank" class="white"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (setting('youtube_url')): ?>
                    <a href="<?= setting('youtube_url') ?>" target="_blank" class="white"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                    <?php if (setting('lang_switch_enabled', '1') == 1): ?>
                    <div class="lang-switch" style="margin-left:15px; border-color:rgba(255,255,255,0.35);">
                        <a href="<?= lang_switch_url('zh') ?>" class="<?= is_zh() ? 'active' : '' ?>" style="<?= is_zh() ? '' : 'color:#fff !important;' ?>"><?= t('lang.option_zh', '中') ?></a>
                        <a href="<?= lang_switch_url('en') ?>" class="<?= is_en() ? 'active' : '' ?>" style="<?= is_en() ? '' : 'color:#fff !important;' ?>"><?= t('lang.option_en', 'EN') ?></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
        Header Section
    ============================================================ -->
    <header id="header-sticky" class="header-1 white-bg">
        <div class="container">
            <div class="mega-menu-wrapper">
                <div class="header-main style-2">
                    <div class="header-left">
                        <div class="logo">
                            <a href="<?= base_url() ?>" class="header-logo">
                                <img src="<?= site_logo_url() ?>" alt="Studio One">
                            </a>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <div class="mean__menu-wrapper">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul>
                                        <li class="<?= current_url() == base_url() ? 'active' : '' ?>">
                                            <a href="<?= base_url() ?>"><?= t('nav.home') ?></a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('about') ?>" class="<?= strpos(current_url(), 'about') !== false ? 'active' : '' ?>"><?= t('nav.about') ?></a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('product') ?>" class="<?= strpos(current_url(), 'product') !== false ? 'active' : '' ?>"><?= t('nav.products') ?></a>
                                        </li>
                                        
                                        <!-- ✅ PDF 要求：統一字眼為「產品展示」 -->
                                        <li>
                                            <a href="<?= base_url('sample') ?>" class="<?= strpos(current_url(), 'sample') !== false ? 'active' : '' ?>"><?= t('nav.sample') ?></a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('contact') ?>" class="<?= strpos(current_url(), 'contact') !== false ? 'active' : '' ?>"><?= t('nav.contact') ?></a>
                                        </li>
                                        
                                        <?php if (session()->get('is_logged_in')): ?>
                                        <li>
                                            <a href="<?= base_url('product/orders') ?>" class="<?= strpos(current_url(), 'product/orders') !== false ? 'active' : '' ?>">
                                                <?= t('nav.my_orders') ?>
                                                
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                        
                                        <?php if (session()->get('is_logged_in')): ?>
                                        <li>
                                            <a href="<?= base_url('auth/logout') ?>">
                                                <i class="fas fa-sign-out-alt"></i> <?= t('nav.logout') ?>
                                            </a>
                                        </li>
                                        <?php else: ?>
                                        <li>
                                            <a href="<?= base_url('auth/login') ?>">
                                                <i class="fas fa-sign-in-alt"></i> <?= t('nav.login') ?>
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        
                        <a href="<?= base_url('product/cart') ?>" class="nav-cart-link">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-badge" id="cart-count-header"><?= $cart_count ?? 0 ?></span>
                        </a>
                        
                        <div class="header-button d-sm-block d-none">
                            <a href="<?= base_url('product') ?>" class="theme-btn p5-bg">
                                <span><?= t('nav.order_photos') ?> <i class="fa-solid fa-arrow-right-long"></i></span>
                            </a>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle"><i class="fas fa-bars"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- 即時動態計數器：顯示所有可用套餐已選／待選數量 -->
    <?php if (session()->get('is_logged_in')): ?>
        <?php
        $headerProgress = function_exists('package_progress_for_cart') ? package_progress_for_cart(null, null, true) : [];
        ?>
        <?php if (!empty($headerProgress)): ?>
       <!--  <div class="package-reminder" style="padding:8px 20px; border-bottom:2px solid #f26522; position:sticky; top:0; z-index:999;">
            <?= view('product/_package_progress', ['package_progress' => $headerProgress]) ?>
        </div>-->
        <?php endif; ?>
    <?php endif; ?>

    <!-- Search Area -->
    <div class="search-wrap">
        <div class="search-inner">
            <i class="fas fa-times search-close" id="search-close"></i>
            <div class="search-cell">
                <form action="<?= base_url('search') ?>" method="get">
                    <div class="search-field-holder">
                        <input type="search" class="main-search-input" placeholder="<?= t('common.search') ?>" name="q">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="toast-container" style="position:fixed; top:100px; right:25px; z-index:99999; max-width:420px; width:100%; pointer-events:none;">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="toast success" style="pointer-events:auto; padding:16px 20px; border-radius:8px; margin-bottom:12px; box-shadow:0 4px 20px rgba(0,0,0,0.15); animation:slideInRight 0.5s ease; color:#fff; display:flex; align-items:center; justify-content:space-between; gap:12px; font-size:14px; font-weight:500; background:#28a745; border-left:4px solid #1e7e34;">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button class="toast-close" onclick="this.parentElement.remove()" style="background:none; border:none; color:rgba(255,255,255,0.7); font-size:22px; cursor:pointer; padding:0 4px; transition:all 0.3s;">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="toast error" style="pointer-events:auto; padding:16px 20px; border-radius:8px; margin-bottom:12px; box-shadow:0 4px 20px rgba(0,0,0,0.15); animation:slideInRight 0.5s ease; color:#fff; display:flex; align-items:center; justify-content:space-between; gap:12px; font-size:14px; font-weight:500; background:#dc3545; border-left:4px solid #a71d2a;">
            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            <button class="toast-close" onclick="this.parentElement.remove()" style="background:none; border:none; color:rgba(255,255,255,0.7); font-size:22px; cursor:pointer; padding:0 4px; transition:all 0.3s;">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('info')): ?>
        <div class="toast info" style="pointer-events:auto; padding:16px 20px; border-radius:8px; margin-bottom:12px; box-shadow:0 4px 20px rgba(0,0,0,0.15); animation:slideInRight 0.5s ease; color:#fff; display:flex; align-items:center; justify-content:space-between; gap:12px; font-size:14px; font-weight:500; background:#17a2b8; border-left:4px solid #0f6674;">
            <i class="fas fa-info-circle"></i> <?= session()->getFlashdata('info') ?>
            <button class="toast-close" onclick="this.parentElement.remove()" style="background:none; border:none; color:rgba(255,255,255,0.7); font-size:22px; cursor:pointer; padding:0 4px; transition:all 0.3s;">&times;</button>
        </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <footer class="footer-section overflow-hidden position-relative footer-style1 cmn-bg">
        <div class="footer-widgets-wrapper">
            <div class="container">
                <div class="row g-md-4 g-4 justify-content-between">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="single-footer-widget">
                            <div class="widget-heads"><a href="<?= base_url() ?>" class="footer-logo"><img src="<?= site_logo_url() ?>" alt="Studio One"></a></div>
                            <div class="footer-content">
                                <p class="pre-pragraph"><?= setting_lang('site_name', 'Studio One 一號工作室') ?> - <?= t('footer.description') ?></p>
                                <div class="social-wrapper social-empact d-flex align-items-center">
                                    <?php if (setting('facebook_url')): ?>
                                    <a href="<?= setting('facebook_url') ?>" target="_blank" class="white"><i class="fab fa-facebook-f"></i></a>
                                    <?php endif; ?>
                                    <?php if (setting('instagram_url')): ?>
                                    <a href="<?= setting('instagram_url') ?>" target="_blank" class="white"><i class="fab fa-instagram"></i></a>
                                    <?php endif; ?>
                                    <?php if (setting('youtube_url')): ?>
                                    <a href="<?= setting('youtube_url') ?>" target="_blank" class="white"><i class="fab fa-youtube"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                        <div class="single-footer-widget">
                            <div class="widget-head"><h4 class="white"><?= t('footer.quick_links') ?></h4></div>
                            <ul class="list-area">
                                <li><a href="<?= base_url('about') ?>"><?= t('nav.about') ?></a></li>
                                <li><a href="<?= base_url('service-scope') ?>"><?= t('footer.service_scope') ?></a></li>
                                <li><a href="<?= base_url('sample') ?>"><?= t('nav.sample') ?></a></li>
                                <li><a href="<?= base_url('contact') ?>"><?= t('nav.contact') ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                        <div class="single-footer-widget">
                            <div class="widget-head"><h4 class="white"><?= t('footer.contact_info') ?></h4></div>
                            <ul class="list-area list-contact">
                                <li><i class="fa-solid fa-location-dot"></i> <span class="lited"><?= setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?></span></li>
                                <li><i class="fas fa-envelope"></i> <a href="mailto:<?= setting('contact_email', 'cs@studioone.hk') ?>"><?= setting('contact_email', 'cs@studioone.hk') ?></a></li>
                                <li><i class="fas fa-phone"></i> <a href="tel:<?= preg_replace('/[^0-9]/', '', setting('contact_phone', '23850522')) ?>" class="link"><?= setting('contact_phone', '2385 0522 / 2385 0533') ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper d-md-flex d-grid gap-md-0 gap-2 align-items-center justify-content-md-between justify-content-center text-md-start text-center">
                    <p class="wow fadeInLeft color-2" data-wow-delay=".3s">&copy; <?= date('Y') ?> <?= setting_lang('site_name', 'Studio One 一號工作室') ?>. <?= t('footer.rights') ?>. Powered By oneteam.hk.</p>
                    <ul class="footer-menu wow fadeInRight" data-wow-delay=".5s">
                        <li><a href="<?= base_url('privacy') ?>"><?= t('footer.privacy') ?></a></li>
                        <li><a href="<?= base_url('terms') ?>"><?= t('footer.terms') ?></a></li>
                        <!-- ✅ PDF 要求：新增送貨及退換貨政策連結 -->
                        <li><a href="<?= base_url('shipping') ?>"><?= t('footer.shipping') ?></a></li>
                    </ul>
                </div>
            </div>
            <a href="#" id="scrollUp" class="scroll-icon"><i class="fas fa-arrow-up"></i></a>
        </div>
        
    </footer>

    <!-- SCRIPTS -->
    <?php
	$jsFiles = [
		'assets/js/jquery-3.7.1.min.js',
		'assets/js/viewport.jquery.js',
		'assets/js/bootstrap.bundle.min.js',
		'assets/js/jquery.nice-select.min.js',
		'assets/js/jquery.waypoints.js',
		'assets/js/jquery.counterup.min.js',
		'assets/js/swiper-bundle.min.js',
		'assets/js/jquery.meanmenu.min.js',
		'assets/js/jquery.magnific-popup.min.js',
		'assets/js/wow.min.js',
		'assets/js/main.js',
	];

	foreach ($jsFiles as $js):
		$fullPath = FCPATH . $js;
		$version = file_exists($fullPath) ? filemtime($fullPath) : '1.0';
	?>
	<script src="<?= base_url($js) ?>?v=<?= $version ?>"></script>
	<?php endforeach; ?>
    
    <?= $this->renderSection('scripts') ?>

    <script>
    // WOW 初始化
    if (typeof WOW !== 'undefined') new WOW().init();

    // 自動關閉 Toast
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#toast-container .toast').forEach(function(el) {
            setTimeout(function() {
                el.style.animation = 'slideOutRight 0.5s ease forwards';
                setTimeout(function() { el.remove(); }, 600);
            }, 5000);
        });
    });
    
    // Counter Up
    $(document).ready(function() {
        $('.count').each(function() {
            var $el = $(this);
            var target = parseInt($el.data('target'));
            if (isNaN(target) || target === 0) target = parseInt($el.text()) || 0;
            if (target > 0) {
                var current = 0;
                var step = Math.ceil(target / 60);
                var interval = setInterval(function() {
                    current += step;
                    if (current >= target) { current = target; clearInterval(interval); }
                    $el.text(current);
                }, 25);
            } else {
                $el.text(target);
            }
        });
    });

    // Header Search Toggle
    document.querySelector('.search-trigger')?.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector('.search-wrap').classList.toggle('open');
    });
    document.querySelector('.search-close')?.addEventListener('click', function() {
        document.querySelector('.search-wrap').classList.remove('open');
    });

    // Offcanvas Toggle
    document.querySelector('.sidebar__toggle')?.addEventListener('click', function() {
        document.querySelector('.offcanvas__info').classList.toggle('info-open');
        document.querySelector('.offcanvas__overlay').classList.toggle('overlay-open');
    });
    document.querySelector('.offcanvas__close button')?.addEventListener('click', function() {
        document.querySelector('.offcanvas__info').classList.remove('info-open');
        document.querySelector('.offcanvas__overlay').classList.remove('overlay-open');
    });
    document.querySelector('.offcanvas__overlay')?.addEventListener('click', function() {
        document.querySelector('.offcanvas__info').classList.remove('info-open');
        this.classList.remove('overlay-open');
    });

    // 更新購物車數量
    function updateCartCount(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) badge.textContent = count || 0;
        const headerBadge = document.getElementById('cart-count-header');
        if (headerBadge) headerBadge.textContent = count || 0;
    }

    // 圖片保護
    document.addEventListener('contextmenu', function(e) {
        if (e.target.tagName === 'IMG') { e.preventDefault(); showProtectMessage(<?= json_encode('⚠️ ' . t('common.protected', '相片受版權保護'), JSON_UNESCAPED_UNICODE) ?>); return false; }
    });
    document.addEventListener('dragstart', function(e) {
        if (e.target.tagName === 'IMG') { e.preventDefault(); return false; }
    });

    let longPressTimer = null;
    document.addEventListener('touchstart', function(e) {
        const target = e.target;
        if (target.tagName === 'IMG') {
            longPressTimer = setTimeout(function() { showProtectMessage(<?= json_encode('⚠️ ' . t('common.protected', '相片受版權保護'), JSON_UNESCAPED_UNICODE) ?>); }, 500);
            target._longPressTimer = longPressTimer;
        }
    }, { passive: true });
    document.addEventListener('touchend', function(e) {
        if (e.target && e.target._longPressTimer) { clearTimeout(e.target._longPressTimer); delete e.target._longPressTimer; }
    }, { passive: true });
    document.addEventListener('touchmove', function(e) {
        if (e.target && e.target._longPressTimer) { clearTimeout(e.target._longPressTimer); delete e.target._longPressTimer; }
    }, { passive: true });

    function showProtectMessage(message) {
        const old = document.querySelector('.protect-toast');
        if (old) old.remove();
        const toast = document.createElement('div');
        toast.className = 'protect-toast';
        toast.textContent = message;
        toast.style.cssText = `position:fixed; bottom:100px; left:50%; transform:translateX(-50%); background:rgba(0,0,0,0.85); color:#fff; padding:10px 24px; border-radius:8px; font-size:14px; z-index:99999; box-shadow:0 4px 20px rgba(0,0,0,0.3); animation:slideUp 0.3s ease; pointer-events:none; border:1px solid rgba(255,255,255,0.1); text-align:center; max-width:90%;`;
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(-50%) translateY(20px)';
            toast.style.transition = 'all 0.4s ease';
            setTimeout(function() { toast.remove(); }, 500);
        }, 2500);
    }
    </script>

    <!-- WHATSAPP FLOATING BUTTON -->
    <?php if (setting('whatsapp_enabled', 1) && setting('whatsapp_phone')): ?>
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', setting('whatsapp_phone')) ?>" 
       target="_blank"
       class="whatsapp-float"
       style="position:fixed; bottom:30px; right:30px; background:#25D366; color:#fff; width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:32px; text-decoration:none; box-shadow:0 4px 20px rgba(37, 211, 102, 0.4); z-index:9999; transition:all 0.3s ease; animation:pulse-whatsapp 2s infinite;"
       title="<?= esc(t('common.whatsapp', 'WhatsApp 聯絡我們')) ?>">
        <i class="fab fa-whatsapp"></i>
    </a>
    <style>
    @keyframes pulse-whatsapp {
        0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }
    .whatsapp-float:hover { transform: scale(1.1); box-shadow: 0 6px 30px rgba(37, 211, 102, 0.5); }
    @media (max-width: 768px) {
        .whatsapp-float { width: 50px; height: 50px; font-size: 26px; bottom: 20px; right: 20px; }
    }
    </style>
    <?php endif; ?>

</body>
</html>