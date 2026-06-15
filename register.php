<?php
// register.php
include 'include/config.php';

// Redirect if already logged in
if(isLoggedIn()) {
    header("Location: app.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $full_name = sanitize($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Validation
    if(empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $error = "Please fill in all required fields!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } elseif($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $check_query = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            $error = "Username or email already exists!";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert_query = "INSERT INTO users (username, email, password, full_name, phone) 
                            VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone')";
            
            if(mysqli_query($conn, $insert_query)) {
                $success = "Account created successfully! You can now login.";
                // Clear form
                $_POST = array();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}

include 'include/header.php';

include 'include/navbar.php';
?>
<link rel="stylesheet" href="assets/css/register.css">


<div class="register-container">
    <div class="register-card">
        <div class="book-icon-top">📚✨</div>
        <h2>Join Kandy Book Library</h2>
        <div class="register-subtitle">Create an account to start your reading journey</div>
        
        <?php if($error): ?>
            <div class="error-message">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success-message">
                ✅ <?php echo $success; ?>
                <br><br>
                <a href="login.php" style="color: #2c1810; font-weight: bold;">Click here to login →</a>
            </div>
        <?php endif; ?>
        
        <?php if(!$success): ?>
        <form method="POST" action="" onsubmit="return validateForm()">
            <div class="form-row">
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <input type="text" name="username" value="<?php echo $_POST['username'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="full_name" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Phone (Optional)</label>
                <input type="tel" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" id="password" required onkeyup="checkPasswordStrength()">
                    <div class="password-strength" id="strengthIndicator"></div>
                    <small style="color: #666; font-size: 12px;">Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label>Confirm Password <span class="required">*</span></label>
                    <input type="password" name="confirm_password" id="confirm_password" required>
                </div>
            </div>
            
            <button type="submit" class="register-btn">Create Account →</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const indicator = document.getElementById('strengthIndicator');
    
    if(password.length === 0) {
        indicator.className = 'password-strength';
        return;
    }
    
    let strength = 0;
    if(password.length >= 6) strength++;
    if(password.length >= 8) strength++;
    if(password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if(password.match(/[0-9]/)) strength++;
    if(password.match(/[^a-zA-Z0-9]/)) strength++;
    
    indicator.className = 'password-strength';
    if(strength <= 2) {
        indicator.classList.add('strength-weak');
    } else if(strength <= 4) {
        indicator.classList.add('strength-medium');
    } else {
        indicator.classList.add('strength-strong');
    }
}

function validateForm() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    
    if(password !== confirm) {
        alert('Passwords do not match!');
        return false;
    }
    
    if(password.length < 6) {
        alert('Password must be at least 6 characters long!');
        return false;
    }
    
    return true;
}
</script>

<?php
include 'include/footer.php';
?>