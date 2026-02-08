<?php
// Start session only if it hasn't been started already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * SECURITY CHECK
 * If the user_id session is not set, it means the user is not logged in.
 * We redirect them to the login page to protect private content.
 */
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: auth/login.php");
    exit();
}
?>