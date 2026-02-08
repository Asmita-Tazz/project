<?php
session_start();
require_once '../config/db.php';
require_once '../includes/mail.php'; // Assuming your mail file is named mail_file.php

if (isset($_POST['request_otp'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if user exists
    $user_query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($user_query) > 0) {
        $user = mysqli_fetch_assoc($user_query);
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // UPDATE matching your database column: reset_otp
        $update = "UPDATE users SET reset_otp = '$otp', otp_expiry = '$expiry' WHERE email = '$email'";
        
        if (mysqli_query($conn, $update)) {
            // Call your function from the mail file
            if (sendOTP($email, $user['name'], $otp)) {
                $_SESSION['reset_email'] = $email;
                header("Location: verify_otp.php");
                exit();
            } else {
                $error = "Failed to send email. Please check your connection.";
            }
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #fdfaf6; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .auth-card h2 { color: var(--primary); margin-bottom: 10px; }
        .form-group { margin: 20px 0; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 10px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: var(--accent); }
        .error { color: #e74c3c; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Forgot Password?</h2>
        <p style="color:#666; font-size:14px;">Enter your email to receive a 6-digit verification code.</p>
        
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Enter registered email" required>
            </div>
            <button type="submit" name="request_otp" class="btn-submit">Send Reset Code</button>
        </form>
        <p style="margin-top:20px;"><a href="login.php" style="color:var(--accent); text-decoration:none;">Back to Login</a></p>
    </div>
</body>
</html>