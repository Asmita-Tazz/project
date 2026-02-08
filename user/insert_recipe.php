<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $ing = mysqli_real_escape_string($conn, $_POST['ui_ingredients']);
    $stp = mysqli_real_escape_string($conn, $_POST['ui_steps']);
    
    // Combine for your existing 'description' column
    $description = "INGREDIENTS:\n" . $ing . "\n\nSTEPS:\n" . $stp;

    $image_name = "default.jpg"; 
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        // Create folder if missing
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_path = $target_dir . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $image_name = "default.jpg"; // Fallback if upload fails
        }
    }

    $sql = "INSERT INTO recipe (user_id, name, category, description, image, created_at) 
            VALUES ('$user_id', '$name', '$category', '$description', '$image_name', NOW())";

    if (mysqli_query($conn, $sql)) {
        header("Location: my_recipes.php?msg=success");
    } else {
        echo "DB Error: " . mysqli_error($conn);
    }
}
?>