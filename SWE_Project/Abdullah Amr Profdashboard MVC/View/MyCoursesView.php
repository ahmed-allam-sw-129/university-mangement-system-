<?php
// Ensure professor_name is available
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

<div class="container">
    <div class="content-section">
        <h2 class="section-title">My Courses</h2>
        <p class="section-subtitle">Courses assigned to you by the admin</p>

        <table id="coursesTable">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Code</th>
                    <th>Room</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Students</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['Subject'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['Code'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['Room'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['Day'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['Time'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['Students'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan='6' class='text-center py-4 text-gray-500'>
                            No courses currently assigned.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Check if footer should be included
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', true);
    echo '</body></html>';
}
?>