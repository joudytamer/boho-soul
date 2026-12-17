
<?php get_header(); ?>

<?php
$slug = get_post_field('post_name', get_queried_object_id());

$categories = [
    'bags' => [
        'title' => 'Handmade Bags',
        'subtitle' => 'Unique handmade bags, crafted with care.',
        'category' => 'bags'
    ],
    'accessories' => [
        'title' => 'Handmade Accessories',
        'subtitle' => 'Little details that make every look special.',
        'category' => 'accessories'
    ],
    'shawls' => [
        'title' => 'Handmade Shawls',
        'subtitle' => 'Soft textures and timeless handmade beauty.',
        'category' => 'shawls'
    ],
    'home-decor' => [
        'title' => 'Home Decor',
        'subtitle' => 'Handcrafted details to make your space feel like home.',
        'category' => 'home-decor'
    ],
    'plant-hangers' => [
        'title' => 'Plant Hangers',
        'subtitle' => 'Bring a natural handmade touch to your favorite corners.',
        'category' => 'plant-hangers'
    ]
];

function boho_page_render_products($products) {
    if (empty($products)) {
        echo '<p class="empty-message">No products available in this collection yet.</p>';
        return;
    }

    echo '<div class="products-grid">';

    foreach ($products as $product) {
        ?>
        <article class="product-card">

            <a class="product-image-link"
               href="<?php echo esc_url(add_query_arg('product', $product['id'], home_url('/product/'))); ?>">

                <div class="product-image-wrap">
                    <img
                        src="<?php echo esc_url($product['image']); ?>"
                        alt="<?php echo esc_attr($product['name']); ?>"
                        loading="lazy">
                </div>

            </a>

            <div class="product-card-info">

                <h3><?php echo esc_html($product['name']); ?></h3>

                <p class="product-price">
                    <?php echo esc_html(number_format((float) $product['price'])); ?> EGP
                </p>

                <button
                    class="add-to-cart"
                    type="button"
                    data-product-id="<?php echo esc_attr($product['id']); ?>"
                    data-product-name="<?php echo esc_attr($product['name']); ?>"
                    data-product-price="<?php echo esc_attr($product['price']); ?>"
                    data-product-image="<?php echo esc_url($product['image']); ?>">

                    ADD TO CART

                </button>

            </div>

        </article>
        <?php
    }

    echo '</div>';
}
?>


<?php if (isset($categories[$slug])) : ?>

    <?php $category = $categories[$slug]; ?>

    <section class="collection-page">

        <div class="collection-page-heading">

            <span class="section-eyebrow">BOHO SOUL COLLECTION</span>

            <h1><?php echo esc_html($category['title']); ?></h1>

            <p><?php echo esc_html($category['subtitle']); ?></p>

        </div>

        <div class="collection-page-content">

            <?php
            $products = boho_soul_get_products($category['category']);
            boho_page_render_products($products);
            ?>

        </div>

    </section>


<?php elseif ($slug === 'shop') : ?>

    <section class="collection-page">

        <div class="collection-page-heading">

            <span class="section-eyebrow">THE BOHO SOUL EDIT</span>

            <h1>Shop All</h1>

            <p>Explore all our handmade collections in one place.</p>

        </div>

        <div class="collection-page-content">

            <?php boho_page_render_products(boho_soul_get_products()); ?>

        </div>

    </section>


<?php elseif ($slug === 'our-story') : ?>

    <section class="simple-page">

        <span class="section-eyebrow">GET TO KNOW US</span>

        <h1>Our Story</h1>

        <div class="simple-page-image">

            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/backgrounds/bg3.jpg'); ?>"
                alt="BOHO SOUL handmade story">

        </div>

        <p>
            BOHO SOUL celebrates the beauty of handmade creations.
            Every piece is made with care, creativity and love,
            bringing a unique touch to everyday life.
        </p>

    </section>


<?php elseif ($slug === 'contact') : ?>

    <section class="simple-page contact-page">

        <span class="section-eyebrow">WE WOULD LOVE TO HEAR FROM YOU</span>

        <h1>Contact Us</h1>

        <p>
            Have a question about a product or an order?
            Get in touch with us on WhatsApp.
        </p>

        <a
            class="button button-primary"
            href="https://wa.me/201201225087"
            target="_blank"
            rel="noopener">

            CHAT WITH US ON WHATSAPP

        </a>

    </section>


<?php elseif ($slug === 'cart') : ?>

    <section class="simple-page cart-page">

        <span class="section-eyebrow">YOUR SELECTED PIECES</span>

        <h1>Your Cart</h1>

        <div id="cart-page-content"></div>

        <a
            class="button button-primary"
            href="<?php echo esc_url(boho_soul_page_url('checkout')); ?>">

            PROCEED TO CHECKOUT

        </a>

        <a
            class="continue-shopping"
            href="<?php echo esc_url(boho_soul_page_url('shop')); ?>">

            Continue Shopping

        </a>

    </section>


<?php elseif ($slug === 'checkout') : ?>

    <section class="simple-page checkout-page">

        <span class="section-eyebrow">ALMOST YOURS</span>

        <h1>Checkout</h1>

        <p>
            Fill in your details and continue your order through WhatsApp.
        </p>

        <form id="boho-checkout-form" class="checkout-form">

            <label for="customer-name">Full Name</label>

            <input
                type="text"
                id="customer-name"
                name="name"
                required>


            <label for="customer-phone">Phone Number</label>

            <input
                type="tel"
                id="customer-phone"
                name="phone"
                required>


            <label for="customer-address">Delivery Address</label>

            <textarea
                id="customer-address"
                name="address"
                rows="3"
                required></textarea>


            <label for="customer-notes">Order Notes (Optional)</label>

            <textarea
                id="customer-notes"
                name="notes"
                rows="3"></textarea>


            <div id="checkout-order-summary"></div>


            <button class="button button-primary" type="submit">

                SEND ORDER VIA WHATSAPP

            </button>

        </form>

    </section>


<?php else : ?>

    <section class="simple-page">

        <span class="section-eyebrow">BOHO SOUL</span>

        <h1><?php the_title(); ?></h1>

        <div class="page-content">

            <?php
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
            ?>

        </div>

    </section>

<?php endif; ?>


<?php get_footer(); ?>

