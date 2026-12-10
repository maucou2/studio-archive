<?php get_header(); ?>

<main id="main-content" class="site-container site-main" tabindex="-1">

    <?php if (have_posts()) : ?>

        <div class="posts-grid">

            <?php while (have_posts()) : the_post(); ?>

                <?php get_template_part('template-parts/content', 'card'); ?>

            <?php endwhile; ?>

        </div>

        <div class="blog-pagination">

            <?php the_posts_pagination(); ?>

        </div>

    <?php else : ?>

        <p>No content found.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>