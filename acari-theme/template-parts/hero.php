<?php
/**
 * Template Part: Hero Section
 * Source: HeroSection.tsx
 *
 * @package Acari_Theme
 */

$headline    = get_field( 'hero_headline' ) ?: 'websites built simply.';
$subheadline = get_field( 'hero_subheadline' ) ?: 'So You Can Focus on Growing Your Business.';
$hero_image  = get_field( 'hero_image' );
?>

<section class="section-hero" id="hero">
    <!-- Decorative background shapes -->
    <div class="hero-shape hero-shape--teal"></div>

    <!-- Sidebar with logo & nav icons (design element — hardcoded) -->
    <div class="hero-sidebar d-none d-lg-flex">
        <!-- Logo icon -->
        <div style="width: 49px; height: 49px;">
            <svg width="49" height="49" viewBox="0 0 49 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="49" height="49" rx="6" fill="#F4B860"/>
                <rect x="5" y="5" width="18" height="18" rx="3" fill="#EC7B57"/>
                <rect x="26" y="5" width="18" height="18" rx="3" fill="#00B4A9"/>
                <rect x="5" y="26" width="18" height="18" rx="3" fill="#0C1B32"/>
                <rect x="26" y="26" width="18" height="18" rx="3" fill="#F0995C"/>
            </svg>
        </div>

        <!-- Icon menu -->
        <div class="d-flex flex-column gap-3">
            <svg class="sidebar-icon" viewBox="0 0 38 38" fill="none"><circle cx="19" cy="19" r="15" stroke="#00B4A9" stroke-width="2" fill="none"/><text x="19" y="24" text-anchor="middle" fill="#00B4A9" font-size="18" font-weight="bold">i</text></svg>
            <svg class="sidebar-icon" viewBox="0 0 38 38" fill="none"><rect x="4" y="4" width="12" height="12" rx="2" fill="#00B4A9" opacity="0.7"/><rect x="22" y="4" width="12" height="12" rx="2" fill="#00B4A9" opacity="0.7"/><rect x="4" y="22" width="12" height="12" rx="2" fill="#00B4A9" opacity="0.7"/><rect x="22" y="22" width="12" height="12" rx="2" fill="#00B4A9" opacity="0.7"/></svg>
            <svg class="sidebar-icon" viewBox="0 0 38 38" fill="none"><path d="M5 14L19 6L33 14V28L19 36L5 28V14Z" stroke="#00B4A9" stroke-width="2" fill="none"/><line x1="19" y1="20" x2="19" y2="36" stroke="#00B4A9" stroke-width="2"/></svg>
            <svg class="sidebar-icon" viewBox="0 0 38 38" fill="none"><rect x="3" y="8" width="22" height="16" rx="4" fill="#00B4A9" opacity="0.7"/><rect x="13" y="14" width="22" height="16" rx="4" fill="#00B4A9" opacity="0.5"/></svg>
        </div>
    </div>

    <!-- Hero Image -->
    <?php if ( $hero_image ) : ?>
        <div class="hero-image">
            <img src="<?php echo esc_url( $hero_image['url'] ); ?>" alt="<?php echo esc_attr( $hero_image['alt'] ?: 'Website example on laptop and mobile devices' ); ?>">
        </div>
    <?php else : ?>
        <div class="hero-image">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-mockup.png' ); ?>" alt="Website example on laptop and mobile devices">
        </div>
    <?php endif; ?>

    <!-- Hero Content -->
    <div class="hero-content">
        <h1><?php echo esc_html( $headline ); ?></h1>
        <p class="hero-subtitle mt-3"><?php echo esc_html( $subheadline ); ?></p>
    </div>
</section>
