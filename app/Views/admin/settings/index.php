<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .settings-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 25px;
        border-bottom: 2px solid var(--admin-border);
        flex-wrap: wrap;
    }
    
    .settings-tabs .tab {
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
    
    .settings-tabs .tab:hover {
        color: var(--admin-text);
    }
    
    .settings-tabs .tab.active {
        color: var(--admin-accent);
        border-bottom-color: var(--admin-accent);
    }
    
    .settings-panel {
        display: none;
    }
    
    .settings-panel.active {
        display: block;
    }
    
    .settings-panel .form-group {
        margin-bottom: 18px;
    }
    
    .settings-panel .form-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 4px;
        font-size: 14px;
    }
    
    .settings-panel .form-group .help-text {
        font-size: 12px;
        color: #999;
        margin-top: 3px;
    }
    
    .settings-panel .form-group input,
    .settings-panel .form-group textarea,
    .settings-panel .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        transition: var(--admin-transition);
        font-family: inherit;
    }
    
    .settings-panel .form-group input:focus,
    .settings-panel .form-group textarea:focus,
    .settings-panel .form-group select:focus {
        border-color: var(--admin-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    
    .settings-panel .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .settings-panel .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid var(--admin-border);
    }
    
    /* 折疊區塊 */
    .settings-section {
        background: #f8f4f0;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
        border-left: 4px solid var(--admin-accent);
    }
    
    .settings-section h4 {
        color: var(--admin-accent);
        margin-bottom: 15px;
    }
    
    .settings-section h5 {
        color: var(--admin-text);
        margin: 15px 0 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid var(--admin-border);
        font-size: 14px;
    }
    
    .upload-area {
        border: 2px dashed var(--admin-border);
        border-radius: var(--admin-radius);
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: var(--admin-transition);
    }
    
    .upload-area:hover {
        border-color: var(--admin-accent);
        background: var(--admin-bg);
    }
    
    .upload-area i {
        font-size: 40px;
        color: #ccc;
        display: block;
        margin-bottom: 10px;
    }
    
    .upload-area p {
        color: var(--admin-text-light);
        font-size: 14px;
    }
    
    .package-info-box {
        background: #fff3cd;
        padding: 15px 20px;
        border-radius: 6px;
        border-left: 4px solid #ffc107;
        margin-top: 10px;
    }
    
    .package-info-box i {
        color: #856404;
        margin-right: 8px;
    }
    
    .package-info-box span {
        color: #856404;
        font-size: 13px;
    }
    
    /* 富文本編輯器樣式 */
    .tox-tinymce {
        border-radius: 6px !important;
        border: 2px solid var(--admin-border) !important;
    }
    
    /* 圖片上傳區塊 */
    .banner-upload-area {
        border: 2px dashed var(--admin-border);
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }
    .banner-upload-area:hover {
        border-color: var(--admin-accent);
        background: #fefcf7;
    }
    .banner-upload-area .preview {
        max-height: 120px;
        max-width: 100%;
        border-radius: 6px;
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
    
    /* 相片 ID 選擇器 */
    .photo-id-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px;
        background: #fff;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        min-height: 60px;
    }
    
    .photo-id-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e0f2fe;
        color: #0369a1;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    
    .photo-id-chip .remove-chip {
        cursor: pointer;
        color: #dc2626;
        font-weight: bold;
        margin-left: 4px;
    }
    
    .photo-id-chip .remove-chip:hover {
        color: #991b1b;
    }
    
    @media (max-width: 768px) {
        .settings-panel .form-row {
            grid-template-columns: 1fr;
        }
        
        .settings-tabs .tab {
            padding: 8px 14px;
            font-size: 13px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-cog"></i> 系統設定</div>
    
    <!-- Tabs -->
    <div class="settings-tabs">
        <button type="button" class="tab active" data-tab="general"><i class="fas fa-globe"></i> 基本設定</button>
        <button type="button" class="tab" data-tab="english"><i class="fas fa-language"></i> 英文內容</button>
        <button type="button" class="tab" data-tab="contact"><i class="fas fa-address-card"></i> 聯絡資訊</button>
        <button type="button" class="tab" data-tab="social"><i class="fas fa-share-alt"></i> 社交媒體</button>
        <button type="button" class="tab" data-tab="homepage"><i class="fas fa-home"></i> 首頁區塊</button>
        <button type="button" class="tab" data-tab="counter"><i class="fas fa-chart-bar"></i> 數字統計</button>
        <button type="button" class="tab" data-tab="payment"><i class="fas fa-credit-card"></i> 付款設定</button>
        <button type="button" class="tab" data-tab="package"><i class="fas fa-gift"></i> 套餐設定</button>
        <button type="button" class="tab" data-tab="system"><i class="fas fa-server"></i> 系統設定</button>
    </div>
    
    <form action="<?= base_url('admin/settings/save') ?>" method="post">
        <?= csrf_field() ?>
        
        <!-- ============================================================
             基本設定
        ============================================================ -->
        <div class="settings-panel active" id="panel-general">
            
            <!-- 網站基本資訊 -->
            <div class="form-group">
                <label>網站名稱</label>
                <input type="text" name="settings[site_name]" value="<?= setting('site_name', 'Studio One 一號工作室') ?>">
                <span class="help-text">顯示在網站標題和頁腳</span>
            </div>
            <div class="form-group">
                <label>網站描述</label>
                <textarea name="settings[site_description]" rows="2"><?= setting('site_description', '專業學校攝影服務 - 團體照、畢業照、證件相') ?></textarea>
                <span class="help-text">顯示在頁面描述 meta 標籤中</span>
            </div>
            <div class="form-group">
                <label>關鍵字</label>
                <input type="text" name="settings[site_keywords]" value="<?= setting('site_keywords', '學校攝影,畢業照,團體照,證件相') ?>">
                <span class="help-text">SEO 關鍵字，用逗號分隔</span>
            </div>
            <div class="form-group">
                <label>Logo</label>
                <div class="upload-area" id="logo-upload-area" onclick="document.getElementById('logo-upload').click()">
                    <img src="<?= site_logo_url() ?>" alt="Logo" id="logo-preview" style="height:64px;width:auto;max-width:220px;display:block;margin:0 auto 8px;">
                    <p>點擊上傳 Logo 圖片</p>
                    <p style="font-size:12px; color:#ccc;">建議尺寸: 256x64px，支援 PNG、JPG、SVG</p>
                </div>
                <input type="file" id="logo-upload" accept=".svg,.png,.jpg,.jpeg,.gif,.webp,image/svg+xml,image/png,image/jpeg,image/gif,image/webp" style="display:none;">
            </div>
            
            <!-- 語言設定 -->
            <div class="settings-section">
                <h4><i class="fas fa-language"></i> 語言設定</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>預設前台語言</label>
                        <select name="settings[site_default_lang]">
                            <option value="zh" <?= setting('site_default_lang', 'zh') === 'zh' ? 'selected' : '' ?>>中文（繁體）</option>
                            <option value="en" <?= setting('site_default_lang', 'zh') === 'en' ? 'selected' : '' ?>>English</option>
                        </select>
                        <span class="help-text">訪客未選擇語言時使用的語言</span>
                    </div>
                    <div class="form-group">
                        <label>顯示語言切換按鈕</label>
                        <select name="settings[lang_switch_enabled]">
                            <option value="1" <?= setting('lang_switch_enabled', '1') == 1 ? 'selected' : '' ?>>顯示</option>
                            <option value="0" <?= setting('lang_switch_enabled', '1') == 0 ? 'selected' : '' ?>>隱藏</option>
                        </select>
                        <span class="help-text">前台顯示「中文 / EN」切換按鈕</span>
                    </div>
                </div>
                <div class="package-info-box">
                    <i class="fas fa-info-circle"></i>
                    <span>前台切換到 English 時，會優先顯示此頁「英文內容」欄位；未填寫的欄位會自動使用中文內容。</span>
                </div>
            </div>
            
            <!-- 關於我們設定 -->
            <div class="settings-section">
                <h4><i class="fas fa-info-circle"></i> 關於我們設定</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>副標題</label>
                        <input type="text" name="settings[about_subtitle]" 
                               value="<?= setting('about_subtitle', '關於我們') ?>" 
                               placeholder="關於我們">
                    </div>
                    <div class="form-group">
                        <label>主標題</label>
                        <input type="text" name="settings[about_title]" 
                               value="<?= setting('about_title', '用心・專業・貼心') ?>" 
                               placeholder="用心・專業・貼心">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>描述內容</label>
                    <textarea name="settings[about_desc]" 
                              class="tinymce-editor"
                              rows="6"
                              placeholder="請輸入關於我們的描述"><?= setting('about_desc', '創辦人 Ken Lui 擁有二十多年團體照及學士照拍攝經驗...') ?></textarea>
                    <span class="help-text">使用富文本編輯器編輯內容</span>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>按鈕文字</label>
                        <input type="text" name="settings[about_btn]" 
                               value="<?= setting('about_btn', '了解更多') ?>" 
                               placeholder="了解更多">
                    </div>
                    <div class="form-group">
                        <label>🔗 按鈕連結</label>
                        <input type="text" name="settings[about_btn_url]" 
                               value="<?= setting('about_btn_url', 'about') ?>" 
                               placeholder="about">
                        <span class="help-text">相對路徑或完整網址</span>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>圖片</label>
                        <?php $aboutImage = setting('about_image', 'about-1.png'); ?>
                        <div class="banner-upload-area" onclick="document.getElementById('about-image-upload').click()">
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <p>點擊上傳關於我們圖片</p>
                            <?php if ($aboutImage && file_exists(FCPATH . 'assets/images/' . $aboutImage)): ?>
                            <img src="<?= base_url('assets/images/' . $aboutImage) ?>?v=<?= time() ?>" class="preview" id="about-image-preview">
                            <?php endif; ?>
                            <div class="current-image" id="about-image-filename">📁 <?= $aboutImage ?></div>
                            <input type="file" id="about-image-upload" accept="image/*,.svg,image/svg+xml" style="display:none;" 
                                   data-target="about_image" data-preview="about-image-preview" data-filename="about-image-filename">
                        </div>
                        <input type="hidden" name="settings[about_image]" id="about_image" value="<?= $aboutImage ?>">
                        <span class="help-text">建議尺寸: 400x400px，支援 JPG、PNG、WebP、SVG</span>
                    </div>
                    <div class="form-group">
                        <label>資訊框 1 標題</label>
                        <input type="text" name="settings[about_box1_title]" 
                               value="<?= setting('about_box1_title', 'Studio One') ?>">
                        <label style="margin-top:10px;">資訊框 1 描述</label>
                        <input type="text" name="settings[about_box1_desc]" 
                               value="<?= setting('about_box1_desc', '專業攝影團隊') ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>資訊框 2 數字</label>
                        <input type="text" name="settings[about_box2_number]" 
                               value="<?= setting('about_box2_number', '20') ?>" 
                               placeholder="20">
                    </div>
                    <div class="form-group">
                        <label>資訊框 2 描述</label>
                        <input type="text" name="settings[about_box2_desc]" 
                               value="<?= setting('about_box2_desc', '年經驗 · 信心保證') ?>">
                    </div>
                </div>
            </div>
            
            <!-- 送貨及退換貨政策 -->
            <div class="settings-section">
                <h4><i class="fas fa-truck"></i> 送貨及退換貨政策</h4>
                
                <div class="form-group">
                    <label>頁面標題</label>
                    <input type="text" name="settings[shipping_title]" 
                           value="<?= setting('shipping_title', '送貨及退換貨政策') ?>">
                </div>
                
                <div class="form-group">
                    <label>頁面內容</label>
                    <textarea name="settings[shipping_content]" 
                              class="tinymce-editor"
                              rows="15"><?= setting('shipping_content', '') ?></textarea>
                </div>
            </div>
            
        </div>
        
        <!-- ============================================================
             英文內容（前台切換 English 時顯示）
        ============================================================ -->
        <div class="settings-panel" id="panel-english">
            <div class="package-info-box" style="background:#e7f5ff; border-left-color:#339af0;">
                <i class="fas fa-info-circle" style="color:#1971c2;"></i>
                <span style="color:#1971c2;">英文欄位留空時，前台會自動改用對應的中文內容。</span>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-globe"></i> 網站基本資訊</h4>
                <div class="form-group">
                    <label>網站名稱 (English)</label>
                    <input type="text" name="settings[site_name_en]" value="<?= setting('site_name_en', 'Studio One') ?>">
                </div>
                <div class="form-group">
                    <label>網站描述 (English)</label>
                    <textarea name="settings[site_description_en]" rows="2"><?= setting('site_description_en', '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>關鍵字 (English)</label>
                    <input type="text" name="settings[site_keywords_en]" value="<?= setting('site_keywords_en', '') ?>">
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-info-circle"></i> 關於我們</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>副標題 (English)</label>
                        <input type="text" name="settings[about_subtitle_en]" value="<?= setting('about_subtitle_en', 'About Us') ?>">
                    </div>
                    <div class="form-group">
                        <label>主標題 (English)</label>
                        <input type="text" name="settings[about_title_en]" value="<?= setting('about_title_en', '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>描述內容 (English)</label>
                    <textarea name="settings[about_desc_en]" rows="6"><?= setting('about_desc_en', '') ?></textarea>
                    <span class="help-text">可包含 HTML</span>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>按鈕文字 (English)</label>
                        <input type="text" name="settings[about_btn_en]" value="<?= setting('about_btn_en', 'Learn More') ?>">
                    </div>
                    <div class="form-group">
                        <label>資訊框 1 標題 (English)</label>
                        <input type="text" name="settings[about_box1_title_en]" value="<?= setting('about_box1_title_en', 'Studio One') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>資訊框 1 描述 (English)</label>
                        <input type="text" name="settings[about_box1_desc_en]" value="<?= setting('about_box1_desc_en', '') ?>">
                    </div>
                    <div class="form-group">
                        <label>資訊框 2 描述 (English)</label>
                        <input type="text" name="settings[about_box2_desc_en]" value="<?= setting('about_box2_desc_en', '') ?>">
                    </div>
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-truck"></i> 送貨及退換貨政策</h4>
                <div class="form-group">
                    <label>頁面標題 (English)</label>
                    <input type="text" name="settings[shipping_title_en]" value="<?= setting('shipping_title_en', 'Shipping & Returns Policy') ?>">
                </div>
                <div class="form-group">
                    <label>頁面內容 (English)</label>
                    <textarea name="settings[shipping_content_en]" rows="12"><?= setting('shipping_content_en', '') ?></textarea>
                    <span class="help-text">可包含 HTML</span>
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-home"></i> 首頁區塊</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>服務區塊副標題 (English)</label>
                        <input type="text" name="settings[service_subtitle_en]" value="<?= setting('service_subtitle_en', 'Our Services') ?>">
                    </div>
                    <div class="form-group">
                        <label>服務區塊主標題 (English)</label>
                        <input type="text" name="settings[service_title_en]" value="<?= setting('service_title_en', '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>產品展示副標題 (English)</label>
                        <input type="text" name="settings[sample_subtitle_en]" value="<?= setting('sample_subtitle_en', 'Portfolio') ?>">
                    </div>
                    <div class="form-group">
                        <label>產品展示主標題 (English)</label>
                        <input type="text" name="settings[sample_title_en]" value="<?= setting('sample_title_en', '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>「查看全部」按鈕文字 (English)</label>
                        <input type="text" name="settings[sample_view_all_text_en]" value="<?= setting('sample_view_all_text_en', 'View All Products') ?>">
                    </div>
                    <div class="form-group">
                        <label>Banner 按鈕文字 (English)</label>
                        <input type="text" name="settings[banner_btn_text_en]" value="<?= setting('banner_btn_text_en', '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Banner 副文字 (English)</label>
                    <input type="text" name="settings[banner_sub_text_en]" value="<?= setting('banner_sub_text_en', '') ?>">
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-chart-bar"></i> 數字統計</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>副標題 (English)</label>
                        <input type="text" name="settings[counter_subtitle_en]" value="<?= setting('counter_subtitle_en', 'Our Commitment') ?>">
                    </div>
                    <div class="form-group">
                        <label>主標題 (English)</label>
                        <input type="text" name="settings[counter_title_en]" value="<?= setting('counter_title_en', '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>描述 (English)</label>
                    <textarea name="settings[counter_desc_en]" rows="3"><?= setting('counter_desc_en', '') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>按鈕文字 (English)</label>
                        <input type="text" name="settings[counter_btn_en]" value="<?= setting('counter_btn_en', 'More About Us') ?>">
                    </div>
                    <div class="form-group">
                        <label>第一組標籤 (English)</label>
                        <input type="text" name="settings[counter1_label_en]" value="<?= setting('counter1_label_en', '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>第二組標籤 (English)</label>
                        <input type="text" name="settings[counter2_label_en]" value="<?= setting('counter2_label_en', '') ?>">
                    </div>
                    <div class="form-group">
                        <label>第三組標籤 (English)</label>
                        <input type="text" name="settings[counter3_label_en]" value="<?= setting('counter3_label_en', '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>第四組標籤 (English)</label>
                    <input type="text" name="settings[counter4_label_en]" value="<?= setting('counter4_label_en', '') ?>">
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-gift"></i> 套餐設定</h4>
                <div class="package-info-box">
                    <i class="fas fa-info-circle"></i>
                    <span>
                        套餐已改由「套餐管理」獨立設定，可新增多個套餐、任意相片張數、價格及中英文名稱。
                        <a href="<?= base_url('admin/packages') ?>" style="color:#339af0; font-weight:600;">前往套餐管理 →</a>
                    </span>
                </div>
            </div>

            <div class="settings-section">
                <h4><i class="fas fa-address-card"></i> 聯絡資訊</h4>
                <div class="form-group">
                    <label>地址 (English)</label>
                    <input type="text" name="settings[contact_address_en]" value="<?= setting('contact_address_en', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?>">
                </div>
            </div>
        </div>

        <!-- ============================================================
             聯絡資訊
        ============================================================ -->
        <div class="settings-panel" id="panel-contact">
            <div class="form-row">
                <div class="form-group">
                    <label>聯絡電話</label>
                    <input type="text" name="settings[contact_phone]" value="<?= setting('contact_phone', '2385 0522 / 2385 0533') ?>">
                </div>
                <div class="form-group">
                    <label>傳真</label>
                    <input type="text" name="settings[contact_fax]" value="<?= setting('contact_fax', '2385 0544') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>聯絡電郵</label>
                <input type="email" name="settings[contact_email]" value="<?= setting('contact_email', 'cs@studioone.hk') ?>">
            </div>
            <div class="form-group">
                <label>地址</label>
                <input type="text" name="settings[contact_address]" value="<?= setting('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>WhatsApp 電話號碼</label>
                    <input type="text" name="settings[whatsapp_phone]" value="<?= setting('whatsapp_phone', '') ?>" placeholder="如: 85291234567">
                </div>
                <div class="form-group">
                    <label>顯示 WhatsApp 圖標</label>
                    <select name="settings[whatsapp_enabled]">
                        <option value="1" <?= setting('whatsapp_enabled', 1) == 1 ? 'selected' : '' ?>>啟用</option>
                        <option value="0" <?= setting('whatsapp_enabled', 1) == 0 ? 'selected' : '' ?>>停用</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- ============================================================
             社交媒體
        ============================================================ -->
        <div class="settings-panel" id="panel-social">
            <div class="form-group">
                <label>Facebook</label>
                <input type="url" name="settings[facebook_url]" value="<?= setting('facebook_url', 'https://www.facebook.com/profile.php?id=100064671343368') ?>">
            </div>
            <div class="form-group">
                <label>Instagram</label>
                <input type="url" name="settings[instagram_url]" value="<?= setting('instagram_url', '') ?>">
            </div>
            <div class="form-group">
                <label>YouTube</label>
                <input type="url" name="settings[youtube_url]" value="<?= setting('youtube_url', '') ?>">
            </div>
        </div>
        
        <!-- ============================================================
             ✅ 首頁區塊（新增）
        ============================================================ -->
        <div class="settings-panel" id="panel-homepage">
            
            <!-- ===== 服務區塊 ===== -->
            <div class="settings-section">
                <h4><i class="fas fa-concierge-bell"></i> 服務項目區塊</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>副標題</label>
                        <input type="text" name="settings[service_subtitle]" 
                               value="<?= setting('service_subtitle', '服務範圍') ?>">
                    </div>
                    <div class="form-group">
                        <label>主標題</label>
                        <input type="text" name="settings[service_title]" 
                               value="<?= setting('service_title', '專業攝影 · 一站式方案') ?>">
                    </div>
                </div>
                
                <div style="background:#fff8e1; padding:12px 16px; border-radius:6px; border-left:3px solid #ffc107; font-size:13px; color:#856404;">
                    <i class="fas fa-info-circle"></i>
                    服務項目的標題、描述、圖示、連結請到
                    <a href="<?= base_url('admin/content') ?>" style="color:var(--admin-accent); font-weight:600;">內容管理 → 服務項目</a>
                    修改
                </div>
            </div>
            
            <!-- ===== 產品展示區塊 ===== -->
            <div class="settings-section">
                <h4><i class="fas fa-th-large"></i> 產品展示區塊</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>副標題</label>
                        <input type="text" name="settings[portfolio_subtitle]" 
                               value="<?= setting('portfolio_subtitle', '產品展示') ?>">
                    </div>
                    <div class="form-group">
                        <label>主標題</label>
                        <input type="text" name="settings[portfolio_title]" 
                               value="<?= setting('portfolio_title', '專業拍攝 · 真實呈現') ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>顯示相片數量</label>
                        <input type="number" name="settings[portfolio_display_count]" 
                               value="<?= setting('portfolio_display_count', '6') ?>" 
                               min="3" max="12">
                        <span class="help-text">首頁顯示幾張相片（3-12）</span>
                    </div>
                    <div class="form-group">
                        <label>顯示順序</label>
                        <select name="settings[portfolio_order_by]">
                            <?php $orderBy = setting('portfolio_order_by', 'sort_order'); ?>
                            <option value="sort_order" <?= $orderBy === 'sort_order' ? 'selected' : '' ?>>按排序值（小→大）</option>
                            <option value="created_at_desc" <?= $orderBy === 'created_at_desc' ? 'selected' : '' ?>>最新上傳優先</option>
                            <option value="created_at_asc" <?= $orderBy === 'created_at_asc' ? 'selected' : '' ?>>最早上傳優先</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>指定相片 ID（選填）</label>
                    <input type="text" name="settings[portfolio_photo_ids]" 
                           id="portfolio_photo_ids_input"
                           value="<?= setting('portfolio_photo_ids', '') ?>" 
                           placeholder="例如：1,5,12,23（用逗號分隔）">
                    <span class="help-text">
                        留空 = 自動按排序顯示<br>
                        填入 = 只顯示這些相片（依填入順序排列）
                    </span>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>「查看全部」按鈕文字</label>
                        <input type="text" name="settings[view_all_samples]" 
                               value="<?= setting('view_all_samples', '查看全部產品') ?>">
                    </div>
                    <div class="form-group">
                        <label>🔗「查看全部」按鈕連結</label>
                        <input type="text" name="settings[view_all_samples_url]" 
                               value="<?= setting('view_all_samples_url', 'sample') ?>" 
                               placeholder="sample">
                        <span class="help-text">留空則不顯示按鈕</span>
                    </div>
                </div>
            </div>
            
 
            
            <!-- ===== Banner 按鈕連結 ===== -->
            <div class="settings-section">
                <h4><i class="fas fa-image"></i> Banner 按鈕</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>按鈕文字</label>
                        <input type="text" name="settings[banner_btn_text]" 
                               value="<?= setting('banner_btn_text', '了解服務') ?>">
                    </div>
                    <div class="form-group">
                        <label>🔗 按鈕連結</label>
                        <input type="text" name="settings[banner_btn_url]" 
                               value="<?= setting('banner_btn_url', 'service') ?>" 
                               placeholder="service">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Banner 副文字</label>
                    <input type="text" name="settings[banner_sub_text]" 
                           value="<?= setting('banner_sub_text', '專為社團學校提供拍攝服務 · 用心捕捉每個珍貴時刻') ?>">
                </div>
            </div>
            
        </div>
        
        <!-- ============================================================
             數字統計
        ============================================================ -->
        <div class="settings-panel" id="panel-counter">
            <p style="color:var(--admin-text-light); margin-bottom:15px;">設定首頁顯示的統計數字</p>
            
            <div class="form-row">
                <div class="form-group">
                    <label>副標題</label>
                    <input type="text" name="settings[counter_subtitle]" value="<?= setting('counter_subtitle', '我們的承諾') ?>">
                </div>
                <div class="form-group">
                    <label>主標題</label>
                    <input type="text" name="settings[counter_title]" value="<?= setting('counter_title', '用心拍攝 · 留住感動') ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>描述</label>
                <textarea name="settings[counter_desc]" rows="2"><?= setting('counter_desc', '一號工作室擁有超過二十年專業攝影經驗...') ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>按鈕文字</label>
                    <input type="text" name="settings[counter_btn]" value="<?= setting('counter_btn', '更多關於我們') ?>">
                </div>
                <div class="form-group">
                    <label>🔗 按鈕連結</label>
                    <input type="text" name="settings[counter_btn_url]" 
                           value="<?= setting('counter_btn_url', 'about') ?>" 
                           placeholder="about">
                </div>
            </div>
            
            <hr style="margin:20px 0;">
            <h4 style="font-size:14px; margin-bottom:15px;">統計數字</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label>第一組數字</label>
                    <input type="text" name="settings[counter1_number]" value="<?= setting('counter1_number', '20') ?>">
                </div>
                <div class="form-group">
                    <label>第一組標籤</label>
                    <input type="text" name="settings[counter1_label]" value="<?= setting('counter1_label', '年經驗') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>第二組數字</label>
                    <input type="text" name="settings[counter2_number]" value="<?= setting('counter2_number', '100') ?>">
                </div>
                <div class="form-group">
                    <label>第二組標籤</label>
                    <input type="text" name="settings[counter2_label]" value="<?= setting('counter2_label', '學校合作') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>第三組數字</label>
                    <input type="text" name="settings[counter3_number]" value="<?= setting('counter3_number', '100') ?>">
                    <span class="help-text">可加 K 後綴（例如：100K）</span>
                </div>
                <div class="form-group">
                    <label>第三組標籤</label>
                    <input type="text" name="settings[counter3_label]" value="<?= setting('counter3_label', '拍攝作品') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>第四組數字</label>
                    <input type="text" name="settings[counter4_number]" value="<?= setting('counter4_number', '98') ?>">
                    <span class="help-text">可加 % 後綴（例如：98%）</span>
                </div>
                <div class="form-group">
                    <label>第四組標籤</label>
                    <input type="text" name="settings[counter4_label]" value="<?= setting('counter4_label', '客戶滿意度') ?>">
                </div>
            </div>
        </div>
        
        <!-- ============================================================
             付款設定
        ============================================================ -->
        <div class="settings-panel" id="panel-payment">
            
            <div style="background:#e7f5ff; padding:15px 20px; border-radius:8px; border-left:4px solid #339af0; margin-bottom:20px;">
                <h4 style="color:#1971c2; margin:0 0 8px; font-size:15px;">
                    <i class="fas fa-info-circle"></i> KPay 整合說明
                </h4>
                <ul style="margin:0; padding-left:20px; font-size:13px; color:#1971c2; line-height:1.8;">
                    <li>商戶編號和 API URL 由 KPay 提供</li>
                    <li>私鑰和公鑰檔案需放在伺服器的 <code>writable/keys/</code> 目錄</li>
                    <li>測試模式：使用 KPay 測試環境</li>
                    <li>開發環境使用上面的測試商戶。正式環境固定使用商戶 852124679000007 和 payment.kpay-group.com，不受上面欄位影響。</li>
                </ul>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>KPay 商戶編號 <span style="color:red;">*</span></label>
                    <input type="text" name="settings[kpay_merchant_code]" 
                           value="<?= setting('kpay_merchant_code', '') ?>"
                           placeholder="例如：852124272000001">
                </div>
                
                <div class="form-group">
                    <label>KPay API URL <span style="color:red;">*</span></label>
                    <input type="text" name="settings[kpay_api_url]" 
                           value="<?= setting('kpay_api_url', 'https://payment.uat.kpay-group.com') ?>">
                    <span class="help-text">
                        測試：<code>payment.uat.kpay-group.com</code><br>
                        正式：<code>payment.kpay-group.com</code>
                    </span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>測試模式</label>
                    <select name="settings[kpay_test_mode]">
                        <option value="1" <?= setting('kpay_test_mode', 1) == 1 ? 'selected' : '' ?>>啟用（測試環境）</option>
                        <option value="0" <?= setting('kpay_test_mode', 0) == 0 ? 'selected' : '' ?>>停用（正式環境）</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>信用卡付款</label>
                    <select name="settings[kpay_credit_card_enabled]">
                        <option value="0" <?= trim((string) setting_fresh('kpay_credit_card_enabled', '0')) !== '1' ? 'selected' : '' ?>>暫停（收銀台不顯示信用卡）</option>
                        <option value="1" <?= trim((string) setting_fresh('kpay_credit_card_enabled', '0')) === '1' ? 'selected' : '' ?>>開放</option>
                    </select>
                    <span class="help-text">暫停時不顯示信用卡。轉數快、PayMe、八達通、支付寶、微信支付會顯示，但必須是這個 KPay 商戶已開通的方式。</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>商戶私鑰路徑 <span style="color:red;">*</span></label>
                    <input type="text" name="settings[kpay_private_key_path]" 
                           value="<?= setting('kpay_private_key_path', '/home/studioone/www/www/writable/keys/kpay_private.pem') ?>">
                    <span class="help-text">
                        <?php 
                        $privatePath = setting('kpay_private_key_path', '/home/studioone/www/www/writable/keys/kpay_private.pem');
                        if (file_exists($privatePath)): ?>
                            <span style="color:#22c55e;">✅ 檔案存在</span>
                        <?php else: ?>
                            <span style="color:#ef4444;">❌ 檔案不存在</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>KPay 公鑰路徑 <span style="color:red;">*</span></label>
                    <input type="text" name="settings[kpay_public_key_path]" 
                           value="<?= setting('kpay_public_key_path', '/home/studioone/www/www/writable/keys/kpay_public.pem') ?>">
                    <span class="help-text">
                        <?php 
                        $publicPath = setting('kpay_public_key_path', '/home/studioone/www/www/writable/keys/kpay_public.pem');
                        if (file_exists($publicPath)): ?>
                            <span style="color:#22c55e;">✅ 檔案存在</span>
                        <?php else: ?>
                            <span style="color:#ef4444;">❌ 檔案不存在</span>
                        <?php endif; ?>
                    </span>
                </div>
                
                <div class="form-group">
                    <label>測試工具</label>
                    <a href="<?= base_url('kpay-test') ?>" target="_blank" class="btn-admin btn-admin-primary">
                        <i class="fas fa-vial"></i> KPay 測試工具
                    </a>
                </div>
            </div>
            
            <div class="package-info-box">
                <i class="fas fa-exclamation-triangle"></i>
                <span>
                    金鑰檔案需放在伺服器絕對路徑，權限 <code>600</code>，擁有者為 PHP 執行身份（<code>www-data</code>）。
                </span>
            </div>
        </div>
        
        <!-- ============================================================
             套餐設定
        ============================================================ -->
        <div class="settings-panel" id="panel-package">
            <div class="package-info-box">
                <i class="fas fa-info-circle"></i>
                <span>
                    套餐功能已遷移至獨立的套餐管理頁面。請在該頁面新增／編輯套餐，設定相片張數、價格、適用學校及中英文內容。
                    <a href="<?= base_url('admin/packages') ?>" style="color:#339af0; font-weight:600;">前往套餐管理 →</a>
                </span>
            </div>
        </div>
        
        <!-- ============================================================
             系統設定
        ============================================================ -->
        <div class="settings-panel" id="panel-system">
            <div class="form-group">
                <label>維護模式</label>
                <select name="settings[maintenance_mode]">
                    <option value="0" <?= setting('maintenance_mode', 0) == 0 ? 'selected' : '' ?>>正常</option>
                    <option value="1" <?= setting('maintenance_mode', 0) == 1 ? 'selected' : '' ?>>維護中</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>上傳大小限制 (MB)</label>
                    <input type="number" name="settings[upload_max_size]" value="<?= setting('upload_max_size', 20) ?>" min="1" max="200">
                </div>
                <div class="form-group">
                    <label>允許的圖片格式</label>
                    <input type="text" name="settings[allowed_image_types]" value="<?= setting('allowed_image_types', 'jpg,jpeg,png,gif,webp,svg') ?>">
                    <span class="help-text">Logo、橫幅、關於我們與編輯器圖片支援 svg</span>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="fas fa-save"></i> 儲存所有設定
            </button>
            <a href="<?= base_url('admin/settings/reset') ?>" class="btn-admin btn-admin-danger" onclick="return confirm('確定要重設所有設定為預設值嗎？')">
                <i class="fas fa-undo"></i> 重設為預設
            </a>
            <a href="<?= base_url('admin/settings/clear-cache') ?>" class="btn-admin btn-admin-secondary" onclick="return confirm('確定要清除所有快取嗎？')">
                <i class="fas fa-broom"></i> 清除快取
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>

<!-- TinyMCE 富文本編輯器 -->
<script src="<?= base_url('assets/js/tinymce/tinymce.min.js?v=1.2') ?>"></script>

<script>
// ============================================================
// Tab 切換
// ============================================================
document.querySelectorAll('.settings-tabs .tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.settings-tabs .tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const panelId = 'panel-' + this.dataset.tab;
        document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
        document.getElementById(panelId).classList.add('active');
        
        // 重新整理 TinyMCE
        setTimeout(function() {
            tinymce.get().forEach(function(editor) {
				if (editor.getContainer().offsetParent !== null) {
					editor.fire('resize');
				}
			});
        }, 100);
    });
});

// ============================================================
// TinyMCE 初始化
// ============================================================
tinymce.init({
    selector: 'textarea.tinymce-editor',
    images_file_types: 'jpeg,jpg,jpe,png,gif,bmp,webp,svg',
    height: 400,
    menubar: true,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | ' +
        'bold italic forecolor backcolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'link image media table | code preview fullscreen | removeformat help',
    content_style: 'body { font-family: "Noto Serif TC", "Microsoft JhengHei", sans-serif; font-size: 14px; line-height: 1.8; padding: 10px; }',
    language: 'zh_TW',
    language_url: '<?= base_url("assets/js/tinymce/langs/zh_TW.js") ?>',
    branding: false,
    promotion: false,
    resize: true,
    
    images_upload_handler: function (blobInfo, progress) {
        return new Promise((resolve, reject) => {
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
            
            fetch('<?= base_url("admin/settings/upload-editor-image") ?>', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.location) resolve(result.location);
                else reject(result.message || '上傳失敗');
            })
            .catch(error => reject('上傳失敗：' + error.message));
        });
    },
    
    setup: function (editor) {
        editor.on('change keyup', function () {
            editor.save();
        });
        editor.on('init', function() {
            editor.save();
        });
    }
});

