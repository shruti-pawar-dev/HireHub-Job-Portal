<?php
session_start();

// Check if the application status is set to success
if (isset($_SESSION['application_status']) && $_SESSION['application_status'] == 'success') {
    // Display the success message with basic styling
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Application Submitted</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                text-align: center;
                margin-top: 100px;
            }
            .message {
                color: green;
                font-size: 24px;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class="message">
            Your application has been submitted successfully!
        </div>
        <p>You can now go back to the <a href="joblist_page.php">job listings</a>.</p>
    </body>
    </html>';
    
    // Clear the session variable to prevent the message from showing on future page loads
    unset($_SESSION['application_status']); 
} else {
    // If a user tries to access this page directly, redirect them
    header("Location: joblist_page.php");
    exit();
}
?>