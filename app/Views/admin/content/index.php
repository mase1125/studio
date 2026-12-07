<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .content-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 25px;
        border-bottom: 2px solid var(--admin-border);
        flex-wrap: wrap;
    }
    
    .content-tabs .tab {
        padding: 10px 22px;
        cursor: pointer;
        border: none;
        background: none;
        font-size: 14px;
        font-weight: 500;
        color: var(--admin-text-light);
        transition: var(--admin-transition);
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        font-family: inherit;
    }
    
    .content-tabs .tab:hover {
        color: var(--admin-text);
    }
    
    .content-tabs .tab.active {
        color: var(--admin-accent);
        border-bottom-color: var(--admin-accent);
    }
    
    .content-panel {
        display: none;
    }
    
    .content-panel.active {
        display: block;
    }
    
    .content-panel .form-group {
        margin-bottom: 18px;
    }
    
    .content-panel .form-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 4px;
        font-size: 14px;
    }
    
    .content-panel .form-group .help-text {
        font-size: 12px;
        color: #999;
        margin-top: 3px;
    }
    
    .content-panel .form-group input,
    .content-panel .form-group textarea,
    .content-panel .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        transition: var(--admin-transition);
        font-family: inherit;
    }
    
    .content-panel .form-group input:focus,
    .content-panel .form-group textarea:focus,
    .content-panel .form-group select:focus {
        border-color: var(--admin-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    
    .content-panel .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .content-panel .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid var(--admin-border);
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    /* 折疊區塊 */
    .slide-item,
    .service-item,
    .video-item,
    .slideshow-slide-item {
        background: var(--admin-bg);
        padding: 15px 20px;
        border-radius: 6px;
        margin-bottom: 15px;
        border-left: 3px solid var(--admin-accent);
    }
    
    .slide-item .slide-header,
    .service-item .service-header,
    .video-item .video-header,
    .slideshow-slide-item .slideshow-slide-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        cursor: pointer;
    }
    
    .slide-item .slide-header h4,
    .service-item .service-header h4,
    .video-item .video-header h4,
    .slideshow-slide-item .slideshow-slide-header h4 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }
    
    .slide-item .slide-body,
    .service-item .service-body,
    .video-item .video-body,
    .slideshow-slide-item .slideshow-slide-body {
        display: none;
    }
    
    .slide-item .slide-body.open,
    .service-item .service-body.open,
    .video-item .video-body.open,
    .slideshow-slide-item .slideshow-slide-body.open {
        display: block;
    }
    
    .slideshow-slide-item {
        border-left-color: #8b5cf6;
    }
    
    .service-item {
        border-left-color: #28a745;
    }

    .sample-slot-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .service-gallery-selected {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 8px 0 10px;
        min-height: 8px;
    }
    .service-gallery-chip {
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px 6px;
        background: #fff;
        max-width: 220px;
    }
    .service-gallery-chip img {
        width: 48px;
        height: 36px;
        object-fit: cover;
        border-radius: 4px;
    }
    .service-gallery-chip span {
        font-size: 12px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .service-gallery-chip button {
        border: 0;
        background: transparent;
        color: #94a3b8;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
    }
    .sample-pick {
        position: relative;
        border: 2px solid #e2e8f0;
        background: #fff;
        border-radius: 8px;
        padding: 4px;
        width: 120px;
        cursor: pointer;
        text-align: left;
    }
    .sample-pick.is-on {
        border-color: #e88a2a;
        box-shadow: 0 0 0 2px rgba(232, 138, 42, 0.25);
    }
    .sample-pick img {
        width: 100%;
        height: 84px;
        object-fit: cover;
        display: block;
        border-radius: 4px;
    }
    .sample-pick small {
        display: block;
        margin-top: 4px;
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .video-item {
        border-left-color: #17a2b8;
    }
    
    .btn-sm {
        padding: 4px 12px;
        font-size: 12px;
    }
    
    /* 圖片上傳區 */
    .banner-upload-area {
        border: 2px dashed var(--admin-border);
        border-radius: var(--admin-radius);
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: var(--admin-transition);
        background: var(--admin-bg);
        margin-top: 5px;
        position: relative;
    }
    
    .banner-upload-area:hover {
        border-color: var(--admin-accent);
        background: #fff;
    }
    
    .banner-upload-area.dragover {
        border-color: var(--admin-accent);
        background: #fff8f0;
        transform: scale(1.01);
    }
    
    .banner-upload-area .preview {
        max-width: 100%;
        max-height: 200px;
        border-radius: 4px;
        margin-top: 10px;
        object-fit: contain;
    }
    
    .banner-upload-area .current-image {
        font-size: 12px;
        color: var(--admin-text-light);
        background: var(--admin-bg);
        padding: 4px 10px;
        border-radius: 4px;
        display: inline-block;
        margin-top: 8px;
    }
    
    .banner-upload-area .upload-icon {
        font-size: 32px;
        color: #ccc;
        display: block;
        margin-bottom: 8px;
        transition: color 0.2s;
    }
    
    .banner-upload-area:hover .upload-icon {
        color: var(--admin-accent);
    }
    
    .banner-upload-area .upload-text {
        font-size: 13px;
        color: var(--admin-text-light);
    }
    
    .banner-upload-area .btn-remove-image {
        position: absolute;
        top: 8px;
        right: 8px;
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        z-index: 10;
    }
    
    .banner-upload-area.has-image .btn-remove-image {
        display: flex;
    }
    
    /* Slideshow 狀態列 */
    .slideshow-status {
        padding: 12px 18px;
        background: #f3e8ff;
        border: 1px solid #d8b4fe;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .slideshow-status .status-text {
        font-size: 13px;
        color: #6b21a8;
    }
    
    .slideshow-status .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .slideshow-status .status-badge.enabled {
        background: #dcfce7;
        color: #166534;
    }
    
    .slideshow-status .status-badge.disabled {
        background: #fee2e2;
        color: #991b1b;
    }
    
    /* 服務項目 icon 選擇 */
    .icon-input-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    
    .icon-preview {
        width: 42px;
        height: 42px;
        background: #fff;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--admin-accent);
        flex-shrink: 0;
    }
    
    .icon-input-group input {
        flex: 1;
    }
    
    /* TinyMCE 樣式 */
    .tox-tinymce {
        border-radius: 6px !important;
        border-color: var(--admin-border) !important;
    }
    .tox-tinymce:focus-within {
        border-color: var(--admin-accent) !important;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1) !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-edit"></i> 內容管理</div>
    
    <!-- Tabs -->
    <div class="content-tabs">
        <button class="tab active" data-tab="slideshow"><i class="fas fa-images"></i> 首頁 Slideshow</button>
        <button class="tab" data-tab="services"><i class="fas fa-concierge-bell"></i> 服務項目</button>
        <button class="tab" data-tab="videos"><i class="fas fa-video"></i> 影片列表</button>
        <button class="tab" data-tab="samples"><i class="fas fa-images"></i> 相片樣本</button>
    </div>
    
    <form action="<?= base_url('admin/content/update') ?>" method="post" id="contentForm">
        <?= csrf_field() ?>
        
        <!-- ============================================================
             首頁 Slideshow
        ============================================================ -->
        <div class="content-panel active" id="panel-slideshow">
            
            <div class="slideshow-status">
                <div class="status-text">
                    <i class="fas fa-info-circle"></i> 
                    Slideshow 共有 <strong><?= count($slideshow['slides'] ?? []) ?></strong> 張投影片
                    · 自動播放間隔 <strong><?= number_format((int)($slideshow['autoplay'] ?? 5000)) ?></strong> 毫秒
                </div>
                <span class="status-badge <?= ($slideshow['enabled'] ?? '1') === '1' ? 'enabled' : 'disabled' ?>">
                    <?php if (($slideshow['enabled'] ?? '1') === '1'): ?>
                    <i class="fas fa-check-circle"></i> 已啟用
                    <?php else: ?>
                    <i class="fas fa-times-circle"></i> 已停用
                    <?php endif; ?>
                </span>
            </div>
            
            <!-- 通用設定 -->
            <div class="slideshow-slide-item" style="border-left-color: #17a2b8;">
                <div class="slideshow-slide-header" onclick="toggleSlideshowSlide(0)">
                    <h4>⚙️ Slideshow 通用設定</h4>
                </div>
                <div class="slideshow-slide-body open" id="slideshow-slide-body-0">
                    <div class="form-row">
                        <div class="form-group">
                            <label>啟用 Slideshow</label>
                            <select name="data[slideshow][enabled]">
                                <option value="1" <?= ($slideshow['enabled'] ?? '1') === '1' ? 'selected' : '' ?>>✅ 啟用</option>
                                <option value="0" <?= ($slideshow['enabled'] ?? '1') === '0' ? 'selected' : '' ?>>⛔ 停用</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>自動播放間隔（毫秒）</label>
                            <input type="number" name="data[slideshow][autoplay]" 
                                   value="<?= (int)($slideshow['autoplay'] ?? 5000) ?>" 
                                   min="2000" max="15000" step="500">
                            <span class="help-text">建議 3000-8000 毫秒</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 投影片列表 -->
            <?php 
            $slideshowSlides = $slideshow['slides'] ?? [];
            for ($i = 1; $i <= 5; $i++): 
                $slide = null;
                foreach ($slideshowSlides as $s) {
                    if (($s['index'] ?? 0) == $i) {
                        $slide = $s;
                        break;
                    }
                }
            ?>
            <div class="slideshow-slide-item">
                <div class="slideshow-slide-header" onclick="toggleSlideshowSlide(<?= $i ?>)">
                    <h4>🎬 投影片 #<?= $i ?> <?= $slide ? ': ' . esc($slide['title'] ?? '') : '（未設定）' ?></h4>
                    <span style="color:var(--admin-text-light); font-size:12px;">
                        <?= $slide ? '✅ 已設定' : '⚪ 未設定' ?>
                    </span>
                </div>
                <div class="slideshow-slide-body <?= $i <= 1 ? 'open' : '' ?>" id="slideshow-slide-body-<?= $i ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label>標題</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_title]" 
                                   value="<?= esc($slide['title'] ?? '') ?>" 
                                   placeholder="例如：專業學校攝影">
                        </div>
                        <div class="form-group">
                            <label>描述</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_desc]" 
                                   value="<?= esc($slide['desc'] ?? '') ?>" 
                                   placeholder="例如：二十多年團體照及學士照拍攝經驗">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>標題 (English)</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_title_en]" 
                                   value="<?= esc($slide['title_en'] ?? '') ?>" 
                                   placeholder="e.g. Professional School Photography">
                        </div>
                        <div class="form-group">
                            <label>描述 (English)</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_desc_en]" 
                                   value="<?= esc($slide['desc_en'] ?? '') ?>" 
                                   placeholder="e.g. Over 20 years of group and graduation photography experience">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>連結（選填）</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_link]" 
                                   value="<?= esc($slide['link'] ?? '') ?>" 
                                   placeholder="例如：about、product、contact">
                            <span class="help-text">留空則不顯示按鈕</span>
                        </div>
                        <div class="form-group">
                            <label>按鈕文字</label>
                            <input type="text" name="data[slideshow][slide<?= $i ?>_btn_text]" 
                                   value="<?= esc($slide['btn_text'] ?? '了解詳情') ?>" 
                                   placeholder="了解詳情">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>按鈕文字 (English)</label>
                        <input type="text" name="data[slideshow][slide<?= $i ?>_btn_text_en]" 
                               value="<?= esc($slide['btn_text_en'] ?? '') ?>" 
                               placeholder="e.g. Learn More">
                    </div>
                    <div class="form-group">
                        <label>圖片／影片</label>
                        <?php $slideImage = $slide['image'] ?? ''; ?>
                        <?php
                            $slideExt = strtolower(pathinfo($slideImage, PATHINFO_EXTENSION));
                            $slideIsVideo = in_array($slideExt, ['mp4', 'mov', 'webm'], true);
                            $slideHasImage = !empty($slideImage) && file_exists(FCPATH . 'assets/images/banner/' . $slideImage);
                        ?>
                        <div class="banner-upload-area <?= $slideHasImage ? 'has-image' : '' ?>" 
                             id="slideshow-area-<?= $i ?>"
                             onclick="document.getElementById('slideshow-upload-<?= $i ?>').click()">
                            <button type="button" 
                                    class="btn-remove-image" 
                                    onclick="event.stopPropagation(); clearSlideshowImage(<?= $i ?>)"
                                    title="移除媒體">
                                <i class="fas fa-times"></i>
                            </button>
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">點擊或拖曳圖片／MP4 到此上傳</div>
                            <?php if ($slideHasImage): ?>
                                <?php if ($slideIsVideo): ?>
                                <video src="<?= base_url('assets/images/banner/' . $slideImage) ?>?v=<?= filemtime(FCPATH . 'assets/images/banner/' . $slideImage) ?>" 
                                       class="preview" id="slideshow-preview-<?= $i ?>" muted playsinline controls preload="none"
                                       style="max-width:100%; max-height:200px;"></video>
                                <?php else: ?>
                                <img src="<?= base_url('assets/images/banner/' . $slideImage) ?>?v=<?= filemtime(FCPATH . 'assets/images/banner/' . $slideImage) ?>" 
                                     class="preview" id="slideshow-preview-<?= $i ?>" loading="lazy">
                                <?php endif; ?>
                            <?php endif; ?>
                            <div class="current-image" id="slideshow-filename-<?= $i ?>">
                                📁 <?= $slideImage ?: '未設定' ?>
                            </div>
                            <input type="file" 
                                   id="slideshow-upload-<?= $i ?>" 
                                   accept="image/*,.svg,image/svg+xml,video/mp4,video/quicktime" 
                                   style="display:none;" 
                                   data-field-name="slide<?= $i ?>_image" 
                                   data-preview="slideshow-preview-<?= $i ?>" 
                                   data-filename="slideshow-filename-<?= $i ?>"
                                   data-upload-area="slideshow-area-<?= $i ?>"
                                   data-field-type="slideshow">
                        </div>
                        <input type="hidden" 
                               name="data[slideshow][slide<?= $i ?>_image]" 
                               id="slideshow_slide<?= $i ?>_image" 
                               value="<?= esc($slideImage) ?>">
                        <span class="help-text">圖片建議 1920×1080（最大 5MB）；MP4 最大 50MB</span>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> 儲存 Slideshow
                </button>
                <a href="<?= base_url() ?>" target="_blank" class="btn-admin btn-admin-secondary">
                    <i class="fas fa-external-link-alt"></i> 預覽首頁
                </a>
            </div>
        </div>
        
        <!-- ============================================================
             ✅ 服務項目（含內頁編輯）
        ============================================================ -->
        <div class="content-panel" id="panel-services">
            
            <div class="form-group">
                <label>服務副標題</label>
                <input type="text" name="data[services][subtitle]" 
                       value="<?= get_content('home', 'services', 'subtitle') ?? '服務範圍' ?>"
                       placeholder="服務範圍">
            </div>
            
            <div class="form-group">
                <label>服務主標題</label>
                <input type="text" name="data[services][title]" 
                       value="<?= get_content('home', 'services', 'title') ?? '專業攝影 · 一站式方案' ?>"
                       placeholder="專業攝影 · 一站式方案">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>服務副標題 (English)</label>
                    <input type="text" name="data[services][subtitle_en]" 
                           value="<?= get_content('home', 'services', 'subtitle_en') ?? '' ?>"
                           placeholder="Our Services">
                </div>
                <div class="form-group">
                    <label>服務主標題 (English)</label>
                    <input type="text" name="data[services][title_en]" 
                           value="<?= get_content('home', 'services', 'title_en') ?? '' ?>"
                           placeholder="Professional Photography · One-stop Solution">
                </div>
            </div>
            
            <hr>
            <h4>服務項目列表</h4>
            <p style="color:var(--admin-text-light); font-size:13px; margin-bottom:15px;">
                <i class="fas fa-info-circle"></i>
                每個服務可設定首頁卡片 + 內頁內容。點擊展開編輯。
            </p>
            <?php
            $sampleByCode = [];
            foreach ($sample_gallery ?? [] as $sampleCategory) {
                foreach ($sampleCategory['photos'] ?? [] as $samplePhoto) {
                    $sampleByCode[$samplePhoto['code']] = $samplePhoto;
                    $sampleByCode[$samplePhoto['code']]['category'] = $sampleCategory['title'] ?? '';
                }
            }
            ?>
            
            <?php
            $serviceChoices = [];
            for ($choiceIndex = 1; $choiceIndex <= 30; $choiceIndex++) {
                $choiceTitle = get_content('home', 'services', "service{$choiceIndex}_title");
                if (!$choiceTitle) {
                    continue;
                }
                $serviceChoices[$choiceIndex] = [
                    'title' => $choiceTitle,
                    'slug'  => get_content('home', 'services', "service{$choiceIndex}_slug") ?: ('service-' . $choiceIndex),
                ];
            }
            ?>
            <?php for ($i = 1; $i <= 30; $i++): ?>
            <?php 
            $title = get_content('home', 'services', "service{$i}_title");
            if (!$title) continue;
            
            $icon = get_content('home', 'services', "service{$i}_icon") ?? 'fa-camera';
            $desc = get_content('home', 'services', "service{$i}_desc");
            $link = get_content('home', 'services', "service{$i}_link") ?? 'sample';
            $linkText = get_content('home', 'services', "service{$i}_link_text") ?? '了解詳情';
            
            // ✅ 內頁欄位
            $slug = get_content('home', 'services', "service{$i}_slug") ?? 'service-' . $i;
            $subtitle = get_content('home', 'services', "service{$i}_subtitle") ?? '';
            $content = get_content('home', 'services', "service{$i}_content") ?? '';
            $heroImage = get_content('home', 'services', "service{$i}_hero_image") ?? '';
            $photoIds = get_content('home', 'services', "service{$i}_photo_ids") ?? '';
            $metaDesc = get_content('home', 'services', "service{$i}_meta_description") ?? '';
            $metaKeywords = get_content('home', 'services', "service{$i}_meta_keywords") ?? '';

            // 英文欄位
            $titleEn = get_content('home', 'services', "service{$i}_title_en") ?? '';
            $descEn = get_content('home', 'services', "service{$i}_desc_en") ?? '';
            $linkTextEn = get_content('home', 'services', "service{$i}_link_text_en") ?? '';
            $subtitleEn = get_content('home', 'services', "service{$i}_subtitle_en") ?? '';
            $contentEn = get_content('home', 'services', "service{$i}_content_en") ?? '';
            $metaDescEn = get_content('home', 'services', "service{$i}_meta_description_en") ?? '';
            $metaKeywordsEn = get_content('home', 'services', "service{$i}_meta_keywords_en") ?? '';
            ?>
            <div class="service-item">
                <div class="service-header" onclick="toggleService(<?= $i ?>)">
                    <h4>
                        <i class="fas <?= esc($icon) ?>" style="color:var(--admin-accent); margin-right:6px;"></i>
                        服務 <?= $i ?>: <?= $title ?? '（未設定）' ?>
                    </h4>
                    <span style="color:var(--admin-text-light); font-size:12px;">
                        <?= $title ? '✅ 已設定' : '⚪ 未設定' ?>
                    </span>
                </div>
                <div class="service-body <?= $i <= 2 ? 'open' : '' ?>" id="service-body-<?= $i ?>">
                    
                    <!-- ============================================================
                         📄 首頁顯示
                    ============================================================ -->
                    <h5 style="margin: 15px 0 10px; color: var(--admin-accent); font-size: 13px;">
                        📄 首頁顯示
                    </h5>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>標題</label>
                            <input type="text" name="data[services][service<?= $i ?>_title]" 
                                   value="<?= esc($title ?? '') ?>" 
                                   placeholder="服務名稱">
                        </div>
                        <div class="form-group">
                            <label>Icon（Font Awesome）</label>
                            <div class="icon-input-group">
                                <div class="icon-preview">
                                    <i class="fas <?= esc($icon) ?>" id="icon-preview-<?= $i ?>"></i>
                                </div>
                                <input type="text" 
                                       name="data[services][service<?= $i ?>_icon]" 
                                       id="icon-input-<?= $i ?>"
                                       value="<?= esc($icon) ?>" 
                                       placeholder="fa-camera"
                                       oninput="updateIconPreview(<?= $i ?>)">
                            </div>
                            <span class="help-text">
                                參考：<a href="https://fontawesome.com/icons" target="_blank">Font Awesome 圖示庫</a>
                            </span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>首頁簡短描述</label>
                        <textarea name="data[services][service<?= $i ?>_desc]" rows="2" 
                                  placeholder="服務描述"><?= esc($desc ?? '') ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>標題 (English)</label>
                            <input type="text" name="data[services][service<?= $i ?>_title_en]" 
                                   value="<?= esc($titleEn) ?>" 
                                   placeholder="Service name in English">
                        </div>
                        <div class="form-group">
                            <label>首頁簡短描述 (English)</label>
                            <textarea name="data[services][service<?= $i ?>_desc_en]" rows="2" 
                                      placeholder="Service description in English"><?= esc($descEn) ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>🔗 首頁連結</label>
                            <input type="text" name="data[services][service<?= $i ?>_link]" 
                                   id="service-link-<?= $i ?>"
                                   value="<?= esc($link) ?>" 
                                   placeholder="service/group-photo">
                            <select onchange="if (this.value) document.getElementById('service-link-<?= $i ?>').value = this.value;" style="margin-top:8px;">
                                <option value="">自選連結到服務…</option>
                                <?php foreach ($serviceChoices as $choiceIndex => $choice): ?>
                                <?php if ((int)$choiceIndex === (int)$i) continue; ?>
                                <option value="service/<?= esc($choice['slug']) ?>"><?= esc($choice['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-text">選一個服務會填入上面的連結，也可自己輸入網址。</span>
                        </div>
                        <div class="form-group">
                            <label>按鈕文字</label>
                            <input type="text" name="data[services][service<?= $i ?>_link_text]" 
                                   value="<?= esc($linkText) ?>" 
                                   placeholder="了解詳情">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>按鈕文字 (English)</label>
                        <input type="text" name="data[services][service<?= $i ?>_link_text_en]" 
                               value="<?= esc($linkTextEn) ?>" 
                               placeholder="Learn More">
                    </div>
                    
                    <!-- ============================================================
                         📖 內頁內容
                    ============================================================ -->
                    <hr style="margin: 20px 0; border-top: 2px dashed #eef2f6;">
                    <h5 style="margin: 15px 0 15px; color: #8b5cf6; font-size: 13px;">
                        📖 內頁內容
                    </h5>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>🔗 URL Slug</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_slug]" 
                                   value="<?= esc($slug) ?>"
                                   placeholder="group-photo">
                            <span class="help-text">
                                網址：<code><?= base_url('service/') ?><b><?= esc($slug) ?></b></code>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>內頁副標題</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_subtitle]" 
                                   value="<?= esc($subtitle) ?>"
                                   placeholder="專業團體照拍攝服務">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>內頁副標題 (English)</label>
                        <input type="text" 
                               name="data[services][service<?= $i ?>_subtitle_en]" 
                               value="<?= esc($subtitleEn) ?>"
                               placeholder="Professional group photo service">
                    </div>
                    
                    <div class="form-group">
                        <label>內頁主視覺圖</label>
                        <?php $heroHasImage = !empty($heroImage) && file_exists(FCPATH . 'uploads/service/' . $heroImage); ?>
                        <div class="banner-upload-area <?= $heroHasImage ? 'has-image' : '' ?>" 
                             id="service-hero-area-<?= $i ?>"
                             onclick="document.getElementById('service-hero-upload-<?= $i ?>').click()">
                            <button type="button" 
                                    class="btn-remove-image" 
                                    onclick="event.stopPropagation(); clearServiceImage(<?= $i ?>)"
                                    title="移除圖片">
                                <i class="fas fa-times"></i>
                            </button>
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">點擊或拖曳圖片到此上傳</div>
                            <?php if ($heroHasImage): ?>
                            <img src="<?= base_url('uploads/service/' . $heroImage) ?>?v=<?= is_file(FCPATH . 'uploads/service/' . $heroImage) ? filemtime(FCPATH . 'uploads/service/' . $heroImage) : 1 ?>" 
                                 class="preview" id="service-hero-preview-<?= $i ?>" loading="lazy">
                            <?php endif; ?>
                            <div class="current-image" id="service-hero-filename-<?= $i ?>">
                                📁 <?= $heroImage ?: '未設定' ?>
                            </div>
                            <input type="file" 
                                   id="service-hero-upload-<?= $i ?>" 
                                   accept="image/*,.svg,image/svg+xml" 
                                   style="display:none;" 
                                   data-field-name="service<?= $i ?>_hero_image"
                                   data-preview="service-hero-preview-<?= $i ?>"
                                   data-filename="service-hero-filename-<?= $i ?>"
                                   data-upload-area="service-hero-area-<?= $i ?>"
                                   data-field-type="service">
                        </div>
                        <input type="hidden" 
                               name="data[services][service<?= $i ?>_hero_image]" 
                               id="service<?= $i ?>_hero_image" 
                               value="<?= esc($heroImage) ?>">
                        <span class="help-text">建議尺寸：1920×800px，最大 5MB</span>
                    </div>
                    
                    <div class="form-group">
                        <label>內頁內容（HTML）</label>
                        <textarea name="data[services][service<?= $i ?>_content]" 
                                  class="tinymce-editor"
                                  id="service-content-<?= $i ?>"
                                  rows="15"
                                  placeholder="<h3>服務介紹</h3><p>內容...</p>"><?= esc($content) ?></textarea>
                        <span class="help-text">
                            <i class="fas fa-info-circle"></i> 內頁會先顯示這段內容（粗體、清單、表格），再顯示下面的相片。
                        </span>
                    </div>

                    <div class="form-group">
                        <label>內頁內容（HTML, English）</label>
                        <textarea name="data[services][service<?= $i ?>_content_en]" 
                                  class="tinymce-editor"
                                  id="service-content-en-<?= $i ?>"
                                  rows="10"
                                  placeholder="<h3>Service Introduction</h3><p>Content...</p>"><?= esc($contentEn) ?></textarea>
                        <span class="help-text">留空時前台英文版會使用中文內容。</span>
                    </div>

                    <?php
                    $relatedRaw = (string)(get_content('home', 'services', "service{$i}_related") ?? '');
                    $relatedIds = array_values(array_filter(array_map('trim', explode(',', $relatedRaw)), static function ($id) {
                        return $id !== '';
                    }));
                    ?>
                    <div class="form-group">
                        <label>內頁自選連結</label>
                        <input type="hidden" name="data[services][service<?= $i ?>_related]" id="service-related-<?= $i ?>" value="<?= esc($relatedRaw) ?>">
                        <div style="display:flex; flex-wrap:wrap; gap:8px 16px;">
                            <?php foreach ($serviceChoices as $choiceIndex => $choice): ?>
                            <?php if ((int)$choiceIndex === (int)$i) continue; ?>
                            <label style="font-weight:500; font-size:13px;">
                                <input type="checkbox"
                                       data-related="<?= $i ?>"
                                       value="<?= (int)$choiceIndex ?>"
                                       <?= in_array((string)$choiceIndex, $relatedIds, true) ? 'checked' : '' ?>
                                       onchange="syncServiceRelated(<?= $i ?>)">
                                <?= esc($choice['title']) ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <span class="help-text">勾選後，內頁內容下方會出現連到這些服務的按鈕。</span>
                    </div>
                    
                    <div class="form-group">
                        <label>內頁相片展示</label>
                        <input type="hidden"
                               name="data[services][service<?= $i ?>_photo_ids]"
                               id="service<?= $i ?>_photo_ids"
                               value="<?= esc($photoIds) ?>">
                        <?php
                        $selectedTokens = array_values(array_filter(array_map('trim', explode(',', str_replace(['，', '、', ';', '；'], ',', (string)$photoIds)))));
                        ?>
                        <div class="service-gallery-selected" id="service-gallery-selected-<?= $i ?>">
                            <?php foreach ($selectedTokens as $token): ?>
                            <?php $picked = sample_photo_lookup($token); $chipCode = $picked['code'] ?? $token; ?>
                            <div class="service-gallery-chip" data-code="<?= esc($chipCode) ?>">
                                <?php if ($picked): ?>
                                <img src="<?= esc($picked['thumb']) ?>" alt="">
                                <?php endif; ?>
                                <span><?= esc($picked['desc'] ?? $token) ?></span>
                                <button type="button" onclick="removeServicePhoto(<?= $i ?>, '<?= esc($chipCode, 'js') ?>')">&times;</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="openSamplePicker(<?= $i ?>)">
                            <i class="fas fa-images"></i> 選擇展示相片
                        </button>
                        <span class="help-text">點圖加入或取消。按「儲存展示相片」後，會出現在 <code><?= base_url('service/' . $slug) ?></code>。</span>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>SEO 描述</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_meta_description]" 
                                   value="<?= esc($metaDesc) ?>"
                                   placeholder="160 字元以內">
                        </div>
                        <div class="form-group">
                            <label>SEO 關鍵字</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_meta_keywords]" 
                                   value="<?= esc($metaKeywords) ?>"
                                   placeholder="關鍵字1, 關鍵字2">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>SEO 描述 (English)</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_meta_description_en]" 
                                   value="<?= esc($metaDescEn) ?>"
                                   placeholder="Within 160 characters">
                        </div>
                        <div class="form-group">
                            <label>SEO 關鍵字 (English)</label>
                            <input type="text" 
                                   name="data[services][service<?= $i ?>_meta_keywords_en]" 
                                   value="<?= esc($metaKeywordsEn) ?>"
                                   placeholder="keyword1, keyword2">
                        </div>
                    </div>
                    
                    <?php if ($i > 4): ?>
                    <button type="button" class="btn-admin btn-admin-danger btn-sm" onclick="deleteService(<?= $i ?>)">
                        <i class="fas fa-trash"></i> 刪除此服務
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endfor; ?>
            
            <button type="button" class="btn-admin btn-admin-secondary btn-sm" onclick="addService()">
                <i class="fas fa-plus"></i> 新增服務
            </button>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> 儲存服務項目
                </button>
            </div>
        </div>
        
        <!-- ============================================================
             ✅ 影片列表
        ============================================================ -->
        <div class="content-panel" id="panel-videos">
            
            <div class="form-row">
                <div class="form-group">
                    <label>影片區塊副標題</label>
                    <input type="text" name="data[videos][video_subtitle]" 
                           value="<?= get_content('home', 'videos', 'video_subtitle') ?? setting('video_subtitle', '影片展示') ?>"
                           placeholder="影片展示">
                </div>
                <div class="form-group">
                    <label>影片區塊主標題</label>
                    <input type="text" name="data[videos][video_title]" 
                           value="<?= get_content('home', 'videos', 'video_title') ?? setting('video_title', '透過影片了解我們的服務') ?>"
                           placeholder="透過影片了解我們的服務">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>「更多影片」按鈕文字</label>
                    <input type="text" name="data[videos][more_videos]" 
                           value="<?= get_content('home', 'videos', 'more_videos') ?? setting('more_videos', '更多影片') ?>"
                           placeholder="更多影片">
                </div>
                <div class="form-group">
                    <label>🔗「更多影片」按鈕連結</label>
                    <input type="text" name="data[videos][more_videos_url]" 
                           value="<?= get_content('home', 'videos', 'more_videos_url') ?? setting('more_videos_url', 'videos') ?>"
                           placeholder="videos">
                    <span class="help-text">留空則不顯示按鈕</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>影片區塊副標題 (English)</label>
                    <input type="text" name="data[videos][video_subtitle_en]" 
                           value="<?= get_content('home', 'videos', 'video_subtitle_en') ?? '' ?>"
                           placeholder="Video Showcase">
                </div>
                <div class="form-group">
                    <label>影片區塊主標題 (English)</label>
                    <input type="text" name="data[videos][video_title_en]" 
                           value="<?= get_content('home', 'videos', 'video_title_en') ?? '' ?>"
                           placeholder="Learn about our services through video">
                </div>
            </div>

            <div class="form-group">
                <label>「更多影片」按鈕文字 (English)</label>
                <input type="text" name="data[videos][more_videos_en]" 
                       value="<?= get_content('home', 'videos', 'more_videos_en') ?? '' ?>"
                       placeholder="More Videos">
            </div>
            
            <hr>
            
            <h4>影片列表</h4>
            
            <?php for ($i = 1; $i <= 6; $i++): ?>
            <?php 
            $videoId = get_content('home', 'videos', "video{$i}_id") ?? setting("video{$i}_id", '');
            $videoTitle = get_content('home', 'videos', "video{$i}_title") ?? setting("video{$i}_title", '');
            if (!$videoId && $i > 3) continue;
            ?>
            <div class="video-item">
                <div class="video-header" onclick="toggleVideo(<?= $i ?>)">
                    <h4>📹 影片 <?= $i ?>: <?= esc($videoTitle ?: '（未設定）') ?></h4>
                    <span style="color:var(--admin-text-light); font-size:12px;">
                        <?= $videoId ? '✅ 已設定' : '⚪ 未設定' ?>
                    </span>
                </div>
                <div class="video-body <?= $i <= 1 ? 'open' : '' ?>" id="video-body-<?= $i ?>">
                    
                    <div class="form-group">
                        <label>YouTube 影片 ID</label>
                        <input type="text" name="data[videos][video<?= $i ?>_id]" 
                               value="<?= esc($videoId ?? '') ?>" 
                               placeholder="例如：6kJm5J2fVLY">
                        <span class="help-text">
                            從 YouTube 網址 <code>youtube.com/watch?v=<b>6kJm5J2fVLY</b></code> 取得
                        </span>
                    </div>
                    
                    <div class="form-group">
                        <label>標題</label>
                        <input type="text" name="data[videos][video<?= $i ?>_title]" 
                               value="<?= esc($videoTitle ?? '') ?>" 
                               placeholder="影片標題">
                    </div>

                    <div class="form-group">
                        <label>標題 (English)</label>
                        <input type="text" name="data[videos][video<?= $i ?>_title_en]" 
                               value="<?= esc(get_content('home', 'videos', "video{$i}_title_en") ?? '') ?>" 
                               placeholder="Video title in English">
                    </div>
                    
                    <?php if ($i > 3): ?>
                    <button type="button" class="btn-admin btn-admin-danger btn-sm" onclick="deleteVideo(<?= $i ?>)">
                        <i class="fas fa-trash"></i> 刪除此影片
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endfor; ?>
            
            <button type="button" class="btn-admin btn-admin-secondary btn-sm" onclick="addVideo()">
                <i class="fas fa-plus"></i> 新增影片
            </button>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> 儲存影片列表
                </button>
            </div>
        </div>
        
        <!-- ============================================================
             相片樣本
        ============================================================ -->
        <div class="content-panel" id="panel-samples">
    
            <!-- 區塊標題設定 -->
            <div class="form-row">
                <div class="form-group">
                    <label>相片樣本副標題</label>
                    <input type="text" name="data[samples][subtitle]" 
                           value="<?= setting('sample_subtitle', '相片樣本') ?>"
                           placeholder="相片樣本">
                </div>
                <div class="form-group">
                    <label>相片樣本主標題</label>
                    <input type="text" name="data[samples][title]" 
                           value="<?= setting('sample_title', '我們的拍攝作品') ?>"
                           placeholder="我們的拍攝作品">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>「查看更多」按鈕文字</label>
                    <input type="text" name="data[samples][view_all_text]" 
                           value="<?= setting('sample_view_all_text', '查看全部作品') ?>"
                           placeholder="查看全部作品">
                </div>
                <div class="form-group">
                    <label>🔗「查看更多」按鈕連結</label>
                    <input type="text" name="data[samples][view_all_url]" 
                           value="<?= setting('sample_view_all_url', 'sample') ?>"
                           placeholder="sample 或 https://">
                    <span class="help-text">站內頁填 sample 或 service/slug，外部網址填 https://。留空則不顯示按鈕。每張樣本沒有自己的連結時，會用這個。</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>相片樣本副標題 (English)</label>
                    <input type="text" name="data[samples][subtitle_en]" 
                           value="<?= setting('sample_subtitle_en', '') ?>"
                           placeholder="Portfolio">
                </div>
                <div class="form-group">
                    <label>相片樣本主標題 (English)</label>
                    <input type="text" name="data[samples][title_en]" 
                           value="<?= setting('sample_title_en', '') ?>"
                           placeholder="Our Works">
                </div>
            </div>

            <div class="form-group">
                <label>「查看更多」按鈕文字 (English)</label>
                <input type="text" name="data[samples][view_all_text_en]" 
                       value="<?= setting('sample_view_all_text_en', '') ?>"
                       placeholder="View All Works">
            </div>
            
            <hr>
            <h4>相片樣本（最多 6 張）</h4>
            <p style="color:var(--admin-text-light); font-size:13px; margin-bottom:15px;">
                <i class="fas fa-info-circle"></i>
                每張圖可設定標題，留空的圖片不會顯示。
            </p>
            
            <div class="sample-slot-list">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                <?php 
                $slotImage = setting("sample_slot_{$i}_image", '');
                $slotTitle = setting("sample_slot_{$i}_title", '');
                ?>
                <div class="service-item" style="border-left-color: #e88a2a;">
                    <div class="service-header" onclick="toggleSampleSlot(<?= $i ?>)">
                        <h4>📸 樣本 #<?= $i ?> <?= $slotTitle ? ': ' . esc($slotTitle) : '（未設定）' ?></h4>
                        <span style="color:var(--admin-text-light); font-size:12px;">
                            <?= $slotImage ? '✅ 已設定' : '⚪ 未設定' ?>
                        </span>
                    </div>
                    <div class="service-body <?= $i === 1 ? 'open' : '' ?>" id="sample-slot-body-<?= $i ?>">
                        
                        <div class="form-group">
                            <label>標題</label>
                            <input type="text" 
                                   name="data[samples][slot_<?= $i ?>_title]" 
                                   value="<?= esc($slotTitle) ?>" 
                                   placeholder="例如：專業畢業照">
                        </div>

                        <div class="form-group">
                            <label>標題 (English)</label>
                            <input type="text" 
                                   name="data[samples][slot_<?= $i ?>_title_en]" 
                                   value="<?= esc(setting("sample_slot_{$i}_title_en", '')) ?>" 
                                   placeholder="e.g. Professional Graduation Photos">
                        </div>

                        <?php $slotLink = setting("sample_slot_{$i}_link", ''); ?>
                        <div class="form-group">
                            <label>連結</label>
                            <input type="text"
                                   name="data[samples][slot_<?= $i ?>_link]"
                                   id="sample-slot-link-<?= $i ?>"
                                   value="<?= esc($slotLink) ?>"
                                   placeholder="service/service-8 或 https://">
                            <select onchange="if (this.value) document.getElementById('sample-slot-link-<?= $i ?>').value = this.value;" style="margin-top:8px;">
                                <option value="">自選連結…</option>
                                <option value="sample">相片樣本頁</option>
                                <?php for ($linkIndex = 1; $linkIndex <= 30; $linkIndex++): ?>
                                <?php $linkTitle = get_content('home', 'services', "service{$linkIndex}_title"); if (!$linkTitle) continue; ?>
                                <?php $linkSlug = get_content('home', 'services', "service{$linkIndex}_slug") ?: ('service-' . $linkIndex); ?>
                                <option value="service/<?= esc($linkSlug) ?>"><?= esc($linkTitle) ?></option>
                                <?php endfor; ?>
                            </select>
                            <span class="help-text">留空就跟上方「查看更多」同一個連結。</span>
                        </div>
                        
                        <div class="form-group">
                            <label>圖片</label>
                            <?php $sampleHasImage = sample_photo_path($slotImage, 'small') !== ''; ?>
                            <div class="banner-upload-area <?= $sampleHasImage ? 'has-image' : '' ?>" 
                                 id="sample-area-<?= $i ?>"
                                 onclick="document.getElementById('sample-upload-<?= $i ?>').click()">
                                <button type="button" 
                                        class="btn-remove-image" 
                                        onclick="event.stopPropagation(); clearSampleSlot(<?= $i ?>)"
                                        title="移除圖片">
                                    <i class="fas fa-times"></i>
                                </button>
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <div class="upload-text">點擊或拖曳圖片到此上傳</div>
                                <?php if ($sampleHasImage): ?>
                                <img src="<?= sample_photo_url($slotImage, 'small') ?>?v=<?= ($sampleRel = sample_photo_path($slotImage, 'small')) !== '' ? filemtime(FCPATH . $sampleRel) : 1 ?>" 
                                     class="preview" id="sample-preview-<?= $i ?>" loading="lazy">
                                <?php endif; ?>
                                <div class="current-image" id="sample-filename-<?= $i ?>">
                                    📁 <?= $slotImage ?: '未設定' ?>
                                </div>
                                <input type="file" 
                                       id="sample-upload-<?= $i ?>" 
                                       accept="image/*,.svg,image/svg+xml" 
                                       style="display:none;" 
                                       data-field-name="slot_<?= $i ?>_image" 
                                       data-preview="sample-preview-<?= $i ?>" 
                                       data-filename="sample-filename-<?= $i ?>"
                                       data-upload-area="sample-area-<?= $i ?>"
                                       data-field-type="sample"
                                       data-target-input="sample_slot_<?= $i ?>_image">
                            </div>
                            <input type="hidden" 
                                   name="data[samples][slot_<?= $i ?>_image]" 
                                   id="sample_slot_<?= $i ?>_image" 
                                   value="<?= esc($slotImage) ?>">
                            <span class="help-text">建議尺寸：800×600px，最大 5MB</span>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> 儲存相片樣本
                </button>
            </div>
        </div>
        
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>

