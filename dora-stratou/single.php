<?php
/**
 * News post or story.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$ds_label = 'ds_story' === get_post_type() ? (string) get_post_meta( get_the_ID(), 'ds_label', true ) : '';
	?>
<main id="main">
	<article class="wrap">
		<header class="page-head">
			<span class="lbl acc">
				<?php
				if ( $ds_label ) {
					echo esc_html( $ds_label );
				} else {
					echo '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
				}
				?>
			</span>
			<h1 class="h1"><?php the_title(); ?></h1>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry-media"><?php the_post_thumbnail( 'ds-hero' ); ?></figure>
		<?php endif; ?>
		<div class="prose sec" style="padding-top:40px"><?php the_content(); ?></div>
	</article>
</main>
	<?php
endwhile;
get_footer();
