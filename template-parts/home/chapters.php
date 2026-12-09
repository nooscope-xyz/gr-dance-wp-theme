<?php
/**
 * The three parts of the site: the Theatre (performances), the School (dance
 * classes; same venue, different offer) and the Association (σωματείο, the
 * non-profit body: people, history, documents).
 * Three large photo cards; pages and photos are set in the Customizer.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_chapters = array();
foreach ( array( 'theatre', 'school', 'inst' ) as $ds_ch ) {
	$ds_k      = 'ds_ch_' . $ds_ch . '_';
	$ds_target = ds_chapter_target( $ds_ch );
	$ds_page   = $ds_target['page'];
	$ds_img    = (int) get_theme_mod( $ds_k . 'image', 0 );
	if ( ! $ds_img && $ds_page ) {
		$ds_img = (int) get_post_thumbnail_id( $ds_page );
	}
	$ds_chapters[] = array(
		'key'    => $ds_ch,
		'url'    => $ds_target['url'],
		'setup'  => $ds_target['setup'],
		'img'    => $ds_img,
		'kicker' => ds_mod( $ds_k . 'kicker' ),
		'title'  => ds_mod( $ds_k . 'title' ),
		'text'   => ds_mod( $ds_k . 'text' ),
		'cta'    => ds_mod( $ds_k . 'cta' ),
	);
}
?>
<section class="chapters" aria-label="<?php esc_attr_e( 'Theatre, School and Association', 'dora-stratou' ); ?>">
	<div class="wrap chapters__grid">
		<?php foreach ( $ds_chapters as $ds_c ) : ?>
			<?php $ds_tag = $ds_c['url'] ? 'a' : 'div'; ?>
			<<?php echo $ds_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="chapter chapter--<?php echo esc_attr( $ds_c['key'] ); ?> rv"<?php echo $ds_c['url'] ? ' href="' . esc_url( $ds_c['url'] ) . '"' : ''; ?>>
				<span class="chapter__media" aria-hidden="true">
					<?php
					if ( $ds_c['img'] ) {
						echo wp_get_attachment_image( $ds_c['img'], 'ds-feature', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 1000px) 50vw, 100vw' ) );
					}
					?>
				</span>
				<span class="chapter__shade" aria-hidden="true"></span>
				<span class="chapter__body">
					<?php if ( $ds_c['kicker'] ) : ?>
						<span class="lbl chapter__kicker"><?php echo esc_html( $ds_c['kicker'] ); ?></span>
					<?php endif; ?>
					<span class="chapter__title"><?php echo esc_html( $ds_c['title'] ); ?></span>
					<?php if ( $ds_c['text'] ) : ?>
						<span class="chapter__text"><?php echo esc_html( $ds_c['text'] ); ?></span>
					<?php endif; ?>
					<?php if ( $ds_c['setup'] ) : ?>
						<span class="lnk"><?php esc_html_e( 'Choose the page for this card', 'dora-stratou' ); ?></span>
					<?php elseif ( $ds_c['url'] && $ds_c['cta'] ) : ?>
						<span class="lnk"><?php echo esc_html( $ds_c['cta'] ); ?></span>
					<?php endif; ?>
				</span>
			</<?php echo $ds_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php endforeach; ?>
	</div>
</section>
