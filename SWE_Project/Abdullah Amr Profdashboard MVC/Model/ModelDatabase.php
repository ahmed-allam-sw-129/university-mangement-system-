<?php
require_once '../database.php';

class Database {
    private $conn;
    
    public function __construct() {
        $this->conn = mysqli_connect(
            DatabaseConfig::$host,
            DatabaseConfig::$user,
            DatabaseConfig::$pass,
            DatabaseConfig::$name
        );
        
        if (mysqli_connect_errno()) {
            // Log the error instead of dying
            error_log("Database connection failed: " . mysqli_connect_error());
            $this->conn = false;
        } else {
            $this->conn->set_charset("utf8mb4");
            error_log("Database connected successfully");
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function closeConnection() {
        if ($this->conn) {
            mysqli_close($this->conn);
        }
    }
    
    // Add a method to check connection
    public function isConnected() {
        return $this->conn !== false;
    }
}
?>