<?php
/**
 * Block Name: Post Share
 * Description: Social share links for the current post.
 * Block Keywords: share, social, post
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
?>
<div class="link-share-right">
<?php 
 $site_preferred_order = ['twitter', 'facebook', 'linkedin','copy'];
 echo site_render_social_share_links($site_preferred_order, $site_preferred_order);
 ?>

</div>