<!-- hero.php -->
<section class="hero" style="
    background-image: linear-gradient(rgba(44, 24, 16, 0.7), rgba(44, 24, 16, 0.8)), url('<?php echo $hero_image; ?>'); 
    background-size: cover; 
    background-position: center;
    height: 120vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    position: relative;
">
    <div class="hero-content" style="
        text-align: center; 
        color: #f5e6d3; 
        max-width: 800px; 
        padding: 20px;
        animation: fadeInUp 1s ease;
    ">
        <h1 style="
            font-size: 56px; 
            margin-bottom: 20px; 
            font-family: 'Georgia', serif;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            color: #ffd700;
        "><?php echo $hero_title; ?></h1>
        
        <p style="
            font-size: 24px; 
            margin-bottom: 30px; 
            font-family: 'Georgia', serif;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        "><?php echo $hero_subtitle; ?></p>
        
        <?php if (isset($hero_button_text)): ?>
            <a href="<?php echo $hero_button_link; ?>" style="
                display: inline-block; 
                padding: 15px 40px; 
                background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
                color: #2c1810; 
                text-decoration: none; 
                border-radius: 50px; 
                font-weight: bold;
                font-size: 18px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            " onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.3)';" 
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.2)';">
                <?php echo $hero_button_text; ?> → 
            </a>
        <?php endif; ?>
    </div>
</section>

<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>