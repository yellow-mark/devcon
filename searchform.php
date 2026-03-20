<?php
/**
 * DevCore — Custom Search Form
 *
 * @package DevCore
 */

defined( 'ABSPATH' ) || exit;

$unique_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="dc-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="visually-hidden" for="<?php echo esc_attr( $unique_id ); ?>">
        <?php esc_html_e( 'Search for:', 'devcore' ); ?>
    </label>
    <input type="search"
           id="<?php echo esc_attr( $unique_id ); ?>"
           class="form-control"
           placeholder="<?php esc_attr_e( 'Search…', 'devcore' ); ?>"
           value="<?php echo esc_attr( get_search_query() ); ?>"
           name="s"
           autocomplete="off">
    <button type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'devcore' ); ?>">
        <i class="bi bi-search"></i>
    </button>
</form>
