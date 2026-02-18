<?php
/**
 * Template Part: Brand Statement Section
 * Source: BrandStatementSection.tsx
 *
 * @package Acari_Theme
 */

$headline       = get_field( 'brand_headline' ) ?: 'We specialize in building <strong>straightforward</strong>, <strong>well-designed</strong> websites for small & growing businesses that need to get online, or level up, without the headache of managing technical details.';
$approach_title = get_field( 'brand_approach_title' ) ?: 'Our approach is simple:';
$approach_body  = get_field( 'brand_approach_body' ) ?: "Create a site that looks professional, works reliably, and supports your business goals. From domain setup to design, hosting, and ongoing maintenance, we handle the behind-the-scenes work so you can stay focused on running your business.\n\nThis isn't about flashy trends or overbuilt solutions: it's about clarity, usability, and long-term value.";
?>

<section class="section-brand-statement" id="about">
    <div class="container" style="max-width: 923px;">
        <div class="d-flex flex-column align-items-center gap-4">
            <!-- Large Colorful Logo -->
            <div class="brand-logo">
                <svg width="124" height="124" viewBox="0 0 124 124" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="124" height="124" rx="14" fill="#F4B860"/>
                    <rect x="10" y="10" width="46" height="46" rx="8" fill="#EC7B57"/>
                    <rect x="68" y="10" width="46" height="46" rx="8" fill="#00B4A9"/>
                    <rect x="10" y="68" width="46" height="46" rx="8" fill="#0C1B32"/>
                    <rect x="68" y="68" width="46" height="46" rx="8" fill="#F0995C"/>
                </svg>
            </div>

            <!-- Statement Text -->
            <p class="brand-headline font-light">
                <?php echo wp_kses( $headline, array( 'strong' => array() ) ); ?>
            </p>

            <!-- Approach Box -->
            <div class="approach-box w-100">
                <p class="approach-title mb-4"><?php echo esc_html( $approach_title ); ?></p>
                <div class="approach-body">
                    <?php echo wpautop( esc_html( $approach_body ) ); ?>
                </div>
            </div>
        </div>
    </div>
</section>
