<?php
$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "cookeasy_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// DEFINING THE PROJECT ROOT URL
define('BASE_URL', 'http://localhost/cookeasy_db/'); 
?>