<?php
require_once '../database/conecet.php';
require_once '../model/ahmedmodel.php';

$conecet = new conecet();
$profobj = new profobject($conecet);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //prepare data for delete and add
    $profobj->inti_form($_POST);
}
if(isset($_POST['add'])){
   if($profobj->add()){
    header("Location: ahmedview.php");
        exit;
   }else {
        echo "Failed to add record.";
    }}

if(isset($_POST['del'])){
    if($profobj->delete()){
        header("Location: ahmedview.php");
        exit;
    } else {
        echo "Failed to delete record.";
    }
}
$all_records = $profobj->find_all();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>prof admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="styleprof.css">
   <script src="search.js"></script>
</head>
<center>
<nav class="navbar">
    <img src="../view/education logo.jpg" alt="Logo">
    <a href="../index/YahyaLevelIndex.php">Levels</a>
    <a href="../view/Mohamedcourse.php">Courses</a>
    <a href="../view/ahmedview.php">professor</a>
    <a href="../view/MohamedSubject.php">Subject</a>
    <a href="../index/YahyaStudentIndex.php">Students</a>
    <a href="../view/Login.php" class="logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a>
</nav>
</center>
<div class="search">
    <i class="fa-solid fa-magnifying-glass"></i><input type="text" name="search" id="searchInput" placeholder="search">
</div>
<body dir="ltr">
   <div id="mother" >
    <form action="ahmedview.php" method="post">
        <aside>
<div id="div">
<img src="../view/education logo.jpg" alt="logo" width="150px"><br>
<h3>add new professor</h3><br>
    <label>professor number </label><br>
    <input type="text" name="number" id="number" required><br>
     <label>professor frist name</label><br>
    <input type="text" name="fname" id="fname" required><br>
     <label>professor last name</label><br>
    <input type="text" name="lname" id="lname" required><br>
     <label>professor address</label><br>
    <input type="text" name="address" id="address" required><br>
     <label>professor phone</label><br>
    <input type="text" name="phone" id="phone" required><br>
    <label>professor degree</label><br>
    <input type="text" name="degree" id="degree" required><br>
      <label>professor gender</label><br>
    <input type="text" name="gender" id="gender" required><br>
      <label>national id</label><br>
    <input type="text" name="national" id="national" required><br>
     <label>professor department</label><br>
    <input type="text" name="department" id="department" required><br>
      <label>date of birth</label><br>
    <input type="date" name="date" id="date" required><br>
     <label>username</label><br>
    <input type="text" name="username" id="username" required><br>
     <label>password</label><br>
    <input type="password" name="password" id="password" required><br>
    <button name="add" id="add" >add professor<i class="fa-solid fa-plus"></i></button>
 <button name="del" id="del" >delete professor<i class="fa-solid fa-trash"></i></button>
</div>
        </aside>
        <main>
            <table id="tbl">
                <tr>
                    <th>password</th>
                    <th>username</th>
                    <th >professor department</th>
                    <th >professor date of birth</th>
                    <th >national id</th>
                    <th >professor gender</th>
                    <th >professor degree</th>
                    <th >professor address</th>
                    <th > professor phone </th>
                    <th>professor last name</th>
                    <th>professor frist name</th>
                    <th >professor number</th>
</tr>
<?PHP
while($row = mysqli_fetch_array($all_records)){
    echo "<tr>";
    echo "<td>".$row["password"]."</td>";
    echo "<td>".$row["username"]."</td>";
    echo "<td>".$row["department"]."</td>";     
    echo "<td>".$row["date_of_birth"]."</td>";  
    echo "<td>".$row["national_id"]."</td>";
    echo "<td>".$row["gender"]."</td>";          
    echo "<td>".$row["degree"]."</td>";          
    echo "<td>".$row["address"]."</td>";         
    echo "<td>".$row["phone"]."</td>";   
    echo "<td>".$row["lname"]."</td>";        
    echo "<td>".$row["fname"]."</td>";         
    echo "<td>".$row["professor_id"]."</td>";              
    echo "</tr>";
}
?>
            </table>
        </main>

    </form>
</div> 
</body>
</html>
