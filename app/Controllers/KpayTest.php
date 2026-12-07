<?php

namespace App\Controllers;

use App\Libraries\KpayPayment;

class KpayTest extends BaseController
{
    /**
     * 測試首頁
     */
    public function index()
    {
        // ✅ 可選：限制只有管理員可以訪問
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $kpayConfig = KpayPayment::resolveConfig();
        $data = [
            'page_title' => 'KPay 測試工具',
            'merchant_code' => $kpayConfig['merchant_code'],
            'api_url' => $kpayConfig['api_url'],
            'test_mode' => $kpayConfig['test_mode'] ? '1' : '0',
            'private_key_path' => $kpayConfig['private_key_path'],
            'public_key_path' => $kpayConfig['public_key_path'],
        ];

        return view('kpay_test/index', $data);
    }

    /**
     * 1. 測試金鑰載入
     */
    public function testKeys()
    {
        header('Content-Type: application/json');

        try {
            $result = [
                'step' => '1. 金鑰載入測試',
                'success' => false,
                'details' => [],
            ];

            // 檢查私鑰
            $kpayConfig = KpayPayment::resolveConfig();
            $privateKeyPath = $kpayConfig['private_key_path'];
            $publicKeyPath = $kpayConfig['public_key_path'];

            $result['details'][] = [
                'name' => '私鑰路徑',
                'value' => $privateKeyPath,
                'status' => file_exists($privateKeyPath) ? 'ok' : 'error',
                'message' => file_exists($privateKeyPath) ? '✅ 檔案存在' : '❌ 檔案不存在',
            ];

            $result['details'][] = [
                'name' => '私鑰可讀取',
                'value' => is_readable($privateKeyPath) ? 'YES' : 'NO',
                'status' => is_readable($privateKeyPath) ? 'ok' : 'error',
                'message' => is_readable($privateKeyPath) ? '✅ 可讀取' : '❌ 無法讀取（權限問題）',
            ];

            $result['details'][] = [
                'name' => 'KPay 公鑰路徑',
                'value' => $publicKeyPath,
                'status' => file_exists($publicKeyPath) ? 'ok' : 'error',
                'message' => file_exists($publicKeyPath) ? '✅ 檔案存在' : '❌ 檔案不存在',
            ];

            // 嘗試載入 KpayPayment 類別
            try {
                $kpay = new KpayPayment();
                $result['details'][] = [
                    'name' => 'KpayPayment 類別',
                    'value' => '載入成功',
                    'status' => 'ok',
                    'message' => '✅ 金鑰已成功載入',
                ];
                $result['success'] = true;
            } catch (\Exception $e) {
                $result['details'][] = [
                    'name' => 'KpayPayment 類別',
                    'value' => '載入失敗',
                    'status' => 'error',
                    'message' => '❌ ' . $e->getMessage(),
                ];
            }

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'step' => '1. 金鑰載入測試',
                'success' => false,
                'message' => '❌ 錯誤：' . $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. 測試簽名產生
     */
    public function testSignature()
    {
        header('Content-Type: application/json');

        try {
            $result = [
                'step' => '2. 簽名產生測試',
                'success' => false,
                'details' => [],
            ];

            $kpay = new KpayPayment();

            // 測試資料
            $testData = "POST\n/v1/managed/order/add\n" . round(microtime(true) * 1000) . "\ntest_nonce_12345\n852124272000001\n{}\n";

            $result['details'][] = [
                'name' => '測試內容',
                'value' => $testData,
                'status' => 'info',
                'message' => '簽名文串',
            ];

            $signature = $kpay->generateSignature($testData);

            $result['details'][] = [
                'name' => '產生的簽名',
                'value' => $signature,
                'status' => 'ok',
                'message' => '✅ 簽名產生成功（' . strlen($signature) . ' 字元）',
            ];

            // 驗證簽名
            $result['details'][] = [
                'name' => '簽名長度',
                'value' => strlen(base64_decode($signature)) . ' bytes',
                'status' => 'info',
                'message' => '2048-bit RSA 簽名應為 256 bytes',
            ];

            $result['success'] = true;

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'step' => '2. 簽名產生測試',
                'success' => false,
                'message' => '❌ 錯誤：' . $e->getMessage(),
            ]);
        }
    }

