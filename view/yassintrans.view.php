<?php

if (!isset($transcript_data)) $transcript_data = [];
?>

<!DOCTYPE html>
<html lang ="en">
    <head>
         <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width,initial-scale=1.0">
            <title> Universty - Transcript </title>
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
<section id="Transcript" class="section">
    <h2>Academic Transcript</h2>
    
    <?php if (empty($transcript_data)): ?>
        <p>You are not currently enrolled in any courses to display a transcript.</p>
    <?php else: ?>
        <table class="transcript-table" style="width: 100%; font-size: 20px; margin-top: 15px;">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Code</th>
                    <th>Credit Hours</th>
                    <th>Grade</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($transcript_data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Course']) ?></td>
                        <td><?= htmlspecialchars($row['Code']) ?></td>
                        <td><?= htmlspecialchars($row['Credit_Hours']) ?></td>
                        <td>
                            <?php 
                                echo $row['Grade'] !== NULL ? htmlspecialchars($row['Grade']) : 'N/A';
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<footer class="footer">
    <p> &copy; 2025 University. All rights reserved.</p>
</footer>
</body>
</html>