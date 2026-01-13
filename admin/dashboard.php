<?php
include_once '../includes/conn_db.php';
include_once '../admin/components/admin_header.php'; 

/*$query="SELECT 
            jobs.*, 
            job_sources.source_name, 
            testing_services.service_name,
            cities.city_name
          FROM jobs
          LEFT JOIN job_sources ON jobs.job_source_id=job_sources.job_source_id
          LEFT JOIN testing_services ON jobs.testing_service_id=testing_services.testing_service_id
          LEFT JOIN cities ON jobs.city_id=cities.city_id
          WHERE jobs.job_status='Active' AND jobs.is_deleted=0 
          ORDER BY jobs.created_at DESC LIMIT 3";

$result=mysqli_query($conn, $query);*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Government Jobs</title>
    <link rel="stylesheet" href="../style/home_style.css">
    <link rel="stylesheet" href="../style/job_cart_style.css">
</head>
<body>

    <div class="main-layout">
        <aside class="sidebar">
            <?php include_once '../user_module/jobs_filter.php'; ?>
        </aside>
        <div class="job-list-container">
            <h2 style="color: #006633; margin-top: 0;">Admin Dashboard</h2>
            <?php 
           /* if(mysqli_num_rows($result) > 0){
                while($row=mysqli_fetch_assoc($result)){
                    include '../user_module/job_cart.php';
                }
            } 
            else {
                echo "<p>No jobs found.</p>";
            }*/
            ?>
        </div>

    </div>

</body>
</html>
<?php include_once '../includes/footer.php'; ?>