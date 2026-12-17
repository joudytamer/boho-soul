
<?php
/**
 * BOHO SOUL WordPress Theme
 * Main Theme Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

/* -------------------------------------------------
   1. THEME SETUP
------------------------------------------------- */

function boho_soul_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(array(
        'primary' => 'Main Navigation'
    ));

}
add_action('after_setup_theme', 'boho_soul_setup');


/* -------------------------------------------------
   2. PAGE URL HELPER
------------------------------------------------- */

function boho_soul_page_url($slug) {

    $page = get_page_by_path($slug, OBJECT, 'page');

    if ($page && $page->post_status === 'publish') {
        return get_permalink($page->ID);
    }

    return home_url('/' . trim($slug, '/') . '/');
}


/* -------------------------------------------------
   3. LOAD CSS AND JAVASCRIPT
------------------------------------------------- */

function boho_soul_assets() {

    $style_file = get_stylesheet_directory() . '/style.css';
    $script_file = get_template_directory() . '/script.js';

    $style_version = file_exists($style_file)
        ? filemtime($style_file)
        : '1.0.2';

    $script_version = file_exists($script_file)
        ? filemtime($script_file)
        : '1.0.2';

    wp_enqueue_style(
        'boho-soul-style',
        get_stylesheet_uri(),
        array(),
        $style_version
    );

    wp_enqueue_script(
        'boho-soul-script',
        get_template_directory_uri() . '/script.js',
        array(),
        $script_version,
        true
    );

    wp_localize_script('boho-soul-script', 'bohoSettings', array(
        'homeUrl'     => home_url('/'),
        'shopUrl'     => boho_soul_page_url('shop'),
        'cartUrl'     => boho_soul_page_url('cart'),
        'checkoutUrl' => boho_soul_page_url('checkout'),
        'whatsapp'    => '201201225087',
        'currency'    => 'EGP'
    ));

}
add_action('wp_enqueue_scripts', 'boho_soul_assets');


/* -------------------------------------------------
   4. IMAGE URL HELPER
------------------------------------------------- */

function boho_soul_image($folder, $filename) {

    return get_template_directory_uri()
        . '/assets/images/'
        . $folder . '/'
        . $filename;

}


/* -------------------------------------------------
   5. PRODUCT CATALOG
------------------------------------------------- */

function boho_soul_products() {

    $products = array();

    $categories = array(

        'bags' => array(
            'name' => 'Bags',
            'folder' => 'bags',
            'items' => array(
                array('bag1.jpg', 'Handmade Bag 01', 850),
                array('bag2.jpg', 'Handmade Bag 02', 950),
                array('bag3.jpg', 'Handmade Bag 03', 1100),
                array('bag4.jpg', 'Handmade Bag 04', 1200),
                array('bag5.jpg', 'Handmade Bag 05', 1350),
                array('bag6.jpg', 'Handmade Bag 06', 1450),
                array('bag7.jpg', 'Handmade Bag 07', 1600),
                array('bag8.jpg', 'Handmade Bag 08', 1750)
            )
        ),

        'accessories' => array(
            'name' => 'Accessories',
            'folder' => 'accessories',
            'items' => array(
                array('Fashion Watch.jpg', 'Fashion Watch', 250),
                array('Hair Clip.jpg', 'Hair Clip', 300),
                array('Handmade Macrame Curtain Holder.jpg', 'Handmade Macrame Curtain Holder', 350),
                array('Macrame Bookmarks.jpg', 'Macrame Bookmarks', 400),
                array('Macrame Earrings.jpg', 'Macrame Earrings', 450),
                array('Macrame Phone Lanyard.jpg', 'Macrame Phone Lanyard', 500),
                array('Toilet Paper Holder.jpg', 'Toilet Paper Holder', 550),
                array('Wristlet Keychain.jpg', 'Wristlet Keychain', 650)
            )
        ),

        'shawls' => array(
            'name' => 'Shawls',
            'folder' => 'shawls',
            'items' => array(
                array('shawl1.jpg', 'Handmade Shawl 01', 1100),
                array('shawl2.jpg', 'Handmade Shawl 02', 1250),
                array('shawl3.jpg', 'Handmade Shawl 03', 1350),
                array('shawl4.jpg', 'Handmade Shawl 04', 1500),
                array('shawl5.jpg', 'Handmade Shawl 05', 1650),
                array('shawl6.jpg', 'Handmade Shawl 06', 1800)
            )
        ),

        'home-decor' => array(
            'name' => 'Home Decor',
            'folder' => 'home-decor',
            'items' => array(
                array('Bell Macrame Wall.jpg', 'Bell Macrame Wall', 650),
                array('Half-Moon.jpg', 'Half-Moon', 750),
                array('Jute Rope & Wood Organic Wall Mirror.jpg', 'Jute Rope & Wood Organic Wall Mirror', 850),
                array('Leaf Wall Hanging on Driftwood.jpg', 'Leaf Wall Hanging on Driftwood', 950),
                array('Modern Macrame Wall Hanging.jpg', 'Modern Macrame Wall Hanging', 1100),
                array('Mother-of-Pearl Wall.jpg', 'Mother-of-Pearl Wall', 1250),
                array('Seagrass Wall Basket Decor.jpg', 'Seagrass Wall Basket Decor', 1450),
                array('Swag Pendant.jpg', 'Swag Pendant', 1700)
            )
        ),

        'plant-hangers' => array(
            'name' => 'Plant Hangers',
            'folder' => 'plant-hangers',
            'items' => array(
                array('plant1.jpg', 'Plant Hanger 01', 450),
                array('plant2.jpg', 'Plant Hanger 02', 550),
                array('plant3.jpg', 'Plant Hanger 03', 650),
                array('plant4.jpg', 'Plant Hanger 04', 750),
                array('plant5.jpg', 'Plant Hanger 05', 850),
                array('plant6.jpg', 'Plant Hanger 06', 950)
            )
        )

    );

    foreach ($categories as $slug => $category) {

        foreach ($category['items'] as $index => $item) {

            $products[] = array(
                'id' => $slug . '-' . ($index + 1),
                'name' => $item[1],
                'price' => $item[2],
                'image' => boho_soul_image($category['folder'], $item[0]),
                'category' => $slug,
                'category_name' => $category['name'],
                'description' => 'A beautiful handmade creation, carefully crafted with love and attention to detail.'
            );

        }

    }

    return $products;

}


