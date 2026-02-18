<?php
/**
 * Template Part: Pricing Cards Section
 * Source: PricingCardsSection.tsx
 *
 * @package Acari_Theme
 */

// Check icon SVG
$check_svg = '<svg class="check-icon" width="18" height="16" viewBox="0 0 18 16" fill="none"><path d="M1 8.5L6 14L17 2" stroke="#EC7B57" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

// Timeline icon SVG
$timeline_svg = '<svg class="timeline-icon" width="37" height="37" viewBox="0 0 37 37" fill="none"><circle cx="18.5" cy="18.5" r="16" stroke="#EC7B57" stroke-width="2" fill="none"/><path d="M18.5 9V19H27" stroke="#EC7B57" stroke-width="2" stroke-linecap="round"/></svg>';

// Package icon colors
$package_icons = array(
    '<svg width="46" height="46" viewBox="0 0 46 46" fill="none"><rect width="46" height="46" rx="8" fill="#F4B860"/><rect x="8" y="8" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/><rect x="25" y="8" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/><rect x="8" y="25" width="30" height="13" rx="3" fill="#fff" opacity="0.6"/></svg>',
    '<svg width="46" height="46" viewBox="0 0 46 46" fill="none"><rect width="46" height="46" rx="8" fill="#00927B"/><rect x="8" y="8" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/><rect x="25" y="8" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/><rect x="8" y="25" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/><rect x="25" y="25" width="13" height="13" rx="3" fill="#fff" opacity="0.6"/></svg>',
    '<svg width="46" height="46" viewBox="0 0 46 46" fill="none"><rect width="46" height="46" rx="8" fill="#EC7B57"/><circle cx="23" cy="18" r="8" fill="#fff" opacity="0.6"/><rect x="10" y="30" width="26" height="8" rx="3" fill="#fff" opacity="0.6"/></svg>',
);

// Build packages data from ACF fields
$packages = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $title    = get_field( "package_{$i}_title" );
    $subtitle = get_field( "package_{$i}_subtitle" );
    $features = get_field( "package_{$i}_features" );
    $timeline = get_field( "package_{$i}_timeline" );

    $packages[] = array(
        'title'    => $title,
        'subtitle' => $subtitle,
        'features' => $features ? array_filter( array_map( 'trim', explode( "\n", $features ) ) ) : array(),
        'timeline' => $timeline,
        'icon'     => $package_icons[ $i - 1 ],
    );
}

// Defaults if ACF fields are empty
$defaults = array(
    array(
        'title'    => 'Basic Website Package',
        'subtitle' => 'Best for small businesses needing a clean, professional online presence',
        'features' => array(
            '3-page custom website (Homepage, About or Services, Contact)',
            'WordPress content management system',
            'Search-friendly page titles and metadata',
            'Dedicated hosting and SSL security',
            'Ongoing monthly website maintenance',
        ),
        'timeline'       => '~2 months from kickoff',
        'timeline_label' => 'Typical Timeline:',
    ),
    array(
        'title'    => 'Standard Website Package',
        'subtitle' => 'Ideal for businesses that need more room to explain services',
        'features' => array(
            '4–5 page custom website',
            'WordPress CMS for easy updates',
            'SEO-ready page titles and metadata',
            'Dedicated hosting and SSL security',
            'Ongoing monthly website maintenance',
        ),
        'timeline'       => '~3 months from kickoff',
        'timeline_label' => 'Typical Timeline:',
    ),
    array(
        'title'    => 'Custom Website Solutions',
        'subtitle' => 'For organizations needing flexibility, scale, or advanced design',
        'features' => array(
            'Fully custom website with unlimited pages',
            'Tailored design and structure',
            'WordPress CMS',
            'SEO-ready setup',
            'Secure hosting and ongoing maintenance',
        ),
        'timeline'       => 'Determined based on scope',
        'timeline_label' => 'Timeline & Pricing:',
    ),
);

// Timeline labels per card
$timeline_labels = array( 'Typical Timeline:', 'Typical Timeline:', 'Timeline & Pricing:' );
?>

<section class="section-pricing-cards">
    <div class="container" style="max-width: 1240px;">
        <div class="row g-4">
            <?php foreach ( $packages as $idx => $pkg ) :
                $title    = $pkg['title'] ?: $defaults[ $idx ]['title'];
                $subtitle = $pkg['subtitle'] ?: $defaults[ $idx ]['subtitle'];
                $features = ! empty( $pkg['features'] ) ? $pkg['features'] : $defaults[ $idx ]['features'];
                $timeline = $pkg['timeline'] ?: $defaults[ $idx ]['timeline'];
                $t_label  = $timeline_labels[ $idx ];
            ?>
                <div class="col-lg-4">
                    <div class="pricing-card">
                        <div class="card-body-content">
                            <!-- Icon -->
                            <div class="card-icon">
                                <?php echo $pkg['icon']; ?>
                            </div>

                            <!-- Title -->
                            <h3 class="card-title"><?php echo esc_html( $title ); ?></h3>

                            <!-- Subtitle -->
                            <p class="card-subtitle"><?php echo esc_html( $subtitle ); ?></p>

                            <!-- Feature Checklist -->
                            <div class="mb-4">
                                <?php foreach ( $features as $feature ) : ?>
                                    <div class="checklist-item">
                                        <?php echo $check_svg; ?>
                                        <p class="checklist-text mb-0"><?php echo esc_html( $feature ); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="timeline-box">
                            <div class="d-flex align-items-center gap-2">
                                <?php echo $timeline_svg; ?>
                                <div>
                                    <p class="timeline-label mb-0"><?php echo esc_html( $t_label ); ?></p>
                                    <p class="timeline-value mb-0"><?php echo esc_html( $timeline ); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
