<?php
/**
 * Testimonials custom post type.
 *
 * Title = author name, editor = quote. Testimonials have no public URL:
 * they are only displayed inside sections (Home, Services).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta fields shown in the "Testimonial details" box.
 *
 * @return array
 */
function devstudio_testimonial_fields() {
	return array(
		'_ds_role'    => array(
			'label' => __( 'Role and company', 'devstudio' ),
			'type'  => 'text',
		),
		'_ds_is_demo' => array(
			'label'       => __( 'Demo content', 'devstudio' ),
			'type'        => 'checkbox',
			'default'     => 1,
			'description' => __( 'Fictional testimonial — shows a "Demo testimonial" badge on the site.', 'devstudio' ),
		),
	);
}

/**
 * Register the ds_testimonial post type.
 */
function devstudio_register_testimonial_post_type() {
	register_post_type(
		'ds_testimonial',
		array(
			'labels'              => array(
				'name'               => __( 'Testimonials', 'devstudio' ),
				'singular_name'      => __( 'Testimonial', 'devstudio' ),
				'add_new_item'       => __( 'Add New Testimonial', 'devstudio' ),
				'edit_item'          => __( 'Edit Testimonial', 'devstudio' ),
				'new_item'           => __( 'New Testimonial', 'devstudio' ),
				'search_items'       => __( 'Search Testimonials', 'devstudio' ),
				'not_found'          => __( 'No testimonials found.', 'devstudio' ),
				'not_found_in_trash' => __( 'No testimonials found in Trash.', 'devstudio' ),
				'all_items'          => __( 'All Testimonials', 'devstudio' ),
				'menu_name'          => __( 'Testimonials', 'devstudio' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-format-quote',
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
		)
	);

	devstudio_register_meta_fields( 'ds_testimonial', devstudio_testimonial_fields() );
}

/**
 * Add the "Testimonial details" meta box.
 */
function devstudio_testimonial_meta_box() {
	add_meta_box(
		'devstudio-testimonial-details',
		__( 'Testimonial details', 'devstudio' ),
		static function ( $post ) {
			devstudio_render_meta_fields( $post, devstudio_testimonial_fields(), 'devstudio_testimonial_details' );
		},
		'ds_testimonial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devstudio_testimonial_meta_box' );

/**
 * Save the testimonial meta box.
 *
 * @param int $post_id Post ID.
 */
function devstudio_save_testimonial_meta( $post_id ) {
	devstudio_save_meta_fields( $post_id, devstudio_testimonial_fields(), 'devstudio_testimonial_details' );
}
add_action( 'save_post_ds_testimonial', 'devstudio_save_testimonial_meta' );
