<?php
/**
 * Publications: catalogue of the Association's books, CDs, DVDs and journals.
 *
 * ds_publication  One title. Title = name, featured image = cover,
 *                 excerpt = one-line summary, content = description.
 * ds_pubtype      Book, CD, DVD, Journal, Research (staff can add more).
 *
 * Catalogue only: no shop or cart. "Where to get it" is a free-text note and
 * an optional link (e.g. a bookshop or the office contact).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

function ds_default_pubtypes(): array {
	return array(
		'book'     => __( 'Books', 'dora-stratou' ),
		'cd'       => __( 'CDs', 'dora-stratou' ),
		'dvd'      => __( 'DVDs', 'dora-stratou' ),
		'journal'  => __( 'Journals', 'dora-stratou' ),
		'research' => __( 'Research', 'dora-stratou' ),
	);
}

function ds_core_publication_fields(): array {
	return array(
		'ds_pub_author'   => array(
			'label' => __( 'Author or editor', 'dora-stratou' ),
			'type'  => 'text',
		),
		'ds_pub_year'     => array(
			'label' => __( 'Year', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "1979" or "1979, 2nd ed. 2004".', 'dora-stratou' ),
		),
		'ds_pub_language' => array(
			'label' => __( 'Language', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "Greek, English".', 'dora-stratou' ),
		),
		'ds_pub_details'  => array(
			'label' => __( 'Details', 'dora-stratou' ),
			'type'  => 'textarea',
			'help'  => __( 'One per line: pages, format, ISBN, tracks …', 'dora-stratou' ),
		),
		'ds_pub_get'      => array(
			'label' => __( 'Where to get it', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "At the theatre and the Plaka office" or "Out of print".', 'dora-stratou' ),
		),
		'ds_pub_url'      => array(
			'label' => __( 'Link (optional)', 'dora-stratou' ),
			'type'  => 'url',
		),
	);
}

function ds_publications_register(): void {
	register_post_type(
		'ds_publication',
		array(
			'labels'        => array(
				'name'               => __( 'Publications', 'dora-stratou' ),
				'singular_name'      => __( 'Publication', 'dora-stratou' ),
				'add_new_item'       => __( 'Add publication', 'dora-stratou' ),
				'edit_item'          => __( 'Edit publication', 'dora-stratou' ),
				'all_items'          => __( 'All publications', 'dora-stratou' ),
				'search_items'       => __( 'Search publications', 'dora-stratou' ),
				'not_found'          => __( 'No publications found.', 'dora-stratou' ),
				'featured_image'     => __( 'Cover', 'dora-stratou' ),
				'set_featured_image' => __( 'Set cover', 'dora-stratou' ),
				'menu_name'          => __( 'Publications', 'dora-stratou' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-book-alt',
			'menu_position' => 8,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
			'rewrite'       => array(
				'slug'       => apply_filters( 'ds_core_publication_slug', 'publications' ),
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'ds_pubtype',
		array( 'ds_publication' ),
		array(
			'labels'            => array(
				'name'          => __( 'Publication types', 'dora-stratou' ),
				'singular_name' => __( 'Publication type', 'dora-stratou' ),
				'add_new_item'  => __( 'Add publication type', 'dora-stratou' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
			'query_var'         => 'pubtype',
		)
	);
}
add_action( 'init', 'ds_publications_register' );

/* Seed types and refresh permalinks once (sites activated before v0.9). */
add_action(
	'admin_init',
	static function () {
		if ( (int) get_option( 'ds_pub_version', 0 ) < 1 ) {
			foreach ( ds_default_pubtypes() as $slug => $name ) {
				if ( ! term_exists( $slug, 'ds_pubtype' ) ) {
					wp_insert_term( $name, 'ds_pubtype', array( 'slug' => $slug ) );
				}
			}
			flush_rewrite_rules();
			update_option( 'ds_pub_version', 1 );
		}
	}
);

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'ds_publication_details', __( 'Publication details', 'dora-stratou' ), 'ds_core_render_box', 'ds_publication', 'normal', 'high', array( 'fields' => ds_core_publication_fields() ) );
	}
);

/* Archive: catalogue order (Order field, then newest), all on one page. */
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'ds_publication' ) ) {
			return;
		}
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		$q->set( 'posts_per_page', 48 );
	}
);

/** Archive URL, optionally filtered by type slug. */
function ds_publications_url( string $type = '' ): string {
	$url = (string) get_post_type_archive_link( 'ds_publication' );
	return $type ? add_query_arg( 'pubtype', $type, $url ) : $url;
}

/** Facts of one publication as label => value, empty ones left out. */
function ds_publication_facts( int $id ): array {
	$facts = array(
		__( 'Author', 'dora-stratou' )   => get_post_meta( $id, 'ds_pub_author', true ),
		__( 'Year', 'dora-stratou' )     => get_post_meta( $id, 'ds_pub_year', true ),
		__( 'Language', 'dora-stratou' ) => get_post_meta( $id, 'ds_pub_language', true ),
		__( 'Available', 'dora-stratou' ) => get_post_meta( $id, 'ds_pub_get', true ),
	);
	return array_filter( array_map( 'strval', $facts ), 'strlen' );
}
