<?php
// session_start();

// if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
//     header("Location:../view/Login.php");
//     exit();
// }

// require_once '../database/MDatabase.php';
// require_once '../model/Subject.php';

// $db = new Database();
// $subjectObj = new Subject($db->conn);


// if (isset($_POST['add'])) {
//     $subjectObj->add(
//         $_POST['subject_name'],
//         $_POST['subject_code'],
//         $_POST['description'],
//         $_POST['level'],
//         $_POST['semester']
//     );

//     header("Location:../view/MohamedSubject.php");
//     exit();
// }
// // هنا الحذف هيكون عن طريق ال ajax
// /*يعني بدل ما احذف و يعمل reload لا هنا الحذف هيتعمل من غير ما يحصل refresh للصفحة  */

// if (isset($_POST['ajax_delete'])) {

//     $id = $_POST['subject_id'];
//     $deleted = $subjectObj->delete($id);

//     echo json_encode([
//         "status" => $deleted ? "success" : "error"
//     ]);
//     exit(); 
// }



// // if (isset($_GET['delete'])) {
// //     $subjectObj->delete($_GET['delete']);
// //     header("Location:../view/MohamedSubject.php");
// //     exit();
// // }



// $subjects = $subjectObj->getAll();
// // هنا معرف variable من نوع ال subjects وده اللي هيتسمع في ال view و اخد منه ال table من ال model

// require "../view/MohamedSubject.php";

session_start();

require_once '../database/MDatabase.php';
require_once '../model/Subject.php';

class SubjectController {

    private $db;
    private $subject;

    public function __construct() {

        // حماية الوصول
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
            header("Location:../view/Login.php");
            exit();
        }

        $this->db = new Database();
        $this->subject = new Subject($this->db->conn);

        $this->handleRequests();
    }

    private function handleRequests() {

        // 1) إضافة Subject
        if (isset($_POST['add'])) {
            $this->add();
        }

        // 2) حذف باستخدام AJAX
        if (isset($_POST['ajax_delete'])) {
            $this->deleteAjax();
        }

        // 3) تحميل الصفحة للعرض
        $this->loadPage();
    }

    private function add() {
        $this->subject->add(
            $_POST['subject_name'],
            $_POST['subject_code'],
            $_POST['description'],
            $_POST['level'],
            $_POST['semester']
        );

        header("Location: ../view/MohamedSubject.php?msg=added");
        exit();
    }

    private function deleteAjax() {
        $id = $_POST['subject_id'];

        $deleted = $this->subject->delete($id);

        echo json_encode([
            "status" => $deleted ? "success" : "error"
        ]);
        exit();
    }

    private function loadPage() {
        $subjects = $this->subject->getAll();
        require "../view/MohamedSubject.php";
    }
}

// تشغيل الكنترولر
new SubjectController();

?>