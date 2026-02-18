<?php
/**
 * Acari Theme functions and definitions
 *
 * @package Acari_Theme
 */

// Theme setup (nav menus, theme supports, image sizes)
require get_template_directory() . '/inc/theme-setup.php';

// Enqueue scripts and styles
require get_template_directory() . '/inc/enqueue.php';

// ACF field group registration
require get_template_directory() . '/inc/acf-fields.php';

// Use classic editor on the front page so ACF fields are prominent
function acari_use_classic_editor_for_front_page( $use_block_editor, $post ) {
    if ( $post && intval( $post->ID ) === intval( get_option( 'page_on_front' ) ) ) {
        return false;
    }
    return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'acari_use_classic_editor_for_front_page', 10, 2 );
