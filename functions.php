<?php
/**
 * Block Startup theme functions
 *
 * @package block-startup-theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function block_startup_theme_setup() {
    // Load theme CSS inside the block editor so SCF block previews match the front end.
    add_theme_support( 'editor-styles' );
    add_editor_style( array( 'style.css', 'assets/css/main-style.css', 'assets/css/components.css' ) );

    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'block_startup_theme_setup' );

/**
 * Tell admins when Secure Custom Fields (or ACF Pro) is missing, since the theme's blocks need it.
 */
function block_startup_theme_require_scf_notice() {
    if ( function_exists( 'acf_register_block_type' ) || ! current_user_can( 'activate_plugins' ) ) {
        return;
    }
    printf(
        '<div class="notice notice-warning"><p>%s</p></div>',
        esc_html__( 'The Block Startup theme needs the Secure Custom Fields plugin (or ACF Pro) for its custom blocks. Please install and activate it.', 'block-startup-theme' )
    );
}
add_action( 'admin_notices', 'block_startup_theme_require_scf_notice' );

require_once get_template_directory() . '/acf-config.php';
require_once get_template_directory() . '/inc/acf-functions.php';
require_once get_template_directory() . '/inc/button-styles.php';
require_once get_template_directory() . '/inc/block-ui.php';
require_once get_template_directory() . '/inc/block-migrations.php';
require_once get_template_directory() . '/inc/blocks/categories/category-post-blocks/post-blocks-setup.php';
require_once get_template_directory() . '/inc/block-assets.php';
require_once get_template_directory() . '/inc/block-icons.php';
require_once get_template_directory() . '/inc/ajax-load-more.php';
require_once get_template_directory() . '/inc/woocommerce-blocks.php';
require_once get_template_directory() . '/inc/woocommerce-ajax.php';
