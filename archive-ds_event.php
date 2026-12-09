<?php
/**
 * Programme: all upcoming entries, or one kind (taxonomy-ds_kind.php loads this too).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ds_current = is_tax( 'ds_kind' ) ? ( ds_has_core() ? ( ds_core_event_kind_from_term( get_queried_object() ) ) : '' ) : ( is_tax() ? '' : 'all' );
$ds_past    = ! empty( $_GET['past'] ); // phpcs:ignore WordPress.Security.NonceVerification
?>
<main id="main">
	<div class="wrap">
		<header class="page-head">
			<span class="lbl acc"><?php echo $ds_past ? esc_html__( 'Past', 'dora-stratou' ) : esc_html__( 'Upcoming', 'dora-stratou' ); ?></span>
			<h1 class="h1"><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : esc_html__( 'Programme', 'dora-stratou' ); ?></h1>
		</header>
		<div class="stack sec" style="padding-top:28px">
			<nav class="tabs" aria-label="<?php esc_attr_e( 'Filter', 'dora-stratou' ); ?>">
				<?php foreach ( ds_kind_tabs() as $ds_key => $ds_label ) : ?>
					<?php $ds_href = 'all' === $ds_key ? ds_programme_url() : ( ds_has_core() ? ds_core_kind_link( $ds_key ) : '#' ); ?>
					<a class="tab lbl" href="<?php echo esc_url( $ds_href ); ?>" <?php echo $ds_current === $ds_key ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $ds_label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php if ( have_posts() ) : ?>
				<ul class="events">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/event-row' );
					endwhile;
					?>
				</ul>
				<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'The new programme will be announced soon.', 'dora-stratou' ); ?></p>
			<?php endif; ?>
			<p><a class="lnk" href="<?php echo esc_url( add_query_arg( 'past', $ds_past ? false : 1 ) ); ?>"><?php echo $ds_past ? esc_html__( 'Upcoming', 'dora-stratou' ) : esc_html__( 'Past programme', 'dora-stratou' ); ?></a></p>
		</div>
	</div>
</main>
<?php
get_footer();
