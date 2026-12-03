<?php
/**
 * Project category archive (/project-category/{slug}/).
 *
 * Same listing as the Portfolio page with the category pre-selected,
 * so the category filter works as plain links without JavaScript.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_term = get_queried_object();

get_template_part(
	'template-parts/sections/portfolio-listing',
	null,
	array(
		'query'        => $GLOBALS['wp_query'],
		'title'        => single_term_title( '', false ),
		'lead'         => wp_strip_all_tags( term_description() ),
		'current_term' => $devstudio_term instanceof WP_Term ? $devstudio_term->term_id : 0,
	)
);

get_footer();
