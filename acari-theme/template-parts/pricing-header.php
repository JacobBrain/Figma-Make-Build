<?php
/**
 * Template Part: Pricing Header Section
 * Source: PricingHeaderSection.tsx
 *
 * @package Acari_Theme
 */

$headline    = get_field( 'pricing_headline' ) ?: 'Website packages designed around your needs';
$description = get_field( 'pricing_description' ) ?: 'We offer three website solutions depending on your business size, content needs, and growth goals. Each package includes design, development, hosting, security, and maintenance… everything required to launch and sustain a professional website!';
$cta_text    = get_field( 'pricing_cta_text' ) ?: 'Get a Quote';
$cta_url     = get_field( 'pricing_cta_url' ) ?: '#contact';
?>

<section class="section-pricing-header" id="packages">
    <div class="container" style="max-width: 1240px;">
        <div class="row align-items-center g-4">
            <!-- Left — Headline -->
            <div class="col-lg-7">
                <h2><?php echo esc_html( $headline ); ?></h2>
            </div>

            <!-- Right — Description + CTA -->
            <div class="col-lg-5">
                <p class="pricing-description mb-4"><?php echo esc_html( $description ); ?></p>
                <a href="<?php echo esc_url( $cta_url ); ?>" class="btn-acari">
                    <?php echo esc_html( $cta_text ); ?>
                </a>
            </div>
        </div>
    </div>
</section>
