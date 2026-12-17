<?php
/**
 * Block Name: Video – Full Width
 * Description: Full width video from YouTube, Vimeo or a self-hosted file with a play overlay.
 * Block Keywords: video, youtube, vimeo, media
 * Script Dependencies: jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch ACF fields
$site_title            = get_field('title') ?? '';
$selected_platform     = get_field('select_platform') ?: 'self_hosted';
$youtube_url           = get_field('youtube_url') ?? '';
$vimeo_url             = get_field('vimeo_url') ?? '';
$self_hosted_url       = get_field('self_hosted') ?? '';
$site_icon             = get_field('icon') ?? ''; // Image field (URL)

// File / image fields may also come back as arrays or IDs.
if (is_array($self_hosted_url)) {
    $self_hosted_url = $self_hosted_url['url'] ?? '';
} elseif (is_numeric($self_hosted_url)) {
    $self_hosted_url = wp_get_attachment_url((int) $self_hosted_url) ?: '';
}
if (is_array($site_icon)) {
    $site_icon = $site_icon['url'] ?? '';
} elseif (is_numeric($site_icon)) {
    $site_icon = wp_get_attachment_image_url((int) $site_icon, 'thumbnail') ?: '';
}

$video_source_is_empty = false;

if ($selected_platform === 'youtube' && empty($youtube_url)) {
    $video_source_is_empty = true;
} elseif ($selected_platform === 'vimeo' && empty($vimeo_url)) {
    $video_source_is_empty = true;
} elseif ($selected_platform === 'self_hosted' && empty($self_hosted_url)) {
    $video_source_is_empty = true;
}

if ( empty($site_title) && $video_source_is_empty ) {
    return; // Stop rendering the block entirely
}

$site_block_opts = site_render_block_options($block, 'site_video_fullwidth');

// Add styles globally
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Unique per-instance IDs.
$site_video_id = ($site_block_opts['id'] ?? ($block['id'] ?? uniqid('video-'))) . '-video';
$site_popup_id = $site_video_id . '-popup';

// Detect video source
$site_video_html       = '';
$site_video_html_popup = '';

if ($selected_platform === 'youtube' && !empty($youtube_url)) {
    // Extract YouTube ID from any format
    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|shorts\/|watch\?v=|watch\?.+&v=))([^&?\/]+)/', $youtube_url, $matches)) {
        $youtube_id  = $matches[1];
        $youtube_src = 'https://www.youtube.com/embed/' . rawurlencode($youtube_id) . '?rel=0&autoplay=0&mute=1&loop=1&playlist=' . rawurlencode($youtube_id);
        $site_video_html = '<iframe id="' . esc_attr($site_video_id) . '" class="site-inline-player" width="100%" height="675" src="' . esc_url($youtube_src) . '" title="' . esc_attr($site_title ?: __('YouTube video', 'block-startup-theme')) . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
    }

} elseif ($selected_platform === 'vimeo' && !empty($vimeo_url)) {
    if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $vimeo_url, $matches)) {
        $vimeo_id  = $matches[1];
        $vimeo_src = 'https://player.vimeo.com/video/' . rawurlencode($vimeo_id) . '?autoplay=1&muted=1&loop=1';
        $site_video_html = '<iframe id="' . esc_attr($site_video_id) . '" class="site-inline-player" width="100%" height="675" src="' . esc_url($vimeo_src) . '" title="' . esc_attr($site_title ?: __('Vimeo video', 'block-startup-theme')) . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
    }

} elseif ($selected_platform === 'self_hosted' && !empty($self_hosted_url)) {
    $site_video_html = '<video id="' . esc_attr($site_video_id) . '" class="radius-40 site-inline-player" autoplay loop muted playsinline width="100%">
        <source src="' . esc_url($self_hosted_url) . '" type="video/mp4">
    </video>';
    $site_video_html_popup = '<video class="popup-video" controls playsinline>
        <source src="' . esc_url($self_hosted_url) . '" type="video/mp4">
    </video>';
}

if (empty($site_video_html)) {
    $site_video_html = '<p class="no-video">' . esc_html__('No valid video source provided.', 'block-startup-theme') . '</p>';
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> video-fullwidth <?php echo esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>    
<div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?>">
        <div class="video-wrapper" data-video-platform="<?php echo esc_attr($selected_platform); ?>">

            <!-- Dynamically Loaded Video (escaped when built above) -->
            <?php echo $site_video_html; ?>

            <?php if (!empty($site_video_html_popup)) : ?>
            <div class="video-info d-flex">
                <button type="button" class="video-title d-flex align-center justify-center js-video-open" aria-haspopup="dialog" aria-controls="<?php echo esc_attr($site_popup_id); ?>">
                    <?php if ($site_icon) : ?>
                        <figure><img src="<?php echo esc_url($site_icon); ?>" alt=""></figure>
                    <?php endif; ?>
                    <?php if ($site_title): ?>
                        <p><?php echo esc_html($site_title) ?></p>
                    <?php else : ?>
                        <span class="screen-reader-text"><?php esc_html_e('Play video with sound', 'block-startup-theme'); ?></span>
                    <?php endif; ?>
                </button>

                <button type="button" class="video-control d-flex align-center justify-center js-video-control" aria-controls="<?php echo esc_attr($site_video_id); ?>" aria-label="<?php esc_attr_e('Pause video', 'block-startup-theme'); ?>">
                    <svg class="play" aria-hidden="true" focusable="false" width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 7.00049C12 7.34421 11.8125 7.68794 11.5 7.84418L1.5 13.8438C1.34375 13.9375 1.1875 14 1 14C0.84375 14 0.65625 13.9688 0.5 13.875C0.1875 13.6875 0 13.375 0 13.0001V1.0009C0 0.625929 0.1875 0.31345 0.5 0.125963C0.8125 -0.0615236 1.21875 -0.0302758 1.5 0.157211L11.5 6.15679C11.8125 6.31303 12 6.65676 12 7.00049Z" fill="white" />
                    </svg>

                    <svg class="pause" aria-hidden="true" focusable="false" width="20" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.163 3.819C5 4.139 5 4.559 5 5.4v13.2c0 .84 0 1.26.163 1.581a1.5 1.5 0 0 0 .656.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .656-.656c.163-.32.163-.74.163-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C8.861 3 8.441 3 7.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.656.656zm9 0C14 4.139 14 4.559 14 5.4v13.2c0 .84 0 1.26.164 1.581a1.5 1.5 0 0 0 .655.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .655-.656c.164-.32.164-.74.164-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C17.861 3 17.441 3 16.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.655.656z" fill="#FFFFFF"></path>
                    </svg>
                </button>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($site_video_html_popup)) : ?>
        <div id="<?php echo esc_attr($site_popup_id); ?>" class="video-popup-overlay" style="display:none;" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr($site_title ?: __('Video', 'block-startup-theme')); ?>" data-lenis-prevent="">
            <div class="video-popup">
                <button type="button" class="close-popup" aria-label="<?php esc_attr_e('Close video', 'block-startup-theme'); ?>">&times;</button>
                <?php echo $site_video_html_popup; // Escaped when built above. ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>
