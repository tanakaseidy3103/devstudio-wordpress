// @ts-check
/**
 * Playwright E2E configuration.
 *
 * Runs against a local WordPress install (WP_BASE_URL, default
 * http://localhost/devstudio). Fixtures are created and removed by
 * tests/e2e/global-setup.js through the PHP CLI.
 */
const { defineConfig, devices } = require('@playwright/test');

module.exports = defineConfig({
	testDir: './tests/e2e',
	fullyParallel: false,
	workers: 1,
	retries: 0,
	reporter: [['list']],
	globalSetup: require.resolve('./tests/e2e/global-setup.js'),
	globalTeardown: require.resolve('./tests/e2e/global-teardown.js'),
	use: {
		// Trailing slash + relative paths in tests, so a sub-folder install works.
		baseURL: (process.env.WP_BASE_URL || 'http://localhost/devstudio').replace(/\/?$/, '/'),
		trace: 'retain-on-failure',
	},
	// Admin tests create and delete content, so they run after the
	// front-end tests that assert on the fixture listing.
	projects: [
		{
			name: 'frontend',
			testIgnore: /admin\.spec\.js/,
			use: { ...devices['Desktop Chrome'], viewport: { width: 1440, height: 900 } },
		},
		{
			name: 'admin',
			testMatch: /admin\.spec\.js/,
			dependencies: ['frontend'],
			use: { ...devices['Desktop Chrome'], viewport: { width: 1440, height: 900 } },
		},
	],
	outputDir: './tests/e2e/.results',
});
