<?php get_header(); ?>

<main class="site-container site-main">

    <section class="error-page">

        <span class="error-code">404</span>

        <h2 class="error-title">
            Page not found.
        </h2>

        <p class="error-description">

            The page you are looking for may have been
            removed, renamed or does not exist.

        </p>

        <a class="hero-button"
           href="<?php echo esc_url(home_url('/')); ?>">

            Back to homepage &rarr;

        </a>

    </section>

</main>

<?php get_footer(); ?>