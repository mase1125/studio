<?php

if (!function_exists('detect_class_from_filename')) {
    /**
     * 從檔名自動偵測班別
     * 
     * @param string $filename 檔案名稱
     * @return string|null
     */
    function detect_class_from_filename($filename)
    {
        // 支援格式：1A_001.jpg, 1B_photo.jpg, 2C-001.png
        if (preg_match('/^([A-Z0-9]+)[_\-\s]/', $filename, $matches)) {
            return $matches[1];
        }
        return null;
    }
}

if (!function_exists('get_permission_label')) {
    /**
     * 獲取權限標籤 (HTML)
     * 
     * @param array $photo 相片資料
     * @return string
     */
    function get_permission_label($photo)
    {
        if (!is_array($photo)) {
            return '<span class="badge bg-secondary">未知</span>';
        }
        
        if (!empty($photo['is_public'])) {
            return '<span class="badge bg-success">🌍 公共</span>';
        }
        if (!empty($photo['is_teacher_photo'])) {
            return '<span class="badge bg-warning" style="color:#333;">👨‍🏫 老師</span>';
        }
        if (!empty($photo['is_class_photo'])) {
            return '<span class="badge bg-primary">🏫 班相 (' . esc($photo['class_name'] ?? '') . ')</span>';
        }
        if (!empty($photo['restricted_to'])) {
            return '<span class="badge bg-secondary">🔒 限制: ' . esc($photo['restricted_to']) . '</span>';
        }
        return '<span class="badge bg-secondary">未設定</span>';
    }
}

if (!function_exists('get_permission_text')) {
    /**
     * 獲取權限文字 (純文字)
     * 
     * @param array $photo 相片資料
     * @return string
     */
    function get_permission_text($photo)
    {
        if (!is_array($photo)) {
            return '未知';
        }
        
        if (!empty($photo['is_public'])) {
            return '公共相片 (所有人可見)';
        }
        if (!empty($photo['is_teacher_photo'])) {
            return '老師相 (僅老師可見)';
        }
        if (!empty($photo['is_class_photo'])) {
            return '班相 (僅 ' . ($photo['class_name'] ?? '該班級') . ' 可見)';
        }
        if (!empty($photo['restricted_to'])) {
            return '限制對象: ' . $photo['restricted_to'];
        }
        return '未設定權限';
    }
}

if (!function_exists('get_permission_options')) {
    /**
     * 獲取權限選項 (用於表單)
     * 
     * @return array
     */
    function get_permission_options()
    {
        return [
            'is_class_photo' => [
                'label' => '班相',
                'desc' => '僅限該班級學生查看',
                'icon' => '🏫'
            ],
            'is_teacher_photo' => [
                'label' => '老師相',
                'desc' => '僅限老師查看',
                'icon' => '👨‍🏫'
            ],
            'is_public' => [
                'label' => '公共相片',
                'desc' => '所有人可見 (全校公共相片)',
                'icon' => '🌍'
            ]
        ];
    }
}

if (!function_exists('get_restricted_to_examples')) {
    /**
     * 獲取 restricted_to 範例
     * 
     * @return array
     */
    function get_restricted_to_examples()
    {
        return [
            '1A,1B,1C' => '一年級 A/B/C 班',
            '6A,6B' => '六年級 A/B 班',
            '3A,3B,3C,3D' => '三年級全部班別',
            'TEACHER' => '僅老師 (需配合 is_teacher_photo)'
        ];
    }
}

if (!function_exists('validate_restricted_to')) {
    /**
     * 驗證 restricted_to 格式
     * 
     * @param string $value
     * @return bool
     */
    function validate_restricted_to($value)
    {
        if (empty($value)) {
            return true;
        }
        
        $parts = array_map('trim', explode(',', $value));
        foreach ($parts as $part) {
            if (empty($part)) {
                return false;
            }
            // 允許字母、數字、底線、連字符
            if (!preg_match('/^[a-zA-Z0-9_\-\s]+$/', $part)) {
                return false;
            }
        }
        return true;
    }
}

// ============================================================
// ✅ 新增：多班別相關 helper
// ============================================================

