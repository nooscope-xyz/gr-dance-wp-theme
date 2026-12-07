<?php
/**
 * "Now at the theatre": upcoming entries with kind tabs.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_q = ds_core_upcoming_events( array( 'limit' => (int) apply_filters( 'ds_home_now_limit', 8 ) ) );
?>
<section class="sec" aria-labelledby="now-title">
	<div class="wrap stack">
		<div class="sec-head rv">
			<h2 class="h2" id="now-title"><?php esc_html_e( 'Now at the theatre', 'dora-stratou' ); ?></h2>
			<a class="lbl sec-head__link" href="<?php echo esc_url( ds_programme_url() ); ?>"><?php esc_html_e( 'Full calendar', 'dora-stratou' ); ?></a>
		</div>
		<div class="tabs rv" role="group" data-filter-group aria-controls="now-list" aria-label="<?php esc_attr_e( 'Filter', 'dora-stratou' ); ?>">
			<?php foreach ( ds_kind_tabs() as $ds_key => $ds_label ) : ?>
				<button type="button" class="tab lbl" data-filter="<?php echo esc_attr( $ds_key ); ?>" aria-pressed="<?php echo 'all' === $ds_key ? 'true' : 'false'; ?>"><?php echo esc_html( $ds_label ); ?></button>
			<?php endforeach; ?>
		</div>
		<div>
			<?php if ( $ds_q->have_posts() ) : ?>
				<ul class="events" id="now-list">
					<?php
					while ( $ds_q->have_posts() ) :
						$ds_q->the_post();
						get_template_part( 'template-parts/event-row' );
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
				<p class="empty" data-filter-empty hidden><?php esc_html_e( 'Nothing scheduled in this category yet.', 'dora-stratou' ); ?></p>
			<?php else : ?>
				<p class="empty" id="now-list"><?php esc_html_e( 'The new programme will be announced soon.', 'dora-stratou' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
