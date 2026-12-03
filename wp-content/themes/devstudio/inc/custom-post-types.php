<?php
/**
 * Custom post types loader + shared meta box helpers.
 *
 * Each content type lives in inc/post-types/{type}.php and exposes
 * a registration function. The meta box helpers below are shared so
 * nonce, capability, validation and sanitization logic is written once.
 *
 * Field definition keys:
 *   label       (string) Field label.
 *   type        (string) text | textarea | url | year | date | select | checkbox | gallery.
 *   default     (mixed)  Default value (type-compatible).
 *   description (string) Help text shown under the field.
 *   options     (array)  select only: value => label.
 *   hosts       (array)  url only: allowed host names (e.g. github.com).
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
 * Whether a field type is stored as an integer.
 *
 * @param string $type Field type.
 * @return bool
 */
function devstudio_meta_is_integer( $type ) {
	return in_array( $type, array( 'year', 'checkbox' ), true );
}

/**
 * Default value of a field, matching its declared type.
 *
 * @param array $field Field definition.
 * @return string|int
 */
function devstudio_meta_default( array $field ) {
	return $field['default'] ?? ( devstudio_meta_is_integer( $field['type'] ) ? 0 : '' );
}

/**
 * Validate and sanitize a raw value.
 *
 * Invalid non-empty input returns a WP_Error so the caller can keep the
 * previous value and tell the editor what went wrong, instead of silently
 * storing an empty or wrong value.
 *
 * @param array $field Field definition.
 * @param mixed $value Raw (unslashed) value.
 * @return string|int|WP_Error
 */
