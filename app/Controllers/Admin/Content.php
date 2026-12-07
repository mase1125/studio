<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Models\AcademicYearModel;

class Content extends BaseController
{
    // ============================================================
    // 內容管理首頁
    // ============================================================
    public function index()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		
		$settingModel = new SettingModel();
		
		// ============================================================
		// Slideshow 設定
		// ============================================================
		$slideshow = [
			'enabled' => $settingModel->get('slideshow_enabled', '1'),
			'autoplay' => $settingModel->get('slideshow_autoplay', '5000'),
			'slides' => [],
		];
		
		for ($i = 1; $i <= 5; $i++) {
			$image = $settingModel->get("slideshow_slide{$i}_image", '');
			if (empty($image)) continue;
			
			$slideshow['slides'][] = [
				'index' => $i,
				'title' => $settingModel->get("slideshow_slide{$i}_title", ''),
				'desc' => $settingModel->get("slideshow_slide{$i}_desc", ''),
				'image' => $image,
				'link' => $settingModel->get("slideshow_slide{$i}_link", ''),
				'btn_text' => $settingModel->get("slideshow_slide{$i}_btn_text", '了解詳情'),  // ✅ 新增
				'title_en' => $settingModel->get("slideshow_slide{$i}_title_en", ''),
				'desc_en' => $settingModel->get("slideshow_slide{$i}_desc_en", ''),
				'btn_text_en' => $settingModel->get("slideshow_slide{$i}_btn_text_en", ''),
			];
		}
		
		// ============================================================
		// ✅ 新增：數字統計
		// ============================================================
		$counter = [
			'subtitle' => $settingModel->get('counter_subtitle', '我們的承諾'),
			'title' => $settingModel->get('counter_title', '用心拍攝 · 留住感動'),
			'desc' => $settingModel->get('counter_desc', ''),
			'btn_text' => $settingModel->get('counter_btn', '更多關於我們'),
			'btn_url' => $settingModel->get('counter_btn_url', 'about'),  // ✅ 連結可改
			'items' => [],
		];
		
		for ($i = 1; $i <= 4; $i++) {
			$counter['items'][] = [
				'index' => $i,
				'number' => $settingModel->get("counter{$i}_number", '0'),
				'label' => $settingModel->get("counter{$i}_label", ''),
				'icon' => $settingModel->get("counter{$i}_icon", 'fa-star'),
			];
		}
		
		// ============================================================
		// ✅ 新增：關於我們
		// ============================================================
		$about = [
			'subtitle' => $settingModel->get('about_subtitle', '關於我們'),
			'title' => $settingModel->get('about_title', '用心・專業・貼心'),
			'desc' => $settingModel->get('about_desc', ''),
			'btn_text' => $settingModel->get('about_btn', '了解更多'),
			'btn_url' => $settingModel->get('about_btn_url', 'about'),  // ✅ 連結可改
			'image' => $settingModel->get('about_image', 'about-2.png'),
			'box1_title' => $settingModel->get('about_box1_title', 'Studio One'),
			'box1_desc' => $settingModel->get('about_box1_desc', '專業攝影團隊'),
			'box2_number' => $settingModel->get('about_box2_number', '20'),
			'box2_desc' => $settingModel->get('about_box2_desc', '年經驗 · 信心保證'),
		];
		
		// ============================================================
		// ✅ 新增：產品展示（Portfolio）
		// ============================================================
		$portfolio = [
			'subtitle' => $settingModel->get('portfolio_subtitle', '產品展示'),
			'title' => $settingModel->get('portfolio_title', '專業拍攝 · 真實呈現'),
			'view_all_text' => $settingModel->get('view_all_samples', '查看全部產品'),
			'view_all_url' => $settingModel->get('view_all_samples_url', 'sample'),  // ✅ 連結可改
			'display_count' => (int)$settingModel->get('portfolio_display_count', '6'),  // ✅ 顯示數量
			'photo_ids' => $settingModel->get('portfolio_photo_ids', ''),  // ✅ 自選相片
		];
		
		// ============================================================
		// ✅ 新增：影片展示區塊設定
		// ============================================================
		$videoSection = [
			'subtitle' => $settingModel->get('video_subtitle', '影片展示'),
			'title' => $settingModel->get('video_title', '透過影片了解我們的服務'),
			'more_text' => $settingModel->get('more_videos', '更多影片'),
			'more_url' => $settingModel->get('more_videos_url', 'videos'),  // ✅ 連結可改
		];
		
		// ============================================================
		// ✅ 新增：服務項目（含連結）
		// ============================================================
		$serviceSection = [
			'subtitle' => $settingModel->get('service_subtitle', '服務範圍'),
			'title' => $settingModel->get('service_title', '專業攝影 · 一站式方案'),
		];
		
