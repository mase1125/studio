<?php
/**
 * Shared live counter for every available package.
 * Started-but-incomplete packages block checkout until their quota is filled.
 */
$groups = $package_progress ?? [];
if (empty($groups)) {
    return;
}
?>
<div class="auto-package-progress-list">
    <?php foreach ($groups as $group): ?>
        <?php
        $limit    = max(1, (int) ($group['limit'] ?? 1));
        $selected = (int) ($group['selected'] ?? 0);
        $remaining = (int) ($group['remaining'] ?? max(0, $limit - $selected));
        $complete = !empty($group['is_complete']);
        $blocking = !empty($group['blocking']);
        $percent  = min(100, (int) round(($selected / $limit) * 100));
        if ($selected === 0 && !$complete) {
            continue;
        }
        ?>
        <div class="auto-package-progress <?= $complete ? 'complete' : '' ?> <?= $blocking ? 'blocking' : '' ?>"
             data-package-id="<?= (int) ($group['package_id'] ?? 0) ?>">
            <div class="app-head">
                <span class="app-title"><i class="fas fa-gift"></i> <?= esc($group['title'] ?? t('cart.package', '套餐')) ?></span>
                <span class="app-price">$<?= number_format((float) ($group['price'] ?? 0), 2) ?></span>
            </div>
            <div class="app-track">
                <div class="app-fill" style="width: <?= $percent ?>%;"></div>
            </div>
            <div class="app-meta">
                <?= t('cart.selected', '已選 {selected}/{limit} {unit}', [
                    '{selected}' => (string) $selected,
                    '{limit}' => (string) $limit,
                    '{unit}' => t('catalog.photos', '張'),
                ]) ?>
                <?php if (!$complete && $remaining > 0): ?>
                    · <?= t('cart.short', '還差 {count} {unit}', [
                        '{count}' => (string) $remaining,
                        '{unit}' => t('catalog.photos', '張'),
                    ]) ?>
                <?php elseif ($complete): ?>
                    · <?= t('cart.reached', '套餐優惠已達標！') ?>
                    <?php if ((int) ($group['extra'] ?? 0) > 0): ?>
                        · <?= t('cart.over_limit', '超出套餐張數，超出部分按單張計價') ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="app-counter">
                <?php if ($selected === 0): ?>
                    <?= t('cart.counter_start', '請選購 {limit} 張相片以完成套餐。', [
                        '{limit}' => (string) $limit,
                    ]) ?>
                <?php elseif (!$complete): ?>
                    <?= t('cart.counter', '您已選 {selected}/{limit} 張相片，請再選 {remaining} 張以完成套餐。', [
                        '{selected}'  => (string) $selected,
                        '{limit}'     => (string) $limit,
                        '{remaining}' => (string) $remaining,
                    ]) ?>
                <?php else: ?>
                    <?= t('cart.counter_complete', '您已選 {limit}/{limit} 張相片，套餐優惠已生效。', [
                        '{limit}' => (string) $limit,
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<style>
.auto-package-progress-list {
    display: grid;
    gap: 8px;
}
.auto-package-progress {
    border: 1px solid #ffe0c2;
    background: #fffaf4;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    color: #7c3a00;
}
.auto-package-progress.complete {
    border-color: #b7e4c7;
    background: #f0fff4;
    color: #166534;
}
.auto-package-progress.blocking {
    border-color: #f59e0b;
    background: #fffbeb;
    color: #92400e;
}
.auto-package-progress .app-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
}
.auto-package-progress .app-title {
    font-weight: 700;
}
.auto-package-progress .app-price {
    color: #f26522;
    font-weight: 700;
    white-space: nowrap;
}
.auto-package-progress.complete .app-price {
    color: #15803d;
}
.auto-package-progress .app-track {
    height: 6px;
    border-radius: 999px;
    background: #ffe8d1;
    overflow: hidden;
    margin-bottom: 6px;
}
.auto-package-progress.complete .app-track {
    background: #d9f2e3;
}
.auto-package-progress .app-fill {
    height: 100%;
    border-radius: 999px;
    background: #f26522;
    transition: width .2s ease;
}
.auto-package-progress.complete .app-fill {
    background: #28a745;
}
.auto-package-progress .app-meta {
    line-height: 1.5;
}
.auto-package-progress .app-counter {
    margin-top: 4px;
    font-weight: 600;
    line-height: 1.5;
}
.auto-package-progress.blocking .app-counter {
    color: #b45309;
}
</style>
