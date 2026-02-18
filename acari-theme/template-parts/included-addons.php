<?php
/**
 * Template Part: Included & Add-Ons Section
 * Source: IncludedAndAddOnsSection.tsx
 *
 * @package Acari_Theme
 */

$included_raw = get_field( 'included_items' ) ?: "Custom design aligned to your business\nWordPress CMS access\nSecure hosting environment\nSSL certificates\nOngoing maintenance and support\nFoundational SEO setup for visibility";

$addon_raw = get_field( 'addon_items' ) ?: "Logo design or refinement\nContent writing and page copy support\nAnalytics setup and reporting\nEmail marketing support\nSocial media marketing\nCreative services such as business cards or branded materials";

$included_items = array_filter( array_map( 'trim', explode( "\n", $included_raw ) ) );
$addon_items    = array_filter( array_map( 'trim', explode( "\n", $addon_raw ) ) );

// Check icon
$check_svg = '<svg class="list-check-icon" width="18" height="16" viewBox="0 0 18 16" fill="none"><path d="M1 8.5L6 14L17 2" stroke="#EC7B57" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

// Plus icon
$plus_svg = '<svg class="list-plus-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 1V17M1 9H17" stroke="#EC7B57" stroke-width="2.5" stroke-linecap="round"/></svg>';

// Split items into two columns
$included_col1 = array_slice( $included_items, 0, ceil( count( $included_items ) / 2 ) );
$included_col2 = array_slice( $included_items, ceil( count( $included_items ) / 2 ) );
$addon_col1    = array_slice( $addon_items, 0, ceil( count( $addon_items ) / 2 ) );
$addon_col2    = array_slice( $addon_items, ceil( count( $addon_items ) / 2 ) );
?>

<section class="section-included-addons" id="included">
    <div class="container" style="max-width: 1240px;">
        <div class="included-addons-wrapper">

            <!-- What's Included — White Background -->
            <div class="included-section">
                <div class="row g-4">
                    <!-- Left — Heading -->
                    <div class="col-lg-5">
                        <h2 class="section-title">What's Included</h2>
                        <p class="section-subtitle mt-2">Every website we build includes:</p>
                    </div>

                    <!-- Right — Features Grid -->
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <?php foreach ( $included_col1 as $item ) : ?>
                                    <div class="list-check-item">
                                        <?php echo $check_svg; ?>
                                        <p class="list-check-text mb-0"><?php echo esc_html( $item ); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="col-md-6">
                                <?php foreach ( $included_col2 as $item ) : ?>
                                    <div class="list-check-item">
                                        <?php echo $check_svg; ?>
                                        <p class="list-check-text mb-0"><?php echo esc_html( $item ); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optional Add-On Services — Dark Background -->
            <div class="addons-section">
                <div class="row g-4">
                    <!-- Left — Heading -->
                    <div class="col-lg-5">
                        <h2 class="section-title">Optional Add-On Services</h2>
                        <p class="section-subtitle mt-3">If you need help beyond the website itself, we also offer optional marketing and creative services to support your launch and growth, including:</p>
                    </div>

                    <!-- Right — Add-Ons Grid -->
                    <div class="col-lg-7">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <?php foreach ( $addon_col1 as $item ) : ?>
                                    <div class="list-check-item">
                                        <?php echo $plus_svg; ?>
                                        <p class="list-check-text mb-0"><?php echo esc_html( $item ); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="col-md-6">
                                <?php foreach ( $addon_col2 as $item ) : ?>
                                    <div class="list-check-item">
                                        <?php echo $plus_svg; ?>
                                        <p class="list-check-text mb-0"><?php echo esc_html( $item ); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <p class="addons-note">These services can be added as needed and scaled over time.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
