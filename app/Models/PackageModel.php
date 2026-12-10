<?php

namespace App\Models;

/**
 * Multi-package catalogue.
 *
 * A package is either global (school_id = NULL) or belongs to one school.
 * Its photo count and price are configured by the administrator, so no
 * hard-coded 1-10 limit is applied to the package size.
 */
class PackageModel extends BaseModel
{
    protected $table = 'packages';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'school_id',
        'name',
        'name_en',
        'description',
        'description_en',
        'photo_limit',
        'price',
        'sort_order',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[1]|max_length[100]',
        'name_en'     => 'permit_empty|max_length[100]',
        'description' => 'permit_empty|max_length[255]',
        'description_en' => 'permit_empty|max_length[255]',
        'photo_limit' => 'required|integer|greater_than_equal_to[1]',
        'price'       => 'required|numeric|greater_than_equal_to[0]',
        'sort_order'  => 'permit_empty|integer',
        'is_active'   => 'permit_empty|in_list[0,1]',
        'school_id'   => 'permit_empty|integer',
    ];

    /**
     * Active packages visible to a school.
     *
     * Applicability is stored in package_schools. A mapping with school_id = 0
     * means "all schools". Packages without any mapping are not shown.
     */
    public function getForSchool($schoolId = null): array
    {
        $schoolId = ($schoolId === null) ? 0 : (int) $schoolId;

        $builder = $this->builder();
        $builder->where('packages.is_active', 1)
                ->where(new \CodeIgniter\Database\RawSql(
                    'EXISTS (SELECT 1 FROM package_schools ps WHERE ps.package_id = packages.id AND ps.school_id IN (0, ' . $schoolId . '))'
                ));

        $rows = $builder->orderBy('packages.sort_order', 'ASC')
                        ->orderBy('packages.id', 'ASC')
                        ->get()
                        ->getResultArray();

        return array_map([$this, 'localize'], $rows);
    }

    /**
     * School ids mapped to a package. 0 means all schools.
     *
     * @return list<int>
     */
    public function getSchoolIds(int $packageId): array
    {
        $rows = $this->db->table('package_schools')
                         ->select('school_id')
                         ->where('package_id', $packageId)
                         ->orderBy('school_id', 'ASC')
                         ->get()
                         ->getResultArray();

        return array_map('intval', array_column($rows, 'school_id'));
    }

    /**
     * Replace a package's school mappings. An empty list becomes "all schools" (0).
     *
     * @param list<int> $schoolIds
     */
    public function syncSchools(int $packageId, array $schoolIds): void
    {
        $clean = [];
        foreach ($schoolIds as $schoolId) {
            $schoolId = (int) $schoolId;
            if ($schoolId >= 0) {
                $clean[$schoolId] = $schoolId;
            }
        }
        if ($clean === []) {
            $clean = [0];
        }

        $this->db->transStart();
        $this->db->table('package_schools')->where('package_id', $packageId)->delete();
        foreach (array_values($clean) as $schoolId) {
            $this->db->table('package_schools')->insert([
                'package_id' => $packageId,
                'school_id'  => $schoolId,
            ]);
        }
        $this->db->transComplete();
    }

    /**
     * Add display_name / display_desc using the current front-end language.
     */
    public function localize(array $package): array
    {
        $package['display_name'] = (string) ($package['name'] ?? '');
        $package['display_desc'] = (string) ($package['description'] ?? '');

        if (function_exists('is_en') && is_en()) {
            if (!empty($package['name_en'])) {
                $package['display_name'] = (string) $package['name_en'];
            }
            if (!empty($package['description_en'])) {
                $package['display_desc'] = (string) $package['description_en'];
            }
        }

        $package['photo_limit'] = (int) ($package['photo_limit'] ?? 0);
        $package['price']       = (float) ($package['price'] ?? 0);
        $package['is_active']   = (int) ($package['is_active'] ?? 0);

        return $package;
    }

    /**
     * Admin list with optional search / school / status filters.
     */
    public function getAdminList(array $filters = [], int $perPage = 20): array
    {
        $this->select(
            "packages.*, (
                SELECT GROUP_CONCAT(
                    CASE WHEN ps.school_id = 0 THEN '全校通用' ELSE sc.name END
                    ORDER BY ps.school_id SEPARATOR '、'
                )
                FROM package_schools ps
                LEFT JOIN schools sc ON sc.id = ps.school_id
                WHERE ps.package_id = packages.id
            ) AS school_name",
            false
        );

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $this->groupStart()
                 ->like('packages.name', $search)
                 ->orLike('packages.name_en', $search)
                 ->orLike('packages.description', $search)
                 ->orLike('packages.description_en', $search)
                 ->groupEnd();
        }

        $schoolFilter = (string) ($filters['school_id'] ?? '');
        if ($schoolFilter === 'global') {
            $this->where(new \CodeIgniter\Database\RawSql(
                'EXISTS (SELECT 1 FROM package_schools psg WHERE psg.package_id = packages.id AND psg.school_id = 0)'
            ));
        } elseif (ctype_digit($schoolFilter)) {
            $this->where(new \CodeIgniter\Database\RawSql(
                'EXISTS (SELECT 1 FROM package_schools psf WHERE psf.package_id = packages.id AND psf.school_id = ' . (int) $schoolFilter . ')'
            ));
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status === 'active') {
            $this->where('packages.is_active', 1);
        } elseif ($status === 'inactive') {
            $this->where('packages.is_active', 0);
        }

        $rows = $this->orderBy('packages.sort_order', 'ASC')
                     ->orderBy('packages.id', 'ASC')
                     ->paginate($perPage);

        foreach ($rows as &$row) {
            $row = $this->localize($row);
        }
        unset($row);

        return $rows;
    }

    /**
     * Single package for admin editing.
     */
    public function findForAdmin(int $id): ?array
    {
        $row = $this->select(
                        "packages.*, (
                            SELECT GROUP_CONCAT(
                                CASE WHEN ps.school_id = 0 THEN '全校通用' ELSE sc.name END
                                ORDER BY ps.school_id SEPARATOR '、'
                            )
                            FROM package_schools ps
                            LEFT JOIN schools sc ON sc.id = ps.school_id
                            WHERE ps.package_id = packages.id
                        ) AS school_name",
                        false
                    )
                    ->where('packages.id', $id)
                    ->get()
                    ->getRowArray();

        if (!$row) {
            return null;
        }

        $row['school_ids'] = $this->getSchoolIds($id);

        return $row;
    }

    /**
     * Photo IDs mapped to one package.
     */
    public function getPhotoIds(int $packageId): array
    {
        $rows = $this->db->table('package_photos')
                         ->select('photo_id')
                         ->where('package_id', $packageId)
                         ->orderBy('sort_order', 'ASC')
                         ->orderBy('photo_id', 'ASC')
                         ->get()
                         ->getResultArray();

        return array_map('intval', array_column($rows, 'photo_id'));
    }

    /**
     * Photos already assigned to a package, for the read-only admin preview.
     */
    public function getPreviewPhotos(int $packageId): array
    {
        $rows = $this->db->table('package_photos')
                         ->select('photos.id, photos.photo_no, photos.title, photos.filename, photos.class_name')
                         ->join('photos', 'photos.id = package_photos.photo_id')
                         ->where('package_photos.package_id', $packageId)
                         ->where('photos.is_deleted', 0)
                         ->orderBy('package_photos.sort_order', 'ASC')
                         ->orderBy('photos.photo_no', 'ASC')
                         ->get()
                         ->getResultArray();

        $photos = [];
        foreach ($rows as $row) {
            $photoId = (int) $row['id'];
            $filename = (string) ($row['filename'] ?? '');
            $label = trim((string) ($row['photo_no'] ?? ''));
            if ($label === '') {
                $label = '相片 #' . $photoId;
            }
            $photos[] = [
                'id'         => $photoId,
                'label'      => $label,
                'title'      => (string) ($row['title'] ?? ''),
                'class_name' => (string) ($row['class_name'] ?? ''),
                'thumb_url'  => $filename !== '' ? base_url('uploads/photos/thumb_' . $filename) : '',
                'edit_url'   => base_url('admin/photos/edit/' . $photoId),
            ];
        }

        return $photos;
    }

    /**
     * photo_id => package_id for all active packages visible to a school.
     * A photo can only belong to one package.
     */
    public function getPhotoPackageMap($schoolId = null): array
    {
        $packages = $this->getForSchool($schoolId);
        $ids = array_column($packages, 'id');
        $map = [];

        if (empty($ids)) {
            return $map;
        }

        $rows = $this->db->table('package_photos')
                         ->whereIn('package_id', $ids)
                         ->get()
                         ->getResultArray();

        foreach ($rows as $row) {
            $map[(int) $row['photo_id']] = (int) $row['package_id'];
        }

        return $map;
    }

    /**
     * The single package assigned to a photo, if any.
     */
    public function getPhotoPackageId(int $photoId): ?int
    {
        $row = $this->db->table('package_photos')
                        ->select('package_id')
                        ->where('photo_id', $photoId)
                        ->get()
                        ->getRowArray();

        return $row ? (int) $row['package_id'] : null;
    }

    /**
     * Raw package assignment for a photo, including packages that are inactive
     * or belong to another school. Used to reject photos outside the student's
     * allowed range instead of silently treating them as add-on items.
     */
    public function getAssignmentForPhoto(int $photoId): ?array
    {
        $row = $this->db->table('package_photos')
                        ->select('packages.*, package_photos.photo_id AS assigned_photo_id')
                        ->join('packages', 'packages.id = package_photos.package_id', 'left')
                        ->where('package_photos.photo_id', $photoId)
                        ->get()
                        ->getRowArray();

        return $row ?: null;
    }

    /**
     * Photo ids assigned to packages the school cannot use.
     */
    public function getBlockedPhotoIds($schoolId = null): array
    {
        $allowedIds = array_map('intval', array_column($this->getForSchool($schoolId), 'id'));

        $builder = $this->db->table('package_photos')
                            ->select('package_photos.photo_id')
                            ->join('packages', 'packages.id = package_photos.package_id', 'left');

        if ($allowedIds !== []) {
            $builder->whereNotIn('package_photos.package_id', $allowedIds);
        }

        $rows = $builder->get()->getResultArray();

        return array_map('intval', array_column($rows, 'photo_id'));
    }

    /**
     * Package rows for a set of ids, localized for the current front-end language.
     */
    public function getByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return [];
        }

        $rows = $this->whereIn('packages.id', $ids)->findAll();

        return array_map([$this, 'localize'], $rows);
    }

    /**
     * photo_id => owning package, for photos that already belong to another package.
     */
    public function foreignOwners(array $photoIds, int $exceptPackageId): array
    {
        $photoIds = array_values(array_unique(array_filter(array_map('intval', $photoIds))));
        if ($photoIds === []) {
            return [];
        }

        $rows = $this->db->table('package_photos')
                         ->select('package_photos.photo_id, package_photos.package_id, packages.name AS package_name, photos.photo_no')
                         ->join('packages', 'packages.id = package_photos.package_id', 'left')
                         ->join('photos', 'photos.id = package_photos.photo_id', 'left')
                         ->whereIn('package_photos.photo_id', $photoIds)
                         ->where('package_photos.package_id !=', $exceptPackageId)
                         ->get()
                         ->getResultArray();

        $owners = [];
        foreach ($rows as $row) {
            $photoId = (int) $row['photo_id'];
            $packageId = (int) $row['package_id'];
            $owners[$photoId] = [
                'photo_id'   => $photoId,
                'photo_no'   => trim((string) ($row['photo_no'] ?? '')) ?: ('#' . $photoId),
                'package_id' => $packageId,
                'name'       => trim((string) ($row['package_name'] ?? '')) ?: ('套餐 #' . $packageId),
            ];
        }

        return $owners;
    }

    /**
     * Replace a package's photo mapping.
     * Photos already owned by another package are left in place unless listed in $movePhotoIds.
     * Returns conflict labels when the mapping was not changed.
     */
    public function syncPhotos(int $packageId, array $photoIds, array $movePhotoIds = []): array
    {
        $photoIds     = array_values(array_unique(array_filter(array_map('intval', $photoIds))));
        $movePhotoIds = array_values(array_unique(array_filter(array_map('intval', $movePhotoIds))));
        $moveLookup   = array_flip($movePhotoIds);
        $db           = $this->db;

        $candidates = array_values(array_unique(array_merge($photoIds, $movePhotoIds)));
        $foreign    = $this->foreignOwners($candidates, $packageId);
        $rejected   = [];
        $accepted   = [];

        foreach ($photoIds as $photoId) {
            if (isset($foreign[$photoId]) && !isset($moveLookup[$photoId])) {
                $owner = $foreign[$photoId];
                $rejected[] = $owner['photo_no'] . '（已屬' . $owner['name'] . '）';
                continue;
            }
            $accepted[] = $photoId;
        }

        foreach ($movePhotoIds as $photoId) {
            if (!in_array($photoId, $accepted, true)) {
                $accepted[] = $photoId;
            }
        }

        if ($rejected !== []) {
            return $rejected;
        }

        if ($accepted !== []) {
            $db->table('package_photos')
               ->whereIn('photo_id', $accepted)
               ->where('package_id !=', $packageId)
               ->delete();
        }

        $db->table('package_photos')->where('package_id', $packageId)->delete();

        if ($accepted !== []) {
            $rows = [];
            foreach ($accepted as $index => $photoId) {
                $rows[] = [
                    'package_id' => $packageId,
                    'photo_id'   => $photoId,
                    'sort_order' => $index,
                ];
            }
            $db->table('package_photos')->insertBatch($rows);
        }

        $this->syncAllPhotoFlags();

        return [];
    }

    /**
     * Assign one photo to a package, or remove its assignment when null.
     */
    public function assignPhotoToPackage(int $photoId, ?int $packageId): void
    {
        $db = $this->db;
        $db->table('package_photos')->where('photo_id', $photoId)->delete();

        if ($packageId) {
            $db->table('package_photos')->insert([
                'package_id' => $packageId,
                'photo_id'   => $photoId,
                'sort_order' => 0,
            ]);
        }

        $this->syncAllPhotoFlags();
    }

    /**
     * Rebuild the legacy is_package_photo flag from the new mapping table.
     */
    public function syncAllPhotoFlags(): void
    {
        $db = $this->db;
        $db->table('photos')->set(['is_package_photo' => 0])->update();

        $mapped = $db->table('package_photos')
                     ->distinct()
                     ->select('photo_id')
                     ->get()
                     ->getResultArray();

        $ids = array_map('intval', array_column($mapped, 'photo_id'));
        if ($ids !== []) {
            $db->table('photos')->whereIn('id', $ids)->set(['is_package_photo' => 1])->update();
        }
    }

    /**
     * Delete a package and its mapping.
     */
    public function deletePackage(int $id): bool
    {
        $this->db->table('package_photos')->where('package_id', $id)->delete();
        $this->db->table('package_schools')->where('package_id', $id)->delete();
        $deleted = (bool) $this->delete($id);
        $this->syncAllPhotoFlags();

        return $deleted;
    }
}
