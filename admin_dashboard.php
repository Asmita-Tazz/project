<?php
session_start();
// Security: Check if user is Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: user_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | CookEasy</title>
    <style>
        /* Shared Styles with User Dashboard, but with Red/Dark theme */
        body { margin: 0; font-family: sans-serif; display: flex; background: #f1f2f6; }
        .sidebar { width: 250px; background: #2f3542; color: white; min-height: 100vh; padding: 20px; }
        .sidebar h2 { color: #ff4757; }
        .main-content { flex: 1; padding: 30px; }
        .admin-card { background: white; padding: 20px; border-radius: 10px; border-left: 5px solid #ff4757; margin-bottom: 20px; }
        .btn-admin { background: #ff4757; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; }
        
        @media (max-width: 768px) { body { flex-direction: column; } .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>

<aside class="sidebar">
    <h2>Admin Panel</h2>
    <nav>
        <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;">📈 Statistics</a></p>
        <p><a href="manage_users.php" style="color:white; text-decoration:none;">👥 Manage Users</a></p>
        <p><a href="manage_recipes.php" style="color:white; text-decoration:none;">🍲 All Recipes</a></p>
        <p><a href="logout.php" style="color:#ff7675; text-decoration:none;">Logout</a></p>
    </nav>
</aside>

<main class="main-content">
    <h1>Administrative Overview</h1>
    <div class="admin-card">
        <h3>Total Active Users</h3>
        <p>Current count: <strong>1,240</strong></p>
        <a href="manage_users.php" class="btn-admin">View User List</a>
    </div>
    <div class="admin-card">
        <h3>Pending Recipe Approvals</h3>
        <p>You have <strong>8</strong> recipes waiting for review.</p>
        <a href="manage_recipes.php" class="btn-admin">Review Recipes</a>
    </div>
</main>

</body>
</html>