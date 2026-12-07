<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Content extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $data = [
            'page_title' => '內容管理'
        ];

        return view('admin/content/index', $data);
    }

    /**
     * 更新內容
     */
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
                // 組合 key: section_key
                $settingKey = $section . '_' . $key;
                $result = $settingModel->saveSetting($settingKey, $value, 'home');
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

    /**
     * 上傳 Banner 圖片
     */
    public function uploadBanner()
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        $file = $this->request->getFile('banner_image');
        $fieldName = $this->request->getPost('field_name');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請選擇有效的圖片檔案'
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
                'message' => '檔案過大，請壓縮後再上傳 (最大 5MB)'
            ]);
        }

        // 確保目錄存在
        $uploadPath = WRITEPATH . '../public/assets/images/banner/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // 生成檔案名稱
        $extension = upload_image_extension($file);
        $filename = $fieldName . '_' . time() . '.' . $extension;
        if (!store_uploaded_image($file, $uploadPath, $filename)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '圖片儲存失敗，若是 SVG 請確認檔案內容有效'
            ]);
        }

        // 更新 settings 表
        $settingModel = new SettingModel();
        $settingModel->saveSetting($fieldName, $filename, 'home');

        // 清除快取
        $cache = \Config\Services::cache();
        $cache->delete('settings_all');

        return $this->response->setJSON([
            'success' => true,
            'message' => '圖片上傳成功',
            'filename' => $filename
        ]);
    }

    /**
     * 新增服務
     */
    public function addService()
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        $count = (int)$this->request->getPost('count') + 1;
        $settingModel = new SettingModel();
        
        // 創建新的服務項目
        $settingModel->saveSetting('service_' . $count . '_title', '新服務項目', 'home');
        $settingModel->saveSetting('service_' . $count . '_desc', '請輸入服務描述', 'home');
        $settingModel->saveSetting('service_' . $count . '_image', 'service' . $count . '.jpg', 'home');

        return $this->response->setJSON([
            'success' => true,
            'message' => '服務已新增'
        ]);
    }

    /**
     * 刪除服務
     */
    public function deleteService($id)
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        $settingModel = new SettingModel();
        $settingModel->deleteSetting('service_' . $id . '_title');
        $settingModel->deleteSetting('service_' . $id . '_desc');
        $settingModel->deleteSetting('service_' . $id . '_image');

        return $this->response->setJSON([
            'success' => true,
            'message' => '服務已刪除'
        ]);
    }

    /**
     * 新增影片
     */
    public function addVideo()
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        $count = (int)$this->request->getPost('count') + 1;
        $settingModel = new SettingModel();
        
        $settingModel->saveSetting('video_' . $count . '_url', '', 'home');
        $settingModel->saveSetting('video_' . $count . '_title', '新影片', 'home');

        return $this->response->setJSON([
            'success' => true,
            'message' => '影片已新增'
        ]);
    }

    /**
     * 刪除影片
     */
    public function deleteVideo($id)
    {
        if (!session()->get('is_admin')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '請先登入管理後台'
            ]);
        }

        $settingModel = new SettingModel();
        $settingModel->deleteSetting('video_' . $id . '_url');
        $settingModel->deleteSetting('video_' . $id . '_title');

        return $this->response->setJSON([
            'success' => true,
            'message' => '影片已刪除'
        ]);
    }
	
	public function updateSamplePage()
	{
		if (!session()->get('is_admin')) {
			return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
		}
		
		$settingModel = new SettingModel();
		
		$settingModel->saveSetting('sample_page_title', 
			$this->request->getPost('sample_page_title') ?? '產品展示', 'sample');
		$settingModel->saveSetting('sample_page_subtitle', 
			$this->request->getPost('sample_page_subtitle') ?? '', 'sample');
		
		$cache = \Config\Services::cache();
		$cache->delete('settings_all');
		
		return redirect()->back()->with('success', '產品展示頁面設定已儲存');
	}
	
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
					'photos' => [],  // ✅ 準備相片陣列
				];
			}
		}
		
		// ============================================================
		// 取得每個分類下的相片
		// ============================================================
		foreach ($sampleSettings as $key => $value) {
			if (preg_match('/^photo_(\d+)_(\d+)_image$/', $key, $matches)) {
				$catId = (int)$matches[1];
				$photoId = (int)$matches[2];
				
				if (isset($categories[$catId])) {
					$categories[$catId]['photos'][] = [
						'id' => $photoId,
						'image' => $value,
						'desc' => $sampleSettings["photo_{$catId}_{$photoId}_desc"] ?? '',
					];
				}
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
		
		$data = [
			'page_title' => '相片樣本管理',
			'categories' => $categories,
			'sample_page_title' => $pageTitle,
			'sample_page_subtitle' => $pageSubtitle,
		];
		
		return view('admin/content/samples', $data);
	}
}