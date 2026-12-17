<?php
/**
 * Theme and block assets.
 *
 * This is the only place CSS/JS is enqueued:
 *  - Global theme CSS + JS (every front-end page).
 *  - Shared libraries (slick, GSAP, Lenis) are only *registered* here and get loaded
 *    when a block lists them in its "Script Dependencies" / "Style Dependencies" header.
 *  - Each block's own CSS/JS is loaded by its ACF/SCF `enqueue_assets` callback
 *    (see acf-config.php), so it only loads where the block is used.
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Library aliases usable in a block header, e.g. "Script Dependencies: slick, jquery".
 * Any other word is treated as a raw script/style handle.
 */
function theme_library_handles()
{
    return [
        'jquery'        => ['script' => 'jquery'],
        'slick'         => ['script' => 'theme-slick', 'style' => 'theme-slick'],
        'gsap'          => ['script' => 'theme-gsap'],
        'scrolltrigger' => ['script' => 'theme-gsap-scrolltrigger'],
        'flip'          => ['script' => 'theme-gsap-flip'],
        'lenis'         => ['script' => 'theme-lenis'],
    ];
}

/**
 * Register shared libraries (not enqueued until something depends on them).
 */
add_action('init', function () {
    $uri = get_template_directory_uri() . '/assets/';
    $dir = get_template_directory() . '/assets/';
    $ver = function ($file) use ($dir) {
        return file_exists($dir . $file) ? filemtime($dir . $file) : null;
    };

    wp_register_script('theme-slick', $uri . 'js/slick.min.js', ['jquery'], $ver('js/slick.min.js'), true);
    wp_register_style('theme-slick', $uri . 'css/slick.css', [], $ver('css/slick.css'));

    wp_register_script('theme-gsap', $uri . 'js/gsap.min.js', [], $ver('js/gsap.min.js'), true);
    wp_register_script('theme-gsap-scrolltrigger', $uri . 'js/ScrollTrigger.min.js', ['theme-gsap'], $ver('js/ScrollTrigger.min.js'), true);
    wp_register_script('theme-gsap-flip', $uri . 'js/Flip.min.js', ['theme-gsap'], $ver('js/Flip.min.js'), true);

    wp_register_script('theme-lenis', $uri . 'js/lenis.min.js', [], $ver('js/lenis.min.js'), true);
});

/**
 * Global front-end assets.
 */
add_action('wp_enqueue_scripts', function () {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    $styles = [
        'theme-style'      => 'style.css',
        'theme-main'       => 'assets/css/main-style.css',
        'theme-responsive' => 'assets/css/responsive.css',
    ];
    $prev = [];
    foreach ($styles as $handle => $file) {
        if (file_exists("$theme_dir/$file")) {
            wp_enqueue_style($handle, "$theme_uri/$file", $prev, filemtime("$theme_dir/$file"));
            $prev = [$handle];
        }
    }

    if (file_exists("$theme_dir/assets/js/scripts.js")) {
        wp_enqueue_script(
            'theme-scripts',
            "$theme_uri/assets/js/scripts.js",
            ['theme-lenis'],
            filemtime("$theme_dir/assets/js/scripts.js"),
            true
        );
    }
});

/**
 * Admin-only styles.
 */
add_action('admin_enqueue_scripts', function () {
    $file = get_template_directory() . '/assets/css/admin-styles.css';
    if (file_exists($file) && filesize($file) > 0) {
        wp_enqueue_style('theme-admin', get_template_directory_uri() . '/assets/css/admin-styles.css', [], filemtime($file));
    }
});

/**
 * Read a block template's header comment.
 *
 * @param string $file Absolute path to the block's PHP template.
 * @return array{name:string,description:string,icon:string,keywords:array,mode:string,script_deps:array,style_deps:array,requires:array}
 */
function theme_get_block_header($file)
{
    $headers = get_file_data($file, [
        'name'        => 'Block Name',
        'description' => 'Description',
        'icon'        => 'Block Icon',
        'keywords'    => 'Block Keywords',
        'mode'        => 'Block Mode',
        'script_deps' => 'Script Dependencies',
        'style_deps'  => 'Style Dependencies',
        'requires'    => 'Block Requires',
    ]);

    $list = function ($value) {
        return array_values(array_filter(array_map('trim', explode(',', (string) $value))));
    };

    return [
        'name'        => trim($headers['name']),
        'description' => trim($headers['description']),
        'icon'        => trim($headers['icon']),
        'keywords'    => $list($headers['keywords']),
        'mode'        => strtolower(trim($headers['mode'])),
        'script_deps' => array_map('strtolower', $list($headers['script_deps'])),
        'style_deps'  => array_map('strtolower', $list($headers['style_deps'])),
        'requires'    => array_map('strtolower', $list($headers['requires'])),
    ];
}

/**
 * Whether the plugins a block lists in "Block Requires:" are active.
 * Known values: woocommerce, gravityforms. Any other value is treated as a function or class name.
 *
 * @param string[] $requires Values from the header.
 * @return bool
 */
function theme_block_requirements_met($requires)
{
    foreach ($requires as $req) {
        switch ($req) {
            case 'woocommerce':
                $ok = class_exists('WooCommerce');
                break;
            case 'gravityforms':
                $ok = class_exists('GFForms');
                break;
            default:
                $ok = function_exists($req) || class_exists($req);
        }
        if (!$ok) {
            return false;
        }
    }
    return true;
}

/**
 * Enqueue a block's own CSS/JS (block-name.css / block-name.js in its folder).
 *
 * @param string   $block_dir   Absolute block folder path.
 * @param string   $block_name  Block folder / file name.
 * @param string[] $script_deps Library aliases or handles from the header.
 * @param string[] $style_deps  Library aliases or handles from the header.
 */
function theme_enqueue_block_files($block_dir, $block_name, $script_deps = [], $style_deps = [])
{
    $map    = theme_library_handles();
    $to_uri = function ($path) {
        return str_replace(get_template_directory(), get_template_directory_uri(), $path);
    };

    $js_deps  = [];
    $css_deps = [];
    foreach ($script_deps as $dep) {
        $js_deps[] = $map[$dep]['script'] ?? $dep;
        // A library with its own CSS (e.g. slick) brings that CSS along.
        if (!empty($map[$dep]['style'])) {
            $css_deps[] = $map[$dep]['style'];
        }
    }
    foreach ($style_deps as $dep) {
        $css_deps[] = $map[$dep]['style'] ?? $dep;
    }

    $css = $block_dir . '/' . $block_name . '.css';
    if (file_exists($css)) {
        wp_enqueue_style('block-' . $block_name, $to_uri($css), array_unique($css_deps), filemtime($css));
    } else {
        foreach (array_unique($css_deps) as $handle) {
            wp_enqueue_style($handle);
        }
    }

    $js = $block_dir . '/' . $block_name . '.js';
    if (file_exists($js) && filesize($js) > 0) {
        wp_enqueue_script('block-' . $block_name, $to_uri($js), array_unique($js_deps), filemtime($js), true);
    }
}
