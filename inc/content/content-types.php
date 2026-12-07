<?php
/**
 * Post types and taxonomies.
 *
 * ds_event  A dated programme entry: a performance, a class (course) or a workshop.
 *           The kind is the ds_kind taxonomy, so new kinds (seminars, tours) need no code.
 * ds_story  Editorial "Life at the theatre" pieces: articles, video, audio, photo essays.
 * News uses the built-in posts.
 *
 * Registered by the theme so the site is one plug-and-play package. If the
 * theme is ever replaced, move inc/content/ into a small plugin to keep
 * these entries editable.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Kinds created on activation. Slugs are stable keys used by the theme. */
function ds_core_default_kinds(): array {
	return array(
		'show'     => __( 'Performance', 'dora-stratou' ),
		'class'    => __( 'Class', 'dora-stratou' ),
		'workshop' => __( 'Workshop', 'dora-stratou' ),
	);
}

function ds_core_register_content_types(): void {
	register_post_type(
		'ds_event',
		array(
			'labels'        => array(
				'name'               => __( 'Programme', 'dora-stratou' ),
				'singular_name'      => __( 'Programme entry', 'dora-stratou' ),
				'add_new_item'       => __( 'Add programme entry', 'dora-stratou' ),
				'edit_item'          => __( 'Edit programme entry', 'dora-stratou' ),
				'all_items'          => __( 'All entries', 'dora-stratou' ),
				'search_items'       => __( 'Search programme', 'dora-stratou' ),
				'not_found'          => __( 'No entries found.', 'dora-stratou' ),
				'menu_name'          => __( 'Programme', 'dora-stratou' ),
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
				'name'          => __( 'Kinds', 'dora-stratou' ),
				'singular_name' => __( 'Kind', 'dora-stratou' ),
				'add_new_item'  => __( 'Add kind', 'dora-stratou' ),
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
				'name'          => __( 'Stories', 'dora-stratou' ),
				'singular_name' => __( 'Story', 'dora-stratou' ),
				'add_new_item'  => __( 'Add story', 'dora-stratou' ),
				'edit_item'     => __( 'Edit story', 'dora-stratou' ),
				'all_items'     => __( 'All stories', 'dora-stratou' ),
				'not_found'     => __( 'No stories found.', 'dora-stratou' ),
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
