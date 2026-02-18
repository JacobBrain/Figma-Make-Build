<footer class="site-footer" role="contentinfo">
    <!-- Logo Section -->
    <div class="footer-logo-section">
        <div class="footer-logo">
            <?php
            $custom_logo_id = get_theme_mod( 'custom_logo' );
            if ( $custom_logo_id ) :
                echo wp_get_attachment_image( $custom_logo_id, 'full', false, array(
                    'alt' => get_bloginfo( 'name' ),
                ) );
            else :
            ?>
                <span class="h2 font-black"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php if ( has_nav_menu( 'footer-nav' ) ) : ?>
    <div class="text-center py-3">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer-nav',
            'container'      => false,
            'menu_class'     => 'footer-nav-menu justify-content-center',
            'fallback_cb'    => false,
            'depth'          => 1,
        ) );
        ?>
    </div>
    <?php endif; ?>

    <!-- Copyright Bar -->
    <div class="footer-bottom">
        <p>&copy;<?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All Rights Reserved</p>
        <div class="footer-separator"></div>
        <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy Policy</a>
        <div class="footer-separator"></div>
        <a href="#">Terms of Service</a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
