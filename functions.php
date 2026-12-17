<?php
/**
 * North East Photograp functions
 *
 * @package North_east_photograp
 * @version 1.0
 * @textdomain north-east-photograp
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue theme styles and scripts
 */
function north_east_photograp_enqueue_assets() {

    $theme_version = wp_get_theme()->get( 'Version' );

    // Main Theme Styles
    wp_enqueue_style(
        'north-east-photograp-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        $theme_version,
        'all'
    );

    // Additional Customizable CSS
    wp_enqueue_style(
        'north-east-photograp-slick',
        get_stylesheet_directory_uri() . '/assets/css/slick.css',
        array(),
        $theme_version,
        'all'
    );
    wp_enqueue_style(
        'north-east-photograp-main',
        get_stylesheet_directory_uri() . '/assets/css/main-style.css',
        array(),
        $theme_version,
        'all'
    );

    wp_enqueue_style(
        'north-east-photograp-responsive',
        get_stylesheet_directory_uri() . '/assets/css/responsive.css',
        array(),
        $theme_version,
        'all'
    );

    // JS
    wp_enqueue_script(
        'north-east-photograp-scripts',
        get_stylesheet_directory_uri() . '/assets/js/scripts.js',
        array( 'jquery' ),
        $theme_version,
        true
    );
    wp_enqueue_script(
        'north-east-photograp-lenis-scripts',
        get_stylesheet_directory_uri() . '/assets/js/lenis.min.js',
        array( 'jquery' ),
        $theme_version,
        true
    );
    wp_enqueue_script(
        'north-east-photograp-slick-scripts',
        get_stylesheet_directory_uri() . '/assets/js/slick.min.js',
        array( 'jquery' ),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'north_east_photograp_enqueue_assets' );


/**
 * Enqueue admin styles
 */
function north_east_photograp_admin_assets() {
    wp_enqueue_style(
        'north-east-photograp-admin',
        get_stylesheet_directory_uri() . '/assets/css/admin-styles.css',
        array(),
        wp_get_theme()->get( 'Version' ),
        'all'
    );
}
add_action( 'admin_enqueue_scripts', 'north_east_photograp_admin_assets' );


function cpm_svg_mime_type($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cpm_svg_mime_type');


require_once get_template_directory() . '/acf-config.php';
require_once get_template_directory() . '/inc/acf-functions.php';
require_once get_theme_file_path('/inc/block-assets.php');


