<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login page</title>
    <link rel="stylesheet" href="../view/Login.css">

    <style>
    .error-box {
        background-color: #ffdddd;
        color: #a900001c;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #a34a4aff;
        border-radius: 5px;
        text-align: center;
        display: none;
    }

    .input-error {
        border: 2px solid red !important;
    }
    </style>
</head>

<body style="background-color: #9ee1f2ff;">
    <header id="header">
        <h1>Welcome to Faculty</h1>
    </header>

    <div id="main-wrapper">

        <center>
            <h2>Login form</h2>
            <img src="../view/education logo.jpg" alt="logo" width="150px">
        </center>

        <?php if (isset($_SESSION['login_error'])) { ?>
        <div class="error-box" style="display:block;">
            <?php echo $_SESSION['login_error']; ?>
        </div>
        <?php unset($_SESSION['login_error']); } ?>

        <form id="form" action="../model/loginphp.php" method="POST" onsubmit="return validateForm();">

            <label><b>Username/Email:</b></label><br>
            <input type="text" class="inputvalues" id="email" name="Email" placeholder="write your email"><br>

            <label><b>Password:</b></label><br>
            <input type="password" class="inputvalues" id="password" name="Password"
                placeholder="write your password"><br>

            <div id="clientError" class="error-box"></div>

            <input type="submit" id="login_btn" name="login_submit" value="Login"><br>
            <input type="button" id="register_btn" value="Register" onclick="window.location.href='Register.php'"><br>
        </form>

    </div>


    <script>
    function validateForm() {
        let email = document.getElementById("email");
        let password = document.getElementById("password");
        let errorBox = document.getElementById("clientError");

        email.classList.remove("input-error");
        password.classList.remove("input-error");
        errorBox.style.display = "none";


        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if ((email.value.trim() === '') && (password.value.trim() === "")) {
            showError("برجاء ادخال البريد الاكتروني و كلمه المرور", email, password);
            return false;
        }

        if (!emailPattern.test(email.value)) {
            showError("صيغة البريد الإلكتروني غير صحيحة", email);
            return false;
        }

        if (password.value.trim() === "") {
            showError("من فضلك أدخل كلمة المرور", password);
            return false;
        }

        if (password.value.length < 6) {
            showError("كلمة المرور يجب أن تكون 6 أحرف على الأقل", password);
            return false;
        }

        return true;
    }

    function showError(message, inputField) {
        let errorBox = document.getElementById("clientError");
        errorBox.innerHTML = message;
        errorBox.style.display = "block";
        inputField.classList.add("input-error");
        inputField.focus();
    }
    </script>

</body>

</html>