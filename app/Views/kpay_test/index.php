<?= $this->extend('admin/layout/admin_header') ?>

<?= $this->section('admin_styles') ?>
<style>
    .test-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .test-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .test-header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .test-header p {
        opacity: 0.9;
        font-size: 14px;
    }

    .config-info {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .config-info h3 {
        font-size: 16px;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eef2f6;
    }

    .config-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 12px;
    }

    .config-item {
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }

    .config-item .label {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .config-item .value {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        color: #1a1a2e;
        word-break: break-all;
    }

    .test-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-test {
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-test:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-test-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
    }

    .btn-test-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-test-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #fff;
    }

    .btn-test-success:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34, 197, 94, 0.4);
    }

    .btn-test-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
    }

    .btn-test-warning:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
    }

    .btn-test-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #fff;
    }

    .btn-test-danger:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
    }

    .test-result {
        background: #fff;
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: none;
    }

    .test-result.show {
        display: block;
        animation: slideUp 0.3s ease;
    }

    .test-result.success {
        border-left: 4px solid #22c55e;
    }

    .test-result.error {
        border-left: 4px solid #ef4444;
    }

    .test-result-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #eef2f6;
    }

    .test-result-header .icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .test-result.success .icon {
        background: #dcfce7;
        color: #22c55e;
    }

    .test-result.error .icon {
        background: #fee2e2;
        color: #ef4444;
    }

    .test-result-header h3 {
        margin: 0;
        font-size: 18px;
        color: #1a1a2e;
    }

    .test-result-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .detail-item {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-item .label {
        font-weight: 600;
        font-size: 13px;
        color: #475569;
    }

    .detail-item .value {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        color: #1a1a2e;
        word-break: break-all;
        white-space: pre-wrap;
    }

    .detail-item .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .status-badge.ok {
        background: #dcfce7;
        color: #15803d;
    }

    .status-badge.error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-badge.info {
        background: #dbeafe;
        color: #1e40af;
    }

    .test-loading {
        display: none;
        text-align: center;
        padding: 40px;
    }

    .test-loading.show {
        display: block;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #eef2f6;
        border-top-color: #667eea;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto 16px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .result-link {
        display: inline-block;
        margin-top: 8px;
        padding: 8px 16px;
        background: #667eea;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .result-link:hover {
        background: #5568d3;
        color: #fff;
    }

    @media (max-width: 768px) {
        .detail-item {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .btn-test {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('admin_content') ?>

<div class="test-container">
    
    <!-- 標題 -->
    <div class="test-header">
        <h1>🧪 KPay 測試工具</h1>
        <p>逐步測試 KPay 金鑰、簽名、API 連線是否正常運作</p>
    </div>

    <!-- 當前設定 -->
    <div class="config-info">
        <h3>📋 當前設定</h3>
        <div class="config-grid">
            <div class="config-item">
                <div class="label">商戶編號</div>
                <div class="value"><?= esc($merchant_code ?: '（未設定）') ?></div>
            </div>
            <div class="config-item">
                <div class="label">API URL</div>
                <div class="value"><?= esc($api_url ?: '（未設定）') ?></div>
            </div>
            <div class="config-item">
                <div class="label">測試模式</div>
                <div class="value"><?= $test_mode == '1' ? '✅ 開啟' : '❌ 關閉' ?></div>
            </div>
            <div class="config-item">
                <div class="label">私鑰路徑</div>
                <div class="value"><?= esc($private_key_path) ?></div>
            </div>
            <div class="config-item">
                <div class="label">公鑰路徑</div>
                <div class="value"><?= esc($public_key_path) ?></div>
            </div>
        </div>
    </div>

    <!-- 測試按鈕 -->
    <div class="test-buttons">
        <button class="btn-test btn-test-primary" onclick="runTest('all')">
            <i class="fas fa-play"></i> 執行完整測試
        </button>
        <button class="btn-test btn-test-success" onclick="runTest('keys')">
            <i class="fas fa-key"></i> 1. 測試金鑰載入
        </button>
        <button class="btn-test btn-test-warning" onclick="runTest('signature')">
            <i class="fas fa-signature"></i> 2. 測試簽名產生
        </button>
        <button class="btn-test btn-test-danger" onclick="runTest('order')">
            <i class="fas fa-shopping-cart"></i> 3. 測試建立訂單
        </button>
    </div>

    <!-- 載入中 -->
    <div class="test-loading" id="testLoading">
        <div class="spinner"></div>
        <p>測試中，請稍候...</p>
    </div>

    <!-- 測試結果 -->
    <div id="testResults"></div>

</div>

<script>
async function runTest(type) {
    const loading = document.getElementById('testLoading');
    const results = document.getElementById('testResults');
    
    loading.classList.add('show');
    results.innerHTML = '';
    
    // 停用所有按鈕
    document.querySelectorAll('.btn-test').forEach(b => b.disabled = true);

    try {
        let endpoint = '';
        switch (type) {
            case 'keys':
                endpoint = '<?= base_url("kpay-test/test-keys") ?>';
                break;
            case 'signature':
                endpoint = '<?= base_url("kpay-test/test-signature") ?>';
                break;
            case 'order':
                endpoint = '<?= base_url("kpay-test/test-order") ?>';
                break;
            case 'all':
            default:
                endpoint = '<?= base_url("kpay-test/test-all") ?>';
        }

        const response = await fetch(endpoint);
        const data = await response.json();

        loading.classList.remove('show');

        if (type === 'all') {
            // 顯示所有結果
            (data.results || []).forEach(result => {
                renderResult(result, results);
            });
        } else {
            renderResult(data, results);
        }

    } catch (error) {
        loading.classList.remove('show');
        results.innerHTML = `
            <div class="test-result error show">
                <div class="test-result-header">
                    <div class="icon"><i class="fas fa-times"></i></div>
                    <div>
                        <h3>❌ 測試失敗</h3>
                        <p>${error.message}</p>
                    </div>
                </div>
            </div>
        `;
    }

    // 重新啟用按鈕
    document.querySelectorAll('.btn-test').forEach(b => b.disabled = false);
}

function renderResult(result, container) {
    const success = result.success ?? false;
    const step = result.step || '測試';
    
    let html = `
        <div class="test-result ${success ? 'success' : 'error'} show">
            <div class="test-result-header">
                <div class="icon">
                    <i class="fas ${success ? 'fa-check' : 'fa-times'}"></i>
                </div>
                <div>
                    <h3>${success ? '✅' : '❌'} ${step}</h3>
                    <p>${success ? '測試通過' : '測試失敗'}</p>
                </div>
            </div>
    `;

    if (result.message) {
        html += `
            <div class="detail-item">
                <div class="label">訊息</div>
                <div class="value">${escapeHtml(result.message)}</div>
            </div>
        `;
    }

    if (result.details && Array.isArray(result.details)) {
        result.details.forEach(detail => {
            const statusClass = detail.status || 'info';
            const statusText = {
                'ok': '✅ 成功',
                'error': '❌ 錯誤',
                'info': 'ℹ️ 資訊'
            }[statusClass] || '資訊';

            html += `
                <div class="detail-item">
                    <div class="label">${escapeHtml(detail.name || '')}</div>
                    <div class="value">
                        <span class="status-badge ${statusClass}">${statusText}</span>
                        <div style="margin-top: 4px;">${escapeHtml(detail.value || '')}</div>
                        ${detail.message ? `<div style="margin-top: 4px; color: #64748b;">${escapeHtml(detail.message)}</div>` : ''}
                        ${detail.link ? `<a href="${detail.link}" target="_blank" class="result-link">前往收銀台 →</a>` : ''}
                    </div>
                </div>
            `;
        });
    }

    if (result.trace) {
        html += `
            <div class="detail-item">
                <div class="label">錯誤追蹤</div>
                <div class="value" style="background: #f8fafc; padding: 12px; border-radius: 6px; font-size: 11px;">${escapeHtml(result.trace)}</div>
            </div>
        `;
    }

    html += `</div>`;
    
    container.insertAdjacentHTML('beforeend', html);
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}
</script>

<?= $this->endSection() ?>