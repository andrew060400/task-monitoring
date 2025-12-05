<?php

namespace App\Models;

use CodeIgniter\Model;

class PlanAlokasiModel extends Model
{
    protected $table            = 'programmer_plan_alokasi';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'programmer_id',
        'plan_date',
        'plan_hours',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

