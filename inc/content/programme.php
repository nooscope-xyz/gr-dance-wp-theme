<?php
/**
 * Programme entries: sessions and the link to a regular lesson.
 *
 * Occasional activities (summer lessons, seminars, workshops, lectures,
 * festivals, auditions) share the Programme (ds_event). Beyond the fields in
 * meta.php they can hold:
 *
 * - ds_sessions    JSON list of {date:"YYYY-MM-DD", start:"HH:MM", end:"HH:MM"}
 *                  for multi-day courses that meet on given dates.
 * - ds_course_ref  A regular lesson (ds_course) this entry is about, e.g. the
 *                  cancellation of one meeting ("special event"), with
 * - ds_slot_index  the line of that lesson's weekly schedule (0 = first), or -1.
 *
 * A performance run ("10/6 – 20/6: dances from Crete, Pontos and Epirus") is
 * one entry of kind Performance with a start and an end date.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_meta(
			'ds_event',
			'ds_sessions',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '[]',
				'description'       => 'JSON list of {date:"YYYY-MM-DD", start:"HH:MM", end:"HH:MM"}',
				'show_in_rest'      => true,
				'sanitize_callback' => static fn( $v ) => wp_json_encode( ds_event_clean_sessions( is_string( $v ) ? json_decode( $v, true ) : $v ) ),
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);
		foreach ( array( 'ds_course_ref' => 0, 'ds_slot_index' => -1 ) as $key => $default ) {
			register_post_meta(
				'ds_event',
				$key,
				array(
					'type'          => 'integer',
					'single'        => true,
					'default'       => $default,
					'show_in_rest'  => true,
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}
);

/** Valid sessions, sorted by date and time. */
function ds_event_clean_sessions( $sessions ): array {
	$out = array();
	foreach ( is_array( $sessions ) ? $sessions : array() as $s ) {
		if ( ! is_array( $s ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) ( $s['date'] ?? '' ) ) ) {
			continue;
		}
		$out[] = array(
			'date'  => (string) $s['date'],
			'start' => function_exists( 'ds_course_time' ) ? ds_course_time( (string) ( $s['start'] ?? '' ) ) : '',
			'end'   => function_exists( 'ds_course_time' ) ? ds_course_time( (string) ( $s['end'] ?? '' ) ) : '',
		);
	}
	usort( $out, static fn( $a, $b ) => array( $a['date'], $a['start'] ) <=> array( $b['date'], $b['start'] ) );
	return $out;
}

function ds_event_sessions( int $post_id ): array {
	return ds_event_clean_sessions( json_decode( (string) get_post_meta( $post_id, 'ds_sessions', true ), true ) );
}

/* ------------------------------------------------------------------ */
/* Admin                                                               */
/* ------------------------------------------------------------------ */

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'ds_event_sessions', __( 'Sessions and related lesson', 'dora-stratou' ), 'ds_event_render_sessions', 'ds_event', 'normal', 'default' );
	}
);

