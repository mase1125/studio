<?php

/**
 * 多語言輔助函數
 * ------------------------------------------------------------
 * 語言選擇會儲存在 session('site_lang')，只接受 zh / en。
 * 前台文字使用 t('key')，可翻譯的設定值使用 setting_lang('key')。
 */

if (!function_exists('current_lang')) {
    /**
     * 取得目前前台語言（zh 或 en）
     */
    function current_lang()
    {
        if (!function_exists('setting')) {
            helper('setting');
        }

        $lang = session()->get('site_lang');

        if ($lang === null || $lang === '') {
            $lang = setting('site_default_lang', 'zh');
        }

        $lang = strtolower((string) $lang);

        return in_array($lang, ['zh', 'en'], true) ? $lang : 'zh';
    }
}

if (!function_exists('is_en')) {
    function is_en()
    {
        return current_lang() === 'en';
    }
}

if (!function_exists('is_zh')) {
    function is_zh()
    {
        return current_lang() === 'zh';
    }
}

if (!function_exists('site_locale')) {
    /**
     * 回傳 HTML lang 屬性 / Open Graph locale 使用的代碼
     */
    function site_locale()
    {
        return is_en() ? 'en' : 'zh-Hant-HK';
    }
}

if (!function_exists('lang_lines')) {
    /**
     * 載入 app/Language/{lang}/Site.php 的翻譯字串
     */
    function lang_lines($lang = null)
    {
        static $cache = [];

        $lang = $lang ?: current_lang();

        if (!isset($cache[$lang])) {
            $file = APPPATH . 'Language/' . $lang . '/Site.php';
            $cache[$lang] = file_exists($file) ? require $file : [];
        }

        return $cache[$lang];
    }
}

if (!function_exists('t')) {
    /**
     * 翻譯介面文字，支援點號路徑，例如 t('nav.home')
     *
     * @param string $key
     * @param string $default
     * @param array  $replace 例如 ['{date}' => '2026-10-31 00:00']
     * @return string
     */
    function t($key, $default = '', array $replace = [])
    {
        $lines = lang_lines();
        $value = $lines;

        foreach (explode('.', $key) as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                $value = null;
                break;
            }
        }

        if ($value === null || $value === '') {
            $value = $default !== '' ? $default : $key;
        }

        if ($replace !== []) {
            $value = strtr($value, $replace);
        }

        return $value;
    }
}

if (!function_exists('spec_label')) {
    /**
     * 顯示用規格名稱。資料庫仍保存中文，方便對單；
     * 英文模式只替換語言檔裡的規格用字。
     */
    function spec_label($name)
    {
        $name = (string) $name;

        if ($name === '' || !function_exists('is_en') || !is_en()) {
            return $name;
        }

        $types = lang_lines()['spec']['types'] ?? [];

        if (!is_array($types) || $types === []) {
            return $name;
        }

        uksort($types, static function ($a, $b) {
            return mb_strlen($b) <=> mb_strlen($a);
        });

        return strtr($name, $types);
    }
}

if (!function_exists('ui_dictionary')) {
    /**
     * 載入「中文原文 => 英文翻譯」字典（用於翻譯既有畫面上的靜態文字）
     */
    function ui_dictionary($lang = 'en')
    {
        static $cache = [];

        if (!isset($cache[$lang])) {
            $file = APPPATH . 'Language/' . $lang . '/UI.php';
            $cache[$lang] = file_exists($file) ? require $file : [];
        }

        return $cache[$lang];
    }
}

if (!function_exists('setting_lang')) {
    /**
     * 取得可翻譯設定值：
     *   英文模式 → 優先使用 {key}_en，沒有才使用中文設定值
     *
     * @param string $key
     * @param mixed  $default
     * @param mixed  $enDefault 英文專用預設值（選填）
     * @return mixed
     */
    function setting_lang($key, $default = null, $enDefault = null)
    {
        if (!function_exists('setting')) {
            helper('setting');
        }

        if (is_en()) {
            $en = setting($key . '_en', null);

            if ($en !== null && $en !== '') {
                return $en;
            }

            if ($enDefault !== null) {
                return $enDefault;
            }
        }

        return setting($key, $default);
    }
}

if (!function_exists('content_lang')) {
    /**
     * get_content() 的多語言版本：
     *   英文模式 → 優先讀取 {section}_{key}_en / {page}_{section}_{key}_en / {key}_en
     *
     * @param string      $page
     * @param string      $section
     * @param string|null $key
     * @param mixed       $default
     * @return mixed
     */
    function content_lang($page, $section, $key = null, $default = null)
    {
        if (!function_exists('get_content')) {
            helper('setting');
        }

        if ($key === null) {
            $items = get_content($page, $section, null, []);

            if (!is_en() || !is_array($items)) {
                return $items;
            }

            // 讀取同一 group 的英文欄位並覆蓋
            $settingModel = new \App\Models\SettingModel();
            $settings     = $settingModel->getGroupKeyValue($page);
            $prefix       = $section . '_';

            foreach ($settings as $k => $value) {
                if (strpos($k, $prefix) !== 0 || substr($k, -3) !== '_en' || $value === '') {
                    continue;
                }

                $newKey = str_replace($prefix, '', substr($k, 0, -3));
                $items[$newKey] = $value;
            }

            return $items;
        }

        if (is_en()) {
            foreach ([$section . '_' . $key . '_en', $page . '_' . $section . '_' . $key . '_en', $key . '_en'] as $enKey) {
                $value = setting($enKey, null);
                if ($value !== null && $value !== '') {
                    return $value;
                }
            }
        }

        return get_content($page, $section, $key, $default);
    }
}

if (!function_exists('lang_switch_url')) {
    function lang_switch_url($lang)
    {
        $lang = in_array($lang, ['zh', 'en'], true) ? $lang : 'zh';

        // 移除網址上原有的 lang 參數，避免切換後又被 before filter 蓋回去
        $current = preg_replace('/([?&])lang=(?:zh|en)(?:&|$)/i', '$1', current_url());
        $current = rtrim((string) $current, '?&');

        return base_url('lang/' . $lang . '?redirect=' . rawurlencode($current));
    }
}

if (!function_exists('other_lang')) {
    function other_lang()
    {
        return is_en() ? 'zh' : 'en';
    }
}

if (!function_exists('lang_label')) {
    /**
     * 語言按鈕上顯示的文字（永遠顯示「另一種語言」）
     */
    function lang_label()
    {
        return is_en() ? '中文' : 'EN';
    }
}
