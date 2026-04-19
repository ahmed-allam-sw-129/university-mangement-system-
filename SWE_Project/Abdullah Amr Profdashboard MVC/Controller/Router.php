<?php



if (!isset($_SESSION['professor_id'])) {
    $_SESSION['professor_id'] = 1; 
}

require_once '../Model/ModelDatabase.php';
require_once '../Model/ProfessorModel.php';
require_once '../Model/CourseModel.php';
require_once '../Model/StudentModel.php';
require_once '../Model/GradeModel.php';
require_once '../Model/QuestionModel.php';
require_once '../Model/AnswerModel.php';




$professorModel = new ProfessorModel();
$professor = $professorModel->getProfessorById($_SESSION['professor_id']);
$professor_name = $professor['fname'] . ' ' . $professor['lname'];

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

$gradeModel = new GradeModel();

switch ($action) {
    case 'dashboard':
       
        include '../View/ProfessorDashboardView.php';
        break;
        
    case 'my_courses':

        $courseModel = new CourseModel();
        $courses = $courseModel->getCoursesByProfessor($_SESSION['professor_id']);
        
        include '../View/MyCoursesView.php';
        break;
        
    case 'students_grades':
       
        $courseModel = new CourseModel();
        $studentModel = new StudentModel();
        $gradeModel = new GradeModel();
        
        
        $selected_course_id = isset($_GET['course_filter']) && is_numeric($_GET['course_filter']) ? (int)$_GET['course_filter'] : null;
        
        $all_courses = $courseModel->getAllCourses();
        
        $students = [];
        $grade_message = null;
        $grade_error = null;
        
       
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_grade') {
            if (isset($_POST['student_id'], $_POST['course_id'], $_POST['new_grade']) && 
                is_numeric($_POST['student_id']) && is_numeric($_POST['course_id'])) {
                
                $student_id = (int)$_POST['student_id'];
                $course_id = (int)$_POST['course_id'];
                $grade_value = trim($_POST['new_grade']);
                
                if ($gradeModel->updateGrade($student_id, $course_id, $grade_value)) {
                    $grade_message = "Grade updated successfully for Student ID: {$student_id}!";
                    $selected_course_id = $course_id; // تأكد من تحديث الـ selected_course_id
                } else {
                    $grade_error = "Error updating grade.";
                }
            } else {
                $grade_error = "Invalid data submitted for grade update.";
            }
        }
        
if ($selected_course_id) {
            $students = $studentModel->getStudentsByCourse($selected_course_id);
            if (empty($students)) {
               
            }
        }
        
      
        include '../View/Students&GradesView.php';
        break;
        
    case 'questions_tasks':
       
        $courseModel = new CourseModel();
        $questionModel = new QuestionModel();
        
        $courses = $courseModel->getAllCourses();
        $message = null;
        $error = null;
        
        // معالجة إضافة سؤال جديد
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_question') {
            if (isset($_POST['course_id'], $_POST['question_text']) && 
                !empty($_POST['course_id']) && !empty($_POST['question_text'])) {
                
                $course_id = (int)$_POST['course_id'];
                $question_text = trim($_POST['question_text']);
                
                if ($questionModel->addQuestion($course_id, $_SESSION['professor_id'], $question_text)) {
                    $message = "Question added successfully!";
                } else {
                    $error = "Error adding question.";
                }
            } else {
                $error = "Please fill out all required fields.";
            }
        }
        
        // احصل على قائمة الأسئلة
        $questions = $questionModel->getQuestionsByProfessor($_SESSION['professor_id']);
        
        include '../View/QuestionsView.php';
        break;
        
case 'view_submissions':
    
    $courseModel = new CourseModel();
    $answerModel = new AnswerModel();
    $gradeModel = new GradeModel();
    
    $selected_course_id = isset($_GET['course_filter']) && is_numeric($_GET['course_filter']) ? (int)$_GET['course_filter'] : null;
    
    $all_courses = $courseModel->getAllCourses();
    
    $submissions = [];
    $grade_message = null;
    $grade_error = null;
    
    // Get all submissions for professor
    if ($selected_course_id) {
        // Get submissions for selected course
        $submissions = $answerModel->getAnswersByCourse($selected_course_id, $_SESSION['professor_id']);
    } else {
        // Get all submissions for professor
        $submissions = $answerModel->getAnswersForProfessor($_SESSION['professor_id']);
    }
    
    
    $grades = [];
    foreach ($submissions as $submission) {
        $grade = $answerModel->getAnswersByCourse($submission['Student_id'], $submission['course_id']);
        $submission['grade_value'] = $grade;
        $grades[] = $submission;
    }
    $submissions = $grades;
    
   
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'grade_submission') {
        if (isset($_POST['student_id'], $_POST['course_id'], $_POST['grade_value']) && 
            is_numeric($_POST['student_id']) && is_numeric($_POST['course_id'])) {
            
            $student_id = (int)$_POST['student_id'];
            $course_id = (int)$_POST['course_id'];
            $grade_value = (float)$_POST['grade_value'];
            
            if ($answerModel->updateAnswerGrade($student_id, $course_id, $grade_value)) {
                $grade_message = "Grade updated successfully for Student ID: {$student_id}!";
                $selected_course_id = $course_id;
                
                
                if ($selected_course_id) {
                    $submissions = $answerModel->getAnswersByCourse($selected_course_id, $_SESSION['professor_id']);
                } else {
                    $submissions = $answerModel->getAnswersForProfessor($_SESSION['professor_id']);
                }
                
               
                
                foreach ($submissions as $submission) {
                    $grade = $answerModel->getAnswersByCourse($submission['Student_id'], $submission['course_id']);
                    $submission['grade_value'] = $grade;
                    $grades[] = $submission;
                }
                $submissions = $grades;
            } else {
                $grade_error = "Error updating grade.";
            }
        } else {
            $grade_error = "Invalid data submitted for grade update.";
        }
    }
    
    include '../View/ViewSubmissionsView.php';
    break;
        
    case 'logout':
       
        session_destroy();
        header('Location: ../../../view/Login.php');
        exit;
        break;
        
    default:
     
        include '../View/ProfessorDashboardView.php';
        break;
}

// تأكد من تمرير المتغيرات المهمة إلى الـViews
if (isset($selected_course_id)) {
    // يتم تمريرها بالفعل من خلال الـ include
}
?>