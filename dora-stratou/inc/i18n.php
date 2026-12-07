<?php
/**
 * Languages.
 *
 * - Interface strings: English source, Greek (and later French, Chinese)
 *   in languages/*.po via the normal gettext route.
 * - Editable texts from the Customizer (hero, contact details) are written
 *   in the default language (Greek) and registered with Polylang, so staff
 *   translate them under Languages > Translations. ds_mod() returns the
 *   translation for the current language.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Whether Polylang is running. */
function ds_has_polylang(): bool {
	return function_exists( 'pll_current_language' ) && function_exists( 'pll_register_string' );
}

/**
 * A Customizer value, translated through Polylang when available.
 */
function ds_mod( string $key, string $fallback = '' ): string {
	$value = (string) get_theme_mod( $key, ds_mod_default( $key, $fallback ) );
	if ( '' !== $value && function_exists( 'pll__' ) && in_array( $key, ds_translatable_mods(), true ) ) {
		$value = pll__( $value );
	}
	return $value;
}

/* Register Customizer texts as Polylang strings. */
add_action(
	'init',
	static function () {
		if ( ! ds_has_polylang() ) {
			return;
		}
		foreach ( ds_translatable_mods() as $key ) {
			$value = (string) get_theme_mod( $key, ds_mod_default( $key ) );
			if ( '' !== $value ) {
				$multiline = str_contains( $key, 'address' );
				pll_register_string( $key, $value, 'Dora Stratou theme', $multiline );
			}
		}
	}
);

/**
 * Language switcher items: code, name, url, current, locale.
 * Empty when Polylang is off.
 *
 * @return array<int,array{slug:string,name:string,url:string,current:bool,locale:string}>
 */
function ds_languages(): array {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}
	$raw = pll_the_languages(
		array(
			'raw'           => 1,
			'hide_if_empty' => 0,
		)
	);
	$out = array();
	foreach ( (array) $raw as $lang ) {
		$out[] = array(
			'slug'    => (string) $lang['slug'],
			'name'    => (string) $lang['name'],
			'url'     => (string) $lang['url'],
			'current' => ! empty( $lang['current_lang'] ),
			'locale'  => str_replace( '_', '-', (string) $lang['locale'] ),
		);
	}
	return $out;
}

/**
 * Short code shown in the switcher: ΕΛ for Greek, EN, FR, 中文 …
 */
function ds_language_label( array $lang ): string {
	$labels = apply_filters(
		'ds_language_labels',
		array(
			'el' => 'ΕΛ',
			'zh' => '中文',
			'ja' => '日本語',
			'ko' => '한국어',
		)
	);
	return $labels[ $lang['slug'] ] ?? strtoupper( $lang['slug'] );
}

/** The home URL in the current language. */
function ds_home_url(): string {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}
