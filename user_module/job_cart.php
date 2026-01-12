


<div class="job-cart">
    <form method="POST" action="../user_actions/save_job.php?id=<?php echo $row['job_id']; ?>">
       <input type="submit" name="save_job" value="Save Job" class="save-btn">
    </form>
    <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
    <div class="meta-info">
        <strong>Publish Date:</strong> <?php echo date('d-M-Y', strtotime($row['publish_date'])); ?><br>
        <strong>Source:</strong> <?php echo $row['source_name'] ?? 'Not Specified'; ?><br>
        <strong>Testing Service:</strong> <?php echo $row['service_name'] ?? 'Not Specified'; ?><br>
        <strong>Location:</strong> <?php echo $row['city_name'] ?? 'Multiple Cities'; ?><br>
        <strong>Expire:</strong> <?php echo $row['last_date'] ?? 'Multiple Cities'; ?>
    </div>
    <p style="color: #666; font-size: 0.95em;">
        <?php echo $row['job_description'], 0, 120; ?>...
    </p>
    <a href="../user_module/apply_job_page.php?id=<?php echo $row['job_id']; ?>" class="apply-link">View Details & Apply →</a>
</div>