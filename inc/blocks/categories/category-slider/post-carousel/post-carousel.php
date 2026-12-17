<?php
/**
 * Block Name: Post Carousel
 * Description: Carousel of latest posts with optional read time, date and excerpt.
 * Block Keywords: posts, carousel, blog, slider
 * Script Dependencies: slick, jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */



// ACF fields
$site_heading      = get_field('heading');
$site_sub_heading  = get_field('sub_heading');
$site_view_more    = get_field('view_more');
$site_read_time    = get_field('read_time');
$site_post_date    = get_field('post_date');
$site_excerpt      = get_field('excerpt');
$site_total_post   = get_field('total_post');

// Query recent posts
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => absint($site_total_post) ?: 4,
    'post_status'    => 'publish',
    'ignore_sticky_posts' => true,
    'no_found_rows'  => true,
);
$query = new WP_Query($args);
$site_block_opts = site_render_block_options($block, 'site_post_carousel');
if ( ! empty( $site_block_opts['style'] ) ) {
    site_add_block_style( $site_block_opts['style'] );
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// {logo} placeholder in the heading: custom logo if set, otherwise the site name.
$site_logo_id   = get_theme_mod('custom_logo');
$site_logo_html = $site_logo_id
    ? wp_get_attachment_image($site_logo_id, 'full', false, ['class' => 'content-logo-image', 'alt' => get_bloginfo('name')])
    : esc_html(get_bloginfo('name'));
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-post-carousel <?php echo esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
}
?>
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">
   
        <div class="text-wrapper narrow  d-flex flex-direction-column d-gap-20 m-mb-50">
            <?php if ($site_heading): ?>
                <h2 class="section-title d-flex">
                    <?php echo wp_kses_post(str_replace('{logo}', $site_logo_html, $site_heading)); ?>
                </h2>
            <?php endif; ?>

            <?php if ($site_sub_heading): ?>
                <div class="sub-heading"><?php echo wp_kses_post($site_sub_heading); ?></div>
            <?php endif; ?>
        </div>

        <div class="post-slider-content">
            <div class="post-carousel-wrapper card-grid d-flex flex-direction-row flex-wrap d-gap-30">
                <?php if ($query->have_posts()): ?>
                    <?php while ($query->have_posts()): $query->the_post(); ?>
                        <?php
                            $category = get_the_category();
                            $cat_name = $category ? $category[0]->name : '';
                            $post_link = get_permalink();
                            $title = get_the_title();
                            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                            $site_excerpt_text = $site_excerpt ? wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 8, '...') : '';
                            $post_time = '';
                            if ($site_read_time) {
                                $minutes   = function_exists('get_reading_time') ? (int) get_reading_time() : max(1, (int) round(str_word_count(wp_strip_all_tags(get_the_content())) / 200));
                                $post_time = sprintf(_n('%d min read', '%d min read', $minutes, 'block-startup-theme'), $minutes);
                            }
                        ?>
                        <div class="carousel-card card-item card-medium light-bg d-flex flex-direction-column space-inbetween">
                        <a href="<?php echo esc_url($post_link); ?>">
                            <div class="post-main">
                                <div class="post-links d-flex flex-direction-row space-inbetween">
                                    <?php if ($cat_name): ?>
                                        <p class="post-category pill d-flex align-right"><?php echo esc_html($cat_name); ?></p>
                                    <?php endif; ?>
                                    <span class="link-element d-inline-block" aria-hidden="true">
                                        <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.72201 0.418963L8.72305 8.29479C8.74201 8.54092 8.55271 8.73021 8.30659 8.71125C8.193 8.71123 8.0794 8.67335 8.00366 8.59762C7.92792 8.52188 7.89004 8.40828 7.89003 8.29468L7.8702 1.46013L0.733664 8.59666C0.563296 8.76703 0.298244 8.76699 0.12783 8.59658C-0.0425824 8.42617 -0.0426172 8.16112 0.127751 7.99075L7.26428 0.854215L0.429727 0.834383C0.183609 0.853283 -0.00573835 0.663936 0.0131617 0.417818C0.0320614 0.171701 0.183495 -0.0176017 0.429617 0.00136304L8.30545 0.00239855C8.55156 -0.0165011 8.74091 0.172846 8.72201 0.418963Z" fill="white"/>
                                        </svg>
                                    </span>
                                </div>

                                <div class="post-content d-flex flex-direction-column">
                                    <h5 class="card-title"><?php echo esc_html($title); ?></h5>
                                    <?php if ($site_excerpt_text): ?>
                                        <p><?php echo esc_html($site_excerpt_text); ?></p>
                                    <?php endif; ?>
                                </div>

                                <?php if ($site_read_time || $site_post_date): ?>
                                    <div class="post-meta text-capitalize primary-dark-text d-flex flex-direction-row align-center d-inline-flex">
                                        <?php if ($site_read_time): ?>
                                            <div class="read-time">
                                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M6 0C9.325 0 12 2.675 12 6C12 9.325 9.325 12 6 12C2.675 12 0 9.325 0 6C0 2.675 2.675 0 6 0ZM6 11.2C8.875 11.2 11.2 8.875 11.2 6C11.2 3.125 8.875 0.8 6 0.8C3.125 0.8 0.8 3.125 0.8 6C0.8 8.875 3.125 11.2 6 11.2ZM6.4 5.825L8.275 7.725C8.45 7.875 8.45 8.125 8.275 8.275C8.2 8.35 8.1 8.4 8 8.4C7.9 8.4 7.8 8.35 7.725 8.275L5.725 6.275C5.65 6.2 5.6 6.1 5.6 6V2.8C5.6 2.575 5.775 2.4 6 2.4C6.225 2.4 6.4 2.575 6.4 2.8V5.825Z" fill="#1F0D3C"/>
                                                </svg>
                                                <span><?php echo esc_html($post_time); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($site_read_time && $site_post_date): ?><span class="divider">|</span><?php endif; ?>
                                        <?php if ($site_post_date): ?><span class="post-date"><?php echo site_get_ordinal_date(); // already escaped ?></span><?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($thumb): ?>
                                <figure>
                                    <img class="image-cover" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" decoding="async">
                                </figure>
                            <?php endif; ?>
                        </a>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>

            <div class="btn-wrap">
                <button type="button" class="post-prev" aria-label="Previous">
                    <svg width="12" height="12" viewBox="0 0 12 12"><path d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z" fill="#1F0D3C"/></svg>
                </button>
                <button type="button" class="post-next" aria-label="Next">
                    <svg width="12" height="12" viewBox="0 0 12 12"><path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#1F0D3C"/></svg>
                </button>

                <?php if (is_array($site_view_more) && !empty($site_view_more['url'])):
                    $site_view_more_target = !empty($site_view_more['target']) ? $site_view_more['target'] : '_self';
                ?>
                    <a class="btn primary" href="<?php echo esc_url($site_view_more['url']); ?>" target="<?php echo esc_attr($site_view_more_target); ?>"<?php echo $site_view_more_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
                        <span><?php echo esc_html($site_view_more['title'] ?? ''); ?></span>
                        <svg width="12" height="12" viewBox="0 0 12 12"><path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#fff"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
