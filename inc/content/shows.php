<?php
/**
 * Summer shows: the public performance schedule, worked out from four layers.
 *
 * 1. Season     Performance season dates (Customizer: ds_shows_start/end).
 * 2. Nights     Start time per weekday (Customizer: ds_show_time_1 … _7).
 * 3. Runs       Programme entries of kind Performance (show) with a start and
 *               end date; the title is the programme ("Dances from Crete …").
 *               Dates with no run show as "Programme to be announced".
 * 4. Changes    Programme entries with "Applies to the show night" ticked:
 *               status Cancelled or Changed for their start date, with an
 *               optional new time and a public note. They override 1–3.
 *
 * Opening hours (theatre, offices) are site info, also in this file.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Default show nights: Thu–Fri 21:30, Sat–Sun 20:30 (ISO weekdays). */
function ds_show_time_defaults(): array {
	return array( 1 => '', 2 => '', 3 => '', 4 => '21:30', 5 => '21:30', 6 => '20:30', 7 => '20:30' );
}

/** Start time per ISO weekday, '' = no show. */
function ds_show_times(): array {
	$out = array();
	foreach ( ds_show_time_defaults() as $d => $def ) {
		$t         = (string) get_theme_mod( 'ds_show_time_' . $d, $def );
		$out[ $d ] = preg_match( '/^\d{1,2}:\d{2}$/', $t ) ? $t : '';
	}
	return $out;
}

function ds_show_add_days( string $date, int $days ): string {
	return gmdate( 'Y-m-d', strtotime( $date . ' ' . ( $days >= 0 ? '+' : '' ) . $days . ' days' ) );
}

/**
 * Everything the schedule needs, loaded once per request.
 *
 * @return array{from:string,to:string,runs:array,changes:array}
 */
function ds_show_data(): array {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}
	$today = function_exists( 'ds_core_today' ) ? ds_core_today() : wp_date( 'Y-m-d' );
	$dates = function_exists( 'ds_season_dates' ) ? ds_season_dates()['shows'] : array( '', '' );

	$slugs = function_exists( 'ds_core_kind_slugs_for_current_language' ) ? ds_core_kind_slugs_for_current_language( array( 'show' ) ) : array( 'show' );
	$posts = get_posts(
		array(
			'post_type'        => 'ds_event',
			'post_status'      => 'publish',
			'numberposts'      => 200,
			'suppress_filters' => false,
			'meta_key'         => 'ds_start', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'          => 'meta_value',
			'order'            => 'ASC',
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'ds_start',
					'value'   => ds_show_add_days( $today, -400 ),
					'compare' => '>=',
				),
			),
		)
	);
	$runs    = array();
	$changes = array();
	foreach ( $posts as $p ) {
		$start = (string) get_post_meta( $p->ID, 'ds_start', true );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start ) ) {
			continue;
		}
		if ( get_post_meta( $p->ID, 'ds_show_night', true ) ) {
			$changes[ $start ] = array(
				'id'     => $p->ID,
				'date'   => $start,
				'status' => (string) get_post_meta( $p->ID, 'ds_status', true ),
				'time'   => (string) get_post_meta( $p->ID, 'ds_time', true ),
				'note'   => (string) get_post_meta( $p->ID, 'ds_status_note', true ),
				'title'  => get_the_title( $p ),
			);
			continue;
		}
		if ( ! has_term( $slugs, 'ds_kind', $p ) ) {
			continue;
		}
		$end    = (string) get_post_meta( $p->ID, 'ds_end', true );
		$runs[] = array(
			'id'     => $p->ID,
			'title'  => get_the_title( $p ),
			'from'   => $start,
			'to'     => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $end ) && $end >= $start ? $end : $start,
			'url'    => get_permalink( $p ),
			'status' => (string) get_post_meta( $p->ID, 'ds_status', true ),
			'note'   => (string) get_post_meta( $p->ID, 'ds_status_note', true ),
		);
	}

	// Season: the Customizer dates; without them, the span of this year's runs.
	$from = $dates[0];
	$to   = $dates[1];
	if ( '' === $from || '' === $to || $to < $from ) {
		$near = array_values( array_filter( $runs, static fn( $r ) => $r['to'] >= ds_show_add_days( $today, -180 ) ) );
		$from = $near ? $near[0]['from'] : '';
		$to   = $near ? max( array_column( $near, 'to' ) ) : '';
	}
	$runs = array_values( array_filter( $runs, static fn( $r ) => '' !== $from && $r['to'] >= $from && $r['from'] <= $to ) );
	usort( $runs, static fn( $a, $b ) => strcmp( $a['from'], $b['from'] ) );

	$data = array(
		'from'    => $from,
		'to'      => $to,
		'runs'    => $runs,
		'changes' => $changes,
	);
	return $data;
}

