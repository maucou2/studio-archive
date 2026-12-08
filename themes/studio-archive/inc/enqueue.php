<?php

function studio_archive_enqueue_assets() {

    $theme_uri = get_template_directory_uri();

    $version = wp_get_theme()->get('Version');


    // Base styles

    wp_enqueue_style(
        'studio-archive-base',
        $theme_uri . '/assets/css/base.css',
        array(),
        $version
    );


    // Layout styles

    wp_enqueue_style(
        'studio-archive-layout',
        $theme_uri . '/assets/css/layout.css',
        array('studio-archive-base'),
        $version
    );


    // Navigation styles

    wp_enqueue_style(
        'studio-archive-navigation',
        $theme_uri . '/assets/css/navigation.css',
        array('studio-archive-layout'),
        $version
    );

}

add_action(
    'wp_enqueue_scripts',
    'studio_archive_enqueue_assets'
);