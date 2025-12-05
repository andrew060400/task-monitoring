<?php
class User {
    private $conn;
    private $table_name = "users";
    
    public $id;
    public $email;
    public $password;
    public $user_type; // 'programmer' or 'qc'
    public $ref_id; // programmer_id or qc_id
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Login method
    public function login($password) {
        // Find user by email
        $query = "SELECT u.id, u.email, u.password, u.user_type, u.ref_id, 
                CASE WHEN u.user_type = 'programmer' THEN p.name ELSE q.name END as name
                FROM " . $this->table_name . " u
                LEFT JOIN programmers p ON u.user_type = 'programmer' AND u.ref_id = p.id
                LEFT JOIN qc_personnel q ON u.user_type = 'qc' AND u.ref_id = q.id
                WHERE u.email = :email";
        
        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // FOR DEBUG: Print password hash
            error_log("Stored hash: " . $row['password']);
            error_log("Input password: " . $password);
            
            // Temporarily bypass password check for testing
            if ($password == "password123") {  // Just for testing
                return [
                    'id' => $row['id'],
                    'email' => $row['email'],
                    'user_type' => $row['user_type'],
                    'ref_id' => $row['ref_id'],
                    'name' => $row['name']
                ];
            }
            
            // Verify password
            if (password_verify($password, $row['password'])) {
                return [
                    'id' => $row['id'],
                    'email' => $row['email'],
                    'user_type' => $row['user_type'],
                    'ref_id' => $row['ref_id'],
                    'name' => $row['name']
                ];
            }
        }
        
        return false;
    }
    
    // Create a new user
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (email, password, user_type, ref_id) VALUES 
                  (:email, :password, :user_type, :ref_id)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        $this->user_type = htmlspecialchars(strip_tags($this->user_type));
        
        // Bind values
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":user_type", $this->user_type);
        $stmt->bindParam(":ref_id", $this->ref_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Check if user exists by email
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Get user by ID
    public function readOne() {
        $query = "SELECT u.id, u.email, u.user_type, u.ref_id, 
                  CASE WHEN u.user_type = 'programmer' THEN p.name ELSE q.name END as name
                  FROM " . $this->table_name . " u
                  LEFT JOIN programmers p ON u.user_type = 'programmer' AND u.ref_id = p.id
                  LEFT JOIN qc_personnel q ON u.user_type = 'qc' AND u.ref_id = q.id
                  WHERE u.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row;
        }
        
        return false;
    }
}
?>