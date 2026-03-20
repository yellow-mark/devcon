<?php
/**
 * DevCore Theme — functions.php
 *
 * Bootstraps the theme by loading modular includes.
 * Keep this file clean; add feature-specific code to /inc/*.php
 *
 * @package DevCore
 */

defined( 'ABSPATH' ) || exit;

// ── Theme constants ──────────────────────────────────────────────────────────
define( 'DEVCORE_VERSION',   '1.0.0' );
define( 'DEVCORE_DIR',       get_template_directory() );
define( 'DEVCORE_URI',       get_template_directory_uri() );
define( 'DEVCORE_INC',       DEVCORE_DIR . '/inc/' );

// ── Load modular includes ────────────────────────────────────────────────────
$devcore_includes = [
    'setup.php',        // Theme support, nav menus, image sizes
    'enqueue.php',      // Scripts & styles
    'cpt.php',          // Custom post types & taxonomies
    'helpers.php',      // Reusable template helper functions
    'widgets.php',      // Sidebar registration
    'hooks.php',        // Custom action/filter hooks
    'shortcodes.php',   // Optional shortcodes
];

foreach ( $devcore_includes as $file ) {
    $path = DEVCORE_INC . $file;
    if ( file_exists( $path ) ) {
        require_once $path;
    }
}
