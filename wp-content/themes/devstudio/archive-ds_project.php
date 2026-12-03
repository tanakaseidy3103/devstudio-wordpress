<?php
/**
 * Projects archive (/projects/).
 *
 * Only rendered when no page uses the Portfolio template; otherwise
 * devstudio_redirect_project_archive() sends visitors to that page.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/sections/portfolio-listing',
	null,
	array(
		'query' => $GLOBALS['wp_query'],
		'title' => post_type_archive_title( '', false ),
	)
);

get_footer();
