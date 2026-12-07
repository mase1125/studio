<?php

namespace App\Controllers;

/**
 * 前台語言切換
 */
class Language extends BaseController
{
    /**
     * /lang/en 或 /lang/zh
     */
    public function change($lang = null)
    {
        $lang = strtolower((string) $lang);

        if (!in_array($lang, ['zh', 'en'], true)) {
            $lang = 'zh';
        }

        session()->set('site_lang', $lang);

        $redirect = (string) $this->request->getGet('redirect');

        // 只允許同站網址，避免 open redirect
        if ($redirect === '' || !$this->isSafeRedirect($redirect)) {
            $redirect = base_url();
        }

        return redirect()->to($redirect);
    }

    protected function isSafeRedirect($url)
    {
        if (preg_match('#^/#', $url) && strpos($url, '//') !== 0) {
            return true;
        }

        $targetHost = parse_url($url, PHP_URL_HOST);
        $baseHost   = parse_url(base_url(), PHP_URL_HOST);

        return $targetHost && $baseHost && strcasecmp($targetHost, $baseHost) === 0;
    }
}
