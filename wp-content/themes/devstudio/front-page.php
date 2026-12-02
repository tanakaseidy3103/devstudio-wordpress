<?php
/**
 * Home page.
 *
 * The page is a list of sections; each section is a template part
 * so it can be reused on other pages and replaced independently
 * when the final Figma design is implemented.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_sections = array(
	'home-introduction',
	'studio-profile',
	'service-overview',
	'project-showcase',
	'workflow-steps',
	'testimonials',
	'contact-invitation',
);

foreach ( $devstudio_sections as $devstudio_section ) {
	get_template_part( 'template-parts/sections/' . $devstudio_section );
}

get_footer();
