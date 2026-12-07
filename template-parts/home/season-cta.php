<?php
/**
 * Seasonal calls to action: dance lessons and dance performances.
 * The season decides the order: lessons lead Oct–Apr, performances May–Sep.
 * The leading one gets the solid button.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_items = array(
	'lessons' => 'class',
	'shows'   => 'show',
);
$ds_order = 'summer' === ds_season() ? array( 'shows', 'lessons' ) : array( 'lessons', 'shows' );
?>
<section class="season-cta rule-top" aria-label="<?php esc_attr_e( 'Lessons and performances', 'dora-stratou' ); ?>">
	<div class="wrap season-cta__grid">
		<?php
		foreach ( $ds_order as $ds_i => $ds_key ) :
			$ds_p   = 'ds_cta_' . $ds_key . '_';
			$ds_url = ds_mod( $ds_p . 'url' );
			if ( ! $ds_url ) {
				$ds_url = function_exists( 'ds_core_kind_link' ) ? ds_core_kind_link( $ds_items[ $ds_key ] ) : ds_programme_url();
			}
			$ds_lead = 0 === $ds_i;
			?>
			<div class="season-cta__item<?php echo $ds_lead ? ' is-lead' : ''; ?> rv">
				<span class="lbl acc"><?php echo esc_html( ds_mod( $ds_p . 'kicker' ) ); ?></span>
				<h2 class="season-cta__title"><?php echo esc_html( ds_mod( $ds_p . 'title' ) ); ?></h2>
				<p class="muted"><?php echo esc_html( ds_mod( $ds_p . 'text' ) ); ?></p>
				<a class="btn<?php echo $ds_lead ? ' btn--solid' : ''; ?>" href="<?php echo esc_url( $ds_url ); ?>"><?php echo esc_html( ds_mod( $ds_p . 'cta' ) ); ?></a>
			</div>
		<?php endforeach; ?>
	</div>
</section>
