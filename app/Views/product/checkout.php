<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* ============================================================
        變量
    ============================================================ */
    :root {
        --checkout-primary: #e88a2a;
        --checkout-primary-dark: #d17a1e;
        --checkout-success: #22c55e;
        --checkout-danger: #ef4444;
        --checkout-gray: #f1f5f9;
        --checkout-gray-dark: #94a3b8;
        --checkout-text: #1e293b;
        --checkout-text-light: #64748b;
        --checkout-shadow: 0 4px 24px rgba(0,0,0,0.06);
        --checkout-radius: 16px;
        --checkout-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .checkout-wrapper {
        padding: 40px 0 80px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .checkout-warning {
        margin-bottom: 18px;
        padding: 12px 18px;
        border: 1px solid #fcd34d;
        background: #fffbeb;
        color: #92400e;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .checkout-wrapper .page-header {
        margin-bottom: 32px;
    }

    .checkout-wrapper .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--checkout-text);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .checkout-wrapper .page-header h2 .badge-step {
        font-size: 14px;
        font-weight: 500;
        background: var(--checkout-primary);
        color: #fff;
        padding: 2px 14px;
        border-radius: 20px;
        margin-left: 8px;
    }

    .checkout-wrapper .page-header .breadcrumb {
        background: none;
        padding: 0;
        margin: 8px 0 0;
        font-size: 14px;
        color: var(--checkout-text-light);
    }

    .checkout-wrapper .page-header .breadcrumb a {
        color: var(--checkout-primary);
        text-decoration: none;
    }

    .checkout-wrapper .page-header .breadcrumb a:hover {
        text-decoration: underline;
    }

    .checkout-wrapper .page-header .breadcrumb .separator {
        margin: 0 8px;
        color: #d1d5db;
    }

    /* ============================================================
        Grid 佈局
    ============================================================ */
    .checkout-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 30px;
        align-items: start;
    }

    /* ============================================================
        卡片通用
    ============================================================ */
    .checkout-card {
        background: #fff;
        border-radius: var(--checkout-radius);
        box-shadow: var(--checkout-shadow);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        transition: var(--checkout-transition);
    }

    .checkout-card:hover {
        box-shadow: 0 8px 40px rgba(0,0,0,0.08);
    }

    .checkout-card .card-header {
        padding: 20px 24px 16px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .checkout-card .card-header .icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: #fef3c7;
        color: var(--checkout-primary);
        flex-shrink: 0;
    }

    .checkout-card .card-header .title {
        font-size: 17px;
        font-weight: 600;
        color: var(--checkout-text);
        margin: 0;
    }

    .checkout-card .card-header .subtitle {
        font-size: 13px;
        color: var(--checkout-text-light);
        font-weight: 400;
        margin-left: 4px;
    }

    .checkout-card .card-body {
        padding: 20px 24px 24px;
    }

    /* ============================================================
        左側 - 訂單摘要
    ============================================================ */
    .order-summary .student-badge {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 10px;
        margin-bottom: 18px;
        border: 1px solid #eef2f6;
    }

    .order-summary .student-badge .avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--checkout-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        flex-shrink: 0;
    }

    .order-summary .student-badge .info {
        flex: 1;
    }

    .order-summary .student-badge .info .name {
        font-weight: 600;
        color: var(--checkout-text);
        font-size: 15px;
    }

    .order-summary .student-badge .info .details {
        font-size: 13px;
        color: var(--checkout-text-light);
        margin-top: 1px;
    }

    .order-summary .student-badge .info .details i {
        margin: 0 4px 0 12px;
        font-size: 11px;
    }

    .order-summary .student-badge .info .details i:first-child {
        margin-left: 0;
    }

    /* 訂單項目列表 */
    .order-items {
        margin-bottom: 16px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item .item-thumb {
        width: 52px;
        height: 52px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #f1f5f9;
        flex-shrink: 0;
        background: #f8fafc;
    }

    .order-item .pkg-fee-icon {
        width: 52px;
        height: 52px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0e0;
        color: #f26522;
        font-size: 20px;
        flex-shrink: 0;
    }

    .order-item .package-badge {
        display: inline-block;
        background: #fff0e0;
        color: #f26522;
        font-size: 11px;
        padding: 0 8px;
        border-radius: 10px;
        margin-left: 6px;
    }

    .order-item .item-info {
        flex: 1;
        min-width: 0;
    }

    .order-item .item-info .item-name {
        font-weight: 500;
        color: var(--checkout-text);
        font-size: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .order-item .item-info .item-spec {
        font-size: 13px;
        color: var(--checkout-text-light);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 1px;
    }

    .order-item .item-info .item-spec .badge-qty {
        background: #f1f5f9;
        padding: 0 10px;
        border-radius: 12px;
        font-size: 12px;
        color: var(--checkout-text-light);
    }

    .order-item .item-price {
        font-weight: 600;
        color: var(--checkout-text);
        font-size: 15px;
        white-space: nowrap;
    }

    /* 總計 */
    .order-total {
        padding-top: 16px;
        border-top: 2px solid #f1f5f9;
        margin-top: 4px;
    }

    .order-total .total-row {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        font-size: 14px;
        color: var(--checkout-text-light);
    }

    .order-total .total-row.grand {
        font-size: 20px;
        font-weight: 700;
        color: var(--checkout-text);
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        margin-top: 8px;
    }

    .order-total .total-row.grand .amount {
        color: var(--checkout-primary);
    }

    /* ============================================================
        郵寄選項
    ============================================================ */
    .shipping-section {
        margin-bottom: 18px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8fafc 0%, #fff7ed 100%);
    }

    .shipping-section-head {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
    }

    .shipping-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ffedd5;
        color: #ea580c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        font-size: 15px;
    }

    .shipping-title {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: var(--checkout-text);
        line-height: 1.35;
        margin: 0;
        cursor: pointer;
    }

    .shipping-hint {
        margin: 2px 0 0;
        font-size: 12px;
        color: var(--checkout-text-light);
        line-height: 1.5;
    }

    .shipping-section select.shipping-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
        color: var(--checkout-text);
    }

    /* nice-select 會將原生 select 隱藏並產生自訂下拉，這裡統一外觀 */
    .shipping-section .nice-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 42px 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        color: var(--checkout-text);
        font-size: 14px;
        font-weight: 500;
        line-height: 1.4;
        display: flex;
        align-items: center;
        float: none;
        white-space: normal;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .shipping-section .nice-select:hover,
    .shipping-section .nice-select.open,
    .shipping-section .nice-select:focus {
        border-color: var(--checkout-primary);
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.12);
    }

    .shipping-section .nice-select::after {
        right: 17px;
        top: 50%;
        margin-top: -5px;
        height: 8px;
        width: 8px;
        border-color: #64748b;
    }

    .shipping-section .nice-select.open::after {
        border-color: var(--checkout-primary);
    }

    .shipping-section .nice-select .current {
        color: var(--checkout-text);
        font-weight: 500;
        white-space: normal;
        overflow: visible;
    }

    .shipping-section .nice-select .list {
        left: 0;
        right: auto;
        width: 100%;
        min-width: 100%;
        margin-top: 6px;
        padding: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        max-height: 260px;
        overflow-y: auto;
        z-index: 30;
    }

    .shipping-section .nice-select .option {
        padding: 9px 10px;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.45;
        min-height: 0;
        white-space: normal;
        color: #334155;
    }

    .shipping-section .nice-select .option:hover,
    .shipping-section .nice-select .option.focus,
    .shipping-section .nice-select .option.selected.focus {
        background: #fff7ed;
        color: #c2410c;
    }

    .shipping-address-fields {
        display: none;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px dashed #dbe3ec;
    }

    .shipping-field-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 12px;
    }

    .shipping-field label {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .shipping-field .required {
        color: #dc2626;
    }

    .shipping-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        color: var(--checkout-text);
        font-size: 14px;
        line-height: 1.4;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .shipping-input:focus {
        outline: none;
        border-color: var(--checkout-primary);
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.12);
    }

    .shipping-field textarea.shipping-input {
        min-height: 76px;
        resize: vertical;
    }

    /* ============================================================
        聯絡電話（所有付款方式通用）
    ============================================================ */
    .contact-section {
        margin-bottom: 18px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
    }

    .contact-section .shipping-icon {
        background: #dbeafe;
        color: #2563eb;
    }

    /* ============================================================
        右側 - 付款方式
    ============================================================ */
    .payment-section .payment-info {
        background: #fef3c7;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .payment-section .payment-info i {
        font-size: 16px;
        margin-top: 1px;
        color: #d97706;
        flex-shrink: 0;
    }

    /* 付款方式選項 */
    .payment-methods {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 20px;
    }

    .payment-method {
        position: relative;
        cursor: pointer;
    }

    .payment-method input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .payment-method .method-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        transition: var(--checkout-transition);
        background: #fff;
        gap: 6px;
        min-height: 80px;
    }

    .payment-method input:checked + .method-label {
        border-color: var(--checkout-primary);
        background: #fffcf7;
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.08);
    }

    .payment-method .method-label .icon-wrap {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: #f1f5f9;
        color: var(--checkout-text-light);
        transition: var(--checkout-transition);
    }

    .payment-method input:checked + .method-label .icon-wrap {
        background: #fef3c7;
        color: var(--checkout-primary);
    }

    .payment-method .method-label .method-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--checkout-text);
    }

    .payment-method .method-label .method-desc {
        font-size: 11px;
        color: var(--checkout-text-light);
        text-align: center;
    }

    .payment-method .method-label .check-mark {
        display: none;
        position: absolute;
        top: -8px;
        right: -8px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--checkout-primary);
        color: #fff;
        font-size: 12px;
        align-items: center;
        justify-content: center;
    }

    .payment-method input:checked + .method-label .check-mark {
        display: flex;
    }

    .payment-method .method-label .check-mark {
        display: none;
        position: absolute;
        top: -8px;
        right: -8px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--checkout-primary);
        color: #fff;
        font-size: 12px;
        align-items: center;
        justify-content: center;
    }

    .payment-method input:checked + .method-label .check-mark {
        display: flex;
    }

    .payment-method .method-label .school-badge {
        font-size: 10px;
        background: #dbeafe;
        color: #1e40af;
        padding: 1px 10px;
        border-radius: 10px;
        font-weight: 600;
        margin-top: 2px;
    }

    .payment-method input:checked + .method-label .school-badge {
        background: #fef3c7;
        color: #92400e;
    }

    /* ============================================================
        按鈕
    ============================================================ */
    .btn-checkout {
        width: 100%;
        padding: 16px 24px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: var(--checkout-transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: var(--checkout-primary);
        color: #fff;
    }

    .btn-checkout:hover {
        background: var(--checkout-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(232, 138, 42, 0.35);
    }

    .btn-checkout:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .btn-checkout:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }

    .btn-checkout i {
        font-size: 18px;
    }

    .btn-checkout .lock-icon {
        background: rgba(255,255,255,0.2);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-checkout.school-payment {
        background: #22c55e;
    }

    .btn-checkout.school-payment:hover {
        background: #16a34a;
        box-shadow: 0 8px 30px rgba(34, 197, 94, 0.35);
    }

    /* 返回按鈕 */
    .checkout-actions {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: transparent;
        color: var(--checkout-text-light);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: var(--checkout-transition);
        text-decoration: none;
        flex: 1;
        justify-content: center;
    }

    .btn-back:hover {
        border-color: var(--checkout-text-light);
        color: var(--checkout-text);
        background: #f8fafc;
    }

    /* ============================================================
        安全提示
    ============================================================ */
    .security-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 16px;
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #eef2f6;
        font-size: 12px;
        color: var(--checkout-text-light);
        flex-wrap: wrap;
    }

    .security-badge i {
        font-size: 16px;
        color: var(--checkout-primary);
    }

    .security-badge .divider {
        width: 1px;
        height: 20px;
        background: #e2e8f0;
    }

    /* ============================================================
        響應式
    ============================================================ */
    @media (max-width: 1024px) {
        .checkout-grid {
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }
    }

    @media (max-width: 768px) {
        .checkout-wrapper {
            padding: 20px 0 40px;
        }

        .checkout-wrapper .page-header h2 {
            font-size: 22px;
            flex-wrap: wrap;
        }

        .checkout-wrapper .page-header h2 .badge-step {
            font-size: 12px;
        }

        .checkout-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .checkout-card .card-body {
            padding: 16px 18px 20px;
        }

        .checkout-card .card-header {
            padding: 16px 18px 12px;
        }

        .payment-methods {
            grid-template-columns: 1fr 1fr;
        }

        .order-item .item-thumb {
            width: 44px;
            height: 44px;
        }

        .order-total .total-row.grand {
            font-size: 18px;
        }

        .btn-checkout {
            font-size: 15px;
            padding: 14px 20px;
        }

        .security-badge {
            flex-direction: column;
            gap: 8px;
        }

        .security-badge .divider {
            width: 60px;
            height: 1px;
        }
    }

    @media (max-width: 480px) {
        .checkout-wrapper .page-header h2 {
            font-size: 18px;
        }

        .payment-methods {
            grid-template-columns: 1fr;
        }

        .payment-method .method-label {
            flex-direction: row;
            gap: 12px;
            min-height: 56px;
            padding: 10px 14px;
        }

        .payment-method .method-label .icon-wrap {
            width: 32px;
            height: 32px;
            font-size: 16px;
        }

        .payment-method .method-label .method-desc {
            display: none;
        }

        .shipping-field-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .shipping-field-grid .shipping-field + .shipping-field {
            margin-top: 12px;
        }

        .order-summary .student-badge {
            flex-direction: column;
            text-align: center;
            gap: 8px;
        }

        .order-summary .student-badge .info .details i {
            margin: 0 2px;
        }

        .checkout-actions {
            flex-direction: column;
        }

        .btn-back {
            flex: none;
            width: 100%;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container checkout-wrapper">
    <!-- ============================================================
        頁面標題
    ============================================================ -->
    <div class="page-header">
        <h2>
            <i class="fas fa-shopping-cart" style="color:var(--checkout-primary);"></i>
            <?= t('checkout.title', '結帳確認') ?>
            <span class="badge-step">Step 3 of 3</span>
        </h2>
        <div class="breadcrumb">
            <a href="<?= base_url('product') ?>"><?= t('catalog.shop', '選購相片') ?></a>
            <span class="separator">›</span>
            <a href="<?= base_url('product/cart') ?>"><?= t('nav.cart', '購物車') ?></a>
            <span class="separator">›</span>
            <span style="color:var(--checkout-text); font-weight:500;"><?= t('checkout.confirm', '確認訂單') ?></span>
        </div>
    </div>

    <div class="checkout-grid">
        <!-- ============================================================
            左側：訂單摘要
        ============================================================ -->
        <div class="checkout-card order-summary">
            <div class="card-header">
                <div class="icon"><i class="fas fa-receipt"></i></div>
                <div>
                    <div class="title"><?= t('checkout.summary', '訂單摘要') ?></div>
                    <span class="subtitle"><?= t('checkout.check', '請確認訂單內容無誤') ?></span>
                </div>
                <span style="margin-left:auto; font-size:13px; color:var(--checkout-text-light);">
                    <?= t('checkout.item_count', '{count} 項商品', ['{count}' => (string) ($cart_count ?? cart_item_count())]) ?>
                </span>
            </div>
            <div class="card-body">
                <!-- 學生資訊 -->
                <?php if (!empty($package_progress)): ?>
                <div style="margin-bottom:18px;">
                    <?= view('product/_package_progress', ['package_progress' => $package_progress]) ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($checkout_blocked)): ?>
                <div class="checkout-warning">
                    <i class="fas fa-exclamation-triangle"></i> <?= esc($checkout_block_message ?? '') ?>
                    <a href="<?= base_url('product') ?>" style="color:#92400e; text-decoration:underline; margin-left:8px;">
                        <?= t('package.continue_shopping', '繼續選購') ?>
                    </a>
                </div>
                <?php endif; ?>
                <div class="student-badge">
                    <div class="avatar">
                        <?= mb_substr($student_name ?? session()->get('student_name') ?? 'U', 0, 1, 'UTF-8') ?>
                    </div>
                    <div class="info">
                        <div class="name"><?= $student_name ?? session()->get('student_name') ?></div>
                        <div class="details">
                            <i class="fas fa-users"></i> <?= session()->get('class_name') ?>
                            <i class="fas fa-school"></i> <?= session()->get('school_name') ?>
                        </div>
                    </div>
                </div>

                <!-- 訂單項目 -->
                <div class="order-items">
                    <?php foreach ($cart as $item): ?>
                    <?php if (!empty($item['is_package_fee'])): ?>
                    <div class="order-item package-fee-row">
                        <div class="pkg-fee-icon"><i class="fas fa-tag"></i></div>
                        <div class="item-info">
                            <div class="item-name">
                                <?= t('cart.package_price_row', '套餐費用（{name}）', ['{name}' => esc($item['package_name'] ?? $item['photo_title'] ?? t('cart.package', '套餐'))]) ?>
                            </div>
                            <div class="item-spec">
                                <?= t('orders.package_fee', '套餐費用') ?>
                                <span class="badge-qty">x 1</span>
                            </div>
                        </div>
                        <div class="item-price">$<?= number_format((float) $item['subtotal'], 2) ?></div>
                    </div>
                    <?php else: ?>
                    <div class="order-item">
                        <img src="<?= base_url('uploads/photos/thumb_' . ($item['photo_filename'] ?? '')) ?>" 
                             alt="<?= $item['photo_title'] ?? $item['photo_no'] ?>"
                             class="item-thumb"
                             onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                        <div class="item-info">
                            <div class="item-name">
                                <?= $item['photo_title'] ?? $item['photo_no'] ?>
                                <?php if (!empty($item['is_package'])): ?>
                                <span class="package-badge"><?= esc($item['package_name'] ?? t('cart.package', '套餐')) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="item-spec">
                                <?= esc(spec_label($item['spec_name'])) ?>
                                <?php if (!empty($item['is_package'])): ?>
                                    <span style="display:inline-block; margin-left:6px; padding:1px 8px; border-radius:20px; background:<?= !empty($item['is_covered']) ? '#dcfce7' : '#ffedd5' ?>; color:<?= !empty($item['is_covered']) ? '#166534' : '#9a3412' ?>; font-size:11px;">
                                        <?php if (!empty($item['is_covered'])): ?>
                                            <?= t('cart.package_covered', '已由套餐價涵蓋') ?>
                                        <?php elseif (empty($item['package_complete'])): ?>
                                            <?= t('cart.package_incomplete', '尚未選足，暫時無法結帳。請再選相片完成套餐，或從購物車移除這些套餐相片。') ?>
                                        <?php else: ?>
                                            <?= t('cart.package_extra', '超出套餐張數，按單張計價') ?>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>
                                <span class="badge-qty">x <?= (int) $item['quantity'] ?></span>
                            </div>
                        </div>
                        <div class="item-price">$<?= number_format((float) $item['subtotal'], 2) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <!-- 總計 -->
                <div class="order-total">
                    <div class="total-row">
                        <span><?= t('orders.subtotal', '小計') ?></span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="total-row" id="shippingFeeRow" style="display:none;">
                        <span><?= t('orders.shipping_fee', '運費') ?></span>
                        <span id="shippingFeeAmount">$0.00</span>
                    </div>
                    <div class="total-row grand">
                        <span><?= t('orders.grand', '總計') ?></span>
                        <span class="amount" data-base="<?= number_format($total, 2, '.', '') ?>">$<?= number_format($total, 2) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
            右側：付款方式
        ============================================================ -->
        <div class="checkout-card payment-section">
            <div class="card-header">
                <div class="icon" style="background:#dbeafe; color:#2563eb;"><i class="fas fa-credit-card"></i></div>
                <div>
                    <div class="title"><?= t('checkout.payment', '付款方式') ?></div>
                    <span class="subtitle"><?= t('checkout.choose', '選擇您偏好的付款方式') ?></span>
                </div>
            </div>
            <div class="card-body">
                <!-- 提示 -->
                <div class="payment-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong><?= t('checkout.choose_strong', '選擇付款方式') ?></strong>
                    </div>
                </div>

                <form id="checkout-form" action="<?= base_url('product/process-order') ?>" method="post">
                    <?= csrf_field() ?>

                    <?php if (!empty($shipping_options)): ?>
                    <!-- 郵寄選項 -->
                    <div class="shipping-section">
                        <div class="shipping-section-head">
                            <span class="shipping-icon"><i class="fas fa-truck"></i></span>
                            <div>
                                <label for="shippingOption" class="shipping-title">
                                    <?= t('checkout.shipping', '郵寄選項') ?>
                                </label>
                                <p class="shipping-hint">
                                    <?= t('checkout.shipping_hint', '如需郵寄，請選擇順豐選項並填寫收件資料') ?>
                                </p>
                            </div>
                        </div>

                        <select name="shipping_option_id" id="shippingOption" class="shipping-select">
                            <option value=""><?= t('checkout.shipping_none', '不選（不需要郵寄）') ?></option>
                            <?php foreach ($shipping_options as $option): ?>
                                <option value="<?= (int) $option['id'] ?>"
                                        data-price="<?= (float) $option['price'] ?>"
                                        <?= (string) old('shipping_option_id') === (string) $option['id'] ? 'selected' : '' ?>>
                                    <?= esc($option['name']) ?><?= (float) $option['price'] > 0 ? ' (+HK$' . number_format((float) $option['price'], 2) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div id="shippingAddressFields" class="shipping-address-fields">
                            <div class="shipping-field-grid">
                                <div class="shipping-field">
                                    <label for="shipName">
                                        <?= t('checkout.ship_name', '收件人') ?> <span class="required">*</span>
                                    </label>
                                    <input type="text" name="ship_name" id="shipName" class="shipping-input"
                                           maxlength="80" value="<?= esc(old('ship_name')) ?>">
                                </div>
                                <div class="shipping-field">
                                    <label for="shipPhone">
                                        <?= t('checkout.ship_phone', '聯絡電話') ?> <span class="required">*</span>
                                    </label>
                                    <input type="tel" name="ship_phone" id="shipPhone" class="shipping-input"
                                           maxlength="40" value="<?= esc(old('ship_phone')) ?>">
                                </div>
                            </div>
                            <div class="shipping-field">
                                <label for="shipAddress">
                                    <?= t('checkout.ship_address', '郵寄地址') ?> <span class="required">*</span>
                                </label>
                                <textarea name="ship_address" id="shipAddress" class="shipping-input"
                                          rows="2" maxlength="255"><?= esc(old('ship_address')) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 聯絡電話（所有付款方式通用） -->
                    <div class="contact-section">
                        <div class="shipping-section-head">
                            <span class="shipping-icon"><i class="fas fa-phone"></i></span>
                            <div>
                                <label for="contactPhone" class="shipping-title">
                                    <?= t('checkout.contact_phone', '聯絡電話') ?> <span class="required" style="color:#dc2626;">*</span>
                                </label>
                                <p class="shipping-hint">
                                    <?= t('checkout.contact_phone_hint', '請填寫可聯絡到家長／監護人的電話號碼') ?>
                                </p>
                            </div>
                        </div>
                        <div class="shipping-field">
                            <input type="tel" name="contact_phone" id="contactPhone" class="shipping-input"
                                   maxlength="40" required value="<?= esc(old('contact_phone')) ?>"
                                   placeholder="<?= esc(t('checkout.contact_phone_placeholder', '例如：9123 4567')) ?>">
                        </div>
                    </div>

                    <!-- 付款方式選項 -->
                    <div class="payment-methods">
					<?php if (empty($payment_methods)): ?>
						<div style="grid-column:1/-1; padding:20px; text-align:center; color:#dc2626; background:#fee2e2; border-radius:10px;">
							<i class="fas fa-exclamation-triangle"></i>
							<?= t('checkout.none', '此學校尚未開放任何付款方式，請聯絡學校查詢') ?>
						</div>
					<?php else: ?>
						<?php foreach ($payment_methods as $method => $label): ?>
						<label class="payment-method">
							<input type="radio" name="payment_method" value="<?= esc($method) ?>" 
								   <?= $method === $default_payment ? 'checked' : '' ?>>
							<span class="method-label">
								<span class="check-mark"><i class="fas fa-check"></i></span>
								<span class="icon-wrap">
									<?php if ($method === 'kpay'): ?>
										<i class="fas fa-mobile-alt"></i>
									<?php elseif ($method === 'school'): ?>
										<i class="fas fa-school"></i>
									<?php endif; ?>
								</span>
								<span class="method-name"><?= esc(t($method === 'school' ? 'pay.school_full' : 'pay.' . $method, $label)) ?></span>
								<span class="method-desc">
									<?php if ($method === 'kpay'): ?>
										<?= trim((string) setting_fresh('kpay_credit_card_enabled', '0')) === '1' ? t('pay.instant', '即時網上付款') : t('pay.fps_methods', '支援FPS, ALIPAY HK, PAYME') ?>
									<?php elseif ($method === 'school'): ?>
										<?= t('pay.school_handles', '學校統一處理') ?>
									<?php endif; ?>
								</span>
								<?php if ($method === 'school'): ?>
								<span class="school-badge">📋 <?= t('pay.no_online', '無需網上付款') ?></span>
								<?php endif; ?>
							</span>
						</label>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

                    <!-- 提交按鈕 -->
                    <button type="submit" class="btn-checkout" id="checkoutBtn"
                            <?= !empty($checkout_blocked) ? 'disabled title="' . esc($checkout_block_message ?? '') . '"' : '' ?>>
                        <span class="lock-icon"><i class="fas fa-lock"></i></span>
                        <span id="btnText"><?= t('checkout.confirm', '確認訂單') ?></span>
                        <i class="fas fa-arrow-right" id="btnArrow"></i>
                    </button>
                </form>

                <!-- 返回按鈕 -->
                <div class="checkout-actions">
                    <a href="<?= base_url('product/cart') ?>" class="btn-back">
                        <i class="fas fa-arrow-left"></i> <?= t('checkout.back', '返回購物車') ?>
                    </a>
                </div>

                <!-- 安全提示 -->
                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span><?= t('checkout.secure', '安全加密連線') ?></span>
                    <span class="divider"></span>
                    <i class="fas fa-credit-card"></i>
                    <span><?= t('checkout.many', '支援多種付款方式') ?></span>
                    <span class="divider"></span>
                    <i class="fas fa-clock"></i>
                    <span><?= t('checkout.instant_order', '即時確認訂單') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const checkoutLang = <?= json_encode([
    'schoolBtn' => t('checkout.school_btn', '確認訂單 (學校收費)'),
    'payBtn' => t('checkout.pay_btn', '確認訂單並付款'),
    'schoolConfirm' => t('checkout.school_confirm', "您選擇「學校收費」，訂單將由學校統一處理收費。\n確認提交訂單嗎？"),
    'processing' => t('checkout.processing', '處理中...'),
    'checkoutBlocked' => !empty($checkout_blocked),
    'checkoutBlockMessage' => (string) ($checkout_block_message ?? ''),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('checkoutBtn');
    const btnText = document.getElementById('btnText');
    const btnArrow = document.getElementById('btnArrow');

    // ============================================================
    // 郵寄選項 - 選了才顯示地址，並更新總額
    // ============================================================
    const shippingSelect = document.getElementById('shippingOption');
    const shippingFields = document.getElementById('shippingAddressFields');
    const shippingInputs = ['shipName', 'shipPhone', 'shipAddress']
        .map(id => document.getElementById(id))
        .filter(Boolean);
    const grandAmount = document.querySelector('.order-total .grand .amount');
    const baseTotal = grandAmount ? parseFloat(grandAmount.dataset.base || '0') : 0;
    const shippingFeeRow = document.getElementById('shippingFeeRow');
    const shippingFeeAmount = document.getElementById('shippingFeeAmount');

    function updateShippingUI() {
        if (!shippingSelect) {
            return;
        }

        const selected = shippingSelect.options[shippingSelect.selectedIndex];
        const fee = parseFloat(selected?.dataset.price || '0') || 0;
        const hasShipping = shippingSelect.value !== '';

        if (shippingFields) {
            shippingFields.style.display = hasShipping ? 'block' : 'none';
        }
        shippingInputs.forEach(function(input) {
            input.required = hasShipping;
        });

        if (grandAmount) {
            grandAmount.textContent = '$' + (baseTotal + fee).toFixed(2);
        }
        if (shippingFeeRow) {
            shippingFeeRow.style.display = fee > 0 ? '' : 'none';
        }
        if (shippingFeeAmount) {
            shippingFeeAmount.textContent = '$' + fee.toFixed(2);
        }
    }

    // nice-select 用 jQuery trigger('change')，原生 addEventListener 收不到，
    // 所以優先使用 jQuery 綁定，確保揀選後地址欄即時顯示。
    if (shippingSelect) {
        if (window.jQuery) {
            window.jQuery(shippingSelect).on('change', updateShippingUI);
        } else {
            shippingSelect.addEventListener('change', updateShippingUI);
        }
    }
    updateShippingUI();

    // ============================================================
    // 付款方式切換 - 更新按鈕文字
    // ============================================================
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const isSchool = this.value === 'school';
            const btn = document.getElementById('checkoutBtn');
            const text = document.getElementById('btnText');
            
            if (isSchool) {
                btn.classList.add('school-payment');
                text.textContent = checkoutLang.schoolBtn;
            } else {
                btn.classList.remove('school-payment');
                text.textContent = checkoutLang.payBtn;
            }
        });
    });

    // ============================================================
    // 表單提交
    // ============================================================
    form?.addEventListener('submit', function(e) {
        if (checkoutLang.checkoutBlocked) {
            e.preventDefault();
            alert(checkoutLang.checkoutBlockMessage || '<?= esc(t('cart.checkout_blocked_title', '套餐尚未選足，暫時無法結帳')) ?>');
            return false;
        }

        const selected = document.querySelector('input[name="payment_method"]:checked');
        const isSchool = selected && selected.value === 'school';
        
        // 確認提示
        if (isSchool) {
            if (!confirm(checkoutLang.schoolConfirm)) {
                e.preventDefault();
                return false;
            }
        }

        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        btnText.textContent = checkoutLang.processing;
        btnArrow.className = 'fas fa-spinner fa-spin';
    });

    // ============================================================
    // 初始化按鈕狀態
    // ============================================================
    const defaultChecked = document.querySelector('input[name="payment_method"]:checked');
    if (defaultChecked && defaultChecked.value === 'school') {
        document.getElementById('checkoutBtn').classList.add('school-payment');
        document.getElementById('btnText').textContent = checkoutLang.schoolBtn;
    }

    console.log('✅ 結帳頁面已初始化');
});
</script>
<?= $this->endSection() ?>