    /**
     * 3. 測試建立訂單 API
     */
    public function testCreateOrder()
    {
        header('Content-Type: application/json');

        try {
            $result = [
                'step' => '3. 建立訂單 API 測試',
                'success' => false,
                'details' => [],
            ];

            $kpay = new KpayPayment();

            // 產生測試訂單編號
            $testOrderNo = 'TEST' . date('YmdHis') . rand(1000, 9999);

            $orderData = [
                'externalId' => $testOrderNo,
                'amount' => 1.00,  // 測試用 1 元
                'currency' => 'HKD',
                'subject' => '測試訂單',
                'description' => 'KPay 測試訂單 - 可忽略',
                'notifyUrl' => base_url('payment/kpay/callback'),
                'returnUrl' => base_url('kpay-test/index'),
            ];

            $result['details'][] = [
                'name' => '訂單編號',
                'value' => $testOrderNo,
                'status' => 'info',
                'message' => '測試訂單編號',
            ];

            $result['details'][] = [
                'name' => '請求內容',
                'value' => json_encode($orderData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'status' => 'info',
                'message' => '發送給 KPay 的資料',
            ];

            // 呼叫 API
            $apiResult = $kpay->createManagedOrder($orderData);

            $result['details'][] = [
                'name' => 'API 回應',
                'value' => json_encode($apiResult, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'status' => 'info',
                'message' => 'KPay 回應',
            ];

            if (!empty($apiResult) && ($apiResult['code'] ?? '') === '000000') {
                $result['success'] = true;
                $result['details'][] = [
                    'name' => '結果',
                    'value' => '成功',
                    'status' => 'ok',
                    'message' => '✅ 訂單建立成功！',
                ];

                // 產生收銀台 URL
                $cashierParams = $kpay->generateCashierParams($testOrderNo);

                if (!empty($cashierParams['full_url'])) {
                    $result['details'][] = [
                        'name' => '收銀台 URL',
                        'value' => $cashierParams['full_url'],
                        'status' => 'ok',
                        'message' => '點此前往測試付款',
                        'link' => $cashierParams['full_url'],
                    ];
                }
            } else {
                $result['details'][] = [
                    'name' => '結果',
                    'value' => '失敗',
                    'status' => 'error',
                    'message' => '❌ ' . ($apiResult['message'] ?? '未知錯誤'),
                ];
            }

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'step' => '3. 建立訂單 API 測試',
                'success' => false,
                'message' => '❌ 錯誤：' . $e->getMessage(),
                'trace' => ENVIRONMENT === 'development' ? $e->getTraceAsString() : null,
            ]);
        }
    }

    /**
     * 4. 完整測試（一次執行所有步驟）
     */
    public function testAll()
	{
		header('Content-Type: application/json');

		$results = [];

		// 步驟 1：金鑰載入
		try {
			$results[] = $this->runTestKeys();
		} catch (\Exception $e) {
			$results[] = [
				'step' => '1. 金鑰載入測試',
				'success' => false,
				'message' => '❌ 錯誤：' . $e->getMessage(),
			];
		}

		// 步驟 2：簽名產生
		try {
			$results[] = $this->runTestSignature();
		} catch (\Exception $e) {
			$results[] = [
				'step' => '2. 簽名產生測試',
				'success' => false,
				'message' => '❌ 錯誤：' . $e->getMessage(),
			];
		}

		// 步驟 3：建立訂單
		try {
			$results[] = $this->runTestCreateOrder();
		} catch (\Exception $e) {
			$results[] = [
				'step' => '3. 建立訂單 API 測試',
				'success' => false,
				'message' => '❌ 錯誤：' . $e->getMessage(),
			];
		}

		return $this->response->setJSON([
			'success' => true,
			'results' => $results,
		]);
	}
	
	private function runTestKeys()
	{
		$result = [
			'step' => '1. 金鑰載入測試',
			'success' => false,
			'details' => [],
		];

		$kpayConfig = KpayPayment::resolveConfig();
		$privateKeyPath = $kpayConfig['private_key_path'];
		$publicKeyPath = $kpayConfig['public_key_path'];

		$result['details'][] = [
			'name' => '私鑰路徑',
			'value' => $privateKeyPath,
			'status' => file_exists($privateKeyPath) ? 'ok' : 'error',
			'message' => file_exists($privateKeyPath) ? '✅ 檔案存在' : '❌ 檔案不存在',
		];

		$result['details'][] = [
			'name' => '私鑰可讀取',
			'value' => is_readable($privateKeyPath) ? 'YES' : 'NO',
			'status' => is_readable($privateKeyPath) ? 'ok' : 'error',
			'message' => is_readable($privateKeyPath) ? '✅ 可讀取' : '❌ 無法讀取（權限問題）',
		];

		$result['details'][] = [
			'name' => 'KPay 公鑰路徑',
			'value' => $publicKeyPath,
			'status' => file_exists($publicKeyPath) ? 'ok' : 'error',
			'message' => file_exists($publicKeyPath) ? '✅ 檔案存在' : '❌ 檔案不存在',
		];

		try {
			$kpay = new KpayPayment();
			$result['details'][] = [
				'name' => 'KpayPayment 類別',
				'value' => '載入成功',
				'status' => 'ok',
				'message' => '✅ 金鑰已成功載入',
			];
			$result['success'] = true;
		} catch (\Exception $e) {
			$result['details'][] = [
				'name' => 'KpayPayment 類別',
				'value' => '載入失敗',
				'status' => 'error',
				'message' => '❌ ' . $e->getMessage(),
			];
		}

		return $result;
	}
	
