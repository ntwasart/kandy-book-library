<?php
include 'include/config.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: app.php");
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Query to check user (adjust table/column names as needed)
    $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: app.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kandy Book Library</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<?php include 'include/navbar.php'; ?>

<!-- Login Container -->
<div class="login-container">
    <div class="login-card">
        <div class="book-icon">📚✨</div>
        <h2>Welcome Back!</h2>
        <div class="login-subtitle">Sign in to continue your reading journey</div>
        
        <?php if($error): ?>
            <div class="error-message">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success-message">
                ✓ <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>📧 Username or Email</label>
                <div class="input-group">
                    <span class="input-icon">👤</span>
                    <input type="text" name="username" required placeholder="Enter your username or email">
                </div>
            </div>
            
            <div class="form-group">
                <label>🔒 Password</label>
                <div class="input-group">
                    <span class="input-icon">🔑</span>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>
            </div>
            
            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
            </div>
            
            <button type="submit" class="login-btn">Login to Your Library →</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Create an Account</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
