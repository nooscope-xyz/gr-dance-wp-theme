<?php
/**
 * "Life at the theatre": one lead story (featured, else newest) and three more.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_lead = new WP_Query(
	array(
		'post_type'      => 'ds_story',
		'posts_per_page' => 1,
		'no_found_rows'  => true,
		'meta_query'     => array( array( 'key' => 'ds_featured', 'value' => '1' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
if ( ! $ds_lead->have_posts() ) {
	$ds_lead = new WP_Query( array( 'post_type' => 'ds_story', 'posts_per_page' => 1, 'no_found_rows' => true ) );
}
if ( ! $ds_lead->have_posts() ) {
	return;
}
$ds_lead_id = $ds_lead->posts[0]->ID;
$ds_rest    = new WP_Query(
	array(
		'post_type'      => 'ds_story',
		'posts_per_page' => 3,
		'post__not_in'   => array( $ds_lead_id ),
		'no_found_rows'  => true,
	)
);
?>
<section class="sec rule-top" aria-labelledby="stories-title">
	<div class="wrap stack">
		<div class="sec-head rv">
			<h2 class="h2" id="stories-title"><?php esc_html_e( 'Life at the theatre', 'dora-stratou' ); ?></h2>
			<?php $ds_arch = get_post_type_archive_link( 'ds_story' ); ?>
			<?php if ( $ds_arch ) : ?>
				<a class="lbl sec-head__link" href="<?php echo esc_url( $ds_arch ); ?>"><?php esc_html_e( 'All stories', 'dora-stratou' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="feat">
			<?php
			$ds_lead->the_post();
			$ds_label = (string) get_post_meta( get_the_ID(), 'ds_label', true );
			?>
			<a class="feat__lead rv" href="<?php the_permalink(); ?>">
				<div class="feat__media"><?php the_post_thumbnail( 'ds-feature', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
				<?php if ( $ds_label ) : ?>
					<span class="lbl acc"><?php echo esc_html( $ds_label ); ?></span>
				<?php endif; ?>
				<span class="feat__title"><?php the_title(); ?></span>
			</a>
			<?php wp_reset_postdata(); ?>
			<?php if ( $ds_rest->have_posts() ) : ?>
				<ul>
					<?php
					while ( $ds_rest->have_posts() ) :
						$ds_rest->the_post();
						$ds_label = (string) get_post_meta( get_the_ID(), 'ds_label', true );
						?>
						<li class="story rv">
							<a href="<?php the_permalink(); ?>">
								<span class="story__thumb"><?php the_post_thumbnail( 'ds-square', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></span>
								<span class="story__text">
									<?php if ( $ds_label ) : ?>
										<span class="lbl acc"><?php echo esc_html( $ds_label ); ?></span>
									<?php endif; ?>
									<span class="story__title"><?php the_title(); ?></span>
								</span>
							</a>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
