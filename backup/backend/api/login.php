<?php
// api/login.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../config/database.php';
include_once '../auth_middleware.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->email) && !empty($data->password)) {
            $email = filter_var($data->email, FILTER_SANITIZE_EMAIL);
            $password = $data->password;
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(array("message" => "Invalid email format."));
                break;
            }
            
            $result = Auth::login($email, $password, $db);
            
            if ($result['success']) {
                http_response_code(200);
                echo json_encode(array(
                    "message" => "Login successful.",
                    "user" => $result['user']
                ));
            } else {
                http_response_code(401);
                echo json_encode(array("message" => $result['message']));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Email and password are required."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>