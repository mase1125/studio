<?php

/**
 * Package helpers shared by controllers and front-end views.
 *
 * A product spec belongs to one package, or to none.
 * Photos are not assigned to a package. Buying a spec that belongs to a
 * package fills that package. Specs with no package are charged per photo.
 * The quantity limit counts that specification cell, not the photo.
 * Only units past a full cell are single-price.
 * The package price applies only when every required line is complete.
 */

if (!function_exists('packages_for_school')) {
    /**
     * Active packages available to the current (or given) school.
     */
    function packages_for_school($schoolId = null): array
    {
        if ($schoolId === null) {
            $schoolId = session()->get('school_id');
        }

        $model = new \App\Models\PackageModel();

        return $model->getForSchool($schoolId);
    }
}

if (!function_exists('cart_item_count')) {
    /**
     * Count real cart items. The generated package-price rows are not photos.
     */
    function cart_item_count(): int
    {
        $cart  = session()->get('cart') ?? [];
        $count = 0;

        foreach ($cart as $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $count += (int) ($item['quantity'] ?? 0);
        }

        return $count;
    }
}

if (!function_exists('package_for_photo')) {
    /**
     * Return the one package assigned to a photo, or null.
     */
    function package_for_photo($photoId, $schoolId = null): ?array
    {
        $photoId = (int) $photoId;
        if ($photoId <= 0) {
            return null;
        }

        $model    = new \App\Models\PackageModel();
        $packages = $model->getForSchool($schoolId);
        $selected = selected_package_record($packages);
        $rules    = $selected ? package_rules_for_package((int) $selected['id']) : [];
        if ($rules !== []) {
            $typeId = photo_type_id_for($photoId);
            if (in_array($typeId, package_photo_type_ids($rules), true)) {
                return $selected;
            }

            return null;
        }

        $packageId = $model->getPhotoPackageId($photoId);

        if ($packageId) {
            foreach ($packages as $package) {
                if ((int) $package['id'] === $packageId) {
                    return $package;
                }
            }

            return null;
        }

        return $packages[0] ?? null;
    }
}

if (!function_exists('package_display_name')) {
    function package_display_name(array $package)
    {
        if (function_exists('is_en') && is_en() && !empty($package['name_en'])) {
            return (string) $package['name_en'];
        }

        return (string) ($package['display_name'] ?? $package['name'] ?? '');
    }
}

if (!function_exists('package_display_desc')) {
    function package_display_desc(array $package)
    {
        if (function_exists('is_en') && is_en() && !empty($package['description_en'])) {
            return (string) $package['description_en'];
        }

        return (string) ($package['display_desc'] ?? $package['description'] ?? '');
    }
}

if (!function_exists('selected_package_record')) {
    function selected_package_record(?array $packages = null): ?array
    {
        $packages = $packages ?? packages_for_school();
        $wanted   = (int) (session()->get('selected_package_id') ?? 0);
        $fallback = null;

        foreach ($packages as $package) {
            if ($fallback === null) {
                $fallback = $package;
            }
            if ($wanted > 0 && (int) ($package['id'] ?? 0) === $wanted) {
                return $package;
            }
        }

        return $fallback;
    }
}

if (!function_exists('photo_type_id_for')) {
    function photo_type_id_for(int $photoId): int
    {
        static $cache = [];
        if ($photoId <= 0) {
            return 0;
        }
        if (isset($cache[$photoId])) {
            return $cache[$photoId];
        }

        $row = \Config\Database::connect()
            ->table('photos')
            ->select('photo_type_id')
            ->where('id', $photoId)
            ->get()
            ->getRowArray();

        return $cache[$photoId] = (int) ($row['photo_type_id'] ?? 0);
    }
}