/**
 * Programme rows for the season: each run, plus "to be announced" for gaps.
 *
 * @return array<int,array{from:string,to:string,title:string,tba:bool,state:string,changes:int,url:string,note:string}>
 */
function ds_show_rows(): array {
	$data  = ds_show_data();
	$today = function_exists( 'ds_core_today' ) ? ds_core_today() : wp_date( 'Y-m-d' );
	if ( '' === $data['from'] ) {
		return array();
	}
	$rows   = array();
	$cursor = $data['from'];
	$add    = static function ( string $f, string $t, array $run = array() ) use ( &$rows, $today, $data ) {
		$n = 0;
		foreach ( $data['changes'] as $date => $c ) {
			$n += ( $date >= $f && $date <= $t ) ? 1 : 0;
		}
		$rows[] = array(
			'from'    => $f,
			'to'      => $t,
			'title'   => $run['title'] ?? '',
			'tba'     => ! $run,
			'state'   => $t < $today ? 'past' : ( $f <= $today ? 'now' : 'next' ),
			'changes' => $n,
			'url'     => $run['url'] ?? '',
			'note'    => $run['note'] ?? '',
		);
	};
	foreach ( $data['runs'] as $run ) {
		$f = max( $run['from'], $data['from'] );
		if ( $f > $cursor ) {
			$add( $cursor, ds_show_add_days( $f, -1 ) );
		}
		if ( $run['to'] < $cursor ) {
			continue; // Fully inside an earlier run.
		}
		$add( max( $f, $cursor ), min( $run['to'], $data['to'] ), $run );
		$cursor = ds_show_add_days( $run['to'], 1 );
	}
	if ( $cursor <= $data['to'] ) {
		$add( $cursor, $data['to'] );
	}
	return $rows;
}

/**
 * One show night, or null when there is none on that date.
 *
 * @return array{date:string,time:string,title:string,tba:bool,status:string,note:string,until:string}|null
 */
function ds_show_night( string $date ): ?array {
	$data = ds_show_data();
	if ( '' === $data['from'] || $date < $data['from'] || $date > $data['to'] ) {
		return null;
	}
	$time   = ds_show_times()[ (int) gmdate( 'N', strtotime( $date ) ) ] ?? '';
	$change = $data['changes'][ $date ] ?? null;
	if ( '' === $time && ! $change ) {
		return null;
	}
	$run = null;
	foreach ( $data['runs'] as $r ) {
		if ( $date >= $r['from'] && $date <= $r['to'] ) {
			$run = $r;
		}
	}
	$night = array(
		'date'   => $date,
		'time'   => $time,
		'title'  => $run ? $run['title'] : '',
		'tba'    => ! $run,
		'status' => 'scheduled',
		'note'   => '',
		'until'  => $run ? $run['to'] : '',
	);
	if ( $change ) {
		$night['status'] = in_array( $change['status'], array( 'cancelled', 'changed' ), true ) ? $change['status'] : 'changed';
		$night['note']   = '' !== $change['note'] ? $change['note'] : $change['title'];
		if ( preg_match( '/\b(\d{1,2}[:.]\d{2})\b/', $change['time'], $m ) ) {
			$night['time'] = str_replace( '.', ':', $m[1] );
		}
	}
	return '' === $night['time'] && 'cancelled' !== $night['status'] ? null : $night;
}

