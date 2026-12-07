<?php
/**
 * Dora Stratou theme bootstrap.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

define( 'DS_THEME_VERSION', '0.1.0' );
define( 'DS_THEME_DIR', get_template_directory() );
define( 'DS_THEME_URI', get_template_directory_uri() );

require DS_THEME_DIR . '/inc/setup.php';
require DS_THEME_DIR . '/inc/i18n.php';
require DS_THEME_DIR . '/inc/season.php';
require DS_THEME_DIR . '/inc/customizer.php';
require DS_THEME_DIR . '/inc/assets.php';
require DS_THEME_DIR . '/inc/template-tags.php';
