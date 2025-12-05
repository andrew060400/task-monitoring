<?php

namespace App\Controllers\Api;

use App\Models\TaskModel;
use CodeIgniter\HTTP\ResponseInterface;

class TaskController extends BaseApiController
{
    protected $model;

    public function __construct()
    {
        $this->model = new TaskModel();
    }

    public function index(): ResponseInterface
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        // Pagination parameters
        $page = $this->request->getGet('page') ?? 1;
        $perPage = $this->request->getGet('per_page') ?? 100; // Default limit to avoid crash

        // Get tasks based on user role
        if (isAdmin()) {
            $picId = $this->request->getGet('pic_id');
            if ($picId) {
                $query = $this->model->forPIC($picId)->orderBy('tasks.start_date', 'DESC');
                if ($startDate && $endDate) {
                    $query->where('tasks.start_date >=', $startDate)
                          ->where('tasks.start_date <=', $endDate);
                }
            } elseif ($startDate && $endDate) {
                $query = $this->model->byDateRange($startDate, $endDate);
            } else {
                $query = $this->model->withRelations()->orderBy('tasks.start_date', 'DESC');
            }
            $stats = $this->model->getStatistics();
        } elseif (isProgrammer()) {
            $programmerId = getUserRefId();
            $query = $this->model->forProgrammer($programmerId)
                ->orderBy('tasks.start_date', 'DESC');
            $stats = $this->model->getStatistics($programmerId);
        } elseif (isQC()) {
            $qcId = getUserRefId();
            $query = $this->model->forQC($qcId)
                ->orderBy('tasks.start_date', 'DESC');
            $stats = $this->model->getStatistics(null, $qcId);
        } else {
            return $this->respondError('Akses ditolak.', 403);
        }

        // Use paginate instead of findAll
        $tasks = $query->paginate($perPage, 'default', $page);
        $pager = $this->model->pager;

        // Hydrate with assignments
        if (!empty($tasks)) {
            $taskIds = array_column($tasks, 'id');
            $assignments = $this->model->db->table('task_assignments')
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
                    // Preserve existing hw value from master_task if available, otherwise 0
                    $task['hw_' . $role] = $task['hw_' . $role] ?? 0;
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
        }

