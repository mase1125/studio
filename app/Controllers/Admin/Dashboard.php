<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\StudentModel;
use App\Models\PhotoModel;
use App\Models\SchoolModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入');
        }

        $orderModel = new OrderModel();
        $studentModel = new StudentModel();
        $photoModel = new PhotoModel();
        $schoolModel = new SchoolModel();

        // ✅ 訂單統計
        $orderStats = $orderModel->getStats();
        
        // ✅ 如果 orderStats 為空，設置默認值
        if (empty($orderStats)) {
            $orderStats = [
                'total_orders' => 0,
                'pending_orders' => 0,
                'paid_orders' => 0,
                'processing_orders' => 0,
                'completed_orders' => 0,
                'cancelled_orders' => 0,
                'total_amount' => 0,
                'paid_amount' => 0
            ];
        }

        // ✅ 學生總數
        $studentCount = $studentModel->where('is_active', 1)->countAllResults();

        // ✅ 相片總數
        $photoCount = $photoModel->where('is_active', 1)->where('is_deleted', 0)->countAllResults();

        // ✅ 最近訂單（獲取學生名稱）
        $recentOrders = $orderModel->select('orders.*, students.name as student_name')
                                   ->join('students', 'students.id = orders.student_id', 'left')
                                   ->orderBy('orders.created_at', 'DESC')
                                   ->limit(10)
                                   ->findAll();

        // ✅ 各學校訂單統計
        $schoolStats = $this->getSchoolOrderStats();

        // ✅ 每日訂單趨勢（最近30天）
        $dailyStats = $orderModel->getDailyStats(30);

        $data = [
            'page_title' => '管理後台',
            'order_stats' => $orderStats,
            'student_count' => $studentCount,
            'photo_count' => $photoCount,
            'school_count' => $schoolModel->countAll(),
            'recent_orders' => $recentOrders,
            'school_stats' => $schoolStats,
            'daily_stats' => $dailyStats,
            'status_labels' => OrderModel::getStatusLabels(),
            'status_colors' => OrderModel::getStatusColors()
        ];

        return view('admin/dashboard/index', $data);
    }

    /**
     * 獲取各學校訂單統計
     */
    private function getSchoolOrderStats()
	{
		$db = \Config\Database::connect();
		
		$sql = "
			SELECT 
				s.id,
				s.name,
				COUNT(o.id) as order_count,
				COALESCE(SUM(o.total_amount), 0) as total_amount
			FROM schools s
			LEFT JOIN students st ON st.school_id = s.id
			LEFT JOIN orders o ON o.student_id = st.id AND o.status NOT IN ('cancelled', 'refunded')
			GROUP BY s.id, s.name
			ORDER BY order_count DESC
		";
		
		$result = $db->query($sql)->getResultArray();
		
		// ✅ 如果沒有數據，返回空陣列
		return $result ?: [];
	}

    /**
     * 清除快取
     */
    public function clearCache()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $cache = \Config\Services::cache();
        $cache->clean();

        // 清除視圖快取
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

    /**
     * 系統資訊
     */
    public function systemInfo()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $data = [
            'page_title' => '系統資訊',
            'php_version' => phpversion(),
            'ci_version' => \CodeIgniter\CodeIgniter::CI_VERSION,
            'environment' => ENVIRONMENT,
            'db_driver' => \Config\Database::connect()->getDriverName(),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'max_execution_time' => ini_get('max_execution_time'),
            'memory_limit' => ini_get('memory_limit')
        ];

        return view('admin/dashboard/system_info', $data);
    }
}