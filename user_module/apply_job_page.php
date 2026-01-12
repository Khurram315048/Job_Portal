<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<h2>Invalid Job Request</h2>";
    exit();
}

$job_id=mysqli_real_escape_string($conn, $_GET['id']);
$sql="SELECT jobs.*, 
               cities.city_name, 
               job_sources.source_name, 
               testing_services.service_name 
        FROM jobs
        LEFT JOIN cities ON jobs.city_id=cities.city_id
        LEFT JOIN job_sources ON jobs.job_source_id=job_sources.job_source_id
        LEFT JOIN testing_services ON jobs.testing_service_id=testing_services.testing_service_id
        WHERE jobs.job_id='$job_id' AND jobs.is_deleted=0";

$result=mysqli_query($conn, $sql);
$job=mysqli_fetch_assoc($result);

if(!$job){
    echo "<h2>Job Not Found</h2>";
    exit();
}


$already_applied=false;
if(isset($_SESSION['id'])) {
    $current_user=$_SESSION['id'];
    $check_query="SELECT * FROM applied_jobs WHERE job_id = '$job_id' AND user_id = '$current_user' AND is_deleted = 0";
    $check_res=mysqli_query($conn, $check_query);
    if(mysqli_num_rows($check_res)>0){
        $already_applied=true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $job['job_title']; ?> | Job Details</title>
    <link rel="stylesheet" href="../style/job_display.css">
    <link rel="stylesheet" href="../style/modal_style.css">
    <link rel="stylesheet" href="../style/apply_form.css">
</head>
<body>

<div class="job-details-container">
    <header class="job-details-header">
        <h1><?php echo $job['job_title']; ?></h1>
        <p>
            <strong>Posted on:</strong> <?php echo date('d M, Y', strtotime($job['publish_date'])); ?> | 
            <strong>Location:</strong> <?php echo $job['city_name']; ?> |
            <strong>Expire At:</strong> <?php echo $job['last_date']; ?>
        </p>
    </header>

    <div class="info-bar">
        <div class="info-item">
            <strong>Department</strong>
            <span><?php echo $job['source_name']; ?></span>
        </div>
        <div class="info-item">
            <strong>Testing Service</strong>
            <span><?php echo $job['service_name']; ?></span>
        </div>
        <div class="info-item">
            <strong>Job Status</strong>
            <span><?php echo $job['job_status']; ?></span>
        </div>
    </div>

    <main>
        <section>
            <h3>Job Description</h3>
            <div class="description-content">
                <?php echo $job['job_description']; ?>
            </div>
        </section>

        <?php if(!empty($job['requirements'])) { ?>
            <section>
                <h3>Requirements & Skills</h3>
                <div class="requirements-content">
                    <?php echo $job['requirements']; ?>
                </div>
            </section>
        <?php } ?>

        <div class="action-section">
            <h3>Interested in this position?</h3>
            
            <?php if(isset($_SESSION['id'])) { ?>
                <?php if($already_applied) { ?>
                    <button type="button" class="btn-apply" style="background-color: #666; cursor: default;" disabled>
                        <i class="fas fa-check-circle"></i> Already Applied
                    </button>
                <?php 
            } else { ?>
                    <button type="button" id="openApplyBtn" class="btn-apply">Apply for this Job</button>
                <?php } ?>
            <?php
         } else { ?>
                <p><em>Please <a href="user_login.php">Login</a> to submit your application.</em></p>
            <?php } ?>

            <br><br>
            <form method="POST" action="../user_actions/save_job.php?id=<?php echo $job['job_id']; ?>">
                <input type="submit" name="save_job" value="Save for Later" class="btn-save">
            </form>
        </div>
    </main>
    <a href="jobs_view.php" class="back-link">← Back to Job Listings</a>
</div>

<div id="applyModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Submit Your Application</h3>
        <p>Job: <strong><?php echo $job['job_title']; ?></strong></p>
        
        <form method="POST" action="../user_actions/apply_job_action.php" enctype="multipart/form-data">
            <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="applicant_name" value="<?php echo $_SESSION['user_full_name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="applicant_email" value="<?php echo $_SESSION['user_email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>Highest Qualification</label>
                    <select name="applicant_qualification" required>
                        <option value="">--Select--</option>
                        <option value="matric">Matric</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="bachelor">Bachelor</option>
                        <option value="master">Master</option>
                        <option value="phd">PhD</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Years of Experience</label>
                    <select name="applicant_experience" required>
                        <option value="">--Select--</option>
                        <?php   
                        $i=0;
                        while($i < 11) {
                            $label=($i == 0) ? "Fresh / Less than 1" : $i . " Year" . ($i > 1 ? 's' : '');
                            echo "<option value='$i'>$label</option>";
                            $i++; 
                        } 
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Permanent Address</label>
                    <textarea name="applicant_address" rows="3" placeholder="Enter Complete Address" required></textarea>
                </div>
                <div class="form-group">
                    <label>Profile Picture</label>
                    <input type="file" name="applicant_pic" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Upload CV (PDF)</label>
                    <input type="file" name="applicant_cv" accept=".pdf" required>
                </div>
            </div>

            <div class="modal-buttons">
                <button type="submit" name="confirm_apply" class="confirm-btn">Apply Now</button>
                <button type="button" id="cancelApplyBtn" class="cancel-btn">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/apply_modal.js"></script>
<?php include_once '../includes/footer.php'; ?>
</body>
</html>