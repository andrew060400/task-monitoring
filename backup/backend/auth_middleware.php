<?php
// auth_middleware.php - Authentication middleware for role-based access control

class Auth {
    
    public static function requireAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
            http_response_code(401);
            echo json_encode(array("message" => "Authentication required."));
            exit();
        }
        
        return true;
    }
    
    public static function requireAdmin() {
        self::requireAuth();
        
        if (!self::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Admin access required."));
            exit();
        }
        
        return true;
    }
    
    public static function requireProgrammer() {
        self::requireAuth();
        
        if (!self::isProgrammer() && !self::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Programmer access required."));
            exit();
        }
        
        return true;
    }
    
    public static function requireQC() {
        self::requireAuth();
        
        if (!self::isQC() && !self::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "QC access required."));
            exit();
        }
        
        return true;
    }
    
    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    public static function isProgrammer() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'programmer';
    }
    
    public static function isQC() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'qc';
    }
    
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }
    
    public static function getUserRefId() {
        return $_SESSION['user_ref_id'] ?? null;
    }
    
    public static function getUserName() {
        return $_SESSION['user_name'] ?? null;
    }
    
    public static function getUserEmail() {
        return $_SESSION['user_email'] ?? null;
    }
    
    public static function login($email, $password, $db) {
        try {
            $query = "SELECT id, email, password, role, ref_id, name, is_active 
                      FROM users 
                      WHERE email = :email AND is_active = 1";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() === 1) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($password, $user['password'])) {
                    // Start session
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_ref_id'] = $user['ref_id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['login_time'] = time();
                    
                    // Update last login
                    $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = :id";
                    $updateStmt = $db->prepare($updateQuery);
                    $updateStmt->bindParam(':id', $user['id']);
                    $updateStmt->execute();
                    
                    return array(
                        'success' => true,
                        'user' => array(
                            'id' => $user['id'],
                            'email' => $user['email'],
                            'role' => $user['role'],
                            'ref_id' => $user['ref_id'],
                            'name' => $user['name']
                        )
                    );
                } else {
                    return array('success' => false, 'message' => 'Invalid password');
                }
            } else {
                return array('success' => false, 'message' => 'User not found');
            }
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return array('success' => false, 'message' => 'Login failed');
        }
    }
    
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Clear all session variables
        $_SESSION = array();
        
        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
        
        return true;
    }
    
    public static function checkSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if session is valid
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_time'])) {
            return false;
        }
        
        // Check session timeout (24 hours)
        if (time() - $_SESSION['login_time'] > 86400) {
            self::logout();
            return false;
        }
        
        return true;
    }
    
    // Validate that user can access specific resource
    public static function canAccessTask($task_programmer_id, $task_qc_id) {
        if (self::isAdmin()) {
            return true;
        }
        
        if (self::isProgrammer()) {
            return intval(self::getUserRefId()) === intval($task_programmer_id);
        }
        
        if (self::isQC()) {
            return intval(self::getUserRefId()) === intval($task_qc_id);
        }
        
        return false;
    }
    
    // Check if user can modify task
    public static function canModifyTask($task_programmer_id) {
        if (self::isAdmin()) {
            return true;
        }
        
        if (self::isProgrammer()) {
            return intval(self::getUserRefId()) === intval($task_programmer_id);
        }
        
        return false;
    }
    
    // Check if user can update task status
    public static function canUpdateTaskStatus($task_qc_id, $current_status = null) {
        if (self::isAdmin()) {
            return true;
        }
        
        if (self::isQC()) {
            // QC can only update tasks assigned to them
            if (intval(self::getUserRefId()) !== intval($task_qc_id)) {
                return false;
            }
            
            // QC cannot update BELUM_DIKERJAKAN tasks
            if ($current_status === 'BELUM_DIKERJAKAN') {
                return false;
            }
            
            return true;
        }
        
        return false;
    }
}
?>