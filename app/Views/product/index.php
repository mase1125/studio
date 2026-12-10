<?= $this->extend('layout/header') ?>
<?php helper('photo'); ?>
<?= $this->section('styles') ?>
<style>
    /* ============================================================
       變量
    ============================================================ */
    :root {
        --product-primary: #f26522;
        --product-primary-dark: #d24f11;
        --product-secondary: #0e2c53;
        --product-success: #28a745;
        --product-warning: #ffc107;
        --product-danger: #dc3545;
        --product-text: #1a1a2e;
        --product-text-light: #64748b;
        --product-border: #eef2f6;
        --product-bg: #f8fafc;
        --product-radius: 16px;
        --product-shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
        --product-shadow-md: 0 4px 16px rgba(0,0,0,0.08);
        --product-shadow-lg: 0 8px 32px rgba(0,0,0,0.12);
        --product-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ============================================================
       訂購時間提示
    ============================================================ */
    .order-time-banner {
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        animation: slideDown 0.4s ease;
    }
    .order-time-banner.closed {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border-left: 5px solid #dc2626;
    }
    .order-time-banner.urgent {
        background: linear-gradient(135deg, #fff3cd, #fde68a);
        border-left: 5px solid #f59e0b;
        animation: pulse-border 2s infinite;
    }
    .order-time-banner.normal {
        background: linear-gradient(135deg, #e7f5ff, #d0ebff);
        border-left: 5px solid #339af0;
    }
    .order-time-banner .banner-icon {
        font-size: 32px;
        flex-shrink: 0;
    }
    .order-time-banner.closed .banner-icon { color: #dc2626; }
    .order-time-banner.urgent .banner-icon { color: #d97706; }
    .order-time-banner.normal .banner-icon { color: #1971c2; }
    .order-time-banner .banner-content {
        flex: 1;
        min-width: 200px;
    }
    .order-time-banner .banner-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .order-time-banner.closed .banner-title { color: #991b1b; }
    .order-time-banner.urgent .banner-title { color: #92400e; }
    .order-time-banner.normal .banner-title { color: #1e40af; }
    .order-time-banner .banner-desc {
        font-size: 13px;
        opacity: 0.85;
    }
    .order-time-banner.closed .banner-desc { color: #991b1b; }
    .order-time-banner.urgent .banner-desc { color: #92400e; }
    .order-time-banner.normal .banner-desc { color: #1e40af; }
    .order-time-banner .banner-countdown {
        display: flex;
        gap: 12px;
        flex-shrink: 0;
    }
    .order-time-banner .countdown-item {
        text-align: center;
        background: rgba(255,255,255,0.7);
        padding: 8px 16px;
        border-radius: 10px;
        min-width: 60px;
    }
    .order-time-banner .countdown-item .num {
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
        display: block;
    }
    .order-time-banner .countdown-item .label {
        font-size: 11px;
        opacity: 0.7;
        margin-top: 2px;
    }
    @keyframes pulse-border {
        0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.3); }
        50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ============================================================
       頁面標題
    ============================================================ */
    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 0 0 24px;
        margin-bottom: 24px;
        border-bottom: 2px solid var(--product-border);
    }
    .product-header .title-group h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--product-text);
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .product-header .title-group h2 .icon {
        font-size: 32px;
    }
    .product-header .title-group .welcome {
        color: var(--product-text-light);
        font-size: 14px;
        margin: 0;
    }
    .product-header .title-group .welcome strong {
        color: var(--product-primary);
        font-weight: 600;
    }
    .product-header .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .product-header .btn-cart {
        background: linear-gradient(135deg, var(--product-primary), var(--product-primary-dark));
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--product-transition);
        box-shadow: 0 4px 12px rgba(242, 101, 34, 0.3);
        text-decoration: none;
    }
    .product-header .btn-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(242, 101, 34, 0.4);
        color: #fff;
    }
    .product-header .btn-cart .cart-count-badge {
        background: rgba(255,255,255,0.25);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    /* ============================================================
       套餐狀態
    ============================================================ */
    .package-banner {
        background: linear-gradient(135deg, #fff8f0, #fff0e0);
        border: 1px solid #fde8d8;
        border-radius: 14px;
        padding: 16px 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        transition: var(--product-transition);
    }
    .package-banner:hover {
        box-shadow: 0 4px 16px rgba(242, 101, 34, 0.1);
    }
    .package-banner.complete {
        background: linear-gradient(135deg, #e8f5e9, #d4edda);
        border-color: #c8e6c9;
    }
    .package-banner .pkg-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .package-banner .pkg-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(242, 101, 34, 0.15);
        flex-shrink: 0;
    }
    .package-banner .pkg-info .pkg-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--product-text);
        margin-bottom: 3px;
    }
    .package-banner .pkg-info .pkg-desc {
        font-size: 13px;
        color: var(--product-text-light);
    }
    .package-banner .pkg-info .pkg-desc strong {
        color: var(--product-primary);
    }
    .package-banner .pkg-progress {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .package-banner .pkg-progress-track {
        width: 120px;
        height: 8px;
        background: rgba(242, 101, 34, 0.15);
        border-radius: 4px;
        overflow: hidden;
    }
    .package-banner .pkg-progress-fill {
        height: 100%;
        background: var(--product-primary);
        border-radius: 4px;
        transition: width 0.6s ease;
    }
    .package-banner.complete .pkg-progress-fill {
        background: var(--product-success);
    }
    .package-banner .pkg-progress-text {
        font-size: 13px;
        font-weight: 600;
        color: var(--product-text);
        white-space: nowrap;
    }
    .package-banner .pkg-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .package-banner .btn-pkg {
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--product-transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .package-banner .btn-pkg-primary {
        background: var(--product-primary);
        color: #fff;
    }
    .package-banner .btn-pkg-primary:hover {
        background: var(--product-primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(242, 101, 34, 0.3);
        color: #fff;
    }
    .package-banner .btn-pkg-outline {
        background: transparent;
        color: var(--product-primary);
        border: 1px solid var(--product-primary);
    }
    .package-banner .btn-pkg-outline:hover {
        background: #fff;
        color: var(--product-primary);
    }

    /* 多套餐選擇卡片 */
    .package-picker {
        margin-bottom: 18px;
        padding: 16px;
        background: #fff;
        border: 1px solid var(--product-border);
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .package-picker-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .package-picker-header h3 {
        margin: 0;
        font-size: 16px;
        color: var(--product-text);
    }
    .package-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
    }
    .package-option {
        border: 1.5px solid var(--product-border);
        border-radius: 10px;
        padding: 12px 14px;
        background: var(--product-bg);
    }
    .package-option.active {
        border-color: var(--product-primary);
        background: #fff7ed;
        box-shadow: 0 0 0 3px rgba(242,101,34,0.08);
    }
    .package-option-name {
        font-weight: 700;
        color: var(--product-text);
        margin-bottom: 4px;
    }
    .package-option-meta {
        font-size: 12px;
        color: var(--product-text-light);
        line-height: 1.6;
    }
    .package-option-actions {
        margin-top: 10px;
        display: flex;
        gap: 8px;
    }
    .package-option-actions button {
        border: 0;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        background: var(--product-primary);
        color: #fff;
    }
    .package-option-actions button[disabled] {
        background: var(--product-success);
        cursor: default;
    }
    .package-clear-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #475569;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12px;
        cursor: pointer;
    }

    /* ============================================================
       相片卡片（program-item-v2）
    ============================================================ */
    .program-item-v2 {
        position: relative;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .program-item-v2:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
        border-color: rgba(242, 101, 34, 0.3);
    }

    .program-item-v2 .image-wrap {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .program-item-v2 .image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        display: block;
    }

    .program-item-v2:hover .image-wrap img {
        transform: scale(1.06);
    }

    .program-item-v2 .image-wrap .badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
        backdrop-filter: blur(4px);
        z-index: 2;
    }

    .program-item-v2 .image-wrap .badge.class {
        background: rgba(242, 101, 34, 0.9);
    }

    .program-item-v2 .image-wrap .badge.group {
        background: rgba(108, 117, 125, 0.9);
    }

    .program-item-v2 .image-wrap .badge.public {
        background: rgba(40, 167, 69, 0.9);
    }

    /* ✅ 老師相 badge */
    .program-item-v2 .image-wrap .badge.teacher {
        background: rgba(157, 23, 77, 0.9);
    }

    /* ✅ 個人相片 badge */
    .program-item-v2 .image-wrap .badge.personal {
        background: rgba(91, 33, 182, 0.9);
    }

    .program-item-v2 .package-tag {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        z-index: 5;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        background: #f26522;
    }

    .program-item-v2 .package-tag.selected {
        background: #28a745;
    }

    .program-item-v2 .package-tag.locked {
        background: #6c757d;
    }

    .program-item-v2 .content {
        padding: 16px 18px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 6px;
    }

    .program-item-v2 .content .title {
        font-size: 15px;
        font-weight: 600;
        color: #0e2c53;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        line-height: 1.4;
        min-height: 21px;
    }

    .program-item-v2 .content .title a {
        color: inherit;
        text-decoration: none;
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .program-item-v2 .content .title a:hover {
        color: #f26522;
    }

    .program-item-v2 .content .photo-no {
        font-size: 12px;
        color: #94a3b8;
        line-height: 1.4;
    }

    .program-item-v2 .content .class-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #f8f4ff;
        color: #f26522;
        font-size: 11px;
        padding: 3px 12px;
        border-radius: 20px;
        border: 1px solid rgba(242, 101, 34, 0.15);
        align-self: flex-start;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .program-item-v2 .content .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        margin-top: auto;
        border-top: 1px solid #eef2f6;
        flex-wrap: wrap;
        gap: 8px;
    }

    .program-item-v2 .content .bottom .price {
        color: #f26522;
        font-weight: 700;
        font-size: 16px;
        white-space: nowrap;
    }

    .program-item-v2 .content .bottom .price .from {
        font-size: 12px;
        font-weight: 400;
        color: #94a3b8;
    }

    .program-item-v2 .content .bottom .btn-view {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
        cursor: pointer;
        border: 1px solid #eef2f6;
        background: transparent;
        color: #64748b;
    }

    .program-item-v2 .content .bottom .btn-view:hover {
        border-color: #f26522;
        color: #f26522;
        background: #fefcf7;
    }

    .program-item-v2 .content .bottom .add-package-btn {
        background: #f26522 !important;
        color: #fff !important;
        border: none !important;
    }

    .program-item-v2 .content .bottom .add-package-btn:hover {
        background: #d24f11 !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(242, 101, 34, 0.3);
    }

    /* ============================================================
       相片 Grid
    ============================================================ */
    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 24px;
        padding-bottom: 40px;
    }

    /* ============================================================
       套餐 Modal
    ============================================================ */
    .package-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(4px);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeIn 0.3s ease;
    }
    .package-modal-overlay.show {
        display: flex;
    }
    .package-modal {
        background: #fff;
        border-radius: 16px;
        max-width: 440px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        overflow: hidden;
        animation: modalSlideUp 0.3s ease;
    }
    .package-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 24px;
        border-bottom: 1px solid var(--product-border);
        background: linear-gradient(135deg, #fff8f0, #fff0e0);
    }
    .package-modal-header h4 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--product-text);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .package-modal-close {
        background: none;
        border: none;
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
        color: #94a3b8;
        padding: 0 4px;
        transition: var(--product-transition);
    }
    .package-modal-close:hover {
        color: var(--product-primary);
        transform: rotate(90deg);
    }
    .package-modal-body {
        padding: 20px 24px;
    }
    .package-modal-body .pkg-photo-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--product-text);
        margin-bottom: 16px;
    }
    .package-modal-body .pkg-spec-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--product-text-light);
        margin-bottom: 8px;
    }
    .package-modal-body .pkg-specs {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 16px;
        max-height: 200px;
        overflow-y: auto;
    }
    .package-modal-body .pkg-spec-option {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 2px solid var(--product-border);
        border-radius: 10px;
        padding: 12px 14px;
        cursor: pointer;
        transition: var(--product-transition);
    }
    .package-modal-body .pkg-spec-option:hover {
        border-color: var(--product-primary);
        background: #fefcf7;
    }
    .package-modal-body .pkg-spec-option.selected {
        border-color: var(--product-primary);
        background: #fff8f0;
        box-shadow: 0 0 0 3px rgba(242, 101, 34, 0.1);
    }
    .package-modal-body .pkg-spec-option input {
        accent-color: var(--product-primary);
    }
    .package-modal-body .pkg-spec-option .pkg-spec-name {
        font-weight: 600;
        font-size: 14px;
        color: var(--product-text);
    }
    .package-modal-body .pkg-spec-option .pkg-spec-size {
        font-size: 11px;
        color: #94a3b8;
    }
    .package-modal-body .pkg-spec-option .pkg-spec-price {
        margin-left: auto;
        color: var(--product-primary);
        font-weight: 700;
        font-size: 14px;
    }
    .package-modal-body .pkg-spec-main {
        flex: 1;
        min-width: 0;
    }
    .package-modal-body .pkg-spec-quota {
        display: block;
        margin-top: 3px;
        font-size: 11px;
        line-height: 1.4;
    }
    .package-modal-body .pkg-spec-quota.is-available {
        color: #15803d;
    }
    .package-modal-body .pkg-spec-quota.is-full {
        color: #b45309;
    }
    .package-modal-body .pkg-spec-message {
        margin-top: 4px;
        margin-bottom: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.5;
    }
    .package-modal-body .pkg-spec-message.is-available {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }
    .package-modal-body .pkg-spec-message.is-full {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }
    .package-modal-body .pkg-qty-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }
    .package-modal-body .pkg-qty-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--product-text-light);
    }
    .package-modal-body .pkg-remaining-hint {
        font-size: 12px;
        color: #94a3b8;
    }
    .package-modal-body .pkg-error {
        color: var(--product-danger);
        font-size: 13px;
        margin-top: 4px;
        min-height: 18px;
    }
    .package-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid var(--product-border);
        background: var(--product-bg);
    }
    .package-modal-footer .btn {
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
    }

    /* 數量控制器 */
    .qty-control {
        display: inline-flex;
        align-items: center;
        border: 2px solid var(--product-border);
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }
    .qty-control button {
        width: 36px;
        height: 36px;
        border: none;
        background: var(--product-bg);
        cursor: pointer;
        font-size: 18px;
        font-weight: 700;
        color: var(--product-text);
        transition: var(--product-transition);
    }
    .qty-control button:hover {
        background: var(--product-primary);
        color: #fff;
    }
    .qty-control input {
        width: 50px;
        height: 36px;
        border: none;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        color: var(--product-text);
        background: #fff;
    }
    .qty-control input:focus {
        outline: none;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes modalSlideUp {
        from { opacity: 0; transform: translateY(20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* ============================================================
       空狀態
    ============================================================ */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--product-bg);
        border-radius: 16px;
        border: 2px dashed var(--product-border);
    }
    .empty-state .icon {
        font-size: 72px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 20px;
    }
    .empty-state h3 {
        color: var(--product-text);
        font-size: 20px;
        margin-bottom: 8px;
    }
    .empty-state p {
        color: var(--product-text-light);
        font-size: 14px;
        max-width: 400px;
        margin: 0 auto 16px;
    }

    /* ============================================================
       分頁
    ============================================================ */
    .pagination-wrapper {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 30px;
        padding: 20px 24px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid var(--product-border);
    }
    .pagination-info {
        font-size: 13px;
        color: var(--product-text-light);
    }
    .pagination-info strong {
        color: var(--product-primary);
        font-weight: 700;
    }
    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid var(--product-border);
        background: #fff;
        color: var(--product-text-light);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--product-transition);
        cursor: pointer;
    }
    .page-btn:hover {
        border-color: var(--product-primary);
        background: #fff8f0;
        color: var(--product-primary);
    }
    .page-btn.active {
        background: var(--product-primary);
        border-color: var(--product-primary);
        color: #fff;
    }
    .page-dots {
        padding: 0 4px;
        color: #94a3b8;
        font-weight: 600;
    }
    .pagination-per-page {
        font-size: 13px;
        color: var(--product-text-light);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pagination-per-page select {
        padding: 6px 12px;
        border: 1px solid var(--product-border);
        border-radius: 8px;
        font-size: 13px;
        background: #f8fafc;
        cursor: pointer;
        font-weight: 600;
    }
    .pagination-per-page select:focus {
        border-color: var(--product-primary);
        outline: none;
    }

    /* ============================================================
       響應式
    ============================================================ */
    @media (max-width: 768px) {
        .product-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .product-header .title-group h2 {
            font-size: 22px;
        }
        .photo-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }
        .program-item-v2 .image-wrap {
            height: 150px;
        }
        .program-item-v2 .content {
            padding: 12px 14px 14px;
        }
        .program-item-v2 .content .title {
            font-size: 14px;
        }
        .program-item-v2 .content .bottom {
            flex-direction: column;
            align-items: stretch;
        }
        .program-item-v2 .content .bottom .btn-view {
            justify-content: center;
            flex: 1;
        }
        .order-time-banner {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .order-time-banner .banner-countdown {
            justify-content: center;
        }
        .package-banner {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .package-banner .pkg-left {
            justify-content: center;
        }
        .package-banner .pkg-progress {
            justify-content: center;
        }
        .pagination-wrapper {
            flex-direction: column;
            gap: 12px;
        }
        .page-btn {
            min-width: 34px;
            height: 34px;
            font-size: 13px;
            padding: 0 8px;
        }
    }
    @media (max-width: 480px) {
        .photo-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .program-item-v2 .image-wrap {
            height: 120px;
        }
        .program-item-v2 .content .title {
            font-size: 13px;
        }
        .program-item-v2 .content .bottom .price {
            font-size: 14px;
        }
        .order-time-banner .countdown-item .num {
            font-size: 18px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container" style="padding-top: 30px;">
    
    <!-- ============================================================
         訂購時間提示
    ============================================================ -->
    <?php if (!empty($order_message)): ?>
        <?php if (!$can_order): ?>
            <div class="order-time-banner closed">
                <div class="banner-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="banner-content">
                    <div class="banner-title"><?= t('order.closed_title', '訂購已暫停') ?></div>
                    <div class="banner-desc"><?= $order_message ?></div>
                </div>
            </div>
        <?php elseif ($days_left !== null && $days_left <= 3): ?>
            <div class="order-time-banner urgent">
                <div class="banner-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="banner-content">
                    <div class="banner-title"><?= t('order.urgent_title', '訂購即將截止') ?></div>
                    <div class="banner-desc"><?= $order_message ?></div>
                </div>
                <div class="banner-countdown" id="countdown"
                     data-close-date="<?= !empty($close_date) ? date('c', strtotime($close_date)) : '' ?>">
                    <div class="countdown-item">
                        <span class="num" id="cd-days">0</span>
                        <span class="label"><?= t('order.days', '天') ?></span>
                    </div>
                    <div class="countdown-item">
                        <span class="num" id="cd-hours">0</span>
                        <span class="label"><?= t('order.hours', '時') ?></span>
                    </div>
                    <div class="countdown-item">
                        <span class="num" id="cd-minutes">0</span>
                        <span class="label"><?= t('order.minutes', '分') ?></span>
                    </div>
                    <div class="countdown-item">
                        <span class="num" id="cd-seconds">0</span>
                        <span class="label"><?= t('order.seconds', '秒') ?></span>
                    </div>
                </div>
            </div>
        <?php elseif ($days_left !== null): ?>
            <div class="order-time-banner normal">
                <div class="banner-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="banner-content">
                    <div class="banner-title"><?= t('order.open_title', '訂購開放中') ?></div>
                    <div class="banner-desc"><?= $order_message ?></div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- ============================================================
         頁面標題
    ============================================================ -->
    <div class="product-header">
        <div class="title-group">
            <h2>
                <span class="icon">📸</span>
                <?= t('nav.order_photos', '訂購相片') ?>
            </h2>
            <p class="welcome">
                <?= t('catalog.welcome', '歡迎 {name}，以下是您可選購的相片', ['{name}' => '<strong>' . esc(session()->get('student_name')) . '</strong>']) ?>
            </p>
        </div>
        <div class="header-actions">
            <a href="<?= base_url('product/cart') ?>" class="btn-cart">
                <i class="fas fa-shopping-cart"></i>
                <?= t('nav.cart', '購物車') ?>
                <span class="cart-count-badge" id="cart-count-header"><?= $cart_count ?? 0 ?></span>
            </a>
        </div>
    </div>

    <!-- ============================================================
          多套餐進度（套餐已自動依相片套用）
     ============================================================ -->
    <?php if (!empty($package_progress)): ?>
        <?= view('product/_package_progress', ['package_progress' => $package_progress]) ?>
    <?php endif; ?>

    <?php
    $allPhotos = [];
    $activePackageId = (int) ($selected_package_id ?? 0);
    $typeIds = $package_type_ids ?? [];
    foreach ($photos ?? [] as $photo) {
        $photoId = (int) $photo['id'];
        $photo['_package_id'] = 0;
        $photo['_is_package'] = false;
        $photo['_is_selected'] = in_array($photoId, $selected_photo_ids ?? [], true);
        $allPhotos[] = $photo;
    }
    ?>

    <!-- 類型篩選：班相優先顯示於列表排序 -->
    <div class="photo-type-filter" style="display:flex; flex-wrap:wrap; gap:8px; margin:0 0 18px; align-items:center;">
        <span style="font-size:13px; color:#64748b; margin-right:4px;"><?= t('catalog.type', '類型') ?></span>
        <?php
        $typeOptions = [
            '' => t('catalog.all', '全部'),
            'class' => '📚 ' . t('catalog.class', '班相'),
            'grade' => '🏫 ' . t('catalog.grade', '級相'),
            'teacher' => '👨‍🏫 ' . t('catalog.teacher', '老師相'),
            'public' => '🌐 ' . t('catalog.public', '公共'),
            'package' => '📦 ' . t('cart.package', '套餐'),
            'personal' => '👤 ' . t('catalog.personal', '個人'),
        ];
        $currentType = $selected_type ?? '';
        foreach ($typeOptions as $typeVal => $typeLabel):
            $urlParams = array_filter([
                'type' => $typeVal !== '' ? $typeVal : null,
                'category' => (int) ($selected_category ?? 0) > 0 ? (int) $selected_category : null,
                'per_page' => $pagination['perPage'] ?? null,
            ]);
            $href = base_url('product') . (!empty($urlParams) ? ('?' . http_build_query($urlParams)) : '');
            $active = ($currentType === $typeVal);
        ?>
        <a href="<?= $href ?>"
           style="display:inline-block; padding:6px 14px; border-radius:20px; font-size:13px; text-decoration:none;
                  border:1px solid <?= $active ? '#E88A2A' : '#e2e8f0' ?>;
                  background:<?= $active ? '#E88A2A' : '#fff' ?>;
                  color:<?= $active ? '#fff' : '#334155' ?>;
                  font-weight:<?= $active ? '600' : '500' ?>;">
            <?= $typeLabel ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php if (!empty($photo_types)): ?>
    <div class="photo-type-filter" style="display:flex; flex-wrap:wrap; gap:8px; margin:0 0 18px; align-items:center;">
        <span style="font-size:13px; color:#64748b; margin-right:4px;">相片分類</span>
        <?php
        $categoryOptions = [0 => '全部'];
        foreach ($photo_types as $photoType) {
            $categoryOptions[(int) $photoType['id']] = (string) $photoType['name'];
        }
        $currentCategory = (int) ($selected_category ?? 0);
        foreach ($categoryOptions as $categoryVal => $categoryLabel):
            $urlParams = array_filter([
                'type' => ($selected_type ?? '') !== '' ? $selected_type : null,
                'category' => $categoryVal > 0 ? $categoryVal : null,
                'per_page' => $pagination['perPage'] ?? null,
            ]);
            $href = base_url('product') . (!empty($urlParams) ? ('?' . http_build_query($urlParams)) : '');
            $active = ($currentCategory === (int) $categoryVal);
        ?>
        <a href="<?= $href ?>"
           style="display:inline-block; padding:6px 14px; border-radius:20px; font-size:13px; text-decoration:none;
                  border:1px solid <?= $active ? '#0f766e' : '#e2e8f0' ?>;
                  background:<?= $active ? '#0f766e' : '#fff' ?>;
                  color:<?= $active ? '#fff' : '#334155' ?>;
                  font-weight:<?= $active ? '600' : '500' ?>;">
            <?= esc($categoryLabel) ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($allPhotos)): ?>
        <!-- 空狀態 -->
        <div class="empty-state">
            <i class="fas fa-images icon"></i>
            <h3><?= t('catalog.empty_title', '暫無可選購的相片') ?></h3>
            <p><?= t('catalog.empty_text', '您的學校尚未上傳相片，或相片尚在分類中，請稍後再試。') ?></p>
        </div>
    <?php else: ?>
        <div class="photo-grid">
            <?php
            $packageNameMap = [];
            foreach ($available_packages ?? [] as $pkg) {
                $packageNameMap[(int) ($pkg['id'] ?? 0)] = package_display_name($pkg);
            }
            ?>
            <?php foreach ($allPhotos as $photo):
                $isPackage = (bool) ($photo['_is_package'] ?? false);
                $isSelected = (bool) ($photo['_is_selected'] ?? false);
                $photoPackageId = (int) ($photo['_package_id'] ?? 0);
                $packageGroup = $isPackage ? ($package_progress[$photoPackageId] ?? null) : null;
                $packageName = $packageGroup['title'] ?? ($packageNameMap[$photoPackageId] ?? t('cart.package', '套餐'));
                $isBlocked = in_array((int) ($photo['id'] ?? 0), $blocked_photo_ids ?? [], true);
                $contextLabel = photo_context_label($photo);
            ?>
            <?php
                $detailQuery = http_build_query(array_filter([
                    'page' => $pagination['currentPage'] ?? null,
                    'per_page' => $pagination['perPage'] ?? null,
                    'type' => ($selected_type ?? '') !== '' ? $selected_type : null,
                    'category' => (int) ($selected_category ?? 0) > 0 ? (int) $selected_category : null,
                ], static function ($value) {
                    return $value !== null && $value !== '';
                }));
                $detailHref = base_url('product/detail/' . $photo['id']) . ($detailQuery !== '' ? '?' . $detailQuery : '');
            ?>
            <div class="program-item-v2" onclick="location.href='<?= $detailHref ?>'">

                <?php if ($isPackage): ?>
                    <?php if ($isSelected): ?>
                    <span class="package-tag selected">
                        <i class="fas fa-check-circle"></i> <?= t('catalog.selected', '已選') ?>
                    </span>
                    <?php elseif ($packageGroup && !empty($packageGroup['is_complete'])): ?>
                    <span class="package-tag">
                        <i class="fas fa-cart-plus"></i> <?= t('catalog.extra', '加購') ?>
                    </span>
                    <?php else: ?>
                    <span class="package-tag">
                        <i class="fas fa-gift"></i> <?= esc($packageName) ?>
                    </span>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="image-wrap">
                    <img src="<?= base_url('uploads/photos/thumb_' . $photo['filename']) ?>"
                         alt="<?= esc(photo_display_name($photo)) ?>"
                         loading="lazy"
                         onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">

                    <?php
                    if (!empty($photo['is_personal_photo'])): ?>
                        <span class="badge personal">👤 <?= t('catalog.personal', '個人') ?></span>
                    <?php elseif (!empty($photo['is_group_photo'])): ?>
                        <span class="badge group">🏫 <?= t('catalog.grade', '級相') ?></span>
                    <?php elseif (!empty($photo['is_class_photo'])): ?>
                        <span class="badge class">📚 <?= t('catalog.class', '班相') ?></span>
                    <?php elseif (!empty($photo['is_teacher_photo'])): ?>
                        <span class="badge teacher">👨‍🏫 <?= t('catalog.teacher', '老師相') ?></span>
                    <?php elseif (!empty($photo['is_public'])): ?>
                        <span class="badge public">🌐 <?= t('catalog.public', '公共') ?></span>
                    <?php endif; ?>
                </div>

                <div class="content">
                    <?php $displayTitle = photo_display_name($photo); ?>
                    <div class="title">
                        <a href="<?= $detailHref ?>">
                            <?= esc($displayTitle) ?>
                        </a>
                    </div>
                    <div class="photo-no"><?= esc(photo_name_with_class($photo['photo_no'] ?? '', $photo['class_name'] ?? '')) ?></div>

                    <?php if ($contextLabel !== ''): ?>
                    <span class="class-tag" title="<?= esc($contextLabel) ?>">
                        <i class="fas fa-users"></i> <?= esc($contextLabel) ?>
                    </span>
                    <?php endif; ?>

                    <div class="bottom">
                        <div style="display:flex; gap:6px; align-items:center;">
                            <?php if ($isBlocked): ?>
                            <button class="btn-view"
                                    onclick="event.stopPropagation(); showToast(<?= json_encode(t('msg.photo_not_allowed', '此相片不在您可選購的套餐範圍內，系統已禁止加入購物車'), JSON_UNESCAPED_UNICODE) ?>, 'warning')"
                                    style="background:#dc2626; font-size:11px; padding:4px 12px;">
                                <i class="fas fa-ban"></i> <?= t('catalog.not_allowed', '不可選購') ?>
                            </button>
                            <?php elseif ($isPackage && !$isSelected): ?>
                            <button class="btn-view add-package-btn"
                                    data-photo-id="<?= $photo['id'] ?>"
                                    onclick="event.stopPropagation(); openPhotoModal(<?= $photo['id'] ?>)"
                                    style="background:<?= ($packageGroup && !empty($packageGroup['is_complete'])) ? '#0f766e' : '#f26522' ?>; font-size:11px; padding:4px 12px;">
                                <i class="fas fa-<?= ($packageGroup && !empty($packageGroup['is_complete'])) ? 'cart-plus' : 'plus-circle' ?>"></i>
                                <?= ($packageGroup && !empty($packageGroup['is_complete'])) ? t('catalog.extra', '加購') : t('catalog.add', '選入') ?>
                            </button>
                            <?php elseif ($isPackage && $isSelected): ?>
                            <button class="btn-view add-package-btn" data-photo-id="<?= $photo['id'] ?>"
                                    onclick="event.stopPropagation(); openPhotoModal(<?= $photo['id'] ?>)"
                                    style="background:#f26522; font-size:11px; padding:4px 12px;">
                                <i class="fas fa-plus-circle"></i> <?= t('catalog.add_another_spec', '再選規格') ?>
                            </button>
                            <?php endif; ?>

                            <a href="<?= $detailHref ?>"
                               class="btn-view"
                               onclick="event.stopPropagation();">
                                <?= t('catalog.details', '詳情') ?> <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- ============================================================
         分頁
    ============================================================ -->
    <?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
    <div class="pagination-wrapper">
        <div class="pagination-info">
            <?= t('catalog.range', '顯示 {from} - {to} 筆，共 {total} 張相片', [
                '{from}' => '<strong>' . ((($pagination['currentPage'] - 1) * $pagination['perPage']) + 1) . '</strong>',
                '{to}' => '<strong>' . min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']) . '</strong>',
                '{total}' => '<strong>' . $pagination['total'] . '</strong>',
            ]) ?>
        </div>
        
        <div class="pagination-controls">
            <!-- 第一頁 -->
            <?php if ($pagination['currentPage'] > 1): ?>
            <a href="<?= $buildPageUrl(1) ?>" class="page-btn" title="<?= esc(t('catalog.first', '第一頁')) ?>">
                <i class="fas fa-angle-double-left"></i>
            </a>
            <?php endif; ?>
            
            <!-- 上一頁 -->
            <?php if ($pagination['currentPage'] > 1): ?>
            <a href="<?= $buildPageUrl($pagination['currentPage'] - 1) ?>" class="page-btn">
                <i class="fas fa-angle-left"></i>
            </a>
            <?php endif; ?>
            
            <!-- 頁碼 -->
            <?php
            $startPage = max(1, $pagination['currentPage'] - 2);
            $endPage = min($pagination['totalPages'], $pagination['currentPage'] + 2);
            
            if ($startPage > 1): ?>
                <a href="<?= $buildPageUrl(1) ?>" class="page-btn">1</a>
                <?php if ($startPage > 2): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <?php if ($i == $pagination['currentPage']): ?>
                    <span class="page-btn active"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= $buildPageUrl($i) ?>" class="page-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($endPage < $pagination['totalPages']): ?>
                <?php if ($endPage < $pagination['totalPages'] - 1): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
                <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn">
                    <?= $pagination['totalPages'] ?>
                </a>
            <?php endif; ?>
            
            <!-- 下一頁 -->
            <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
            <a href="<?= $buildPageUrl($pagination['currentPage'] + 1) ?>" class="page-btn">
                <i class="fas fa-angle-right"></i>
            </a>
            <?php endif; ?>
            
            <!-- 最後一頁 -->
            <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
            <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn" title="<?= esc(t('catalog.last', '最後一頁')) ?>">
                <i class="fas fa-angle-double-right"></i>
            </a>
            <?php endif; ?>
        </div>
        
        <!-- 每頁數量 -->
        <div class="pagination-per-page">
            <?= t('catalog.per_page', '每頁') ?>
            <select onchange="changePerPage(this.value)">
                <option value="12" <?= $pagination['perPage'] == 12 ? 'selected' : '' ?>>12</option>
                <option value="24" <?= $pagination['perPage'] == 24 ? 'selected' : '' ?>>24</option>
                <option value="48" <?= $pagination['perPage'] == 48 ? 'selected' : '' ?>>48</option>
            </select>
            <?= t('catalog.photos', '張') ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ============================================================
     套餐選入／單獨加購彈窗
============================================================ -->
<div class="package-modal-overlay" id="packageModal">
    <div class="package-modal" onclick="event.stopPropagation();">
        <div class="package-modal-header">
            <h4 id="pkg-modal-title">
                <i class="fas fa-gift" style="color:#f26522;"></i> 
                <?= t('catalog.add_package', '選入') ?>
            </h4>
            <button type="button" class="package-modal-close" onclick="closePackageModal()">&times;</button>
        </div>
        <div class="package-modal-body">
            <div class="pkg-photo-title" id="pkg-photo-title"></div>
            <div class="pkg-spec-label"><?= t('catalog.choose_spec', '選擇規格') ?></div>
            <div id="pkg-specs" class="pkg-specs"></div>
            <div id="pkg-spec-message" class="pkg-spec-message" style="display:none;"></div>
            <p style="font-size:12px; color:#64748b; margin:8px 0 0;" id="pkg-hint-text">
                <?= t('catalog.hint', '數量上限適用於所選規格。同一張相片不可同時用於相冊及套餐內含項目；已用於其中一類時，另一類會按單張計價。') ?>
            </p>
            <div id="pkg-error" class="pkg-error"></div>
        </div>
        <div class="package-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closePackageModal()"><?= t('catalog.cancel', '取消') ?></button>
            <button type="button" class="btn btn-primary" id="pkg-confirm-btn" onclick="confirmAddPackage()" 
                    style="background:#f26522; border-color:#f26522;">
                <i class="fas fa-check-circle"></i> <?= t('catalog.confirm_add', '確認加入') ?>
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const catalogLang = <?= json_encode([
    'pickSpec' => t('catalog.pick_spec', '請選擇規格'),
    'loading' => t('catalog.loading', '載入中...'),
    'addedPackage' => t('catalog.added_package', '已選入'),
    'addedCart' => t('catalog.added_cart', '已加入購物車'),
    'addFailed' => t('catalog.add_failed', '加入失敗'),
    'network' => t('catalog.network', '網路錯誤，請稍後再試'),
    'add' => t('catalog.add', '選入'),
    'extra' => t('catalog.extra', '加購'),
    'selected' => t('catalog.selected', '已選'),
    'duplicate' => t('msg.duplicate_package_photo', '此相片已選過，請選擇其他相片以完成套餐。'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

// ============================================================
// 更新購物車數量
// ============================================================
function updateCartCount(count) {
    const badge = document.getElementById('cart-count-header');
    if (badge) badge.textContent = count || 0;

    const headerBadge = document.querySelector('.cart-badge');
    if (headerBadge) headerBadge.textContent = count || 0;
}

// ============================================================
// 套餐為相片屬性：只選規格，伺服器自動套用套餐
// ============================================================
let pkgPhotoId = null;

function openPhotoModal(photoId) {
    pkgPhotoId = photoId;

    document.getElementById('pkg-error').textContent = '';
    const pkgMessage = document.getElementById('pkg-spec-message');
    if (pkgMessage) {
        pkgMessage.style.display = 'none';
        pkgMessage.innerHTML = '';
    }
    document.getElementById('pkg-specs').innerHTML = '<div style="color:#999; font-size:13px;">' + catalogLang.loading + '</div>';
    document.getElementById('packageModal').classList.add('show');

    fetch('<?= base_url("product/photo-specs/") ?>' + photoId, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            document.getElementById('pkg-specs').innerHTML =
                '<div style="color:#dc3545; font-size:13px;">' + (data.message || '<?= esc(t('spec.load_failed', '無法載入規格')) ?>') + '</div>';
            return;
        }

        document.getElementById('pkg-photo-title').textContent = data.data.photo_title || '';

        let html = '';
        data.data.specs.forEach((s, idx) => {
            const q = s.package_quota || { state: 'none' };
            let quotaHtml = '';
            if (q.state === 'available') {
                quotaHtml = `<span class="pkg-spec-quota is-available"><i class="fas fa-check-circle"></i> 套餐可選（${q.rule_name || q.package_name}還剩 ${q.remaining}／${q.limit}）</span>`;
            } else if (q.state === 'full') {
                quotaHtml = `<span class="pkg-spec-quota is-full"><i class="fas fa-exclamation-circle"></i> 此規格套餐名額已滿，將按單張 ${s.price_formatted} 計</span>`;
            }
            html += `
                <label class="pkg-spec-option ${idx === 0 ? 'selected' : ''}"
                       data-quota-state="${q.state || 'none'}"
                       data-quota-name="${(q.rule_name || q.package_name || '').replace(/"/g, '&quot;')}"
                       data-quota-remaining="${q.remaining || 0}"
                       data-quota-limit="${q.limit || 0}"
                       data-price="${s.price || 0}">
                    <input type="radio" name="pkg_spec_id" value="${s.id}" ${idx === 0 ? 'checked' : ''}>
                    <span class="pkg-spec-main">
                        <span class="pkg-spec-name">${s.name}</span>
                        <span class="pkg-spec-size">(${s.size})</span>
                        ${quotaHtml}
                    </span>
                    <span class="pkg-spec-price">${s.price_formatted}</span>
                </label>
            `;
        });

        document.getElementById('pkg-specs').innerHTML = html;
        document.querySelectorAll('.pkg-spec-option').forEach(opt => {
            opt.addEventListener('click', function() {
                document.querySelectorAll('.pkg-spec-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input').checked = true;
                updatePkgSpecMessage();
            });
        });
        updatePkgSpecMessage();
    })
    .catch(() => {
        document.getElementById('pkg-specs').innerHTML =
            '<div style="color:#dc3545; font-size:13px;">' + '<?= esc(t('spec.load_error', '載入失敗，請稍後再試')) ?>' + '</div>';
    });
}

function updatePkgSpecMessage() {
    const message = document.getElementById('pkg-spec-message');
    const opt = document.querySelector('.pkg-spec-option.selected');
    if (!message || !opt) {
        if (message) message.style.display = 'none';
        return;
    }
    const state = opt.dataset.quotaState || 'none';
    const name = opt.dataset.quotaName || '';
    const remaining = Number(opt.dataset.quotaRemaining || 0);
    const limit = Number(opt.dataset.quotaLimit || 0);
    const price = Number(opt.dataset.price || 0);

    if (state === 'available') {
        message.className = 'pkg-spec-message is-available';
        message.innerHTML = '<i class="fas fa-check-circle"></i> 套餐可選（' + name + '還剩 ' + remaining + '／' + limit + '），加入後由套餐費涵蓋。';
        message.style.display = 'block';
        return;
    }
    if (state === 'full') {
        message.className = 'pkg-spec-message is-full';
        message.innerHTML = '<i class="fas fa-exclamation-circle"></i> 此規格套餐名額已滿，將按單張 $' + price.toFixed(2) + ' 計。';
        message.style.display = 'block';
        return;
    }
    message.style.display = 'none';
}

function closePackageModal() {
    document.getElementById('packageModal').classList.remove('show');
    pkgPhotoId = null;
}

function confirmAddPackage() {
    if (!pkgPhotoId) return;

    const specEl = document.querySelector('input[name="pkg_spec_id"]:checked');
    if (!specEl) {
        document.getElementById('pkg-error').textContent = catalogLang.pickSpec;
        return;
    }

    addSelectedPhoto(pkgPhotoId, specEl.value);
    closePackageModal();
}

function addSelectedPhoto(photoId, specId) {
    const btn = document.querySelector('.add-package-btn[data-photo-id="' + photoId + '"]');

    const formData = new FormData();
    formData.append('photo_id', photoId);
    formData.append('spec_id', specId || '');
    formData.append('quantity', 1);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    if (btn) {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;
    }

    fetch('<?= base_url("product/add-to-cart") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast(data.message || catalogLang.addedPackage, 'success');
            setTimeout(() => location.reload(), 800);
            return;
        }
        showToast(data.message || catalogLang.addFailed, 'warning');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plus-circle"></i> ' + catalogLang.add;
        }
    })
    .catch(() => {
        showToast(catalogLang.network, 'error');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plus-circle"></i> ' + catalogLang.add;
        }
    });
}
function showToast(message, type = 'success') {
    document.querySelectorAll('.toast-message').forEach(el => el.remove());
    const toast = document.createElement('div');
    toast.className = 'toast-message';
    toast.style.cssText = `
        position: fixed; bottom: 30px; right: 30px; padding: 14px 24px; border-radius: 10px;
        color: ${type === 'warning' ? '#333' : '#fff'}; font-size: 14px; font-weight: 500;
        z-index: 99999; box-shadow: 0 4px 24px rgba(0,0,0,0.15); max-width: 420px;
        background: ${type === 'success' ? '#28a745' : (type === 'warning' ? '#ffc107' : '#dc3545')};
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ============================================================
// 倒數計時器
// ============================================================
(function() {
    const countdownEl = document.getElementById('countdown');
    if (!countdownEl) return;
    
    const closeDateStr = countdownEl.dataset.closeDate;
    if (!closeDateStr) return;
    
    const closeDate = new Date(closeDateStr).getTime();
    if (isNaN(closeDate)) return;
    
    function updateCountdown() {
        const now = new Date().getTime();
        const diff = closeDate - now;
        
        if (diff <= 0) {
            document.getElementById('cd-days').textContent = '0';
            document.getElementById('cd-hours').textContent = '0';
            document.getElementById('cd-minutes').textContent = '0';
            document.getElementById('cd-seconds').textContent = '0';
            return;
        }
        
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('cd-days').textContent = days;
        document.getElementById('cd-hours').textContent = hours;
        document.getElementById('cd-minutes').textContent = minutes;
        document.getElementById('cd-seconds').textContent = seconds;
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
})();

// ============================================================
// 關閉 Modal
// ============================================================
document.getElementById('packageModal')?.addEventListener('click', function(e) {
    if (e.target === this) closePackageModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePackageModal();
    }
});

// ============================================================
// 分頁 - 每頁數量切換
// ============================================================
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

console.log('✅ 訂購相片頁面已初始化');
</script>
<?= $this->endSection() ?>