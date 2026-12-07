<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* 樣式保持不變 */
    .sample-hero {
        background: linear-gradient(135deg, #FFF8F0 0%, #F5EEE6 100%);
        padding: 40px 0;
        border-radius: 12px;
        margin-bottom: 40px;
        text-align: center;
    }
    
    .sample-hero h1 {
        font-size: 32px;
        color: #E88A2A;
    }
    
    .sample-hero p {
        color: #666;
        max-width: 600px;
        margin: 10px auto 0;
    }
    
    .category-section {
        margin-bottom: 50px;
    }
    
    .category-section h2 {
        color: #E88A2A;
        font-size: 22px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #E88A2A;
    }
    
    .sample-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .sample-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        background: #fff;
        cursor: pointer;
    }
    
    .sample-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 25px rgba(0,0,0,0.12);
    }
    
    .sample-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    
    .sample-item .overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 12px 15px;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        color: #fff;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .sample-item:hover .overlay {
        opacity: 1;
    }
    
    .sample-item .overlay .title {
        font-size: 13px;
        font-weight: 500;
    }
    
    .empty-sample {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }
    
    .empty-sample i {
        font-size: 40px;
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }
    
    /* ============================================================
       ✅ 新增：側邊欄佈局
    ============================================================ */
    .sample-layout {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 30px;
        align-items: start;
    }
    
    .sample-sidebar {
        position: sticky;
        top: 100px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        padding: 20px;
        border: 1px solid #f0f0f0;
    }
    
    .sample-sidebar h3 {
        font-size: 16px;
        color: #1a1a2e;
        margin: 0 0 15px;
        padding-bottom: 12px;
        border-bottom: 2px solid #E88A2A;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .sample-sidebar h3 i {
        color: #E88A2A;
    }
    
    .service-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .service-menu li {
        margin-bottom: 6px;
    }
    
    .service-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 8px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.25s;
        border: 1px solid transparent;
    }
    
    .service-menu a:hover {
        background: #FFF8F0;
        color: #E88A2A;
        border-color: #fde8d8;
        padding-left: 16px;
    }
    
    .service-menu a i {
        font-size: 14px;
        color: #E88A2A;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }
    
    .sample-content {
        min-width: 0;  /* ✅ 防止 grid 溢出 */
    }
    
    /* ============================================================
       ✅ 響應式
    ============================================================ */
    @media (max-width: 992px) {
        .sample-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .sample-sidebar {
            position: static;
        }
        
        .service-menu {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 6px;
        }
    }
    
    @media (max-width: 768px) {
        .sample-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .sample-item img {
            height: 150px;
        }
        
        .sample-hero h1 {
            font-size: 24px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="sample-hero">
        <h1><i class="fas fa-images"></i> <?= esc($page_title ?? t('sample.title', '產品展示')) ?></h1>
        <p><?= esc($page_subtitle ?? t('sample.short', '瀏覽我們的產品展示')) ?></p>
    </div>
    
    <!-- ============================================================
         ✅ 兩欄佈局：側邊欄 + 內容
    ============================================================ -->
    <div class="sample-layout">
        
        <!-- ============================================================
             側邊欄：服務範疇
        ============================================================ -->
        <?php if (!empty($services)): ?>
        <aside class="sample-sidebar">
            <h3>
                <i class="fas fa-th-large"></i> <?= t('sample.scope', '服務範疇') ?>
            </h3>
            
            <ul class="service-menu">
                <?php foreach ($services as $service): ?>
                <li>
                    <a href="<?= esc($service['url']) ?>">
                        <i class="fas <?= esc($service['icon']) ?>"></i>
                        <?= esc($service['title']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <?php endif; ?>
        
        <!-- ============================================================
             主內容：產品展示
        ============================================================ -->
        <main class="sample-content">
            <?php if (empty($categories)): ?>
            <div class="empty-sample">
                <i class="fas fa-images"></i>
                <h3><?= t('sample.empty_title', '暫無產品展示') ?></h3>
                <p><?= t('sample.empty_text', '請稍後再來查看') ?></p>
            </div>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                <div class="category-section">
                    <h2><?= esc($category['title'] ?? t('sample.unnamed', '未命名分類')) ?></h2>
                    
                    <?php if (!empty($category['photos'])): ?>
                    <div class="sample-grid">
                        <?php foreach ($category['photos'] as $photo): ?>
                        <div class="sample-item" onclick="openLightbox('<?= sample_photo_url($photo['image'], 'org') ?>')">
                            <img src="<?= sample_photo_url($photo['image'], 'small') ?>" 
                                 alt="<?= esc($photo['desc'] ?? t('sample.title', '產品展示')) ?>"
                                 loading="lazy"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                            <?php if (!empty($photo['desc'])): ?>
                            <div class="overlay">
                                <div class="title"><?= esc($photo['desc']) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p style="color: #999; padding: 20px 0;"><?= t('sample.empty_cat', '此分類尚無相片') ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
        
    </div>
</div>

<!-- 燈箱 -->
<div id="lightbox" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.9); z-index:9999; cursor:pointer; justify-content:center; align-items:center;" onclick="this.style.display='none'">
    <img id="lightbox-img" src="" style="max-width:90%; max-height:90%; object-fit:contain;">
</div>

<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').style.display = 'flex';
}
</script>

<?= $this->endSection() ?>