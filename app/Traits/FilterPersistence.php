<?php

namespace App\Traits;

/**
 * FilterPersistence Trait
 * 
 * v2.0 修正：
 *   - saveFilters 改為「合併模式」（不再直接覆蓋）
 *   - 支援 clearFilterKey（只清單一 key）
 *   - 支援子頁面獨立 pageKey（如 reports_student_orders）
 */
trait FilterPersistence
{
    /**
     * 儲存篩選到 Session（合併模式）
     * 
     * @param string $pageKey  頁面識別
     * @param array  $filters  篩選條件
     * @return void
     */
    protected function saveFilters(string $pageKey, array $filters): void
    {
        // 過濾空值
        $clean = array_filter($filters, function($v) {
            return $v !== null && $v !== '';
        });

        // ✅ 讀取現有篩選（合併模式）
        $existing = session()->get("filters_{$pageKey}") ?? [];

        // ✅ 合併：新值覆蓋舊值，但不清掉舊值
        $merged = array_merge($existing, $clean);

        // 若合併後為空，清除 Session
        if (empty($merged)) {
            session()->remove("filters_{$pageKey}");
            return;
        }

        session()->set("filters_{$pageKey}", $merged);
    }

    /**
     * ✅ 新增：覆蓋模式（若真的需要清空舊值時使用）
     * 
     * @param string $pageKey
     * @param array  $filters
     * @return void
     */
    protected function replaceFilters(string $pageKey, array $filters): void
    {
        $clean = array_filter($filters, function($v) {
            return $v !== null && $v !== '';
        });

        if (empty($clean)) {
            session()->remove("filters_{$pageKey}");
            return;
        }

        session()->set("filters_{$pageKey}", $clean);
    }

    /**
     * 讀取 Session 中的篩選
     * 
     * @param string $pageKey  頁面識別
     * @return array
     */
    protected function loadFilters(string $pageKey): array
    {
        return session()->get("filters_{$pageKey}") ?? [];
    }

    /**
     * 清除指定頁面的篩選
     * 
     * @param string $pageKey  頁面識別
     * @return void
     */
    protected function clearPageFilters(string $pageKey): void
    {
        session()->remove("filters_{$pageKey}");
    }

    /**
     * ✅ 新增：清除單一篩選鍵
     * 
     * @param string $pageKey
     * @param string $key
     * @return void
     */
    protected function clearFilterKey(string $pageKey, string $key): void
    {
        $filters = $this->loadFilters($pageKey);
        unset($filters[$key]);

        if (empty($filters)) {
            session()->remove("filters_{$pageKey}");
            return;
        }

        session()->set("filters_{$pageKey}", $filters);
    }

    /**
     * 清除所有頁面的篩選
     * 
     * @param array $pageKeys
     * @return void
     */
    protected function clearAllFilters(array $pageKeys = []): void
    {
        if (!empty($pageKeys)) {
            foreach ($pageKeys as $pageKey) {
                session()->remove("filters_{$pageKey}");
            }
            return;
        }

        $allSession = session()->get();
        foreach ($allSession as $key => $value) {
            if (strpos($key, 'filters_') === 0) {
                session()->remove($key);
            }
        }
    }

    /**
     * 取得篩選值（優先 URL，其次 Session）
     * 
     * @param string $key
     * @param string $pageKey
     * @param mixed  $default
     * @return mixed
     */
    protected function getFilter(string $key, string $pageKey, $default = null)
	{
		// 1. 優先從 URL 取得
		$urlValue = $this->request->getGet($key);
		if ($urlValue !== null && $urlValue !== '') {
			return $urlValue;
		}
		
		// 2. 其次從 Session 取得
		$saved = $this->loadFilters($pageKey);
		if (isset($saved[$key]) && $saved[$key] !== '') {
			return $saved[$key];
		}
		
		// 3. 最後用預設值
		return $default;
	}

    /**
     * 批次取得篩選值
     */
    protected function getFilters(array $keys, string $pageKey): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->getFilter($key, $pageKey);
        }
        return $result;
    }

    /**
     * 建立篩選的 URL 參數
     */
    protected function buildFilterQuery(string $pageKey, array $exclude = []): string
    {
        $filters = $this->loadFilters($pageKey);

        foreach ($exclude as $key) {
            unset($filters[$key]);
        }

        return http_build_query($filters);
    }

    /**
     * 檢查是否有篩選
     */
    protected function hasFilters(string $pageKey): bool
    {
        $filters = $this->loadFilters($pageKey);
        return !empty($filters);
    }
}