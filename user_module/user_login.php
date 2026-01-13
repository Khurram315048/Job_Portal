<?php 
include_once '../includes/conn_db.php';
?>

<?php  include_once '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="../style/login_Signup.css">
    <title>Candidates Login | Pakistan Government Jobs</title>
</head>
<body>
    <h2>Login Here</h2>
    <form method="POST" action="../user_actions/login_code.php">
         <label for="email">Email</label><br>
         <input type="email" name="user_email" id="user_email" placeholder="e.g example@gmail.com">
          <br><label for="password">Password</label><br>
          <input type="password" name="user_password" id="user_password" placeholder="e.g #XYZ123@">
          <br><input type="submit" name="user_login"  value="Login" onclick="return check_loginData()">
    </form>
    <p><a href="../user_module/reset_password.php">Reset Password</a></p>
    <br><p><a href="../user_module/user_signup.php">Not Registered?</a></P>
</body>
</html>