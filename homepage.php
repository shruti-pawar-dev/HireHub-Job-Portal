<?php
//session_start();
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
<header>
        <img src="logo.jpg"></img>
    <ul>
    <li><a href="homepage.php">Home</a></li>
    <li><a href="About.html">About Us</a></li>
    <li><a href="jobcategories.html">Jobs</a></li>
    <li><a href="contact_us.php">Contact Us</a></li>   
    <?php
                // 1. Check if the ADMIN is logged in
                if (isset($_SESSION['admin_id'])) {
                    echo '<li><a href="admindash.php" class="dashboard-button">Admin Dashboard</a></li>';
                    echo '<li><a href="logout.php">Logout</a></li>'; // Assuming you have a logout script
                } 
                // 2. Check if the JOB SEEKER is logged in
                else if (isset($_SESSION['user_id'])) {
                    echo '<li><a href="jobseeker_dashboard.php" class="dashboard-button">Jobseeker Dashboard</a></li>';
                    echo '<li><a href="logout.php">Logout</a></li>'; // Assuming you have a logout script
                } 
                // 3. Neither is logged in, show the default Login button
                else {
                    echo '<li><a href="loginform.php" class="login-button">Login</a></li>';
                }
    ?>         
    </ul>
  </header>

<div class="hero">
    <h2>Find Your Dream Job Today</h2>
</div>

<section>
    <h3>Welcome to Hirehub</h3>
    <p>Our platform connects job seekers with top industries. Whether you're a fresher or experienced professional, find the right job for you and apply with ease.</p>
</section>

<footer>
    <p>&copy; 2025 HIREHUB | All Rights Reserved</p>
</footer>
</body>
</html>