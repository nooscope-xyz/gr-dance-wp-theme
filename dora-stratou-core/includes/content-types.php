<?php
/**
 * Post types and taxonomies.
 *
 * ds_event  A dated programme entry: a performance, a class (course) or a workshop.
 *           The kind is the ds_kind taxonomy, so new kinds (seminars, tours) need no code.
 * ds_story  Editorial "Life at the theatre" pieces: articles, video, audio, photo essays.
 * News uses the built-in posts.
 *
 * @package DoraStratouCore
 */

defined( 'ABSPATH' ) || exit;

/** Kinds created on activation. Slugs are stable keys used by the theme. */
function ds_core_default_kinds(): array {
	return array(
		'show'     => __( 'Performance', 'dora-stratou-core' ),
		'class'    => __( 'Class', 'dora-stratou-core' ),
		'workshop' => __( 'Workshop', 'dora-stratou-core' ),
	);
}

function ds_core_register_content_types(): void {
	register_post_type(
		'ds_event',
		array(
			'labels'        => array(
				'name'               => __( 'Programme', 'dora-stratou-core' ),
				'singular_name'      => __( 'Programme entry', 'dora-stratou-core' ),
				'add_new_item'       => __( 'Add programme entry', 'dora-stratou-core' ),
				'edit_item'          => __( 'Edit programme entry', 'dora-stratou-core' ),
				'all_items'          => __( 'All entries', 'dora-stratou-core' ),
				'search_items'       => __( 'Search programme', 'dora-stratou-core' ),
				'not_found'          => __( 'No entries found.', 'dora-stratou-core' ),
				'menu_name'          => __( 'Programme', 'dora-stratou-core' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
			'rewrite'       => array(
				'slug'       => apply_filters( 'ds_core_event_slug', 'programme' ),
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'ds_kind',
		array( 'ds_event' ),
		array(
			'labels'            => array(
				'name'          => __( 'Kinds', 'dora-stratou-core' ),
				'singular_name' => __( 'Kind', 'dora-stratou-core' ),
				'add_new_item'  => __( 'Add kind', 'dora-stratou-core' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => apply_filters( 'ds_core_kind_slug', 'kind' ),
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'ds_story',
		array(
			'labels'        => array(
				'name'          => __( 'Stories', 'dora-stratou-core' ),
				'singular_name' => __( 'Story', 'dora-stratou-core' ),
				'add_new_item'  => __( 'Add story', 'dora-stratou-core' ),
				'edit_item'     => __( 'Edit story', 'dora-stratou-core' ),
				'all_items'     => __( 'All stories', 'dora-stratou-core' ),
				'not_found'     => __( 'No stories found.', 'dora-stratou-core' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-video',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
			'rewrite'       => array(
				'slug'       => apply_filters( 'ds_core_story_slug', 'stories' ),
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'ds_core_register_content_types' );

/** Create the default kinds if they are missing. Safe to run more than once. */
function ds_core_seed_kinds(): void {
	foreach ( ds_core_default_kinds() as $slug => $name ) {
		if ( ! term_exists( $slug, 'ds_kind' ) ) {
			wp_insert_term( $name, 'ds_kind', array( 'slug' => $slug ) );
		}
	}
}
