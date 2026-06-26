<?php
// CRITICAL: Start session to store the message for the redirect
//session_start();

// Include your database connection file
include 'connect.php';

// Check if the form was submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect the data from the form
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $query_text = $_POST['query_text'] ?? '';
    
    // Simple validation
    if (empty($full_name) || empty($email) || empty($query_text)) {
        $_SESSION['error_message'] = "Please fill in all required fields.";
        header("Location: ask_query.php");
        exit();
    }

    // Prepare the SQL statement to prevent SQL injection
    $sql = "INSERT INTO queries (full_name, email, query_text) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind the parameters (s = string) and execute the statement
        $stmt->bind_param("sss", $full_name, $email, $query_text);
        
        if ($stmt->execute()) {
            // SUCCESS: Set the message in the session
            
            // Format the message to include submitted text (for confirmation)
            $display_text = htmlspecialchars(substr(trim($query_text), 0, 75));
            $submission_msg = "Query submitted successfully. We have received: \"{$display_text}...\". We will get back to you soon.";
            
            $_SESSION['success_message'] = $submission_msg;
        } else {
            // DATABASE EXECUTION ERROR
            $_SESSION['error_message'] = "Database Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // PREPARE ERROR
        $_SESSION['error_message'] = "System Error: Could not prepare database query.";
    }
    
    $conn->close();

    //  Redirect back to the form page (ask_query.php)
    header("Location: ask_query.php");
    exit();

} else {
    // Redirect to the form if the script is accessed directly without a form submission
    header("Location: ask_query.php");
    exit();
}
?>
