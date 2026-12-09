<?php
/**
 * Title: Downloads
 * Slug: dora-stratou/downloads
 * Categories: dora-stratou
 * Keywords: pdf, download, file, timetable, rules, information sheet
 * Description: A box of documents to download, e.g. the timetable PDF, the school rules or the information sheet for agencies. Select a line and link it to the file in the Media Library.
 *
 * @package DoraStratou
 */
?>
<!-- wp:group {"className":"ds-downloads","layout":{"type":"default"}} -->
<div class="wp-block-group ds-downloads">
<!-- wp:paragraph {"className":"lbl"} -->
<p class="lbl"><?php esc_html_e( 'Downloads', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"ds-downloads__list"} -->
<ul class="wp-block-list ds-downloads__list">
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Timetable 2026–2027 (PDF)', 'dora-stratou' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'School rules (PDF)', 'dora-stratou' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
