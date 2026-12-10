<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? '管理後台' ?> - Studio One</title>
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico') ?>">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --admin-primary: #1a1a2e;
            --admin-secondary: #16213e;
            --admin-accent: #E88A2A;
            --admin-bg: #f0f2f5;
            --admin-card: #fff;
            --admin-text: #333;
            --admin-text-light: #666;
            --admin-border: #e8e8e8;
            --admin-shadow: 0 2px 10px rgba(0,0,0,0.08);
            --admin-radius: 8px;
            --admin-transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', 'Microsoft JhengHei', sans-serif;
            background: var(--admin-bg);
            color: var(--admin-text);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: var(--admin-primary);
            color: #fff;
            min-height: 100vh;
            padding: 20px 0;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .admin-sidebar .brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .admin-sidebar .brand img {
            height: 40px;
            width: auto;
            max-width: 160px;
            background: #fff;
            border-radius: 6px;
            padding: 4px;
        }
        
        .admin-sidebar .brand .brand-name {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            display: block;
            margin-top: 5px;
        }
        
        .admin-sidebar .brand .brand-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }
        
        .admin-sidebar .nav-section {
            padding: 0 15px;
        }
        
        .admin-sidebar .nav-section .section-title {
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 10px 10px 5px;
            letter-spacing: 1px;
        }
        
        .admin-sidebar .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: var(--admin-radius);
            transition: var(--admin-transition);
            margin-bottom: 2px;
            font-size: 14px;
        }
        
        .admin-sidebar .nav-item:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        
        .admin-sidebar .nav-item.active {
            background: var(--admin-accent);
            color: #fff;
        }
        
        .admin-sidebar .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        .admin-sidebar .nav-item .badge {
            margin-left: auto;
            background: rgba(255,255,255,0.15);
            padding: 1px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        /* 子選單樣式 */
        .admin-sidebar .nav-submenu {
            margin-left: 12px;
            padding-left: 12px;
            border-left: 2px solid rgba(255,255,255,0.1);
            margin-bottom: 4px;
        }
        
        .admin-sidebar .nav-submenu .nav-item {
            padding: 7px 12px;
            font-size: 13px;
        }
        
        .admin-sidebar .logout-link {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            padding: 20px 30px 40px;
            min-width: 0;
        }
        
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--admin-border);
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .admin-topbar h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--admin-text);
        }
        
        .admin-topbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            color: var(--admin-text-light);
        }
        
        .admin-topbar .user-info .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--admin-accent);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .admin-topbar .user-info a {
            color: var(--admin-text-light);
            text-decoration: none;
            transition: var(--admin-transition);
        }
        
        .admin-topbar .user-info a:hover {
            color: var(--admin-accent);
        }
        
        /* Cards */
        .admin-card {
            background: var(--admin-card);
            border-radius: var(--admin-radius);
            box-shadow: var(--admin-shadow);
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .admin-card .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--admin-text);
        }
        
        .admin-card .card-title i {
            color: var(--admin-accent);
            margin-right: 8px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: var(--admin-card);
            border-radius: var(--admin-radius);
            padding: 20px 25px;
            box-shadow: var(--admin-shadow);
            border-left: 4px solid var(--admin-accent);
        }
        
        .stat-card .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: var(--admin-text);
        }
        
        .stat-card .stat-label {
            font-size: 13px;
            color: var(--admin-text-light);
            margin-top: 2px;
        }
        
        .stat-card .stat-icon {
            float: right;
            font-size: 32px;
            color: rgba(232, 138, 42, 0.2);
        }
        
        /* Tables */
        .table-responsive {
            overflow-x: auto;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .admin-table th {
            text-align: left;
            padding: 10px 12px;
            background: var(--admin-bg);
            font-weight: 600;
            border-bottom: 2px solid var(--admin-border);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--admin-text-light);
        }
        
        .admin-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--admin-border);
            vertical-align: middle;
        }
        
        .admin-table tr:hover {
            background: rgba(232, 138, 42, 0.03);
        }
        
        .admin-table .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        /* Buttons */
        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: var(--admin-transition);
            font-family: inherit;
        }
        
        .btn-admin-primary {
            background: var(--admin-accent);
            color: #fff;
        }
        
        .btn-admin-primary:hover {
            background: #d17a1e;
            color: #fff;
        }
        
        .btn-admin-success {
            background: #28a745;
            color: #fff;
        }
        
        .btn-admin-success:hover {
            background: #218838;
            color: #fff;
        }
        
        .btn-admin-danger {
            background: #dc3545;
            color: #fff;
        }
        
        .btn-admin-danger:hover {
            background: #c82333;
            color: #fff;
        }
        
        .btn-admin-secondary {
            background: #6c757d;
            color: #fff;
        }
        
        .btn-admin-secondary:hover {
            background: #5a6268;
            color: #fff;
        }
        
        .btn-admin-sm {
            padding: 4px 12px;
            font-size: 12px;
        }
        
        /* Forms */
        .admin-form .form-group {
            margin-bottom: 18px;
        }
        
        .admin-form .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 4px;
            font-size: 14px;
        }
        
        .admin-form .form-group .required {
            color: #dc3545;
        }
        
        .admin-form .form-group input,
        .admin-form .form-group select,
        .admin-form .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--admin-border);
            border-radius: 6px;
            font-size: 14px;
            transition: var(--admin-transition);
            font-family: inherit;
        }
        
        .admin-form .form-group input:focus,
        .admin-form .form-group select:focus,
        .admin-form .form-group textarea:focus {
            border-color: var(--admin-accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(232, 138, 42, 0.1);
        }
        
        .admin-form .form-group .help-text {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
        }
        
        .admin-form .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                min-height: auto;
                height: auto;
                position: relative;
                padding: 10px 0;
            }
            
            .admin-sidebar .brand {
                padding: 0 15px 15px;
            }
            
            .admin-sidebar .nav-section {
                padding: 0 10px;
            }
            
            .admin-main {
                padding: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .admin-form .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    
    <?= $this->renderSection('admin_styles') ?>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="brand">
        <img src="<?= site_logo_url() ?>" alt="Studio One">
        <span class="brand-name">Studio One</span>
        <span class="brand-sub">管理後台</span>
    </div>
    
    <nav class="nav-section">
        <div class="section-title">主要功能</div>
        <a href="<?= base_url('admin') ?>" class="nav-item <?= current_url() == base_url('admin') ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> 儀表板
        </a>
        <a href="<?= base_url('admin/roster') ?>" class="nav-item <?= strpos(current_url(), 'roster') !== false ? 'active' : '' ?>">
            <i class="fas fa-users"></i> 名冊管理
        </a>
        <a href="<?= base_url('admin/photos') ?>" class="nav-item <?= strpos(current_url(), 'photos') !== false ? 'active' : '' ?>">
            <i class="fas fa-images"></i> 相片管理
        </a>
        <a href="<?= base_url('admin/orders') ?>" class="nav-item <?= strpos(current_url(), 'orders') !== false ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> 訂單管理
        </a>
        <a href="<?= base_url('admin/reports') ?>" class="nav-item <?= strpos(current_url(), 'reports') !== false ? 'active' : '' ?>">
            <i class="fas fa-chart-bar"></i> 報表中心
        </a>
    </nav>
    
    <!-- ✅ 內容管理（含子選單） -->
    <nav class="nav-section">
        <div class="section-title">內容管理</div>
        <a href="<?= base_url('admin/content') ?>" class="nav-item <?= current_url() == base_url('admin/content') ? 'active' : '' ?>">
            <i class="fas fa-home"></i> 首頁內容
        </a>
        <a href="<?= base_url('admin/content/pages') ?>" class="nav-item <?= strpos(current_url(), 'content/pages') !== false ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i> 頁面內容
        </a>
        <a href="<?= base_url('admin/content/samples') ?>" class="nav-item <?= strpos(current_url(), 'content/samples') !== false ? 'active' : '' ?>">
            <i class="fas fa-images"></i> 產品展示
        </a>
    </nav>
    
    <nav class="nav-section">
        <div class="section-title">設定</div>
        <a href="<?= base_url('admin/specs') ?>" class="nav-item <?= strpos(current_url(), 'specs') !== false ? 'active' : '' ?>">
            <i class="fas fa-tags"></i> 產品規格
        </a>
        <a href="<?= base_url('admin/photo-types') ?>" class="nav-item <?= strpos(current_url(), 'photo-types') !== false ? 'active' : '' ?>">
            <i class="fas fa-layer-group"></i> 相片分類
        </a>
        <a href="<?= base_url('admin/packages') ?>" class="nav-item <?= strpos(current_url(), 'packages') !== false ? 'active' : '' ?>">
            <i class="fas fa-gift"></i> 套餐管理
        </a>
        <a href="<?= base_url('admin/shipping-options') ?>" class="nav-item <?= strpos(current_url(), 'shipping-options') !== false ? 'active' : '' ?>">
            <i class="fas fa-truck"></i> 郵寄選項
        </a>
        <a href="<?= base_url('admin/schools') ?>" class="nav-item <?= current_url() == base_url('admin/schools') ? 'active' : '' ?>">
            <i class="fas fa-school"></i> 學校管理
        </a>
        <a href="<?= base_url('admin/schools/years') ?>" class="nav-item <?= strpos(current_url(), 'admin/schools/years') !== false ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> 學年管理
        </a>
        <a href="<?= base_url('admin/users') ?>" class="nav-item <?= strpos(current_url(), 'admin/users') !== false ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> 用戶管理
        </a>
        <a href="<?= base_url('admin/settings') ?>" class="nav-item <?= strpos(current_url(), 'settings') !== false ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> 系統設定
        </a>
    </nav>
    
    <nav class="nav-section logout-link">
        <a href="<?= base_url('admin/logout') ?>" class="nav-item">
            <i class="fas fa-sign-out-alt"></i> 登出
        </a>
        <a href="<?= base_url() ?>" class="nav-item" style="color:rgba(255,255,255,0.4);">
            <i class="fas fa-arrow-left"></i> 返回網站
        </a>
    </nav>
</aside>

<!-- Main Content -->
<main class="admin-main">
    <div class="admin-topbar">
        <h1><?= $page_title ?? '管理後台' ?></h1>
        <div class="user-info">
            <span><i class="fas fa-user"></i> <?= session()->get('admin_name') ?? '管理員' ?></span>
            <span class="avatar"><?= mb_substr(session()->get('admin_name') ?? 'A', 0, 1, 'UTF-8') ?></span>
        </div>
    </div>
    
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="admin-card" style="background:#d4edda; border:1px solid #c3e6cb; color:#155724; padding:15px 20px; margin-bottom:20px;">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
    <div class="admin-card" style="background:#f8d7da; border:1px solid #f5c6cb; color:#721c24; padding:15px 20px; margin-bottom:20px;">
        <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
    </div>
    <?php endif; ?>
    
    <?= $this->renderSection('admin_content') ?>
</main>

<script>
// 確認刪除
function confirmDelete(message = '確定要刪除此項目嗎？') {
    return confirm(message);
}

// 自動關閉 Flash 訊息
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.admin-card .flash-message').forEach(function(el) {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 500);
        });
    }, 5000);
});
</script>

<?= $this->renderSection('admin_scripts') ?>

</body>
</html>