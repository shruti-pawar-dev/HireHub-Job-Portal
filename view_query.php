<?php
// Start the session
//session_start();

// Include the database connection file
include 'connect.php';

// CRITICAL CHECK: Ensure $conn object exists and is connected
if (!isset($conn) || $conn->connect_error) {
    die("CRITICAL ERROR: Database connection failed. The \$conn variable is missing or invalid. Check connect.php.");
}

// Check if the user is an admin. Redirect if not.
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
    <title>View User Queries</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* 1. BODY SETUP: Make the body a flex container for the footer to stick to the bottom */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensures the page takes up at least the full viewport height */
            margin: 0; /* Remove default body margin */
        }
        
        /* 2. MAIN CONTENT: Allow the main content area to grow and push the footer down */
        .container {
            flex-grow: 1; /* Allows the content area to fill vertical space */
            padding: 20px;
            max-width: 1200px;
            margin: 15px auto 20px auto; /* Removed negative margin to prevent overlap */
            display:block;
        }

        /* 3. HEADER FIX: Pull the main content up by reducing space below the header */
        header {
            /* Adjust this value if the gap is still too large/small */
            margin-bottom: -20px; 
        }

        /* 4. HEADING/TABLE SPACING */
        h2 {
            text-align: center;
            color: #333;
            /* Adds a small space below the heading */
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
            margin: 0 auto;
            display:table;
            float:none;
            clear: both;
        }

        /* Standard Table Styles */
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
             <h2>User Queries</h2>
        <table>
            <thead>
                <tr>
                    <th>Query ID</th>
                    <th>User Name</th>
                    <th>Query Text</th>
                    <th>Submitted On</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // SQL to select query data and join with users table to get the name
                $sql = "SELECT 
                            queries.query_id, 
                            queries.full_name, 
                            queries.query_text,
                            queries.submission_date
                        FROM queries
                        ORDER BY queries.submission_date DESC";
                
                $result = $conn->query($sql);

                // CRITICAL CHECK: Display SQL error if query fails
                if (!$result) {
                    die("SQL Query Failed: " . $conn->error . ". Check your 'queries' table and column names.");
                }
                
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['query_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                        echo '<td>' . nl2br(htmlspecialchars($row['query_text'])) . '</td>'; // nl2br converts newlines to <br>
                        echo '<td>' . htmlspecialchars($row['submission_date']) . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4" style="text-align: center;">No user queries have been submitted yet.</td></tr>';
                }
                
                // Close the database connection
                $conn->close();
                ?>
            </tbody>
        </table>
    </main>

    <footer>
        © 2025 Hirehub Admin | All Rights Reserved
    </footer>
</body>
</html>