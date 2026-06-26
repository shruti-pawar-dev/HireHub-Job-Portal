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
// Check for Job ID in URL
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    $_SESSION['job_post_message'] = "Error: Invalid job ID provided for activation.";
    header("Location: manage_companies.php");
    exit();
}

$job_id = intval($_GET['job_id']);

try {
    // ----------------------------------------------------
    // 3. CORE LOGIC - ACTIVATE JOB (CRITICAL UPDATE)
    // ----------------------------------------------------
    
    // First, fetch the job title for a meaningful success message
    $sql_fetch = "SELECT job_title FROM jobs WHERE job_id = ?";
    $stmt_fetch = $conn->prepare($sql_fetch);
    if (!$stmt_fetch) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt_fetch->bind_param("i", $job_id);
    $stmt_fetch->execute();
    $result_fetch = $stmt_fetch->get_result();
    
    if ($result_fetch->num_rows === 0) {
        throw new Exception("Job not found. It may have already been removed.");
    }
    
    $job_data = $result_fetch->fetch_assoc();
    $job_title = htmlspecialchars($job_data['job_title']);
    $stmt_fetch->close();

    // Now, run the update to explicitly set the job status to 'Active'
    $sql_update = "UPDATE jobs SET job_status = 'Active', vacancies = 1 WHERE job_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    if (!$stmt_update) {
        throw new Exception("Prepare failed for update: " . $conn->error);
    }
    $stmt_update->bind_param("i", $job_id);
    if (!$stmt_update->execute()) {
        throw new Exception("Update failed: " . $stmt_update->error);
    }
    $stmt_update->close();


    // ----------------------------------------------------\r\n
    // 4. SUCCESS MESSAGE
    // ----------------------------------------------------\r\n
    $_SESSION['job_post_message'] = "Success! The job **'{$job_title}'** is now displayed as an advertisement to job seekers.";
    
} catch (Exception $e) {
    // ----------------------------------------------------\r\n
    // 5. ERROR HANDLING
    // ----------------------------------------------------\r\n
    $_SESSION['job_post_message'] = "Activation failed. Technical Details: " . $e->getMessage();
}

// Close connection and redirect
if (isset($conn)) { $conn->close(); }
header("Location: manage_companies.php");
exit();
?>
