<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\StudentModel;
use App\Models\SchoolModel;

class Orders extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $orderModel = new OrderModel();
        $orderModel->healSuccessfulRefunds();
        $schoolModel = new SchoolModel();

        $filters = [
            'status' => $this->request->getGet('status'),
			'payment_method' => $this->request->getGet('payment_method'),
            'school_id' => $this->request->getGet('school_id'),
            'date_from' => $this->request->getGet('date_from'),
            'date_to' => $this->request->getGet('date_to'),
            'search' => $this->request->getGet('search')
        ];

        // 過濾空值
        $filters = array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        });

        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = 100;
        $paged = $orderModel->getAdminOrders($filters, $page, $perPage);
        $orders = $paged['orders'];
        
        // ✅ 使用現有的 getStats 方法
        $stats = $orderModel->getStats($filters);
        
        $schools = $schoolModel->getOptions();

        // ✅ 使用 OrderModel 的靜態方法
        $status_labels = OrderModel::getStatusLabels();
        $status_colors = OrderModel::getStatusColors();

        $data = [
			'page_title' => '訂單管理',
			'orders' => $orders,
			'stats' => $stats,
			'schools' => $schools,
			'filters' => $filters,
			'pagination' => $paged,
			'status_labels' => OrderModel::getStatusLabels(),
			'status_colors' => OrderModel::getStatusColors(),
			'payment_labels' => OrderModel::getPaymentLabels(), 
			'payment_colors' => OrderModel::getPaymentColors(),
			'payment_icons' => OrderModel::getPaymentIcons()   
		];

        return view('admin/orders/index', $data);
    }

    public function detail($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $orderModel = new OrderModel();
        $orderModel->healSuccessfulRefunds();
        $order = $orderModel->getOrderDetail($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', '訂單不存在');
        }

        $data = [
            'page_title' => '訂單詳情 #' . $order['order_no'],
            'order' => $order,
            'status_labels' => OrderModel::getStatusLabels(),
            'status_colors' => OrderModel::getStatusColors()
        ];

        return view('admin/orders/detail', $data);
    }
	
	// ============================================================
