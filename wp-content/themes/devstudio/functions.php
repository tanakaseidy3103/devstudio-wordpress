<?php
/**
 * DevStudio theme bootstrap.
 *
 * This file is only the entry point: it defines theme constants and
 * loads the feature files from inc/. No logic should live here.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

define( 'DEVSTUDIO_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'DEVSTUDIO_DIR', get_template_directory() );
define( 'DEVSTUDIO_URI', get_template_directory_uri() );

$devstudio_includes = array(
	'inc/theme-setup.php',       // Theme supports, menus, image sizes.
	'inc/enqueue.php',           // Styles and scripts.
	'inc/helpers.php',           // Template helpers and static content.
	'inc/custom-post-types.php', // Loads inc/post-types/*.
	'inc/portfolio.php',         // Project ordering, URLs, data access, migration.
	'inc/contact-form.php',      // Contact Form 7 integration.
);

foreach ( $devstudio_includes as $devstudio_file ) {
	require_once DEVSTUDIO_DIR . '/' . $devstudio_file;
}

unset( $devstudio_includes, $devstudio_file );
