<?php
//session_start();
include 'connect.php';

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user ID from the session. 
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    
    // Get the feedback text from the form
    $feedback_text = $_POST['feedback_text'];
    $rating = $_POST['rating'];

    // Prepare the SQL statement with user_id and feedback_text only
    $sql = "INSERT INTO feedback (user_id, feedback_text,rating) VALUES (?, ?,?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("isi", $user_id, $feedback_text,$rating);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Feedback submitted successfully. Thank you!";
        } else {
            $_SESSION['error_message'] = "Error submitting feedback: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Database error: " . $conn->error;
    }
    $conn->close();

    // Redirect back to the same page
    header("Location: feed_back.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="feedback.css">
</head>
<body>
    <div class="top-nav">
        <a href="jobseeker_dashboard.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
    </div>
    <div class="feedback-container">
        <h2>Feedback</h2>
        <hr>
        <?php
        // Display and then unset the success message from the session
        if (isset($_SESSION['success_message'])) {
            echo '<p style="color: green; text-align: center;">' . $_SESSION['success_message'] . '</p>';
            unset($_SESSION['success_message']);
        }
        // Display and then unset the error message from the session
        if (isset($_SESSION['error_message'])) {
            echo '<p style="color: red; text-align: center;">' . $_SESSION['error_message'] . '</p>';
            unset($_SESSION['error_message']);
        }
        ?>
        <form action="feed_back.php" method="POST">
            <br>
            <br>
            <label for="rating">Rate Our Portal:</label>
              <select name="rating" id="rating">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Poor</option>
                <option value="1">1 - Very Poor</option>
              </select>
              <br>
              <br>
            <textarea name="feedback_text" placeholder="Tell us what you think..." required></textarea>
            <input type="submit" value="Submit">
        </form>
    </div>
    <footer class="page-footer">
        © 2025 Hirehub. Dream big, we'll help you get there.
    </footer>
</body>
</html>