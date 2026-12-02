<?php
/**
 * Minimal integration-test harness.
 *
 * Loads the local WordPress install (WP_PATH env var, default: three
 * levels above the theme) and provides tiny assertion helpers. Tests
 * create their own fixtures and must delete them in a finally block.
 *
 * CLI only: the theme folder is web-accessible, so these files refuse
 * to run through a web server.
 *
 * @package DevStudio
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

$devstudio_wp_path = getenv( 'WP_PATH' ) ?: dirname( __DIR__, 5 );

// Logic tests assert on the English source strings, independent of the
// site language. Hooks can be registered before WordPress loads through
// the pre-initialized $wp_filter format (WP_Hook::build_preinitialized_hooks).
$GLOBALS['wp_filter']['locale'][10][] = array(
	'function'      => static fn() => 'en_US',
	'accepted_args' => 1,
);

define( 'WP_USE_THEMES', false );
require_once $devstudio_wp_path . '/wp-load.php';

if ( 'devstudio' !== get_template() ) {
	fwrite( STDERR, "The DevStudio theme must be active.\n" );
	exit( 1 );
}

$GLOBALS['devstudio_test_results'] = array(
	'passed' => 0,
	'failed' => array(),
);

/**
 * Record an assertion.
 *
 * @param bool   $condition Result.
 * @param string $message   Description.
 */
function ds_assert( $condition, $message ) {
	if ( $condition ) {
		++$GLOBALS['devstudio_test_results']['passed'];
		echo "  \033[32m✓\033[0m {$message}\n";
		return;
	}

	$GLOBALS['devstudio_test_results']['failed'][] = $message;
	echo "  \033[31m✗ {$message}\033[0m\n";
}

/**
 * Assert strict equality, printing both values on failure.
 *
 * @param mixed  $expected Expected value.
 * @param mixed  $actual   Actual value.
 * @param string $message  Description.
 */
function ds_assert_same( $expected, $actual, $message ) {
	$ok = $expected === $actual;
	ds_assert( $ok, $ok ? $message : $message . ' — expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) );
}

/**
 * Print a group heading.
 *
 * @param string $name Group name.
 */
function ds_group( $name ) {
	echo "\n{$name}\n";
}

/**
 * Print the summary and exit with a CI-friendly status code.
 */
function ds_finish() {
	$results = $GLOBALS['devstudio_test_results'];
	$failed  = count( $results['failed'] );

	echo "\n{$results['passed']} passed, {$failed} failed\n";
	exit( $failed ? 1 : 0 );
}