if (!function_exists('get_all_classes')) {
    /**
     * 取得相片的所有班別（合併 class_name + restricted_to）
     * 
     * 邏輯：
     *   - class_name：主班別（單一班別）
     *   - restricted_to：額外班別（逗號分隔）
     *   - 合併去重，保留順序
     * 
     * @param array $photo 相片資料
     * @return array 班別陣列，例如 ['1A', '1B', '1C']
     */
    function get_all_classes($photo)
    {
        if (!is_array($photo)) {
            return [];
        }
        
        $classes = [];
        
        // 1. 主班別
        if (!empty($photo['class_name'])) {
            $classes = array_map('trim', explode(',', $photo['class_name']));
        }
        
        // 2. 額外班別
        if (!empty($photo['restricted_to'])) {
            $restricted = array_map('trim', explode(',', $photo['restricted_to']));
            $classes = array_unique(array_merge($classes, $restricted));
        }
        
        // 3. 清理空值
        return array_values(array_filter($classes));
    }
}

if (!function_exists('format_class_tag')) {
    /**
     * 格式化班別標籤字串
     * 
     * @param array  $photo     相片資料
     * @param string $separator 分隔符（預設「、」）
     * @return string 例如 "1A、1B、1C"
     */
    function format_class_tag($photo, $separator = '、')
    {
        $classes = get_all_classes($photo);
        return implode($separator, $classes);
    }
}

if (!function_exists('has_multiple_classes')) {
    /**
     * 檢查相片是否有多個班別
     * 
     * @param array $photo 相片資料
     * @return bool
     */
    function has_multiple_classes($photo)
    {
        return count(get_all_classes($photo)) > 1;
    }
}

if (!function_exists('get_classes_badge_html')) {
    /**
     * 產生班別 badges HTML（每個班別一個 badge）
     * 
     * @param array $photo 相片資料
     * @return string HTML
     */
    function get_classes_badge_html($photo)
    {
        $classes = get_all_classes($photo);
        
        if (empty($classes)) {
            return '<span style="color:#999;">未設定</span>';
        }
        
        $html = '';
        foreach ($classes as $cls) {
            $html .= '<span class="badge bg-light text-dark border" style="margin-right:4px;">' 
                   . esc($cls) 
                   . '</span>';
        }
        return $html;
    }
}

if (!function_exists('photo_context_label')) {
    /**
     * 相片語境標籤（班別／年級／類型），方便用戶辨識
     *
     * @param array $photo
     * @return string 例如 "1A、1B"、"1年級"、"老師相"
     */
    function photo_context_label($photo)
    {
        if (!is_array($photo)) {
            return '';
        }

        if (!empty($photo['is_personal_photo'])) {
            $name = trim((string)($photo['personal_student_name'] ?? ''));
            return $name !== '' ? $name : '個人相';
        }

        if (!empty($photo['is_group_photo'])) {
            $grades = model('App\\Models\\PhotoModel')->listGradeLevels($photo);
            $parts = array_map(function ($g) {
                return $g . '年級';
            }, $grades);
            return !empty($parts) ? implode('、', $parts) : '級相';
        }

        $classes = get_all_classes($photo);
        if (!empty($classes)) {
            return implode('、', $classes);
        }

        if (!empty($photo['is_teacher_photo'])) {
            return '老師相';
        }
        if (!empty($photo['is_public'])) {
            return '全校';
        }

        return '';
    }
}

if (!function_exists('photo_display_name')) {
    /**
     * 完整相片名稱（選購／訂單用）
     * - 有填相片名稱：名稱 +（班別／年級），若名稱已含班別則不重複
     * - 未填：相片編號 +（班別／年級）；仍無語境則退回編號或「相片」
     *
     * @param array $photo 需含 title / photo_no / class_name 等欄位
     * @return string
     */
    function photo_display_name($photo)
    {
        if (!is_array($photo)) {
            return '相片';
        }

        $title   = trim((string)($photo['title'] ?? ''));
        $photoNo = trim((string)($photo['photo_no'] ?? ''));
        $context = photo_context_label($photo);
        // 未填標題時，編號本身帶上班別，名稱排序才會按班排在一起。
        if ($title === '' && $photoNo !== '') {
            $photoNo = photo_name_with_class($photoNo, $photo['class_name'] ?? '');
        }

        $base = $title !== '' ? $title : ($photoNo !== '' ? $photoNo : '相片');

        if ($context === '') {
            return $base;
        }

        if (mb_strpos($base, $context) !== false) {
            return $base;
        }

        // 名稱已含任一班別字串則不重複附加
        foreach (get_all_classes($photo) as $cls) {
            if ($cls !== '' && mb_strpos($base, $cls) !== false) {
                return $base;
            }
        }

        return $base . '（' . $context . '）';
    }
}

