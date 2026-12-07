<?php

if (!function_exists('setting_load_all')) {
    /**
     * 一次載入全部 settings（檔案快取 + 靜態快取）。
     * 缺少的 key 不應再打資料庫，否則首頁大量 setting_lang() 會把遠端連線拖到 30 秒超時。
     *
     * @param bool $reload 強制清空靜態快取（儲存/刪除後呼叫）
     * @return array<string, mixed>
     */
    function setting_load_all($reload = false)
    {
        static $settings = null;

        if ($reload) {
            $settings = null;
            return [];
        }

        if (is_array($settings)) {
            return $settings;
        }

        try {
            $cached = \Config\Services::cache()->get('settings_all');
            if (is_array($cached)) {
                $settings = $cached;
                return $settings;
            }
        } catch (\Exception $e) {
            // 快取服務不可用
        }

        try {
            $rows = \Config\Database::connect()
                ->table('settings')
                ->get()
                ->getResultArray();

            $settings = [];
            foreach ($rows as $s) {
                $settings[$s['key']] = $s['value'];
            }

            try {
                \Config\Services::cache()->save('settings_all', $settings, 3600);
            } catch (\Exception $e) {
                // 忽略
            }
        } catch (\Exception $e) {
            log_message('error', 'Setting helper error: ' . $e->getMessage());
            $settings = [];
        }

        return $settings;
    }
}

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        $settings = setting_load_all();
        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }
}

if (!function_exists('setting_fresh')) {
    function setting_fresh($key, $default = null)
    {
        try {
            $row = \Config\Database::connect()
                ->table('settings')
                ->select('value')
                ->where('key', $key)
                ->get()
                ->getRowArray();
            if ($row && array_key_exists('value', $row)) {
                return $row['value'];
            }
        } catch (\Throwable $e) {
            log_message('error', 'setting_fresh ' . $key . ': ' . $e->getMessage());
        }
        return $default;
    }
}

