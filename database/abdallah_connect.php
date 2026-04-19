<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "fms_db";


$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name); 

if (mysqli_connect_errno()) {

    die(mysqli_connect_error());
}


$conn->set_charset("utf8mb4");

?>