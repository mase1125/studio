<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .login-wrapper {
        max-width: 440px;
        margin: 30px auto;
        background: rgb(255, 248, 235);
        padding: 45px 40px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border-top: 5px solid var(--primary-color);
    }
    
    .login-wrapper .login-icon {
        text-align: center;
        font-size: 50px;
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    .login-wrapper h2 {
        text-align: center;
        color: var(--text-color);
        font-size: 24px;
        margin-bottom: 8px;
    }
    
    .login-wrapper .subtitle {
        text-align: center;
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--text-color);
        font-size: 14px;
    }
    
    .form-group label .required {
        color: #dc3545;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-color);
        border-radius: 6px;
        font-size: 15px;
        transition: var(--transition);
        font-family: inherit;
        letter-spacing: 2px;
    }
    
    .form-group input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(232, 138, 42, 0.1);
    }
    
    .form-group .hint {
        display: block;
        color: #999;
        font-size: 12px;
        margin-top: 4px;
    }
    
    /* ✅ PIN 碼輸入框專用樣式 */
    .form-group input[name="pin"] {
        font-family: 'Courier New', monospace;
        font-size: 18px;
        letter-spacing: 6px;
        text-align: center;
    }
    
    .login-wrapper .btn-login {
        width: 100%;
        padding: 14px;
        font-size: 18px;
        justify-content: center;
        margin-top: 5px;
    }
    
    .login-wrapper .extra-links {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }
    
    .login-wrapper .extra-links a {
        color: var(--text-light);
        text-decoration: none;
        font-size: 14px;
        transition: var(--transition);
    }
    
    .login-wrapper .extra-links a:hover {
        color: var(--primary-color);
    }
    
    .login-wrapper .extra-links .divider {
        color: var(--border-color);
        margin: 0 12px;
    }
    
    .login-wrapper .demo-info {
        background: var(--light-bg);
        padding: 15px 20px;
        border-radius: 6px;
        margin-top: 20px;
        font-size: 13px;
        color: var(--text-light);
        border-left: 3px solid var(--primary-color);
    }
    
    .login-wrapper .demo-info strong {
        color: var(--text-color);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="login-wrapper">
        <div class="login-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
        <h2><?= t('auth.login_heading', '學校相片專區登入') ?></h2>
        <p class="subtitle"><?= t('auth.login_subtitle', '輸入學校提供的帳號及 PIN 碼登入訂購相片') ?></p>
        
        <form action="<?= base_url('auth/login') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label><?= t('auth.account', '帳號') ?> <span class="required">*</span></label>
                <input type="text" name="account" value="<?= old('account') ?>" 
                       placeholder="<?= esc(t('auth.account_ph', '請輸入學校提供的帳號')) ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.pin', 'PIN 碼') ?> <span class="required">*</span></label>
                <input type="password" name="pin" 
                       placeholder="••••••" 
                       inputmode="numeric"
                       pattern="[0-9]{6,8}"
                       minlength="6" 
                       maxlength="8"
                       autocomplete="off"
                       required>
                <span class="hint">
                    <i class="fas fa-info-circle"></i> 
                    <?= t('auth.pin_hint', 'PIN 碼為 {digits}，請參閱學校發出的通告', ['{digits}' => '<strong>' . t('auth.pin_digits', '6-8 位數字') . '</strong>']) ?>
                </span>
            </div>
            
            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-sign-in-alt"></i> <?= t('auth.login_btn', '登入') ?>
            </button>
        </form>
        
        <!--<div class="extra-links">
            <a href="<?= base_url('register') ?>"><?= t('auth.first_time', '首次使用？註冊帳戶') ?></a>
            <span class="divider">|</span>
            <a href="#" onclick="showResetPin()"><?= t('auth.forgot_pin', '忘記 PIN 碼？') ?></a>
        </div>-->
        
        <div class="demo-info">
            <i class="fas fa-info-circle" style="color:var(--primary-color);"></i>
            <strong><?= t('auth.no_account', '尚未收到帳號？') ?></strong>
            <?= t('auth.ask_school', '請聯絡學校或致電 {phone} 查詢', ['{phone}' => '<strong>' . esc(setting_lang('contact_phone', '2385 0522 / 2385 0533')) . '</strong>']) ?>
        </div>
    </div>
</div>

<script>
const authLang = <?= json_encode([
    'promptAccount' => t('auth.prompt_account', "請輸入您的帳號\n（如：STP251001）"),
    'promptPhone' => t('auth.prompt_phone', '請輸入登記的家長電話號碼'),
    'pinReset' => t('auth.pin_reset', "您的 PIN 碼已重設為：{pin}\n\n請使用新 PIN 碼登入"),
    'resetFailed' => t('auth.reset_failed', '重設失敗，請聯絡學校查詢'),
    'systemError' => t('auth.system_error', '系統錯誤，請稍後再試'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
function showResetPin() {
    const account = prompt(authLang.promptAccount);
    if (!account) return;
    
    const phone = prompt(authLang.promptPhone);
    if (!phone) return;
    
    fetch('<?= base_url("auth/reset-pin") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'account=' + encodeURIComponent(account) + 
              '&parent_phone=' + encodeURIComponent(phone) + 
              '&<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            alert(authLang.pinReset.replace('{pin}', res.pin));
        } else {
            alert(res.message || authLang.resetFailed);
        }
    })
    .catch(err => {
        alert(authLang.systemError);
        console.error(err);
    });
}
</script>

<?= $this->endSection() ?>