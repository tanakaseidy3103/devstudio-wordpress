<?php
/**
 * Projects custom post type (portfolio) and its category taxonomy.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta fields shown in the "Project details" box.
 *
 * @return array
 */
function devstudio_project_fields() {
	return array(
		'_ds_client'      => array(
			'label' => __( 'Client', 'devstudio' ),
			'type'  => 'text',
		),
		'_ds_year'        => array(
			'label' => __( 'Year', 'devstudio' ),
			'type'  => 'year',
		),
		'_ds_project_url' => array(
			'label' => __( 'Project URL', 'devstudio' ),
			'type'  => 'url',
		),
		'_ds_is_demo'     => array(
			'label'       => __( 'Demo content', 'devstudio' ),
			'type'        => 'checkbox',
			'default'     => 1,
			'description' => __( 'Fictional project — shows a "Demo project" badge on the site.', 'devstudio' ),
		),
	);
}

/**
 * Register the ds_project post type and the ds_project_category taxonomy.
 */
function devstudio_register_project_post_type() {
	register_post_type(
		'ds_project',
		array(
			'labels'        => array(
				'name'               => __( 'Projects', 'devstudio' ),
				'singular_name'      => __( 'Project', 'devstudio' ),
				'add_new_item'       => __( 'Add New Project', 'devstudio' ),
				'edit_item'          => __( 'Edit Project', 'devstudio' ),
				'new_item'           => __( 'New Project', 'devstudio' ),
				'view_item'          => __( 'View Project', 'devstudio' ),
				'search_items'       => __( 'Search Projects', 'devstudio' ),
				'not_found'          => __( 'No projects found.', 'devstudio' ),
				'not_found_in_trash' => __( 'No projects found in Trash.', 'devstudio' ),
				'all_items'          => __( 'All Projects', 'devstudio' ),
				'menu_name'          => __( 'Projects', 'devstudio' ),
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

	devstudio_register_meta_fields( 'ds_project', devstudio_project_fields() );
}

/**
 * Add the "Project details" meta box.
 */
function devstudio_project_meta_box() {
	add_meta_box(
		'devstudio-project-details',
		__( 'Project details', 'devstudio' ),
		static function ( $post ) {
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
}
add_action( 'save_post_ds_project', 'devstudio_save_project_meta' );
