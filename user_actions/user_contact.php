<?php
session_start();
include_once '../includes/conn_db.php';

if(isset($_POST['user_contact'])){
    $userName=$_POST['user_full_name'];
    $userEmail=$_POST['user_email'];
    $userMessage=$_POST['user_message'];

    $sql="INSERT INTO user_contacts_forum (contact_name,contact_email,contact_message,msg_status,is_deleted)
            VALUES ('$userName','$userEmail','$userMessage','Pending',0)";

    $query=mysqli_query($conn,$sql);

    if($query){
       
        echo '<script>alert("Message Sent"); window.location.href="../user_module/contact_us.php";</script>';
        exit();
    }
    else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>