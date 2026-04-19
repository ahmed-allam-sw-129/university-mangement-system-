<?php
class Course {

    private $db;

    public function __construct($connection) {
        $this->db = $connection;
    }

    // إضافة كورس بعد التحقق
    public function addCourse($subject, $professor, $time, $day, $room) {

        // Check duplicate
        $check = $this->db->query("
            SELECT * FROM courses 
            WHERE professor='$professor' AND Start_time='$time' AND Day_of_week='$day'
        ");

        if ($check->num_rows > 0) {
            return "duplicate";
        }

        // Insert course
        $this->db->query("
            INSERT INTO courses (subject, professor, Start_time, Day_of_week, Room)
            VALUES ('$subject', '$professor', '$time', '$day', '$room')
        ");

        return "added";
    }

    // حذف كورس
    public function deleteCourse($id) {
        $this->db->query("DELETE FROM courses WHERE course_id = $id");
    }

    // جلب جميع الكورسات ب JOIN
    public function getAllCourses() {
        return $this->db->query("
            SELECT c.*, 
            p.fname,
            p.lname,
                   s.subject_name
            FROM courses c
            LEFT JOIN professor p ON c.professor = p.professor_id
            LEFT JOIN subject s ON c.subject = s.subject_id
            ORDER BY c.course_id DESC
        ");
 }

}
?>