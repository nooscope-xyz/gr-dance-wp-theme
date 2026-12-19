<?php
/**
 * Customizer: appearance defaults, season, hero per season, contact details.
 *
 * Text defaults are the Greek placeholders from the v4 mock-up; the theatre
 * replaces them. Bracketed values ([ΔΙΕΥΘΥΝΣΗ]) are still unknown.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Defaults for every text mod, in the language being shown. */
function ds_mod_defaults(): array {
	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	return str_starts_with( $locale, 'el' ) ? ds_mod_defaults_el() : ds_mod_defaults_en();
}

/** Greek placeholders from the v4 mock-up. */
function ds_mod_defaults_el(): array {
	return array(
		// Summer (May–Sep).
		'ds_hero_summer_kicker' => 'Θερινές παραστάσεις',
		'ds_hero_summer_title'  => 'Χοροί της Ελλάδας κάτω από τον ουρανό του Φιλοπάππου',
		'ds_hero_summer_meta'   => 'Υπαίθριο θέατρο Φιλοπάππου · από [ΗΜΕΡΟΜΗΝΙΑ] έως [ΗΜΕΡΟΜΗΝΙΑ]',
		'ds_hero_summer_link'   => 'Δείτε το τρέιλερ',
		'ds_hero_summer_link_url' => '',
		// Winter (Oct–Apr).
		'ds_hero_winter_kicker' => 'Σχολή χορού',
		'ds_hero_winter_title'  => 'Μάθετε τους χορούς της Ελλάδας',
		'ds_hero_winter_meta'   => 'Τμήματα ενηλίκων και παιδιών · Οκτώβριος – Απρίλιος',
		'ds_hero_winter_link'   => 'Τα τμήματα',
		'ds_hero_winter_link_url' => '',
		// Shared.
		'ds_hero_caption'       => '[Λεζάντα φωτογραφίας αρχείου · έτος]',
		'ds_name_line1'         => 'Θέατρο',
		'ds_name_line2'         => 'Δώρα Στράτου',
		'ds_name_full'          => 'Θέατρο Ελληνικών Χορών Δώρα Στράτου',
		'ds_groups_kicker'      => 'Ομάδες',
		'ds_groups_title'       => 'Γραφεία ταξιδιών και ομαδικές επισκέψεις',
		'ds_groups_text'        => 'Πακέτα παραστάσεων για γκρουπ, με προτεραιότητα θέσεων.',
		'ds_groups_cta'         => 'Για επαγγελματίες',
		'ds_groups_url'         => '',
		'ds_venue_title'        => 'Θέατρο και σχολή',
		'ds_academic_year'      => '2026–2027',
		'ds_show_nights'        => 'Πέμπτη – Παρασκευή 21:30 · Σάββατο – Κυριακή 20:30',
		'ds_show_prices'        => '20 € · 10 € παιδιά · 15 € πρακτορεία',
		'ds_show_duration'      => 'Διάρκεια περίπου 90 λεπτά',
		'ds_hours_theatre_summer' => '',
		'ds_hours_theatre_winter' => '',
		'ds_hours_office_summer'  => '',
		'ds_hours_office_winter'  => '',
		'ds_venue_address'      => "Αρακύνθου [ΑΡ.], Λόφος Φιλοπάππου\n117 41 Αθήνα",
		'ds_office_title'       => 'Γραφεία · Σωματείο',
		'ds_office_address'     => "Σχολείου 8, Πλάκα\n105 58 Αθήνα\n[ΤΗΛΕΦΩΝΟ] · [EMAIL]",
		'ds_map_title'          => 'Πού θα μας βρείτε',
		'ds_map_directions'     => 'Οδηγίες',
		'ds_newsletter_text'    => 'Πρόγραμμα, εγγραφές και νέα από το θέατρο, μία φορά τον μήνα.',
		// Chapters (home cards).
		'ds_ch_theatre_kicker'  => 'Παραστάσεις · Φιλοπάππου',
		'ds_ch_theatre_title'   => 'Το Θέατρο',
		'ds_ch_theatre_text'    => 'Οι παραστάσεις στο κηποθέατρο του Φιλοπάππου, απέναντι από την Ακρόπολη.',
		'ds_ch_theatre_cta'     => 'Ανακαλύψτε',
		'ds_ch_school_kicker'   => 'Μαθήματα · Σχολή χορού',
		'ds_ch_school_title'    => 'Η Σχολή',
		'ds_ch_school_text'     => 'Μαθήματα ελληνικών χορών για ενήλικες και παιδιά, σε όλα τα επίπεδα.',
		'ds_ch_school_cta'      => 'Ανακαλύψτε',
		'ds_ch_inst_kicker'     => 'Σωματείο · από το 1953',
		'ds_ch_inst_title'      => 'Το Σωματείο',
		'ds_ch_inst_text'       => 'Η διοίκηση, η ιστορία, οι συλλογές και τα έγγραφα του φορέα.',
		'ds_ch_inst_cta'        => 'Ανακαλύψτε',
		// Hero buttons (order follows the season).
		'ds_cta_lessons_title'  => 'Μαθήματα χορού',
		'ds_ch_theatre_url'     => '',
		'ds_ch_school_url'      => '',
		'ds_ch_inst_url'        => '',
		'ds_cta_lessons_url'    => '',
		'ds_cta_shows_title'    => 'Παραστάσεις χορού',
		'ds_cta_shows_url'      => '',
	);
}

