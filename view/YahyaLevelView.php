
<?php

if (!isset($data)) {
    header("Location: ../index/YahyaLevelindex.php");
    exit();
}
?>



<!DOCTYPE html>
<html>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

<head>
    <title>Level Management</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
        background-color: #f5f5f5;
    }

    h2 {
        color: #333;
    }

    input {
        padding: 10px;
        width: 350px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        padding: 10px 20px;
        cursor: pointer;
        border: none;
        border-radius: 4px;
        font-size: 14px;
    }

    .add-btn {
        background-color: #28a745;
        color: white;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
    }

    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
        background-color: white;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #4CAF50;
        color: white;
    }

    tr:hover {
        background-color: #f1f1f1;
    }


    .message {
        background-color: #d4edda;
        color: #155724;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #c3e6cb;
    }

    .navbar {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 12px 30px;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 100;
        border-radius: 0 0 15px 15px;
    }

    .navbar img {
        width: 80px;
        border-radius: 8px;
    }

    .navbar a {
        text-decoration: none;
        color: #333;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 8px;
        transition: 0.25s ease-in-out;
    }

    .navbar a:hover {
        background-color: #1e40af;
        color: #fff;
        transform: translateY(-2px);
    }

    .navbar .logout {
        margin-left: auto;
        color: red;
    }

    .navbar .logout:hover {
        background-color: rgba(255, 0, 0, 0.2);
        color: darkred;
        transform: translateY(-2px);
    }
    </style>
</head>
<nav class="navbar">
    <img src="../view/education logo.jpg" alt="Logo">
    <a href="../index/YahyaLevelindex.php">Levels</a>
    <a href="../view/Mohamedcourse.php">Courses</a>
    <a href="../view/ahmedview.php">professor</a>
    <a href="../view/MohamedSubject.php">Subject</a>
    <a href="../index/YahyaStudentindex.php">Students</a>
    <a href="../view/Login.php" class="logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a>
</nav>

<body>

    <h2>Level Management System</h2>

    <?php if (!empty($msg)): ?>
    <div class="message">
        <?php echo $msg; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="number" name="level_id" placeholder="Enter Level ID" requiredb >
        <input type="text" name="level_name" placeholder="Enter level name (e.g., Level 1)" required>
        <button type="submit" name="add" class="add-btn">Add Level</button>
    </form>
    <?php
if (!isset($data) || !is_array($data)) {
    $data = [];
}
?>
    <h3>All Levels Total: <?php echo count($data); ?></h3>

    <?php if (count($data) > 0): ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Level Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $level): ?>
            <tr>
                <td><?php echo $level['level_id']; ?></td>
                <td><?php echo $level['level_no']; ?></td>
                <td>
                    <a href="?delete=<?php echo $level['level_id']; ?>" class="delete-btn"
                        onclick="return confirm('Are you sure you want to delete this level?')">
                        Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php else: ?>
    <p>No levels found in the database. Add your first level above!</p>
    <?php endif;?>

</body>

</html>