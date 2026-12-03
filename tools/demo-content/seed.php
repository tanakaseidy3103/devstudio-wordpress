<?php
/**
 * DevStudio content seeder (CLI only).
 *
 *   php tools/demo-content/seed.php           create or update the content
 *   php tools/demo-content/seed.php --remove  delete everything it created
 *
 * Creates:
 * - Personal projects: real repositories from github.com/tanakaseidy3103.
 *   Descriptions are based on each repository's README; screenshots come
 *   from the repositories themselves (images/github/).
 * - Demo projects: fictional agency case studies, type "demo", with
 *   illustrations rendered by render-images.js (images/).
 * - Blog posts: technical articles about how this theme is built.
 * - Japanese intro text of the existing pages (updated, never deleted).
 * - Japanese template and messages of the "DevStudio Contact" form
 *   (Contact Form 7; updated in place, recipient unchanged).
 *
 * Idempotent: items are matched by slug and updated in place. Everything
 * it creates is tagged with the _ds_seed meta key, so --remove never
 * touches content created by hand.
 *
 * @package DevStudio
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'WP_USE_THEMES', false );
require_once ( getenv( 'WP_PATH' ) ?: dirname( __DIR__, 2 ) ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

require __DIR__ . '/content/projects.php';
require __DIR__ . '/content/posts.php';
require __DIR__ . '/content/pages.php';
require __DIR__ . '/content/contact-form.php';

const DEVSTUDIO_SEED_IMAGES = __DIR__ . '/images';

/**
 * Upload an image once (matched by file name) and return its ID.
 *
 * @param string $relative Path below images/.
 * @param string $alt      Alt text.
 * @return int
 */
function ds_seed_image( $relative, $alt ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_ds_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $relative, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'      => 'ids',
		)
	);

	if ( $existing ) {
		update_post_meta( $existing[0], '_wp_attachment_image_alt', $alt );
		return (int) $existing[0];
	}

	$tmp = wp_tempnam( basename( $relative ) );
	copy( DEVSTUDIO_SEED_IMAGES . '/' . $relative, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => basename( $relative ),
			'tmp_name' => $tmp,
		),
		0,
		$alt
	);

	if ( is_wp_error( $id ) ) {
		fwrite( STDERR, "Image failed: {$relative}: {$id->get_error_message()}\n" );
		return 0;
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_ds_seed', 1 );
	update_post_meta( $id, '_ds_seed_file', $relative );
	return (int) $id;
}

/**
 * Get or create a term, tagged as seeded when created here.
 *
 * @param string $name     Term name.
 * @param string $taxonomy Taxonomy.
 * @param string $slug     Slug.
 * @return int
 */
function ds_seed_term( $name, $taxonomy, $slug = '' ) {
	$term = term_exists( $slug ? $slug : $name, $taxonomy );

	if ( ! $term ) {
		$term = wp_insert_term( $name, $taxonomy, $slug ? array( 'slug' => $slug ) : array() );
		add_term_meta( $term['term_id'], '_ds_seed', 1 );
	}

	return (int) $term['term_id'];
}

/**
 * Create or update a post by slug.
 *
 * @param array $postarr Post fields (post_name required).
 * @return int
 */
function ds_seed_post( array $postarr ) {
	$existing = get_page_by_path( $postarr['post_name'], OBJECT, $postarr['post_type'] );

	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
	}

	$id = wp_insert_post( wp_slash( $postarr + array( 'post_status' => 'publish' ) ), true );

	if ( is_wp_error( $id ) ) {
		fwrite( STDERR, "Post failed: {$postarr['post_name']}: {$id->get_error_message()}\n" );
		exit( 1 );
	}

	update_post_meta( $id, '_ds_seed', 1 );
	return (int) $id;
}

/**
 * Seed projects (personal and demo).
 */
