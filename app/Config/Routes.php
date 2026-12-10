<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================
// 啟用自動路由
// ============================================================
$routes->setAutoRoute(true);

// ============================================================
// 管理員登入（不需要過濾器 - 必須在 admin group 之前）
// ============================================================
$routes->get('admin/login', 'Admin\AdminLogin::index');
$routes->post('admin/login', 'Admin\AdminLogin::login');
$routes->get('admin/logout', 'Admin\AdminLogin::logout');

// ============================================================
// 前台
// ============================================================
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
$routes->post('contact', 'Home::contact');
$routes->get('privacy', 'Home::privacy');
$routes->get('terms', 'Home::terms');
$routes->get('shipping', 'Home::shipping');
$routes->get('service-scope', 'Home::serviceScope'); 
$routes->get('sample', 'Sample::index');

// ============================================================
// 語言切換（前台）
// ============================================================
$routes->get('lang/(:segment)', 'Language::change/$1');
$routes->get('language/(:segment)', 'Language::change/$1');

// ============================================================
// ✅ 服務頁面（新增）
// ============================================================
$routes->get('service', 'Service::index');                 // 服務列表頁
$routes->get('service/(:segment)', 'Service::detail/$1');  // 服務詳情頁

// 認證
$routes->get('auth', 'Auth::index');
$routes->get('auth/login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');
$routes->post('auth/reset-pin', 'Auth::resetPin');

// 註冊
$routes->get('register', 'Register::index');
$routes->post('register/submit', 'Register::submit');
$routes->post('register/check-account', 'Register::checkAccount');

// 訂購
$routes->group('product', ['filter' => 'login'], function($routes) {
    $routes->get('/', 'Product::index');
    $routes->get('detail/(:num)', 'Product::detail/$1');
    $routes->post('add-to-cart', 'Product::addToCart');
    $routes->post('set-package', 'Product::setPackage');
    $routes->get('cart', 'Product::cart');
    $routes->post('remove-from-cart', 'Product::removeFromCart');
    $routes->post('update-cart', 'Product::updateCart');
    $routes->get('checkout', 'Product::checkout');
    $routes->post('process-order', 'Product::processOrder');
    $routes->get('orders', 'Product::orders');
    $routes->get('order/(:num)', 'Product::orderDetail/$1');
    $routes->get('photo-specs/(:num)', 'Product::photoSpecs/$1');
});

// ============================================================
// KPay 測試工具
// ============================================================
$routes->group('kpay-test', function($routes) {
    $routes->get('/', 'KpayTest::index');
    $routes->get('test-keys', 'KpayTest::testKeys');
    $routes->get('test-signature', 'KpayTest::testSignature');
    $routes->get('test-order', 'KpayTest::testCreateOrder');
    $routes->get('test-all', 'KpayTest::testAll');
});
$routes->post('payment/kpay/callback', 'Payment::kpayCallback');

// 付款（需要登入）
$routes->group('payment', ['filter' => 'login'], function($routes) {
    $routes->get('kpay/(:num)', 'Payment::kpay/$1');
    $routes->post('kpay/process', 'Payment::kpayProcess');
    $routes->get('kpay/status/(:num)', 'Payment::kpayStatus/$1');
});