if (!function_exists('package_rules_for_package')) {
    function package_rules_for_package(int $packageId): array
    {
        static $cache = [];
        if ($packageId <= 0) {
            return [];
        }
        if (isset($cache[$packageId])) {
            return $cache[$packageId];
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('package_items')) {
            return $cache[$packageId] = [];
        }

        $items = $db->table('package_items')
            ->where('package_id', $packageId)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        if ($items === []) {
            return $cache[$packageId] = [];
        }

        $rules = [];
        foreach ($items as $item) {
            $itemId = (int) $item['id'];
            $specRows = $db->table('package_item_specs')
                ->select('spec_id')
                ->where('package_item_id', $itemId)
                ->get()
                ->getResultArray();
            $rule = [
                'id'            => $itemId,
                'kind'          => (string) ($item['kind'] ?? 'included'),
                'name'          => (string) ($item['name'] ?? ''),
                'photo_type_id' => (int) ($item['photo_type_id'] ?? 0),
                'spec_ids'      => array_map('intval', array_column($specRows, 'spec_id')),
                'limit'         => max(1, (int) ($item['limit_count'] ?? 1)),
                'allow_repeat'  => !empty($item['allow_repeat']),
                'price'         => (float) ($item['price'] ?? 0),
                'slots'         => [],
            ];

            if ($rule['kind'] === 'album' && $db->tableExists('package_album_slots')) {
                $slots = $db->table('package_album_slots')
                    ->where('package_item_id', $itemId)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();
                foreach ($slots as $slot) {
                    $slotId = (int) $slot['id'];
                    $slotSpecs = $db->table('package_album_slot_specs')
                        ->select('spec_id')
                        ->where('slot_id', $slotId)
                        ->get()
                        ->getResultArray();
                    $rule['slots'][] = [
                        'id'            => $slotId,
                        'name'          => (string) ($slot['name'] ?? ''),
                        'photo_type_id' => (int) ($slot['photo_type_id'] ?? 0),
                        'spec_ids'      => array_map('intval', array_column($slotSpecs, 'spec_id')),
                        'limit'         => max(1, (int) ($slot['limit_count'] ?? 1)),
                    ];
                }
            }

            $rules[] = $rule;
        }

        return $cache[$packageId] = $rules;
    }
}

if (!function_exists('package_photo_type_ids')) {
    function package_photo_type_ids(array $rules): array
    {
        $ids = [];
        foreach ($rules as $rule) {
            if (($rule['kind'] ?? '') === 'addon') {
                continue;
            }
            if (!empty($rule['photo_type_id'])) {
                $ids[] = (int) $rule['photo_type_id'];
            }
            foreach ($rule['slots'] ?? [] as $slot) {
                if (!empty($slot['photo_type_id'])) {
                    $ids[] = (int) $slot['photo_type_id'];
                }
            }
        }

        return array_values(array_unique($ids));
    }
}

if (!function_exists('spec_package_id_map')) {
    /**
     * spec id => package id. Specs with no package are omitted.
     */
    function spec_package_id_map(array $specIds): array
    {
        $specIds = array_values(array_unique(array_filter(array_map('intval', $specIds))));
        if ($specIds === []) {
            return [];
        }

        $db = \Config\Database::connect();
        if (!$db->fieldExists('package_id', 'product_specs')) {
            return [];
        }

        $rows = $db->table('product_specs')
            ->select('id, package_id')
            ->whereIn('id', $specIds)
            ->where('package_id >', 0)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['id']] = (int) $row['package_id'];
        }

        return $map;
    }
}

if (!function_exists('package_stamp_spec_packages')) {
    /**
     * Copy each line's package from its product spec. Photo assignment is ignored.
     */
    function package_stamp_spec_packages(array $cart): array
    {
        $specIds = [];
        foreach ($cart as $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $specId = (int) ($item['spec_id'] ?? 0);
            if ($specId > 0) {
                $specIds[$specId] = $specId;
            }
        }

        $map = spec_package_id_map(array_values($specIds));
        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $specId = (int) ($item['spec_id'] ?? 0);
            $cart[$key]['spec_package_id'] = (int) ($map[$specId] ?? 0);
        }

        return $cart;
    }
}

if (!function_exists('package_price_limited_group')) {
    /**
     * Flat package price once the photo limit is reached. Used when a package
     * has no per-spec item rules.
     */
    function package_price_limited_group(array $lines, array $package): array
    {
        $limit = max(1, (int) ($package['photo_limit'] ?? 1));
        $price = (float) ($package['price'] ?? 0);
        $packageId = (int) ($package['id'] ?? 0);
        $name = package_display_name($package);
        $specPrices = [];
        $count = 0;

        foreach ($lines as $item) {
            if (empty($item['is_package_fee'])) {
                $count++;
            }
        }

        $complete = $count >= $limit;
        $index = 0;
        $out = [];
        foreach ($lines as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $list = package_line_list_price($item, $specPrices);
            $covered = $complete && $index < $limit;
            $index++;
            $item['list_price'] = $list;
            $item['is_package'] = true;
            $item['is_package_fee'] = false;
            $item['is_covered'] = $covered;
            $item['package_complete'] = $complete;
            $item['package_id'] = $packageId;
            $item['package_name'] = $name;
            $item['quantity'] = 1;
            $item['unit_price'] = $covered ? 0.0 : $list;
            $item['subtotal'] = $item['unit_price'];
            $out[$key] = $item;
        }

        if ($complete && $price > 0) {
            $feeLabel = function_exists('t') ? t('cart.package_fee', '套餐價格') : '套餐價格';
            $out['fee_' . $packageId] = [
                'photo_id'       => 0,
                'photo_no'       => '',
                'photo_title'    => $name,
                'photo_filename' => '',
                'spec_id'        => 0,
                'spec_name'      => $feeLabel,
                'size'           => '',
                'unit_price'     => $price,
                'quantity'       => 1,
                'subtotal'       => $price,
                'is_package'     => true,
                'is_package_fee' => true,
                'is_covered'     => false,
                'package_id'     => $packageId,
                'package_name'   => $name,
                'list_price'     => 0.0,
                'added_at'       => date('Y-m-d H:i:s'),
            ];
        }

        return $out;
    }
}

