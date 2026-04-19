<?php
require_once '../Model/ModelDatabase.php';

class GradeModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    public function updateGrade($student_id, $course_id, $grade_value) {
       $upsert_sql = "INSERT INTO `grades` (student_id, course_id, grade) 
                       VALUES (?, ?, ?)
                       ON DUPLICATE KEY UPDATE 
                       grade = VALUES(grade)";
        
        $stmt = mysqli_prepare($this->conn, $upsert_sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iis", $student_id, $course_id, $grade_value);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return $result;
        }
        return false;
    }
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>