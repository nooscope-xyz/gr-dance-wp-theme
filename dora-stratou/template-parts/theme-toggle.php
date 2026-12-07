<?php
/**
 * Dark / light switch. Works with JS only, so it is hidden without it.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;
?>
<button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
	<span class="theme-toggle__dot" aria-hidden="true"></span>
	<span class="theme-toggle__label" data-label-dark="<?php esc_attr_e( 'Light theme', 'dora-stratou' ); ?>" data-label-light="<?php esc_attr_e( 'Dark theme', 'dora-stratou' ); ?>"><?php esc_html_e( 'Light theme', 'dora-stratou' ); ?></span>
</button>
