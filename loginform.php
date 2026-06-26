<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="loginstyle.css">
</head>
<body>
  <div class="top-nav">
    <a href="homepage.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
</div>
    <div class="login-box">
    <h2>Login</h2>
     <?php
    // Check if a feedback message exists in the session
    if (isset($_SESSION['feedback_message'])) {
        // Display the message with an appropriate style
        echo '<p style="color: red; font-weight: bold; text-align: center;">' . $_SESSION['feedback_message'] . '</p>';
        
        // Clear the message so it doesn't show up again on refresh
        unset($_SESSION['feedback_message']);
    }
    ?>
    <form action="login.php" method="POST">
     <div class="input-box">
      <input type="text" placeholder="Email" name ="email">
      <i class="fa-solid fa-envelope"></i>
      <br>
      </div>
      <div class="input-box">
      <input type="password" placeholder="Password" name="password_hash">
      <i class="fa-solid fa-eye"></i><br>
      </div>
      <button type="submit">Login</button>
    <pre><p>Don't have an account ?<a href="registration.php"> Register here</a>.</p></pre>
    </form>
  </div>
</body>
</html>