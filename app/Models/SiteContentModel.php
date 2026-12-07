<?php

namespace App\Models;

class SiteContentModel extends BaseModel
{
    protected $table = 'site_contents';
    protected $primaryKey = 'id';
    protected $allowedFields = ['page', 'section', 'key', 'value', 'sort_order', 'is_active'];
    protected $useTimestamps = false;

    public function getContent($page, $section = null)
    {
        $this->where('page', $page)->where('is_active', 1);
        if ($section) {
            $this->where('section', $section);
        }
        return $this->orderBy('sort_order', 'ASC')->findAll();
    }

    public function getValue($page, $section, $key)
    {
        $result = $this->where('page', $page)
                       ->where('section', $section)
                       ->where('key', $key)
                       ->first();
        return $result ? $result['value'] : null;
    }

    public function getSectionData($page, $section)
    {
        $results = $this->where('page', $page)
                        ->where('section', $section)
                        ->where('is_active', 1)
                        ->orderBy('sort_order', 'ASC')
                        ->findAll();
        
        $data = [];
        foreach ($results as $row) {
            $data[$row['key']] = $row['value'];
        }
        return $data;
    }

    public function getSectionList($page, $section, $prefix = '')
    {
        $results = $this->where('page', $page)
                        ->where('section', $section)
                        ->where('is_active', 1)
                        ->orderBy('sort_order', 'ASC')
                        ->findAll();
        
        $items = [];
        foreach ($results as $row) {
            if (strpos($row['key'], $prefix) === 0) {
                $parts = explode('_', $row['key']);
                $index = $parts[1] ?? 0;
                $field = $parts[2] ?? '';
                
                if (!isset($items[$index])) {
                    $items[$index] = [];
                }
                $items[$index][$field] = $row['value'];
            }
        }
        return $items;
    }

    public function updateContent($page, $section, $data)
    {
        foreach ($data as $key => $value) {
            $existing = $this->where('page', $page)
                            ->where('section', $section)
                            ->where('key', $key)
                            ->first();
            if ($existing) {
                $this->update($existing['id'], ['value' => $value]);
            } else {
                $this->insert([
                    'page' => $page,
                    'section' => $section,
                    'key' => $key,
                    'value' => $value
                ]);
            }
        }
        return true;
    }

    public function addListItem($page, $section, $items)
    {
        $maxSort = $this->where('page', $page)
                        ->where('section', $section)
                        ->selectMax('sort_order')
                        ->first()['sort_order'] ?? 0;
        
        foreach ($items as $key => $value) {
            $this->insert([
                'page' => $page,
                'section' => $section,
                'key' => $key,
                'value' => $value,
                'sort_order' => $maxSort + 1
            ]);
        }
        return true;
    }

    public function deleteListItem($page, $section, $prefix)
    {
        return $this->where('page', $page)
                    ->where('section', $section)
                    ->like('key', $prefix)
                    ->delete();
    }
}