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
