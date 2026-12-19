<?php
/**
 * Footer: seal and name, venue, office, the theatre menu, social links.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer">
	<div class="wrap site-footer__inner">
		<div class="cols rv">
			<div class="site-footer__brand">
				<?php ds_seal( 'site-footer__seal' ); ?>
				<span class="serif caps"><?php echo esc_html( ds_mod( 'ds_name_full' ) ); ?></span>
			</div>
			<div class="site-footer__col">
				<span class="lbl"><?php echo esc_html( ds_mod( 'ds_venue_title' ) ); ?></span>
				<p><?php echo ds_lines( ds_mod( 'ds_venue_address' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ds_lines. ?></p>
				<?php $ds_h = function_exists( 'ds_opening_hours' ) ? ds_opening_hours( 'theatre' ) : ''; ?>
				<?php if ( '' !== trim( $ds_h ) ) : ?>
					<p class="site-footer__hours"><span class="lbl"><?php esc_html_e( 'Opening hours', 'dora-stratou' ); ?></span><?php echo ds_lines( $ds_h ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php endif; ?>
			</div>
			<div class="site-footer__col">
				<span class="lbl"><?php echo esc_html( ds_mod( 'ds_office_title' ) ); ?></span>
				<p><?php echo ds_lines( ds_mod( 'ds_office_address' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php $ds_h = function_exists( 'ds_opening_hours' ) ? ds_opening_hours( 'office' ) : ''; ?>
				<?php if ( '' !== trim( $ds_h ) ) : ?>
					<p class="site-footer__hours"><span class="lbl"><?php esc_html_e( 'Opening hours', 'dora-stratou' ); ?></span><?php echo ds_lines( $ds_h ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php endif; ?>
			</div>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'The theatre', 'dora-stratou' ); ?>">
				<span class="lbl"><?php esc_html_e( 'The theatre', 'dora-stratou' ); ?></span>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => '__return_empty_string',
					)
				);
				?>
			</nav>
		</div>
		<div class="site-footer__base">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . ds_mod( 'ds_name_full' ) ); ?></span>
			<span class="site-footer__social">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'social',
						'container'      => false,
						'menu_class'     => 'site-footer__social-menu',
						'depth'          => 1,
						'fallback_cb'    => '__return_empty_string',
					)
				);
				?>
				<a href="#top"><?php esc_html_e( 'Back to top', 'dora-stratou' ); ?></a>
			</span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
