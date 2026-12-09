<?php
/**
 * Title: How to take part (contact card)
 * Slug: dora-stratou/contact-card
 * Categories: dora-stratou
 * Keywords: contact, enrolment, registration, agencies, schools, phone, email
 * Description: A framed card with whom to contact and how: for enrolment, agencies or school programmes.
 *
 * @package DoraStratou
 */
?>
<!-- wp:group {"className":"ds-card","layout":{"type":"default"}} -->
<div class="wp-block-group ds-card">
<!-- wp:paragraph {"className":"lbl"} -->
<p class="lbl"><?php esc_html_e( 'How to take part', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Contact the secretariat', 'dora-stratou' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Opening hours, phone and email.', 'dora-stratou' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:"><?php esc_html_e( 'Send an email', 'dora-stratou' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
