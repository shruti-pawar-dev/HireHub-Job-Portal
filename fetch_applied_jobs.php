<?php
// This script is included in jobseeker_dashboard.php, so the session is already active.
// No need for session_start() here.

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo '<tr><td colspan="2">Please log in to view your applications.</td></tr>';
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            jobs.job_title, 
            applications.application_date 
        FROM applications
        JOIN jobs ON applications.job_id = jobs.job_id
        WHERE applications.user_id = ?
        ORDER BY applications.application_date DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['job_title']) . '</td>';
            echo '<td>' . htmlspecialchars($row['application_date']) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="2">You have not applied for any jobs yet.</td></tr>';
    }

    $stmt->close();
} else {
    echo '<tr><td colspan="2">Database error. Please try again later.</td></tr>';
}
?>