if (!function_exists('package_classify_lines')) {
    /**
     * Each selection of a specification fills that cell, even when it is the
     * same photo. A photo is never locked. Units past the cell limit are singles.
     */
    function package_classify_lines(array $lines, array $rules): array
    {
        $counts            = [];
        $slotCounts        = [];
        $classified        = [];
        $singles           = [];
        $photoUsedAsIncluded = []; // photo_id => true（已佔套餐內含）
        $photoUsedAsAlbum    = []; // photo_id => true（已佔相冊格）

        $takeCell = static function (int $typeId, int $specId, int $photoId) use (
            $rules,
            &$counts,
            &$slotCounts,
            &$photoUsedAsIncluded,
            &$photoUsedAsAlbum
        ): ?array {
            foreach ($rules as $rule) {
                $kind = (string) ($rule['kind'] ?? '');
                if ($kind === 'included') {
                    // 同一張相不可同時佔相冊同內含；相冊已用此相則不可再計入內含。
                    if ($photoId > 0 && !empty($photoUsedAsAlbum[$photoId])) {
                        continue;
                    }
                    if ((int) $rule['photo_type_id'] > 0 && (int) $rule['photo_type_id'] !== $typeId) {
                        continue;
                    }
                    $specIds = $rule['spec_ids'] ?? [];
                    if ($specIds !== [] && !in_array($specId, $specIds, true)) {
                        continue;
                    }
                    $ruleId = (int) $rule['id'];
                    if (($counts[$ruleId] ?? 0) >= (int) $rule['limit']) {
                        continue;
                    }
                    $counts[$ruleId] = ($counts[$ruleId] ?? 0) + 1;
                    if ($photoId > 0) {
                        $photoUsedAsIncluded[$photoId] = true;
                    }

                    return ['rule_id' => $ruleId, 'slot_id' => 0, 'kind' => 'included'];
                }

                if ($kind !== 'album') {
                    continue;
                }

                foreach ($rule['slots'] ?? [] as $slot) {
                    // 同一張相不可同時佔相冊同內含；內含已用此相則不可再計入相冊。
                    if ($photoId > 0 && !empty($photoUsedAsIncluded[$photoId])) {
                        continue;
                    }
                    if ((int) $slot['photo_type_id'] > 0 && (int) $slot['photo_type_id'] !== $typeId) {
                        continue;
                    }
                    $specIds = $slot['spec_ids'] ?? [];
                    if ($specIds !== [] && !in_array($specId, $specIds, true)) {
                        continue;
                    }
                    $slotId = (int) $slot['id'];
                    if (($slotCounts[$slotId] ?? 0) >= (int) $slot['limit']) {
                        continue;
                    }
                    $slotCounts[$slotId] = ($slotCounts[$slotId] ?? 0) + 1;
                    if ($photoId > 0) {
                        $photoUsedAsAlbum[$photoId] = true;
                    }

                    return ['rule_id' => (int) $rule['id'], 'slot_id' => $slotId, 'kind' => 'album'];
                }
            }

            return null;
        };

        foreach ($lines as $key => $line) {
            if (!empty($line['is_package_fee'])) {
                continue;
            }

            $photoId = (int) ($line['photo_id'] ?? 0);
            $typeId  = (int) ($line['photo_type_id'] ?? 0);
            $specId  = (int) ($line['spec_id'] ?? 0);
            $qty     = max(1, (int) ($line['quantity'] ?? 1));
            $placed  = 0;

            while ($qty > 0) {
                $match = $takeCell($typeId, $specId, $photoId);
                if ($match === null) {
                    break;
                }
                $covered = $line;
                $covered['quantity'] = 1;
                $covered['is_package'] = true;
                $covered['is_package_fee'] = false;
                $covered['package_rule_id'] = $match['rule_id'];
                $covered['album_slot_id'] = $match['slot_id'];
                $covered['charge_kind'] = 'included';
                $cellKey = $placed === 0 ? $key : ((string) $key . '_cell' . $placed);
                $classified[$cellKey] = $covered;
                $placed++;
                $qty--;
            }

            if ($qty <= 0) {
                continue;
            }

            $single = $line;
            $single['quantity'] = $qty;
            $single['is_package'] = false;
            $single['is_package_fee'] = false;
            $single['package_rule_id'] = 0;
            $single['album_slot_id'] = 0;
            $single['charge_kind'] = 'single';
            $single['package_id'] = 0;
            $single['package_name'] = '';
            $mergeKey = $photoId . ':' . $specId;
            if (isset($singles[$mergeKey]) && isset($classified[$singles[$mergeKey]])) {
                $existing = $singles[$mergeKey];
                $classified[$existing]['quantity'] = min(10, (int) $classified[$existing]['quantity'] + $qty);
                continue;
            }

            $singleKey = $placed > 0 ? ((string) $key . '_single') : $key;
            if (isset($classified[$singleKey])) {
                $singleKey .= '_' . count($classified);
            }
            $classified[$singleKey] = $single;
            $singles[$mergeKey] = $singleKey;
        }

        return [
            'lines'       => $classified,
            'counts'      => $counts,
            'slot_counts' => $slotCounts,
        ];
    }
}

