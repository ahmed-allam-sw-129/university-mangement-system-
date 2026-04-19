<?php
require_once '../Model/ModelDatabase.php';

class AnswerModel {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    

    public function getAnswersForProfessor($professor_id) {

        $sql = "SELECT 
                    af.answer_id,
                    af.answer_file_path,
                    s.Student_id,
                    s.Name as student_name,
                    q.question_id,
                    q.question_text,
                    q.course_id,
                    c.course_id,
                    sub.subject_name,
                    sub.subject_code,
                    IFNULL(g.grade, '') as grade_value
                FROM answerfile af
                JOIN student s ON af.student_id = s.Student_id
                JOIN questions q ON af.question_id = q.question_id
                JOIN courses c ON q.course_id = c.course_id
                JOIN subject sub ON c.Subject = sub.subject_id
                LEFT JOIN grades g ON (s.Student_id = g.student_id AND c.course_id = g.course_id)
                WHERE q.professor_id = ?
                ORDER BY af.answer_id DESC";
        
        error_log("Getting answer files for professor ID: " . $professor_id);
        
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if (!$stmt) {
            error_log("SQL Prepare failed: " . mysqli_error($this->conn));
           
            return [];
        }
        
        mysqli_stmt_bind_param($stmt, "i", $professor_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            error_log("SQL Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return [];
        }
        
        $result = mysqli_stmt_get_result($stmt);
        $answers = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            
            $row['file_name'] = basename($row['answer_file_path']);
            $answers[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        
        error_log("Found " . count($answers) . " answer files in database");
        
        return $answers;
    }
    
       public function getAnswersByCourse($course_id, $professor_id) {
        $sql = "SELECT 
                    af.answer_id,
                    af.answer_file_path,
                    s.Student_id,
                    s.Name as student_name,
                    q.question_id,
                    q.question_text,
                    q.course_id,
                    c.course_id,
                    sub.subject_name,
                    sub.subject_code,
                    IFNULL(g.grade, '') as grade_value
                FROM answerfile af
                JOIN student s ON af.student_id = s.Student_id
                JOIN questions q ON af.question_id = q.question_id
                JOIN courses c ON q.course_id = c.course_id
                JOIN subject sub ON c.Subject = sub.subject_id
                LEFT JOIN grades g ON (s.Student_id = g.student_id AND c.course_id = g.course_id)
                WHERE c.course_id = ? AND q.professor_id = ?
                ORDER BY af.answer_id DESC";
        
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if (!$stmt) {
            error_log("SQL Prepare failed for course query: " . mysqli_error($this->conn));
            return [];
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $course_id, $professor_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            error_log("SQL Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return [];
        }
        
        $result = mysqli_stmt_get_result($stmt);
        $answers = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
          
            $row['file_name'] = basename($row['answer_file_path']);
            $answers[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        
        return $answers;
    }
    
    
    public function updateAnswerGrade($student_id, $course_id, $grade_value) {
      
        $check_sql = "SELECT grade_id FROM grades WHERE student_id = ? AND course_id = ?";
        $check_stmt = mysqli_prepare($this->conn, $check_sql);
        
        if (!$check_stmt) {
            error_log("Check grade prepare failed: " . mysqli_error($this->conn));
            return false;
        }
        
        mysqli_stmt_bind_param($check_stmt, "ii", $student_id, $course_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if (mysqli_num_rows($check_result) > 0) {
       
            $update_sql = "UPDATE grades SET grade = ? WHERE student_id = ? AND course_id = ?";
            $update_stmt = mysqli_prepare($this->conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "dii", $grade_value, $student_id, $course_id);
            $result = mysqli_stmt_execute($update_stmt);
            mysqli_stmt_close($update_stmt);
        } else {
         
            $insert_sql = "INSERT INTO grades (student_id, course_id, grade) VALUES (?, ?, ?)";
            $insert_stmt = mysqli_prepare($this->conn, $insert_sql);
            mysqli_stmt_bind_param($insert_stmt, "iid", $student_id, $course_id, $grade_value);
            $result = mysqli_stmt_execute($insert_stmt);
            mysqli_stmt_close($insert_stmt);
        }
        
        mysqli_stmt_close($check_stmt);
        return $result;
    }
    
    
    public function testConnection() {
        error_log("Testing database connection...");
        
       
        $test_sql = "SHOW TABLES LIKE 'answerfile'";
        $result = mysqli_query($this->conn, $test_sql);
        
        if (mysqli_num_rows($result) > 0) {
            error_log("Table 'answerfile' exists");
            
            
            $desc_sql = "DESCRIBE answerfile";
            $desc_result = mysqli_query($this->conn, $desc_sql);
            
            $columns = [];
            while ($row = mysqli_fetch_assoc($desc_result)) {
                $columns[] = $row['Field'];
            }
            
            error_log("answerfile columns: " . implode(', ', $columns));
            
         
            $count_sql = "SELECT COUNT(*) as count FROM answerfile";
            $count_result = mysqli_query($this->conn, $count_sql);
            $count_row = mysqli_fetch_assoc($count_result);
            
            error_log("answerfile has " . $count_row['count'] . " rows");
            
            return [
                'table_exists' => true,
                'columns' => $columns,
                'row_count' => $count_row['count']
            ];
        } else {
            error_log("Table 'answerfile' does NOT exist");
            return ['table_exists' => false];
        }
    }
    
    public function __destruct() {
        $this->db->closeConnection();
    }
}
?>