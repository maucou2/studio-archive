<?php get_header(); ?>

<main id="main-content" class="site-container site-main" tabindex="-1">

    <section class="error-page sa-cta">

        <span class="error-code">404</span>

        <h2 class="error-title sa-cta__title">
            Page not found.
        </h2>

        <p class="error-description sa-cta__description">

            The page you are looking for may have been
            removed, renamed or does not exist.

        </p>

        <a class="sa-button sa-button--primary sa-cta__action"
           href="<?php echo esc_url(home_url('/')); ?>">

            Back to homepage &rarr;

        </a>

    </section>

</main>

<?php get_footer(); ?>