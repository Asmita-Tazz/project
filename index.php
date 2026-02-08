<?php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch all recipes from the database
$query = "SELECT * FROM recipe ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<style>
    :root {
        --primary: #1b4332;
        --accent: #f3722c;
        --bg-subtle: #fcfaf8;
        --white: #ffffff;
    }

    body { background-color: var(--bg-subtle); font-family: 'Inter', sans-serif; margin: 0; }

    /* Hero Section */
    .hero {
        padding: 100px 8%;
        background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), 
                    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200');
        background-size: cover;
        text-align: center;
    }

    .hero h1 { font-family: 'Playfair Display', serif; font-size: 3.5rem; color: var(--primary); margin-bottom: 1rem; }
    
    .search-container {
        max-width: 600px;
        margin: 30px auto;
        display: flex;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-radius: 50px;
        overflow: hidden;
    }

    .search-container input {
        flex: 1; padding: 18px 30px; border: none; outline: none; font-size: 1rem;
    }

    .search-container button {
        background: var(--primary); color: white; border: none; padding: 0 40px; 
        font-weight: 700; cursor: pointer; transition: 0.3s;
    }

    .search-container button:hover { background: var(--accent); }

    /* Recipe Grid */
    .recipe-section { padding: 60px 8%; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }

    .card {
        background: white; border-radius: 20px; overflow: hidden; 
        transition: 0.4s; border: 1px solid #eee;
    }

    .card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }

    .card-img { width: 100%; height: 200px; object-fit: cover; }
    
    .card-body { padding: 20px; }
    .card-category { font-size: 12px; font-weight: 700; color: var(--accent); text-transform: uppercase; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; margin: 10px 0; color: var(--primary); display: block; text-decoration: none; }
    
    .card-footer { 
        display: flex; justify-content: space-between; align-items: center; 
        margin-top: 15px; padding-top: 15px; border-top: 1px solid #f1f1f1; color: #888; font-size: 14px;
    }
</style>

<section class="hero">
    <h1>Find the Perfect Recipe</h1>
    <p>Join thousands of home chefs sharing their secret ingredients.</p>
    <form class="search-container" action="search.php" method="GET">
        <input type="text" name="query" placeholder="Search for 'Pasta', 'Desserts'...">
        <button type="submit">Search</button>
    </form>
</section>

<div class="recipe-section">
    <h2 style="font-family: 'Playfair Display'; margin-bottom: 40px; color: var(--primary);">Recently Added</h2>
    
    <div class="grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <img class="card-img" 
                 src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                 alt="Recipe Image"
                 onerror="this.src='uploads/default.jpg'">
                 
            <div class="card-body">
                <span class="card-category"><?php echo htmlspecialchars($row['category']); ?></span>
                <a href="recipe_details.php?id=<?php echo $row['recipe_id']; ?>" class="card-title">
                    <?php echo htmlspecialchars($row['name']); ?>
                </a>
                <div class="card-footer">
                    <span>⏱ <?php echo isset($row['prep_time']) ? $row['prep_time'] : '30'; ?> mins</span>
                    <span style="cursor:pointer">❤️</span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>