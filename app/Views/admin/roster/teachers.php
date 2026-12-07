<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    /* ============================================================
       老師列表專用樣式
    ============================================================ */
    .teacher-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    .teacher-stats .stat-item {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #e9ecef;
        text-align: center;
        transition: all 0.3s ease;
    }
    .teacher-stats .stat-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .teacher-stats .stat-item .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
    }
    .teacher-stats .stat-item .stat-number .highlight {
        color: #e88a2a;
    }
    .teacher-stats .stat-item .stat-label {
        font-size: 13px;
        color: #999;
        margin-top: 2px;
    }
    .teacher-stats .stat-item .stat-icon {
        font-size: 24px;
        color: #ffc107;
        display: block;
        margin-bottom: 6px;
    }
    
    .teacher-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        padding: 16px 20px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .teacher-card:hover {
        border-color: #ffc107;
        box-shadow: 0 2px 12px rgba(255, 193, 7, 0.15);
        transform: translateX(4px);
    }
    .teacher-card .teacher-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .teacher-card .teacher-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        flex-shrink: 0;
    }
    .teacher-card .teacher-details .teacher-name {
        font-weight: 600;
        font-size: 16px;
        color: #1a1a2e;
    }
    .teacher-card .teacher-details .teacher-meta {
        font-size: 13px;
        color: #999;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 2px;
    }
    .teacher-card .teacher-details .teacher-meta .meta-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .teacher-card .teacher-details .teacher-meta .meta-item i {
        font-size: 12px;
        color: #ccc;
    }
    .teacher-card .teacher-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .teacher-card .teacher-actions .btn {
        font-size: 12px;
        padding: 4px 14px;
        border-radius: 6px;
    }
    
    .teacher-badge-lg {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffc107;
        color: #333;
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    
    .empty-teachers-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    .empty-teachers-state i {
        font-size: 64px;
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }
    .empty-teachers-state h4 {
        color: #666;
        margin-bottom: 6px;
    }
    .empty-teachers-state p {
        font-size: 14px;
    }
    
    /* 響應式 */
    @media (max-width: 768px) {
        .teacher-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .teacher-card .teacher-actions {
            width: 100%;
            justify-content: flex-start;
        }
        .teacher-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 480px) {
        .teacher-stats {
            grid-template-columns: 1fr;
        }
        .teacher-card .teacher-info {
            width: 100%;
        }
        .teacher-card .teacher-avatar {
            width: 40px;
            height: 40px;
            font-size: 15px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="admin-card">
    <div class="card-title">
        <i class="fas fa-chalkboard-teacher" style="color:#ffc107;"></i> 老師列表
        <span class="badge bg-warning text-dark ms-2"><?= $teacher_count ?? 0 ?> 位</span>
        <a href="<?= base_url('admin/roster') ?>" class="btn btn-sm btn-outline-secondary ms-auto">
            <i class="fas fa-arrow-left"></i> 返回名冊
        </a>
    </div>
    
    <!-- ============================================================
        統計資訊
    ============================================================ -->
    <div class="teacher-stats">
        <div class="stat-item">
            <span class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></span>
            <div class="stat-number"><?= $teacher_count ?? 0 ?></div>
            <div class="stat-label">總老師人數</div>
        </div>
        <div class="stat-item">
            <span class="stat-icon"><i class="fas fa-school"></i></span>
            <div class="stat-number">
                <?php 
                $schoolIds = array_unique(array_column($teachers ?? [], 'school_id'));
                echo count($schoolIds);
                ?>
            </div>
            <div class="stat-label">學校數量</div>
        </div>
        <div class="stat-item">
            <span class="stat-icon"><i class="fas fa-users"></i></span>
            <div class="stat-number">
                <?php 
                $classes = array_unique(array_filter(array_column($teachers ?? [], 'class_name')));
                echo count($classes);
                ?>
            </div>
            <div class="stat-label">任教班別</div>
        </div>
    </div>
    
    <!-- ============================================================
        篩選
    ============================================================ -->
    <form method="get" action="<?= base_url('admin/roster/teachers') ?>" class="row g-3 mb-4">
        <div class="col-md-4">
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- 所有學校 --</option>
                <?php foreach ($schools as $id => $name): ?>
                <option value="<?= $id ?>" <?= ($selected_school ?? 0) == $id ? 'selected' : '' ?>>
                    <?= esc($name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="🔍 搜尋老師姓名..." 
                   value="<?= esc($search ?? '') ?>">  <!-- ✅ 使用 $search 替代 $this->request -->
        </div>
        <div class="col-md-4 text-end">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-search"></i> 搜尋
            </button>
            <a href="<?= base_url('admin/roster/teachers') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-undo"></i> 重設
            </a>
            <button type="button" class="btn btn-success btn-sm" onclick="location.href='<?= base_url('admin/roster') ?>'">
                <i class="fas fa-users"></i> 管理名冊
            </button>
        </div>
    </form>
    
    <!-- ============================================================
        老師列表
    ============================================================ -->
    <?php if (!empty($teachers)): ?>
        <?php foreach ($teachers as $teacher): ?>
        <div class="teacher-card">
            <div class="teacher-info">
                <div class="teacher-avatar">
                    <?= mb_substr($teacher['name'], 0, 1, 'UTF-8') ?>
                </div>
                <div class="teacher-details">
                    <div class="teacher-name">
                        <?= esc($teacher['name']) ?>
                        <span class="teacher-badge-lg ms-2" style="font-size:11px; padding:2px 12px;">
                            <i class="fas fa-chalkboard-teacher"></i> 老師
                        </span>
                    </div>
                    <div class="teacher-meta">
                        <span class="meta-item">
                            <i class="fas fa-school"></i>
                            <?= esc($teacher['school_name'] ?? '未設定學校') ?>
                        </span>
                        <?php if (!empty($teacher['class_name'])): ?>
                        <span class="meta-item">
                            <i class="fas fa-users"></i>
                            任教班別: <?= esc($teacher['class_name']) ?>
                        </span>
                        <?php endif; ?>
                        <span class="meta-item">
                            <i class="fas fa-id-card"></i>
                            <?= esc($teacher['account']) ?>
                        </span>
                        <?php if (!empty($teacher['parent_phone'])): ?>
                        <span class="meta-item">
                            <i class="fas fa-phone"></i>
                            <?= esc($teacher['parent_phone']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="teacher-actions">
                <a href="<?= base_url('admin/roster?school_id=' . $teacher['school_id'] . '&class=' . urlencode($teacher['class_name'] ?? '')) ?>" 
                   class="btn btn-outline-primary btn-sm" title="查看班級學生">
                    <i class="fas fa-users"></i> 班級
                </a>
                <button type="button" 
                        class="btn btn-outline-warning btn-sm" 
                        onclick="removeTeacher(<?= (int)$teacher['id'] ?>, '<?= esc($teacher['name'], 'js') ?>')">
                    <i class="fas fa-user-graduate"></i> 取消老師
                </button>
                <button type="button" 
                        class="btn btn-outline-danger btn-sm" 
                        onclick="deleteTeacher(<?= (int)$teacher['id'] ?>, '<?= esc($teacher['name'], 'js') ?>')">
                    <i class="fas fa-trash"></i> 刪除
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-teachers-state">
            <i class="fas fa-chalkboard-teacher"></i>
            <h4>暫無老師</h4>
            <p>
                <?php if (!empty($selected_school)): ?>
                    此學校尚未設定任何老師
                <?php else: ?>
                    請從上方選擇學校，或到 <a href="<?= base_url('admin/roster') ?>">名冊管理</a> 設定老師
                <?php endif; ?>
            </p>
            <a href="<?= base_url('admin/roster') ?>" class="btn btn-primary btn-sm mt-3">
                <i class="fas fa-users"></i> 前往名冊管理
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('admin_scripts') ?>
<script>
// ============================================================
// 1. 取消老師身份
// ============================================================
function removeTeacher(studentId, studentName) {
    if (!confirm(`確定要取消「${studentName}」的老師身份嗎？`)) return;
    
    fetch('<?= base_url("admin/roster/toggleTeacher") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', `✅ 已取消「${studentName}」的老師身份`);
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('error', data.message || '操作失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Remove teacher error:', error);
    });
}

function deleteTeacher(studentId, studentName) {
    if (!confirm(`⚠️ 確定要刪除老師「${studentName}」嗎？此操作無法復原！`)) return;

    fetch('<?= base_url("admin/roster/delete") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ student_id: studentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', `✅ 已刪除「${studentName}」`);
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('error', data.message || '刪除失敗');
        }
    })
    .catch(error => {
        showToast('error', '網路錯誤，請稍後再試');
        console.error('Delete teacher error:', error);
    });
}

