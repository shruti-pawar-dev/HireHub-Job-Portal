<?php
// Start the session at the very top of the script
//session_start();
include 'connect.php';

// Check if the request is a POST request and if the user is logged in
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        header("Location: loginform.php");
        exit();
    }

    // Get the form data
    $user_id = $_SESSION['user_id'];
    $job_id = $_POST['job_id'];

    // Check if the job ID exists
    if (empty($job_id)) {
        die("Job ID is required.");
    }

    // Handle the resume file upload
    $resume_file_path = null;

    // This is the CRITICAL part. The key in $_FILES must match the 'name' attribute of the input field.
    // The name of the input is 'resume', so we check for $_FILES['resume'].
    if (isset($_FILES['resume_file_path']) && $_FILES['resume_file_path']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'resumes/';
        $file_name = uniqid() . '_' . basename($_FILES['resume_file_path']['name']);
        $target_file = $upload_dir . $file_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['resume_file_path']['tmp_name'], $target_file)) {
            $resume_file_path = $target_file;
        } else {
            die("Error uploading your file to the server. Check folder permissions.");
        }
    } else {
        // This is where your error comes from.
        die("Resume file is required. Error code: " . $_FILES['resume_file_path']['error']);
    }

    // Now insert the data into the 'applications' table.
    // The column name is 'resume_file_path', not 'resume'.
    $sql = "INSERT INTO applications (user_id, job_id, resume_file_path) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    // The bind_param() call matches the values you are inserting
    $stmt->bind_param("iis", $user_id, $job_id, $resume_file_path);

    if ($stmt->execute()) {
        $_SESSION['application_status'] = 'success';
        header("Location: success.php");
        exit();
    } else {
        $_SESSION['application_status'] = 'error';
        $_SESSION['error_message'] = "Error: " . $stmt->error;
        header("Location: apply_job.php?job_id=" . $job_id);
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: apply_job.php");
    exit();
}