<?php
/**
 * Front-end assets.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Asset version: file modification time during development,
 * theme version as a fallback. Busts the browser cache on every build.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function devstudio_asset_version( $relative_path ) {
	$file = DEVSTUDIO_DIR . '/' . ltrim( $relative_path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : DEVSTUDIO_VERSION;
}

/**
 * Enqueue the compiled stylesheet and the JavaScript entry module.
 */
function devstudio_enqueue_assets() {
	wp_enqueue_style(
		'devstudio-main',
		DEVSTUDIO_URI . '/assets/css/main.css',
		array(),
		devstudio_asset_version( 'assets/css/main.css' )
	);

	// Native ES module (WordPress 6.5+): no bundler needed, deferred by default.
	wp_enqueue_script_module(
		'devstudio-main',
		DEVSTUDIO_URI . '/assets/js/main.js',
		array(),
		devstudio_asset_version( 'assets/js/main.js' )
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devstudio_enqueue_assets' );
