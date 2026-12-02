<?php
/**
 * Contact Form 7 integration.
 *
 * The theme never hardcodes a form ID: the contact form is located by
 * its title, so it survives database imports/exports between environments.
 * If Contact Form 7 is inactive, templates fall back gracefully.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Title of the contact form created in Contact → Contact Forms.
 */
const DEVSTUDIO_CONTACT_FORM_TITLE = 'DevStudio Contact';

/**
 * Get the shortcode of the DevStudio contact form.
 *
 * @return string Shortcode, or an empty string when CF7 or the form is missing.
 */
function devstudio_get_contact_form_shortcode() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return '';
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'wpcf7_contact_form',
			'title'                  => DEVSTUDIO_CONTACT_FORM_TITLE,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	if ( ! $query->posts ) {
		return '';
	}

	$form = wpcf7_contact_form( $query->posts[0] );

	return $form ? $form->shortcode() : '';
}

/**
 * The form template already contains its own markup (labels, wrappers),
 * so CF7 must not add extra <p>/<br> tags around it.
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Honeypot field name. The field is in the form template, visually hidden
 * and removed from the tab order: people leave it empty, bots fill it.
 */
const DEVSTUDIO_CONTACT_HONEYPOT = 'ds-website';

/**
 * Mark a submission as spam when the honeypot field has a value.
 *
 * Spam submissions are rejected by Contact Form 7 with its standard
 * "spam" message, no mail is sent and Flamingo stores them as spam.
 *
 * @param bool $spam Spam status from other checks.
 * @return bool
 */
function devstudio_contact_honeypot( $spam ) {
	if ( $spam ) {
		return $spam;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- CF7 verifies its own submissions.
	$value = isset( $_POST[ DEVSTUDIO_CONTACT_HONEYPOT ] ) ? sanitize_text_field( wp_unslash( $_POST[ DEVSTUDIO_CONTACT_HONEYPOT ] ) ) : '';

	return '' !== $value;
}
add_filter( 'wpcf7_spam', 'devstudio_contact_honeypot', 10 );
