<?php
/**
 * Custom post types loader + shared meta box helpers.
 *
 * Each content type lives in inc/post-types/{type}.php and exposes
 * a registration function. The meta box helpers below are shared so
 * nonce, capability and sanitization logic is written only once.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

require_once DEVSTUDIO_DIR . '/inc/post-types/project.php';
require_once DEVSTUDIO_DIR . '/inc/post-types/testimonial.php';

/**
 * Register every custom post type and taxonomy of the theme.
 */
function devstudio_register_post_types() {
	devstudio_register_project_post_type();
	devstudio_register_testimonial_post_type();
}
add_action( 'init', 'devstudio_register_post_types' );

/**
 * Sanitize a meta value according to its field type.
 *
 * @param string $type  Field type: text, url, year or checkbox.
 * @param mixed  $value Raw value.
 * @return string|int
 */
function devstudio_sanitize_meta_value( $type, $value ) {
	switch ( $type ) {
		case 'url':
			return esc_url_raw( (string) $value );
		case 'year':
			$year = absint( $value );
			return ( $year >= 1990 && $year <= 2100 ) ? $year : 0;
		case 'checkbox':
			return $value ? 1 : 0;
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Register post meta so WordPress knows the type and sanitization of each field.
 *
 * @param string $post_type Post type slug.
 * @param array  $fields    Field definitions (key => [label, type, default]).
 */
function devstudio_register_meta_fields( $post_type, array $fields ) {
	foreach ( $fields as $key => $field ) {
		$is_integer = in_array( $field['type'], array( 'year', 'checkbox' ), true );

		// The default must match the declared type, otherwise WordPress
		// silently refuses to register the meta key (WP 5.5+).
		register_post_meta(
			$post_type,
			$key,
			array(
				'type'              => $is_integer ? 'integer' : 'string',
				'single'            => true,
				'default'           => $field['default'] ?? ( $is_integer ? 0 : '' ),
				'sanitize_callback' => static function ( $value ) use ( $field ) {
					return devstudio_sanitize_meta_value( $field['type'], $value );
				},
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
				'show_in_rest'      => false,
			)
		);
	}
}

/**
 * Render meta box fields with a nonce.
 *
 * @param WP_Post $post   Current post.
 * @param array   $fields Field definitions.
 * @param string  $action Nonce action.
 */
function devstudio_render_meta_fields( $post, array $fields, $action ) {
	wp_nonce_field( $action, $action . '_nonce' );

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'devstudio-' . sanitize_html_class( ltrim( $key, '_' ) );

		// An unset year is stored as 0 — show an empty field instead.
		if ( 'year' === $field['type'] && ! $value ) {
			$value = '';
		}

		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

		if ( 'checkbox' === $field['type'] ) {
			printf(
				'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> <span class="description">%4$s</span>',
				esc_attr( $id ),
				esc_attr( $key ),
				checked( (int) $value, 1, false ),
				esc_html( $field['description'] ?? '' )
			);
		} else {
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text" />',
				esc_attr( 'url' === $field['type'] ? 'url' : ( 'year' === $field['type'] ? 'number' : 'text' ) ),
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( (string) $value )
			);
		}

		echo '</td></tr>';
	}

	echo '</tbody></table>';
}

/**
 * Save meta box fields after verifying nonce, autosave and capability.
 *
 * @param int    $post_id Post ID.
 * @param array  $fields  Field definitions.
 * @param string $action  Nonce action.
 */
function devstudio_save_meta_fields( $post_id, array $fields, $action ) {
	$nonce = isset( $_POST[ $action . '_nonce' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $action . '_nonce' ] ) ) : '';

	if ( ! $nonce || ! wp_verify_nonce( $nonce, $action ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( $fields as $key => $field ) {
		// Unchecked checkboxes are not sent by the browser.
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.

		update_post_meta( $post_id, $key, devstudio_sanitize_meta_value( $field['type'], $raw ) );
	}
}
