<?php
/**
 * Latest three news posts.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_q = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $ds_q->have_posts() ) {
	return;
}
?>
<section class="sec rule-top" aria-labelledby="news-title">
	<div class="wrap split">
		<div class="split__head rv">
			<h2 class="h2" id="news-title"><?php esc_html_e( 'News', 'dora-stratou' ); ?></h2>
			<a class="lbl sec-head__link" href="<?php echo esc_url( ds_news_url() ); ?>"><?php esc_html_e( 'All news', 'dora-stratou' ); ?></a>
		</div>
		<ul class="split__body">
			<?php
			while ( $ds_q->have_posts() ) :
				$ds_q->the_post();
				?>
				<li class="news-item rv">
					<time class="news-item__date lbl" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<a class="news-item__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</li>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</ul>
	</div>
</section>
