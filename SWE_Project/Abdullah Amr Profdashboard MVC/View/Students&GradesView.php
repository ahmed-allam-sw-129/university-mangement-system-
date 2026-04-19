<?php
// Ensure professor_name is available
if (!isset($professor_name)) {
    $professor_name = 'Professor Name';
}

require_once 'HeaderView.php';
?>
<style>
.grade-input { width: 80px; padding: 5px; border: 1px solid #ccc; border-radius: 5px; margin-right: 5px; }
.grade-btn { background-color: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
.grade-btn:hover { background-color: #0056b3; }
.grade-cell form { display: flex; align-items: center; gap: 5px; }
.alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold; text-align: center; }
.alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>
<br></br>
<nav>
    <ul>
        <li><a href="../Controller/Router.php?action=dashboard">Dashboard</a></li>
        <li><a href="../Controller/Router.php?action=my_courses">My Courses</a></li>
        <li><a href="../Controller/Router.php?action=questions_tasks">Questions</a></li>
        <li><a href="../Controller/Router.php?action=students_grades">Students & Grades</a></li>
        <li><a href="../Controller/Router.php?action=view_submissions">View Submissions</a></li>
    </ul>
</nav>

<div class="container">
    <div class="content-section">
        <h2 class="section-title">Enrolled Students & Grades</h2>
        
        <p class="section-subtitle">Choose a course to view students and assign grades</p>
        
        <form method="GET" action="../Controller/Router.php" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="students_grades">
            <select class="form-control" id="courseSelect" name="course_filter" onchange="this.form.submit()" required style="max-width: 400px;">
                <option value="">Select a course</option>
                <?php foreach ($all_courses as $course): ?>
                    <option value="<?php echo $course['course_id']; ?>" 
                        <?php echo ($course['course_id'] == $selected_course_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($course['Code'] . ' - ' . ($course['Subject'] ?? 'N/A')); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        
        <?php if (isset($grade_message)): ?>
            <div class="alert success"><?php echo $grade_message; ?></div>
        <?php elseif (isset($grade_error)): ?>
            <div class="alert error"><?php echo $grade_error; ?></div>
        <?php endif; ?>

        <?php if ($selected_course_id && !empty($students)): ?>
            <table id="studentsGradesTable">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Current Grade / Assign Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['Student_id']); ?></td>
                            <td><?php echo htmlspecialchars($student['Name']); ?></td>
                            <td class="grade-cell">
                                <form method="POST" action="../Controller/Router.php?action=students_grades&course_filter=<?php echo $selected_course_id; ?>">
                                    <input type="hidden" name="action" value="update_grade">
                                    <input type="hidden" name="student_id" value="<?php echo $student['Student_id']; ?>">
                                    <input type="hidden" name="course_id" value="<?php echo $selected_course_id; ?>">
                                    <input type="text" name="new_grade" value="<?php echo htmlspecialchars($student['grade_value'] ?? ''); ?>" 
                                           placeholder="Enter Grade" required class="grade-input" maxlength="5">
                                    <button type="submit" class="grade-btn">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($selected_course_id): ?>
            <p class="text-center">No students are currently enrolled in this course.</p>
        <?php endif; ?>
    </div>
</div>

<?php
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', true);
    echo '</body></html>';
}
?>