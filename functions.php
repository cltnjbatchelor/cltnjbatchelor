<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load theme assets.
 */
function cltnjbatchelor_enqueue_assets()
{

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

/**
 * Configure WordPress theme features.
 */
function cltnjbatchelor_theme_setup()
{

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('automatic-feed-links');

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        )
    );
}

/**
 * Load portfolio project data.
 */
require_once get_theme_file_path('/inc/projects.php');

add_action(
    'wp_enqueue_scripts',
    'cltnjbatchelor_enqueue_assets'
);

add_action(
    'after_setup_theme',
    'cltnjbatchelor_theme_setup'
);
