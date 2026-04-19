<?php
if (!isset($courses_by_level)) $courses_by_level = [];
if (!isset($timetable_data)) $timetable_data = [];
if (!isset($days)) $days = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday'];
if (!isset($formatted_time_slots)) $formatted_time_slots = [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title> Universty - Courses </title>
    <link rel="stylesheet" href="../view/yassincss.css">
</head>

<body>

    <nav class="navbar">
        <img src="../view/education logo.jpg" alt="Education Logo" class="logo">
        <ul>
            <li id="courses"><a href="../view/yassin.view.php">Courses & Time table</a></li>
            <li id="answers"><a href="../view/yassinans.view.php">Answers</a></li>

            <li id="transcript"><a href="../view/yassintrans.view.php">Transcript</a></li>
        </ul>
        <a href="../view/Login.php" class="../logout-btn">Log Out</a>
    </nav>


    <main class="main">

        <section id="dashboard" class="dashboard">
            <?php if (!empty($message)): ?>
                <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <h2>Welcome, Student!</h2>
            <p>Your academic dashboard overview.</p>
        </section>

        <section id="courses" class="section">
            <h2>Courses List</h2>
            <div class="course-list">
                <?php if (empty($courses_by_level)): ?>
                    <p>No courses are currently available.</p>
                <?php else: ?>
                    <?php foreach ($courses_by_level as $level_no => $courses): ?>
                        <h3 style="font-size: 32px; font-weight: bold; margin-left: 10px; margin-top: 20px;">
                            <?= htmlspecialchars($level_no) ?>
                        </h3>
                        <ul style="margin-left: 40px;">
                            <?php foreach ($courses as $course): ?>
                                <li>
                                    <?= htmlspecialchars($course['subject_code']) ?> :
                                    <?= htmlspecialchars($course['subject_name']) ?>
                                    <form method="POST" action="index.php?action=courses" style="display: inline;">
                                        <input type="hidden" name="course_id" value="<?= $course['course_id'] ?>">
                                        <button type="submit" class="enroll-btn">Enroll</button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section id="timetable" class="section">
            <h2>Weekly Timetable</h2>
            <?php if (empty($timetable_data)): ?>
                <p>You are not currently enrolled in any courses with a scheduled time.</p>
            <?php else: ?>
                <table class="timetable">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <?php foreach ($days as $day): ?>
                                <th><?= htmlspecialchars($day) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($formatted_time_slots as $start_time_key => $time_label): ?>
                            <tr>
                                <td><?= htmlspecialchars($time_label) ?></td>
                                <?php foreach ($days as $day): ?>
                                    <td>
                                        <?php
                                        echo $timetable_data[$start_time_key][$day] ?? '';
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <p> &copy; 2025 University. All rights reserved.</p>
    </footer>
</body>

</html>