<?php

if (!isset($courses)) {
    header("Location: ../controllar/MohamedControllerCourse.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Admin</title>

    <link rel="stylesheet" href="../view/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>

<body>

<nav class="navbar">
    <img src="../view/education logo.jpg" alt="Logo">
    <a href="../index/YahyaLevelIndex.php">Levels</a>
    <a href="../view/Mohamedcourse.php">Courses</a>
    <a href="../view/ahmedview.php">Professor</a>
    <a href="../view/MohamedSubject.php">Subject</a>
    <a href="../index/YahyaStudentIndex.php">Students</a>

    <a href="../controllar/MohamedControllerCourse.php?logout=1" class="logout">
        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
    </a>
</nav>

<div id="mother">

    <aside>
        <h3>Create Course</h3>

        <form method="post" action="../controllar/MohamedControllerCourse.php">

            <label>Subject id</label>
            <input type="text" name="subject" required>

            <label>Professor id</label>
            <input type="text" name="professor" required>

            <label>Start Time</label>
            <input type="time" name="time" required>

            <label>Day</label>
            <select name="day" required>
                <option value="">Select Day</option>
                <option value="Saturday">Saturday</option>
                <option value="Sunday">Sunday</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
            </select>

            <label>Room</label>
            <input type="text" name="room" required>

            <button name="add">Create Course</button>
        </form>
    </aside>

    <main>
        <h2>Courses Table</h2>

        <table>
            <tr>
                <th>Room</th>
                <th>Day</th>
                <th>Start Time</th>
                <th>Professor</th>
                <th>Subject</th>
                <th>Delete</th>
            </tr>

            <?php while ($row = $courses->fetch_assoc()): ?>
                <?php
                    $start = $row['Start_time'];
                    $end_time = date("H:i", strtotime($start . " +2 hours"));
                    $prof_name = $row['fname'] . " " . $row['lname'];
                ?>

                <tr>
                    <td><?= $row['Room'] ?></td>
                    <td><?= $row['Day_of_week'] ?></td>
                    <td><?= $start . " - " . $end_time ?></td>
                    <td><?= $prof_name ?></td>
                    <td><?= $row['subject_name'] ?></td>

                    <td>
                        <a class="delete-btn"
                           href="../controllar/MohamedControllerCourse.php?delete=<?= $row['course_id'] ?>">
                           <i class='fa-solid fa-trash'></i>
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>

        </table>
    </main>

</div>

</body>
</html>