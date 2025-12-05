<?php
// api/tasks.php - Updated with master task support and authentication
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

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Require authentication for all GET requests
        Auth::requireAuth();
        
        // Fetch tasks based on user role
        if (Auth::isAdmin()) {
            // Admin can see all tasks
            if(isset($_GET['start_date']) && isset($_GET['end_date'])) {
                $stmt = $task->readByDateRange($_GET['start_date'], $_GET['end_date']);
            } else {
                $stmt = $task->read();
            }
            $stats = $task->getStatistics();
        } else if (Auth::isProgrammer()) {
            // Programmer can only see their tasks
            $programmer_id = Auth::getUserRefId();
            $stmt = $task->readForProgrammer($programmer_id);
            $stats = $task->getStatisticsForProgrammer($programmer_id);
        } else if (Auth::isQC()) {
            // QC can only see tasks assigned to them
            $qc_id = Auth::getUserRefId();
            $stmt = $task->readForQC($qc_id);
            $stats = $task->getStatisticsForQC($qc_id);
        }
        
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $tasks_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                
                $task_item = array(
                    "id" => $id,
                    "master_task_id" => $master_task_id,
                    "master_task_title" => $master_task_title,
                    "title" => $title,
                    "description" => $description,
                    "programmer_id" => $programmer_id,
                    "programmer_name" => $programmer_name,
                    "qc_id" => $qc_id,
                    "qc_name" => $qc_name,
                    "manhour" => $manhour,
                    "status" => $status,
                    "start_date" => $start_date,
                    "end_date" => $end_date,
                    "revision_notes" => $revision_notes,
                    "created_at" => $created_at,
                    "updated_at" => $updated_at
                );
                
                array_push($tasks_arr, $task_item);
            }
            
            http_response_code(200);
            echo json_encode(array(
                "tasks" => $tasks_arr,
                "statistics" => $stats
            ));
        } else {
            http_response_code(200);
            echo json_encode(array(
                "tasks" => array(),
                "statistics" => array(
                    "total" => 0,
                    "belum_dikerjakan" => 0,
                    "done_programmer" => 0,
                    "must_revised" => 0,
                    "pending" => 0,
                    "done_qc" => 0,
                    "total_manhours" => 0
                )
            ));
        }
        break;
        
    case 'POST':
        // Only programmers and admins can create tasks
        if (!Auth::isProgrammer() && !Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Access denied. Only programmers and admins can create tasks."));
            break;
        }
        
        $data = json_decode(file_get_contents("php://input"));
        
        // Validate required fields
        if(!empty($data->title) && 
           !empty($data->programmer_id) && 
           !empty($data->qc_id) && 
           !empty($data->manhour)) {
            
            // If programmer, enforce they can only create tasks for themselves
            if (Auth::isProgrammer()) {
                if ($data->programmer_id != Auth::getUserRefId()) {
                    http_response_code(403);
                    echo json_encode(array("message" => "You can only create tasks for yourself."));
                    break;
                }
                
                // Programmers must select from master tasks
                if (empty($data->master_task_id)) {
                    http_response_code(400);
                    echo json_encode(array("message" => "Programmers must select a master task."));
                    break;
                }
            }
            
            $task->master_task_id = $data->master_task_id ?? null;
            $task->title = $data->title;
            $task->description = $data->description ?? '';
            $task->programmer_id = $data->programmer_id;
            $task->qc_id = $data->qc_id;
            $task->manhour = $data->manhour;
            $task->status = $data->status ?? 'BELUM_DIKERJAKAN';
            $task->start_date = $data->start_date;
            $task->end_date = $data->end_date;
            
            if($task->create()) {
                http_response_code(201);
                echo json_encode(array(
                    "message" => "Task was created.",
                    "id" => $task->id
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create task."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create task. Required fields: title, programmer_id, qc_id, manhour."));
        }
        break;
        
    case 'PUT':
        // Require authentication
        Auth::requireAuth();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $task->id = $data->id;
            
            // Get current task data
            $currentTask = $task->readOne();
            if (!$currentTask) {
                http_response_code(404);
                echo json_encode(array("message" => "Task not found."));
                break;
            }
            
            // Check permissions based on user role
            if (Auth::isProgrammer()) {
                // Programmers can only update their own tasks
                if (!Auth::canModifyTask($currentTask['programmer_id'])) {
                    http_response_code(403);
                    echo json_encode(array("message" => "You can only update your own tasks."));
                    break;
                }
                
                // Programmers cannot change task status to QC statuses
                if (isset($data->status) && ($data->status === 'MUST_REVISED' || $data->status === 'DONE_QC')) {
                    http_response_code(403);
                    echo json_encode(array("message" => "Programmers cannot set tasks to QC statuses."));
                    break;
                }
            } else if (Auth::isQC()) {
                // QC can only update task status for tasks assigned to them
                if (!Auth::canUpdateTaskStatus($currentTask['qc_id'], $currentTask['status'])) {
                    http_response_code(403);
                    echo json_encode(array("message" => "You can only update status for tasks assigned to you."));
                    break;
                }
                
                // QC can only update status and revision notes
                if (isset($data->title) || isset($data->programmer_id) || 
                    isset($data->qc_id) || isset($data->manhour) || 
                    isset($data->start_date) || isset($data->end_date) || 
                    isset($data->master_task_id)) {
                    http_response_code(403);
                    echo json_encode(array("message" => "QC can only update task status and revision notes."));
                    break;
                }
                
                // QC cannot set status to BELUM_DIKERJAKAN
                if (isset($data->status) && $data->status === 'BELUM_DIKERJAKAN') {
                    http_response_code(403);
                    echo json_encode(array("message" => "QC cannot set tasks to BELUM_DIKERJAKAN status."));
                    break;
                }
            }
            
            // Process the update
            $task->master_task_id = $data->master_task_id ?? $currentTask['master_task_id'];
            $task->title = $data->title ?? $currentTask['title'];
            $task->description = $data->description ?? $currentTask['description'];
            $task->programmer_id = $data->programmer_id ?? $currentTask['programmer_id'];
            $task->qc_id = $data->qc_id ?? $currentTask['qc_id'];
            $task->manhour = $data->manhour ?? $currentTask['manhour'];
            $task->status = $data->status ?? $currentTask['status'];
            $task->start_date = $data->start_date ?? $currentTask['start_date'];
            $task->end_date = $data->end_date ?? $currentTask['end_date'];
            $task->revision_notes = $data->revision_notes ?? $currentTask['revision_notes'];
            
            if($task->update()) {
                http_response_code(200);
                echo json_encode(array("message" => "Task was updated."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to update task."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to update task. ID is missing."));
        }
        break;
        
    case 'DELETE':
        // Only programmers and admins can delete tasks
        if (!Auth::isProgrammer() && !Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Access denied. Only programmers and admins can delete tasks."));
            break;
        }
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $task->id = $data->id;
            
            // Get current task data for permission check
            $currentTask = $task->readOne();
            if (!$currentTask) {
                http_response_code(404);
                echo json_encode(array("message" => "Task not found."));
                break;
            }
            
            // Programmers can only delete their own tasks
            if (Auth::isProgrammer()) {
                if (!Auth::canModifyTask($currentTask['programmer_id'])) {
                    http_response_code(403);
                    echo json_encode(array("message" => "You can only delete your own tasks."));
                    break;
                }
            }
            
            if($task->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "Task was deleted."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete task."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to delete task. ID is missing."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>