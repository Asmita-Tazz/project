<style>
    .sidebar {
        width: 260px; background: #1b4332; color: white; height: 100vh;
        position: fixed; left: 0; top: 0; padding: 25px; box-sizing: border-box;
    }
    .sidebar-menu a {
        display: block; color: rgba(255,255,255,0.8); text-decoration: none;
        padding: 12px; margin-bottom: 5px; border-radius: 8px;
    }
    .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: white; }
    .sidebar-menu a.active { background: #f3722c; color: white; }
    @media (max-width: 768px) {
        .sidebar { width: 100%; height: auto; position: relative; }
        .sidebar-menu { display: flex; justify-content: space-around; }
    }
</style>

<div class="sidebar">
    <h2 style="color: #f3722c;">CookEasy</h2>
    <div class="sidebar-menu">
        <a href="../index.php">🏠 Home</a>
        <a href="user_dashboard.php">📊 Dashboard</a>
        <a href="add_recipe.php">🍳 Add Recipe</a>
        <a href="categories.php">📂 Categories</a>
        <a href="fav_recipe.php">❤️ Favorites</a>
        
        <a href="../auth/logout.php" style="color: #ff7675;">Logout</a>
    </div>
</div>