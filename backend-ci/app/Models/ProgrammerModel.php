<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgrammerModel extends Model
{
    protected $table            = 'programmers';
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
        'email' => 'required|valid_email|max_length[100]|is_unique[programmers.email,id,{id}]',
    ];

    /**
     * Check if programmer has must revised tasks
     */
    public function hasMustRevisedTask(int $programmerId): bool
    {
        $result = $this->db->table('tasks')
            ->where('programmer_id', $programmerId)
            ->where('status', 'MUST_REVISED')
            ->countAllResults();

        return $result > 0;
    }
}

