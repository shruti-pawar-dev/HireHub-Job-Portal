<?php
//session_start();
include 'connect.php';

// Check if a user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginform.php");
    exit();
}

$userId = $_SESSION['user_id'];
$jobId = isset($_GET['job_id']) && is_numeric($_GET['job_id']) ? $_GET['job_id'] : null;

// If no job ID is provided in the URL, redirect to job listings
if (!$jobId) {
    header("Location: joblist_page.php");
    exit();
}

// Check if the user has already applied for this job
$checkSql = "SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND job_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("ii", $userId, $jobId);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$row = $checkResult->fetch_assoc();
$applicationCount = $row['count'];
$checkStmt->close();

// Fetch user details to pre-populate the form
$userSql = "SELECT full_name, email, phone_no, address FROM users WHERE user_id = ?";
$userStmt = $conn->prepare($userSql);
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$userStmt->close();

if (!$user) {
    header("Location: loginform.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Apply Form</title>
    <link rel="stylesheet" href="jobapply.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" xintegrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="back-link">
        <!-- Using history.back() provides better user experience than a fixed link -->
        <a href="javascript:void(0)" onclick="history.back()">
            <i class="fas fa-arrow-left"></i> 
        </a>
    </div>

    <div class="form-container">
        <h2>Job Apply</h2>

        <?php
        // Display a success message after a successful application submission
        if (isset($_SESSION['application_status']) && $_SESSION['application_status'] == 'success') {
            echo '<p style="color: green; font-weight: bold; text-align: center;">Your application has been submitted successfully!</p>';
            unset($_SESSION['application_status']);
        }
        ?>

        <?php if ($applicationCount > 0): ?>
            <p style="color: red; font-weight: bold; text-align: center;">You have already applied for this job.</p>
            <p style="text-align: center;"><a href="joblist_page.php">Go back to job listings</a></p>
        <?php else: ?>
            <form action="process_application.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($jobId); ?>">

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" readonly>

                <label for="phone_no">Phone No</label>
                <input type="tel" id="phone_no" name="phone_no" 
                       value="<?php echo htmlspecialchars($user['phone_no']); ?>" readonly>

                <label for="address">Address</label>
                <textarea id="address" name="address" rows="2" readonly><?php echo htmlspecialchars($user['address']); ?></textarea>

                <label for="resume_file_path">Upload Resume</label>
                <input type="file" id="resume_file_path" name="resume_file_path" required> <button type="submit">Submit Application</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>