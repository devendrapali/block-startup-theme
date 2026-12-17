<?php
/**
 * Block Name: Team Cards
 * Description: Grid of selected team members with photo and position.
 * Block Keywords: team, people, staff, cards
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// === Block Options ===
$site_opts = site_render_block_options($block, 'site_teams_card');

if ( ! empty( $site_opts['style'] ) ) {
    site_add_block_style( $site_opts['style'] );
}

$site_parallax_class = !empty($site_opts['parallax_enabled']) ? 'bg-parallax' : '';



// === ACF Fields ===
$site_heading = get_field('heading');
$site_team_members = get_field('select_team_member');
$site_team_members = is_array($site_team_members) ? array_filter($site_team_members) : [];
?>

<section id="<?php echo esc_attr($site_opts['id'] ?? ''); ?>" class="custom-block block-teams-card d-space-200 light-bg top-curve curve-up curve-bg-white bottom-curve <?php echo esc_attr($site_parallax_class) ?>">

<?php 

if (!empty($site_opts['parallax_enabled'])) {
    site_add_block_parallax($site_opts['parallax_image'], $site_opts['parallax_position'] ?? 'center');
}
?>

<div class="content-wrap wrap <?php echo esc_attr($site_opts['class'] ?? '') ?> d-flex flex-direction-column">
        <?php if ( $site_heading ) : ?>
        <div class="text-wrapper d-flex align-left d-mb-50">
            <h2 class="section-title"><?php echo esc_html($site_heading); ?></h2>
        </div>
        <?php endif; ?>

        <div class="teams-card-wrapper d-flex align-items flex-direction-row flex-wrap d-gap-30">
            <?php if ( $site_team_members ) : ?>
                <?php foreach ( $site_team_members as $site_post ) :
                    // Relationship returns post objects, but accept IDs too.
                    $site_post_id = $site_post instanceof WP_Post ? $site_post->ID : (int) $site_post;
                    if ( ! $site_post_id ) {
                        continue;
                    }
                    $site_name     = get_the_title($site_post_id);
                    $site_position = get_field('position', $site_post_id);
                    $site_image    = get_field('image', $site_post_id);

                    $site_image_url = '';
                    $site_image_alt = '';
                    if ( is_array($site_image) ) {
                        $site_image_url = $site_image['url'] ?? '';
                        $site_image_alt = $site_image['alt'] ?? '';
                    } elseif ( is_numeric($site_image) ) {
                        $site_image_url = (string) wp_get_attachment_image_url((int) $site_image, 'large');
                        $site_image_alt = (string) get_post_meta((int) $site_image, '_wp_attachment_image_alt', true);
                    } elseif ( is_string($site_image) ) {
                        $site_image_url = $site_image;
                    }
                    $site_image_alt = $site_image_alt ?: $site_name;
                ?>
                    <div class="team-card">
                        <figure class="team-card-img light-green-plus-icon">
                            <?php if ( $site_image_url ) : ?>
                                <img class="image-cover" src="<?php echo esc_url($site_image_url); ?>" alt="<?php echo esc_attr($site_image_alt); ?>" loading="lazy">
                            <?php endif; ?>
                        </figure>
                        <div class="team-card-content  primary-bg">
                            <h3 class="team-card-name"><?php echo esc_html($site_name); ?></h3>
                            <?php if ( $site_position ) : ?>
                                <p class="team-card-position"><?php echo esc_html($site_position); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p><?php echo esc_html__('No team members found.', 'block-startup-theme'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>


