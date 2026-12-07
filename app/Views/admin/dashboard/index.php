<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_content') ?>

<!-- 統計卡片 -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-shopping-cart"></i></span>
        <div class="stat-number"><?= $order_stats['total_orders'] ?? 0 ?></div>
        <div class="stat-label">總訂單</div>
    </div>
    <div class="stat-card" style="border-left-color: #28a745;">
        <span class="stat-icon"><i class="fas fa-check-circle" style="color:#28a745;"></i></span>
        <div class="stat-number"><?= $order_stats['paid_orders'] ?? 0 ?></div>
        <div class="stat-label">已付款</div>
    </div>
    <div class="stat-card" style="border-left-color: #ffc107;">
        <span class="stat-icon"><i class="fas fa-clock" style="color:#ffc107;"></i></span>
        <div class="stat-number"><?= $order_stats['pending_orders'] ?? 0 ?></div>
        <div class="stat-label">待付款</div>
    </div>
    <div class="stat-card" style="border-left-color: #17a2b8;">
        <span class="stat-icon"><i class="fas fa-dollar-sign" style="color:#17a2b8;"></i></span>
        <div class="stat-number">$<?= number_format($order_stats['paid_amount'] ?? 0, 0) ?></div>
        <div class="stat-label">總收入</div>
    </div>
    <div class="stat-card" style="border-left-color: #6f42c1;">
        <span class="stat-icon"><i class="fas fa-users" style="color:#6f42c1;"></i></span>
        <div class="stat-number"><?= $student_count ?? 0 ?></div>
        <div class="stat-label">學生總數</div>
    </div>
    <div class="stat-card" style="border-left-color: #fd7e14;">
        <span class="stat-icon"><i class="fas fa-images" style="color:#fd7e14;"></i></span>
        <div class="stat-number"><?= $photo_count ?? 0 ?></div>
        <div class="stat-label">相片總數</div>
    </div>
</div>

<!-- 最近訂單 & 統計圖表 -->
<div style="display:grid; grid-template-columns: 2fr 1fr; gap:25px;">
    <!-- 最近訂單 -->
    <div class="admin-card">
        <div class="card-title"><i class="fas fa-clock"></i> 最近訂單</div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>訂單編號</th>
                        <th>學生</th>
                        <th>金額</th>
                        <th>狀態</th>
                        <th>日期</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="6" style="text-align:center; color:#999;">暫無訂單</td></tr>
                    <?php else: ?>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><strong>#<?= $order['order_no'] ?></strong></td>
                        <td><?= $order['student_name'] ?? '-' ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <span class="status-badge" style="background:<?= $status_colors[$order['status']] ?? '#6c757d' ?>20; color:<?= $status_colors[$order['status']] ?? '#6c757d' ?>;">
                                <?= $status_labels[$order['status']] ?? $order['status'] ?>
                            </span>
                        </td>
                        <td><?= date('Y-m-d', strtotime($order['created_at'])) ?></td>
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
        <div style="margin-top:15px; text-align:right;">
            <a href="<?= base_url('admin/orders') ?>" class="btn-admin btn-admin-secondary btn-admin-sm">查看全部訂單</a>
        </div>
    </div>
    
    <!-- 各學校訂單統計 -->
    <div class="admin-card">
        <div class="card-title"><i class="fas fa-school"></i> 學校訂單統計</div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>學校</th>
                        <th>訂單數</th>
                        <th>金額</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($school_stats)): ?>
                    <tr><td colspan="3" style="text-align:center; color:#999;">暫無數據</td></tr>
                    <?php else: ?>
                    <?php foreach ($school_stats as $stat): ?>
                    <tr>
                        <td><?= $stat['name'] ?? '未分類' ?></td>
                        <td><?= $stat['order_count'] ?? 0 ?></td>
                        <td>$<?= number_format($stat['total_amount'] ?? 0, 0) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 每日訂單趨勢 -->
<div class="admin-card" style="margin-top:25px;">
    <div class="card-title"><i class="fas fa-chart-line"></i> 每日訂單趨勢 (最近30天)</div>
    <div style="height:200px; position:relative;">
        <?php if (empty($daily_stats)): ?>
        <div style="text-align:center; padding:60px 0; color:#999;">暫無數據</div>
        <?php else: ?>
        <canvas id="orderChart" style="width:100%; height:100%;"></canvas>
        <?php endif; ?>
    </div>
</div>

<!-- 快速操作 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-bolt"></i> 快速操作</div>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="<?= base_url('admin/roster') ?>" class="btn-admin btn-admin-primary">
            <i class="fas fa-upload"></i> 匯入名冊
        </a>
        <a href="<?= base_url('admin/photos/upload') ?>" class="btn-admin btn-admin-primary">
            <i class="fas fa-cloud-upload-alt"></i> 上傳相片
        </a>
        <a href="<?= base_url('admin/reports') ?>" class="btn-admin btn-admin-secondary">
            <i class="fas fa-file-export"></i> 匯出報表
        </a>
        <a href="<?= base_url('admin/settings') ?>" class="btn-admin btn-admin-secondary">
            <i class="fas fa-cog"></i> 系統設定
        </a>
        <a href="<?= base_url('admin/dashboard/clear-cache') ?>" class="btn-admin btn-admin-secondary" onclick="return confirm('確定要清除快取嗎？')">
            <i class="fas fa-broom"></i> 清除快取
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($daily_stats)): ?>
const ctx = document.getElementById('orderChart').getContext('2d');
const dailyData = <?= json_encode($daily_stats) ?>;

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{
            label: '訂單數量',
            data: dailyData.map(d => d.count),
            backgroundColor: 'rgba(232, 138, 42, 0.6)',
            borderColor: 'rgba(232, 138, 42, 1)',
            borderWidth: 2,
            borderRadius: 4
        }, {
            label: '訂單金額',
            data: dailyData.map(d => d.amount),
            backgroundColor: 'rgba(40, 167, 69, 0.4)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 2,
            borderRadius: 4,
            type: 'line',
            fill: false,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: { size: 12 }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>
</script>

<?= $this->endSection() ?>