/** The next show night that isn't cancelled, from today (or a date) on. */
function ds_show_next( string $from = '' ): ?array {
	$data = ds_show_data();
	$day  = '' !== $from ? $from : ( function_exists( 'ds_core_today' ) ? ds_core_today() : wp_date( 'Y-m-d' ) );
	if ( '' === $data['to'] ) {
		return null;
	}
	$day = max( $day, $data['from'] );
	for ( $i = 0; $i < 200 && $day <= $data['to']; $i++, $day = ds_show_add_days( $day, 1 ) ) {
		$n = ds_show_night( $day );
		if ( $n && 'cancelled' !== $n['status'] ) {
			return $n;
		}
	}
	return null;
}

/** Changes and cancellations from today to the end of the season. */
function ds_show_upcoming_changes( int $limit = 6 ): array {
	$data  = ds_show_data();
	$today = function_exists( 'ds_core_today' ) ? ds_core_today() : wp_date( 'Y-m-d' );
	$out   = array();
	foreach ( $data['changes'] as $date => $c ) {
		if ( $date >= $today && ( '' === $data['to'] || $date <= $data['to'] ) ) {
			$out[] = ds_show_night( $date ) ?? array(
				'date'   => $date,
				'status' => $c['status'],
				'note'   => '' !== $c['note'] ? $c['note'] : $c['title'],
				'time'   => '',
			);
		}
	}
	return array_slice( $out, 0, $limit );
}

/** Show nights as text groups: "Thu – Fri · 21:30", "Sat – Sun · 20:30". */
function ds_show_night_groups(): array {
	$short  = ds_weekdays( true );
	$groups = array();
	$prev   = null;
	foreach ( ds_show_times() as $d => $t ) {
		if ( '' === $t ) {
			$prev = null;
			continue;
		}
		if ( null !== $prev && $groups[ $prev ]['time'] === $t ) {
			$groups[ $prev ]['to'] = $d;
			continue;
		}
		$groups[] = array(
			'from' => $d,
			'to'   => $d,
			'time' => $t,
		);
		$prev     = array_key_last( $groups );
	}
	return array_map(
		static fn( $g ) => ( $g['from'] === $g['to'] ? $short[ $g['from'] ] : $short[ $g['from'] ] . ' – ' . $short[ $g['to'] ] ) . ' · ' . $g['time'],
		$groups
	);
}

/** "10 – 20 Jun", "21 Jun – 3 Jul", "From 4 Jul" (open-ended last gap). */
function ds_show_range_label( string $from, string $to, bool $open = false ): string {
	$f = strtotime( $from );
	$t = strtotime( $to );
	if ( $open ) {
		/* translators: %s: date, e.g. 4 Jul */
		return sprintf( __( 'From %s', 'dora-stratou' ), wp_date( 'j M', $f ) );
	}
	if ( $from === $to ) {
		return wp_date( 'j M', $f );
	}
	return ( wp_date( 'nY', $f ) === wp_date( 'nY', $t ) ? wp_date( 'j', $f ) : wp_date( 'j M', $f ) ) . ' – ' . wp_date( 'j M', $t );
}

