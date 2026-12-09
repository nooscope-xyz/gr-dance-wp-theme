<?php
/**
 * Home: "Find us" with all three places. The Theatre and the School share
 * the Philopappou venue, so they share one pin with both icons.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

if ( ! get_theme_mod( 'ds_map_show', true ) ) {
	return;
}
get_template_part( 'template-parts/map', null, array( 'places' => array_keys( ds_place_choices() ) ) );
