<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'          => \App\Filters\CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'login'         => \App\Filters\LoginFilter::class,
        'admin'         => \App\Filters\AdminFilter::class,
        'locale'        => \App\Filters\LocaleFilter::class,
    ];

    // ============================================================
    // ✅ 全域 Filter（在 $globals 中排除）
    // ============================================================
    public $globals = [
        'before' => [
            // 'honeypot',
            'locale',
            'csrf' => [
                'except' => [
                    // ============================================
                    // ✅ 外部回調（必須排除）
                    // ============================================
                    'payment/kpay/callback',

                    // ============================================
                    // ✅ 前台表單
                    // ============================================
                    'contact',
                    'contact/*',

                    // ============================================
                    // ✅ 前台 AJAX（購物車）
                    // ============================================
                    'product/add-to-cart',
                    'product/remove-from-cart',
                    'product/update-cart',

                    // ============================================
                    // ✅ 後台：相片管理 AJAX
                    // ============================================
                    'admin/photos/delete/*',
                    'admin/photos/regenerate-thumbnail/*',
                    'admin/photos/regenerate-all-thumbs',
                    'admin/photos/bulk-update',
                    'admin/photos/bulk-update-class',     // ✅ 補上
                    'admin/photos/bulk-update-year',      // ✅ 補上
                    'admin/photos/bulk-update-type',      // ✅ 補上

                    'admin/photos/bulk-update-photo-type',
                    'admin/photos/bulk-update-specs',     // ✅ 補上
                    'admin/photos/bulk-sort',             // ✅ 補上
                    'admin/photos/bulk-delete',           // ✅ 補上
                    'admin/photos/bulk-export',           // ✅ 補上
                    'admin/photos/toggle-package/*',
                    'admin/photos/upload/submit',
                    'admin/photos/search-student',
                    'admin/photos/wizard-submit',         // ✅ 補上
                    'admin/photos/get-filtered-ids',      // ✅ 補上

                    // ============================================
                    // ✅ 後台：名冊管理 AJAX
                    // ============================================
                    'admin/roster/toggleTeacher',          // ✅ 修正（沒有 -）
                    'admin/roster/bulkSetTeacher',         // ✅ 修正
                    'admin/roster/resetPin',               // ✅ 修正（沒有 -）
                    'admin/roster/bulkResetPin',           // ✅ 修正
                    'admin/roster/toggleStatus',           // ✅ 修正
                    'admin/roster/bulkToggleStatus',       // ✅ 修正
                    'admin/roster/delete',
                    'admin/roster/bulkDelete',             // ✅ 補上
                    'admin/roster/addTeacher',
                    'admin/roster/parse-preview',
                    'admin/roster/import-submit',

                    // ============================================
                    // ✅ 後台：產品規格 AJAX
                    // ============================================
                    'admin/specs/add',
                    'admin/specs/edit/*',
                    'admin/specs/delete/*',
                    'admin/specs/toggle-status/*',
                    'admin/specs/duplicate',
                    'admin/specs/bulk-toggle-status',      // ✅ 補上
                    'admin/specs/bulk-delete',             // ✅ 補上

                    // ============================================
                    // ✅ 後台：內容管理 AJAX
                    // ============================================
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

                    // ============================================
                    // ✅ 後台：系統設定 AJAX
                    // ============================================
                    'admin/settings/upload-logo',
                    'admin/settings/upload-favicon',
                    'admin/settings/upload-about-image',
                    'admin/settings/upload-editor-image',

                    // ============================================
                    // ✅ 後台：訂單管理 AJAX
                    // ============================================
                    'admin/orders/update-status',
                    'admin/orders/bulk-confirm-school',

                    // ============================================
                    // ✅ 後台：報表 AJAX
                    // ============================================
                    'admin/reports/clear-filters',
                    'admin/reports/save-preset',
                    'admin/reports/get-presets',
                    'admin/reports/delete-preset/*',

                    // ============================================
                    // ✅ 後台：學校 AJAX
                    // ============================================
                    'admin/schools/clear-filters',
                    'admin/schools/add',
                    'admin/schools/edit/*',
                    'admin/schools/delete/*',
                    'admin/schools/years/add',
                    'admin/schools/years/edit/*',
                    'admin/schools/years/delete/*',
                    'admin/schools/years/set-current/*',

                    // ============================================
                    // ✅ 後台：清除篩選
                    // ============================================
                    'admin/photos/clear-filters',
                    'admin/roster/clear-filters',
                ]
            ],
            // 'invalidchars',
        ],
        'after' => [
            'locale',
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    public $methods = [];

    public $filters = [];
}
