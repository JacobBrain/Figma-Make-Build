<?php
/**
 * Theme setup: supports, menus, image sizes
 *
 * @package Acari_Theme
 */

function acari_theme_setup() {
    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    // HTML5 markup for core elements
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'header-nav' => __( 'Header Navigation', 'acari-theme' ),
        'footer-nav' => __( 'Footer Navigation', 'acari-theme' ),
    ) );

    // Custom image sizes
    add_image_size( 'hero-image', 900, 0, false );
    add_image_size( 'logo-header', 608, 106, false );
}
add_action( 'after_setup_theme', 'acari_theme_setup' );
