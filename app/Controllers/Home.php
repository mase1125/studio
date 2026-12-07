<?php

namespace App\Controllers;

use App\Models\PhotoModel;

class Home extends BaseController
{
    // ============================================================
    // INDEX - 首頁
    // ============================================================
    public function index()
    {
        helper('content');
        helper('setting');
        
        // ============================================================
        // Slideshow（從 settings 讀取，admin/content 寫入 slideshow_*）
        // ============================================================
        $slideshowEnabled = setting_lang('slideshow_enabled', '1') === '1';
        $slideshowAutoplay = (int) setting_lang('slideshow_autoplay', '5000');
        
        $slideshow = [];
        if ($slideshowEnabled) {
            for ($i = 1; $i <= 5; $i++) {
                $image = setting_lang("slideshow_slide{$i}_image", '');
                if (empty($image)) continue;
                
                $slideshow[] = [
                    'title'    => setting_lang("slideshow_slide{$i}_title", ''),
                    'desc'     => setting_lang("slideshow_slide{$i}_desc", ''),
                    'image'    => $image,
                    'link'     => setting_lang("slideshow_slide{$i}_link", ''),
                    'btn_text' => setting_lang("slideshow_slide{$i}_btn_text", '了解詳情'),
                ];
            }
        }
        
        // 預設 Slideshow
        if (empty($slideshow)) {
            $slideshow = [
                ['title' => '專業學校攝影', 'desc' => '二十多年團體照及學士照拍攝經驗', 
                 'image' => 'slide1.jpg', 'link' => '', 'btn_text' => '了解詳情'],
                ['title' => '畢業典禮拍攝', 'desc' => '捕捉每個重要時刻', 
                 'image' => 'slide2.jpg', 'link' => '', 'btn_text' => '了解詳情'],
                ['title' => '學士相拍攝', 'desc' => '專業學士袍背景設計', 
                 'image' => 'slide3.jpg', 'link' => '', 'btn_text' => '了解詳情'],
            ];
        }
        
        // ============================================================
        // ✅ 服務項目（含獨立連結）
        // 
        // 優先讀取 content_lang('home', 'services', ...)
        // fallback 到 setting_lang('serviceN_...')
        // 
        // 注意：admin/content 儲存時 section='services' → key 變成 services_serviceN_...
        // ============================================================
        $services = [];
        for ($i = 1; $i <= 30; $i++) {
            // 優先讀取新格式，fallback 到舊格式
            $title = content_lang('home', 'services', "service{$i}_title")
                  ?: setting_lang("service{$i}_title", '');
            
            if (empty($title)) continue;
            
            $services[] = [
                'icon'      => content_lang('home', 'services', "service{$i}_icon")
                            ?: setting_lang("service{$i}_icon", 'fa-camera'),
                'title'     => $title,
                'desc'      => content_lang('home', 'services', "service{$i}_desc")
                            ?: setting_lang("service{$i}_desc", ''),
                'link'      => content_lang('home', 'services', "service{$i}_link")
                            ?: setting_lang("service{$i}_link", 'sample'),
                'link_text' => content_lang('home', 'services', "service{$i}_link_text")
                            ?: setting_lang("service{$i}_link_text", '了解詳情'),
            ];
        }
        
        // 預設服務（如果沒有設定）
        if (empty($services)) {
            $services = [
                ['icon' => 'fa-users', 'title' => '團體及畢業照', 
                 'desc' => '專業拍攝畢業班、社團大合照，提供多種背景及學士袍設計，捕捉珍貴回憶。',
                 'link' => 'sample', 'link_text' => '了解詳情'],
                ['icon' => 'fa-id-card', 'title' => '個人及證件相', 
                 'desc' => '學生證、護照、求職證件相，即影即印，符合各大機構規格。',
                 'link' => 'sample', 'link_text' => '了解詳情'],
                ['icon' => 'fa-video', 'title' => '典禮拍攝及錄影', 
                 'desc' => '畢業典禮、校慶活動，提供藍光碟、高清MP4等格式，留住感動時刻。',
                 'link' => 'sample', 'link_text' => '了解詳情'],
                ['icon' => 'fa-credit-card', 'title' => '智能拍卡學生證', 
                 'desc' => '自家生產PVC拍卡、ID卡，一站式設計製作，安全可靠。',
                 'link' => 'sample', 'link_text' => '了解詳情'],
            ];
        }
        
        // ============================================================
        // ✅ 影片列表（優先讀取 content/index 設定，fallback 到 settings）
        // ============================================================
        $videos = [];
        for ($i = 1; $i <= 6; $i++) {
            $videoId = content_lang('home', 'videos', "video{$i}_id")
                    ?: setting_lang("video{$i}_id", '');
            $videoTitle = content_lang('home', 'videos', "video{$i}_title")
                       ?: setting_lang("video{$i}_title", '');
            
            if (empty($videoId)) continue;
            
            $videos[] = [
                'id'    => $videoId,
                'title' => $videoTitle,
            ];
        }
        
        // 預設影片
        if (empty($videos)) {
            $videos = [
                ['id' => '6kJm5J2fVLY', 'title' => '畢業典禮拍攝視頻'],
                ['id' => 'Z2mPGRshT1M', 'title' => '幼稚園產品宣傳片'],
                ['id' => 'mfK284bzMd0', 'title' => '中學及小學宣傳片'],
            ];
        }
        
        // ============================================================
        // ✅ 產品展示（支援自選相片 + 顯示數量 + 排序）
        // ============================================================
        $samplePhotos = $this->getPortfolioPhotos();
        
        // ============================================================
        // 數字統計（從 settings 讀取）
        // ============================================================
        $counterItems = [];
        for ($i = 1; $i <= 4; $i++) {
            $counterItems[] = [
                'index'  => $i,
                'number' => setting_lang("counter{$i}_number", '0'),
                'label'  => setting_lang("counter{$i}_label", ''),
            ];
        }
        
        // ============================================================
        // 傳到 view
        // ============================================================
        $data = [
            // ✅ Slideshow
            'slideshow' => $slideshow,
            'slideshow_autoplay' => $slideshowAutoplay,
            
            // ✅ 數字統計
            'counter_subtitle' => setting_lang('counter_subtitle', '我們的承諾'),
            'counter_title' => setting_lang('counter_title', '用心拍攝 · 留住感動'),
            'counter_desc' => setting_lang('counter_desc', '一號工作室擁有超過二十年專業攝影經驗，從團體照、畢業照到證件相、典禮錄影，我們以細緻的服務和頂尖器材，為您呈現最完美的影像。'),
            'counter_btn' => setting_lang('counter_btn', '更多關於我們'),
            'counter_btn_url' => setting_lang('counter_btn_url', 'about'),
            'counter_items' => $counterItems,
            
            // ✅ 關於我們
            'about_subtitle' => setting_lang('about_subtitle', '關於我們'),
            'about_title' => setting_lang('about_title', '用心・專業・貼心'),
            'about_desc' => setting_lang('about_desc', '創辦人 Ken Lui 擁有二十多年團體照及學士照拍攝經驗，曾於多間知名攝影室任職主攝影師。我們的團隊經驗豐富、禮貌親切，致力為學校及社團提供高質素拍攝服務。'),
            'about_btn' => setting_lang('about_btn', '了解更多'),
            'about_btn_url' => setting_lang('about_btn_url', 'about'),
            'about_image' => setting_lang('about_image', 'about-1.png'),
            'about_box1_title' => setting_lang('about_box1_title', 'Studio One'),
            'about_box1_desc' => setting_lang('about_box1_desc', '專業攝影團隊'),
            'about_box2_number' => setting_lang('about_box2_number', '20'),
            'about_box2_desc' => setting_lang('about_box2_desc', '年經驗 · 信心保證'),
            
            // ✅ 服務項目區塊標題
            // ✅ 優先讀取 content/index 設定
            'service_subtitle' => content_lang('home', 'services', 'subtitle') 
                                ?: setting_lang('service_subtitle', '服務範圍'),
            'service_title' => content_lang('home', 'services', 'title') 
                             ?: setting_lang('service_title', '專業攝影 · 一站式方案'),
            'services' => $services,
            
            // ✅ 產品展示（尚未移到 admin/content，保持 setting）
            'portfolio_subtitle' => setting_lang('sample_subtitle') 
                       ?: setting_lang('portfolio_subtitle', '產品展示'),
			'portfolio_title' => setting_lang('sample_title') 
								?: setting_lang('portfolio_title', '專業拍攝 · 真實呈現'),
			'portfolio_right_desc' => setting_lang('sample_right_desc') 
									 ?: setting_lang('portfolio_right_desc', '專業拍攝'),
			'view_all_samples' => setting_lang('sample_view_all_text') 
								 ?: setting_lang('view_all_samples', '查看全部產品'),
			'view_all_samples_url' => setting_lang('sample_view_all_url') 
									 ?: setting_lang('view_all_samples_url', 'sample'),
			'sample_photos' => $samplePhotos,
            
            // ✅ 影片區塊標題
            // ✅ 優先讀取 content/index 設定
            'video_subtitle' => content_lang('home', 'videos', 'video_subtitle') 
                              ?: setting_lang('video_subtitle', '影片展示'),
            'video_title' => content_lang('home', 'videos', 'video_title') 
                           ?: setting_lang('video_title', '透過影片了解我們的服務'),
            'videos' => $videos,
            'more_videos' => content_lang('home', 'videos', 'more_videos') 
                           ?: setting_lang('more_videos', '更多影片'),
            'more_videos_url' => content_lang('home', 'videos', 'more_videos_url') 
                               ?: setting_lang('more_videos_url', 'videos'),
            
            // ✅ Banner 通用（首頁 slideshow 已不用，但其他頁面可能用）
            'banner_sub_text' => setting_lang('banner_sub_text', '專為社團學校提供拍攝服務 · 用心捕捉每個珍貴時刻'),
            'banner_btn_text' => setting_lang('banner_btn_text', '了解服務'),
            'banner_btn_url' => setting_lang('banner_btn_url', 'service'),
            
            'page_title' => '首頁',
            'is_home' => true,
        ];
        
        return view('home/index', $data);
    }

