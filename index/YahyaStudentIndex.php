<?php
session_start();
require_once '../database/Database.php'; 
require_once '../model/YahyaStudentModel.php';
require_once '../controllar/YahyaStudentController.php';

$controller = new StudentController($connection);
$controller->ShowPage();
$connection->close();
?>
