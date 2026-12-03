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

	// Native ES modules (WordPress 6.5+): no bundler. Each module is in the
	// import map with its own cache-busting version. "static" dependencies
	// are preloaded; "dynamic" ones download only when main.js imports them.
	$modules = array(
		'@devstudio/navigation'       => 'assets/js/modules/navigation.js',
		'@devstudio/portfolio-filter' => 'assets/js/modules/portfolio-filter.js',
	);

	foreach ( $modules as $id => $path ) {
		wp_register_script_module( $id, DEVSTUDIO_URI . '/' . $path, array(), devstudio_asset_version( $path ) );
	}

	wp_enqueue_script_module(
		'devstudio-main',
		DEVSTUDIO_URI . '/assets/js/main.js',
		array(
			'@devstudio/navigation',
			array(
				'id'     => '@devstudio/portfolio-filter',
				'import' => 'dynamic',
			),
		),
		devstudio_asset_version( 'assets/js/main.js' )
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devstudio_enqueue_assets' );

/**
 * Preload the two Latin font files used above the fold, so headings and
 * Latin text do not swap fonts late. Japanese text uses system fonts.
 */
function devstudio_preload_fonts() {
	foreach ( array( 'sora-latin-variable.woff2', 'inter-latin-variable.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "
",
			esc_url( DEVSTUDIO_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'devstudio_preload_fonts', 2 );