		$services = [];
		for ($i = 1; $i <= 10; $i++) {
			$title = $settingModel->get("services_service{$i}_title", '');
			if (empty($title) && $i > 4) continue;
			if (empty($title)) {
				$title = $settingModel->get("service{$i}_title", '');
			}
			if (empty($title)) continue;
			
			$services[] = [
				'index' => $i,
				'icon' => $settingModel->get("service{$i}_icon", 'fa-camera'),
				'title' => $title,
				'desc' => $settingModel->get("services_service{$i}_desc", $settingModel->get("service{$i}_desc", '')),
				'image' => $settingModel->get("services_service{$i}_image", $settingModel->get("service{$i}_image", '')),
				'link' => $settingModel->get("service{$i}_link", 'sample'),  // ✅ 連結可改！
				'link_text' => $settingModel->get("service{$i}_link_text", '了解詳情'),  // ✅ 按鈕文字可改
			];
		}
		
		// ============================================================
		// ✅ 新增：影片列表
		// ============================================================
		$videos = [];
		for ($i = 1; $i <= 6; $i++) {
			$videoId = $settingModel->get("video{$i}_id", '');
			$url = $settingModel->get("videos_video{$i}_url", '');
			$title = $settingModel->get("videos_video{$i}_title", $settingModel->get("video{$i}_title", ''));
			
			if (empty($videoId) && empty($url)) continue;
			
			$videos[] = [
				'index' => $i,
				'id' => $videoId,
				'url' => $url,
				'title' => $title,
			];
		}
		
		// ============================================================
		// ✅ 新增：Banner 設定
		// ============================================================
		$bannerSettings = [
			'sub_text' => $settingModel->get('banner_sub_text', ''),
			'btn_text' => $settingModel->get('banner_btn_text', '了解服務'),
			'btn_url' => $settingModel->get('banner_btn_url', 'service'),  // ✅ 連結可改
		];
		
		// ============================================================
		// 傳到 view
		// ============================================================
		$data = [
			'page_title' => '內容管理',
			'slideshow' => $slideshow,
			'counter' => $counter,
			'about' => $about,
			'portfolio' => $portfolio,
			'video_section' => $videoSection,
			'service_section' => $serviceSection,
			'services' => $services,
			'videos' => $videos,
			'banner_settings' => $bannerSettings,
			'sample_gallery' => sample_gallery_items(),
		];
		
