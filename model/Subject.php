<?php

class Subject {
    private $conn;

    public function __construct($mysqli_connection) {
        $this->conn = $mysqli_connection;
    }

    public function add($name, $code, $desc, $level, $semester) {
        $stmt = $this->conn->prepare(
            "INSERT INTO subject (subject_name, subject_code, description, level, semester)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssii", $name, $code, $desc, $level, $semester);
        $stmt->execute();
        $stmt->close();
    }

    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM subject WHERE subject_id = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
   return $ok;
}
    // public function delete($id) {
    //     $stmt = $this->conn->prepare("DELETE FROM subject WHERE subject_id = ?");
    //     $stmt->bind_param("i", $id);
    //     $stmt->execute();
    //     $stmt->close();
    // }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM subject ORDER BY subject_id DESC");
        $subjects = [];
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
        }
        return $subjects;
    }

    public static function levelText($lvl) {
        switch ($lvl) {
            case 1: return "Level 1";
            case 2: return "Level 2";
            case 3: return "Level 3";
            case 4: return "Level 4";
            default: return "Unknown";
        }
    }

    public static function semesterText($sem) {
        return "Semester ".$sem;
 }
}
?>