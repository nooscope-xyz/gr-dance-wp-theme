<?php
/**
 * Plugin Name:       Dora Stratou Core
 * Description:       Content types for the Dora Stratou Theatre site: programme (performances, classes, workshops) and stories. Includes the booking placeholder endpoint. Kept apart from the theme so content survives a theme change.
 * Version:           0.1.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Nooscope LP
 * Author URI:        https://nooscope.xyz
 * Text Domain:       dora-stratou-core
 * Domain Path:       /languages
 * License:           GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'DS_CORE_VERSION', '0.1.0' );
define( 'DS_CORE_FILE', __FILE__ );
define( 'DS_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once DS_CORE_DIR . 'includes/content-types.php';
require_once DS_CORE_DIR . 'includes/meta.php';
require_once DS_CORE_DIR . 'includes/queries.php';
require_once DS_CORE_DIR . 'includes/booking.php';
require_once DS_CORE_DIR . 'includes/polylang.php';

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'dora-stratou-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	},
	1
);

register_activation_hook(
	__FILE__,
	static function () {
		ds_core_register_content_types();
		ds_core_seed_kinds();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
