<?php

namespace App\Controllers\Api;

use App\Models\ProgrammerQcAssignmentModel;
use App\Models\MasterTaskAssignmentModel;
use App\Models\TaskModel;
use CodeIgniter\HTTP\ResponseInterface;

class AssignmentController extends BaseApiController
{
    protected $programmerQcModel;
    protected $masterTaskModel;
    protected $taskModel;

    public function __construct()
    {
        $this->programmerQcModel = new ProgrammerQcAssignmentModel();
        $this->masterTaskModel = new MasterTaskAssignmentModel();
        $this->taskModel = new TaskModel();
    }

    // ========== Programmer-QC Assignments ==========

    public function getProgrammerQc(): ResponseInterface
    {
        $programmerId = $this->request->getGet('programmer_id') ? (int)$this->request->getGet('programmer_id') : null;
        $includeInactive = $this->request->getGet('include_inactive') === 'true';

        $db = \Config\Database::connect();

        $builder = $db->table('programmer_qc_assignments pqa')
            ->select('pqa.*, 
                p.name as programmer_name, p.email as programmer_email,
                qc.name as qc_name, qc.email as qc_email,
                u.name as assigned_by_name,
                (SELECT COUNT(*) FROM tasks WHERE qc_id = pqa.qc_id AND status != "DONE_QC") as current_workload')
            ->join('programmers p', 'p.id = pqa.programmer_id', 'left')
            ->join('qc_personnel qc', 'qc.id = pqa.qc_id', 'left')
            ->join('users u', 'u.id = pqa.assigned_by', 'left');

        if ($programmerId) {
            $builder->where('pqa.programmer_id', $programmerId);
        }

        if (!$includeInactive) {
            $builder->where('pqa.is_active', 1);
        }

        $assignments = $builder->orderBy('p.name', 'ASC')
            ->orderBy('qc.name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respondSuccess($assignments);
    }

    public function createProgrammerQc(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat membuat assignment.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['programmer_id']) || empty($data['qc_id'])) {
            return $this->respondError('Field wajib: programmer_id, qc_id.', 400);
        }

        try {
            // Check if assignment already exists
            $existing = $this->programmerQcModel
                ->where('programmer_id', $data['programmer_id'])
                ->where('qc_id', $data['qc_id'])
                ->first();

            if ($existing) {
                if ($existing['is_active']) {
                    return $this->respondError('Assignment sudah ada.', 409);
                } else {
                    // Reactivate existing assignment
                    if (!$this->programmerQcModel->update($existing['id'], [
                        'is_active' => 1,
                        'assigned_by' => getUserId(),
                    ])) {
                        return $this->respondError('Gagal mengaktifkan assignment.', 503);
                    }
                    return $this->respondSuccess(['message' => 'Assignment berhasil diaktifkan kembali.']);
                }
            }

            // Create new assignment
            if (!$this->programmerQcModel->insert([
                'programmer_id' => $data['programmer_id'],
                'qc_id' => $data['qc_id'],
                'assigned_by' => getUserId(),
                'notes' => $data['notes'] ?? null,
                'is_active' => true,
            ])) {
                return $this->respondError('Gagal membuat assignment.', 503);
            }

            return $this->respondSuccess([
                'message' => 'Assignment berhasil dibuat.',
                'id' => $this->programmerQcModel->getInsertID(),
            ], 201);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteProgrammerQc(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat menghapus assignment.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            return $this->respondError('ID assignment wajib diisi.', 400);
        }

        try {
            $assignment = $this->programmerQcModel->find($data['id']);
            if (!$assignment) {
                return $this->respondError('Assignment tidak ditemukan.', 404);
            }

            // Deactivate instead of delete
            if (!$this->programmerQcModel->update($data['id'], ['is_active' => 0])) {
                return $this->respondError('Gagal menonaktifkan assignment.', 503);
            }

            return $this->respondSuccess(['message' => 'Assignment berhasil dinonaktifkan.']);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    // ========== Master Task Assignments ==========

    public function getMasterTask(): ResponseInterface
    {
        $masterTaskId = $this->request->getGet('master_task_id') ? (int)$this->request->getGet('master_task_id') : null;

        if (!$masterTaskId) {
            return $this->respondError('Master task ID wajib diisi.', 400);
        }

        $db = \Config\Database::connect();

        if (isAdmin()) {
            // Admin can see all assignments
            $builder = $db->table('master_task_assignments mta')
                ->select('mta.*, 
                    p.name as programmer_name, 
                    qc.name as qc_name,
                    (SELECT COUNT(*) FROM tasks t 
                     WHERE t.qc_id = mta.qc_id 
                     AND t.status NOT IN ("DONE_QC", "PENDING")) as current_workload')
                ->join('programmers p', 'p.id = mta.programmer_id', 'left')
                ->join('qc_personnel qc', 'qc.id = mta.qc_id', 'left')
                ->where('mta.master_task_id', $masterTaskId)
                ->orderBy('mta.programmer_id', 'ASC')
                ->orderBy('mta.qc_id', 'ASC');
        } elseif (isProgrammer()) {
            // Programmer can only see their own assignments
            $programmerId = getUserRefId();
            $builder = $db->table('master_task_assignments mta')
                ->select('mta.*, 
                    p.name as programmer_name, 
                    qc.name as qc_name,
                    (SELECT COUNT(*) FROM tasks t 
                     WHERE t.qc_id = mta.qc_id 
                     AND t.status NOT IN ("DONE_QC", "PENDING")) as current_workload')
                ->join('programmers p', 'p.id = mta.programmer_id', 'left')
                ->join('qc_personnel qc', 'qc.id = mta.qc_id', 'left')
                ->where('mta.master_task_id', $masterTaskId)
                ->where('mta.programmer_id', $programmerId)
                ->orderBy('mta.qc_id', 'ASC');
        } else {
            return $this->respondError('Akses ditolak.', 403);
        }

        $assignments = $builder->get()->getResultArray();

        return $this->respondSuccess($assignments);
    }

    public function createMasterTask(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat membuat assignment.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['master_task_id']) || empty($data['programmer_id']) || empty($data['qc_id'])) {
            return $this->respondError('Field wajib: master_task_id, programmer_id, qc_id.', 400);
        }

        try {
            // Check if assignment already exists
            $existing = $this->masterTaskModel
                ->where('master_task_id', $data['master_task_id'])
                ->where('programmer_id', $data['programmer_id'])
                ->where('qc_id', $data['qc_id'])
                ->first();

            if ($existing) {
                return $this->respondError('Assignment sudah ada.', 409);
            }

            // Create new assignment
            if (!$this->masterTaskModel->insert([
                'master_task_id' => $data['master_task_id'],
                'programmer_id' => $data['programmer_id'],
                'qc_id' => $data['qc_id'],
            ])) {
                return $this->respondError('Gagal membuat assignment.', 503);
            }

            return $this->respondSuccess([
                'message' => 'Assignment berhasil dibuat.',
                'id' => $this->masterTaskModel->getInsertID(),
            ], 201);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteMasterTask(): ResponseInterface
    {
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat menghapus assignment.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            return $this->respondError('ID assignment wajib diisi.', 400);
        }

        try {
            $assignment = $this->masterTaskModel->find($data['id']);
            if (!$assignment) {
                return $this->respondError('Assignment tidak ditemukan.', 404);
            }

            if (!$this->masterTaskModel->delete($data['id'])) {
                return $this->respondError('Gagal menghapus assignment.', 503);
            }

            return $this->respondSuccess(['message' => 'Assignment berhasil dihapus.']);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }
}

