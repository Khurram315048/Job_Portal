<?php

include_once '../includes/conn_db.php';
include_once '../includes/header.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="../style/login_Signup.css">
    <title>Candidates Registeration | Government Jobs</title>
</head>
<body>
    <h2>Signup Here</h2>
    <form method="POST" action="../user_actions/signup_code.php">
        <label for="full_name">Full Name</label><br>
        <input type="text" name="user_full_name"  id="full_name" placeholder="e.g John David">
         <br><label for="email">Email</label><br>
         <br><input type="email" name="user_email" id="user_email" placeholder="e.g example@gmail.com">
          <br><label for="password">Password</label><br>
          <input type="password" name="user_password" id="user_password" placeholder="e.g #XYZ123@">
          <br><input type="submit" name="user_register" value="Signup"  onclick="return check_signupData()">
    </form>
    <br><p><a href="../user_module/user_login.php">Already Registered?</a></P>
</body>
</html>