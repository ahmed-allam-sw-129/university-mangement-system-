<?php


if (!isset($message)) {
    header("Location: ../controllar/AnswersController.php");
    exit();
}


require '../view/header.php'; 

?>

         <section id="questions" class="section">
            <h2>Course Questions & Answer Submission</h2>

            <?php if ($message): ?>
                <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (empty($questions_data)): ?>
                <p>There are no questions posted for your currently enrolled courses.</p>
            <?php else: ?>
                <div class="questions-container">
                    <?php foreach ($questions_data as $question): ?>
                        <div class="question-card">
                            <h3><?= htmlspecialchars($question['subject_name']) ?> (<?= htmlspecialchars($question['subject_code']) ?>)</h3>
                            <p><strong>Question ID:</strong> Q<?= $question['question_id'] ?></p>
                            <p class="question-text"><?= nl2br(htmlspecialchars($question['question_text'])) ?></p>
                            
                            <?php if ($question['submitted_file']): ?>
                                <div class="submission-status status-submitted">
                                    Submitted. <small>File: <?= basename($question['submitted_file']) ?></small>
                                </div>
                            <?php else: ?>
                                <div class="submission-status status-pending">
                                    Pending Submission
                                </div>
                            <?php endif; ?>

                            <form action="../controllar/AnswersController.php" method="POST" enctype="multipart/form-data" class="upload-form">
                                <input type="hidden" name="question_id" value="<?= $question['question_id'] ?>">
                                
                                <label for="file_<?= $question['question_id'] ?>" class="file-upload-label">
                                    Select File (PDF, DOC, ZIP)
                                </label>
                                <input type="file" name="answer_file" id="file_<?= $question['question_id'] ?>" style="display: none;" required>
                                
                                <button type="submit" class="submit-answer-btn">
                                    <?= $question['submitted_file'] ? 'Update Submission' : 'Submit Answer' ?>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

<?php require '../view/footer.php'; ?>