if (!function_exists('package_progress_lines')) {
    function package_progress_lines(array $rules, array $counts, array $slotCounts, array $lines): array
    {
        $photosForRule = [];
        $photosForSlot = [];
        foreach ($lines as $line) {
            if (empty($line['is_package'])) {
                continue;
            }
            $shot = [
                'id'       => (int) ($line['photo_id'] ?? 0),
                'filename' => (string) ($line['photo_filename'] ?? ''),
                'photo_no' => (string) ($line['photo_no'] ?? ''),
            ];
            $slotId = (int) ($line['album_slot_id'] ?? 0);
            if ($slotId > 0) {
                $photosForSlot[$slotId][] = $shot;
            } else {
                $photosForRule[(int) ($line['package_rule_id'] ?? 0)][] = $shot;
            }
        }

        $out    = [];
        $addons = [];
        foreach ($rules as $rule) {
            if (($rule['kind'] ?? '') === 'addon') {
                $addons[] = (string) ($rule['name'] ?? '');
                continue;
            }
            if (($rule['kind'] ?? '') === 'included') {
                $selected = (int) ($counts[(int) $rule['id']] ?? 0);
                $limit    = (int) $rule['limit'];
                $out[] = [
                    'name'          => (string) $rule['name'],
                    'limit'         => $limit,
                    'selected'      => $selected,
                    'complete'      => $selected >= $limit,
                    'photo_type_id' => (int) $rule['photo_type_id'],
                    'photos'        => $photosForRule[(int) $rule['id']] ?? [],
                ];
                continue;
            }
            if (($rule['kind'] ?? '') !== 'album') {
                continue;
            }
            foreach ($rule['slots'] ?? [] as $slot) {
                $selected = (int) ($slotCounts[(int) $slot['id']] ?? 0);
                $limit    = (int) $slot['limit'];
                $out[] = [
                    'name'          => (string) $slot['name'],
                    'limit'         => $limit,
                    'selected'      => $selected,
                    'complete'      => $selected >= $limit,
                    'photo_type_id' => (int) $slot['photo_type_id'],
                    'photos'        => $photosForSlot[(int) $slot['id']] ?? [],
                ];
            }
        }

        return [$out, $addons];
    }
}

if (!function_exists('package_attach_photo_types')) {
    function package_attach_photo_types(array $cart): array
    {
        $ids = [];
        foreach ($cart as $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $photoId = (int) ($item['photo_id'] ?? 0);
            if ($photoId > 0) {
                $ids[$photoId] = $photoId;
            }
        }

        $types = [];
        if ($ids !== []) {
            $rows = \Config\Database::connect()
                ->table('photos')
                ->select('id, photo_type_id')
                ->whereIn('id', array_values($ids))
                ->get()
                ->getResultArray();
            foreach ($rows as $row) {
                $types[(int) $row['id']] = (int) ($row['photo_type_id'] ?? 0);
            }
        }

        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $photoId = (int) ($item['photo_id'] ?? 0);
            $cart[$key]['photo_type_id'] = $types[$photoId] ?? (int) ($item['photo_type_id'] ?? 0);
        }

        return $cart;
    }
}

if (!function_exists('package_line_list_price')) {
    function package_line_list_price(array $item, array &$specPrices): float
    {
        if (isset($item['list_price']) && $item['list_price'] !== null && $item['list_price'] !== '') {
            return (float) $item['list_price'];
        }

        $specId = (int) ($item['spec_id'] ?? 0);
        if ($specId > 0 && isset($specPrices[$specId])) {
            return $specPrices[$specId];
        }
        if ($specId > 0) {
            $row = \Config\Database::connect()
                ->table('product_specs')
                ->select('price')
                ->where('id', $specId)
                ->get()
                ->getRowArray();
            $specPrices[$specId] = $row ? (float) $row['price'] : (float) ($item['unit_price'] ?? 0);

            return $specPrices[$specId];
        }

        return (float) ($item['unit_price'] ?? 0);
    }
}

