<?php
/**
 * "Find us": map with two pins (theatre and school, offices) and the two
 * addresses beside it, each with a Google Maps directions link.
 * Pins: simplified ancient theatre and office building icons (assets/img/icons).
 * Map: Leaflet (bundled). Tiles: CARTO dark/light when a CARTO key is set in
 * the Customizer (required by CARTO since 25 Sep 2026), otherwise the
 * OpenStreetMap standard tiles, tinted by CSS. No Google cookies. Without JS the address list still works.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

if ( ! get_theme_mod( 'ds_map_show', true ) ) {
	return;
}

$ds_coords = ds_map_coord_defaults();
$ds_pins   = array();
$ds_icons  = array(
	'venue'  => (string) file_get_contents( DS_THEME_DIR . '/assets/img/icons/theatre.svg' ), // phpcs:ignore WordPress.WP.AlternativeFunctions
	'office' => (string) file_get_contents( DS_THEME_DIR . '/assets/img/icons/office.svg' ), // phpcs:ignore WordPress.WP.AlternativeFunctions
);
foreach ( array(
	'venue'  => 'ds_venue',
	'office' => 'ds_office',
) as $ds_key => $ds_prefix ) {
	$ds_lat    = (float) get_theme_mod( 'ds_map_' . $ds_key . '_lat', $ds_coords[ 'ds_map_' . $ds_key . '_lat' ] );
	$ds_lng    = (float) get_theme_mod( 'ds_map_' . $ds_key . '_lng', $ds_coords[ 'ds_map_' . $ds_key . '_lng' ] );
	$ds_pins[] = array(
		'key'     => $ds_key,
		'n'       => count( $ds_pins ) + 1,
		'icon'    => $ds_icons[ $ds_key ],
		'title'   => ds_mod( $ds_prefix . '_title' ),
		'address' => ds_mod( $ds_prefix . '_address' ),
		'lat'     => $ds_lat,
		'lng'     => $ds_lng,
		'dir'     => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $ds_lat . ',' . $ds_lng ),
	);
}
?>
<section class="sec rule-top" aria-labelledby="map-title">
	<div class="wrap stack">
		<h2 class="h2 rv" id="map-title"><?php echo esc_html( ds_mod( 'ds_map_title' ) ); ?></h2>
		<div class="findus">
			<div class="findus__map rv" id="ds-map" data-dir-label="<?php echo esc_attr( ds_mod( 'ds_map_directions' ) ); ?>" data-dir-hint="<?php esc_attr_e( 'opens Google Maps', 'dora-stratou' ); ?>" data-carto-key="<?php echo esc_attr( (string) get_theme_mod( 'ds_map_carto_key', '' ) ); ?>" data-pins="<?php echo esc_attr( wp_json_encode( array_map( static fn( $p ) => array( 'n' => $p['n'], 'icon' => $p['icon'], 'title' => $p['title'], 'lat' => $p['lat'], 'lng' => $p['lng'], 'dir' => $p['dir'] ), $ds_pins ) ) ); ?>" role="region" aria-label="<?php esc_attr_e( 'Map', 'dora-stratou' ); ?>"></div>
			<ol class="findus__list">
				<?php foreach ( $ds_pins as $ds_p ) : ?>
					<li class="findus__item rv" data-pin="<?php echo esc_attr( (string) $ds_p['n'] ); ?>">
						<span class="findus__n" aria-hidden="true"><?php echo $ds_p['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- theme's own static SVG. ?></span>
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
