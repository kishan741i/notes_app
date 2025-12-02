<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Require login - redirect to login page if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: admin_login.php");
        exit();
    }
}

// Login function
function login($username, $password) {
    // Default admin credentials (you can change these)
    $admin_username = "admin";
    $admin_password = "lkira"; // In production, use password_hash() and password_verify()
    
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        return true;
    }
    return false;
}

// Logout function
function logout() {
    session_unset();
    session_destroy();
}

