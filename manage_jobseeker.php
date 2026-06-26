<?php
//session_start();
include 'connect.php'; 

// CRITICAL: Ensure only Admins can view this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

$selected_status = isset($_GET['status']) ? trim($_GET['status']) : '';
$user_list = [];

// --- A. DATA FETCH FOR SUMMARY CARDS (Counts for Pending, Reviewed, Hired) ---
$status_counts = [
    'Pending' => 0,
    'Reviewed' => 0,
    'Hired' => 0
];

// Query to get the count of unique users for each application status
$sql_counts = "
    SELECT 
        a.status, 
        COUNT(DISTINCT a.user_id) AS user_count
    FROM 
        applications a
    GROUP BY 
        a.status
";
$result_counts = $conn->query($sql_counts);

if ($result_counts) {
    while ($row = $result_counts->fetch_assoc()) {
        $status_counts[$row['status']] = intval($row['user_count']);
    }
}


// --- B. DATA FETCH FOR USER LIST (If a status card was clicked) ---
if (!empty($selected_status)) {
    // Select unique users who have applications with the selected status
    $sql_users = "
        SELECT DISTINCT 
            u.user_id, 
            u.full_name, 
            u.email
        FROM 
            users u
        JOIN 
            applications a ON u.user_id = a.user_id
        WHERE 
            a.status = ?
        ORDER BY 
            u.full_name ASC
    ";
    
    $stmt = $conn->prepare($sql_users);
    if ($stmt) {
        $stmt->bind_param("s", $selected_status);
        $stmt->execute();
        $result_users = $stmt->get_result();
        while ($row = $result_users->fetch_assoc()) {
            $user_list[] = $row;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Manage Job Seekers</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-title { text-align: center; color: #007bff; margin: 30px 0; }
        /* Card Styles */
        .status-cards-container {
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }
        .status-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            width: 250px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            text-decoration: none;
            color: inherit;
        }
        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .status-card h4 { margin-bottom: 15px; font-size: 1.2rem; }
        .status-card .count { font-size: 3rem; font-weight: bold; }
        
        .status-Pending { background-color: #ffedb3; border-left: 5px solid #ffc107; }
        .status-Reviewed { background-color: #d8f3f8; border-left: 5px solid #17a2b8; }
        .status-Hired { background-color: #d4edda; border-left: 5px solid #28a745; }

        /* List Styles */
        .user-list-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .user-list-container h3 {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .user-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .user-row:last-child { border-bottom: none; }
        .user-details { font-weight: 500; }
        .user-details span { color: #555; font-size: 0.9em; margin-left: 10px; }
        .user-link {
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        .user-link:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.jpg" alt="Hirehub Logo"></div>
        <nav>
            <ul>
                <li><a href="admindash.php">Dashboard</a></li>
                <li><a href="postjobform.php">Post Job</a></li>
                <li><a href="view_user_status.php">View Applications</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2 class="page-title">Job Seeker Application Status Summary</h2>

        <!-- Status Cards -->
        <div class="status-cards-container">
            <?php foreach ($status_counts as $status => $count): ?>
                <a href="manage_jobseekers.php?status=<?php echo urlencode($status); ?>" class="status-card status-<?php echo $status; ?>">
                    <h4>Users with Status: <?php echo htmlspecialchars($status); ?></h4>
                    <div class="count"><?php echo $count; ?></div>
                    <p>Click to view users</p>
                </a>
            <?php endforeach; ?>
        </div>
        
        <!-- User List (Only shown when a status is selected) -->
        <?php if (!empty($selected_status)): ?>
            <div class="user-list-container">
                <h3>Job Seekers with Application Status: "<?php echo htmlspecialchars($selected_status); ?>"</h3>
                <?php if (!empty($user_list)): ?>
                    <?php foreach ($user_list as $user): ?>
                        <div class="user-row">
                            <div class="user-details">
                                <?php echo htmlspecialchars($user['full_name']); ?>
                                <span>(<?php echo htmlspecialchars($user['email']); ?>)</span>
                            </div>
                            <a href="user_application_details.php?user_id=<?php echo htmlspecialchars($user['user_id']); ?>" class="user-link">
                                View Status <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No users found with the status "<?php echo htmlspecialchars($selected_status); ?>".</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
