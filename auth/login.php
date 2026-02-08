<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            // Set Session Variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // CRITICAL: Redirect to the user folder dashboard
            header("Location: ../user/user_dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid Password.";
        }
    } else {
        $_SESSION['error'] = "No user found with that email.";
    }
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CookEasy</title>
    <style>
        :root {
            --primary-color: #1b4332;
            --accent-color: #f3722c;
            --background-color: #fdfaf6;
            --white: #ffffff;
            --text-muted: #777;
            --error-bg: #fdeaea;
            --error-text: #e74c3c;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: var(--white);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .login-header { text-align: center; margin-bottom: 35px; }
        .login-header h2 { color: var(--primary-color); font-size: 30px; margin-bottom: 10px; }
        .login-header p { color: var(--text-muted); font-size: 15px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--primary-color); font-weight: 600; font-size: 14px; }
        .form-group input { width: 100%; padding: 14px; border: 2px solid #f1f1f1; border-radius: 12px; font-size: 16px; transition: all 0.3s ease; }
        .form-group input:focus { border-color: var(--accent-color); outline: none; background-color: #fffcf9; }

        .forgot-link { text-align: center; margin-top: -10px; margin-bottom: 25px; }
        .forgot-link a { color: var(--text-muted); font-size: 13px; text-decoration: none; }
        .forgot-link a:hover { color: var(--accent-color); }

        .btn-login {
            width: 100%; padding: 15px; background-color: var(--primary-color); color: white; border: none;
            border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }

        .btn-login:hover { background-color: var(--accent-color); transform: translateY(-2px); }

        .alert-error {
            background-color: var(--error-bg); color: var(--error-text); padding: 12px;
            border-radius: 10px; font-size: 14px; margin-bottom: 20px; text-align: center; border: 1px solid #fbcaca;
        }

        .alert-success {
            background-color: #eafaf1; color: #2ecc71; padding: 12px;
            border-radius: 10px; font-size: 14px; margin-bottom: 20px; text-align: center;
        }

        .footer-text { text-align: center; margin-top: 30px; font-size: 14px; color: var(--text-muted); }
        .footer-text a { color: var(--accent-color); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h2>Welcome Back</h2>
        <p>Log in to your CookEasy account</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="alert-success">Registration successful! Please login.</div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" required>
        </div>

        
        <button type="submit" name="login" class="btn-login">Log In</button><br><br>

        <div class="forgot-link">
            <a href="forgot_password.php">Forgot password?</a>
        </div>

    </form>

    <div class="footer-text">
        Don't have an account? <a href="register.php">Sign Up</a>
    </div>
</div>

</body>
</html>