<?php
/**
 * Publications catalogue: covers grid with type tabs (?pubtype=book).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ds_current = sanitize_key( (string) get_query_var( 'pubtype' ) );
$ds_types   = get_terms(
	array(
		'taxonomy'   => 'ds_pubtype',
		'hide_empty' => true,
	)
);
?>
<main id="main">
	<div class="wrap">
		<header class="page-head">
			<span class="lbl acc"><?php esc_html_e( 'The Association', 'dora-stratou' ); ?></span>
			<h1 class="h1"><?php esc_html_e( 'Publications', 'dora-stratou' ); ?></h1>
		</header>
		<div class="stack sec" style="padding-top:28px">
			<?php if ( is_array( $ds_types ) && count( $ds_types ) > 1 ) : ?>
				<nav class="tabs" aria-label="<?php esc_attr_e( 'Filter', 'dora-stratou' ); ?>">
					<a class="tab lbl" href="<?php echo esc_url( ds_publications_url() ); ?>" <?php echo '' === $ds_current ? 'aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'dora-stratou' ); ?></a>
					<?php foreach ( $ds_types as $ds_type ) : ?>
						<a class="tab lbl" href="<?php echo esc_url( ds_publications_url( $ds_type->slug ) ); ?>" <?php echo $ds_current === $ds_type->slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $ds_type->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<?php if ( have_posts() ) : ?>
				<ul class="pubs">
					<?php
					while ( have_posts() ) :
						the_post();
						$ds_year = (string) get_post_meta( get_the_ID(), 'ds_pub_year', true );
						$ds_kind = get_the_terms( get_the_ID(), 'ds_pubtype' );
						?>
						<li class="pub">
							<a class="pub__link" href="<?php the_permalink(); ?>">
								<span class="pub__cover">
									<?php
									if ( has_post_thumbnail() ) {
										the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) );
									}
									?>
								</span>
								<span class="pub__meta lbl">
									<?php echo esc_html( implode( ' · ', array_filter( array( is_array( $ds_kind ) && $ds_kind ? $ds_kind[0]->name : '', $ds_year ) ) ) ); ?>
								</span>
								<span class="pub__title"><?php the_title(); ?></span>
							</a>
						</li>
					<?php endwhile; ?>
				</ul>
				<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'The catalogue is being prepared.', 'dora-stratou' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
