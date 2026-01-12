<?php

$conn=mysqli_connect("127.0.0.1:3307", "root", "", "job_portal");
if(!$conn) 
    {
        die("Connection failed: ".mysqli_connect_error()); 
    }

?>