function ds_seed_projects() {
	foreach ( ds_seed_project_data() as $project ) {
		$id = ds_seed_post(
			array(
				'post_type'    => 'ds_project',
				'post_name'    => $project['slug'],
				'post_title'   => $project['title'],
				'post_excerpt' => $project['excerpt'],
				'post_content' => $project['content'],
				'post_date'    => $project['date'],
			)
		);

		$meta = $project['meta'] + array(
			'_ds_github_url'  => '',
			'_ds_project_url' => '',
			'_ds_featured'    => 0,
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		devstudio_sync_project_demo_flag( $id );

		wp_set_object_terms( $id, array( ds_seed_term( $project['category'][0], 'ds_project_category', $project['category'][1] ) ), 'ds_project_category' );
		wp_set_object_terms( $id, array_map( static fn( $tech ) => ds_seed_term( $tech, 'ds_project_technology' ), $project['technologies'] ), 'ds_project_technology' );

		$cover = ds_seed_image( $project['image'][0], $project['image'][1] );
		if ( $cover ) {
			set_post_thumbnail( $id, $cover );
		}

		$gallery = array();
		foreach ( $project['gallery'] ?? array() as $image ) {
			$gallery[] = ds_seed_image( $image[0], $image[1] );
		}
		update_post_meta( $id, '_ds_gallery', implode( ',', array_filter( $gallery ) ) );

		echo "project: {$project['slug']} ({$meta['_ds_project_type']})\n";
	}
}

/**
 * Seed blog posts.
 */
function ds_seed_posts() {
	foreach ( ds_seed_post_data() as $post ) {
		$id = ds_seed_post(
			array(
				'post_type'     => 'post',
				'post_name'     => $post['slug'],
				'post_title'    => $post['title'],
				'post_excerpt'  => $post['excerpt'],
				'post_content'  => $post['content'],
				'post_date'     => $post['date'],
				'post_category' => array( ds_seed_term( $post['category'][0], 'category', $post['category'][1] ) ),
			)
		);

		$cover = ds_seed_image( $post['image'][0], $post['image'][1] );
		if ( $cover ) {
			set_post_thumbnail( $id, $cover );
		}

		echo "post: {$post['slug']}\n";
	}
}

/**
 * Update the existing pages (matched by slug). Missing pages are skipped.
 */
function ds_seed_pages() {
	foreach ( ds_seed_page_data() as $slug => $fields ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			echo "page: {$slug} not found, skipped
";
			continue;
		}

		wp_update_post( wp_slash( array( 'ID' => $page->ID ) + $fields ) );
		echo "page: {$slug}
";
	}
}

/**
 * Apply the Japanese template to the existing Contact Form 7 form.
 * The recipient and sender settings are left untouched.
 */
function ds_seed_contact_form() {
	if ( ! function_exists( 'wpcf7_contact_form' ) || ! function_exists( 'devstudio_get_contact_form_shortcode' ) ) {
		echo "contact form: Contact Form 7 inactive, skipped
";
		return;
	}

	$forms = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => DEVSTUDIO_CONTACT_FORM_TITLE, 'fields' => 'ids', 'posts_per_page' => 1 ) );
	$form  = $forms ? wpcf7_contact_form( $forms[0] ) : null;

	if ( ! $form ) {
		echo "contact form: \"" . DEVSTUDIO_CONTACT_FORM_TITLE . "\" not found, skipped
";
		return;
	}

	$data = ds_seed_contact_form_data();
	$mail = $form->prop( 'mail' );

	$mail['subject'] = $data['mail_subject'];
	$mail['body']    = $data['mail_body'];

	// Default messages in the site language (Japanese CF7 language pack).
	$messages = array_map( static fn( $message ) => $message['default'], wpcf7_messages() );

	$form->set_properties(
		array(
			'form'     => $data['form'],
			'mail'     => $mail,
			'messages' => $messages,
		)
	);
	$form->save();

	echo 'contact form: ' . DEVSTUDIO_CONTACT_FORM_TITLE . " ({$messages['mail_sent_ok']})
";
}

/**
 * Remove everything tagged with _ds_seed.
 */
function ds_seed_remove() {
	$ids = get_posts(
		array(
			'post_type'      => array( 'ds_project', 'post', 'attachment' ),
			'post_status'    => 'any,trash',
			'posts_per_page' => -1,
			'meta_key'       => '_ds_seed', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'         => 'ids',
		)
	);

	foreach ( $ids as $id ) {
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}

	foreach ( array( 'ds_project_category', 'ds_project_technology', 'category' ) as $taxonomy ) {
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'meta_key' => '_ds_seed', 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		foreach ( is_array( $terms ) ? $terms : array() as $term_id ) {
			wp_delete_term( $term_id, $taxonomy );
		}
	}

	echo 'removed ' . count( $ids ) . " items\n";
}

if ( in_array( '--remove', $argv, true ) ) {
	ds_seed_remove();
	exit( 0 );
}

ds_seed_projects();
ds_seed_posts();
ds_seed_pages();
ds_seed_contact_form();
echo "done\n";
