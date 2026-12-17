
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
function boho_header_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page->ID) : home_url('/' . $slug . '/');
}
?>

<header class="site-header">
    <div class="header-inner">

        <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="logo-name">BOHO SOUL</span>
            <span class="logo-tagline">HANDMADE WITH LOVE</span>
        </a>

        <button class="mobile-menu-toggle" type="button"
                aria-label="Open navigation menu"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-navigation" aria-label="Main navigation">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="<?php echo esc_url(boho_header_page_url('shop')); ?>">Shop</a>
            <a href="<?php echo esc_url(boho_header_page_url('bags')); ?>">Bags</a>
            <a href="<?php echo esc_url(boho_header_page_url('accessories')); ?>">Accessories</a>
            <a href="<?php echo esc_url(boho_header_page_url('shawls')); ?>">Shawls</a>
            <a href="<?php echo esc_url(boho_header_page_url('home-decor')); ?>">Home Decor</a>
            <a href="<?php echo esc_url(boho_header_page_url('plant-hangers')); ?>">Plant Hangers</a>
            <a href="<?php echo esc_url(boho_header_page_url('our-story')); ?>">Our Story</a>
            <a href="<?php echo esc_url(boho_header_page_url('contact')); ?>">Contact</a>
        </nav>

        <div class="header-actions">
            <a class="cart-link" href="<?php echo esc_url(boho_header_page_url('cart')); ?>">
                <span class="cart-icon" aria-hidden="true">♡</span>
                <span>Cart</span>
                <span class="cart-count" id="header-cart-count">0</span>
            </a>
        </div>

    </div>
</header>

<main class="site-main">
