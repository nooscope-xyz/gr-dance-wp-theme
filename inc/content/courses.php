<?php
/**
 * Regular dance lessons and the weekly timetable.
 *
 * ds_course  One row of the yearly timetable: a class group of the school
 *            (Level A, Pontic dances, Children …). Only the regular weekly
 *            lessons live here. Summer lessons, seminars, workshops, lectures
 *            and any one-off course are Programme entries (ds_event).
 *
 * Fields: level, availability (active / on request / past), status note,
 * teacher (a person), and weekly slots. Each slot is a weekday with a start
 * and end time, optionally limited to a date range, so a class that moves in
 * the middle of the season keeps its history: end the old slot ("until") and
 * add a new one ("from"). Order in the timetable = "Order" (page attributes).
 *
 * The academic-year label (e.g. 2026–2027) is one Customizer setting.
 * Output: [ds_timetable] shortcode → a static table on desktop and a list per
 * day on mobile. No calendar.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Weekdays, ISO numbering (1 = Monday). */
function ds_weekdays( bool $short = false ): array {
	return $short
		? array(
			1 => __( 'Mon', 'dora-stratou' ),
			2 => __( 'Tue', 'dora-stratou' ),
			3 => __( 'Wed', 'dora-stratou' ),
			4 => __( 'Thu', 'dora-stratou' ),
			5 => __( 'Fri', 'dora-stratou' ),
			6 => __( 'Sat', 'dora-stratou' ),
			7 => __( 'Sun', 'dora-stratou' ),
		)
		: array(
			1 => __( 'Monday', 'dora-stratou' ),
			2 => __( 'Tuesday', 'dora-stratou' ),
			3 => __( 'Wednesday', 'dora-stratou' ),
			4 => __( 'Thursday', 'dora-stratou' ),
			5 => __( 'Friday', 'dora-stratou' ),
			6 => __( 'Saturday', 'dora-stratou' ),
			7 => __( 'Sunday', 'dora-stratou' ),
		);
}

function ds_core_course_fields(): array {
	return array(
		'ds_level'        => array(
			'label' => __( 'Level (optional)', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "A", "Beginners", "Children 8–12". Shown next to the title.', 'dora-stratou' ),
		),
		'ds_availability' => array(
			'label'   => __( 'Availability', 'dora-stratou' ),
			'type'    => 'select',
			'choices' => array(
				'active'     => __( 'Running', 'dora-stratou' ),
				'on_request' => __( 'On request', 'dora-stratou' ),
				'past'       => __( 'Past activity (not in the timetable)', 'dora-stratou' ),
			),
			'default' => 'active',
		),
		'ds_status_note'  => array(
			'label' => __( 'Status note', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Shown in the timetable instead of or next to the times, e.g. "Suspended" or "Starts 12 October".', 'dora-stratou' ),
		),
	);
}

function ds_courses_register(): void {
	register_post_type(
		'ds_course',
		array(
			'labels'             => array(
				'name'               => __( 'Lessons', 'dora-stratou' ),
				'singular_name'      => __( 'Lesson', 'dora-stratou' ),
				'add_new_item'       => __( 'Add lesson', 'dora-stratou' ),
				'edit_item'          => __( 'Edit lesson', 'dora-stratou' ),
				'all_items'          => __( 'All lessons', 'dora-stratou' ),
				'search_items'       => __( 'Search lessons', 'dora-stratou' ),
				'not_found'          => __( 'No lessons found.', 'dora-stratou' ),
				'menu_name'          => __( 'Lessons', 'dora-stratou' ),
			),
			'description'        => __( 'Regular weekly dance lessons of the school, shown in the timetable.', 'dora-stratou' ),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'publicly_queryable' => false,
			'exclude_from_search'=> true,
			'menu_icon'          => 'dashicons-groups',
			'menu_position'      => 5,
			'supports'           => array( 'title', 'excerpt', 'page-attributes', 'custom-fields', 'revisions' ),
		)
	);

	register_post_meta(
		'ds_course',
		'ds_slots',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '[]',
			'description'       => 'JSON list of {day:1-7, start:"HH:MM", end:"HH:MM", from:"YYYY-MM-DD"|"" , until:"YYYY-MM-DD"|""}',
			'show_in_rest'      => true,
			'sanitize_callback' => static fn( $v ) => wp_json_encode( ds_course_clean_slots( is_string( $v ) ? json_decode( $v, true ) : $v ) ),
			'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
		)
	);
	register_post_meta(
		'ds_course',
		'ds_teacher',
		array(
			'type'          => 'integer',
			'single'        => true,
			'default'       => 0,
			'show_in_rest'  => true,
			'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
		)
	);
}
add_action( 'init', 'ds_courses_register' );

/** Normalise a slot list: valid weekday and times, sorted by day and start. */
function ds_course_clean_slots( $slots ): array {
	$out = array();
	foreach ( is_array( $slots ) ? $slots : array() as $s ) {
		if ( ! is_array( $s ) ) {
			continue;
		}
		$day   = (int) ( $s['day'] ?? 0 );
		$start = ds_course_time( (string) ( $s['start'] ?? '' ) );
		$end   = ds_course_time( (string) ( $s['end'] ?? '' ) );
		if ( $day < 1 || $day > 7 || '' === $start ) {
			continue;
		}
		$date = static fn( $d ) => preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $d ) ? (string) $d : '';
		$out[] = array(
			'day'   => $day,
			'start' => $start,
			'end'   => $end,
			'from'  => $date( $s['from'] ?? '' ),
			'until' => $date( $s['until'] ?? '' ),
		);
	}
	usort( $out, static fn( $a, $b ) => array( $a['day'], $a['start'] ) <=> array( $b['day'], $b['start'] ) );
	return $out;
}