<!-- ✅ TinyMCE -->
<script src="<?= base_url('assets/js/tinymce/tinymce.min.js?v=1.2') ?>"></script>

<script>
// ============================================================
// Tab 切換
// ============================================================
document.querySelectorAll('.content-tabs .tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.content-tabs .tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const panelId = 'panel-' + this.dataset.tab;
        document.querySelectorAll('.content-panel').forEach(p => p.classList.remove('active'));
        document.getElementById(panelId).classList.add('active');
        
        // ✅ 重新計算 TinyMCE 尺寸（相容 TinyMCE 5/6/7）
        if (typeof tinymce !== 'undefined') {
            setTimeout(function() {
                const panel = document.getElementById(panelId);
                if (!panel) return;
                
                // ✅ 相容不同 TinyMCE 版本
                let editors = [];
                
                if (tinymce.EditorManager && tinymce.EditorManager.editors) {
                    const em = tinymce.EditorManager.editors;
                    editors = Array.isArray(em) ? em : Object.values(em);
                } else if (tinymce.editors) {
                    const ed = tinymce.editors;
                    editors = Array.isArray(ed) ? ed : Object.values(ed);
                }
                
                // ✅ 安全檢查
                if (!Array.isArray(editors)) {
                    console.warn('TinyMCE editors 不是陣列', editors);
                    return;
                }
                
                editors.forEach(function(editor) {
                    if (!editor || !editor.getElement) return;
                    
                    const element = editor.getElement();
                    if (panel.contains(element)) {
                        // 只 ResizeWindow 已初始化的 editor
                        if (editor.initialized) {
                            editor.fire('ResizeWindow');
                        }
                    }
                });
            }, 50);
        }
    });
});

