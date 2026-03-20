<?php
/**
 * DevCore — Page template
 *
 * @package DevCore
 */

get_header();
?>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <div class="<?php echo devcore_has_sidebar() ? 'col-lg-8' : 'col-lg-9'; ?>">

                <?php while ( have_posts() ) : the_post(); ?>

                <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="mb-4">
                        <?php if ( ! is_front_page() ) : ?>
                            <h1 class="display-5 fw-bold"><?php the_title(); ?></h1>
                        <?php endif; ?>
                    </header>

                    <div class="dc-single-content">
                        <?php the_content(); ?>
                    </div>
                </article>

                <?php endwhile; ?>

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
