<?php
/**
 * One programme entry: facts, text, and the booking placeholder.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$ds_id     = get_the_ID();
	$ds_kind   = ds_event_kind( $ds_id );
	$ds_action = ds_event_action( $ds_id );
	$ds_status = ds_event_status( $ds_id );
	$ds_facts  = array_filter(
		array(
			__( 'When', 'dora-stratou' )  => ds_event_date_range( $ds_id ),
			__( 'Time', 'dora-stratou' )  => (string) get_post_meta( $ds_id, 'ds_time', true ),
			__( 'Where', 'dora-stratou' ) => (string) get_post_meta( $ds_id, 'ds_venue', true ),
		)
	);
	?>
<main id="main">
	<article class="wrap">
		<header class="page-head">
			<?php if ( $ds_kind ) : ?>
				<span class="lbl acc"><?php echo esc_html( $ds_kind['name'] ); ?></span>
			<?php endif; ?>
			<h1 class="h1"><?php the_title(); ?></h1>
			<?php if ( $ds_status ) : ?>
				<p class="status"><?php echo esc_html( $ds_status ); ?></p>
			<?php endif; ?>
		</header>
		<?php if ( $ds_facts ) : ?>
			<dl class="entry-facts">
				<?php foreach ( $ds_facts as $ds_k => $ds_v ) : ?>
					<div><dt class="lbl muted"><?php echo esc_html( $ds_k ); ?></dt><dd style="margin:0"><?php echo esc_html( $ds_v ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry-media"><?php the_post_thumbnail( 'ds-hero' ); ?></figure>
		<?php endif; ?>
		<div class="prose sec" style="padding-top:40px">
			<?php the_content(); ?>
			<?php if ( $ds_action && 'info' !== get_post_meta( $ds_id, 'ds_action', true ) ) : ?>
				<section class="booking" id="booking" aria-labelledby="booking-title">
					<h2 class="lbl" id="booking-title"><?php echo esc_html( $ds_action['label'] ); ?></h2>
					<?php if ( function_exists( 'ds_core_booking_enabled' ) && ds_core_booking_enabled() ) : ?>
						<?php do_action( 'ds_booking_widget', $ds_id ); ?>
					<?php elseif ( str_contains( $ds_action['url'], '#booking' ) ) : ?>
						<p><?php esc_html_e( 'Online booking is coming soon. Until then, please contact the box office or the school office.', 'dora-stratou' ); ?></p>
						<p class="muted small"><?php echo ds_lines( ds_mod( 'ds_office_address' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php else : ?>
						<p><a class="btn" href="<?php echo esc_url( $ds_action['url'] ); ?>"><?php echo esc_html( $ds_action['label'] ); ?></a></p>
					<?php endif; ?>
				</section>
			<?php endif; ?>
		</div>
	</article>
</main>
	<?php
endwhile;
get_footer();
