<?php
/**
 * DevCore — 404 Not Found
 *
 * @package DevCore
 */

get_header();
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center text-center py-5">
            <div class="col-lg-6">
                <p class="display-1 fw-black mb-0" style="font-family:var(--dc-font-mono);color:var(--dc-accent)">404</p>
                <h1 class="h2 fw-bold mb-3"><?php esc_html_e( 'Page Not Found', 'devcore' ); ?></h1>
                <p class="text-muted mb-4">
                    <?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'devcore' ); ?>
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
                        <i class="bi bi-house me-2"></i><?php esc_html_e( 'Back to Home', 'devcore' ); ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-search me-2"></i><?php esc_html_e( 'Search', 'devcore' ); ?>
                    </a>
                </div>
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
