<?php

if (!isset($professor_name) && isset($professor)) {
    $professor_name = $professor['fname'] . ' ' . $professor['lname'];
}

require_once 'HeaderView.php';
?>
<br></br>
<nav>
    <ul>
        <li><a href="../Controller/Router.php?action=dashboard">Dashboard</a></li>
        <li><a href="../Controller/Router.php?action=my_courses">My Courses</a></li>
        <li><a href="../Controller/Router.php?action=questions_tasks">Questions</a></li>
        <li><a href="../Controller/Router.php?action=students_grades">Students & Grades</a></li>
    </ul>
</nav>

<main>
    <section id="greeting">
        <h2>Welcome to your dashboard, <?php echo htmlspecialchars($professor_name ?? 'Professor'); ?></h2>
        <p>Here you can navigate through your courses, manage questions, and view student grades.</p>
    </section>
</main>

<?php
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', true);
    echo '</body></html>';
}
?>