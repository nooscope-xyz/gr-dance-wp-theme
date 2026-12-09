<?php
/**
 * Header: glass bar with utility row (desktop, only with a utility menu), brand,
 * main menu, language switch (ΕΛ / EN), dark / light icon, and the mobile drawer.
 * The Book button appears only once booking is enabled (ds_core_booking_enabled).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_langs = ds_languages();
$ds_book  = function_exists( 'ds_core_booking_enabled' ) && ds_core_booking_enabled();
$ds_name  = trim( ds_mod( 'ds_name_line1' ) . ' ' . ds_mod( 'ds_name_line2' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'dora-stratou' ); ?></a>

<header class="site-header" id="top">
	<?php if ( has_nav_menu( 'utility' ) ) : ?>
	<div class="wrap utility only-desk">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'utility',
				'container'      => false,
				'menu_class'     => 'utility__menu',
				'depth'          => 1,
			)
		);
		?>
	</div>
	<?php endif; ?>

	<div class="wrap bar">
		<a class="brand" href="<?php echo esc_url( ds_home_url() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: theatre name */ __( '%s, home', 'dora-stratou' ), $ds_name ) ); ?>" <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>>
			<?php ds_seal( 'brand__seal' ); ?>
			<span class="brand__name serif caps"><?php echo esc_html( ds_mod( 'ds_name_line1' ) ); ?><br><?php echo esc_html( ds_mod( 'ds_name_line2' ) ); ?></span>
		</a>

		<nav class="nav-main only-desk" aria-label="<?php esc_attr_e( 'Main menu', 'dora-stratou' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-main__list',
					'depth'          => 1,
					'fallback_cb'    => 'ds_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="bar__end">
			<span class="bar__langs"><?php get_template_part( 'template-parts/lang-switcher', null, array( 'langs' => $ds_langs ) ); ?></span>
			<?php get_template_part( 'template-parts/theme-toggle', null, array( 'icon' => true ) ); ?>
			<?php if ( $ds_book ) : ?>
				<a class="btn only-desk" href="<?php echo esc_url( ds_programme_url() ); ?>"><?php esc_html_e( 'Book', 'dora-stratou' ); ?></a>
			<?php endif; ?>
			<button class="iconbtn only-mob" type="button" data-drawer-open aria-controls="drawer" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'dora-stratou' ); ?></span>
				<svg width="20" height="12" viewBox="0 0 20 12" aria-hidden="true"><path d="M0 1h20M0 11h20" stroke="currentColor" stroke-width="1.2"/></svg>
			</button>
		</div>
	</div>
</header>

<div class="drawer" id="drawer" hidden>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'dora-stratou' ); ?>">
		<div class="wrap bar">
			<a class="brand" href="<?php echo esc_url( ds_home_url() ); ?>">
				<?php ds_seal( 'brand__seal' ); ?>
				<span class="brand__name serif caps"><?php echo esc_html( ds_mod( 'ds_name_line1' ) ); ?><br><?php echo esc_html( ds_mod( 'ds_name_line2' ) ); ?></span>
			</a>
			<button class="iconbtn" type="button" data-drawer-close>
				<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'dora-stratou' ); ?></span>
				<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M1 1l14 14M15 1L1 15" stroke="currentColor" stroke-width="1.2"/></svg>
			</button>
		</div>
		<nav class="wrap drawer__nav" aria-label="<?php esc_attr_e( 'Main menu', 'dora-stratou' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'drawer__list',
					'depth'          => 1,
					'fallback_cb'    => 'ds_menu_fallback',
				)
			);
			if ( has_nav_menu( 'utility' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'utility',
						'container'      => false,
						'menu_class'     => 'drawer__utility',
						'depth'          => 1,
					)
				);
			}
			?>
			<div class="drawer__foot">
				<?php get_template_part( 'template-parts/lang-switcher', null, array( 'langs' => $ds_langs ) ); ?>
				<?php get_template_part( 'template-parts/theme-toggle' ); ?>
			</div>
			<?php if ( $ds_book ) : ?>
				<a class="btn btn--solid" href="<?php echo esc_url( ds_programme_url() ); ?>"><?php esc_html_e( 'Book', 'dora-stratou' ); ?></a>
			<?php endif; ?>
		</nav>
	</div>
</div>
