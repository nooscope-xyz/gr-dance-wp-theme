<?php
/**
 * Home page. Section order follows the v4 mock-up. The hero and the
 * "Don't miss" picks change with the season (see inc/season.php).
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/notice' );
	get_template_part( 'template-parts/home/season-cta' );
	get_template_part( 'template-parts/home/chapters' );
	if ( ds_has_core() ) {
		get_template_part( 'template-parts/home/now' );
		get_template_part( 'template-parts/home/picks' );
		get_template_part( 'template-parts/home/stories' );
	}
	get_template_part( 'template-parts/home/groups' );
	get_template_part( 'template-parts/home/news' );
	get_template_part( 'template-parts/home/newsletter' );
	?>
</main>
<?php
get_footer();
