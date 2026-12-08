<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .report-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        transition: all 0.25s;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .report-card .icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
        margin-bottom: 16px;
    }
    .report-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #0f172a;
    }
    .report-card p {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 16px;
        line-height: 1.6;
        flex: 1;
    }
    .report-card .btn {
        width: 100%;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        margin-top: auto;
    }

    /* ✅ 篩選套用中標籤 */
    .filter-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
        border: 1px solid #fcd34d;
    }
    .filter-badge i {
        font-size: 10px;
    }

    /* ✅ 篩選提醒 */
    .filter-reminder {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border: 1px solid #93c5fd;
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 24px;
        font-size: 13px;
        color: #1e40af;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .filter-reminder .filter-info {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .filter-reminder .filter-info i {
        font-size: 18px;
        color: #3b82f6;
    }
    .filter-reminder .filter-tags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 4px;
    }
    .filter-reminder .filter-tag {
        background: #fff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }
    .filter-reminder .btn-clear {
        background: #fff;
        border: 1px solid #3b82f6;
        color: #1e40af;
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .filter-reminder .btn-clear:hover {
        background: #3b82f6;
        color: #fff;
    }
    .filter-reminder .btn-clear:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="container-fluid">
    <h2 style="margin-bottom: 24px;">
        <i class="fas fa-chart-bar" style="color:#e88a2a;"></i> 報表中心
    </h2>

    <!-- ============================================================
         ✅ 篩選提醒（顯示所有已儲存的篩選）
    ============================================================ -->
    <?php
    // ✅ 組合所有已儲存的篩選
    $filterTags = [];

    if (!empty($saved_filters['school_id']) && isset($schools[$saved_filters['school_id']])) {
        $filterTags[] = '<i class="fas fa-school"></i> 學校: ' . esc($schools[$saved_filters['school_id']]);
    }
    if (!empty($saved_filters['class'])) {
        $filterTags[] = '<i class="fas fa-users"></i> 班別: ' . esc($saved_filters['class']);
    }
    if (!empty($saved_filters['payment_method'])) {
        $paymentLabels = \App\Models\OrderModel::getPaymentLabels();
        $filterTags[] = '<i class="fas fa-credit-card"></i> 付款: ' . esc($paymentLabels[$saved_filters['payment_method']] ?? $saved_filters['payment_method']);
    }
    if (!empty($saved_filters['status'])) {
        $statusLabels = \App\Models\OrderModel::getStatusLabels();
        $filterTags[] = '<i class="fas fa-tag"></i> 狀態: ' . esc($statusLabels[$saved_filters['status']] ?? $saved_filters['status']);
    }
    if (!empty($saved_filters['date_from'])) {
        $filterTags[] = '<i class="fas fa-calendar-alt"></i> 從: ' . esc($saved_filters['date_from']);
    }
    if (!empty($saved_filters['date_to'])) {
        $filterTags[] = '<i class="fas fa-calendar-alt"></i> 至: ' . esc($saved_filters['date_to']);
    }
    if (!empty($saved_filters['search'])) {
        $filterTags[] = '<i class="fas fa-search"></i> 搜尋: ' . esc($saved_filters['search']);
    }

    $hasFilters = !empty($filterTags);
    ?>

    <?php if ($hasFilters): ?>
    <div class="filter-reminder">
        <div class="filter-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>您上次使用的篩選條件已保留</strong>
                <div class="filter-tags">
                    <?php foreach ($filterTags as $tag): ?>
                        <span class="filter-tag"><?= $tag ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <button type="button" class="btn-clear" id="btnClearFilters" onclick="clearFilters()">
            <i class="fas fa-times"></i> 清除篩選
        </button>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         報表卡片
    ============================================================ -->
    <div class="row g-4">
        <!-- 學生訂購總表 -->
        <div class="col-lg-4 col-md-6">
            <div class="report-card">
                <?php if ($hasFilters): ?>
                <span class="filter-badge"><i class="fas fa-filter"></i> 套用篩選</span>
                <?php endif; ?>
                <div class="icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>學生訂購總表</h3>
                <p>
                    查看每位學生的訂購記錄、總金額、已付款和待付款狀態。
                    支援「全部 / 已下單 / 未下單」三種檢視，方便催單。
                </p>
                <a href="<?= base_url('admin/reports/student-orders') ?>" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> 查看報表
                </a>
            </div>
        </div>

        <!-- 相片數量整合表 -->
        <div class="col-lg-4 col-md-6">
            <div class="report-card">
                <?php if ($hasFilters): ?>
                <span class="filter-badge"><i class="fas fa-filter"></i> 套用篩選</span>
                <?php endif; ?>
                <div class="icon" style="background: linear-gradient(135deg, #22c55e, #16a34a);">
                    <i class="fas fa-images"></i>
                </div>
                <h3>相片數量整合表</h3>
                <p>
                    按學校、規格、班別、級相檢視統計需要沖印的數量。
                    用於物流準備、相紙採購、分班裝袋。
                </p>
                <a href="<?= base_url('admin/reports/photo-summary') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right"></i> 查看報表
                </a>
            </div>
        </div>

        <!-- 財務統計 -->
        <div class="col-lg-4 col-md-6">
            <div class="report-card">
                <?php if ($hasFilters): ?>
                <span class="filter-badge"><i class="fas fa-filter"></i> 套用篩選</span>
                <?php endif; ?>
                <div class="icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3>財務統計</h3>
                <p>
                    正確區分應收（下單日）與實收（付款日），
                    拆分 KPAY 與學校收費，方便對帳。
                </p>
                <a href="<?= base_url('admin/reports/financial') ?>" class="btn btn-warning">
                    <i class="fas fa-arrow-right"></i> 查看報表
                </a>
            </div>
        </div>

        <!-- 自定義報表 -->
        <div class="col-lg-4 col-md-6">
            <div class="report-card">
                <div class="icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                    <i class="fas fa-cog"></i>
                </div>
                <h3>自定義報表</h3>
                <p>
                    自由選擇欄位、篩選條件，匯出您需要的數據。
                    支援「訂單內容」展開顯示每筆項目。
                </p>
                <a href="<?= base_url('admin/reports/custom') ?>" class="btn" style="background:#8b5cf6; color:#fff;">
                    <i class="fas fa-arrow-right"></i> 查看報表
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================================
         ✅ 快速連結
    ============================================================ -->
    <div style="margin-top:32px; padding:20px; background:#f8fafc; border-radius:12px; border:1px solid #eef2f6;">
        <h4 style="font-size:14px; color:#64748b; margin-bottom:12px; font-weight:600;">
            <i class="fas fa-bolt"></i> 快速操作
        </h4>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-shopping-cart"></i> 訂單管理
            </a>
            <a href="<?= base_url('admin/roster') ?>" class="btn btn-outline-success btn-sm">
                <i class="fas fa-users"></i> 名冊管理
            </a>
            <a href="<?= base_url('admin/photos') ?>" class="btn btn-outline-info btn-sm">
                <i class="fas fa-images"></i> 相片管理
            </a>
            <a href="<?= base_url('admin/schools') ?>" class="btn btn-outline-warning btn-sm">
                <i class="fas fa-school"></i> 學校管理
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// ✅ 清除篩選（改良版：檢查回應、顯示狀態、錯誤處理）
// ============================================================
async function clearFilters() {
    const btn = document.getElementById('btnClearFilters');
    if (!btn) return;

    const originalHTML = btn.innerHTML;

    // 二次確認
    if (!confirm('確定要清除所有已儲存的篩選條件嗎？')) {
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 清除中...';

    try {
        const res = await fetch('<?= base_url("admin/reports/clear-filters") ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            body: JSON.stringify({})
        });

        // ✅ 檢查 Content-Type
        const contentType = res.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            throw new Error('伺服器回傳非 JSON（HTTP ' + res.status + '）');
        }

        const data = await res.json();

        if (data.success) {
            showToast('success', '✅ 已清除篩選條件');
            setTimeout(() => location.reload(), 600);
        } else {
            throw new Error(data.message || '清除失敗');
        }

    } catch (err) {
        console.error('Clear filters error:', err);
        showToast('error', '❌ 清除失敗：' + err.message);
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    }
}

// ============================================================
// Toast 提示
// ============================================================
function showToast(type, message) {
    document.querySelectorAll('.toast-modern').forEach(el => el.remove());

    const colors = {
        success: 'linear-gradient(135deg, #22c55e, #16a34a)',
        error:   'linear-gradient(135deg, #ef4444, #dc2626)',
        info:    'linear-gradient(135deg, #3b82f6, #2563eb)'
    };

    const icons = {
        success: 'fa-check-circle',
        error:   'fa-exclamation-circle',
        info:    'fa-info-circle'
    };

    const el = document.createElement('div');
    el.className = 'toast-modern';
    el.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 14px 24px;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        z-index: 99999;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        background: ${colors[type] || colors.info};
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideUp 0.4s ease;
        cursor: pointer;
        max-width: 420px;
    `;
    el.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i> ${message}`;
    document.body.appendChild(el);

    // 點擊關閉
    el.addEventListener('click', () => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(40px)';
        el.style.transition = 'all 0.3s';
        setTimeout(() => el.remove(), 400);
    });

    // 自動關閉
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(40px)';
        el.style.transition = 'all 0.4s';
        setTimeout(() => el.remove(), 500);
    }, 3000);
}

// ============================================================
// 鍵盤快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    // Ctrl + Shift + X：清除篩選
    if (e.ctrlKey && e.shiftKey && e.key === 'X') {
        e.preventDefault();
        clearFilters();
    }
});

// ============================================================
// 初始化
// ============================================================
console.log('✅ 報表中心已初始化');
console.log('   篩選狀態：<?= $hasFilters ? "有 " . count($filterTags) . " 個篩選" : "無篩選" ?>');
</script>

<style>
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<?= $this->endSection() ?>