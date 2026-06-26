<?php
//session_start();
include 'connect.php'; 

// 1. Authentication Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

// 2. Input Validation
if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    echo "<p style='color: red; text-align: center;'>Error: Invalid or missing Job Seeker ID.</p>";
    exit();
}

// Sanitize the input
$user_id = intval($_GET['user_id']);

$user_full_name = "Job Seeker"; // Default name
$applications = [];
$query_failed = false;
$error_message = '';

// 3. SQL Query for Detailed Applications
// Joins applications, jobs, and users tables to get the full context
$sql_details = "
    SELECT 
        u.full_name,
        j.job_title,
        a.application_date,
        a.status,
        a.application_id,
        j.job_id
    FROM 
        applications a
    JOIN 
        users u ON a.user_id = u.user_id
    JOIN 
        jobs j ON a.job_id = j.job_id
    WHERE 
        a.user_id = ?
    ORDER BY 
        a.application_date DESC
";

if ($stmt = $conn->prepare($sql_details)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        if ($result->num_rows > 0) {
            // Get the user's name from the first row
            $first_row = $result->fetch_assoc();
            $user_full_name = htmlspecialchars($first_row['full_name']);
            
            // Rewind the result set to process all rows
            $result->data_seek(0);

            while ($row = $result->fetch_assoc()) {
                $applications[] = $row;
            }
        }
    } else {
        $query_failed = true;
        $error_message = $conn->error;
    }
    $stmt->close();
} else {
    $query_failed = true;
    $error_message = $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Application Details for <?php echo $user_full_name; ?></title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-title { text-align: center; color: #007bff; margin: 30px 0; }
        .detail-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f8f8f8; }

        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
        }
        .status-Pending { background-color: #ffc107; color: #333; }
        .status-Accepted { background-color: #28a745; color: white; }
        .status-Rejected { background-color: #dc3545; color: white; }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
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
                <li><a href="manage_user_and_status.php">Manage Seekers</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="detail-container">
            <a href="manage_user_and_status.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to User Summary</a>
            
            <h2 class="page-title">Application Report for: <?php echo $user_full_name; ?></h2>

            <?php if ($query_failed): ?>
                <div class="error-box">
                    <p><strong>Database Error:</strong> Could not load application details.</p>
                    <p><?php echo htmlspecialchars($error_message); ?></p>
                    <p>Ensure the `applications`, `users`, and `jobs` tables exist and their column names are correct.</p>
                </div>
            <?php elseif (!empty($applications)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Application ID</th>
                            <th>Job Title</th>
                            <th>Applied On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['application_id']); ?></td>
                                <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($app['application_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($app['status']); ?>">
                                        <?php echo htmlspecialchars($app['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; font-size: 1.1em; color: #555;">This user has no application records in the database.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
