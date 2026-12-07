<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportFilterPresetModel extends Model
{
    protected $table = 'report_filter_presets';
    protected $primaryKey = 'id';
    protected $allowedFields = ['admin_id', 'name', 'filters'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}