<?php
/**
 * Season logic.
 *
 * winter = October to April: the school (classes, workshops) leads.
 * summer = May to September: open-air performances and tourism lead.
 *
 * The Customizer can force a season (useful for previews and for the weeks
 * around the switch). Months are read in the site timezone.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** @return 'winter'|'summer' */
function ds_season(): string {
	static $season = null;
	if ( null !== $season ) {
		return $season;
	}
	$forced = get_theme_mod( 'ds_season_mode', 'auto' );
	// Preview any season with ?ds_season=summer (editors only).
	if ( isset( $_GET['ds_season'] ) && current_user_can( 'edit_theme_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$forced = sanitize_key( $_GET['ds_season'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( in_array( $forced, array( 'winter', 'summer' ), true ) ) {
		$season = $forced;
	} else {
		$month  = (int) wp_date( 'n' );
		$season = ( $month >= 5 && $month <= 9 ) ? 'summer' : 'winter';
	}
	$season = (string) apply_filters( 'ds_season', $season );
	return $season;
}

/**
 * Programme kinds that lead in a season, in order.
 *
 * @return string[]
 */
function ds_season_kinds( ?string $season = null ): array {
	$season = $season ?? ds_season();
	$kinds  = 'summer' === $season ? array( 'show' ) : array( 'class', 'workshop' );
	return (array) apply_filters( 'ds_season_kinds', $kinds, $season );
}
