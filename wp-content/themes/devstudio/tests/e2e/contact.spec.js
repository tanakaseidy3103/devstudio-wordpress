// @ts-check
/**
 * Contact form (Contact Form 7): server-side validation, accessible error
 * feedback and the honeypot spam check.
 *
 * A valid submission is intentionally not sent: it would e-mail the real
 * recipient. Validation errors and spam are rejected before any mail.
 */
const { test, expect } = require('@playwright/test');

test.beforeEach(async ({ page }) => {
	await page.goto('contact/');
	await expect(page.locator('.wpcf7-form')).toBeVisible();
});

test('submit stays disabled until consent is given', async ({ page }) => {
	const submit = page.getByRole('button', { name: '送信する' });
	await expect(submit).toBeDisabled();
	await page.locator('input[name="privacy-consent"]').check();
	await expect(submit).toBeEnabled();
});

test('required fields are validated on the server with accessible errors', async ({ page }) => {
	await page.locator('input[name="privacy-consent"]').check();
	await page.getByRole('button', { name: '送信する' }).click();

	await expect(page.locator('.wpcf7-form')).toHaveClass(/invalid/);
	for (const name of ['your-name', 'your-email', 'your-service', 'your-message']) {
		await expect(page.locator(`[name="${name}"]`)).toHaveAttribute('aria-invalid', 'true');
	}
	await expect(page.locator('.wpcf7-not-valid-tip').first()).toBeVisible();
	// Japanese messages from the CF7 language pack.
	await expect(page.locator('.wpcf7-response-output')).toContainText('入力');
	await expect(page.locator('[name="your-company"]')).toHaveAttribute('aria-invalid', 'false');
});

test('invalid e-mail and too-short message are rejected', async ({ page }) => {
	await page.locator('#cf-name').fill('テスト 太郎');
	await page.locator('#cf-email').fill('not-an-email');
	await page.locator('#cf-service').selectOption('その他');
	await page.locator('#cf-message').fill('短すぎる');
	await page.locator('input[name="privacy-consent"]').check();
	await page.getByRole('button', { name: '送信する' }).click();

	await expect(page.locator('#cf-email')).toHaveAttribute('aria-invalid', 'true');
	await expect(page.locator('#cf-message')).toHaveAttribute('aria-invalid', 'true');
	await expect(page.locator('#cf-name')).toHaveAttribute('aria-invalid', 'false');
});

test('honeypot submissions are rejected as spam', async ({ page }) => {
	const honeypot = page.locator('#cf-website');
	await expect(honeypot).not.toBeInViewport();
	await expect(honeypot).toHaveAttribute('tabindex', '-1');

	await page.locator('#cf-name').fill('Spam Bot');
	await page.locator('#cf-email').fill('bot@example.invalid');
	await page.locator('#cf-service').selectOption('その他');
	await page.locator('#cf-message').fill('This is an automated message with enough characters.');
	await honeypot.fill('https://spam.example');
	await page.locator('input[name="privacy-consent"]').check();
	await page.getByRole('button', { name: '送信する' }).click();

	await expect(page.locator('.wpcf7-form')).toHaveClass(/spam/);
});
