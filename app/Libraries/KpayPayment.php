<?php

namespace App\Libraries;

use Exception;

class KpayPayment
{
    private $merchantCode;
    private $privateKey;
    private $kpayPublicKey;
    private $apiBaseUrl;
    private $testMode;

    public function __construct()
    {
        $config = self::resolveConfig();
        $this->merchantCode = $config['merchant_code'];
        $this->apiBaseUrl   = $config['api_url'];
        $this->testMode     = $config['test_mode'];

        $this->loadKeys($config['private_key_path'], $config['public_key_path']);
    }

    /**
     * 正式環境用生產商戶金鑰。開發環境沿用後台設定的測試商戶。
     */
    public static function resolveConfig(): array
    {
        if (ENVIRONMENT === 'production') {
            return [
                'merchant_code' => '852124679000007',
                'api_url' => 'https://payment.kpay-group.com',
                'test_mode' => false,
                'private_key_path' => WRITEPATH . 'keys/852124679000007_private_key.pem',
                'public_key_path' => WRITEPATH . 'keys/852124679000007_kpay_public_key.pem',
            ];
        }

        return [
            'merchant_code' => setting('kpay_merchant_code', ''),
            'api_url' => setting('kpay_api_url', 'https://payment.uat.kpay-group.com'),
            'test_mode' => setting('kpay_test_mode', '1') == '1',
            'private_key_path' => setting('kpay_private_key_path', WRITEPATH . 'keys/kpay_private.pem'),
            'public_key_path' => setting('kpay_public_key_path', WRITEPATH . 'keys/kpay_public.pem'),
        ];
    }

    /**
     * 載入金鑰
     */
    private function loadKeys(string $privateKeyPath, string $publicKeyPath)
    {

        if (!file_exists($privateKeyPath)) {
            throw new Exception('商戶私鑰不存在：' . $privateKeyPath);
        }
        if (!file_exists($publicKeyPath)) {
            throw new Exception('KPay 公鑰不存在：' . $publicKeyPath);
        }

        $this->privateKey    = $this->normalizeKey(file_get_contents($privateKeyPath), 'PRIVATE KEY');
        $this->kpayPublicKey = $this->normalizeKey(file_get_contents($publicKeyPath), 'PUBLIC KEY');
    }

    /**
     * ✅ 正規化 PEM 格式（自動補上 BEGIN/END 標記）
     */
    private function normalizeKey($content, $type)
    {
        $content = trim($content);

        if (strpos($content, '-----BEGIN') !== false) {
            return $content;
        }

        $cleanContent = preg_replace('/\s/', '', $content);
        return "-----BEGIN {$type}-----\n" .
               chunk_split($cleanContent, 64, "\n") .
               "-----END {$type}-----";
    }

    /**
     * 產生簽名
     */
    public function generateSignature($data)
    {
        $privateKey = openssl_pkey_get_private($this->privateKey);
        if (!$privateKey) {
            throw new Exception('無法載入私鑰');
        }

        $signature = '';
        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        openssl_free_key($privateKey);

        return base64_encode($signature);
    }

    /**
     * 驗證簽名（KPay 回調時使用）
     */
    public function verifySignature($data, $signature)
    {
        try {
            $key = openssl_pkey_get_public($this->kpayPublicKey);
            if (!$key) {
                log_message('error', 'KPay: 無法載入公鑰');
                return false;
            }

            $signatureBinary = base64_decode($signature);
            $result = openssl_verify($data, $signatureBinary, $key, OPENSSL_ALGO_SHA256);

            openssl_free_key($key);
            return $result === 1;

        } catch (Exception $e) {
            log_message('error', 'KPay 簽名驗證異常：' . $e->getMessage());
            return false;
        }
    }

    private function getMillisecond()
    {
        return round(microtime(true) * 1000);
    }