// ============================================================
// 折疊區塊
// ============================================================
function toggleSlideshowSlide(id) {
    const body = document.getElementById('slideshow-slide-body-' + id);
    if (body) body.classList.toggle('open');
}

function toggleService(id) {
    const body = document.getElementById('service-body-' + id);
    if (!body) return;
    body.classList.toggle('open');
    if (body.classList.contains('open') && typeof tinymce !== 'undefined') {
        const editor = tinymce.get('service-content-' + id);
        if (editor) {
            editor.show();
            editor.fire('ResizeEditor');
        }
    }
}

function syncServiceRelated(index) {
    const ids = Array.from(document.querySelectorAll('input[data-related="' + index + '"]:checked'))
        .map(input => input.value);
    const field = document.getElementById('service-related-' + index);
    if (field) field.value = ids.join(',');
}

function toggleVideo(id) {
    const body = document.getElementById('video-body-' + id);
    if (body) body.classList.toggle('open');
}

function toggleSampleSlot(id) {
    const body = document.getElementById('sample-slot-body-' + id);
    if (body) body.classList.toggle('open');
}

// ============================================================
// Icon 即時預覽
// ============================================================
function updateIconPreview(index) {
    const input = document.getElementById('icon-input-' + index);
    const preview = document.getElementById('icon-preview-' + index);
    if (input && preview) {
        preview.className = 'fas ' + input.value;
    }
}

