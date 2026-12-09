<?php
/**
 * "Find us": a map with pins and the addresses beside it, each with a Google
 * Maps directions link. Places on the same spot share one pin with all their
 * icons (Theatre + School). Used on the home page (all places) and on pages
 * whose "Map" box names one place.
 *
 * Args: places (string[]: theatre, school, association).
 * Map: Leaflet (bundled). Tiles: CARTO dark/light when a CARTO key is set in
 * the Customizer, otherwise OpenStreetMap tiles tinted by CSS. No Google
 * cookies. Without JS the address list still works.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_pins = ds_map_pins( (array) ( $args['places'] ?? array() ) );
if ( ! $ds_pins ) {
	return;
}
$ds_uid = 'ds-map-' . wp_unique_id();
$ds_one = 1 === count( $ds_pins );
?>
<section class="sec rule-top findus-sec" aria-labelledby="<?php echo esc_attr( $ds_uid ); ?>-title">
	<div class="wrap stack">
		<h2 class="h2 rv" id="<?php echo esc_attr( $ds_uid ); ?>-title"><?php echo esc_html( ds_mod( 'ds_map_title' ) ); ?></h2>
		<div class="findus<?php echo $ds_one ? ' findus--one' : ''; ?>">
			<div class="findus__map rv" id="<?php echo esc_attr( $ds_uid ); ?>" data-dir-label="<?php echo esc_attr( ds_mod( 'ds_map_directions' ) ); ?>" data-dir-hint="<?php esc_attr_e( 'opens Google Maps', 'dora-stratou' ); ?>" data-carto-key="<?php echo esc_attr( (string) get_theme_mod( 'ds_map_carto_key', '' ) ); ?>" data-pins="<?php echo esc_attr( wp_json_encode( array_map( static fn( $p ) => array( 'n' => $p['n'], 'icons' => $p['icons'], 'title' => $p['title'], 'lat' => $p['lat'], 'lng' => $p['lng'], 'dir' => $p['dir'] ), $ds_pins ) ) ); ?>" role="region" aria-label="<?php esc_attr_e( 'Map', 'dora-stratou' ); ?>"></div>
			<ol class="findus__list">
				<?php foreach ( $ds_pins as $ds_p ) : ?>
					<li class="findus__item rv" data-pin="<?php echo esc_attr( (string) $ds_p['n'] ); ?>">
						<span class="findus__n" aria-hidden="true">
							<?php foreach ( $ds_p['icons'] as $ds_icon ) : ?>
								<i><?php echo $ds_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- theme's own static SVG. ?></i>
							<?php endforeach; ?>
						</span>
						<span class="findus__body">
							<span class="findus__title"><?php echo esc_html( $ds_p['title'] ); ?></span>
							<span class="muted small"><?php echo ds_lines( $ds_p['address'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ds_lines. ?></span>
							<a class="lnk" href="<?php echo esc_url( $ds_p['dir'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ds_mod( 'ds_map_directions' ) ); ?><span class="screen-reader-text"> (<?php esc_html_e( 'opens Google Maps', 'dora-stratou' ); ?>)</span></a>
						</span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
