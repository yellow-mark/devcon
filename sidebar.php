<?php
/**
 * DevCore — Sidebar
 *
 * @package DevCore
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-main' ) ) {
    return;
}
?>

<aside class="dc-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'devcore' ); ?>">
    <?php dynamic_sidebar( 'sidebar-main' ); ?>
</aside>