	/**
	 * 內部方法：簽名產生測試（回傳陣列）
	 */
	private function runTestSignature()
	{
		$result = [
			'step' => '2. 簽名產生測試',
			'success' => false,
			'details' => [],
		];

		$kpay = new KpayPayment();

		$testData = "POST\n/v1/managed/order/add\n" . round(microtime(true) * 1000) . "\ntest_nonce_12345\n852124272000001\n{}\n";

		$result['details'][] = [
			'name' => '測試內容',
			'value' => $testData,
			'status' => 'info',
			'message' => '簽名文串',
		];

		$signature = $kpay->generateSignature($testData);

		$result['details'][] = [
			'name' => '產生的簽名',
			'value' => $signature,
			'status' => 'ok',
			'message' => '✅ 簽名產生成功（' . strlen($signature) . ' 字元）',
		];

		$result['details'][] = [
			'name' => '簽名長度',
			'value' => strlen(base64_decode($signature)) . ' bytes',
			'status' => 'info',
			'message' => '2048-bit RSA 簽名應為 256 bytes',
		];

		$result['success'] = true;

		return $result;
	}

	/**
	 * 內部方法：建立訂單測試（回傳陣列）
	 */
	private function runTestCreateOrder()
	{
		$result = [
			'step' => '3. 建立訂單 API 測試',
			'success' => false,
			'details' => [],
		];

		$kpay = new KpayPayment();

		// ✅ 產生測試訂單號（您的商戶訂單號）
		$testOrderNo = 'TEST' . date('YmdHis') . rand(1000, 9999);

		// ✅ 正確的請求欄位（照 KPay 手冊）
		$orderData = [
			'managedOutTradeNo' => $testOrderNo,
			'payAmount'         => 1.00,
			'payCurrency'       => 'HKD',
			'notifyUrl'         => base_url('payment/kpay/callback'),
			'returnUrl'         => base_url('product/orders'),
			'orderRemark'       => 'KPay 測試訂單',
		];

		$result['details'][] = [
			'name' => '商戶訂單號',
			'value' => $testOrderNo,
			'status' => 'info',
			'message' => '本系統訂單號（managedOutTradeNo）',
		];

		$result['details'][] = [
			'name' => '請求內容',
			'value' => json_encode($orderData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
			'status' => 'info',
			'message' => '發送給 KPay 的資料',
		];

		// ✅ 呼叫 API
		$apiResult = $kpay->createManagedOrder($orderData);

		$result['details'][] = [
			'name' => 'API 回應',
			'value' => json_encode($apiResult, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
			'status' => 'info',
			'message' => 'KPay 回應',
		];

		// ✅ 正確的成功碼是 10000，不是 000000
		if (!empty($apiResult) && ($apiResult['code'] ?? 0) == 10000) {
			$result['success'] = true;
			
			// ✅ 取得 KPay 回應的 managedOrderNo
			$managedOrderNo = $apiResult['data']['managedOrderNo'] ?? '';
			
			$result['details'][] = [
				'name' => 'KPay 全託管訂單號',
				'value' => $managedOrderNo,
				'status' => 'ok',
				'message' => '✅ KPay 產生的訂單號（managedOrderNo）',
			];
			
			$result['details'][] = [
				'name' => '結果',
				'value' => '成功',
				'status' => 'ok',
				'message' => '✅ 訂單建立成功！',
			];

			// ✅ 產生收銀台 URL（用 KPay 回應的 managedOrderNo）
			if (!empty($managedOrderNo)) {
				$cashierParams = $kpay->generateCashierParams($managedOrderNo);

				if (!empty($cashierParams['full_url'])) {
					$result['details'][] = [
						'name' => '收銀台 URL',
						'value' => $cashierParams['full_url'],
						'status' => 'ok',
						'message' => '點此前往測試付款',
						'link' => $cashierParams['full_url'],
					];
				}
			}
		} else {
			$result['details'][] = [
				'name' => '結果',
				'value' => '失敗',
				'status' => 'error',
				'message' => '❌ ' . ($apiResult['message'] ?? '未知錯誤') . ' (code: ' . ($apiResult['code'] ?? 'N/A') . ')',
			];
		}

		return $result;
	}


}