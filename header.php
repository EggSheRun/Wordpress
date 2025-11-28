<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right');
                bloginfo('name'); ?></title>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <header class="header">
        <div id="menu-btn" class="fas fa-bars"></div>

        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">☕ coffee</a>

        <nav class="navbar">
            <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a>
            <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
            <a href="<?php echo esc_url(home_url('/#menu')); ?>">Menu</a>
            <a href="<?php echo esc_url(home_url('/#review')); ?>">Review</a>
            <a href="<?php echo esc_url(home_url('/#book')); ?>">Book</a>
            
            <a href="<?php echo esc_url(home_url('/#me')); ?>">Me</a>
        </nav>

        <div class="header-actions" style="display: flex; align-items: center; gap: 20px;">
            
            <div id="cart-wrapper" class="cart-wrapper" style="position: relative; cursor: pointer; color: var(--main-color); font-size: 2.2rem;">
                
                <i class="fas fa-shopping-cart"></i> 
                
                <span class="cart-icon-counter" style="
                    /* Inline styles for quick visual placement */
                    background: red; 
                    color: white; 
                    border-radius: 50%; 
                    padding: 2px 7px; 
                    font-size: 0.8rem;
                    position: absolute;
                    top: -10px;
                    right: -10px;
                    display: inline-block;
                    line-height: 1;
                ">0</span>
                
                <div id="cart-dropdown" class="cart-dropdown-menu" style="display: none;">
                    <h3>Your Cart</h3>
                    <div id="cart-items-list">
                        <p>Your cart is empty.</p>
                    </div>
                    <p class="cart-total-line">Total: $<span id="cart-total-amount">0.00</span></p>
                    <a href="#" class="btn" style="width: 100%; text-align: center;">Checkout</a>
                </div>
                
            </div>
            
            <a href="#" class="btn">Book a Table</a>
        </div>
        
    </header>