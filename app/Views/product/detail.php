<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    .btn-primary {
        background: var(--p3-clr);
        border: 1px solid var(--p3-clr);
    }
    .btn-primary:hover {
        background: var(--p3-clr);
    }
    .detail-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        padding: 30px 0 50px;
    }
    
    .detail-image {
        background: #f8f8f8;
        border-radius: var(--radius);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }
    
    .detail-image img {
        width: 100%;
        height: auto;
        display: block;
    }
    
    .detail-image .watermark {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        padding: 5px 15px;
        border-radius: 4px;
        font-size: 12px;
        opacity: 0.7;
        pointer-events: none;
    }
    
    .detail-info h1 {
        font-size: 28px;
        color: var(--text-color);
        margin-bottom: 5px;
    }
    
    .detail-info .photo-no {
        color: #999;
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .detail-info .class-tag {
        display: inline-block;
        background: var(--light-bg);
        color: var(--primary-color);
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 13px;
        border: 1px solid rgba(232, 138, 42, 0.2);
        margin-bottom: 15px;
    }
    
    .detail-info .description {
        color: var(--text-light);
        line-height: 1.8;
        margin-bottom: 25px;
        padding: 15px 0;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }
    
    /* ============================================================
       ✅ 套餐狀態提示
    ============================================================ */
    .package-status-box {
        background: linear-gradient(135deg, #fff8f0, #fff0e0);
        border: 1px solid #fde8d8;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .package-status-box.complete {
        background: linear-gradient(135deg, #e8f5e9, #d4edda);
        border-color: #c8e6c9;
    }
    .package-status-box .package-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .package-status-box .package-icon {
        font-size: 24px;
    }
    .package-status-box .package-text {
        font-size: 14px;
        color: #1a1a2e;
    }
    .package-status-box .package-text strong {
        color: #f26522;
    }
    .package-status-box .package-progress {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .package-status-box .progress-track {
        width: 120px;
        height: 8px;
        background: rgba(242, 101, 34, 0.15);
        border-radius: 4px;
        overflow: hidden;
    }
    .package-status-box .progress-bar {
        height: 100%;
        background: #f26522;
        border-radius: 4px;
        transition: width 0.4s ease;
    }
    .package-status-box.complete .progress-bar {
        background: #28a745;
    }
    
    .spec-section {
        margin-bottom: 25px;
    }
    
    .spec-section label {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 15px;
    }
    
    .spec-options {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 10px;
    }
    
    .spec-option {
        position: relative;
        cursor: pointer;
    }
    
    .spec-option input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .spec-option .spec-label {
        display: block;
        padding: 10px 14px;
        border: 2px solid var(--border-color);
        border-radius: 6px;
        text-align: center;
        transition: var(--transition);
        font-size: 14px;
        cursor: pointer;
    }
    
    .spec-option input:checked + .spec-label {
        border-color: var(--primary-color);
        background: var(--light-bg);
        box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.15);
    }
    
    .spec-option .spec-label .price {
        display: block;
        font-weight: bold;
        color: var(--primary-color);
        font-size: 16px;
        margin-top: 3px;
    }
    
    .spec-option .spec-label .size-badge {
        display: inline-block;
        background: var(--secondary-color);
        color: #fff;
        font-size: 10px;
        padding: 1px 8px;
        border-radius: 10px;
        margin-left: 4px;
    }

    .spec-option .spec-label .spec-quota-hint {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        line-height: 1.4;
        text-align: left;
    }

    .spec-option .spec-label .spec-quota-hint.is-available {
        color: #15803d;
    }

    .spec-option .spec-label .spec-quota-hint.is-full {
        color: #b45309;
    }

    .spec-quota-message {
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.5;
    }

    .spec-quota-message.is-available {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .spec-quota-message.is-full {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    .spec-quota-message.is-none {
        display: none;
    }
    
    .qty-section {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }
    
    .qty-section label {
        font-weight: 600;
        font-size: 15px;
    }
    
    .qty-control {
        display: flex;
        align-items: center;
        border: 2px solid var(--border-color);
        border-radius: 6px;
        overflow: hidden;
    }
    
    .qty-control button {
        width: 36px;
        height: 36px;
        border: none;
        background: var(--light-bg);
        font-size: 18px;
        cursor: pointer;
        transition: var(--transition);
        color: var(--text-color);
    }
    
    .qty-control button:hover {
        background: var(--primary-color);
        color: #fff;
    }
    
    .qty-control input {
        width: 50px;
        height: 36px;
        border: none;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        background: #fff;
    }
    
    .qty-control input:focus {
        outline: none;
    }
    
    .detail-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }
    
    .detail-actions .btn {
        flex: 1;
        min-width: 140px;
        justify-content: center;
        padding: 14px 20px;
    }
    
    .detail-actions .btn-package {
        background: #f26522;
        border-color: #f26522;
        color: #fff;
    }
    .detail-actions .btn-package:hover {
        background: #d94f0f;
        border-color: #d94f0f;
    }
    .detail-actions .btn-package:disabled {
        background: #ccc;
        border-color: #ccc;
        cursor: not-allowed;
    }
    
    .order-stats {
        margin-top: 20px;
        padding: 15px 20px;
        background: var(--light-bg);
        border-radius: 6px;
        font-size: 13px;
        color: var(--text-light);
    }
    
    .toast-message {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        padding: 15px 30px;
        border-radius: var(--radius);
        color: #fff;
        font-weight: 500;
        z-index: 9999;
        animation: slideUp 0.4s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    
    .toast-message.success {
        background: #28a745;
    }
    
    .toast-message.error {
        background: #dc3545;
    }

    .toast-message.warning {
        background: #f59e0b;
        color: #3b2500;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }
    
    @media (max-width: 768px) {
        .detail-wrapper {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        
        .detail-image {
            position: relative;
            top: 0;
        }
        
        .spec-options {
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        }
        
        .detail-actions .btn {
            flex: 1 1 100%;
        }
        
        .package-status-box {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .package-status-box .package-progress {
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="detail-wrapper">
        <!-- 相片展示 -->
        <div class="detail-image">
            <img src="<?= base_url('uploads/photos/preview_' . $photo['filename']) ?>" 
                 alt="<?= esc(photo_display_name($photo)) ?>"
                 onerror="this.src='<?= base_url('assets/images/placeholder-large.jpg') ?>'">
            <div class="watermark">© Studio One</div>
        </div>
        
        <!-- 相片資訊 -->
        <div class="detail-info">
            <h1><?= esc(photo_display_name($photo)) ?></h1>
            <div class="photo-no"><?= t('catalog.photo_no', '編號:') ?> <?= esc(photo_name_with_class($photo['photo_no'] ?? '', $photo['class_name'] ?? '')) ?></div>
            
            <?php
            $detailContext = photo_context_label($photo);
            if ($detailContext !== ''):
            ?>
			<span class="class-tag">
				<i class="fas fa-users"></i> <?= esc($detailContext) ?>
			</span>
			<?php endif; ?>
            
            <?php if ($photo['description']): ?>
            <div class="description"><?= nl2br($photo['description']) ?></div>
            <?php endif; ?>
            
            <?php
            $detailPackage = null;
            $detailBlocked = false;
            $detailComplete = false;
            $hasPackageSpec = false;
            foreach ($specs ?? [] as $specRow) {
                if (!empty($specRow['package_id'])) {
                    $hasPackageSpec = true;
                    break;
                }
            }
            ?>
            <?php if ($hasPackageSpec): ?>
            <p style="font-size:13px; color:#64748b; margin:0 0 12px;">
                套餐跟規格走。選了有所屬套餐的規格才會計入套餐，其他規格按單張計價。
            </p>
            <?php endif; ?>
            <?php if (!empty($package_progress)): ?>
                <?= view('product/_package_progress', ['package_progress' => $package_progress]) ?>
            <?php endif; ?>
            <!-- 規格選擇 -->
            <div class="spec-section">
                <label><i class="fas fa-tag"></i> <?= t('catalog.choose_spec', '選擇規格') ?></label>
                <div class="spec-options">
                    <?php if (empty($specs)): ?>
                        <div style="grid-column: 1/-1; padding:20px; text-align:center; color:#999; background:#f8f8f8; border-radius:6px;">
                            <i class="fas fa-info-circle"></i>
                            <?= t('catalog.no_spec', '此相片尚未設定可用規格，請聯絡學校查詢') ?>
                        </div>
                    <?php else: ?>
                        <?php $first = true; ?>
                        <?php foreach ($specs as $spec): ?>
                        <?php
                            $quota = $spec_quota[(int) $spec['id']] ?? ['state' => 'none'];
                            $quotaState = (string) ($quota['state'] ?? 'none');
                            $quotaName = (string) ($quota['rule_name'] ?? $quota['package_name'] ?? '');
                            $quotaRemaining = (int) ($quota['remaining'] ?? 0);
                            $quotaLimit = (int) ($quota['limit'] ?? 0);
                        ?>
                        <label class="spec-option">
                            <input type="radio" name="spec_id" value="<?= $spec['id'] ?>" 
                                   data-price="<?= (float) $spec['price'] ?>"
                                   data-package-id="<?= (int) ($spec['package_id'] ?? 0) ?>"
                                   data-quota-state="<?= esc($quotaState) ?>"
                                   data-quota-name="<?= esc($quotaName, 'attr') ?>"
                                   data-quota-remaining="<?= $quotaRemaining ?>"
                                   data-quota-limit="<?= $quotaLimit ?>"
                                   <?= $first ? 'checked' : '' ?>
                                   <?= !$spec['is_active'] ? 'disabled' : '' ?>>
                            <span class="spec-label">
                                <?= esc(spec_label($spec['name'])) ?>
                                <span class="size-badge"><?= esc(spec_label($spec['size'] ?? '')) ?></span>
                                <?php if (!empty($spec['package_id'])): ?>
                                <span class="size-badge"><?= esc($package_names[(int) $spec['package_id']] ?? '套餐') ?></span>
                                <?php endif; ?>
                                <span class="price">$<?= number_format($spec['price'], 2) ?></span>
                                <?php if ($quotaState === 'available'): ?>
                                    <span class="spec-quota-hint is-available">
                                        <i class="fas fa-check-circle"></i>
                                        <?= esc('套餐可選（' . $quotaName . '還剩 ' . $quotaRemaining . '／' . $quotaLimit . '）') ?>
                                    </span>
                                <?php elseif ($quotaState === 'full'): ?>
                                    <span class="spec-quota-hint is-full">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <?= esc('此規格套餐名額已滿，將按單張 $' . number_format((float) $spec['price'], 2) . ' 計') ?>
                                    </span>
                                <?php endif; ?>
                            </span>
                        </label>
                        <?php $first = false; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div id="spec-quota-message" class="spec-quota-message" style="display:none;"></div>
            </div>
            
            <!-- ============================================================
                 數量／按鈕：套餐相片固定 1 張，其餘可選數量
             ============================================================ -->
            <?php
            $qtyMax = 10;
            $hasSpecs = !empty($specs);
            ?>
            <div class="qty-section" id="qty-section">
                <label>
                    <i class="fas fa-cubes"></i> <?= t('catalog.qty', '數量') ?>
                </label>
                <div class="qty-control">
                    <button type="button" onclick="changeQty(-1)">−</button>
                    <input type="number" id="qty-input" value="1" min="1" max="<?= $qtyMax ?>">
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <span style="font-size:13px; color:#999;"><?= t('catalog.max_qty', '最多 {count} {unit}', ['{count}' => (string) $qtyMax, '{unit}' => t('catalog.photos', '張')]) ?></span>
            </div>
            <p id="package-spec-note" style="display:none; font-size:13px; color:#64748b; margin:0 0 12px;">
                這個規格屬於套餐，每次加入 1 份。選滿名額後，多出的按單張計價。
            </p>

            <div class="detail-actions">
                <button class="btn btn-primary"
                        onclick="addToCart()"
                        <?= (!$hasSpecs || $detailBlocked) ? 'disabled' : '' ?>>
                    <i class="fas fa-<?= $detailBlocked ? 'ban' : ($detailPackage ? 'gift' : 'cart-plus') ?>"></i>
                    <?php if (!$hasSpecs): ?>
                        <?= t('catalog.no_spec_short', '暫無可用規格') ?>
                    <?php elseif ($detailBlocked): ?>
                        <?= t('catalog.not_allowed', '不可選購') ?>
                    <?php elseif ($detailPackage && $detailComplete): ?>
                        <?= t('catalog.extra', '加購') ?>
                    <?php elseif ($detailPackage): ?>
                        <?= t('catalog.add', '選入') ?>
                    <?php else: ?>
                        <?= t('catalog.add_cart', '加入購物車') ?>
                    <?php endif; ?>
                </button>
                <a href="<?= esc($list_back_url ?? base_url('product')) ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> <?= t('catalog.back', '返回') ?>
                </a>
            </div>
            <?php if ($order_count > 0): ?>
            <!--<div class="order-stats">
                <i class="fas fa-chart-bar" style="color:var(--primary-color);"></i>
                <?= t('catalog.ordered_times', '此相片已被訂購 {count} 次', ['{count}' => '<strong>' . (int) $order_count . '</strong>']) ?>
            </div>-->
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const detailLang = <?= json_encode([
    'pickSpec' => t('catalog.pick_spec', '請選擇規格'),
    'processing' => t('checkout.processing', '處理中...'),
    'addCart' => t('catalog.add_cart', '加入購物車'),
    'addFailed' => t('catalog.add_failed', '加入失敗'),
    'requestFailed' => t('catalog.request_failed', '請求失敗，請稍後再試'),
    'duplicate' => t('msg.duplicate_photo', '此相片已在購物車中，不能重複加入。'),
    'qtyOverLimit' => t('msg.qty_over_limit', '單次選購不可超過 10 張，系統已自動攔截多餘操作。'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
let qty = 1;
const maxQty = <?= (int) $qtyMax ?>;

function selectedSpecIsPackage() {
    const el = document.querySelector('input[name="spec_id"]:checked');
    return !!(el && Number(el.dataset.packageId || 0) > 0);
}

function specQuotaMessage(el) {
    if (!el) return null;
    const state = el.dataset.quotaState || 'none';
    const name = el.dataset.quotaName || '';
    const remaining = Number(el.dataset.quotaRemaining || 0);
    const limit = Number(el.dataset.quotaLimit || 0);
    const price = Number(el.dataset.price || 0);
    if (state === 'available') {
        return {
            cls: 'is-available',
            html: '<i class="fas fa-check-circle"></i> 套餐可選（' + name + '還剩 ' + remaining + '／' + limit + '），加入後由套餐費涵蓋。'
        };
    }
    if (state === 'full') {
        return {
            cls: 'is-full',
            html: '<i class="fas fa-exclamation-circle"></i> 此規格套餐名額已滿，將按單張 $' + price.toFixed(2) + ' 計。'
        };
    }
    return null;
}

function syncQtyForSpec() {
    const el = document.querySelector('input[name="spec_id"]:checked');
    const packaged = !!(el && Number(el.dataset.packageId || 0) > 0);
    const section = document.getElementById('qty-section');
    const note = document.getElementById('package-spec-note');
    const message = document.getElementById('spec-quota-message');

    if (section) section.style.display = packaged ? 'none' : '';
    if (note) {
        note.style.display = packaged && (el?.dataset.quotaState === 'available') ? '' : 'none';
    }
    if (packaged) {
        qty = 1;
        const input = document.getElementById('qty-input');
        if (input) input.value = 1;
    }

    if (message) {
        const quota = specQuotaMessage(el);
        message.className = 'spec-quota-message' + (quota ? ' ' + quota.cls : '');
        message.innerHTML = quota ? quota.html : '';
        message.style.display = quota ? 'block' : 'none';
    }
}

document.querySelectorAll('input[name="spec_id"]').forEach(function (el) {
    el.addEventListener('change', syncQtyForSpec);
});
syncQtyForSpec();

function changeQty(delta) {
    const requested = qty + delta;
    if (requested > maxQty && maxQty === 10) {
        showToast(detailLang.qtyOverLimit, 'warning');
    }
    qty = Math.max(1, Math.min(maxQty, requested));
    document.getElementById('qty-input').value = qty;
}

document.getElementById('qty-input')?.addEventListener('change', function() {
    let val = parseInt(this.value) || 1;
    if (val > maxQty && maxQty === 10) {
        showToast(detailLang.qtyOverLimit, 'warning');
    }
    qty = Math.max(1, Math.min(maxQty, val));
    this.value = qty;
});

function addToCart() {
    const specEl = document.querySelector('input[name="spec_id"]:checked');
    if (!specEl) {
        showToast(detailLang.pickSpec, 'error');
        return;
    }

    const data = new FormData();
    data.append('photo_id', <?= (int) $photo['id'] ?>);
    data.append('spec_id', specEl.value);
    data.append('quantity', selectedSpecIsPackage() ? 1 : qty);
    data.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    const btn = event.target.closest('button');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + detailLang.processing;
    }

    fetch('<?= base_url("product/add-to-cart") ?>', {
        method: 'POST',
        body: data,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast(res.message, 'success');
            updateCartCount(res.data?.cart_count || 0);
            setTimeout(() => location.reload(), 600);
            return;
        }
        showToast(res.message || detailLang.addFailed, 'warning');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-cart-plus"></i> ' + detailLang.addCart;
        }
    })
    .catch(err => {
        showToast(detailLang.requestFailed, 'error');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-cart-plus"></i> ' + detailLang.addCart;
        }
        console.error(err);
    });
}
function updateCartCount(count) {
    document.querySelectorAll('.cart-badge, #cart-count-header').forEach(el => {
        el.textContent = count || 0;
    });
}

function showToast(message, type = 'success') {
    const existing = document.querySelector('.toast-message');
    if (existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.className = `toast-message ${type}`;
    toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(-50%) translateY(20px)';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}
</script>

<?= $this->endSection() ?>