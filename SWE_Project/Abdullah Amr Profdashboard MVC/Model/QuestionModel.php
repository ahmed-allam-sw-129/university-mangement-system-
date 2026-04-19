<?php
require_once '../Model/ModelDatabase.php';

class QuestionModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
// QuestionModel.php - حذف date_added
public function addQuestion($course_id, $professor_id, $question_text) {
    $sql = "INSERT INTO `questions` (question_text, course_id, professor_id) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($this->conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sii", $question_text, $course_id, $professor_id);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }
    return false;
}

public function getQuestionsByProfessor($professor_id) {
    $sql = "SELECT q.question_text, s.subject_code as Code 
            FROM `questions` q
            JOIN `courses` c ON q.course_id = c.course_id
            JOIN `subject` s ON c.Subject = s.subject_id
            WHERE q.professor_id = ?";
    
    $stmt = mysqli_prepare($this->conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $professor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $questions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $questions[] = $row;
    }
    
    mysqli_stmt_close($stmt);
    return $questions;
}
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>