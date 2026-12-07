<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 15px;
    }
    
    .report-card {
        background: #fff;
        border-radius: var(--admin-radius);
        box-shadow: var(--admin-shadow);
        padding: 25px;
        text-align: center;
        transition: var(--admin-transition);
        border: 2px solid transparent;
        cursor: pointer;
    }
    
    .report-card:hover {
        border-color: var(--admin-accent);
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
    }
    
    .report-card .icon {
        font-size: 48px;
        color: var(--admin-accent);
        margin-bottom: 12px;
    }
    
    .report-card h3 {
        font-size: 17px;
        margin-bottom: 6px;
    }
    
    .report-card p {
        font-size: 13px;
        color: var(--admin-text-light);
        margin-bottom: 15px;
    }
    
    .report-card .btn-admin {
        width: 100%;
        justify-content: center;
    }
    
    .school-filter-form {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: flex-end;
        padding: 15px 0 5px;
        border-top: 1px solid var(--admin-border);
        margin-top: 10px;
    }
    .school-filter-form .form-group {
        margin-bottom: 0;
    }
    .school-filter-form select {
        padding: 8px 14px;
        border: 2px solid var(--admin-border);
        border-radius: 6px;
        font-size: 14px;
        min-width: 200px;
    }
    .school-filter-form select:focus {
        border-color: var(--admin-accent);
        outline: none;
    }
    .school-filter-form .btn-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title"><i class="fas fa-chart-bar"></i> 報表中心</div>
    <p style="color:var(--admin-text-light); font-size:14px; margin-bottom:20px;">
        選擇以下報表類型，查看詳細數據
    </p>
    
    <div class="reports-grid">
        <!-- 學生訂購總表 -->
        <div class="report-card">
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <h3>學生訂購總表</h3>
            <p>按班別及學生列出詳細訂購金額，方便財務對帳</p>
            <a href="<?= base_url('admin/reports/student-orders') ?>" class="btn-admin btn-admin-primary">
                <i class="fas fa-eye"></i> 查看
            </a>
        </div>
        
        <!-- 相片數量整合表 -->
        <div class="report-card">
            <div class="icon"><i class="fas fa-images"></i></div>
            <h3>相片數量整合表</h3>
            <p>跨班別不分學生進行全局加總，用於物流沖印</p>
            <a href="<?= base_url('admin/reports/photo-summary') ?>" class="btn-admin btn-admin-primary">
                <i class="fas fa-eye"></i> 查看
            </a>
        </div>
        
        <!-- 財務統計 -->
        <div class="report-card">
            <div class="icon"><i class="fas fa-coins"></i></div>
            <h3>財務統計</h3>
            <p>按日期範圍統計訂單金額、付款方式分佈</p>
            <a href="<?= base_url('admin/reports/financial') ?>" class="btn-admin btn-admin-primary">
                <i class="fas fa-eye"></i> 查看
            </a>
        </div>
		
		<div class="report-card">
			<div class="icon"><i class="fas fa-sliders-h"></i></div>
			<h3>自定義報表</h3>
			<p>自由組合篩選條件，生成專屬報表</p>
			<a href="<?= base_url('admin/reports/custom') ?>" class="btn-admin btn-admin-primary">
				<i class="fas fa-magic"></i> 開始自訂
			</a>
		</div>

    </div>
</div>

<!-- ✅ 快速篩選 - 修復版 -->
<div class="admin-card">
    <div class="card-title"><i class="fas fa-filter"></i> 快速篩選</div>
    <form action="<?= base_url('admin/reports') ?>" method="get" class="school-filter-form">
        <div class="form-group">
            <label style="font-weight:600; font-size:13px; display:block; margin-bottom:4px;">選擇學校</label>
            <select name="school_id" id="reportSchoolSelect">
                <option value="">-- 全部學校 --</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= $id ?>"><?= esc($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
		<div class="form-group">
			<label>開始日期</label>
			<input type="date" name="date_from" value="<?= date('Y-m-01') ?>">
		</div>
		<div class="form-group">
			<label>結束日期</label>
			<input type="date" name="date_to" value="<?= date('Y-m-d') ?>">
		</div>
        <div class="form-group">
            <label style="font-weight:600; font-size:13px; display:block; margin-bottom:4px;">選擇報表</label>
            <select name="report_type" id="reportTypeSelect">
                <option value="student-orders">📊 學生訂購總表</option>
                <option value="photo-summary">📸 相片數量整合表</option>
                <option value="financial">💰 財務統計</option>
            </select>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="fas fa-arrow-right"></i> 查看報表
            </button>
            <a href="<?= base_url('admin/reports') ?>" class="btn-admin btn-admin-secondary">
                <i class="fas fa-undo"></i> 重設
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.school-filter-form');
    const schoolSelect = document.getElementById('reportSchoolSelect');
    const typeSelect = document.getElementById('reportTypeSelect');
    
    form.addEventListener('submit', function(e) {
		e.preventDefault();
		
		const schoolId = schoolSelect.value;
		const reportType = typeSelect.value;
		const dateFrom = document.querySelector('input[name="date_from"]').value;
		const dateTo = document.querySelector('input[name="date_to"]').value;
		
		const baseUrl = '<?= base_url("admin/reports") ?>/' + reportType;
		const params = new URLSearchParams();
		
		if (schoolId) params.set('school_id', schoolId);
		if (dateFrom) params.set('date_from', dateFrom);
		if (dateTo) params.set('date_to', dateTo);
		
		window.location.href = baseUrl + (params.toString() ? '?' + params.toString() : '');
	});
});
</script>

<?= $this->endSection() ?>