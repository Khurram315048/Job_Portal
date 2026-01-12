<?php
session_start();
include_once '../includes/conn_db.php';

// FIX 1: If NOT logged in
if(!isset($_SESSION['id'])){
    // Remember which job they wanted to save
    $_SESSION['pending_save_job_id'] = $_GET['id']; 
    header('Location: ../user_module/user_login.php');
    exit();
}

// Logic to save the job (either from a click OR after a login redirect)
if((isset($_POST['save_job']) || isset($_SESSION['pending_save_job_id'])) && (isset($_GET['id']) || isset($_SESSION['pending_save_job_id']))){
    
    $user_id = $_SESSION['id'];
    // Get ID from URL or from the Session we saved earlier
    $jobId = $_GET['id'] ?? $_SESSION['pending_save_job_id'];
    
    // Clean up the pending session so it doesn't save twice
    unset($_SESSION['pending_save_job_id']);

    $jsonFolder = '../JSON/';
    if(!file_exists($jsonFolder)){ mkdir($jsonFolder, 0777, true); }
    $jobFile = $jsonFolder . 'saved_jobs.json';

    // Fetch details
    $sql = "SELECT j.*, c.city_name FROM jobs j 
            LEFT JOIN cities c ON j.city_id = c.city_id 
            WHERE j.job_id = '$jobId' AND j.is_deleted = 0";
    $res = mysqli_query($conn, $sql);
    $job_data = mysqli_fetch_assoc($res);

    if($job_data){
        $savedJobs = [];
        if (file_exists($jobFile)) {
            $jsonData = file_get_contents($jobFile);
            $savedJobs = json_decode($jsonData, true) ?? [];
        }

        // Check for duplicates
        foreach($savedJobs as $entry){
            if($entry['user_id'] == $user_id && $entry['job_id'] == $jobId){
                echo "<script>alert('Job already saved!'); window.location.href='../user_module/jobs_view.php';</script>";
                exit();
            }
        }

        $newSavedJob = [
            'save_id' => uniqid(),
            'user_id' => $user_id,
            'job_id' => $jobId,
            'job_title' => $job_data['job_title'],
            'publish_date' => $job_data['publish_date'],
            'city_name' => $job_data['city_name'] ?? 'Multiple Cities',
            'status' => "Saved"
        ];

        $savedJobs[] = $newSavedJob;
        file_put_contents($jobFile, json_encode($savedJobs, JSON_PRETTY_PRINT));
        
        echo "<script>alert('Job Saved successfully!'); window.location.href='../user_module/jobs_view.php';</script>";
        exit();
    }
}
?>