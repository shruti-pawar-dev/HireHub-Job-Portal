<?php
//session_start();
include 'connect.php'; 

// CRITICAL: Ensure only Admins can view this page and check for user_id
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$user_name = "Unknown User";
$applications = [];

if ($user_id > 0) {
    // 1. Fetch the user's name
    $sql_user_name = "SELECT full_name FROM users WHERE user_id = ?";
    $stmt_name = $conn->prepare($sql_user_name);
    if ($stmt_name) {
        $stmt_name->bind_param("i", $user_id);
        $stmt_name->execute();
        $result_name = $stmt_name->get_result();
        if ($row_name = $result_name->fetch_assoc()) {
            $user_name = $row_name['full_name'];
        }
        $stmt_name->close();
    }

    // 2. Fetch all applications for this specific user, joining with jobs
    $sql_applications = "
        SELECT 
            j.job_title,
            j.company_name,
            a.status,
            a.applied_date
        FROM 
            applications a
        JOIN 
            jobs j ON a.job_id = j.job_id
        WHERE 
            a.user_id = ?
        ORDER BY 
            a.applied_date DESC
    ";

    $stmt_app = $conn->prepare($sql_applications);
    if ($stmt_app) {
        $stmt_app->bind_param("i", $user_id);
        $stmt_app->execute();
        $result_app = $stmt_app->get_result();
        while ($row = $result_app->fetch_assoc()) {
            $applications[] = $row;
        }
        $stmt_app->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Status for <?php echo htmlspecialchars($user_name); ?></title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .report-container {
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        h2 { color: #333; margin-bottom: 25px; }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f8f8f8; }
        
        .status-badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .status-Pending { background-color: #ffc107; color: #333; }
        .status-Reviewed { background-color: #17a2b8; color: white; }
        .status-Hired { background-color: #28a745; color: white; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.jpg" alt="Hirehub Logo"></div>
        <nav>
            <ul>
                <li><a href="admindash.php">Dashboard</a></li>
                <li><a href="manage_jobseekers.php">Manage Seekers</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <div class="report-container">
        <a href="manage_jobseekers.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to User Summary</a>
        <h2>Application Status for: <?php echo htmlspecialchars($user_name); ?></h2>

        <?php if (!empty($applications)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Date Applied</th>
                        <th>Application Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($app['applied_date'])); ?></td>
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
            <p>This user has not submitted any job applications yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
