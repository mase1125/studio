<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .cart-wrapper {
        padding: 20px 0 50px;
    }
    
    .cart-wrapper h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }
    
    .cart-wrapper h2 span {
        color: var(--primary-color);
    }
    
    /* ============================================================
       ✅ 套餐狀態提示條
    ============================================================ */
    .package-banner {
        background: #fff8f0;
        border: 1px solid #fde8d8;
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .package-banner.complete {
        background: #e8f5e9;
        border-color: #c8e6c9;
    }
    .package-banner .pkg-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .package-banner .pkg-icon {
        font-size: 24px;
    }
    .package-banner .pkg-text {
        font-size: 14px;
        color: #1a1a2e;
    }
    .package-banner .pkg-text strong {
        color: #f26522;
    }
    .package-banner.complete .pkg-text strong {
        color: #28a745;
    }
    .package-banner .pkg-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .package-banner .btn-continue {
        background: #f26522;
        color: #fff;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }
    .package-banner .btn-continue:hover {
        background: #d94f0f;
    }
    .package-banner .btn-checkout-link {
        color: #f26522;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }
    .package-banner.complete .btn-checkout-link {
        color: #28a745;
    }
    
    /* ============================================================
       桌面版表格
    ============================================================ */
    .cart-table-wrap {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        overflow: hidden;
        border: 1px solid #f0f0f0;
    }
    
    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .cart-table th {
        background: #faf8f6;
        padding: 12px 18px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        color: #1a1a2e;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .cart-table td {
        padding: 14px 18px;
        border-bottom: 1px solid #f5f0ec;
        vertical-align: middle;
    }
    
    /* ✅ 分組標題 */
    .cart-group-header {
        background: #faf8f6;
    }
    .cart-group-header td {
        padding: 10px 18px;
        font-weight: 600;
        font-size: 13px;
        border-bottom: 1px solid #f0f0f0;
    }
    .cart-group-header.package {
        background: #fff8f0;
    }
    .cart-group-header.package td {
        color: #f26522;
    }
    .cart-group-header.extra {
        background: #f8fafc;
    }
    .cart-group-header.extra td {
        color: #1a1a2e;
    }
    .cart-group-header .group-count {
        font-weight: normal;
        font-size: 12px;
        color: #999;
        margin-left: 8px;
    }
    
    .cart-table .item-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    
    .cart-table .item-info .thumb {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 8px;
        background: #f5f5f5;
        flex-shrink: 0;
    }

    .cart-table .item-info .pkg-fee-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #fff0e0;
        color: #f26522;
        font-size: 22px;
        flex-shrink: 0;
    }
    
    .cart-table .item-info .name {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 14px;
    }
    
    .cart-table .item-info .spec {
        font-size: 12px;
        color: #999;
        margin-top: 2px;
    }
    .cart-table .item-info .package-badge {
        display: inline-block;
        background: #fff0e0;
        color: #f26522;
        font-size: 10px;
        padding: 1px 8px;
        border-radius: 10px;
        margin-left: 6px;
        font-weight: 600;
    }
    
    .cart-table .qty-control {
        display: inline-flex;
        align-items: center;
        border: 1px solid #e8e0d8;
        border-radius: 6px;
        overflow: hidden;
        background: #fff;
    }
    
    .cart-table .qty-control button {
        width: 32px;
        height: 32px;
        border: none;
        background: #faf8f6;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s ease;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .cart-table .qty-control button:hover {
        background: #f26522;
        color: #fff;
    }
    
    .cart-table .qty-control input {
        width: 36px;
        height: 32px;
        border: none;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        padding: 0;
        color: #1a1a2e;
        background: #fff;
    }
    
    .cart-table .qty-control input:focus {
        outline: none;
    }
    
    .cart-table .item-subtotal {
        font-weight: 700;
        color: #f26522;
        font-size: 15px;
    }
    
    .cart-table .btn-remove {
        background: none;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s ease;
        padding: 4px;
        opacity: 0.5;
    }
    
    .cart-table .btn-remove:hover {
        opacity: 1;
        transform: scale(1.15);
    }
    
    /* ============================================================
       購物車總計
    ============================================================ */
    .cart-summary {
        margin-top: 25px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
        padding: 20px 0;
        border-top: 2px solid #f5f0ec;
    }
    
    .cart-summary .total {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-right: auto;
    }
    
    .cart-summary .total span {
        color: #f26522;
        font-size: 24px;
    }
    
    .cart-summary .btn {
        padding: 12px 30px;
        font-size: 15px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .cart-summary .btn-primary {
        background: #f26522;
        color: #fff;
    }
    
    .cart-summary .btn-primary:hover {
        background: #d94f0f;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(242, 101, 34, 0.3);
    }
    
    .cart-summary .btn-secondary {
        background: #f5f0ec;
        color: #1a1a2e;
    }
    
    .cart-summary .btn-secondary:hover {
        background: #e8e0d8;
        transform: translateY(-2px);
    }

    .cart-summary .btn.disabled-link,
    .package-banner .btn-checkout-link.disabled-link {
        background: #e2e8f0 !important;
        color: #94a3b8 !important;
        cursor: not-allowed;
        pointer-events: none;
        transform: none;
        box-shadow: none;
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
    
    /* ============================================================
       空購物車
    ============================================================ */
    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        background: #faf8f6;
        border-radius: 12px;
        border: 2px dashed #e8e0d8;
    }
    
    .empty-cart i {
        font-size: 60px;
        color: #d5ccc4;
        display: block;
        margin-bottom: 15px;
    }
    
    .empty-cart h3 {
        color: #1a1a2e;
        font-size: 20px;
        margin-bottom: 8px;
    }
    
    .empty-cart p {
        color: #999;
    }
    
    .empty-cart .btn {
        display: inline-block;
        padding: 12px 30px;
        border-radius: 50px;
        background: #f26522;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 15px;
    }
    
    .empty-cart .btn:hover {
        background: #d94f0f;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(242, 101, 34, 0.3);
    }
    
    /* ============================================================
       手機版 - 卡片式佈局
    ============================================================ */
    @media (max-width: 768px) {
        .cart-wrapper h2 {
            font-size: 20px;
        }
        
        .cart-table thead {
            display: none;
        }
        
        .cart-table,
        .cart-table tbody,
        .cart-table tr,
        .cart-table td {
            display: block;
            width: 100%;
        }
        
        .cart-table tr {
            background: #fff;
            padding: 16px;
            margin-bottom: 12px;
            border-radius: 10px;
            border: 1px solid #f0f0f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            position: relative;
        }
        
        /* ✅ 分組標題列 - 手機版簡化 */
        .cart-table tr.cart-group-header {
			background: transparent;
			padding: 8px 4px;
			border: none;
			box-shadow: none;
			margin-bottom: 6px;
			position: static;   /* ✅ 不絕對定位 */
		}
		.cart-table tr.cart-group-header td {
			padding: 8px 12px;
			border-bottom: 2px solid #f0f0f0;
			display: block;
			width: 100%;
			position: static;   /* ✅ 不絕對定位 */
		}
		.cart-table tr.cart-group-header.package td {
			background: #fff8f0;
			border-radius: 8px;
			border-bottom: none;
			color: #f26522;
			font-weight: 600;
		}
		.cart-table tr.cart-group-header.extra td {
			background: #f8fafc;
			border-radius: 8px;
			border-bottom: none;
			color: #1a1a2e;
			font-weight: 600;
		}
				
        .cart-table tr:last-child {
            margin-bottom: 0;
        }
        
        .cart-table td {
            border: none;
            padding: 4px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
        }
        
        /* 相片資訊區 */
        .cart-table td:first-child {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f5f0ec;
            margin-bottom: 10px;
        }
        
        .cart-table .item-info {
            flex: 1;
            gap: 12px;
        }
        
        .cart-table .item-info .thumb {
            width: 48px;
            height: 48px;
        }
        
        .cart-table .item-info .name {
            font-size: 14px;
        }
        
        /* 移除按鈕 - 右上角 */
        .cart-table tr:not(.cart-group-header) td:last-child {
			position: absolute;
			top: 8px;
			right: 8px;
			padding: 0;
			border: none;
			width: auto;
			display: block;
		}
        
        .cart-table .btn-remove {
            font-size: 20px;
            opacity: 0.6;
        }
        
        /* 單價、數量、小計 - 橫向排列 */
        .cart-table tr:not(.cart-group-header) td:nth-child(2)::before { content: '<?= t('orders.unit_price', '單價') ?>'; }
		.cart-table tr:not(.cart-group-header) td:nth-child(3)::before { content: '<?= t('orders.qty', '數量') ?>'; }
		.cart-table tr:not(.cart-group-header) td:nth-child(4)::before { content: '<?= t('orders.subtotal', '小計') ?>'; }
        
        .cart-table td:nth-child(2),
        .cart-table td:nth-child(3),
        .cart-table td:nth-child(4) {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 0;
            width: 100%;
        }
        
        .cart-table td:nth-child(2)::before,
        .cart-table td:nth-child(3)::before,
        .cart-table td:nth-child(4)::before {
            min-width: 50px;
        }
        
        .cart-table td .qty-control {
            flex-shrink: 0;
        }
        
        .cart-table td .qty-control button {
            width: 28px;
            height: 28px;
            font-size: 14px;
        }
        
        .cart-table td .qty-control input {
            width: 30px;
            height: 28px;
            font-size: 13px;
        }
        
        .cart-table .item-subtotal {
            font-size: 15px;
            font-weight: 700;
            color: #f26522;
        }
        
        /* 購物車總計 */
        .cart-summary {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 16px 0;
        }
        
        .cart-summary .total {
            font-size: 18px;
            margin-right: 0;
            text-align: center;
        }
        
        .cart-summary .total span {
            font-size: 22px;
        }
        
        .cart-summary .btn {
            justify-content: center;
            padding: 14px 20px;
            font-size: 15px;
            width: 100%;
        }
        
        /* 套餐狀態 */
        .package-banner {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
            padding: 12px 16px;
        }
        .package-banner .pkg-left {
            justify-content: center;
        }
        .package-banner .pkg-right {
            justify-content: center;
        }
    }
    
    @media (max-width: 400px) {
        .cart-table tr {
            padding: 12px;
        }
        
        .cart-table .item-info .thumb {
            width: 40px;
            height: 40px;
        }
        
        .cart-table .item-info .name {
            font-size: 13px;
        }
        
        .cart-table td .qty-control button {
            width: 24px;
            height: 24px;
            font-size: 12px;
        }
        
        .cart-table td .qty-control input {
            width: 26px;
            height: 24px;
            font-size: 12px;
        }
        
        .cart-summary .total {
            font-size: 16px;
        }
        
        .cart-summary .total span {
            font-size: 20px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// ✅ 分組：套餐相片、套餐價格、加購項目（保留購物車 key）
$packageItems = $package_items ?? [];
$packageFees  = $package_fees ?? [];
$extraItems   = $extra_items ?? [];
?>

<div class="container cart-wrapper">
    <h2>🛒 <?= t('nav.cart', '購物車') ?> <span>(<?= $cart_count ?? 0 ?> <?= t('cart.items', '件') ?>)</span></h2>
    
    <!-- ============================================================
         多套餐進度（套餐已自動依相片套用）
     ============================================================ -->
    <?php if (!empty($package_progress)): ?>
    <div class="cart-package-progress-wrap" style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:8px;">
            <strong style="font-size:14px; color:#7c3a00;">
                <i class="fas fa-gift" style="color:#f26522;"></i> <?= t('package.auto_applied', '套餐已自動套用') ?>
            </strong>
            <span style="font-size:12px;">
                <a href="<?= base_url('product') ?>" style="color:#f26522; font-weight:600; text-decoration:none;">
                    <?= t('package.continue_shopping', '繼續選購') ?>
                </a>
                <span style="color:#ccc; margin:0 6px;">|</span>
                <?php if (!empty($checkout_blocked)): ?>
                    <span class="btn-checkout-link disabled-link" title="<?= esc($checkout_block_message ?? '') ?>">
                        <?= t('cart.checkout_direct', '直接結帳 →') ?>
                    </span>
                <?php else: ?>
                    <a href="<?= base_url('product/checkout') ?>" class="btn-checkout-link" style="color:#f26522; font-weight:600; text-decoration:none;">
                        <?= t('cart.checkout_direct', '直接結帳 →') ?>
                    </a>
                <?php endif; ?>
            </span>
        </div>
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

    <?php if (empty($cart)): ?>
    <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h3><?= t('cart.empty_title', '購物車是空的') ?></h3>
        <p><?= t('cart.empty_text', '還沒有選購任何相片，去瀏覽相片吧！') ?></p>
        <a href="<?= base_url('product') ?>" class="btn">
            <i class="fas fa-images"></i> <?= t('orders.browse', '瀏覽相片') ?>
        </a>
    </div>
    <?php else: ?>
    
    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th style="width:40%;"><?= t('cart.photo', '相片') ?></th>
                    <th style="width:15%;"><?= t('orders.unit_price', '單價') ?></th>
                    <th style="width:20%;"><?= t('orders.qty', '數量') ?></th>
                    <th style="width:15%;"><?= t('orders.subtotal', '小計') ?></th>
                    <th style="width:10%;"></th>
                </tr>
            </thead>
            <tbody>
                <!-- ============================================================
                     ✅ 套餐項目
                ============================================================ -->
                <?php
				$showPackageGroup = !empty($packageItems) || !empty($packageFees);
				?>
				<?php if ($showPackageGroup): ?>
				<tr class="cart-group-header package">
					<td colspan="5">
						<i class="fas fa-gift"></i>
                        <?= esc(t('cart.package_items', '套餐項目')) ?>
						<span class="group-count">(<?= t('cart.count_items', '{count} 項', ['{count}' => (string) count($packageItems)]) ?>)</span>
					</td>
				</tr>
                <?php foreach ($packageFees as $key => $fee): ?>
                <tr class="package-row package-fee-row" data-key="<?= $key ?>">
                    <td>
                        <div class="item-info">
                            <div class="pkg-fee-icon"><i class="fas fa-tag"></i></div>
                            <div>
                                <div class="name">
                                    <?= t('cart.package_price_row', '套餐費用（{name}）', ['{name}' => esc($fee['package_name'] ?? $fee['photo_title'] ?? t('cart.package', '套餐'))]) ?>
                                    <span class="package-badge"><?= t('orders.package_fee', '套餐費用') ?></span>
                                </div>
                                <div class="spec"><?= t('package.price', '套餐價格') ?> · <?= t('cart.fixed_qty', '套餐內每張固定 1 份，不可重複') ?></div>
                            </div>
                        </div>
                    </td>
                    <td>$<?= number_format((float) $fee['unit_price'], 2) ?></td>
                    <td>
                        <div class="qty-control" title="<?= esc(t('cart.fixed_qty', '套餐內每張固定 1 份，不可重複')) ?>">
                            <input type="number" value="1" min="1" max="1" readonly style="width:50px; text-align:center;">
                        </div>
                    </td>
                    <td class="item-subtotal" id="subtotal-<?= $key ?>">$<?= number_format((float) $fee['subtotal'], 2) ?></td>
                    <td style="text-align:center; color:#94a3b8;" title="<?= esc(t('cart.fixed_qty', '套餐內每張固定 1 份，不可重複')) ?>">
                        <i class="fas fa-lock"></i>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php foreach ($packageItems as $key => $item): ?>
                <tr class="package-row" data-key="<?= $key ?>">
                    <td>
                        <div class="item-info">
                            <img class="thumb" src="<?= base_url('uploads/photos/thumb_' . ($item['photo_filename'] ?? 'placeholder.jpg')) ?>" 
                                 alt="<?= $item['photo_title'] ?? $item['photo_no'] ?>"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                            <div>
                                <div class="name">
                                    <?= $item['photo_title'] ?? $item['photo_no'] ?>
                                    <span class="package-badge"><?= esc($item['package_name'] ?? t('cart.package', '套餐')) ?></span>
                                </div>
                                <div class="spec">
                                    <?= esc(spec_label($item['spec_name'])) ?> <?= !empty($item['size']) ? '(' . esc(spec_label($item['size'])) . ')' : '' ?>
                                    <?php if (!empty($item['is_covered'])): ?>
                                        <span style="display:inline-block; margin-left:6px; padding:1px 8px; border-radius:20px; background:#dcfce7; color:#166534; font-size:11px;">
                                            <?= t('cart.package_covered', '已由套餐價涵蓋') ?>
                                        </span>
                                    <?php elseif (empty($item['package_complete'])): ?>
                                        <span style="display:inline-block; margin-left:6px; padding:1px 8px; border-radius:20px; background:#fff7ed; color:#9a3412; font-size:11px;">
                                            <?= t('cart.package_incomplete', '尚未選足，暫時無法結帳。請再選相片完成套餐，或從購物車移除這些套餐相片。') ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="display:inline-block; margin-left:6px; padding:1px 8px; border-radius:20px; background:#ffedd5; color:#9a3412; font-size:11px;">
                                            <?= t('cart.package_extra', '超出套餐張數，按單張計價') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>$<?= number_format($item['unit_price'], 2) ?></td>
                    <td>
                        <div class="qty-control" title="<?= esc(t('cart.fixed_qty', '套餐內每張固定 1 份，不可重複')) ?>">
                            <button disabled style="opacity:.4; cursor:not-allowed;">−</button>
                            <input type="number" id="qty-<?= $key ?>" value="1" min="1" max="1" readonly>
                            <button disabled style="opacity:.4; cursor:not-allowed;">+</button>
                        </div>
                    </td>
                    <td class="item-subtotal" id="subtotal-<?= $key ?>">$<?= number_format($item['subtotal'], 2) ?></td>
                    <td>
                        <button class="btn-remove" onclick="removeItem('<?= $key ?>')" title="<?= esc(t('cart.remove', '移除')) ?>">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- ============================================================
                     ✅ 加購項目
                ============================================================ -->
                <?php if (!empty($extraItems)): ?>
                <tr class="cart-group-header extra">
                    <td colspan="5">
                        <i class="fas fa-plus-circle"></i> <?= t('cart.extra_items', '加購項目') ?>
                        <span class="group-count">(<?= t('cart.count_items', '{count} 項', ['{count}' => (string) count($extraItems)]) ?>)</span>
                    </td>
                </tr>
                <?php foreach ($extraItems as $key => $item): ?>
                <tr data-key="<?= $key ?>">
                    <td>
                        <div class="item-info">
                            <img class="thumb" src="<?= base_url('uploads/photos/thumb_' . ($item['photo_filename'] ?? 'placeholder.jpg')) ?>" 
                                 alt="<?= $item['photo_title'] ?? $item['photo_no'] ?>"
                                 onerror="this.src='<?= base_url('assets/images/placeholder.jpg') ?>'">
                            <div>
                                <div class="name"><?= $item['photo_title'] ?? $item['photo_no'] ?></div>
                                <div class="spec"><?= esc(spec_label($item['spec_name'])) ?> <?= !empty($item['size']) ? '(' . esc(spec_label($item['size'])) . ')' : '' ?></div>
                            </div>
                        </div>
                    </td>
                    <td>$<?= number_format($item['unit_price'], 2) ?></td>
                    <td>
                        <div class="qty-control">
                            <button onclick="updateQty('<?= $key ?>', -1)">−</button>
                            <input type="number" id="qty-<?= $key ?>" value="<?= $item['quantity'] ?>" min="1" max="10" 
                                   onchange="updateQty('<?= $key ?>', 0, this.value)">
                            <button onclick="updateQty('<?= $key ?>', 1)">+</button>
                        </div>
                    </td>
                    <td class="item-subtotal" id="subtotal-<?= $key ?>">$<?= number_format($item['subtotal'], 2) ?></td>
                    <td>
                        <button class="btn-remove" onclick="removeItem('<?= $key ?>')" title="<?= esc(t('cart.remove', '移除')) ?>">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="cart-summary">
        <div class="total">
            <?= t('cart.total', '總計:') ?> <span id="cart-total">$<?= number_format($total, 2) ?></span>
        </div>
        <?php if (!empty($checkout_blocked)): ?>
            <span class="btn btn-primary disabled-link" title="<?= esc($checkout_block_message ?? '') ?>">
                <i class="fas fa-lock"></i> <?= t('package.checkout', '前往結帳') ?>
            </span>
        <?php else: ?>
            <a href="<?= base_url('product/checkout') ?>" class="btn btn-primary">
                <i class="fas fa-credit-card"></i> <?= t('package.checkout', '前往結帳') ?>
            </a>
        <?php endif; ?>
        <a href="<?= base_url('product') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> <?= t('package.continue_shopping', '繼續選購') ?>
        </a>
    </div>
    
    <?php endif; ?>
</div>

<script>
const cartLang = {
    qtyOverLimit: <?= json_encode(t('msg.qty_over_limit', '單次選購不可超過 10 張，系統已自動攔截多餘操作。'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
};

function updateQty(key, delta, value) {
    const input = document.getElementById('qty-' + key);
    let qty = parseInt(input.value) || 1;
    
    if (delta !== 0) {
        const requested = qty + delta;
        if (requested > 10) alert(cartLang.qtyOverLimit);
        qty = Math.max(1, Math.min(10, requested));
    } else if (value !== undefined) {
        const requested = parseInt(value) || 1;
        if (requested > 10) alert(cartLang.qtyOverLimit);
        qty = Math.max(1, Math.min(10, requested));
    }
    
    input.value = qty;
    
    const formData = new FormData();
    formData.append('key', key);
    formData.append('quantity', qty);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("product/update-cart") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            document.getElementById('subtotal-' + key).textContent = '$' + Number(res.item_subtotal).toFixed(2);
            document.getElementById('cart-total').textContent = '$' + Number(res.total).toFixed(2);
            updateCartCount(res.cart_count);
        } else {
            alert(res.message || <?= json_encode(t('cart.update_failed', '更新失敗'), JSON_UNESCAPED_UNICODE) ?>);
        }
    })
    .catch(() => {
        alert(<?= json_encode(t('cart.update_error', '更新數量失敗，請稍後再試'), JSON_UNESCAPED_UNICODE) ?>);
    });
}

function removeItem(key) {
    if (!confirm(<?= json_encode(t('cart.confirm_remove', '確定要移除此項目嗎？'), JSON_UNESCAPED_UNICODE) ?>)) return;
    
    const formData = new FormData();
    formData.append('key', key);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch('<?= base_url("product/remove-from-cart") ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            const row = document.querySelector('tr[data-key="' + key + '"]');
            const isPackageRow = row && row.classList.contains('package-row');
            if (row) row.remove();
            document.getElementById('cart-total').textContent = '$' + Number(res.total).toFixed(2);
            updateCartCount(res.cart_count);
            
            // 套餐列移除會連動價格列／整組套餐，直接重整最安全
            if (isPackageRow || res.cart_count === 0) {
                location.reload();
                return;
            }
        } else {
            alert(res.message || <?= json_encode(t('cart.remove_failed', '移除失敗'), JSON_UNESCAPED_UNICODE) ?>);
        }
    })
    .catch(() => {
        alert(<?= json_encode(t('cart.remove_error', '移除失敗，請稍後再試'), JSON_UNESCAPED_UNICODE) ?>);
    });
}
</script>

<?= $this->endSection() ?>