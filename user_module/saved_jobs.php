<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';

if(!isset($_SESSION['id'])){
    header("Location: ../user_module/user_login.php");
    exit();
}

$user_id=$_SESSION['id'];
$jobFile='../JSON/saved_jobs.json';
$userSavedJobs=[];


if(file_exists($jobFile)) {
    $allJobs=json_decode(file_get_contents($jobFile), true) ?? [];
    foreach($allJobs as $job){
        if($job['user_id'] == $user_id){
            $userSavedJobs[]=$job;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Saved Jobs</title>
   <link rel="stylesheet" href="../style/job_cart_style.css">
</head>
<body>
    <h2>Your Saved Jobs</h2>

    <?php if (empty($userSavedJobs)): ?>
        <p>You haven't saved any jobs yet.</p>
    <?php else: ?>
        <?php foreach ($userSavedJobs as $job): ?>
            <div class="job-cart" style="border: 1px solid #ccc; padding: 15px; margin-bottom: 10px;">
                <h3><?php echo $job['job_title']; ?></h3>
                <div class="meta-info">
                    <strong>Publish Date:</strong> <?php echo date('d-M-Y', strtotime($job['publish_date'])); ?><br>
                    <strong>Location:</strong> <?php echo $job['city_name']; ?><br>
                    <strong>Status:</strong> <span style="color: green;"><?php echo $job['status']; ?></span>
                </div>
                <br>
                <a href="../user_module/apply_job_page.php?id=<?php echo $job['job_id']; ?>" class="apply-link">View Details & Apply →</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="user_profile.php">Back to Profile</a></p>
</body>
</html>

<?php include_once '../includes/footer.php'; ?>