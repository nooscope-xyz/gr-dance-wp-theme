<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'dora-stratou', DS_THEME_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'html5',
			array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'dora-stratou' ),
				'utility' => __( 'Top bar', 'dora-stratou' ),
				'footer'  => __( 'Footer: the theatre', 'dora-stratou' ),
				'social'  => __( 'Footer: social links', 'dora-stratou' ),
			)
		);

		// Card 3:4, story thumb square, feature 16:10, hero wide.
		add_image_size( 'ds-card', 720, 960, true );
		add_image_size( 'ds-square', 320, 320, true );
		add_image_size( 'ds-feature', 1200, 750, true );
		add_image_size( 'ds-hero', 2400, 1480, true );
	}
);

/* Menu links get the uppercase label style from the mock-up. */
add_filter(
	'nav_menu_link_attributes',
	static function ( array $atts, $item, $args ) {
		if ( isset( $args->theme_location ) && in_array( $args->theme_location, array( 'primary' ), true ) ) {
			$atts['class'] = trim( ( $atts['class'] ?? '' ) . ' lbl' );
		}
		if ( ! empty( $item->current ) ) {
			$atts['aria-current'] = 'page';
		}
		return $atts;
	},
	10,
	3
);

/* Body classes for season and the server-side default theme. */
add_filter(
	'body_class',
	static function ( array $classes ): array {
		$classes[] = 'season-' . ds_season();
		if ( ds_season_both() ) {
			$classes[] = 'season-both';
		}
		return $classes;
	}
);

/* Excerpts: short, no "[…]". */
add_filter( 'excerpt_length', static fn() => 28 );
add_filter( 'excerpt_more', static fn() => '…' );

/* Block patterns: files in patterns/ register themselves; this adds their category. */
add_action(
	'init',
	static function () {
		register_block_pattern_category( 'dora-stratou', array( 'label' => __( 'Dora Stratou', 'dora-stratou' ) ) );
	}
);
