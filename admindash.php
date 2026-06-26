<?php
//session_start();
include 'connect.php'; 

// CRITICAL: Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location:loginform.php ");
    exit();
}

// 1. Fetch total number of Job Seekers (Users with role 'jobseeker')
$total_users = 0;
$sql_users = "SELECT COUNT(user_id) AS total_users FROM users WHERE role = 'jobseeker'";
$result_users = $conn->query($sql_users);
if ($result_users && $result_users->num_rows > 0) {
    $row_users = $result_users->fetch_assoc();
    $total_users = intval($row_users['total_users']);
}

// 2. Fetch total number of Companies (Users with role 'admin' or 'recruiter')
$total_companies = 0;
$sql_companies = "SELECT COUNT(user_id) AS total_companies FROM users WHERE role = 'admin' OR role = 'recruiter'";
$result_companies = $conn->query($sql_companies);
if ($result_companies && $result_companies->num_rows > 0) {
    $row_companies = $result_companies->fetch_assoc();
    $total_companies = intval($row_companies['total_companies']);
}

// 3. Fetch average rating (retaining existing metric)
$sql_rating = "SELECT AVG(rating) AS average_rating FROM feedback";
$result_rating = $conn->query($sql_rating);

$average_rating = "N/A";
if ($result_rating && $result_rating->num_rows > 0) {
    $row_rating = $result_rating->fetch_assoc();
    if ($row_rating['average_rating'] !== null) {
        $average_rating = round($row_rating['average_rating'], 2);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Job Portal Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* New CSS for the Admin Dashboard cards */
        .dash-cards-container {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap; /* Allows wrapping on smaller screens */
        }
        .dash-card {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            width: 280px;
            cursor: pointer;
        }
        .dash-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .dash-card h4 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }
        .dash-card .metric-count {
            font-size: 2.5rem;
            font-weight: bold;
            color: #007bff; /* Primary color for metrics */
            margin-bottom: 15px;
        }
        .dash-card a {
            text-decoration: none;
            color: #007bff;
            font-weight: 600;
        }
        .dash-card i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #007bff;
        }
        /* Style adjustments for the existing metric box */
        .dashboard-metrics {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }
        .metric-box {
            background-color: #e6f7ff;
            color: #007bff;
            border: 1px solid #b3e0ff;
            padding: 15px 30px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
        }
        .admin-img-container { /* Hiding the old image container */
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="logo.jpg" alt="Hirehub Logo">
        </div>
        <nav>
            <ul>
                <li><a href="homepage.php">Home</a></li>
                <li><a href="postjobform.php">Post Job</a></li>
                <li><a href="jobcategories.html">View Jobs</a></li>
                <li><a href="admin_view_application.php">View Applications</a></li>
                <li><a href="view_feedback.php">View Feedback</a></li>
                <li><a href="view_query.php">View Query</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="slogan-container">
            <div class="slogan">
                Empower <span>Admin</span> - Manage Jobs, Feedback & Queries with Ease!
            </div>
            <div class="dashboard-metrics">
                <div class="metric-box">
                    <h3>Portal Rating</h3>
                    <p><?php echo htmlspecialchars($average_rating); ?> / 5</p>
                </div>
            </div>
        </div>
        
        <!-- NEW CARD LAYOUT IMPLEMENTATION -->
        <div class="dash-cards-container">
            <!-- User Management Card -->
            <a href="manage_user_and_status.php" class="dash-card">
                <i class="fa-solid fa-users"></i>
                <h4>Users</h4>
                <p>View application status & details</p>
            </a>

            <!-- Company/Recruiter Management Card -->
            <a href="manage_companies.php" class="dash-card">
                <i class="fa-solid fa-building"></i>
                <h4>Company</h4>
                <p>View company accounts & job posts</p>
            </a>
            <a href="admin_reports.php" class="dash-card">
                <i class="fa-solid fa-users"></i>
                <h4>Reports</h4>
                <p>View report status & details</p>
            </a>
            
            
        </div>
        
        <!-- Old admin-img-container is now effectively hidden/removed -->

    </main>
    <footer>
        <!-- Footer content if available -->
    </footer>
</body>
</html>
