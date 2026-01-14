<?php 
require_once '../includes/conn_db.php'; 
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Jobs </title>
    <link rel="stylesheet" href="../style/header_footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .logo a {
            color: white !important;      
            text-decoration: none;      
            display: flex;              
            align-items: center;
            gap: 10px;                   
        }
    </style>
</head>
<body>

<div class="header">
   <div class="logo">
        <i class="fas fa-briefcase"></i> Pakistan Government Job Site
</div>
    <div class="nav">
        <a href="#"><i class="fas fa-users"></i> Dashboard</a>
        <a href="#"><i class="fas fa-plus"></i> Jobs</a>
        <a href="#"><i class="fas fa-building"></i> Contact Us</a>
        <a href="#"><i class="fas fa-book"></i> Profile</a>
        <a href=" ../user_module/home_view.php" class="btn"><i class="fas fa-sign-out-alt"></i>User View</a>
        <a href="../user_module/user_logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>