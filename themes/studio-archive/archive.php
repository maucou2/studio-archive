<?php get_header(); ?>

<main class="site-container site-main">

    <header class="archive-header">

        <?php the_archive_title(
            '<h2 class="archive-title">',
            '</h2>'
        ); ?>

        <?php the_archive_description(
            '<div class="archive-description">',
            '</div>'
        ); ?>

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