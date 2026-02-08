<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Updated Query: Removed f.favourite_id to prevent the 'Unknown column' error
$query = "SELECT r.* FROM favourites f 
          JOIN recipe r ON f.recipe_id = r.recipe_id 
          WHERE f.user_id = $user_id";
          
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #f8fafc; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; }
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }
        .fav-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .recipe-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .recipe-image { width: 100%; height: 180px; object-fit: cover; }
        .recipe-info { padding: 15px; }
        .btn-remove { color: #ef4444; text-decoration: none; font-size: 0.9rem; font-weight: 600; display: inline-block; margin-top: 10px; }
        @media (max-width: 768px) { body { flex-direction: column; } .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>

    <?php include 'user_sidebar.php'; ?>

    <main class="main-content">
        <div style="margin-bottom: 30px;">
            <h2 style="color: var(--primary);">❤️ Saved Favorites</h2>
        </div>

        <div class="fav-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="recipe-card">
                        <img src="../uploads/<?php echo $row['image']; ?>" class="recipe-image">
                        <div class="recipe-info">
                            <h3 style="margin:0;"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p style="color: var(--accent); font-size: 0.8rem; margin: 5px 0;"><?php echo $row['category']; ?></p>
                            <a href="remove_fav.php?id=<?php echo $row['recipe_id']; ?>" class="btn-remove" onclick="return confirm('Remove from favorites?')">Remove ❤️</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 15px;">
                    <p>You haven't favorited any recipes yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>