// ============================================================
// 管理後台（需要 admin 過濾器）
// ============================================================
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], function($routes) {
    // 現在所有的控制器都會在 App\Controllers\Admin 命名空間下找
    $routes->get('/', 'Dashboard::index');
    $routes->get('clear-cache', 'Dashboard::clearCache');
    $routes->get('system-info', 'Dashboard::systemInfo');
    
    // 不需要再加 Admin\ 前綴了
    $routes->post('content/upload-banner', 'Content::uploadBanner');
    $routes->get('roster/download-template', 'Roster::downloadTemplate');
    // 名冊管理
    $routes->get('roster', 'Roster::index');
    $routes->get('roster/teachers', 'Roster::teachers');
    $routes->get('roster/import', 'Roster::import');
	$routes->post('roster/parse-preview', 'Roster::parsePreview');  
	$routes->post('roster/import-submit', 'Roster::importSubmit');   
    $routes->get('roster/export/(:num)', 'Roster::export/$1');
    $routes->get('roster/downloadPin/(:num)', 'Roster::downloadPin/$1');
    $routes->post('roster/toggleTeacher', 'Roster::toggleTeacher');
	$routes->post('roster/bulkSetTeacher', 'Roster::bulkSetTeacher');
	$routes->post('roster/resetPin', 'Roster::resetPin');
	$routes->post('roster/bulkResetPin', 'Roster::bulkResetPin');
	$routes->post('roster/toggleStatus', 'Roster::toggleStatus');
	$routes->post('roster/bulkToggleStatus', 'Roster::bulkToggleStatus'); 
	$routes->post('roster/delete', 'Roster::delete');
	$routes->post('roster/bulkDelete', 'Roster::bulkDelete');             
    $routes->post('roster/addTeacher', 'Roster::addTeacher');
    // 相片管理
    $routes->get('photos', 'Photos::index');
    $routes->get('photos/upload', 'Photos::upload');
    $routes->post('photos/upload/submit', 'Photos::uploadSubmit');
    $routes->get('photos/edit/(:num)', 'Photos::edit/$1');
    $routes->post('photos/update/(:num)', 'Photos::update/$1');
    $routes->post('photos/delete/(:num)', 'Photos::delete/$1');
    $routes->post('photos/bulk-update', 'Photos::bulkUpdate');
	$routes->post('photos/search-student', 'Photos::searchStudent');
	$routes->post('photos/bulk-update-class', 'Photos::bulkUpdateClass');  
    $routes->post('photos/bulk-update-year', 'Photos::bulkUpdateYear');   
	$routes->post('photos/bulk-update-type', 'Photos::bulkUpdateType');
	$routes->post('photos/bulk-update-photo-type', 'Photos::bulkUpdatePhotoType');
	$routes->get('photos/get-filtered-ids', 'Photos::getFilteredIds');

    // 相片分類管理
    $routes->get('photo-types', 'PhotoTypes::index');
    $routes->post('photo-types/save', 'PhotoTypes::save');
    $routes->post('photo-types/toggle/(:num)', 'PhotoTypes::toggle/$1');
    $routes->post('photo-types/delete/(:num)', 'PhotoTypes::delete/$1');
	
    $routes->post('photos/regenerate-thumbnail/(:num)', 'Photos::regenerateThumbnail/$1');
    $routes->post('photos/toggle-package/(:num)', 'Photos::togglePackage/$1');
    $routes->get('photos/regenerate-all-thumbs', 'Photos::regenerateAllThumbs');
	$routes->post('photos/bulk-update-specs', 'Photos::bulkUpdateSpecs');
	$routes->post('photos/bulk-sort', 'Photos::bulkSort');
	$routes->post('photos/bulk-delete', 'Photos::bulkDelete');
	$routes->post('photos/bulk-export', 'Photos::bulkExport');
	$routes->get('photos/download-export/(:any)', 'Photos::downloadExport/$1');
	$routes->post('photos/clean-export', 'Photos::cleanExport');
    $routes->get('photos/wizard', 'Photos::wizard');
	$routes->post('photos/wizard-submit', 'Photos::wizardSubmit');
	$routes->get('photos/wizard-stats', 'Photos::wizardStats');
	$routes->post('photos/clear-filters', 'Photos::clearFilters');
	$routes->post('roster/clear-filters', 'Roster::clearFilters');
	$routes->post('reports/clear-filters', 'Reports::clearFilters');
    // 訂單管理
    $routes->get('orders', 'Orders::index');
    $routes->get('orders/detail/(:num)', 'Orders::detail/$1');
    $routes->post('orders/update-status', 'Orders::updateStatus');
    $routes->post('orders/refund/(:num)', 'Orders::refund/$1');
    $routes->get('orders/export', 'Orders::export');
    $routes->get('orders/export-detail', 'Orders::exportDetail');
    $routes->post('orders/bulk-confirm-school', 'Orders::bulkConfirmSchoolPayment');
    // 報表中心
    $routes->get('reports', 'Reports::index');
    $routes->get('reports/student-orders', 'Reports::studentOrders');
    $routes->get('reports/photo-summary', 'Reports::photoSummary');
	$routes->get('reports/custom', 'Reports::custom');
	$routes->get('reports/export/custom', 'Reports::export/custom');
    $routes->get('reports/financial', 'Reports::financial');
    $routes->get('reports/export/(:any)', 'Reports::export/$1');
    $routes->get('roster/download-pin-pdf/(:num)', 'Roster::downloadPinPdf/$1');
	$routes->get('roster/download-pin-pdf/(:num)/(:any)', 'Roster::downloadPinPdf/$1/$2');
	$routes->get('roster/download-pin-pdf-batch/(:num)', 'Roster::downloadPinPdfBatch/$1');
	$routes->post('reports/clear-filters', 'Reports::clearFilters');
	$routes->post('reports/save-preset', 'Reports::savePreset');
	$routes->get('reports/get-presets', 'Reports::getPresets');
	$routes->post('reports/delete-preset/(:num)', 'Reports::deletePreset/$1');
    // 產品規格
    $routes->get('specs', 'Specs::index');
    $routes->post('specs/add', 'Specs::add');
    $routes->post('specs/edit/(:num)', 'Specs::edit/$1');
    $routes->post('specs/delete/(:num)', 'Specs::delete/$1');
    $routes->post('specs/toggle-status/(:num)', 'Specs::toggleStatus/$1');
    $routes->post('specs/duplicate', 'Specs::duplicate');
    $routes->get('specs/get/(:num)', 'Specs::get/$1');
	$routes->post('specs/bulk-toggle-status', 'Specs::bulkToggleStatus');
	$routes->post('specs/bulk-delete', 'Specs::bulkDelete');
	
    // 套餐管理（管理員可新增多個套餐、設定張數與價格）

    $routes->get('packages', 'Packages::index');
    $routes->get('packages/get/(:num)', 'Packages::get/$1');
    $routes->post('packages/save', 'Packages::save');
    $routes->post('packages/delete/(:num)', 'Packages::delete/$1');
    $routes->post('packages/toggle/(:num)', 'Packages::toggle/$1');

    // 郵寄選項（順豐到付、順豐包郵，可再增加）
    $routes->get('shipping-options', 'ShippingOptions::index');
    $routes->post('shipping-options/save', 'ShippingOptions::save');
    $routes->post('shipping-options/delete/(:num)', 'ShippingOptions::delete/$1');

    // 學校管理
    $routes->get('schools', 'Schools::index');
	$routes->get('schools/get-school/(:num)', 'Schools::getSchool/$1');
    $routes->post('schools/add', 'Schools::add');
    $routes->post('schools/edit/(:num)', 'Schools::edit/$1');
    $routes->post('schools/delete/(:num)', 'Schools::delete/$1');
    $routes->get('schools/years', 'Schools::years');
    $routes->post('schools/years/add', 'Schools::addYear');
    $routes->post('schools/years/edit/(:num)', 'Schools::editYear/$1');
    $routes->post('schools/years/delete/(:num)', 'Schools::deleteYear/$1');
    $routes->post('schools/years/set-current/(:num)', 'Schools::setCurrent/$1');
    $routes->get('schools/get/(:num)', 'Schools::getSchool/$1');
    $routes->post('schools/clear-filters', 'Schools::clearFilters');

    // 後台用戶管理
    $routes->get('users', 'Users::index');
    $routes->post('users/add', 'Users::add');
    $routes->post('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/delete/(:num)', 'Users::delete/$1');
	
    // 系統設定
    $routes->get('settings', 'Settings::index');
    $routes->post('settings/save', 'Settings::save');
    $routes->get('settings/reset', 'Settings::reset');
    $routes->post('settings/upload-logo', 'Settings::uploadLogo');
    $routes->post('settings/upload-favicon', 'Settings::uploadFavicon');
    $routes->post('settings/upload-about-image', 'Settings::uploadAboutImage');
    $routes->get('settings/clear-cache', 'Settings::clearCache');
    $routes->get('settings/system-status', 'Settings::systemStatus');
    $routes->post('settings/upload-editor-image', 'Settings::uploadEditorImage');
    
    // 內容管理
    $routes->get('content', 'Content::index');
    $routes->post('content/update', 'Content::update');
    $routes->post('content/add-service', 'Content::addService');
    $routes->post('content/save-service-gallery/(:num)', 'Content::saveServiceGallery/$1');
    $routes->post('content/delete-service/(:num)', 'Content::deleteService/$1');
    $routes->post('content/add-video', 'Content::addVideo');
    $routes->post('content/delete-video/(:num)', 'Content::deleteVideo/$1');
    $routes->get('content/samples', 'Content::samples');
	$routes->post('content/add-category', 'Content::addCategory');
    $routes->post('content/delete-category/(:num)', 'Content::deleteCategory/$1');
	$routes->post('content/update-category/(:num)', 'Content::updateCategory/$1');
	$routes->post('content/update-category-photo/(:num)/(:num)', 'Content::updateSamplePhoto/$1/$2');
	$routes->get('content/pages', 'Content::pages');
	$routes->post('content/save-page', 'Content::savePage');
	$routes->post('content/update-sample-page', 'Content::updateSamplePage');
});

// 分開的 content 群組 - 也加入 namespace
$routes->group('admin/content', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('samples', 'Content::samples');
    $routes->post('add-category', 'Content::addCategory');
    $routes->post('delete-category/(:num)', 'Content::deleteCategory/$1');
    $routes->post('update-category/(:num)', 'Content::updateCategory/$1');
    $routes->post('update-category-photo/(:num)/(:num)', 'Content::updateSamplePhoto/$1/$2');
    $routes->post('upload-category-photo/(:num)', 'Content::uploadCategoryPhoto/$1');
    $routes->post('attach-existing-photo/(:num)', 'Content::attachExistingSamplePhoto/$1');
    $routes->post('delete-category-photo/(:num)/(:num)', 'Content::deleteCategoryPhoto/$1/$2');
});