		return view('admin/content/index', $data);
	}


    // ============================================================
    // 更新內容 - 統一儲存到 settings 表
    // ============================================================
    public function update()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}

		$data = $this->request->getPost('data');
		
		if (empty($data)) {
			return redirect()->back()->with('error', '沒有要儲存的內容');
		}

		$settingModel = new SettingModel();
		$success = 0;

		foreach ($data as $section => $items) {
			foreach ($items as $key => $value) {
				// ============================================================
				// ✅ 根據 section 決定 key 與 group
				// ============================================================
				if ($section === 'samples') {
					// ✅ 相片樣本：key = sample_slot_X_image、sample_subtitle 等
					if (strpos($key, 'slot_') === 0) {
						// slot_1_image → sample_slot_1_image
						$settingKey = 'sample_' . $key;
					} else {
						// subtitle、title、view_all_text、view_all_url
						$settingKey = 'sample_' . $key;
					}
					$group = 'samples';
				} elseif ($key === 'banner_sub_text' || $key === 'banner_btn_text') {
					$settingKey = $key;
					$group = 'general';
				} else {
					$settingKey = $section . '_' . $key;
					$group = 'home';
				}
				
				$result = $settingModel->saveSetting($settingKey, $value, $group);
				if ($result) {
					$success++;
				}
			}
		}

		// 清除快取
		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		return redirect()->back()->with('success', "已儲存 {$success} 個內容項目");
	}


    // ============================================================
    // 新增服務
    // ============================================================
    public function addService()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$settingModel = new SettingModel();
		$newIndex = 0;
		for ($i = 1; $i <= 30; $i++) {
			$title = trim((string)$settingModel->get("services_service{$i}_title", ''));
			if ($title === '') {
				$newIndex = $i;
				break;
			}
		}
		if ($newIndex === 0) {
			return $this->jsonError('服務項目已達 30 個上限');
		}

		$settingModel->saveSetting("services_service{$newIndex}_title", '新服務項目', 'home');
		$settingModel->saveSetting("services_service{$newIndex}_desc", '請輸入服務描述', 'home');
		$settingModel->saveSetting("services_service{$newIndex}_icon", 'fa-camera', 'home');
		$settingModel->saveSetting("services_service{$newIndex}_link", 'sample', 'home');
		$settingModel->saveSetting("services_service{$newIndex}_link_text", '了解詳情', 'home');

		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		return $this->jsonSuccess([], '已新增服務項目');
	}

    public function saveServiceGallery($index)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $index = (int)$index;
        if ($index < 1 || $index > 30) {
            return $this->jsonError('服務編號不正確');
        }

        helper('photo');
        $raw = str_replace(['，', '、', ';', '；'], ',', (string)$this->request->getPost('photo_ids'));
        $tokens = array_values(array_filter(array_map('trim', explode(',', $raw)), static function ($token) {
            return $token !== '';
        }));
        $clean = [];
        foreach ($tokens as $token) {
            $samplePhoto = sample_photo_lookup($token);
            $stored = $samplePhoto['code'] ?? (ctype_digit($token) ? $token : '');
            if ($stored !== '' && !in_array($stored, $clean, true)) {
                $clean[] = $stored;
            }
        }

        $value = implode(',', $clean);
        (new SettingModel())->saveSetting("services_service{$index}_photo_ids", $value, 'home');
        \Config\Services::cache()->delete('settings_all');

        return $this->jsonSuccess(['photo_ids' => $value], '內頁相片已儲存，重新整理服務頁即可看到');
    }

    // ============================================================
    // 刪除服務
    // ============================================================
    public function deleteService($index)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$settingModel = new SettingModel();
		// ✅ 移除多餘的底線
		$settingModel->deleteSetting("services_service{$index}_title");
		$settingModel->deleteSetting("services_service{$index}_desc");
		$settingModel->deleteSetting("services_service{$index}_icon");
		$settingModel->deleteSetting("services_service{$index}_link");
		$settingModel->deleteSetting("services_service{$index}_link_text");

		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		return $this->jsonSuccess([], '已刪除服務項目');
	}

    // ============================================================
    // 新增影片
    // ============================================================
    public function addVideo()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$count = (int)$this->request->getPost('count');
		$newIndex = $count + 1;
		
		$settingModel = new SettingModel();
		// ✅ 移除多餘的底線，用 _id 而非 _url
		$settingModel->saveSetting("videos_video{$newIndex}_id", '', 'home');
		$settingModel->saveSetting("videos_video{$newIndex}_title", '新影片', 'home');

		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		return $this->jsonSuccess([], '已新增影片');
	}

    // ============================================================
    // 刪除影片
    // ============================================================
    public function deleteVideo($index)
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$settingModel = new SettingModel();
		// ✅ 移除多餘的底線
		$settingModel->deleteSetting("videos_video{$index}_id");
		$settingModel->deleteSetting("videos_video{$index}_title");

		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		return $this->jsonSuccess([], '已刪除影片');
	}

    // ============================================================
    // 上傳 Banner 圖片
    // ============================================================
	public function uploadBanner()
	{
		// ✅ 統一回傳 JSON
		header('Content-Type: application/json');

		if (!session()->get('is_admin')) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '請先登入管理後台'
			]);
		}

		// ============================================================
		// 1. 取得參數
		// ============================================================
		$file = $this->request->getFile('banner_image');
		$fieldName = trim($this->request->getPost('field_name') ?? '');
		$fieldType = $this->request->getPost('field_type') ?? 'banner';

		// ============================================================
		// 2. 驗證參數
		// ============================================================
		if (empty($fieldName)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '缺少欄位名稱 (field_name)'
			]);
		}

		if (!$file || !$file->isValid()) {
			$errorMsg = '請選擇有效的圖片檔案';
			if ($file) {
				$errorCode = $file->getError();
				$errorMessages = [
					UPLOAD_ERR_INI_SIZE   => '檔案超過伺服器限制 (upload_max_filesize)',
					UPLOAD_ERR_FORM_SIZE  => '檔案超過表單限制 (MAX_FILE_SIZE)',
					UPLOAD_ERR_PARTIAL    => '檔案只有部分上傳成功',
					UPLOAD_ERR_NO_FILE    => '沒有檔案被上傳',
					UPLOAD_ERR_NO_TMP_DIR => '找不到暫存目錄',
					UPLOAD_ERR_CANT_WRITE => '無法寫入暫存目錄',
					UPLOAD_ERR_EXTENSION  => 'PHP 擴充功能阻止了上傳',
				];
				$errorMsg = $errorMessages[$errorCode] ?? '上傳錯誤 (代碼: ' . $errorCode . ')';
			}
			return $this->response->setJSON([
				'success' => false,
				'message' => $errorMsg
			]);
		}

		// ============================================================
		// 3. 驗證檔案類型（MIME 檢查）
		// ============================================================
		$mimeType = $file->getMimeType();
		$isSvg = is_svg_upload($file);
		$allowedMimes = [
			'image/jpeg',
			'image/jpg',
			'image/png',
			'image/gif',
			'image/webp',
		];

		// Slideshow 可同時上傳 MP4
		if ($fieldType === 'slideshow') {
			$allowedMimes[] = 'video/mp4';
			$allowedMimes[] = 'video/quicktime';
		}

		if (!$isSvg && !in_array($mimeType, $allowedMimes)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => $fieldType === 'slideshow'
					? '不支援的檔案格式，請使用 JPG、PNG、GIF、WebP、SVG 或 MP4'
					: '不支援的檔案格式，請使用 JPG、PNG、GIF、WebP 或 SVG'
			]);
		}

		// ============================================================
		// 4. 驗證檔案大小（圖片 5MB；Slideshow 影片 50MB）
		// ============================================================
		$isVideo = strpos($mimeType, 'video/') === 0;
		$maxSize = ($fieldType === 'slideshow' && $isVideo)
			? 50 * 1024 * 1024
			: 5 * 1024 * 1024;
		if ($file->getSize() > $maxSize) {
			return $this->response->setJSON([
				'success' => false,
				'message' => $isVideo
					? '影片過大，請壓縮後再上傳（最大 50MB）'
					: '檔案過大，請壓縮後再上傳（最大 5MB）'
			]);
		}

		// ============================================================
		// 5. 驗證副檔名
		// ============================================================
		$extension = $isSvg ? 'svg' : strtolower($file->getExtension());
		$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
		if ($fieldType === 'slideshow') {
			$allowedExtensions[] = 'mp4';
			$allowedExtensions[] = 'mov';
		}
		
		if (!in_array($extension, $allowedExtensions)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '不允許的檔案副檔名 (.' . $extension . ')'
			]);
		}

		// ============================================================
		// 6. 決定上傳目錄（slideshow 與顯示路徑一致：banner/）
		// ============================================================
		if ($fieldType === 'slideshow') {
			$uploadPath = FCPATH . 'assets/images/banner/';
			$prefix = 'slide_';
		} elseif ($fieldType === 'sample') {
			$uploadPath = FCPATH . 'uploads/samples/org/';
			$prefix = 'sample_';
		} elseif ($fieldType === 'service') {
			$uploadPath = FCPATH . 'uploads/service/';
			$prefix = 'service_';
		} else {
			$uploadPath = FCPATH . 'assets/images/banner/';
			$prefix = 'banner_';
		}

		// ✅ 檢查目錄存在 + 可寫入
		if (!is_dir($uploadPath)) {
			if (!@mkdir($uploadPath, 0755, true)) {
				return $this->response->setJSON([
					'success' => false,
					'message' => '無法建立目錄：' . $uploadPath,
				]);
			}
		}

		if (!is_writable($uploadPath)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '目錄無法寫入：' . $uploadPath,
			]);
		}

		// ============================================================
		// 7. 刪除舊檔案（若存在）
		// ============================================================
		$settingModel = new SettingModel();

		if ($fieldType === 'slideshow') {
			$settingKey = 'slideshow_' . $fieldName;
			$group = 'home';
		} elseif ($fieldType === 'sample') {
			$settingKey = (strpos($fieldName, 'sample_') === 0) ? $fieldName : ('sample_' . $fieldName);
			$group = 'samples';
		} elseif ($fieldType === 'service') {
			// $fieldName 例如 "service1_hero_image" → services_service1_hero_image
			$settingKey = 'services_' . $fieldName;
			$group = 'home';
		} else {
			$settingKey = 'home_' . $fieldName;
			$group = 'home';
		}
		
		// 取得舊檔名
		$oldFilename = $settingModel->get($settingKey, '');
		if (!empty($oldFilename)) {
			if ($fieldType === 'sample') {
				sample_photo_unlink($oldFilename);
			} else {
				$oldFilePath = $uploadPath . $oldFilename;
				if (file_exists($oldFilePath)) {
					@unlink($oldFilePath);
				}
			}
		}

		// ============================================================
		// 8. 生成新檔名並移動檔案
		// ============================================================
		$newFilename = $prefix . uniqid() . '.' . $extension;

		if (!store_uploaded_image($file, $uploadPath, $newFilename)) {
			return $this->response->setJSON([
				'success' => false,
				'message' => '檔案儲存失敗，若是 SVG 請確認檔案內容有效'
			]);
		}

		if ($fieldType === 'sample') {
			$smallDir = FCPATH . 'uploads/samples/small/';
			if (!is_dir($smallDir)) {
				@mkdir($smallDir, 0755, true);
			}
			if ($extension === 'svg') {
				@copy($uploadPath . $newFilename, $smallDir . $newFilename);
			} else {
				try {
					\Config\Services::image()
						->withFile($uploadPath . $newFilename)
						->resize(800, 600, true, 'auto')
						->save($smallDir . $newFilename, 80);
				} catch (\Exception $e) {
					log_message('error', 'Sample thumbnail error: ' . $e->getMessage());
				}
			}
		}

		// ============================================================
		// 9. 儲存到資料庫
		// ============================================================
		$settingModel->saveSetting($settingKey, $newFilename, $group);

		// 清除快取
		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		// ============================================================
		// 10. 回傳結果
		// ============================================================
		$urlPath = 'assets/images/banner/';
		if ($fieldType === 'sample') {
			$urlPath = '';
		} elseif ($fieldType === 'service') {
			$urlPath = 'uploads/service/';
		}

		$publicUrl = $fieldType === 'sample'
			? sample_photo_url($newFilename, 'small')
			: base_url($urlPath . $newFilename);

		return $this->response->setJSON([
			'success'  => true,
			'filename' => $newFilename,
			'url'      => $publicUrl,
			'is_video' => in_array($extension, ['mp4', 'mov'], true),
			'message'  => in_array($extension, ['mp4', 'mov'], true) ? '影片上傳成功' : '圖片上傳成功',
		]);
	}

    // ============================================================
    // 相片樣本管理
    // ============================================================
    public function samples()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		
		$settingModel = new SettingModel();
		$sampleSettings = $settingModel->getGroupKeyValue('sample');
		
		// ============================================================
		// 取得所有分類
		// ============================================================
		$categories = [];
		foreach ($sampleSettings as $key => $value) {
			if (preg_match('/^cat_(\d+)_title$/', $key, $matches)) {
				$catId = (int)$matches[1];
				$categories[$catId] = [
					'id' => $catId,
					'title' => $value,
					'sort' => (int)($sampleSettings["cat_{$catId}_sort"] ?? $catId),
					'photos' => [],
				];
			}
		}
		
		// ============================================================
		// ✅ 取得每個分類下的相片（支援兩種命名格式）
		// ============================================================
		foreach ($sampleSettings as $key => $value) {
			$catId = null;
			$photoId = null;
			
			// 格式 1：photo_X_Y_image （新版）
			if (preg_match('/^photo_(\d+)_(\d+)_image$/', $key, $matches)) {
				$catId = (int)$matches[1];
				$photoId = (int)$matches[2];
				$descKey = "photo_{$catId}_{$photoId}_desc";
			}
			// 格式 2：category_X_photo_Y_image （舊版）
			elseif (preg_match('/^category_(\d+)_photo_(\d+)_image$/', $key, $matches)) {
				$catId = (int)$matches[1];
				$photoId = (int)$matches[2];
				$descKey = "category_{$catId}_photo_{$photoId}_desc";
			}
			
			if ($catId !== null && isset($categories[$catId])) {
				$categories[$catId]['photos'][] = [
					'id' => $photoId,
					'image' => $value,
					'desc' => $sampleSettings[$descKey] ?? '',
				];
			}
		}
		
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
		
		// ============================================================
		// 頁面設定
		// ============================================================
		$pageTitle = $settingModel->get('sample_page_title', '產品展示');
		$pageSubtitle = $settingModel->get('sample_page_subtitle', '瀏覽我們的相片樣本，了解我們的拍攝風格和品質');
		$pageTitleEn = $settingModel->get('sample_page_title_en', 'Portfolio');
		$pageSubtitleEn = $settingModel->get('sample_page_subtitle_en', '');
		
		$usedImages = [];
		foreach ($sampleSettings as $key => $value) {
			if (preg_match('/_image$/', $key) && $value !== '') {
				$usedImages[basename((string)$value)] = true;
			}
		}
		$existingFiles = [];
		foreach (['uploads/samples/', 'uploads/samples/org/', 'uploads/samples/small/'] as $dir) {
			$fullDir = FCPATH . $dir;
			if (!is_dir($fullDir)) {
				continue;
			}
			foreach (scandir($fullDir) as $name) {
				if (!preg_match('/\.(jpe?g|png|gif|webp|svg)$/i', $name)) {
					continue;
				}
				if (isset($usedImages[$name]) || isset($existingFiles[$name])) {
					continue;
				}
				if (is_file($fullDir . $name)) {
					$existingFiles[$name] = $name;
				}
			}
		}
		ksort($existingFiles);

		$data = [
			'page_title' => '相片樣本管理',
			'categories' => $categories,
			'existing_sample_files' => array_values($existingFiles),
			'sample_page_title' => $pageTitle,
			'sample_page_subtitle' => $pageSubtitle,
			'sample_page_title_en' => $pageTitleEn,
			'sample_page_subtitle_en' => $pageSubtitleEn,
		];
		
		return view('admin/content/samples', $data);
	}
	
	public function updateSamplePage()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}

		$settingModel = new SettingModel();

		// ✅ 儲存頁面標題
		$settingModel->saveSetting(
			'sample_page_title',
			$this->request->getPost('sample_page_title') ?? '產品展示',
			'sample'
		);

		// ✅ 儲存頁面副標題
		$settingModel->saveSetting(
			'sample_page_subtitle',
			$this->request->getPost('sample_page_subtitle') ?? '',
			'sample'
		);

		// ✅ 儲存英文頁面標題／副標題
		$settingModel->saveSetting(
			'sample_page_title_en',
			$this->request->getPost('sample_page_title_en') ?? '',
			'sample'
		);

		$settingModel->saveSetting(
			'sample_page_subtitle_en',
			$this->request->getPost('sample_page_subtitle_en') ?? '',
			'sample'
		);

		// ✅ 處理 Hero 圖片上傳
		$file = $this->request->getFile('sample_page_hero_image');
		if ($file && $file->isValid() && !$file->hasMoved()) {
			$uploadPath = FCPATH . 'uploads/samples/hero/';
			if (!is_dir($uploadPath)) {
				mkdir($uploadPath, 0755, true);
			}

			$newName = 'hero_' . uniqid() . '.' . $file->getExtension();
			$file->move($uploadPath, $newName);

			$settingModel->saveSetting('sample_page_hero_image', $newName, 'sample');
		}

		// 清除快取
		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		// ✅ 明確跳轉回後台樣本管理頁（而不是 back()）
		return redirect()->to('/admin/content/samples')
						 ->with('success', '產品展示頁面設定已儲存');
	}

    // ============================================================
    // 新增樣本分類
    // ============================================================
    public function addCategory()
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $title = trim($this->request->getPost('title') ?? '');
        if (empty($title)) {
            return $this->jsonError('請輸入分類名稱');
        }

        $settingModel = new SettingModel();
        
        // 找出目前最大分類 ID
        $allSettings = $settingModel->getGroupKeyValue('sample');
        $maxId = 0;
        foreach ($allSettings as $key => $value) {
            if (preg_match('/^cat_(\d+)_title$/', $key, $matches)) {
                $maxId = max($maxId, (int)$matches[1]);
            }
        }
        $newId = $maxId + 1;

        // 儲存分類
        $settingModel->saveSetting("cat_{$newId}_title", $title, 'sample');
        $settingModel->saveSetting("cat_{$newId}_sort", $newId, 'sample');

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->jsonSuccess([
            'id' => $newId,
            'title' => $title,
        ], '分類已新增');
    }

    // ============================================================
    // 刪除樣本分類
    // ============================================================
    public function deleteCategory($id)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $id = (int)$id;
        $settingModel = new SettingModel();
        $allSettings = $settingModel->getGroupKeyValue('sample');

        // 刪除該分類下的所有相片（含實體檔案）
        foreach ($allSettings as $key => $value) {
            if (preg_match("/^photo_{$id}_(\d+)_image$/", $key, $matches)) {
                $filename = $value;
                sample_photo_unlink($filename);
                $settingModel->deleteSetting($key);
            }
            if (strpos($key, "photo_{$id}_") === 0) {
                $settingModel->deleteSetting($key);
            }
        }

        // 刪除分類
        $settingModel->deleteSetting("cat_{$id}_title");
        $settingModel->deleteSetting("cat_{$id}_sort");

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->jsonSuccess([], '分類已刪除');
    }

    // ============================================================
    // 上傳分類相片
    // ============================================================
    public function uploadCategoryPhoto($categoryId)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $categoryId = (int)$categoryId;
        $file = $this->request->getFile('photo');

        if (!$file || !$file->isValid()) {
            return $this->jsonError('請選擇有效的圖片');
        }

        if (!image_upload_allowed($file, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
            return $this->jsonError('只支援 JPG、PNG、WebP、GIF、SVG');
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->jsonError('檔案過大，請壓縮後再上傳（最大 5MB）');
        }

        // 上傳路徑
        $uploadPath = FCPATH . 'uploads/samples/';
        $smallPath = $uploadPath . 'small/';
        $orgPath = $uploadPath . 'org/';

        if (!is_dir($smallPath)) mkdir($smallPath, 0755, true);
        if (!is_dir($orgPath)) mkdir($orgPath, 0755, true);

        $extension = upload_image_extension($file);
        $filename = 'sample_' . $categoryId . '_' . uniqid() . '.' . $extension;

        if (!store_uploaded_image($file, $orgPath, $filename)) {
            return $this->jsonError('圖片儲存失敗，若是 SVG 請確認檔案內容有效');
        }

        if ($extension === 'svg') {
            @copy($orgPath . $filename, $smallPath . $filename);
        } else {
            try {
                $image = \Config\Services::image();
                $image->withFile($orgPath . $filename)
                      ->resize(800, 600, true, 'auto')
                      ->save($smallPath . $filename, 80);
            } catch (\Exception $e) {
                log_message('error', 'Sample thumbnail error: ' . $e->getMessage());
            }
        }

        // 儲存到 settings
        $settingModel = new SettingModel();
        $allSettings = $settingModel->getGroupKeyValue('sample');

        // 找出該分類下的最大相片 ID
        $maxPhotoId = 0;
        foreach ($allSettings as $key => $value) {
            if (preg_match("/^photo_{$categoryId}_(\d+)_image$/", $key, $matches)) {
                $maxPhotoId = max($maxPhotoId, (int)$matches[1]);
            }
        }
        $newPhotoId = $maxPhotoId + 1;

        $settingModel->saveSetting("photo_{$categoryId}_{$newPhotoId}_image", $filename, 'sample');
        $settingModel->saveSetting("photo_{$categoryId}_{$newPhotoId}_desc", $this->request->getPost('desc') ?? '', 'sample');

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->jsonSuccess([
            'id' => $newPhotoId,
            'filename' => $filename,
        ], '相片已上傳');
    }

    public function attachExistingSamplePhoto($categoryId)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $categoryId = (int)$categoryId;
        $filename = basename(str_replace('\\', '/', (string)$this->request->getPost('filename')));
        if ($filename === '' || !preg_match('/\.(jpe?g|png|gif|webp)$/i', $filename)) {
            return $this->jsonError('請選擇相片');
        }
        helper('photo');
        if (sample_photo_path($filename, 'org') === '' && sample_photo_path($filename, 'small') === '') {
            return $this->jsonError('找不到這張舊相片');
        }

        $settingModel = new SettingModel();
        $allSettings = $settingModel->getGroupKeyValue('sample');
        $maxPhotoId = 0;
        foreach ($allSettings as $key => $value) {
            if (preg_match("/^photo_{$categoryId}_(\d+)_image$/", $key, $matches)) {
                $maxPhotoId = max($maxPhotoId, (int)$matches[1]);
            }
        }

        $newPhotoId = $maxPhotoId + 1;
        $settingModel->saveSetting("photo_{$categoryId}_{$newPhotoId}_image", $filename, 'sample');
        $settingModel->saveSetting("photo_{$categoryId}_{$newPhotoId}_desc", $this->request->getPost('desc') ?? '', 'sample');
        \Config\Services::cache()->delete('settings_all');

        return $this->jsonSuccess(['id' => $newPhotoId, 'filename' => $filename], '已加入舊相片');
    }

    // ============================================================
    // 刪除分類相片
    // ============================================================
    public function deleteCategoryPhoto($categoryId, $photoId)
    {
        header('Content-Type: application/json');

        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $categoryId = (int)$categoryId;
        $photoId = (int)$photoId;

        $settingModel = new SettingModel();
        $allSettings = $settingModel->getGroupKeyValue('sample');

        // 刪除檔案
        $imageKey = "photo_{$categoryId}_{$photoId}_image";
        if (isset($allSettings[$imageKey])) {
            $filename = $allSettings[$imageKey];
            sample_photo_unlink($filename);
        }

        // 刪除設定
        $settingModel->deleteSetting($imageKey);
        $settingModel->deleteSetting("photo_{$categoryId}_{$photoId}_desc");

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->jsonSuccess([], '相片已刪除');
    }

    public function updateCategory($id)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $id = (int)$id;
        $title = trim((string)$this->request->getPost('title'));
        if ($title === '') {
            return $this->jsonError('請輸入分類名稱');
        }

        $settingModel = new SettingModel();
        if ($settingModel->get("cat_{$id}_title", null) === null) {
            return $this->jsonError('找不到此分類');
        }

        $settingModel->saveSetting("cat_{$id}_title", $title, 'sample');
        \Config\Services::cache()->delete('settings_all');

        return $this->jsonSuccess(['title' => $title], '分類已更新');
    }

    public function updateSamplePhoto($categoryId, $photoId)
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $categoryId = (int)$categoryId;
        $photoId = (int)$photoId;
        $desc = trim((string)$this->request->getPost('desc'));
        $imageKey = "photo_{$categoryId}_{$photoId}_image";

        $settingModel = new SettingModel();
        if ($settingModel->get($imageKey, '') === '') {
            return $this->jsonError('找不到此相片');
        }

        $settingModel->saveSetting("photo_{$categoryId}_{$photoId}_desc", $desc, 'sample');
        \Config\Services::cache()->delete('settings_all');

        return $this->jsonSuccess(['desc' => $desc], '相片說明已更新');
    }
	
	 // ============================================================
    // ✅ 靜態頁面管理（關於我們、私隱政策、使用條款、送貨政策...）
    // ============================================================
    public function pages()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}

		$settingModel = new SettingModel();

		// ============================================================
		// ✅ 定義頁面結構（含 key 前綴映射）
		// ============================================================
		$pageDefinitions = [
			'about' => [
				'title' => '關於我們',
				'prefix' => 'about',
				'group' => 'about',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'content' => ['label' => '頁面內容（HTML）', 'type' => 'textarea', 'rows' => 15],
					'meta_description' => ['label' => 'SEO 描述', 'type' => 'text'],
					'meta_keywords' => ['label' => 'SEO 關鍵字', 'type' => 'text'],
				],
			],
			'privacy' => [
				'title' => '私隱政策',
				'prefix' => 'privacy',
				'group' => 'privacy',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'content' => ['label' => '頁面內容（HTML）', 'type' => 'textarea', 'rows' => 15],
					'last_updated' => ['label' => '最後更新日期', 'type' => 'text'],
				],
			],
			'terms' => [
				'title' => '使用條款及免責聲明',
				'prefix' => 'terms',
				'group' => 'terms',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'content' => ['label' => '頁面內容（HTML）', 'type' => 'textarea', 'rows' => 15],
					'last_updated' => ['label' => '最後更新日期', 'type' => 'text'],
				],
			],
			'shipping' => [
				'title' => '送貨及退換貨政策',
				'prefix' => 'shipping',
				'group' => 'shipping',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'content' => ['label' => '頁面內容（HTML）', 'type' => 'textarea', 'rows' => 15],
					'last_updated' => ['label' => '最後更新日期', 'type' => 'text'],
				],
			],
			'service' => [
				'title' => '服務範疇',
				'prefix' => 'service_scope',
				'group' => 'service',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'subtitle' => ['label' => '副標題', 'type' => 'text'],
					'content' => ['label' => '頁面內容（HTML）', 'type' => 'textarea', 'rows' => 15],
				],
			],

			'contact_page' => [
				'title' => '聯絡我們',
				'prefix' => 'contact_page',
				'group' => 'contact_page',
				'fields' => [
					'title' => ['label' => '頁面標題', 'type' => 'text'],
					'subtitle' => ['label' => '副標題', 'type' => 'text'],
					'address' => ['label' => '地址', 'type' => 'text'],
					'phone' => ['label' => '電話', 'type' => 'text'],
					'fax' => ['label' => '傳真', 'type' => 'text'],
					'email' => ['label' => '電郵', 'type' => 'text'],
					'working_hours' => ['label' => '營業時間', 'type' => 'text'],
					'facebook_url' => ['label' => 'Facebook URL', 'type' => 'text'],
					'map_embed' => ['label' => 'Google Map iframe 嵌入碼', 'type' => 'textarea', 'rows' => 4],
				],
			],
		];

		// ============================================================
		// ✅ 取得每個頁面的現有值
		// ============================================================
		$pagesData = [];
		foreach ($pageDefinitions as $pageKey => $def) {
			$prefix = $def['prefix'] ?? $pageKey;
			
			$pagesData[$pageKey] = [
				'key' => $pageKey,
				'title' => $def['title'],
				'icon' => $def['icon'] ?? 'fa-file',
				'color' => $def['color'] ?? '#e88a2a',
				'prefix' => $prefix,
				'group' => $def['group'] ?? 'general',
				'fields' => $def['fields'],
				'values' => [],
				'values_en' => [],
			];
			
			foreach ($def['fields'] as $fieldKey => $fieldDef) {
				// ✅ 使用正確的 key 前綴
				$settingKey = "{$prefix}_{$fieldKey}";
				$pagesData[$pageKey]['values'][$fieldKey] = $settingModel->get($settingKey, '');
				$pagesData[$pageKey]['values_en'][$fieldKey] = $settingModel->get($settingKey . '_en', '');
			}
		}

		$data = [
			'page_title' => '頁面內容管理',
			'pages' => $pagesData,
		];

		return view('admin/content/pages', $data);
	}
	
	
    // ============================================================
    // ✅ 儲存頁面內容
    // ============================================================
    public function savePage()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}

		$pageKey = $this->request->getPost('page_key');
		$fields = $this->request->getPost('fields');

		if (empty($pageKey) || empty($fields) || !is_array($fields)) {
			return redirect()->to('/admin/content/pages')->with('error', '缺少必要參數');
		}

		$settingModel = new SettingModel();
		$success = 0;

		// ============================================================
		// ✅ 服務內頁：service_page_1 → services_service1_*
		// ============================================================
		if (strpos($pageKey, 'service_page_') === 0) {
			// service_page_1 → 取出 1
			$serviceIndex = str_replace('service_page_', '', $pageKey);
			
			if (is_numeric($serviceIndex)) {
				// ✅ 對應到 services_service{N}_*
				$prefix = "services_service{$serviceIndex}";
				$group = 'home';
			} else {
				// 舊格式（slug）：service_page_group-photo
				$prefix = $pageKey;
				$group = 'service_pages';
			}
		} else {
			$keyPrefixMap = [
				'about'        => 'about',
				'privacy'      => 'privacy',
				'terms'        => 'terms',
				'shipping'     => 'shipping',
				'service'      => 'service_scope',
				'contact_page' => 'contact_page',
			];

			$groupMap = [
				'about'        => 'about',
				'privacy'      => 'privacy',
				'terms'        => 'terms',
				'shipping'     => 'shipping',
				'service'      => 'service',
				'contact_page' => 'contact_page',
			];

			$prefix = $keyPrefixMap[$pageKey] ?? $pageKey;
			$group = $groupMap[$pageKey] ?? 'general';
		}

		foreach ($fields as $fieldKey => $value) {
			$settingKey = "{$prefix}_{$fieldKey}";
			$result = $settingModel->saveSetting($settingKey, $value, $group);
			if ($result) $success++;
		}

		// 清除快取
		$cache = \Config\Services::cache();
		$cache->delete('settings_all');

		// ✅ AJAX 請求回傳 JSON
		if ($this->request->isAJAX()) {
			return $this->response->setJSON([
				'success' => true,
				'message' => "已儲存 {$success} 個欄位"
			]);
		}

		return redirect()->to('/admin/content/pages')->with('success', "已儲存 {$success} 個欄位");
	}
	
    // ============================================================
    // JSON 輔助方法
    // ============================================================
    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }
}