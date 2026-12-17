
<?php
get_header();
?>

<main class="site-main">

    <!-- HERO SECTION -->
    <section class="home-hero">

        <div class="hero-background"
             style="background-image: url('<?php echo esc_url(boho_soul_image('backgrounds', 'bg1.jpg')); ?>');">
        </div>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <span class="eyebrow">HANDMADE WITH LOVE</span>

            <h1>Welcome to BOHO SOUL</h1>

            <p>
                Discover unique handmade creations, thoughtfully crafted
                to bring warmth, beauty and a personal touch to your everyday life.
            </p>

            <a class="button button-primary"
               href="<?php echo esc_url(boho_soul_page_url('shop')); ?>">
                Discover Collections
            </a>
        </div>

        <div class="hero-bottom-label">
            UNIQUE HANDMADE CREATIONS
        </div>

    </section>


    <!-- WELCOME SECTION -->
    <section class="welcome-section">

        <span class="section-eyebrow">A LITTLE ABOUT US</span>

        <h2>Made by Hand, Made with Love</h2>

        <p>
            At BOHO SOUL, every piece tells a story.
            We celebrate the beauty of handmade creations,
            combining creativity, care and timeless details
            to make every item special.
        </p>

    </section>


    <!-- COLLECTIONS SECTION -->
    <section class="collections-section" id="collections">

        <div class="section-heading">

            <div>
                <span class="section-eyebrow">EXPLORE OUR WORLD</span>
                <h2>Our Collections</h2>
            </div>

            <a class="text-link"
               href="<?php echo esc_url(boho_soul_page_url('shop')); ?>">
                VIEW ALL COLLECTIONS →
            </a>

        </div>


        <div class="collections-grid">

            <!-- BAGS -->
            <a class="collection-card"
               href="<?php echo esc_url(boho_soul_page_url('bags')); ?>">

                <img
                    src="<?php echo esc_url(boho_soul_image('bags', 'bag1.jpg')); ?>"
                    alt="Handmade Macrame Bags">

                <span class="collection-number">01</span>

                <div class="collection-card-caption">
                    <h3>Bags</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <!-- ACCESSORIES -->
            <a class="collection-card"
               href="<?php echo esc_url(boho_soul_page_url('accessories')); ?>">

                <img
                    src="<?php echo esc_url(boho_soul_image('accessories', 'Macrame Earrings.jpg')); ?>"
                    alt="Handmade Accessories">

                <span class="collection-number">02</span>

                <div class="collection-card-caption">
                    <h3>Accessories</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <!-- SHAWLS -->
            <a class="collection-card"
               href="<?php echo esc_url(boho_soul_page_url('shawls')); ?>">

                <img
                    src="<?php echo esc_url(boho_soul_image('shawls', 'shawl1.jpg')); ?>"
                    alt="Handmade Shawls">

                <span class="collection-number">03</span>

                <div class="collection-card-caption">
                    <h3>Shawls</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <!-- HOME DECOR -->
            <a class="collection-card"
               href="<?php echo esc_url(boho_soul_page_url('home-decor')); ?>">

                <img
                    src="<?php echo esc_url(boho_soul_image('home-decor', 'Bell Macrame Wall.jpg')); ?>"
                    alt="Macrame Home Decor">

                <span class="collection-number">04</span>

                <div class="collection-card-caption">
                    <h3>Home Decor</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <!-- PLANT HANGERS -->
            <a class="collection-card"
               href="<?php echo esc_url(boho_soul_page_url('plant-hangers')); ?>">

                <img
                    src="<?php echo esc_url(boho_soul_image('plant-hangers', 'plant1.jpg')); ?>"
                    alt="Macrame Plant Hangers">

                <span class="collection-number">05</span>

                <div class="collection-card-caption">
                    <h3>Plant Hangers</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>

        </div>

    </section>


    <!-- OUR STORY BANNER -->
    <section class="home-story-banner"
        style="background-image: url('<?php echo esc_url(boho_soul_image('backgrounds', 'bg2.jpg')); ?>');">

        <div class="home-story-content">

            <span class="section-eyebrow">THE BOHO SOUL STORY</span>

            <h2>Every Knot Has a Story</h2>

            <p>
                Inspired by creativity and the beauty of handmade art,
                we create pieces that bring a little warmth and soul
                into your world.
            </p>

            <a class="button button-light"
               href="<?php echo esc_url(boho_soul_page_url('our-story')); ?>">
                Discover Our Story
            </a>

        </div>

    </section>

</main>

<?php get_footer(); ?>


