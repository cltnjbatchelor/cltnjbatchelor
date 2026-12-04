<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load theme assets.
 */
function cltnjbatchelor_enqueue_assets() {

    wp_enqueue_style(
        'cltnjbatchelor-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    wp_enqueue_script(
        'cltnjbatchelor-main',
        get_theme_file_uri('/assets/js/main.js'),
        array(),
        filemtime(get_theme_file_path('/assets/js/main.js')),
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'cltnjbatchelor_enqueue_assets'
);