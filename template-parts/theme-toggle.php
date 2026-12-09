<?php
/**
 * Dark / light switch. Works with JS only, so it is hidden without it.
 * $args['icon']: icon-only version for the top bar (sun in dark, moon in light).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

if ( ! empty( $args['icon'] ) ) :
	?>
<button class="theme-toggle theme-toggle--icon" type="button" data-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Light theme', 'dora-stratou' ); ?>" data-label-dark="<?php esc_attr_e( 'Light theme', 'dora-stratou' ); ?>" data-label-light="<?php esc_attr_e( 'Dark theme', 'dora-stratou' ); ?>">
	<svg class="theme-toggle__sun" width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="square"><circle cx="9" cy="9" r="3.5"/><path d="M9 .8v2.4M9 14.8v2.4M.8 9h2.4M14.8 9h2.4M3.2 3.2l1.7 1.7M13.1 13.1l1.7 1.7M3.2 14.8l1.7-1.7M13.1 4.9l1.7-1.7"/></svg>
	<svg class="theme-toggle__moon" width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M15.2 11.4A6.8 6.8 0 0 1 6.6 2.8a6.8 6.8 0 1 0 8.6 8.6z"/></svg>
</button>
	<?php
	return;
endif;
?>
<button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
	<span class="theme-toggle__dot" aria-hidden="true"></span>
	<span class="theme-toggle__label" data-label-dark="<?php esc_attr_e( 'Light theme', 'dora-stratou' ); ?>" data-label-light="<?php esc_attr_e( 'Dark theme', 'dora-stratou' ); ?>"><?php esc_html_e( 'Light theme', 'dora-stratou' ); ?></span>
</button>
