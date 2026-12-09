<?php
/**
 * Title: Fact strip
 * Slug: dora-stratou/facts
 * Categories: dora-stratou
 * Keywords: facts, season, dates, tickets, times
 * Description: Key facts side by side (label above, value below), e.g. the season block of the Theatre page: dates, days and times, duration, tickets, seats.
 *
 * @package DoraStratou
 */
$ds_items = array(
	array( __( 'Season', 'dora-stratou' ), __( '28 May – 19 September', 'dora-stratou' ) ),
	array( __( 'Performances', 'dora-stratou' ), __( 'Thu–Fri 21:30 · Sat–Sun 20:30', 'dora-stratou' ) ),
	array( __( 'Tickets', 'dora-stratou' ), __( '€20 · children €10', 'dora-stratou' ) ),
);
?>
<!-- wp:group {"className":"ds-facts","layout":{"type":"default"}} -->
<div class="wp-block-group ds-facts">
<?php foreach ( $ds_items as $ds_item ) : ?>
<!-- wp:group {"className":"ds-fact","layout":{"type":"default"}} -->
<div class="wp-block-group ds-fact">
<!-- wp:paragraph {"className":"lbl"} -->
<p class="lbl"><?php echo esc_html( $ds_item[0] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ds-fact__value"} -->
<p class="ds-fact__value"><?php echo esc_html( $ds_item[1] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
