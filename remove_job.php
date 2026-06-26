<?php
// CRITICAL: Start the session and include database connection
//session_start();
include 'connect.php'; 

// ----------------------------------------------------
// 1. AUTHENTICATION CHECK
// ----------------------------------------------------
// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}

// ----------------------------------------------------
// 2. INPUT VALIDATION
// ----------------------------------------------------
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    $_SESSION['job_post_message'] = "Error: Invalid job ID provided for removal.";
    header("Location: manage_companies.php");
    exit();
}

$job_id = intval($_GET['job_id']);

// Start database transaction
$conn->begin_transaction();

try {
    // ----------------------------------------------------
    // 3. CORE LOGIC - UPDATE STATUS TO 'Expired'
    // ----------------------------------------------------
    // Set job_status to 'Expired' and set vacancies to 0 (important for cleanup)
    $sql_update = "UPDATE jobs SET job_status = 'Expired', vacancies = 0 WHERE job_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    if (!$stmt_update) {
        throw new Exception("Prepare UPDATE failed: " . $conn->error);
    }
    $stmt_update->bind_param("i", $job_id);
    
    if (!$stmt_update->execute()) {
        throw new Exception("Execute UPDATE failed: " . $stmt_update->error);
    }
    $stmt_update->close();

    // Fetch job title for confirmation message
    $sql_fetch = "SELECT job_title FROM jobs WHERE job_id = ?";
    $stmt_fetch = $conn->prepare($sql_fetch);
    $stmt_fetch->bind_param("i", $job_id);
    $stmt_fetch->execute();
    $result_fetch = $stmt_fetch->get_result();
    
    if ($result_fetch->num_rows === 0) {
        throw new Exception("Job not found after update.");
    }
    
    $job_data = $result_fetch->fetch_assoc();
    $job_title = htmlspecialchars($job_data['job_title']);
    $stmt_fetch->close();

    // Commit the transaction
    $conn->commit();

    // ----------------------------------------------------
    // 4. SUCCESS MESSAGE
    // ----------------------------------------------------
    $_SESSION['job_post_message'] = "Success! The job **'{$job_title}'** is now **Expired** and removed from public view.";
    
} catch (Exception $e) {
    // 5. ERROR HANDLING and Rollback
    $conn->rollback();
    $_SESSION['job_post_message'] = "Job removal failed: " . $e->getMessage();
    
} finally {
    $conn->close();
    // Redirect back to the management page
    header("Location: manage_companies.php");
    exit();
}
?>
