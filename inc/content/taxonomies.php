<?php
/**
 * Shared taxonomies for Lessons (ds_course) and Programme (ds_event).
 *
 * ds_location  Where it happens: Filopappou Hill (theatre and school hall),
 *              Plaka (offices: heritage, lectures, embroidery), Online.
 * ds_audience  Who it is for: adults, children, teens, schools, agencies,
 *              researchers.
 *
 * Both are public with query vars, so the programme archive filters with
 * ?location=plaka or ?audience=children.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

function ds_default_locations(): array {
	return array(
		'filopappou' => __( 'Filopappou Hill', 'dora-stratou' ),
		'plaka'      => __( 'Plaka', 'dora-stratou' ),
		'online'     => __( 'Online', 'dora-stratou' ),
	);
}

function ds_default_audiences(): array {
	return array(
		'adults'      => __( 'Adults', 'dora-stratou' ),
		'children'    => __( 'Children', 'dora-stratou' ),
		'teens'       => __( 'Teens', 'dora-stratou' ),
		'schools'     => __( 'Schools', 'dora-stratou' ),
		'agencies'    => __( 'Agencies', 'dora-stratou' ),
		'researchers' => __( 'Researchers', 'dora-stratou' ),
	);
}

add_action(
	'init',
	static function () {
		$common = array(
			'public'            => true,
			'publicly_queryable'=> true,
			'hierarchical'      => true, // Checkbox UI in the editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		);
		register_taxonomy(
			'ds_location',
			array( 'ds_course', 'ds_event' ),
			$common + array(
				'labels'    => array(
					'name'          => __( 'Locations', 'dora-stratou' ),
					'singular_name' => __( 'Location', 'dora-stratou' ),
					'add_new_item'  => __( 'Add location', 'dora-stratou' ),
				),
				'query_var' => 'location',
			)
		);
		register_taxonomy(
			'ds_audience',
			array( 'ds_course', 'ds_event' ),
			$common + array(
				'labels'    => array(
					'name'          => __( 'Audiences', 'dora-stratou' ),
					'singular_name' => __( 'Audience', 'dora-stratou' ),
					'add_new_item'  => __( 'Add audience', 'dora-stratou' ),
				),
				'query_var' => 'audience',
			)
		);
	},
	9
);

/** Create the default terms once (also on sites activated before v0.8). */
function ds_seed_shared_terms(): void {
	foreach ( array( 'ds_location' => ds_default_locations(), 'ds_audience' => ds_default_audiences() ) as $tax => $terms ) {
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $tax ) ) {
				wp_insert_term( $name, $tax, array( 'slug' => $slug ) );
			}
		}
	}
}
add_action(
	'admin_init',
	static function () {
		if ( (int) get_option( 'ds_terms_version', 0 ) < 1 ) {
			ds_seed_shared_terms();
			update_option( 'ds_terms_version', 1 );
		}
	}
);

/** First location term of an entry, or null. */
function ds_entry_location( int $post_id ): ?WP_Term {
	$terms = get_the_terms( $post_id, 'ds_location' );
	return is_array( $terms ) && $terms ? $terms[0] : null;
}
