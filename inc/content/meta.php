<?php
/**
 * Post meta for programme entries, stories and people, plus a plain meta box.
 *
 * Every field is registered with show_in_rest so the secretariat assistant
 * (planned as a separate Nooscope module) can read and write it over REST.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions. type: date | time | text | textarea | url | select | bool.
 */
function ds_core_event_fields(): array {
	return array(
		'ds_start'       => array(
			'label' => __( 'Start date', 'dora-stratou' ),
			'type'  => 'date',
			'help'  => __( 'First (or only) date. Entries are listed by this date.', 'dora-stratou' ),
		),
		'ds_end'         => array(
			'label' => __( 'End date', 'dora-stratou' ),
			'type'  => 'date',
			'help'  => __( 'Optional. For runs, courses and multi-day workshops.', 'dora-stratou' ),
		),
		'ds_time'        => array(
			'label' => __( 'Time', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Free text, e.g. 21:30 or Tue & Thu 18:00.', 'dora-stratou' ),
		),
		'ds_venue'       => array(
			'label' => __( 'Venue', 'dora-stratou' ),
			'type'  => 'text',
		),
		'ds_action'      => array(
			'label'   => __( 'Main action', 'dora-stratou' ),
			'type'    => 'select',
			'choices' => array(
				'book'     => __( 'Book', 'dora-stratou' ),
				'register' => __( 'Register', 'dora-stratou' ),
				'info'     => __( 'More info', 'dora-stratou' ),
				'none'     => __( 'None', 'dora-stratou' ),
			),
			'default' => 'info',
			'help'    => __( 'Book and Register show only when an action link is set (or online booking is on); otherwise the entry shows More info.', 'dora-stratou' ),
		),
		'ds_action_url'  => array(
			'label' => __( 'Action link', 'dora-stratou' ),
			'type'  => 'url',
			'help'  => __( 'Optional external link (ticketing, form). Empty uses the site booking placeholder.', 'dora-stratou' ),
		),
		'ds_status'      => array(
			'label'   => __( 'Status', 'dora-stratou' ),
			'type'    => 'select',
			'choices' => array(
				'scheduled' => __( 'Scheduled', 'dora-stratou' ),
				'changed'   => __( 'Changed', 'dora-stratou' ),
				'cancelled' => __( 'Cancelled', 'dora-stratou' ),
				'soldout'   => __( 'Sold out / full', 'dora-stratou' ),
			),
			'default' => 'scheduled',
		),
		'ds_status_note' => array(
			'label' => __( 'Status note', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Shown next to the entry, e.g. "Moved to 22:00".', 'dora-stratou' ),
		),
		'ds_fee'          => array(
			'label' => __( 'Fee (optional)', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Free text, e.g. "€200 (€160 for CID members)" or "Free".', 'dora-stratou' ),
		),
		'ds_registration' => array(
			'label' => __( 'How to take part (optional)', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'e.g. "Registration at the office, 210 324 4395" or "No booking needed".', 'dora-stratou' ),
		),
		'ds_availability' => array(
			'label'   => __( 'Availability', 'dora-stratou' ),
			'type'    => 'select',
			'choices' => array(
				'active'     => __( 'Running', 'dora-stratou' ),
				'on_request' => __( 'On request', 'dora-stratou' ),
				'past'       => __( 'Past activity (shown without dates)', 'dora-stratou' ),
			),
			'default' => 'active',
		),
		'ds_show_night'  => array(
			'label' => __( 'Applies to the show night on its start date (change or cancellation of that night)', 'dora-stratou' ),
			'type'  => 'bool',
		),
		'ds_featured'    => array(
			'label' => __( 'Feature on the home page ("Don\'t miss")', 'dora-stratou' ),
			'type'  => 'bool',
		),
	);
}

function ds_core_story_fields(): array {
	return array(
		'ds_label'    => array(
			'label' => __( 'Label', 'dora-stratou' ),
			'type'  => 'text',
			'help'  => __( 'Short tag shown above the title, e.g. "Video · 6′" or "Audio".', 'dora-stratou' ),
		),
		'ds_featured' => array(
			'label' => __( 'Lead story on the home page', 'dora-stratou' ),
			'type'  => 'bool',
		),
	);
}

function ds_core_sanitize_field( $value, array $field ) {
	switch ( $field['type'] ) {
		case 'date':
			$value = sanitize_text_field( (string) $value );
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
		case 'url':
			return esc_url_raw( (string) $value );
		case 'select':
			return array_key_exists( (string) $value, $field['choices'] ) ? (string) $value : ( $field['default'] ?? '' );
		case 'bool':
			return (bool) $value;
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		default:
			return sanitize_text_field( (string) $value );
	}
}

/** Every post type with fields, and its field definitions. */
function ds_core_field_sets(): array {
	return array(
		'ds_event'  => ds_core_event_fields(),
		'ds_story'  => ds_core_story_fields(),
		'ds_person' => ds_core_person_fields(),
		'ds_course' => ds_core_course_fields(),
		'ds_publication' => ds_core_publication_fields(),
	);
}

function ds_core_register_meta(): void {
	foreach ( ds_core_field_sets() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => 'bool' === $field['type'] ? 'boolean' : 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => 'bool' === $field['type'] ? false : ( $field['default'] ?? '' ),
					'sanitize_callback' => static fn( $v ) => ds_core_sanitize_field( $v, $field ),
					'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}
}
add_action( 'init', 'ds_core_register_meta' );

/* ------------------------------------------------------------------ */
/* Meta box                                                            */
/* ------------------------------------------------------------------ */

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'ds_event_details', __( 'Programme details', 'dora-stratou' ), 'ds_core_render_box', 'ds_event', 'normal', 'high', array( 'fields' => ds_core_event_fields() ) );
		add_meta_box( 'ds_story_details', __( 'Story details', 'dora-stratou' ), 'ds_core_render_box', 'ds_story', 'side', 'default', array( 'fields' => ds_core_story_fields() ) );
		add_meta_box( 'ds_person_details', __( 'Person details', 'dora-stratou' ), 'ds_core_render_box', 'ds_person', 'normal', 'high', array( 'fields' => ds_core_person_fields() ) );
	}
);

function ds_core_render_box( WP_Post $post, array $box ): void {
	wp_nonce_field( 'ds_core_meta', 'ds_core_meta_nonce' );
	echo '<div class="ds-core-fields" style="display:grid;gap:12px">';
	foreach ( $box['args']['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'ds-' . $key;
		echo '<p style="margin:0">';
		if ( 'bool' === $field['type'] ) {
			printf(
				'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $key ),
				checked( (bool) $value, true, false ),
				esc_html( $field['label'] )
			);
		} else {
			printf( '<label for="%s" style="display:block;font-weight:600;margin-bottom:4px">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
			if ( 'select' === $field['type'] ) {
				$value = $value ? $value : ( $field['default'] ?? '' );
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $field['choices'] as $k => $label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $value, $k, false ), esc_html( $label ) );
				}
				echo '</select>';
			} elseif ( 'textarea' === $field['type'] ) {
				printf( '<textarea class="widefat" rows="5" id="%1$s" name="%2$s">%3$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( (string) $value ) );
			} else {
				$type = array(
					'date' => 'date',
					'url'  => 'url',
				)[ $field['type'] ] ?? 'text';
				printf( '<input class="widefat" type="%1$s" id="%2$s" name="%3$s" value="%4$s">', esc_attr( $type ), esc_attr( $id ), esc_attr( $key ), esc_attr( (string) $value ) );
			}
		}
		if ( ! empty( $field['help'] ) ) {
			printf( '<span class="description" style="display:block">%s</span>', esc_html( $field['help'] ) );
		}
		echo '</p>';
	}
	echo '</div>';
}

add_action(
	'save_post',
	static function ( int $post_id, WP_Post $post ) {
		if ( ! isset( $_POST['ds_core_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ds_core_meta_nonce'] ), 'ds_core_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = ds_core_field_sets()[ $post->post_type ] ?? array();
		foreach ( $fields as $key => $field ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field type.
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ( 'bool' === $field['type'] ? false : '' );
			update_post_meta( $post_id, $key, ds_core_sanitize_field( $raw, $field ) );
		}
	},
	10,
	2
);

/* Admin list: show the start date and status. */
add_filter(
	'manage_ds_event_posts_columns',
	static function ( array $cols ): array {
		$cols['ds_start']  = __( 'Date', 'dora-stratou' );
		$cols['ds_status'] = __( 'Status', 'dora-stratou' );
		return $cols;
	}
);
add_action(
	'manage_ds_event_posts_custom_column',
	static function ( string $col, int $post_id ) {
		if ( 'ds_start' === $col ) {
			echo esc_html( (string) get_post_meta( $post_id, 'ds_start', true ) );
		} elseif ( 'ds_status' === $col ) {
			$s = get_post_meta( $post_id, 'ds_status', true );
			echo esc_html( ds_core_event_fields()['ds_status']['choices'][ $s ] ?? '' );
		}
	},
	10,
	2
);
add_filter(
	'manage_edit-ds_event_sortable_columns',
	static function ( array $cols ): array {
		$cols['ds_start'] = 'ds_start';
		return $cols;
	}
);
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() && $q->is_main_query() && 'ds_start' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', 'ds_start' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);
