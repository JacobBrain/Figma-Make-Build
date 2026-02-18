<?php
/**
 * Front Page template — Acari Method Landing Page
 *
 * @package Acari_Theme
 */

get_header(); ?>

<main id="main" role="main">
    <?php get_template_part( 'template-parts/hero' ); ?>
    <?php get_template_part( 'template-parts/introduction' ); ?>
    <?php get_template_part( 'template-parts/features' ); ?>
    <?php get_template_part( 'template-parts/brand-statement' ); ?>
    <?php get_template_part( 'template-parts/pricing-header' ); ?>
    <?php get_template_part( 'template-parts/pricing-cards' ); ?>
    <?php get_template_part( 'template-parts/included-addons' ); ?>
    <?php get_template_part( 'template-parts/contact-form' ); ?>
</main>

<?php get_footer(); ?>
