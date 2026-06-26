<?php
// CRITICAL: Start the session and include database connection
//session_start();
include 'connect.php'; 

// --- Configuration: Define all reports and their titles ---
$reports_config = [
    'status_summary' => ['title' => 'Job Status Summary', 'icon' => 'fas fa-chart-pie'],
    'category_summary' => ['title' => 'Top 5 Job Categories', 'icon' => 'fas fa-list-ol'],
    'type_distribution' => ['title' => 'Job Type Distribution', 'icon' => 'fas fa-user-tag'],
    'company_postings' => ['title' => 'Top 5 Posting Companies', 'icon' => 'fas fa-building'],
    'recent_postings' => ['title' => 'Last 10 Recent Postings', 'icon' => 'fas fa-clock'],
];

// Determine which report view to display (default to status_summary)
$current_view = 'status_summary';
if (isset($_GET['view']) && array_key_exists($_GET['view'], $reports_config)) {
    $current_view = $_GET['view'];
}

// Authentication Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

$report_data = [];
$error_message = '';

try {
    // ----------------------------------------------------
    // 1. Report: Job Status Summary (Active vs. Expired)
    // ----------------------------------------------------
    if ($current_view === 'status_summary') {
        // CHANGED SQL: Fetch detailed data including company_name, job_title, and posted_date
        $sql_status_summary = "
            SELECT job_id, job_title, company_name, job_status, posted_date
            FROM jobs
            ORDER BY posted_date DESC
            LIMIT 50 
        ";
        $result_status_summary = $conn->query($sql_status_summary);
        $report_data['status_summary'] = $result_status_summary ? $result_status_summary->fetch_all(MYSQLI_ASSOC) : [];
    }

    
    // ----------------------------------------------------
    // 2. Report: Top 5 Job Categories by Posting Count
    // ----------------------------------------------------
    $sql_categories = "
        SELECT c.category_name, COUNT(j.job_id) as job_count FROM jobs j
        JOIN categories c ON j.category_id = c.category_id
        GROUP BY c.category_name ORDER BY job_count DESC LIMIT 5
    ";
    $result_categories = $conn->query($sql_categories);
    $report_data['category_summary'] = [];
    if ($result_categories) {
        while ($row = $result_categories->fetch_assoc()) {
            $report_data['category_summary'][] = $row;
        }
    }
    
    // ----------------------------------------------------
    // 3. Report: Job Type Distribution (Full-time, Remote, etc.)
    // ----------------------------------------------------
    $sql_types = "
        SELECT job_type, COUNT(job_id) as total_count FROM jobs
        GROUP BY job_type ORDER BY total_count DESC
    ";
    $result_types = $conn->query($sql_types);
    $report_data['type_distribution'] = [];
    if ($result_types) {
        while ($row = $result_types->fetch_assoc()) {
            $report_data['type_distribution'][] = $row;
        }
    }
    
    // ----------------------------------------------------
    // 4. Report: Top 5 Posting Companies
    // ----------------------------------------------------
    $sql_companies = "
        SELECT company_name, COUNT(job_id) as posting_count FROM jobs
        GROUP BY company_name ORDER BY posting_count DESC LIMIT 5
    ";
    $result_companies = $conn->query($sql_companies);
    $report_data['company_postings'] = [];
    if ($result_companies) {
        while ($row = $result_companies->fetch_assoc()) {
            $report_data['company_postings'][] = $row;
        }
    }
    
    // ----------------------------------------------------
    // 5. Report: Last 10 Job Postings (Recent Activity)
    // ----------------------------------------------------
    $sql_recent = "
        SELECT job_title, company_name, posted_date, job_status FROM jobs
        ORDER BY posted_date DESC LIMIT 10
    ";
    $result_recent = $conn->query($sql_recent);
    $report_data['recent_postings'] = [];
    if ($result_recent) {
        while ($row = $result_recent->fetch_assoc()) {
            $report_data['recent_postings'][] = $row;
        }
    }

} catch (Exception $e) {
    $error_message = "A database error occurred: " . $e->getMessage();
} finally {
    // Note: Connection closing moved here for safety, though typically in connect.php you'd close it later or not at all if reused.
    // For this example, we keep it here to ensure proper connection handling.
    // if (isset($conn)) { $conn->close(); } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .top-nav i {
            position: absolute;
            top: 15px;
            left: 20px;
            color:white;   
        }

        header h1 {
            margin: 0;
            font-size: 2em;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }
        
        /* --- Report Navigation Bar --- */
        .report-nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            background-color: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .report-nav a {
            text-decoration: none;
            color: #555;
            padding: 12px 18px;
            margin: 5px;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.2s, color 0.2s;
            display: flex;
            align-items: center;
            font-size: 0.9em;
        }

        .report-nav a i {
            margin-right: 8px;
        }

        .report-nav a:hover {
            background-color: #e9f2ff;
            color: #007bff;
        }

        .report-nav a.active {
            background-color: #007bff;
            color: white;
            box-shadow: 0 2px 5px rgba(0, 123, 255, 0.4);
        }

        /* --- Report Content Area --- */
        .report-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .report-content h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 1.8em;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 0.95em;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .count-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9em;
            color: white;
            min-width: 40px;
            text-align: center;
            background-color: #6c757d; /* Default gray for miscellaneous counts */
        }

        /* Status specific colors */
        .badge-Active {
            background-color: #28a745; /* Green */
        }
        .badge-Expired {
            background-color: #dc3545; /* Red */
        }
        .badge-Full-time { background-color: #17a2b8; }
        .badge-Part-time { background-color: #ffc107; }
        .badge-Internship { background-color: #6f42c1; }
        .badge-Remote { background-color: #fd7e14; }

        @media (max-width: 768px) {
            .report-nav {
                flex-direction: column;
            }
            .report-nav a {
                justify-content: center;
                width: 100%;
                margin: 3px 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="top-nav">
        <a href="admindash.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
       </div>
        <h1>Job Board Analytics & Reports</h1>
    </header>

    <main>
        <!-- Navigation Bar -->
        <nav class="report-nav">
            <?php foreach ($reports_config as $key => $report): ?>
                <a href="?view=<?php echo htmlspecialchars($key); ?>" 
                   class="<?php echo ($current_view === $key) ? 'active' : ''; ?>">
                    <i class="<?php echo $report['icon']; ?>"></i>
                    <?php echo htmlspecialchars($report['title']); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="report-content">
            <h2><?php echo htmlspecialchars($reports_config[$current_view]['title']); ?></h2>

            <?php if ($error_message): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php
            // --- Conditional Display of Selected Report ---
            
            if ($current_view === 'status_summary'):
            ?>
                <!-- Report: Job Status Summary -->
                <h3><?php echo htmlspecialchars($reports_config[$current_view]['title']); ?></h3>
                <p>Displays a detailed list of all recent job postings, their current status, and the company name.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company Name</th> <!-- ADDED COMPANY NAME HEADER -->
                            <th>Posted Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data['status_summary'])): ?>
                            <?php foreach ($report_data['status_summary'] as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['company_name']); ?></td> <!-- DISPLAY COMPANY NAME DATA -->
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($row['posted_date']))); ?></td>
                                    <td>
                                        <span class="count-badge badge-<?php echo htmlspecialchars($row['job_status']); ?>">
                                            <?php echo htmlspecialchars($row['job_status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No job postings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php elseif ($current_view === 'category_summary'): ?>
                <!-- Report: Top 5 Job Categories -->
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Category</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data['category_summary'])): ?>
                            <?php $rank = 1; ?>
                            <?php foreach ($report_data['category_summary'] as $cat_row): ?>
                                <tr>
                                    <td><?php echo $rank++; ?></td>
                                    <td><?php echo htmlspecialchars($cat_row['category_name']); ?></td>
                                    <td><span class="count-badge"><?php echo htmlspecialchars($cat_row['job_count']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3">No category data available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
            <?php elseif ($current_view === 'type_distribution'): ?>
                <!-- Report: Job Type Distribution -->
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data['type_distribution'])): ?>
                            <?php foreach ($report_data['type_distribution'] as $type_row): ?>
                                <tr>
                                    <td>
                                        <span class="count-badge badge-<?php echo htmlspecialchars(str_replace(' ', '-', $type_row['job_type'])); ?>">
                                            <?php echo htmlspecialchars($type_row['job_type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($type_row['total_count']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="2">No job type data available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            
            <?php elseif ($current_view === 'company_postings'): ?>
                <!-- Report: Top 5 Posting Companies -->
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Company Name</th>
                            <th>Postings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data['company_postings'])): ?>
                            <?php $rank = 1; ?>
                            <?php foreach ($report_data['company_postings'] as $comp_row): ?>
                                <tr>
                                    <td><?php echo $rank++; ?></td>
                                    <td><?php echo htmlspecialchars($comp_row['company_name']); ?></td>
                                    <td><span class="count-badge"><?php echo htmlspecialchars($comp_row['posting_count']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3">No company posting data available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($current_view === 'recent_postings'): ?>
                <!-- Report: Last 10 Postings -->
                <table>
                    <thead>
                        <tr>
                            <th>Posted Date</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data['recent_postings'])): ?>
                            <?php foreach ($report_data['recent_postings'] as $recent_row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($recent_row['posted_date']))); ?></td>
                                    <td><?php echo htmlspecialchars($recent_row['job_title']); ?></td>
                                    <td><?php echo htmlspecialchars($recent_row['company_name']); ?></td>
                                    <td>
                                        <span class="count-badge badge-<?php echo htmlspecialchars($recent_row['job_status']); ?>">
                                            <?php echo htmlspecialchars($recent_row['job_status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No recent job postings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </div>
    </main>
</body>
</html>