if (!function_exists('package_recalculate_by_rules')) {
    function package_recalculate_by_rules(array $cart, array $package, array $rules): array
    {
        $specPrices = [];
        $source = [];
        foreach (package_attach_photo_types($cart) as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $item['list_price'] = package_line_list_price($item, $specPrices);
            $source[$key] = $item;
        }

        $result = package_classify_lines($source, $rules);
        [$lines] = package_progress_lines($rules, $result['counts'], $result['slot_counts'], $result['lines']);
        $complete = $lines !== [];
        foreach ($lines as $line) {
            if (empty($line['complete'])) {
                $complete = false;
                break;
            }
        }

        $packageId = (int) ($package['id'] ?? 0);
        $name = package_display_name($package);
        $out = [];
        foreach ($result['lines'] as $key => $item) {
            $list = (float) ($item['list_price'] ?? 0);
            $qty  = max(1, (int) ($item['quantity'] ?? 1));
            if (!empty($item['is_package'])) {
                $item['package_id'] = $packageId;
                $item['package_name'] = $name;
                $item['quantity'] = 1;
                $item['is_covered'] = $complete;
                $item['package_complete'] = $complete;
                $item['unit_price'] = $complete ? 0.0 : $list;
                $item['subtotal'] = $item['unit_price'];
            } else {
                $item['is_package'] = false;
                $item['is_covered'] = false;
                $item['package_complete'] = false;
                $item['package_id'] = 0;
                $item['package_name'] = '';
                $item['unit_price'] = $list;
                $item['subtotal'] = $list * $qty;
            }
            $out[$key] = $item;
        }

        $price = (float) ($package['price'] ?? 0);
        if ($complete && $price > 0) {
            $feeLabel = function_exists('t') ? t('cart.package_fee', '套餐價格') : '套餐價格';
            $out['fee_' . $packageId] = [
                'photo_id'       => 0,
                'photo_no'       => '',
                'photo_title'    => $name,
                'photo_filename' => '',
                'spec_id'        => 0,
                'spec_name'      => $feeLabel,
                'size'           => '',
                'unit_price'     => $price,
                'quantity'       => 1,
                'subtotal'       => $price,
                'is_package'     => true,
                'is_package_fee' => true,
                'is_covered'     => false,
                'package_id'     => $packageId,
                'package_name'   => $name,
                'list_price'     => 0.0,
                'added_at'       => date('Y-m-d H:i:s'),
            ];
        }

        return $out;
    }
}

