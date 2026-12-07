<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* Hero Slider */
    .hero-slider-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        margin-bottom: 30px;
    }
    
    .hero-slider-wrapper .slide {
        display: none;
        position: relative;
    }
    
    .hero-slider-wrapper .slide.active {
        display: block;
        animation: fadeIn 0.8s;
    }
    
    .hero-slider-wrapper .slide img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }
    
    .hero-slider-wrapper .slide .slide-content {
        position: absolute;
        bottom: 30px;
        left: 30px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        padding: 20px 30px;
        border-radius: 8px;
        max-width: 500px;
    }
    
    .hero-slider-wrapper .slide .slide-content h2 {
        color: #fff;
        margin-bottom: 5px;
    }
    
    .hero-slider-wrapper .slide .slide-content p {
        margin: 0;
        opacity: 0.9;
    }
    
    .slider-controls {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 15px;
        pointer-events: none;
    }
    
    .slider-controls button {
        pointer-events: auto;
        background: rgba(255,255,255,0.7);
        border: none;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        font-size: 20px;
        cursor: pointer;
        transition: background 0.3s;
        color: #333;
    }
    
    .slider-controls button:hover {
        background: #fff;
    }
    
    .slider-dots {
        text-align: center;
        margin-top: 15px;
    }
    
    .slider-dots .dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        background: #ddd;
        border-radius: 50%;
        margin: 0 5px;
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .slider-dots .dot.active {
        background: #E88A2A;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    /* Service Boxes */
    .service-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin: 30px 0;
    }
    
    .service-box {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .service-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 30px rgba(0,0,0,0.12);
    }
    
    .service-box img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    
    .service-box .info {
        padding: 20px;
    }
    
    .service-box .info h3 {
        font-size: 18px;
        color: #E88A2A;
        margin-bottom: 8px;
    }
    
    .service-box .info p {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 12px;
    }
    
    /* Section Title */
    .section-title {
        text-align: center;
        margin: 40px 0 20px;
    }
    
    .section-title h2 {
        color: #333;
        font-size: 28px;
        position: relative;
        display: inline-block;
    }
    
    .section-title h2:after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #E88A2A;
        margin: 8px auto 0;
    }
    
    /* Video Section */
    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }
    
    .video-item {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .video-item iframe {
        width: 100%;
        height: 200px;
        border: none;
    }
    
    .video-item .video-title {
        padding: 12px 15px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        text-align: center;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Slider -->
<div class="container">
    <div class="hero-slider-wrapper">
        <?php 
        $slides = [
            ['image' => 'slide1.jpg', 'title' => '專業學校攝影', 'desc' => '二十多年團體照及學士照拍攝經驗'],
            ['image' => 'slide2.jpg', 'title' => '畢業典禮拍攝', 'desc' => '捕捉每個重要時刻'],
            ['image' => 'slide3.jpg', 'title' => '學士相拍攝', 'desc' => '專業學士袍背景設計']
        ];
        ?>
        <?php foreach ($slides as $index => $slide): ?>
        <div class="slide <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>">
            <img src="<?= base_url('assets/images/banner/' . $slide['image']) ?>" 
                 alt="<?= $slide['title'] ?>"
                 onerror="this.src='<?= base_url('assets/images/placeholder-banner.jpg') ?>'">
            <div class="slide-content">
                <h2><?= $slide['title'] ?></h2>
                <p><?= $slide['desc'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="slider-controls">
            <button onclick="changeSlide(-1)">&#10094;</button>
            <button onclick="changeSlide(1)">&#10095;</button>
        </div>
    </div>
    <div class="slider-dots">
        <?php for ($i = 0; $i < count($slides); $i++): ?>
        <span class="dot <?= $i === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $i ?>)"></span>
        <?php endfor; ?>
    </div>
</div>

<!-- 服務介紹 -->
<div class="container">
    <div class="section-title">
        <h2>我們的服務</h2>
    </div>
    <div class="service-grid">
        <div class="service-box">
            <img src="<?= base_url('assets/images/services/service1.jpg') ?>" alt="團體及畢業照">
            <div class="info">
                <h3>專業團體及畢業照</h3>
                <p>為學校提供專業的團體照及畢業照拍攝服務，經驗豐富的攝影團隊。</p>
                <a href="<?= base_url('about') ?>" class="btn-primary" style="padding:6px 20px; font-size:13px;">了解更多</a>
            </div>
        </div>
        <div class="service-box">
            <img src="<?= base_url('assets/images/services/service2.jpg') ?>" alt="個人及證件相">
            <div class="info">
                <h3>個人及證件相</h3>
                <p>專業個人肖像及證件相拍攝，適合學生證、護照等用途。</p>
                <a href="<?= base_url('about') ?>" class="btn-primary" style="padding:6px 20px; font-size:13px;">了解更多</a>
            </div>
        </div>
        <div class="service-box">
            <img src="<?= base_url('assets/images/services/service3.jpg') ?>" alt="典禮拍攝">
            <div class="info">
                <h3>典禮拍攝及錄影</h3>
                <p>畢業典禮、學校活動全程拍攝及錄影服務，記錄珍貴時刻。</p>
                <a href="<?= base_url('about') ?>" class="btn-primary" style="padding:6px 20px; font-size:13px;">了解更多</a>
            </div>
        </div>
        <div class="service-box">
            <img src="<?= base_url('assets/images/services/service4.jpg') ?>" alt="幼稚園學士相">
            <div class="info">
                <h3>幼稚園學士相</h3>
                <p>專為幼稚園設計的學士相拍攝，多款可愛背景供選擇。</p>
                <a href="<?= base_url('about') ?>" class="btn-primary" style="padding:6px 20px; font-size:13px;">了解更多</a>
            </div>
        </div>
    </div>
</div>

<!-- 相片樣本預覽 -->
<div class="container">
    <div class="section-title">
        <h2>相片樣本</h2>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:15px; margin:20px 0;">
        <?php if (!empty($sample_photos)): ?>
            <?php foreach ($sample_photos as $photo): ?>
            <div style="border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>" 
                     alt="<?= $photo['title'] ?? $photo['photo_no'] ?>"
                     style="width:100%; height:150px; object-fit:cover;"
                     onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div style="border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1); background:#f5f5f5; height:150px; display:flex; align-items:center; justify-content:center; color:#ccc;">
                <i class="fas fa-image" style="font-size:40px;"></i>
            </div>
            <?php endfor; ?>
        <?php endif; ?>
    </div>
    <div style="text-align:center; margin:20px 0 40px;">
        <a href="<?= base_url('sample') ?>" class="btn-primary">查看全部樣本</a>
    </div>
</div>

<!-- 影片展示 -->
<div class="container">
    <div class="section-title">
        <h2>影片展示</h2>
    </div>
    <div class="video-grid">
        <div class="video-item">
            <iframe src="https://www.youtube.com/embed/6kJm5J2fVLY?rel=0&showinfo=0&modestbranding=1" allowfullscreen></iframe>
            <div class="video-title">畢業典禮拍攝視頻</div>
        </div>
        <div class="video-item">
            <iframe src="https://www.youtube.com/embed/Z2mPGRshT1M?rel=0&showinfo=0&modestbranding=1" allowfullscreen></iframe>
            <div class="video-title">幼稚園產品宣傳片</div>
        </div>
        <div class="video-item">
            <iframe src="https://www.youtube.com/embed/mfK284bzMd0?rel=0&showinfo=0&modestbranding=1" allowfullscreen></iframe>
            <div class="video-title">中學及小學宣傳片</div>
        </div>
    </div>
    <div style="text-align:center; margin:20px 0 40px;">
        <a href="#" class="btn-secondary">更多影片</a>
    </div>
</div>

<script>
// Slider 功能
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

function showSlide(index) {
    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    
    if (index < 0) index = slides.length - 1;
    if (index >= slides.length) index = 0;
    
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
}

function changeSlide(direction) {
    showSlide(currentSlide + direction);
}

function goToSlide(index) {
    showSlide(index);
}

// 自動播放
let autoplay = setInterval(() => changeSlide(1), 5000);

// 暫停自動播放
document.querySelector('.hero-slider-wrapper').addEventListener('mouseenter', () => {
    clearInterval(autoplay);
});

document.querySelector('.hero-slider-wrapper').addEventListener('mouseleave', () => {
    autoplay = setInterval(() => changeSlide(1), 5000);
});
</script>

<?= $this->endSection() ?>