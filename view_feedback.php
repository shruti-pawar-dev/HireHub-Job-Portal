<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

//session_start();
include 'connect.php';
if (!$conn) {
    die("Database connection failed. Please check connect.php.");
}


// Check if the user is an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit("Unauthorized access.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        <style>
    /* UNIVERSAL RESET: Eliminates margins and padding on the specific elements causing the gap */
    /*h2, table {
        margin: 0 !important;
        padding: 0 !important;
    }*/
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensures the page takes up at least the full viewport height */
            margin: 0; /* Remove default body margin */
        }
        

    .container {
        flex-grow: 1; /* Allows the content area to fill vertical space */
        padding: 20px;
        max-width: 800px;
        margin: 15px auto 20px auto;
        display:block;

    }
    header {
            /* Adjust this value if the gap is still too large/small */
            margin-bottom: -20px; 
        }
        /* h2 styles simplified as margin is in the universal reset */
    h2 {
        text-align: center;
        color: #333;
        margin: 0 auto 15px auto; 
        padding: 0;
        width: 100%; 
        display:block;
        float:none;
        clear: both; 
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto; /*This is now covered by the universal reset */
        display:table;
        float:none;
        clear: both;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
    }
    th {
        background-color: #0077cc;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    footer{
        margin:60px;
        margin: bottom 0;
        color:blue;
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
                <li><a href="logout.html">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
            <h2>Jobseeker Feedback</h2>
            <table>
                <thead>
                    <tr>
                        <th>Feedback ID</th>
                        <th>User Name</th>
                        <th>Feedback Text</th>
                        <th>Submitted On</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT 
                            feedback.feedback_id, 
                            users.full_name, 
                            feedback.feedback_text,
                            feedback.submission_date
                        FROM feedback
                        JOIN users ON feedback.user_id = users.user_id
                        ORDER BY feedback.submission_date DESC";
                
                $result = $conn->query($sql);

                // 2. CRITICAL CHECK: Display SQL error if the query fails (e.g., wrong column name)
                if (!$result) {
                    die("SQL Query Failed: " . $conn->error . ". Please check your table and column names.");
                }
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['feedback_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['feedback_text']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['submission_date']) . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4" style="text-align: center;">No feedback has been submitted yet.</td></tr>';
                }
                
                $conn->close();
                ?>
            </tbody>
            </table>
        </div>
    </main>

    <footer>
        © 2025 Hirehub Admin | All Rights Reserved
    </footer>
</body>
</html>