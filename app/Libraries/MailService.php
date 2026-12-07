<?php

namespace App\Libraries;

use Config\Mail as MailConfig;

class MailService
{
    protected $config;
    protected $mailer;
    protected $lastError;
    
    public function __construct()
    {
        $this->config = new MailConfig();
        $this->lastError = null;
        
        // 初始化郵件器
        if ($this->config->driver === 'phpmailer') {
            $this->initPHPMailer();
        }
    }
    
    /**
     * 初始化 PHPMailer
     */
    protected function initPHPMailer()
    {
        require_once ROOTPATH . 'vendor/autoload.php';
        
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        // SMTP 設定
        $mail->isSMTP();
        $mail->Host       = $this->config->smtp_host;
        $mail->SMTPAuth   = $this->config->smtp_auth;
        $mail->Username   = $this->config->smtp_username;
        $mail->Password   = $this->config->smtp_password;
        $mail->SMTPSecure = $this->config->smtp_secure;
        $mail->Port       = $this->config->smtp_port;
        
        // 編碼設定
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        
        // 除錯模式
        if ($this->config->debug) {
            $mail->SMTPDebug = 2;
        }
        
        // 寄件人
        $mail->setFrom($this->config->from_email, $this->config->from_name);
        
        $this->mailer = $mail;
    }
    
    /**
     * 發送郵件
     * 
     * @param string $to 收件人
     * @param string $subject 主旨
     * @param string $message 內容 (HTML)
     * @param array $options 選項 (from_name, from_email, reply_to, bcc)
     * @return bool
     */
    public function send($to, $subject, $message, $options = [])
    {
        $this->lastError = null;
        
        // 測試模式
        if ($this->config->test_mode && !empty($this->config->test_email)) {
            $to = $this->config->test_email;
        }
        
        // 如果是陣列，轉為逗號分隔
        if (is_array($to)) {
            $to = implode(', ', $to);
        }
        
        if ($this->config->driver === 'phpmailer') {
            return $this->sendWithPHPMailer($to, $subject, $message, $options);
        } else {
            return $this->sendWithNative($to, $subject, $message, $options);
        }
    }
    
    /**
     * 使用 PHPMailer 發送
     */
    protected function sendWithPHPMailer($to, $subject, $message, $options = [])
    {
        try {
            $mail = $this->mailer;
            
            // 清除之前的收件人
            $mail->clearAddresses();
            $mail->clearBCCs();
            $mail->clearReplyTos();
            $mail->clearAttachments();
            
            // 寄件人
            $fromEmail = $options['from_email'] ?? $this->config->from_email;
            $fromName = $options['from_name'] ?? $this->config->from_name;
            $mail->setFrom($fromEmail, $fromName);
            $to="wongmandy888@gmail.com";
            // 收件人
            $mail->addAddress($to);
            
            // 回覆
            if (!empty($options['reply_to'])) {
                $mail->addReplyTo($options['reply_to']);
            }
            
            // BCC
            if ($this->config->bcc_enabled && !empty($this->config->bcc_email)) {
                $mail->addBCC($this->config->bcc_email);
            }
            
            // 主旨
            $mail->Subject = $subject;
            
            // 內容
            $mail->isHTML(true);
            $mail->Body = $message;
            
            // 純文字備用
            $mail->AltBody = strip_tags($message);
            
            // 發送
            $result = $mail->send();
            
            if ($this->config->debug) {
                log_message('debug', 'Email sent via PHPMailer to: ' . $to);
            }
            
            return $result;
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            $this->lastError = $e->getMessage();
            log_message('error', 'PHPMailer error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 使用原生 mail() 發送
     */
    protected function sendWithNative($to, $subject, $message, $options = [])
    {
        try {
            // 寄件人
            $fromEmail = $options['from_email'] ?? $this->config->from_email;
            $fromName = $options['from_name'] ?? $this->config->from_name;
            
            // 標頭
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=utf-8\r\n";
            $headers .= "From: " . $fromName . " <" . $fromEmail . ">\r\n";
            
            // 回覆
            if (!empty($options['reply_to'])) {
                $headers .= "Reply-To: " . $options['reply_to'] . "\r\n";
            }
            
            // BCC
            if ($this->config->bcc_enabled && !empty($this->config->bcc_email)) {
                $headers .= "Bcc: " . $this->config->bcc_email . "\r\n";
            }
            
            // 額外參數
            $additionalParams = $this->config->native_additional_params ?? '';
            
            // 發送
            $result = mail($to, $subject, $message, $headers, $additionalParams);
            
            if ($this->config->debug) {
                log_message('debug', 'Email sent via native mail() to: ' . $to);
            }
            
            return $result;
            
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            log_message('error', 'Native mail error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 發送 HTML 郵件
     */
    public function sendHtml($to, $subject, $html, $options = [])
    {
        return $this->send($to, $subject, $html, $options);
    }
    
    /**
     * 發送純文字郵件
     */
    public function sendText($to, $subject, $text, $options = [])
    {
        $html = nl2br($text);
        return $this->send($to, $subject, $html, $options);
    }
    
    /**
     * 發送範本郵件
     * 
     * @param string $to 收件人
     * @param string $template 範本名稱 (如 'contact', 'order_confirmation')
     * @param array $data 範本資料
     * @param array $options 選項
     * @return bool
     */
    public function sendTemplate($to, $template, $data = [], $options = [])
    {
        // 載入範本
        $view = \Config\Services::renderer();
        $html = $view->setData($data)->render('emails/' . $template);
        
        // 根據範本取得主旨
        $subject = $this->getTemplateSubject($template, $data);
        
        return $this->send($to, $subject, $html, $options);
    }
    
    /**
     * 取得範本主旨
     */
    protected function getTemplateSubject($template, $data)
    {
        $subjects = [
            'contact' => '📧 聯絡我們 - ' . ($data['name'] ?? '訪客'),
            'order_confirmation' => '📦 訂單確認 #' . ($data['order_no'] ?? ''),
            'payment_success' => '✅ 付款成功 - 訂單 #' . ($data['order_no'] ?? ''),
            'order_completed' => '📷 訂單已完成 #' . ($data['order_no'] ?? ''),
            'reset_pin' => '🔐 PIN 碼重設',
            'welcome' => '👋 歡迎加入 Studio One'
        ];
        
        return $subjects[$template] ?? '來自 Studio One 的通知';
    }
    
    /**
     * 取得最後錯誤訊息
     */
    public function getLastError()
    {
        return $this->lastError;
    }
}