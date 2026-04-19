<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "fms_db";

// 👈 غير $con إلى $conn هنا
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name); 

if (mysqli_connect_errno()) {
    // 💡 ملاحظة: عند فشل الاتصال بهذه الطريقة، لن يتم تعريف $conn مطلقًا
    die(mysqli_connect_error());
}

// 💡 إضافة سطر لتعيين مجموعة الأحرف (مهم للعربية)
$conn->set_charset("utf8mb4");

// الآن، جميع الصفحات الأخرى تستخدم $conn بنجاح
?>