if (!function_exists('photo_name_with_class')) {
    /**
     * 相片編號若已被抽走班別，報表仍把班別加回名稱。
     */
    function photo_name_with_class($photoNo, $className = '')
    {
        $photoNo = trim((string)$photoNo);
        $className = trim((string)$className);
        if ($photoNo === '' || $photoNo === '-') {
            return $photoNo === '' ? '-' : $photoNo;
        }
        if ($className === '' || $className === '-' || $className === '全校') {
            return $photoNo;
        }
        if (mb_stripos($photoNo, $className) !== false) {
            return $photoNo;
        }

        return $className . '_' . $photoNo;
    }
}

if (!function_exists('sample_photo_path')) {
    /**
     * 相片樣本實際檔案。縮圖優先 small/，原圖優先 org/，舊檔在 uploads/samples/ 根目錄。
     */
    function sample_photo_path($filename, $size = 'small')
    {
        $filename = basename(str_replace('\\', '/', (string)$filename));
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return '';
        }

        $candidates = $size === 'org'
            ? ['uploads/samples/org/' . $filename, 'uploads/samples/' . $filename]
            : ['uploads/samples/small/' . $filename, 'uploads/samples/' . $filename, 'uploads/samples/org/' . $filename];

        foreach ($candidates as $relative) {
            if (is_file(FCPATH . $relative)) {
                return $relative;
            }
        }

        return '';
    }
}

if (!function_exists('sample_photo_url')) {
    function sample_photo_url($filename, $size = 'small')
    {
        $relative = sample_photo_path($filename, $size);
        if ($relative === '') {
            return base_url('assets/images/placeholder.jpg');
        }

        return base_url($relative);
    }
}

if (!function_exists('sample_label_key')) {
    function sample_label_key($text): string
    {
        $text = strtolower(trim((string)$text));
        $text = preg_replace('/[\s\-_]+/', '', $text);

        return $text ?? '';
    }
}

if (!function_exists('sample_gallery_items')) {
    /**
     * 產品展示分類與相片。新相片代碼 s-分類-相片，舊網頁相片代碼 c-分類-相片。
     */
    function sample_gallery_items()
    {
        $settings = (new \App\Models\SettingModel())->getGroupKeyValue('sample');
        $categories = [];

        foreach ($settings as $key => $value) {
            if (!preg_match('/^cat_(\d+)_title$/', $key, $matches)) {
                continue;
            }
            $catId = (int)$matches[1];
            $categories[$catId] = [
                'id'     => $catId,
                'title'  => $value,
                'sort'   => (int)($settings["cat_{$catId}_sort"] ?? $catId),
                'photos' => [],
            ];
        }

        foreach ($settings as $key => $value) {
            $catId = null;
            $photoId = null;
            $codePrefix = null;
            $descKey = null;

            if (preg_match('/^photo_(\d+)_(\d+)_image$/', $key, $matches)) {
                $catId = (int)$matches[1];
                $photoId = (int)$matches[2];
                $codePrefix = 's';
                $descKey = "photo_{$catId}_{$photoId}_desc";
            } elseif (preg_match('/^category_(\d+)_photo_(\d+)_image$/', $key, $matches)) {
                $catId = (int)$matches[1];
                $photoId = (int)$matches[2];
                $codePrefix = 'c';
                $descKey = "category_{$catId}_photo_{$photoId}_desc";
            }

            if ($catId === null || $value === '') {
                continue;
            }
            if (!isset($categories[$catId])) {
                $categories[$catId] = [
                    'id'     => $catId,
                    'title'  => '分類 ' . $catId,
                    'sort'   => $catId,
                    'photos' => [],
                ];
            }
            $categories[$catId]['photos'][] = [
                'id'    => $photoId,
                'code'  => $codePrefix . '-' . $catId . '-' . $photoId,
                'image' => $value,
                'desc'  => $settings[$descKey] ?? '',
                'thumb' => sample_photo_url($value, 'small'),
            ];
        }

        $categories = array_values($categories);
        usort($categories, static function ($a, $b) {
            return $a['sort'] <=> $b['sort'];
        });
        foreach ($categories as &$category) {
            usort($category['photos'], static function ($a, $b) {
                return $a['id'] <=> $b['id'];
            });
        }
        unset($category);

        return $categories;
    }
}

