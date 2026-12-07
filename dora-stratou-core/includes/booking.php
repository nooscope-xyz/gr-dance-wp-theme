<?php
/**
 * Booking placeholder.
 *
 * Ticketing and booking are out of scope for v1. This file fixes the seams
 * a later ticketing integration plugs into, so templates never change:
 *
 * 1. ds_core_booking_url( $post_id ) — every Book / Register button uses it.
 *    Order: the entry's own "Action link" field, then the `ds_core_booking_url`
 *    filter, then the entry page's #booking anchor.
 * 2. REST: GET|POST /wp-json/ds/v1/booking/<id> answers 501 Not Implemented
 *    with a stable JSON shape. A provider replaces it via the
 *    `ds_core_booking_handler` filter.
 *
 * @package DoraStratouCore
 */

defined( 'ABSPATH' ) || exit;

function ds_core_booking_url( int $post_id ): string {
	$custom = (string) get_post_meta( $post_id, 'ds_action_url', true );
	if ( $custom ) {
		return $custom;
	}
	$default = get_permalink( $post_id ) . '#booking';
	return (string) apply_filters( 'ds_core_booking_url', $default, $post_id );
}

/** Whether online booking is live. False in v1; a provider flips it. */
function ds_core_booking_enabled(): bool {
	return (bool) apply_filters( 'ds_core_booking_enabled', false );
}

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'ds/v1',
			'/booking/(?P<id>\d+)',
			array(
				'methods'             => array( 'GET', 'POST' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array(
						'validate_callback' => static fn( $v ) => is_numeric( $v ),
					),
				),
				'callback'            => static function ( WP_REST_Request $req ) {
					$id   = (int) $req['id'];
					$post = get_post( $id );
					if ( ! $post || 'ds_event' !== $post->post_type || 'publish' !== $post->post_status ) {
						return new WP_Error( 'ds_booking_not_found', __( 'Programme entry not found.', 'dora-stratou-core' ), array( 'status' => 404 ) );
					}
					$handler = apply_filters( 'ds_core_booking_handler', null, $req, $post );
					if ( null !== $handler ) {
						return rest_ensure_response( $handler );
					}
					return new WP_REST_Response(
						array(
							'code'    => 'ds_booking_not_available',
							'message' => __( 'Online booking is not available yet.', 'dora-stratou-core' ),
							'entry'   => array(
								'id'     => $id,
								'title'  => get_the_title( $post ),
								'start'  => get_post_meta( $id, 'ds_start', true ),
								'status' => get_post_meta( $id, 'ds_status', true ),
								'url'    => get_permalink( $post ),
							),
						),
						501
					);
				},
			)
		);
	}
);
