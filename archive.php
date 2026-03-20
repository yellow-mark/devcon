<?php
/**
 * DevCore — Archive Template
 * Used for categories, tags, date archives, custom taxonomy archives.
 *
 * @package DevCore
 */

get_header();
?>

<!-- Archive hero header -->
<div class="dc-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <?php the_archive_title( '<h1 class="dc-hero h1 mb-2">', '</h1>' ); ?>
                <?php the_archive_description( '<div class="lead opacity-75">', '</div>' ); ?>
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="<?php echo devcore_has_sidebar() ? 'col-lg-8' : 'col-12'; ?>">

                <?php if ( have_posts() ) : ?>
                    <div class="row g-4">
                        <?php
                        while ( have_posts() ) :
                            the_post();
                        ?>
                            <div class="col-md-6">
                                <?php get_template_part( 'template-parts/card', get_post_type() ); ?>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <?php devcore_pagination(); ?>

                <?php else : ?>
                    <?php get_template_part( 'template-parts/content', 'none' ); ?>
                <?php endif; ?>

            </div>

            <?php if ( devcore_has_sidebar() ) : ?>
                <aside class="col-lg-4 dc-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'devcore' ); ?>">
                    <?php dynamic_sidebar( 'sidebar-main' ); ?>
                </aside>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>