// ============================================================
// TinyMCE 初始化
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    if (typeof tinymce === 'undefined') {
        console.warn('TinyMCE 未載入');
        return;
    }
    
    tinymce.init({
        selector: 'textarea.tinymce-editor',
        images_file_types: 'jpeg,jpg,jpe,png,gif,bmp,webp,svg',
        height: 500,
        menubar: true,
        language: 'zh_TW',
        language_url: '<?= base_url("assets/js/tinymce/langs/zh_TW.js") ?>',
        plugins: [
            'advlist','autolink','lists','link','image','charmap','preview','anchor',
            'searchreplace','visualblocks','code','fullscreen','insertdatetime',
            'media','table','help','wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor | ' +
                 'alignleft aligncenter alignright alignjustify | ' +
                 'bullist numlist outdent indent | removeformat | ' +
                 'link image media table | code fullscreen | help',
        extended_valid_elements: 'iframe[src|width|height|frameborder|style|allowfullscreen|loading]',
        content_style: `
            body { font-family: "Microsoft JhengHei","PingFang TC",sans-serif;
                   font-size: 15px; line-height: 1.7; color: #334155; padding: 15px; }
            h1, h2, h3 { color: #1a1a2e; }
        `,
        
        images_upload_handler: function(blobInfo, progress) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '<?= base_url("admin/settings/upload-editor-image") ?>');
                xhr.upload.onprogress = e => progress(e.loaded / e.total * 100);
                xhr.onload = function() {
                    if (xhr.status < 200 || xhr.status >= 300) return reject('HTTP ' + xhr.status);
                    try {
                        const json = JSON.parse(xhr.responseText);
                        if (!json || typeof json.location !== 'string') return reject('Invalid JSON');
                        resolve(json.location);
                    } catch (e) { reject('JSON parse error'); }
                };
                xhr.onerror = () => reject('Upload error');
                
                const fd = new FormData();
                fd.append('file', blobInfo.blob(), blobInfo.filename());
                fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                xhr.send(fd);
            });
        },
        
        setup: function(editor) {
            editor.addShortcut('ctrl+s', '儲存', function() {
                const form = editor.getElement().closest('form');
                if (form) form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            });
        }
    });
});

