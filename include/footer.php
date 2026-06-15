<!-- footer.php -->
<footer style="
    background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
    color: #f5e6d3;
    padding: 40px 20px 20px;
    margin-top: 50px;
    font-family: 'Georgia', serif;
">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px;">
        
        <!-- About Section -->
        <div style="flex: 1; min-width: 200px;">
            <h3 style="color: #ffd700; margin-bottom: 15px; font-size: 20px;">📖 Kandy Book Library</h3>
            <p style="line-height: 1.6; font-size: 14px;">Your sweet home for reading books. Discover thousands of books in our collection.</p>
        </div>
        
        <!-- Quick Links -->
        <div style="flex: 1; min-width: 150px;">
            <h3 style="color: #ffd700; margin-bottom: 15px; font-size: 18px;">Quick Links</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 10px;"><a href="index.php" style="color: #f5e6d3; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='#ffd700'" onmouseout="this.style.color='#f5e6d3'">Home</a></li>
                <li style="margin-bottom: 10px;"><a href="login.php" style="color: #f5e6d3; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='#ffd700'" onmouseout="this.style.color='#f5e6d3'">Login</a></li>
                <li style="margin-bottom: 10px;"><a href="app.php" style="color: #f5e6d3; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='#ffd700'" onmouseout="this.style.color='#f5e6d3'">My Library</a></li>
            </ul>
        </div>
        
        <!-- Contact Info -->
        <div style="flex: 1; min-width: 200px;">
            <h3 style="color: #ffd700; margin-bottom: 15px; font-size: 18px;">📍 Contact Us</h3>
            <p style="margin: 5px 0;">📍 Kandy, Sri Lanka</p>
            <p style="margin: 5px 0;">📞 +94 123 456 789</p>
            <p style="margin: 5px 0;">✉️ info@kandybooklibrary.com</p>
        </div>
        
        <!-- Opening Hours -->
        <div style="flex: 1; min-width: 150px;">
            <h3 style="color: #ffd700; margin-bottom: 15px; font-size: 18px;">🕒 Opening Hours</h3>
            <p style="margin: 5px 0;">Mon-Fri: 9:00 AM - 8:00 PM</p>
            <p style="margin: 5px 0;">Sat: 10:00 AM - 6:00 PM</p>
            <p style="margin: 5px 0;">Sun: 10:00 AM - 4:00 PM</p>
        </div>
    </div>
    
    <!-- Copyright -->
    <div style="
        text-align: center; 
        margin-top: 30px; 
        padding-top: 20px; 
        border-top: 1px solid rgba(245, 230, 211, 0.3);
        font-size: 14px;
    ">
        <p>&copy; <?php echo date('Y'); ?> Kandy Book Library. All rights reserved. 📚</p>
    </div>
</footer>

</body>
</html>