<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .report-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .report-summary .summary-item {
        background: #f8f9fa;
        padding: 12px 16px;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #e9ecef;
    }
    .report-summary .summary-item .number {
        font-size: 22px;
        font-weight: 700;
        color: #1a1a2e;
    }
    .report-summary .summary-item .label {
        font-size: 12px;
        color: #999;
        margin-top: 2px;
    }
    .report-summary .summary-item .number.primary { color: #e88a2a; }
    .report-summary .summary-item .number.success { color: #28a745; }
    .report-summary .summary-item .number.danger { color: #dc3545; }
    .report-summary .summary-item .number.warning { color: #d97706; }
    .report-summary .summary-item .number.info { color: #17a2b8; }
    .summary-note {
        margin: -8px 0 20px;
        font-size: 12px;
        color: #64748b;
    }
    
    .view-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }
    .view-tabs .tab-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    .view-tabs .tab-btn.ordered {
        color: #15803d;
        background: #f0fdf4;
        border-color: #86efac;
    }
    .view-tabs .tab-btn.ordered.active {
        background: #22c55e;
        color: #fff;
        border-color: #22c55e;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
    }
    .view-tabs .tab-btn.not-ordered {
        color: #b45309;
        background: #fffbeb;
        border-color: #fcd34d;
    }
    .view-tabs .tab-btn.not-ordered.active {
        background: #f59e0b;
        color: #fff;
        border-color: #f59e0b;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    .view-tabs .tab-btn.all {
        color: #475569;
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .view-tabs .tab-btn.all.active {
        background: #475569;
        color: #fff;
        border-color: #475569;
        box-shadow: 0 4px 12px rgba(71, 85, 105, 0.3);
    }
    .view-tabs .tab-btn .count {
        background: rgba(255,255,255,0.3);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
    }
    .view-tabs .tab-btn.active .count {
        background: rgba(255,255,255,0.25);
    }
    
    .student-row {
        background: #fff;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        margin-bottom: 10px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .student-row:hover {
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .student-row .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 18px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        cursor: pointer;
        flex-wrap: wrap;
        gap: 8px;
    }
    .student-row .student-header .student-name {
        font-weight: 600;
        font-size: 15px;
        color: #1a1a2e;
    }
    .student-row .student-header .student-info {
        font-size: 13px;
        color: #999;
    }
    .student-row .student-header .student-total {
        font-weight: 600;
        font-size: 16px;
        color: #e88a2a;
    }
    .student-row .student-orders {
        padding: 12px 18px;
        display: none;
    }
    .student-row .student-orders.show {
        display: block;
    }
    .student-row .student-orders table {
        width: 100%;
        font-size: 13px;
        border-collapse: collapse;
    }
    .student-row .student-orders table th {
        text-align: left;
        padding: 6px 10px;
        background: #f1f5f9;
        font-weight: 600;
        font-size: 12px;
        color: #666;
    }
    .student-row .student-orders table td {
        padding: 6px 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .student-row .student-orders table tr:last-child td {
        border-bottom: none;
    }
    .student-row .toggle-icon {
        transition: transform 0.3s;
    }
    .student-row .toggle-icon.open {
        transform: rotate(180deg);
    }
    
    .pagination-wrapper {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 24px;
        padding: 16px 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #eef2f6;
    }
    .pagination-info {
        font-size: 13px;
        color: #64748b;
    }
    .pagination-info strong {
        color: #e88a2a;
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
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }
    .page-btn:hover {
        border-color: #e88a2a;
        background: #fff8f0;
        color: #e88a2a;
    }
    .page-btn.active {
        background: #e88a2a;
        border-color: #e88a2a;
        color: #fff;
    }
    .page-dots {
        padding: 0 4px;
        color: #94a3b8;
    }
    .pagination-per-page {
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pagination-per-page select {
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        background: #f8fafc;
        cursor: pointer;
    }
    
    /* ✅ 請先選擇學校提示 */
    .require-school-hint {
        text-align: center;
        padding: 80px 20px;
        background: #f8fafc;
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        margin-top: 20px;
    }
    .require-school-hint i {
        font-size: 72px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 20px;
    }
    .require-school-hint h3 {
        font-size: 22px;
        color: #475569;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .require-school-hint p {
        color: #94a3b8;
        font-size: 14px;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.6;
    }
    
    @media (max-width: 768px) {
        .view-tabs {
            flex-direction: column;
        }
        .view-tabs .tab-btn {
            justify-content: center;
            width: 100%;
        }
        .pagination-wrapper {
            flex-direction: column;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-user-graduate"></i> 學生訂購總表
        <?php if ($school && isset($school['name'])): ?>
        <span class="badge bg-secondary ms-2"><?= esc($school['name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($class)): ?>
        <span class="badge bg-info ms-1"><?= esc($class) ?></span>
        <?php endif; ?>
        <div class="ms-auto" style="display:flex; gap:8px;">
            <?php if (empty($require_school)): ?>
            <!-- ✅ Excel -->
            <a href="<?= base_url('admin/reports/export/student_orders?format=excel&view_status=' . ($view_status ?? 'ordered') . '&school_id=' . ($selected_school ?? '') . '&date_from=' . ($date_from ?? '') . '&date_to=' . ($date_to ?? '') . '&class=' . ($selected_class ?? '') . '&payment_method=' . ($selected_payment ?? '') . '&status=' . ($selected_status ?? '')) ?>" 
               class="btn-admin btn-admin-success btn-admin-sm">
                <i class="fas fa-file-excel"></i> 匯出 Excel
            </a>
            <!-- ✅ CSV -->
            <a href="<?= base_url('admin/reports/export/student_orders?format=csv&view_status=' . ($view_status ?? 'ordered') . '&school_id=' . ($selected_school ?? '') . '&date_from=' . ($date_from ?? '') . '&date_to=' . ($date_to ?? '') . '&class=' . ($selected_class ?? '') . '&payment_method=' . ($selected_payment ?? '') . '&status=' . ($selected_status ?? '')) ?>" 
               class="btn-admin btn-admin-secondary btn-admin-sm">
                <i class="fas fa-file-csv"></i> 匯出 CSV
            </a>
            <?php endif; ?>
            <a href="<?= base_url('admin/reports') ?>" class="btn-admin btn-admin-secondary btn-admin-sm">
                <i class="fas fa-arrow-left"></i> 返回
            </a>
        </div>
    </div>
    
    <!-- 篩選 -->
    <form method="get" action="<?= base_url('admin/reports/student-orders') ?>" class="row g-3 mb-4">
        <!-- ✅ 保留 view_status -->
        <input type="hidden" name="view_status" value="<?= esc($view_status ?? 'ordered') ?>">
        
        <div class="col-md-3">
            <label class="form-label fw-bold small text-muted">學校</label>
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- 所有學校 --</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
                    <?= esc($name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="col-md-2">
            <label class="form-label fw-bold small text-muted">開始日期</label>
            <input type="date" name="date_from" class="form-control" 
                   value="<?= esc($date_from ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold small text-muted">結束日期</label>
            <input type="date" name="date_to" class="form-control" 
                   value="<?= esc($date_to ?? '') ?>">
        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold small text-muted">班別</label>
            <input type="text" name="class" class="form-control" placeholder="如: 1A" value="<?= esc($selected_class ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold small text-muted">付款方式</label>
            <select name="payment_method" class="form-select">
                <option value="">-- 全部 --</option>
                <?php foreach ($payment_labels as $key => $label): ?>
                <option value="<?= $key ?>" <?= ($selected_payment ?? '') == $key ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold small text-muted">訂單狀態</label>
            <select name="status" class="form-select">
                <option value="">-- 全部 --</option>
                <?php foreach ($status_labels as $key => $label): ?>
                <option value="<?= $key ?>" <?= ($selected_status ?? '') == $key ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <a href="<?= base_url('admin/reports/student-orders') ?>" class="btn btn-secondary w-100">
                <i class="fas fa-undo"></i> 重設
            </a>
        </div>
    </form>
    
    <?php if (!empty($require_school)): ?>
    
        <!-- ✅ 請先選擇學校提示 -->
        <div class="require-school-hint">
            <i class="fas fa-school"></i>
            <h3>請先選擇學校</h3>
            <p>為提升查詢效能，請從上方篩選表單選擇一所學校後，再進行報表查詢與匯出。</p>
        </div>
    
    <?php else: ?>
    
        <!-- ============================================================
             ✅ 檢視切換（有訂單 / 未下單 / 全部）
        ============================================================ -->
        <?php
        // 建立切換 URL（保留所有篩選）
        $baseParams = array_filter([
            'school_id' => $selected_school ?? '',
            'class' => $selected_class ?? '',
            'payment_method' => $selected_payment ?? '',
            'status' => $selected_status ?? '',
            'date_from' => $date_from ?? '',
            'date_to' => $date_to ?? '',
        ]);
        
        $buildTabUrl = function($viewStatus) use ($baseParams) {
            $params = array_merge($baseParams, ['view_status' => $viewStatus, 'page' => 1]);
            return base_url('admin/reports/student-orders') . '?' . http_build_query($params);
        };
        ?>
        
        <div class="view-tabs">
            <a href="<?= $buildTabUrl('ordered') ?>" 
               class="tab-btn ordered <?= ($view_status ?? 'ordered') === 'ordered' ? 'active' : '' ?>">
                <i class="fas fa-check-circle"></i> 
                有訂單
                <span class="count"><?= number_format($ordered_students ?? 0) ?></span>
            </a>
            <a href="<?= $buildTabUrl('not_ordered') ?>" 
               class="tab-btn not-ordered <?= ($view_status ?? '') === 'not_ordered' ? 'active' : '' ?>">
                <i class="fas fa-user-clock"></i> 
                未下單
                <span class="count"><?= number_format($not_ordered_students ?? 0) ?></span>
            </a>
            <a href="<?= $buildTabUrl('all') ?>" 
               class="tab-btn all <?= ($view_status ?? '') === 'all' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> 
                全部
                <span class="count"><?= number_format($total_students ?? 0) ?></span>
            </a>
        </div>
        
        <!-- 統計摘要 -->
        <div class="report-summary">
            <div class="summary-item">
                <div class="number"><?= number_format($total_students ?? 0) ?></div>
                <div class="label">👨‍🎓 學生總數</div>
            </div>
            <div class="summary-item">
                <div class="number info"><?= number_format($ordered_students ?? 0) ?></div>
                <div class="label">✅ 有訂購</div>
            </div>
            <div class="summary-item">
                <div class="number danger"><?= number_format($not_ordered_students ?? 0) ?></div>
                <div class="label">⏳ 未訂購</div>
            </div>
            <div class="summary-item">
                <div class="number primary"><?= number_format($order_rate ?? 0, 1) ?>%</div>
                <div class="label">📊 訂購率</div>
            </div>
            <div class="summary-item">
                <div class="number">$<?= number_format($total_amount ?? 0, 2) ?></div>
                <div class="label">🧾 訂單總額</div>
            </div>
            <div class="summary-item">
                <div class="number success">$<?= number_format($total_paid ?? 0, 2) ?></div>
                <div class="label">💰 已收款</div>
            </div>
            <div class="summary-item">
                <div class="number warning">$<?= number_format($total_pending ?? 0, 2) ?></div>
                <div class="label">⏳ 未收款</div>
            </div>
        </div>
        <div class="summary-note">已收款 + 未收款 = 訂單總額（不含已取消、已退款）<?= empty($class) ? '，與儀表板「學校訂單統計」相同' : '' ?>。</div>
        
        <!-- 學生列表 -->
        <?php if (empty($data)): ?>
        <div class="text-center" style="padding:60px 0; color:#999;">
            <i class="fas fa-users" style="font-size:48px; display:block; margin-bottom:15px; color:#ddd;"></i>
            <h4>
                <?php if (($view_status ?? 'ordered') === 'not_ordered'): ?>
                    🎉 太棒了！所有學生都已下單
                <?php elseif (($view_status ?? 'ordered') === 'ordered'): ?>
                    暫無訂購資料
                <?php else: ?>
                    暫無學生資料
                <?php endif; ?>
            </h4>
            <p>請選擇學校或調整篩選條件</p>
        </div>
        <?php else: ?>
        
        <?php foreach ($data as $item): ?>
        <div class="student-row">
            <div class="student-header" onclick="toggleOrders(this)">
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <span class="badge bg-primary" style="font-size:12px;">
                        <i class="fas fa-school"></i> <?= esc($item['school_name'] ?? '-') ?>
                    </span>
                    <span class="badge bg-info" style="font-size:12px;">
                        <i class="fas fa-users"></i> <?= esc($item['class_name'] ?? '-') ?>
                    </span>
                    <span class="badge bg-secondary" style="font-size:12px;">
                        <i class="fas fa-id-card"></i> <?= esc($item['student_no'] ?? '-') ?>
                    </span>
                    <span class="student-name"><?= esc($item['name'] ?? '未知') ?></span>
                </div>
                <div style="display:flex; align-items:center; gap:16px;">
                    <span class="student-total">$<?= number_format($item['total_amount'] ?? 0, 2) ?></span>
                    <span style="font-size:13px; color:#999;"><?= $item['order_count'] ?? 0 ?> 筆訂單</span>
                    <span class="toggle-icon"><i class="fas fa-chevron-down"></i></span>
                </div>
            </div>
            <div class="student-orders">
                <?php if (empty($item['orders'])): ?>
                <p style="color:#999; padding:10px 0;">
                    <i class="fas fa-info-circle"></i> 此學生尚未下單
                </p>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>訂單編號</th>
                            <th>日期</th>
                            <th>付款方式</th>
                            <th>金額</th>
                            <th>狀態</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($item['orders'] as $order): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url('admin/orders/detail/' . $order['id']) ?>">
                                    #<?= $order['order_no'] ?>
                                </a>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <?php 
                                $method = $order['payment_method'] ?? 'kpay';
                                $paymentLabels = \App\Models\OrderModel::getPaymentLabels();
                                echo $paymentLabels[$method] ?? strtoupper($method);
                                ?>
                            </td>
                            <td>$<?= number_format($order['total_amount'], 2) ?></td>
                            <td>
                                <span class="badge" style="background:<?= ($status_colors[$order['status']] ?? '#6c757d') ?>20; color:<?= $status_colors[$order['status']] ?? '#6c757d' ?>;">
                                    <?= $status_labels[$order['status']] ?? $order['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- ============================================================
             ✅ 分頁
        ============================================================ -->
        <?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
        <div class="pagination-wrapper">
            <div class="pagination-info">
                顯示 
                <strong><?= (($pagination['currentPage'] - 1) * $pagination['perPage']) + 1 ?></strong>
                - 
                <strong><?= min($pagination['currentPage'] * $pagination['perPage'], $pagination['total']) ?></strong>
                筆，共 
                <strong><?= number_format($pagination['total']) ?></strong> 
                位學生
            </div>
            
            <div class="pagination-controls">
                <?php if ($pagination['currentPage'] > 1): ?>
                <a href="<?= $buildPageUrl(1) ?>" class="page-btn" title="第一頁">
                    <i class="fas fa-angle-double-left"></i>
                </a>
                <a href="<?= $buildPageUrl($pagination['currentPage'] - 1) ?>" class="page-btn">
                    <i class="fas fa-angle-left"></i>
                </a>
                <?php endif; ?>
                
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
                
                <?php if ($pagination['currentPage'] < $pagination['totalPages']): ?>
                <a href="<?= $buildPageUrl($pagination['currentPage'] + 1) ?>" class="page-btn">
                    <i class="fas fa-angle-right"></i>
                </a>
                <a href="<?= $buildPageUrl($pagination['totalPages']) ?>" class="page-btn" title="最後一頁">
                    <i class="fas fa-angle-double-right"></i>
                </a>
                <?php endif; ?>
            </div>
            
            <div class="pagination-per-page">
                每頁
                <select onchange="changePerPage(this.value)">
                    <option value="20" <?= $pagination['perPage'] == 20 ? 'selected' : '' ?>>20</option>
                    <option value="50" <?= $pagination['perPage'] == 50 ? 'selected' : '' ?>>50</option>
                    <option value="100" <?= $pagination['perPage'] == 100 ? 'selected' : '' ?>>100</option>
                </select>
                筆
            </div>
        </div>
        <?php endif; ?>
        
        <?php endif; ?>
    
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 展開/收起訂單
// ============================================================
function toggleOrders(el) {
    const orders = el.nextElementSibling;
    const icon = el.querySelector('.toggle-icon');
    if (orders.classList.contains('show')) {
        orders.classList.remove('show');
        icon.classList.remove('open');
    } else {
        orders.classList.add('show');
        icon.classList.add('open');
    }
}

// ============================================================
// 每頁數量切換
// ============================================================
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

console.log('✅ 學生訂購總表已載入');
</script>
<?= $this->endSection() ?>