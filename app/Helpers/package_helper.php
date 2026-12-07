<?php

/**
 * Package helpers shared by controllers and front-end views.
 *
 * A photo belongs to at most one package. Students never choose a package:
 * adding a package photo applies its package automatically. The package price
 * is charged only when the selected photos reach the package photo limit.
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

        $model     = new \App\Models\PackageModel();
        $packageId = $model->getPhotoPackageId($photoId);
        if (!$packageId) {
            return null;
        }

        foreach ($model->getForSchool($schoolId) as $package) {
            if ((int) $package['id'] === $packageId) {
                return $package;
            }
        }

        return null;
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

if (!function_exists('package_progress_for_cart')) {
    /**
     * Progress for every package present in the cart.
     * Keys are package ids; items keep their original cart keys.
     */
    function package_progress_for_cart($cart = null, $packages = null, bool $includeEmpty = false): array
    {
        $cart     = $cart ?? (session()->get('cart') ?? []);
        $packages = $packages ?? packages_for_school();

        $byId   = [];
        $groups = [];
        foreach ($packages as $package) {
            $packageId = (int) $package['id'];
            $byId[$packageId] = $package;

            if (!$includeEmpty) {
                continue;
            }

            $groups[$packageId] = [
                'id'          => $packageId,
                'package_id'  => $packageId,
                'package'     => $package,
                'title'       => package_display_name($package),
                'desc'        => package_display_desc($package),
                'limit'       => max(1, (int) $package['photo_limit']),
                'price'       => (float) $package['price'],
                'selected'    => 0,
                'remaining'   => max(1, (int) $package['photo_limit']),
                'is_complete' => false,
                'covered'     => 0,
                'extra'       => 0,
                'started'     => false,
                'blocking'    => false,
                'items'       => [],
            ];
        }

        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                continue;
            }

            $packageId = (int) ($item['package_id'] ?? 0);
            if (!$packageId || !isset($byId[$packageId])) {
                continue;
            }

            if (!isset($groups[$packageId])) {
                $package = $byId[$packageId];
                $groups[$packageId] = [
                    'id'          => $packageId,
                    'package_id'  => $packageId,
                    'package'     => $package,
                    'title'       => package_display_name($package),
                    'desc'        => package_display_desc($package),
                    'limit'       => max(1, (int) $package['photo_limit']),
                    'price'       => (float) $package['price'],
                    'selected'    => 0,
                    'remaining'   => max(1, (int) $package['photo_limit']),
                    'is_complete' => false,
                    'covered'     => 0,
                    'extra'       => 0,
                    'started'     => false,
                    'blocking'    => false,
                    'items'       => [],
                ];
            }

            $groups[$packageId]['selected']++;
            $groups[$packageId]['items'][$key] = $item;
        }

        foreach ($groups as &$group) {
            $group['remaining']   = max(0, $group['limit'] - $group['selected']);
            $group['is_complete'] = $group['selected'] >= $group['limit'];
            $group['started']     = $group['selected'] > 0;
            // 已開始但未達標的套餐會阻止結帳，未開始的套餐不影響加購。
            $group['blocking']    = $group['started'] && !$group['is_complete'];
            // 未達標沒有套餐價，因此沒有任何張數是被套餐價涵蓋的。
            $group['covered']     = $group['is_complete'] ? min($group['selected'], $group['limit']) : 0;
            $group['extra']       = $group['is_complete'] ? max(0, $group['selected'] - $group['limit']) : 0;
        }
        unset($group);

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
            return null;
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
            $parts[] = package_display_name($group['package'] ?? [
                'name' => $group['title'] ?? '',
            ]) . ' ' . t('cart.short', '還差 {count} {unit}', [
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
     * Rebuild effective prices and package fee rows from the current cart.
     * Incomplete packages are charged per photo; complete packages apply their
     * flat price to the first N photos and charge any extra photos per photo.
     */
    function recalculate_cart_pricing($cart, $packages = null): array
    {
        $cart = is_array($cart) ? $cart : [];
        if ($cart === []) {
            return [];
        }

        $progress = package_progress_for_cart($cart, $packages);

        // Fee rows are generated, never stored as source data.
        foreach ($cart as $key => $item) {
            if (!empty($item['is_package_fee'])) {
                unset($cart[$key]);
            }
        }

        $seen       = [];
        $specPrices = [];
        $db         = null;

        foreach ($cart as $key => $item) {
            $packageId = (int) ($item['package_id'] ?? 0);
            $isPackage = !empty($item['is_package'])
                && $packageId > 0
                && isset($progress[$packageId]);

            $listPrice = $item['list_price'] ?? null;
            if ($listPrice === null) {
                $specId = (int) ($item['spec_id'] ?? 0);
                if ($specId && isset($specPrices[$specId])) {
                    $listPrice = $specPrices[$specId];
                } elseif ($specId) {
                    $db        = $db ?? \Config\Database::connect();
                    $row       = $db->table('product_specs')
                                    ->select('price')
                                    ->where('id', $specId)
                                    ->get()
                                    ->getRowArray();
                    $listPrice = $row ? (float) $row['price'] : (float) ($item['unit_price'] ?? 0);
                    $specPrices[$specId] = $listPrice;
                } else {
                    $listPrice = (float) ($item['unit_price'] ?? 0);
                }
            }

            $listPrice = (float) $listPrice;
            $quantity  = max(1, (int) ($item['quantity'] ?? 1));
            $item['list_price'] = $listPrice;

            if ($isPackage) {
                $quantity = 1;
                $index    = $seen[$packageId] ?? 0;
                $complete = !empty($progress[$packageId]['is_complete']);
                // 套餐未達標時沒有套餐價，所有相片按單張計價；
                // 達標後只有前 N 張由套餐價涵蓋，超出部分按單張計價。
                $covered  = $complete && $index < $progress[$packageId]['limit'];
                $seen[$packageId] = $index + 1;

                $item['is_covered']      = $covered;
                $item['package_complete'] = $complete;
                $item['quantity']        = 1;
                $item['unit_price']      = $covered ? 0.0 : $listPrice;
                $item['subtotal']        = $item['unit_price'];
            } else {
                $item['is_covered'] = false;
                $item['unit_price'] = $listPrice;
                $item['subtotal']   = $listPrice * $quantity;
            }

            $cart[$key] = $item;
        }

        $feeLabel = function_exists('t')
            ? t('cart.package_fee', '套餐價格')
            : '套餐價格';

        foreach ($progress as $packageId => $group) {
            if (!$group['is_complete'] || $group['price'] <= 0) {
                continue;
            }

            $cart['fee_' . $packageId] = [
                'photo_id'       => 0,
                'photo_no'       => '',
                'photo_title'    => $group['title'],
                'photo_filename' => '',
                'spec_id'        => 0,
                'spec_name'      => $feeLabel,
                'size'           => '',
                'unit_price'     => $group['price'],
                'quantity'       => 1,
                'subtotal'       => $group['price'],
                'is_package'     => true,
                'is_package_fee' => true,
                'is_covered'     => false,
                'package_id'     => (int) $packageId,
                'package_name'   => $group['title'],
                'list_price'     => 0.0,
                'added_at'       => date('Y-m-d H:i:s'),
            ];
        }

        return $cart;
    }
}
