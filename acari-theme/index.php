<?php
/**
 * Main template file (required by WordPress)
 *
 * This is the most generic template file in a WordPress theme and is
 * required. It is used as a fallback when no more specific template is found.
 *
 * @package Acari_Theme
 */

get_header(); ?>

<main id="main" class="container py-5" style="margin-top: 120px;" role="main">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
    ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
    <?php
        endwhile;
    else :
    ?>
        <p><?php esc_html_e( 'No content found.', 'acari-theme' ); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
