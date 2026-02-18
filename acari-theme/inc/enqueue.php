<?php
/**
 * Enqueue scripts and styles
 *
 * @package Acari_Theme
 */

function acari_enqueue_assets() {
    // Google Fonts — Inter (body & headings) + Corsario VF (display, if available)
    wp_enqueue_style(
        'acari-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap',
        array(),
        null
    );

    // Bootstrap 5.3 CSS
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    // Theme custom styles
    wp_enqueue_style(
        'acari-custom',
        get_template_directory_uri() . '/assets/css/custom.css',
        array( 'bootstrap' ),
        '1.0.0'
    );

    // Bootstrap 5.3 JS bundle (includes Popper)
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );

    // Theme custom scripts
    wp_enqueue_script(
        'acari-custom',
        get_template_directory_uri() . '/assets/js/custom.js',
        array( 'bootstrap' ),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'acari_enqueue_assets' );
