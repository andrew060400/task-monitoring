<?php
// api/index.php - Updated router with programmer-qc-assignments endpoint
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get requested endpoint
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];
$base_path = dirname($script_name);
$endpoint = str_replace($base_path . '/', '', $request_uri);
$endpoint = explode('?', $endpoint)[0];

// Remove 'index.php/' if present
$endpoint = str_replace('index.php/', '', $endpoint);

// Route to appropriate file
switch($endpoint) {
    case 'login':
        require_once 'login.php';
        break;
    case 'logout':
        require_once 'logout.php';
        break;
    case 'programmers':
        require_once 'programmers.php';
        break;
    case 'qc-personnel':
        require_once 'qc-personnel.php';
        break;
    case 'tasks':
        require_once 'tasks.php';
        break;
    case 'master-tasks':
        require_once 'master-tasks.php';
        break;
    case 'upload-master-tasks':
        require_once 'upload-master-tasks.php';
        break;
    case 'download-template':
        require_once 'download-template.php';
        break;
    case 'update-task-status':
        require_once 'update-task-status.php';
        break;
    case 'plan-alokasi':
        require_once 'plan-alokasi.php';
        break;
    case 'master-task-assignments':
        require_once 'master-task-assignments.php';
        break;
    case 'programmer-qc-assignments':
        require_once 'programmer-qc-assignments.php';
        break;
    case 'admin-dashboard':
        require_once 'admin-dashboard.php';
        break;
    case 'check-auth':
        // Quick auth check endpoint
        include_once '../auth_middleware.php';
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (Auth::checkSession()) {
            http_response_code(200);
            echo json_encode(array(
                "authenticated" => true,
                "user" => array(
                    "id" => Auth::getUserId(),
                    "email" => Auth::getUserEmail(),
                    "role" => Auth::getUserRole(),
                    "ref_id" => Auth::getUserRefId(),
                    "name" => Auth::getUserName()
                )
            ));
        } else {
            http_response_code(401);
            echo json_encode(array("authenticated" => false));
        }
        break;
    case '':
    case 'index.php':
        // API info endpoint
        http_response_code(200);
        echo json_encode(array(
            "name" => "Task Monitoring API",
            "version" => "1.0.0",
            "endpoints" => array(
                "POST /login" => "User authentication",
                "POST /logout" => "User logout",
                "GET /check-auth" => "Check authentication status",
                "GET /programmers" => "Get programmers list",
                "POST /programmers" => "Create programmer",
                "GET /qc-personnel" => "Get QC personnel list",
                "POST /qc-personnel" => "Create QC personnel",
                "GET /tasks" => "Get tasks (filtered by role)",
                "POST /tasks" => "Create task",
                "PUT /tasks" => "Update task",
                "DELETE /tasks" => "Delete task",
                "GET /master-tasks" => "Get master tasks",
                "POST /master-tasks" => "Create master task (admin only)",
                "PUT /master-tasks" => "Update master task (admin only)",
                "DELETE /master-tasks" => "Delete master task (admin only)",
                "POST /upload-master-tasks" => "Upload Excel file for master tasks (admin only)",
                "GET /download-template" => "Download Excel template for master tasks (admin only)",
                "POST /update-task-status" => "Update task status (QC/Admin)",
                "GET /plan-alokasi" => "Get programmer plan alokasi data",
                "POST /plan-alokasi" => "Create/Update programmer plan alokasi (Programmer/Admin)",
                "DELETE /plan-alokasi" => "Delete programmer plan alokasi (Programmer/Admin)",
                "GET /programmer-qc-assignments" => "Get programmer-QC assignments",
                "POST /programmer-qc-assignments" => "Create programmer-QC assignment (Admin only)",
                "DELETE /programmer-qc-assignments" => "Deactivate programmer-QC assignment (Admin only)",
                "GET /master-task-assignments" => "Get master task assignments",
                "POST /master-task-assignments" => "Create master task assignment (Admin only)",
                "DELETE /master-task-assignments" => "Delete master task assignment (Admin only)",
                "GET /admin-dashboard" => "Get admin dashboard data (admin only)"
            ),
            "authentication" => "Session-based",
            "roles" => array("admin", "programmer", "qc")
        ));
        break;
    default:
        http_response_code(404);
        echo json_encode(array(
            "message" => "Endpoint not found: " . $endpoint,
            "available_endpoints" => array(
                "login", "logout", "check-auth", "programmers", 
                "qc-personnel", "tasks", "master-tasks", "upload-master-tasks", 
                "download-template", "update-task-status", "plan-alokasi",
                "programmer-qc-assignments", "master-task-assignments",
                "admin-dashboard"
            )
        ));
        break;
}
?>