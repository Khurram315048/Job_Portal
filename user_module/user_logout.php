<?php
session_start(); 
session_unset(); 
session_destroy(); 

header('Location: ../user_module/home_view.php');
exit();
?>