<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// CRITICAL FIX: Only start the session if one hasn't been started yet
//if (session_status() === PHP_SESSION_NONE) {
   // session_start();
//}

include 'connect.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: loginform.php");
    exit();
}

// Fetch all categories from the database
$categories = [];
$cat_sql = "SELECT category_id, category_name FROM categories ORDER BY category_name";
$cat_result = $conn->query($cat_sql);
if ($cat_result && $cat_result->num_rows > 0) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" xintegrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="postjobstyle.css">
    <style>
        /* Add some basic styling for the success/error messages */
        .success-message {
            padding: 15px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
        .error-message {
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
        </style>
</head>
<body>
    <div class="top-nav">
    <a href="admindash.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
</div>
    <div class="container">
        <h2>Post Job</h2>
        <?php
        // Display the success message if it exists in the session
        if (isset($_SESSION['success_message'])) {
            echo '<div class="success-message">' . $_SESSION['success_message'] . '</div>';
            unset($_SESSION['success_message']); // Clear the message after displaying
        }
        // Display the error message if it exists in the session
        if (isset($_SESSION['error_message'])) {
            echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
            unset($_SESSION['error_message']); // Clear the message after displaying
        }
        ?>
        <form action="post_job.php" method="POST">
            <label for="job_title">Job Title:</label>
            <input type="text" id="job_title" name="job_title" required>

            <label for="company_name">Company Name:</label>
            <input type="text" id="company_name" name="company_name" required>

            <label for="vacancies">Number of Vacancies:</label>
            <input type="number" id="vacancies" name="vacancies" min="1" value="1" required>

            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>

            <label for="job_type">Job Type:</label>
            <select id="job_type" name="job_type" required>
                <option value="">Select Job Type</option>
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Internship">Internship</option>
                <option value="Remote">Remote</option>
            </select>

            <label for="salary_range">Salary Range:</label>
            <input type="text" id="salary_range" name="salary_range" placeholder="e.g. 30000 - 50000" required>

            <label for="category_id">Job Category:</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat['category_id']); ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="skills">Skills Required:</label>
            <select id="skills" name="skills[]" multiple required>
                <option value="">Select a job category first</option>
            </select>
            <small>(Hold Ctrl/Cmd to select multiple skills)</small>

            <label for="job_description">Job Description : </label>
            <textarea id="job_description" name="job_description" rows="2" placeholder="Enter job description" required></textarea>

            <button type="submit">Post Job</button>
        </form>
    </div>
    <script src="postscript.js"></script>
</body>
</html>
