<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .payment-wrapper {
        padding: 40px 0 60px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .payment-card {
        background: #fff;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 40px;
        text-align: center;
    }
    
    .payment-card .payment-icon {
        font-size: 64px;
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    .payment-card h2 {
        font-size: 24px;
        margin-bottom: 8px;
    }
    
    .payment-card .subtitle {
        color: var(--text-light);
        margin-bottom: 25px;
        font-size: 14px;
    }
    
    .payment-amount {
        background: var(--light-bg);
        padding: 20px;
        border-radius: var(--radius);
        margin-bottom: 25px;
    }
    
    .payment-amount .label {
        font-size: 14px;
        color: var(--text-light);
    }
    
    .payment-amount .amount {
        font-size: 36px;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .payment-amount .order-no {
        font-size: 14px;
        color: #999;
        margin-top: 5px;
    }
    
    .payment-methods-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        margin: 20px 0 30px;
    }
    
    .payment-method-btn {
        padding: 18px 15px;
        border: 2px solid var(--border-color);
        border-radius: var(--radius);
        background: #fff;
        cursor: pointer;
        transition: var(--transition);
        font-family: inherit;
        font-size: 14px;
    }
    
    .payment-method-btn:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }
    
    .payment-method-btn.selected {
        border-color: var(--primary-color);
        background: var(--light-bg);
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
    }
    
    .payment-method-btn i {
        font-size: 28px;
        display: block;
        margin-bottom: 6px;
        color: var(--text-color);
    }
    
    .payment-method-btn.selected i {
        color: var(--primary-color);
    }
    
    .btn-pay {
        width: 100%;
        padding: 16px;
        font-size: 18px;
        justify-content: center;
    }
    
    .payment-security {
        margin-top: 20px;
        font-size: 13px;
        color: #999;
    }
    
    .payment-security i {
        color: #28a745;
    }
    
    .payment-test-badge {
        display: inline-block;
        background: #ffc107;
        color: #856404;
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        margin-top: 10px;
    }
    
    .loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.9);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }
    
    .loading-overlay.show {
        display: flex;
    }
    
    .loading-overlay .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid var(--border-color);
        border-top-color: var(--primary-color);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    
    .loading-overlay p {
        margin-top: 20px;
        color: var(--text-light);
        font-size: 16px;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    @media (max-width: 480px) {
        .payment-card {
            padding: 25px 20px;
        }
        
        .payment-amount .amount {
            font-size: 28px;
        }
        
        .payment-methods-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container payment-wrapper">
    <div class="payment-card">
        <div class="payment-icon">
            <i class="fas fa-credit-card"></i>
        </div>
        
        <h2><?= t('paypage.title', '付款') ?></h2>
        <p class="subtitle"><?= t('paypage.order', '訂單 #{no}', ['{no}' => esc($order['order_no'])]) ?></p>
        
        <?php if ($test_mode): ?>
        <span class="payment-test-badge">
            <i class="fas fa-flask"></i> <?= t('paypage.test', '測試模式') ?>
        </span>
        <?php endif; ?>
        
        <div class="payment-amount">
            <div class="label"><?= t('paypage.amount', '應付金額') ?></div>
            <div class="amount">$<?= number_format($order['total_amount'], 2) ?></div>
            <div class="order-no"><?= t('paypage.order_no', '訂單編號: {no}', ['{no}' => esc($order['order_no'])]) ?></div>
        </div>
        
        <p style="font-size:14px; color:var(--text-light); margin-bottom:10px;">
            <?= t('paypage.choose', '請選擇付款方式') ?>
        </p>
        
        <div class="payment-methods-grid">
            <button class="payment-method-btn selected" data-method="kpay">
                <i class="fas fa-mobile-alt"></i>
                KPAY
            </button>
            <button class="payment-method-btn" data-method="fps">
                <i class="fas fa-university"></i>
                FPS
            </button>
            <button class="payment-method-btn" data-method="payme">
                <i class="fab fa-paypal"></i>
                PayMe
            </button>
        </div>
        
        <button class="btn btn-primary btn-pay" id="pay-btn">
            <i class="fas fa-lock"></i> <?= t('paypage.confirm', '確認付款 ${amount}', ['{amount}' => number_format($order['total_amount'], 2)]) ?>
        </button>
        
        <div class="payment-security">
            <i class="fas fa-shield-alt"></i> <?= t('paypage.secure', '付款資料經過加密處理，確保安全') ?>
        </div>
        
        <div style="margin-top:15px;">
            <a href="<?= base_url('product/order/' . $order['id']) ?>" style="color:#999; font-size:13px; text-decoration:none;">
                <i class="fas fa-arrow-left"></i> <?= t('paypage.back', '返回訂單詳情') ?>
            </a>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loading-overlay">
    <div class="spinner"></div>
    <p><i class="fas fa-spinner fa-spin"></i> <?= t('paypage.processing', '正在處理付款...') ?></p>
</div>

<script>
const payLang = <?= json_encode([
    'success' => t('paypage.success', '付款成功！訂單已確認。'),
    'failed' => t('paypage.failed', '付款失敗，請稍後再試'),
    'error' => t('paypage.error', '系統錯誤，請稍後再試'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
// ===== CSRF Token =====
var csrfName = '<?= csrf_token() ?>';
var csrfHash = '<?= csrf_hash() ?>';

// ===== 付款功能 =====
let selectedMethod = 'kpay';

document.querySelectorAll('.payment-method-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.payment-method-btn').forEach(b => b.classList.remove('selected'));
        this.classList.add('selected');
        selectedMethod = this.dataset.method;
    });
});

document.getElementById('pay-btn').addEventListener('click', function() {
    const overlay = document.getElementById('loading-overlay');
    overlay.classList.add('show');
    this.disabled = true;
    
    // 準備資料（包含 CSRF Token）
    var data = {
        order_id: <?= $order['id'] ?>,
        payment_method: selectedMethod
    };
    data[csrfName] = csrfHash;
    
    $.ajax({
        url: '<?= base_url("payment/kpay/process") ?>',
        method: 'POST',
        data: data,
        dataType: 'json',
        success: function(res) {
            overlay.classList.remove('show');
            if (res.success) {
                alert(res.message || payLang.success);
                window.location.href = res.redirect_url || '<?= base_url("product/orders") ?>';
            } else {
                alert(res.message || payLang.failed);
                document.getElementById('pay-btn').disabled = false;
            }
        },
        error: function(xhr) {
            overlay.classList.remove('show');
            var msg = payLang.error;
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.message) msg = res.message;
            } catch(e) {}
            alert(msg);
            document.getElementById('pay-btn').disabled = false;
        }
    });
});
</script>

<?= $this->endSection() ?>