// ============================================================
// 2. Toast 提示
// ============================================================
function showToast(type, message) {
    document.querySelectorAll('.toast-message').forEach(el => el.remove());
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    const colors = {
        success: '#28a745',
        error: '#dc3545',
        warning: '#ffc107',
        info: '#17a2b8'
    };
    
    const toast = document.createElement('div');
    toast.className = 'toast-message';
    toast.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 14px 24px;
        border-radius: 10px;
        color: ${type === 'warning' ? '#333' : '#fff'};
        font-size: 14px;
        font-weight: 500;
        z-index: 99999;
        box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        animation: slideInRight 0.4s ease;
        max-width: 420px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: ${colors[type] || '#6c757d'};
        border-left: 4px solid rgba(255,255,255,0.3);
        cursor: pointer;
    `;
    toast.innerHTML = `<i class="fas ${icons[type] || 'fa-info-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    
    // 點擊關閉
    toast.addEventListener('click', () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 400);
    });
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        toast.style.transition = 'all 0.4s ease';
        setTimeout(() => toast.remove(), 500);
    }, 3500);
}

// ============================================================
// 3. 鍵盤快捷鍵
// ============================================================
document.addEventListener('keydown', function(e) {
    // Escape 返回名冊
    if (e.key === 'Escape') {
        window.location.href = '<?= base_url("admin/roster") ?>';
    }
});

// ============================================================
// 4. 初始化
// ============================================================
console.log('✅ 老師列表頁面已初始化');
console.log(`👨‍🏫 共 ${document.querySelectorAll('.teacher-card').length} 位老師`);
</script>

<style>
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
</style>
<?= $this->endSection() ?>