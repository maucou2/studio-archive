<?php get_header(); ?>

<main class="site-container site-main">

    <?php get_template_part('template-parts/hero'); ?>

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <section class="home-introduction">

                <?php the_content(); ?>

            </section>

        <?php endwhile; ?>

    <?php endif; ?>

</main>

<?php get_footer(); ?>