<?php
/**
 * DevCore — Search Results
 *
 * @package DevCore
 */

get_header();
?>

<div class="dc-hero">
    <div class="container text-center">
        <h1 class="h2 mb-2">
            <?php
            printf(
                /* translators: %s = search query */
                esc_html__( 'Search results for: %s', 'devcore' ),
                '<span class="text-warning">' . esc_html( get_search_query() ) . '</span>'
            );
            ?>
        </h1>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <?php if ( have_posts() ) : ?>
                    <div class="row g-4">
                        <?php while ( have_posts() ) : the_post(); ?>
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
            <aside class="col-lg-4 dc-sidebar">
                <?php dynamic_sidebar( 'sidebar-main' ); ?>
            </aside>
        </div>
    </div>
</section>

<?php get_footer(); ?>
