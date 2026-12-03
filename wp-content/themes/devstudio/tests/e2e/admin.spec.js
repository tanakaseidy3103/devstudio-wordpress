// @ts-check
/**
 * Portfolio administration: create → publish → edit → validate →
 * trash → delete permanently, through the real WordPress admin UI
 * (block editor + "Project details" meta box).
 */
const { test, expect } = require('@playwright/test');

test.use({ storageState: process.env.E2E_ADMIN_STATE });

const TITLE = 'E2E Admin Project';

/**
 * Wait until the block editor has saved the post AND the legacy meta
 * box form (posted separately to post.php after the REST save).
 *
 * @param {import('@playwright/test').Page} page
 * @param {() => Promise<void>} action
 */
async function saveWithMetaBoxes(page, action) {
	const metaBoxSave = page.waitForResponse((response) => response.url().includes('meta-box-loader=1') && response.request().method() === 'POST');
	await action();
	const saved = await metaBoxSave;
	expect(saved.status()).toBeLessThan(400);
}

/**
 * WP 6.9 shows legacy meta boxes in a collapsible pane under the canvas.
 *
 * @param {import('@playwright/test').Page} page
 */
async function openMetaBoxes(page) {
	const toggle = page.getByRole('button', { name: 'Meta Boxes', exact: true });
	await toggle.waitFor();
	if ((await toggle.getAttribute('aria-expanded')) === 'false') {
		// The pane's resize handle overlaps the toggle, so use the keyboard.
		await toggle.focus();
		await page.keyboard.press('Enter');
		await expect(toggle).toHaveAttribute('aria-expanded', 'true');
	}
}

test('create, publish, edit, validate and delete a project', async ({ page, request }) => {
	// Full admin round trip with many real page loads.
	test.setTimeout(120_000);

	// ------------------------------------------------------------ create
	await page.goto('wp-admin/post-new.php?post_type=ds_project');

	const canvas = page.frameLocator('iframe[name="editor-canvas"]');
	const inFrame = await page.locator('iframe[name="editor-canvas"]').count();
	const title = inFrame ? canvas.getByRole('textbox', { name: 'Add title' }) : page.getByRole('textbox', { name: 'Add title' });
	await title.fill(TITLE);

	const box = page.locator('#devstudio-project-details');
	await openMetaBoxes(page);
	await expect(box).toBeVisible();
	await box.getByLabel('Project role').fill('Backend development');
	await box.getByLabel('Client').fill('Admin Test Client');
	await box.getByLabel('Project status').selectOption('in_progress');
	await box.getByLabel('Completion date').fill('2025-09-30');
	await box.getByLabel('GitHub repository URL').fill('https://github.com/example/admin-e2e');
	await box.getByLabel('Live demo URL').fill('https://example.org/');
	await box.getByLabel('Featured project').check();
	await box.getByLabel('Project type').selectOption('personal');
	await box.getByLabel('Problem and objective').fill('Admin E2E problem.');

	// ----------------------------------------------------------- publish
	await page.getByRole('button', { name: 'Publish', exact: true }).first().click();
	await saveWithMetaBoxes(page, () => page.locator('.editor-post-publish-panel').getByRole('button', { name: 'Publish', exact: true }).click());
	await expect(page.locator('.editor-post-publish-panel')).toContainText(/is now live/);

	const postId = new URL(page.url()).searchParams.get('post');
	expect(postId).toBeTruthy();

	// Front end shows the saved values.
	const front = await page.context().newPage();
	await front.goto(`?p=${postId}`);
	await expect(front.locator('h1')).toHaveText(TITLE);
	await expect(front.locator('.project-facts dd')).toHaveText(['個人開発（実在するプロジェクト）', 'Admin Test Client', 'Backend development', '進行中', '2025年9月']);
	await expect(front.locator('.case-study-section')).toContainText('Admin E2E problem.');
	await expect(front.getByRole('link', { name: /GitHubでソースを見る/ })).toHaveAttribute('href', 'https://github.com/example/admin-e2e');
	await expect(front.locator('.project-single__badges')).toContainText('注目');
	await expect(front.locator('.project-single__badges')).not.toContainText('制作デモ');
	await expect(front.locator('.project-single__badges')).toContainText('個人開発');

	// Personal + featured: first in the personal section of the Portfolio page.
	await front.goto('portfolio/');
	await expect(front.locator('.portfolio-section--personal .card__title').first()).toHaveText(TITLE);

	// --------------------------------------------------------------- edit
	await page.goto(`wp-admin/post.php?post=${postId}&action=edit`);
	await openMetaBoxes(page);
	await box.getByLabel('Client').fill('Edited Client');
	await box.getByLabel('GitHub repository URL').fill('https://gitlab.com/not/github');
	await saveWithMetaBoxes(page, () => page.getByRole('button', { name: 'Save', exact: true }).click());

	// Invalid GitHub URL rejected (old value kept, error shown); valid field saved.
	await page.reload();
	await openMetaBoxes(page);
	await expect(box.locator('[role="alert"]')).toContainText('GitHub repository URL');
	await expect(box.getByLabel('GitHub repository URL')).toHaveValue('https://github.com/example/admin-e2e');
	await expect(box.getByLabel('Client')).toHaveValue('Edited Client');
	await front.goto(`?p=${postId}`);
	await expect(front.locator('.project-facts dd').nth(1)).toHaveText('Edited Client');

	// --------------------------------------------------- admin list columns
	await page.goto('wp-admin/edit.php?post_type=ds_project');
	const row = page.locator(`#post-${postId}`);
	await expect(row.locator('.column-ds_featured .dashicons-star-filled')).toHaveCount(1);
	await expect(row.locator('.column-ds_status')).toHaveText('In progress');
	await expect(row.locator('.column-ds_completed')).toHaveText(/2025/);

	// -------------------------------------------------------------- trash
	await row.hover();
	await row.getByRole('link', { name: /Move .* to the Trash/ }).click();
	await expect(page.locator('#message')).toContainText(/moved to the Trash/);
	expect((await request.get(`projects/${TITLE.toLowerCase().replace(/ /g, '-')}/`)).status()).toBe(404);

	// -------------------------------------------------- delete permanently
	await page.goto('wp-admin/edit.php?post_status=trash&post_type=ds_project');
	const trashed = page.locator(`#post-${postId}`);
	await trashed.hover();
	await trashed.getByRole('link', { name: /Delete .* permanently/ }).click();
	await expect(page.locator('#message')).toContainText(/permanently deleted/);
	await expect(page.locator(`#post-${postId}`)).toHaveCount(0);

	await front.close();
});
