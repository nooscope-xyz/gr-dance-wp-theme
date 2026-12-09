<?php
/**
 * Static page (the theatre, school, visit, agencies, contact …).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
<main id="main">
	<article class="wrap">
		<header class="page-head">
			<h1 class="h1"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="muted" style="max-width:60ch"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry-media"><?php the_post_thumbnail( 'ds-hero' ); ?></figure>
		<?php endif; ?>
		<div class="prose sec" style="padding-top:40px"><?php the_content(); ?></div>
	</article>
	<?php ds_page_map(); ?>
</main>
	<?php
endwhile;
get_footer();