/** "9:5" / "09.30" / "0930" → "09:30", or '' when not a time. */
function ds_course_time( string $t ): string {
	$t = trim( str_replace( '.', ':', $t ) );
	if ( preg_match( '/^(\d{1,2}):?(\d{2})$/', $t, $m ) && (int) $m[1] < 24 && (int) $m[2] < 60 ) {
		return sprintf( '%02d:%02d', (int) $m[1], (int) $m[2] );
	}
	return '';
}

/** Slots of a course. */
function ds_course_slots( int $post_id ): array {
	return ds_course_clean_slots( json_decode( (string) get_post_meta( $post_id, 'ds_slots', true ), true ) );
}

/** Slots in force on a date (Y-m-d): no "from" or from ≤ date, no "until" or until ≥ date. */
function ds_course_slots_on( int $post_id, string $date ): array {
	return array_values(
		array_filter(
			ds_course_slots( $post_id ),
			static fn( $s ) => ( '' === $s['from'] || $s['from'] <= $date ) && ( '' === $s['until'] || $s['until'] >= $date )
		)
	);
}

/* ------------------------------------------------------------------ */
/* Admin: slot editor and teacher                                      */
/* ------------------------------------------------------------------ */

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'ds_course_details', __( 'Lesson details', 'dora-stratou' ), 'ds_core_render_box', 'ds_course', 'normal', 'high', array( 'fields' => ds_core_course_fields() ) );
		add_meta_box( 'ds_course_slots', __( 'Weekly schedule', 'dora-stratou' ), 'ds_course_render_slots', 'ds_course', 'normal', 'high' );
	}
);