if (!function_exists('package_spec_quota_statuses')) {
    /**
     * Per-spec package quota status for a photo, based on current cart.
     * Used by selection UI to show remaining quota before add-to-cart.
     */
    function package_spec_quota_statuses(int $photoId, array $specIds = []): array
    {
        $photoId = (int) $photoId;
        $specIds = array_values(array_unique(array_filter(array_map('intval', $specIds))));
        if ($photoId <= 0 || $specIds === []) {
            return [];
        }

        $photoTypeId = photo_type_id_for($photoId);
        $packages = packages_for_school();
        $byId = [];
        foreach ($packages as $package) {
            $byId[(int) $package['id']] = $package;
        }

        $specPackageMap = spec_package_id_map($specIds);
        $cart = package_stamp_spec_packages(session()->get('cart') ?? []);

        // Build per-package buckets and rule counts once.
        $bucketByPackage = [];
        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $pid = (int) ($item['spec_package_id'] ?? 0);
            if ($pid > 0) {
                $bucketByPackage[$pid][$key] = $item;
            }
        }
        $ruleState = [];
        foreach ($bucketByPackage as $pid => $lines) {
            $rules = package_rules_for_package((int) $pid);
            if ($rules === []) {
                $ruleState[$pid] = ['rules' => [], 'counts' => [], 'slot_counts' => [], 'line_count' => count($lines), 'photo_used_included' => [], 'photo_used_album' => []];
                continue;
            }
            $result = package_classify_lines($lines, $rules);
            $photoUsedIncluded = [];
            $photoUsedAlbum = [];
            foreach (($result['lines'] ?? []) as $line) {
                if (empty($line['is_package'])) {
                    continue;
                }
                $linePhotoId = (int) ($line['photo_id'] ?? 0);
                if ($linePhotoId <= 0) {
                    continue;
                }
                if ((int) ($line['album_slot_id'] ?? 0) > 0) {
                    $photoUsedAlbum[$linePhotoId] = true;
                } elseif ((int) ($line['package_rule_id'] ?? 0) > 0) {
                    $photoUsedIncluded[$linePhotoId] = true;
                }
            }
            $ruleState[$pid] = [
                'rules'               => $rules,
                'counts'              => $result['counts'] ?? [],
                'slot_counts'         => $result['slot_counts'] ?? [],
                'line_count'          => count($lines),
                'photo_used_included' => $photoUsedIncluded,
                'photo_used_album'    => $photoUsedAlbum,
            ];
        }

        $out = [];
        foreach ($specIds as $specId) {
            $packageId = (int) ($specPackageMap[$specId] ?? 0);
            if ($packageId <= 0 || !isset($byId[$packageId])) {
                $out[$specId] = ['state' => 'none'];
                continue;
            }

            $package = $byId[$packageId];
            $packageName = package_display_name($package);
            $rules = package_rules_for_package($packageId);
            if ($rules === []) {
                // No per-spec rules: package quota is total photo count.
                $limit = max(1, (int) ($package['photo_limit'] ?? 1));
                $selectedCount = (int) ($ruleState[$packageId]['line_count'] ?? count($bucketByPackage[$packageId] ?? []));
                $remaining = max(0, $limit - $selectedCount);
                $out[$specId] = [
                    'state'        => $remaining > 0 ? 'available' : 'full',
                    'package_id'   => $packageId,
                    'package_name' => $packageName,
                    'rule_name'    => $packageName,
                    'limit'        => $limit,
                    'selected'     => min($selectedCount, $limit),
                    'remaining'    => $remaining,
                ];
                continue;
            }

            $state = $ruleState[$packageId] ?? ['rules' => $rules, 'counts' => [], 'slot_counts' => [], 'photo_used_included' => [], 'photo_used_album' => []];
            $photoUsedAsIncluded = !empty(($state['photo_used_included'] ?? [])[$photoId]);
            $photoUsedAsAlbum = !empty(($state['photo_used_album'] ?? [])[$photoId]);
            $matched = null;
            foreach ($rules as $rule) {
                $kind = (string) ($rule['kind'] ?? '');
                if ($kind === 'included') {
                    // 同一張相不可同時佔相冊同內含。
                    if ($photoUsedAsAlbum) {
                        continue;
                    }
                    if ((int) ($rule['photo_type_id'] ?? 0) !== $photoTypeId) {
                        continue;
                    }
                    $ruleSpecIds = $rule['spec_ids'] ?? [];
                    if ($ruleSpecIds !== [] && !in_array((int) $specId, array_map('intval', $ruleSpecIds), true)) {
                        continue;
                    }
                    $limit = max(1, (int) ($rule['limit'] ?? 1));
                    $selectedCount = (int) ($state['counts'][(int) $rule['id']] ?? 0);
                    $remaining = max(0, $limit - $selectedCount);
                    $matched = [
                        'state'        => $remaining > 0 ? 'available' : 'full',
                        'package_id'   => $packageId,
                        'package_name' => $packageName,
                        'rule_name'    => (string) ($rule['name'] ?? $packageName),
                        'limit'        => $limit,
                        'selected'     => min($selectedCount, $limit),
                        'remaining'    => $remaining,
                    ];
                    // If this rule still has quota, it's the one takeCell would use.
                    if ($remaining > 0) {
                        break;
                    }
                    // Rule full: keep looking for another matching rule with quota.
                    continue;
                }

                if ($kind !== 'album') {
                    continue;
                }
                foreach ($rule['slots'] ?? [] as $slot) {
                    // 同一張相不可同時佔相冊同內含。
                    if ($photoUsedAsIncluded) {
                        continue;
                    }
                    if ((int) ($slot['photo_type_id'] ?? 0) !== $photoTypeId) {
                        continue;
                    }
                    $slotSpecIds = $slot['spec_ids'] ?? [];
                    if ($slotSpecIds !== [] && !in_array((int) $specId, array_map('intval', $slotSpecIds), true)) {
                        continue;
                    }
                    $limit = max(1, (int) ($slot['limit'] ?? 1));
                    $selectedCount = (int) ($state['slot_counts'][(int) $slot['id']] ?? 0);
                    $remaining = max(0, $limit - $selectedCount);
                    $candidate = [
                        'state'        => $remaining > 0 ? 'available' : 'full',
                        'package_id'   => $packageId,
                        'package_name' => $packageName,
                        'rule_name'    => (string) ($slot['name'] ?? $rule['name'] ?? $packageName),
                        'limit'        => $limit,
                        'selected'     => min($selectedCount, $limit),
                        'remaining'    => $remaining,
                    ];
                    if ($remaining > 0) {
                        $matched = $candidate;
                        break 2;
                    }
                    if ($matched === null) {
                        $matched = $candidate;
                    }
                }
            }

            $out[$specId] = $matched ?? ['state' => 'none', 'package_id' => $packageId, 'package_name' => $packageName];
        }

        return $out;
    }
}

