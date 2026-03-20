<?php
/**
 * DevCore — Main Index / Blog Archive
 *
 * @package DevCore
 */

get_header();
?>

<?php if ( is_home() && ! is_front_page() ) : ?>
    <div class="dc-hero">
        <div class="container text-center">
            <h1 class="dc-hero-title"><?php esc_html_e( 'Latest Posts', 'devcore' ); ?></h1>
        </div>
    </div>
<?php endif; ?>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- ── Main content column ──────────────────────────────────── -->
            <div class="<?php echo devcore_has_sidebar() ? 'col-lg-8' : 'col-12'; ?>">

                <?php if ( have_posts() ) : ?>

                    <?php if ( is_home() && is_front_page() ) : ?>
                        <div class="mb-4">
                            <h2 class="dc-section-title"><?php esc_html_e( 'Latest Posts', 'devcore' ); ?></h2>
                        </div>
                    <?php endif; ?>

                    <div class="row g-4" id="dc-posts-grid">
                        <?php
                        // ── THE LOOP ────────────────────────────────────────
                        while ( have_posts() ) :
                            the_post();
                        ?>
                            <div class="col-md-6">
                                <?php get_template_part( 'template-parts/card', 'post' ); ?>
                            </div>
                        <?php
                        endwhile;
                        // ── END LOOP ────────────────────────────────────────
                        ?>
                    </div><!-- #dc-posts-grid -->

                    <?php devcore_pagination(); ?>

                <?php else : ?>
                    <?php get_template_part( 'template-parts/content', 'none' ); ?>
                <?php endif; ?>

            </div><!-- .col -->

            <!-- ── Sidebar ──────────────────────────────────────────────── -->
            <?php if ( devcore_has_sidebar() ) : ?>
                <aside class="col-lg-4 dc-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'devcore' ); ?>">
                    <?php dynamic_sidebar( 'sidebar-main' ); ?>
                </aside>
            <?php endif; ?>

        </div><!-- .row -->
    </div><!-- .container -->
</section>

<?php get_footer(); ?>
