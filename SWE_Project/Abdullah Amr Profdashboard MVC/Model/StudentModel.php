<?php
require_once '../Model/ModelDatabase.php';

class StudentModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    public function getStudentsByCourse($course_id) {
        // First, let's test with a simple query
        $test_sql = "SELECT 1 as test";
        $test_stmt = mysqli_prepare($this->conn, $test_sql);
        
        if (!$test_stmt) {
            error_log("Test prepare failed: " . mysqli_error($this->conn));
            return [];
        }
        
        // If test passes, try the real query
        $sql = "SELECT s.Student_id, s.Name,
                       COALESCE(g.grade, '') AS grade_value 
                FROM student s
                JOIN enrollment e ON s.Student_id = e.student_id
                LEFT JOIN grades g ON s.Student_id = g.student_id AND g.course_id = ?
                WHERE e.course_id = ?
                ORDER BY s.Name";
        
        error_log("Executing query for course_id: " . $course_id);
        
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if (!$stmt) {
            $error = mysqli_error($this->conn);
            error_log("SQL Error in StudentModel: " . $error);
            error_log("Query: " . $sql);
            
            // Try alternative table/column names
            return $this->tryAlternativeQuery($course_id);
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $course_id, $course_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return [];
        }
        
        $result = mysqli_stmt_get_result($stmt);
        $students = [];
        
        if ($result) {
            while ($student = mysqli_fetch_assoc($result)) {
                $students[] = $student;
            }
            error_log("Found " . count($students) . " students for course " . $course_id);
        }
        
        mysqli_stmt_close($stmt);
        return $students;
    }
    
    private function tryAlternativeQuery($course_id) {
        // Try simpler query to debug
        $simple_sql = "SELECT Student_id, Name FROM student LIMIT 5";
        $result = mysqli_query($this->conn, $simple_sql);
        
        if (!$result) {
            error_log("Simple query also failed: " . mysqli_error($this->conn));
            return [];
        }
        
        $students = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $row['grade_value'] = '';
            $students[] = $row;
        }
        
        return $students;
    }
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>