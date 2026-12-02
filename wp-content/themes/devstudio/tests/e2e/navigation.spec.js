// @ts-check
/**
 * Header: scroll state, current page, accessible mobile menu.
 */
const { test, expect } = require('@playwright/test');

test.describe('Desktop header', () => {
	test('marks the current page and turns opaque after scrolling', async ({ page }) => {
		await page.goto('services/');
		const header = page.locator('[data-site-header]');
		await expect(page.locator('#site-nav a[aria-current="page"]')).toHaveText('サービス');
		await expect(page.locator('[data-nav-toggle]')).toBeHidden();

		await expect(header).not.toHaveClass(/is-scrolled/);
		await page.mouse.wheel(0, 400);
		await expect(header).toHaveClass(/is-scrolled/);
	});
});

test.describe('Mobile menu', () => {
	test.use({ viewport: { width: 390, height: 844 } });

	test('opens full screen, traps focus, makes the page inert and closes with Escape', async ({ page }) => {
		await page.goto('');
		const toggle = page.locator('[data-nav-toggle]');
		const nav = page.locator('#site-nav');

		await expect(nav).toBeHidden();
		await toggle.click();
		await expect(toggle).toHaveAttribute('aria-expanded', 'true');
		await expect(nav).toBeVisible();

		// Panel covers the viewport (not just the header bar).
		const box = await nav.boundingBox();
		expect(box?.height).toBeGreaterThanOrEqual(844 - 1);

		// Focus moves into the menu; the rest of the page is inert.
		await expect(nav.locator('a').first()).toBeFocused();
		expect(await page.locator('#main').evaluate((el) => el.closest('[inert]') !== null)).toBe(true);

		// Shift+Tab from the toggle wraps to the last item (the CTA).
		await toggle.focus();
		await page.keyboard.press('Shift+Tab');
		await expect(nav.locator('.site-nav__cta')).toBeFocused();
		await page.keyboard.press('Tab');
		await expect(toggle).toBeFocused();

		await page.keyboard.press('Escape');
		await expect(nav).toBeHidden();
		await expect(toggle).toHaveAttribute('aria-expanded', 'false');
		await expect(toggle).toBeFocused();
		expect(await page.locator('#main').evaluate((el) => el.closest('[inert]') !== null)).toBe(false);
	});

	test('closes after choosing a link', async ({ page }) => {
		await page.goto('');
		await page.locator('[data-nav-toggle]').click();
		await page.locator('#site-nav a', { hasText: '実績' }).click();
		await expect(page).toHaveURL(/\/portfolio\/$/);
		await expect(page.locator('#site-nav')).toBeHidden();
	});
});
