<?php
/**
 * Newsletter sign-up with interests. Placeholder: no provider chosen yet.
 * Set the form action with the `ds_newsletter_action` filter; field names
 * (email, interests[]) map to most providers' hosted forms.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$ds_action = ds_newsletter_action();
$ds_ints   = array(
	'shows'     => __( 'Performances', 'dora-stratou' ),
	'classes'   => __( 'Classes', 'dora-stratou' ),
	'workshops' => __( 'Workshops', 'dora-stratou' ),
);
?>
<section class="rule-top" aria-labelledby="nl-title">
	<div class="wrap sec split">
		<div class="split__head rv">
			<h2 class="h2" id="nl-title"><?php esc_html_e( 'Newsletter', 'dora-stratou' ); ?></h2>
			<p class="muted"><?php echo esc_html( ds_mod( 'ds_newsletter_text' ) ); ?></p>
		</div>
		<form class="nl rv" method="post" action="<?php echo esc_url( $ds_action ? $ds_action : '#' ); ?>" <?php echo $ds_action ? '' : 'data-placeholder'; ?>>
			<label class="lbl muted" for="nl-email"><?php esc_html_e( 'Email', 'dora-stratou' ); ?></label>
			<div class="nl__row">
				<input id="nl-email" name="email" type="email" autocomplete="email" required>
				<button class="btn btn--solid" type="submit" <?php disabled( ! $ds_action ); ?>><?php esc_html_e( 'Subscribe', 'dora-stratou' ); ?></button>
			</div>
			<fieldset>
				<legend class="lbl"><?php esc_html_e( 'I\'m interested in', 'dora-stratou' ); ?></legend>
				<?php foreach ( $ds_ints as $ds_k => $ds_l ) : ?>
					<label class="check"><input type="checkbox" name="interests[]" value="<?php echo esc_attr( $ds_k ); ?>"> <?php echo esc_html( $ds_l ); ?></label>
				<?php endforeach; ?>
			</fieldset>
			<?php if ( ! $ds_action ) : ?>
				<p class="nl__note"><?php esc_html_e( 'Sign-up opens soon.', 'dora-stratou' ); ?></p>
			<?php endif; ?>
		</form>
	</div>
</section>
