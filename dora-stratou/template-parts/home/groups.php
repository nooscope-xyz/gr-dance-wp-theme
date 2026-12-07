<?php
/**
 * Band for travel agencies and groups.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_url = ds_mod( 'ds_groups_url' );
?>
<section class="band" aria-labelledby="groups-title">
	<div class="wrap">
		<div class="band__copy rv">
			<span class="lbl acc"><?php echo esc_html( ds_mod( 'ds_groups_kicker' ) ); ?></span>
			<h2 class="band__title" id="groups-title"><?php echo esc_html( ds_mod( 'ds_groups_title' ) ); ?></h2>
			<p class="muted"><?php echo esc_html( ds_mod( 'ds_groups_text' ) ); ?></p>
		</div>
		<?php if ( $ds_url ) : ?>
			<a class="btn rv" href="<?php echo esc_url( $ds_url ); ?>"><?php echo esc_html( ds_mod( 'ds_groups_cta' ) ); ?></a>
		<?php endif; ?>
	</div>
</section>
