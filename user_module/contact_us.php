<?php
include_once '../includes/conn_db.php';
include_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Government Jobs</title>
    <link rel="stylesheet" href="../style/contact_page.css">
</head>
<body>

    <div class="contact-page-wrapper">
        <h2>Get In Touch</h2>
        <p>Have questions about a job or need technical help? Send us a message.</p>

        <form method="POST" action="../user_actions/user_contact.php" class="contact-form">
            <label for="full_name">Full Name</label>
            <input type="text" name="user_full_name" placeholder="Enter your full name" required>
            <label for="email">Email Address</label>
            <input type="email" name="user_email" placeholder="Enter your email" required>
            <label for="description">Your Message</label>
            <textarea name="user_message" placeholder="How can we help you?" required></textarea>
            <input type="submit" name="user_contact" value="Send Message">
        </form>
    </div>

</body>
</html>

<?php include_once '../includes/footer.php'; ?>