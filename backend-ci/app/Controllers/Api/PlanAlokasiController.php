<?php

namespace App\Controllers\Api;

use App\Models\PlanAlokasiModel;
use App\Models\TaskModel;
use App\Models\ProgrammerModel;
use CodeIgniter\HTTP\ResponseInterface;

class PlanAlokasiController extends BaseApiController
{
    protected $model;
    protected $taskModel;
    protected $programmerModel;

    public function __construct()
    {
        $this->model = new PlanAlokasiModel();
        $this->taskModel = new TaskModel();
        $this->programmerModel = new ProgrammerModel();
    }

    public function index(): ResponseInterface
    {
        $programmerId = $this->request->getGet('programmer_id') ? (int)$this->request->getGet('programmer_id') : null;
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        // If programmer role, force their own ID
        if (isProgrammer()) {
            $programmerId = getUserRefId();
        }

        // If no programmer_id specified and user is admin, get all
        if (!$programmerId && isAdmin()) {
            $programmerId = null; // Will get all programmers
        } elseif (!$programmerId) {
            return $this->respondError('Akses ditolak.', 403);
        }

        try {
            $data = $this->getPlanAlokasiData($programmerId, $startDate, $endDate);
            return $this->respondSuccess($data);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function create(): ResponseInterface
    {
        // Only programmers and admins can create/update plan alokasi
        if (!isProgrammer() && !isAdmin()) {
            return $this->respondError('Hanya programmer dan admin yang dapat mengelola plan alokasi.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['programmer_id']) || empty($data['plan_date']) || !isset($data['plan_hours'])) {
            return $this->respondError('Field wajib: programmer_id, plan_date, plan_hours.', 400);
        }

        $programmerId = (int)$data['programmer_id'];
        $planDate = $data['plan_date'];
        $planHours = floatval($data['plan_hours']);

        // If programmer role, force their own ID
        if (isProgrammer() && $programmerId != getUserRefId()) {
            return $this->respondError('Anda hanya dapat mengelola plan alokasi sendiri.', 403);
        }

        // Validate plan_hours
        if ($planHours < 0 || $planHours > 24) {
            return $this->respondError('Plan hours harus antara 0 dan 24.', 400);
        }

        // Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $planDate)) {
            return $this->respondError('Format tanggal tidak valid. Gunakan YYYY-MM-DD.', 400);
        }

        try {
            // Check if record exists
            $existing = $this->model
                ->where('programmer_id', $programmerId)
                ->where('plan_date', $planDate)
                ->first();

            if ($existing) {
                // Update existing record
                if (!$this->model->update($existing['id'], ['plan_hours' => $planHours])) {
                    return $this->respondError('Gagal mengupdate plan alokasi.', 503);
                }
                return $this->respondSuccess(['message' => 'Plan alokasi berhasil diupdate.']);
            } else {
                // Insert new record
                if (!$this->model->insert([
                    'programmer_id' => $programmerId,
                    'plan_date' => $planDate,
                    'plan_hours' => $planHours,
                ])) {
                    return $this->respondError('Gagal membuat plan alokasi.', 503);
                }
                return $this->respondSuccess(['message' => 'Plan alokasi berhasil dibuat.'], 201);
            }
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    public function delete(): ResponseInterface
    {
        // Only programmers and admins can delete plan alokasi
        if (!isProgrammer() && !isAdmin()) {
            return $this->respondError('Hanya programmer dan admin yang dapat menghapus plan alokasi.', 403);
        }

        $data = $this->request->getJSON(true);

        if (empty($data['programmer_id']) || empty($data['plan_date'])) {
            return $this->respondError('Field wajib: programmer_id, plan_date.', 400);
        }

        $programmerId = (int)$data['programmer_id'];
        $planDate = $data['plan_date'];

        // If programmer role, force their own ID
        if (isProgrammer() && $programmerId != getUserRefId()) {
            return $this->respondError('Anda hanya dapat menghapus plan alokasi sendiri.', 403);
        }

        try {
            $existing = $this->model
                ->where('programmer_id', $programmerId)
                ->where('plan_date', $planDate)
                ->first();

            if (!$existing) {
                return $this->respondError('Plan alokasi tidak ditemukan.', 404);
            }

            if (!$this->model->delete($existing['id'])) {
                return $this->respondError('Gagal menghapus plan alokasi.', 503);
            }

            return $this->respondSuccess(['message' => 'Plan alokasi berhasil dihapus.']);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    private function getPlanAlokasiData(?int $programmerId = null, ?string $startDate = null, ?string $endDate = null): array
    {
        // Set default date range if not provided (current week)
        if (!$startDate || !$endDate) {
            $today = new \DateTime();
            $startOfWeek = clone $today;
            $startOfWeek->modify('monday this week');
            $endOfWeek = clone $startOfWeek;
            $endOfWeek->modify('+6 days');

            $startDate = $startOfWeek->format('Y-m-d');
            $endDate = $endOfWeek->format('Y-m-d');
        }

        // Get date range array
        $dates = [];
        $current = new \DateTime($startDate);
        $end = new \DateTime($endDate);

        while ($current <= $end) {
            $dates[] = $current->format('Y-m-d');
            $current->modify('+1 day');
        }

        $db = \Config\Database::connect();

        // Get plan alokasi data
        $planBuilder = $db->table('programmer_plan_alokasi ppa')
            ->select('ppa.programmer_id, p.name as programmer_name, ppa.plan_date, ppa.plan_hours')
            ->join('programmers p', 'p.id = ppa.programmer_id', 'left')
            ->where('ppa.plan_date >=', $startDate)
            ->where('ppa.plan_date <=', $endDate);

        if ($programmerId) {
            $planBuilder->where('ppa.programmer_id', $programmerId);
        }

        $planData = $planBuilder->orderBy('ppa.programmer_id', 'ASC')
            ->orderBy('ppa.plan_date', 'ASC')
            ->get()
            ->getResultArray();

        // Get tasks data (planned tasks)
        $taskBuilder = $db->table('tasks')
            ->select('tasks.programmer_id, p.name as programmer_name, DATE(tasks.start_date) as task_date, SUM(tasks.manhour) as total_planned_hours')
            ->join('programmers p', 'p.id = tasks.programmer_id', 'left')
            ->where('DATE(tasks.start_date) >=', $startDate)
            ->where('DATE(tasks.start_date) <=', $endDate)
            ->groupBy('tasks.programmer_id, DATE(tasks.start_date)');

        if ($programmerId) {
            $taskBuilder->where('tasks.programmer_id', $programmerId);
        }

        $tasksData = $taskBuilder->orderBy('tasks.programmer_id', 'ASC')
            ->orderBy('task_date', 'ASC')
            ->get()
            ->getResultArray();

        // Get reality data (completed tasks)
        $realityBuilder = $db->table('tasks')
            ->select('tasks.programmer_id, p.name as programmer_name, DATE(tasks.start_date) as task_date, SUM(tasks.manhour) as total_completed_hours')
            ->join('programmers p', 'p.id = tasks.programmer_id', 'left')
            ->where('DATE(tasks.start_date) >=', $startDate)
            ->where('DATE(tasks.start_date) <=', $endDate)
            ->whereIn('tasks.status', ['DONE_PROGRAMMER', 'PENDING', 'DONE_QC'])
            ->groupBy('tasks.programmer_id, DATE(tasks.start_date)');

        if ($programmerId) {
            $realityBuilder->where('tasks.programmer_id', $programmerId);
        }

        $realityData = $realityBuilder->orderBy('tasks.programmer_id', 'ASC')
            ->orderBy('task_date', 'ASC')
            ->get()
            ->getResultArray();

        // Get all programmers in the data
        $programmers = [];
        foreach (array_merge($planData, $tasksData, $realityData) as $row) {
            $programmers[$row['programmer_id']] = $row['programmer_name'];
        }

        // If specific programmer and no data, get programmer info
        if ($programmerId && empty($programmers)) {
            $progInfo = $this->programmerModel->find($programmerId);
            if ($progInfo) {
                $programmers[$progInfo['id']] = $progInfo['name'];
            }
        }

        // Organize data by programmer and date
        $result = [];

        foreach ($programmers as $progId => $progName) {
            $programmerData = [
                'programmer_id' => $progId,
                'programmer_name' => $progName,
                'dates' => $dates,
                'plan_alokasi' => [],
                'task_yang_akan_dikerjakan' => [],
                'realita' => [],
            ];

            // Initialize all dates with 0
            foreach ($dates as $date) {
                $programmerData['plan_alokasi'][$date] = 0;
                $programmerData['task_yang_akan_dikerjakan'][$date] = 0;
                $programmerData['realita'][$date] = 0;
            }

            // Fill plan alokasi data
            foreach ($planData as $plan) {
                if ($plan['programmer_id'] == $progId) {
                    $programmerData['plan_alokasi'][$plan['plan_date']] = floatval($plan['plan_hours']);
                }
            }

            // Fill tasks data
            foreach ($tasksData as $task) {
                if ($task['programmer_id'] == $progId) {
                    $programmerData['task_yang_akan_dikerjakan'][$task['task_date']] = floatval($task['total_planned_hours']);
                }
            }

            // Fill reality data
            foreach ($realityData as $reality) {
                if ($reality['programmer_id'] == $progId) {
                    $programmerData['realita'][$reality['task_date']] = floatval($reality['total_completed_hours']);
                }
            }

            $result[] = $programmerData;
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'dates' => $dates,
            'programmers' => $result,
        ];
    }
}

