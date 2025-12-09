<?php
require_once 'config.php';

// check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['username']);
}

// redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}

// login function
function login($username, $password) {
    global $conn;
    
    $username = mysqli_real_escape_string($conn, $username);
    
    $query = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // verify password
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            return true;
        }
    }
    
    return false;
}

// logout function
function logout() {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit();
}
?>