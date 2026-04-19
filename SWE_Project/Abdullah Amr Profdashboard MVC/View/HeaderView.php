<?php

if (!isset($professor_name)) {
    $professor_name = 'Professor Name'; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management System</title>
    <link rel="stylesheet" href="../View/profdashboard.css">
</head>
<body>
    <header>
        <div class="header-left">
            <img src="../View/Logo.jpg" alt="logo" class="logo">
            <div class="header-text">
                <h1>Faculty Management System</h1>
                <p>Professor: <?php echo htmlspecialchars($professor_name); ?></p>
            </div>
        </div>
        <a href="../../../view/Login.php" class="logout-link">
            <button class="logout-btn" id="logoutBtn">
                <span>Logout</span>
            </button>
        </a>
    </header>