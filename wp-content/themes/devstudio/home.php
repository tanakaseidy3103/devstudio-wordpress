<?php
/**
 * Blog listing (the "Posts page" set in Settings → Reading).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_posts_page = (int) get_option( 'page_for_posts' );

get_template_part(
	'template-parts/sections/blog-listing',
	null,
	array(
		'title' => $devstudio_posts_page ? get_the_title( $devstudio_posts_page ) : __( 'Blog', 'devstudio' ),
		'lead'  => $devstudio_posts_page ? get_the_excerpt( $devstudio_posts_page ) : '',
	)
);

get_footer();
