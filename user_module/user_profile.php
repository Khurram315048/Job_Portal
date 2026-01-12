<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';

if(!isset($_SESSION['id'])){
    header("Location: ../user_module/user_login.php");
    exit();
}

$user_id=$_SESSION['id'];

if(isset($_POST['update_profile'])){
    $full_name=$_POST['user_full_name'];
    $email=$_POST['user_email'];

    $update_sql="UPDATE job_users SET full_name='$full_name', email='$email' WHERE user_id='$user_id'";
    if(mysqli_query($conn, $update_sql)){
        echo '<script>alert("Profile Updated Successfully!");</script>';
    } 
    else{
        echo "Error updating record: " . mysqli_error($conn);
    }
}

$user_sql="SELECT * FROM job_users WHERE user_id='$user_id' AND is_deleted=0 ";
$user_query=mysqli_query($conn, $user_sql);

if($user_query){
    $user_data=mysqli_fetch_assoc($user_query);
} 
else{
    echo "Error: " . mysqli_error($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | Government Jobs</title>
    <link rel="stylesheet" href="../style/profile_style.css">
</head>
<body>

<div class="profile-container">
    <aside class="profile-sidebar">
        <ul>
            <li class="active-link"><i class="fas fa-user"></i> Account Info</li>
            <li><a href="../user_module/jobs_applied.php"><i class="fas fa-briefcase"></i> Jobs Applied</a></li>
            <li><a href="../user_module/saved_jobs.php"><i class="fas fa-heart"></i> Saved Jobs</a></li>
        </ul>
    </aside>
    <main class="profile-main-content">
        <h2>Account Settings</h2>   
        <form method="POST" action="" class="profile-form">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="user_full_name" value="<?php echo $user_data['full_name']; ?>">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="user_email" value="<?php echo $user_data['email']; ?>">
            </div>
            <input type="hidden" name="user_password" value="<?php echo $user_data['password']; ?>">

            <input type="submit" name="update_profile" value="Update Profile" class="update-btn">
        </form>
    </main>

</div>

<?php include_once '../includes/footer.php'; ?>
</body>
</html>