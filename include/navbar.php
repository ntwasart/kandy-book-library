<!-- navbar.php -->
<nav style="display: flex; flex-direction: row; justify-content: center; gap: 30px; padding: 15px 20px; margin: 0; background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%); box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 1000;">
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <!-- Logged in user menu -->
        <li style="list-style: none;"><a href="index.php" style="color: #f5e6d3; text-decoration: none; font-size: 18px;">📚 Home</a></li>
        <li style="list-style: none;"><a href="app.php" style="color: #f5e6d3; text-decoration: none; font-size: 18px;">📖 My Library</a></li>
        <li style="list-style: none;"><a href="logout.php" style="color: #f5e6d3; text-decoration: none; font-size: 18px;">🚪 Logout (<?php echo $_SESSION['username']; ?>)</a></li>
    <?php else: ?>
        <!-- Guest menu -->
        <li style="list-style: none;"><a href="index.php" style="color: #f5e6d3; text-decoration: none; font-size: 18px;">📚 Home</a></li>
        <li style="list-style: none;"><a href="login.php" style="color: #f5e6d3; text-decoration: none; font-size: 18px;">🔐 Login</a></li>
        <li style="list-style: none;"><a href="register.php" style="color: #ffd700; text-decoration: none; font-size: 18px; font-weight: bold;">📝 Register</a></li>
    <?php endif; ?>
    
</nav>