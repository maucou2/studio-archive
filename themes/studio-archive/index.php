<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <main class="site-container">

        <h1 class="site-title">
            <?php bloginfo('name'); ?>
        </h1>

        <p>Our first custom WordPress theme.</p>

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article>

                    <h2><?php the_title(); ?></h2>

                    <?php the_content(); ?>

                </article>

            <?php endwhile; ?>

        <?php endif; ?>

    </main>

    <?php wp_footer(); ?>

</body>

</html>