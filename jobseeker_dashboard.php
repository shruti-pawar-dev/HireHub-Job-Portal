<?php
//session_start();
include 'connect.php';

// Check if the user is logged in. If not, redirect to the login page.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: loginform.php");
    exit();
}

// Fetch user data from the database
$email = $_SESSION['user_email'];

$sql = "SELECT full_name, email FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    // If user data can't be found, destroy the session and redirect to login
    session_destroy();
    header("Location: loginform.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #e9ebee; color: #333; }
        
        .header { background-color: #1843bbff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header img{height:65px;width:auto;object-fit: contain; border:2px solid transparent; border-radius :6px; transform: all 0.3s ease;}
     .header img:hover{ border:2px solid white; box-shadow: 0 0 20px #020e11ff;}
        .header nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; transition: color 0.3s; }
        .header nav a:hover { background-color: #ffcc00;color: black;padding:5px 5px 5px 5px;border-radius: 5%;text-decoration: none; }
        
        .dashboard-container { max-width: 900px; margin: 30px auto; padding: 20px; background-color: #fff; box-shadow: 0 0 15px rgba(0, 0, 0, 0.05); border-radius: 8px; }
        
        .welcome-section { text-align: center; padding: 20px; border-bottom: 1px solid #cec7c7ff; margin-bottom: 20px; }
        .welcome-section h2 { margin-top: 0; font-size: 2em; color: #333; }
        .welcome-section p { color: #666; }
        
        .dashboard-content { display: flex; flex-wrap: wrap; justify-content: space-between; }
        .dashboard-card { background-color: #f8f9fa; border: 1px solid #7d7f81ff; border-radius: 8px; padding: 20px; margin-bottom: 20px; flex-basis: 48%; box-sizing: border-box; }
        .dashboard-card h3 { margin-top: 0; color: #007bff; }

        .footer { text-align: center; padding: 5px; background-color: #96999bff; color: blue; margin-top: 30px; font-size: 0.9em; }
    </style>
</head>
<body>

    <div class="header">
        <img src="logo.jpg"></img>
        <nav>
            <a href="homepage.php">Home</a>
            <a href="feed_back.php">Feedback</a>
            <a href="ask_query.php">Ask Query</a>
            <a href="logout.html">Logout</a>
        </nav>
    </div>

    <div class="dashboard-container">
        <div class="welcome-section">
            <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
            <p>Your personalized dashboard is ready. Use the navigation to manage your job applications and profile.</p>
        </div>
            
            <div class="dashboard-card">
                <h3>Recent Applications</h3>
                <p>Track the status of your recent job applications.</p>
                <p><a href="jobseeker_view_applied_jobs.php">View Applications</a></p>
            </div>
            
            <div class="dashboard-card">
                <h3>Job Recommendations</h3>
                <p>Discover new job listings based on your skills.</p>
                <p><a href="jobcategories.html">Browse Jobs</a></p>
            </div>
            
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Hirehub. All Rights Reserved.</p>
    </div>

</body>
</html>