// ✅ 提交表單時同步 TinyMCE
document.getElementById('contentForm')?.addEventListener('submit', function() {
    if (typeof tinymce !== 'undefined') {
        tinymce.triggerSave();
    }
});

// ============================================================
// ✅ 通用圖片上傳處理
// ============================================================
document.querySelectorAll('[data-field-type]').forEach(input => {
    const uploadArea = input.closest('.banner-upload-area');
    
    // 拖曳上傳
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    }
    
    // 檔案變更
    input.addEventListener('change', function(e) {
        if (this.files.length === 0) return;
        
        const file = this.files[0];
        const fieldName = this.dataset.fieldName;
        const previewId = this.dataset.preview;
        const filenameId = this.dataset.filename;
        const uploadAreaId = this.dataset.uploadArea;
        const fieldType = this.dataset.fieldType;
        const isSlideshow = fieldType === 'slideshow';
        const isVideo = file.type.startsWith('video/');
        const isSvg = /\.svg$/i.test(file.name) || file.type === 'image/svg+xml';
        
        if (!file.type.startsWith('image/') && !isSvg && !(isSlideshow && isVideo)) {
            alert(isSlideshow ? '請上傳圖片、SVG 或 MP4 影片' : '請上傳圖片檔案（JPG、PNG、GIF、WebP 或 SVG）');
            this.value = '';
            return;
        }
        
        const maxBytes = (isSlideshow && isVideo) ? (50 * 1024 * 1024) : (5 * 1024 * 1024);
        if (file.size > maxBytes) {
            alert(isVideo ? '影片檔案過大（最大 50MB）' : '圖片檔案過大（最大 5MB）');
            this.value = '';
            return;
        }
        
        // 預覽
        const reader = new FileReader();
        reader.onload = function(ev) {
            let preview = document.getElementById(previewId);
            const area = input.closest('.banner-upload-area');
            if (preview && preview.tagName.toLowerCase() !== (isVideo ? 'video' : 'img')) {
                preview.remove();
                preview = null;
            }
            if (!preview) {
                preview = document.createElement(isVideo ? 'video' : 'img');
                preview.id = previewId;
                preview.className = 'preview';
                if (isVideo) {
                    preview.muted = true;
                    preview.playsInline = true;
                    preview.controls = true;
                    preview.style.maxWidth = '100%';
                    preview.style.maxHeight = '200px';
                }
                area.appendChild(preview);
            }
            preview.src = ev.target.result;
            
            if (uploadAreaId) {
                const a = document.getElementById(uploadAreaId);
                if (a) a.classList.add('has-image');
            }
        };
        reader.readAsDataURL(file);
        
        // 顯示 loading
        const area = input.closest('.banner-upload-area');
        const iconEl = area.querySelector('.upload-icon');
        const textEl = area.querySelector('.upload-text');
        const originalIcon = iconEl ? iconEl.outerHTML : '';
        const originalText = textEl ? textEl.textContent : '';
        
        if (iconEl) iconEl.outerHTML = '<i class="fas fa-spinner fa-spin upload-icon" style="color:var(--admin-accent);"></i>';
        if (textEl) textEl.textContent = '上傳中...';
        
        // AJAX 上傳
        const formData = new FormData();
        formData.append('banner_image', file);
        formData.append('field_name', fieldName);
        formData.append('field_type', fieldType);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        fetch('<?= base_url("admin/content/upload-banner") ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            const newIcon = area.querySelector('.upload-icon');
            const newText = area.querySelector('.upload-text');
            if (newIcon && originalIcon) newIcon.outerHTML = originalIcon;
            if (newText) newText.textContent = originalText || '點擊或拖曳圖片到此上傳';
            
            if (res.success) {
                const hiddenInput = (input.dataset.targetInput ? document.getElementById(input.dataset.targetInput) : null)
                                  || document.querySelector(`input[name="data[${getSectionName(fieldType)}][${fieldName}]"]`)
                                  || document.getElementById(fieldName);
                if (hiddenInput) hiddenInput.value = res.filename;
                
                // 更新檔名
                const filenameEl = document.getElementById(filenameId);
                if (filenameEl) filenameEl.textContent = '📁 ' + res.filename;
                
                alert('✅ 圖片上傳成功！記得儲存');
            } else {
                alert('❌ ' + (res.message || '上傳失敗'));
            }
        })
        .catch(err => {
            const newIcon = area.querySelector('.upload-icon');
            const newText = area.querySelector('.upload-text');
            if (newIcon && originalIcon) newIcon.outerHTML = originalIcon;
            if (newText) newText.textContent = originalText || '點擊或拖曳圖片到此上傳';
            
            alert('上傳失敗，請稍後再試');
            console.error(err);
        });
    });
});

