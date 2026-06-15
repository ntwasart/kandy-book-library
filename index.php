<?php
include 'include/header.php';
include 'include/navbar.php';
include_once 'include/config.php';
?>

<main>
    <!-- index hero.php -->
    <?php
    $hero_title = "Kandy Book Library";
    $hero_subtitle = "Your Sweet Home for Reading Books";
    $hero_image = "assets/images/hero-background.jpg";
    $hero_button_text = "Get Started";
    $hero_button_link = "login.php";
    include 'include/hero.php';
    ?>
    
    <!-- Optional: Add a featured books section -->
    <section style="padding: 60px 20px; text-align: center;">
        <h2 style="color: #2c1810; font-size: 36px; margin-bottom: 20px;">📚 Featured Books</h2>
        <p style="color: #4a2c1a; font-size: 18px;">Discover our most popular reads this month</p>
        <!-- Add your book cards here -->
    </section>
</main>

<?php
include 'include/footer.php';
?>