function ds_event_render_sessions( WP_Post $post ): void {
	wp_nonce_field( 'ds_event_sessions', 'ds_event_sessions_nonce' );
	$rows   = ds_event_sessions( $post->ID );
	$rows[] = array(
		'date'  => '',
		'start' => '',
		'end'   => '',
	);
	echo '<p class="description" style="margin-top:0">' . esc_html__( 'Optional. For a course or seminar that meets on several dates, one line per meeting. A single performance or a run with the same hours needs only the dates above.', 'dora-stratou' ) . '</p>';
	echo '<table class="widefat striped ds-sessions"><thead><tr><th>' . esc_html__( 'Date', 'dora-stratou' ) . '</th><th>' . esc_html__( 'Start', 'dora-stratou' ) . '</th><th>' . esc_html__( 'End', 'dora-stratou' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $i => $r ) {
		echo '<tr>';
		foreach ( array( 'date' => 'date', 'start' => 'time', 'end' => 'time' ) as $k => $type ) {
			printf( '<td><input type="%1$s" name="ds_sessions[%2$d][%3$s]" value="%4$s"></td>', esc_attr( $type ), (int) $i, esc_attr( $k ), esc_attr( (string) $r[ $k ] ) );
		}
		echo '</tr>';
	}
	echo '</tbody></table><p><button type="button" class="button" id="ds-session-add">' . esc_html__( 'Add a line', 'dora-stratou' ) . '</button></p>';
	?>
	<script>
	document.getElementById('ds-session-add').addEventListener('click', function () {
		var body = document.querySelector('.ds-sessions tbody'), row = body.lastElementChild.cloneNode(true), n = body.children.length;
		row.querySelectorAll('input').forEach(function (el) { el.name = el.name.replace(/\[\d+\]/, '[' + n + ']'); el.value = ''; });
		body.appendChild(row);
	});
	</script>
	<?php
	$course  = (int) get_post_meta( $post->ID, 'ds_course_ref', true );
	$slot    = (int) get_post_meta( $post->ID, 'ds_slot_index', true );
	$courses = get_posts(
		array(
			'post_type'      => 'ds_course',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	echo '<p><label for="ds-course-ref" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html__( 'Related lesson (optional)', 'dora-stratou' ) . '</label>';
	echo '<select id="ds-course-ref" name="ds_course_ref"><option value="0">—</option>';
	foreach ( $courses as $c ) {
		printf( '<option value="%d" %s>%s</option>', (int) $c->ID, selected( $course, $c->ID, false ), esc_html( get_the_title( $c ) ) );
	}
	echo '</select> ';
	echo '<label for="ds-slot-index">' . esc_html__( 'Schedule line', 'dora-stratou' ) . '</label> <select id="ds-slot-index" name="ds_slot_index"><option value="-1">' . esc_html__( 'All', 'dora-stratou' ) . '</option>';
	if ( $course && function_exists( 'ds_course_slots' ) ) {
		$days = ds_weekdays( true );
		foreach ( ds_course_slots( $course ) as $i => $s ) {
			printf( '<option value="%d" %s>%s</option>', (int) $i, selected( $slot, $i, false ), esc_html( $days[ $s['day'] ] . ' ' . $s['start'] ) );
		}
	}
	echo '</select></p><p class="description">' . esc_html__( 'Use with the kind "Special event or cancellation" and the status Cancelled to cancel one meeting of a regular lesson: set the date above and pick the lesson. Save once to list its schedule lines.', 'dora-stratou' ) . '</p>';
}

add_action(
	'save_post_ds_event',
	static function ( int $post_id ) {
		if ( ! isset( $_POST['ds_event_sessions_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ds_event_sessions_nonce'] ), 'ds_event_sessions' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned field by field.
		$raw = isset( $_POST['ds_sessions'] ) && is_array( $_POST['ds_sessions'] ) ? wp_unslash( $_POST['ds_sessions'] ) : array();
		update_post_meta( $post_id, 'ds_sessions', wp_slash( wp_json_encode( ds_event_clean_sessions( $raw ) ) ) );
		update_post_meta( $post_id, 'ds_course_ref', isset( $_POST['ds_course_ref'] ) ? absint( $_POST['ds_course_ref'] ) : 0 );
		update_post_meta( $post_id, 'ds_slot_index', isset( $_POST['ds_slot_index'] ) ? (int) $_POST['ds_slot_index'] : -1 );
	}
);

/**
 * Cancellations of a regular lesson in a date range: Programme entries with
 * status Cancelled that point at the lesson. Keyed by date (Y-m-d).
 *
 * @return array<string,array{slot:int,note:string,id:int}[]>
 */
function ds_course_cancellations( int $course_id, string $from, string $to ): array {
	$q   = get_posts(
		array(
			'post_type'      => 'ds_event',
			'posts_per_page' => 50,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => 'ds_course_ref',
					'value' => $course_id,
				),
				array(
					'key'   => 'ds_status',
					'value' => 'cancelled',
				),
				array(
					'key'     => 'ds_start',
					'value'   => array( $from, $to ),
					'compare' => 'BETWEEN',
				),
			),
		)
	);
	$out = array();
	foreach ( $q as $p ) {
		$out[ (string) get_post_meta( $p->ID, 'ds_start', true ) ][] = array(
			'slot' => (int) get_post_meta( $p->ID, 'ds_slot_index', true ),
			'note' => (string) get_post_meta( $p->ID, 'ds_status_note', true ),
			'id'   => $p->ID,
		);
	}
	return $out;
}
