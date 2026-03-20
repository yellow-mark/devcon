<?php
/**
 * DevCore — Single Post
 *
 * @package DevCore
 */

get_header();
?>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <div class="<?php echo devcore_has_sidebar() ? 'col-lg-8' : 'col-lg-9'; ?>">

                <?php
                while ( have_posts() ) :
                    the_post();
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'dc-single-post' ); ?>>

                    <!-- Post header -->
                    <header class="mb-4">
                        <?php devcore_post_meta(); ?>
                        <h1 class="display-5 fw-bold mt-3 mb-3"><?php the_title(); ?></h1>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="dc-card__thumb rounded overflow-hidden mb-4" style="aspect-ratio:16/9">
                                <?php devcore_thumbnail( null, 'devcore-hero', 'w-100 h-100 object-fit-cover' ); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <!-- Post body -->
                    <div class="dc-single-content">
                        <?php the_content(); ?>
                    </div>

                    <!-- Page links (for paginated posts) -->
                    <?php
                    wp_link_pages( [
                        'before' => '<nav class="dc-pagination d-flex flex-wrap gap-1 my-4"><span>' . __( 'Pages:', 'devcore' ) . '</span>',
                        'after'  => '</nav>',
                    ] );
                    ?>

                    <!-- Tags -->
                    <?php if ( has_tag() ) : ?>
                        <div class="mt-4 pt-3 border-top">
                            <strong class="me-2"><?php esc_html_e( 'Tags:', 'devcore' ); ?></strong>
                            <?php the_tags( '', '', '' ); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Post navigation -->
                    <nav class="d-flex justify-content-between mt-4 pt-3 border-top" aria-label="<?php esc_attr_e( 'Post navigation', 'devcore' ); ?>">
                        <?php previous_post_link( '<div class="me-auto">%link</div>', '<i class="bi bi-arrow-left me-1"></i> %title' ); ?>
                        <?php next_post_link( '<div class="ms-auto text-end">%link</div>', '%title <i class="bi bi-arrow-right ms-1"></i>' ); ?>
                    </nav>

                </article><!-- #post-<?php the_ID(); ?> -->

                <!-- Author box -->
                <?php get_template_part( 'template-parts/author-box' ); ?>

                <!-- Comments -->
                <?php
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>

                <?php endwhile; ?>

            </div><!-- .col -->

            <?php if ( devcore_has_sidebar() ) : ?>
                <aside class="col-lg-4 dc-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'devcore' ); ?>">
                    <?php dynamic_sidebar( 'sidebar-main' ); ?>
                </aside>
            <?php endif; ?>

        </div><!-- .row -->
    </div><!-- .container -->
</section>

<?php get_footer(); ?>
