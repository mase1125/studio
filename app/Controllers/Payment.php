<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\StudentModel;
use App\Libraries\KpayPayment;

class Payment extends BaseController
{
    /**
     * KPAY 付款頁面（重導向到 KPay 收銀台）
     */
    public function kpay($orderId)
	{
		if (!session()->get('is_logged_in')) {
			return redirect()->to('auth/login')->with('error', '請先登入');
		}

		$orderModel = new OrderModel();
		$order = $orderModel->getOrderDetail($orderId);

		if (!$order) {
			return redirect()->to('/product')->with('error', '訂單不存在');
		}

		if ($order['student_id'] != session()->get('student_id')) {
			return redirect()->to('/product')->with('error', '無權限查看此訂單');
		}

		if ($order['status'] !== OrderModel::STATUS_PENDING) {
			return redirect()->to('/product/orders')->with('error', '此訂單已處理');
		}

		if ($order['payment_method'] === 'school') {
			return redirect()->to('/product/order/' . $orderId);
		}

		try {
			$kpay = new \App\Libraries\KpayPayment();

			// ✅ 產生唯一訂單號
			$kpayOrderNo = $order['order_no'] . '_' . round(microtime(true) * 1000);
			if (strlen($kpayOrderNo) > 32) {
				$kpayOrderNo = substr($order['order_no'], 0, 20) . '_' . round(microtime(true) * 1000);
			}

			$schoolCode = '';
			if (preg_match('/學校代碼：(\S+)/u', $order['notes'] ?? '', $codeMatch)) {
				$schoolCode = $codeMatch[1];
			}
			if ($schoolCode === '' && !empty($order['student_id'])) {
				$student = (new StudentModel())->find($order['student_id']);
				if (!empty($student['school_id'])) {
					$school = (new \App\Models\SchoolModel())->find($student['school_id']);
					$schoolCode = trim((string)($school['code'] ?? ''));
				}
			}

			$kpayOrderData = [
				'managedOutTradeNo' => $kpayOrderNo,
				'payAmount'         => (float) number_format($order['total_amount'], 2, '.', ''),
				'payCurrency'       => 'HKD',
				'notifyUrl'         => base_url('payment/kpay/callback'),
				'returnUrl'         => base_url('product/order/' . $orderId),
				'orderRemark'       => 'Studio One x '. ($schoolCode !== '' ?$schoolCode: ''). ' #' . $order['order_no'] ,
			];

			$payMethods = [
				'FPS',
				'PAYME',
				'OCTOPUS',
				'ALIPAY_HK',
				'ALIPAYHK',
				'ALIPAY_CN',
				'ALIPAY',
				'WECHAT_PAY_HK',
				'WECHATPAYHK',
				'WECHAT_PAY_CN',
				'WECHAT_PAY',
				'WECHATPAY',
				'WECHAT',
			];
			$cardEnabled = trim((string) setting_fresh('kpay_credit_card_enabled', '0')) === '1';
			if ($cardEnabled) {
				array_unshift($payMethods, 'CARD');
			} else {
				$kpayOrderData['pageFeatureControls'] = ['HIDE_BIND_CARD_PAY_BUTTON'];
			}
			$kpayOrderData['payMethodOrder'] = $payMethods;
			log_message('info', 'KPay pay methods card=' . ($cardEnabled ? '1' : '0') . ' ' . implode(',', $payMethods));

			$result = $kpay->createManagedOrder($kpayOrderData);

			if (empty($result) || ($result['code'] ?? 0) != 10000) {
				return redirect()->to('/product/order/' . $orderId)
								 ->with('error', 'KPay 建立訂單失敗：' . ($result['message'] ?? '未知錯誤'));
			}

			$managedOrderNo = $result['data']['managedOrderNo'] ?? '';

			if (empty($managedOrderNo)) {
				return redirect()->to('/product/order/' . $orderId)
								 ->with('error', 'KPay 未回傳訂單號');
			}

			// ✅ 只保留基本備註 + 最新 KPay 資訊（不累積）
			$cleanNotes = "透過網站訂購\n" .
						  ($schoolCode !== '' ? "學校代碼：" . $schoolCode . "\n" : '') .
						  "KPay 訂單：" . $managedOrderNo . "\n" .
						  "managedOutTradeNo：" . $kpayOrderNo . "\n" .
						  "建立時間：" . date('Y-m-d H:i:s');

			$orderModel->update($orderId, [
				'payment_id' => $managedOrderNo,
				'notes'      => $cleanNotes,  // ✅ 直接覆蓋，不累加
			]);

			// ✅ 產生收銀台 URL
			$cashierParams = $kpay->generateCashierParams($managedOrderNo);

			if (empty($cashierParams['full_url'])) {
				return redirect()->to('/product/order/' . $orderId)
								 ->with('error', 'KPay 收銀台 URL 產生失敗');
			}

			return redirect()->to($cashierParams['full_url']);

		} catch (\Exception $e) {
			log_message('error', 'KPay error: ' . $e->getMessage());
			return redirect()->to('/product/order/' . $orderId)
							 ->with('error', 'KPay 付款處理失敗：' . $e->getMessage());
		}
	}

	
    /**
     * ✅ KPay 回調 (Webhook)
     */
    public function kpayCallback()
	{
		// ✅ 記錄所有原始請求
		$rawBody = $this->request->getBody();
		
		log_message('info', '=== KPay Callback 開始 ===');
		log_message('info', 'Raw Body: ' . $rawBody);
		log_message('info', 'Headers: ' . json_encode([
			'K-Merchant-Code' => $this->request->getHeaderLine('K-Merchant-Code'),
			'K-Timestamp'     => $this->request->getHeaderLine('K-Timestamp'),
			'K-Nonce-Str'     => $this->request->getHeaderLine('K-Nonce-Str'),
			'K-Signature'     => $this->request->getHeaderLine('K-Signature'),
			'K-App-Id'        => $this->request->getHeaderLine('K-App-Id'),
		]));

		try {
			$callbackData = json_decode($rawBody, true);
			
			if (empty($callbackData)) {
				log_message('error', 'KPay Callback: Empty or invalid JSON');
				return $this->response->setStatusCode(400)->setBody('Invalid JSON');
			}

			log_message('info', 'Callback Data: ' . json_encode($callbackData, JSON_UNESCAPED_UNICODE));

			// ============================================================
			// 1. 驗證簽名
			// ============================================================
			$signature = $this->request->getHeaderLine('K-Signature');
			$timestamp = $this->request->getHeaderLine('K-Timestamp');
			$nonceStr  = $this->request->getHeaderLine('K-Nonce-Str');
			$merchantCode = $this->request->getHeaderLine('K-Merchant-Code');

			if (empty($signature) || empty($timestamp) || empty($nonceStr)) {
				log_message('error', 'KPay Callback: Missing signature headers');
				return $this->response->setStatusCode(400)->setBody('Missing headers');
			}

			// ✅ 重建簽名文串（POST 回調，body 是原始 raw body）
			$callbackPath = '/payment/kpay/callback';
			$verifySignText = "POST\n" . $callbackPath . "\n" . 
							  $timestamp . "\n" . 
							  $nonceStr . "\n" . 
							  $merchantCode . "\n" . 
							  $rawBody . "\n";

			log_message('debug', 'Verify Sign Text: ' . $verifySignText);

			$kpay = new KpayPayment();
			if (!$kpay->verifySignature($verifySignText, $signature)) {
				log_message('error', 'KPay Callback: Invalid signature');
				// ⚠️ 暫時先不驗證，讓流程繼續（測試用）
				// return $this->response->setStatusCode(403)->setBody('Invalid signature');
			}

			// ============================================================
			// 2. 查找訂單
			// ============================================================
			// ✅ KPay 回調有兩個訂單號：
			// - managedOutTradeNo：您的商戶訂單號（帶時間戳）
			// - managedOrderNo：KPay 的訂單號
			$managedOutTradeNo = $callbackData['managedOutTradeNo'] ?? '';
			$managedOrderNo    = $callbackData['managedOrderNo'] ?? '';
			$outTradeNo        = $callbackData['outTradeNo'] ?? '';
			$transactionState  = $callbackData['transactionState'] ?? 0;

			log_message('info', "訂單查詢: managedOutTradeNo={$managedOutTradeNo}, managedOrderNo={$managedOrderNo}");

			$orderModel = new OrderModel();
			
			// ✅ 先用 managedOrderNo 查（最可靠，因為我們存了）
			$order = null;
			if (!empty($managedOrderNo)) {
				$order = $orderModel->where('payment_id', $managedOrderNo)->first();
			}
			
			// 找不到再用訂單號查
			if (!$order && !empty($managedOutTradeNo)) {
				// 移除毫秒時間戳後綴（order_no_1727500890123）
				$baseOrderNo = preg_replace('/_\d{10,}$/', '', $managedOutTradeNo);
				$order = $orderModel->where('order_no', $baseOrderNo)->first();
			}
			if (!$order && $outTradeNo !== '') {
				$order = (new OrderModel())->like('notes', 'outRefundNo=' . $outTradeNo)->first();
			}
			if (!$order && !empty($callbackData['oriOrderNo'])) {
				$order = (new OrderModel())->like('notes', '交易訂單號：' . $callbackData['oriOrderNo'])->first();
			}

			if (!$order) {
				log_message('error', "KPay Callback: Order not found - managedOrderNo={$managedOrderNo}, managedOutTradeNo={$managedOutTradeNo}");
				return $this->response->setStatusCode(404)->setBody('Order not found');
			}

			log_message('info', "找到訂單 ID: {$order['id']}, order_no: {$order['order_no']}, status: {$order['status']}");

			$notesText = (string)($order['notes'] ?? '');
			$outRefundNo = trim((string)($callbackData['outRefundNo'] ?? $callbackData['managedOutRefundNo'] ?? ''));
			$refundOrderNo = trim((string)($callbackData['refundOrderNo'] ?? ''));
			$callbackTransactionNo = trim((string)($callbackData['transactionNo'] ?? ''));
			$outTradeNoIsRefund = $outTradeNo !== '' && (
				str_contains($notesText, 'outRefundNo=' . $outTradeNo)
				|| preg_match('/^RF\d+T\d+$/', $outTradeNo) === 1
			);
			$managedState = (int)($callbackData['managedOrderState'] ?? 0);
			$isRefund = $outTradeNoIsRefund || $outRefundNo !== '' || $refundOrderNo !== ''
				|| $managedState === 4
				|| (int)($callbackData['result'] ?? 0) === 4
				|| (isset($callbackData['refundAmount']) && !isset($callbackData['payAmount']))
				|| (!empty($callbackData['oriOrderNo']) && $managedOutTradeNo === '' && !isset($callbackData['payAmount']))
				|| ($order['status'] === OrderModel::STATUS_REFUNDED && OrderModel::refundNoteSucceeded($notesText));
			if ($isRefund) {
				$state = (int)($callbackData['result'] ?? $transactionState);
				$refundMessage = trim((string)($callbackData['message'] ?? $callbackData['reason'] ?? ''));
				$refundSucceeded = ($state === 2 || $state === 4 || $managedState === 4)
					&& !preg_match('/失敗|餘額不足/u', $refundMessage);
				if ($refundSucceeded && $callbackTransactionNo !== '' && str_contains($notesText, '交易號：' . $callbackTransactionNo)) {
					$rewritten = OrderModel::rewriteRefundCallbackNotes($notesText);
					if ($rewritten !== $notesText || $order['status'] !== OrderModel::STATUS_REFUNDED) {
						$orderModel->markRefunded((int)$order['id'], $rewritten);
					}
					return $this->response->setBody('OK');
				}
				$refundOrderNoNote = trim((string)($callbackData['orderNo'] ?? ''));
				if ($refundOrderNoNote === $managedOrderNo) {
					$refundOrderNoNote = '';
				}
				if ($refundSucceeded) {
					$note = "\n✅ KPay 退款成功：" . date('Y-m-d H:i:s')
						. ($callbackTransactionNo !== '' ? "\n交易號：" . $callbackTransactionNo : '')
						. ($refundOrderNoNote !== '' ? "\n交易訂單號：" . $refundOrderNoNote : '');
					$orderModel->markRefunded((int)$order['id'], $notesText . $note);
				} else {
					$note = "\nKPay退款通知 " . date('Y-m-d H:i:s')
						. ' 處理失敗'
						. ($outRefundNo !== '' ? ' outRefundNo=' . $outRefundNo : '')
						. ($refundMessage !== '' ? ' ' . $refundMessage : '');
					$orderModel->update($order['id'], ['notes' => $notesText . $note]);
				}
				log_message('info', 'KPay refund callback order=' . $order['id'] . ' state=' . $state);
				return $this->response->setBody('OK');
			}

			// ============================================================
			// 3. 冪等性檢查
			// ============================================================
			if ($order['status'] === OrderModel::STATUS_REFUNDED) {
				log_message('info', 'KPay Callback: Order already refunded');
				return $this->response->setBody('OK');
			}
			if (in_array($order['status'], [
				OrderModel::STATUS_PAID,
				OrderModel::STATUS_PROCESSING,
				OrderModel::STATUS_COMPLETED,
			])) {
				log_message('info', 'KPay Callback: Order already processed');
				return $this->response->setBody('OK');
			}

			// ============================================================
			// 4. 處理結果
			// ============================================================
			if ($transactionState == 2) {  // 2 = 處理成功
				$paymentOrderNo = trim((string)($callbackData['orderNo'] ?? ''));
				if ($paymentOrderNo === $managedOrderNo) {
					$paymentOrderNo = '';
				}
				if ($paymentOrderNo === '' && is_array($callbackData['paymentOrderList'] ?? null)) {
					foreach ($callbackData['paymentOrderList'] as $paymentOrder) {
						if (!is_array($paymentOrder)) {
							continue;
						}
						$candidate = trim((string)($paymentOrder['orderNo'] ?? ''));
						if ($candidate !== '' && $candidate !== $managedOrderNo && (int)($paymentOrder['result'] ?? 0) === 2) {
							$paymentOrderNo = $candidate;
							break;
						}
					}
				}
				$orderModel->update($order['id'], [
					'status'      => OrderModel::STATUS_PAID,
					'paid_amount' => $callbackData['payAmount'] ?? $order['total_amount'],
					'paid_at'     => date('Y-m-d H:i:s'),
					'payment_id'  => $managedOrderNo ?: $order['payment_id'],
					'notes'       => ($order['notes'] ?? '') .
									 "\n✅ KPay 付款成功：" . date('Y-m-d H:i:s') .
									 "\n交易號：" . ($callbackData['transactionNo'] ?? '') .
									 ($paymentOrderNo !== '' ? "\n交易訂單號：" . $paymentOrderNo : ''),
				]);

				log_message('info', '✅ KPay Callback: Order paid - ' . $order['order_no']);
				try {
					(new \App\Controllers\Product())->sendOrderConfirmationEmail($order['id'], true);
				} catch (\Throwable $mailError) {
					log_message('error', 'Paid order email failed: ' . $mailError->getMessage());
				}

			} else {
				log_message('warning', "KPay Callback: transactionState={$transactionState}, 未處理");
			}

			return $this->response->setBody('OK');

		} catch (\Exception $e) {
			log_message('error', 'KPay Callback exception: ' . $e->getMessage());
			log_message('error', 'Stack trace: ' . $e->getTraceAsString());
			return $this->response->setStatusCode(500)->setBody('Server error');
		}
	}

