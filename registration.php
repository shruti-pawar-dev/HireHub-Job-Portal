<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="regstyle.css">
     <style>
        .success-message {
            color: green;
            font-weight: bold;
            text-align: center;
        }
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="top-nav">
    <a href="loginform.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
    </div>
    <div class="form-container">
        <h2>Registration Form</h2>
        <?php
        session_start();
        if (isset($_SESSION['feedback_message'])) {
            echo '<p class="' . $_SESSION['message_type'] . '-message">' . $_SESSION['feedback_message'] . '</p>';
            unset($_SESSION['feedback_message']); // Clear the message
            unset($_SESSION['message_type']); // Clear the type
        }
        ?>


        <form action="register.php" method="POST">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="phone_no">Phone No</label>
            <input type="tel" id="phone_no" name="phone_no" placeholder="Enter your phone number" required>

            <label for="address">Address</label>
            <input type="text" id="address" name="address" rows="2" placeholder="Enter your address" required>

            <label for="password">Password</label>
            <div class="tooltip-container">
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
             <span class="tooltip-icon" title="Your password should be at least 8 characters long and contain a number and a symbol.">?</span>
             </div>
             
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>

            <button type="submit">Register</button>
        </form>
    </div>
    <footer class="page-footer">
       © 2025 Hirehub. Dream big, we'll help you get there.
    </footer>
</body>
</html>

