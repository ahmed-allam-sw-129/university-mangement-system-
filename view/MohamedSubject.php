<?php
if (!isset($subjects)) {
    echo "<script>window.location.href='../controllar/MohamedSubjectController.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subjects Admin</title>
    <link rel="stylesheet" href="../view/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>
<body>

<nav class="navbar">
    <img src="../view/education logo.jpg" alt="Logo">
    <a href="../index/YahyaLevelIndex.php">Levels</a>
    <a href="../controllar/MohamedControllerCourse.php">Courses</a>
    <a href="../view/ahmedview.php">Professor</a>
    <a href="../controllar/MohamedSubjectController.php">Subject</a>
    <a href="../index/YahyaStudentIndex.php">Students</a>
    <a href="../view/Login.php" class="logout">Logout</a>
</nav>

<div id="mother">

    <aside>
        <h3>Add Subject</h3>
        <form method="post" action="../controllar/MohamedSubjectController.php">
            <label>Subject Name</label>
            <input type="text" name="subject_name" required>

            <label>Subject Code</label>
            <input type="text" name="subject_code" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <label>Level</label>
            <select name="level" required>
                <option value="">Select Level</option>
                <option value="1">Level 1</option>
                <option value="2">Level 2</option>
                <option value="3">Level 3</option>
                <option value="4">Level 4</option>
            </select>

            <label>Semester</label>
            <select name="semester" required>
                <option value="">Select Semester</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
            </select>

            <button name="add">Add Subject</button>
        </form>
    </aside>

    <main>
        <h2>Subjects Table</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Code</th>
                <th>Description</th>
                <th>Level</th>
                <th>Semester</th>
                <th>Delete</th>
            </tr>

            <?php foreach ($subjects as $row): ?>
            <tr>
                <td><?= $row['subject_id'] ?></td>
                <td><?= $row['subject_name'] ?></td>
                <td><?= $row['subject_code'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= Subject::levelText($row['level']) ?></td>
                <td><?= Subject::semesterText($row['semester']) ?></td>
                <td>
                    <button class="delete-btn" data-id="<?= $row['subject_id'] ?>">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>
    </main>

</div>

<script>
document.querySelectorAll(".delete-btn").forEach(btn => {
    btn.addEventListener("click", function () {

        if (!confirm("Delete this subject?")) return;

        let id = this.getAttribute("data-id");

        fetch("../controllar/MohamedSubjectController.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "ajax_delete=1&subject_id=" + id
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                this.closest("tr").remove();
            } else {
                alert("Error deleting subject");
            }
        });
    });
});
</script>

</body>
</html>