// 取得 section 名稱
function getSectionName(fieldType) {
    switch (fieldType) {
        case 'slideshow': return 'slideshow';
        case 'service': return 'services';
        case 'sample': return 'samples';
        default: return 'home';
    }
}

// ============================================================
// ✅ 移除圖片
// ============================================================
function clearSlideshowImage(index) {
    if (!confirm('確定要移除此圖片嗎？')) return;
    
    const hiddenInput = document.querySelector(`input[name="data[slideshow][slide${index}_image]"]`);
    const preview = document.getElementById('slideshow-preview-' + index);
    const filenameEl = document.getElementById('slideshow-filename-' + index);
    const uploadArea = document.getElementById('slideshow-area-' + index);
    
    if (hiddenInput) hiddenInput.value = '';
    if (preview) preview.remove();
    if (filenameEl) filenameEl.textContent = '📁 未設定';
    if (uploadArea) uploadArea.classList.remove('has-image');
}

function clearServiceImage(index) {
    if (!confirm('確定要移除此圖片嗎？')) return;
    
    const hiddenInput = document.getElementById('service' + index + '_hero_image');
    const preview = document.getElementById('service-hero-preview-' + index);
    const filenameEl = document.getElementById('service-hero-filename-' + index);
    const uploadArea = document.getElementById('service-hero-area-' + index);
    
    if (hiddenInput) hiddenInput.value = '';
    if (preview) preview.remove();
    if (filenameEl) filenameEl.textContent = '📁 未設定';
    if (uploadArea) uploadArea.classList.remove('has-image');
}

