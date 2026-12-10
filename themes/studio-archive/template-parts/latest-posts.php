<?php
$latest_posts = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows' => true,
));

$grid_class = 'posts-grid';

if ($latest_posts->post_count === 1) {
    $grid_class .= ' posts-grid--single';
} elseif ($latest_posts->post_count === 2) {
    $grid_class .= ' posts-grid--pair';
}
?>

<section class="home-section home-latest" id="latest-articles" aria-labelledby="latest-articles-title">
    <header class="sa-section-heading">
        <h2 class="sa-section-heading__title" id="latest-articles-title">
            <?php esc_html_e('Latest Articles', 'studio-archive'); ?>
        </h2>
        <p class="sa-section-heading__description">
            <?php esc_html_e('Notes and essays from the archive.', 'studio-archive'); ?>
        </p>
    </header>

    <?php if ($latest_posts->have_posts()) : ?>
        <div class="<?php echo esc_attr($grid_class); ?>">
            <?php while ($latest_posts->have_posts()) : ?>
                <?php
                $latest_posts->the_post();
                get_template_part('template-parts/content-card', null, array('heading_level' => 3));
                ?>
            <?php endwhile; ?>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php esc_html_e('There are no published articles yet.', 'studio-archive'); ?></p>
    <?php endif; ?>

    <?php if (!empty($args['url'])) : ?>
        <a class="sa-button sa-button--text home-section__link" href="<?php echo esc_url($args['url']); ?>">
            <?php esc_html_e('View all articles', 'studio-archive'); ?> &rarr;
        </a>
    <?php endif; ?>
</section>
