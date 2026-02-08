<?php
session_start();
require_once '../config/db.php';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email address is already in use.";
    } else {
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?msg=success");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | CookEasy</title>
    <style>
        /* CSS Reset & Variables */
        :root { --primary: #1b4332; --accent: #f3722c; --white: #ffffff; --bg: #fdfaf6; --text: #333; }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: var(--bg); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }

        /* Container Styling */
        .auth-container { 
            background: var(--white); 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 420px; 
        }

        .header-area { text-align: center; margin-bottom: 30px; }
        .header-area h2 { color: var(--primary); font-size: 28px; margin-bottom: 8px; }
        .header-area p { color: #777; font-size: 14px; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--primary); font-weight: 600; font-size: 14px; }
        .form-group input { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #f1f1f1; 
            border-radius: 10px; 
            font-size: 15px; 
            transition: 0.3s; 
        }
        .form-group input:focus { border-color: var(--accent); outline: none; background: #fffaf8; }

        .btn-submit { 
            width: 100%; 
            padding: 14px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 10px; 
            font-weight: bold; 
            font-size: 16px; 
            cursor: pointer; 
            transition: 0.3s; 
        }
        .btn-submit:hover { background: var(--accent); transform: translateY(-2px); }

        .error-msg { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; text-align: center; }
        .footer-link { text-align: center; margin-top: 25px; font-size: 14px; color: #666; }
        .footer-link a { color: var(--accent); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="header-area">
            <h2>Create Account</h2>
            <p>Join our community of food lovers.</p>
        </div>

        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="register" class="btn-submit">Sign Up</button>
        </form>

        <div class="footer-link">
            Already have an account? <a href="login.php">Log In</a>
        </div>
    </div>
</body>
</html>