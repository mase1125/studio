<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $settingModel = new SettingModel();
        
        $groups = ['general', 'contact', 'social', 'payment', 'system', 'package', 'counter'];
        $settings = [];

        foreach ($groups as $group) {
            $settings[$group] = $settingModel->getGroup($group);
        }

        $data = [
            'page_title' => '系統設定',
            'settings' => $settings,
            'groups' => [
                'general' => '基本設定',
                'contact' => '聯絡資訊',
                'social' => '社交媒體',
                'payment' => '付款設定',
                'system' => '系統設定',
                'package' => '套餐設定',
            ],
        ];

        return view('admin/settings/index', $data);
    }

    public function save()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $settingModel = new SettingModel();
        $settings = $this->request->getPost('settings');

        if (empty($settings)) {
            return redirect()->back()->with('error', '沒有要儲存的設定');
        }

        // ===== ✅ 驗證規則 =====
        $rules = [
            // ===== 基本設定 =====
            'site_name' => 'permit_empty|max_length[100]',
            'site_description' => 'permit_empty|max_length[500]',
            'site_keywords' => 'permit_empty|max_length[255]',
            
            // ===== 聯絡資訊 =====
            'contact_phone' => 'permit_empty|max_length[30]',
            'contact_fax' => 'permit_empty|max_length[30]',
            'contact_email' => 'permit_empty|valid_email|max_length[100]',
            'contact_address' => 'permit_empty|max_length[255]',
            'whatsapp_phone' => 'permit_empty|max_length[30]',
            'whatsapp_enabled' => 'permit_empty|in_list[0,1]',
            
            'about_subtitle' => 'permit_empty|max_length[100]',
            'about_title' => 'permit_empty|max_length[100]',
            'about_desc' => 'permit_empty|max_length[500]',
            'about_btn' => 'permit_empty|max_length[50]',
            'about_box1_title' => 'permit_empty|max_length[100]',
            'about_box1_desc' => 'permit_empty|max_length[100]',
            'about_box2_number' => 'permit_empty|max_length[20]',
            'about_box2_desc' => 'permit_empty|max_length[100]',
            'about_image' => 'permit_empty|max_length[100]',
            
            // ===== 社交媒體 =====
            'facebook_url' => 'permit_empty|valid_url|max_length[255]',
            'instagram_url' => 'permit_empty|valid_url|max_length[255]',
            'youtube_url' => 'permit_empty|valid_url|max_length[255]',
            
            // ===== ✅ KPay 付款設定（更新） =====
            'kpay_merchant_code'    => 'permit_empty|max_length[50]',
			'kpay_api_url'          => 'permit_empty|valid_url|max_length[255]',
			'kpay_test_mode'        => 'permit_empty|in_list[0,1]',
			'kpay_private_key_path' => 'permit_empty|max_length[500]',
			'kpay_public_key_path'  => 'permit_empty|max_length[500]',
			'kpay_credit_card_enabled' => 'permit_empty|in_list[0,1]',
			'kpay_fee_rate' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            
            // ===== 數字統計 =====
            'counter_subtitle' => 'permit_empty|max_length[100]',
            'counter_title' => 'permit_empty|max_length[100]',
            'counter_desc' => 'permit_empty|max_length[500]',
            'counter_btn' => 'permit_empty|max_length[50]',
            'counter1_number' => 'permit_empty|max_length[20]',
            'counter1_label' => 'permit_empty|max_length[50]',
            'counter2_number' => 'permit_empty|max_length[20]',
            'counter2_label' => 'permit_empty|max_length[50]',
            'counter3_number' => 'permit_empty|max_length[20]',
            'counter3_label' => 'permit_empty|max_length[50]',
            'counter4_number' => 'permit_empty|max_length[20]',
            'counter4_label' => 'permit_empty|max_length[50]',
            
            'shipping_title' => 'permit_empty|max_length[100]',
            'shipping_content' => 'permit_empty',
    
            // ===== 系統設定 =====
            'maintenance_mode' => 'permit_empty|in_list[0,1]',
            'upload_max_size' => 'permit_empty|integer|greater_than[0]|less_than_equal_to[100]',
            'allowed_image_types' => 'permit_empty|max_length[100]',

            // ===== 語言設定 =====
            'site_default_lang' => 'permit_empty|in_list[zh,en]',
            'lang_switch_enabled' => 'permit_empty|in_list[0,1]',
        ];

        foreach ($settings as $key => $value) {
            // 英文欄位（key_en）沿用中文欄位的驗證規則
            $ruleKey = $key;
            if (substr($key, -3) === '_en') {
                $ruleKey = substr($key, 0, -3);
            }

            if (isset($rules[$ruleKey]) && !$this->validate([$key => $rules[$ruleKey]])) {
                return redirect()->back()->with('error', "設定 '$key' 格式不正確")->withInput();
            }
        }

        $success = 0;
        foreach ($settings as $key => $value) {
            // ✅ 取得該設定的 group（保持原有 group 不變）
            $group = $this->getSettingGroup($key);
            $result = $settingModel->saveSetting($key, $value, $group);
            if ($result) {
                $success++;
            }
        }

        $cache = \Config\Services::cache();
        $cache->clean();

        return redirect()->back()->with('success', '已儲存 ' . $success . ' 個設定');
    }

    /**
     * ✅ 根據 key 判斷所屬 group
     */
    private function getSettingGroup($key)
    {
        // 英文欄位（key_en）跟隨中文欄位的 group
        if (substr($key, -3) === '_en') {
            $key = substr($key, 0, -3);
        }

        // 付款設定
        if (strpos($key, 'kpay_') === 0) {
            return 'payment';
        }
        
        // 套餐設定
        if (strpos($key, 'package_') === 0) {
            return 'package';
        }
        
        // 社交媒體
        if (in_array($key, ['facebook_url', 'instagram_url', 'youtube_url'])) {
            return 'social';
        }
        
        // 聯絡資訊
        if (strpos($key, 'contact_') === 0 || strpos($key, 'whatsapp_') === 0) {
            return 'contact';
        }
        
        // 數字統計
        if (strpos($key, 'counter') === 0) {
            return 'counter';
        }
        
        // 系統設定
        if (in_array($key, ['maintenance_mode', 'upload_max_size', 'allowed_image_types'])) {
            return 'system';
        }
        
        // 基本設定（預設）
        return 'general';
    }

    public function reset()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $defaultSettings = [
            // 基本設定
            'site_name' => 'Studio One 一號工作室',
            'site_description' => '專業學校攝影服務 - 團體照、畢業照、證件相',
            'site_keywords' => '學校攝影, 畢業照, 團體照, 證件相',

            // 語言設定
            'site_default_lang' => 'zh',
            'lang_switch_enabled' => '1',

            // 英文內容（前台切換英文時使用）
            'site_name_en' => 'Studio One',
            'site_description_en' => 'Professional school photography services - group photos, graduation photos and ID photos',
            'site_keywords_en' => 'school photography, graduation photos, group photos, ID photos',
            'about_subtitle_en' => 'About Us',
            'about_title_en' => 'Care · Professionalism · Thoughtfulness',
            'about_desc_en' => 'Founder Ken Lui has over 20 years of experience in group and graduation photography, and has served as chief photographer at several renowned studios. Our experienced and friendly team is dedicated to providing high-quality photography services for schools and organisations.',
            'about_btn_en' => 'Learn More',
            'about_box1_title_en' => 'Studio One',
            'about_box1_desc_en' => 'Professional Photography Team',
            'about_box2_desc_en' => 'Years of Experience · Guaranteed Confidence',
            'shipping_title_en' => 'Shipping & Returns Policy',
            'shipping_content_en' => '',
            'contact_address_en' => 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan',
            'service_subtitle_en' => 'Our Services',
            'service_title_en' => 'Professional Photography · One-stop Solution',
            'sample_subtitle_en' => 'Portfolio',
            'sample_title_en' => 'Professional Shoots · Truly Presented',
            'sample_view_all_text_en' => 'View All Products',
            'banner_btn_text_en' => 'Explore Services',
            'banner_sub_text_en' => 'Photography services for schools and organisations · capturing every precious moment',
            'counter_subtitle_en' => 'Our Commitment',
            'counter_title_en' => 'Shoot with Care · Preserve the Emotion',
            'counter_desc_en' => 'Studio One has over 20 years of professional photography experience. From group photos, graduation photos to ID photos and ceremony videography, we deliver the finest images with meticulous service and top equipment.',
            'counter_btn_en' => 'More About Us',
            'counter1_label_en' => 'Years of Experience',
            'counter2_label_en' => 'School Partners',
            'counter3_label_en' => 'Photo Projects',
            'counter4_label_en' => 'Customer Satisfaction',
            // 聯絡資訊
            'contact_phone' => '2385 0522 / 2385 0533',
            'contact_fax' => '2385 0544',
            'contact_email' => 'cs@studioone.hk',
            'contact_address' => '荃灣沙咀道29-35號科技廣場19樓1室',
            'whatsapp_phone' => '',
            'whatsapp_enabled' => '1',
            
            // ===== 關於我們 =====
            'about_subtitle' => '關於我們',
            'about_title' => '用心・專業・貼心',
            'about_desc' => '創辦人 Ken Lui 擁有二十多年團體照及學士照拍攝經驗，曾於多間知名攝影室任職主攝影師。我們的團隊經驗豐富、禮貌親切，致力為學校及社團提供高質素拍攝服務。',
            'about_btn' => '了解更多',
            'about_box1_title' => 'Studio One',
            'about_box1_desc' => '專業攝影團隊',
            'about_box2_number' => '20',
            'about_box2_desc' => '年經驗 · 信心保證',
            'about_image' => 'about-1.png',
            
            // 社交媒體
            'facebook_url' => 'https://www.facebook.com/profile.php?id=100064671343368',
            'instagram_url' => '',
            'youtube_url' => '',
            
            // ===== ✅ KPay 付款設定（更新） =====
            'kpay_merchant_code'    => '',
			'kpay_api_url'          => 'https://payment.uat.kpay-group.com',
			'kpay_test_mode'        => '1',
			'kpay_private_key_path' => WRITEPATH . 'keys/kpay_private.pem',
			'kpay_public_key_path'  => WRITEPATH . 'keys/kpay_public.pem',
			'kpay_fee_rate'			=> '0.025',
            
            // 數字統計
            'counter_subtitle' => '我們的承諾',
            'counter_title' => '用心拍攝 · 留住感動',
            'counter_desc' => '一號工作室擁有超過二十年專業攝影經驗，從團體照、畢業照到證件相、典禮錄影，我們以細緻的服務和頂尖器材，為您呈現最完美的影像。',
            'counter_btn' => '更多關於我們',
            'counter1_number' => '20',
            'counter1_label' => '年經驗',
            'counter2_number' => '100',
            'counter2_label' => '學校合作',
            'counter3_number' => '100',
            'counter3_label' => '拍攝作品',
            'counter4_number' => '98',
            'counter4_label' => '客戶滿意度',
            
            // 系統設定
            'maintenance_mode' => '0',
            'upload_max_size' => '20',
            'allowed_image_types' => 'jpg,jpeg,png,gif,webp,svg',
        ];

        $settingModel = new SettingModel();
        $success = 0;

        foreach ($defaultSettings as $key => $value) {
            $group = $this->getSettingGroup($key);
            $result = $settingModel->saveSetting($key, $value, $group);
            if ($result) {
                $success++;
            }
        }

        $cache = \Config\Services::cache();
        $cache->clean();

        return redirect()->back()->with('success', '已重設 ' . $success . ' 個設定為預設值');
    }

    /**
     * 上傳關於我們圖片 (寬度 320px，高度自動)
     */
    public function uploadAboutImage()
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台',
            ]);
        }

        $file = $this->request->getFile('about_image');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請選擇有效的圖片檔案',
            ]);
        }

        if (!image_upload_allowed($file, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '不支援的檔案格式，請使用 JPG、PNG、GIF、WebP 或 SVG',
            ]);
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '檔案過大，請壓縮後再上傳 (最大 5MB)',
            ]);
        }

        $uploadPath = WRITEPATH . '../public/assets/images/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // 刪除舊的關於我們圖片
        $oldImage = setting('about_image', 'about-1.png');
        if ($oldImage && $oldImage !== 'about-1.png' && file_exists($uploadPath . $oldImage)) {
            unlink($uploadPath . $oldImage);
        }

        $extension = upload_image_extension($file);
        $filename = 'about_' . uniqid() . '.' . $extension;

        if (!store_uploaded_image($file, $uploadPath, $filename)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '圖片儲存失敗，若是 SVG 請確認檔案內容有效',
            ]);
        }

        if ($extension !== 'svg') {
            $this->resizeImage($uploadPath . $filename, $uploadPath . $filename, 320);
        }
        
        // 儲存到資料庫
        $settingModel = new \App\Models\SettingModel();
        $settingModel->saveSetting('about_image', $filename, 'general');

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->response->setJSON([
            'success' => true,
            'message' => '關於我們圖片已更新 (320px)',
            'filename' => $filename,
        ]);
    }

    /**
     * 縮放圖片 (寬度固定，高度自動)
     */
    private function resizeImage($sourcePath, $targetPath, $targetWidth = 320)
    {
        try {
            if (!file_exists($sourcePath)) {
                return false;
            }

            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) {
                return false;
            }

            $mime = $imageInfo['mime'];
            $origWidth = $imageInfo[0];
            $origHeight = $imageInfo[1];

            $targetHeight = (int)($origHeight * ($targetWidth / $origWidth));

            switch ($mime) {
                case 'image/jpeg':
                    $srcImage = imagecreatefromjpeg($sourcePath);
                    break;
                case 'image/png':
                    $srcImage = imagecreatefrompng($sourcePath);
                    break;
                case 'image/gif':
                    $srcImage = imagecreatefromgif($sourcePath);
                    break;
                case 'image/webp':
                    $srcImage = imagecreatefromwebp($sourcePath);
                    break;
                default:
                    return false;
            }

            $dstImage = imagecreatetruecolor($targetWidth, $targetHeight);

            if ($mime === 'image/png') {
                imagealphablending($dstImage, false);
                imagesavealpha($dstImage, true);
                $transparent = imagecolorallocatealpha($dstImage, 0, 0, 0, 127);
                imagefill($dstImage, 0, 0, $transparent);
            }

            imagecopyresampled(
                $dstImage, $srcImage,
                0, 0, 0, 0,
                $targetWidth, $targetHeight,
                $origWidth, $origHeight
            );

            switch ($mime) {
                case 'image/jpeg':
                    imagejpeg($dstImage, $targetPath, 85);
                    break;
                case 'image/png':
                    imagepng($dstImage, $targetPath, 8);
                    break;
                case 'image/gif':
                    imagegif($dstImage, $targetPath);
                    break;
                case 'image/webp':
                    imagewebp($dstImage, $targetPath, 85);
                    break;
            }

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            return true;

        } catch (\Exception $e) {
            log_message('error', 'Image resize error: ' . $e->getMessage());
            return false;
        }
    }

    public function uploadLogo()
    {
        $fail = function (string $message) {
            return $this->response->setJSON(['success' => false, 'message' => $message]);
        };

        if (!session()->get('is_admin')) {
            return $fail('請先登入管理後台');
        }

        $file = $this->request->getFile('logo');

        if (!$file || !$file->isValid()) {
            return $fail('請選擇有效的圖片檔案');
        }

        if (!image_upload_allowed($file, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            return $fail('不支援的檔案格式，請使用 JPG、PNG、GIF、WebP 或 SVG');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return $fail('檔案過大，請壓縮後再上傳 (最大 2MB)');
        }

        $uploadPath = FCPATH . 'assets/images/';
        $extension = upload_image_extension($file);
        $filename = 'logo.' . $extension;

        if (!store_uploaded_image($file, $uploadPath, $filename)) {
            return $fail('Logo 儲存失敗，若是 SVG 請確認檔案內容有效');
        }

        foreach (['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'] as $ext) {
            if ($ext === $extension) {
                continue;
            }
            $old = $uploadPath . 'logo.' . $ext;
            if (is_file($old)) {
                @unlink($old);
            }
        }

        $settingModel = new SettingModel();
        $settingModel->saveSetting('site_logo', 'assets/images/' . $filename, 'general');

        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logo 已更新',
            'url' => site_logo_url(),
        ]);
    }

    public function uploadFavicon()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $file = $this->request->getFile('favicon');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', '請選擇有效的圖片檔案');
        }

        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, ['image/x-icon', 'image/vnd.microsoft.icon', 'image/jpeg', 'image/png'])) {
            return redirect()->back()->with('error', '請使用 ICO, PNG 或 JPG 格式');
        }

        $uploadPath = WRITEPATH . '../public/assets/images/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filename = 'favicon.ico';
        if ($file->getExtension() !== 'ico') {
            $filename = 'favicon.' . $file->getExtension();
        }
        
        $file->move($uploadPath, $filename);

        return redirect()->back()->with('success', 'Favicon 已更新');
    }

    public function clearCache()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $cache = \Config\Services::cache();
        $cache->clean();

        $viewCache = WRITEPATH . 'cache/';
        if (is_dir($viewCache)) {
            $files = glob($viewCache . '*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        return redirect()->back()->with('success', '快取已清除');
    }

    public function systemStatus()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $status = [];

        $status['php'] = [
            'version' => phpversion(),
            'required' => '8.0+',
            'status' => version_compare(phpversion(), '8.0', '>='),
        ];

        $extensions = ['pdo_mysql', 'gd', 'zip', 'mbstring', 'curl', 'json', 'openssl'];
        foreach ($extensions as $ext) {
            $status['extensions'][$ext] = extension_loaded($ext);
        }

        try {
            $db = \Config\Database::connect();
            $db->query('SELECT 1');
            $status['database'] = true;
        } catch (\Exception $e) {
            $status['database'] = false;
            $status['database_error'] = $e->getMessage();
        }

        $paths = [
            'public/uploads' => WRITEPATH . '../public/uploads',
            'writable' => WRITEPATH,
            'writable/cache' => WRITEPATH . 'cache',
            'writable/keys' => WRITEPATH . 'keys',
        ];

        foreach ($paths as $name => $path) {
            $status['permissions'][$name] = is_writable($path);
        }

        // ✅ KPay 金鑰檢查
        $kpayConfig = \App\Libraries\KpayPayment::resolveConfig();
        $status['kpay'] = [
            'merchant_code' => $kpayConfig['merchant_code'],
            'api_url' => $kpayConfig['api_url'],
            'test_mode' => $kpayConfig['test_mode'],
            'private_key_exists' => is_file($kpayConfig['private_key_path']),
            'public_key_exists' => is_file($kpayConfig['public_key_path']),
        ];

        $data = [
            'page_title' => '系統狀態',
            'status' => $status,
        ];

        return view('admin/settings/system_status', $data);
    }
	
	/**
	 * ✅ 上傳編輯器圖片（TinyMCE 用）
	 */
	public function uploadEditorImage()
	{
		if (!session()->get('is_admin')) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請先登入'
			]);
		}

		$file = $this->request->getFile('file');

		if (!$file || !$file->isValid()) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請選擇有效的圖片'
			]);
		}

		if (!image_upload_allowed($file, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '不支援的檔案格式，請使用 JPG、PNG、GIF、WebP 或 SVG'
			]);
		}

		if ($file->getSize() > 5 * 1024 * 1024) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '檔案過大（最大 5MB）'
			]);
		}

		$uploadPath = WRITEPATH . '../public/uploads/editor/';
		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0755, true);
		}

		$filename = 'editor_' . uniqid() . '.' . upload_image_extension($file);
		if (!store_uploaded_image($file, $uploadPath, $filename)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '圖片儲存失敗，若是 SVG 請確認檔案內容有效'
			]);
		}

		return $this->response->setJSON([
			'success' => true,
			'location' => base_url('uploads/editor/' . $filename)
		]);
	}
}