<?php
/**
 * One publication: cover beside the facts, description below.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$ds_id      = get_the_ID();
	$ds_kind    = get_the_terms( $ds_id, 'ds_pubtype' );
	$ds_details = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $ds_id, 'ds_pub_details', true ) ) ) );
	$ds_url     = (string) get_post_meta( $ds_id, 'ds_pub_url', true );
	?>
<main id="main">
	<article class="wrap">
		<header class="page-head">
			<a class="lbl acc" href="<?php echo esc_url( ds_publications_url( is_array( $ds_kind ) && $ds_kind ? $ds_kind[0]->slug : '' ) ); ?>">
				<?php echo esc_html( is_array( $ds_kind ) && $ds_kind ? $ds_kind[0]->name : __( 'Publications', 'dora-stratou' ) ); ?>
			</a>
			<h1 class="h1"><?php the_title(); ?></h1>
		</header>
		<div class="pub-head sec<?php echo has_post_thumbnail() ? ' pub-head--cover' : ''; ?>" style="padding-top:32px">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="pub__cover pub-head__cover"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="stack">
				<?php if ( has_excerpt() ) : ?>
					<p class="ds-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<dl class="entry-facts">
					<?php foreach ( ds_publication_facts( $ds_id ) as $ds_label => $ds_value ) : ?>
						<div><dt class="lbl muted"><?php echo esc_html( $ds_label ); ?></dt><dd><?php echo esc_html( $ds_value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php if ( $ds_details ) : ?>
					<ul class="pub-head__details">
						<?php foreach ( $ds_details as $ds_line ) : ?>
							<li><?php echo esc_html( $ds_line ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $ds_url ) : ?>
					<p><a class="lnk" href="<?php echo esc_url( $ds_url ); ?>"><?php esc_html_e( 'More information', 'dora-stratou' ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<div class="prose sec" style="padding-top:0"><?php the_content(); ?></div>
		<?php endif; ?>
	</article>
</main>
	<?php
endwhile;
get_footer();
