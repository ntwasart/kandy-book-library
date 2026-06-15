<?php
// config.php - Database Configuration for Kandy Book Library

// Database configuration settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change to your database username
define('DB_PASS', '');            // Change to your database password
define('DB_NAME', 'kandy_book_library');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 for proper character encoding
mysqli_set_charset($conn, "utf8mb4");

// Set timezone (optional - adjust to your location)
date_default_timezone_set('Asia/Colombo'); // Sri Lanka timezone

// Application settings
define('SITE_NAME', 'Kandy Book Library');
define('SITE_URL', 'http://localhost/kandy-book-library/'); // Change to your actual URL




// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to sanitize input data
function sanitize($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Function to display success/error messages
function displayMessage($type, $message) {
    $class = ($type == 'success') ? 'success-message' : 'error-message';
    return "<div class='{$class}'>{$message}</div>";
}

// Function to get total books count
function getTotalBooks() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM books";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Function to get total users count
function getTotalUsers() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM users";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Optional: Error reporting (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>