if (!function_exists('sample_photo_lookup')) {
    /**
     * 用代碼或相片說明找出產品展示相片。說明會忽略大小寫和空格。
     */
    function sample_photo_lookup($token)
    {
        static $byCode = null;
        static $byLabel = null;

        if ($byCode === null) {
            $byCode = [];
            $byLabel = [];
            foreach (sample_gallery_items() as $category) {
                foreach ($category['photos'] as $photo) {
                    $byCode[$photo['code']] = $photo;
                    foreach ([$photo['desc'], pathinfo($photo['image'], PATHINFO_FILENAME)] as $label) {
                        $key = sample_label_key($label);
                        if ($key !== '' && !isset($byLabel[$key])) {
                            $byLabel[$key] = $photo;
                        }
                    }
                }
            }
        }

        $token = strtolower(trim((string)$token));
        if (isset($byCode[$token])) {
            return $byCode[$token];
        }
        $label = sample_label_key($token);

        return $label !== '' && isset($byLabel[$label]) ? $byLabel[$label] : null;
    }
}

if (!function_exists('spec_finish_rank')) {
    /**
     * 規格表面處理順序：基本、過膠、裱卡。
     */
    function spec_finish_rank($name): int
    {
        $name = (string)$name;
        if (mb_strpos($name, '基本') !== false) {
            return 1;
        }
        if (mb_strpos($name, '過膠') !== false) {
            return 2;
        }
        if (mb_strpos($name, '裱卡') !== false) {
            return 3;
        }

        return 9;
    }
}

