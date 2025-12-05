<?php
// api/admin-dashboard.php
// API endpoint untuk Admin Dashboard

include_once '../config/database.php';
include_once '../auth_middleware.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
    exit();
}

// Require admin authentication
Auth::requireAdmin();

try {
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Get period filter
    $period = $_GET['period'] ?? 'month';
    $statusFilter = $_GET['status'] ?? 'all';
    
    // Calculate date range based on period
    $startDate = new DateTime();
    $endDate = new DateTime();
    
    switch($period) {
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
    
    // Get overall statistics
    $statistics = getStatistics($db, $startDateStr, $endDateStr);
    
    // Get programmers with their tasks
    $programmers = getProgrammersWithTasks($db, $startDateStr, $endDateStr, $statusFilter);
    
    // Get all tasks for calendar view
    $tasks = getAllTasks($db, $startDateStr, $endDateStr);
    
    // Get performance data for chart
    $performanceData = getPerformanceData($db);
    
    // Return response
    http_response_code(200);
    echo json_encode([
        'statistics' => $statistics,
        'programmers' => $programmers,
        'tasks' => $tasks,
        'performanceData' => $performanceData,
        'period' => [
            'start' => $startDateStr,
            'end' => $endDateStr
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// Get overall statistics
function getStatistics($db, $startDate, $endDate) {
    $stats = [];
    
    // Total tasks
    $query = "SELECT COUNT(*) as total FROM tasks 
              WHERE created_at BETWEEN :start_date AND :end_date";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();
    $stats['totalTasks'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // In progress tasks
    $query = "SELECT COUNT(*) as total FROM tasks 
              WHERE status IN ('BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING')
              AND created_at BETWEEN :start_date AND :end_date";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();
    $stats['inProgress'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Delayed tasks (past end_date and not completed)
    $query = "SELECT COUNT(*) as total FROM tasks 
              WHERE end_date < NOW() 
              AND status != 'DONE_QC'
              AND created_at BETWEEN :start_date AND :end_date";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();
    $stats['delayed'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Completed this month
    $thisMonthStart = date('Y-m-01');
    $query = "SELECT COUNT(*) as total FROM tasks 
              WHERE status = 'DONE_QC'
              AND updated_at >= :month_start";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':month_start', $thisMonthStart);
    $stmt->execute();
    $stats['completedThisMonth'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    return $stats;
}

// Get programmers with their tasks
function getProgrammersWithTasks($db, $startDate, $endDate, $statusFilter) {
    $programmers = [];
    
    // Get all programmers
    $query = "SELECT * FROM programmers ORDER BY name";
    $stmt = $db->query($query);
    $programmerList = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($programmerList as $programmer) {
        // Get tasks for this programmer
        $taskQuery = "SELECT t.*, 
                             CASE 
                                WHEN t.status = 'DONE_QC' THEN t.updated_at 
                                ELSE NULL 
                             END as actual_end_date
                      FROM tasks t 
                      WHERE t.programmer_id = :programmer_id 
                      AND t.created_at BETWEEN :start_date AND :end_date
                      ORDER BY t.start_date DESC";
        
        $stmt = $db->prepare($taskQuery);
        $stmt->bindParam(':programmer_id', $programmer['id']);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate metrics
        $totalTasks = count($tasks);
        $completedTasks = array_filter($tasks, function($t) { return $t['status'] === 'DONE_QC'; });
        $delayedTasks = array_filter($tasks, function($t) { 
            return $t['end_date'] && $t['status'] !== 'DONE_QC' && strtotime($t['end_date']) < time();
        });
        
        // Determine programmer status
        $status = 'on-time';
        if (count($delayedTasks) > 0) {
            $status = 'delayed';
        } elseif (hasAtRiskTasks($tasks)) {
            $status = 'at-risk';
        }
        
        // Apply status filter
        if ($statusFilter !== 'all' && $status !== $statusFilter) {
            continue;
        }
        
        $programmer['tasks'] = $tasks;
        $programmer['metrics'] = [
            'total' => $totalTasks,
            'completed' => count($completedTasks),
            'delayed' => count($delayedTasks),
            'status' => $status
        ];
        
        $programmers[] = $programmer;
    }
    
    return $programmers;
}

// Get all tasks for calendar
function getAllTasks($db, $startDate, $endDate) {
    $query = "SELECT t.*, p.name as programmer_name, q.name as qc_name
              FROM tasks t
              LEFT JOIN programmers p ON t.programmer_id = p.id
              LEFT JOIN qc_personnel q ON t.qc_id = q.id
              WHERE t.created_at BETWEEN :start_date AND :end_date
              ORDER BY t.end_date";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get performance data for chart
function getPerformanceData($db) {
    $data = [
        'labels' => [],
        'completed' => [],
        'delayed' => []
    ];
    
    // Get last 12 months data
    for ($i = 11; $i >= 0; $i--) {
        $date = new DateTime();
        $date->modify("-$i months");
        $monthStart = $date->format('Y-m-01');
        $monthEnd = $date->format('Y-m-t');
        
        $data['labels'][] = $date->format('M Y');
        
        // Completed tasks
        $query = "SELECT COUNT(*) as total FROM tasks 
                  WHERE status = 'DONE_QC' 
                  AND updated_at BETWEEN :start_date AND :end_date";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':start_date', $monthStart);
        $endDateTime = $monthEnd . ' 23:59:59';
        $stmt->bindParam(':end_date', $endDateTime);
        $stmt->execute();
        $data['completed'][] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Delayed tasks
        $query = "SELECT COUNT(*) as total FROM tasks 
                  WHERE end_date < updated_at 
                  AND status = 'DONE_QC'
                  AND updated_at BETWEEN :start_date AND :end_date";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':start_date', $monthStart);
        $stmt->bindParam(':end_date', $endDateTime);
        $stmt->execute();
        $data['delayed'][] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    return $data;
}

// Helper function to check if programmer has at-risk tasks
function hasAtRiskTasks($tasks) {
    foreach ($tasks as $task) {
        if ($task['status'] === 'DONE_QC' || !$task['end_date']) continue;
        
        $daysUntilDue = (strtotime($task['end_date']) - time()) / (60 * 60 * 24);
        if ($daysUntilDue <= 2 && $daysUntilDue >= 0) {
            return true;
        }
    }
    return false;
}
?>