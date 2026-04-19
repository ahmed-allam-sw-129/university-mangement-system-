<?php

// TranscriptController.php

class TranscriptController {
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
        $student_id = $_SESSION['user_id'];

        // --- جلب بيانات كشف الدرجات ---
        $transcript_result = $this->model->getTranscriptData($student_id);

        $transcript_data = [];
        if ($transcript_result->num_rows > 0) {
            while ($row = $transcript_result->fetch_assoc()) {
                $transcript_data[] = $row;
            }
        }

        $this->conn->close();

        // تضمين ملف العرض
        require '../view/transcript_view.php';
    }
}

// --- الاستخدام (تأكد من وجود الملفات في المسارات المحددة) ---
require '../database/connect.php';
require '../model/StudentModel.php';

$controller = new TranscriptController($conn);
$controller->handleRequest();
?>