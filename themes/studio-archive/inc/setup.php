<?php

function studio_archive_setup() {

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    register_nav_menus(array(

        'primary' => __('Primary Menu', 'studio-archive')

    ));

}

add_action('after_setup_theme', 'studio_archive_setup');