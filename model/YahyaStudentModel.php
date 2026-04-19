<?php

class StudentModel {
    
    private $connection;
    
    
    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function GetAllStudents() {
        $studentQuery = "SELECT student.*, level.level_no 
                        FROM student 
                        LEFT JOIN level ON student.Level = level.level_id 
                        ORDER BY student.Student_id";
        
        $studentRows = $this->connection->query($studentQuery);
        
        $students = array();
        if ($studentRows->num_rows > 0) {
            while ($row = $studentRows->fetch_assoc()) {
                $students[] = $row;
            }
        }
        return $students;
    }
}
?>
