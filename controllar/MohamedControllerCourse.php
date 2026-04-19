 <?php


session_start();

require_once '../database/MDatabase.php';
require_once '../model/Course.php';

class MoohamedCourseController
{
    private $db;
    private $course;

    public function __construct()
    {
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
            header("Location: ../view/Login.php");
            exit();
        }

       
        $this->db = new Database();
        $this->course = new Course($this->db->conn);
    }

       public function addCourse()
    {
        if (isset($_POST["add"])) {

            $subject   = $_POST["subject"];
            $professor = $_POST["professor"];
            $time      = $_POST["time"];
            $day       = $_POST["day"];
            $room      = $_POST["room"];

            $result = $this->course->addCourse($subject, $professor, $time, $day, $room);

            header("Location: ../view/Mohamedcourse.php?msg=$result");
            exit();
        }
    }

   
    public function deleteCourse()
    {
        if (isset($_GET["delete"])) {

            $id = $_GET["delete"];
            $this->course->deleteCourse($id);

            header("Location: ../view/Mohamedcourse.php?deleted=1");
            exit();
        }
    }

  
    public function logout()
    {
        if (isset($_GET["logout"])) {
            session_destroy();
            header("Location: ../view/Login.php");
            exit();
        }
    }

   
    public function showView()
    {
        $courses = $this->course->getAllCourses();
        require "../view/Mohamedcourse.php";
    }
}





$controller = new MoohamedCourseController();

$controller->addCourse();
$controller->deleteCourse();
$controller->logout();
$controller->showView();


?>
