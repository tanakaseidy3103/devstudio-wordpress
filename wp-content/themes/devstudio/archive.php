<?php
/**
 * Blog archives: categories, tags, authors and dates.
 * Projects use archive-ds_project.php and taxonomy-ds_project_category.php.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/sections/blog-listing',
	null,
	array(
		'title'        => get_the_archive_title(),
		'lead'         => wp_strip_all_tags( get_the_archive_description() ),
		'current_term' => is_category() ? (int) get_queried_object_id() : 0,
	)
);

get_footer();
