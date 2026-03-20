<?php
/**
 * DevCore — Single: Project (dc_project CPT)
 *
 * @package DevCore
 */

get_header();
?>

<section class="py-5">
    <div class="container">

        <?php
        while ( have_posts() ) :
            the_post();
        ?>

        <div class="row g-5 justify-content-center">

            <!-- Project image -->
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="col-lg-6">
                    <div class="rounded overflow-hidden shadow-sm">
                        <?php devcore_thumbnail( null, 'devcore-hero', 'w-100' ); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Project details -->
            <div class="<?php echo has_post_thumbnail() ? 'col-lg-6' : 'col-lg-9'; ?>">

                <!-- Taxonomy terms -->
                <?php
                $terms = get_the_terms( get_the_ID(), 'dc_project_type' );
                if ( $terms && ! is_wp_error( $terms ) ) :
                    foreach ( $terms as $term ) :
                        echo devcore_cpt_badge( $term->name );
                    endforeach;
                endif;
                ?>

                <h1 class="display-5 fw-bold mt-3 mb-3"><?php the_title(); ?></h1>

                <div class="text-muted mb-4">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo esc_html( get_the_date() ); ?>
                </div>

                <div class="dc-single-content">
                    <?php the_content(); ?>
                </div>

                <!-- Custom fields example -->
                <?php $project_url = get_post_meta( get_the_ID(), '_dc_project_url', true ); ?>
                <?php if ( $project_url ) : ?>
                    <div class="mt-4">
                        <a href="<?php echo esc_url( $project_url ); ?>"
                           class="btn btn-primary"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right me-2"></i>
                            <?php esc_html_e( 'View Live Project', 'devcore' ); ?>
                        </a>
                    </div>
                <?php endif; ?>

            </div>

        </div>

        <!-- Related projects -->
        <?php
        $related = devcore_get_cpt_query( 'dc_project', [
            'posts_per_page' => 3,
            'post__not_in'   => [ get_the_ID() ],
            'orderby'        => 'rand',
        ] );
        ?>
        <?php if ( $related->have_posts() ) : ?>
            <div class="mt-5 pt-4 border-top">
                <h3 class="dc-section-title mb-4"><?php esc_html_e( 'More Projects', 'devcore' ); ?></h3>
                <div class="row g-4">
                    <?php
                    while ( $related->have_posts() ) :
                        $related->the_post();
                    ?>
                        <div class="col-md-4">
                            <?php get_template_part( 'template-parts/card', 'dc-project' ); ?>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php endwhile; ?>

    </div>
</section>

<?php get_footer(); ?>
