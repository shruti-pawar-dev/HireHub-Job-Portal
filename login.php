<?php
// session first
session_start();
include 'connect.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Assuming your form input name for the password field is 'password_hash'. 
    // If it's just 'password', change the line below to: $password = $_POST['password'];
    $email = $_POST['email'];
    $password = $_POST['password_hash']; // Get the plain text password from the form
    
    // Flag to track if the user has been successfully logged in
    $logged_in = false; 

    // --- 1. ADMIN LOGIN LOGIC: Check the 'admins' table first ---
    $sql_admin = "SELECT admin_id, password_hash FROM admins WHERE email = ?";
    $stmt_admin = $conn->prepare($sql_admin);

    if ($stmt_admin) {
        $stmt_admin->bind_param("s", $email);
        $stmt_admin->execute();
        $result_admin = $stmt_admin->get_result();

        if ($result_admin->num_rows === 1) {
            $admin = $result_admin->fetch_assoc();
            $password_hash_admin = $admin['password_hash'];

            // Verify the plain text password against the stored hash
            if (password_verify($password, $password_hash_admin)) {
                // Admin login SUCCESS
                $_SESSION['admin_id'] = $admin['admin_id']; 
                $_SESSION['logged_in'] = true;
                $_SESSION['is_admin'] = true; // Use this to check for role
                $_SESSION['user_email'] = $email;
                $logged_in = true; // Set flag to true

                $stmt_admin->close();
                $conn->close();
                header("Location: admindash.php");
                exit();
            }
        }
        $stmt_admin->close();
    }
    
    // --- 2. JOB SEEKER LOGIN LOGIC: Check the 'users' table ONLY if not already logged in as admin ---
    if (!$logged_in) {
        $sql_user = "SELECT user_id, password_hash FROM users WHERE email = ?";
        $stmt_user = $conn->prepare($sql_user);
        
        if ($stmt_user) {
            $stmt_user->bind_param("s", $email);
            $stmt_user->execute();
            $result_user = $stmt_user->get_result();

            if ($result_user->num_rows === 1) {
                $user = $result_user->fetch_assoc();
                $password_hash_user = $user['password_hash'];

                // Verify the plain text password against the stored hash
                if (password_verify($password, $password_hash_user)) {
                    // Job Seeker login SUCCESS
                    $_SESSION['user_id'] = $user['user_id']; // Use 'user_id' for job seekers
                    $_SESSION['logged_in'] = true;
                    $_SESSION['is_admin'] = false; // Use this to check for role
                    $_SESSION['user_email'] = $email;
                    $logged_in = true; // Set flag to true

                    $stmt_user->close();
                    $conn->close();
                    header("Location: jobseeker_dashboard.php");
                    exit();
                }
            }
            $stmt_user->close();
        }
    }

    // --- 3. FAILED LOGIN REDIRECT ---
    if (!$logged_in) {
        $_SESSION['feedback_message'] = "Invalid email or password.";
        header("Location: loginform.php");
        exit();
    }
}

// Ensure connection is closed if script ends here unexpectedly (e.g., if not POST request)
if (isset($conn) && $conn) {
    $conn->close();
}
?>

<!-- DYNAMIC LOGIN/DASHBOARD BUTTON in index.php -->
<?php
// Check if EITHER an admin_id OR a user_id is set (i.e., if anyone is logged in)
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['is_admin'] === true) {
        echo '<li><a href="admindash.php" class="dashboard-button">Admin Dashboard</a></li>';
    } else {
        echo '<li><a href="jobseeker_dashboard.php" class="dashboard-button">Jobseeker Dashboard</a></li>';
    }
    // Always show logout if logged in
    echo '<li><a href="logout.php">Logout</a></li>'; 
} 
// Neither is logged in, show the default Login button
else {
    echo '<li><a href="loginform.php" class="login-button">Login / Register</a></li>';
}
?>
