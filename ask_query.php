<?php
// CRITICAL: Must be active to read/write session messages
//session_start();

// Include the database connection (optional, only needed if fetching user details)
include 'connect.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask Query</title>
    <!-- Your existing links -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" xintegrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="askquery.css">
    <style>
        /* Add some basic styling for the success/error messages */
        .success-message {
            padding: 15px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
        .error-message {
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <a href="jobseeker_dashboard.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
    </div>
    
    <div class="form-container">
        <h2>Ask Query</h2>
        <hr>
        
        <?php
        // Display the success message if it exists in the session
        if (isset($_SESSION['success_message'])) {
            echo '<div class="success-message">' . $_SESSION['success_message'] . '</div>';
            unset($_SESSION['success_message']); // Clear the message after displaying
        }
        // Display the error message if it exists in the session
        if (isset($_SESSION['error_message'])) {
            echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
            unset($_SESSION['error_message']); // Clear the message after displaying
        }
        ?>
        
        <!-- Form action must point to the processor file (askquery.php) -->
        <form action="askquery.php" method="POST">
            <label for="name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message</label>
            <textarea id="query_text" name="query_text" placeholder="Type your query here..."></textarea>
            <center><input type="submit" value="Submit Query"></center>
        </form>
    </div>
    <footer class="page-footer">
       © 2025 Hirehub. Dream big, we'll help you get there.
    </footer>
</body>
</html>
