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

        $photoCounts = [];
        $countRows = \Config\Database::connect()
                     ->table('package_photos')
                     ->select('package_id, COUNT(*) AS photo_count')
                     ->groupBy('package_id')
                     ->get()
                     ->getResultArray();
        foreach ($countRows as $row) {
            $photoCounts[(int) $row['package_id']] = (int) $row['photo_count'];
        }

        $data = [
            'page_title'   => '套餐管理',
            'packages'     => $model->getAdminList($filters, 20),
            'pager'        => $model->pager,
            'filters'      => $filters,
            'schools'      => $schools,
            'photo_counts' => $photoCounts,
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

        return $this->response->setJSON([
            'success' => true,
            'data'    => [
                'package' => $package,
                'photos'  => $model->getPreviewPhotos((int) $id),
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
        $photoLimit = (int) ($this->request->getPost('photo_limit') ?? 0);

        if ($name === '') {
            return redirect()->back()->with('error', '請填寫套餐名稱')->withInput();
        }
        if ($photoLimit < 1) {
            return redirect()->back()->with('error', '套餐張數必須至少為 1')->withInput();
        }

        $schoolId = trim((string) ($this->request->getPost('school_id') ?? ''));
        $data = [
            'school_id'      => ($schoolId === '' || $schoolId === 'global') ? null : (int) $schoolId,
            'name'           => $name,
            'name_en'        => trim((string) ($this->request->getPost('name_en') ?? '')),
            'description'    => trim((string) ($this->request->getPost('description') ?? '')),
            'description_en' => trim((string) ($this->request->getPost('description_en') ?? '')),
            'photo_limit'    => $photoLimit,
            'price'          => max(0, (float) ($this->request->getPost('price') ?? 0)),
            'sort_order'     => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $model = new PackageModel();
        $isNew = ($id <= 0);
        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $id = (int) $model->insert($data);
        }

        if (!$id) {
            return redirect()->back()->with('error', '套餐儲存失敗')->withInput();
        }

        return redirect()->to('/admin/packages')->with('success', $isNew ? '套餐已新增' : '套餐已更新');
    }

    public function delete($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $model = new PackageModel();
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
