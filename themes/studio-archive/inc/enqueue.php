<?php

function studio_archive_enqueue_assets() {

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $theme_version = wp_get_theme()->get('Version');

    $styles = array(
        'variables'  => array(),
        'base'       => array('studio-archive-variables'),
        'typography' => array('studio-archive-base'),
        'components' => array('studio-archive-typography'),
        'layout'     => array('studio-archive-components'),
        'navigation' => array('studio-archive-layout'),
        'responsive' => array('studio-archive-navigation'),
    );

    foreach ($styles as $name => $dependencies) {
        $relative_path = '/assets/css/' . $name . '.css';
        $file_path = $theme_dir . $relative_path;
        $modified_at = is_file($file_path) ? filemtime($file_path) : false;

        wp_enqueue_style(
            'studio-archive-' . $name,
            $theme_uri . $relative_path,
            $dependencies,
            $modified_at === false ? $theme_version : (string) $modified_at
        );
    }
}

add_action(
    'wp_enqueue_scripts',
    'studio_archive_enqueue_assets'
);