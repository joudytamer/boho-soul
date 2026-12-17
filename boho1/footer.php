
<?php
$footer_links = array(
    'Home'         => home_url('/'),
    'Shop'         => boho_soul_page_url('shop'),
    'Bags'         => boho_soul_page_url('bags'),
    'Accessories'  => boho_soul_page_url('accessories'),
    'Shawls'       => boho_soul_page_url('shawls'),
    'Home Decor'   => boho_soul_page_url('home-decor'),
    'Plant Hangers'=> boho_soul_page_url('plant-hangers'),
    'Our Story'    => boho_soul_page_url('our-story'),
    'Contact'      => boho_soul_page_url('contact'),
    'Cart'         => boho_soul_page_url('cart')
);
?>

<footer class="site-footer">

    <div class="footer-content">

        <div class="footer-brand">
            <h2>BOHO SOUL</h2>
            <p>Handmade with love, created for you.</p>
        </div>

        <div class="footer-navigation">
            <h3>Explore</h3>

            <ul>
                <?php foreach ($footer_links as $label => $url) : ?>
                    <li>
                        <a href="<?php echo esc_url($url); ?>">
                            <?php echo esc_html($label); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-contact">
            <h3>Get In Touch</h3>
            <p>Have a question or a custom order?</p>
            <a href="https://wa.me/201201225087" target="_blank" rel="noopener">
                Contact Us on WhatsApp
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© <?php echo esc_html(date('Y')); ?> BOHO SOUL. All Rights Reserved.</p>
    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
