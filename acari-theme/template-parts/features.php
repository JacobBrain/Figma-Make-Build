<?php
/**
 * Template Part: Features Section
 * Source: FeaturesSection.tsx
 *
 * @package Acari_Theme
 */

// Feature defaults
$features = array(
    array(
        'title' => get_field( 'feature_1_title' ) ?: 'Designed to build credibility and trust',
        'icon'  => '<svg width="54" height="52" viewBox="0 0 54 52" fill="none"><path d="M27 2L33.5 18.5H51L37 29L42 47L27 36L12 47L17 29L3 18.5H20.5L27 2Z" fill="#00B4A9"/></svg>',
    ),
    array(
        'title' => get_field( 'feature_2_title' ) ?: 'Built on WordPress for easy content updates',
        'icon'  => '<svg width="53" height="53" viewBox="0 0 53 53" fill="none"><circle cx="26.5" cy="26.5" r="24.5" stroke="#00B4A9" stroke-width="3" fill="none"/><path d="M14 26.5L22 38L40 16" stroke="#00B4A9" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ),
    array(
        'title' => get_field( 'feature_3_title' ) ?: 'Optimized for search visibility from day one',
        'icon'  => '<svg width="52" height="52" viewBox="0 0 52 52" fill="none"><circle cx="22" cy="22" r="18" stroke="#00B4A9" stroke-width="3" fill="none"/><line x1="36" y1="36" x2="50" y2="50" stroke="#00B4A9" stroke-width="3" stroke-linecap="round"/></svg>',
    ),
    array(
        'title' => get_field( 'feature_4_title' ) ?: 'Secure, hosted, and maintained for you',
        'icon'  => '<svg width="53" height="51" viewBox="0 0 53 51" fill="none"><path d="M26.5 3L6 14V27C6 39 15 48 26.5 51C38 48 47 39 47 27V14L26.5 3Z" stroke="#00B4A9" stroke-width="3" fill="none"/><path d="M19 26L24 31L35 20" stroke="#00B4A9" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ),
);
?>

<section class="section-features">
    <div class="container" style="max-width: 1240px;">
        <div class="features-box">
            <div class="row g-4">
                <?php foreach ( $features as $feature ) : ?>
                    <div class="col-md-3 text-center">
                        <div class="d-flex flex-column align-items-center gap-3">
                            <div class="feature-icon">
                                <?php echo $feature['icon']; ?>
                            </div>
                            <p class="feature-title"><?php echo esc_html( $feature['title'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
