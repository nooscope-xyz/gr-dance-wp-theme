<?php
/**
 * One programme entry as a 3:4 card. Use inside the loop.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_id     = get_the_ID();
$ds_kind   = ds_event_kind( $ds_id );
$ds_action = ds_event_action( $ds_id );
$ds_meta   = array_filter( array( (string) get_post_meta( $ds_id, 'ds_venue', true ), ds_event_date_range( $ds_id ) ) );
?>
<article class="card rv">
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'ds-card', array( 'alt' => '', 'loading' => 'lazy' ) );
		}
		?>
	</a>
	<?php if ( $ds_kind ) : ?>
		<span class="card__kind lbl"><?php echo esc_html( $ds_kind['name'] ); ?></span>
	<?php endif; ?>
	<h3 class="card__title h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<?php if ( $ds_meta ) : ?>
		<span class="card__meta"><?php echo esc_html( implode( ' · ', $ds_meta ) ); ?></span>
	<?php endif; ?>
	<?php $ds_status = ds_event_status( $ds_id ); ?>
	<?php if ( $ds_status ) : ?>
		<span class="status"><?php echo esc_html( $ds_status ); ?></span>
	<?php endif; ?>
	<?php if ( $ds_action ) : ?>
		<a class="lnk" href="<?php echo esc_url( $ds_action['url'] ); ?>" aria-label="<?php echo esc_attr( $ds_action['label'] . ': ' . get_the_title() ); ?>"><?php echo esc_html( $ds_action['label'] ); ?></a>
	<?php endif; ?>
</article>
