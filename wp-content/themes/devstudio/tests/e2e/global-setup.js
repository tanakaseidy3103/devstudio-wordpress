/**
 * Create fixtures through the PHP CLI and log in the temporary admin.
 */
const { execFileSync } = require('node:child_process');
const path = require('node:path');
const { chromium } = require('@playwright/test');

const PHP = process.env.PHP_BIN || 'php';
const FIXTURES = path.join(__dirname, 'fixtures.php');
const STATE = path.join(__dirname, '.auth', 'admin.json');

module.exports = async (config) => {
	const output = execFileSync(PHP, [FIXTURES, 'create'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] });
	const data = JSON.parse(output.slice(output.indexOf('{')));

	process.env.E2E_FULL_ID = String(data.fullId);
	process.env.E2E_ADMIN_STATE = STATE;

	const { baseURL } = config.projects[0].use;
	const browser = await chromium.launch();
	const page = await browser.newPage();
	await page.goto(new URL('wp-login.php', baseURL).href);
	await page.fill('#user_login', data.user);
	await page.fill('#user_pass', data.password);
	await page.click('#wp-submit');
	await page.waitForURL(/wp-admin/);
	await page.context().storageState({ path: STATE });
	await browser.close();
};
