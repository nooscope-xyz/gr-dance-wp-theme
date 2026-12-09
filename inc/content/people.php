<?php
/**
 * People of the Association: founder, president, administration, associates.
 *
 * ds_person  One person. Title = name, featured image = photo, excerpt = short
 *            lead, content = bio (featured people only). Order = "Order" field
 *            (page attributes), lowest first.
 * ds_group   Where the person is listed (Administration, Close associates …).
 *            Staff can add groups; each has an order number.
 *
 * Featured people get their own large section at the top of the People page
 * template, in their order; everyone else is shown in their group's grid.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Groups created on activation. Slugs are stable keys. */
function ds_people_default_groups(): array {
	return array(
		'board'      => array( __( 'Administration', 'dora-stratou' ), 10 ),
		'associates' => array( __( 'Close associates', 'dora-stratou' ), 20 ),
	);
}

function ds_core_person_fields(): array {
	return array(
		'ds_role'          => array(
			'label' => __( 'Role (optional)', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Shown under the name, e.g. "Secretary General". Leave empty for no role.', 'dora-stratou' ),
		),
		'ds_featured'      => array(
			'label' => __( 'Featured: own large section at the top of the People page', 'dora-stratou' ),
			'type'  => 'bool',
		),
		'ds_kicker'        => array(
			'label' => __( 'Featured: small label above the name', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "Founder · 1903 – 1988" or "President · since 1987". The part before "·" is also the link in the page menu. Empty = the role.', 'dora-stratou' ),
		),
		'ds_facts'         => array(
			'label' => __( 'Featured: key facts', 'dora-stratou' ),
			'type'  => 'textarea',
			'help'  => __( 'One per line, number = text. e.g. "1953 = Founding of the company". Up to four look best.', 'dora-stratou' ),
		),
		'ds_photo_caption' => array(
			'label' => __( 'Featured: photo caption', 'dora-stratou' ),
			'type'  => 'text',
		),
		'ds_more_url'      => array(
			'label' => __( 'Featured: "Read more" link', 'dora-stratou' ),
			'type'  => 'url',
			'help'  => __( 'Optional, e.g. a page with the full biography.', 'dora-stratou' ),
		),
	);
}

function ds_people_register(): void {
	register_post_type(
		'ds_person',
		array(
			'labels'             => array(
				'name'               => __( 'People', 'dora-stratou' ),
				'singular_name'      => __( 'Person', 'dora-stratou' ),
				'add_new_item'       => __( 'Add person', 'dora-stratou' ),
				'edit_item'          => __( 'Edit person', 'dora-stratou' ),
				'all_items'          => __( 'All people', 'dora-stratou' ),
				'search_items'       => __( 'Search people', 'dora-stratou' ),
				'not_found'          => __( 'No people found.', 'dora-stratou' ),
				'featured_image'     => __( 'Photo', 'dora-stratou' ),
				'set_featured_image' => __( 'Set photo', 'dora-stratou' ),
				'menu_name'          => __( 'People', 'dora-stratou' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'publicly_queryable' => false,
			'exclude_from_search' => true,
			'menu_icon'          => 'dashicons-groups',
			'menu_position'      => 7,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
		)
	);

	register_taxonomy(
		'ds_group',
		array( 'ds_person' ),
		array(
			'labels'            => array(
				'name'          => __( 'Groups', 'dora-stratou' ),
				'singular_name' => __( 'Group', 'dora-stratou' ),
				'add_new_item'  => __( 'Add group', 'dora-stratou' ),
				'edit_item'     => __( 'Edit group', 'dora-stratou' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
		)
	);

	register_term_meta(
		'ds_group',
		'ds_order',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 50,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => static fn() => current_user_can( 'manage_categories' ),
		)
	);
}
add_action( 'init', 'ds_people_register' );

/** Create the default groups if they are missing. Safe to run more than once. */
function ds_people_seed_groups(): void {
	foreach ( ds_people_default_groups() as $slug => [ $name, $order ] ) {
		if ( ! term_exists( $slug, 'ds_group' ) ) {
			$t = wp_insert_term( $name, 'ds_group', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $t ) ) {
				update_term_meta( $t['term_id'], 'ds_order', $order );
			}
		}
	}
}

/* ------------------------------------------------------------------ */
/* Admin: group order field, list columns, sort by order               */
/* ------------------------------------------------------------------ */

add_action(
	'ds_group_add_form_fields',
	static function () {
		printf(
			'<div class="form-field"><label for="ds-order">%s</label><input type="number" min="0" name="ds_order" id="ds-order" value="50"><p>%s</p></div>',
			esc_html__( 'Order', 'dora-stratou' ),
			esc_html__( 'Groups are shown lowest number first.', 'dora-stratou' )
		);
	}
);
add_action(
	'ds_group_edit_form_fields',
	static function ( WP_Term $term ) {
		printf(
			'<tr class="form-field"><th scope="row"><label for="ds-order">%s</label></th><td><input type="number" min="0" name="ds_order" id="ds-order" value="%d"><p class="description">%s</p></td></tr>',
			esc_html__( 'Order', 'dora-stratou' ),
			(int) get_term_meta( $term->term_id, 'ds_order', true ),
			esc_html__( 'Groups are shown lowest number first.', 'dora-stratou' )
		);
	}
);
$ds_save_group_order = static function ( int $term_id ) {
	// The core term forms carry their own nonce, checked before these hooks run.
	if ( isset( $_POST['ds_order'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_term_meta( $term_id, 'ds_order', absint( $_POST['ds_order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
};
add_action( 'created_ds_group', $ds_save_group_order );
add_action( 'edited_ds_group', $ds_save_group_order );

add_filter(
	'manage_ds_person_posts_columns',
	static function ( array $cols ): array {
		$out = array();
		foreach ( $cols as $k => $v ) {
			if ( 'title' === $k ) {
				$out['ds_photo'] = '<span class="screen-reader-text">' . esc_html__( 'Photo', 'dora-stratou' ) . '</span>';
			}
			$out[ $k ] = $v;
			if ( 'title' === $k ) {
				$out['ds_role']     = __( 'Role', 'dora-stratou' );
				$out['menu_order']  = __( 'Order', 'dora-stratou' );
				$out['ds_featured'] = __( 'Featured', 'dora-stratou' );
			}
		}
		unset( $out['date'] );
		return $out;
	}
);
add_action(
	'manage_ds_person_posts_custom_column',
	static function ( string $col, int $post_id ) {
		switch ( $col ) {
			case 'ds_photo':
				echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'width:48px;height:48px;object-fit:cover;border-radius:50%' ) );
				break;
			case 'ds_role':
				echo esc_html( (string) get_post_meta( $post_id, 'ds_role', true ) );
				break;
			case 'menu_order':
				echo (int) get_post_field( 'menu_order', $post_id );
				break;
			case 'ds_featured':
				echo get_post_meta( $post_id, 'ds_featured', true ) ? '★' : '';
				break;
		}
	},
	10,
	2
);
add_filter(
	'manage_edit-ds_person_sortable_columns',
	static function ( array $cols ): array {
		$cols['menu_order'] = 'menu_order';
		return $cols;
	}
);
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() && $q->is_main_query() && 'ds_person' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/* ------------------------------------------------------------------ */
/* Queries for the template                                            */
/* ------------------------------------------------------------------ */

/** @return WP_Post[] */
function ds_people_query( array $args = array() ): array {
	return get_posts(
		array_merge(
			array(
				'post_type'      => 'ds_person',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'no_found_rows'  => true,
			),
			$args
		)
	);
}

/** Featured people, in order. */
function ds_people_featured(): array {
	return ds_people_query(
		array(
			'meta_key'   => 'ds_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Groups in order, each with its people who are not featured.
 *
 * @return array<int, array{term: WP_Term, people: WP_Post[]}>
 */
function ds_people_groups(): array {
	$terms = get_terms(
		array(
			'taxonomy'   => 'ds_group',
			'hide_empty' => true,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( WP_Term $a, WP_Term $b ): int {
			$oa = (int) get_term_meta( $a->term_id, 'ds_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'ds_order', true );
			return $oa <=> $ob ?: strcmp( $a->name, $b->name );
		}
	);
	$out = array();
	foreach ( $terms as $t ) {
		$people = array_values(
			array_filter(
				ds_people_query(
					array(
						'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
							array(
								'taxonomy'         => 'ds_group',
								'terms'            => $t->term_id,
								'include_children' => false,
							),
						),
					)
				),
				static fn( WP_Post $p ) => ! get_post_meta( $p->ID, 'ds_featured', true )
			)
		);
		if ( $people ) {
			$out[] = array(
				'term'   => $t,
				'people' => $people,
			);
		}
	}
	return $out;
}

/** Key facts of a featured person: "number = text" per line. */
function ds_person_facts( int $post_id ): array {
	$facts = array();
	foreach ( preg_split( '/\R/u', (string) get_post_meta( $post_id, 'ds_facts', true ) ) as $line ) {
		$parts = array_map( 'trim', explode( '=', $line, 2 ) );
		if ( '' !== $parts[0] ) {
			$facts[] = array(
				'num'  => $parts[0],
				'text' => $parts[1] ?? '',
			);
		}
	}
	return $facts;
}

/** Initials for a person without a photo. */
function ds_person_initials( string $name ): string {
	$words = preg_split( '/\s+/u', trim( $name ) );
	$first = mb_substr( $words[0] ?? '', 0, 1 );
	$last  = count( $words ) > 1 ? mb_substr( end( $words ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/** Photo frame from the Customizer: round, arch or square. */
function ds_people_frame(): string {
	$f = get_theme_mod( 'ds_people_frame', 'round' );
	return in_array( $f, array( 'round', 'arch', 'square' ), true ) ? $f : 'round';
}

/** Label of a featured person: the kicker, else the role, else the name. */
function ds_person_kicker( WP_Post $p ): string {
	$k = trim( (string) get_post_meta( $p->ID, 'ds_kicker', true ) );
	if ( '' === $k ) {
		$k = trim( (string) get_post_meta( $p->ID, 'ds_role', true ) );
	}
	return $k;
}

/** Short label for the page menu: the kicker up to the first "·". */
function ds_person_nav_label( WP_Post $p ): string {
	$k = ds_person_kicker( $p );
	$k = trim( explode( '·', $k )[0] );
	return '' !== $k ? $k : get_the_title( $p );
}

/** Photo of a person, or a placeholder with initials. */
function ds_person_photo( WP_Post $p, string $size, string $class ): string {
	$name = get_the_title( $p );
	if ( has_post_thumbnail( $p ) ) {
		$img = get_the_post_thumbnail(
			$p,
			$size,
			array(
				'alt'     => $name,
				'loading' => 'lazy',
			)
		);
		return '<span class="' . esc_attr( $class ) . '">' . $img . '</span>';
	}
	return '<span class="' . esc_attr( $class . ' person-photo--empty' ) . '" role="img" aria-label="' . esc_attr( $name ) . '"><span class="serif" aria-hidden="true">' . esc_html( ds_person_initials( $name ) ) . '</span></span>';
}
