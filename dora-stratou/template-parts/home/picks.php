<?php
/**
 * "Don't miss": three cards. Featured entries of the season's kinds first,
 * then other featured entries, then the next entries of the season's kinds.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_want  = 3;
$ds_ids   = array();
$ds_kinds = ds_season_kinds();
$ds_steps = array(
	array( 'kinds' => $ds_kinds, 'featured' => true ),
	array( 'featured' => true ),
	array( 'kinds' => $ds_kinds ),
);
foreach ( $ds_steps as $ds_args ) {
	if ( count( $ds_ids ) >= $ds_want ) {
		break;
	}
	$ds_found = ds_core_upcoming_events( $ds_args + array( 'limit' => $ds_want ) );
	foreach ( $ds_found->posts as $ds_p ) {
		if ( count( $ds_ids ) < $ds_want && ! in_array( $ds_p->ID, $ds_ids, true ) ) {
			$ds_ids[] = $ds_p->ID;
		}
	}
}
if ( ! $ds_ids ) {
	return;
}
$ds_q = new WP_Query(
	array(
		'post_type'      => 'ds_event',
		'post__in'       => $ds_ids,
		'orderby'        => 'post__in',
		'posts_per_page' => $ds_want,
		'no_found_rows'  => true,
	)
);
?>
<section class="sec rule-top" aria-labelledby="picks-title">
	<div class="wrap stack">
		<div class="sec-head rv">
			<h2 class="h2" id="picks-title"><?php esc_html_e( 'Don\'t miss', 'dora-stratou' ); ?></h2>
			<a class="lbl sec-head__link" href="<?php echo esc_url( ds_programme_url() ); ?>"><?php esc_html_e( 'Full programme', 'dora-stratou' ); ?></a>
		</div>
		<div class="cards">
			<?php
			while ( $ds_q->have_posts() ) :
				$ds_q->the_post();
				get_template_part( 'template-parts/event-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
