<?php
/**
 * Block Name: Related Posts
 * Description: Posts related to the current post by category.
 * Block Keywords: related, posts, blog
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_block_opts = site_render_block_options($block, 'site_related_posts');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
$blog_archive_url = get_field('blog_page_link');
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-related-post bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">
   
<?php if (!empty($site_block_opts['parallax_enabled'])): ?>
        <?php 
          site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
        ?>
    <?php endif; ?>
<div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?> d-flex flex-direction-column">
        <div class="text-wrapper d-flex align-center space-inbetween d-mb-50">
            <h2 class="section-title"><?php esc_html_e('Related posts', 'block-startup-theme'); ?></h2>
            <?php if (!empty($blog_archive_url)) : ?>
            <a class="btn primary" href="<?php echo esc_url($blog_archive_url); ?>">
                <span><?php esc_html_e('Back to all posts', 'block-startup-theme'); ?></span>
                <svg width="12" height="12" viewBox="0 0 12 12"><path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="white"/></svg>
            </a>
            <?php endif; ?>
        </div>

        <div class="related-post-wrapper card-grid d-flex flex-direction-row flex-wrap d-gap-30 d-mb-100 m-mb-50">

            <?php
            // Get dynamic ACF fields
            $number_of_posts = absint(get_field('related_posts_count')) ?: 3;
            $orderby = sanitize_key((string) (get_field('related_posts_orderby') ?: 'date'));
            $order   = strtoupper((string) get_field('related_posts_order')) === 'ASC' ? 'ASC' : 'DESC';

            // Get current post categories
            $categories = wp_get_post_categories(get_the_ID());

            // Query related posts dynamically
            $related_posts = new WP_Query([
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'category__in'        => $categories,
                'post__not_in'        => [get_the_ID()],
                'posts_per_page'      => $number_of_posts,
                'orderby'             => $orderby,
                'order'               => $order,
                'ignore_sticky_posts' => 1,
            ]);

            if ($related_posts->have_posts()) :
                while ($related_posts->have_posts()) : $related_posts->the_post();

                    $category = get_the_category();
                    $cat_name = $category ? $category[0]->name : '';
                    $thumb_id  = get_post_thumbnail_id();
                    $thumb     = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'medium_large') : '';
                    $thumb_alt = $thumb_id ? (string) get_post_meta($thumb_id, '_wp_attachment_image_alt', true) : '';

                    $excerpt = wp_strip_all_tags(get_the_excerpt());
                    if (mb_strlen($excerpt) > 36) {
                        $excerpt = mb_substr($excerpt, 0, 36) . '...';
                    }
            ?>

<div class="post-card card-item card-medium light-bg d-flex flex-direction-column space-inbetween">
    
    <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(sprintf(__('Read more: %s', 'block-startup-theme'), the_title_attribute(['echo' => false]))); ?>">

        <div class="post-main">
            <div class="post-links d-flex flex-direction-row space-inbetween">
                <?php if ($cat_name) : ?>
                <p class="post-category pill d-flex align-right"><?php echo esc_html($cat_name); ?></p>
                <?php endif; ?>

                <span class="link-element d-inline-block" aria-hidden="true">
                    <svg width="9" height="9" viewBox="0 0 9 9"><path d="M8.72201 0.418963L8.72305 8.29479C8.74201 8.54092 8.55271 8.73021 8.30659 8.71125C8.193 8.71123 8.0794 8.67335 8.00366 8.59762C7.92792 8.52188 7.89004 8.40828 7.89003 8.29468L7.8702 1.46013L0.733664 8.59666C0.563296 8.76703 0.298244 8.76699 0.12783 8.59658C-0.0425824 8.42617 -0.0426172 8.16112 0.127751 7.99075L7.26428 0.854215L0.429727 0.834383C0.183609 0.853283 -0.00573835 0.663936 0.0131617 0.417818C0.0320614 0.171701 0.183495 -0.0176017 0.429617 0.00136304L8.30545 0.00239855C8.55156 -0.0165011 8.74091 0.172846 8.72201 0.418963Z" fill="white"/></svg>
                </span>
            </div>

            <div class="post-content d-flex flex-direction-column">
                <h5 class="card-title"><?php echo esc_html(wp_strip_all_tags(get_the_title())); ?></h5>
                <?php if ($excerpt !== '') : ?>
                <p><?php echo esc_html($excerpt); ?></p>
                <?php endif; ?>
            </div>

            <div class="post-meta text-capitalize primary-dark-text d-flex flex-direction-row align-center d-inline-flex">
                <div class="read-time">
                    <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M6 0C9.325 0 12 2.675 12 6C12 9.325 9.325 12 6 12C2.675 12 0 9.325 0 6C0 2.675 2.675 0 6 0ZM6 11.2C8.875 11.2 11.2 8.875 11.2 6C11.2 3.125 8.875 0.8 6 0.8C3.125 0.8 0.8 3.125 0.8 6C0.8 8.875 3.125 11.2 6 11.2ZM6.4 5.825L8.275 7.725C8.45 7.875 8.45 8.125 8.275 8.275C8.2 8.35 8.1 8.4 8 8.4C7.9 8.4 7.8 8.35 7.725 8.275L5.725 6.275C5.65 6.2 5.6 6.1 5.6 6V2.8C5.6 2.575 5.775 2.4 6 2.4C6.225 2.4 6.4 2.575 6.4 2.8V5.825Z" fill="#1F0D3C"/></svg>
                    <span><?php echo esc_html(sprintf(__('%d min read', 'block-startup-theme'), get_reading_time(get_the_ID()))); ?></span>
                </div>

                <span class="divider" aria-hidden="true">|</span>
                <span class="post-date"><?php echo esc_html(get_the_date()); ?></span>
            </div>

            
        </div>

        <?php if ($thumb) : ?>
        <figure>
            <img decoding="async" loading="lazy" class="image-cover" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($thumb_alt !== '' ? $thumb_alt : the_title_attribute(['echo' => false])); ?>">
        </figure>
        <?php endif; ?>
    
    </a>

</div>

            <?php endwhile; wp_reset_postdata(); else: ?>

                <p><?php esc_html_e('No related posts found.', 'block-startup-theme'); ?></p>

            <?php endif; ?>

        </div>
    </div>
</section>
