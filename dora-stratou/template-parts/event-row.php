<?php
/**
 * One programme entry as a list row (date, kind, title, where, action).
 * Use inside the loop.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_id     = get_the_ID();
$ds_date   = ds_event_date_parts( $ds_id );
$ds_kind   = ds_event_kind( $ds_id );
$ds_action = ds_event_action( $ds_id );
$ds_status = ds_event_status( $ds_id );
$ds_cls    = 'event rv' . ( 'cancelled' === get_post_meta( $ds_id, 'ds_status', true ) ? ' event--cancelled' : '' );
?>
<li class="<?php echo esc_attr( $ds_cls ); ?>" data-kind="<?php echo esc_attr( $ds_kind['key'] ?? '' ); ?>">
	<time class="event__date" datetime="<?php echo esc_attr( $ds_date['datetime'] ); ?>">
		<span class="event__day"><?php echo esc_html( $ds_date['day'] ); ?></span>
		<span class="event__mon lbl"><?php echo esc_html( $ds_date['month'] ); ?></span>
	</time>
	<div class="event__body">
		<?php if ( $ds_kind ) : ?>
			<span class="event__kind lbl"><?php echo esc_html( $ds_kind['name'] ); ?></span>
		<?php endif; ?>
		<span class="event__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></span>
		<?php $ds_where = ds_event_where( $ds_id ); ?>
		<?php if ( $ds_where ) : ?>
			<span class="event__where"><?php echo esc_html( $ds_where ); ?></span>
		<?php endif; ?>
		<?php if ( $ds_status ) : ?>
			<span class="status"><?php echo esc_html( $ds_status ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( $ds_action ) : ?>
		<a class="lnk" href="<?php echo esc_url( $ds_action['url'] ); ?>" aria-label="<?php echo esc_attr( $ds_action['label'] . ': ' . get_the_title() ); ?>"><?php echo esc_html( $ds_action['label'] ); ?></a>
	<?php endif; ?>
</li>
