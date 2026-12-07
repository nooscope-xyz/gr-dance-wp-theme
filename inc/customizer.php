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
		'ds_hero_summer_cta'    => 'Κράτηση',
		'ds_hero_summer_url'    => '',
		'ds_hero_summer_link'   => 'Δείτε το τρέιλερ',
		'ds_hero_summer_link_url' => '',
		// Winter (Oct–Apr).
		'ds_hero_winter_kicker' => 'Σχολή χορού',
		'ds_hero_winter_title'  => 'Μάθετε τους χορούς της Ελλάδας',
		'ds_hero_winter_meta'   => 'Τμήματα ενηλίκων και παιδιών · Οκτώβριος – Απρίλιος',
		'ds_hero_winter_cta'    => 'Εγγραφή',
		'ds_hero_winter_url'    => '',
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
		'ds_venue_title'        => 'Υπαίθριο θέατρο',
		'ds_venue_address'      => "Λόφος Φιλοπάππου, Αθήνα\n[ΔΙΕΥΘΥΝΣΗ]",
		'ds_office_title'       => 'Σχολή και γραμματεία',
		'ds_office_address'     => "[ΔΙΕΥΘΥΝΣΗ]\n[ΤΗΛΕΦΩΝΟ] · [EMAIL]",
		'ds_newsletter_text'    => 'Πρόγραμμα, εγγραφές και νέα από το θέατρο, μία φορά τον μήνα.',
		// Chapters (home cards).
		'ds_ch_theatre_kicker'  => 'Παραστάσεις · Σχολή',
		'ds_ch_theatre_title'   => 'Το Θέατρο',
		'ds_ch_theatre_text'    => 'Οι παραστάσεις στον Φιλοπάππου και τα μαθήματα παραδοσιακού χορού.',
		'ds_ch_theatre_cta'     => 'Ανακαλύψτε',
		'ds_ch_inst_kicker'     => 'Ίδρυμα · από το 1953',
		'ds_ch_inst_title'      => 'Το Ίδρυμα',
		'ds_ch_inst_text'       => 'Η διοίκηση, η ιστορία, οι συλλογές και τα έγγραφα του φορέα.',
		'ds_ch_inst_cta'        => 'Ανακαλύψτε',
		// Seasonal calls to action.
		'ds_cta_lessons_kicker' => 'Οκτώβριος – Απρίλιος',
		'ds_cta_lessons_title'  => 'Μαθήματα χορού',
		'ds_cta_lessons_text'   => 'Τμήματα για αρχάριους, προχωρημένους και παιδιά.',
		'ds_cta_lessons_cta'    => 'Εγγραφή',
		'ds_cta_lessons_url'    => '',
		'ds_cta_shows_kicker'   => 'Μάιος – Σεπτέμβριος',
		'ds_cta_shows_title'    => 'Παραστάσεις χορού',
		'ds_cta_shows_text'     => 'Κάθε βράδυ στο υπαίθριο θέατρο του Φιλοπάππου.',
		'ds_cta_shows_cta'      => 'Κράτηση',
		'ds_cta_shows_url'      => '',
	);
}

/** English placeholders, used for any non-Greek language until translated. */
function ds_mod_defaults_en(): array {
	return array(
		'ds_hero_summer_kicker'   => 'Summer performances',
		'ds_hero_summer_title'    => 'Dances of Greece under the sky of Philopappou',
		'ds_hero_summer_meta'     => 'Philopappou open-air theatre · from [DATE] to [DATE]',
		'ds_hero_summer_cta'      => 'Book',
		'ds_hero_summer_url'      => '',
		'ds_hero_summer_link'     => 'Watch the trailer',
		'ds_hero_summer_link_url' => '',
		'ds_hero_winter_kicker'   => 'Dance school',
		'ds_hero_winter_title'    => 'Learn the dances of Greece',
		'ds_hero_winter_meta'     => 'Classes for adults and children · October – April',
		'ds_hero_winter_cta'      => 'Register',
		'ds_hero_winter_url'      => '',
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
		'ds_venue_title'          => 'Open-air theatre',
		'ds_venue_address'        => "Philopappou Hill, Athens\n[ADDRESS]",
		'ds_office_title'         => 'School and office',
		'ds_office_address'       => "[ADDRESS]\n[PHONE] · [EMAIL]",
		'ds_newsletter_text'      => 'Programme, registrations and news from the theatre, once a month.',
		// Chapters (home cards).
		'ds_ch_theatre_kicker'    => 'Performances · School',
		'ds_ch_theatre_title'     => 'The Theatre',
		'ds_ch_theatre_text'      => 'Performances on Philopappou Hill and classes in traditional dance.',
		'ds_ch_theatre_cta'       => 'Discover',
		'ds_ch_inst_kicker'       => 'Foundation · since 1953',
		'ds_ch_inst_title'        => 'The Institution',
		'ds_ch_inst_text'         => 'Governance, history, collections and the foundation\'s documents.',
		'ds_ch_inst_cta'          => 'Discover',
		// Seasonal calls to action.
		'ds_cta_lessons_kicker'   => 'October – April',
		'ds_cta_lessons_title'    => 'Dance lessons',
		'ds_cta_lessons_text'     => 'Classes for beginners, advanced dancers and children.',
		'ds_cta_lessons_cta'      => 'Register',
		'ds_cta_lessons_url'      => '',
		'ds_cta_shows_kicker'     => 'May – September',
		'ds_cta_shows_title'      => 'Dance performances',
		'ds_cta_shows_text'       => 'Every evening at the Philopappou open-air theatre.',
		'ds_cta_shows_cta'        => 'Book',
		'ds_cta_shows_url'        => '',
	);
}

