<?php
/**
 * Lists: news (posts page), story archive, search, other archives.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search terms */
	$ds_title = sprintf( __( 'Search: %s', 'dora-stratou' ), get_search_query() );
} elseif ( is_home() ) {
	$ds_title = __( 'News', 'dora-stratou' );
} elseif ( is_post_type_archive( 'ds_story' ) ) {
	$ds_title = __( 'Life at the theatre', 'dora-stratou' );
} elseif ( is_archive() ) {
	$ds_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$ds_title = get_bloginfo( 'name' );
}
?>
<main id="main">
	<div class="wrap">
		<header class="page-head">
			<h1 class="h1"><?php echo esc_html( $ds_title ); ?></h1>
			<?php if ( is_search() ) : ?>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</header>
		<div class="sec" style="padding-top:28px">
			<?php if ( have_posts() ) : ?>
				<ul>
					<?php
					while ( have_posts() ) :
						the_post();
						if ( 'ds_event' === get_post_type() ) {
							get_template_part( 'template-parts/event-row' );
							continue;
						}
						$ds_label = 'ds_story' === get_post_type() ? (string) get_post_meta( get_the_ID(), 'ds_label', true ) : '';
						?>
						<li class="news-item rv">
							<span class="news-item__date lbl"><?php echo esc_html( $ds_label ? $ds_label : get_the_date() ); ?></span>
							<a class="news-item__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<?php if ( has_excerpt() || is_search() ) : ?>
								<p class="muted small" style="max-width:68ch"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<?php endif; ?>
						</li>
					<?php endwhile; ?>
				</ul>
				<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'Nothing here yet.', 'dora-stratou' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
