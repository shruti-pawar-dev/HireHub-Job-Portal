<?php
//session_start();
include 'connect.php';

// Check if the form was submitted via POST method
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize and retrieve form data
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone_no = $conn->real_escape_string($_POST['phone_no']);
    $address = $conn->real_escape_string($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password validation: Check if password and confirm_password match
    if ($password !== $confirm_password) {
        $_SESSION['feedback_message'] = "Passwords do not match! Please try again.";
        $_SESSION['message_type'] = "error";
        header("Location: registration.php");
        exit();
    }

    // Hash the password for secure storage
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL INSERT query
    $sql = "INSERT INTO users (full_name, email, phone_no, address, password_hash) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $_SESSION['feedback_message'] = "Database error: Could not prepare the registration statement.";
        $_SESSION['message_type'] = "error";
        header("Location: registration.php");
        exit();
    }

    $stmt->bind_param("sssss", $full_name, $email, $phone_no, $address, $password_hash);

    if ($stmt->execute()) {
        // Success: display message and redirect after a delay
        $stmt->close();
        $conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=loginform.php">
    <title>Registration Successful</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding-top: 50px; }
        .success-message { color: green; font-size: 24px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="success-message">
        <p>Registration successful! You will be redirected to the login page in 3 seconds.</p>
    </div>
</body>
</html>
<?php
        exit();
    } else {
        // Error: set message and redirect back to registration
        $_SESSION['feedback_message'] = "Error during registration: " . $stmt->error;
        $_SESSION['message_type'] = "error";
        header("Location: registration.php");
        exit();
    }
    
    $stmt->close();
}

$conn->close();
?>