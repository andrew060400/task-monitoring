<?php

namespace App\Models;

use CodeIgniter\Model;

class QCPersonnelModel extends Model
{
    protected $table            = 'qc_personnel';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'email',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[100]|is_unique[qc_personnel.email,id,{id}]',
    ];
}