function ds_mod_default( string $key, string $fallback = '' ): string {
	return ds_mod_defaults()[ $key ] ?? $fallback;
}

/** Mods whose value is language text (registered with Polylang). */
function ds_translatable_mods(): array {
	return array_values(
		array_filter(
			array_keys( ds_mod_defaults_el() ),
			static fn( $k ) => ! str_ends_with( $k, '_url' )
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
				'sanitize_callback' => static fn( $v ) => in_array( $v, array( 'auto', 'winter', 'summer' ), true ) ? $v : 'auto',
			)
		);
		$c->add_control(
			'ds_season_mode',
			array(
				'label'       => __( 'Home page season', 'dora-stratou' ),
				'description' => __( 'Automatic: school from October to April, summer performances from May to September.', 'dora-stratou' ),
				'section'     => 'ds_look',
				'type'        => 'radio',
				'choices'     => array(
					'auto'   => __( 'Automatic', 'dora-stratou' ),
					'winter' => __( 'School season', 'dora-stratou' ),
					'summer' => __( 'Summer season', 'dora-stratou' ),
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
				'cta'      => __( 'Button text', 'dora-stratou' ),
				'url'      => __( 'Button link', 'dora-stratou' ),
				'link'     => __( 'Secondary link text', 'dora-stratou' ),
				'link_url' => __( 'Secondary link', 'dora-stratou' ),
			);
			foreach ( $fields as $f => $label ) {
				ds_customizer_text( $c, $sid . '_' . $f, $label, $sid, str_contains( $f, 'url' ) ? 'url' : ( 'title' === $f ? 'textarea' : 'text' ) );
			}
		}

		/* Home: the two chapters, Theatre and Institution. */
		$c->add_section(
			'ds_chapters',
			array(
				'title'       => __( 'Home: Theatre and Institution cards', 'dora-stratou' ),
				'description' => __( 'Two large cards under the hero, leading to the two main chapters of the site.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( array(
			'theatre' => __( 'Theatre', 'dora-stratou' ),
			'inst'    => __( 'Institution', 'dora-stratou' ),
		) as $ch => $name ) {
			$k = 'ds_ch_' . $ch . '_';
			$c->add_setting( $k . 'page', array( 'sanitize_callback' => 'absint' ) );
			$c->add_control(
				$k . 'page',
				array(
					/* translators: %s: Theatre or Institution */
					'label'   => sprintf( __( '%s: page', 'dora-stratou' ), $name ),
					'section' => 'ds_chapters',
					'type'    => 'dropdown-pages',
				)
			);
			$c->add_setting( $k . 'image', array( 'sanitize_callback' => 'absint' ) );
			$c->add_control(
				new WP_Customize_Media_Control(
					$c,
					$k . 'image',
					array(
						/* translators: %s: Theatre or Institution */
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
				/* translators: 1: Theatre or Institution, 2: field */
				ds_customizer_text( $c, $k . $f, sprintf( __( '%1$s: %2$s', 'dora-stratou' ), $name, $label ), 'ds_chapters', 'text' === $f ? 'textarea' : 'text' );
			}
		}

		/* Home: seasonal calls to action. */
		$c->add_section(
			'ds_ctas',
			array(
				'title'       => __( 'Home: lessons and performances', 'dora-stratou' ),
				'description' => __( 'Two calls to action. The season decides the order: lessons first from October to April, performances first from May to September. Empty links go to the programme filtered by kind.', 'dora-stratou' ),
				'panel'       => 'ds_panel',
			)
		);
		foreach ( array(
			'lessons' => __( 'Lessons', 'dora-stratou' ),
			'shows'   => __( 'Performances', 'dora-stratou' ),
		) as $cta => $name ) {
			foreach ( array(
				'kicker' => __( 'small label', 'dora-stratou' ),
				'title'  => __( 'title', 'dora-stratou' ),
				'text'   => __( 'text', 'dora-stratou' ),
				'cta'    => __( 'button text', 'dora-stratou' ),
				'url'    => __( 'button link', 'dora-stratou' ),
			) as $f => $label ) {
				$type = 'url' === $f ? 'url' : ( 'text' === $f ? 'textarea' : 'text' );
				/* translators: 1: Lessons or Performances, 2: field */
				ds_customizer_text( $c, 'ds_cta_' . $cta . '_' . $f, sprintf( __( '%1$s: %2$s', 'dora-stratou' ), $name, $label ), 'ds_ctas', $type );
			}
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
			'ds_venue_title'     => __( 'Footer: venue heading', 'dora-stratou' ),
			'ds_venue_address'   => __( 'Footer: venue address', 'dora-stratou' ),
			'ds_office_title'    => __( 'Footer: office heading', 'dora-stratou' ),
			'ds_office_address'  => __( 'Footer: office address and contact', 'dora-stratou' ),
			'ds_newsletter_text' => __( 'Newsletter text', 'dora-stratou' ),
		);
		foreach ( $shared as $key => $label ) {
			$type = str_ends_with( $key, '_url' ) ? 'url' : ( str_contains( $key, 'address' ) ? 'textarea' : 'text' );
			ds_customizer_text( $c, $key, $label, 'ds_texts', $type );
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
