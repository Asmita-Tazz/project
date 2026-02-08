<?php
session_start();
require_once '../config/db.php';

// Security: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch only recipes created by this specific user
$query = "SELECT * FROM recipe WHERE user_id = $user_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Recipes | CookEasy</title>
    <style>
        :root {
            --primary: #1b4332;
            --accent: #f3722c;
            --bg: #f8fafc;
            --danger: #ef4444;
            --success: #22c55e;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; }

        .main-content { flex: 1; margin-left: 260px; padding: 40px; transition: 0.3s; }

        .container { max-width: 1000px; margin: auto; }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-flex h2 { color: var(--primary); margin: 0; }

        .btn-add {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        /* Table Styling */
        .table-wrapper {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        table { width: 100%; border-collapse: collapse; }

        th { background: #f1f5f9; padding: 15px; text-align: left; color: #64748b; font-size: 0.85rem; text-transform: uppercase; }

        td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

        .recipe-thumb { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .action-links a {
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-right: 15px;
        }

        .edit-link { color: #3b82f6; }
        .delete-link { color: var(--danger); }

        /* Responsive */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .main-content { margin-left: 0; padding: 20px; }
            
            /* Hide table headers on mobile and stack cells */
            thead { display: none; }
            tr { display: block; margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 10px; background: white; }
            td { display: flex; justify-content: space-between; align-items: center; border: none; padding: 10px 15px; }
            td::before { content: attr(data-label); font-weight: bold; color: #64748b; }
        }
    </style>
</head>
<body>

    <?php include 'user_sidebar.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="header-flex">
                <h2>👨‍🍳 My Recipes</h2>
                <a href="add_recipe.php" class="btn-add">+ New Recipe</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Recipe Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td data-label="Image">
                                    <img src="../uploads/<?php echo $row['image']; ?>" class="recipe-thumb" alt="thumb">
                                </td>
                                <td data-label="Name"><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td data-label="Category"><?php echo htmlspecialchars($row['category']); ?></td>
                                <td data-label="Status"><span class="status-pill">Active</span></td>
                                <td data-label="Actions" class="action-links">
                                    <a href="edit_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="edit-link">Edit</a>
                                    <a href="delete_recipe.php?id=<?php echo $row['recipe_id']; ?>" 
                                       class="delete-link" 
                                       onclick="return confirm('Permanently delete this recipe?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
                                    You haven't posted any recipes yet. <a href="add_recipe.php">Start cooking!</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>