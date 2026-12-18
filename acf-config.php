<?php

/**
 * Theme Support Functions & ACF Configuration
 *
 * This file handles the registration of ACF blocks and theme constants.
 * It is designed to be portable between themes by using generic constants.
 */

// 1. Define Global Theme Constants
//    Uses THEME_BLOCK_PREFIX from functions.php if available, otherwise defaults to 'theme'.
$theme_prefix = defined('THEME_BLOCK_PREFIX') ? THEME_BLOCK_PREFIX : 'theme';

// Unique String for Block Naming (e.g. 'christie-hero')
if (!defined('THEME_ACF_PREFIX')) {
    define('THEME_ACF_PREFIX', $theme_prefix);
}

// Text Domain for Translations (same as prefix for simplicity)
if (!defined('THEME_TEXT_DOMAIN')) {
    define('THEME_TEXT_DOMAIN', $theme_prefix);
}

// Paths
if (!defined('THEME_BLOCKS_DIR')) {
    define('THEME_BLOCKS_DIR', get_theme_file_path('/inc/blocks/'));
}

if (!defined('THEME_ASSETS_DIR')) {
    define('THEME_ASSETS_DIR', get_theme_file_path('/assets/'));
}

if (!defined('THEME_ASSETS_URI')) {
    define('THEME_ASSETS_URI', get_template_directory_uri() . '/assets/');
}

// Legacy Aliases (Optional: maintain backward compat if needed, but we are refactoring)
// define('site_PREFIX', THEME_ACF_PREFIX); // Uncomment if legacy code persists


/**
 * Register ACF Blocks Automatically
 */
