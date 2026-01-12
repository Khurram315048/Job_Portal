<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';

$where_clauses=[];
$limit="LIMIT 3"; 


if(isset($_POST['search_job'])){
    $limit = ""; 
    if(!empty($_POST['job_name'])) 
    { 
        $val=$_POST['job_name'];
        $where_clauses[]="jobs.job_title LIKE '%$val%'";
    }
    if(!empty($_POST['job_location'])){
        $val=$_POST['job_location']; 
        $where_clauses[] = "jobs.city_id = '$val'"; 
    }
    if(!empty($_POST['job_service'])){
        $val=$_POST['job_service'];
        $where_clauses[]="jobs.testing_service_id = '$val'"; 
    }
} 


if(isset($_GET['city_id'])){
    $limit=""; 
    $val=$_GET['city_id'];
    $where_clauses[]="jobs.city_id = '$val'";
}
if(isset($_GET['province_id'])){
    $limit=""; 
    $val=$_GET['province_id'];
    $where_clauses[] = "cities.province_id = '$val'";
}
if(isset($_GET['service_id'])){
    $limit=""; 
    $val=$_GET['service_id'];
    $where_clauses[] = "jobs.testing_service_id = '$val'";
}

$base_query="SELECT jobs.*, cities.city_name, job_sources.source_name, testing_services.service_name 
               FROM jobs
               LEFT JOIN cities ON jobs.city_id=cities.city_id
               LEFT JOIN job_sources ON jobs.job_source_id=job_sources.job_source_id
               LEFT JOIN testing_services ON jobs.testing_service_id=testing_services.testing_service_id
               WHERE jobs.is_deleted=0 AND jobs.job_status='Active'";

if(count($where_clauses) > 0){
    $base_query .= " AND " . implode(' AND ', $where_clauses);
}

$base_query .= " ORDER BY jobs.created_at DESC $limit";
$result=mysqli_query($conn, $base_query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Jobs | Government Jobs</title>
    <link rel="stylesheet" href="../style/jobs_view_style.css">
    <link rel="stylesheet" href="../style/job_cart_style.css">
</head>
<body>

<div class="jobs-page-container">
    <section class="search-section">
        <form method="POST" action="">
            <input type="text" name="job_name" placeholder="Job Title or Keyword...">
            <select name="job_location">
                <option value="">All Locations</option>
                <?php
                $sql="SELECT * FROM cities WHERE is_deleted=0";
                $city_query=mysqli_query($conn, $sql);  
                while($data=mysqli_fetch_assoc($city_query)){
                    echo "<option value='".$data['city_id']."'>".$data['city_name']."</option>";
                }
                ?>
            </select>
            <select name="job_service">
                <option value="">All Testing Services</option>
                <?php   
                $get_sql="SELECT * FROM testing_services WHERE is_deleted=0";
                $service_query=mysqli_query($conn, $get_sql);
                while($get_data=mysqli_fetch_assoc($service_query)){
                    echo "<option value='".$get_data['testing_service_id']."'>".$get_data['service_name']."</option>";
                }
                ?>
            </select>
            <input type="submit" name="search_job" value="Search Jobs">
        </form>
    </section>
    <div class="main-content-area">
        <aside class="sidebar">
            <?php include_once '../user_module/jobs_filter.php'; ?>
        </aside>
        <main class="jobs-list-column">
            <?php
            if(mysqli_num_rows($result) > 0){
                while($row=mysqli_fetch_assoc($result)){
                    include '../user_module/job_cart.php';
                }
            } 
            else{
                echo "<div class='job-cart' style='width:100%'><p>No jobs found matching your criteria. Try adjusting your filters.</p></div>";
            }
            ?>
        </main>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
</body>
</html>