<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .register-wrapper {
        max-width: 500px;
        margin: 40px auto 60px;
        background: #fff;
        padding: 40px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border-top: 5px solid var(--primary-color);
    }
    
    .register-wrapper .icon {
        text-align: center;
        font-size: 48px;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    
    .register-wrapper h2 {
        text-align: center;
        font-size: 24px;
        margin-bottom: 5px;
    }
    
    .register-wrapper .subtitle {
        text-align: center;
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 25px;
    }
    
    .form-group {
        margin-bottom: 18px;
    }
    
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 4px;
        font-size: 14px;
    }
    
    .form-group label .required {
        color: #dc3545;
    }
    
    .form-group input {
        width: 100%;
        padding: 11px 15px;
        border: 2px solid var(--border-color);
        border-radius: 6px;
        font-size: 15px;
        transition: var(--transition);
        font-family: inherit;
    }
    
    .form-group input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    
    .form-group .hint {
        font-size: 12px;
        color: #999;
        margin-top: 3px;
        display: block;
    }
    
    .form-group .error-text {
        color: #dc3545;
        font-size: 13px;
        margin-top: 3px;
        display: none;
    }
    
    .form-group .error-text.show {
        display: block;
    }
    
    .btn-register {
        width: 100%;
        padding: 14px;
        font-size: 18px;
        justify-content: center;
        margin-top: 5px;
    }
    
    .register-wrapper .extra-links {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }
    
    .register-wrapper .extra-links a {
        color: var(--text-light);
        text-decoration: none;
        font-size: 14px;
        transition: var(--transition);
    }
    
    .register-wrapper .extra-links a:hover {
        color: var(--primary-color);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="register-wrapper">
        <div class="icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h2><?= t('auth.register_title', '家長註冊') ?></h2>
        <p class="subtitle"><?= t('auth.register_sub', '首次使用請填寫以下資料完成註冊') ?></p>
        
        <form action="<?= base_url('register/submit') ?>" method="post" id="register-form">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label><?= t('auth.account_school', '學校提供的帳號') ?> <span class="required">*</span></label>
                <input type="text" name="account" id="account" 
                       placeholder="<?= esc(t('auth.account_ph', '請輸入學校提供的帳號')) ?>" 
                       value="<?= old('account') ?>" required>
                <span class="hint"><?= t('auth.account_format', '格式: 學校簡寫 + 班別 + 學號 (如: STP1A01)') ?></span>
                <span class="error-text" id="account-error"><?= t('auth.account_missing', '帳號不存在，請確認後重新輸入') ?></span>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.pin', 'PIN 碼') ?> <span class="required">*</span></label>
                <input type="password" name="pin_code" placeholder="<?= esc(t('auth.pin_ph', '請輸入學校發出的 4 位數 PIN 碼')) ?>" 
                       maxlength="4" required>
                <span class="hint"><?= t('auth.pin_notice', 'PIN 碼請參閱學校發出的通告') ?></span>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.student_name', '學生姓名') ?> <span class="required">*</span></label>
                <input type="text" name="student_name" placeholder="<?= esc(t('auth.student_ph', '請輸入學生姓名')) ?>" 
                       value="<?= old('student_name') ?>" required>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.parent_name', '家長姓名') ?> <span class="required">*</span></label>
                <input type="text" name="parent_name" placeholder="<?= esc(t('auth.parent_ph', '請輸入家長姓名')) ?>" 
                       value="<?= old('parent_name') ?>" required>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.parent_phone', '家長電話') ?> <span class="required">*</span></label>
                <input type="text" name="parent_phone" placeholder="<?= esc(t('auth.phone_ph', '請輸入聯絡電話')) ?>" 
                       value="<?= old('parent_phone') ?>" required>
            </div>
            
            <div class="form-group">
                <label><?= t('auth.parent_email', '家長電郵') ?> <span class="required">*</span></label>
                <input type="email" name="parent_email" placeholder="<?= esc(t('auth.email_ph', '請輸入電郵地址')) ?>" 
                       value="<?= old('parent_email') ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-register">
                <i class="fas fa-user-check"></i> <?= t('auth.register_btn', '註冊') ?>
            </button>
        </form>
        
        <div class="extra-links">
            <a href="<?= base_url('auth/login') ?>"><?= t('auth.have_account', '已經有帳戶？立即登入') ?></a>
        </div>
    </div>
</div>

<script>
// 帳號即時驗證
let accountCheckTimer;

document.getElementById('account').addEventListener('input', function() {
    const account = this.value.trim();
    const errorEl = document.getElementById('account-error');
    
    if (account.length < 4) {
        errorEl.classList.remove('show');
        return;
    }
    
    clearTimeout(accountCheckTimer);
    accountCheckTimer = setTimeout(function() {
        $.ajax({
            url: '<?= base_url("register/check-account") ?>',
            method: 'POST',
            data: { account: account },
            success: function(res) {
                if (res.success && res.exists) {
                    errorEl.classList.remove('show');
                } else {
                    errorEl.classList.add('show');
                }
            }
        });
    }, 500);
});
</script>

<?= $this->endSection() ?>