<?php

class StudentModel {
    private $conn;

    // يتم تمرير اتصال قاعدة البيانات عند إنشاء الكائن
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // --- Enrollment Logic ---

    public function isEnrolled($student_id, $course_id) {
        $check_sql = "SELECT * FROM enrollment WHERE student_id = ? AND course_id = ?";
        $check_stmt = $this->conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $student_id, $course_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        return $result->num_rows > 0;
    }

    public function enrollStudent($student_id, $course_id) {
        $enroll_sql = "INSERT INTO enrollment (student_id, course_id) VALUES (?, ?)";
        $enroll_stmt = $this->conn->prepare($enroll_sql);
        $enroll_stmt->bind_param("ii", $student_id, $course_id);
        return $enroll_stmt->execute();
    }

    // --- Fetch Courses and Timetable ---

    public function getAllCourses() {
        $courses_sql = "
            SELECT 
                l.level_no, 
                s.subject_code, 
                s.subject_name, 
                c.course_id
            FROM 
                courses c
            JOIN 
                subject s ON c.Subject = s.subject_id
            JOIN 
                level l ON s.level = l.level_id
            ORDER BY 
                l.level_id, s.subject_name
        ";
        $courses_result = $this->conn->query($courses_sql);

        $courses_by_level = [];
        if ($courses_result->num_rows > 0) {
            while ($row = $courses_result->fetch_assoc()) {
                $courses_by_level[$row['level_no']][] = $row;
            }
        }
        return $courses_by_level;
    }

    public function getTimetable($student_id) {
        $timetable_sql = "
            SELECT 
                s.subject_code, 
                s.subject_name, 
                c.Start_time, 
                c.Room, 
                c.Day_of_week
            FROM 
                enrollment e
            JOIN 
                courses c ON e.course_id = c.course_id
            JOIN 
                subject s ON c.Subject = s.subject_id
            WHERE 
                e.student_id = ?
            ORDER BY 
                FIELD(c.Day_of_week, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), 
                c.Start_time
        ";
        $timetable_stmt = $this->conn->prepare($timetable_sql);
        $timetable_stmt->bind_param("i", $student_id);
        $timetable_stmt->execute();
        return $timetable_stmt->get_result();
    }

    // --- Answer Submission Logic ---

    public function uploadAnswer($student_id, $question_id, $target_file) {
        $check_submission_sql = "SELECT answer_id FROM answerfile WHERE student_id = ? AND question_id = ?";
        $check_stmt = $this->conn->prepare($check_submission_sql);
        $check_stmt->bind_param("ii", $student_id, $question_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            // Update
            $update_sql = "UPDATE answerfile SET answer_file_path = ? WHERE student_id = ? AND question_id = ?";
            $update_stmt = $this->conn->prepare($update_sql);
            $update_stmt->bind_param("sii", $target_file, $student_id, $question_id);
            return $update_stmt->execute();
        } else {
            // Insert
            $insert_sql = "INSERT INTO answerfile (question_id, student_id, answer_file_path) VALUES (?, ?, ?)";
            $insert_stmt = $this->conn->prepare($insert_sql);
            $insert_stmt->bind_param("iis", $question_id, $student_id, $target_file);
            return $insert_stmt->execute();
        }
    }

    // --- Fetch Questions ---

    public function getStudentQuestions($student_id) {
        $questions_sql = "
            SELECT 
                q.question_id, 
                q.question_text, 
                s.subject_name, 
                s.subject_code,
                (SELECT answer_file_path FROM answerfile WHERE student_id = ? AND question_id = q.question_id) AS submitted_file
            FROM 
                questions q
            JOIN 
                courses c ON q.course_id = c.course_id
            JOIN 
                subject s ON c.Subject = s.subject_id
            WHERE 
                c.course_id IN (SELECT course_id FROM enrollment WHERE student_id = ?)
            ORDER BY 
                s.subject_name, q.question_id
        ";
        $questions_stmt = $this->conn->prepare($questions_sql);
        $questions_stmt->bind_param("ii", $student_id, $student_id);
        $questions_stmt->execute();
        return $questions_stmt->get_result();
    }

    // --- Fetch Transcript ---

    public function getTranscriptData($student_id) {
        $transcript_sql = "
            SELECT 
                s.subject_name AS Course, 
                s.subject_code AS Code, 
                g.grade AS Grade,
                '3' AS Credit_Hours 
            FROM 
                enrollment e
            JOIN 
                courses c ON e.course_id = c.course_id
            JOIN 
                subject s ON c.Subject = s.subject_id
            LEFT JOIN 
                grades g ON e.course_id = g.course_id AND e.student_id = g.student_id
            WHERE 
                e.student_id = ?
            ORDER BY 
                s.subject_name
        ";
        $transcript_stmt = $this->conn->prepare($transcript_sql);
        $transcript_stmt->bind_param("i", $student_id);
        $transcript_stmt->execute();
        return $transcript_stmt->get_result();
    }
}
?>