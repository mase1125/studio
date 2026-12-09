<?php

namespace App\Filters;

use CodeIgniter\Filters\CSRF as BaseCSRF;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CSRF extends BaseCSRF
{
    /**
     * ✅ 排除的路由清單（不進行 CSRF 驗證）
     */
    protected $except = [
        // 外部回調
        'payment/kpay/callback',

        // 前台表單
        'contact',
        'contact/*',

        // 前台 AJAX
        'product/add-to-cart',
        'product/remove-from-cart',
        'product/update-cart',

        // 相片管理 AJAX
        'admin/photos/search-student',
        'admin/photos/bulk-update',
        'admin/photos/bulk-update-class',
        'admin/photos/bulk-update-year',
        'admin/photos/bulk-update-type',
        'admin/photos/bulk-update-photo-type',
        'admin/photos/bulk-update-specs',
        'admin/photos/bulk-sort',
        'admin/photos/bulk-delete',
        'admin/photos/bulk-export',
        'admin/photos/wizard-submit',
        'admin/photos/get-filtered-ids',
        'admin/photos/toggle-package/*',
        'admin/photos/delete/*',
        'admin/photos/regenerate-thumbnail/*',
        'admin/photos/regenerate-all-thumbs',
        'admin/photos/upload/submit',
        'admin/photos/clear-filters',

        // 名冊管理 AJAX
        'admin/roster/toggleTeacher',
        'admin/roster/bulkSetTeacher',
        'admin/roster/resetPin',
        'admin/roster/bulkResetPin',
        'admin/roster/toggleStatus',
        'admin/roster/bulkToggleStatus',
        'admin/roster/delete',
        'admin/roster/bulkDelete',
        'admin/roster/addTeacher',
        'admin/roster/parse-preview',
        'admin/roster/import-submit',
        'admin/roster/clear-filters',

        // 產品規格 AJAX
        'admin/specs/add',
        'admin/specs/edit/*',
        'admin/specs/delete/*',
        'admin/specs/toggle-status/*',
        'admin/specs/duplicate',
        'admin/specs/bulk-toggle-status',
        'admin/specs/bulk-delete',

        // 內容管理 AJAX
        'admin/content/upload-banner',
        'admin/content/upload-category-photo/*',
        'admin/content/attach-existing-photo/*',
        'admin/content/add-service',
        'admin/content/save-service-gallery/*',
        'admin/content/delete-service/*',
        'admin/content/add-video',
        'admin/content/delete-video/*',
        'admin/content/add-category',
        'admin/content/delete-category/*',
        'admin/content/delete-category-photo/*',
        'admin/content/save-page',
        'admin/content/update-sample-page',

        // 系統設定 AJAX
        'admin/settings/upload-logo',
        'admin/settings/upload-favicon',
        'admin/settings/upload-about-image',
        'admin/settings/upload-editor-image',

        // 訂單管理 AJAX
        'admin/orders/update-status',
        'admin/orders/bulk-confirm-school',

        // 報表 AJAX
        'admin/reports/clear-filters',
        'admin/reports/save-preset',
        'admin/reports/get-presets',
        'admin/reports/delete-preset/*',

        // 學校管理 AJAX
        'admin/schools/clear-filters',
        'admin/schools/add',
        'admin/schools/edit/*',
        'admin/schools/delete/*',
        'admin/schools/years/add',
        'admin/schools/years/edit/*',
        'admin/schools/years/delete/*',
        'admin/schools/years/set-current/*',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = $request->getUri()->getPath();
        $uri = ltrim($uri, '/');

        // ✅ 檢查是否在排除清單
        foreach ($this->except as $pattern) {
            if ($this->matches($uri, $pattern)) {
                return;   // 跳過 CSRF
            }
        }

        // ✅ AJAX 請求跳過 CSRF
        if ($request->isAJAX()) {
            return;
        }

        // 執行原生 CSRF 驗證
        return parent::before($request, $arguments);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // 不做任何事
    }

    /**
     * 檢查 URI 是否匹配模式
     */
    private function matches($uri, $pattern)
    {
        // 完全匹配
        if ($uri === $pattern) {
            return true;
        }

        // 萬用字元匹配
        if (strpos($pattern, '*') !== false) {
            $regex = str_replace('/', '\/', $pattern);
            $regex = str_replace('*', '.*', $regex);
            return preg_match('#^' . $regex . '$#', $uri) === 1;
        }

        return false;
    }
}