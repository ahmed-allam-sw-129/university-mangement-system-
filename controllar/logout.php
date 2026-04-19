<?php

// LogoutController.php

class LogoutController {
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function logoutAction() {
        session_unset(); 
        session_destroy();
        header("Location:../view/login.php");
        exit;
    }
}

// --- الاستخدام ---
$controller = new LogoutController();
$controller->logoutAction();
?>