function clearSampleSlot(index) {
    if (!confirm('確定要移除此圖片嗎？')) return;
    
    const hiddenInput = document.getElementById('sample_slot_' + index + '_image');
    const preview = document.getElementById('sample-preview-' + index);
    const filenameEl = document.getElementById('sample-filename-' + index);
    const uploadArea = document.getElementById('sample-area-' + index);
    
    if (hiddenInput) hiddenInput.value = '';
    if (preview) preview.remove();
    if (filenameEl) filenameEl.textContent = '📁 未設定';
    if (uploadArea) uploadArea.classList.remove('has-image');
}

// ============================================================
// 新增/刪除服務
// ============================================================
function addService() {
    const count = document.querySelectorAll('#panel-services .service-item').length;
    
    fetch('<?= base_url("admin/content/add-service") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'count=' + count + '&<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) location.reload();
        else alert(res.message || '新增失敗');
    })
    .catch(() => alert('請求失敗，請稍後再試'));
}

function deleteService(id) {
    if (!confirm('確定要刪除此服務嗎？')) return;
    
    fetch('<?= base_url("admin/content/delete-service") ?>/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) location.reload();
        else alert(res.message || '刪除失敗');
    })
    .catch(() => alert('請求失敗，請稍後再試'));
}

// ============================================================
// 新增/刪除影片
// ============================================================
function addVideo() {
    const count = document.querySelectorAll('.video-item').length;
    
    fetch('<?= base_url("admin/content/add-video") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'count=' + count + '&<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) location.reload();
        else alert(res.message || '新增失敗');
    })
    .catch(() => alert('請求失敗，請稍後再試'));
}

