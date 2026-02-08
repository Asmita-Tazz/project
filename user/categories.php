<?php
session_start();
require_once '../config/db.php';

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch categories and count how many recipes are in each
$query = "SELECT category, COUNT(*) as total FROM recipe GROUP BY category";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Categories | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #f8fafc; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; }
        
        .main-content { flex: 1; margin-left: 260px; padding: 40px; transition: 0.3s; }
        
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .cat-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }

        .cat-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            background: var(--primary);
            color: white;
        }

        .cat-card h3 { margin: 10px 0; font-size: 1.4rem; }
        .cat-count { 
            font-size: 0.9rem; 
            background: rgba(243, 114, 44, 0.1); 
            color: var(--accent); 
            padding: 5px 12px; 
            border-radius: 20px; 
        }
        
        .cat-card:hover .cat-count {
            background: white;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <?php include 'user_sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h2 style="color: var(--primary);">Explore Categories</h2>
            <p style="color: #64748b;">Find the perfect meal by category</p>
        </div>

        <div class="cat-grid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <a href="category_view.php?cat=<?php echo urlencode($row['category']); ?>" class="cat-card">
                        <h3><?php echo htmlspecialchars($row['category']); ?></h3>
                        <span class="cat-count"><?php echo $row['total']; ?> Recipes</span>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 40px; background: white; border-radius: 15px;">
                    <p>No categories found. Start by adding a recipe!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>