<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Mail extends BaseConfig
{
    // ============================================================
    // 郵件驅動設定
    // ============================================================
    
    /**
     * 郵件驅動: 'phpmailer' 或 'native'
     * - phpmailer: 使用 PHPMailer 函式庫 (支援 SMTP)
     * - native: 使用 PHP 原生 mail() 函數
     */
    public $driver = 'native';  // 'phpmailer' 或 'native'
    
    // ============================================================
    // SMTP 設定 (當 driver = 'phpmailer' 時使用)
    // ============================================================
    public $smtp_host = 'mail.station187.com';
    public $smtp_port = 587;
    public $smtp_auth = true;
    public $smtp_username = 'noreply@studioone.hk';
    public $smtp_password = '6W#N3vBo^H~h';
    public $smtp_secure = 'tls';  // 'ssl' 或 'tls'
    
    // ============================================================
    // 寄件人設定
    // ============================================================
    
    public $from_email = 'cs@studioone.hk';
	//public $from_email = 'noreply@iqaworld.com';
    public $from_name = 'Studio One 一號工作室';
    
    // ============================================================
    // 原生 mail() 設定 (當 driver = 'native' 時使用)
    // ============================================================
    
    /**
     * 原生 mail() 的額外參數
     * 例如: '-f' 參數可以設定 Return-Path
     */
    public $native_additional_params = '-f noreply@studioone.hk';
    
    // ============================================================
    // 測試/開發模式
    // ============================================================
    
    /**
     * 測試模式: 啟用後所有郵件只發送到測試信箱
     */
    public $test_mode = false;
    public $test_email = 'wongmandy888@gmail.com';
    
    /**
     * 除錯模式: 啟用後會顯示郵件發送詳細資訊
     */
    public $debug = false;
    
    // ============================================================
    // BCC 設定
    // ============================================================
    
    /**
     * BCC 收件人 (所有郵件都會副本發送)
     */
    public $bcc_email = 'wongmandy888@gmail.com';
    public $bcc_enabled = true;
}