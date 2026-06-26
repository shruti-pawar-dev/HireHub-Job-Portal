<?php
// Start session to handle the success message
session_start();

// Check for and display the feedback message
$message = isset($_SESSION['contact_message']) ? $_SESSION['contact_message'] : '';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : '';

// Clear the session messages immediately after reading them
if (!empty($message)) {
    unset($_SESSION['contact_message']);
    unset($_SESSION['message_type']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="contact.css">
    <style>
        /* Styles for the feedback boxes */
        .feedback-box {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
          background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<header>
       <img src="logo.jpg"></img>
    <ul>
       <li><a href="homepage.php">Home</a></li>
       <li><a href="About.html">About Us</a></li>
       <li><a href="jobcategories.html">Jobs</a></li>
       <li><a href="contact_us.php">Contact Us</a></li>           
       <li><a href="loginform.php">Login</a></li>
    </ul>
</header>
<div class="contact-info">
  <div class="contact-container">
  <div class="phone">
    <h3>Phone No:</h3>
    <p>8149223231</p>
    <p>9960788747</p>
  </div>
  <div class="email">
    <h3>Email : </h3>
    <p>Shrutispawar97@gmail.com</p>
    <p>Shreyard2005@gmail.com</p>
  </div>
  </div>
</div>
  <div class="message">
    <p>Connecting Talent With Opprtunities! </p>
    <p>"We're here to help you connect with your dream job."</p>
  </div>
  <!-- Contact Form Section -->
  <div class="container">
    <div class="image-box">
      <img src="contact.jpg"></img>
    </div>
    <div class="contact-box">
      <h2>Contact Us</h2>
      <!-- Display Feedback Message -->
      <?php if (!empty($message)): ?>
          <div class="feedback-box <?php echo $message_type; ?>">
              <?php echo htmlspecialchars($message); ?>
          </div>
      <?php endif; ?>

      <form action="contact.php" method="POST">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="message_text">Message</label>
        <textarea id="message_text" name="message_text" placeholder="Write your message" required></textarea>

        <button type="submit">Submit</button>
      </form>
    </div>
  </div>
    <!-- Footer -->
  <footer>
    © 2025 HIREHUB | All Rights Reserved
  </footer>

</body>
</html>