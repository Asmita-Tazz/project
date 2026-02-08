<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "Chef";

// Dynamic Stats
$recipe_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM recipe WHERE user_id = $user_id");
$recipe_count = mysqli_fetch_assoc($recipe_count_res)['total'];

$fav_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM favourites WHERE user_id = $user_id");
$fav_count = mysqli_fetch_assoc($fav_count_res)['total'] ?? 0;

// Fetch Recent Recipes
$query = "SELECT * FROM recipe WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | CookEasy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #f8fafc; --text: #334155; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; color: var(--text); }
        
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }

        /* Welcome Banner */
        .welcome-banner { background: white; padding: 30px; border-radius: 24px; margin-bottom: 30px; border: 1px solid #edf2f7; }
        .welcome-banner h1 { margin: 0; color: var(--primary); font-size: 1.8rem; }
        .welcome-banner p { color: #64748b; margin: 5px 0 0 0; }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-box { background: white; padding: 25px; border-radius: 24px; text-align: center; border: 1px solid #edf2f7; }
        .stat-box h3 { font-size: 0.8rem; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; letter-spacing: 1px; }
        .stat-box p { font-size: 2rem; font-weight: 800; color: var(--primary); margin: 0; }

        /* Main Dashboard Sections */
        .dashboard-flex { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #edf2f7; }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .card-header h2 { font-size: 1.2rem; margin: 0; color: #1e293b; }
        .btn-add { background: var(--primary); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }

        /* Recent Recipes Updated Section */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: #94a3b8; font-size: 0.8rem; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px 12px; border-bottom: 1px solid #f8fafc; }
        
        .recipe-preview { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; }
        .status-active { color: #22c55e; font-weight: 600; font-size: 0.9rem; }
        .status-active::before { content: '●'; margin-right: 8px; }

        .action-icons a { margin-right: 15px; text-decoration: none; font-size: 1.1rem; }
        .edit-pen { color: var(--accent); }
        .delete-trash { color: #ef4444; }

        /* Quick Links */
        .link-item { display: flex; justify-content: space-between; padding: 15px 20px; background: #f8fafc; border-radius: 15px; margin-bottom: 12px; text-decoration: none; color: var(--text); font-weight: 500; transition: 0.2s; }
        .link-item:hover { background: #f1f5f9; transform: translateX(5px); }

        @media (max-width: 1024px) { .main-content { margin-left: 0; } .dashboard-flex, .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <?php include 'user_sidebar.php'; ?>

    <main class="main-content">
        <div class="welcome-banner">
            <h1>Welcome back, Chef <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>Here is what's happening in your kitchen today.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <h3>My Recipes</h3>
                <p><?php echo $recipe_count; ?></p>
            </div>
            <div class="stat-box">
                <h3>Saved Favorites</h3>
                <p><?php echo $fav_count; ?></p>
            </div>
            <div class="stat-box">
                <h3>Profile Status</h3>
                <p style="font-size: 1.5rem; margin-top: 8px;">Verified</p>
            </div>
        </div>

        <div class="dashboard-flex">
            <div class="card">
                <div class="card-header">
                    <h2>My Recent Recipes</h2>
                    <a href="add_recipe.php" class="btn-add">+ Add New</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Recipe Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <img src="../uploads/<?php echo $row['image']; ?>" class="recipe-preview" onerror="this.src='../uploads/default.jpg'">
                            </td>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><span class="status-active">Active</span></td>
                            <td class="action-icons">
                                <a href="edit_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="edit-pen" title="Edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                                <a href="delete_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="delete-trash" title="Delete" onclick="return confirm('Delete this recipe?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="height: fit-content;">
                <h2 style="margin-bottom: 20px;">Quick Links</h2>
                <a href="fav_recipe.php" class="link-item">
                    View Favorites <span style="color: #ef4444;">❤️</span>
                </a>
                <a href="edit_profile.php" class="link-item">
                    Edit Profile <span style="color: #6366f1;">👤</span>
                </a>
            </div>
        </div>
    </main>

</body>
</html>