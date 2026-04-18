<?php
/**
 * Database Configuration
 * Student Payment Management System
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'student_payment_system';
    private $username = 'root';
    private $password = '';
    private $conn;
    
    // School system configuration
    private $school_system = 'S1-S6_L3-L5'; // Can be changed to match your system
    
    public function __construct() {
        $this->school_system = 'S1-S6_L3-L5';
    }
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = str_repeat('?,', count($data) - 1) . '?';
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(array_values($data));
    }
    
    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }
}

// Create database connection
$database = new Database();
$conn = $database->getConnection();
?>
