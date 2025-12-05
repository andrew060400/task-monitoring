<?php

namespace App\Controllers\Api;

use App\Models\TaskModel;
use App\Models\ProgrammerModel;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseApiController
{
    protected $taskModel;
    protected $programmerModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        $this->programmerModel = new ProgrammerModel();
    }

    public function admin(): ResponseInterface
    {
        ini_set('memory_limit', '512M');
        
        if (!isAdmin()) {
            return $this->respondError('Hanya admin yang dapat mengakses dashboard.', 403);
        }

        $period = $this->request->getGet('period') ?? 'month';
        $statusFilter = $this->request->getGet('status') ?? 'all';

        // Calculate date range based on period
        $startDate = new \DateTime();
        $endDate = new \DateTime();

        switch ($period) {
            case 'week':
                $startDate->modify('monday this week');
                $endDate->modify('sunday this week');
                break;
            case 'month':
                $startDate->modify('first day of this month');
                $endDate->modify('last day of this month');
                break;
            case 'quarter':
                $quarter = ceil($startDate->format('n') / 3);
                $startDate->setDate($startDate->format('Y'), ($quarter - 1) * 3 + 1, 1);
                $endDate = clone $startDate;
                $endDate->modify('+3 months -1 day');
                break;
        }

        $startDateStr = $startDate->format('Y-m-d 00:00:00');
        $endDateStr = $endDate->format('Y-m-d 23:59:59');

        try {
            $statistics = $this->getStatistics($startDateStr, $endDateStr);
            $programmers = $this->getProgrammersWithTasks($startDateStr, $endDateStr, $statusFilter);
            $tasks = $this->getAllTasks($startDateStr, $endDateStr);
            $performanceData = $this->getPerformanceData();

            return $this->respondSuccess([
                'statistics' => $statistics,
                'programmers' => $programmers,
                'tasks' => $tasks,
                'performanceData' => $performanceData,
                'period' => [
                    'start' => $startDateStr,
                    'end' => $endDateStr,
                ],
            ]);
        } catch (\Exception $e) {
            return $this->respondError('Error: ' . $e->getMessage(), 500);
        }
    }

    private function getStatistics(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();

        // Total tasks
        $totalTasks = $db->table('tasks')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->countAllResults();

        // In progress tasks
        $inProgress = $db->table('tasks')
            ->whereNotIn('status', ['DONE_QC', 'ALL_DONE'])
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->countAllResults();

        // Delayed tasks (past end_date and not completed)
        $delayed = $db->table('tasks')
            ->where('end_date <', date('Y-m-d H:i:s'))
            ->where('end_date !=', '0000-00-00 00:00:00')
            ->where('end_date IS NOT NULL')
            ->whereNotIn('status', ['DONE_QC', 'ALL_DONE'])
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->countAllResults();

        // Completed this month
        $thisMonthStart = date('Y-m-01');
        $completedThisMonth = $db->table('tasks')
            ->whereIn('status', ['DONE_QC', 'ALL_DONE'])
            ->where('updated_at >=', $thisMonthStart)
            ->countAllResults();

        return [
            'totalTasks' => $totalTasks,
            'inProgress' => $inProgress,
            'delayed' => $delayed,
            'completedThisMonth' => $completedThisMonth,
        ];
    }

    private function getProgrammersWithTasks(string $startDate, string $endDate, string $statusFilter): array
    {
        $programmers = $this->programmerModel->orderBy('name', 'ASC')->findAll();
        $result = [];

        foreach ($programmers as $programmer) {
            // Get tasks for this programmer
            $tasks = $this->taskModel
                ->where('programmer_id', $programmer['id'])
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->orderBy('start_date', 'DESC')
                ->findAll();

            $tasks = $this->taskModel->hydrateTasks($tasks);

            // Add actual_end_date for completed tasks
            foreach ($tasks as &$task) {
                if ($task['status'] === 'DONE_QC') {
                    $task['actual_end_date'] = $task['updated_at'];
                } else {
                    $task['actual_end_date'] = null;
                }
            }

            // Calculate metrics
            $totalTasks = count($tasks);
            
            $completedTasks = array_filter($tasks, function($t) {
                return $t['status'] === 'DONE_QC' || $t['status'] === 'ALL_DONE';
            });
            
            $delayedTasks = array_filter($tasks, function($t) {
                return !empty($t['end_date']) && 
                       $t['end_date'] !== '0000-00-00 00:00:00' && 
                       $t['status'] !== 'DONE_QC' && 
                       $t['status'] !== 'ALL_DONE' && 
                       strtotime($t['end_date']) < time();
            });

            $onProcessTasks = array_filter($tasks, function($t) {
                $isCompleted = $t['status'] === 'DONE_QC' || $t['status'] === 'ALL_DONE';
                $isDelayed = !empty($t['end_date']) && 
                             $t['end_date'] !== '0000-00-00 00:00:00' && 
                             !$isCompleted && 
                             strtotime($t['end_date']) < time();
                return !$isCompleted && !$isDelayed;
            });

            // Helper to sum hours
            $sumHours = function($list) {
                return array_reduce($list, function($carry, $item) {
                    return $carry + (float)($item['manhour'] ?? 0);
                }, 0);
            };

            // Determine programmer status
            $status = 'on-time';
            if (count($delayedTasks) > 0) {
                $status = 'delayed';
            } elseif ($this->hasAtRiskTasks($tasks)) {
                $status = 'at-risk';
            }

            // Apply status filter
            if ($statusFilter !== 'all' && $status !== $statusFilter) {
                continue;
            }

            // $programmer['tasks'] = $tasks; // Removed to reduce response size
            $programmer['metrics'] = [
                'total_count' => $totalTasks,
                'total_hours' => $sumHours($tasks),
                'completed_count' => count($completedTasks),
                'completed_hours' => $sumHours($completedTasks),
                'delayed_count' => count($delayedTasks),
                'delayed_hours' => $sumHours($delayedTasks),
                'on_process_count' => count($onProcessTasks),
                'on_process_hours' => $sumHours($onProcessTasks),
                'status' => $status,
            ];

            $result[] = $programmer;
        }

        return $result;
    }

    private function getAllTasks(string $startDate, string $endDate): array
    {
        $db = \Config\Database::connect();

        $tasks = $db->table('tasks t')
            ->select('t.*, p.name as programmer_name, q.name as qc_name')
            ->join('programmers p', 'p.id = t.programmer_id', 'left')
            ->join('qc_personnel q', 'q.id = t.qc_id', 'left')
            ->where('t.created_at >=', $startDate)
            ->where('t.created_at <=', $endDate)
            ->orderBy('t.end_date', 'ASC')
            ->get()
            ->getResultArray();

        return $this->taskModel->hydrateTasks($tasks);
    }

    private function getPerformanceData(): array
    {
        $data = [
            'labels' => [],
            'completed' => [],
            'delayed' => [],
        ];

        $db = \Config\Database::connect();

        // Get last 12 months data
        for ($i = 11; $i >= 0; $i--) {
            $date = new \DateTime();
            $date->modify("-$i months");
            $monthStart = $date->format('Y-m-01');
            $monthEnd = $date->format('Y-m-t');

            $data['labels'][] = $date->format('M Y');

            // Completed tasks
            $completed = $db->table('tasks')
                ->where('status', 'DONE_QC')
                ->where('updated_at >=', $monthStart)
                ->where('updated_at <=', $monthEnd . ' 23:59:59')
                ->countAllResults();

            $data['completed'][] = $completed;

            // Delayed tasks
            $delayed = $db->table('tasks')
                ->where('end_date <', 'updated_at')
                ->where('status', 'DONE_QC')
                ->where('updated_at >=', $monthStart)
                ->where('updated_at <=', $monthEnd . ' 23:59:59')
                ->countAllResults();

            $data['delayed'][] = $delayed;
        }

        return $data;
    }

    private function hasAtRiskTasks(array $tasks): bool
    {
        foreach ($tasks as $task) {
            if ($task['status'] === 'DONE_QC' || !$task['end_date']) {
                continue;
            }

            $daysUntilDue = (strtotime($task['end_date']) - time()) / (60 * 60 * 24);
            if ($daysUntilDue <= 2 && $daysUntilDue >= 0) {
                return true;
            }
        }

        return false;
    }
}

