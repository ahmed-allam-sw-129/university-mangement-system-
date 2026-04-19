<?php
require_once '../Model/ModelDatabase.php';

class ProfessorModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    public function getProfessorById($professor_id) {
        $sql = "SELECT fname, lname FROM professor WHERE professor_id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $professor_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $professor = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $professor;
    }
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>