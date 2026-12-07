<?= $this->extend('layout/header') ?>

<?= $this->section('styles') ?>
<style>
    /* ============================================================
       桌面版樣式
    ============================================================ */
    .orders-wrapper {
        padding: 30px 0 60px;
    }
    
    .orders-wrapper h2 {
        font-size: 28px;
        margin-bottom: 8px;
        color: #1a1a2e;
    }
    
    .orders-wrapper .subtitle {
        color: #64748b;
        margin-bottom: 25px;
    }
    
    .order-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.3s;
        border: 1px solid #eef2f6;
    }
    
    .order-card:hover {
        box-shadow: 0 6px 24px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 25px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .order-header .order-no {
        font-weight: 600;
        font-size: 16px;
    }
    
    .order-header .order-no a {
        color: #1a1a2e;
        text-decoration: none;
    }
    
    .order-header .order-no a:hover {
        color: #f26522;
    }
    
    .order-header .order-date {
        color: #999;
        font-size: 13px;
        margin-left: 10px;
    }
    
    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .order-status.pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .order-status.paid {
        background: #cce5ff;
        color: #004085;
    }
    
    .order-status.processing {
        background: #e8d5f5;
        color: #6c3483;
    }
    
    .order-status.completed {
        background: #d4edda;
        color: #155724;
    }
    
    .order-status.cancelled,
    .order-status.refunded {
        background: #f8d7da;
        color: #721c24;
    }
    
    /* 付款方式標籤 */
    .payment-method-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
    }
    .payment-method-tag.kpay {
        background: #dbeafe;
        color: #1e40af;
    }
    .payment-method-tag.school {
        background: #d4edda;
        color: #155724;
    }
    .payment-method-tag.fps {
        background: #cff4fc;
        color: #055160;
    }
    
    .order-body {
        padding: 15px 25px;
    }
    
    .order-items {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 8px;
    }
    
    .order-item {
        font-size: 14px;
        color: #64748b;
        padding: 4px 0;
    }
    
    .order-item .item-spec {
        font-weight: 500;
        color: #1a1a2e;
    }
    
    .order-item .item-qty {
        color: #999;
        font-size: 12px;
    }
    
    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 25px;
        border-top: 1px solid #e9ecef;
        background: #fafbfc;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .order-footer .total {
        font-weight: 700;
        font-size: 18px;
    }
    
    .order-footer .total span {
        color: #f26522;
    }
    
    .order-footer .btn-detail {
        padding: 8px 20px;
        font-size: 13px;
        background: #f26522;
        color: #fff;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s;
    }
    
    .order-footer .btn-detail:hover {
        background: #d24f11;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(242, 101, 34, 0.3);
    }
    
    .empty-orders {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .empty-orders i {
        font-size: 60px;
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }
    
    .empty-orders h3 {
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    
    /* ============================================================
       ✅ 手機版（重要修正）
    ============================================================ */
    @media (max-width: 768px) {
        .orders-wrapper {
            padding: 20px 0 40px;
        }
        
        .orders-wrapper h2 {
            font-size: 22px;
        }
        
        .orders-wrapper .subtitle {
            font-size: 13px;
            margin-bottom: 20px;
        }
        
        .order-card {
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        /* ✅ Header 垂直排列 */
        .order-header {
            flex-direction: column;
            align-items: stretch;
            padding: 14px 16px;
            gap: 10px;
        }
        
        .order-header > div:first-child {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
            justify-content: center;
        }
        
        .order-header .order-no {
            font-size: 15px;
        }
        
        .order-header .order-date {
            font-size: 12px;
            margin-left: 0;
            width: 100%;
            text-align: center;
        }
        
        .order-status {
            align-self: center;
            font-size: 12px;
            padding: 4px 14px;
        }
        
        /* ✅ Body padding 縮小 */
        .order-body {
            padding: 12px 16px;
        }
        
        /* ✅ Order items 單欄 */
        .order-items {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        
        .order-item {
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px dashed #f1f5f9;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        /* ✅ Footer 垂直排列 */
        .order-footer {
            flex-direction: column;
            align-items: stretch;
            padding: 14px 16px;
            gap: 12px;
        }
        
        .order-footer .total {
            font-size: 16px;
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .order-footer .btn-detail {
            width: 100%;
            justify-content: center;
            padding: 12px 20px;
            font-size: 14px;
        }
        
        /* ✅ 空狀態 */
        .empty-orders {
            padding: 40px 15px;
        }
        
        .empty-orders i {
            font-size: 48px;
        }
        
        .empty-orders h3 {
            font-size: 18px;
        }
    }
    
    @media (max-width: 480px) {
        .order-header .order-no {
            font-size: 14px;
        }
        
        .order-status {
            font-size: 11px;
            padding: 3px 12px;
        }
        
        .order-footer .total {
            font-size: 15px;
        }
        
        .order-footer .total span {
            font-size: 17px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container orders-wrapper">
    <h2>📦 <?= t('orders.title', '訂單記錄') ?></h2>
    <p class="subtitle"><?= t('orders.subtitle', '查看您的所有訂單狀態') ?></p>
    
    <?php if (empty($orders)): ?>
    <div class="empty-orders">
        <i class="fas fa-box-open"></i>
        <h3><?= t('orders.empty_title', '暫無訂單') ?></h3>
        <p><?= t('orders.empty_text', '您還沒有任何訂單記錄，去選購相片吧！') ?></p>
        <a href="<?= base_url('product') ?>" class="btn btn-primary" style="margin-top:15px;">
            <i class="fas fa-images"></i> <?= t('orders.browse', '瀏覽相片') ?>
        </a>
    </div>
    <?php else: ?>
    
    <?php foreach ($orders as $order): ?>
    <div class="order-card">
        <div class="order-header">
            <div>
                <span class="order-no">
                    <a href="<?= base_url('product/order/' . $order['id']) ?>">
                        #<?= $order['order_no'] ?>
                    </a>
                </span>
                <span class="order-date">
                    <i class="far fa-calendar-alt"></i> 
                    <?= date('Y-m-d H:i', strtotime($order['created_at'])) ?>
                </span>
                <?php 
                $paymentMethod = $order['payment_method'] ?? 'kpay';
                $paymentLabels = \App\Models\OrderModel::getPaymentLabels();
                $paymentIcons = \App\Models\OrderModel::getPaymentIcons();
                $icon = $paymentIcons[$paymentMethod] ?? 'fa-credit-card';
                ?>
                <span class="payment-method-tag <?= $paymentMethod ?>">
                    <i class="fas <?= $icon ?>"></i>
                    <?= esc(t('pay.' . $paymentMethod, $paymentLabels[$paymentMethod] ?? strtoupper($paymentMethod))) ?>
                </span>
            </div>
            <span class="order-status <?= $order['status'] ?>">
                <?php if ($order['status'] === 'pending'): ?>
                    <i class="fas fa-clock"></i> <?= t('status.pending', '待付款') ?>
                <?php elseif ($order['status'] === 'paid'): ?>
                    <i class="fas fa-check-circle"></i> <?= t('status.paid', '已付款') ?>
                <?php elseif ($order['status'] === 'processing'): ?>
                    <i class="fas fa-cog fa-spin"></i> <?= t('status.processing', '處理中') ?>
                <?php elseif ($order['status'] === 'completed'): ?>
                    <i class="fas fa-check-double"></i> <?= t('status.completed', '已完成') ?>
                <?php elseif ($order['status'] === 'cancelled'): ?>
                    <i class="fas fa-times-circle"></i> <?= t('status.cancelled', '已取消') ?>
                <?php elseif ($order['status'] === 'refunded'): ?>
                    <i class="fas fa-undo"></i> <?= t('status.refunded', '已退款') ?>
                <?php endif; ?>
            </span>
        </div>
        
        <div class="order-body">
            <div class="order-items">
                <?php 
                $orderItems = model('App\Models\OrderItemModel')->getByOrder($order['id']);
                foreach (array_slice($orderItems, 0, 4) as $item): 
                ?>
                <div class="order-item">
                    <span class="item-spec"><?= esc(spec_label($item['spec_name'])) ?></span>
                    <span class="item-qty">x <?= $item['quantity'] ?></span>
                </div>
                <?php endforeach; ?>
                <?php if (count($orderItems) > 4): ?>
                <div class="order-item" style="color:#999;">
                    <?= t('orders.more', '及其他 {count} 項...', ['{count}' => (string) (count($orderItems) - 4)]) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="order-footer">
            <div class="total">
                <?= t('orders.total', '總金額:') ?> <span>$<?= number_format($order['total_amount'], 2) ?></span>
            </div>
            <a href="<?= base_url('product/order/' . $order['id']) ?>" class="btn btn-primary btn-sm btn-detail">
                <i class="fas fa-eye"></i> <?= t('common.view_details', '查看詳情') ?>
            </a>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php endif; ?>
</div>

<?= $this->endSection() ?>