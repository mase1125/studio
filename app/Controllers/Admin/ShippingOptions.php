<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ShippingOptions extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $db = \Config\Database::connect();
        $options = $db->table('shipping_options so')
            ->select('so.*, sc.name AS school_name')
            ->join('schools sc', 'sc.id = so.school_id', 'left')
            ->orderBy('so.sort_order', 'ASC')
            ->orderBy('so.id', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/shipping/index', [
            'page_title' => '郵寄選項',
            'options'    => $options,
            'schools'    => (new \App\Models\SchoolModel())->getOptions(),
        ]);
    }

    public function save()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $id = (int) ($this->request->getPost('id') ?? 0);
        $name = trim((string) $this->request->getPost('name'));
        $price = $this->request->getPost('price');
        $sortOrder = (int) ($this->request->getPost('sort_order') ?? 0);
        $schoolId = (int) ($this->request->getPost('school_id') ?? 0);
        $isActive = $this->request->getPost('is_active') ? 1 : 0;

        if ($name === '' || mb_strlen($name) > 80) {
            return redirect()->back()->with('error', '請輸入郵寄選項名稱（最多 80 字）');
        }
        if ($price === null || $price === '' || !is_numeric($price) || (float) $price < 0) {
            return redirect()->back()->with('error', '運費必須是 0 或以上的數字');
        }

        $db = \Config\Database::connect();
        if ($schoolId > 0 && !$db->table('schools')->where('id', $schoolId)->countAllResults()) {
            return redirect()->back()->with('error', '所選學校不存在');
        }

        $data = [
            'name'       => $name,
            'price'      => number_format((float) $price, 2, '.', ''),
            'school_id'  => $schoolId > 0 ? $schoolId : null,
            'sort_order' => $sortOrder,
            'is_active'  => $isActive,
        ];

        if ($id > 0) {
            $existing = $db->table('shipping_options')->where('id', $id)->get()->getRowArray();
            if (!$existing) {
                return redirect()->back()->with('error', '郵寄選項不存在');
            }
            $db->table('shipping_options')->where('id', $id)->update($data);
            $this->refreshSpecsForOption($id);
            return redirect()->to('/admin/shipping-options')->with('success', '郵寄選項已更新');
        }

        $data['is_active'] = 1;
        $db->table('shipping_options')->insert($data);
        return redirect()->to('/admin/shipping-options')->with('success', '已新增郵寄選項');
    }

    public function delete($id)
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/admin/login')->with('error', '請先登入管理後台');
        }

        $id = (int) $id;
        $db = \Config\Database::connect();
        $option = $db->table('shipping_options')->where('id', $id)->get()->getRowArray();
        if (!$option) {
            return redirect()->back()->with('error', '郵寄選項不存在');
        }

        if ($db->table('orders')->where('shipping_option_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', '已有訂單使用此選項，請改為停用');
        }

        $specIds = array_column(
            $db->table('product_spec_shipping')->select('spec_id')->where('shipping_option_id', $id)->get()->getResultArray(),
            'spec_id'
        );
        $db->table('product_spec_shipping')->where('shipping_option_id', $id)->delete();
        $db->table('shipping_options')->where('id', $id)->delete();
        $this->refreshAllowShipping($specIds);

        return redirect()->to('/admin/shipping-options')->with('success', '已刪除郵寄選項');
    }

    /**
     * A spec stays shippable only while it belongs to a package and still has an active option.
     */
    private function refreshSpecsForOption(int $optionId): void
    {
        $specIds = array_column(
            \Config\Database::connect()->table('product_spec_shipping')->select('spec_id')->where('shipping_option_id', $optionId)->get()->getResultArray(),
            'spec_id'
        );
        $this->refreshAllowShipping($specIds);
    }

    private function refreshAllowShipping(array $specIds): void
    {
        $specIds = array_values(array_unique(array_filter(array_map('intval', $specIds))));
        if ($specIds === []) {
            return;
        }

        $db = \Config\Database::connect();
        foreach ($specIds as $specId) {
            $spec = $db->table('product_specs')->select('id, package_id')->where('id', $specId)->get()->getRowArray();
            if (!$spec) {
                continue;
            }
            $activeLinks = $db->table('product_spec_shipping pss')
                ->join('shipping_options so', 'so.id = pss.shipping_option_id')
                ->where('pss.spec_id', $specId)
                ->where('so.is_active', 1)
                ->countAllResults();
            $allow = ((int) ($spec['package_id'] ?? 0) > 0 && $activeLinks > 0) ? 1 : 0;
            $db->table('product_specs')->where('id', $specId)->update(['allow_shipping' => $allow]);
        }
    }
}
