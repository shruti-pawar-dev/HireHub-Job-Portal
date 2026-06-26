<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'connect.php';

$jobs = [];
$categoryName = "All Jobs"; // Default title if no category is selected

if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $categoryId = $_GET['category_id'];

    $sql = "SELECT j.*, c.category_name, GROUP_CONCAT(s.skill_name SEPARATOR ', ') AS skill_names
            FROM jobs j
            JOIN categories c ON j.category_id = c.category_id
            LEFT JOIN jobskills js ON j.job_id = js.job_id
            LEFT JOIN skills s ON js.skill_id = s.skill_id
            WHERE j.category_id = ? AND j.job_status = 'Active'
            GROUP BY j.job_id
            ORDER BY j.posted_date DESC";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
            if ($categoryName == "All Jobs") {
                $categoryName = $row['category_name'];
            }
        }
    }
    
    $stmt->close();
} else {
    // Optional: If no category ID is provided, display all jobs
    $sql = "SELECT j.*, c.category_name, GROUP_CONCAT(s.skill_name SEPARATOR ', ') AS skill_names
            FROM jobs j
            JOIN categories c ON j.category_id = c.category_id
            LEFT JOIN jobskills js ON j.job_id = js.job_id
            LEFT JOIN skills s ON js.skill_id = s.skill_id
            GROUP BY j.job_id
            ORDER BY j.posted_date DESC";
            
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jobs[] = $row;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($categoryName); ?> Job Listings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="joblist.css">      
</head>
<body>
    <header>
    <img src="logo.jpg" onclick="window.location.href='jobcategories.html'">
    <ul>
    <li><a href="homepage.php">Home</a></li>
    <li><a href="About.html">About Us</a></li>
    <li><a href="contact_us.php">Contact Us</a></li>            
    <li><a href="loginform.php">Login</a></li>
    </ul>
  </header>
    
    <div class="container">
        <div class="header">
            <h1><?php echo htmlspecialchars($categoryName); ?> Jobs</h1>
            <p>Find your next career opportunity in <?php echo htmlspecialchars($categoryName); ?>.</p>
        </div>

        <?php if (!empty($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['job_title']); ?></h3>
                    <p class="company-name"><i class="fas fa-building"></i> <?php echo htmlspecialchars($job['company_name']); ?></p>
                    <div class="job-details">
                        <div class="job-detail-item"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></div>
                        <div class="job-detail-item"><i class="fas fa-user-tag"></i> <?php echo htmlspecialchars($job['job_type']); ?></div>
                        <div class="job-detail-item"><i class="fas fa-dollar-sign"></i> <?php echo htmlspecialchars($job['salary_range'] ?: 'Not Specified'); ?></div>
                        <div class="job-detail-item"><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($job['category_name']); ?></div>
                        <div class="job-detail-item"><i class="fas fa-users"></i> **<?php echo htmlspecialchars($job['vacancies']); ?>** Openings</div>

                    </div>
                    <p class="job-description"><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($job['job_description'])); ?></p>
                    <div class="skills-list">
                        <strong>Skills Required:</strong>
                        <?php
                        // Check if skills are available and split them
                        $skills_array = explode(', ', $job['skill_names']);
                        foreach ($skills_array as $skill) {
                            if (!empty(trim($skill))) {
                                echo "<span>" . htmlspecialchars(trim($skill)) . "</span>";
                            }
                        }
                        ?>
                    </div>
                    <a href="apply_job.php?job_id=<?php echo $job['job_id']; ?>" class="apply-btn">Apply Now</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-jobs">No jobs found in this category.</p>
        <?php endif; ?>
    </div>
</body>
</html>