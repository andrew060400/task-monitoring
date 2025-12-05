<?php
include_once '../config/database.php';
include_once '../models/Task.php';
include_once '../auth_middleware.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$database = new Database();
$db = $database->getConnection();
$task = new Task($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id) && !empty($data->status)) {
    // Require authentication
    Auth::requireAuth();
    
    // Only QC and Admin can update task status
    if (!Auth::isQC() && !Auth::isAdmin()) {
        http_response_code(403);
        echo json_encode(array("message" => "Only QC and Admin can update task status."));
        exit;
    }
    
    $task->id = $data->id;
    $task->status = $data->status;
    $task->revision_notes = $data->revision_notes ?? '';
    
    // Check if QC is updating their own assigned task
    if (Auth::isQC()) {
        $qc_id = Auth::getUserRefId();
        
        // Check if task is assigned to this QC
        $stmt = $task->readForQC($qc_id);
        $found = false;
        $current_status = null;
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['id'] == $data->id) {
                $found = true;
                $current_status = $row['status'];
                break;
            }
        }
        
        if (!$found) {
            http_response_code(403);
            echo json_encode(array("message" => "You can only update tasks assigned to you."));
            exit;
        }
        
        // QC cannot modify BELUM_DIKERJAKAN tasks
        if ($current_status === 'BELUM_DIKERJAKAN') {
            http_response_code(403);
            echo json_encode(array("message" => "QC cannot update tasks with BELUM_DIKERJAKAN status."));
            exit;
        }
        
        // QC cannot set status to BELUM_DIKERJAKAN
        if ($data->status === 'BELUM_DIKERJAKAN') {
            http_response_code(403);
            echo json_encode(array("message" => "QC cannot set tasks to BELUM_DIKERJAKAN status."));
            exit;
        }
    }
    
    if($task->updateStatus()) {
        http_response_code(200);
        echo json_encode(array("message" => "Task status was updated."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update task status."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to update task status. Data is incomplete."));
}
?>