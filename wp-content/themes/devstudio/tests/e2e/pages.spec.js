// @ts-check
/**
 * Every main page at mobile, tablet and desktop widths: HTTP status,
 * Japanese document language, one h1, no horizontal overflow, no
 * JavaScript errors — plus an axe-core accessibility scan (WCAG 2.x A/AA).
 *
 * Runs against the fixtures created by global-setup (other projects are
 * temporarily unpublished), so it does not depend on the site content.
 */
const { test, expect } = require('@playwright/test');
const { AxeBuilder } = require('@axe-core/playwright');

const PAGES = [
	{ name: 'home', path: '' },
	{ name: 'about', path: 'about/' },
	{ name: 'services', path: 'services/' },
	{ name: 'portfolio', path: 'portfolio/' },
	{ name: 'project', path: 'projects/e2e-real-project/' },
	{ name: 'blog', path: 'blog/' },
	{ name: 'contact', path: 'contact/' },
	{ name: '404', path: 'this-page-does-not-exist/', status: 404 },
];

const VIEWPORTS = [
	{ name: 'mobile', width: 390, height: 844 },
	{ name: 'tablet', width: 768, height: 1024 },
	{ name: 'desktop', width: 1440, height: 900 },
];

for (const viewport of VIEWPORTS) {
	test.describe(`${viewport.name} (${viewport.width}px)`, () => {
		test.use({ viewport });

		for (const item of PAGES) {
			test(`${item.name} renders correctly`, async ({ page }) => {
				const errors = [];
				page.on('pageerror', (error) => errors.push(error.message));
				page.on('response', (response) => {
					if (response.status() >= 400 && response.request().resourceType() !== 'document' && !response.url().endsWith('/favicon.ico')) {
						errors.push(`${response.status()} ${response.url()}`);
					}
				});

				const response = await page.goto(item.path);
				expect(response?.status()).toBe(item.status ?? 200);

				await expect(page.locator('html')).toHaveAttribute('lang', 'ja');
				await expect(page.locator('h1')).toHaveCount(1);
				await expect(page).toHaveTitle(/DevStudio/);

				const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
				expect(overflow, 'horizontal overflow').toBeLessThanOrEqual(0);
				expect(errors).toEqual([]);
			});
		}
	});
}

test.describe('Accessibility (axe-core, desktop)', () => {
	for (const item of PAGES) {
		test(`${item.name} has no serious or critical violations`, async ({ page }) => {
			await page.goto(item.path);
			const results = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa']).analyze();
			const serious = results.violations
				.filter((violation) => ['serious', 'critical'].includes(violation.impact ?? ''))
				.map((violation) => `${violation.id}: ${violation.nodes.map((node) => node.target.join(' ')).slice(0, 3).join(' | ')}`);
			expect(serious).toEqual([]);
		});
	}
});
