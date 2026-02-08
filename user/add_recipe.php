<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Recipe | CookEasy</title>
    <style>
        :root { --primary: #1b4332; --accent: #f3722c; --bg: #f8fafc; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); display: flex; }
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }
        .form-card { max-width: 800px; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin: auto; }
        .input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; }
        #preview { width: 100%; max-height: 300px; object-fit: cover; border-radius: 10px; margin-top: 10px; display: none; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 16px; width: 100%; border-radius: 10px; font-weight: 700; cursor: pointer; }
        @media (max-width: 768px) { body { flex-direction: column; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <?php include 'user_sidebar.php'; ?>
    <main class="main-content">
        <div class="form-card">
            <h2>🍳 Create New Recipe</h2>
            <form action="insert_recipe.php" method="POST" enctype="multipart/form-data">
                <div class="input-group">
                    <label>Recipe Title</label>
                    <input type="text" name="name" required>
                </div>
                <div class="input-group">
                    <label>Ingredients</label>
                    <textarea name="ui_ingredients" rows="4" placeholder="List ingredients..."></textarea>
                </div>
                <div class="input-group">
                    <label>Cooking Steps</label>
                    <textarea name="ui_steps" rows="6" placeholder="List steps..."></textarea>
                </div>
                <div class="input-group">
                    <label>Recipe Photo</label>
                    <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage()">
                    <img id="preview" src="#" alt="Image Preview">
                </div>
                <button type="submit" class="btn-submit">Publish Recipe</button>
            </form>
        </div>
    </main>

    <script>
        function previewImage() {
            const file = document.getElementById('imageInput').files[0];
            const preview = document.getElementById('preview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        }
    </script>
</body>
</html>