    private function generateNonceStr($length = 32)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        return $str;
    }

    private function ksortRecursive(&$array)
    {
        if (is_array($array)) {
            ksort($array);
            foreach ($array as &$value) {
                if (is_array($value)) {
                    $this->ksortRecursive($value);
                }
            }
        }
        return $array;
    }

    /**
     * ✅ 建立 KPay 訂單
     */
    public function createManagedOrder($orderData)
	{
		$path = '/v1/managed/order/add';
		
		// 排序參數（KPay 要求 ksort）
		$sortedData = $this->ksortRecursive($orderData);
		$requestBody = json_encode($sortedData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		
		$timestamp = $this->getMillisecond();
		$nonceStr  = $this->generateNonceStr();
		
		// ✅ 簽名文串格式（照 Java 範例）
		$signatureText = "POST\n" . $path . "\n" . $timestamp . "\n" . $nonceStr . "\n" . 
						 $this->merchantCode . "\n" . $requestBody . "\n";
		
		$signature = $this->generateSignature($signatureText);
		
		$headers = [
			'Content-Type: application/json',
			'K-Merchant-Code: ' . $this->merchantCode,
			'K-Nonce-Str: ' . $nonceStr,
			'K-Timestamp: ' . $timestamp,
			'K-Signature: ' . $signature,
			'K-Language: zh_HK',
		];
		
		$url = $this->apiBaseUrl . $path;
		
		// ✅ 除錯
		log_message('debug', '=== KPay createManagedOrder ===');
		log_message('debug', 'URL: ' . $url);
		log_message('debug', 'Body: ' . $requestBody);
		log_message('debug', 'SignatureText: ' . $signatureText);
		
		return $this->curlPost($url, $requestBody, $headers);
	}

	/**
	 * 全額退款。金額是原交易金額，不扣除手續費。
	 */
	public function refundManagedOrder(array $refundData)
	{
		$managedOutTradeNo = trim((string)($refundData['managedOutTradeNo'] ?? ''));
		$managedOrderNo = trim((string)($refundData['managedOrderNo'] ?? ''));
		$outTradeNo = trim((string)($refundData['outRefundNo'] ?? ''));
		if ($managedOutTradeNo === '') {
			throw new Exception('找不到商戶全託管訂單號，無法退款');
		}
		if ($outTradeNo === '') {
			throw new Exception('缺少商戶退款單號');
		}

		$query = $this->queryManagedOrder($managedOutTradeNo);
		$oriOrderNo = $this->paymentOrderNo($query, $managedOrderNo);
		$savedPaymentOrderNo = trim((string)($refundData['paymentOrderNo'] ?? ''));
		if ($oriOrderNo === '' && $savedPaymentOrderNo !== '' && $savedPaymentOrderNo !== $managedOrderNo) {
			$oriOrderNo = $savedPaymentOrderNo;
		}
		if ($oriOrderNo === '') {
			throw new Exception('查不到交易訂單號，無法退款');
		}

		$notifyUrl = trim((string)($refundData['notifyUrl'] ?? ''));
		$body = [
			'outTradeNo' => $outTradeNo,
			'oriOrderNo' => $oriOrderNo,
			'refundAmount' => $refundData['refundAmount'] ?? 0,
		];
		if ($notifyUrl !== '') {
			$body['notifyUrl'] = $notifyUrl;
		}

		$result = $this->postSigned('/v1/refund', $body);
		$result['triedOriOrderNo'] = $oriOrderNo;
		if (trim((string)($result['message'] ?? '')) === '' && !empty($result['data']['reason'])) {
			$result['message'] = (string)$result['data']['reason'];
		}
		return $result;
	}

	private function paymentOrderNo(array $queryResult, string $managedOrderNo): string
	{
		$data = is_array($queryResult['data'] ?? null) ? $queryResult['data'] : $queryResult;
		$list = $data['paymentOrderList'] ?? [];
		if (!is_array($list)) {
			return '';
		}

		$fallback = '';
		foreach ($list as $item) {
			if (!is_array($item)) {
				continue;
			}
			$orderNo = trim((string)($item['orderNo'] ?? ''));
			if ($orderNo === '' || $orderNo === $managedOrderNo) {
				continue;
			}
			if ((int)($item['result'] ?? 0) === 2) {
				return $orderNo;
			}
			if ($fallback === '') {
				$fallback = $orderNo;
			}
		}
		return $fallback;
	}

	private function postSigned(string $path, array $body): array
	{
		$sortedData = $this->ksortRecursive($body);
		$requestBody = json_encode($sortedData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		$timestamp = $this->getMillisecond();
		$nonceStr = $this->generateNonceStr();
		$signatureText = "POST\n" . $path . "\n" . $timestamp . "\n" . $nonceStr . "\n" .
			$this->merchantCode . "\n" . $requestBody . "\n";
		$signature = $this->generateSignature($signatureText);
		$headers = [
			'Content-Type: application/json',
			'K-Merchant-Code: ' . $this->merchantCode,
			'K-Nonce-Str: ' . $nonceStr,
			'K-Timestamp: ' . $timestamp,
			'K-Signature: ' . $signature,
			'K-Language: zh_HK',
		];
		log_message('info', 'KPay POST ' . $path . ' ' . $requestBody);
		return $this->curlPost($this->apiBaseUrl . $path, $requestBody, $headers);
	}

    /**
     * ✅ 產生 KPay 收銀台 URL
     */
    public function generateCashierParams($managedOrderNo)
	{
		$timestamp = $this->getMillisecond();
		$nonceStr  = $this->generateNonceStr();
		$path      = '/v1/web/managed/order';
		
		// ✅ 業務參數（順序要一致）
		$queryString = 'managedOrderNo=' . urlencode($managedOrderNo) . 
					   '&language=zh_HK' .
					   '&K-Merchant-Code=' . urlencode($this->merchantCode) . 
					   '&K-Nonce-Str=' . urlencode($nonceStr) . 
					   '&K-Timestamp=' . $timestamp;
		
		$fullPath = $path . '?' . $queryString;
		
		// ✅ 簽名文串（GET 請求，body 為空）
		$signatureText = "GET\n" . $fullPath . "\n" . $timestamp . "\n" . $nonceStr . "\n" . 
						 $this->merchantCode . "\n\n";
		
		$signature = $this->generateSignature($signatureText);
		
		$fullUrl = $this->apiBaseUrl . $path . '?' . $queryString . '&K-Signature=' . urlencode($signature);
		
		return ['full_url' => $fullUrl];
	}
	
	/**
	 * 付款回站時主動向 KPay 查結果。回傳是否已標成已付款。
	 * Webhook 若比瀏覽器慢，或沒送到，靠這次查詢補上。
	 */
	public function syncPaidOrder(array $order): array
	{
		$out = [
			'paid'    => in_array($order['status'] ?? '', ['paid', 'processing', 'completed'], true),
			'state'   => null,
			'queryNo' => '',
			'message' => '',
		];
		if ($out['paid'] || ($order['payment_method'] ?? '') === 'school') {
			return $out;
		}

		$queryNo = '';
		if (preg_match('/managedOutTradeNo[：:=\s]+(\S+)/u', $order['notes'] ?? '', $m)) {
			$queryNo = trim($m[1]);
		}
		$out['queryNo'] = $queryNo;
		if ($queryNo === '') {
			$out['message'] = 'notes 沒有 managedOutTradeNo';
			log_message('warning', 'KPay sync skip order=' . ($order['id'] ?? '') . ' ' . $out['message']);
			return $out;
		}

		try {
			$result = $this->queryManagedOrder($queryNo);
			$state = (int)($result['data']['transactionState'] ?? $result['transactionState'] ?? 0);
			$code = $result['code'] ?? '';
			$out['state'] = $state;
			log_message('info', 'KPay sync order=' . ($order['id'] ?? '')
				. ' queryNo=' . $queryNo
				. ' code=' . $code
				. ' state=' . $state
				. ' body=' . json_encode($result, JSON_UNESCAPED_UNICODE));

			if ($state === 2) {
				$out['paid'] = true;
				$out['message'] = 'paid';
				$out['paid_amount'] = $result['data']['payAmount'] ?? ($order['total_amount'] ?? 0);
			} else {
				$out['message'] = 'state=' . $state;
			}
		} catch (\Throwable $e) {
			$out['message'] = $e->getMessage();
			log_message('error', 'KPay sync failed order=' . ($order['id'] ?? '') . ' queryNo=' . $queryNo . ' ' . $e->getMessage());
		}

		return $out;
	}

	public function queryManagedOrder($managedOutTradeNo)
	{
		$path = '/v1/managed/order/result';
		
		$timestamp = $this->getMillisecond();
		$nonceStr  = $this->generateNonceStr();
		
		$queryString = 'managedOutTradeNo=' . urlencode($managedOutTradeNo) .
					   '&K-Merchant-Code=' . urlencode($this->merchantCode) .
					   '&K-Nonce-Str=' . urlencode($nonceStr) .
					   '&K-Timestamp=' . $timestamp;
		
		$fullPath = $path . '?' . $queryString;
		
		$signatureText = "GET\n" . $fullPath . "\n" . $timestamp . "\n" . $nonceStr . "\n" . 
						 $this->merchantCode . "\n\n";
		
		$signature = $this->generateSignature($signatureText);
		
		$headers = [
			'Content-Type: application/json',
			'K-Merchant-Code: ' . $this->merchantCode,
			'K-Nonce-Str: ' . $nonceStr,
			'K-Timestamp: ' . $timestamp,
			'K-Signature: ' . $signature,
			'K-Language: zh_HK',
		];
		
		$url = $this->apiBaseUrl . $path . '?' . $queryString;
		
		return $this->curlGet($url, $headers);
	}
	
	private function curlGet($url, $headers = [])
	{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);
		
		if ($curlError) {
			throw new Exception('CURL錯誤：' . $curlError);
		}
		
		if ($httpCode != 200) {
			$error = json_decode($response, true);
			throw new Exception($error['message'] ?? 'HTTP錯誤：' . $httpCode);
		}
		
		return json_decode($response, true);
	}


    private function curlPost($url, $data, $headers = [])
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !$this->testMode ? true : false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !$this->testMode ? 2 : 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response   = curl_exec($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError  = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            throw new Exception('CURL 錯誤：' . $curlError);
        }

        if ($httpCode != 200) {
            $error = json_decode($response, true);
            throw new Exception($error['message'] ?? 'HTTP 錯誤：' . $httpCode);
        }

        return json_decode($response, true);
    }
}