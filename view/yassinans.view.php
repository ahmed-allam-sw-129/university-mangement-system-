<?php
if (!isset($questions_data)) $questions_data = [];
?>

<!DOCTYPE html>
<html lang ="en">
    <head>
         <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width,initial-scale=1.0">
            <title> Universty - Answers </title>
            <link rel="stylesheet" href="../view/yassincss.css">
            <style>
               .questions-container {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    gap: 20px;
                    padding: 20px 0;
                }
                .question-card {
                    background-color: #f9f9f9;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    padding: 20px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                }
                .question-card h3 {
                    color: #003566;
                    margin-bottom: 10px;
                }
                .question-text {
                    font-style: italic;
                    margin-bottom: 15px;
                    background-color: #eee;
                    padding: 10px;
                    border-radius: 4px;
                }
                .upload-form label {
                    display: block;
                    margin-bottom: 8px;
                    font-weight: bold;
                }
                .file-upload-label {
                    cursor: pointer;
                    background-color: #003566;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 5px;
                    display: inline-block;
                    transition: background-color 0.3s;
                }
                .file-upload-label:hover {
                    background-color: #004580;
                }
                .submit-answer-btn {
                    margin-top: 10px;
                    background-color: #28a745;
                    color: white;
                    padding: 10px 15px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: background-color 0.3s;
                }
                .submit-answer-btn:hover {
                    background-color: #1e7e34;
                }
                .submission-status {
                    margin-top: 10px;
                    padding: 8px;
                    border-radius: 4px;
                    font-weight: bold;
                }
                .status-pending {
                    background-color: #fff3cd;
                    color: #856404;
                }
                .status-submitted {
                    background-color: #d4edda;
                    color: #155724;
                }
            </style>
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

        
         <section id="questions" class="section">
            <h2>Course Questions & Answer Submission</h2>

            <?php if (!empty($message)): ?>
                <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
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

                            <form action="index.php?action=answers" method="POST" enctype="multipart/form-data" class="upload-form">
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
    </main>
    <footer class="footer">
        <p> &copy; 2025 University. All rights reserved.</p>
    </footer> 
    </body>
</html>