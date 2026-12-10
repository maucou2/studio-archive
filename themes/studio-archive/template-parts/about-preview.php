<?php
$page = $args['page'] ?? null;
$url = $page ? get_permalink($page) : '';
$image = $page ? get_the_post_thumbnail($page, 'large', array(
    'loading' => 'lazy',
    'sizes' => '(max-width: 600px) calc(100vw - 80px), (max-width: 768px) calc(100vw - 120px), (max-width: 1100px) calc(50vw - 76px), 474px',
)) : '';
?>

<section class="home-section home-about<?php echo $image ? ' home-about--with-media' : ''; ?>"
         id="about-the-studio" aria-labelledby="about-the-studio-title">
    <div class="home-about__copy">
        <header class="sa-section-heading">
            <h2 class="sa-section-heading__title" id="about-the-studio-title">
                <?php esc_html_e('About the Studio', 'studio-archive'); ?>
            </h2>
        </header>

        <p>
            <?php esc_html_e('Studio Archive brings together observations on architecture, design, and culture. It is a place to document what we see and ask how the spaces and objects around us come to mean something.', 'studio-archive'); ?>
        </p>

        <?php if ($url) : ?>
            <a class="sa-button sa-button--text" href="<?php echo esc_url($url); ?>">
                <?php esc_html_e('More about the studio', 'studio-archive'); ?> &rarr;
            </a>
        <?php endif; ?>
    </div>

    <?php if ($image) : ?>
        <div class="home-media"><?php echo $image; // Generated and escaped by WordPress. ?></div>
    <?php endif; ?>
</section>