    // ============================================================
    // ✅ 產品展示相片
    // 
    // 優先順序：
    //   1. 有指定相片 ID → 只顯示這些相片（依填入順序）
    //   2. 沒有指定 → 從相片樣本中挑選（按顯示數量 + 排序）
    // ============================================================
    protected function getPortfolioPhotos()
	{
		$samplePhotos = [];
		
		// ============================================================
		// ✅ 新系統：從 settings 的 samples group 讀取 6 個 slot
		// ============================================================
		for ($i = 1; $i <= 6; $i++) {
			$image = setting_lang("sample_slot_{$i}_image", '');
			if (empty($image)) continue;
			
			$title = setting_lang("sample_slot_{$i}_title", '');
			
			$samplePhotos[] = [
				'id'       => $i,
				'filename' => $image,
				'title'    => $title ?: '相片樣本 ' . $i,
				'link'     => trim((string)setting_lang("sample_slot_{$i}_link", '')),
			];
		}
		
		// ============================================================
		// ✅ 如果新系統沒資料，fallback 到舊系統（group = 'sample'）
		// ============================================================
		if (empty($samplePhotos)) {
			try {
				$db = \Config\Database::connect();
				
				$results = $db->table('settings')
							  ->where('group', 'sample')
							  ->where('key LIKE', 'photo_%_%_image')
							  ->get()
							  ->getResultArray();
				
				$descs = $db->table('settings')
							->where('group', 'sample')
							->where('key LIKE', 'photo_%_%_desc')
							->get()
							->getResultArray();
				
				$descMap = [];
				foreach ($descs as $desc) {
					$descMap[$desc['key']] = $desc['value'];
				}
				
				$usedImages = [];
				foreach ($results as $photo) {
					if (in_array($photo['value'], $usedImages)) continue;
					$usedImages[] = $photo['value'];
					
					$descKey = str_replace('_image', '_desc', $photo['key']);
					$title = $descMap[$descKey] ?? '相片樣本';
					
					preg_match('/photo_(\d+)_(\d+)_image/', $photo['key'], $matches);
					$catId = (int)($matches[1] ?? 0);
					$photoId = (int)($matches[2] ?? 0);
					
					$samplePhotos[] = [
						'id' => $photoId,
						'cat_id' => $catId,
						'filename' => $photo['value'],
						'title' => $title,
					];
				}
				
				// 排序
				usort($samplePhotos, function($a, $b) {
					if ($a['cat_id'] !== $b['cat_id']) {
						return $a['cat_id'] - $b['cat_id'];
					}
					return $a['id'] - $b['id'];
				});
				
				$displayCount = (int) setting_lang('portfolio_display_count', '6');
				$samplePhotos = array_slice($samplePhotos, 0, $displayCount);
				
			} catch (\Exception $e) {
				log_message('error', 'getPortfolioPhotos failed: ' . $e->getMessage());
			}
		}
		
		// ============================================================
		// ✅ 完全沒資料 → placeholder
		// ============================================================
		if (empty($samplePhotos)) {
			for ($i = 1; $i <= 6; $i++) {
				$samplePhotos[] = [
					'id' => 0,
					'filename' => 'placeholder' . $i . '.jpg',
					'title' => '相片樣本 ' . $i,
				];
			}
		}
		
		return $samplePhotos;
	}

