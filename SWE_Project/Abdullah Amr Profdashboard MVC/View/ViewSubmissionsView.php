<?php

if (!isset($professor_name)) {
    $professor_name = 'Professor Name';
}

require_once 'HeaderView.php';
?>
<style>
    .file-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f0f7ff;
        border: 1px solid #cce0ff;
        border-radius: 6px;
        text-decoration: none;
        color: #0066cc;
        transition: all 0.3s;
        font-size: 14px;
    }
    .file-link:hover {
        background: #e0f0ff;
        border-color: #99c2ff;
        transform: translateY(-1px);
    }
    .file-icon {
        font-size: 16px;
    }
    .grade-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .grade-input-small {
        width: 70px;
        padding: 6px 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }
    .grade-btn {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s;
    }
    .grade-btn:hover {
        background-color: #0056b3;
    }
    .alert {
        padding: 12px 16px;
        margin-bottom: 20px;
        border-radius: 6px;
        font-weight: 600;
        text-align: center;
        font-size: 14px;
    }
    .alert.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .submission-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .info-item {
        display: flex;
        flex-direction: column;
    }
    .info-label {
        font-size: 12px;
        color: #666;
        margin-bottom: 2px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th {
        background: #f8f9fa;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
        font-size: 14px;
    }
    td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        color: #555;
        font-size: 14px;
    }
    tbody tr:hover {
        background-color: #f8f9fa;
    }
    .no-data {
        text-align: center;
        padding: 40px;
        color: #666;
        font-style: italic;
    }
    .current-grade {
        font-weight: 600;
        color: #28a745;
        padding: 4px 8px;
        background: #f0fff4;
        border-radius: 4px;
        border: 1px solid #c3e6cb;
    }
    .question-text {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .file-info {
        font-size: 11px;
        color: #666;
        margin-top: 4px;
    }
    .file-warning {
        color: #dc3545;
        font-size: 12px;
    }
    .file-success {
        color: #28a745;
        font-size: 12px;
    }
</style>
<br></br>
<nav>
    <ul>
        <li><a href="../Controller/Router.php?action=dashboard">Dashboard</a></li>
        <li><a href="../Controller/Router.php?action=my_courses">My Courses</a></li>
        <li><a href="../Controller/Router.php?action=questions_tasks">Questions</a></li>
        <li><a href="../Controller/Router.php?action=students_grades">Students & Grades</a></li>
        <li><a href="../Controller/Router.php?action=view_submissions" style="color: #007bff; font-weight: 600;">View Submissions</a></li>
    </ul>
</nav>

<div class="container">
    <div class="content-section">
        <h2 class="section-title">Student Submissions</h2>
        <p class="section-subtitle">View submitted answer files and assign grades to students</p>
        
        <?php if (isset($grade_message)): ?>
            <div class="alert success"><?php echo $grade_message; ?></div>
        <?php elseif (isset($grade_error)): ?>
            <div class="alert error"><?php echo $grade_error; ?></div>
        <?php endif; ?>
        
        
        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 12px; color: #666;">
            <strong>Debug Info:</strong><br>
            Total Submissions: <?php echo count($submissions); ?><br>
            <?php if (!empty($submissions)): ?>
                First Submission: <?php echo htmlspecialchars(json_encode($submissions[0])); ?>
            <?php endif; ?>
        </div>

        

        <form method="GET" action="../Controller/Router.php" style="margin-bottom: 25px;">
            <input type="hidden" name="action" value="view_submissions">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Select Course:</label>
                    <select class="form-control" name="course_filter" onchange="this.form.submit()" style="max-width: 400px;">
                        <option value="">-- All Courses --</option>
                        <?php foreach ($all_courses as $course): ?>
                            <option value="<?php echo $course['course_id']; ?>" 
                                <?php echo ($course['course_id'] == $selected_course_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['Code'] . ' - ' . ($course['Subject'] ?? 'Unknown Subject')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($selected_course_id): ?>
                    <div style="color: #666; font-size: 14px;">
                        Showing submissions for selected course
                    </div>
                <?php else: ?>
                    <div style="color: #666; font-size: 14px;">
                        Showing all submissions
                    </div>
                <?php endif; ?>
            </div>
        </form>
        
        <?php if (!empty($submissions)): ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Course</th>
                        <th>Question</th>
                        <th>Submitted File</th>
                        <th>Current Grade</th>
                        <th>Assign Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $submission): ?>
                        <tr>
                            
                            <?php 
                            // --------------------------------------------------------
                            // ** البداية: تجهيز المتغيرات الجديدة للمسار URL الثابت **
                            // --------------------------------------------------------
                            
                            // 1. استخلاص اسم الملف فقط من المسار المخزن في قاعدة البيانات
                            $file_name_db = basename($submission['answer_file_path'] ?? ''); 
                            
                            // 2. تعريف مجلد الرفع على الويب (يجب أن يكون متاحاً للوصول من المتصفح)
                            // تأكد من أن 'uploads/answers/' هو المسار الصحيح بدءاً من جذر الموقع (Root)
                            $upload_directory_name = '../uploads/answers/'; 
                                
                            // 3. المسار الذي سيستخدمه المتصفح للتنزيل (Download URL)
                            $download_url = '/' . $upload_directory_name . urlencode($file_name_db);
                                
                            // 4. التحقق من وجود الملف على نظام الملفات (Server Path)
                            $file_system_path = $_SERVER['DOCUMENT_ROOT'] . '/' . $upload_directory_name . $file_name_db;
                            $file_found = file_exists($file_system_path); 
                            
                            // --------------------------------------------------------
                            // ** النهاية: تجهيز المتغيرات **
                            // --------------------------------------------------------
                            ?>

                            <td>
                                <?php echo htmlspecialchars($submission['student_name'] ?? 'Unknown Student'); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($submission['Student_id'] ?? 'N/A'); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($submission['subject_code'] ?? 'N/A'); ?>
                            </td>
                            <td class="question-text" title="<?php echo htmlspecialchars($submission['question_text'] ?? ''); ?>">
                                <?php 
                                $question_text = $submission['question_text'] ?? 'No question text';
                                echo htmlspecialchars(strlen($question_text) > 40 ? substr($question_text, 0, 40) . '...' : $question_text);
                                ?>
                            </td>
                            
                            <td>
                                <?php if (!empty($file_name_db)): ?>
                                    <div style="display: flex; flex-direction: column;">
                                        <a href="<?php echo htmlspecialchars($download_url); ?>" 
                                            class="file-link" 
                                            target="_blank"
                                            download="<?php echo htmlspecialchars($file_name_db); ?>"
                                            title="Download: <?php echo htmlspecialchars($file_name_db); ?>"
                                            style="<?php echo !$file_found ? 'border-color: #f5c6cb; background: #f8d7da;' : ''; ?>">
                                            
                                            <span class="file-icon">
                                                <?php if ($file_found): ?>
                                                    📎
                                                <?php else: ?>
                                                    ⚠️
                                                <?php endif; ?>
                                            </span>
                                            
                                            <?php 
                                            $display_name = strlen($file_name_db) > 20 ? substr($file_name_db, 0, 20) . '...' : $file_name_db;
                                            echo htmlspecialchars($display_name);
                                            ?>
                                        </a>
                                        
                                        <div class="file-info">
                                            <?php if ($file_found): ?>
                                                <span class="file-success">✓ File available</span>
                                            <?php else: ?>
                                                <span class="file-warning">⚠ File not found (URL: <?php echo htmlspecialchars($download_url); ?>)</span>
                                                <br>
                                                <small>Check uploads directory structure</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #999; font-style: italic;">No file uploaded</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($submission['grade_value'])): ?>
                                    <span class="current-grade">
                                        <?php echo htmlspecialchars($submission['grade_value']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #999; font-style: italic;">Not graded</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" action="../Controller/Router.php?action=view_submissions<?php echo $selected_course_id ? '&course_filter=' . $selected_course_id : ''; ?>" 
                                    class="grade-form">
                                    <input type="hidden" name="action" value="grade_submission">
                                    <input type="hidden" name="student_id" value="<?php echo $submission['Student_id']; ?>">
                                    <input type="hidden" name="course_id" value="<?php echo $submission['course_id']; ?>">
                                    <input type="number" name="grade_value" 
                                            value="<?php echo htmlspecialchars($submission['grade_value'] ?? ''); ?>" 
                                            placeholder="0-100" 
                                            class="grade-input-small" 
                                            min="0" max="100" step="0.1"
                                            required
                                            title="Enter grade (0-100)">
                                    <button type="submit" class="grade-btn">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            
            <div style="margin-top: 20px; padding: 15px; background: #e7f3ff; border-radius: 6px; border-left: 4px solid #007bff;">
                <h4 style="margin-top: 0; color: #0056b3;">File Download Help (تم تحديث المنطق)</h4>
                <p style="margin: 5px 0; font-size: 13px;">
                    <strong>إذا كانت الملفات تظهر "File not found":</strong>
                </p>
                <ul style="margin: 5px 0 0 20px; font-size: 13px;">
                    <li>تأكد أن المسار في الكود: **`/uploads/answers/`** صحيح ومتاح للوصول من المتصفح.</li>
                    <li>تأكد من أن المسار الذي يظهر بجوار علامة "⚠" هو مسار صحيح للوصول إليه يدوياً في المتصفح.</li>
                    <li>يجب أن تكون الملفات مرفوعة داخل مجلد `uploads/answers/` في جذر موقعك.</li>
                </ul>
                <p style="margin: 10px 0 0 0; font-size: 13px;">
                    <a href="test_uploads.php" style="color: #007bff;">Test Uploads Directory</a> |
                    <a href="test_answers.php" style="color: #007bff;">Check Database Records</a>
                </p>
            </div>
        <?php else: ?>
            <div class="no-data">
                <h3>No Submissions Found</h3>
                <p>No student answer files have been submitted yet.</p>
                <p style="margin-top: 10px; font-size: 13px; color: #888;">
                    <?php if ($selected_course_id): ?>
                        Students haven't submitted any answer files for this course yet.
                    <?php else: ?>
                        Students haven't submitted any answer files for your courses yet.
                    <?php endif; ?>
                </p>
                <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 6px; max-width: 500px; margin-left: auto; margin-right: auto;">
                    <p style="margin: 0; font-size: 13px;">
                        <strong>Possible reasons:</strong><br>
                        1. Students haven't uploaded files yet<br>
                        2. The 'answerfile' table in database is empty<br>
                        3. Database connection issue<br>
                        4. No questions assigned to this course
                    </p>
                </div>
                <p style="margin-top: 20px;">
                    <a href="#" onclick="location.reload()" style="color: #007bff; text-decoration: none; margin-right: 15px;">↻ Refresh Page</a>
                    <a href="test_answers.php" style="color: #28a745; text-decoration: none;">Test Database Connection</a>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', true);
    echo '</body></html>';
}

?>