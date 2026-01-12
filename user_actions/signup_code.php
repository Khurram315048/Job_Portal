<?php
session_start();
include_once '../includes/conn_db.php';

if(isset($_POST['user_register'])){
    $fullName=$_POST['user_full_name'];
    $userEmail=$_POST['user_email'];
    $userPassword=$_POST['user_password'];

    $signup_sql="SELECT * FROM job_user WHERE email='$userEmail' AND is_deleted=0 ";
    $signup_query=mysqli_query($conn,$signup_sql);
    //$user_find=mysqli_fetch_assoc($signup_query);
    //$user_email=$user_find['email'];
    $user_role_id=2;
    if($signup_query){
        echo '<script>alert("Email Already exist");</script>';
        header('Location:../user_module/user_login.php');
        exit();
    }
    else{
        $reg_sql="INSERT INTO job_users(role_id,full_name,email,password)
        VALUES ('$user_role_id','$fullName','$userEmail','$userPassword') ";
        $reg_query=mysqli_query($conn,$reg_sql);
        if($reg_query){
            echo '<script>alert("User Registered Successfully!");</script>';
            header('Location:../user_module/user_login.php');
            exit();

        }
    }
}


?>