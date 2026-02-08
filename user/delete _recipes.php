<?php
session_start();
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // 1. Find the image name first
    $res = mysqli_query($conn, "SELECT image FROM recipe WHERE recipe_id = $id AND user_id = $user_id");
    $row = mysqli_fetch_assoc($res);
    
    if ($row) {
        $img = $row['image'];
        // 2. Delete the actual file from uploads folder
        if ($img != 'default.jpg' && file_exists("../uploads/" . $img)) {
            unlink("../uploads/" . $img);
        }
        
        // 3. Delete record from database
        mysqli_query($conn, "DELETE FROM recipe WHERE recipe_id = $id AND user_id = $user_id");
        header("Location: user_dashboard.php?deleted=1");
    }
}
exit();