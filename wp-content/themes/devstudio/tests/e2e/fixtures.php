<?php
/**
 * E2E fixtures for the portfolio tests.
 *
 *   php tests/e2e/fixtures.php create   → prints JSON (user, password, slugs)
 *   php tests/e2e/fixtures.php delete   → removes everything created
 *
 * Every fixture is tagged (post meta _ds_e2e, term meta _ds_e2e, user
 * login prefix ds_e2e_) so cleanup never touches real content.
 * CLI only — refuses to run through a web server.
 *
 * @package DevStudio
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'WP_USE_THEMES', false );
require_once ( getenv( 'WP_PATH' ) ?: dirname( __DIR__, 5 ) ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/user.php';

/**
 * Temporarily unpublish every non-fixture project, so the portfolio tests
 * run against the fixtures only. The original status is kept in
 * _ds_e2e_hidden and restored by ds_e2e_restore_projects().
 */
function ds_e2e_hide_projects() {
	$ids = get_posts(
		array(
			'post_type'      => 'ds_project',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_ds_e2e', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);

	foreach ( $ids as $id ) {
		update_post_meta( $id, '_ds_e2e_hidden', 'publish' );
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
	}
}

/**
 * Re-publish projects hidden by ds_e2e_hide_projects().
 */
function ds_e2e_restore_projects() {
	$ids = get_posts(
		array(
			'post_type'      => 'ds_project',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_ds_e2e_hidden', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	);

	foreach ( $ids as $id ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => get_post_meta( $id, '_ds_e2e_hidden', true ) ) );
		delete_post_meta( $id, '_ds_e2e_hidden' );
	}
}

/**
 * Remove all tagged fixtures and restore hidden content.
 */
function ds_e2e_delete() {
	ds_e2e_restore_projects();

	$posts = get_posts(
		array(
			'post_type'      => array( 'ds_project', 'attachment' ),
			'post_status'    => 'any,trash',
			'posts_per_page' => -1,
			'meta_key'       => '_ds_e2e', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'         => 'ids',
		)
	);
	foreach ( $posts as $id ) {
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}

	// Projects created through the admin UI by the tests (title prefix).
	foreach ( get_posts( array( 'post_type' => 'ds_project', 'post_status' => 'any,trash', 'posts_per_page' => -1, 's' => 'E2E Admin', 'fields' => 'ids' ) ) as $id ) {
		wp_delete_post( $id, true );
	}

	foreach ( array( 'ds_project_category', 'ds_project_technology' ) as $taxonomy ) {
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'meta_key' => '_ds_e2e', 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		foreach ( is_array( $terms ) ? $terms : array() as $term_id ) {
			wp_delete_term( $term_id, $taxonomy );
		}
	}

	$users = get_users( array( 'search' => 'ds_e2e_*', 'search_columns' => array( 'user_login' ), 'fields' => 'ID' ) );

	// Auto-drafts created when the admin tests open "Add Project" (projects
	// have no author support, so wp_delete_user() would not remove them).
	if ( $users ) {
		$drafts = get_posts( array( 'post_type' => 'ds_project', 'post_status' => 'auto-draft', 'author__in' => $users, 'posts_per_page' => -1, 'fields' => 'ids' ) );
		foreach ( $drafts as $id ) {
			wp_delete_post( $id, true );
		}
	}

	foreach ( $users as $user_id ) {
		wp_delete_user( (int) $user_id );
	}
}

/**
 * Create a tagged term.
 *
 * @param string $name     Name.
 * @param string $taxonomy Taxonomy.
 * @return int
 */
function ds_e2e_term( $name, $taxonomy ) {
	$term = wp_insert_term( $name, $taxonomy, array( 'slug' => sanitize_title( $name ) ) );
	add_term_meta( $term['term_id'], '_ds_e2e', 1 );
	return (int) $term['term_id'];
}

/**
 * Create a tagged 2000×1250 (16:10) image attachment.
 *
 * Generated with GD so no binary fixture is committed; large enough for
 * WordPress to create every 16:10 size and therefore a real srcset.
 *
 * @param string $name File name.
 * @param string $alt  Alt text.
 * @return int
 */
function ds_e2e_image( $name, $alt ) {
	$image = imagecreatetruecolor( 2000, 1250 );
	imagefill( $image, 0, 0, imagecolorallocate( $image, 21, 24, 39 ) );
	imagefilledrectangle( $image, 120, 120, 1880, 1130, imagecolorallocate( $image, 124, 92, 255 ) );
	ob_start();
	imagepng( $image );
	$bytes = ob_get_clean();
	imagedestroy( $image );

	$upload = wp_upload_bits( $name, null, $bytes );
	$id     = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => $alt, 'post_status' => 'inherit' ), $upload['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_ds_e2e', 1 );
	return $id;
}

/**
 * Create a tagged project.
 *
 * @param array $post  Post fields.
 * @param array $meta  Meta values.
 * @param array $terms taxonomy => term IDs.
 * @return int
 */
function ds_e2e_project( array $post, array $meta = array(), array $terms = array() ) {
	$id = wp_insert_post( array_merge( array( 'post_type' => 'ds_project', 'post_status' => 'publish' ), $post ) );
	foreach ( $meta + array( '_ds_e2e' => 1 ) as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}
	foreach ( $terms as $taxonomy => $ids ) {
		wp_set_object_terms( $id, $ids, $taxonomy );
	}
	return $id;
}

$command = $argv[1] ?? '';

if ( 'delete' === $command ) {
	ds_e2e_delete();
	echo "deleted\n";
	exit( 0 );
}

if ( 'create' !== $command ) {
	fwrite( STDERR, "Usage: php fixtures.php create|delete\n" );
	exit( 1 );
}

ds_e2e_delete();
ds_e2e_hide_projects();

$web    = ds_e2e_term( 'E2E Web', 'ds_project_category' );
$mobile = ds_e2e_term( 'E2E Mobile', 'ds_project_category' );
ds_e2e_term( 'E2E Empty', 'ds_project_category' );

$tech = array();
foreach ( array( 'E2E PHP', 'E2E WordPress', 'E2E JavaScript', 'E2E SCSS', 'E2E MySQL' ) as $name ) {
	$tech[] = ds_e2e_term( $name, 'ds_project_technology' );
}

$cover   = ds_e2e_image( 'ds-e2e-cover.png', 'E2E cover image' );
$shot_a  = ds_e2e_image( 'ds-e2e-shot-a.png', 'E2E screenshot A' );
$shot_b  = ds_e2e_image( 'ds-e2e-shot-b.png', 'E2E screenshot B' );

$full = ds_e2e_project(
	array(
		'post_title'   => 'E2E Full Project',
		'post_name'    => 'e2e-full-project',
		'post_excerpt' => 'A project with every field filled in.',
		'post_content' => '<!-- wp:paragraph --><p>Full description of the E2E project.</p><!-- /wp:paragraph -->',
		'post_date'    => '2024-01-01 10:00:00',
	),
	array(
		'_ds_project_role'    => 'Full-stack development',
		'_ds_client'          => 'E2E Client',
		'_ds_status'          => 'maintained',
		'_ds_completion_date' => '2025-03-15',
		'_ds_github_url'      => 'https://github.com/example/e2e',
		'_ds_project_url'     => 'https://example.com/',
		'_ds_gallery'         => "{$shot_a},{$shot_b}",
		'_ds_featured'        => 1,
		'_ds_is_demo'         => 1,
	),
	array(
		'ds_project_category'   => array( $web ),
		'ds_project_technology' => $tech,
	)
);
set_post_thumbnail( $full, $cover );

ds_e2e_project(
	array(
		'post_title'   => 'E2E Mobile App',
		'post_name'    => 'e2e-mobile-app',
		'post_excerpt' => 'Mobile project, newest completion date.',
		'post_date'    => '2024-01-02 10:00:00',
	),
	array( '_ds_completion_date' => '2025-06-01' ),
	array(
		'ds_project_category'   => array( $mobile ),
		'ds_project_technology' => array( $tech[2] ),
	)
);

ds_e2e_project(
	array(
		'post_title' => 'E2E Minimal',
		'post_name'  => 'e2e-minimal',
		'post_date'  => '2024-01-03 10:00:00',
	)
);

// Fillers: enough projects for a second listing page (9 per page).
for ( $i = 1; $i <= 8; $i++ ) {
	ds_e2e_project(
		array(
			'post_title' => sprintf( 'E2E Filler %02d', $i ),
			'post_date'  => sprintf( '2023-01-%02d 10:00:00', $i ),
		),
		array( '_ds_completion_date' => sprintf( '2022-01-%02d', $i ) ),
		array( 'ds_project_category' => array( $web ) )
	);
}

ds_e2e_project( array( 'post_title' => 'E2E Draft', 'post_status' => 'draft' ), array( '_ds_featured' => 1 ) );

// Real (personal) project: own section, GitHub link, case study.
ds_e2e_project(
	array(
		'post_title'   => 'E2E Real Project',
		'post_name'    => 'e2e-real-project',
		'post_excerpt' => 'A real personal project.',
		'post_date'    => '2024-01-04 10:00:00',
	),
	array(
		'_ds_project_type'    => 'personal',
		'_ds_project_role'    => 'Solo developer',
		'_ds_period_start'    => '2025-09-01',
		'_ds_completion_date' => '2025-11-15',
		'_ds_github_url'      => 'https://github.com/example/e2e-real',
		'_ds_case_problem'    => 'E2E problem statement.',
		'_ds_case_challenges' => 'E2E challenge and solution.',
	),
	array( 'ds_project_category' => array( $web ) )
);

// Temporary administrator for the admin tests.
$password = wp_generate_password( 32, false );
$user_id  = wp_insert_user(
	array(
		'user_login' => 'ds_e2e_' . strtolower( wp_generate_password( 8, false ) ),
		'user_pass'  => $password,
		'user_email' => 'ds-e2e-' . wp_generate_password( 8, false ) . '@example.invalid',
		'role'       => 'administrator',
		'locale'     => 'en_US', // Stable admin UI labels regardless of the site language.
	)
);
// Skip the block editor welcome guide.
update_user_meta(
	$user_id,
	$GLOBALS['wpdb']->get_blog_prefix() . 'persisted_preferences',
	array(
		'core/edit-post' => array( 'welcomeGuide' => false ),
		'core'           => array( 'welcomeGuide' => false ),
		'_modified'      => gmdate( 'c' ),
	)
);

echo wp_json_encode(
	array(
		'user'     => get_userdata( $user_id )->user_login,
		'password' => $password,
		'fullId'   => $full,
	)
);
