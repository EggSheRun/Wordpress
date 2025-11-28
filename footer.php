<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" />
    <title>Document</title>
</head>
<body>
<section class="footer">
        <div class="box-container">
            <div class="box">
                <h3>Our Branches</h3>
                <a href="#"><i class="fas fa-arrow-right"></i> Manila</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Cebu</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Davao</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Baguio</a>
            </div>

            <div class="box">
                <h3>Quick Links</h3>
                <a href="<?php echo esc_url(home_url('/#home')); ?>"><i class="fas fa-arrow-right"></i> Home</a>
                <a href="<?php echo esc_url(home_url('/#about')); ?>"><i class="fas fa-arrow-right"></i> About</a>
                <a href="<?php echo esc_url(home_url('/#menu')); ?>"><i class="fas fa-arrow-right"></i> Menu</a>
                <a href="<?php echo esc_url(home_url('/#review')); ?>"><i class="fas fa-arrow-right"></i> Review</a>
                <a href="<?php echo esc_url(home_url('/#book')); ?>"><i class="fas fa-arrow-right"></i> Book</a>
                <a href="<?php echo esc_url(home_url('/shop')); ?>"><i class="fas fa-arrow-right"></i> Shop</a>
            </div>

            <div class="box">
                <h3>Contact Info</h3>
                <a href="#"><i class="fas fa-phone"></i> +123-456-7890</a>
                <a href="#"><i class="fas fa-phone"></i> +111-222-3333</a>
                <a href="#"><i class="fas fa-envelope"></i> coffee@example.com</a>
                <a href="#"><i class="fas fa-envelope"></i> contact@coffee.net</a>
                <a href="#"><i class="fas fa-map"></i> Kabacan, Philippines</a>
            </div>

            <div class="box">
                <h3>Follow Us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
                <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i> Linkedin</a>
            </div>
        </div>

        <div class="credit">
            Created by <span>Your Name Here</span> | All Rights Reserved
        </div>
    </section>
    <?php wp_footer(); ?>
</body>
</html>