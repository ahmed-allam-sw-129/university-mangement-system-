<?php

session_start();


 require "../database/connect.php";
if (isset($_POST['login_submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $password = $_POST['Password'];

   
    $stmt_student = $conn->prepare("SELECT Student_id, Password, Name FROM student WHERE Email = ?");
    $stmt_student->bind_param("s", $email);
    $stmt_student->execute();
    $result_student = $stmt_student->get_result();

   

    if ($result_student->num_rows == 1) {
        $user = $result_student->fetch_assoc();

        
        if (password_verify($password, $user['Password'])) {
            $_SESSION['user_id'] = $user['Student_id'];
            $_SESSION['user_type'] = 'student';
            $_SESSION['fullname'] = $user['Name'];
          header('location: ../controllar/CourseController.php');
            exit();
        } else{
            echo 'the password is incorrect';
        }
    }
    // ... (بقية الكود)
    $stmt_student->close();


    
    $stmt_prof = $conn->prepare("SELECT professor_id, Password, fname, lname FROM professor WHERE username = ?");
    $stmt_prof->bind_param("s", $email);
    $stmt_prof->execute();
    $result_prof = $stmt_prof->get_result();

    if ($result_prof->num_rows == 1) {
        $user = $result_prof->fetch_assoc();
        
        if ($password === $user['Password']) {
            $_SESSION['user_id'] = $user['professor_id'];
            $_SESSION['user_type'] = 'professor';
            $_SESSION['fullname'] = $user['fname'] . ' ' . $user['lname'];
            header('location: ../SWE_Project/Abdullah Amr Profdashboard MVC/View/ProfessorDashboardView.php');
            exit();
        }
    }
    $stmt_prof->close();


    
    $stmt_admin = $conn->prepare("SELECT admin_id, password FROM admin WHERE email = ?");
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    if ($result_admin->num_rows == 1) {
        $user = $result_admin->fetch_assoc();
        
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['admin_id'];
            $_SESSION['user_type'] = 'admin';
            $_SESSION['fullname'] = 'Admin';
            header('location: ../view/ahmedview.php');
            exit();
        }
    }
    $stmt_admin->close();


  
    echo "
<script>
    alert('البريد الإلكتروني أو كلمة المرور غير صحيحة');
    window.location.href = '../view/login.php';
</script>
";
exit();
}
?>