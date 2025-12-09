<?php
// database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio');

// create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>