    // ============================================================
    // ABOUT - 關於我們
    // ============================================================
    public function about()
    {
        helper('content');
        helper('setting');
        
        $title = setting_lang('about_title', '關於我們');
        $content = setting_lang('about_content', '');
        $metaDescription = setting_lang('about_meta_description', '');
        $metaKeywords = setting_lang('about_meta_keywords', '');
        
        if (empty($content)) {
            $content = '<h3>創辦人</h3><p>Ken Lui 擁有三十多年團體照及學士照拍攝經驗...</p>';
        }
        
        $data = [
            'title' => $title,
            'about_content' => $content,
            'meta_description' => $metaDescription,
            'meta_keywords' => $metaKeywords,
            'page_title' => $title
        ];
        return view('home/about', $data);
    }

    // ============================================================
    // CONTACT - 聯絡我們
    // ============================================================
    public function contact()
    {
        $this->security = null;
        
        helper('content');
        helper('setting');
        
        $contactInfo = content_lang('contact', 'info', 'info');
        if (!is_array($contactInfo)) $contactInfo = [];
        
        if ($this->request->getMethod() === 'POST') {
            while (ob_get_level()) ob_end_clean();
            
            $rules = [
                'name' => 'required|min_length[2]|max_length[50]',
                'email' => 'required|valid_email',
                'phone' => 'permit_empty|min_length[6]',
                'message' => 'required|min_length[10]|max_length[1000]'
            ];

            if ($this->validate($rules)) {
                $name = $this->request->getPost('name');
                $email = $this->request->getPost('email');
                $phone = $this->request->getPost('phone');
                $message = $this->request->getPost('message');
                
                $mailConfig = new \Config\Mail();
                $result = false;
                
                if ($mailConfig->driver === 'phpmailer') {
                    $result = $this->sendWithPHPMailer($name, $email, $phone, $message);
                } else {
                    $result = $this->sendWithNativeMail($name, $email, $phone, $message);
                }
                
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => $result,
                    'message' => $result 
                        ? setting_lang('contact_success_message', '感謝您的查詢，我們會盡快回覆！') 
                        : setting_lang('contact_error_message', '發送失敗，請稍後再試。')
                ]);
                exit;
            }
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => is_en()
                    ? 'Please check that all fields are filled in correctly.'
                    : '請檢查所有欄位是否正確填寫',
                'errors' => $this->validator->getErrors()
            ]);
            exit;
        }
        
        $data = [
            'contact_info' => $contactInfo,
            'page_title' => '聯絡我們',
            'meta_description' => '聯絡 Studio One 一號工作室'
        ];
        return view('home/contact', $data);
    }

    private function sendWithPHPMailer($name, $email, $phone, $message)
    {
        try {
            require_once ROOTPATH . 'vendor/autoload.php';
            $config = new \Config\Mail();
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host       = $config->smtp_host;
            $mail->SMTPAuth   = $config->smtp_auth;
            $mail->Username   = $config->smtp_username;
            $mail->Password   = $config->smtp_password;
            $mail->SMTPSecure = $config->smtp_secure;
            $mail->Port       = $config->smtp_port;
            $mail->CharSet    = 'UTF-8';
            
            $mail->setFrom($config->from_email, $config->from_name);
            $mail->addReplyTo($email, $name);
            $mail->addAddress(setting_lang('contact_email', 'cs@studioone.hk'));
            
            if ($config->bcc_enabled && !empty($config->bcc_email)) {
                $mail->addBCC($config->bcc_email);
            }
            
            $mail->isHTML(true);
            $mail->Subject = '網上查詢 - Studio One';
            $mail->Body = $this->buildEmailBody($name, $email, $phone, $message);
            $mail->AltBody = $this->buildPlainTextBody($name, $email, $phone, $message);
            
            return $mail->send();
        } catch (\Exception $e) {
            log_message('error', 'PHPMailer error: ' . $e->getMessage());
            return false;
        }
    }

    private function sendWithNativeMail($name, $email, $phone, $message)
    {
        try {
            $config = new \Config\Mail();
            $to = setting_lang('contact_email', 'cs@studioone.hk');
            $subject = '網上查詢 - Studio One';
            $body = $this->buildPlainTextBody($name, $email, $phone, $message);
            
            $headers = "From: {$config->from_name} <{$config->from_email}>\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
            
            if ($config->bcc_enabled && !empty($config->bcc_email)) {
                $headers .= "Bcc: {$config->bcc_email}\r\n";
            }
            
            return mail($to, $subject, $body, $headers);
        } catch (\Exception $e) {
            log_message('error', 'Native mail error: ' . $e->getMessage());
            return false;
        }
    }

    private function buildEmailBody($name, $email, $phone, $message)
    {
        return "
        <html><head><meta charset='UTF-8'></head><body>
            <h2>📧 新查詢通知</h2>
            <p><strong>姓名：</strong> {$name}</p>
            <p><strong>電郵：</strong> {$email}</p>
            <p><strong>電話：</strong> " . ($phone ?: '未提供') . "</p>
            <hr>
            <p><strong>查詢內容：</strong></p>
            <p>" . nl2br($message) . "</p>
            <hr>
            <p style='color:#999; font-size:12px;'>此電郵由系統自動發送</p>
        </body></html>
        ";
    }

    private function buildPlainTextBody($name, $email, $phone, $message)
    {
        return "姓名: $name\n電郵: $email\n電話: " . ($phone ?: '未提供') . "\n\n查詢內容:\n$message\n\n---\n此電郵由系統自動發送";
    }

    // ============================================================
    // 其他靜態頁面
    // ============================================================
    public function privacy()
    {
        helper('setting');
        $title = setting_lang('privacy_title', '私隱政策');
        $content = setting_lang('privacy_content', '<p>私隱政策內容請在後台編輯。</p>');
        $lastUpdated = setting_lang('privacy_last_updated', is_en() ? date('F Y') : date('Y年m月'));
        
        return view('home/privacy', [
            'content' => ['title' => $title, 'content' => $content, 'last_updated' => $lastUpdated],
            'page_title' => $title
        ]);
    }

    public function terms()
    {
        helper('setting');
        $title = setting_lang('terms_title', '使用條款及免責聲明');
        $content = setting_lang('terms_content', '<p>使用條款內容請在後台編輯。</p>');
        $lastUpdated = setting_lang('terms_last_updated', is_en() ? date('F Y') : date('Y年m月'));
        
        return view('home/terms', [
            'content' => ['title' => $title, 'content' => $content, 'last_updated' => $lastUpdated],
            'page_title' => $title
        ]);
    }

    public function shipping()
    {
        helper('setting');
        $title = setting_lang('shipping_title', '送貨及退換貨政策');
        $content = setting_lang('shipping_content', '<p>送貨及退換貨政策內容請在後台編輯。</p>');
        $lastUpdated = setting_lang('shipping_last_updated', is_en() ? date('F Y') : date('Y年m月'));
        
        return view('home/shipping', [
            'content' => ['title' => $title, 'content' => $content, 'last_updated' => $lastUpdated],
            'page_title' => $title
        ]);
    }

    public function serviceScope()
    {
        helper('setting');
        $title = setting_lang('service_scope_title', '服務範疇');
        $subtitle = setting_lang('service_scope_subtitle', '');
        $content = setting_lang('service_scope_content', '<p>服務範疇內容請在後台編輯。</p>');
        
        return view('home/service_scope', [
            'content' => ['title' => $title, 'subtitle' => $subtitle, 'content' => $content],
            'page_title' => $title
        ]);
    }
}