/** English placeholders, used for any non-Greek language until translated. */
function ds_mod_defaults_en(): array {
	return array(
		'ds_hero_summer_kicker'   => 'Summer performances',
		'ds_hero_summer_title'    => 'Dances of Greece under the sky of Philopappou',
		'ds_hero_summer_meta'     => 'Philopappou open-air theatre · from [DATE] to [DATE]',
		'ds_hero_summer_link'     => 'Watch the trailer',
		'ds_hero_summer_link_url' => '',
		'ds_hero_winter_kicker'   => 'Dance school',
		'ds_hero_winter_title'    => 'Learn the dances of Greece',
		'ds_hero_winter_meta'     => 'Classes for adults and children · October – April',
		'ds_hero_winter_link'     => 'The classes',
		'ds_hero_winter_link_url' => '',
		'ds_hero_caption'         => '[Archive photo caption · year]',
		'ds_name_line1'           => 'Dora Stratou',
		'ds_name_line2'           => 'Theatre',
		'ds_name_full'            => 'Dora Stratou Greek Dances Theatre',
		'ds_groups_kicker'        => 'Groups',
		'ds_groups_title'         => 'Travel agencies and group visits',
		'ds_groups_text'          => 'Performance packages for groups, with priority seating.',
		'ds_groups_cta'           => 'For professionals',
		'ds_groups_url'           => '',
		'ds_venue_title'          => 'Theatre and school',
		'ds_academic_year'        => '2026–2027',
		'ds_show_nights'          => 'Thursday – Friday 21:30 · Saturday – Sunday 20:30',
		'ds_show_prices'          => '€20 · €10 children · €15 agencies',
		'ds_show_duration'        => 'About 90 minutes',
		'ds_hours_theatre_summer' => '',
		'ds_hours_theatre_winter' => '',
		'ds_hours_office_summer'  => '',
		'ds_hours_office_winter'  => '',
		'ds_venue_address'        => "Arakynthou [NO.], Philopappou Hill\n117 41 Athens",
		'ds_office_title'         => 'Offices · Association',
		'ds_office_address'       => "Scholiou 8, Plaka\n105 58 Athens\n[PHONE] · [EMAIL]",
		'ds_map_title'            => 'Find us',
		'ds_map_directions'       => 'Directions',
		'ds_newsletter_text'      => 'Programme, registrations and news from the theatre, once a month.',
		// Chapters (home cards).
		'ds_ch_theatre_kicker'    => 'Performances · Philopappou',
		'ds_ch_theatre_title'     => 'The Theatre',
		'ds_ch_theatre_text'      => 'Performances in the garden theatre on Philopappou Hill, facing the Acropolis.',
		'ds_ch_theatre_cta'       => 'Discover',
		'ds_ch_school_kicker'     => 'Classes · Dance school',
		'ds_ch_school_title'      => 'The School',
		'ds_ch_school_text'       => 'Greek dance classes for adults and children, at every level.',
		'ds_ch_school_cta'        => 'Discover',
		'ds_ch_inst_kicker'       => 'Association · since 1953',
		'ds_ch_inst_title'        => 'The Association',
		'ds_ch_inst_text'         => 'Governance, history, collections and the association\'s documents.',
		'ds_ch_inst_cta'          => 'Discover',
		// Hero buttons (order follows the season).
		'ds_cta_lessons_title'    => 'Dance lessons',
		'ds_ch_theatre_url'       => '',
		'ds_ch_school_url'        => '',
		'ds_ch_inst_url'          => '',
		'ds_cta_lessons_url'      => '',
		'ds_cta_shows_title'      => 'Dance performances',
		'ds_cta_shows_url'        => '',
	);
}

