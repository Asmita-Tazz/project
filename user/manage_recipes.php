<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM recipe WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Recipes</title>
    <style>
        body { margin: 0; font-family: sans-serif; background: #f8fafc; display: flex; }
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }
        .recipe-table { width: 100%; background: white; border-radius: 15px; border-collapse: collapse; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .recipe-table th, .recipe-table td { padding: 15px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        .recipe-table th { background: #1b4332; color: white; }
        .thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .btn-edit { color: #3b82f6; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <?php include 'user_sidebar.php'; ?>
    <div class="main-content">
        <h2>📋 My Recipes</h2>
        <table class="recipe-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><img src="../uploads/<?php echo $row['image']; ?>" class="thumb"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="edit_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>