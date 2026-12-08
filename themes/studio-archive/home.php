<?php get_header(); ?>

<main class="site-container site-main">

    <header class="blog-header">

        <h2>Blog</h2>

        <p>Our latest articles.</p>

    </header>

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

        <p>No articles found.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>