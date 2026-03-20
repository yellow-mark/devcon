<?php
/**
 * DevCore — Archive: Projects (dc_project CPT)
 *
 * @package DevCore
 */

get_header();
?>

<div class="dc-hero">
    <div class="container text-center">
        <h1 class="dc-hero h1 mb-2"><?php esc_html_e( 'Projects', 'devcore' ); ?></h1>
        <p class="lead opacity-75"><?php esc_html_e( 'A showcase of our latest work.', 'devcore' ); ?></p>
    </div>
</div>

<section class="py-5">
    <div class="container">

        <?php
        // CPT Query using helper
        $projects_query = devcore_get_cpt_query( 'dc_project', [ 'posts_per_page' => 9 ] );
        ?>

        <?php if ( $projects_query->have_posts() ) : ?>
            <div class="row g-4">
                <?php
                while ( $projects_query->have_posts() ) :
                    $projects_query->the_post();
                ?>
                    <div class="col-md-6 col-lg-4">
                        <?php get_template_part( 'template-parts/card', 'dc-project' ); ?>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <?php devcore_pagination( $projects_query ); ?>

        <?php else : ?>
            <?php get_template_part( 'template-parts/content', 'none' ); ?>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
