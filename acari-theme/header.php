<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <nav class="navbar navbar-expand-lg w-100 justify-content-center">
        <div class="container-fluid justify-content-center flex-column flex-lg-row">
            <!-- Logo (centered) -->
            <a class="header-logo d-flex justify-content-center" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php
                $custom_logo_id = get_theme_mod( 'custom_logo' );
                if ( $custom_logo_id ) :
                    echo wp_get_attachment_image( $custom_logo_id, 'logo-header', false, array(
                        'alt' => get_bloginfo( 'name' ),
                    ) );
                else :
                ?>
                    <span class="h3 mb-0 font-black"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>

            <!-- Mobile toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#headerNav" aria-controls="headerNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav links -->
            <div class="collapse navbar-collapse justify-content-center" id="headerNav">
                <?php
                if ( has_nav_menu( 'header-nav' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'header-nav',
                        'container'      => false,
                        'menu_class'     => 'navbar-nav',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                        'walker'         => new class extends Walker_Nav_Menu {
                            function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
                                $classes = implode( ' ', $item->classes );
                                $output .= '<li class="nav-item ' . esc_attr( $classes ) . '">';
                                $output .= '<a class="nav-link" href="' . esc_url( $item->url ) . '">';
                                $output .= esc_html( $item->title );
                                $output .= '</a>';
                            }
                            function end_el( &$output, $item, $depth = 0, $args = null ) {
                                $output .= '</li>';
                            }
                        },
                    ) );
                }
                ?>
            </div>
        </div>
    </nav>
</header>
