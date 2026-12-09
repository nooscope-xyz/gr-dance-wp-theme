<?php
/**
 * Query helpers for programme entries.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Today in the site timezone (Europe/Athens in production). */
function ds_core_today(): string {
	return wp_date( 'Y-m-d' );
}

/**
 * Upcoming or running programme entries, soonest first.
 *
 * @param array $args {
 *     @type string[] $kinds    Kind keys (show, class, workshop). Empty = all.
 *     @type int      $limit    Default 6.
 *     @type bool     $featured Only featured entries.
 * }
 */
function ds_core_upcoming_events( array $args = array() ): WP_Query {
	$args  = wp_parse_args(
		$args,
		array(
			'kinds'    => array(),
			'limit'    => 6,
			'featured' => false,
		)
	);
	$today = ds_core_today();

	$meta = array(
		'relation'   => 'AND',
		'start'      => array(
			'key'  => 'ds_start',
			'type' => 'CHAR',
		),
		array(
			'relation' => 'OR',
			array(
				'key'     => 'ds_start',
				'value'   => $today,
				'compare' => '>=',
				'type'    => 'CHAR', // ISO dates sort as text.
			),
			array(
				'key'     => 'ds_end',
				'value'   => $today,
				'compare' => '>=',
				'type'    => 'CHAR', // ISO dates sort as text.
			),
		),
	);
	if ( $args['featured'] ) {
		$meta[] = array(
			'key'   => 'ds_featured',
			'value' => '1',
		);
	}

	$q = array(
		'post_type'           => 'ds_event',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $args['limit'],
		'ignore_sticky_posts' => true,
		'meta_query'          => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'             => array( 'start' => 'ASC' ),
	);
	if ( $args['kinds'] ) {
		$q['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'ds_kind',
				'field'    => 'slug',
				'terms'    => ds_core_kind_slugs_for_current_language( (array) $args['kinds'] ),
			),
		);
	}
	return new WP_Query( apply_filters( 'ds_core_upcoming_events_query', $q, $args ) );
}

/**
 * The kind of an entry: a stable key (slug of the default-language term)
 * plus the display name in the current language.
 *
 * @return array{key:string,name:string}|null
 */
function ds_core_event_kind( int $post_id ): ?array {
	$terms = get_the_terms( $post_id, 'ds_kind' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	$term = $terms[0];
	$key  = ds_core_event_kind_from_term( $term );
	return array(
		'key'  => $key,
		'name' => $term->name,
	);
}

/**
 * Map kind keys to the term slugs used in the current language
 * (Polylang free gives translated terms their own slugs).
 */
function ds_core_kind_slugs_for_current_language( array $keys ): array {
	if ( ! function_exists( 'pll_get_term' ) ) {
		return $keys;
	}
	$out = array();
	foreach ( $keys as $key ) {
		// 'lang' => '' tells Polylang not to filter by the current language.
		$found = get_terms(
			array(
				'taxonomy'   => 'ds_kind',
				'slug'       => $key,
				'hide_empty' => false,
				'number'     => 1,
				'lang'       => '',
			)
		);
		$term  = ( $found && ! is_wp_error( $found ) ) ? $found[0] : null;
		if ( ! $term ) {
			$out[] = $key;
			continue;
		}
		$tr    = pll_get_term( $term->term_id );
		$t     = $tr ? get_term( $tr, 'ds_kind' ) : null;
		$out[] = ( $t && ! is_wp_error( $t ) ) ? $t->slug : $key;
	}
	return $out;
}

/*
 * Programme archive and kind pages list upcoming and running entries,
 * soonest first. ?past=1 shows past entries, newest first.
 */
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( $q->is_tax( array( 'ds_location', 'ds_audience' ) ) && ! $q->get( 'post_type' ) ) {
			$q->set( 'post_type', 'ds_event' ); // ?location= / ?audience= list the programme.
		}
		if ( ! $q->is_post_type_archive( 'ds_event' ) && ! $q->is_tax( array( 'ds_kind', 'ds_location', 'ds_audience' ) ) ) {
			return;
		}
		$today = ds_core_today();
		$past  = ! empty( $_GET['past'] ); // phpcs:ignore WordPress.Security.NonceVerification
		$q->set( 'posts_per_page', 20 );
		if ( $past ) {
			$q->set(
				'meta_query',
				array(
					'start' => array(
						'key'     => 'ds_start',
						'value'   => $today,
						'compare' => '<',
						'type'    => 'CHAR', // ISO dates sort as text.
					),
				)
			);
			$q->set( 'orderby', array( 'start' => 'DESC' ) );
			return;
		}
		$q->set(
			'meta_query',
			array(
				'relation' => 'AND',
				'start'    => array(
					'key'  => 'ds_start',
					'type' => 'CHAR',
				),
				array(
					'relation' => 'OR',
					array(
						'key'     => 'ds_start',
						'value'   => $today,
						'compare' => '>=',
						'type'    => 'CHAR', // ISO dates sort as text.
					),
					array(
						'key'     => 'ds_end',
						'value'   => $today,
						'compare' => '>=',
						'type'    => 'CHAR', // ISO dates sort as text.
					),
				),
			)
		);
		$q->set( 'orderby', array( 'start' => 'ASC' ) );
	}
);

/**
 * Link to the programme filtered by a kind key, in the current language.
 */
function ds_core_kind_link( string $key ): string {
	$slugs = ds_core_kind_slugs_for_current_language( array( $key ) );
	$term  = get_term_by( 'slug', $slugs[0], 'ds_kind' );
	if ( ! $term ) {
		return (string) get_post_type_archive_link( 'ds_event' );
	}
	$link = get_term_link( $term );
	return is_wp_error( $link ) ? (string) get_post_type_archive_link( 'ds_event' ) : $link;
}

/** Stable kind key of a term: the slug of its default-language translation. */
function ds_core_event_kind_from_term( $term ): string {
	if ( ! $term instanceof WP_Term ) {
		return '';
	}
	$key = $term->slug;
	if ( function_exists( 'pll_get_term' ) && function_exists( 'pll_default_language' ) ) {
		$base = pll_get_term( $term->term_id, pll_default_language() );
		if ( $base ) {
			$base_term = get_term( $base, 'ds_kind' );
			if ( $base_term instanceof WP_Term ) {
				$key = $base_term->slug;
			}
		}
	}
	return sanitize_key( $key );
}
