<?php
/**
 * Search form: underline field, square button.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_sid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( ds_home_url() ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ds_sid ); ?>"><?php esc_html_e( 'Search for', 'dora-stratou' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ds_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'dora-stratou' ); ?>">
	<button class="btn" type="submit"><?php esc_html_e( 'Search', 'dora-stratou' ); ?></button>
</form>
