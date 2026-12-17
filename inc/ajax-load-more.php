<?php
/**
 * Post Archive block: shared card markup + AJAX "load more" / category filter handler.
 *
 * Used by inc/blocks/categories/category-post-blocks/post-archive/.
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('site_render_post_archive_card')) {
    /**
     * Render one post card for the Post Archive block.
     * Must be called inside a loop (uses the current global post).
     *
     * @return string Card HTML.
     */
    function site_render_post_archive_card()
    {
        $post_id   = get_the_ID();
        $title     = get_the_title($post_id);
        $thumb_id  = get_post_thumbnail_id($post_id);
        $thumb     = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'medium') : '';
        $thumb_alt = $thumb_id ? (string) get_post_meta($thumb_id, '_wp_attachment_image_alt', true) : '';
        $minutes   = function_exists('get_reading_time') ? get_reading_time($post_id) : 1;
        $date      = function_exists('site_get_ordinal_date') ? site_get_ordinal_date($post_id) : esc_html(get_the_date('', $post_id));
        $category  = get_the_category($post_id);

        $excerpt = wp_strip_all_tags(get_the_excerpt($post_id));
        if (mb_strlen($excerpt) > 40) {
            $excerpt = mb_substr($excerpt, 0, 40) . '...';
        }

        ob_start();
        ?>
        <div class="post-card card-item card-medium light-bg d-flex flex-direction-column space-inbetween">
            <a href="<?php echo esc_url(get_permalink($post_id)); ?>" aria-label="<?php echo esc_attr(sprintf(__('Read more: %s', 'block-startup-theme'), wp_strip_all_tags($title))); ?>">
                <div class="post-main">
                    <div class="post-links d-flex flex-direction-row space-inbetween">
                        <?php if (!empty($category)) : ?>
                            <p class="post-category pill d-flex align-right"><?php echo esc_html(ucfirst(strtolower($category[0]->name))); ?></p>
                        <?php endif; ?>
                        <span class="link-element d-inline-block" aria-hidden="true">
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <path d="M8.72201 0.418963L8.72305 8.29479C8.74201 8.54092 8.55271 8.73021 8.30659 8.71125C8.193 8.71123 8.0794 8.67335 8.00366 8.59762C7.92792 8.52188 7.89004 8.40828 7.89003 8.29468L7.8702 1.46013L0.733664 8.59666C0.563296 8.76703 0.298244 8.76699 0.12783 8.59658C-0.0425824 8.42617 -0.0426172 8.16112 0.127751 7.99075L7.26428 0.854215L0.429727 0.834383C0.183609 0.853283 -0.00573835 0.663936 0.0131617 0.417818C0.0320614 0.171701 0.183495 -0.0176017 0.429617 0.00136304L8.30545 0.00239855C8.55156 -0.0165011 8.74091 0.172846 8.72201 0.418963Z" fill="white"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="post-content d-flex flex-direction-column">
                        <h5 class="card-title"><?php echo esc_html(wp_strip_all_tags($title)); ?></h5>
                        <?php if ($excerpt !== '') : ?>
                            <p><?php echo esc_html($excerpt); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="post-meta text-capitalize primary-dark-text d-flex flex-direction-row align-center d-inline-flex">
                        <div class="read-time">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <path d="M6 0C9.325 0 12 2.675 12 6C12 9.325 9.325 12 6 12C2.675 12 0 9.325 0 6C0 2.675 2.675 0 6 0ZM6 11.2C8.875 11.2 11.2 8.875 11.2 6C11.2 3.125 8.875 0.8 6 0.8C3.125 0.8 0.8 3.125 0.8 6C0.8 8.875 3.125 11.2 6 11.2ZM6.4 5.825L8.275 7.725C8.45 7.875 8.45 8.125 8.275 8.275C8.2 8.35 8.1 8.4 8 8.4C7.9 8.4 7.8 8.35 7.725 8.275L5.725 6.275C5.65 6.2 5.6 6.1 5.6 6V2.8C5.6 2.575 5.775 2.4 6 2.4C6.225 2.4 6.4 2.575 6.4 2.8V5.825Z" fill="#1F0D3C"></path>
                            </svg>
                            <span><?php echo esc_html(sprintf(__('%d min read', 'block-startup-theme'), $minutes)); ?></span>
                        </div>
                        <?php if ($date !== '') : ?>
                            <span class="divider" aria-hidden="true">|</span> <span class="post-date"><?php echo $date; // Already escaped. ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($thumb) : ?>
                    <figure>
                        <img class="image-cover" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($thumb_alt !== '' ? $thumb_alt : wp_strip_all_tags($title)); ?>" loading="lazy">
                    </figure>
                <?php endif; ?>
            </a>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

if (!function_exists('site_ajax_load_more')) {
    /**
     * AJAX: load a page of posts for the Post Archive block (load more + category filter).
     */
    function site_ajax_load_more()
    {
        check_ajax_referer('site_load_more', 'nonce');

        $page     = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1;
        $category = isset($_POST['category']) ? sanitize_title(wp_unslash($_POST['category'])) : 'all';
        $per_page = isset($_POST['posts_per_page']) ? absint(wp_unslash($_POST['posts_per_page'])) : 6;
        $per_page = min(24, max(1, $per_page));

        $args = [
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $per_page,
            'paged'               => $page,
            'ignore_sticky_posts' => true,
        ];

        if ($category !== '' && $category !== 'all') {
            $args['category_name'] = $category;
        }

        $query = new WP_Query($args);
        $html  = '';

        while ($query->have_posts()) {
            $query->the_post();
            $html .= site_render_post_archive_card();
        }
        wp_reset_postdata();

        wp_send_json_success([
            'html'     => $html,
            'has_more' => $page < (int) $query->max_num_pages,
            'total'    => (int) $query->found_posts,
            'page'     => $page,
        ]);
    }

    add_action('wp_ajax_site_load_more', 'site_ajax_load_more');
    add_action('wp_ajax_nopriv_site_load_more', 'site_ajax_load_more');
}