add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) {
        return;
    }
    if (!defined('THEME_BLOCKS_DIR') || !is_dir(THEME_BLOCKS_DIR)) {
        return;
    }

    $block_folders_list = [];
    $categories_found = [];

    // Helper to normalize category slugs
    $normalize_cat_slug = function ($raw) {
        $slug = strtolower(trim($raw));
        $slug = preg_replace('/[^a-z0-9\-]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug ?: 'theme-blocks';
    };

    // Default block icon (see theme_default_block_icon() in inc/block-icons.php).
    $custom_logo_svg = theme_default_block_icon();

    // Look for blocks in 'inc/blocks/'
    $root_items = glob(rtrim(THEME_BLOCKS_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR);

    foreach ($root_items as $item_path) {
        $folder_name = basename($item_path);

        // Case 1: 'categories' subfolder structure
        if ($folder_name === 'categories' && is_dir($item_path)) {
            $category_dirs = glob($item_path . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR);
            foreach ($category_dirs as $cat_dir) {
                $cat_folder = basename($cat_dir);

                // Filter for folders starting with 'category-'
                if (strpos($cat_folder, 'category-') !== 0) {
                    continue;
                }

                $cat_raw = substr($cat_folder, 9);
                $cat_slug = $normalize_cat_slug($cat_raw);
                $cat_title = ucwords(THEME_ACF_PREFIX) . ' - ' . ucwords(str_replace('-', ' ', $cat_raw));

                // Check index.php for custom Category Name
                $index_file = $cat_dir . DIRECTORY_SEPARATOR . 'index.php';
                if (file_exists($index_file) && is_readable($index_file)) {
                    $index_content = file_get_contents($index_file, false, null, 0, 4096);
                    if (preg_match('/Category Name:\s*(.+)/i', $index_content, $m)) {
                        $raw_label = trim($m[1]);
                        $raw_label = str_replace('{prefix}', ucwords(THEME_ACF_PREFIX), $raw_label);
                        $raw_label = str_replace('{PREFIX}', strtoupper(THEME_ACF_PREFIX), $raw_label);
                        if ($raw_label !== '') {
                            $cat_title = $raw_label;
                        }
                    }
                }

                $categories_found[$cat_slug] = $cat_title;

                // Scan blocks inside this category
                $block_dirs = glob($cat_dir . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR);
                foreach ($block_dirs as $block_dir) {
                    $block_folders_list[] = [
                        'dir' => $block_dir,
                        'category' => $cat_slug,
                    ];
                }
            }
            continue;
        }

        // Case 2: Direct category folders (starts with 'category-') in root
        if (strpos($folder_name, 'category-') === 0) {
            $cat_raw = substr($folder_name, 9);
            $cat_slug = $normalize_cat_slug($cat_raw);
            $cat_title = ucwords(THEME_ACF_PREFIX) . ' - ' . ucwords(str_replace('-', ' ', $cat_raw));

            $index_file = $item_path . DIRECTORY_SEPARATOR . 'index.php';
            if (file_exists($index_file) && is_readable($index_file)) {
                $index_content = file_get_contents($index_file, false, null, 0, 4096);
                if (preg_match('/Category Name:\s*(.+)/i', $index_content, $m)) {
                    $raw_label = trim($m[1]);
                    $raw_label = str_replace('{prefix}', ucwords(THEME_ACF_PREFIX), $raw_label);
                    $raw_label = str_replace('{PREFIX}', strtoupper(THEME_ACF_PREFIX), $raw_label);
                    if ($raw_label !== '') {
                        $cat_title = $raw_label;
                    }
                }
            }

            $categories_found[$cat_slug] = $cat_title;

            foreach (glob($item_path . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) as $block_dir) {
                $block_folders_list[] = [
                    'dir' => $block_dir,
                    'category' => $cat_slug,
                ];
            }
            continue;
        }

        // Case 3: Loose blocks in root
        $block_folders_list[] = [
            'dir' => $item_path,
            'category' => null,
        ];
    }

    // Register Found Blocks
    foreach ($block_folders_list as $block_data) {
        $block_dir = $block_data['dir'];
        $block_cat = $block_data['category'];

        $block_name = basename($block_dir);
        $block_file = $block_dir . DIRECTORY_SEPARATOR . $block_name . '.php';

        if (!file_exists($block_file)) {
            $alt_file = $block_dir . DIRECTORY_SEPARATOR . 'index.php';
            if (file_exists($alt_file)) {
                $block_file = $alt_file;
            } else {
                continue;
            }
        }

        // Read the block's settings from the header comment of its PHP template.
        // Supported keys: Block Name, Description, Block Icon, Block Keywords,
        // Block Mode (preview|edit|auto), Script Dependencies, Style Dependencies, Block Requires.
        $header = theme_get_block_header($block_file);

        // Skip blocks whose required plugin isn't active (header "Block Requires: woocommerce").
        if (!theme_block_requirements_met($header['requires'])) {
            continue;
        }

        $title       = $header['name'] !== '' ? $header['name'] : ucwords(str_replace('-', ' ', $block_name));
        $description = $header['description'];
        // Icon: Appearance > Block Icons choice, then header "Block Icon:", then default.
        $icon        = theme_resolve_block_icon('acf/' . THEME_ACF_PREFIX . '-' . $block_name, $header['icon'], $custom_logo_svg);
        $keywords    = $header['keywords'] ? $header['keywords'] : [THEME_ACF_PREFIX];
        $mode        = in_array($header['mode'], ['preview', 'edit', 'auto'], true) ? $header['mode'] : 'preview';

        $acf_category = THEME_ACF_PREFIX;
        if ($block_cat && isset($categories_found[$block_cat])) {
            $acf_category = $block_cat;
        }

        // Check for Preview Image
        $preview_image_url = '';
        $preview_files = ['preview.jpg', 'preview.jpeg', 'preview.png'];
        foreach ($preview_files as $p_file) {
            if (file_exists($block_dir . DIRECTORY_SEPARATOR . $p_file)) {
                $preview_image_url = str_replace(get_template_directory(), get_template_directory_uri(), $block_dir . DIRECTORY_SEPARATOR . $p_file);
                break;
            }
        }

        $block_args = [
            'name' => THEME_ACF_PREFIX . '-' . $block_name,
            'title' => $title,
            'description' => $description,
            'render_template' => $block_file,
            'theme_header_icon' => $header['icon'], // used by the Block Icons admin screen
            'category' => $acf_category,
            'icon' => $icon,
            'keywords' => $keywords,
            'mode' => $mode,
            // Default alignment: a full-width section, except small inline blocks (see site_block_default_align()).
            'attributes' => [
                'align' => [
                    'type'    => 'string',
                    'default' => function_exists('site_block_default_align') ? site_block_default_align('acf/' . THEME_ACF_PREFIX . '-' . $block_name) : 'full',
                ],
            ],
            'supports' => [
                'mode' => true,   // lets editors switch between preview and the field form
                'align' => true,
                'anchor' => true,
                'jsx' => false,
            ],
        ];

        if ($preview_image_url) {
            $block_args['example'] = [
                'attributes' => [
                    'mode' => 'preview',
                    'data' => [
                        '_preview_image_url' => $preview_image_url,
                        'is_preview' => true
                    ]
                ]
            ];
        }

        // Block CSS/JS: loaded only on pages (and in the editor) where the block is used,
        // with the libraries listed in the header's Script/Style Dependencies.
        $block_args['enqueue_assets'] = function () use ($block_dir, $block_name, $header) {
            theme_enqueue_block_files($block_dir, $block_name, $header['script_deps'], $header['style_deps']);
        };

        acf_register_block_type($block_args);
    }

    // Register Categories
    add_filter('block_categories_all', function ($cats, $post) use ($categories_found) {
        $default_slug = THEME_ACF_PREFIX;
        $default_title = ucwords(THEME_ACF_PREFIX) . ' Elements';

        // Add Default Category if missing
        $found_default = false;
        foreach ($cats as $c) {
            if ($c['slug'] === $default_slug) {
                $found_default = true;
                break;
            }
        }
        if (!$found_default) {
            $cats[] = [
                'slug' => $default_slug,
                'title' => $default_title,
            ];
        }

        // Add Discovered Categories
        foreach ($categories_found as $slug => $label) {
            $present = false;
            foreach ($cats as $c) {
                if ($c['slug'] === $slug) {
                    $present = true;
                    break;
                }
            }
            if (!$present) {
                $cats[] = [
                    'slug' => $slug,
                    'title' => $label,
                ];
            }
        }
        return $cats;
    }, 10, 2);

});
