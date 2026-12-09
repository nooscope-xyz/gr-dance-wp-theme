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
	$kinds  = 'summer' === $season ? array( 'show', 'summer-lessons' ) : array( 'workshop', 'seminar', 'lecture', 'class' );
	return (array) apply_filters( 'ds_season_kinds', $kinds, $season );
}

/*
 * Admin bar switch: Season ▸ Automatic / School season / Summer season.
 * Same setting as the Customizer (ds_season_mode), for quick overrides.
 */
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$mode   = get_theme_mod( 'ds_season_mode', 'auto' );
		$labels = array(
			'auto'   => __( 'Automatic', 'dora-stratou' ),
			'winter' => __( 'School season', 'dora-stratou' ),
			'summer' => __( 'Summer season', 'dora-stratou' ),
		);
		$now    = 'auto' === $mode ? sprintf( '%s (%s)', $labels['auto'], 'summer' === ds_season() ? __( 'summer', 'dora-stratou' ) : __( 'school', 'dora-stratou' ) ) : $labels[ $mode ];
		$bar->add_node(
			array(
				'id'    => 'ds-season',
				/* translators: %s: current season mode */
				'title' => esc_html( sprintf( __( 'Season: %s', 'dora-stratou' ), $now ) ),
			)
		);
		foreach ( $labels as $key => $label ) {
			$bar->add_node(
				array(
					'parent' => 'ds-season',
					'id'     => 'ds-season-' . $key,
					'title'  => esc_html( ( $mode === $key ? '✓ ' : '' ) . $label ),
					'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=ds_season&mode=' . $key ), 'ds_season' ),
				)
			);
		}
	},
	90
);

add_action(
	'admin_post_ds_season',
	static function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'dora-stratou' ), 403 );
		}
		check_admin_referer( 'ds_season' );
		$mode = isset( $_GET['mode'] ) ? sanitize_key( $_GET['mode'] ) : 'auto';
		set_theme_mod( 'ds_season_mode', in_array( $mode, array( 'auto', 'winter', 'summer' ), true ) ? $mode : 'auto' );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		exit;
	}
);
