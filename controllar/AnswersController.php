<?php

// AnswersController.php

class AnswersController {
    private $model;
    private $conn;

    public function __construct($conn) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
            header('location: ../view/Login.php');
            exit();
        }

        $this->conn = $conn;
        $this->model = new StudentModel($this->conn);
    }
  
    public function handleRequest() {
      $message = '';
        $error = '';

        // --- التعامل مع رفع الملفات (POST) ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question_id']) && isset($_FILES['answer_file'])) {
            $result = $this->uploadAction();
            $message = $result['message'];
            $error = $result['error'];
        }

        // --- جلب الأسئلة (GET) ---
        $student_id = $_SESSION['user_id'];
        $questions_result = $this->model->getStudentQuestions($student_id);

        $questions_data = [];
        if ($questions_result->num_rows > 0) {
            while ($row = $questions_result->fetch_assoc()) {
                $questions_data[] = $row;
            }
        }

        $this->conn->close();

        // تضمين ملف العرض
        require '../view/answers_view.php';
    }

    private function uploadAction() {
        $student_id = $_SESSION['user_id'];
        $question_id = (int)$_POST['question_id'];
        $message = '';
        $error = '';
        $target_dir = "uploads/answers/";
        $uploadOk = 1;
        
        $file_name = $_FILES["answer_file"]["name"];
        $file_tmp_name = $_FILES["answer_file"]["tmp_name"];
        $file_size = $_FILES["answer_file"]["size"];
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $fileType = strtolower($file_extension);

        // إنشاء اسم ملف فريد
        $target_file = $target_dir . $student_id . "_" . $question_id . "_" . time() . "." . $file_extension;

        // إنشاء المجلد إذا لم يكن موجوداً
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // التحقق من حجم الملف
        if ($file_size > 5000000) {
            $error = "Sorry, your file is too large (max 5MB).";
            $uploadOk = 0;
        }

        // التحقق من نوع الملف
        if($fileType != "pdf" && $fileType != "doc" && $fileType != "docx" && $fileType != "zip") {
            $error = "Sorry, only PDF, DOC, DOCX, & ZIP files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            $error = "File was not uploaded. " . $error;
        } else {
            // رفع الملف
            if (move_uploaded_file($file_tmp_name, $target_file)) {
                // حفظ المسار في قاعدة البيانات
                if ($this->model->uploadAnswer($student_id, $question_id, $target_file)) {
                    $message = "Your answer for question ID: " . $question_id . " has been uploaded and submitted successfully.";
                } else {
                     $error = "File uploaded, but there was an error saving the path to the database.";
                }
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        }
        
        return ['message' => $message, 'error' => $error];
    }
}

// --- الاستخدام (تأكد من وجود الملفات في المسارات المحددة) ---
require '../model/StudentModel.php';
require '../database/connect.php';


$controller = new AnswersController($conn);
$controller->handleRequest();
?>