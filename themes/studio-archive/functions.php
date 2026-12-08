<?php

function studio_archive_setup() {

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    register_nav_menus(array(

        'primary' => __('Primary Menu', 'studio-archive')

    ));

}

add_action('after_setup_theme', 'studio_archive_setup');


function studio_archive_enqueue_assets() {

    wp_enqueue_style(
        'studio-archive-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

}

add_action(
    'wp_enqueue_scripts',
    'studio_archive_enqueue_assets'
);