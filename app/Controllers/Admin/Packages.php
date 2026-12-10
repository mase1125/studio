<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PackageModel;
use App\Models\SchoolModel;

class Packages extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $model = new PackageModel();

        $filters = [
            'search'    => trim((string) ($this->request->getGet('search') ?? '')),
            'school_id' => (string) ($this->request->getGet('school_id') ?? ''),
            'status'    => (string) ($this->request->getGet('status') ?? ''),
        ];

        $schoolModel = new SchoolModel();
        $schools = $schoolModel->select('id, name, code')
                               ->orderBy('name', 'ASC')
                               ->findAll();

        $packages = $model->getAdminList($filters, 20);
        $db = \Config\Database::connect();
        $summaries = [];
        foreach ($packages as $package) {
            $bits = [];
            foreach (package_rules_for_package((int) $package['id']) as $rule) {
                if (($rule['kind'] ?? '') === 'addon') {
                    continue;
                }
                if (($rule['kind'] ?? '') === 'album') {
                    foreach ($rule['slots'] ?? [] as $slot) {
                        $bits[] = (int) $slot['limit'] . ' ' . $slot['name'];
                    }
                    continue;
                }
                $bits[] = (int) $rule['limit'] . ' ' . $rule['name'];
            }
            $summaries[(int) $package['id']] = implode('、', $bits);
        }

        $data = [
            'page_title'    => '套餐管理',
            'packages'      => $packages,
            'pager'         => $model->pager,
            'filters'       => $filters,
            'schools'       => $schools,
            'item_summaries'=> $summaries,
            'photo_types'   => $db->tableExists('photo_types')
                ? $db->table('photo_types')->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray()
                : [],
            'specs'         => $db->table('product_specs ps')->select('ps.id, ps.name, ps.size, ps.price, ps.school_id, ps.package_id, pk.name AS package_name')->join('packages pk', 'pk.id = ps.package_id', 'left')->where('ps.is_active', 1)->orderBy('ps.school_id', 'ASC')->orderBy('ps.name', 'ASC')->get()->getResultArray(),
        ];

        return view('admin/packages/index', $data);
    }

    /**
     * AJAX: package details for editing.
     */
    public function get($id)
    {
        if (!session()->get('is_admin')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => '沒有權限']);
        }

        $model = new PackageModel();
        $package = $model->findForAdmin((int) $id);

        if (!$package) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => '套餐不存在']);
        }

        $items = [];
        foreach (package_rules_for_package((int) $id) as $rule) {
            $slots = [];
            foreach ($rule['slots'] ?? [] as $slot) {
                $slots[] = [
                    'name'          => (string) ($slot['name'] ?? ''),
                    'photo_type_id' => (int) ($slot['photo_type_id'] ?? 0),
                    'spec_id'       => (int) (($slot['spec_ids'][0] ?? 0)),
                    'limit'         => (int) ($slot['limit'] ?? 1),
                ];
            }
            $items[] = [
                'kind'          => (string) ($rule['kind'] ?? 'included'),
                'name'          => (string) ($rule['name'] ?? ''),
                'photo_type_id' => (int) ($rule['photo_type_id'] ?? 0),
                'spec_ids'      => array_map('intval', $rule['spec_ids'] ?? []),
                'limit'         => (int) ($rule['limit'] ?? 1),
                'slots'         => $slots,
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => [
                'package' => $package,
                'items'   => $items,
            ],
        ]);
    }

    /**
     * Create or update package settings. Photo membership is set on each photo's edit page.
     */
    public function save()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $id = (int) ($this->request->getPost('id') ?? 0);
        $name = trim((string) ($this->request->getPost('name') ?? ''));

        if ($name === '') {
            return redirect()->back()->with('error', '請填寫套餐名稱')->withInput();
        }

        $schoolInput = $this->request->getPost('school_ids');
        if (!is_array($schoolInput)) {
            $singleSchool = $this->request->getPost('school_id');
            $schoolInput = ($singleSchool === null) ? [] : [$singleSchool];
        }
        $schoolIds = [];
        $globalAll = false;
        foreach ($schoolInput as $sid) {
            $sid = trim((string) $sid);
            if ($sid === 'global' || $sid === '0') {
                $globalAll = true;
                continue;
            }
            if (ctype_digit($sid) && (int) $sid > 0) {
                $schoolIds[(int) $sid] = (int) $sid;
            }
        }
        if ($globalAll || $schoolIds === []) {
            $schoolIds = [0];
            $primarySchoolId = null;
        } else {
            $schoolIds = array_values($schoolIds);
            $primarySchoolId = (int) $schoolIds[0];
        }

        $includedLimit = 1;
        if ($this->request->getPost('items_present') !== null) {
            $includedLimit = 0;
            foreach ((array) ($this->request->getPost('items') ?? []) as $row) {
                if (!is_array($row) || ($row['kind'] ?? '') !== 'included') {
                    continue;
                }
                if (trim((string) ($row['name'] ?? '')) === '' || (int) ($row['photo_type_id'] ?? 0) <= 0) {
                    continue;
                }
                $includedLimit += max(1, (int) ($row['limit_count'] ?? 1));
            }
            $includedLimit = max(1, $includedLimit);
        }
        $data = [
            'school_id'      => $primarySchoolId,
            'name'           => $name,
            'name_en'        => trim((string) ($this->request->getPost('name_en') ?? '')),
            'description'    => mb_substr(trim((string) ($this->request->getPost('description') ?? '')), 0, 255),
            'description_en' => mb_substr(trim((string) ($this->request->getPost('description_en') ?? '')), 0, 255),
            'photo_limit'    => $includedLimit,
            'price'          => max(0, (float) ($this->request->getPost('price') ?? 0)),
            'sort_order'     => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $itemsPosted = $this->request->getPost('items_present') !== null;
        $postedItems = $this->request->getPost('items') ?? [];
        if ($itemsPosted) {
            $conflicts = $this->findSpecPackageConflicts($id, $postedItems);
            if ($conflicts !== []) {
                return redirect()->back()->with(
                    'error',
                    '套餐未有儲存。以下規格已屬其他套餐，不能在這裡勾選：' . implode('、', $conflicts)
                    . '。請先在該套餐的套餐管理取消勾選這些規格（取消後會變回單張計價），再回來勾選。'
                )->withInput();
            }
        }

        $model = new PackageModel();
        $isNew = ($id <= 0);
        if ($id > 0) {
            if (!$model->update($id, $data)) {
                return redirect()->back()->with('error', '套餐儲存失敗：' . implode(' ', $model->errors()))->withInput();
            }
        } else {
            $id = (int) $model->insert($data);
        }

        if (!$id) {
            return redirect()->back()->with('error', '套餐儲存失敗：' . implode(' ', $model->errors()))->withInput();
        }

        if ($itemsPosted) {
            $this->replacePackageItems($id, $postedItems);
        }

        // 適用學校（package_schools）：0 = 全校通用
        $model->syncSchools((int) $id, $schoolIds);

        return redirect()->to('/admin/packages')->with('success', $isNew ? '套餐已新增' : '套餐已更新');
    }

    /**
     * Replace a package's type/spec lines. Returns the included photo count.
     */
    protected function replacePackageItems(int $packageId, $posted): int
    {
        $rows = is_array($posted) ? $posted : [];
        $db = \Config\Database::connect();
        $syncMembership = $packageId > 0 && $db->fieldExists('package_id', 'product_specs');
        $db->transStart();

        $oldIds = array_map('intval', array_column(
            $db->table('package_items')->select('id')->where('package_id', $packageId)->get()->getResultArray(),
            'id'
        ));
        if ($oldIds !== []) {
            $slotIds = array_map('intval', array_column(
                $db->table('package_album_slots')->select('id')->whereIn('package_item_id', $oldIds)->get()->getResultArray(),
                'id'
            ));
            if ($slotIds !== []) {
                $db->table('package_album_slot_specs')->whereIn('slot_id', $slotIds)->delete();
                $db->table('package_album_slots')->whereIn('id', $slotIds)->delete();
            }
            $db->table('package_item_specs')->whereIn('package_item_id', $oldIds)->delete();
            if ($db->tableExists('package_item_discounts')) {
                $db->table('package_item_discounts')->whereIn('package_item_id', $oldIds)->delete();
            }
            $db->table('package_items')->where('package_id', $packageId)->delete();
        }

        $included = 0;
        $sort = 1;
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            $kind = (string) ($row['kind'] ?? 'included');
            if (!in_array($kind, ['included', 'addon', 'album'], true)) {
                $kind = 'included';
            }
            $typeId = (int) ($row['photo_type_id'] ?? 0);
            $limit = max(1, (int) ($row['limit_count'] ?? 1));
            // 相冊項目本身可以沒有相片分類（0），分類由 slot 決定；
            // 其他種類仍必須指定相片分類。
            if ($name === '' || ($kind !== 'album' && $typeId <= 0)) {
                continue;
            }
            if ($kind === 'included') {
                $included += $limit;
            }

            $db->table('package_items')->insert([
                'package_id'    => $packageId,
                'photo_type_id' => $typeId,
                'kind'          => $kind,
                'name'          => mb_substr($name, 0, 150),
                'price'         => 0,
                'limit_count'   => $kind === 'album' ? 1 : $limit,
                'allow_repeat'  => 0,
                'sort_order'    => $sort++,
                'is_active'     => 1,
            ]);
            $itemId = (int) $db->insertID();
            if ($kind === 'album') {
                $slotSort = 1;
                foreach ((array) ($row['slots'] ?? []) as $slot) {
                    if (!is_array($slot)) {
                        continue;
                    }
                    $slotName = trim((string) ($slot['name'] ?? ''));
                    $slotType = (int) ($slot['photo_type_id'] ?? 0);
                    $slotLimit = max(1, (int) ($slot['limit_count'] ?? 1));
                    $slotSpec = (int) ($slot['spec_id'] ?? 0);
                    if ($slotName === '' || $slotType <= 0) {
                        continue;
                    }
                    $db->table('package_album_slots')->insert([
                        'package_item_id' => $itemId,
                        'photo_type_id'   => $slotType,
                        'name'            => mb_substr($slotName, 0, 150),
                        'limit_count'     => $slotLimit,
                        'sort_order'      => $slotSort++,
                    ]);
                    $slotId = (int) $db->insertID();
                    if ($slotSpec > 0) {
                        $db->table('package_album_slot_specs')->insert([
                            'slot_id'    => $slotId,
                            'spec_id'    => $slotSpec,
                            'sort_order' => 0,
                        ]);
                    }
                }
                continue;
            }

            foreach ((array) ($row['spec_ids'] ?? []) as $specId) {
                $specId = (int) $specId;
                if ($specId <= 0) {
                    continue;
                }
                $db->table('package_item_specs')->insert([
                    'package_item_id' => $itemId,
                    'spec_id'         => $specId,
                    'sort_order'      => 0,
                ]);
            }
        }

        if ($syncMembership) {
            $this->syncSpecMembership($db, $packageId);
        }

        $db->transComplete();

        return $included;
    }

    /**
     * Collect spec ids ticked on rows that replacePackageItems() will actually store.
     *
     * @return array<int, int> spec id => spec id
     */
    protected function postedSpecIds($posted): array
    {
        $ids = [];
        foreach (is_array($posted) ? $posted : [] as $row) {
            if (!is_array($row)) {
                continue;
            }
            if (trim((string) ($row['name'] ?? '')) === '') {
                continue;
            }
            $kind = (string) ($row['kind'] ?? 'included');
            if ($kind !== 'album' && (int) ($row['photo_type_id'] ?? 0) <= 0) {
                continue;
            }
            if ($kind === 'album') {
                foreach ((array) ($row['slots'] ?? []) as $slot) {
                    if (!is_array($slot)) {
                        continue;
                    }
                    if (trim((string) ($slot['name'] ?? '')) === '' || (int) ($slot['photo_type_id'] ?? 0) <= 0) {
                        continue;
                    }
                    $specId = (int) ($slot['spec_id'] ?? 0);
                    if ($specId > 0) {
                        $ids[$specId] = $specId;
                    }
                }
                continue;
            }
            foreach ((array) ($row['spec_ids'] ?? []) as $specId) {
                $specId = (int) $specId;
                if ($specId > 0) {
                    $ids[$specId] = $specId;
                }
            }
        }

        return $ids;
    }

    /**
     * Specs ticked on this package that already belong to a different package.
     * $packageId is 0 for a new package, so any owned spec is a conflict.
     *
     * @return list<string> labels such as 「數碼檔案（#129，已屬 攝影套餐A）」
     */
    protected function findSpecPackageConflicts(int $packageId, $posted): array
    {
        $ids = $this->postedSpecIds($posted);
        $db = \Config\Database::connect();
        if ($ids === [] || !$db->fieldExists('package_id', 'product_specs')) {
            return [];
        }

        $rows = $db->table('product_specs ps')
            ->select('ps.id, ps.name, ps.package_id, pk.name AS package_name')
            ->join('packages pk', 'pk.id = ps.package_id', 'left')
            ->whereIn('ps.id', array_values($ids))
            ->where('ps.package_id >', 0)
            ->get()
            ->getResultArray();

        $conflicts = [];
        foreach ($rows as $row) {
            $owner = (int) $row['package_id'];
            if ($packageId > 0 && $owner === $packageId) {
                continue;
            }
            $ownerName = trim((string) ($row['package_name'] ?? ''));
            $conflicts[] = trim((string) $row['name']) . '（#' . (int) $row['id'] . '，已屬 '
                . ($ownerName !== '' ? $ownerName : '套餐 #' . $owner) . '）';
        }

        return $conflicts;
    }

    /**
     * Spec ids currently linked to this package's rows or album slots.
     *
     * @return array<int, int>
     */
    protected function linkedSpecIds($db, int $packageId): array
    {
        $ids = [];
        $itemIds = array_map('intval', array_column(
            $db->table('package_items')->select('id')->where('package_id', $packageId)->get()->getResultArray(),
            'id'
        ));
        if ($itemIds === []) {
            return $ids;
        }

        foreach ($db->table('package_item_specs')->select('spec_id')->whereIn('package_item_id', $itemIds)->get()->getResultArray() as $row) {
            $ids[(int) $row['spec_id']] = (int) $row['spec_id'];
        }

        if ($db->tableExists('package_album_slot_specs')) {
            $slotIds = array_map('intval', array_column(
                $db->table('package_album_slots')->select('id')->whereIn('package_item_id', $itemIds)->get()->getResultArray(),
                'id'
            ));
            if ($slotIds !== []) {
                foreach ($db->table('package_album_slot_specs')->select('spec_id')->whereIn('slot_id', $slotIds)->get()->getResultArray() as $row) {
                    $ids[(int) $row['spec_id']] = (int) $row['spec_id'];
                }
            }
        }

        return $ids;
    }

    /**
     * Keep product_specs.package_id in step with what is ticked on this package (套餐管理 is the only editor).
     * - Ticked specs with no package are claimed by this package.
     * - Specs owned by this package that are no longer ticked anywhere on it go back to 單張計價 (NULL).
     * - Specs owned by another package are never changed here (conflicts are refused before saving).
     */
    protected function syncSpecMembership($db, int $packageId): void
    {
        $linked = $this->linkedSpecIds($db, $packageId);

        if ($linked !== []) {
            $db->table('product_specs')
                ->whereIn('id', array_values($linked))
                ->groupStart()
                    ->where('package_id', null)
                    ->orWhere('package_id', 0)
                ->groupEnd()
                ->update(['package_id' => $packageId]);
        }

        $release = $db->table('product_specs')->where('package_id', $packageId);
        if ($linked !== []) {
            $release->whereNotIn('id', array_values($linked));
        }
        $release->update(['package_id' => null]);
    }

    public function delete($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $model = new PackageModel();
        $this->replacePackageItems((int) $id, []);
        if (!$model->deletePackage((int) $id)) {
            return redirect()->to('/admin/packages')->with('error', '套餐刪除失敗');
        }

        return redirect()->to('/admin/packages')->with('success', '套餐已刪除');
    }

    public function toggle($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $model = new PackageModel();
        $package = $model->find((int) $id);
        if (!$package) {
            return redirect()->to('/admin/packages')->with('error', '套餐不存在');
        }

        $model->update((int) $id, ['is_active' => (int) ($package['is_active'] ?? 0) ? 0 : 1]);

        return redirect()->to('/admin/packages')->with('success', '套餐狀態已更新');
    }
}
