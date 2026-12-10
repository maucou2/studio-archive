<?php
$image = is_page()
    ? get_the_post_thumbnail(get_queried_object_id(), 'large', array(
        'loading' => 'eager',
        'fetchpriority' => 'high',
        'sizes' => '(max-width: 600px) calc(100vw - 32px), (max-width: 768px) calc(100vw - 40px), (max-width: 1100px) calc(50vw - 36px), 514px',
    ))
    : '';
?>

<section class="hero<?php echo $image ? ' hero--with-media' : ''; ?>" aria-labelledby="hero-title">
    <div class="hero-content sa-cta">
        <span class="sa-cta__label"><?php esc_html_e('Independent Creative Studio', 'studio-archive'); ?></span>

        <h1 class="hero-title sa-cta__title" id="hero-title">
            <?php esc_html_e('Design, culture & creative expression.', 'studio-archive'); ?>
        </h1>

        <p class="hero-description sa-cta__description">
            <?php esc_html_e('Studio Archive is an editorial practice exploring how spaces, objects, and ideas shape everyday life.', 'studio-archive'); ?>
        </p>

        <?php if (!empty($args['url'])) : ?>
            <a class="sa-button sa-button--primary sa-cta__action" href="<?php echo esc_url($args['url']); ?>">
                <?php esc_html_e('Explore our work', 'studio-archive'); ?> &rarr;
            </a>
        <?php endif; ?>
    </div>

    <?php if ($image) : ?>
        <div class="home-media"><?php echo $image; // Generated and escaped by WordPress. ?></div>
    <?php endif; ?>
</section>
