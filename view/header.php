<!DOCTYPE html>
<html lang ="en">
    <head>
         <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width,initial-scale=1.0">
            <title>
                Universty - Student
            </title>
            <link rel="stylesheet" href ="../view/yassincss.css">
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
            
            </style>
    </head>
    <body>
       
        
          <nav class="navbar">
    <img src="../view/education logo.jpg" alt="Education Logo" class="logo">
    <ul>
        <li id="courses"><a href="CourseController.php">Courses & Time table</a></li>
        <li id="answers"><a href="AnswersController.php">Answers</a></li>
        <li id="transcript"><a href="TranscriptController.php">Transcript</a></li>
    </ul>
     <a href="logout.php" class="logout-btn">Log Out</a>
</nav>


    <main class="main">