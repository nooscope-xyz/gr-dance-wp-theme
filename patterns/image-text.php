<?php
/**
 * Title: Image with text
 * Slug: dora-stratou/image-text
 * Categories: dora-stratou
 * Keywords: image, photo, media, text
 * Description: A photo beside a short text (stacks on mobile). For history, the founder, the costume collection.
 *
 * @package DoraStratou
 */
?>
<!-- wp:media-text {"mediaType":"image","mediaWidth":45,"className":"ds-media-text alignwide","isStackedOnMobile":true} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile ds-media-text" style="grid-template-columns:45% auto"><figure class="wp-block-media-text__media"></figure><div class="wp-block-media-text__content">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Heading', 'dora-stratou' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Text next to the photo.', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
</div></div>
<!-- /wp:media-text -->
