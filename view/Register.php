<?php
require "../database/connect.php";

session_start();

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

unset($_SESSION['errors']);
unset($_SESSION['old']);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registeration page</title>
    <link rel="stylesheet" href="../view\Login.css">
</head>

<body style="background-color: #9ee1f2ff;">
    <header id="header">
        <h1>Welcome to Faculty</h1>
    </header>


    <div id="main-wrapper">

        <center>
            <h2>Registeration form</h2>
            <img src="../view/education logo.jpg" alt="logo" width="150px">
        </center>



        <form id="form" action="../model/registerphp.php" method="POST">
            <label><b>Full name</b></label><br>
            <input name="fullname" type="text" class="inputvalues" value="<?= $old['fullname'] ?? '' ?>"
                placeholder="enter your full name" />

            <small class="error">
                <?= $errors['fullname'] ??''?>
            </small><br>
            <label for="Age"><b>Age</b></label><br>
            <input type="number" class="inputvalues" name="age_student" value="<?= $old['age_student'] ?? '' ?>" />

            <small class="error">
                <?= $errors['age_student'] ?? ''?>
            </small>
            <label for="email"><b>Email</b></label><br>
            <input type="Email" class="inputvalues" name="email_student" value="<?= $old['email_student'] ?? '' ?>" />

            <small class="error">
                <?= $errors['email_student'] ?? ''?>
            </small>

            <label for="phone"><b>Phone Number</b></label><br>
            <input type="tel" class="inputvalues" name="phone" value="<?= $old['phone'] ?? '' ?>" />

            <small class="error">
                <?= $errors['phone'] ??''?>
            </small>
            <label for="level"><b>level:</b></label><br>
            <select name="level" class="inputvalues">
                <option value="">select your level</option>
                <option value="1" <?= (isset($old['level']) && $old['level'] == 1) ? 'selected' : '' ?>>Level 1</option>
                <option value="2" <?= (isset($old['level']) && $old['level'] == 2) ? 'selected' : '' ?>>Level 2</option>
                <option value="3" <?= (isset($old['level']) && $old['level'] == 3) ? 'selected' : '' ?>>Level 3</option>
                <option value="4" <?= (isset($old['level']) && $old['level'] == 4) ? 'selected' : '' ?>>Level 4</option>
            </select>

            <small class="error">
                <?= $errors['level'] ??''?>
            </small>

            <label><b>Password:</b></label><br>
            <input name="pass" type="password" class="inputvalues" />

            <small class="error">
                <?= $errors['pass'] ??''?>
            </small><br>
            <label><b>confirm Password:</b></label><br>
            <input name="cpass" type="password" class="inputvalues" />

            <small class="error">
                <?= $errors['cpass'] ??''?>
            </small><br>

            <a href=""></a> <input type="submit" id="sign_btn" name="sign_up" value="Sign Up" /><br>
            <input type="button" id="back_btn" value="<< << back to login"
                onclick="window.location.href='../view/Login.php'" /><br>

        </form>

    </div>

</body>

</html>