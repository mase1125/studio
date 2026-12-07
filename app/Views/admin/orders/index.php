<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .filter-bar-orders {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    
    .filter-bar-orders .form-group {
        margin-bottom: 0;
    }
    
    .filter-bar-orders .form-group label {
        font-size: 11px;
        color: var(--admin-text-light);
        margin-bottom: 2px;
        display: block;
    }
    
    .filter-bar-orders .form-group select,
    .filter-bar-orders .form-group input {
        width: 100%;
        padding: 7px 10px;
        font-size: 13px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
    }
    
    .filter-bar-orders .form-group input:focus {
        border-color: var(--admin-accent);
        outline: none;
    }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    
    .stats-row .stat-item {
        background: var(--admin-bg);
        padding: 10px 15px;
        border-radius: 6px;
        text-align: center;
    }
    
    .stats-row .stat-item .number {
        font-size: 20px;
        font-weight: 700;
        color: var(--admin-text);
    }
    
    .stats-row .stat-item .label {
        font-size: 11px;
        color: var(--admin-text-light);
    }
    
    /* ✅ 批量操作欄 */
    .batch-bar-orders {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .batch-bar-orders.show {
        display: flex;
    }
    .batch-bar-orders .info {
        font-size: 14px;
        color: #475569;
    }
    .batch-bar-orders .info strong {
        color: #e88a2a;
    }
    .batch-bar-orders .divider {
        width: 1px;
        height: 28px;
        background: #e2e8f0;
    }
    .batch-bar-orders .btn-sm {
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 6px;
        font-weight: 500;
    }
    .batch-bar-orders .btn-sm i {
        margin-right: 4px;
    }
    .batch-bar-orders .selected-count {
        font-size: 13px;
        color: #94a3b8;
        margin-left: auto;
    }
    
    /* ✅ 學校名稱標籤 */
    .school-name {
        font-size: 12px;
        color: #475569;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .school-name i {
        color: #e88a2a;
        font-size: 11px;
    }

    .orders-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .orders-pagination .pagination-info {
        font-size: 13px;
        color: #64748b;
    }
    .orders-pagination .pagination-info strong {
        color: #1e293b;
    }
    .orders-pagination .pagination-controls {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .orders-pagination .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #fff;
        color: #334155;
        text-decoration: none;
        font-size: 13px;
    }
    .orders-pagination .page-btn:hover {
        border-color: #e88a2a;
        color: #e88a2a;
    }
    .orders-pagination .page-btn.active {
        background: #e88a2a;
        border-color: #e88a2a;
        color: #fff;
    }
    .orders-pagination .page-dots {
        color: #94a3b8;
        padding: 0 4px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-shopping-cart"></i> 訂單管理</div>
    
    <!-- 統計 -->
    <div class="stats-row">
        <div class="stat-item">
            <div class="number"><?= $stats['total_orders'] ?? 0 ?></div>
            <div class="label">總訂單</div>
        </div>
        <div class="stat-item" style="background:#fff3cd;">
            <div class="number" style="color:#856404;"><?= $stats['pending_orders'] ?? 0 ?></div>
            <div class="label">待付款</div>
        </div>
        <div class="stat-item" style="background:#cce5ff;">
            <div class="number" style="color:#004085;"><?= $stats['paid_orders'] ?? 0 ?></div>
            <div class="label">已付款</div>
        </div>
        <div class="stat-item" style="background:#d4edda;">
            <div class="number" style="color:#155724;"><?= $stats['completed_orders'] ?? 0 ?></div>
            <div class="label">已完成</div>
        </div>
        <div class="stat-item" style="background:#f8d7da;">
            <div class="number" style="color:#721c24;"><?= $stats['cancelled_orders'] ?? 0 ?></div>
            <div class="label">已取消</div>
        </div>
    </div>
    
    <!-- 篩選 -->
    <form action="<?= base_url('admin/orders') ?>" method="get">
        <div class="filter-bar-orders">
            <div class="form-group">
                <label>狀態</label>
                <select name="status">
                    <option value="">全部</option>
                    <?php foreach ($status_labels as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($filters['status'] ?? '') == $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>學校</label>
                <select name="school_id">
                    <option value="">全部</option>
                    <?php foreach ($schools as $id => $name): ?>
                    <option value="<?= $id ?>" <?= ($filters['school_id'] ?? '') == $id ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>付款方式</label>
                <select name="payment_method">
                    <option value="">全部</option>
                    <?php foreach ($payment_labels as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($filters['payment_method'] ?? '') == $key ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>開始日期</label>
                <input type="date" name="date_from" value="<?= $filters['date_from'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label>結束日期</label>
                <input type="date" name="date_to" value="<?= $filters['date_to'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label>搜尋</label>
                <input type="text" name="search" placeholder="訂單編號/姓名" value="<?= $filters['search'] ?? '' ?>">
            </div>
            <div class="form-group" style="display:flex; align-items:flex-end; gap:8px; flex-wrap:wrap;">
                <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-search"></i> 篩選</button>
                <a href="<?= base_url('admin/orders') ?>" class="btn-admin btn-admin-secondary">重設</a>
                <a href="<?= base_url('admin/orders/export?' . http_build_query($filters)) ?>" class="btn-admin btn-admin-success">
                    <i class="fas fa-file-excel"></i> 匯出
                </a>
                <a href="<?= base_url('admin/orders/export-detail?' . http_build_query($filters)) ?>" class="btn-admin" style="background:#17a2b8; color:#fff;">
                    <i class="fas fa-file-excel"></i> 📋 匯出詳細報表
                </a>
            </div>
        </div>
    </form>
    
    <!-- ✅ 批量操作欄 -->
    <div class="batch-bar-orders" id="batchBarOrders">
        <div class="info">
            <i class="fas fa-check-circle" style="color:#e88a2a;"></i>
            已選 <strong id="selectedCountOrders">0</strong> 筆訂單
        </div>
        <span class="divider"></span>
        <button type="button" class="btn btn-sm btn-success" onclick="bulkConfirmSchoolPayment()">
            <i class="fas fa-school"></i> 確認學校收款
        </button>
        <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAllOrders()">
            <i class="fas fa-times"></i> 取消選擇
        </button>
        <span class="selected-count" id="selectedHintOrders">勾選訂單進行批量操作</span>
    </div>
    
    <!-- 訂單列表 -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="40">
                        <input type="checkbox" id="selectAllOrders" class="form-check-input">
                    </th>
                    <th>訂單編號</th>
                    <th>學校</th>
                    <th>學生</th>
                    <th>班別</th>
                    <th>金額</th>
                    <th>付款方式</th>
                    <th>狀態</th>
                    <th>日期</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="10" style="text-align:center; color:#999; padding:40px 0;">暫無訂單</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>
                        <input type="checkbox" class="order-checkbox form-check-input" value="<?= $order['id'] ?>">
                    </td>
                    <td><strong>#<?= $order['order_no'] ?></strong></td>
                    <td>
                        <!-- ✅ 學校名稱 -->
                        <span class="school-name">
                            <i class="fas fa-school"></i>
                            <?= esc($order['school_name'] ?? '未設定') ?>
                        </span>
                    </td>
                    <td><?= $order['student_name'] ?? '-' ?></td>
                    <td><?= $order['class_name'] ?? '-' ?></td>
                    <td>$<?= number_format($order['total_amount'], 2) ?></td>
                    <td>
                        <?php 
                        $paymentMethod = $order['payment_method'] ?? 'kpay';
                        $paymentLabels = \App\Models\OrderModel::getPaymentLabels();
                        $paymentColors = \App\Models\OrderModel::getPaymentColors();
                        $paymentIcons = \App\Models\OrderModel::getPaymentIcons();
                        ?>
                        <span class="badge" style="background:<?= $paymentColors[$paymentMethod] ?? '#6c757d' ?>; color:#fff; padding:4px 12px;">
                            <i class="fas <?= $paymentIcons[$paymentMethod] ?? 'fa-credit-card' ?>"></i>
                            <?= $paymentLabels[$paymentMethod] ?? $paymentMethod ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge" style="background:<?= $status_colors[$order['status']] ?? '#6c757d' ?>20; color:<?= $status_colors[$order['status']] ?? '#6c757d' ?>;">
                            <?= $status_labels[$order['status']] ?? $order['status'] ?>
                        </span>
                    </td>
                    <td><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('admin/orders/detail/' . $order['id']) ?>" class="btn-admin btn-admin-primary btn-admin-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($pagination['total'])): ?>
    <?php
        $buildPageUrl = function (int $page) use ($filters): string {
            $params = $filters;
            $params['page'] = $page;
            return base_url('admin/orders?' . http_build_query($params));
        };
        $from = (($pagination['currentPage'] - 1) * $pagination['perPage']) + 1;
        $to = min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']);
    ?>
    <div class="orders-pagination">
        <div class="pagination-info">
            顯示 <strong><?= $from ?></strong>–<strong><?= $to ?></strong>，共 <strong><?= number_format($pagination['total']) ?></strong> 張，每頁 100 張
        </div>
        <?php if ($pagination['totalPages'] > 1): ?>
        <div class="pagination-controls">
            <?php if ($pagination['currentPage'] > 1): ?>
            <a href="<?= $buildPageUrl(1) ?>" class="page-btn" title="第一頁"><i class="fas fa-angle-double-left"></i></a>
            <a href="<?= $buildPageUrl($pagination['currentPage'] - 1) ?>" class="page-btn" title="上一頁"><i class="fas fa-angle-left"></i></a>
            <?php endif; ?>
            <?php
                $startPage = max(1, $pagination['currentPage'] - 2);
                $endPage = min($pagination['totalPages'], $pagination['currentPage'] + 2);
            ?>
            <?php if ($startPage > 1): ?>
            <a href="<?= $buildPageUrl(1) ?>" class="page-btn">1</a>
            <?php if ($startPage > 2): ?><span class="page-dots">...</span><?php endif; ?>
            <?php endif; ?>
            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <?php if ($i === (int) $pagination['currentPage']): ?>
                <span class="page-btn active"><?= $i ?></span>
                <?php else: ?>
                <a href="<?= $buildPageUrl($i) ?>" class="page-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($endPage < $pagination['totalPages']): ?>
            <?php if ($endPage < $pagination['totalPages'] - 1): ?><span class="page-dots">...</span><?php endif; ?>
            <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn"><?= $pagination['totalPages'] ?></a>
            <?php endif; ?>
            <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
            <a href="<?= $buildPageUrl($pagination['currentPage'] + 1) ?>" class="page-btn" title="下一頁"><i class="fas fa-angle-right"></i></a>
            <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn" title="最後一頁"><i class="fas fa-angle-double-right"></i></a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 1. 全選 / 取消全選
// ============================================================
document.getElementById('selectAllOrders')?.addEventListener('change', function() {
    document.querySelectorAll('.order-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
    updateSelectedOrders();
});

document.querySelectorAll('.order-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedOrders);
});

function updateSelectedOrders() {
    const count = document.querySelectorAll('.order-checkbox:checked').length;
    const bar = document.getElementById('batchBarOrders');
    const counter = document.getElementById('selectedCountOrders');
    const hint = document.getElementById('selectedHintOrders');
    
    if (count > 0) {
        bar.classList.add('show');
        counter.textContent = count;
        hint.textContent = count + ' 筆已選取';
    } else {
        bar.classList.remove('show');
        hint.textContent = '勾選訂單進行批量操作';
    }
}

function deselectAllOrders() {
    document.querySelectorAll('.order-checkbox').forEach(cb => {
        cb.checked = false;
    });
    document.getElementById('selectAllOrders').checked = false;
    updateSelectedOrders();
}

// ============================================================
// 2. 批量確認學校收款
// ============================================================
function bulkConfirmSchoolPayment() {
    const selected = document.querySelectorAll('.order-checkbox:checked');
    if (selected.length === 0) {
        alert('⚠️ 請先選擇訂單');
        return;
    }
    
    // 檢查是否都是學校收費（付款方式欄現在是第 7 欄）
    let hasNonSchool = false;
    let schoolCount = 0;
    
    selected.forEach(cb => {
        const row = cb.closest('tr');
        // ✅ 付款方式現在是第 7 欄（原本是第 6 欄）
        const paymentCell = row.querySelector('td:nth-child(7)');
        if (paymentCell) {
            const text = paymentCell.textContent.trim();
            if (text.includes('學校收費')) {
                schoolCount++;
            } else {
                hasNonSchool = true;
            }
        }
    });
    
    if (schoolCount === 0) {
        alert('⚠️ 沒有選擇「學校收費」的訂單，請選擇學校收費訂單進行確認');
        return;
    }
    
    let confirmMsg = `確定要確認 ${schoolCount} 筆「學校收費」訂單已收款嗎？\n`;
    if (hasNonSchool) {
        confirmMsg += `\n⚠️ 有 ${selected.length - schoolCount} 筆非學校收費訂單將被跳過。`;
    }
    confirmMsg += '\n\n✅ 此操作不會發送電郵通知家長。';
    
    if (!confirm(confirmMsg)) {
        return;
    }
    
    const orderIds = Array.from(selected).map(cb => cb.value);
    
    const btns = document.querySelectorAll('.batch-bar-orders .btn');
    btns.forEach(btn => btn.disabled = true);
    
    fetch('<?= base_url("admin/orders/bulk-confirm-school") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ order_ids: orderIds })
    })
    .then(response => response.json())
    .then(data => {
        btns.forEach(btn => btn.disabled = false);
        if (data.success) {
            alert(data.message);
            deselectAllOrders();
            setTimeout(() => location.reload(), 1500);
        } else {
            alert(data.message || '操作失敗');
        }
    })
    .catch(error => {
        btns.forEach(btn => btn.disabled = false);
        alert('操作失敗，請稍後再試');
        console.error('Bulk confirm error:', error);
    });
}

// ============================================================
// 3. 快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
        const active = document.activeElement;
        if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT')) {
            return;
        }
        e.preventDefault();
        document.querySelectorAll('.order-checkbox').forEach(cb => cb.checked = true);
        document.getElementById('selectAllOrders').checked = true;
        updateSelectedOrders();
    }
    if (e.key === 'Escape') {
        deselectAllOrders();
    }
});

// ============================================================
// 4. 初始化
// ============================================================
console.log('✅ 訂單管理已初始化（含學校欄位）');
</script>
<?= $this->endSection() ?>