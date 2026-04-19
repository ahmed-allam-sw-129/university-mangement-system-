<?php
session_start();
require_once '../database/Database.php';
require_once '../model/YahyaLevelModel.php'; 
require_once '../controllar/YahyaLevelController.php';   

$controller = new LevelController($connection);
$controller->showPage();
$connection->close();
