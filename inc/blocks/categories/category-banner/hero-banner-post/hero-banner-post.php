<?php
/**
 * Block Name: Hero Banner – Single Post
 * Description: Single post banner showing title, author, date, categories, featured image and share links.
 * Block Keywords: hero, banner, post, single
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_block_opts = site_render_block_options($block, 'site_hero_banner_post');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block  block-banner-post m-block-0 d-flex flex-wrap flex-direction-row d-mt-0 d-pb-90 d-pt-200 bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

  <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?> d-flex flex-direction-column two-col d-gap-100">

  <?php
$current_post_id = get_the_ID();
$author_id = get_post_field('post_author', $current_post_id);
$author_name = get_the_author_meta('display_name', $author_id);
$publish_date = get_the_date('j F Y', $current_post_id);
$read_time = function_exists('get_reading_time') ? sprintf('%d Min Read', get_reading_time($current_post_id)) : '';
$featured_image = get_the_post_thumbnail_url($current_post_id, 'full');
$category_list = get_the_category($current_post_id);
$category_name = !empty($category_list) ? $category_list[0]->name : '';
?>

<div class="banner-post-title">
  <ul>
    <?php if ($category_name): ?>
    <li>
      <p><?php echo esc_html($category_name); ?></p>
    </li>
    <?php endif; ?>
    <?php if ($read_time): ?>
    <li>
      <span><?php echo esc_html($read_time); ?></span>
    </li>
    <?php endif; ?>
  </ul>
  <h2><?php echo esc_html(get_the_title($current_post_id)); ?></h2>
</div>

<?php if ($featured_image): ?>
<figure class="radius-30 overflow-hidden post-banner-image">
  <img class="image-cover" src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title($current_post_id)); ?>" />
</figure>
<?php endif; ?>

<div class="banner-post-details">
  <div class="post-left">
    <div class="post-author">
      <p>Published in</p>
      <p>    <?php 
      $categories = get_the_category($current_post_id);
      if ( ! empty( $categories ) ) {
          $cat_names = wp_list_pluck($categories, 'name');
          echo esc_html( implode(', ', $cat_names) );
      }
    ?></p>
    </div>
    <div class="post-date">
      <p>Published on</p>
      <p><?php echo esc_html($publish_date); ?></p>
    </div>
  </div>
  <div class="post-right link-share">
  <?php
 $site_preferred_order = ['copy','twitter', 'facebook', 'linkedin'];
 echo site_render_social_share_links($site_preferred_order, $site_preferred_order);
 ?>
  </div>
</div>

</div>
</section>