<?php include_once '../includes/conn_db.php'; ?>

<div class="job-filter">
    
    <h4><i class="fas fa-map-marker-alt"></i> Jobs By City</h4>
    <ul>
        <?php
        $city_res=mysqli_query($conn, "SELECT * FROM cities WHERE is_deleted=0 LIMIT 5");
        while($c = mysqli_fetch_assoc($city_res)){
            echo "<li><a href='jobs_view.php?city_id=".$c['city_id']."'>".$c['city_name']."</a></li>";
        }
        ?>
    </ul>

    <h4><i class="fas fa-flag"></i> Jobs By Province</h4>
    <ul>
        <?php
        $prov_res = mysqli_query($conn, "SELECT * FROM provinces WHERE is_deleted=0");
        while($p = mysqli_fetch_assoc($prov_res)){
            echo "<li><a href='jobs_view.php?province_id=".$p['province_id']."'>".$p['province_name']."</a></li>";
        }
        ?>
    </ul>

    <h4><i class="fas fa-file-alt"></i> Testing Services</h4>
    <ul>
        <?php
        $serv_res = mysqli_query($conn, "SELECT * FROM testing_services WHERE is_deleted=0");
        while($s = mysqli_fetch_assoc($serv_res)){
            echo "<li><a href='jobs_view.php?service_id=".$s['testing_service_id']."'>".$s['service_name']."</a></li>";
        }
        ?>
    </ul>

    <p><a href="jobs_view.php"><i class="fas fa-sync-alt"></i> Clear All Filters</a></p>
</div>