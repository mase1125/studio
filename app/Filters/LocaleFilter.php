<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * 前台多語言 Filter
 * ------------------------------------------------------------
 * before：支援在任何前台網址加上 ?lang=en / ?lang=zh 切換語言
 * after ：英文模式下，以字典翻譯畫面上的既有中文靜態文字
 */
class LocaleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($this->isAdmin($request)) {
            return $request;
        }

        $lang = $request->getGet('lang');

        if (is_string($lang)) {
            $lang = strtolower($lang);

            if (in_array($lang, ['zh', 'en'], true)) {
                session()->set('site_lang', $lang);
            }
        }

        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        helper('lang');

        // 後台不翻譯，管理員永遠看到中文介面
        if ($this->isAdmin($request)) {
            return $response;
        }

        if (!is_en()) {
            return $response;
        }

        // 只處理 HTML 回應
        $contentType = $response->getHeaderLine('Content-Type');

        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return $response;
        }

        if ($request->isAJAX() && stripos((string) $request->getHeaderLine('Accept'), 'text/html') === false) {
            return $response;
        }

        $body = $response->getBody();

        if (!is_string($body) || $body === '') {
            return $response;
        }

        $dictionary = ui_dictionary('en');

        if (empty($dictionary)) {
            return $response;
        }

        $response->setBody($this->translateHtml($body, $dictionary));

        return $response;
    }

    /**
     * 後台網址（含子目錄，例如 /studionew/admin）不參與前台語言切換。
     */
    protected function isAdmin(RequestInterface $request)
    {
        $route = trim(uri_string(), '/');
        $path = trim($request->getUri()->getPath(), '/');

        foreach ([$route, $path] as $value) {
            if ($value === 'admin' || strpos($value, 'admin/') === 0 || preg_match('#(^|/)admin($|/)#', $value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * 只翻譯標籤以外的文字，以及 alt / title / placeholder / aria-label / content 屬性，
     * 並跳過 script / style 內容，避免破壞 JavaScript、CSS 與網址。
     */
    protected function translateHtml($html, array $dictionary)
    {
        $parts = preg_split('/(<(?:script|style)\b[^>]*>.*?<\/(?:script|style)>)/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return strtr($html, $dictionary);
        }

        foreach ($parts as $index => $part) {
            if (preg_match('/^<(?:script|style)\b/i', $part)) {
                continue;
            }

            // 翻譯標籤以外的文字
            $segments = preg_split('/(<[^>]+>)/s', $part, -1, PREG_SPLIT_DELIM_CAPTURE);

            if ($segments === false) {
                continue;
            }

            foreach ($segments as $segmentIndex => $segment) {
                if ($segment === '' || $segment[0] === '<') {
                    continue;
                }

                $segments[$segmentIndex] = strtr($segment, $dictionary);
            }

            $parts[$index] = implode('', $segments);
        }

        $html = implode('', $parts);

        // 翻譯指定屬性
        $html = preg_replace_callback(
            '/\b(alt|title|placeholder|aria-label|content)\s*=\s*("([^"]*)"|\'([^\']*)\')/i',
            static function ($matches) use ($dictionary) {
                $quote = $matches[2][0];
                $double = $matches[3] ?? '';
                $single = $matches[4] ?? '';
                $value = $double !== '' ? $double : $single;

                return $matches[1] . '=' . $quote . strtr($value, $dictionary) . $quote;
            },
            $html
        );

        return $html ?? strtr($html, $dictionary);
    }
}
