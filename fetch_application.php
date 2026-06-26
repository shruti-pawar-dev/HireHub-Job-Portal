<?php
//session_start();
include 'connect.php';

// Failsafe 1: Check if the admin ID is set in the session.
if (!isset($_SESSION['admin_id'])) {
    echo '<tr><td colspan="5" style="text-align: center; color: red;">Unauthorized access. Please log in as an administrator.</td></tr>';
    exit();
}

// Failsafe 2: Verify that the user ID from the session actually belongs to an admin in the database.
$admin_id = $_SESSION['admin_id'];

$sql_check_admin = "SELECT admin_id FROM admins WHERE admin_id = ?";
$stmt_check_admin = $conn->prepare($sql_check_admin);

if (!$stmt_check_admin) {
    echo '<tr><td colspan="5" style="text-align: center; color: red;">Database error. Please try again.</td></tr>';
    exit();
}

$stmt_check_admin->bind_param("i", $admin_id);
$stmt_check_admin->execute();
$result_check_admin = $stmt_check_admin->get_result();

if ($result_check_admin->num_rows === 0) {
    // Session is set, but the admin ID is invalid or doesn't exist.
    echo '<tr><td colspan="5" style="text-align: center; color: red;">Unauthorized access. Session invalid.</td></tr>';
    session_destroy();
    exit();
}

$stmt_check_admin->close();

// --- If both failsafes pass, proceed with fetching job applications ---
$sql_applications = "SELECT 
                        applications.application_id, 
                        users.full_name, 
                        jobs.job_title, 
                        applications.resume_file_path, 
                        applications.application_date 
                    FROM applications
                    JOIN users ON applications.user_id = users.user_id
                    JOIN jobs ON applications.job_id = jobs.job_id
                    ORDER BY applications.application_date DESC";

$result_applications = $conn->query($sql_applications);

if ($result_applications->num_rows > 0) {
    while ($row = $result_applications->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['application_id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['job_title']) . '</td>';
        echo '<td><a href="view_resume.php?file=' . htmlspecialchars($row['resume_file_path']) . '" target="_blank" class="resume-link">View Resume</a></td>';
        echo '<td>' . htmlspecialchars($row['application_date']) . '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5" style="text-align: center;">No applications found.</td></tr>';
}

$conn->close();
?>