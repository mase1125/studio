<?php

namespace App\Controllers;

use App\Models\PhotoModel;
use App\Models\ProductSpecModel;

class Service extends BaseController
{
    /**
     * 服務列表頁（/service）
     */
    public function index()
    {
        helper('content');
        helper('setting');
        
        // ============================================================
        // 讀取所有服務項目
        // ============================================================
        $services = [];
        for ($i = 1; $i <= 30; $i++) {
            $title = content_lang('home', 'services', "service{$i}_title")
                  ?: setting_lang("service{$i}_title", '');
            
            if (empty($title)) continue;
            
            $slug = content_lang('home', 'services', "service{$i}_slug")
                 ?: setting_lang("service{$i}_slug", 'service-' . $i);
            
            $services[] = [
                'index'     => $i,
                'icon'      => content_lang('home', 'services', "service{$i}_icon")
                            ?: setting_lang("service{$i}_icon", 'fa-camera'),
                'title'     => $title,
                'slug'      => $slug,
                'desc'      => content_lang('home', 'services', "service{$i}_desc")
                            ?: setting_lang("service{$i}_desc", ''),
                'image'     => content_lang('home', 'services', "service{$i}_image")
                            ?: setting_lang("service{$i}_image", ''),
                'link'      => content_lang('home', 'services', "service{$i}_link")
                            ?: setting_lang("service{$i}_link", ''),
                'link_text' => content_lang('home', 'services', "service{$i}_link_text")
                            ?: setting_lang("service{$i}_link_text", '了解詳情'),
            ];
        }
        
        // 預設服務
        if (empty($services)) {
            $services = [
                ['index' => 1, 'icon' => 'fa-users', 'title' => '團體及畢業照',
                 'slug' => 'group-photo', 'desc' => '專業拍攝畢業班、社團大合照',
                 'image' => '', 'link' => 'sample', 'link_text' => '了解詳情'],
                ['index' => 2, 'icon' => 'fa-id-card', 'title' => '個人及證件相',
                 'slug' => 'id-photo', 'desc' => '學生證、護照、求職證件相',
                 'image' => '', 'link' => 'sample', 'link_text' => '了解詳情'],
                ['index' => 3, 'icon' => 'fa-video', 'title' => '典禮拍攝及錄影',
                 'slug' => 'ceremony', 'desc' => '畢業典禮、校慶活動拍攝',
                 'image' => '', 'link' => 'sample', 'link_text' => '了解詳情'],
                ['index' => 4, 'icon' => 'fa-credit-card', 'title' => '智能拍卡學生證',
                 'slug' => 'smart-card', 'desc' => '自家生產PVC拍卡、ID卡',
                 'image' => '', 'link' => 'sample', 'link_text' => '了解詳情'],
            ];
        }
        
        $data = [
            'page_title' => setting_lang('service_title', '服務範疇'),
            'subtitle' => setting_lang('service_subtitle', '服務範圍'),
            'title' => setting_lang('service_title', '專業攝影 · 一站式方案'),
            'services' => $services,
        ];
        
        return view('home/services_list', $data);
    }
    