function devstudio_validate_meta_value( array $field, $value ) {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';

	switch ( $field['type'] ) {
		case 'checkbox':
			return $value ? 1 : 0;

		case 'year':
			if ( '' === $value ) {
				return 0;
			}
			$year = absint( $value );
			return ( $year >= 1990 && $year <= 2100 ) ? $year : new WP_Error( 'invalid_year', __( 'Enter a year between 1990 and 2100.', 'devstudio' ) );

		case 'date':
			if ( '' === $value ) {
				return '';
			}
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
			return ( $date && $date->format( 'Y-m-d' ) === $value ) ? $value : new WP_Error( 'invalid_date', __( 'Enter a valid date (YYYY-MM-DD).', 'devstudio' ) );

		case 'select':
			if ( '' === $value ) {
				return devstudio_meta_default( $field );
			}
			return array_key_exists( $value, $field['options'] ?? array() ) ? $value : new WP_Error( 'invalid_option', __( 'Choose one of the listed options.', 'devstudio' ) );

		case 'url':
			if ( '' === $value ) {
				return '';
			}
			// Syntax check only. wp_http_validate_url() is not used on purpose:
			// it resolves DNS, which would reject domains that are not live yet.
			$url    = esc_url_raw( $value, array( 'http', 'https' ) );
			$host   = $url ? strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) : '';
			$hosts  = $field['hosts'] ?? array();
			$valid  = $url && $host && false !== filter_var( $url, FILTER_VALIDATE_URL ) && str_contains( $host, '.' );
			$domain = ! $hosts || in_array( preg_replace( '/^www\./', '', $host ), $hosts, true );

			if ( ! $valid ) {
				return new WP_Error( 'invalid_url', __( 'Enter a full URL starting with https://.', 'devstudio' ) );
			}
			if ( ! $domain ) {
				/* translators: %s: comma-separated list of allowed domains. */
				return new WP_Error( 'invalid_host', sprintf( __( 'The URL must point to %s.', 'devstudio' ), implode( ', ', $hosts ) ) );
			}
			return $url;

		case 'textarea':
			// Plain text with line breaks; paragraphs are added on output.
			return mb_substr( sanitize_textarea_field( $value ), 0, 3000 );

		case 'gallery':
			$ids = array_filter( array_map( 'absint', explode( ',', $value ) ) );
			$ids = array_filter( array_unique( $ids ), 'wp_attachment_is_image' );
			return implode( ',', array_slice( $ids, 0, 24 ) );

		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Sanitize a value for storage (used by register_post_meta).
 * Invalid input falls back to the field default.
 *
 * @param array $field Field definition.
 * @param mixed $value Raw value.
 * @return string|int
 */
function devstudio_sanitize_meta_value( array $field, $value ) {
	$result = devstudio_validate_meta_value( $field, $value );

	return is_wp_error( $result ) ? devstudio_meta_default( $field ) : $result;
}

/**
 * Register post meta so WordPress knows the type and sanitization of each field.
 *
 * @param string $post_type Post type slug.
 * @param array  $fields    Field definitions.
 */
function devstudio_register_meta_fields( $post_type, array $fields ) {
	foreach ( $fields as $key => $field ) {
		// The default must match the declared type, otherwise WordPress
		// silently refuses to register the meta key (WP 5.5+).
		register_post_meta(
			$post_type,
			$key,
			array(
				'type'              => devstudio_meta_is_integer( $field['type'] ) ? 'integer' : 'string',
				'single'            => true,
				'default'           => devstudio_meta_default( $field ),
				'sanitize_callback' => static function ( $value ) use ( $field ) {
					return devstudio_sanitize_meta_value( $field, $value );
				},
				'auth_callback'     => static function ( $allowed, $meta_key, $object_id ) {
					return current_user_can( 'edit_post', $object_id );
				},
				'show_in_rest'      => false,
			)
		);
	}
}

/**
 * Make sure every field has a stored row.
 *
 * get_post_meta() returns registered defaults even without a row, but
 * meta_query ordering needs real rows — a project without them would
 * disappear from ordered listings.
 *
 * @param int   $post_id Post ID.
 * @param array $fields  Field definitions.
 */
function devstudio_ensure_meta_defaults( $post_id, array $fields ) {
	foreach ( $fields as $key => $field ) {
		if ( ! metadata_exists( 'post', $post_id, $key ) ) {
			add_post_meta( $post_id, $key, devstudio_meta_default( $field ), true );
		}
	}
}

/**
 * Render one form control.
 *
 * @param string $key   Meta key (also the input name).
 * @param array  $field Field definition.
 * @param mixed  $value Current value.
 * @param string $id    Input id.
 */
function devstudio_render_meta_control( $key, array $field, $value, $id ) {
	$describedby = ! empty( $field['description'] ) ? $id . '-description' : '';
	$aria        = $describedby ? ' aria-describedby="' . esc_attr( $describedby ) . '"' : '';

	switch ( $field['type'] ) {
		case 'checkbox':
			printf(
				'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s%4$s />',
				esc_attr( $id ),
				esc_attr( $key ),
				checked( (int) $value, 1, false ),
				$aria // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			);
			break;

		case 'select':
			printf( '<select id="%1$s" name="%2$s"%3$s>', esc_attr( $id ), esc_attr( $key ), $aria ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			foreach ( $field['options'] as $option => $label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $option ), selected( (string) $value, (string) $option, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;

		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4" class="large-text"%3$s>%4$s</textarea>',
				esc_attr( $id ),
				esc_attr( $key ),
				$aria, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
				esc_textarea( (string) $value )
			);
			break;

		case 'gallery':
			devstudio_render_gallery_control( $key, (string) $value, $id );
			break;

		default:
			$types = array(
				'url'  => 'url',
				'year' => 'number',
				'date' => 'date',
			);
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text"%5$s%6$s />',
				esc_attr( $types[ $field['type'] ] ?? 'text' ),
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( (string) $value ),
				'url' === $field['type'] ? ' placeholder="https://"' : '',
				$aria // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			);
	}

	if ( $describedby ) {
		printf( '<p class="description" id="%1$s">%2$s</p>', esc_attr( $describedby ), esc_html( $field['description'] ) );
	}
}

/**
 * Gallery control: hidden list of attachment IDs + thumbnails.
 * The media frame is wired by assets/js/admin/project-gallery.js.
 *
 * @param string $key   Meta key.
 * @param string $value Comma-separated attachment IDs.
 * @param string $id    Input id.
 */
function devstudio_render_gallery_control( $key, $value, $id ) {
	$ids = array_filter( array_map( 'absint', explode( ',', $value ) ) );
	?>
	<div class="devstudio-gallery" data-devstudio-gallery>
		<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" data-gallery-input />
		<ul class="devstudio-gallery__list" data-gallery-list>
			<?php foreach ( $ids as $attachment_id ) : ?>
				<li><?php echo wp_get_attachment_image( $attachment_id, 'thumbnail' ); ?></li>
			<?php endforeach; ?>
		</ul>
		<p>
			<button type="button" class="button" data-gallery-select><?php esc_html_e( 'Select screenshots', 'devstudio' ); ?></button>
			<button type="button" class="button-link button-link-delete" data-gallery-clear <?php echo $ids ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove all', 'devstudio' ); ?></button>
		</p>
	</div>
	<?php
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
	devstudio_render_meta_errors( $post->ID );

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'devstudio-' . sanitize_html_class( ltrim( $key, '_' ) );

		// An unset year is stored as 0 — show an empty field instead.
		if ( 'year' === $field['type'] && ! $value ) {
			$value = '';
		}

		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		devstudio_render_meta_control( $key, $field, $value, $id );
		echo '</td></tr>';
	}

	echo '</tbody></table>';
}

/**
 * Transient key that carries validation errors to the next screen load.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function devstudio_meta_errors_key( $post_id ) {
	return 'devstudio_meta_errors_' . get_current_user_id() . '_' . absint( $post_id );
}

/**
 * Mark the redirect that follows a background (block editor) meta box save.
 *
 * redirect_post() sends the block editor's background meta box request to
 * the plain edit URL; without a marker, that hidden page load would render
 * the meta box and consume the validation errors meant for the editor.
 * A theme-specific flag is used because core's meta-box-loader flag
 * triggers a nonce check on GET requests.
 *
 * @param string $location Redirect URL.
 * @return string
 */
function devstudio_keep_meta_box_loader_flag( $location ) {
	if ( isset( $_GET['meta-box-loader'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- flag only, the save itself is nonce-checked.
		$location = add_query_arg( 'devstudio-background-save', 1, $location );
	}

	return $location;
}
add_filter( 'redirect_post_location', 'devstudio_keep_meta_box_loader_flag' );

/**
 * Save meta box fields after verifying nonce, autosave and capability.
 *
 * Invalid values are rejected (the previous value is kept) and reported
 * inside the meta box on the next load of the edit screen.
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

	$errors = array();

	foreach ( $fields as $key => $field ) {
		// Unchecked checkboxes are not sent by the browser.
		$raw    = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- validated below.
		$result = devstudio_validate_meta_value( $field, $raw );

		if ( is_wp_error( $result ) ) {
			$errors[ $field['label'] ] = $result->get_error_message();
			continue;
		}

		update_post_meta( $post_id, $key, $result );
	}

	if ( $errors ) {
		set_transient( devstudio_meta_errors_key( $post_id ), $errors, MINUTE_IN_SECONDS * 5 );
	}
}

/**
 * Show validation errors from the last save at the top of the meta box.
 *
 * Rendered inside the box (not as an admin notice) because the block
 * editor does not display classic admin notices. Errors are shown once.
 *
 * @param int $post_id Post ID.
 */
function devstudio_render_meta_errors( $post_id ) {
	// The block editor saves meta boxes in the background and follows the
	// redirect with a hidden request; showing (and consuming) the errors
	// there would hide them from the editor. See devstudio_keep_meta_box_loader_flag().
	if ( isset( $_GET['meta-box-loader'] ) || isset( $_GET['devstudio-background-save'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flags.
		return;
	}

	$key    = devstudio_meta_errors_key( $post_id );
	$errors = get_transient( $key );

	if ( ! $errors ) {
		return;
	}

	delete_transient( $key );

	echo '<div class="notice notice-error inline" role="alert"><p><strong>' . esc_html__( 'Some fields were not saved:', 'devstudio' ) . '</strong></p><ul>';
	foreach ( $errors as $label => $message ) {
		echo '<li>' . esc_html( $label . ' — ' . $message ) . '</li>';
	}
	echo '</ul></div>';
}
