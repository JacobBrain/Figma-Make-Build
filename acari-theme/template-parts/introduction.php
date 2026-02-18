<?php
/**
 * Template Part: Introduction Section
 * Source: IntroductionSection.tsx
 *
 * @package Acari_Theme
 */

$headline = get_field( 'intro_headline' ) ?: "In today's digital-first world, your website is often the first impression your business makes.";
$body     = get_field( 'intro_body' ) ?: "Customers expect to find you online, understand what you offer quickly, and trust that you are credible and established. We create clean, custom websites that make that process easy, without unnecessary complexity or inflated costs.\n\nOur website packages are designed to give growing businesses a professional online presence with a clear path from launch to long-term success.";
?>

<section class="section-introduction" id="introduction">
    <div class="container" style="max-width: 1240px;">
        <div class="row" style="gap: 74px;">
            <!-- Left Column — Headline -->
            <div class="col-lg-5">
                <p class="intro-headline"><?php echo esc_html( $headline ); ?></p>
            </div>

            <!-- Right Column — Body Text -->
            <div class="col-lg">
                <div class="intro-body">
                    <?php echo wpautop( esc_html( $body ) ); ?>
                </div>
            </div>
        </div>
    </div>
</section>
