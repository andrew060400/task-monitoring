<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterTaskAssignmentModel extends Model
{
    protected $table            = 'master_task_assignments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'master_task_id',
        'programmer_id',
        'qc_id',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

