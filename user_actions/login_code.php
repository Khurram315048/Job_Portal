<?php
session_start();
include_once '../includes/conn_db.php';

if(isset($_POST['user_login'])){
    $userEmail=$_POST['user_email'];
    $userPassword=$_POST['user_password'];

    $login_sql="SELECT * FROM job_users WHERE email='$userEmail' AND password='$userPassword' AND is_deleted=0 ";
    $login_query=mysqli_query($conn,$login_sql);
    if(mysqli_num_rows($login_query) > 0){
    $login_data=mysqli_fetch_assoc($login_query);
    $_SESSION['role_id']=$login_data['role_id'];
    $_SESSION['id']=$login_data['user_id'];

    if(isset($_SESSION['pending_save_job_id'])){
        $pid=$_SESSION['pending_save_job_id'];
        header("Location: ../user_actions/save_job.php?id=$pid");
        exit();
    } 
    else{
        header("Location: ../user_module/user_profile.php");
        exit();
    }
}
}


?>