function ds_course_render_slots( WP_Post $post ): void {
	wp_nonce_field( 'ds_course_slots', 'ds_course_slots_nonce' );
	$slots   = ds_course_slots( $post->ID );
	$slots[] = array(
		'day'   => 0,
		'start' => '',
		'end'   => '',
		'from'  => '',
		'until' => '',
	);
	$days    = ds_weekdays();
	echo '<p class="description" style="margin-top:0">' . esc_html__( 'One line per weekly meeting. To move a class during the season, set "Until" on the old line and add a new line with "From", so the timetable changes on that date. An empty line is ignored; clear the day to remove a line.', 'dora-stratou' ) . '</p>';
	echo '<table class="widefat striped ds-slots"><thead><tr>';
	foreach ( array( __( 'Day', 'dora-stratou' ), __( 'Start', 'dora-stratou' ), __( 'End', 'dora-stratou' ), __( 'From (optional)', 'dora-stratou' ), __( 'Until (optional)', 'dora-stratou' ) ) as $h ) {
		echo '<th>' . esc_html( $h ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $slots as $i => $s ) {
		echo '<tr><td><select name="ds_slots[' . (int) $i . '][day]"><option value="0">—</option>';
		foreach ( $days as $n => $label ) {
			printf( '<option value="%d" %s>%s</option>', (int) $n, selected( (int) $s['day'], $n, false ), esc_html( $label ) );
		}
		echo '</select></td>';
		foreach ( array( 'start' => 'time', 'end' => 'time', 'from' => 'date', 'until' => 'date' ) as $k => $type ) {
			printf( '<td><input type="%1$s" name="ds_slots[%2$d][%3$s]" value="%4$s"></td>', esc_attr( $type ), (int) $i, esc_attr( $k ), esc_attr( (string) $s[ $k ] ) );
		}
		echo '</tr>';
	}
	echo '</tbody></table>';
	echo '<p><button type="button" class="button" id="ds-slot-add">' . esc_html__( 'Add a line', 'dora-stratou' ) . '</button></p>';
	?>
	<script>
	document.getElementById('ds-slot-add').addEventListener('click', function () {
		var body = document.querySelector('.ds-slots tbody'), last = body.lastElementChild, row = last.cloneNode(true), n = body.children.length;
		row.querySelectorAll('select,input').forEach(function (el) { el.name = el.name.replace(/\[\d+\]/, '[' + n + ']'); el.value = el.tagName === 'SELECT' ? '0' : ''; });
		body.appendChild(row);
	});
	</script>
	<?php
	$teacher = (int) get_post_meta( $post->ID, 'ds_teacher', true );
	$people  = get_posts(
		array(
			'post_type'      => 'ds_person',
			'posts_per_page' => 200,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'post_status'    => array( 'publish', 'draft' ),
		)
	);
	echo '<p><label for="ds-teacher" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html__( 'Teacher (optional)', 'dora-stratou' ) . '</label>';
	echo '<select id="ds-teacher" name="ds_teacher"><option value="0">—</option>';
	foreach ( $people as $p ) {
		printf( '<option value="%d" %s>%s</option>', (int) $p->ID, selected( $teacher, $p->ID, false ), esc_html( get_the_title( $p ) ) );
	}
	echo '</select> <span class="description">' . esc_html__( 'From People.', 'dora-stratou' ) . '</span></p>';
}

add_action(
	'save_post_ds_course',
	static function ( int $post_id ) {
		if ( ! isset( $_POST['ds_course_slots_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ds_course_slots_nonce'] ), 'ds_course_slots' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned field by field.
		$raw = isset( $_POST['ds_slots'] ) && is_array( $_POST['ds_slots'] ) ? wp_unslash( $_POST['ds_slots'] ) : array();
		update_post_meta( $post_id, 'ds_slots', wp_slash( wp_json_encode( ds_course_clean_slots( $raw ) ) ) );
		update_post_meta( $post_id, 'ds_teacher', isset( $_POST['ds_teacher'] ) ? absint( $_POST['ds_teacher'] ) : 0 );
	}
);

/* Admin list: order, availability and a short schedule. */
add_filter(
	'manage_ds_course_posts_columns',
	static function ( array $cols ): array {
		$date = $cols['date'] ?? null;
		unset( $cols['date'] );
		$cols['ds_schedule']     = __( 'Schedule', 'dora-stratou' );
		$cols['ds_availability'] = __( 'Availability', 'dora-stratou' );
		$cols['menu_order']      = __( 'Order', 'dora-stratou' );
		if ( $date ) {
			$cols['date'] = $date;
		}
		return $cols;
	}
);
add_action(
	'manage_ds_course_posts_custom_column',
	static function ( string $col, int $post_id ) {
		if ( 'ds_schedule' === $col ) {
			echo esc_html( ds_course_schedule_text( $post_id, wp_date( 'Y-m-d' ) ) );
		} elseif ( 'ds_availability' === $col ) {
			$a = (string) get_post_meta( $post_id, 'ds_availability', true );
			echo esc_html( ds_core_course_fields()['ds_availability']['choices'][ $a ? $a : 'active' ] ?? '' );
		} elseif ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	},
	10,
	2
);
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() && $q->is_main_query() && 'ds_course' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/** "Mon 18:00–19:30 · Thu 20:00–21:30" for the slots in force on a date. */
function ds_course_schedule_text( int $post_id, string $date ): string {
	$days = ds_weekdays( true );
	$out  = array();
	foreach ( ds_course_slots_on( $post_id, $date ) as $s ) {
		$out[] = $days[ $s['day'] ] . ' ' . $s['start'] . ( $s['end'] ? '–' . $s['end'] : '' );
	}
	return implode( ' · ', $out );
}

/* ------------------------------------------------------------------ */
/* Timetable                                                           */
/* ------------------------------------------------------------------ */

/**
 * Timetable data for a date: courses in order, each with its slots per day.
 *
 * @return array{year:string,date:string,days:int[],rows:array}
 */
function ds_timetable_data( string $date = '' ): array {
	$date = '' !== $date ? $date : (string) apply_filters( 'ds_timetable_date', wp_date( 'Y-m-d' ) );
	$q    = new WP_Query(
		array(
			'post_type'      => 'ds_course',
			'posts_per_page' => 100,
			'no_found_rows'  => true,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array(
					'key'     => 'ds_availability',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => 'ds_availability',
					'value'   => 'past',
					'compare' => '!=',
				),
			),
		)
	);
	$rows = array();
	$used = array();
	foreach ( $q->posts as $p ) {
		$cells = array();
		foreach ( ds_course_slots_on( $p->ID, $date ) as $s ) {
			$cells[ $s['day'] ][] = $s['start'] . ( $s['end'] ? '–' . $s['end'] : '' );
			$used[ $s['day'] ]    = true;
		}
		$teacher = (int) get_post_meta( $p->ID, 'ds_teacher', true );
		// Upcoming cancellations (next 14 days) from Programme special events.
		$cancel = array();
		if ( function_exists( 'ds_course_cancellations' ) ) {
			$until = wp_date( 'Y-m-d', strtotime( $date . ' +14 days' ) );
			foreach ( ds_course_cancellations( $p->ID, $date, $until ) as $day => $items ) {
				foreach ( $items as $it ) {
					$cancel[] = trim( sprintf( /* translators: %s: date */ __( 'Cancelled on %s', 'dora-stratou' ), wp_date( 'D j/n', strtotime( $day ) ) ) . ( '' !== $it['note'] ? ' (' . $it['note'] . ')' : '' ) );
				}
			}
		}
		$rows[]  = array(
			'id'      => $p->ID,
			'title'   => get_the_title( $p ),
			'level'   => (string) get_post_meta( $p->ID, 'ds_level', true ),
			'note'    => implode( ' · ', array_filter( array_merge( array( (string) get_post_meta( $p->ID, 'ds_status_note', true ) ), $cancel ) ) ),
			'avail'   => (string) get_post_meta( $p->ID, 'ds_availability', true ),
			'teacher' => $teacher ? get_the_title( $teacher ) : '',
			'place'   => ( function_exists( 'ds_entry_location' ) && ( $loc = ds_entry_location( $p->ID ) ) && 'filopappou' !== $loc->slug ) ? $loc->name : '', // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition
			'excerpt' => has_excerpt( $p ) ? get_the_excerpt( $p ) : '',
			'cells'   => $cells,
		);
	}
	// Monday to Friday always; weekend columns only when a class meets then.
	$days = array_values( array_filter( range( 1, 7 ), static fn( $d ) => $d <= 5 || ! empty( $used[ $d ] ) ) );
	return array(
		'year' => function_exists( 'ds_mod' ) ? ds_mod( 'ds_academic_year' ) : (string) get_theme_mod( 'ds_academic_year', '' ),
		'date' => $date,
		'days' => $days,
		'rows' => $rows,
	);
}

/**
 * Timetable HTML: a table and a list per day. CSS shows the table only when
 * its box is wide enough for all day columns (container query), else the list.
 */
function ds_timetable_html( array $atts = array() ): string {
	$data = ds_timetable_data( (string) ( $atts['date'] ?? '' ) );
	if ( ! $data['rows'] ) {
		return '';
	}
	$long  = ds_weekdays();
	$short = ds_weekdays( true );
	ob_start();
	$caption = '' !== $data['year']
		/* translators: %s: academic year, e.g. 2026–2027 */
		? sprintf( __( 'Weekly timetable %s', 'dora-stratou' ), $data['year'] )
		: __( 'Weekly timetable', 'dora-stratou' );
	?>
	<div class="timetable">
		<table class="timetable__grid">
			<caption><?php echo esc_html( $caption ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Class', 'dora-stratou' ); ?></th>
					<?php foreach ( $data['days'] as $d ) : ?>
						<th scope="col"><abbr title="<?php echo esc_attr( $long[ $d ] ); ?>"><?php echo esc_html( $short[ $d ] ); ?></abbr></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $data['rows'] as $r ) : ?>
				<tr>
					<th scope="row">
						<span class="timetable__name"><?php echo esc_html( $r['title'] ); ?></span>
						<?php if ( '' !== $r['level'] ) : ?><span class="timetable__level"><?php echo esc_html( $r['level'] ); ?></span><?php endif; ?>
						<?php if ( '' !== $r['place'] ) : ?><span class="timetable__place"><?php echo esc_html( $r['place'] ); ?></span><?php endif; ?>
						<?php if ( '' !== $r['note'] ) : ?><span class="timetable__note"><?php echo esc_html( $r['note'] ); ?></span><?php endif; ?>
						<?php if ( 'on_request' === $r['avail'] ) : ?><span class="timetable__note"><?php esc_html_e( 'On request', 'dora-stratou' ); ?></span><?php endif; ?>
					</th>
					<?php foreach ( $data['days'] as $d ) : ?>
						<td>
							<?php foreach ( $r['cells'][ $d ] ?? array() as $time ) : ?>
								<span class="timetable__slot"><?php echo esc_html( $time ); ?></span>
							<?php endforeach; ?>
						</td>
					<?php endforeach; ?>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<div class="timetable__days">
			<p class="timetable__caption"><?php echo esc_html( $caption ); ?></p>
			<?php
			foreach ( $data['days'] as $d ) :
				$items = array();
				foreach ( $data['rows'] as $r ) {
					foreach ( $r['cells'][ $d ] ?? array() as $time ) {
						$items[] = array( $time, $r );
					}
				}
				if ( ! $items ) {
					continue;
				}
				usort( $items, static fn( $a, $b ) => strcmp( $a[0], $b[0] ) );
				?>
				<section class="timetable__day">
					<h3 class="timetable__dayname"><?php echo esc_html( $long[ $d ] ); ?></h3>
					<ul>
						<?php foreach ( $items as $it ) : ?>
						<li><span class="timetable__time"><?php echo esc_html( $it[0] ); ?></span> <span class="timetable__what"><span class="timetable__name"><?php echo esc_html( $it[1]['title'] ); ?></span><?php echo '' !== $it[1]['level'] ? ' <span class="timetable__level">' . esc_html( $it[1]['level'] ) . '</span>' : ''; ?><?php echo '' !== $it[1]['place'] ? ' <span class="timetable__place">' . esc_html( $it[1]['place'] ) . '</span>' : ''; ?></span></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
			<?php
			$notes = array_filter( $data['rows'], static fn( $r ) => '' !== $r['note'] || 'on_request' === $r['avail'] );
			if ( $notes ) :
				?>
				<ul class="timetable__notes">
					<?php foreach ( $notes as $r ) : ?>
					<li><strong><?php echo esc_html( $r['title'] ); ?>:</strong> <?php echo esc_html( '' !== $r['note'] ? $r['note'] : __( 'On request', 'dora-stratou' ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'ds_timetable', 'ds_timetable_html' );

/** Courses shown as "past activity": title and excerpt, no dates. */
function ds_courses_past(): array {
	return get_posts(
		array(
			'post_type'      => 'ds_course',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'meta_key'       => 'ds_availability', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'past', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}
