<?php
/**
 * The three places of the site, for maps: the Theatre and the School (same
 * venue on Philopappou Hill, same label, own icons) and the Association
 * (offices in Plaka). Names and addresses come from the footer fields,
 * coordinates from Customize → Dora Stratou → Map.
 *
 * Home: all three; places on the same spot share one pin with both icons.
 * Any page: pick one place in the page's "Map" box to show its own pin.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Place keys and their labels for the page "Map" box. */
function ds_place_choices(): array {
	return array(
		'theatre'     => __( 'Theatre', 'dora-stratou' ),
		'school'      => __( 'School', 'dora-stratou' ),
		'association' => __( 'Association', 'dora-stratou' ),
	);
}

/** @return array<string, array{key:string,icon:string,title:string,address:string,lat:float,lng:float,dir:string}> */
function ds_places(): array {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$coords = ds_map_coord_defaults();
	$icon   = static fn( string $f ) => (string) file_get_contents( DS_THEME_DIR . '/assets/img/icons/' . $f . '.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$spot   = static function ( string $key ) use ( $coords ): array {
		$lat = (float) get_theme_mod( 'ds_map_' . $key . '_lat', $coords[ 'ds_map_' . $key . '_lat' ] );
		$lng = (float) get_theme_mod( 'ds_map_' . $key . '_lng', $coords[ 'ds_map_' . $key . '_lng' ] );
		return array( $lat, $lng );
	};
	$defs  = array(
		'theatre'     => array( 'theatre', 'venue', 'ds_venue' ),
		'school'      => array( 'school', 'venue', 'ds_venue' ),
		'association' => array( 'office', 'office', 'ds_office' ),
	);
	$cache = array();
	foreach ( $defs as $key => [ $file, $coord_key, $prefix ] ) {
		[ $lat, $lng ] = $spot( $coord_key );
		$cache[ $key ] = array(
			'key'     => $key,
			'icon'    => $icon( $file ),
			'title'   => ds_mod( $prefix . '_title' ),
			'address' => ds_mod( $prefix . '_address' ),
			'lat'     => $lat,
			'lng'     => $lng,
			'dir'     => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $lat . ',' . $lng ),
		);
	}
	return $cache;
}

/**
 * Pins for a set of places. Places at the same coordinates share one pin
 * that shows every icon (e.g. Theatre + School).
 *
 * @param string[] $keys Place keys, in order.
 * @return array<int, array{n:int,keys:string[],icons:string[],title:string,address:string,lat:float,lng:float,dir:string}>
 */
function ds_map_pins( array $keys ): array {
	$places = ds_places();
	$pins   = array();
	foreach ( $keys as $key ) {
		if ( ! isset( $places[ $key ] ) ) {
			continue;
		}
		$p    = $places[ $key ];
		$spot = sprintf( '%.5f,%.5f', $p['lat'], $p['lng'] );
		if ( isset( $pins[ $spot ] ) ) {
			$pins[ $spot ]['keys'][]  = $key;
			$pins[ $spot ]['icons'][] = $p['icon'];
			continue;
		}
		$pins[ $spot ] = array(
			'keys'    => array( $key ),
			'icons'   => array( $p['icon'] ),
			'title'   => $p['title'],
			'address' => $p['address'],
			'lat'     => $p['lat'],
			'lng'     => $p['lng'],
			'dir'     => $p['dir'],
		);
	}
	$out = array();
	foreach ( array_values( $pins ) as $i => $pin ) {
		$out[] = array( 'n' => $i + 1 ) + $pin;
	}
	return $out;
}

/** The place chosen in a page's "Map" box, or ''. */
function ds_page_place( int $post_id ): string {
	$v = (string) get_post_meta( $post_id, 'ds_map_place', true );
	return array_key_exists( $v, ds_place_choices() ) ? $v : '';
}

/* Page meta: which place's map to show under the page. */
add_action(
	'init',
	static function () {
		register_post_meta(
			'page',
			'ds_map_place',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => static fn( $v ) => array_key_exists( (string) $v, ds_place_choices() ) ? (string) $v : '',
				'auth_callback'     => static fn() => current_user_can( 'edit_pages' ),
			)
		);
	}
);

add_action(
	'add_meta_boxes_page',
	static function () {
		add_meta_box(
			'ds_map_place',
			__( 'Map', 'dora-stratou' ),
			static function ( WP_Post $post ) {
				wp_nonce_field( 'ds_map_place', 'ds_map_place_nonce' );
				$cur = ds_page_place( $post->ID );
				echo '<label for="ds-map-place" class="screen-reader-text">' . esc_html__( 'Map under the page', 'dora-stratou' ) . '</label>';
				echo '<select id="ds-map-place" name="ds_map_place" class="widefat"><option value="">' . esc_html__( 'No map', 'dora-stratou' ) . '</option>';
				foreach ( ds_place_choices() as $k => $label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $cur, $k, false ), esc_html( $label ) );
				}
				echo '</select><p class="description">' . esc_html__( 'Shows a map with this place\'s pin and directions at the end of the page.', 'dora-stratou' ) . '</p>';
			},
			'page',
			'side'
		);
	}
);

add_action(
	'save_post_page',
	static function ( int $post_id ) {
		if ( ! isset( $_POST['ds_map_place_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ds_map_place_nonce'] ), 'ds_map_place' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		$v = isset( $_POST['ds_map_place'] ) ? sanitize_key( wp_unslash( $_POST['ds_map_place'] ) ) : '';
		update_post_meta( $post_id, 'ds_map_place', array_key_exists( $v, ds_place_choices() ) ? $v : '' );
	}
);

/** Whether the current view shows a map (for loading Leaflet). */
function ds_view_has_map(): bool {
	if ( is_front_page() ) {
		return (bool) get_theme_mod( 'ds_map_show', true );
	}
	return is_page() && '' !== ds_page_place( (int) get_queried_object_id() );
}

/** Print the map for the current page's chosen place, if any. */
function ds_page_map(): void {
	$place = is_page() ? ds_page_place( (int) get_the_ID() ) : '';
	if ( $place ) {
		get_template_part( 'template-parts/map', null, array( 'places' => array( $place ) ) );
	}
}
