<?php 
/**
 * The main template file or Front Page template.
 * Displays all hardcoded sections of the theme.
 * * @package Coffee_Shop_Theme
 */

get_header();
?>

<section class="home" id="home">
    <div class="row">
        <div class="content">
            <h3>Fresh coffee in the morning</h3>
            <a href="#menu" class="btn">Buy one now</a>
        </div>
        
        <div class="image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/main-home-img.png" class="main-home-image" alt="Main Coffee Image">
        </div>
    </div>

    <div class="image-slider">
        <img src="<?php echo get_template_directory_uri(); ?>/image/home-img-1.png" alt="Coffee 1">
        <img src="<?php echo get_template_directory_uri(); ?>/image/home-img-2.png" alt="Coffee 2">
        <img src="<?php echo get_template_directory_uri(); ?>/image/home-img-3.png" alt="Coffee 3">
    </div>
</section>

<section class="about" id="about">
    <h1 class="heading"><span>about</span> us</h1>
    <div class="row">
        <div class="image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/about-img.png" alt="About Us">
        </div>

        <div class="content">
            <h3 class="title">What makes our coffee special?</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laborum eaque debitis est, porro mollitia ab velit, quos optio fuga et voluptatem atque error. Quas, natus?</p>
            <a href="#" class="btn">Read More</a>
            <div class="icons-container">
                <div class="icons">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/about-icon-1.png" alt="Quality Beans">
                    <h3>Quality Beans</h3>
                </div>
                <div class="icons">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/about-icon-2.png" alt="Fresh Beans">
                    <h3>Fresh Beans</h3>
                </div>
                <div class="icons">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/about-icon-3.png" alt="Free Coffee">
                    <h3>Free Coffee</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="menu" id="menu">
    <h1 class="heading">our <span>menu</span></h1>
    <div class="box-container">
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-1.png" alt="Menu Item 1">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$18.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-2.png" alt="Menu Item 2">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$21.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-3.png" alt="Menu Item 3">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$15.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-4.png" alt="Menu Item 4">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$19.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-5.png" alt="Menu Item 5">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$12.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
        <div class="box">
            <img src="<?php echo get_template_directory_uri(); ?>/image/menu-6.png" alt="Menu Item 6">
            <div class="content">
                <h3>Fresh and Tasty</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis, velit?</p>
                <span>$24.99</span>
                <a href="#" class="btn">Add to Cart</a>
            </div>
        </div>
        
    </div>
</section>

<section class="review" id="review">
    <h1 class="heading">customer <span>review</span></h1>
    <div class="swiper review-slider">
        <div class="swiper-wrapper">
            
            <div class="swiper-slide box">
                <i class="fas fa-quote-left"></i>
                <i class="fas fa-quote-right"></i>
                <img src="<?php echo get_template_directory_uri(); ?>/image/pic-1.png" alt="Reviewer 1">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, iusto? Ut, eaque sint.</p>
                <h3>John Doe</h3>
                <span>Satisfied Customer</span>
            </div>
            
            <div class="swiper-slide box">
                <i class="fas fa-quote-left"></i>
                <i class="fas fa-quote-right"></i>
                <img src="<?php echo get_template_directory_uri(); ?>/image/pic-2.png" alt="Reviewer 2">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, iusto? Ut, eaque sint.</p>
                <h3>Jane Smith</h3>
                <span>Satisfied Customer</span>
            </div>

            <div class="swiper-slide box">
                <i class="fas fa-quote-left"></i>
                <i class="fas fa-quote-right"></i>
                <img src="<?php echo get_template_directory_uri(); ?>/image/pic-3.png" alt="Reviewer 3">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, iusto? Ut, eaque sint.</p>
                <h3>David Lee</h3>
                <span>Satisfied Customer</span>
            </div>

        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="book" id="book">
    <h1 class="heading"><span>book</span> a table</h1>
    <form action="" method="post">
        <input type="text" placeholder="Your Name" class="box" name="user_name" required>
        <input type="email" placeholder="Your Email" class="box" name="user_email" required>
        <input type="number" placeholder="Your Number" class="box" name="user_number">
        <textarea name="user_message" placeholder="Your Message" class="box" cols="30" rows="10"></textarea>
        <input type="submit" value="Send Message" class="btn">
    </form>
</section>

<?php 
// Call the footer template file
get_footer(); 
?>