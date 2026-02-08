<?php
session_start();
require_once '../config/db.php';

// Security: Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get the category from the URL safely
if (isset($_GET['cat'])) {
    $selected_cat = mysqli_real_escape_string($conn, $_GET['cat']);
} else {
    header("Location: categories.php");
    exit();
}

// Fetch recipes matching this category
$query = "SELECT * FROM recipe WHERE category = '$selected_cat' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $selected_cat; ?> Recipes | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #f8fafc; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; }
        
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }
        
        .back-link { text-decoration: none; color: var(--accent); font-weight: 600; display: inline-block; margin-bottom: 20px; }
        
        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .recipe-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .recipe-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .recipe-body { padding: 20px; }
        .recipe-body h3 { margin: 0 0 10px 0; color: var(--primary); }
        
        .view-btn {
            display: block;
            text-align: center;
            background: var(--primary);
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 15px;
            transition: 0.3s;
        }

        .view-btn:hover { background: var(--accent); }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <?php include 'user_sidebar.php'; ?>

    <main class="main-content">
        <a href="categories.php" class="back-link">← Back to Categories</a>
        
        <h2 style="color: var(--primary); margin-bottom: 30px;">
            Showing: <span style="color: var(--accent);"><?php echo htmlspecialchars($selected_cat); ?></span>
        </h2>

        <div class="recipe-grid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="recipe-card">
                        <img src="../uploads/<?php echo $row['image']; ?>" class="recipe-img" onerror="this.src='../uploads/default.jpg'">
                        
                        <div class="recipe-body">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p style="color: #64748b; font-size: 0.9rem;">
                                Added on: <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </p>
                            <a href="../recipe_details.php?id=<?php echo $row['recipe_id']; ?>" class="view-btn">View Full Recipe</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 15px;">
                    <p>No recipes found in this category yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>