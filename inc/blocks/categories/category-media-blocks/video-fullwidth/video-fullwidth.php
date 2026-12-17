<?php
/*
Block Name: Video Fullwidth
Block Keywords: video, fullwidth, site
*/



// Fetch ACF fields
$site_title           = get_field('title') ?? '';
$selected_platform     = get_field('select_platform') ?? 'self_hosted';
$youtube_url           = get_field('youtube_url') ?? '';
$vimeo_url             = get_field('vimeo_url') ?? '';
$self_hosted_url       = get_field('self_hosted') ?? '';
$site_icon            = get_field('icon') ?? ''; // Image field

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

$site_block_opts      = site_render_block_options($block, 'site_video_fullwidth');

// Add styles globally
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Detect video source
$site_video_html = '';

if ($selected_platform === 'youtube' && !empty($youtube_url)) {
    // Extract YouTube ID from any format
    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([^&?]+)/', $youtube_url, $matches)) {
        $youtube_id = $matches[1];
        $site_video_html = '<iframe id="site-inline-video" class="site-inline-player" width="100%" height="675" src="https://www.youtube.com/embed/' . esc_attr($youtube_id) . '?rel=0&autoplay=0&mute=1&loop=1' . esc_attr($youtube_id) . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
            $site_video_html_popup ='';
    }

} elseif ($selected_platform === 'vimeo' && !empty($vimeo_url)) {
    if (preg_match('/vimeo\.com\/(\d+)/', $vimeo_url, $matches)) {
        $vimeo_id = $matches[1];
        $site_video_html = '<iframe id="site-inline-video" class="site-inline-player" width="100%" height="675" src="https://player.vimeo.com/video/' . esc_attr($vimeo_id) . '?autoplay=1&muted=1&loop=1" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
            $site_video_html_popup ='';
    }

} elseif ($selected_platform === 'self_hosted' && !empty($self_hosted_url)) {
    $site_video_html = '<video class="radius-40" autoplay loop muted playsinline width="100%">
        <source src="' . esc_url($self_hosted_url) . '" type="video/mp4">
        Your browser does not support the video tag.
    </video>';
    $site_video_html_popup = '<video class="popup-video" controls>
    <source src="' . esc_url($self_hosted_url) . '" type="video/mp4">
    Your browser does not support the video tag.
</video>';
}

if (empty($site_video_html)) {
    $site_video_html = '<p class="no-video">No valid video source provided.</p>';
}

//echo $site_block_opts['style']; 
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block bg-<?= esc_attr($site_block_opts['opts']['background']) ?> video-fullwidth <?= esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>    
<div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">
        <div class="video-wrapper" data-video-platform="<?= esc_attr($selected_platform); ?>">

            <!-- Dynamically Loaded Video -->
            <?= $site_video_html; ?>

            <div class="video-info d-flex">
                <div class="video-title d-flex align-center justify-center">
                   <figure><img src="/wp-content/uploads/2025/10/site-icon.svg" alt="logo"></figure> 
                    <?php if ($site_title): ?>
                        <p><?= esc_html($site_title) ?></p>
                    <?php endif; ?>
                </div>

                <div class="video-control d-flex align-center justify-center js-video-control">
                    <svg class="play" width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 7.00049C12 7.34421 11.8125 7.68794 11.5 7.84418L1.5 13.8438C1.34375 13.9375 1.1875 14 1 14C0.84375 14 0.65625 13.9688 0.5 13.875C0.1875 13.6875 0 13.375 0 13.0001V1.0009C0 0.625929 0.1875 0.31345 0.5 0.125963C0.8125 -0.0615236 1.21875 -0.0302758 1.5 0.157211L11.5 6.15679C11.8125 6.31303 12 6.65676 12 7.00049Z" fill="white" />
                    </svg>

                    <svg class="pause" width="20" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.163 3.819C5 4.139 5 4.559 5 5.4v13.2c0 .84 0 1.26.163 1.581a1.5 1.5 0 0 0 .656.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .656-.656c.163-.32.163-.74.163-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C8.861 3 8.441 3 7.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.656.656zm9 0C14 4.139 14 4.559 14 5.4v13.2c0 .84 0 1.26.164 1.581a1.5 1.5 0 0 0 .655.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .655-.656c.164-.32.164-.74.164-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C17.861 3 17.441 3 16.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.655.656z" fill="#FFFFFF"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="video-popup-overlay" style="display:none;" data-lenis-prevent="">
    <div class="video-popup">
        <span class="close-popup">&times;</span>

        <?php if (!empty($site_video_html_popup)) : ?>
            <?= $site_video_html_popup; ?>
        <?php else : ?>
            <p class="no-video">No valid video source provided.</p>
        <?php endif; ?>
    </div>
</div>


    </div>
</section>