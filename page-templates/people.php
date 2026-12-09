<?php
/**
 * Template Name: People (Association)
 *
 * The people of the Association: featured people (founder, president) each in
 * their own large section, then every group (Administration, Close associates …)
 * as a grid of framed photos. People are edited under People in the dashboard;
 * the page's own text, if any, follows them.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
$ds_featured = ds_people_featured();
$ds_groups   = ds_people_groups();
$ds_frame    = 'frame-' . ds_people_frame();

while ( have_posts() ) :
	the_post();
	?>
<main id="main" class="people <?php echo esc_attr( $ds_frame ); ?>">
	<header class="wrap people-head">
		<h1 class="h1"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="muted" style="max-width:60ch"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( count( $ds_featured ) + count( $ds_groups ) > 1 ) : ?>
		<nav class="subnav" aria-label="<?php esc_attr_e( 'On this page', 'dora-stratou' ); ?>">
			<div class="wrap subnav__list">
				<?php foreach ( $ds_featured as $ds_p ) : ?>
					<a class="lbl" href="#person-<?php echo esc_attr( (string) $ds_p->ID ); ?>"><?php echo esc_html( ds_person_nav_label( $ds_p ) ); ?></a>
				<?php endforeach; ?>
				<?php foreach ( $ds_groups as $ds_g ) : ?>
					<a class="lbl" href="#group-<?php echo esc_attr( $ds_g['term']->slug ); ?>"><?php echo esc_html( $ds_g['term']->name ); ?></a>
				<?php endforeach; ?>
			</div>
		</nav>
	<?php endif; ?>

	<?php foreach ( $ds_featured as $ds_i => $ds_p ) : ?>
		<?php
		$ds_kicker  = ds_person_kicker( $ds_p );
		$ds_facts   = ds_person_facts( $ds_p->ID );
		$ds_caption = (string) get_post_meta( $ds_p->ID, 'ds_photo_caption', true );
		$ds_more    = (string) get_post_meta( $ds_p->ID, 'ds_more_url', true );
		?>
		<section id="person-<?php echo esc_attr( (string) $ds_p->ID ); ?>" class="sec person-feature<?php echo $ds_i % 2 ? ' person-feature--flip' : ''; ?>" aria-labelledby="person-name-<?php echo esc_attr( (string) $ds_p->ID ); ?>">
			<div class="wrap person-feature__grid">
				<figure class="person-feature__media rv">
					<?php echo ds_person_photo( $ds_p, 'ds-card', 'person-photo person-photo--big' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>
					<?php if ( $ds_caption ) : ?>
						<figcaption><?php echo esc_html( $ds_caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
				<div class="person-feature__body rv">
					<?php if ( $ds_kicker ) : ?>
						<span class="lbl acc"><?php echo esc_html( $ds_kicker ); ?></span>
					<?php endif; ?>
					<h2 class="person-feature__name" id="person-name-<?php echo esc_attr( (string) $ds_p->ID ); ?>"><?php echo esc_html( get_the_title( $ds_p ) ); ?></h2>
					<?php if ( has_excerpt( $ds_p ) ) : ?>
						<p class="person-feature__lead"><?php echo esc_html( get_the_excerpt( $ds_p ) ); ?></p>
					<?php endif; ?>
					<?php
					$ds_bio = apply_filters( 'the_content', $ds_p->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
					if ( trim( wp_strip_all_tags( $ds_bio ) ) ) :
						?>
						<div class="prose muted"><?php echo wp_kses_post( $ds_bio ); ?></div>
					<?php endif; ?>
					<?php if ( $ds_facts ) : ?>
						<dl class="person-facts">
							<?php foreach ( $ds_facts as $ds_f ) : ?>
								<div>
									<dt class="serif"><?php echo esc_html( $ds_f['num'] ); ?></dt>
									<dd class="small muted"><?php echo esc_html( $ds_f['text'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<?php if ( $ds_more ) : ?>
						<a class="lnk" href="<?php echo esc_url( $ds_more ); ?>"><?php esc_html_e( 'Read more', 'dora-stratou' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endforeach; ?>

	<?php foreach ( $ds_groups as $ds_gi => $ds_g ) : ?>
		<section id="group-<?php echo esc_attr( $ds_g['term']->slug ); ?>" class="sec people-group" aria-labelledby="group-title-<?php echo esc_attr( $ds_g['term']->slug ); ?>">
			<div class="wrap stack">
				<div class="people-group__head rv">
					<h2 class="h2" id="group-title-<?php echo esc_attr( $ds_g['term']->slug ); ?>"><?php echo esc_html( $ds_g['term']->name ); ?></h2>
					<?php if ( $ds_g['term']->description ) : ?>
						<p class="muted"><?php echo esc_html( $ds_g['term']->description ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="people-grid<?php echo $ds_gi ? ' people-grid--sm' : ''; ?>">
					<?php foreach ( $ds_g['people'] as $ds_p ) : ?>
						<?php $ds_role = (string) get_post_meta( $ds_p->ID, 'ds_role', true ); ?>
						<li class="person rv">
							<?php echo ds_person_photo( $ds_p, 'ds-card', 'person-photo' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>
							<span class="person__name serif"><?php echo esc_html( get_the_title( $ds_p ) ); ?></span>
							<?php if ( $ds_role ) : ?>
								<span class="person__role"><?php echo esc_html( $ds_role ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endforeach; ?>

	<?php if ( ! $ds_featured && ! $ds_groups && current_user_can( 'edit_posts' ) ) : ?>
		<p class="wrap sec muted"><?php esc_html_e( 'No people yet. Add them under People in the dashboard.', 'dora-stratou' ); ?></p>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<div class="wrap sec rule-top"><div class="prose"><?php the_content(); ?></div></div>
	<?php endif; ?>
	<?php ds_page_map(); ?>
</main>
	<?php
endwhile;
get_footer();
