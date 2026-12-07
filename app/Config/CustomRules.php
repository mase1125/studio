<?php
// app/Validation/CustomRules.php

namespace App\Validation;

class CustomRules
{
    /**
     * 檢查日期範圍 (結束日期不能小於開始日期)
     */
    public function check_date_range($endDate, $startDate)
    {
        $start = strtotime($startDate);
        $end = strtotime($endDate);
        
        return $end >= $start;
    }

    /**
     * 檢查是否為有效的香港電話號碼
     */
    public function hk_phone($str)
    {
        return preg_match('/^[0-9]{8}$/', $str) || 
               preg_match('/^[0-9]{4,5}-[0-9]{4,5}$/', $str);
    }

    /**
     * 檢查是否為有效的中文字
     */
    public function chinese_name($str)
    {
        return preg_match('/^[\x{4e00}-\x{9fa5}·]{1,10}$/u', $str);
    }

    /**
     * 檢查是否為有效的帳號 (字母數字底線)
     */
    public function valid_account($str)
    {
        return preg_match('/^[A-Za-z0-9_]{4,20}$/', $str);
    }

    /**
     * 檢查是否為有效的 PIN 碼 (4位數字)
     */
    public function pin_code($str)
    {
        return preg_match('/^[0-9]{4}$/', $str);
    }
}