// ============================================================
// Logo 上傳
// ============================================================
document.getElementById('logo-upload')?.addEventListener('change', function() {
    if (!this.files.length) return;

    const file = this.files[0];
    const isSvg = /\.svg$/i.test(file.name) || file.type === 'image/svg+xml';
    if (!isSvg && !String(file.type || '').startsWith('image/')) {
        alert('請上傳 JPG、PNG、GIF、WebP 或 SVG');
        this.value = '';
        return;
    }

    const formData = new FormData();
    formData.append('logo', file);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    const area = document.getElementById('logo-upload-area');
    if (area) area.style.opacity = '0.6';

    $.ajax({
        url: '<?= base_url("admin/settings/upload-logo") ?>',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (res && res.success) {
                const preview = document.getElementById('logo-preview');
                if (preview && res.url) preview.src = res.url;
                alert(res.message || 'Logo 已更新');
                location.reload();
            } else {
                if (area) area.style.opacity = '';
                alert((res && res.message) || '上傳失敗');
            }
        },
        error: function(xhr) {
            if (area) area.style.opacity = '';
            let message = '上傳失敗';
            try {
                const res = JSON.parse(xhr.responseText);
                if (res.message) message = res.message;
            } catch (err) {
                if (xhr.status) message = '上傳失敗（HTTP ' + xhr.status + '）';
            }
            alert(message);
        }
    });
});

