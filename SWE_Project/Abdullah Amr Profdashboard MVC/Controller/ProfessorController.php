<?php

require_once '../Model/ProfessorModel.php';
require_once '../Model/CourseModel.php';

class ProfessorController {
    public $professorModel;
    public $courseModel;
    public $professor_id = 1; 
    
    public function __construct() {
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'professor') {
            header("Location: ../view/Login.php");
            exit();
        } 
        $this->professorModel = new ProfessorModel();
        $this->courseModel = new CourseModel();
    }
    
    public function dashboard() {
        $professor = $this->professorModel->getProfessorById($this->professor_id);
        $professor_name = $professor['fname'] . ' ' . $professor['lname'];
        
        require_once '../views/professor/dashboard.php';
    }
    
    public function myCourses() {
        $professor = $this->professorModel->getProfessorById($this->professor_id);
        $professor_name = $professor['fname'] . ' ' . $professor['lname'];
        
        $courses = $this->courseModel->getCoursesByProfessor($this->professor_id);
        
        require_once '../View/MyCoursesView.php';
    }
}
?>