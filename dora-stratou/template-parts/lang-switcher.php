<?php
/**
 * Language switcher: ΕΛ / EN / FR … Hidden when Polylang is off.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_langs = $args['langs'] ?? ds_languages();
if ( count( $ds_langs ) < 2 ) {
	return;
}
?>
<ul class="langs" aria-label="<?php esc_attr_e( 'Language', 'dora-stratou' ); ?>">
	<?php foreach ( $ds_langs as $ds_lang ) : ?>
		<li>
			<a href="<?php echo esc_url( $ds_lang['url'] ); ?>" lang="<?php echo esc_attr( $ds_lang['locale'] ); ?>" hreflang="<?php echo esc_attr( $ds_lang['locale'] ); ?>" title="<?php echo esc_attr( $ds_lang['name'] ); ?>" <?php echo $ds_lang['current'] ? 'aria-current="true"' : ''; ?>><?php echo esc_html( ds_language_label( $ds_lang ) ); ?></a>
		</li>
	<?php endforeach; ?>
</ul>
