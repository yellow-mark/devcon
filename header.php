<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link visually-hidden-focusable" href="#main-content">
    <?php esc_html_e( 'Skip to content', 'devcore' ); ?>
</a>

<div class="site-wrapper">

    <!-- ── Site Header ─────────────────────────────────────────────────── -->
    <header class="site-header sticky-top shadow-sm bg-white">
        <nav class="navbar navbar-expand-lg py-2">
            <div class="container">

                <!-- Branding -->
                <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <span class="navbar-brand-text"><?php bloginfo( 'name' ); ?></span>
                    <?php endif; ?>
                </a>

                <!-- Mobile toggle -->
                <button class="navbar-toggler border-0" type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#dcOffcanvas"
                    aria-controls="dcOffcanvas"
                    aria-label="<?php esc_attr_e( 'Toggle navigation', 'devcore' ); ?>">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <!-- Desktop nav -->
                <div class="collapse navbar-collapse">
                    <?php devcore_primary_nav(); ?>

                    <!-- Inline search -->
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"
                          class="dc-search-form ms-3 d-none d-lg-block">
                        <input type="search"
                               class="form-control form-control-sm"
                               placeholder="<?php esc_attr_e( 'Search…', 'devcore' ); ?>"
                               value="<?php echo esc_attr( get_search_query() ); ?>"
                               name="s"
                               aria-label="<?php esc_attr_e( 'Search', 'devcore' ); ?>">
                        <button type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'devcore' ); ?>">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

            </div><!-- .container -->
        </nav>
    </header>

    <!-- ── Off-canvas (mobile) ──────────────────────────────────────────── -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="dcOffcanvas"
         aria-labelledby="dcOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="dcOffcanvasLabel"><?php bloginfo( 'name' ); ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    aria-label="<?php esc_attr_e( 'Close', 'devcore' ); ?>"></button>
        </div>
        <div class="offcanvas-body">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'navbar-nav flex-column gap-1',
                'container'      => false,
                'fallback_cb'    => false,
            ] );
            ?>
            <?php if ( is_active_sidebar( 'sidebar-offcanvas' ) ) : ?>
                <hr>
                <?php dynamic_sidebar( 'sidebar-offcanvas' ); ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ── Main ─────────────────────────────────────────────────────────── -->
    <main id="main-content" class="site-main">
