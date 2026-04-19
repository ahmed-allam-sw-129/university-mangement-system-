<?php

class StudentController {
    
    private $model;
    
    public function __construct($connection) {

         $this->model = new StudentModel($connection);
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
            header("Location: ../view/Login.php");
            exit();
        }

        
    }
    
    public function ShowPage() {
        
        $data = $this->model->GetAllStudents();
        
        require_once '../view/YahyaStudentView.php';
    }
}
?>
