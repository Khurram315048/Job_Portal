<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';


if(!isset($_SESSION['id'])){
    header("Location: ../user_module/user_login.php");
    exit();
}

$user_id=$_SESSION['id'];


$query="SELECT 
            applied_jobs.applied_at,
            jobs.job_title,
            jobs.publish_date,
            jobs.job_description,
            job_sources.source_name,
            cities.city_name
          FROM applied_jobs
          INNER JOIN jobs ON applied_jobs.job_id=jobs.job_id
          LEFT JOIN job_sources ON jobs.job_source_id=job_sources.job_source_id
          LEFT JOIN cities ON jobs.city_id=cities.city_id
          WHERE applied_jobs.user_id='$user_id' AND applied_jobs.is_deleted=0
          ORDER BY applied_jobs.applied_at DESC";

$result=mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Applied Jobs</title>
    <link rel="stylesheet" href="../style/appliedjob_style.css">
</head>
<body>

<div class="applied-container">
    <h2 class="page-title">My Applied Applications</h2>

    <?php 
    if(mysqli_num_rows($result) > 0){ 
        ?>
        <?php
         while($row=mysqli_fetch_assoc($result)){ 
            ?>
            <div class="applied-cart">
                <div class="cart-header">
                    <h3><?php echo $row['job_title']; ?></h3>
                    <span class="status-badge"><i class="fas fa-check"></i> Applied</span>
                </div>

                <div class="applied-meta">
                    <strong>Publish Date:</strong> <?php echo date('d-M-Y', strtotime($row['publish_date'])); ?> | 
                    <strong>Source:</strong> <?php echo $row['source_name'] ?? 'N/A'; ?> |
                    <strong>Location:</strong> <?php echo $row['city_name']; ?>
                </div>

                <div class="applied-description">
                    <?php echo $row['job_description']; ?>...
                </div>

                <div class="applied-footer">
                    <i class="fas fa-calendar-alt"></i> Application Submitted on: 
                    <strong><?php echo date('d-M-Y H:i A', strtotime($row['applied_at'])); ?></strong>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="applied-cart" style="text-align:center;">
            <p>You haven't applied for any jobs yet.</p>
            <a href="jobs_view.php" style="color:#006633; font-weight:bold;">Browse Jobs Now</a>
        </div>
    <?php } ?>
</div>

</body>
</html>

<?php include_once '../includes/footer.php'; ?>