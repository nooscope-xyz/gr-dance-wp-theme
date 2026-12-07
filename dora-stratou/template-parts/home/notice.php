<?php
/**
 * Urgent notice: the newest sticky news post from the last 14 days.
 * Staff (or the assistant) mark a news post "sticky" to show it here.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_sticky = get_option( 'sticky_posts' );
if ( ! $ds_sticky ) {
	return;
}
$ds_q = new WP_Query(
	array(
		'post__in'            => $ds_sticky,
		'posts_per_page'      => 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'date_query'          => array( array( 'after' => '14 days ago' ) ),
	)
);
if ( ! $ds_q->have_posts() ) {
	return;
}
$ds_q->the_post();
?>
<aside class="notice" aria-label="<?php esc_attr_e( 'Announcement', 'dora-stratou' ); ?>">
	<div class="wrap">
		<span class="lbl"><?php esc_html_e( 'Announcement', 'dora-stratou' ); ?></span>
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</div>
</aside>
<?php
wp_reset_postdata();
