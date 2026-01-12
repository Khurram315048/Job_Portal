<?php
session_start();
include_once '../includes/conn_db.php';



$jobId = $_POST['job_id'] ?? $_GET['id'];
$user_id = $_SESSION['id'];

if(!isset($jobId)){
    header('Location: ../user_module/jobs_view.php');
    exit();
}

if(isset($_POST['confirm_apply'])){
    $full_name=$_POST['applicant_name'];
    $email=$_POST['applicant_email'];
    $qualification=$_POST['applicant_qualification'];
    $experience=$_POST['applicant_experience'];
    $address=$_POST['applicant_address'];

    
    $profile_pic=$_FILES['applicant_pic'];
    $pic_filename=$profile_pic['name']; 
    $pic_tempname=$profile_pic['tmp_name'];
    $pic_destination='../candidates_pics/' .$pic_filename;
    move_uploaded_file($pic_tempname, $pic_destination);

    $resume=$_FILES['applicant_cv'];
    $resume_filename=$resume['name']; 
    $cv_tempname=$resume['tmp_name'];
    $cv_destination='../candidates_resume/' .$resume_filename;
    move_uploaded_file($cv_tempname, $cv_destination);

    
    $apply_sql="INSERT INTO applied_jobs (job_id, user_id, full_name, email, address, qualification, experience_years, profile_pic, cv_path, applied_at, is_deleted) 
                  VALUES ('$jobId','$user_id','$full_name','$email','$address','$qualification','$experience','$pic_destination','$cv_destination',NOW(),0)";
    
    if(mysqli_query($conn,$apply_sql)){
        header("Location: ../user_module/apply_job_page.php?id=$jobId&msg=success");
        exit();
    } 
    else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>