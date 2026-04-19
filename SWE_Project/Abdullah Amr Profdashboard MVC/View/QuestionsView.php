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

<div class="container">
    <?php if (isset($message)): ?>
        <div class="alert success"><?php echo $message; ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="content-section">
        <h2 class="section-title">Add Question</h2>
        <p class="section-subtitle">Add one question per course for students to answer</p>

        <form id="addQuestionForm" method="POST" action="../Controller/Router.php?action=questions_tasks">
            <input type="hidden" name="action" value="add_question">
            <div class="form-group">
                <label class="form-label" for="courseSelect">Select Course</label>
                <select class="form-control" id="courseSelect" name="course_id" required>
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['course_id']; ?>">
                            <?php echo htmlspecialchars($course['Code'] . ' - ' . ($course['Subject'] ?? '')); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="questionText">Question Text</label>
                <textarea class="form-control" id="questionText" name="question_text" placeholder="Enter your question here..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <span>+</span>
                <span>Add Question</span>
            </button>
        </form>
    </div>

    <div class="content-section">
        <h2 class="section-title">My Questions</h2>
        <p class="section-subtitle">Questions you've added for your courses</p>

        <table id="questionsTable">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Question</th>
                    <th>Answers</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($questions)): ?>
                    <?php foreach ($questions as $question): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($question['Code']); ?></td>
                            <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                            <td><a href="#">0 submitted</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan='3' class='text-center'>You have not added any questions yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', true);
    echo '</body></html>';
}
?>