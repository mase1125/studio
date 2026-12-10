<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class PhotoTypes extends BaseController
{
    private function requireAdmin()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $types = $db->table('photo_types')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $usage = [];
        foreach ($types as $type) {
            $id = (int) $type['id'];
            $usage[$id] = [
                'photos' => $db->table('photos')->where('photo_type_id', $id)->countAllResults(),
                'items'  => $db->table('package_items')->where('photo_type_id', $id)->countAllResults(),
                'slots'  => $db->tableExists('package_album_slots')
                    ? $db->table('package_album_slots')->where('photo_type_id', $id)->countAllResults()
                    : 0,
            ];
        }

        return view('admin/photo_types/index', [
            'page_title' => '相片分類管理',
            'types'      => $types,
            'usage'      => $usage,
        ]);
    }

    public function save()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $name = trim((string) ($this->request->getPost('name') ?? ''));

        if ($name === '') {
            return redirect()->back()->with('error', '請填寫分類名稱')->withInput();
        }

        $data = [
            'name'       => mb_substr($name, 0, 100),
            'name_en'    => mb_substr(trim((string) ($this->request->getPost('name_en') ?? '')), 0, 100) ?: null,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($id > 0) {
            $exists = $db->table('photo_types')->where('id', $id)->countAllResults() > 0;
            if (!$exists) {
                return redirect()->back()->with('error', '相片分類不存在');
            }
            $db->table('photo_types')->where('id', $id)->update($data);
            $message = '相片分類已更新';
        } else {
            $db->table('photo_types')->insert($data);
            $message = '相片分類已新增';
        }

        return redirect()->to('/admin/photo-types')->with('success', $message);
    }

    public function toggle($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $type = $db->table('photo_types')->where('id', (int) $id)->get()->getRowArray();
        if (!$type) {
            return redirect()->to('/admin/photo-types')->with('error', '相片分類不存在');
        }

        $db->table('photo_types')->where('id', (int) $id)->update([
            'is_active' => (int) $type['is_active'] ? 0 : 1,
        ]);

        return redirect()->to('/admin/photo-types')->with('success', '相片分類狀態已更新');
    }

    public function delete($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $id = (int) $id;
        $type = $db->table('photo_types')->where('id', $id)->get()->getRowArray();
        if (!$type) {
            return redirect()->to('/admin/photo-types')->with('error', '相片分類不存在');
        }

        $usedByPhotos = $db->table('photos')->where('photo_type_id', $id)->countAllResults();
        $usedByItems  = $db->table('package_items')->where('photo_type_id', $id)->countAllResults();
        $usedBySlots  = $db->tableExists('package_album_slots')
            ? $db->table('package_album_slots')->where('photo_type_id', $id)->countAllResults()
            : 0;

        if ($usedByPhotos + $usedByItems + $usedBySlots > 0) {
            return redirect()->to('/admin/photo-types')->with(
                'error',
                '此分類仍有相片或套餐項目使用，不能刪除；如不再使用，請改為「停用」。'
            );
        }

        $db->table('photo_types')->where('id', $id)->delete();

        return redirect()->to('/admin/photo-types')->with('success', '相片分類已刪除');
    }
}