    /**
     * 服務詳情頁（/service/{slug}）
     */
    /**
 * 服務詳情頁（/service/{slug}）
 */
public function detail($slug)
{
    helper('content');
    helper('setting');
    
    // ============================================================
    // 找符合 slug 的服務
    // ============================================================
    $service = null;
    $serviceIndex = null;
    
    $slug = trim($slug, '/');
    $linkedService = null;
    $linkedIndex = null;
    for ($i = 1; $i <= 30; $i++) {
        $savedSlug = trim((string)(content_lang('home', 'services', "service{$i}_slug")
                  ?: setting_lang("service{$i}_slug", 'service-' . $i)), '/');
        $link = trim((string)(content_lang('home', 'services', "service{$i}_link")
                  ?: setting_lang("service{$i}_link", '')), '/');
        $linkSlug = $link === '' ? '' : basename(str_replace('\\', '/', $link));
        $row = [
            'index'      => $i,
            'title'      => content_lang('home', 'services', "service{$i}_title")
                         ?: setting_lang("service{$i}_title", ''),
            'subtitle'   => content_lang('home', 'services', "service{$i}_subtitle")
                         ?: setting_lang("service{$i}_subtitle", ''),
            'content'    => content_lang('home', 'services', "service{$i}_content")
                         ?: setting_lang("service{$i}_content", ''),
            'icon'       => content_lang('home', 'services', "service{$i}_icon")
                         ?: setting_lang("service{$i}_icon", 'fa-camera'),
            'desc'       => content_lang('home', 'services', "service{$i}_desc")
                         ?: setting_lang("service{$i}_desc", ''),
            'image'      => content_lang('home', 'services', "service{$i}_image")
                         ?: setting_lang("service{$i}_image", ''),
            'hero_image' => content_lang('home', 'services', "service{$i}_hero_image")
                         ?: setting_lang("service{$i}_hero_image", ''),
        ];

        if (strcasecmp($savedSlug, $slug) === 0) {
            $serviceIndex = $i;
            $service = $row;
            break;
        }
        if ($linkedService === null && ($link === 'service/' . $slug || strcasecmp($linkSlug, $slug) === 0)) {
            $linkedIndex = $i;
            $linkedService = $row;
        }
    }
    if (!$service && $linkedService) {
        $service = $linkedService;
        $serviceIndex = $linkedIndex;
    }
    
    // 找不到 → 404
    if (!$service) {
        return redirect()->to('/service')->with('error', '服務不存在');
    }
    
    // ============================================================
    // 讀取此服務的相片展示
    // ============================================================
    $photoIds = content_lang('home', 'services', "service{$serviceIndex}_photo_ids")
             ?: setting_lang("service{$serviceIndex}_photo_ids", '');
    
    $photos = [];
    if (!empty($photoIds)) {
        helper('photo');
        $photoIds = str_replace(['，', '、', ';', '；'], ',', (string)$photoIds);
        $tokens = array_values(array_filter(array_map('trim', explode(',', $photoIds)), static function ($token) {
            return $token !== '';
        }));
        $catalogIds = [];
        foreach ($tokens as $token) {
            if (ctype_digit($token) && !sample_photo_lookup($token)) {
                $catalogIds[] = (int)$token;
            }
        }

        $photosById = [];
        if (!empty($catalogIds)) {
            try {
                $db = \Config\Database::connect();
                $photoResults = $db->table('photos')
                                   ->whereIn('id', $catalogIds)
                                   ->where('is_active', 1)
                                   ->where('is_deleted', 0)
                                   ->get()
                                   ->getResultArray();
                foreach ($photoResults as $photo) {
                    $photosById[(int)$photo['id']] = $photo;
                }
            } catch (\Exception $e) {
                log_message('error', 'Service detail photos error: ' . $e->getMessage());
            }
        }

        foreach ($tokens as $token) {
            $samplePhoto = sample_photo_lookup($token);
            if ($samplePhoto) {
                $photos[] = [
                    'title'     => $samplePhoto['desc'] !== '' ? $samplePhoto['desc'] : '產品展示',
                    'photo_no'  => $samplePhoto['code'],
                    'thumb_url' => sample_photo_url($samplePhoto['image'], 'small'),
                    'full_url'  => sample_photo_url($samplePhoto['image'], 'org'),
                ];
                continue;
            }

            if (!ctype_digit($token) || !isset($photosById[(int)$token])) {
                continue;
            }
            $photo = $photosById[(int)$token];
            $preview = 'uploads/photos/preview_' . $photo['filename'];
            $thumb = is_file(FCPATH . $preview)
                ? $preview
                : 'uploads/photos/thumb_' . $photo['filename'];
            $photos[] = [
                'title'     => $photo['title'] ?: $photo['photo_no'],
                'photo_no'  => $photo['photo_no'] ?? '',
                'thumb_url' => base_url($thumb),
                'full_url'  => base_url('uploads/photos/' . $photo['filename']),
            ];
        }
    }
    
    // ============================================================
    // 相關服務（其他服務推薦，最多 3 個）
    // ============================================================
    $relatedServices = [];
    for ($i = 1; $i <= 30; $i++) {
        if ($i === $serviceIndex) continue;
        
        $title = content_lang('home', 'services', "service{$i}_title")
              ?: setting_lang("service{$i}_title", '');
        
        if (empty($title)) continue;
        
        $relatedServices[] = [
            'title' => $title,
            'slug'  => content_lang('home', 'services', "service{$i}_slug")
                    ?: setting_lang("service{$i}_slug", 'service-' . $i),
            'icon'  => content_lang('home', 'services', "service{$i}_icon")
                    ?: setting_lang("service{$i}_icon", 'fa-camera'),
            'desc'  => content_lang('home', 'services', "service{$i}_desc")
                    ?: setting_lang("service{$i}_desc", ''),
        ];
        
        //if (count($relatedServices) >= 3) break;
    }
    
    // ============================================================
    // ✅ 新增：所有服務（給側邊欄、底部或導航用）
    // ============================================================
    $servicePages = [];
    for ($i = 1; $i <= 30; $i++) {
        $pageTitle = content_lang('home', 'services', "service{$i}_title")
                  ?: setting_lang("service{$i}_title", '');
        
        if (empty($pageTitle)) continue;
        
        $servicePages[] = [
            'index' => $i,
            'title' => $pageTitle,
            'slug'  => content_lang('home', 'services', "service{$i}_slug")
                    ?: setting_lang("service{$i}_slug", 'service-' . $i),
            'icon'  => content_lang('home', 'services', "service{$i}_icon")
                    ?: setting_lang("service{$i}_icon", 'fa-camera'),
            'desc'  => content_lang('home', 'services', "service{$i}_desc")
                    ?: setting_lang("service{$i}_desc", ''),
        ];
    }

    $relatedRaw = (string)(content_lang('home', 'services', "service{$serviceIndex}_related")
                ?: setting_lang("service{$serviceIndex}_related", ''));
    $relatedIds = array_values(array_filter(array_map('intval', explode(',', $relatedRaw))));
    $pageLinks = [];
    foreach ($servicePages as $page) {
        if (in_array((int)$page['index'], $relatedIds, true)) {
            $pageLinks[] = $page;
        }
    }
    
    $data = [
        'page_title' => $service['title'],
        'service' => $service,
        'photos' => $photos,
        'related_services' => $relatedServices,
        'service_pages' => $servicePages,
        'page_links' => $pageLinks,
    ];
    
    return view('home/service_detail', $data);
}
    
    /**
     * 服務範疇靜態頁（/service-scope）
     */
    public function scope()
    {
        helper('setting');
        
        $title = setting_lang('service_scope_title', '服務範疇');
        $subtitle = setting_lang('service_scope_subtitle', '');
        $content = setting_lang('service_scope_content', '<p>服務範疇內容請在後台編輯。</p>');
        
        $data = [
            'content' => [
                'title' => $title,
                'subtitle' => $subtitle,
                'content' => $content,
            ],
            'page_title' => $title,
        ];
        
        return view('home/service_scope', $data);
    }
}