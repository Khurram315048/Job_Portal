<?php 
session_start();
include_once '../includes/conn_db.php';
?>


<?php

if(isset($_POST['reset_password'])){
    $userEmail=$_POST['user_email'];
    $userPassword=$_POST['user_new_password'];

    $login_sql="SELECT * FROM job_users WHERE email='$userEmail' AND is_deleted=0";
    $login_query=mysqli_query($conn,$login_sql);
    $login_data=mysqli_fetch_assoc($login_query);
    if($login_query){
        $reset_sql="UPDATE job_users SET password='$userPassword' WHERE email='$userEmail'";
        $reset_query=mysqli_query($conn,$reset_sql);
        if($reset_query){
            header('Location:user_module/user_login.php');
            exit();
        }
    }
    else{
        echo '<script>alert("Email Not Exist! ");</script>';
        header('Location:user_module/user_signup.php');
        exit();
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="../style/login_Signup.css">
    <title>Reset Password | Government Jobs</title>
</head>
<body>
    <h2>Password Reset</h2>
    <form method="POST" action="#">
         <label for="email">Email</label><br>
         <input type="email" name="user_email" id="user_email" placeholder="e.g example@gmail.com">
          <br><label for="password">Password</label><br>
          <input type="password" name="user_new_password" id="user_password" placeholder="e.g #XYZ123@">
          <br><input type="submit" name="reset_password" onclick="return check_loginData()">
    </form>
    <br><p><a href="user_signup.php">Not Registered?</a></P>
</body>
</html>