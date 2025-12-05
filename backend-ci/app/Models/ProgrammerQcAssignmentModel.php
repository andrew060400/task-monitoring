<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgrammerQcAssignmentModel extends Model
{
    protected $table            = 'programmer_qc_assignments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'programmer_id',
        'qc_id',
        'assigned_by',
        'notes',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

