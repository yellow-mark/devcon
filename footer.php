    </main><!-- #main-content -->

    <!-- ── Footer ───────────────────────────────────────────────────────── -->
    <footer class="site-footer">
        <div class="container">

            <?php
            // Check if any footer sidebars are active
            $footer_active = array_filter( [ 1, 2, 3, 4 ], fn( $i ) => is_active_sidebar( "footer-{$i}" ) );
            ?>

            <?php if ( $footer_active ) : ?>
                <div class="row g-4 mb-4">
                    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                        <?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
                            <div class="col-12 col-sm-6 col-lg-3 dc-sidebar">
                                <?php dynamic_sidebar( "footer-{$i}" ); ?>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <hr class="border-secondary mb-4">
            <?php endif; ?>

            <!-- Footer bottom bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <p class="mb-0">
                    &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                    <?php esc_html_e( 'All rights reserved.', 'devcore' ); ?>
                </p>

                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                    <nav aria-label="<?php esc_attr_e( 'Footer Navigation', 'devcore' ); ?>">
                        <?php
                        wp_nav_menu( [
                            'theme_location' => 'footer',
                            'menu_class'     => 'd-flex flex-wrap gap-3 list-unstyled mb-0',
                            'container'      => false,
                            'depth'          => 1,
                            'fallback_cb'    => false,
                        ] );
                        ?>
                    </nav>
                <?php endif; ?>

                <p class="mb-0 small text-muted">
                    <?php
                    printf(
                        /* translators: %s = WordPress link */
                        esc_html__( 'Built with %s', 'devcore' ),
                        '<a href="https://wordpress.org" target="_blank" rel="noopener">WordPress</a>'
                    );
                    ?>
                    &amp; <a href="https://getbootstrap.com" target="_blank" rel="noopener">Bootstrap</a>
                </p>

            </div>
        </div><!-- .container -->
    </footer>

</div><!-- .site-wrapper -->

<!-- ── Back to top ──────────────────────────────────────────────────── -->
<button id="dc-back-top" aria-label="<?php esc_attr_e( 'Back to top', 'devcore' ); ?>">
    <i class="bi bi-arrow-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
