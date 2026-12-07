<?php
/**
 * Styles, scripts, font preloads, and the no-flash colour theme script.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

function ds_asset_version( string $rel ): string {
	$path = DS_THEME_DIR . '/' . $rel;
	return file_exists( $path ) ? DS_THEME_VERSION . '.' . filemtime( $path ) : DS_THEME_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'ds-fonts', DS_THEME_URI . '/assets/css/fonts.css', array(), ds_asset_version( 'assets/css/fonts.css' ) );
		wp_enqueue_style( 'ds-main', DS_THEME_URI . '/assets/css/main.css', array( 'ds-fonts' ), ds_asset_version( 'assets/css/main.css' ) );
		wp_enqueue_script(
			'ds-main',
			DS_THEME_URI . '/assets/js/main.js',
			array(),
			ds_asset_version( 'assets/js/main.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		// Map (home page only): bundled Leaflet + theme script.
		if ( is_front_page() && get_theme_mod( 'ds_map_show', true ) ) {
			wp_enqueue_style( 'leaflet', DS_THEME_URI . '/assets/vendor/leaflet/leaflet.css', array(), '1.9.4' );
			wp_enqueue_script( 'leaflet', DS_THEME_URI . '/assets/vendor/leaflet/leaflet.js', array(), '1.9.4', array( 'strategy' => 'defer', 'in_footer' => true ) );
			wp_enqueue_script( 'ds-map', DS_THEME_URI . '/assets/js/map.js', array( 'leaflet' ), ds_asset_version( 'assets/js/map.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}

		// The seal is drawn with a CSS mask so it takes the theme colour.
		wp_add_inline_style( 'ds-main', ':root{--seal-url:url("' . esc_url( DS_THEME_URI . '/assets/img/seal.svg' ) . '")}' );

		// No jQuery, no block library CSS on the front end unless a page uses blocks.
		if ( ! is_singular() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
		}
	}
);

/* Preload the two faces the first screen needs in Greek. */
add_action(
	'wp_head',
	static function () {
		$fonts = array( 'commissioner-greek-wght-normal.woff2', 'noto-serif-display-greek-300-normal.woff2' );
		foreach ( $fonts as $f ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( DS_THEME_URI . '/assets/fonts/' . $f )
			);
		}
	},
	2
);

/*
 * Set data-theme on <html> before first paint: the visitor's saved choice
 * (mobile menu switch), else the site default. "system" follows the device
 * and falls back to dark when the device states no preference.
 */
add_action(
	'wp_head',
	static function () {
		$default = get_theme_mod( 'ds_theme_default', 'system' );
		?>
<script>(function(d){var r=d.documentElement,t;r.classList.add('js');try{t=localStorage.getItem('ds-theme')}catch(e){}if(t!=='dark'&&t!=='light'){t=<?php echo wp_json_encode( $default ); ?>;if(t==='system'){t=matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'}}r.dataset.theme=t;r.dataset.themeDefault=<?php echo wp_json_encode( $default ); ?>;})(document);</script>
		<?php
	},
	1
);
