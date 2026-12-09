<?php
/**
 * Title: In-page menu
 * Slug: dora-stratou/page-subnav
 * Categories: dora-stratou
 * Keywords: menu, anchors, navigation, sections
 * Description: Links to the sections of a long page (The performance · Repertory · The company · Visit). Give each section heading an HTML anchor (Advanced → HTML anchor) and link to #that-anchor.
 *
 * @package DoraStratou
 */
?>
<!-- wp:group {"className":"ds-subnav","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group ds-subnav">
<!-- wp:paragraph -->
<p><a href="#performance"><?php esc_html_e( 'The performance', 'dora-stratou' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#repertory"><?php esc_html_e( 'Repertory', 'dora-stratou' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#company"><?php esc_html_e( 'The company', 'dora-stratou' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#visit"><?php esc_html_e( 'Visit', 'dora-stratou' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
