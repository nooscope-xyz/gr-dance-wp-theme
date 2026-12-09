<?php
/**
 * Title: Section: heading and introduction
 * Slug: dora-stratou/section-intro
 * Categories: dora-stratou
 * Keywords: section, heading, intro
 * Description: A small label, a section heading and a lead paragraph. Start each part of a long page with it.
 *
 * @package DoraStratou
 */
?>
<!-- wp:group {"className":"ds-section","layout":{"type":"default"}} -->
<div class="wp-block-group ds-section">
<!-- wp:paragraph {"className":"lbl ds-kicker"} -->
<p class="lbl ds-kicker"><?php esc_html_e( 'Label', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Section heading', 'dora-stratou' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ds-lead"} -->
<p class="ds-lead"><?php esc_html_e( 'One or two sentences that say what this section is about.', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