        return $this->respondSuccess([
            'tasks' => $tasks,
            'pager' => [
                'currentPage' => $pager->getCurrentPage(),
                'totalPages' => $pager->getPageCount(),
                'totalItems' => $pager->getTotal(),
                'perPage' => $pager->getPerPage(),
            ],
            'statistics' => $stats,
        ]);
    }

    public function create(): ResponseInterface
    {
        // Only programmers and admins can create tasks
        if (!isProgrammer() && !isAdmin()) {
            return $this->respondError('Hanya programmer dan admin yang dapat membuat task.', 403);
        }

        $data = $this->request->getJSON(true);

        // Validate required fields
        if (empty($data['title']) || empty($data['programmer_id']) || 
            empty($data['qc_id']) || empty($data['manhour'])) {
            return $this->respondError('Field wajib: title, programmer_id, qc_id, manhour.', 400);
        }

        // If programmer, enforce they can only create tasks for themselves
        if (isProgrammer()) {
            if ($data['programmer_id'] != getUserRefId()) {
                return $this->respondError('Anda hanya dapat membuat task untuk diri sendiri.', 403);
            }

            // Programmers must select from master tasks
            if (empty($data['master_task_id'])) {
                return $this->respondError('Programmer harus memilih master task.', 400);
            }
        }

        // Set default status
        $data['status'] = $data['status'] ?? 'BELUM_DIKERJAKAN';

        $this->model->transStart();

        if (!$this->model->insert($data)) {
            return $this->respondError(
                'Gagal membuat task. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        $taskId = $this->model->getInsertID();

        // Handle Assignments
        $this->saveAssignments($taskId, $data);

        // Update master task usage count
        if (!empty($data['master_task_id'])) {
            $this->model->updateMasterTaskUsage($data['master_task_id']);
        }

        $this->model->transComplete();

        if ($this->model->transStatus() === false) {
            return $this->respondError('Gagal membuat task (Transaction Error).', 500);
        }

        return $this->respondSuccess(['message' => 'Task berhasil dibuat.', 'id' => $taskId]);
    }

    public function update($id = null): ResponseInterface
    {
        if (!$id) {
            return $this->respondError('ID task tidak ditemukan.', 400);
        }

        $data = $this->request->getJSON(true);
        $task = $this->model->withRelations()->find($id);

        if (!$task) {
            return $this->respondError('Task tidak ditemukan.', 404);
        }

        // Check permissions based on user role
        if (isProgrammer()) {
            // Programmers can only update their own tasks
            if (!canModifyTask($task['programmer_id'])) {
                return $this->respondError('Anda hanya dapat mengupdate task sendiri.', 403);
            }

            // Programmers cannot change task status to QC statuses
            if (isset($data['status']) && in_array($data['status'], ['MUST_REVISED', 'DONE_QC'])) {
                return $this->respondError('Programmer tidak dapat mengubah status ke status QC.', 403);
            }
        } elseif (isQC()) {
            // QC can only update task status for tasks assigned to them
            if (!canUpdateTaskStatus($task['qc_id'], $task['status'])) {
                return $this->respondError('Anda hanya dapat mengupdate status task yang ditugaskan kepada Anda.', 403);
            }

            // QC can only update status and revision notes
            $allowedFields = ['status', 'revision_notes'];
            $data = array_intersect_key($data, array_flip($allowedFields));

            // QC cannot set status to BELUM_DIKERJAKAN
            if (isset($data['status']) && $data['status'] === 'BELUM_DIKERJAKAN') {
                return $this->respondError('QC tidak dapat mengubah status ke BELUM_DIKERJAKAN.', 403);
            }
        }

        // Log status change
        $oldStatus = $task['status'];
        $newStatus = $data['status'] ?? $oldStatus;

        $this->model->transStart();

        if (!$this->model->update($id, $data)) {
            return $this->respondError(
                'Gagal mengupdate task. ' . implode(', ', $this->model->errors()),
                503
            );
        }

        // Handle Assignments (Only if not QC, or if QC needs to update something? Usually QC doesn't update assignments)
        if (!isQC()) {
            $this->saveAssignments($id, $data);
        }

        $this->model->transComplete();

        // Get updated task for WebSocket broadcast
        $updatedTask = $this->model->withRelations()->find($id);
        
        // Broadcast WebSocket event
        if ($updatedTask) {
            broadcastTaskUpdate($updatedTask, 'task_updated');
        }

        // Log status change to history
        if ($oldStatus !== $newStatus) {
            $this->model->logStatusChange(
                $id,
                $oldStatus,
                $newStatus,
                $data['revision_notes'] ?? null,
                getUserRole() . ':' . getUserId()
            );
        }

        return $this->respondSuccess(['message' => 'Task berhasil diupdate.']);
    }

    private function saveAssignments($taskId, $data)
    {
        // Delete existing assignments for this task (simple replacement strategy)
        // Or update? Replacement is easier.
        $this->model->db->table('task_assignments')->where('task_id', $taskId)->delete();

        $roles = [
            'ui_opai' => ['pic' => 'pic_ui_opai', 'hw' => 'hw_ui_opai', 'start' => 'start_date_ui_opai', 'end' => 'end_date_ui_opai'],
            'ui'      => ['pic' => 'pic_ui',      'hw' => 'hw_ui',      'start' => 'start_date_ui',      'end' => 'end_date_ui'],
            'ux'      => ['pic' => 'pic_ux',      'hw' => 'hw_ux',      'start' => 'start_date_ux',      'end' => 'end_date_ux'],
            'api'     => ['pic' => 'pic_api',     'hw' => 'hw_api',     'start' => 'start_date_api',     'end' => 'end_date_api'],
            'integrasi_modul' => ['pic' => 'pic_integrasi_modul', 'hw' => 'hw_integrasi_modul', 'start' => 'start_date_integrasi_modul', 'end' => 'end_date_integrasi_modul'],
        ];

        $batch = [];
        foreach ($roles as $roleName => $cols) {
            $picId = $data[$cols['pic']] ?? null;
            $hw = $data[$cols['hw']] ?? 0;
            $start = $data[$cols['start']] ?? null;
            $end = $data[$cols['end']] ?? null;

            if (!empty($picId) || $hw > 0 || !empty($start) || !empty($end)) {
                $batch[] = [
                    'task_id'    => $taskId,
                    'role'       => $roleName,
                    'user_id'    => !empty($picId) ? $picId : null,
                    'manhour'    => $hw,
                    'start_date' => !empty($start) ? $start : null,
                    'end_date'   => !empty($end) ? $end : null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        if (!empty($batch)) {
            $this->model->db->table('task_assignments')->insertBatch($batch);
        }
    }

    public function bulkCreate(): ResponseInterface
    {
        // Only admins can bulk create tasks
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat melakukan bulk create.', 403);
        }

        $tasks = $this->request->getJSON(true);

        if (empty($tasks) || !is_array($tasks)) {
            return $this->respondError('Data tidak valid.', 400);
        }

        $createdCount = 0;
        $errors = [];

        $this->model->transStart();

        foreach ($tasks as $index => $taskData) {
            // Basic validation
            if (empty($taskData['title']) || empty($taskData['programmer_id']) || 
                empty($taskData['qc_id']) || empty($taskData['manhour'])) {
                $errors[] = "Row " . ($index + 1) . ": Missing required fields.";
                continue;
            }

            // Set default status
            $taskData['status'] = $taskData['status'] ?? 'BELUM_DIKERJAKAN';

            // Ensure HW fields are present (default to 0 if not set)
            $taskData['hw_ui_opai'] = $taskData['hw_ui_opai'] ?? 0;
            $taskData['hw_ui'] = $taskData['hw_ui'] ?? 0;
            $taskData['hw_ux'] = $taskData['hw_ux'] ?? 0;
            $taskData['hw_api'] = $taskData['hw_api'] ?? 0;
            $taskData['hw_integrasi_modul'] = $taskData['hw_integrasi_modul'] ?? 0;

            // Ensure PIC fields are present (nullable)
            $taskData['pic_ui_opai'] = !empty($taskData['pic_ui_opai']) ? $taskData['pic_ui_opai'] : null;
            $taskData['pic_ui'] = !empty($taskData['pic_ui']) ? $taskData['pic_ui'] : null;
            $taskData['pic_ux'] = !empty($taskData['pic_ux']) ? $taskData['pic_ux'] : null;
            $taskData['pic_api'] = !empty($taskData['pic_api']) ? $taskData['pic_api'] : null;
            $taskData['pic_integrasi_modul'] = !empty($taskData['pic_integrasi_modul']) ? $taskData['pic_integrasi_modul'] : null;

            // Ensure Granular Date fields are present (nullable)
            $taskData['start_date_ui_opai'] = !empty($taskData['start_date_ui_opai']) ? $taskData['start_date_ui_opai'] : null;
            $taskData['end_date_ui_opai'] = !empty($taskData['end_date_ui_opai']) ? $taskData['end_date_ui_opai'] : null;
            $taskData['start_date_ui'] = !empty($taskData['start_date_ui']) ? $taskData['start_date_ui'] : null;
            $taskData['end_date_ui'] = !empty($taskData['end_date_ui']) ? $taskData['end_date_ui'] : null;
            $taskData['start_date_ux'] = !empty($taskData['start_date_ux']) ? $taskData['start_date_ux'] : null;
            $taskData['end_date_ux'] = !empty($taskData['end_date_ux']) ? $taskData['end_date_ux'] : null;
            $taskData['start_date_api'] = !empty($taskData['start_date_api']) ? $taskData['start_date_api'] : null;
            $taskData['end_date_api'] = !empty($taskData['end_date_api']) ? $taskData['end_date_api'] : null;
            $taskData['start_date_integrasi_modul'] = !empty($taskData['start_date_integrasi_modul']) ? $taskData['start_date_integrasi_modul'] : null;
            $taskData['end_date_integrasi_modul'] = !empty($taskData['end_date_integrasi_modul']) ? $taskData['end_date_integrasi_modul'] : null;

            if ($this->model->insert($taskData)) {
                $createdCount++;
                $taskId = $this->model->getInsertID();
                
                // Handle Assignments
                $this->saveAssignments($taskId, $taskData);

                // Update master task usage
                if (!empty($taskData['master_task_id'])) {
                    $this->model->updateMasterTaskUsage($taskData['master_task_id']);
                }
            } else {
                $errors[] = "Row " . ($index + 1) . ": " . implode(', ', $this->model->errors());
            }
        }

        $this->model->transComplete();

        if ($this->model->transStatus() === false) {
            return $this->respondError('Bulk create failed. Transaction rolled back.', 500);
        }

        if ($createdCount === 0 && !empty($errors)) {
            return $this->respondError('No tasks were created.', 400, ['errors' => $errors]);
        }

        return $this->respondSuccess([
            'message' => "Successfully created $createdCount tasks.",
            'count' => $createdCount,
            'errors' => $errors
        ]);
    }

    public function delete($id = null): ResponseInterface
    {
        // Only programmers and admins can delete tasks
        if (!isProgrammer() && !isAdmin()) {
            return $this->respondError('Hanya programmer dan admin yang dapat menghapus task.', 403);
        }

        if (!$id) {
            return $this->respondError('ID task tidak ditemukan.', 400);
        }

        $task = $this->model->find($id);

        if (!$task) {
            return $this->respondError('Task tidak ditemukan.', 404);
        }

        // Programmers can only delete their own tasks
        if (isProgrammer()) {
            if (!canModifyTask($task['programmer_id'])) {
                return $this->respondError('Anda hanya dapat menghapus task sendiri.', 403);
            }
        }

        // Get task data before deletion for WebSocket broadcast
        $deletedTask = $task;
        
        if (!$this->model->delete($id)) {
            return $this->respondError('Gagal menghapus task.', 503);
        }

        // Broadcast WebSocket event
        broadcastTaskUpdate($deletedTask, 'task_deleted');

        return $this->respondSuccess(['message' => 'Task berhasil dihapus.']);
    }

    public function updateStatus(): ResponseInterface
    {
        // Only QC and Admin can update task status
        if (!isQC() && !isAdmin()) {
            return $this->respondError('Hanya QC dan Admin yang dapat mengupdate status task.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['id']) || empty($data['status'])) {
            return $this->respondError('ID dan status wajib diisi.', 400);
        }

        $task = $this->model->withRelations()->find($data['id']);

        if (!$task) {
            return $this->respondError('Task tidak ditemukan.', 404);
        }

        // Check if QC is updating their own assigned task
        if (isQC()) {
            $qcId = getUserRefId();

            if ($task['qc_id'] != $qcId) {
                return $this->respondError('Anda hanya dapat mengupdate task yang ditugaskan kepada Anda.', 403);
            }

            // QC cannot modify BELUM_DIKERJAKAN tasks
            if ($task['status'] === 'BELUM_DIKERJAKAN') {
                return $this->respondError('QC tidak dapat mengupdate task dengan status BELUM_DIKERJAKAN.', 403);
            }

            // QC cannot set status to BELUM_DIKERJAKAN
            if ($data['status'] === 'BELUM_DIKERJAKAN') {
                return $this->respondError('QC tidak dapat mengubah status ke BELUM_DIKERJAKAN.', 403);
            }
        }

        $oldStatus = $task['status'];
        $newStatus = $data['status'];

        if (!$this->model->update($data['id'], [
            'status' => $newStatus,
            'revision_notes' => $data['revision_notes'] ?? $task['revision_notes'],
        ])) {
            return $this->respondError('Gagal mengupdate status task.', 503);
        }

        // Log status change
        if ($oldStatus !== $newStatus) {
            $this->model->logStatusChange(
                $data['id'],
                $oldStatus,
                $newStatus,
                $data['revision_notes'] ?? null,
                getUserRole() . ':' . getUserId()
            );
        }

        // Get updated task for WebSocket broadcast
        $updatedTask = $this->model->withRelations()->find($data['id']);
        
        // Broadcast WebSocket event
        if ($updatedTask) {
            broadcastTaskUpdate($updatedTask, 'status_update');
        }

        return $this->respondSuccess(['message' => 'Status task berhasil diupdate.']);
    }
}

