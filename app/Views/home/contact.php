<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .contact-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        padding: 40px 0;
    }
    
    .contact-info {
        background: #FFF8F0;
        padding: 30px;
        border-radius: 12px;
    }
    
    .contact-info h3 {
        color: #E88A2A;
        margin-bottom: 20px;
    }
    
    .contact-info .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }
    
    .contact-info .info-item:last-child {
        border-bottom: none;
    }
    
    .contact-info .info-item i {
        font-size: 20px;
        color: #E88A2A;
        width: 30px;
        text-align: center;
    }
    
    .contact-info .info-item .label {
        font-weight: bold;
        color: #333;
        min-width: 60px;
    }
    
    .contact-info .info-item .value {
        color: #555;
    }
    
    .contact-form {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    }
    
    .contact-form h3 {
        color: #E88A2A;
        margin-bottom: 20px;
    }
    
    .contact-form .form-group {
        margin-bottom: 18px;
    }
    
    .contact-form .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        color: #333;
        font-size: 14px;
    }
    
    .contact-form .form-group label .required {
        color: #e74c3c;
    }
    
    .contact-form .form-group input,
    .contact-form .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.3s;
        font-family: inherit;
    }
    
    .contact-form .form-group input:focus,
    .contact-form .form-group textarea:focus {
        border-color: #E88A2A;
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    
    .contact-form .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .contact-form button {
        width: 100%;
        padding: 14px;
        font-size: 16px;
        position: relative;
    }
    
    .contact-form button .spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto;
    }
    
    .contact-form button.loading .btn-text {
        display: none;
    }
    
    .contact-form button.loading .spinner {
        display: block;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Toast 通知 */
    .toast-notification {
        position: fixed;
        top: 100px;
        right: 25px;
        padding: 16px 24px;
        border-radius: 10px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        z-index: 99999;
        max-width: 420px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        animation: slideInRight 0.4s ease;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .toast-notification.success {
        background: #28a745;
        border-left: 4px solid #1e7e34;
    }
    
    .toast-notification.error {
        background: #dc3545;
        border-left: 4px solid #a71d2a;
    }
    
    .toast-notification .close-btn {
        background: none;
        border: none;
        color: rgba(255,255,255,0.7);
        font-size: 20px;
        cursor: pointer;
        padding: 0 4px;
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .map-container {
        margin: 30px 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .map-container iframe {
        width: 100%;
        height: 300px;
        border: none;
    }
    
    @media (max-width: 768px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <h2 style="color:#E88A2A; text-align:center; padding-top:20px;"><?= t('contact.title', '聯絡我們') ?></h2>
    <p style="text-align:center; color:#666; margin-bottom:10px;"><?= t('contact.subtitle', '如有任何查詢，歡迎透過以下方式聯絡我們') ?></p>
    
    <div class="contact-wrapper">
        <div class="contact-info">
            <h3><i class="fas fa-info-circle"></i> <?= t('contact.info', '聯絡資訊') ?></h3>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <div class="label"><?= t('contact.address', '地址') ?></div>
                    <div class="value"><?= setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan') ?></div>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <div>
                    <div class="label"><?= t('contact.phone', '電話') ?></div>
                    <div class="value" style="color:#E88A2A; font-weight:bold;">
                        <?= setting_lang('contact_phone', '2385 0533 / 2385 0522') ?>
                    </div>
                </div>
            </div>
            
            <?php if (setting('whatsapp_enabled', 1) && setting('whatsapp_phone')): ?>
            <div class="info-item">
                <i class="fab fa-whatsapp" style="color:#25D366;"></i>
                <div>
                    <div class="label">WhatsApp</div>
                    <div class="value">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', setting('whatsapp_phone')) ?>" 
                           target="_blank"
                           style="color:#25D366; font-weight:500; text-decoration:none;">
                            <i class="fab fa-whatsapp"></i> <?= t('contact.whatsapp', '點擊 WhatsApp 聯絡我們') ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="info-item">
                <i class="fas fa-fax"></i>
                <div>
                    <div class="label"><?= t('contact.fax', '傳真') ?></div>
                    <div class="value"><?= setting_lang('contact_fax', '2385 0544') ?></div>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <div class="label"><?= t('contact.email', '電郵') ?></div>
                    <div class="value">
                        <a href="mailto:<?= setting('contact_email', 'cs@studioone.hk') ?>">
                            <?= setting_lang('contact_email', 'cs@studioone.hk') ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <div>
                    <div class="label"><?= t('contact.hours', '辦公時間') ?></div>
                    <div class="value"><?= t('contact.hours_value', '星期一至五 9:00 - 18:00') ?></div>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fab fa-facebook"></i>
                <div>
                    <div class="label">Facebook</div>
                    <div class="value">
                        <a href="<?= setting('facebook_url', 'https://www.facebook.com/profile.php?id=100064671343368') ?>" target="_blank">
                            <?= setting_lang('site_name', 'Studio One 一號工作室', 'Studio One') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="contact-form">
            <h3><i class="fas fa-paper-plane"></i> <?= t('contact.form', '網上查詢') ?></h3>
            
            <form id="contactForm" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label><?= t('contact.name', '姓名') ?> <span class="required">*</span></label>
                    <input type="text" name="name" id="contactName" placeholder="<?= esc(t('contact.name_ph', '請輸入您的姓名')) ?>" required>
                    <small style="color:#dc3545; display:none;" id="nameError"><?= t('contact.name_error', '請輸入姓名') ?></small>
                </div>
                
                <div class="form-group">
                    <label><?= t('contact.email', '電郵') ?> <span class="required">*</span></label>
                    <input type="email" name="email" id="contactEmail" placeholder="<?= esc(t('contact.email_ph', '請輸入您的電郵地址')) ?>" required>
                    <small style="color:#dc3545; display:none;" id="emailError"><?= t('contact.email_error', '請輸入有效的電郵地址') ?></small>
                </div>
                
                <div class="form-group">
                    <label><?= t('contact.phone', '電話') ?></label>
                    <input type="text" name="phone" id="contactPhone" placeholder="<?= esc(t('contact.phone_ph', '請輸入您的聯絡電話')) ?>">
                </div>
                
                <div class="form-group">
                    <label><?= t('contact.message', '查詢內容') ?> <span class="required">*</span></label>
                    <textarea name="message" id="contactMessage" placeholder="<?= esc(t('contact.message_ph', '請輸入您的查詢內容')) ?>" required></textarea>
                    <small style="color:#dc3545; display:none;" id="messageError"><?= t('contact.message_error', '請輸入查詢內容 (最少10個字)') ?></small>
                </div>
                
                <button type="submit" class="btn-primary" id="submitBtn">
                    <span class="btn-text"><i class="fas fa-paper-plane"></i> <?= t('contact.send', '發送查詢') ?></span>
                    <span class="spinner"></span>
                </button>
            </form>
            
            <div id="formStatus" style="margin-top:15px; display:none;"></div>
        </div>
    </div>
    
    <div class="map-container">
		<?php 
		// ✅ 從後台設定讀取地圖
		$mapEmbed = setting('contact_page_map_embed', '');
		
		if (!empty($mapEmbed) && strpos($mapEmbed, '<iframe') !== false) {
			// 若後台存的是完整 iframe 標籤，直接輸出
			echo $mapEmbed;
		} else {
			// 若後台只存 URL，或沒設定 → 使用預設地圖
			$mapUrl = !empty($mapEmbed) 
				? $mapEmbed 
				: 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3689.458475521663!2d114.1088653!3d22.3740673!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3403f9cc434bee09%3A0x43bc19ccce63921d!2zU3R1ZGlvIE9uZSDkuIDomZ_lt6XkvZzlrqQ!5e0!3m2!1szh-TW!2shk!4v1790176337111!5m2!1szh-TW!2shk';
			?>
			<iframe 
				src="<?= esc($mapUrl) ?>" 
				width="100%" 
				height="400" 
				frameborder="0" 
				style="border:0;" 
				allowfullscreen="" 
				loading="lazy">
			</iframe>
			<?php
		}
		?>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const formStatus = document.getElementById('formStatus');
    
    // 驗證欄位
    function validateField(field, errorId, validator) {
        const value = field.value.trim();
        const errorEl = document.getElementById(errorId);
        if (!validator(value)) {
            errorEl.style.display = 'block';
            field.style.borderColor = '#dc3545';
            return false;
        } else {
            errorEl.style.display = 'none';
            field.style.borderColor = '';
            return true;
        }
    }
    
    // 即時驗證
    document.getElementById('contactName').addEventListener('blur', function() {
        validateField(this, 'nameError', v => v.length >= 2);
    });
    
    document.getElementById('contactEmail').addEventListener('blur', function() {
        validateField(this, 'emailError', v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
    });
    
    document.getElementById('contactMessage').addEventListener('blur', function() {
        validateField(this, 'messageError', v => v.length >= 10);
    });
    
    // 表單提交
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // 驗證所有欄位
        const isValidName = validateField(
            document.getElementById('contactName'),
            'nameError',
            v => v.length >= 2
        );
        const isValidEmail = validateField(
            document.getElementById('contactEmail'),
            'emailError',
            v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)
        );
        const isValidMessage = validateField(
            document.getElementById('contactMessage'),
            'messageError',
            v => v.length >= 10
        );
        
        if (!isValidName || !isValidEmail || !isValidMessage) {
            showToast(<?= json_encode(t('contact.invalid', '請正確填寫所有必填欄位'), JSON_UNESCAPED_UNICODE) ?>, 'error');
            return;
        }
        
        // 顯示加載狀態
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        
        // 獲取 CSRF Token
        const csrfToken = document.querySelector('input[name="csrf_test_name"]');
        
        // 構建 FormData
        const formData = new FormData();
        formData.append('name', document.getElementById('contactName').value.trim());
        formData.append('email', document.getElementById('contactEmail').value.trim());
        formData.append('phone', document.getElementById('contactPhone').value.trim());
        formData.append('message', document.getElementById('contactMessage').value.trim());
        if (csrfToken) {
            formData.append(csrfToken.name, csrfToken.value);
        }
        
        // 發送請求
        fetch('<?= base_url("contact") ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
				'Accept': 'application/json' 
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(<?= json_encode(t('contact.request_failed', '請求失敗，請稍後再試。錯誤: {error}'), JSON_UNESCAPED_UNICODE) ?>.replace('{error}', response.status));
            }
            return response.json();
        })
        .then(data => {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            
            if (data.success) {
                showToast(data.message || <?= json_encode(t('contact.thanks', '感謝您的查詢，我們會盡快回覆！'), JSON_UNESCAPED_UNICODE) ?>, 'success');
                form.reset();
            } else {
                showToast(data.message || <?= json_encode(t('contact.send_failed', '發送失敗，請稍後再試'), JSON_UNESCAPED_UNICODE) ?>, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            showToast(<?= json_encode(t('contact.request_failed', '請求失敗，請稍後再試。錯誤: {error}'), JSON_UNESCAPED_UNICODE) ?>.replace('{error}', error.message), 'error');
        });
    });
    
    // Toast 通知
    function showToast(message, type = 'success') {
        if (window.translateUI) message = window.translateUI(message);
        // 移除舊的 Toast
        const oldToast = document.querySelector('.toast-notification');
        if (oldToast) oldToast.remove();
        
        const icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle'
        };
        
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `
            <i class="${icons[type] || 'fas fa-info-circle'}"></i>
            <span>${message}</span>
            <button class="close-btn" onclick="this.parentElement.remove()">&times;</button>
        `;
        document.body.appendChild(toast);
        
        // 自動關閉
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(40px)';
            toast.style.transition = 'all 0.4s ease';
            setTimeout(() => toast.remove(), 500);
        }, 5000);
    }
    
    // 將 showToast 設為全域，讓 HTML 中的 onclick 可以調用
    window.showToast = showToast;
});
</script>

<?= $this->endSection() ?>