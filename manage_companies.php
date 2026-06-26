<?php
// CRITICAL: Start the session and include database connection
//session_start();
include 'connect.php'; 

// Authentication Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

$jobs_data = [];
$error_message = '';
// Retrieve the session message and immediately unset it (PRG pattern)
$success_message = isset($_SESSION['job_post_message']) ? $_SESSION['job_post_message'] : '';
unset($_SESSION['job_post_message']);

// CRITICAL: Fetch job data, including 'job_status' and 'posted_date'
$sql = "
    SELECT 
        job_id,        
        company_name, 
        job_title, 
        location, 
        job_type, 
        vacancies,
        job_status,    /* <-- FETCHING job_status */
        posted_date    /* <-- FETCHING posted_date for context */
    FROM 
        jobs 
    ORDER BY 
        company_name ASC, job_title ASC
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Ensure job_status has a default value if the column isn't yet set in the DB
        $row['job_status'] = $row['job_status'] ?? 'Pending'; 
        $jobs_data[] = $row;
    }
} else {
    // Check for common errors
    if (strpos($conn->error, 'Unknown column \'vacancies\'') !== false) {
        $error_message = "ERROR: The 'vacancies' column is missing from your 'jobs' table. Please ensure you have added it to the 'jobs' table.";
    } else {
        $error_message = "Database Error: Could not fetch job data. " . $conn->error;
    }
}

// Close the connection only after all queries are done
// $conn->close(); // Not closing here as it might be used elsewhere
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Companies and Jobs</title>
    <!-- Assuming your main admin CSS is already linked -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }
        header {
            background: #0077cc;
            color: #fff;
            padding: 10px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .logo img {
           height: 65px;
           width: auto;
           object-fit: contain;
           border: 2px solid transparent;
           border-radius: 6px;
           transition: all 0.3s ease;
        }
        .logo img:hover {
           border: 2px solid white;
           box-shadow: 0 0 20px #02242e;
        }
        nav ul {
           list-style: none;
           display: flex;
           gap: 20px;
        }

        nav ul li a {
           color: #fff;
           text-decoration: none;
           font-size: 16px;
           transition: 0.3s;
        }

        nav ul li a:hover {
            border-bottom: 2px solid #fff;
           padding-bottom: 4px;
        }

        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        /* START: ADDED/MODIFIED MESSAGE BOX STYLES */
        .message-box {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            border: 1px solid transparent;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .message-box.success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .message-box.error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        /* END: ADDED/MODIFIED MESSAGE BOX STYLES */
        
        .table-responsive {
            overflow-x: auto;
            width: 100%; /* Ensures it fills its container */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 600px; /* Ensures table is readable on small screens before scrolling */
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        th {
            background-color: #294d70ff;
            color: white;
            font-weight: 700;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        tr:hover {
            background-color: #f0f3f5;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.9em;
            display: inline-block;
        }
        .status-Pending { background-color: #fcf8e3; color: #8a6d3b; border: 1px solid #faebcc; }
        .status-Active { background-color: #d9edf7; color: #31708f; border: 1px solid #bce8f1; }
        .status-Expired { background-color: #f2dede; color: #a94442; border: 1px solid #ebccd1; }
        
        .action-link {
            display: block;
            padding: 8px 12px;
            margin: 5px 0;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            transition: background-color 0.3s, color 0.3s;
        }
        .activate-link {
            background-color: #2ecc71;
            color: white;
        }
        .activate-link:hover {
            background-color: #27ae60;
        }
        .remove-link {
            background-color: #e74c3c;
            color: white;
        }
        .remove-link:hover {
            background-color: #c0392b;
        }
        .vacancies-count {
            font-weight: bold;
            color: #2980b9;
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
                <li><a href="admindash.php">Dashboard</a></li>
                <li><a href="admindash.php">Manage seekers</a></li>
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>
    <!-- Assuming your admin header and navigation are here -->
    <main class="container">
        <h1>Manage Company Job Postings</h1>

        <!-- START: Message Display (Moved to the top, fixed layout issue) -->
        <?php if (!empty($success_message)): ?>
            <div class="message-box success">
                <i class="fas fa-check-circle"></i> <?php echo nl2br(htmlspecialchars($success_message)); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="message-box error">
                <i class="fas fa-times-circle"></i> <?php echo nl2br(htmlspecialchars($error_message)); ?>
            </div>
        <?php endif; ?>
        <!-- END: Message Display -->

        <div class="table-responsive">
            <?php if (!empty($jobs_data)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Company Name</th>
                            <th>Job Title</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Vacancies</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs_data as $job): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                                <td><?php echo htmlspecialchars($job['job_title']); ?></td>
                                <td><?php echo htmlspecialchars($job['location']); ?></td>
                                <td><?php echo htmlspecialchars($job['job_type']); ?></td>
                                <td><span class="vacancies-count"><?php echo htmlspecialchars($job['vacancies']); ?></span></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($job['job_status']); ?>">
                                        <?php echo htmlspecialchars($job['job_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($job['job_status'] !== 'Active'): ?>
                                        <!-- ACTION 1: If job is NOT Active, Admin can display/activate the ad -->
                                        <a href="activate_job.php?job_id=<?php echo $job['job_id']; ?>" 
                                           class="action-link activate-link"
                                           onclick="return confirm('Do you want to display this job as an advertisement? Status will change to Active.')">
                                            Display Advertisement
                                        </a>
                                    <?php else: ?>
                                        <!-- ACTION 2: If job IS Active, show Remove/Expire button -->
                                        <a href="remove_job.php?job_id=<?php echo $job['job_id']; ?>&title=<?php echo urlencode($job['job_title']); ?>" 
                                           class="action-link remove-link" 
                                           onclick="return confirm('Are you sure you want to remove this job listing from public view? Status will change to Expired.')">
                                            Remove Listing
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; font-size: 1.1em; color: #555; padding: 30px;">
                    No jobs have been posted by any company yet.
                </p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
