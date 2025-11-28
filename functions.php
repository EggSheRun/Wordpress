<?php
/**
 * Template Name: Custom Shop Template
 * This file is loaded via a custom rewrite rule in functions.php
 */
get_header();
?>

<section class="shop-page-container">
    
    <div class="sidebar">
        <h3>Coffee Categories</h3>
        <ul>
            <li class="active"><a href="#category-1">Espresso Blends</a></li>
            <li><a href="#category-2">Single Origin Roasts</a></li>
            <li><a href="#category-3">Decaf Options</a></li>
            <li><a href="#category-4">Flavored Coffees</a></li>
            <li><a href="#category-5">Cold Brew Concentrates</a></li>
        </ul>
        
        <h3 style="margin-top: 30px;">Filter by Brand</h3>
        <ul>
            <li><a href="#">Brand Alpha Roasters</a></li>
            <li><a href="#">Brand Beta Blends</a></li>
            <li><a href="#">Brand Gamma Grounds</a></li>
            <li><a href="#">Brand Delta Beans</a></li>
            <li><a href="#">Brand Epsilon Estates</a></li>
        </ul>
    </div>
    
    <div class="main-products">
        <h1 class="heading" style="text-align: left; margin-bottom: 40px;">
            Shop Our <span>Premium Coffee Collection</span>
        </h1>

        <div class="shop-search-box">
            <input type="text" id="product-search-input" placeholder="Search for a coffee name or brand...">
            <i class="fas fa-search"></i>
        </div>
        <br>
        <h2 id="category-1" style="font-size: 2rem; border-left: 5px solid #E67E22; padding-left: 15px; margin-bottom: 20px;">Espresso Blends</h2>
        <div class="product-grid">
            <?php 
            $espresso_names = ["Dark Knight Blend", "Morning Rush Espresso", "Velvet Steam Blend", "Golden Hour Roast", "The Maverick Shot", "City Roaster Mix", "Midnight Oil Blend", "Primo Italian Roast", "Apex Espresso", "Sunrise Decadence"];
            foreach ($espresso_names as $index => $name): 
            ?>
                <div class="product-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/menu-<?php echo (($index + 1) % 6) + 1; ?>.png" alt="Product <?php echo $index + 1; ?>">
                    <h4><?php echo $name; ?></h4>
                    <span class="brand">Brand Alpha Roasters</span>
                    <span class="price">$19.99</span>
                    <a href="#" class="btn">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <br><br>
        
        <h2 id="category-2" style="font-size: 2rem; border-left: 5px solid #E67E22; padding-left: 15px; margin-bottom: 20px;">Single Origin Roasts</h2>
        <div class="product-grid">
            <?php 
            $single_origin_names = ["Ethiopian Yirgacheffe", "Colombian Supremo Reserve", "Guatemalan Antigua Estate", "Sumatra Mandheling Bold", "Peruvian Andes Gold", "Kenyan AA Select", "Nicaraguan Finca Mix", "Brazil Cerrado Sweet", "Honduras Marcala", "Costa Rican Tarrazu"];
            foreach ($single_origin_names as $index => $name): 
            ?>
                <div class="product-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/menu-<?php echo (($index + 1) % 6) + 1; ?>.png" alt="Product <?php echo $index + 11; ?>">
                    <h4><?php echo $name; ?></h4>
                    <span class="brand">Brand Beta Blends</span>
                    <span class="price">$24.99</span>
                    <a href="#" class="btn">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <br><br>

        <h2 id="category-3" style="font-size: 2rem; border-left: 5px solid #E67E22; padding-left: 15px; margin-bottom: 20px;">Decaf Options</h2>
        <div class="product-grid">
            <?php 
            $decaf_names = ["Moonlight Decaf", "Swiss Water Process", "Late Night Brew", "Decaf Mountain", "Pillow Talk Roast", "No Jitters Blend", "Pure Calm Decaf", "Mellow Dusk Blend", "Subtle Snooze", "Decaf Explorer"];
            foreach ($decaf_names as $index => $name): 
            ?>
                <div class="product-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/menu-<?php echo (($index + 1) % 6) + 1; ?>.png" alt="Product <?php echo $index + 21; ?>">
                    <h4><?php echo $name; ?></h4>
                    <span class="brand">Brand Gamma Grounds</span>
                    <span class="price">$18.50</span>
                    <a href="#" class="btn">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <br><br>

        <h2 id="category-4" style="font-size: 2rem; border-left: 5px solid #E67E22; padding-left: 15px; margin-bottom: 20px;">Flavored Coffees</h2>
        <div class="product-grid">
            <?php 
            $flavored_names = ["Caramel Kiss", "Hazelnut Dream", "Vanilla Bean Cream", "Cinnamon Spice Swirl", "Chocolate Cherry", "Pumpkin Patch Latte", "Irish Cream Liqueur", "Maple Pecan Twist", "Coconut Delight", "Almond Biscotti"];
            foreach ($flavored_names as $index => $name): 
            ?>
                <div class="product-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/menu-<?php echo (($index + 1) % 6) + 1; ?>.png" alt="Product <?php echo $index + 31; ?>">
                    <h4><?php echo $name; ?></h4>
                    <span class="brand">Brand Delta Beans</span>
                    <span class="price">$21.00</span>
                    <a href="#" class="btn">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>

        <br><br>

        <h2 id="category-5" style="font-size: 2rem; border-left: 5px solid #E67E22; padding-left: 15px; margin-bottom: 20px;">Cold Brew Concentrates</h2>
        <div class="product-grid">
            <?php 
            $cold_brew_names = ["The Classic Concentrate", "Dark Roast Cold Press", "Smooth Vanilla CB", "Spiced Winter Brew", "Summer Citrus CB", "Extra Bold Concentrate", "Midnight Steeper", "Velvet Ready-to-Pour", "Iced Coffee Base", "The Traveler's Cold Brew"];
            foreach ($cold_brew_names as $index => $name): 
            ?>
                <div class="product-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/menu-<?php echo (($index + 1) % 6) + 1; ?>.png" alt="Product <?php echo $index + 41; ?>">
                    <h4><?php echo $name; ?></h4>
                    <span class="brand">Brand Epsilon Estates</span>
                    <span class="price">$28.99</span>
                    <a href="#" class="btn">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>

<?php get_footer(); ?>