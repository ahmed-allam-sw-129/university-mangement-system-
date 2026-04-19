<?php

// CourseController.php

class CourseController {
    private $model;
    private $conn;

    public function __construct($conn) {
        // تأكد من بدء الجلسة في ملف Bootstrap أو Controller الرئيسي
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // التحقق من صلاحية المستخدم
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
            header('location: ../view/Login.php');
            exit();
        }

        $this->conn = $conn;
        // افتراض أن StudentModel.php قد تم تضمينه مسبقاً (require "../models/StudentModel.php";)
        $this->model = new StudentModel($this->conn);
    }

    public function handleRequest() {
        $message = $_SESSION['message'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['message']);
        unset($_SESSION['error']);
        
        // --- التعامل مع طلبات التسجيل (POST) ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
            $this->enrollAction();
        }

        // --- جلب وعرض البيانات (GET) ---
        $student_id = $_SESSION['user_id'];

        // 1. جلب جميع الدورات
        $courses_by_level = $this->model->getAllCourses();

        // 2. جلب جدول المواعيد
        $timetable_data_array = $this->getFormattedTimetable($student_id);
        
        // تفكيك البيانات للـ View
        $timetable_data = $timetable_data_array['timetable_data'];
        $formatted_time_slots = $timetable_data_array['formatted_time_slots'];
        $days = $timetable_data_array['days'];

        $this->conn->close();

        // تضمين ملف العرض مع تمرير البيانات
        require '../view/courses_view.php';
    }

    private function enrollAction() {
        $student_id = $_SESSION['user_id'];
        $course_id = (int)$_POST['course_id'];
        $message = '';
        $error = '';

        if ($this->model->isEnrolled($student_id, $course_id)) {
            $error = "You are already enrolled in this course.";
        } else {
            if ($this->model->enrollStudent($student_id, $course_id)) {
                $message = "Successfully enrolled in the course!";
            } else {
                $error = "Error during enrollment: " . $this->conn->error;
            }
        }
        
        // إعادة التوجيه لمنع إعادة إرسال النموذج (Post/Redirect/Get pattern)
        $_SESSION['message'] = $message;
        $_SESSION['error'] = $error;
        header("Location: ../controllar/CourseController.php");
        exit();
    }

    private function getFormattedTimetable($student_id) {
        $timetable_result = $this->model->getTimetable($student_id);

        $timetable_data = [];
        $time_slots = [];
        $days = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday'];

        if ($timetable_result->num_rows > 0) {
            while ($row = $timetable_result->fetch_assoc()) {
                $start_time = date("H:i", strtotime($row['Start_time']));
                $course_info = $row['subject_code'] . '<br>' . $row['subject_name'] . '<br>Room: ' . $row['Room'];
                $timetable_data[$start_time][$row['Day_of_week']] = $course_info;
                if (!in_array($start_time, $time_slots)) {
                    $time_slots[] = $start_time;
                }
            }
            sort($time_slots);
        }

        // تنسيق فترات الوقت
        $formatted_time_slots = [];
        foreach ($time_slots as $start_time) {
            // يفترض أن الحصة مدتها ساعتين (7200 ثانية)
            $end_time = date('H:i', strtotime($start_time) + 7200); 
            $formatted_time_slots[$start_time] = date('G:i', strtotime($start_time)) . ' - ' . date('G:i', strtotime($end_time));
        }

        return [
            'timetable_data' => $timetable_data,
            'formatted_time_slots' => $formatted_time_slots,
            'days' => $days
        ];
    }
}

// --- الاستخدام (تأكد من وجود الملفات في المسارات المحددة) ---
require "../model/StudentModel.php";
require "../database/connect.php";


$controller = new CourseController($conn);
$controller->handleRequest();
?>