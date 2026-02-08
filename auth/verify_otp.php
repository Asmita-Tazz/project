<?php
session_start();
require_once '../config/db.php';

// 1. Check if the user even requested a reset (Security Guard)
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['verify_otp'])) {
    $user_otp = mysqli_real_escape_string($conn, $_POST['otp']);
    $email = $_SESSION['reset_email'];

    // 2. We must select the user and check the reset_otp column
    // We also check if the OTP has expired (10-minute window)
    $sql = "SELECT * FROM users WHERE email = '$email' 
            AND reset_otp = '$user_otp' 
            AND otp_expiry > 4";
            
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // SUCCESS: The code matches and is not expired
        $_SESSION['otp_verified'] = true;
        header("Location: new_password.php");
        exit();
    } else {
        // FAILURE: Code is wrong or expired
        $error = "Invalid or expired OTP code. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #fdfaf6; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 380px; text-align: center; }
        .otp-input { width: 100%; font-size: 24px; letter-spacing: 10px; text-align: center; padding: 12px; border: 2px solid #eee; border-radius: 12px; margin: 20px 0; }
        .btn-verify { width: 100%; padding: 14px; background: var(--accent); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .error { color: #e74c3c; margin-bottom: 15px; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2 style="color:var(--primary)">Verify Code</h2>
        <p style="color:#666; font-size:14px;">Enter the 6-digit code sent to<br><b><?php echo $_SESSION['reset_email']; ?></b></p>
        
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        
        <form method="POST">
            <input type="text" name="otp" placeholder="000000" maxlength="6" class="otp-input" required autofocus>
            <button type="submit" name="verify_otp" class="btn-verify">Verify OTP</button>
        </form>
        
        <p style="margin-top:20px; font-size:13px;">
            Didn't get the code? <a href="forgot_password.php" style="color:var(--primary); text-decoration:none; font-weight:bold;">Resend</a>
        </p>
    </div>
</body>
</html>