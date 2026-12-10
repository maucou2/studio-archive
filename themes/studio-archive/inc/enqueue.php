<?php

function studio_archive_enqueue_assets() {

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $theme_version = wp_get_theme()->get('Version');

    $asset_version = static function ($relative_path) use ($theme_dir, $theme_version) {
        $file_path = $theme_dir . $relative_path;
        $modified_at = is_file($file_path) ? filemtime($file_path) : false;

        return $modified_at === false ? $theme_version : (string) $modified_at;
    };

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

        wp_enqueue_style(
            'studio-archive-' . $name,
            $theme_uri . $relative_path,
            $dependencies,
            $asset_version($relative_path)
        );
    }

    $navigation_script = '/assets/js/navigation.js';
    wp_enqueue_script(
        'studio-archive-navigation',
        $theme_uri . $navigation_script,
        array(),
        $asset_version($navigation_script),
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'studio_archive_enqueue_assets'
);