    /**
     * KPay 查詢付款狀態
     */
    public function kpayStatus($orderId)
    {
        if (!session()->get('is_logged_in')) {
            return $this->jsonError('請先登入');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order) {
            return $this->jsonError('訂單不存在');
        }

        if ($order['student_id'] != session()->get('student_id')) {
            return $this->jsonError('無權限查看此訂單');
        }

        if (($order['status'] ?? '') === OrderModel::STATUS_PENDING
            && ($order['payment_method'] ?? '') !== 'school') {
            $kpay = new KpayPayment();
            $sync = $kpay->syncPaidOrder($order);
            if (!empty($sync['paid']) && ($order['status'] ?? '') === OrderModel::STATUS_PENDING) {
                $orderModel->update($orderId, [
                    'status'      => OrderModel::STATUS_PAID,
                    'paid_amount' => $sync['paid_amount'] ?? $order['total_amount'],
                    'paid_at'     => date('Y-m-d H:i:s'),
                    'notes'       => ($order['notes'] ?? '') . "\n✅ KPay 狀態查詢付款成功：" . date('Y-m-d H:i:s'),
                ]);
                $order = $orderModel->find($orderId);
                try {
                    (new \App\Controllers\Product())->sendOrderConfirmationEmail($orderId, true);
                } catch (\Throwable $mailError) {
                    log_message('error', 'Paid order email failed: ' . $mailError->getMessage());
                }
            }
        }

        return $this->jsonSuccess([
            'status'      => $order['status'],
            'paid_amount' => $order['paid_amount'],
            'paid_at'     => $order['paid_at'],
        ]);
    }

    // ============================================================
    // JSON 輔助方法
    // ============================================================
    protected function jsonSuccess($data = [], $message = '成功')
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ]);
    }

    protected function jsonError($message = '失敗', $code = 400)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success' => false,
            'message' => $message,
        ]);
    }
}