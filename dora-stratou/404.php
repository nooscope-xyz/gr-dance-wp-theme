<?php
/**
 * Not found.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<div class="wrap">
		<header class="page-head">
			<span class="lbl acc">404</span>
			<h1 class="h1"><?php esc_html_e( 'This page could not be found', 'dora-stratou' ); ?></h1>
		</header>
		<div class="sec stack" style="padding-top:40px">
			<?php get_search_form(); ?>
			<a class="lnk" href="<?php echo esc_url( ds_home_url() ); ?>"><?php esc_html_e( 'Back to the home page', 'dora-stratou' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