// ✅ 批量確認學校收款 (不發送電郵)
// ============================================================
public function bulkConfirmSchoolPayment()
{
    if (!session()->get('is_admin')) {
        return $this->jsonError('請先登入管理後台');
    }

    // ✅ 獲取請求數據（支援 JSON 和 POST）
    $input = $this->request->getJSON(true);
    if (empty($input)) {
        $input = $this->request->getPost();
    }
    
    // ✅ 如果還是空的，嘗試解析 raw body
    if (empty($input)) {
        $rawBody = $this->request->getBody();
        if (!empty($rawBody)) {
            $decoded = json_decode($rawBody, true);
            if (!empty($decoded)) {
                $input = $decoded;
            }
        }
    }
    
    // ✅ 調試日誌
    log_message('debug', 'bulkConfirmSchoolPayment input: ' . json_encode($input));
    
    // ✅ 獲取 order_ids
    $orderIds = $input['order_ids'] ?? [];
    
    // ✅ 如果是字串，轉為陣列
    if (is_string($orderIds)) {
        $orderIds = array_map('trim', explode(',', $orderIds));
    }
    
    // ✅ 確保是陣列並過濾空值
    $orderIds = is_array($orderIds) ? $orderIds : [];
    $orderIds = array_filter($orderIds);
    $orderIds = array_values($orderIds);
    
    log_message('debug', 'bulkConfirmSchoolPayment order_ids: ' . json_encode($orderIds));

    if (empty($orderIds)) {
        return $this->jsonError('請選擇訂單 (order_ids: ' . json_encode($orderIds) . ')');
    }

    $orderModel = new OrderModel();
    $db = \Config\Database::connect();
    $updated = 0;
    $skipped = 0;
    $errors = [];
    $skippedDetails = [];

    foreach ($orderIds as $orderId) {
        $order = $orderModel->find($orderId);
        
        if (!$order) {
            $skipped++;
            $skippedDetails[] = "訂單 ID {$orderId} 不存在";
            continue;
        }

        // ✅ 只處理學校收費的訂單
        if ($order['payment_method'] !== 'school') {
            $skipped++;
            $skippedDetails[] = "#{$order['order_no']} 非學校收費";
            continue;
        }

        // ✅ 只處理 pending 狀態的訂單
        if ($order['status'] === OrderModel::STATUS_PAID) {
            $skipped++;
            $skippedDetails[] = "#{$order['order_no']} 已付款";
            continue;
        }

        // ✅ 確認收款 (不發送電郵)
        $result = $orderModel->update($orderId, [
            'status' => OrderModel::STATUS_PAID,
            'paid_amount' => $order['total_amount'],
            'paid_at' => date('Y-m-d H:i:s'),
            'notes' => ($order['notes'] ?? '') . "\n✅ 學校批量確認收款時間: " . date('Y-m-d H:i:s')
        ]);

        if ($result) {
            $updated++;
        } else {
            $errors[] = '訂單 #' . $order['order_no'] . ' 更新失敗';
        }
    }

    $message = "✅ 成功確認 {$updated} 筆學校收費訂單";
    if ($skipped > 0) {
        $message .= "，{$skipped} 筆已跳過";
        if (!empty($skippedDetails)) {
            $message .= "\n跳過詳情: " . implode('; ', array_slice($skippedDetails, 0, 5));
            if (count($skippedDetails) > 5) {
                $message .= "... 等 " . count($skippedDetails) . " 個";
            }
        }
    }
    if (!empty($errors)) {
        $message .= "\n⚠️ 錯誤: " . implode('; ', array_slice($errors, 0, 3));
        if (count($errors) > 3) {
            $message .= "... 等 " . count($errors) . " 個錯誤";
        }
    }

    return $this->jsonSuccess([
        'updated' => $updated,
        'skipped' => $skipped,
        'errors' => $errors,
        'skipped_details' => $skippedDetails
    ], $message);
}

	/**
	 * 確認學校收款
	 */
	public function confirmSchoolPayment()
	{
		if (!session()->get('is_admin')) {
			return $this->jsonError('請先登入管理後台');
		}

		$orderId = $this->request->getPost('order_id');
		if (!$orderId) {
			return $this->jsonError('缺少訂單ID');
		}

		$orderModel = new OrderModel();
		$order = $orderModel->find($orderId);
		
		if (!$order) {
			return $this->jsonError('訂單不存在');
		}

		if ($order['payment_method'] !== 'school') {
			return $this->jsonError('此訂單不是學校收費');
		}

		if ($order['status'] === OrderModel::STATUS_PAID) {
			return $this->jsonError('此訂單已確認收款');
		}

		// ✅ 確認收款
		$orderModel->update($orderId, [
			'status' => OrderModel::STATUS_PAID,
			'paid_amount' => $order['total_amount'],
			'paid_at' => date('Y-m-d H:i:s'),
			'notes' => ($order['notes'] ?? '') . "\n學校確認收款時間: " . date('Y-m-d H:i:s')
		]);

		// 發送付款成功郵件
		$this->sendPaymentSuccessEmail($orderId);

		return $this->jsonSuccess([], '已確認學校收款');
	}

    public function updateStatus()
    {
        if (!session()->get('is_admin')) {
            return $this->jsonError('請先登入管理後台');
        }

        $orderId = $this->request->getPost('order_id');
        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');

        if (!$orderId || !$status) {
            return $this->jsonError('缺少必要參數');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order) {
            return $this->jsonError('訂單不存在');
        }

        $validTransitions = [
            OrderModel::STATUS_PENDING => [OrderModel::STATUS_PAID, OrderModel::STATUS_CANCELLED],
            OrderModel::STATUS_PAID => [OrderModel::STATUS_PROCESSING, OrderModel::STATUS_CANCELLED, OrderModel::STATUS_REFUNDED],
            OrderModel::STATUS_PROCESSING => [OrderModel::STATUS_COMPLETED, OrderModel::STATUS_CANCELLED, OrderModel::STATUS_REFUNDED],
            OrderModel::STATUS_COMPLETED => [OrderModel::STATUS_REFUNDED],
            OrderModel::STATUS_CANCELLED => [],
            OrderModel::STATUS_REFUNDED => []
        ];

        if (!in_array($status, $validTransitions[$order['status']] ?? [])) {
            return $this->jsonError('無法從 ' . $order['status'] . ' 轉換到 ' . $status);
        }

        $result = $orderModel->updateStatus($orderId, $status, $notes);

        if ($result) {
            if ($status === OrderModel::STATUS_COMPLETED) {
                $this->sendCompletionNotice($orderId);
            }

            return $this->jsonSuccess([
                'status' => $status,
                'status_label' => OrderModel::getStatusLabels()[$status] ?? $status
            ], '訂單狀態已更新');
        }

        return $this->jsonError('更新失敗');
    }

    /**
     * 向 KPay 申請全額退款。只限後台、已付款的網上訂單。
     */
    public function refund($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', '訂單不存在');
        }

        $back = '/admin/orders/detail/' . $id;
        $refundPassword = (string) $this->request->getPost('refund_password');
        if (!hash_equals('K@4872', $refundPassword)) {
            return redirect()->to($back)->with('error', '刪除密碼不正確');
        }
        if (($order['payment_method'] ?? '') !== OrderModel::PAYMENT_KPAY) {
            return redirect()->to($back)->with('error', '這張訂單不是 KPay 付款');
        }
        if (!in_array($order['status'], [
            OrderModel::STATUS_PAID,
            OrderModel::STATUS_PROCESSING,
            OrderModel::STATUS_COMPLETED,
        ], true)) {
            return redirect()->to($back)->with('error', '只有已付款的訂單可以退款');
        }

        $managedOutTradeNo = '';
        if (preg_match('/managedOutTradeNo[：:=\s]+(\S+)/u', $order['notes'] ?? '', $match)) {
            $managedOutTradeNo = trim($match[1]);
        }
        $managedOrderNo = trim((string)($order['payment_id'] ?? ''));
        $transactionNo = '';
        if (preg_match('/交易號[：:=\s]+(\S+)/u', $order['notes'] ?? '', $tradeMatch)) {
            $transactionNo = trim($tradeMatch[1]);
        }
        if ($managedOutTradeNo === '' && $managedOrderNo === '') {
            return redirect()->to($back)->with('error', '找不到 KPay 訂單號，無法退款');
        }

        $amount = (float)($order['total_amount'] ?? 0);
        if ($amount <= 0) {
            $amount = (float)($order['paid_amount'] ?? 0);
        }
        if ($amount <= 0) {
            return redirect()->to($back)->with('error', '退款金額必須大於 0');
        }

        $outRefundNo = 'RF' . $order['id'] . 'T' . substr((string)round(microtime(true) * 1000), -10);
        $payload = [
            'outRefundNo' => $outRefundNo,
            'refundAmount' => (float)number_format($amount, 2, '.', ''),
            'notifyUrl' => base_url('payment/kpay/callback'),
            'returnUrl' => base_url('admin/orders/detail/' . $id),
            'reason' => '商戶退款',
            'managedOutTradeNo' => $managedOutTradeNo,
            'managedOrderNo' => $managedOrderNo,
            'transactionNo' => $transactionNo,
            'paymentOrderNo' => (preg_match('/交易訂單號[：:=\s]+(\S+)/u', $order['notes'] ?? '', $paymentMatch) ? trim($paymentMatch[1]) : ''),
        ];

        $result = [];
        $message = '';
        try {
            $kpay = new \App\Libraries\KpayPayment();
            $result = $kpay->refundManagedOrder($payload) ?: [];
            $message = trim((string)($result['message'] ?? ''));
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            log_message('error', 'KPay refund failed order=' . $id . ' ' . $message);
        }

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $code = (string)($result['code'] ?? '');
        $state = (int)($data['result'] ?? $data['transactionState'] ?? $result['transactionState'] ?? 0);
        if ($message === '' && !empty($data['reason'])) {
            $message = trim((string)$data['reason']);
        }
        $failedText = preg_match('/失敗|餘額不足|不成功|原訂單不存在/u', $message) === 1;
        $gatewayApproved = preg_match('/承兌或交易成功/u', $message) === 1 && !$failedText;
        $succeeded = !$failedText && (
            ($code === '10000' && $state === 2)
            || ($code === '10000' && $state !== 3 && $state !== 1 && preg_match('/成功/u', $message) === 1)
            || ($state !== 3 && $gatewayApproved)
        );
        $accepted = $succeeded || ($code === '10000' && $state === 1);
        if ($message === '') {
            $message = $succeeded ? '退款成功' : ($accepted ? '退款已提交' : '退款沒有完成');
        }

        $fresh = $orderModel->find($id);
        $notes = ($fresh['notes'] ?? '') . "\nKPay退款 " . date('Y-m-d H:i:s')
            . ' ' . $message
            . ' outRefundNo=' . $outRefundNo
            . ($code !== '' ? ' code=' . $code : '');
        if ($succeeded) {
            $orderModel->markRefunded((int)$id, $notes);
        } else {
            $orderModel->update($id, ['notes' => $notes]);
        }

        $refundUrl = '';
        foreach (['refundUrl', 'resultUrl', 'redirectUrl', 'cashierUrl', 'url'] as $key) {
            $candidate = trim((string)($data[$key] ?? ''));
            if (preg_match('#^https?://#i', $candidate)) {
                $refundUrl = $candidate;
                break;
            }
        }
        if ($refundUrl !== '') {
            return redirect()->to($refundUrl);
        }

        return view('admin/orders/refund_result', [
            'page_title' => 'KPay 退款',
            'order' => $order,
            'amount' => $amount,
            'outRefundNo' => $outRefundNo,
            'managedOutTradeNo' => $managedOutTradeNo,
            'oriOrderNo' => (string)($result['triedOriOrderNo'] ?? $managedOutTradeNo),
            'message' => $message,
            'accepted' => $accepted,
            'refunded' => $succeeded,
            'state' => $state,
        ]);
    }
    
    // ============================================================
    // 匯出訂單詳細報表 (逐行列出每個項目)
    // ============================================================

    public function exportDetail()
{
    if (!session()->get('is_admin')) {
        return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
    }

    $orderModel = new OrderModel();
    $db = \Config\Database::connect();

    // 獲取篩選條件
    $filters = [
        'status' => $this->request->getGet('status'),
        'school_id' => $this->request->getGet('school_id'),
        'date_from' => $this->request->getGet('date_from'),
        'date_to' => $this->request->getGet('date_to'),
        'search' => $this->request->getGet('search')
    ];

    $filters = array_filter($filters, function($value) {
        return $value !== null && $value !== '';
    });

    // ✅ 使用現有的 getAdminOrders 方法
    $orders = $orderModel->getAdminOrders($filters);

    if (empty($orders)) {
        return redirect()->back()->with('error', '沒有訂單可以匯出');
    }

    // 獲取所有訂單 ID
    $orderIds = array_column($orders, 'id');
    
    // ===== ✅ 修改：關聯查詢 photos 表獲取相片名稱 =====
    $allItems = $db->table('order_items')
                   ->select('order_items.*, photos.photo_no, photos.title as photo_title, photos.class_name as photo_class_name')
                   ->join('photos', 'photos.id = order_items.photo_id', 'left')
                   ->whereIn('order_items.order_id', $orderIds)
                   ->get()
                   ->getResultArray();
    
    // 將訂單項目按 order_id 分組
    $itemsByOrder = [];
    foreach ($allItems as $item) {
        $itemsByOrder[$item['order_id']][] = $item;
    }

    $filename = '訂單詳細報表_' . date('Ymd_His') . '.csv';
    
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo "\xEF\xBB\xBF";
    
    $output = fopen('php://output', 'w');
    
    // ===== ✅ 修改：增加「相片編號」和「相片名稱」欄位 =====
    fputcsv($output, [
        '訂單編號',
        '學生姓名',
        '班別',
        '學校',
        '訂單狀態',
        '下單日期',
        '付款方式',
        '相片編號',      // ← 新增
        '相片名稱',      // ← 新增
        '規格名稱',
        '單價',
        '數量',
        '小計',
        '訂單總額'
    ]);
    
    $status_labels = OrderModel::getStatusLabels();
    
    foreach ($orders as $order) {
        $items = $itemsByOrder[$order['id']] ?? [];
        
        if (empty($items)) {
            fputcsv($output, [
                $order['order_no'],
                $order['student_name'] ?? '-',
                $order['class_name'] ?? '-',
                $order['school_name'] ?? '-',
                $status_labels[$order['status']] ?? $order['status'],
                date('Y-m-d H:i', strtotime($order['created_at'])),
                strtoupper($order['payment_method'] ?? 'N/A'),
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                number_format($order['total_amount'], 2)
            ]);
        } else {
            $rowCount = 0;
            foreach ($items as $item) {
                // ✅ 組合相片名稱：優先使用 title，否則使用 photo_no
                $photoNo = photo_name_with_class($item['photo_no'] ?? '-', $item['photo_class_name'] ?? '');
                $photoName = !empty($item['photo_title'])
                    ? $item['photo_title']
                    : $photoNo;
                
                fputcsv($output, [
                    $order['order_no'],
                    $order['student_name'] ?? '-',
                    $order['class_name'] ?? '-',
                    $order['school_name'] ?? '-',
                    $status_labels[$order['status']] ?? $order['status'],
                    date('Y-m-d H:i', strtotime($order['created_at'])),
                    strtoupper($order['payment_method'] ?? 'N/A'),
                    $photoNo,                            // 相片編號
                    $photoName,                          // 相片名稱
                    $item['spec_name'] ?? '-',           // 規格名稱
                    number_format($item['unit_price'] ?? 0, 2),
                    $item['quantity'] ?? 0,
                    number_format($item['subtotal'] ?? 0, 2),
                    $rowCount === 0 ? number_format($order['total_amount'], 2) : ''
                ]);
                $rowCount++;
            }
        }
    }
    
    fclose($output);
    exit();
}

    // ===== 輔助方法：取得狀態標籤 =====
    protected function getStatusLabel($status)
    {
        $labels = OrderModel::getStatusLabels();
        return $labels[$status] ?? $status;
    }

    protected function sendCompletionNotice($orderId)
    {
        // 這個方法需要根據實際情況調整
        // 目前 OrderModel::getOrderDetail 沒有 parent_email 欄位
        // 可以暫時註解掉或移除
        return;
    }

    public function export()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $filters = [
            'status' => $this->request->getGet('status'),
            'school_id' => $this->request->getGet('school_id'),
            'date_from' => $this->request->getGet('date_from'),
            'date_to' => $this->request->getGet('date_to'),
            'search' => $this->request->getGet('search')
        ];
        
        $filters = array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        });

        $orderModel = new OrderModel();
        $orders = $orderModel->getAdminOrders($filters);

        require_once ROOTPATH . 'vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', '訂單報表');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);

        $sheet->setCellValue('A2', '匯出日期: ' . date('Y-m-d H:i:s'));
        $sheet->mergeCells('A2:G2');

        $headers = ['訂單編號', '學生姓名', '班別', '總金額', '狀態', '付款方式', '訂購日期'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
        foreach ($headers as $index => $header) {
            $col = $cols[$index];
            $sheet->setCellValue($col . '4', $header);
            $sheet->getStyle($col . '4')->getFont()->setBold(true);
        }

        $status_labels = OrderModel::getStatusLabels();
        
        $rowIndex = 5;
        foreach ($orders as $order) {
            $sheet->setCellValue('A' . $rowIndex, $order['order_no']);
            $sheet->setCellValue('B' . $rowIndex, $order['student_name'] ?? '-');
            $sheet->setCellValue('C' . $rowIndex, $order['class_name'] ?? '-');
            $sheet->setCellValue('D' . $rowIndex, '$' . number_format($order['total_amount'], 2));
            $sheet->setCellValue('E' . $rowIndex, $status_labels[$order['status']] ?? $order['status']);
            $sheet->setCellValue('F' . $rowIndex, $order['payment_method'] ?? '-');
            $sheet->setCellValue('G' . $rowIndex, date('Y-m-d H:i', strtotime($order['created_at'])));
            $rowIndex++;
        }

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = '訂單報表_' . date('Ymd') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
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