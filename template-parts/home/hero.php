<?php
/**
 * Seasonal hero: full-bleed archive photo, text floating over it, and the
 * lessons / performances buttons in season order.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_hero = ds_hero();
?>
<section class="hero" aria-labelledby="hero-title">
	<?php ds_hero_image( $ds_hero['image_id'] ); ?>
	<div class="hero__shade" aria-hidden="true"></div>
	<div class="wrap hero__inner">
		<div class="hero__copy in">
			<?php if ( $ds_hero['kicker'] ) : ?>
				<span class="lbl hero__kicker"><?php echo esc_html( $ds_hero['kicker'] ); ?></span>
			<?php endif; ?>
			<h1 class="h1" id="hero-title"><?php echo esc_html( $ds_hero['title'] ); ?></h1>
			<?php if ( $ds_hero['meta'] ) : ?>
				<p class="hero__meta"><?php echo esc_html( $ds_hero['meta'] ); ?></p>
			<?php endif; ?>
			<div class="hero__actions">
				<?php foreach ( ds_season_ctas() as $ds_cta ) : ?>
					<a class="btn<?php echo $ds_cta['lead'] ? '' : ' btn--ghost'; ?>" href="<?php echo esc_url( $ds_cta['url'] ); ?>"><?php echo esc_html( $ds_cta['label'] ); ?></a>
				<?php endforeach; ?>
				<?php if ( $ds_hero['link'] && $ds_hero['link_url'] ) : ?>
					<a class="lnk" href="<?php echo esc_url( $ds_hero['link_url'] ); ?>"><?php echo esc_html( $ds_hero['link'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $ds_hero['caption'] ) : ?>
			<div class="hero__foot in d3">
				<span><?php echo esc_html( $ds_hero['caption'] ); ?></span>
			</div>
		<?php endif; ?>
	</div>
</section>