// ============================================================
// 關於我們圖片上傳
// ============================================================
document.getElementById('about-image-upload')?.addEventListener('change', function(e) {
    if (this.files.length === 0) return;
    
    const file = this.files[0];
    const targetId = this.dataset.target;
    const previewId = this.dataset.preview;
    const filenameId = this.dataset.filename;
    
    const isSvg = /\.svg$/i.test(file.name) || file.type === 'image/svg+xml';
    if (!file.type.startsWith('image/') && !isSvg) {
        alert('請上傳圖片檔案（JPG、PNG、GIF、WebP 或 SVG）');
        this.value = '';
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        alert('圖片檔案過大，請壓縮後再上傳 (最大 5MB)');
        this.value = '';
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById(previewId);
        if (preview) {
            preview.src = e.target.result;
        }
    };
    reader.readAsDataURL(file);
    
    const uploadArea = this.closest('.banner-upload-area');
    const originalText = uploadArea.querySelector('.upload-icon')?.outerHTML || '';
    uploadArea.querySelector('.upload-icon')?.replaceWith('<i class="fas fa-spinner fa-spin upload-icon" style="color:var(--admin-accent);"></i>');
    
    const formData = new FormData();
    formData.append('about_image', file);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    $.ajax({
        url: '<?= base_url("admin/settings/upload-about-image") ?>',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            uploadArea.querySelector('.upload-icon')?.replaceWith(originalText);
            
            if (res.success) {
                document.getElementById(targetId).value = res.filename;
                const filenameEl = document.getElementById(filenameId);
                if (filenameEl) filenameEl.textContent = '📁 ' + res.filename;
                
                alert('✅ 關於我們圖片上傳成功！');
            } else {
                alert(res.message || '上傳失敗');
            }
        },
        error: function() {
            uploadArea.querySelector('.upload-icon')?.replaceWith(originalText);
            alert('上傳失敗，請稍後再試');
        }
    });
});
</script>

<?= $this->endSection() ?>