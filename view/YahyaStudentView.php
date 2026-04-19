
<?php

if (!isset($data)) {
    header("Location: ../index/YahyaStudentindex.php");
    exit();
}
?>




<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<head>
    <title>Student List</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        h2 {
            color: #333;
        }
        
    
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: white;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #007bff;
            color: white;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
        }
           .navbar { display:flex; align-items:center; gap:20px; padding:12px 30px; background: rgba(255,255,255,0.25); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow:0 2px 10px rgba(0,0,0,0.1); position:sticky; top:0; z-index:100; border-radius:0 0 15px 15px; }
.navbar img { width:80px; border-radius:8px; }
.navbar a { text-decoration:none; color:#333; font-weight:600; padding:8px 18px; border-radius:8px; transition:0.25s ease-in-out; }
.navbar a:hover { background-color:#1e40af; color:#fff; transform:translateY(-2px); }
.navbar .logout { margin-left:auto; color:red; }
.navbar .logout:hover { background-color: rgba(255,0,0,0.2); color:darkred; transform:translateY(-2px); }
    </style>
</head>
<nav class="navbar">
    <img src="../view/education logo.jpg" alt="Logo">
    <a href="../index/YahyaLevelindex.php">Levels</a>
    <a href="../view/Mohamedcourse.php">Courses</a>
    <a href="../view/ahmedview.php">professor</a>
    <a href="../view/MohamedSubject.php">Subject</a>
    <a href="../index/YahyaStudentindex.php">Students</a>
    <a href="../view/Login.php" class="logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a>
</nav>
<body>
    
    <h2>Registered Students List</h2>
    
    <h3>Total Students: <?php echo count($data); ?></h3>
    
    <?php if(count($data) > 0): ?>
        
    
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Level</th>
                </tr>
            </thead>
            <tbody>
            
                <?php foreach($data as $student): ?>
                <tr>
                    <td><?php echo $student['Student_id']; ?></td>
                    <td><?php echo $student['Name']; ?></td>
                    <td><?php echo $student['Age']; ?></td>
                    <td><?php echo $student['Email']; ?></td>
                    <td><?php echo $student['Phone']; ?></td>
                    <td><?php echo $student['level_no']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    <?php else: ?>
        
        <div class="no-data">
            No students registered in the system yet!
        </div>
    <?php endif; ?>
    
</body>
</html>
