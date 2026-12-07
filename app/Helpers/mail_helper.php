<?php

if (!function_exists('send_mail')) {
    /**
     * 發送郵件 (簡易版)
     * 
     * @param string $to 收件人
     * @param string $subject 主旨
     * @param string $message 內容
     * @param array $options 選項
     * @return bool
     */
    function send_mail($to, $subject, $message, $options = [])
    {
        $mailService = new \App\Libraries\MailService();
        return $mailService->send($to, $subject, $message, $options);
    }
}

if (!function_exists('send_mail_template')) {
    function send_mail_template($to, $template, $data = [], $options = [])
    {
        try {
            // 檢查 MailService 是否存在
            if (!class_exists('\App\Libraries\MailService')) {
                log_message('error', 'MailService class not found');
                return false;
            }
            
            $mailService = new \App\Libraries\MailService();
            return $mailService->sendTemplate($to, $template, $data, $options);
        } catch (\Exception $e) {
            log_message('error', 'send_mail_template error: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('send_contact_mail')) {
    /**
     * 發送聯絡我們郵件
     */
    function send_contact_mail($name, $email, $subject, $message)
    {
        $mailService = new \App\Libraries\MailService();
        
        $data = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];
        
        // 發送給管理員
        return $mailService->sendTemplate(
            setting('contact_email', 'cs@studioone.hk'),
            'contact',
            $data,
            [
                'reply_to' => $email,
                'from_name' => $name,
                'from_email' => $email
            ]
        );
    }
}

if (!function_exists('send_order_confirmation')) {
    /**
     * 發送訂單確認郵件
     */
    function send_order_confirmation($orderData)
    {
        $mailService = new \App\Libraries\MailService();
        
        $studentEmail = $orderData['student_email'] ?? setting('contact_email', 'cs@studioone.hk');
        
        return $mailService->sendTemplate(
            $studentEmail,
            'order_confirmation',
            $orderData
        );
    }
}

if (!function_exists('send_payment_success')) {
    /**
     * 發送付款成功郵件
     */
    function send_payment_success($orderData)
    {
        $mailService = new \App\Libraries\MailService();
        
        $studentEmail = $orderData['student_email'] ?? setting('contact_email', 'cs@studioone.hk');
        
        return $mailService->sendTemplate(
            $studentEmail,
            'payment_success',
            $orderData
        );
    }
}