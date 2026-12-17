<?php
/**
 * Block Name: Custom Embed
 * Description: Embeds an external player (e.g. Spotify, podcast) via iframe URL.
 * Block Keywords: embed, iframe, music, podcast
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_block_opts = site_render_block_options($block, 'site_custom_embed');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$embed_url = get_field('embed_url');

// Only allow https URLs in the iframe.
$site_embed_src = is_string($embed_url) ? esc_url(trim($embed_url), ['https']) : '';

if (empty($site_embed_src)) {
    return;
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block block-custom-embed d-flex flex-wrap flex-direction-row bg-none d-mt-0 bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? '') ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">
        <div class="embed-link">
            <iframe data-testid="embed-iframe" title="<?php echo esc_attr__('Embedded content', 'block-startup-theme'); ?>" style="border-radius:12px" src="<?php echo $site_embed_src; ?>" width="100%" height="152" frameborder="0" allowfullscreen allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
        </div>
    </div>
</section>
