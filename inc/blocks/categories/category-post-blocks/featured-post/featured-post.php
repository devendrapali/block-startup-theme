<?php
/**
 * Block Name: Featured Post
 * Description: One large horizontal card for a chosen post (or the latest post): image with badge, term, date, title, excerpt and a button.
 * Block Keywords: featured, post, highlight, news, article, spotlight
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

require_once dirname(__DIR__) . '/post-blocks-setup.php';

$site_block_opts = site_render_block_options($block, 'site_featured_post');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_current = site_post_blocks_current_id($post_id ?? 0);
$site_post    = get_field('post');
$site_post    = $site_post ? get_post(is_object($site_post) ? $site_post->ID : (int) $site_post) : null;

if (!$site_post || $site_post->post_status !== 'publish' || (int) $site_post->ID === $site_current) {
    $site_latest = get_posts([
        'post_type'        => 'post',
        'post_status'      => 'publish',
        'numberposts'      => 1,
        'post__not_in'     => $site_current ? [$site_current] : [],
        'suppress_filters' => false,
    ]);
    $site_post = $site_latest ? $site_latest[0] : null;
}

if (!$site_post) {
    if (!empty($is_preview)) {
        echo '<p class="block-featured-post__notice">' . esc_html__('Featured Post: there is no published post to show yet.', 'block-startup-theme') . '</p>';
    }
    return;
}

$site_badge    = (string) get_field('badge_text');
$site_btn      = (string) (get_field('button_label') ?: __('Read the article', 'block-startup-theme'));
$site_position = get_field('image_position') === 'right' ? 'right' : 'left';
$site_term     = site_post_blocks_first_term($site_post);
$site_excerpt  = site_post_blocks_excerpt($site_post, 36);
$site_url      = get_permalink($site_post);
$site_title    = get_the_title($site_post) ?: __('(no title)', 'block-startup-theme');
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-featured-post">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <article class="ui-card featured-post__card featured-post__card--image-<?php echo esc_attr($site_position); ?>">
            <figure class="featured-post__media">
                <?php echo get_the_post_thumbnail($site_post, 'large', ['alt' => '']); ?>
                <?php if ($site_badge !== '') : ?>
                    <span class="featured-post__badge"><?php echo esc_html($site_badge); ?></span>
                <?php endif; ?>
            </figure>

            <div class="featured-post__body">
                <p class="ui-card__meta featured-post__meta">
                    <?php if ($site_term) : ?>
                        <span class="tag"><?php echo esc_html($site_term->name); ?></span>
                    <?php endif; ?>
                    <time datetime="<?php echo esc_attr(get_the_date('c', $site_post)); ?>"><?php echo esc_html(get_the_date('', $site_post)); ?></time>
                </p>

                <h2 class="ui-card__title featured-post__title">
                    <a href="<?php echo esc_url($site_url); ?>"><?php echo esc_html($site_title); ?></a>
                </h2>

                <?php if ($site_excerpt !== '') : ?>
                    <p class="featured-post__excerpt"><?php echo esc_html($site_excerpt); ?></p>
                <?php endif; ?>

                <div class="featured-post__more">
                    <?php echo site_button([
                        'link'      => $site_url,
                        'label'     => $site_btn,
                        'variation' => get_field('button_style') ?: 'text-link',
                        'attrs'     => ['tabindex' => '-1', 'aria-hidden' => 'true'],
                    ]); ?>
                </div>
            </div>
        </article>
    </div>
</section>