if (!function_exists('sample_photo_unlink')) {
    function sample_photo_unlink($filename)
    {
        $filename = basename(str_replace('\\', '/', (string)$filename));
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return;
        }

        foreach (['uploads/samples/org/', 'uploads/samples/small/', 'uploads/samples/'] as $dir) {
            $path = FCPATH . $dir . $filename;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}

if (!function_exists('is_svg_upload')) {
    /**
     * 依內容判斷是否為 SVG。瀏覽器與 finfo 常把 SVG 報成 text/xml 或 text/plain。
     */
    function is_svg_upload($file): bool
    {
        if (!$file || !method_exists($file, 'isValid') || !$file->isValid()) {
            return false;
        }

        $ext = strtolower((string) ($file->getClientExtension() ?: $file->getExtension()));
        $mime = strtolower((string) $file->getMimeType());
        $svgMime = in_array($mime, ['image/svg+xml', 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html', 'application/octet-stream'], true);
        if ($ext !== 'svg' && !$svgMime) {
            return false;
        }
        if ($ext !== 'svg' && !in_array($mime, ['image/svg+xml', 'image/svg'], true)) {
            return false;
        }

        $tmp = $file->getTempName();
        if ($tmp === '' || !is_file($tmp)) {
            return false;
        }

        $head = @file_get_contents($tmp, false, null, 0, 262144);
        return is_string($head) && preg_match('/<svg\b/i', $head) === 1;
    }
}

if (!function_exists('upload_image_extension')) {
    function upload_image_extension($file): string
    {
        if (is_svg_upload($file)) {
            return 'svg';
        }

        $ext = strtolower((string) ($file->getClientExtension() ?: $file->getExtension()));
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?? '';

        return $ext !== '' ? $ext : 'jpg';
    }
}

if (!function_exists('image_upload_allowed')) {
    function image_upload_allowed($file, array $rasterMimes): bool
    {
        if (is_svg_upload($file)) {
            return true;
        }

        $mime = strtolower((string) $file->getMimeType());

        return in_array($mime, $rasterMimes, true);
    }
}

if (!function_exists('sanitize_svg_markup')) {
    /**
     * 去掉 SVG 裡可執行的內容，讓前台用 img 顯示時不會帶腳本。
     */
    function sanitize_svg_markup(string $svg): string
    {
        $svg = preg_replace('/^\xEF\xBB\xBF/', '', $svg) ?? $svg;
        if (!preg_match('/<svg\b/i', $svg)) {
            return '';
        }

        $svg = preg_replace('/<!DOCTYPE[^>]*>/i', '', $svg) ?? $svg;
        $svg = preg_replace('/<!--.*?-->/s', '', $svg) ?? $svg;
        $svg = preg_replace('/<\s*(script|foreignObject|iframe|embed|object|handler)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $svg) ?? $svg;
        $svg = preg_replace('/<\s*(script|foreignObject|iframe|embed|object|handler)\b[^>]*\/?\s*>/is', '', $svg) ?? $svg;
        $svg = preg_replace('/\s+on[a-z]+\s*=\s*(["\']).*?\1/is', '', $svg) ?? $svg;
        $svg = preg_replace('/\s+on[a-z]+\s*=\s*[^\s>]+/is', '', $svg) ?? $svg;
        $svg = preg_replace('/(href|xlink:href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/is', '$1=$2#$2', $svg) ?? $svg;
        $svg = preg_replace('/(href|xlink:href)\s*=\s*(["\'])\s*data:(?!image\/)[^"\']*\2/is', '$1=$2#$2', $svg) ?? $svg;

        if (!preg_match('/<svg\b/i', $svg)) {
            return '';
        }

        return normalize_svg_root($svg);
    }
}

if (!function_exists('normalize_svg_root')) {
    /**
     * 根節點若只有 1em / % 尺寸，瀏覽器當 img 顯示時會變成 0×0。
     * 依 viewBox 寫上實際寬高。
     */
    function normalize_svg_root(string $svg): string
    {
        $normalized = preg_replace_callback('/<svg\b([^>]*)>/i', static function (array $match): string {
            $attrs = $match[1];

            $width = 150;
            $height = 150;
            if (preg_match('/\bviewBox\s*=\s*(["\'])\s*[-0-9.]+\s+[-0-9.]+\s+([0-9.]+)\s+([0-9.]+)\s*\1/i', $attrs, $box)) {
                $width = max(1, (int) round((float) $box[2]));
                $height = max(1, (int) round((float) $box[3]));
            }

            $attrs = preg_replace_callback('/\sstyle\s*=\s*(["\'])(.*?)\1/i', static function (array $styleMatch): string {
                $style = preg_replace('/(?:^|;)\s*(?:width|height)\s*:[^;]*/i', '', $styleMatch[2]) ?? '';
                $style = trim($style, " \t;");
                if ($style === '') {
                    return '';
                }

                return ' style="' . $style . '"';
            }, $attrs) ?? $attrs;

            $attrs = preg_replace('/\s(?:width|height)\s*=\s*(["\']).*?\1/i', '', $attrs) ?? $attrs;

            return '<svg' . $attrs . ' width="' . $width . '" height="' . $height . '">';
        }, $svg, 1);

        return is_string($normalized) ? $normalized : $svg;
    }
}

if (!function_exists('store_uploaded_image')) {
    /**
     * 儲存上傳圖片。SVG 先清理再寫入，點陣圖維持原檔。
     */
    function store_uploaded_image($file, string $directory, string $filename): bool
    {
        $directory = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($directory) && !@mkdir($directory, 0755, true)) {
            return false;
        }

        $dest = $directory . $filename;

        if (is_svg_upload($file)) {
            $raw = @file_get_contents($file->getTempName());
            if (!is_string($raw) || $raw === '') {
                return false;
            }
            $clean = sanitize_svg_markup($raw);
            if ($clean === '') {
                return false;
            }

            return file_put_contents($dest, $clean) !== false;
        }

        try {
            $file->move($directory, $filename, true);
            return is_file($dest);
        } catch (\Throwable $e) {
            log_message('error', 'store_uploaded_image: ' . $e->getMessage());
            return false;
        }
    }
}