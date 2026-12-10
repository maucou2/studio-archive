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
$card_args = array('heading_level' => 3, 'lazy_load_image' => true);

if ($latest_posts->post_count === 1) {
    $grid_class .= ' posts-grid--single';
    $card_args['image_sizes'] = '(max-width: 600px) calc(100vw - 34px), (max-width: 840px) calc(100vw - 42px), 798px';
} elseif ($latest_posts->post_count === 2) {
    $grid_class .= ' posts-grid--pair';
    $card_args['image_sizes'] = '(max-width: 600px) calc(100vw - 34px), (max-width: 1100px) calc(50vw - 34px), 516px';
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
                get_template_part('template-parts/content-card', null, $card_args);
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
