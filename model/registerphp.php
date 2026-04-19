 <?php
// require "../database/connect.php";
// if (isset($_POST['sign_up'])) {
//     $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
//     $age_student = mysqli_real_escape_string($conn, $_POST['age_student']);
//     $email_student = mysqli_real_escape_string($conn, $_POST['email_student']);
//     $phone = mysqli_real_escape_string($conn, $_POST['phone']);
//     $level = mysqli_real_escape_string($conn, $_POST['level']);
//     $pass = $_POST['pass'];
//     $cpass = $_POST['cpass'];

//     if ($pass != $cpass) {
//         echo '<script>alert("كلمة المرور وتأكيد كلمة المرور غير متطابقين.");</script>';
//     } else {
//         $query_check = "SELECT * FROM student WHERE Email='$email_student'";
//         $result_check = mysqli_query($conn, $query_check);

//         if (mysqli_num_rows($result_check) > 0) {
//             echo '<script>alert("هذا البريد الإلكتروني مسجل بالفعل. يرجى استخدام بريد إلكتروني آخر.");</script>';
//         } else {
//             $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

//             $query_insert = "INSERT INTO student (Name, Age, Email, Phone, Level, Password) 
//                              VALUES ('$fullname', '$age_student', '$email_student', '$phone', '$level', '$hashed_password')";

//             if (mysqli_query($conn, $query_insert)) {
//                 echo '<script>alert("تم التسجيل بنجاح! سيتم تحويلك لصفحة الدخول."); window.location.href="../view/Login.php";</script>';
                
//             } else {
//                 echo '<script>alert("حدث خطأ أثناء التسجيل: ' . mysqli_error($con) . '");</script>';
//             }
//         }
//     }
// }

// require "../database/connect.php";

// if (isset($_POST['sign_up'])) {

//     // ✅ تنظيف البيانات
//     $fullname = trim($_POST['fullname']);
//     $age_student = trim($_POST['age_student']);
//     $email_student = trim($_POST['email_student']);
//     $phone = trim($_POST['phone']);
//     $level = trim($_POST['level']);
//     $pass = $_POST['pass'];
//     $cpass = $_POST['cpass'];

//     // ✅ 1) التأكد إن كل الحقول مليانة
//     if (
//         empty($fullname) || empty($age_student) || empty($email_student) ||
//         empty($phone) || empty($level) || empty($pass) || empty($cpass)
//     ) {
//         echo '<script>alert("جميع الحقول مطلوبة"); window.history.back();</script>';
//         exit();
//     }

//     // ✅ 2) التأكد من الإيميل
//     if (!filter_var($email_student, FILTER_VALIDATE_EMAIL)) {
//         echo '<script>alert("البريد الإلكتروني غير صالح"); window.history.back();</script>';
//         exit();
//     }

//     // ✅ 3) التأكد من رقم الموبايل (11 رقم)
//     if (strlen($phone) != 11 || !is_numeric($phone)) {
//         echo '<script>alert("رقم الهاتف يجب أن يكون 11 رقم"); window.history.back();</script>';
//         exit();
//     }

//     // ✅ 4) التأكد من تطابق الباسورد
//    if ($pass !== $cpass) {
//     echo '<script>alert("كلمة المرور غير متطابقة"); window.history.back();</script>';
//     exit();
// }

// // ✅ 5) التأكد أن كلمة المرور 6 أحرف على الأقل
// if (strlen($pass) < 6) {
//     echo '<script>alert("كلمة المرور يجب ألا تقل عن 6 أحرف"); window.history.back();</script>';
//    exit();
// }


//     // ✅ 5) التأكد أن الإيميل غير مكرر (Secure)
//     $check = $conn->prepare("SELECT Email FROM student WHERE Email = ?");
//     $check->bind_param("s", $email_student);
//     $check->execute();
//     $result = $check->get_result();

//     if ($result->num_rows > 0) {
//         echo '<script>alert("هذا البريد الإلكتروني مسجل بالفعل"); window.history.back();</script>';
//         exit();
//     }

//     // ✅ 6) تشفير كلمة المرور
//     $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

//     // ✅ 7) إدخال البيانات بطريقة آمنة
//     $stmt = $conn->prepare("INSERT INTO student (Name, Age, Email, Phone, Level, Password) 
//                              VALUES (?, ?, ?, ?, ?, ?)");

//     $stmt->bind_param("sissss", $fullname, $age_student, $email_student, $phone, $level, $hashed_password);

//     if ($stmt->execute()) {
//         echo '<script>
//                 alert("✅ تم التسجيل بنجاح");
//                 window.location.href="../view/Login.php";
//               </script>';
//     } else {
//         echo '<script>alert("❌ حدث خطأ أثناء التسجيل");</script>';
// }
// }

require "../database/connect.php";
session_start();

$errors = [];
$old = [];

if (isset($_POST['sign_up'])) {

    $fullname = trim($_POST['fullname']);
    $age_student = trim($_POST['age_student']);
    $email_student = trim($_POST['email_student']);
    $phone = trim($_POST['phone']);
    $level = trim($_POST['level']);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    // ✅ تخزين القيم القديمة
    $old = $_POST;

    // ✅ Full Name
    if (empty($fullname)) {
        $errors['fullname'] = "الاسم مطلوب";
    } elseif (strlen($fullname) < 3) {
        $errors['fullname'] = "3 أحرف على الأقل";
    }

    // ✅ Age
    if (empty($age_student)) {
        $errors['age_student'] = "العمر مطلوب";
    } elseif ($age_student < 10) {
        $errors['age_student'] = "العمر غير مناسب";
    }

    // ✅ Email
    if (empty($email_student)) {
        $errors['email_student'] = "الإيميل مطلوب";
    } elseif (!filter_var($email_student, FILTER_VALIDATE_EMAIL)) {
        $errors['email_student'] = "إيميل غير صحيح";
    } else {
        $check = $conn->prepare("SELECT Email FROM student WHERE Email = ?");
        $check->bind_param("s", $email_student);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows > 0) {
            $errors['email_student'] = "الإيميل مسجل";
        }
    }

    // ✅ Phone
    if (empty($phone)) {
        $errors['phone'] = "رقم الهاتف مطلوب";
    } elseif (strlen($phone) != 11 || !is_numeric($phone)) {
        $errors['phone'] = "11 رقم فقط";
    }

    // ✅ Level
    if (empty($level)) {
        $errors['level'] = "اختر المستوى";
    }

    // ✅ Password
    if (empty($pass)) {
        $errors['pass'] = "كلمة المرور مطلوبة";
    } elseif (strlen($pass) < 6) {
        $errors['pass'] = "6 أحرف على الأقل";
    }

    // ✅ Confirm Password
    if (empty($cpass)) {
        $errors['cpass'] = "التأكيد مطلوب";
    } elseif ($pass !== $cpass) {
        $errors['cpass'] = "غير متطابقة";
    }

    // ✅ لو في أخطاء نرجع للـ view
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        header("Location: ../view/Register.php");
        exit();
    }

    // ✅ تشفير الباسورد
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // ✅ Insert
    $stmt = $conn->prepare("INSERT INTO student (Name, Age, Email, Phone, Level, Password) 
                             VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $fullname, $age_student, $email_student, $phone, $level, $hashed_password);

    if ($stmt->execute()) {
        header("Location: ../view/Login.php");
        exit();
 }
}

 ?>