if (!function_exists('setting_save')) {
    /**
     * 儲存設定值
     * 
     * @param string $key 設定鍵名
     * @param mixed $value 設定值
     * @param string $group 分組名稱
     * @return bool
     */
    function setting_save($key, $value, $group = 'general')
    {
        try {
            $db = \Config\Database::connect();
            
            // ===== 儲存到 settings 表 =====
            $exists = $db->table('settings')
                         ->where('key', $key)
                         ->countAllResults() > 0;
            
            if ($exists) {
                $db->table('settings')
                   ->where('key', $key)
                   ->update([
                       'value' => $value,
                       'group' => $group,
                       'updated_at' => date('Y-m-d H:i:s')
                   ]);
            } else {
                $db->table('settings')
                   ->insert([
                       'key' => $key,
                       'value' => $value,
                       'group' => $group,
                       'created_at' => date('Y-m-d H:i:s'),
                       'updated_at' => date('Y-m-d H:i:s')
                   ]);
            }
            
            // ===== 清除快取 =====
            try {
                $cache = \Config\Services::cache();
                $cache->delete('settings_all');
                $cache->delete('settings_group_' . $group);
            } catch (\Exception $e) {
                // 快取清除失敗，忽略
            }
            setting_load_all(true);
            
            return true;
            
        } catch (\Exception $e) {
            log_message('error', 'Setting save error: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('setting_group')) {
    /**
     * 獲取指定分組的所有設定
     * 
     * @param string $group 分組名稱
     * @return array
     */
    function setting_group($group)
	{
		static $groupCache = [];
		
		if (isset($groupCache[$group])) {
			return $groupCache[$group];
		}
		
		try {
			$db = \Config\Database::connect();
			
			// ===== 只從 settings 表讀取 =====
			$results = $db->table('settings')
						  ->where('group', $group)
						  ->get()
						  ->getResultArray();
			
			$settings = [];
			foreach ($results as $row) {
				$settings[$row['key']] = $row['value'];
			}
			
			// ❌ 移除 site_contents 備用邏輯
			
			$groupCache[$group] = $settings;
			return $settings;
			
		} catch (\Exception $e) {
			log_message('error', 'Setting group error: ' . $e->getMessage());
			return [];
		}
	}
}

if (!function_exists('setting_has')) {
    /**
     * 檢查設定是否存在
     * 
     * @param string $key 設定鍵名
     * @return bool
     */
    function setting_has($key)
    {
        return setting($key, null) !== null;
    }
}

if (!function_exists('setting_delete')) {
    /**
     * 刪除設定
     * 
     * @param string $key 設定鍵名
     * @return bool
     */
    function setting_delete($key)
    {
        try {
            $db = \Config\Database::connect();
            
            $db->table('settings')
               ->where('key', $key)
               ->delete();
            
            // 清除快取
            try {
                $cache = \Config\Services::cache();
                $cache->delete('settings_all');
            } catch (\Exception $e) {
                // 忽略
            }
            setting_load_all(true);
            
            return true;
            
        } catch (\Exception $e) {
            log_message('error', 'Setting delete error: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('setting_all')) {
    /**
     * 獲取所有設定
     * 
     * @return array
     */
    function setting_all()
    {
        static $allSettings = null;
        
        if ($allSettings !== null) {
            return $allSettings;
        }
        
        try {
            $db = \Config\Database::connect();
            
            $results = $db->table('settings')
                          ->get()
                          ->getResultArray();
            
            $settings = [];
            foreach ($results as $row) {
                $settings[$row['key']] = $row['value'];
            }
            
            $allSettings = $settings;
            return $settings;
            
        } catch (\Exception $e) {
            log_message('error', 'Setting all error: ' . $e->getMessage());
            return [];
        }
    }
}

if (!function_exists('setting_grouped')) {
    /**
     * 獲取所有設定（按分組整理）
     * 
     * @return array
     */
    function setting_grouped()
    {
        static $groupedSettings = null;
        
        if ($groupedSettings !== null) {
            return $groupedSettings;
        }
        
        try {
            $db = \Config\Database::connect();
            
            $results = $db->table('settings')
                          ->orderBy('group', 'ASC')
                          ->orderBy('key', 'ASC')
                          ->get()
                          ->getResultArray();
            
            $settings = [];
            foreach ($results as $row) {
                if (!isset($settings[$row['group']])) {
                    $settings[$row['group']] = [];
                }
                $settings[$row['group']][$row['key']] = $row['value'];
            }
            
            $groupedSettings = $settings;
            return $settings;
            
        } catch (\Exception $e) {
            log_message('error', 'Setting grouped error: ' . $e->getMessage());
            return [];
        }
    }
}

if (!function_exists('setting_clear_cache')) {
    /**
     * 清除設定快取
     * 
     * @return bool
     */
    function setting_clear_cache()
    {
        try {
            $cache = \Config\Services::cache();
            $cache->delete('settings_all');
            setting_load_all(true);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}

// ============================================================
// 常用設定輔助函數
// ============================================================

if (!function_exists('site_name')) {
    /**
     * 獲取網站名稱
     */
    function site_name()
    {
        return setting('site_name', 'Studio One 一號工作室');
    }
}

if (!function_exists('site_description')) {
    /**
     * 獲取網站描述
     */
    function site_description()
    {
        return setting('site_description', '專業學校攝影服務');
    }
}

if (!function_exists('contact_phone')) {
    /**
     * 獲取聯絡電話
     */
    function contact_phone()
    {
        return setting('contact_phone', '2385 0522 / 2385 0533');
    }
}

if (!function_exists('contact_email')) {
    /**
     * 獲取聯絡電郵
     */
    function contact_email()
    {
        return setting('contact_email', 'cs@studioone.hk');
    }
}

if (!function_exists('contact_address')) {
    /**
     * 獲取聯絡地址
     */
    function contact_address()
    {
        if (!function_exists('setting_lang')) {
            helper('lang');
        }

        $default   = '荃灣沙咀道29-35號科技廣場19樓1室';
        $enDefault = 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan';

        return function_exists('setting_lang')
            ? setting_lang('contact_address', $default, $enDefault)
            : setting('contact_address', $default);
    }
}

if (!function_exists('whatsapp_phone')) {
    /**
     * 獲取 WhatsApp 電話號碼（純數字）
     */
    function whatsapp_phone()
    {
        $phone = setting('whatsapp_phone', '');
        return preg_replace('/[^0-9]/', '', $phone);
    }
}

if (!function_exists('get_content')) {
    /**
     * 獲取頁面內容 (從 settings 表)
     * 
     * @param string $page 頁面名稱 (home, about, contact, etc.)
     * @param string $section 區塊名稱
     * @param string $key 欄位名稱
     * @param mixed $default 預設值
     * @return mixed
     */
    function get_content($page, $section, $key = null, $default = null)
    {
        // 如果 $key 為 null，返回該區塊的所有內容
        if ($key === null) {
            $settingModel = new \App\Models\SettingModel();
            $settings = $settingModel->getGroupKeyValue($page);
            
            $result = [];
            $prefix = $section . '_';
            foreach ($settings as $k => $value) {
                if (strpos($k, $prefix) !== 0 || substr($k, -3) === '_en') {
                    continue;
                }
                $newKey = substr($k, strlen($prefix));
                $result[$newKey] = $value;
            }
            return $result;
        }
        
        // 嘗試多種 key 格式
        $keys = [
            $section . '_' . $key,
            $page . '_' . $section . '_' . $key,
            $key
        ];
        
        foreach ($keys as $k) {
            $value = setting($k, null);
            if ($value !== null) {
                return $value;
            }
        }
        
        return $default;
    }
}

if (!function_exists('whatsapp_url')) {
    /**
     * 獲取 WhatsApp 連結
     */
    function whatsapp_url()
    {
        $phone = whatsapp_phone();
        if (empty($phone)) {
            return '';
        }
        return 'https://wa.me/' . $phone;
    }
}

if (!function_exists('whatsapp_enabled')) {
    /**
     * 檢查 WhatsApp 是否啟用
     */
    function whatsapp_enabled()
    {
        return setting('whatsapp_enabled', 1) && !empty(whatsapp_phone());
    }
}

if (!function_exists('facebook_url')) {
    /**
     * 獲取 Facebook 連結
     */
    function facebook_url()
    {
        return setting('facebook_url', '');
    }
}

if (!function_exists('instagram_url')) {
    /**
     * 獲取 Instagram 連結
     */
    function instagram_url()
    {
        return setting('instagram_url', '');
    }
}

if (!function_exists('youtube_url')) {
    /**
     * 獲取 YouTube 連結
     */
    function youtube_url()
    {
        return setting('youtube_url', '');
    }
}

if (!function_exists('maintenance_mode')) {
    /**
     * 檢查是否為維護模式
     */
    function maintenance_mode()
    {
        return setting('maintenance_mode', 0) == 1;
    }
}

if (!function_exists('social_links')) {
    /**
     * 獲取所有社交媒體連結
     * 
     * @return array
     */
    function social_links()
    {
        return [
            'facebook' => facebook_url(),
            'instagram' => instagram_url(),
            'youtube' => youtube_url(),
            'whatsapp' => whatsapp_url()
        ];
    }
}

if (!function_exists('contact_info')) {
    /**
     * 獲取所有聯絡資訊
     * 
     * @return array
     */
    function contact_info()
    {
        return [
            'phone' => contact_phone(),
            'email' => contact_email(),
            'address' => contact_address(),
            'whatsapp' => whatsapp_phone(),
            'whatsapp_url' => whatsapp_url(),
            'whatsapp_enabled' => whatsapp_enabled()
        ];
    }
}

if (!function_exists('get_sample_categories')) {
    /**
     * 獲取樣本分類
     * 
     * @return array
     */
    function get_sample_categories()
    {
        try {
            $db = \Config\Database::connect();
            
            $results = $db->table('settings')
                          ->where('group', 'sample')
                          ->like('key', 'cat_%_title')
                          ->get()
                          ->getResultArray();
            
            $categories = [];
            foreach ($results as $row) {
                $id = str_replace(['cat_', '_title'], '', $row['key']);
                $categories[] = [
                    'id' => (int)$id,
                    'title' => $row['value']
                ];
            }
            
            // 按 ID 排序
            usort($categories, function($a, $b) {
                return $a['id'] - $b['id'];
            });
            
            return $categories;
            
        } catch (\Exception $e) {
            log_message('error', 'get_sample_categories error: ' . $e->getMessage());
            return [];
        }
    }
}

if (!function_exists('get_sample_photos_by_category')) {
    /**
     * 獲取指定分類的相片
     * 
     * @param int $categoryId 分類 ID
     * @return array
     */
    function get_sample_photos_by_category($categoryId)
    {
        try {
            $db = \Config\Database::connect();
            
            // 從 settings 表讀取
            $results = $db->table('settings')
                          ->where('group', 'sample')
                          ->like('key', 'category_' . $categoryId . '_photo_%')
                          ->get()
                          ->getResultArray();
            
            $photos = [];
            foreach ($results as $row) {
                // 解析 photo_id 和類型
                if (preg_match('/photo_(\d+)_(image|desc)/', $row['key'], $matches)) {
                    $photoId = (int)$matches[1];
                    $type = $matches[2];
                    
                    if (!isset($photos[$photoId])) {
                        $photos[$photoId] = ['id' => $photoId];
                    }
                    $photos[$photoId][$type] = $row['value'];
                }
            }
            
            return array_values($photos);
            
        } catch (\Exception $e) {
            log_message('error', 'get_sample_photos_by_category error: ' . $e->getMessage());
            return [];
        }
    }
	
	if (!function_exists('get_about_content')) {
		/**
		 * 獲取關於我們內容
		 * 
		 * @param string $key 欄位名稱 (可選，預設 'content')
		 * @param mixed $default 預設值
		 * @return mixed
		 */
		function get_about_content($key = 'content', $default = null)
		{
			return get_content('about', 'content', $key, $default);
		}
	}

}

if (!function_exists('site_logo_url')) {
    /**
     * 前台 Logo。後台上傳後寫入 site_logo，未設定時用預設 PNG。
     */
    function site_logo_url(): string
    {
        $path = trim((string) setting('site_logo', ''));
        if ($path === '') {
            $path = 'assets/images/logo.png';
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');
        $full = FCPATH . $path;
        $version = is_file($full) ? (string) filemtime($full) : '1';

        return base_url($path) . '?v=' . $version;
    }
}