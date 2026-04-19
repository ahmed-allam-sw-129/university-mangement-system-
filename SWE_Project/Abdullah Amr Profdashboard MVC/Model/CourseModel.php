<?php
require_once '../Model/ModelDatabase.php';

class CourseModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    public function getCoursesByProfessor($professor_id) {
        $sql = "SELECT c.course_id, s.subject_name as Subject, s.subject_code as Code, 
                       c.Room, c.Day_of_week as Day, c.Start_time as Time,
                       (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.course_id) as Students
                FROM courses c
                JOIN subject s ON c.Subject = s.subject_id
                WHERE c.Professor = ?
                ORDER BY s.subject_name ASC";
        
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $professor_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $courses = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        return $courses;
    }
    
    public function getAllCourses() {
        $sql = "SELECT c.course_id, s.subject_name as Subject, s.subject_code as Code, 
                       c.Room, c.Day_of_week as Day, c.Start_time as Time,
                       (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.course_id) as Students
                FROM courses c
                JOIN subject s ON c.Subject = s.subject_id
                ORDER BY s.subject_name ASC";
        
        $result = mysqli_query($this->conn, $sql);
        $courses = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
        
        return $courses;
    }
    
    public function getCourseById($course_id) {
        $sql = "SELECT c.course_id, s.subject_name, s.subject_code as Code 
                FROM courses c 
                JOIN subject s ON c.Subject = s.subject_id 
                WHERE c.course_id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $course_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $course = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $course;
    }
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>