if (!function_exists('package_progress_for_cart')) {
    /**
     * Progress for every package present in the cart.
     * Keys are package ids; items keep their original cart keys.
     */
    function package_progress_for_cart($cart = null, $packages = null, bool $includeEmpty = false): array
    {
        $cart     = package_stamp_spec_packages($cart ?? (session()->get('cart') ?? []));
        $packages = $packages ?? packages_for_school();
        $byId     = [];
        foreach ($packages as $package) {
            $byId[(int) $package['id']] = $package;
        }

        $buckets = [];
        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $packageId = (int) ($item['spec_package_id'] ?? 0);
            if ($packageId <= 0 || !isset($byId[$packageId])) {
                continue;
            }
            $buckets[$packageId][$key] = $item;
        }

        $groups = [];
        $packageIds = $includeEmpty ? array_keys($byId) : array_keys($buckets);
        foreach ($packageIds as $packageId) {
            $package = $byId[$packageId];
            $linesIn = $buckets[$packageId] ?? [];
            $rules = package_rules_for_package((int) $packageId);
            if ($rules !== []) {
                $result = package_classify_lines($linesIn, $rules);
                [$lines, $addons] = package_progress_lines($rules, $result['counts'], $result['slot_counts'], $result['lines']);
                $limit = 0;
                $selectedCount = 0;
                $complete = $lines !== [];
                $started = false;
                foreach ($lines as $line) {
                    $limit += (int) $line['limit'];
                    $selectedCount += min((int) $line['selected'], (int) $line['limit']);
                    if ((int) $line['selected'] > 0) {
                        $started = true;
                    }
                    if (empty($line['complete'])) {
                        $complete = false;
                    }
                }
                if (!$includeEmpty && !$started) {
                    continue;
                }
                $items = [];
                foreach ($result['lines'] as $key => $item) {
                    if (!empty($item['is_package'])) {
                        $items[$key] = $item;
                    }
                }
                $groups[$packageId] = [
                    'id'          => $packageId,
                    'package_id'  => $packageId,
                    'package'     => $package,
                    'title'       => package_display_name($package),
                    'desc'        => package_display_desc($package),
                    'limit'       => max(1, $limit),
                    'price'       => (float) ($package['price'] ?? 0),
                    'selected'    => $selectedCount,
                    'remaining'   => max(0, $limit - $selectedCount),
                    'is_complete' => $complete,
                    'covered'     => $complete ? $selectedCount : 0,
                    'extra'       => 0,
                    'started'     => $started,
                    'blocking'    => $started && !$complete,
                    'items'       => $items,
                    'lines'       => $lines,
                    'addons'      => $addons,
                    'packages'    => $packages,
                ];
                continue;
            }

            $selectedCount = count($linesIn);
            $limit = max(1, (int) ($package['photo_limit'] ?? 1));
            $complete = $selectedCount >= $limit;
            $groups[$packageId] = [
                'id'          => $packageId,
                'package_id'  => $packageId,
                'package'     => $package,
                'title'       => package_display_name($package),
                'desc'        => package_display_desc($package),
                'limit'       => $limit,
                'price'       => (float) ($package['price'] ?? 0),
                'selected'    => $selectedCount,
                'remaining'   => max(0, $limit - $selectedCount),
                'is_complete' => $complete,
                'covered'     => $complete ? min($selectedCount, $limit) : 0,
                'extra'       => $complete ? max(0, $selectedCount - $limit) : 0,
                'started'     => $selectedCount > 0,
                'blocking'    => $selectedCount > 0 && !$complete,
                'items'       => $linesIn,
            ];
        }

        return $groups;
    }
}

