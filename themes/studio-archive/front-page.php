<?php
$destinations = array();

foreach (array('portfolio', 'about', 'contact') as $slug) {
    $destination_page = get_page_by_path($slug, OBJECT, array('page'));

    if ($destination_page && is_post_publicly_viewable($destination_page)) {
        $destinations[$slug] = $destination_page;
    }
}

$portfolio_url = isset($destinations['portfolio']) ? get_permalink($destinations['portfolio']) : '';
$about_page = $destinations['about'] ?? null;
$contact_url = isset($destinations['contact']) ? get_permalink($destinations['contact']) : '';

$posts_page_id = (int) get_option('page_for_posts');
$posts_page = $posts_page_id ? get_post($posts_page_id) : null;
$posts_url = get_option('show_on_front') === 'page'
    && $posts_page
    && $posts_page->post_type === 'page'
    && is_post_publicly_viewable($posts_page)
    ? get_permalink($posts_page)
    : '';

get_header();
?>

<main id="main-content" class="site-container site-main home-landing" tabindex="-1">
    <?php
    get_template_part('template-parts/hero', null, array('url' => $portfolio_url));
    get_template_part('template-parts/featured-work', null, array('url' => $portfolio_url));
    get_template_part('template-parts/about-preview', null, array('page' => $about_page));
    get_template_part('template-parts/latest-posts', null, array('url' => $posts_url));
    get_template_part('template-parts/contact-cta', null, array('url' => $contact_url));
    ?>
</main>

<?php get_footer(); ?>
