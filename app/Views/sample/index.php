<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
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
    
    @media (max-width: 768px) {
        .sample-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .sample-item img {
            height: 150px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="sample-hero">
        <h1><i class="fas fa-images"></i> <?= t('sample.title', '產品展示') ?></h1>
        <p><?= t('sample.subtitle', '瀏覽我們的產品展示，了解我們的拍攝風格和品質') ?></p>
    </div>
    
    <?php if (empty($categories)): ?>
    <div class="empty-sample">
        <i class="fas fa-images"></i>
        <h3><?= t('sample.empty_title', '暫無產品展示') ?></h3>
        <p><?= t('sample.empty_text', '請稍後再來查看') ?></p>
    </div>
    <?php else: ?>
        <?php foreach ($categories as $group): ?>
        <div class="category-section">
            <h2><?= esc($group['category']['title'] ?? t('sample.title', '產品展示')) ?></h2>
            <div class="sample-grid">
                <?php foreach ($group['photos'] as $photo): ?>
                <div class="sample-item" onclick="openLightbox('<?= sample_photo_url($photo['image'], 'org') ?>')">
                    <img src="<?= sample_photo_url($photo['image'], 'small') ?>" 
     alt="<?= esc($photo['desc'] ?? t('sample.title', '產品展示')) ?>"
     loading="lazy"
     onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                    <?php if (!empty($photo['desc'])): ?>
                    <div class="overlay">
                        <div class="title"><?= $photo['desc'] ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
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