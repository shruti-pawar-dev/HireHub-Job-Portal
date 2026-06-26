<?php
//session_start();
include 'connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginform.php");
    exit();
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT full_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jobseeker Dashboard</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body { font-family: Arial, sans-serif; }
        .top-nav i {
            position: absolute;
            top: 15px;
            left: 20px;
            color:black;
        }
        .container { max-width: 900px; margin: 30px auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="top-nav">
    <a href="jobseeker_dashboard.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
   </div>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
        <h3>My Job Applications</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Applied Date</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'fetch_applied_jobs.php'; ?>
            </tbody>
        </table>
    </div>
</body>
</html>