<?php
/**
 * Portfolio projects: ds_project post type, its taxonomies and admin UI.
 *
 * Native fields used:
 *   Title, Editor (full description), Excerpt (short description),
 *   Featured image, ds_project_category (public, hierarchical),
 *   ds_project_technology (admin-only tags).
 *
 * Custom fields are listed in devstudio_project_fields(). Meta keys of
 * the first version (_ds_client, _ds_project_url, _ds_is_demo) are kept
 * unchanged for backward compatibility; _ds_year is still read as a
 * fallback when no completion date is set.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Project status options.
 *
 * @return array<string,string> value => label.
 */
function devstudio_project_statuses() {
	return array(
		'completed'   => __( 'Completed', 'devstudio' ),
		'in_progress' => __( 'In progress', 'devstudio' ),
		'maintained'  => __( 'Live & maintained', 'devstudio' ),
		'concept'     => __( 'Concept', 'devstudio' ),
	);
}

/**
 * Project types. Personal projects are real work by the site author;
 * demo projects are fictional agency case studies. The two are always
 * listed separately and labelled on the site.
 *
 * @return array<string,string> value => label.
 */
function devstudio_project_types() {
	return array(
		'demo'     => __( 'Demo project (fictional)', 'devstudio' ),
		'personal' => __( 'Personal project (real)', 'devstudio' ),
	);
}

/**
 * Meta fields shown in the "Project details" box.
 *
 * @return array
 */
function devstudio_project_fields() {
	return array(
		// Default "demo": a project is never presented as real work by accident.
		'_ds_project_type'    => array(
			'label'       => __( 'Project type', 'devstudio' ),
			'type'        => 'select',
			'options'     => devstudio_project_types(),
			'default'     => 'demo',
			'description' => __( 'Personal projects are listed under "Personal projects"; demo projects show a "Demo project" badge.', 'devstudio' ),
		),
		'_ds_project_role'    => array(
			'label'       => __( 'Project role', 'devstudio' ),
			'type'        => 'text',
			'description' => __( 'Your responsibility, e.g. "Full-stack development, UI design".', 'devstudio' ),
		),
		'_ds_client'          => array(
			'label' => __( 'Client', 'devstudio' ),
			'type'  => 'text',
		),
		'_ds_status'          => array(
			'label'   => __( 'Project status', 'devstudio' ),
			'type'    => 'select',
			'options' => devstudio_project_statuses(),
			'default' => 'completed',
		),
		'_ds_period_start'    => array(
			'label'       => __( 'Start date', 'devstudio' ),
			'type'        => 'date',
			'description' => __( 'Optional. Shown with the completion date as the project period.', 'devstudio' ),
		),
		'_ds_completion_date' => array(
			'label'       => __( 'Completion date', 'devstudio' ),
			'type'        => 'date',
			'description' => __( 'Used for ordering. Leave empty for ongoing projects.', 'devstudio' ),
		),
		'_ds_github_url'      => array(
			'label' => __( 'GitHub repository URL', 'devstudio' ),
			'type'  => 'url',
			'hosts' => array( 'github.com' ),
		),
		'_ds_project_url'     => array(
			'label' => __( 'Live demo URL', 'devstudio' ),
			'type'  => 'url',
		),
		'_ds_gallery'         => array(
			'label'       => __( 'Screenshots', 'devstudio' ),
			'type'        => 'gallery',
			'description' => __( 'Additional images shown in the project gallery. Set the alt text of each image in the Media Library.', 'devstudio' ),
		),
		'_ds_featured'        => array(
			'label'       => __( 'Featured project', 'devstudio' ),
			'type'        => 'checkbox',
			'default'     => 0,
			'description' => __( 'Featured projects are listed first and appear on the home page.', 'devstudio' ),
		),
		// Case study: plain text, one section each on the project page.
		'_ds_case_problem'    => array(
			'label' => __( 'Problem and objective', 'devstudio' ),
			'type'  => 'textarea',
		),
		'_ds_case_solution'   => array(
			'label' => __( 'Architecture and implementation', 'devstudio' ),
			'type'  => 'textarea',
		),
		'_ds_case_contribution' => array(
			'label' => __( 'My contribution', 'devstudio' ),
			'type'  => 'textarea',
		),
		'_ds_case_challenges' => array(
			'label' => __( 'Challenges and solutions', 'devstudio' ),
			'type'  => 'textarea',
		),
	);
}

