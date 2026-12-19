<?php
/**
 * Dora Stratou theme bootstrap.
 *
 * One package: the theme also registers its content types (inc/content/),
 * so the repository can be cloned straight into wp-content/themes/.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

define( 'DS_THEME_VERSION', '0.10.0' );
define( 'DS_THEME_DIR', get_template_directory() );
define( 'DS_THEME_URI', get_template_directory_uri() );

// Content: programme, stories, people, fields, booking placeholder, Polylang.
require DS_THEME_DIR . '/inc/content/content-types.php';
require DS_THEME_DIR . '/inc/content/meta.php';
require DS_THEME_DIR . '/inc/content/people.php';
require DS_THEME_DIR . '/inc/content/taxonomies.php';
require DS_THEME_DIR . '/inc/content/courses.php';
require DS_THEME_DIR . '/inc/content/publications.php';
require DS_THEME_DIR . '/inc/content/programme.php';
require DS_THEME_DIR . '/inc/content/shows.php';
require DS_THEME_DIR . '/inc/content/queries.php';
require DS_THEME_DIR . '/inc/content/booking.php';
require DS_THEME_DIR . '/inc/content/polylang.php';

// Presentation.
require DS_THEME_DIR . '/inc/setup.php';
require DS_THEME_DIR . '/inc/i18n.php';
require DS_THEME_DIR . '/inc/season.php';
require DS_THEME_DIR . '/inc/seo.php';
require DS_THEME_DIR . '/inc/customizer.php';
require DS_THEME_DIR . '/inc/assets.php';
require DS_THEME_DIR . '/inc/template-tags.php';
require DS_THEME_DIR . '/inc/places.php';

/* On activation: create the default kinds and refresh permalinks. */
add_action(
	'after_switch_theme',
	static function () {
		ds_core_register_content_types();
		ds_core_seed_kinds();
		ds_people_register();
		ds_people_seed_groups();
		ds_publications_register();
		flush_rewrite_rules();
	}
);
add_action( 'switch_theme', 'flush_rewrite_rules' );
