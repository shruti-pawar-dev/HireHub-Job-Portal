<?php
// CRITICAL: Start the session to store the message for the redirect
session_start();

// CRITICAL: Include the database connection file.
include 'connect.php'; 

// --- 1. CONNECTION CHECK ---
if (!isset($conn) || $conn->connect_error) {
    // If connection fails, redirect with a critical error message
    $_SESSION['contact_message'] = "Critical Error: Cannot connect to the database. (Check your connect.php file).";
    $_SESSION['message_type'] = 'error';
    header("Location: contact.php");
    exit();
}
// --- END OF CONNECTION CHECK ---

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize data
    $full_name = trim($_POST['full_name'] ?? ''); // PHP variable names remain lowercase
    $email = trim($_POST['email'] ?? '');
    $message_text = trim($_POST['message_text'] ?? '');
    
    // Basic validation
    if (empty($full_name) || empty($email) || empty($message_text)) {
        $_SESSION['contact_message'] = "Error: Please fill in all fields.";
        $_SESSION['message_type'] = 'error';
        header("Location: contact_us.php");
        exit();
    }
    
    // FIX APPLIED HERE: The column names are capitalized to match your database structure.
    $sql = "INSERT INTO contactmessages (Full_name, Email, Message_text) VALUES (?, ?, ?)";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // Bind parameters (s = string)
        $stmt->bind_param("sss", $full_name, $email, $message_text);
        
        // Execute the statement
        if ($stmt->execute()) {
            // SUCCESS
            $_SESSION['contact_message'] = "✅ Thank you, **" . htmlspecialchars($full_name) . "**! Your message has been sent successfully.";
            $_SESSION['message_type'] = 'success';
        } else {
            // EXECUTION ERROR 
            $_SESSION['contact_message'] = "Database Execution Failure. **Error Detail: " . $stmt->error . "**. Check for data type conflicts.";
            $_SESSION['message_type'] = 'error';
        }
        $stmt->close();
    } else {
        // PREPARE ERROR 
        $_SESSION['contact_message'] = "System Error: Failed to prepare statement. MySQL Error: " . $conn->error;
        $_SESSION['message_type'] = 'error';
    }
    
    $conn->close();

    // CRITICAL: Redirect back to the form page (PRG Pattern)
    header("Location: contact_us.php");
    exit();

} else {
    // If accessed directly without POST, redirect to the form
    header("Location: contact_us.php");
    exit();
}
?>
