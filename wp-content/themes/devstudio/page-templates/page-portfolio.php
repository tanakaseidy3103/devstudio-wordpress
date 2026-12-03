<?php
/**
 * Template Name: Portfolio
 *
 * Canonical project listing. The page title and excerpt are editable in
 * the page editor; the projects come from a custom WP_Query because a
 * static page's main query is the page itself.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/sections/portfolio-listing',
		null,
		array(
			'query' => devstudio_get_projects_query(
				array(
					'project_type' => 'demo',
					'paged'        => max( 1, absint( get_query_var( 'paged' ) ) ),
				)
			),
			'title' => get_the_title(),
			'lead'  => has_excerpt() ? get_the_excerpt() : __( 'Real personal projects first, followed by fictional agency case studies — clearly separated and labelled.', 'devstudio' ),
		)
	);
endwhile;

get_footer();
