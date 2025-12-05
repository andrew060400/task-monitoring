<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'master_task_id',
        'title',
        'description',
        'programmer_id',
        'qc_id',
        'manhour',
        'status',
        'start_date',
        'end_date',
        'revision_notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title'         => 'required|min_length[3]|max_length[200]',
        'programmer_id' => 'required|integer',
        'qc_id'         => 'required|integer',
        'manhour'       => 'required|decimal',
        'status'        => 'in_list[BELUM_DIKERJAKAN,TIDAK_DIKERJAKAN,DONE_PROGRAMMER,MUST_REVISED,PENDING,DONE_QC,ON_PROG_UI,DONE_GENERATE_UI_AI,DONE_UI,DONE_UX_AI,DONE_UX,DONE_API_AI_FAIL,DONE_API,DONE_INTEGRATION,ALL_DONE,DONE_QC]',
    ];

    /**
     * Get tasks with relations
     */
    public function withRelations(): self
    {
        return $this->select('tasks.*, 
                programmers.name AS programmer_name, 
                qc_personnel.name AS qc_name, 
                master_tasks.title AS master_task_title,
                master_tasks.task_code AS master_task_code,
                master_tasks.link_figma,
                master_tasks.hw_ui_opai,
                master_tasks.hw_ui,
                master_tasks.hw_ux,
                master_tasks.hw_api,
                master_tasks.hw_integrasi_modul')
            ->join('programmers', 'programmers.id = tasks.programmer_id', 'left')
            ->join('qc_personnel', 'qc_personnel.id = tasks.qc_id', 'left')
            ->join('master_tasks', 'master_tasks.id = tasks.master_task_id', 'left');
    }

    /**
     * Get tasks for specific programmer
     */
    public function forProgrammer(int $programmerId): self
    {
        return $this->withRelations()
            ->where('tasks.programmer_id', $programmerId);
    }

    /**
     * Get tasks for specific QC
     */
    public function forQC(int $qcId): self
    {
        return $this->withRelations()
            ->where('tasks.qc_id', $qcId);
    }

    /**
     * Get tasks for specific PIC (any role)
     */
    public function forPIC(int $picId): self
    {
        // Subquery to find task IDs where the user is assigned
        $subQuery = $this->db->table('task_assignments')
            ->select('task_id')
            ->where('user_id', $picId);

        return $this->withRelations()
            ->whereIn('tasks.id', $subQuery);
    }

    /**
     * Get tasks by date range
     */
    public function byDateRange(string $startDate, string $endDate): self
    {
        return $this->withRelations()
            ->where('tasks.start_date >=', $startDate)
            ->where('tasks.start_date <=', $endDate);
    }

    /**
     * Get task statistics
     */
    public function getStatistics(?int $programmerId = null, ?int $qcId = null): array
    {
        $builder = $this->db->table($this->table);

        if ($programmerId) {
            $builder->where('programmer_id', $programmerId);
        }

        if ($qcId) {
            $builder->where('qc_id', $qcId);
        }

        $result = $builder->select('
                COUNT(*) as total,
                SUM(CASE WHEN status = "BELUM_DIKERJAKAN" THEN 1 ELSE 0 END) as belum_dikerjakan,
                SUM(CASE WHEN status = "DONE_PROGRAMMER" THEN 1 ELSE 0 END) as done_programmer,
                SUM(CASE WHEN status = "MUST_REVISED" THEN 1 ELSE 0 END) as must_revised,
                SUM(CASE WHEN status = "PENDING" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "DONE_QC" THEN 1 ELSE 0 END) as done_qc,
                COALESCE(SUM(manhour), 0) as total_manhours
            ')
            ->get()
            ->getRowArray();

        return $result ?: [
            'total' => 0,
            'belum_dikerjakan' => 0,
            'done_programmer' => 0,
            'must_revised' => 0,
            'pending' => 0,
            'done_qc' => 0,
            'total_manhours' => 0,
        ];
    }

    /**
     * Update master task usage count
     */
    public function updateMasterTaskUsage(?int $masterTaskId): void
    {
        if ($masterTaskId) {
            // $this->db->table('master_tasks')
            //     ->where('id', $masterTaskId)
            //     ->set('usage_count', 'usage_count + 1', false)
            //     ->update();
        }
    }

    /**
     * Log task status change to history
     */
    public function logStatusChange(int $taskId, ?string $oldStatus, ?string $newStatus, ?string $notes = null, ?string $changedBy = null): void
    {
        if ($oldStatus !== $newStatus) {
            $this->db->table('task_history')->insert([
                'task_id'    => $taskId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes'      => $notes,
                'changed_by' => $changedBy,
                'changed_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Hydrate tasks with assignment data
     */
    public function hydrateTasks(array $tasks): array
    {
        if (empty($tasks)) {
            return [];
        }

        $taskIds = array_column($tasks, 'id');
        
        if (empty($taskIds)) {
            return $tasks;
        }

        $assignments = $this->db->table('task_assignments')
            ->whereIn('task_id', $taskIds)
            ->get()->getResultArray();
            
        $assignmentsByTask = [];
        foreach ($assignments as $a) {
            $assignmentsByTask[$a['task_id']][] = $a;
        }
        
        $roles = ['ui_opai', 'ui', 'ux', 'api', 'integrasi_modul'];
        
        foreach ($tasks as &$task) {
            // Initialize defaults
            foreach ($roles as $role) {
                $task['pic_' . $role] = null;
                $task['hw_' . $role] = 0;
                $task['start_date_' . $role] = null;
                $task['end_date_' . $role] = null;
            }

            if (isset($assignmentsByTask[$task['id']])) {
                foreach ($assignmentsByTask[$task['id']] as $assign) {
                    $role = $assign['role']; // e.g. 'ui_opai'
                    $task['pic_' . $role] = $assign['user_id'];
                    $task['hw_' . $role] = $assign['manhour'];
                    $task['start_date_' . $role] = $assign['start_date'];
                    $task['end_date_' . $role] = $assign['end_date'];
                }
            }
        }
        
        return $tasks;
    }
}