function deleteVideo(id) {
    if (!confirm('確定要刪除此影片嗎？')) return;
    
    fetch('<?= base_url("admin/content/delete-video") ?>/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) location.reload();
        else alert(res.message || '刪除失敗');
    })
    .catch(() => alert('請求失敗，請稍後再試'));
}

// ============================================================
// 內頁相片展示
// ============================================================
const sampleGallery = <?= json_encode($sample_gallery ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const samplePhotoMap = {};
const samplePhotoByLabel = {};
function sampleLabelKey(text) {
    return String(text || '').toLowerCase().replace(/[\s\-_]+/g, '');
}
sampleGallery.forEach(cat => {
    (cat.photos || []).forEach(photo => {
        const item = Object.assign({ category: cat.title || '' }, photo);
        samplePhotoMap[photo.code] = item;
        const label = sampleLabelKey(photo.desc);
        if (label) samplePhotoByLabel[label] = item;
    });
});
function photoForToken(token) {
    return samplePhotoMap[String(token || '').toLowerCase()] || samplePhotoByLabel[sampleLabelKey(token)] || null;
}

let pickerService = 0;
let pickerSelected = [];

function readServicePhotos(serviceIndex) {
    const input = document.getElementById('service' + serviceIndex + '_photo_ids');
    if (!input || !input.value) return [];
    return input.value.split(/[,，、;；]+/).map(v => v.trim()).filter(Boolean).map(token => {
        const photo = photoForToken(token);
        return photo ? photo.code : token;
    });
}

function renderSelectedStrip(serviceIndex) {
    const box = document.getElementById('service-gallery-selected-' + serviceIndex);
    if (!box) return;
    const tokens = readServicePhotos(serviceIndex);
    if (!tokens.length) {
        box.innerHTML = '<span style="color:#94a3b8; font-size:13px;">尚未選擇相片</span>';
        return;
    }
    box.innerHTML = tokens.map(code => {
        const photo = photoForToken(code);
        const label = photo ? (photo.desc || photo.category || code) : code;
        const img = photo ? `<img src="${photo.thumb}" alt="">` : '';
        return `<div class="service-gallery-chip" data-code="${code}">${img}<span>${label}</span><button type="button" onclick="removeServicePhoto(${serviceIndex}, '${code}')">&times;</button></div>`;
    }).join('');
}

function openSamplePicker(serviceIndex) {
    pickerService = serviceIndex;
    pickerSelected = readServicePhotos(serviceIndex);
    renderSamplePicker();
    document.getElementById('samplePickerModal').style.display = 'flex';
}

function renderSamplePicker() {
    const box = document.getElementById('samplePickerBody');
    const count = document.getElementById('samplePickerCount');
    if (count) count.textContent = '已選 ' + pickerSelected.length + ' 張';
    if (!sampleGallery.length) {
        box.innerHTML = '<p style="color:#888;">尚未有產品展示相片。請先到「產品展示」上傳。</p>';
        return;
    }
    box.innerHTML = sampleGallery.map(cat => {
        const photos = (cat.photos || []).map(photo => {
            const on = pickerSelected.includes(photo.code) ? ' is-on' : '';
            const label = (photo.desc || cat.title || photo.code).replace(/</g, '');
            return `<button type="button" class="sample-pick${on}" data-code="${photo.code}">
                <img src="${photo.thumb}" alt="">
                <small>${label}</small>
            </button>`;
        }).join('');
        return `<div style="margin-bottom:16px;"><strong>${cat.title}</strong><div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;">${photos || '<span style="color:#999;">此分類沒有相片</span>'}</div></div>`;
    }).join('');
    box.querySelectorAll('.sample-pick').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.dataset.code;
            const index = pickerSelected.indexOf(code);
            if (index >= 0) pickerSelected.splice(index, 1);
            else pickerSelected.push(code);
            renderSamplePicker();
        });
    });
}

function saveServiceGallery() {
    const input = document.getElementById('service' + pickerService + '_photo_ids');
    if (input) input.value = pickerSelected.join(',');
    renderSelectedStrip(pickerService);
    const body = new URLSearchParams();
    body.set('photo_ids', pickerSelected.join(','));
    body.set('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    fetch('<?= base_url('admin/content/save-service-gallery') ?>/' + pickerService, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: body.toString()
    })
    .then(r => r.json())
    .then(res => {
        if (!res.success) {
            alert(res.message || '儲存失敗');
            return;
        }
        closeSamplePicker();
    })
    .catch(() => alert('儲存失敗，請稍後再試'));
}

function removeServicePhoto(serviceIndex, code) {
    pickerService = serviceIndex;
    pickerSelected = readServicePhotos(serviceIndex).filter(item => item !== code);
    saveServiceGallery();
}

function closeSamplePicker() {
    document.getElementById('samplePickerModal').style.display = 'none';
}

// ============================================================
// 初始化
// ============================================================
console.log('✅ 內容管理已初始化');
</script>

<div id="samplePickerModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:12px; padding:24px; max-width:860px; width:94%; max-height:86vh; display:flex; flex-direction:column;">
        <h3 style="margin:0 0 6px;">選擇內頁展示相片</h3>
        <p style="font-size:13px; color:#666; margin:0 0 12px;">點一下加入，再點一下取消。順序就是服務頁的顯示順序。</p>
        <div id="samplePickerBody" style="overflow:auto; flex:1;"></div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px;">
            <strong id="samplePickerCount">已選 0 張</strong>
            <div style="display:flex; gap:8px;">
                <button type="button" class="btn btn-secondary" onclick="closeSamplePicker()">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveServiceGallery()">儲存展示相片</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>