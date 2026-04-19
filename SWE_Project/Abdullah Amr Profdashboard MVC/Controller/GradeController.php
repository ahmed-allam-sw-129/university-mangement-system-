<?php

require_once '../Model/ProfessorModel.php';
require_once '../Model/CourseModel.php';
require_once '../Model/StudentModel.php';
require_once '../Model/GradeModel.php';

class GradeController {
public $professorModel;
    public $courseModel;
    public $studentModel;
    public $gradeModel;
    public $professor_id = 1;
    
    public function __construct() {
       
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'professor') {
            header("Location: ../view/Login.php");
            exit();
        }  
        $this->professorModel = new ProfessorModel();
        $this->courseModel = new CourseModel();
        $this->studentModel = new StudentModel();
        $this->gradeModel = new GradeModel();
    }
    
    public function studentsGrades() {
        $professor = $this->professorModel->getProfessorById($this->professor_id);
        $professor_name = $professor['fname'] . ' ' . $professor['lname'];
        
        $selected_course_id = isset($_GET['course_filter']) && is_numeric($_GET['course_filter']) ? (int)$_GET['course_filter'] : null;
        $all_courses = $this->courseModel->getAllCourses();
        
        $students = [];
        if ($selected_course_id) {
            $students = $this->studentModel->getStudentsByCourse($selected_course_id);
        }
        
        
        $grade_message = null;
        $grade_error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_grade') {
            if (isset($_POST['student_id'], $_POST['course_id'], $_POST['new_grade']) && 
                is_numeric($_POST['student_id']) && is_numeric($_POST['course_id'])) {
                
                $student_id = (int)$_POST['student_id'];
                $course_id = (int)$_POST['course_id'];
                $grade_value = trim($_POST['new_grade']);
                
                if ($this->gradeModel->updateGrade($student_id, $course_id, $grade_value)) {
                    $grade_message = "Grade updated successfully for Student ID: {$student_id}!";
                    // Refresh students data
                    $students = $this->studentModel->getStudentsByCourse($course_id);
                    $selected_course_id = $course_id;
                } else {
                    $grade_error = "Error updating grade.";
                }
            } else {
                $grade_error = "Invalid data submitted for grade update.";
            }
        }
        
        require_once '../View/Students&Grades.php';
    }
}
?>