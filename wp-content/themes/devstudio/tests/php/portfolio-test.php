<?php
/**
 * Portfolio integration tests: registration, validation, meta box saving
 * (nonce + capability), defaults, migration, ordering, rendering of
 * missing fields, empty states and deletion.
 *
 * Run: php tests/php/portfolio-test.php   (or: npm run test:php)
 *
 * @package DevStudio
 */

require __DIR__ . '/bootstrap.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

$fixtures = array(
	'posts' => array(),
	'terms' => array(),
	'users' => array(),
);

/**
 * Create a project fixture.
 *
 * @param array $postarr Post data.
 * @param array $meta    Meta values.
 * @return int
 */
function ds_make_project( array $postarr, array $meta = array() ) {
	global $fixtures;

	$id = wp_insert_post(
		array_merge(
			array(
				'post_type'   => 'ds_project',
				'post_status' => 'publish',
				'post_title'  => 'E2E project',
			),
			$postarr
		),
		true
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	$fixtures['posts'][] = $id;
	return $id;
}

/**
 * Upload a file from the theme as an attachment fixture.
 *
 * @param string $file Path relative to the theme.
 * @param string $name Target file name.
 * @return int
 */
function ds_make_attachment( $file, $name ) {
	global $fixtures;

	$upload = wp_upload_bits( $name, null, file_get_contents( DEVSTUDIO_DIR . '/' . $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$type   = wp_check_filetype( $upload['file'] );
	$id     = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $name,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );

	$fixtures['posts'][] = $id;
	return $id;
}

try {
	// -----------------------------------------------------------------
	ds_group( 'Registration' );
	// -----------------------------------------------------------------
	$type = get_post_type_object( 'ds_project' );
	ds_assert( (bool) $type, 'ds_project post type is registered' );
	ds_assert_same( 'Portfolio Projects', $type->labels->name, 'admin label is "Portfolio Projects"' );
	ds_assert_same( 'projects', $type->rewrite['slug'], 'single project URLs keep the /projects/ base' );
	ds_assert( post_type_supports( 'ds_project', 'excerpt' ) && post_type_supports( 'ds_project', 'thumbnail' ), 'excerpt (short description) and featured image are supported' );

	$category = get_taxonomy( 'ds_project_category' );
	ds_assert( $category && $category->public && $category->hierarchical, 'project categories are a public hierarchical taxonomy' );
	ds_assert_same( 'project-category', $category->rewrite['slug'], 'category URLs keep the /project-category/ base' );

	$technology = get_taxonomy( 'ds_project_technology' );
	ds_assert( $technology && ! $technology->public && $technology->show_ui && $technology->show_in_rest, 'technologies are editable in the admin but have no public archive' );

	$registered = get_registered_meta_keys( 'post', 'ds_project' );
	foreach ( array( '_ds_project_type', '_ds_project_role', '_ds_client', '_ds_status', '_ds_period_start', '_ds_completion_date', '_ds_github_url', '_ds_project_url', '_ds_gallery', '_ds_featured', '_ds_case_problem', '_ds_case_solution', '_ds_case_contribution', '_ds_case_challenges', '_ds_is_demo', '_ds_year' ) as $key ) {
		ds_assert( isset( $registered[ $key ] ), "meta key {$key} is registered" );
	}

	// -----------------------------------------------------------------
	ds_group( 'Validation and sanitization' );
	// -----------------------------------------------------------------
	$fields = devstudio_project_fields();

	ds_assert_same( 'https://github.com/user/repo', devstudio_validate_meta_value( $fields['_ds_github_url'], 'https://github.com/user/repo' ), 'GitHub URL on github.com is accepted' );
	ds_assert_same( 'https://www.github.com/user/repo', devstudio_validate_meta_value( $fields['_ds_github_url'], 'https://www.github.com/user/repo' ), 'GitHub URL on www.github.com is accepted' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_github_url'], 'https://gitlab.com/user/repo' ) ), 'GitHub URL on another host is rejected' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_project_url'], 'javascript:alert(1)' ) ), 'javascript: demo URL is rejected' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_project_url'], 'not a url' ) ), 'malformed demo URL is rejected' );
	ds_assert_same( '', devstudio_validate_meta_value( $fields['_ds_project_url'], '' ), 'empty demo URL is allowed (optional field)' );
	ds_assert_same( '2025-06-30', devstudio_validate_meta_value( $fields['_ds_completion_date'], '2025-06-30' ), 'valid completion date is accepted' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_completion_date'], '2025-02-30' ) ), 'impossible date 2025-02-30 is rejected' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_completion_date'], '30/06/2025' ) ), 'wrong date format is rejected' );
	ds_assert_same( 'in_progress', devstudio_validate_meta_value( $fields['_ds_status'], 'in_progress' ), 'known status is accepted' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_status'], 'hacked' ) ), 'unknown status is rejected' );
	ds_assert_same( 'Lead developer', devstudio_validate_meta_value( $fields['_ds_project_role'], '<b>Lead</b> developer<script>x</script>' ), 'text fields are stripped of HTML' );
	ds_assert_same( 'personal', devstudio_validate_meta_value( $fields['_ds_project_type'], 'personal' ), 'project type "personal" is accepted' );
	ds_assert( is_wp_error( devstudio_validate_meta_value( $fields['_ds_project_type'], 'client' ) ), 'unknown project type is rejected' );
	ds_assert_same( "Line one\nLine two", devstudio_validate_meta_value( $fields['_ds_case_problem'], "Line one\n<script>x</script>Line two" ), 'case study text keeps line breaks and strips HTML' );
	ds_assert_same( 1, devstudio_validate_meta_value( $fields['_ds_featured'], '1' ), 'checkbox stores 1 when checked' );
	ds_assert_same( 0, devstudio_validate_meta_value( $fields['_ds_featured'], '' ), 'checkbox stores 0 when unchecked' );

	$image_a = ds_make_attachment( 'screenshot.png', 'ds-e2e-a.png' );
	$image_b = ds_make_attachment( 'screenshot.png', 'ds-e2e-b.png' );
	$text    = ds_make_attachment( 'style.css', 'ds-e2e.txt' );
	ds_assert_same(
		"{$image_a},{$image_b}",
		devstudio_validate_meta_value( $fields['_ds_gallery'], "{$image_a}, {$text},{$image_b},{$image_a},999999,abc" ),
		'gallery keeps only existing images, deduplicated, in order'
	);
	ds_assert_same( 'completed', devstudio_sanitize_meta_value( $fields['_ds_status'], 'bogus' ), 'register_post_meta sanitizer falls back to the default' );

	// -----------------------------------------------------------------
	ds_group( 'Default meta rows (projects created without the meta box)' );
	// -----------------------------------------------------------------
	$plain = ds_make_project( array( 'post_title' => 'E2E plain' ) );
	ds_assert( metadata_exists( 'post', $plain, '_ds_featured' ) && metadata_exists( 'post', $plain, '_ds_completion_date' ), 'wp_insert_post() stores the ordering meta rows' );
	ds_assert_same( 'completed', get_post_meta( $plain, '_ds_status', true ), 'status defaults to "completed"' );
	ds_assert_same( 'demo', get_post_meta( $plain, '_ds_project_type', true ), 'new projects default to the demo type, never to real work' );
	ds_assert_same( '1', get_post_meta( $plain, '_ds_is_demo', true ), 'legacy demo flag follows the type' );

	// -----------------------------------------------------------------
	ds_group( 'Meta box saving (nonce and capability)' );
	// -----------------------------------------------------------------
	$admin      = wp_insert_user( array( 'user_login' => 'ds_e2e_admin_' . wp_generate_password( 6, false ), 'user_pass' => wp_generate_password( 24 ), 'role' => 'administrator' ) );
	$subscriber = wp_insert_user( array( 'user_login' => 'ds_e2e_sub_' . wp_generate_password( 6, false ), 'user_pass' => wp_generate_password( 24 ), 'role' => 'subscriber' ) );
	$fixtures['users'] = array( $admin, $subscriber );

	$saved = ds_make_project( array( 'post_title' => 'E2E saved' ) );

	$valid_post = array(
		'_ds_project_role'    => 'Full-stack development',
		'_ds_client'          => 'Example Client',
		'_ds_status'          => 'maintained',
		'_ds_completion_date' => '2025-03-15',
		'_ds_github_url'      => 'https://github.com/example/repo',
		'_ds_project_url'     => 'https://example.com/',
		'_ds_gallery'         => (string) $image_a,
		'_ds_featured'        => '1',
		'_ds_project_type'    => 'personal',
		'_ds_period_start'    => '2025-01-06',
		'_ds_case_problem'    => 'Manual reports took hours.',
	);

	wp_set_current_user( $admin );
	$_POST = $valid_post + array( 'devstudio_project_details_nonce' => wp_create_nonce( 'devstudio_project_details' ) );
	devstudio_save_project_meta( $saved );
	ds_assert_same( 'Full-stack development', get_post_meta( $saved, '_ds_project_role', true ), 'admin with a valid nonce saves the role' );
	ds_assert_same( 'https://github.com/example/repo', get_post_meta( $saved, '_ds_github_url', true ), 'admin saves the GitHub URL' );
	ds_assert_same( '1', get_post_meta( $saved, '_ds_featured', true ), 'admin saves the featured flag' );
	ds_assert_same( 'personal', get_post_meta( $saved, '_ds_project_type', true ), 'admin saves the project type' );
	ds_assert_same( '0', get_post_meta( $saved, '_ds_is_demo', true ), 'personal type clears the legacy demo flag' );
	ds_assert_same( 'Manual reports took hours.', get_post_meta( $saved, '_ds_case_problem', true ), 'admin saves the case study text' );

	// Invalid value: previous value kept, error reported.
	$_POST = array_merge( $valid_post, array( '_ds_github_url' => 'https://evil.example/repo' ) ) + array( 'devstudio_project_details_nonce' => wp_create_nonce( 'devstudio_project_details' ) );
	devstudio_save_project_meta( $saved );
	ds_assert_same( 'https://github.com/example/repo', get_post_meta( $saved, '_ds_github_url', true ), 'invalid GitHub URL keeps the previous value' );
	$errors = get_transient( devstudio_meta_errors_key( $saved ) );
	ds_assert( is_array( $errors ) && isset( $errors['GitHub repository URL'] ), 'invalid GitHub URL is reported to the editor' );
	delete_transient( devstudio_meta_errors_key( $saved ) );

	// Missing / wrong nonce.
	$_POST = array_merge( $valid_post, array( '_ds_client' => 'Changed without nonce' ) );
	devstudio_save_project_meta( $saved );
	ds_assert_same( 'Example Client', get_post_meta( $saved, '_ds_client', true ), 'save without a nonce is ignored' );

	$_POST = array_merge( $valid_post, array( '_ds_client' => 'Changed with bad nonce', 'devstudio_project_details_nonce' => 'bad' ) );
	devstudio_save_project_meta( $saved );
	ds_assert_same( 'Example Client', get_post_meta( $saved, '_ds_client', true ), 'save with an invalid nonce is ignored' );

	// Subscriber with a valid nonce of their own.
	wp_set_current_user( $subscriber );
	$_POST = array_merge( $valid_post, array( '_ds_client' => 'Changed by subscriber' ) ) + array( 'devstudio_project_details_nonce' => wp_create_nonce( 'devstudio_project_details' ) );
	devstudio_save_project_meta( $saved );
	ds_assert_same( 'Example Client', get_post_meta( $saved, '_ds_client', true ), 'user without edit_post capability cannot save' );
	ds_assert( ! current_user_can( 'edit_post_meta', $saved, '_ds_client' ), 'meta auth_callback denies a subscriber' );

	wp_set_current_user( 0 );
	$_POST = array();

	// -----------------------------------------------------------------
	ds_group( 'Migration from the first schema' );
	// -----------------------------------------------------------------
	$legacy = ds_make_project( array( 'post_title' => 'E2E legacy', 'post_status' => 'draft' ) );
	foreach ( array_keys( devstudio_project_fields() ) as $key ) {
		delete_post_meta( $legacy, $key );
	}
	update_post_meta( $legacy, '_ds_client', 'Legacy Client' );
	update_post_meta( $legacy, '_ds_year', 2023 );
	update_post_meta( $legacy, '_ds_project_url', 'https://legacy.example/' );
	update_post_meta( $legacy, '_ds_is_demo', 1 );

	$legacy_real = ds_make_project( array( 'post_title' => 'E2E legacy real', 'post_status' => 'draft' ) );
	foreach ( array_keys( devstudio_project_fields() ) as $key ) {
		delete_post_meta( $legacy_real, $key );
	}
	update_post_meta( $legacy_real, '_ds_is_demo', 0 );

	$schema = get_option( 'devstudio_project_schema' );
	update_option( 'devstudio_project_schema', 1 );
	devstudio_migrate_projects();

	ds_assert_same( DEVSTUDIO_PROJECT_SCHEMA, (int) get_option( 'devstudio_project_schema' ), 'schema option is bumped to the current version' );
	ds_assert( metadata_exists( 'post', $legacy, '_ds_featured' ) && metadata_exists( 'post', $legacy, '_ds_completion_date' ), 'legacy project receives the new meta rows' );
	ds_assert_same( 'Legacy Client', get_post_meta( $legacy, '_ds_client', true ), 'existing client is preserved' );
	ds_assert_same( 'https://legacy.example/', devstudio_get_project( $legacy )['demo_url'], 'old "Project URL" is shown as the live demo URL' );
	ds_assert_same( '2023', devstudio_get_project_completion_label( $legacy ), 'legacy year is used as completion label' );
	ds_assert_same( '1', get_post_meta( $legacy, '_ds_is_demo', true ), 'existing demo flag is preserved' );
	ds_assert_same( 'demo', get_post_meta( $legacy, '_ds_project_type', true ), 'legacy demo project becomes type "demo"' );
	ds_assert_same( 'personal', get_post_meta( $legacy_real, '_ds_project_type', true ), 'legacy non-demo project becomes type "personal"' );
	update_option( 'devstudio_project_schema', $schema ? $schema : DEVSTUDIO_PROJECT_SCHEMA );

	// -----------------------------------------------------------------
	ds_group( 'Ordering: featured first, then completion date, then publish date' );
	// -----------------------------------------------------------------
	$term = wp_insert_term( 'E2E Ordering', 'ds_project_category' );
	$fixtures['terms'][] = array( $term['term_id'], 'ds_project_category' );

	$order = array(
		'b_old_featured'   => array( '2024-01-10', 1, '2020-01-01 10:00:00' ),
		'd_recent_plain'   => array( '2025-06-01', 0, '2020-01-02 10:00:00' ),
		'a_new_featured'   => array( '2025-01-10', 1, '2020-01-03 10:00:00' ),
		'f_undated_old'    => array( '', 0, '2020-01-04 10:00:00' ),
		'c_featured_nodate' => array( '', 1, '2020-01-05 10:00:00' ),
		'e_old_plain'      => array( '2023-05-01', 0, '2020-01-06 10:00:00' ),
		'g_undated_new'    => array( '', 0, '2020-01-07 10:00:00' ),
	);
	$ids = array();
	foreach ( $order as $name => $data ) {
		$ids[ $name ] = ds_make_project(
			array(
				'post_title' => 'E2E order ' . $name,
				'post_date'  => $data[2],
			),
			array(
				'_ds_completion_date' => $data[0],
				'_ds_featured'        => $data[1],
			)
		);
		wp_set_object_terms( $ids[ $name ], array( $term['term_id'] ), 'ds_project_category' );
	}

	$query  = devstudio_get_projects_query(
		array(
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'tax_query'      => array( array( 'taxonomy' => 'ds_project_category', 'terms' => $term['term_id'] ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);
	$actual = array_map( static fn( $id ) => array_search( $id, $ids, true ), $query->posts );
	ds_assert_same(
		array( 'a_new_featured', 'b_old_featured', 'c_featured_nodate', 'd_recent_plain', 'e_old_plain', 'g_undated_new', 'f_undated_old' ),
		$actual,
		'projects are ordered predictably'
	);

	$real = ds_make_project( array( 'post_title' => 'E2E real' ), array( '_ds_project_type' => 'personal' ) );
	$only_real = devstudio_get_projects_query( array( 'project_type' => 'personal', 'posts_per_page' => -1, 'fields' => 'ids' ) )->posts;
	$only_demo = devstudio_get_projects_query( array( 'project_type' => 'demo', 'posts_per_page' => -1, 'fields' => 'ids' ) )->posts;
	ds_assert( in_array( $real, $only_real, true ) && ! in_array( $ids['a_new_featured'], $only_real, true ), 'personal query returns only personal projects' );
	ds_assert( ! in_array( $real, $only_demo, true ) && in_array( $ids['a_new_featured'], $only_demo, true ), 'demo query never returns personal projects' );

	$draft = ds_make_project( array( 'post_title' => 'E2E draft', 'post_status' => 'draft' ), array( '_ds_featured' => 1 ) );
	ds_assert( ! in_array( $draft, devstudio_get_projects_query( array( 'posts_per_page' => -1, 'fields' => 'ids' ) )->posts, true ), 'drafts are never listed' );

	$related = devstudio_get_related_projects( $ids['a_new_featured'], 3 );
	ds_assert( 3 === count( $related->posts ) && ! in_array( $ids['a_new_featured'], wp_list_pluck( $related->posts, 'ID' ), true ), 'related projects exclude the current project' );

	// -----------------------------------------------------------------
	ds_group( 'Rendering with missing optional fields' );
	// -----------------------------------------------------------------
	$minimal = ds_make_project( array( 'post_title' => 'E2E minimal' ) );
	$data    = devstudio_get_project( $minimal );
	ds_assert(
		'' === $data['github_url'] && '' === $data['demo_url'] && array() === $data['gallery'] && array() === $data['technologies'] && array() === $data['categories'] && '' === $data['completed_label'],
		'missing optional fields are normalized to empty values'
	);

	$GLOBALS['post'] = get_post( $minimal ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	setup_postdata( $GLOBALS['post'] );
	ob_start();
	get_template_part( 'template-parts/components/project-card' );
	$card = ob_get_clean();
	wp_reset_postdata();
	ds_assert( false !== strpos( $card, 'E2E minimal' ) && false === strpos( $card, 'tech-list' ) && false !== strpos( $card, 'media-placeholder' ), 'card renders title and placeholder, without an empty technology list' );

	ob_start();
	get_template_part( 'template-parts/sections/portfolio-listing', null, array( 'query' => new WP_Query( array( 'post_type' => 'ds_project', 'post__in' => array( 0 ) ) ) ) );
	$empty = ob_get_clean();
	ds_assert( false !== strpos( $empty, 'empty-state' ) && false !== strpos( $empty, 'Projects will be published soon.' ), 'empty portfolio shows the empty state' );

	// -----------------------------------------------------------------
	ds_group( 'Deletion' );
	// -----------------------------------------------------------------
	$doomed = ds_make_project( array( 'post_title' => 'E2E doomed' ), array( '_ds_client' => 'Gone' ) );
	wp_trash_post( $doomed );
	ds_assert_same( 'trash', get_post_status( $doomed ), 'project can be moved to the trash' );
	wp_delete_post( $doomed, true );
	ds_assert( null === get_post( $doomed ) && ! metadata_exists( 'post', $doomed, '_ds_client' ), 'permanent deletion removes the post and its meta' );
} finally {
	foreach ( $fixtures['posts'] as $id ) {
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}
	foreach ( $fixtures['terms'] as $term ) {
		wp_delete_term( $term[0], $term[1] );
	}
	if ( $fixtures['users'] ) {
		require_once ABSPATH . 'wp-admin/includes/user.php';
		foreach ( $fixtures['users'] as $user_id ) {
			wp_delete_user( $user_id );
		}
	}
}

ds_finish();
