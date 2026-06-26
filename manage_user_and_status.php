<?php
//session_start();
include 'connect.php'; 

// CRITICAL: Ensure only Admins can view this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

$user_summary = [];
$query_failed = false;
$error_message = '';

// UPDATED QUERY: Removed 'registration_date' for compatibility.
// We now sort by u.user_id DESC, which should reflect the order of registration.
$sql_summary = "
    SELECT 
        u.user_id, 
        u.full_name, 
        u.email, 
        COUNT(a.application_id) AS total_applications
    FROM 
        users u
    LEFT JOIN 
        applications a ON u.user_id = a.user_id
    GROUP BY
        u.user_id, u.full_name, u.email
    ORDER BY 
        u.user_id DESC 
";

$result_summary = $conn->query($sql_summary);

// --- CRITICAL DEBUGGING CHECK ADDED HERE ---
if (!$result_summary) {
    $query_failed = true;
    // Updated error message to reflect the possible cause (missing column)
    $error_message = "Database Query Failed: " . $conn->error . ". Check your 'users' and 'applications' tables exist and the column names (user_id, full_name, email) are correct.";
} else {
    // Only fetch data if the query succeeded
    while ($row = $result_summary->fetch_assoc()) {
        $user_summary[] = $row;
    }
}
// ------------------------------------------

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Manage Job Seekers - Application Summary</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-title { text-align: center; color: #007bff; margin: 30px 0; }
        .user-list-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f8f8f8; }

        .view-link {
            text-decoration: none;
            background-color: #28a745;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background-color 0.2s;
            font-size: 0.9em;
        }
        .view-link:hover { background-color: #1e7e34; }
        .application-count {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            background-color: #ffc107;
            font-weight: bold;
        }
        /* Style for the new error box */
        .error-box {
            padding: 20px; 
            background-color: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb; 
            border-radius: 8px; 
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.jpg" alt="Hirehub Logo"></div>
        <nav>
            <ul>
                <li><a href="admindash.php">Dashboard</a></li>
                <li><a href="postjobform.php">Post Job</a></li>
                <li><a href="admindash.php">Manage Seekers</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2 class="page-title"><i class="fa-solid fa-users"></i> Job Seeker Application Summary</h2>

        <div class="user-list-container">
            <?php if ($query_failed): ?>
                <!-- Display Critical Error -->
                <div class="error-box">
                    <p><strong>CRITICAL ERROR:</strong> The database could not retrieve the user list.</p>
                    <p><?php echo htmlspecialchars($error_message); ?></p>
                    <p>Check your `connect.php` file and database structure.</p>
                </div>
            <?php elseif (!empty($user_summary)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <!-- REMOVED 'Joined Date' header -->
                            <th>Total Applications</th>
                            <th>Detailed Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($user_summary as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <!-- REMOVED the registration_date table cell -->
                                <td>
                                    <span class="application-count">
                                        <?php echo htmlspecialchars($user['total_applications']); ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Link to the detailed status page, passing the user_id -->
                                    <?php if ($user['total_applications'] > 0): ?>
                                        <a href="user_application_details.php?user_id=<?php echo htmlspecialchars($user['user_id']); ?>" class="view-link">
                                            View Status Report <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    <?php else: ?>
                                        No Applications
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <!-- Display if Query Succeeded but Returned 0 Rows -->
                <p style="text-align: center; font-size: 1.1em; color: #555;">No job seekers have registered yet. Please ensure you have test users in your `users` table.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
