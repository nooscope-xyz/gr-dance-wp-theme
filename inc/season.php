<?php
/**
 * Season logic.
 *
 * winter = the school season, summer = the performance season. Their dates
 * are set by the admin each year and may overlap. Without dates: October to
 * April is school, May to September is summer. The Customizer or the admin
 * bar can force a season, or both.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/**
 * Season dates set by the admin each year (Customizer → Dora Stratou → Look):
 * school start/end and performances start/end. They may overlap; in the
 * overlap weeks the home page shows both. Without dates the month rule applies.
 *
 * @return array{school:array{0:string,1:string},shows:array{0:string,1:string}}
 */
function ds_season_dates(): array {
	$d = static fn( string $k ): string => preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) get_theme_mod( $k, '' ) ) ? (string) get_theme_mod( $k ) : '';
	return array(
		'school' => array( $d( 'ds_school_start' ), $d( 'ds_school_end' ) ),
		'shows'  => array( $d( 'ds_shows_start' ), $d( 'ds_shows_end' ) ),
	);
}

/**
 * Which seasons are running today: ['winter'], ['summer'] or both, the one
 * that started most recently first (it leads).
 *
 * @return string[]
 */
function ds_seasons_now(): array {
	static $now = null;
	if ( null !== $now ) {
		return $now;
	}
	$forced = get_theme_mod( 'ds_season_mode', 'auto' );
	// Preview any season with ?ds_season=summer|winter|both (editors only).
	if ( isset( $_GET['ds_season'] ) && current_user_can( 'edit_theme_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$forced = sanitize_key( $_GET['ds_season'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	$month = (int) wp_date( 'n' );
	$by_month = ( $month >= 5 && $month <= 9 ) ? 'summer' : 'winter';
	if ( 'winter' === $forced || 'summer' === $forced ) {
		$now = array( $forced );
	} elseif ( 'both' === $forced ) {
		$now = 'summer' === $by_month ? array( 'summer', 'winter' ) : array( 'winter', 'summer' );
	} else {
		$today  = wp_date( 'Y-m-d' );
		$dates  = ds_season_dates();
		$on     = array();
		foreach ( array( 'winter' => $dates['school'], 'summer' => $dates['shows'] ) as $season => $range ) {
			if ( '' !== $range[0] && '' !== $range[1] && $range[0] <= $today && $today <= $range[1] ) {
				$on[ $season ] = $range[0];
			}
		}
		arsort( $on ); // Latest start first.
		$now = $on ? array_keys( $on ) : array( $by_month );
	}
	$now = (array) apply_filters( 'ds_seasons_now', $now );
	return $now;
}

/** The leading season. @return 'winter'|'summer' */
function ds_season(): string {
	$season = ds_seasons_now()[0] ?? 'winter';
	return (string) apply_filters( 'ds_season', $season );
}

/** Whether school and performances both run now (the overlap weeks). */
function ds_season_both(): bool {
	return count( ds_seasons_now() ) > 1;
}

/**
 * Programme kinds that lead in a season, in order.
 *
 * @return string[]
 */
function ds_season_kinds( ?string $season = null ): array {
	$map = array(
		'summer' => array( 'show', 'summer-lessons' ),
		'winter' => array( 'workshop', 'seminar', 'lecture', 'class' ),
	);
	if ( null === $season ) {
		$kinds = array();
		foreach ( ds_seasons_now() as $s ) {
			$kinds = array_merge( $kinds, $map[ $s ] ?? array() );
		}
		$season = ds_season();
	} else {
		$kinds = $map[ $season ] ?? $map['winter'];
	}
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
			'both'   => __( 'Both', 'dora-stratou' ),
		);
		$cur    = ds_season_both() ? __( 'both', 'dora-stratou' ) : ( 'summer' === ds_season() ? __( 'summer', 'dora-stratou' ) : __( 'school', 'dora-stratou' ) );
		$now    = 'auto' === $mode ? sprintf( '%s (%s)', $labels['auto'], $cur ) : ( $labels[ $mode ] ?? $labels['auto'] );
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
		set_theme_mod( 'ds_season_mode', in_array( $mode, array( 'auto', 'winter', 'summer', 'both' ), true ) ? $mode : 'auto' );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		exit;
	}
);

/* Season dates over REST, read-only, for the assistant and the calendar views. */
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'ds/v1',
			'/season',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => static function () {
					$d = ds_season_dates();
					return array(
						'now'           => ds_seasons_now(),
						'lead'          => ds_season(),
						'mode'          => get_theme_mod( 'ds_season_mode', 'auto' ),
						'school_start'  => $d['school'][0],
						'school_end'    => $d['school'][1],
						'shows_start'   => $d['shows'][0],
						'shows_end'     => $d['shows'][1],
						'show_nights'   => function_exists( 'ds_mod' ) ? ds_mod( 'ds_show_nights' ) : '',
						'academic_year' => function_exists( 'ds_mod' ) ? ds_mod( 'ds_academic_year' ) : '',
					);
				},
			)
		);
	}
);
