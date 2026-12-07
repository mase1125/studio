<?php

namespace App\Controllers;

use App\Models\SettingModel;  // ✅ 加入 use

class Sample extends BaseController
{
    public function index()
    {
        helper('setting');
        
        $settingModel = new SettingModel();
        $sampleSettings = $settingModel->getGroupKeyValue('sample');
        
        // ============================================================
        // ✅ 除錯：印出所有 key（暫時用）
        // ============================================================
        // echo '<pre>';
        // print_r(array_keys($sampleSettings));
        // echo '</pre>';
        // die();
        
        // ============================================================
        // 頁面標題與副標題
        // ============================================================
        $pageTitle = $sampleSettings['sample_page_title'] ?? '產品展示';
        $pageSubtitle = $sampleSettings['sample_page_subtitle'] ?? '瀏覽我們的產品展示';
        $heroImage = $sampleSettings['sample_page_hero_image'] ?? '';
        
        // ============================================================
        // ✅ 取得所有分類標題
        // ============================================================
        $categories = [];
        foreach ($sampleSettings as $key => $value) {
            if (preg_match('/^cat_(\d+)_title$/', $key, $matches)) {
                $catId = (int)$matches[1];
                $title = $value;
                if (is_en()) {
                    $titleEn = trim((string) ($sampleSettings["cat_{$catId}_title_en"] ?? ''));
                    if ($titleEn !== '') {
                        $title = $titleEn;
                    }
                }

                $categories[$catId] = [
                    'id' => $catId,
                    'title' => $title,
                    'sort' => (int)($sampleSettings["cat_{$catId}_sort"] ?? $catId),
                    'photos' => [],
                ];
                
                // ✅ 除錯
                log_message('debug', "Found category: cat_{$catId}_title = {$value}");
            }
        }
        
        // ============================================================
        // ✅ 取得每個分類的相片（支援兩種格式）
        // ============================================================
        foreach ($sampleSettings as $key => $value) {
            $catId = null;
            $photoId = null;
            $descKey = null;
            
            // 格式 1（新版）：photo_X_Y_image
            if (preg_match('/^photo_(\d+)_(\d+)_image$/', $key, $matches)) {
                $catId = (int)$matches[1];
                $photoId = (int)$matches[2];
                $descKey = "photo_{$catId}_{$photoId}_desc";
            }
            // 格式 2（舊版）：category_X_photo_Y_image
            elseif (preg_match('/^category_(\d+)_photo_(\d+)_image$/', $key, $matches)) {
                $catId = (int)$matches[1];
                $photoId = (int)$matches[2];
                $descKey = "category_{$catId}_photo_{$photoId}_desc";
            }
            
            if ($catId !== null && isset($categories[$catId])) {
                $desc = $sampleSettings[$descKey] ?? '';
                if (is_en()) {
                    $descEn = trim((string) ($sampleSettings[$descKey . '_en'] ?? ''));
                    if ($descEn !== '') {
                        $desc = $descEn;
                    }
                }

                $categories[$catId]['photos'][] = [
                    'id' => $photoId,
                    'image' => $value,
                    'desc' => $desc,
                ];
            }
        }
        
        // ============================================================
        // ✅ 移除沒有相片的分類（可選）
        // ============================================================
        // $categories = array_filter($categories, function($cat) {
        //     return !empty($cat['photos']);
        // });
        
        // 按 sort 排序分類
        usort($categories, function($a, $b) {
            return $a['sort'] - $b['sort'];
        });
        
        // 為每個分類排序相片
        foreach ($categories as &$cat) {
            usort($cat['photos'], function($a, $b) {
                return $a['id'] - $b['id'];
            });
        }
        unset($cat);
        
        $services = [];
		for ($i = 1; $i <= 30; $i++) {
			$title = setting_lang("services_service{$i}_title", '');
			if (empty($title)) continue;
			
			$slug = setting_lang("services_service{$i}_slug", 'service-' . $i);
			$icon = setting_lang("services_service{$i}_icon", 'fa-camera');
			
			$services[] = [
				'index' => $i,
				'title' => $title,
				'slug'  => $slug,
				'icon'  => $icon,
				'url'   => base_url('service/' . $slug),
			];
		}
		
		$data = [
			'page_title' => setting_lang('sample_page_title', '產品展示'),
			'page_subtitle' => setting_lang('sample_page_subtitle', '瀏覽我們的產品展示'),
			'categories' => $categories,
			'services' => $services,  
		];
        
        return view('home/sample', $data);
    }
}