if (!function_exists('package_assignment_for_photo')) {
    /**
     * Package assignment for a photo, including packages that are inactive or
     * belong to another school. is_available tells whether the student may use it.
     */
    function package_assignment_for_photo($photoId, $schoolId = null): ?array
    {
        $photoId = (int) $photoId;
        if ($photoId <= 0) {
            return null;
        }

        $model      = new \App\Models\PackageModel();
        $assignment = $model->getAssignmentForPhoto($photoId);
        if (!$assignment || empty($assignment['id'])) {
            $packages = $model->getForSchool($schoolId);
            $selected = selected_package_record($packages);
            $rules    = $selected ? package_rules_for_package((int) $selected['id']) : [];
            if ($rules !== []) {
                $typeId = photo_type_id_for($photoId);
                if (!in_array($typeId, package_photo_type_ids($rules), true)) {
                    return null;
                }
                $selected['is_available'] = true;
                $selected['display_name'] = (string) ($selected['display_name'] ?? $selected['name'] ?? '');
                $selected['display_desc'] = (string) ($selected['display_desc'] ?? $selected['description'] ?? '');

                return $selected;
            }
            if ($packages === []) {
                return null;
            }
            $assignment = $packages[0];
            $assignment['is_available'] = true;
            $assignment['display_name'] = (string) ($assignment['display_name'] ?? $assignment['name'] ?? '');
            $assignment['display_desc'] = (string) ($assignment['display_desc'] ?? $assignment['description'] ?? '');

            return $assignment;
        }

        $assignment['is_available'] = false;
        $assignment['display_name'] = (string) ($assignment['name'] ?? '');
        $assignment['display_desc'] = (string) ($assignment['description'] ?? '');

        foreach ($model->getForSchool($schoolId) as $package) {
            if ((int) $package['id'] === (int) $assignment['id']) {
                $assignment = array_merge($assignment, $package);
                $assignment['is_available'] = true;
                break;
            }
        }

        return $assignment;
    }
}

if (!function_exists('incomplete_package_progress')) {
    /**
     * Packages that were started but have not reached their photo limit.
     */
    function incomplete_package_progress($cart = null, $packages = null): array
    {
        $progress = package_progress_for_cart($cart, $packages, true);
        $blocking = [];

        foreach ($progress as $packageId => $group) {
            if (!empty($group['blocking'])) {
                $blocking[$packageId] = $group;
            }
        }

        return $blocking;
    }
}

if (!function_exists('checkout_block_message')) {
    /**
     * Unified warning shown when a started package is still incomplete.
     */
    function checkout_block_message(array $incomplete): string
    {
        if ($incomplete === []) {
            return '';
        }

        $parts = [];
        foreach ($incomplete as $group) {
            $name = package_display_name($group['package'] ?? [
                'name' => $group['title'] ?? '',
            ]);
            if (!empty($group['lines'])) {
                $bits = [];
                foreach ($group['lines'] as $line) {
                    if (!empty($line['complete'])) {
                        continue;
                    }
                    $bits[] = ($line['name'] ?? '') . ' ' . (int) ($line['selected'] ?? 0) . '/' . (int) ($line['limit'] ?? 0);
                }
                $parts[] = $name . '（' . implode('、', $bits) . '）';
                continue;
            }
            $parts[] = $name . ' ' . t('cart.short', '還差 {count} {unit}', [
                '{count}' => (string) (int) ($group['remaining'] ?? 0),
                '{unit}'  => t('catalog.photos', '張'),
            ]);
        }

        return t('cart.checkout_blocked', '套餐尚未選足：{details}。請再選相片完成套餐，或先從購物車移除這些套餐相片後再結帳。', [
            '{details}' => implode('、', $parts),
        ]);
    }
}

if (!function_exists('recalculate_cart_pricing')) {
    /**
     * Rebuild prices from each spec's package. Specs with no package stay single-price.
     */
    function recalculate_cart_pricing($cart, $packages = null): array
    {
        $cart = is_array($cart) ? $cart : [];
        if ($cart === []) {
            return [];
        }

        $packages = $packages ?? packages_for_school();
        $byId = [];
        foreach ($packages as $package) {
            $byId[(int) $package['id']] = $package;
        }

        $stamped = package_stamp_spec_packages($cart);
        $buckets = [];
        $singles = [];
        $specPrices = [];
        foreach ($stamped as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }
            $packageId = (int) ($item['spec_package_id'] ?? 0);
            if ($packageId > 0 && isset($byId[$packageId])) {
                $buckets[$packageId][$key] = $item;
                continue;
            }

            $list = package_line_list_price($item, $specPrices);
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $item['list_price'] = $list;
            $item['is_package'] = false;
            $item['is_package_fee'] = false;
            $item['is_covered'] = false;
            $item['package_complete'] = false;
            $item['package_id'] = 0;
            $item['package_name'] = '';
            $item['unit_price'] = $list;
            $item['subtotal'] = $list * $qty;
            $singles[$key] = $item;
        }

        $out = $singles;
        foreach ($buckets as $packageId => $lines) {
            $package = $byId[$packageId];
            $rules = package_rules_for_package((int) $packageId);
            $priced = $rules !== []
                ? package_recalculate_by_rules($lines, $package, $rules)
                : package_price_limited_group($lines, $package);
            foreach ($priced as $key => $item) {
                $out[$key] = $item;
            }
        }

        return $out;
    }
}
