<?php
session_start();
require_once '../config/db.php';

// Security Check: Redirect if user hasn't verified OTP
if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['reset_password'])) {
    $email = $_SESSION['reset_email'];
    $new_pass = $_POST['password'];
    $conf_pass = $_POST['confirm_password'];

    if ($new_pass !== $conf_pass) {
        $error = "Passwords do not match!";
    } elseif (strlen($new_pass) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);

        // Update the users table and clear the OTP fields
        $sql = "UPDATE users SET 
                password = '$hashed_password', 
                reset_otp = NULL, 
                otp_expiry = NULL 
                WHERE email = '$email'";

        if (mysqli_query($conn, $sql)) {
            // Clean up session and redirect to login
            unset($_SESSION['reset_email']);
            unset($_SESSION['otp_verified']);
            unset($_SESSION['display_otp']);
            
            header("Location: login.php?msg=reset_success");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password | CookEasy</title>
    <style>
        /* CLEAN INTERNAL CSS */
        :root {
            --primary: #1b4332;
            --accent: #f3722c;
            --bg: #fdfaf6;
            --white: #ffffff;
            --text-main: #333;
            --error-color: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .auth-card {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 400px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            color: var(--primary);
            font-size: 26px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #f1f1f1;
            border-radius: 10px;
            font-size: 15px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: var(--accent);
            outline: none;
            background: #fffaf8;
        }

        .btn-reset {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-reset:hover {
            background-color: var(--accent);
            transform: translateY(-2px);
        }

        .error-msg {
            background: #fee2e2;
            color: var(--error-color);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="header">
        <h2>New Password</h2>
        <p>Choose a strong password to secure your account.</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="password" placeholder="Min. 6 characters" required>
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" placeholder="Re-type password" required>
        </div>

        <button type="submit" name="reset_password" class="btn-reset">Update Password</button>
    </form>
</div>

</body>
</html>