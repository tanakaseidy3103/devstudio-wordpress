<?php
/**
 * Theme setup: supports, menus and image sizes.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 *
 * Runs on after_setup_theme so child themes and plugins can override it.
 */
function devstudio_setup() {
	load_theme_textdomain( 'devstudio', DEVSTUDIO_DIR . '/languages' );

	// Let WordPress manage the <title> tag.
	add_theme_support( 'title-tag' );

	// Featured images for posts, projects and testimonials.
	add_theme_support( 'post-thumbnails' );

	// Semantic HTML5 markup for core output.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// Logo uploadable in Appearance → Customize → Site Identity.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 40,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'devstudio' ),
			'footer'  => __( 'Footer Menu', 'devstudio' ),
		)
	);

	// 16:10 card images, matching the Figma Thumbnail component.
	add_image_size( 'devstudio-card', 800, 500, true );
	add_image_size( 'devstudio-hero', 1600, 1000, true );
}
add_action( 'after_setup_theme', 'devstudio_setup' );

/**
 * Content width used by oEmbeds and core blocks.
 */
function devstudio_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'devstudio_content_width', 760 );
}
add_action( 'after_setup_theme', 'devstudio_content_width', 0 );

/**
 * Flush rewrite rules once when the theme is activated,
 * so the CPT permalinks (e.g. /projects/...) work immediately.
 */
function devstudio_flush_rewrites() {
	devstudio_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'devstudio_flush_rewrites' );