/** Public shows block: nights, prices, tonight/next, changes, programme table. */
function ds_shows_html( $atts = array() ): string {
	$atts  = shortcode_atts( array( 'head' => 'yes' ), (array) $atts );
	$data  = ds_show_data();
	$rows  = ds_show_rows();
	$today = function_exists( 'ds_core_today' ) ? ds_core_today() : wp_date( 'Y-m-d' );
	if ( '' === $data['from'] ) {
		return '<p class="empty">' . esc_html__( 'The new programme will be announced soon.', 'dora-stratou' ) . '</p>';
	}
	$tonight = ds_show_night( $today );
	$next    = $tonight && 'cancelled' !== $tonight['status'] ? $tonight : ds_show_next( ds_show_add_days( $today, $tonight ? 1 : 0 ) );
	$changes = ds_show_upcoming_changes();
	$prices  = function_exists( 'ds_mod' ) ? ds_mod( 'ds_show_prices' ) : '';
	$length  = function_exists( 'ds_mod' ) ? ds_mod( 'ds_show_duration' ) : '';
	ob_start();
	?>
	<div class="shows">
		<?php if ( 'no' !== $atts['head'] ) : ?>
		<div class="shows__head">
			<p class="shows__season lbl">
				<?php
				/* translators: %s: date range of the performance season */
				echo esc_html( sprintf( __( 'Summer performances · %s', 'dora-stratou' ), wp_date( 'j M', strtotime( $data['from'] ) ) . ' – ' . wp_date( 'j M Y', strtotime( $data['to'] ) ) ) );
				?>
			</p>
			<div class="shows__facts">
				<div>
					<?php foreach ( ds_show_night_groups() as $g ) : ?>
						<span class="shows__night"><?php echo esc_html( $g ); ?></span>
					<?php endforeach; ?>
				</div>
				<?php if ( '' !== $prices || '' !== $length ) : ?>
					<div>
						<?php if ( '' !== $prices ) : ?><span><?php echo esc_html( $prices ); ?></span><?php endif; ?>
						<?php if ( '' !== $length ) : ?><span class="muted"><?php echo esc_html( $length ); ?></span><?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $tonight && 'cancelled' === $tonight['status'] ) : ?>
					<div class="shows__next shows__next--off">
						<span class="lbl"><?php esc_html_e( 'Tonight', 'dora-stratou' ); ?></span>
						<strong><?php esc_html_e( 'No performance tonight', 'dora-stratou' ); ?></strong>
						<?php if ( '' !== $tonight['note'] ) : ?><span class="muted"><?php echo esc_html( $tonight['note'] ); ?></span><?php endif; ?>
					</div>
				<?php elseif ( $next ) : ?>
					<div class="shows__next">
						<span class="lbl">
							<?php
							echo esc_html(
								$next['date'] === $today
									? __( 'Tonight', 'dora-stratou' )
									/* translators: %s: weekday and date */
									: sprintf( __( 'Next performance · %s', 'dora-stratou' ), wp_date( 'D j M', strtotime( $next['date'] ) ) )
							);
							?>
						</span>
						<strong><?php echo esc_html( $next['tba'] ? __( 'Programme to be announced', 'dora-stratou' ) : $next['title'] ); ?></strong>
						<span class="muted">
							<?php
							$ds_bits = array( $next['time'] );
							if ( '' !== $next['until'] ) {
								/* translators: %s: date */
								$ds_bits[] = sprintf( __( 'until %s', 'dora-stratou' ), wp_date( 'j M', strtotime( $next['until'] ) ) );
							}
							if ( '' !== $next['note'] ) {
								$ds_bits[] = $next['note'];
							}
							echo esc_html( implode( ' · ', array_filter( $ds_bits ) ) );
							?>
						</span>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( $changes ) : ?>
			<div class="shows__changes" role="status">
				<strong><?php esc_html_e( 'Changes', 'dora-stratou' ); ?></strong>
				<ul>
					<?php foreach ( $changes as $c ) : ?>
						<li>
							<span class="shows__cdate"><?php echo esc_html( wp_date( 'D j M', strtotime( $c['date'] ) ) ); ?></span>
							<span>
								<?php if ( 'cancelled' === $c['status'] ) : ?>
									<span class="shows__off"><?php esc_html_e( 'Cancelled', 'dora-stratou' ); ?></span>
								<?php elseif ( '' !== $c['time'] ) : ?>
									<strong><?php echo esc_html( $c['time'] ); ?></strong>
								<?php endif; ?>
								<?php echo '' !== $c['note'] ? ' · ' . esc_html( $c['note'] ) : ''; ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $rows ) : ?>
		<table class="shows__table">
			<caption><?php esc_html_e( 'Programme', 'dora-stratou' ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Dates', 'dora-stratou' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Programme', 'dora-stratou' ); ?></th>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Status', 'dora-stratou' ); ?></span></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $i => $r ) : ?>
					<?php $open = $r['tba'] && array_key_last( $rows ) === $i && $r['from'] > $today; ?>
					<tr class="shows__row shows__row--<?php echo esc_attr( $r['state'] ); ?><?php echo $r['tba'] ? ' shows__row--tba' : ''; ?>">
						<td class="shows__dates"><?php echo esc_html( ds_show_range_label( $r['from'], $r['to'], $open ) ); ?></td>
						<td class="shows__title">
							<?php if ( $r['tba'] ) : ?>
								<em><?php esc_html_e( 'Programme to be announced', 'dora-stratou' ); ?></em>
							<?php elseif ( $r['url'] ) : ?>
								<a href="<?php echo esc_url( $r['url'] ); ?>"><?php echo esc_html( $r['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $r['title'] ); ?>
							<?php endif; ?>
							<?php if ( '' !== $r['note'] ) : ?><span class="shows__note"><?php echo esc_html( $r['note'] ); ?></span><?php endif; ?>
						</td>
						<td class="shows__state">
							<?php
							if ( 'now' === $r['state'] ) {
								echo '<span class="shows__now">' . esc_html__( 'Now', 'dora-stratou' ) . '</span>';
							} elseif ( 'past' === $r['state'] ) {
								esc_html_e( 'Past', 'dora-stratou' );
							} elseif ( $r['changes'] ) {
								/* translators: %d: number of changed or cancelled nights */
								echo esc_html( sprintf( __( 'Changes: %d', 'dora-stratou' ), $r['changes'] ) );
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'ds_shows', 'ds_shows_html' );

/* ------------------------------------------------------------------ */
/* Opening hours (site info)                                           */
/* ------------------------------------------------------------------ */

/** Hours text for 'theatre' or 'office' in the current season, '' if none. */
function ds_opening_hours( string $place ): string {
	if ( ! function_exists( 'ds_mod' ) ) {
		return '';
	}
	$summer = function_exists( 'ds_seasons_now' ) && in_array( 'summer', ds_seasons_now(), true );
	$first  = ds_mod( 'ds_hours_' . $place . '_' . ( $summer ? 'summer' : 'winter' ) );
	return '' !== trim( $first ) ? $first : ds_mod( 'ds_hours_' . $place . '_' . ( $summer ? 'winter' : 'summer' ) );
}

/** Both places with their hours, for the [ds_opening_hours] block. */
function ds_opening_hours_html(): string {
	$places = array(
		'theatre' => ds_mod( 'ds_venue_title' ),
		'office'  => ds_mod( 'ds_office_title' ),
	);
	$out = '';
	foreach ( $places as $key => $title ) {
		$hours = ds_opening_hours( $key );
		if ( '' === trim( $hours ) ) {
			continue;
		}
		$out .= '<div class="hours__place"><span class="lbl">' . esc_html( $title ) . '</span><p>' . ds_lines( $hours ) . '</p></div>';
	}
	return '' === $out ? '' : '<div class="hours">' . $out . '</div>';
}
add_shortcode( 'ds_opening_hours', 'ds_opening_hours_html' );

/* Read-only REST feed for the assistant and future calendar or iCal views. */
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'ds/v1',
			'/shows',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => static function () {
					$data = ds_show_data();
					return array(
						'season_start' => $data['from'],
						'season_end'   => $data['to'],
						'nights'       => ds_show_times(),
						'programme'    => ds_show_rows(),
						'next'         => ds_show_next(),
						'changes'      => ds_show_upcoming_changes( 50 ),
						'hours'        => array(
							'theatre' => ds_opening_hours( 'theatre' ),
							'office'  => ds_opening_hours( 'office' ),
						),
					);
				},
			)
		);
	}
);
