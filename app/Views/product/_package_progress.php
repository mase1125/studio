<?php
$groups = $package_progress ?? [];
if (empty($groups)) {
    return;
}
$group = reset($groups);
$lines = $group['lines'] ?? null;
$packages = $group['packages'] ?? ($available_packages ?? []);
$selectedId = (int) ($group['package_id'] ?? 0);
$complete = !empty($group['is_complete']);
$blocking = !empty($group['blocking']);
?>
<div class="pkg-board <?= $complete ? 'is-complete' : '' ?> <?= $blocking ? 'is-blocking' : '' ?>">
    <?php if (count($packages) > 1): ?>
    <form method="post" action="<?= base_url('product/set-package') ?>" class="pkg-switch">
        <?= csrf_field() ?>
        <?php foreach ($packages as $package): ?>
            <?php $pid = (int) ($package['id'] ?? 0); ?>
            <button type="submit" name="package_id" value="<?= $pid ?>" class="<?= $pid === $selectedId ? 'on' : '' ?>">
                <?= esc(package_display_name($package)) ?>
            </button>
        <?php endforeach; ?>
    </form>
    <?php endif; ?>

    <div class="pkg-head">
        <strong><i class="fas fa-gift"></i> <?= esc($group['title'] ?? '') ?></strong>
        <span class="pkg-price">$<?= number_format((float) ($group['price'] ?? 0), 0) ?></span>
        <span class="pkg-state"><?= $complete ? '已完成' : ($blocking ? '未完成，未能結帳' : '未開始') ?></span>
    </div>

    <?php if (is_array($lines)): ?>
    <ul class="pkg-lines">
        <?php foreach ($lines as $line): ?>
            <?php
            $done = !empty($line['complete']);
            $typeId = (int) ($line['photo_type_id'] ?? 0);
            $href = base_url('product') . ($typeId > 0 ? ('?category=' . $typeId) : '');
            ?>
            <li class="<?= $done ? 'done' : 'todo' ?>">
                <a href="<?= esc($href) ?>"><?= esc($line['name'] ?? '') ?></a>
                <span class="pkg-count"><?= (int) ($line['selected'] ?? 0) ?>/<?= (int) ($line['limit'] ?? 0) ?> <?= $done ? '已完成' : '未完成' ?></span>
                <?php if (!empty($line['photos'])): ?>
                <span class="pkg-thumbs">
                    <?php foreach ($line['photos'] as $shot): ?>
                        <?php if (($shot['filename'] ?? '') === '') continue; ?>
                        <a href="<?= base_url('product/detail/' . (int) ($shot['id'] ?? 0)) ?>" title="<?= esc($shot['photo_no'] ?? '') ?>">
                            <img src="<?= base_url('uploads/photos/thumb_' . $shot['filename']) ?>" alt="">
                        </a>
                    <?php endforeach; ?>
                </span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
        <p class="pkg-hint">?????????????????????????????????????????????????????</p>
    <details class="pkg-more">
        <summary>套餐內容與加購</summary>
        <ul>
            <?php foreach ($lines as $line): ?>
                <li><?= (int) ($line['limit'] ?? 0) ?> × <?= esc($line['name'] ?? '') ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="pkg-addon">加購：名額已滿、同一張再選，或規格不符合上面項目的，按該規格單張價格計算，不計入套餐。</p>
        <?php foreach ($group['addons'] ?? [] as $addon): ?>
            <?php if ($addon !== ''): ?><p class="pkg-addon"><?= esc($addon) ?></p><?php endif; ?>
        <?php endforeach; ?>
    </details>
    <?php else: ?>
    <div class="pkg-legacy">
        已選 <?= (int) ($group['selected'] ?? 0) ?>/<?= (int) ($group['limit'] ?? 0) ?> 張
        <?php if ($blocking): ?> · 還差 <?= (int) ($group['remaining'] ?? 0) ?> 張<?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<style>
.pkg-board { border:1px solid #fed7aa; background:#fffaf4; border-radius:12px; padding:12px 14px; margin:0 0 16px; color:#7c2d12; }
.pkg-board.is-complete { border-color:#86efac; background:#f0fdf4; color:#166534; }
.pkg-board.is-blocking { border-color:#f59e0b; background:#fffbeb; color:#92400e; }
.pkg-switch { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px; }
.pkg-switch button { border:1px solid #fdba74; background:#fff; color:#9a3412; border-radius:999px; padding:6px 14px; cursor:pointer; font-weight:600; }
.pkg-switch button.on { background:#f26522; color:#fff; border-color:#f26522; }
.pkg-head { display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-bottom:8px; }
.pkg-head strong { font-size:16px; }
.pkg-price { font-weight:700; color:#f26522; }
.pkg-state { margin-left:auto; font-size:13px; font-weight:700; }
.pkg-lines { list-style:none; margin:0; padding:0; display:flex; flex-direction:column; gap:6px; }
.pkg-lines li { display:flex; gap:8px; align-items:center; flex-wrap:wrap; background:rgba(255,255,255,.72); border-radius:8px; padding:6px 8px; }
.pkg-lines a { font-weight:700; color:inherit; text-decoration:none; }
.pkg-lines .done .pkg-count { color:#15803d; }
.pkg-lines .todo .pkg-count { color:#c2410c; }
.pkg-count { font-size:13px; font-weight:700; }
.pkg-thumbs { display:flex; gap:4px; margin-left:auto; }
.pkg-thumbs img { width:36px; height:36px; object-fit:cover; border-radius:4px; background:#fff; }
.pkg-hint { margin:8px 0 0; font-size:12px; }
.pkg-more { margin-top:8px; }
.pkg-more summary { cursor:pointer; font-weight:700; }
.pkg-more ul { margin:8px 0; padding-left:18px; }
.pkg-addon { margin:0 0 6px; font-size:13px; }
</style>