function ds_mod_default( string $key, string $fallback = '' ): string {
	return ds_mod_defaults()[ $key ] ?? $fallback;
}

/**
 * Approximate pin coordinates, to be checked against Google Maps:
 * the open-air theatre on Philopappou Hill and the offices in Plaka.
 */
function ds_map_coord_defaults(): array {
	return array(
		'ds_map_venue_lat'  => '37.9669',
		'ds_map_venue_lng'  => '23.7173',
		'ds_map_office_lat' => '37.9726',
		'ds_map_office_lng' => '23.7303',
	);
}

/** Mods whose value is language text (registered with Polylang). */
function ds_translatable_mods(): array {
	return array_values(
		array_filter(
			array_keys( ds_mod_defaults_el() ),
			static fn( $k ) => ! str_ends_with( $k, '_url' ) && ! str_ends_with( $k, '_lat' ) && ! str_ends_with( $k, '_lng' )
		)
	);
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $c ) {
		$c->add_panel(
			'ds_panel',
			array(
				'title'    => __( 'Dora Stratou', 'dora-stratou' ),
				'priority' => 30,
			)
		);

		/* Appearance and season. */
		$c->add_section(
			'ds_look',
			array(
				'title' => __( 'Appearance and season', 'dora-stratou' ),
				'panel' => 'ds_panel',
			)
		);
		$c->add_setting(
			'ds_theme_default',
			array(
				'default'           => 'system',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'dark', 'light', 'system' ), true ) ? $v : 'system',
			)
		);
		$c->add_control(
			'ds_theme_default',
			array(
				'label'       => __( 'Default colour theme', 'dora-stratou' ),
				'description' => __( 'Following the device falls back to dark when the device has no preference. On mobile, visitors can switch from the menu.', 'dora-stratou' ),
				'section'     => 'ds_look',
				'type'        => 'radio',
				'choices'     => array(
					'system' => __( 'Follow the visitor\'s device', 'dora-stratou' ),
					'dark'   => __( 'Dark', 'dora-stratou' ),
					'light'  => __( 'Light', 'dora-stratou' ),
				),
			)
		);
		$c->add_setting(
			'ds_season_mode',
			array(
				'default'           => 'auto',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'auto', 'winter', 'summer', 'both' ), true ) ? $v : 'auto',
			)
		);
		$c->add_control(
			'ds_season_mode',
			array(
				'label'       => __( 'Home page season', 'dora-stratou' ),
				'description' => __( 'Automatic follows the season dates below; where they overlap the home page shows both. Without dates: school October to April, performances May to September.', 'dora-stratou' ),
				'section'     => 'ds_look',
				'type'        => 'radio',
				'choices'     => array(
					'auto'   => __( 'Automatic', 'dora-stratou' ),
					'winter' => __( 'School season', 'dora-stratou' ),
					'summer' => __( 'Summer season', 'dora-stratou' ),
					'both'   => __( 'Both', 'dora-stratou' ),
				),
			)
		);
		$ds_dates = array(
			'ds_school_start' => __( 'School season: first day', 'dora-stratou' ),
			'ds_school_end'   => __( 'School season: last day', 'dora-stratou' ),
			'ds_shows_start'  => __( 'Performance season: first day', 'dora-stratou' ),
			'ds_shows_end'    => __( 'Performance season: last day', 'dora-stratou' ),
		);
		foreach ( $ds_dates as $ds_key => $ds_label ) {
			$c->add_setting(
				$ds_key,
				array(
					'default'           => '',
					'sanitize_callback' => static fn( $v ) => preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? (string) $v : '',
				)
			);
			$c->add_control(
				$ds_key,
				array(
					'label'   => $ds_label,
					'section' => 'ds_look',
					'type'    => 'date',
				)
			);
		}
		$c->add_setting(
			'ds_people_frame',
			array(
				'default'           => 'round',
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'round', 'square' ), true ) ? $v : 'round',
			)
		);
		$c->add_control(
			'ds_people_frame',
			array(
				'label'       => __( 'People: photo frame', 'dora-stratou' ),
				'description' => __( 'Shape of the photos on the People page.', 'dora-stratou' ),
				'section'     => 'ds_look',
				'type'        => 'radio',
				'choices'     => array(
					'round'  => __( 'Round', 'dora-stratou' ),
					'square' => __( 'Square', 'dora-stratou' ),
				),
			)
		);

		/* Hero, one section per season. */
		foreach ( array(
			'summer' => __( 'Home hero: summer', 'dora-stratou' ),
			'winter' => __( 'Home hero: school season', 'dora-stratou' ),
		) as $season => $title ) {
			$sid = 'ds_hero_' . $season;
			$c->add_section(
				$sid,
				array(
					'title' => $title,
					'panel' => 'ds_panel',
				)
			);
			$c->add_setting( $sid . '_image', array( 'sanitize_callback' => 'absint' ) );
			$c->add_control(
				new WP_Customize_Media_Control(
					$c,
					$sid . '_image',
					array(
						'label'     => __( 'Background photo (empty = archive photo)', 'dora-stratou' ),
						'section'   => $sid,
						'mime_type' => 'image',
					)
				)
			);
			$fields = array(
				'kicker'   => __( 'Small label above the title', 'dora-stratou' ),
				'title'    => __( 'Title', 'dora-stratou' ),
				'meta'     => __( 'Line under the title', 'dora-stratou' ),
				'link'     => __( 'Secondary link text', 'dora-stratou' ),
				'link_url' => __( 'Secondary link', 'dora-stratou' ),
			);
			foreach ( $fields as $f => $label ) {
				ds_customizer_text( $c, $sid . '_' . $f, $label, $sid, str_contains( $f, 'url' ) ? 'url' : ( 'title' === $f ? 'textarea' : 'text' ) );
			}
		}

		/* Home: the three chapters, Theatre, School and Association. */
		$c->add_section(
			'ds_chapters',
			array(
				'title'       => __( 'Home: Theatre, School and Association cards', 'dora-stratou' ),
				'description' => __( 'Three large cards under the hero, leading to the three main parts of the site. Each card links to the chosen page; without one, to the link below; without either, to a published page with the same title as the card.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( array(
			'theatre' => __( 'Theatre', 'dora-stratou' ),
			'school'  => __( 'School', 'dora-stratou' ),
			'inst'    => __( 'Association', 'dora-stratou' ),
		) as $ch => $name ) {
			$k = 'ds_ch_' . $ch . '_';
			$c->add_setting( $k . 'page', array( 'sanitize_callback' => 'absint' ) );
			$c->add_control(
				$k . 'page',
				array(
					/* translators: %s: Theatre or Association */
					'label'   => sprintf( __( '%s: page', 'dora-stratou' ), $name ),
					'section' => 'ds_chapters',
					'type'    => 'dropdown-pages',
				)
			);
			/* translators: %s: Theatre or Association */
			ds_customizer_text( $c, $k . 'url', sprintf( __( '%s: or a link (used when no page is chosen)', 'dora-stratou' ), $name ), 'ds_chapters', 'url' );
			$c->add_setting( $k . 'image', array( 'sanitize_callback' => 'absint' ) );
			$c->add_control(
				new WP_Customize_Media_Control(
					$c,
					$k . 'image',
					array(
						/* translators: %s: Theatre or Association */
						'label'     => sprintf( __( '%s: photo (empty = the page\'s featured image)', 'dora-stratou' ), $name ),
						'section'   => 'ds_chapters',
						'mime_type' => 'image',
					)
				)
			);
			foreach ( array(
				'kicker' => __( 'small label', 'dora-stratou' ),
				'title'  => __( 'title', 'dora-stratou' ),
				'text'   => __( 'text', 'dora-stratou' ),
				'cta'    => __( 'link text', 'dora-stratou' ),
			) as $f => $label ) {
				/* translators: 1: Theatre or Association, 2: field */
				ds_customizer_text( $c, $k . $f, sprintf( __( '%1$s: %2$s', 'dora-stratou' ), $name, $label ), 'ds_chapters', 'text' === $f ? 'textarea' : 'text' );
			}
		}

		/* Hero buttons: dance lessons and dance performances. */
		$c->add_section(
			'ds_ctas',
			array(
				'title'       => __( 'Home: hero buttons', 'dora-stratou' ),
				'description' => __( 'Two buttons in the hero: dance lessons and dance performances. The season decides the order: lessons first from October to April, performances first from May to September; the first is the solid one. Empty links go to the programme filtered by kind.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( array(
			'lessons' => __( 'Lessons', 'dora-stratou' ),
			'shows'   => __( 'Performances', 'dora-stratou' ),
		) as $cta => $name ) {
			/* translators: 1: Lessons or Performances, 2: field */
			ds_customizer_text( $c, 'ds_cta_' . $cta . '_title', sprintf( __( '%1$s: %2$s', 'dora-stratou' ), $name, __( 'button text', 'dora-stratou' ) ), 'ds_ctas', 'text' );
			/* translators: 1: Lessons or Performances, 2: field */
			ds_customizer_text( $c, 'ds_cta_' . $cta . '_url', sprintf( __( '%1$s: %2$s', 'dora-stratou' ), $name, __( 'button link', 'dora-stratou' ) ), 'ds_ctas', 'url' );
		}

		/* Map: the theatre and school venue, and the offices. */
		$c->add_section(
			'ds_map',
			array(
				'title'       => __( 'Map', 'dora-stratou' ),
				'description' => __( 'The home page shows all places: the Theatre and the School share one pin at the venue, the Association has its own at the offices. A page shows one place when chosen in its Map box. Names and addresses come from the footer fields. Coordinates: right-click the spot in Google Maps and copy the numbers. The defaults are approximate.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		$c->add_setting(
			'ds_map_show',
			array(
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$c->add_control(
			'ds_map_show',
			array(
				'label'   => __( 'Show the map on the home page', 'dora-stratou' ),
				'section' => 'ds_map',
				'type'    => 'checkbox',
			)
		);
		$c->add_setting(
			'ds_map_carto_key',
			array(
				'default'           => '',
				'sanitize_callback' => static fn( $v ) => preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $v ),
			)
		);
		$c->add_control(
			'ds_map_carto_key',
			array(
				'label'       => __( 'CARTO basemap key (optional)', 'dora-stratou' ),
				'description' => __( 'Free key from carto.com/basemaps/apikey (non-commercial: free up to 5 million tiles a month). With a key the map uses CARTO\'s dark and light styles; without one it uses OpenStreetMap\'s own tiles, tinted to match.', 'dora-stratou' ),
				'section'     => 'ds_map',
				'type'        => 'text',
			)
		);
		foreach ( ds_map_coord_defaults() as $key => $default ) {
			$c->add_setting(
				$key,
				array(
					'default'           => $default,
					'sanitize_callback' => static fn( $v ) => is_numeric( $v ) ? (string) (float) $v : $default,
				)
			);
			$c->add_control(
				$key,
				array(
					'label'   => array(
						'ds_map_venue_lat'  => __( 'Theatre and school: latitude', 'dora-stratou' ),
						'ds_map_venue_lng'  => __( 'Theatre and school: longitude', 'dora-stratou' ),
						'ds_map_office_lat' => __( 'Offices: latitude', 'dora-stratou' ),
						'ds_map_office_lng' => __( 'Offices: longitude', 'dora-stratou' ),
					)[ $key ],
					'section' => 'ds_map',
					'type'    => 'text',
				)
			);
		}

		/* Shared texts. */
		$c->add_section(
			'ds_texts',
			array(
				'title' => __( 'Name, groups, contact', 'dora-stratou' ),
				'panel' => 'ds_panel',
			)
		);
		$shared = array(
			'ds_hero_caption'    => __( 'Hero photo caption', 'dora-stratou' ),
			'ds_name_line1'      => __( 'Header name, line 1', 'dora-stratou' ),
			'ds_name_line2'      => __( 'Header name, line 2', 'dora-stratou' ),
			'ds_name_full'       => __( 'Full name (footer)', 'dora-stratou' ),
			'ds_groups_kicker'   => __( 'Groups band: label', 'dora-stratou' ),
			'ds_groups_title'    => __( 'Groups band: title', 'dora-stratou' ),
			'ds_groups_text'     => __( 'Groups band: text', 'dora-stratou' ),
			'ds_groups_cta'      => __( 'Groups band: button', 'dora-stratou' ),
			'ds_groups_url'      => __( 'Groups band: link', 'dora-stratou' ),
			'ds_venue_title'     => __( 'Theatre and school: name (footer and map)', 'dora-stratou' ),
			'ds_venue_address'   => __( 'Theatre and school: address (footer and map)', 'dora-stratou' ),
			'ds_office_title'    => __( 'Offices: name (footer and map)', 'dora-stratou' ),
			'ds_office_address'  => __( 'Offices: address and contact (footer and map)', 'dora-stratou' ),
			'ds_map_title'       => __( 'Map: heading', 'dora-stratou' ),
			'ds_map_directions'  => __( 'Map: directions link text', 'dora-stratou' ),
			'ds_newsletter_text' => __( 'Newsletter text', 'dora-stratou' ),
			'ds_academic_year'   => __( 'School: academic year (timetable heading)', 'dora-stratou' ),
		);
		foreach ( $shared as $key => $label ) {
			$type = str_ends_with( $key, '_url' ) ? 'url' : ( str_contains( $key, 'address' ) ? 'textarea' : 'text' );
			ds_customizer_text( $c, $key, $label, 'ds_texts', $type );
		}

		/* Summer shows: the weekly show nights for the performance season. */
		$c->add_section(
			'ds_shows',
			array(
				'title'       => __( 'Summer shows', 'dora-stratou' ),
				'description' => __( 'Start time for each weekday with a show, e.g. 21:30. Leave empty for no show. The nights apply from the first to the last day of the performance season (Appearance and season). Programmes are Programme entries of kind Performance with a start and end date; a change or cancellation for one night is a Programme entry with "Applies to the show night" ticked.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( ds_weekdays() as $ds_day => $ds_name ) {
			$c->add_setting(
				'ds_show_time_' . $ds_day,
				array(
					'default'           => ds_show_time_defaults()[ $ds_day ],
					'sanitize_callback' => static fn( $v ) => preg_match( '/^([01]?\d|2[0-3])[:.][0-5]\d$/', trim( (string) $v ) ) ? str_replace( '.', ':', trim( (string) $v ) ) : '',
				)
			);
			$c->add_control(
				'ds_show_time_' . $ds_day,
				array(
					'label'       => $ds_name,
					'section'     => 'ds_shows',
					'type'        => 'text',
					'input_attrs' => array( 'placeholder' => '—' ),
				)
			);
		}
		ds_customizer_text( $c, 'ds_show_nights', __( 'Nights and times, as text (home page)', 'dora-stratou' ), 'ds_shows' );
		ds_customizer_text( $c, 'ds_show_prices', __( 'Ticket prices', 'dora-stratou' ), 'ds_shows' );
		ds_customizer_text( $c, 'ds_show_duration', __( 'Duration', 'dora-stratou' ), 'ds_shows' );

		/* Opening hours: site info, shown in the footer and with [ds_opening_hours]. */
		$c->add_section(
			'ds_hours',
			array(
				'title'       => __( 'Opening hours', 'dora-stratou' ),
				'description' => __( 'One line per row, e.g. "Mon–Fri 10:00–14:00". The site shows the summer hours during the performance season and the other hours the rest of the year. Empty = not shown. One-off closures go in the Programme as special events.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( array(
			'ds_hours_theatre_summer' => __( 'Theatre and box office: performance season', 'dora-stratou' ),
			'ds_hours_theatre_winter' => __( 'Theatre and school: rest of the year', 'dora-stratou' ),
			'ds_hours_office_summer'  => __( 'Offices: performance season', 'dora-stratou' ),
			'ds_hours_office_winter'  => __( 'Offices: rest of the year', 'dora-stratou' ),
		) as $ds_key => $ds_label ) {
			ds_customizer_text( $c, $ds_key, $ds_label, 'ds_hours', 'textarea' );
		}
	}
);

function ds_customizer_text( WP_Customize_Manager $c, string $key, string $label, string $section, string $type = 'text' ): void {
	$c->add_setting(
		$key,
		array(
			'default'           => ds_mod_default( $key ),
			'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		)
	);
	$c->add_control(
		$key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}
