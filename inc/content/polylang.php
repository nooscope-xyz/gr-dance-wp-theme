<?php
/**
 * Polylang integration: make the content types translatable and keep the
 * factual fields (dates, status, links) in sync across translations, so a
 * change made in Greek is not stale in English. Text fields (venue, time,
 * status note, label) stay per language.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pll_get_post_types',
	static function ( array $types ): array {
		$types['ds_event']  = 'ds_event';
		$types['ds_story']  = 'ds_story';
		$types['ds_person'] = 'ds_person';
		$types['ds_course'] = 'ds_course';
		$types['ds_publication'] = 'ds_publication';
		return $types;
	}
);

add_filter(
	'pll_get_taxonomies',
	static function ( array $taxes ): array {
		$taxes['ds_kind']  = 'ds_kind';
		$taxes['ds_group'] = 'ds_group';
		$taxes['ds_location'] = 'ds_location';
		$taxes['ds_audience'] = 'ds_audience';
		$taxes['ds_pubtype']  = 'ds_pubtype';
		return $taxes;
	}
);

add_filter(
	'pll_copy_post_metas',
	static function ( array $keys ): array {
		return array_merge( $keys, array( 'ds_start', 'ds_end', 'ds_action', 'ds_action_url', 'ds_status', 'ds_featured', 'ds_slots', 'ds_availability', 'ds_teacher', 'ds_sessions', 'ds_course_ref', 'ds_slot_index', 'ds_show_night', 'ds_pub_year', 'ds_pub_url' ) );
	}
);
