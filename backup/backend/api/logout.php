<?php
// api/logout.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../auth_middleware.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        if (Auth::logout()) {
            http_response_code(200);
            echo json_encode(array("message" => "Logout successful."));
        } else {
            http_response_code(500);
            echo json_encode(array("message" => "Logout failed."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>