/**
 * Keep the legacy _ds_is_demo flag in sync with the project type, so code
 * and data from the first version keep working.
 *
 * @param int $post_id Post ID.
 */
function devstudio_sync_project_demo_flag( $post_id ) {
	$type = get_post_meta( $post_id, '_ds_project_type', true );

	if ( $type ) {
		update_post_meta( $post_id, '_ds_is_demo', 'demo' === $type ? 1 : 0 );
	}
}

/**
 * Register the ds_project post type and its taxonomies.
 */
function devstudio_register_project_post_type() {
	register_post_type(
		'ds_project',
		array(
			'labels'        => array(
				'name'                  => __( 'Portfolio Projects', 'devstudio' ),
				'singular_name'         => __( 'Portfolio Project', 'devstudio' ),
				'add_new'               => __( 'Add Project', 'devstudio' ),
				'add_new_item'          => __( 'Add New Project', 'devstudio' ),
				'edit_item'             => __( 'Edit Project', 'devstudio' ),
				'new_item'              => __( 'New Project', 'devstudio' ),
				'view_item'             => __( 'View Project', 'devstudio' ),
				'view_items'            => __( 'View Projects', 'devstudio' ),
				'search_items'          => __( 'Search Projects', 'devstudio' ),
				'not_found'             => __( 'No projects found.', 'devstudio' ),
				'not_found_in_trash'    => __( 'No projects found in Trash.', 'devstudio' ),
				'all_items'             => __( 'All Projects', 'devstudio' ),
				'archives'              => __( 'Project Archives', 'devstudio' ),
				'featured_image'        => __( 'Cover image', 'devstudio' ),
				'set_featured_image'    => __( 'Set cover image', 'devstudio' ),
				'remove_featured_image' => __( 'Remove cover image', 'devstudio' ),
				'use_featured_image'    => __( 'Use as cover image', 'devstudio' ),
				'menu_name'             => __( 'Portfolio', 'devstudio' ),
			),
			'public'        => true,
			'has_archive'   => 'projects',
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_position' => 20,
			'menu_icon'     => 'dashicons-portfolio',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'ds_project_category',
		'ds_project',
		array(
			'labels'            => array(
				'name'          => __( 'Project Categories', 'devstudio' ),
				'singular_name' => __( 'Project Category', 'devstudio' ),
				'all_items'     => __( 'All Categories', 'devstudio' ),
				'edit_item'     => __( 'Edit Category', 'devstudio' ),
				'add_new_item'  => __( 'Add New Category', 'devstudio' ),
				'menu_name'     => __( 'Categories', 'devstudio' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'project-category',
				'with_front' => false,
			),
		)
	);

	// Technologies are descriptive tags, not navigation: no public archive
	// pages, so they never create thin duplicate listings for search engines.
	register_taxonomy(
		'ds_project_technology',
		'ds_project',
		array(
			'labels'             => array(
				'name'                       => __( 'Technologies', 'devstudio' ),
				'singular_name'              => __( 'Technology', 'devstudio' ),
				'all_items'                  => __( 'All Technologies', 'devstudio' ),
				'edit_item'                  => __( 'Edit Technology', 'devstudio' ),
				'add_new_item'               => __( 'Add New Technology', 'devstudio' ),
				'separate_items_with_commas' => __( 'Separate technologies with commas', 'devstudio' ),
				'choose_from_most_used'      => __( 'Choose from the most used technologies', 'devstudio' ),
				'menu_name'                  => __( 'Technologies', 'devstudio' ),
			),
			'hierarchical'       => false,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'show_admin_column'  => true,
			'show_tagcloud'      => false,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);

	devstudio_register_meta_fields( 'ds_project', devstudio_project_fields() );

	// Legacy fields of the first version: no longer edited in the box.
	// _ds_year is still read as a fallback; _ds_is_demo mirrors the type.
	devstudio_register_meta_fields(
		'ds_project',
		array(
			'_ds_year'    => array(
				'label' => __( 'Year', 'devstudio' ),
				'type'  => 'year',
			),
			'_ds_is_demo' => array(
				'label'   => __( 'Demo content', 'devstudio' ),
				'type'    => 'checkbox',
				'default' => 1,
			),
		)
	);
}

/**
 * Add the "Project details" meta box.
 */
function devstudio_project_meta_box() {
	add_meta_box(
		'devstudio-project-details',
		__( 'Project details', 'devstudio' ),
		static function ( $post ) {
			echo '<p>' . esc_html__( 'The short description is the Excerpt; technologies and the category are set in the sidebar.', 'devstudio' ) . '</p>';
			devstudio_render_meta_fields( $post, devstudio_project_fields(), 'devstudio_project_details' );
		},
		'ds_project',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devstudio_project_meta_box' );

/**
 * Save the project meta box.
 *
 * @param int $post_id Post ID.
 */
function devstudio_save_project_meta( $post_id ) {
	devstudio_save_meta_fields( $post_id, devstudio_project_fields(), 'devstudio_project_details' );
	devstudio_sync_project_demo_flag( $post_id );
}
add_action( 'save_post_ds_project', 'devstudio_save_project_meta' );

/**
 * Store default rows for projects created without the meta box
 * (REST API, importers, wp_insert_post()), so ordering queries see them.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function devstudio_project_meta_defaults( $post_id, $post ) {
	if ( 'ds_project' !== $post->post_type || wp_is_post_revision( $post_id ) ) {
		return;
	}

	devstudio_ensure_meta_defaults( $post_id, devstudio_project_fields() );
	devstudio_sync_project_demo_flag( $post_id );
}
add_action( 'wp_after_insert_post', 'devstudio_project_meta_defaults', 10, 2 );

/**
 * Load the media frame and gallery script on the project edit screen.
 *
 * @param string $hook_suffix Current admin page.
 */
function devstudio_project_admin_assets( $hook_suffix ) {
	$screen = get_current_screen();

	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'ds_project' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'devstudio-project-gallery',
		DEVSTUDIO_URI . '/assets/js/admin/project-gallery.js',
		array( 'jquery', 'media-editor' ),
		devstudio_asset_version( 'assets/js/admin/project-gallery.js' ),
		true
	);
	wp_localize_script(
		'devstudio-project-gallery',
		'devstudioGallery',
		array(
			'title'  => __( 'Project screenshots', 'devstudio' ),
			'button' => __( 'Use these images', 'devstudio' ),
		)
	);
	wp_add_inline_style(
		'wp-admin',
		'.devstudio-gallery__list{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 8px}.devstudio-gallery__list li{margin:0}.devstudio-gallery__list img{display:block;width:80px;height:80px;object-fit:cover;border-radius:4px}'
	);
}
add_action( 'admin_enqueue_scripts', 'devstudio_project_admin_assets' );

/**
 * Admin list columns: featured, status and completion date.
 *
 * @param string[] $columns Columns.
 * @return string[]
 */
function devstudio_project_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;

		if ( 'title' === $key ) {
			$new['ds_type']      = __( 'Type', 'devstudio' );
			$new['ds_featured']  = __( 'Featured', 'devstudio' );
			$new['ds_status']    = __( 'Status', 'devstudio' );
			$new['ds_completed'] = _x( 'Completed', 'completion date label', 'devstudio' );
		}
	}

	return $new;
}
add_filter( 'manage_ds_project_posts_columns', 'devstudio_project_columns' );

/**
 * Admin list column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function devstudio_project_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'ds_featured':
			echo get_post_meta( $post_id, '_ds_featured', true )
				? '<span class="dashicons dashicons-star-filled" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Featured', 'devstudio' ) . '</span>'
				: '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'Not featured', 'devstudio' ) . '</span>';
			break;

		case 'ds_type':
			$types = devstudio_project_types();
			echo esc_html( $types[ get_post_meta( $post_id, '_ds_project_type', true ) ] ?? '—' );
			break;

		case 'ds_status':
			$statuses = devstudio_project_statuses();
			$status   = get_post_meta( $post_id, '_ds_status', true );
			echo esc_html( $statuses[ $status ] ?? '—' );
			break;

		case 'ds_completed':
			echo esc_html( devstudio_get_project_completion_label( $post_id ) ?: '—' );
			break;
	}
}
add_action( 'manage_ds_project_posts_custom_column', 'devstudio_project_column_content', 10, 2 );