/* -------------------------------------------------
   6. GET PRODUCTS BY CATEGORY
------------------------------------------------- */

function boho_soul_get_products($category = '') {

    $all_products = boho_soul_products();

    if (empty($category) || $category === 'shop') {
        return $all_products;
    }

    return array_values(array_filter($all_products, function($product) use ($category) {

        return $product['category'] === $category;

    }));

}


/* -------------------------------------------------
   7. GET ONE PRODUCT
------------------------------------------------- */

function boho_soul_get_product($product_id) {

    foreach (boho_soul_products() as $product) {

        if ($product['id'] === $product_id) {
            return $product;
        }

    }

    return false;

}


/* -------------------------------------------------
   8. AUTOMATIC STORE PAGES
------------------------------------------------- */

function boho_soul_create_pages() {

    $pages = array(
        'Home'         => 'home',
        'Shop'         => 'shop',
        'Bags'         => 'bags',
        'Accessories'  => 'accessories',
        'Shawls'       => 'shawls',
        'Home Decor'   => 'home-decor',
        'Plant Hangers'=> 'plant-hangers',
        'Our Story'    => 'our-story',
        'Contact'      => 'contact',
        'Cart'         => 'cart',
        'Checkout'     => 'checkout'
    );

    foreach ($pages as $title => $slug) {

        $existing = get_page_by_path($slug, OBJECT, 'page');

        if (!$existing) {

            wp_insert_post(array(
                'post_title'  => $title,
                'post_name'   => $slug,
                'post_status' => 'publish',
                'post_type'   => 'page'
            ));

        } elseif ($existing->post_status !== 'publish') {

            wp_update_post(array(
                'ID'          => $existing->ID,
                'post_status' => 'publish'
            ));

        }

    }

    // Set Home as the WordPress front page.
    $home_page = get_page_by_path('home', OBJECT, 'page');

    if ($home_page) {

        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_page->ID);

    }

    // Refresh WordPress page links.
    flush_rewrite_rules(false);

    // Mark this setup version as completed.
    update_option('boho_soul_pages_version', '1.2');

}


/* -------------------------------------------------
   9. CHECK AND CREATE PAGES
------------------------------------------------- */

function boho_soul_maybe_create_pages() {

    $version = get_option('boho_soul_pages_version');

    if ($version !== '1.2') {

        boho_soul_create_pages();

    }

}
add_action('init', 'boho_soul_maybe_create_pages', 20);


/* -------------------------------------------------
   10. HIDE WORDPRESS ADMIN BAR
------------------------------------------------- */

add_filter('show_admin_bar', '__return_false');
