// @ts-check
/**
 * Portfolio front end: ordering, URLs, filtering with and without
 * JavaScript, pagination, single project pages, empty states, layout.
 *
 * Fixtures (tests/e2e/fixtures.php): 11 published projects —
 * "E2E Full Project" (featured, every field), "E2E Mobile App"
 * (category E2E Mobile), "E2E Minimal" (no optional fields) and
 * 8 fillers in E2E Web — plus one featured draft that must never show.
 */
const { test, expect } = require('@playwright/test');

const cards = (page) => page.locator('[data-portfolio-results] .project-card');
const titles = (page) => cards(page).locator('.card__title');

/** Fail the test on uncaught errors, console errors and failed asset requests. */
test.beforeEach(async ({ page }) => {
	const errors = [];
	page.on('pageerror', (error) => errors.push(error.message));
	page.on('console', (message) => {
		if (message.type() === 'error' && !message.text().startsWith('Failed to load resource')) {
			errors.push(message.text());
		}
	});
	// Resource failures are tracked by URL; a missing favicon is not a theme error.
	page.on('response', (response) => {
		if (response.status() >= 400 && !response.url().endsWith('/favicon.ico') && response.request().resourceType() !== 'document') {
			errors.push(`${response.status()} ${response.url()}`);
		}
	});
	// @ts-ignore — checked in afterEach.
	page.jsErrors = errors;
});

test.afterEach(async ({ page }) => {
	// @ts-ignore
	expect(page.jsErrors, 'no JavaScript errors').toEqual([]);
});

test.describe('Listing', () => {
	test('lists published projects, featured first, in a predictable order', async ({ page }) => {
		await page.goto('portfolio/');
		await expect(titles(page)).toHaveCount(9);
		await expect(titles(page)).toHaveText([
			'E2E Full Project',
			'E2E Mobile App',
			'E2E Filler 08',
			'E2E Filler 07',
			'E2E Filler 06',
			'E2E Filler 05',
			'E2E Filler 04',
			'E2E Filler 03',
			'E2E Filler 02',
		]);
		await expect(cards(page).first().locator('.badge', { hasText: '注目' })).toBeVisible();
		await expect(page.getByText('E2E Draft')).toHaveCount(0);
	});

	test('second page holds the remaining projects', async ({ page }) => {
		await page.goto('portfolio/page/2/');
		await expect(titles(page)).toHaveText(['E2E Filler 01', 'E2E Minimal']);
	});

	test('/projects/ redirects permanently to the Portfolio page, keeping pagination', async ({ request }) => {
		const archive = await request.get('projects/', { maxRedirects: 0 });
		expect(archive.status()).toBe(301);
		expect(archive.headers().location).toMatch(/\/portfolio\/$/);

		const paged = await request.get('projects/page/2/', { maxRedirects: 0 });
		expect(paged.status()).toBe(301);
		expect(paged.headers().location).toMatch(/\/portfolio\/page\/2\/$/);
	});

	test('home page showcases real personal projects', async ({ page }) => {
		await page.goto('');
		await expect(page.locator('.project-showcase .card__title')).toHaveText(['E2E Real Project']);
		await expect(page.locator('.project-showcase .badge--personal')).toHaveText('個人開発');
	});

	test('personal projects are listed apart from demo case studies', async ({ page }) => {
		await page.goto('portfolio/');
		const personal = page.locator('.portfolio-section--personal');
		await expect(personal.locator('h2')).toHaveText('設計から実装まで手がけた実在のプロジェクト');
		await expect(personal.locator('.card__title')).toHaveText(['E2E Real Project']);
		await expect(page.locator('[data-portfolio-results]')).not.toContainText('E2E Real Project');
		await expect(page.locator('.portfolio-section--demo h2')).toHaveText('制作デモ（架空の案件）');
		await expect(page.locator('[data-portfolio-results] .badge--demo').first()).toHaveText('制作デモ');

		// External links: only real URLs, safe attributes, no empty buttons.
		const github = personal.locator('.project-card__links a');
		await expect(github).toHaveCount(1);
		await expect(github).toHaveAttribute('href', 'https://github.com/example/e2e-real');
		await expect(github).toHaveAttribute('rel', 'noopener noreferrer');
		await expect(github).toHaveAttribute('target', '_blank');
		await expect(page.locator('a[href=""], a[href="#"]')).toHaveCount(0);
	});
});

test.describe('Category filter without JavaScript', () => {
	test.use({ javaScriptEnabled: false });

	test('category links are real, SEO-friendly archive URLs', async ({ page }) => {
		await page.goto('portfolio/');
		await expect(page.locator('[data-portfolio-filter] a[aria-current="page"]')).toContainText('すべて');
		// Empty categories are not offered as filters.
		await expect(page.locator('[data-portfolio-filter] a', { hasText: 'E2E Empty' })).toHaveCount(0);

		await page.locator('[data-portfolio-filter] a', { hasText: 'E2E Mobile' }).click();
		await expect(page).toHaveURL(/\/project-category\/e2e-mobile\/$/);
		await expect(titles(page)).toHaveText(['E2E Mobile App']);
		await expect(page.locator('h1')).toHaveText('E2E Mobile');
		await expect(page.locator('[data-portfolio-filter] a[aria-current="page"]')).toContainText('E2E Mobile');
	});

	test('category archives use the shared ordering', async ({ page }) => {
		// E2E Web holds exactly 9 projects: one page, no pagination.
		await page.goto('project-category/e2e-web/');
		await expect(titles(page).first()).toHaveText('E2E Full Project');
		await expect(titles(page)).toHaveCount(9);
		await expect(page.locator('.pagination')).toHaveCount(0);
	});
});

test.describe('Category filter with JavaScript (progressive enhancement)', () => {
	test('filters in place, updates the URL, announces results, supports Back', async ({ page }) => {
		await page.goto('portfolio/');
		await page.evaluate(() => {
			// @ts-ignore — survives only if the page is not reloaded.
			window.__noReload = true;
		});

		await page.locator('[data-portfolio-filter] a', { hasText: 'E2E Mobile' }).click();
		await expect(page).toHaveURL(/\/project-category\/e2e-mobile\/$/);
		await expect(titles(page)).toHaveText(['E2E Mobile App']);
		await expect(page.locator('[data-portfolio-status]')).toHaveText('1件の実績 — E2E Mobile');
		await expect(page.locator('[data-portfolio-filter] a[aria-current="page"]')).toContainText('E2E Mobile');
		await expect(page.locator('[data-portfolio-filter] a', { hasText: 'E2E Mobile' })).toBeFocused();
		// @ts-ignore
		expect(await page.evaluate(() => window.__noReload)).toBe(true);

		await page.goBack();
		await expect(page).toHaveURL(/\/portfolio\/$/);
		await expect(titles(page)).toHaveCount(9);
		await expect(page.locator('[data-portfolio-filter] a[aria-current="page"]')).toContainText('すべて');
		// @ts-ignore
		expect(await page.evaluate(() => window.__noReload)).toBe(true);
	});

	test('pagination loads in place and moves focus to the results', async ({ page }) => {
		await page.goto('portfolio/');
		await page.locator('.pagination a', { hasText: '2' }).click();
		await expect(page).toHaveURL(/\/portfolio\/page\/2\/$/);
		await expect(titles(page)).toHaveText(['E2E Filler 01', 'E2E Minimal']);
		await expect(page.locator('[data-portfolio-results]')).toBeFocused();
	});

	test('modifier-click is left to the browser (open in new tab)', async ({ page, context }) => {
		await page.goto('portfolio/');
		const [popup] = await Promise.all([
			context.waitForEvent('page'),
			page.locator('[data-portfolio-filter] a', { hasText: 'E2E Mobile' }).click({ modifiers: ['Control'] }),
		]);
		await popup.waitForLoadState();
		expect(popup.url()).toMatch(/\/project-category\/e2e-mobile\/$/);
		await expect(page).toHaveURL(/\/portfolio\/$/);
		await popup.close();
	});
});

test.describe('Empty states', () => {
	test('empty category shows a helpful message and a way back', async ({ page }) => {
		const response = await page.goto('project-category/e2e-empty/');
		expect(response?.status()).toBe(200);
		await expect(page.locator('.empty-state__title')).toHaveText('このカテゴリーの実績はまだありません。');
		await expect(page.locator('.empty-state a')).toHaveAttribute('href', /\/portfolio\/$/);
	});

	test('unknown category returns 404', async ({ request }) => {
		expect((await request.get('project-category/does-not-exist/')).status()).toBe(404);
	});
});

test.describe('Single project', () => {
	test('shows every field of a complete project', async ({ page }) => {
		await page.goto('projects/e2e-full-project/');

		await expect(page.locator('h1')).toHaveText('E2E Full Project');
		await expect(page.locator('.project-single__lead')).toHaveText('A project with every field filled in.');
		await expect(page.locator('.project-single__badges')).toContainText('E2E Web');
		await expect(page.locator('.project-single__badges')).toContainText('注目');
		await expect(page.locator('.project-single__badges')).toContainText('制作デモ');
		await expect(page.locator('.notice-box')).toBeVisible();

		const demo = page.getByRole('link', { name: /デモサイトを見る/ });
		await expect(demo).toHaveAttribute('href', 'https://example.com/');
		await expect(demo).toHaveAttribute('rel', 'noopener noreferrer');
		await expect(demo).toHaveAttribute('target', '_blank');
		await expect(page.getByRole('link', { name: /GitHubでソースを見る/ })).toHaveAttribute('href', 'https://github.com/example/e2e');

		const facts = page.locator('.project-facts');
		await expect(facts.locator('dt')).toHaveText(['種別', 'クライアント', '担当', 'ステータス', '完了時期']);
		// Japanese date format from the translated "F Y" format string.
		await expect(facts.locator('dd')).toHaveText(['制作デモ（架空の案件）', 'E2E Client', 'Full-stack development', '公開・運用中', '2025年3月']);
		await expect(facts.locator('.tech-list__item')).toHaveCount(5);

		await expect(page.locator('.project-single__cover img')).toHaveAttribute('fetchpriority', 'high');
		const shots = page.locator('.project-gallery img');
		await expect(shots).toHaveCount(2);
		await expect(shots.first()).toHaveAttribute('loading', 'lazy');
		await expect(shots.first()).toHaveAttribute('alt', 'E2E screenshot A');
		await expect(shots.first()).toHaveAttribute('srcset', /.+/);

		await expect(page.locator('.entry-content')).toContainText('Full description of the E2E project.');
		await expect(page.locator('.related-projects .project-card')).toHaveCount(3);
	});

	test('omits every missing optional field cleanly', async ({ page }) => {
		await page.goto('projects/e2e-minimal/');
		await expect(page.locator('h1')).toHaveText('E2E Minimal');
		await expect(page.locator('.project-single__lead')).toHaveCount(0);
		await expect(page.locator('.project-single__actions')).toHaveCount(0);
		await expect(page.locator('.project-single__cover')).toHaveCount(0);
		await expect(page.locator('.project-gallery')).toHaveCount(0);
		await expect(page.locator('.project-facts .tech-list')).toHaveCount(0);
		await expect(page.locator('.project-facts dt')).toHaveText(['種別', 'ステータス']);
		await expect(page.locator('dd:empty')).toHaveCount(0);
	});

	test('real project shows its case study, period and GitHub link', async ({ page }) => {
		await page.goto('projects/e2e-real-project/');
		await expect(page.locator('.project-single__badges .badge--personal')).toHaveText('個人開発');
		await expect(page.locator('.notice-box')).toHaveCount(0);
		await expect(page.locator('.project-facts dt')).toHaveText(['種別', '担当', 'ステータス', '期間']);
		await expect(page.locator('.project-facts dd').last()).toHaveText('2025年9月〜2025年11月');
		await expect(page.locator('.case-study-section h2')).toHaveText(['課題と目的', '技術的な課題と解決策']);
		await expect(page.getByRole('link', { name: /GitHubでソースを見る/ })).toHaveAttribute('href', 'https://github.com/example/e2e-real');
		await expect(page.getByRole('link', { name: /デモサイトを見る/ })).toHaveCount(0);
	});

	test('drafts are not publicly reachable', async ({ request }) => {
		expect((await request.get('?post_type=ds_project&name=e2e-draft')).status()).toBe(404);
	});
});

test.describe('Responsive layout', () => {
	for (const viewport of [
		{ name: 'mobile', width: 390, height: 844 },
		{ name: 'tablet', width: 768, height: 1024 },
		{ name: 'desktop', width: 1440, height: 900 },
	]) {
		test(`no horizontal overflow at ${viewport.name} (${viewport.width}px)`, async ({ page }) => {
			await page.setViewportSize(viewport);
			for (const url of ['portfolio/', 'projects/e2e-full-project/', 'projects/e2e-minimal/']) {
				await page.goto(url);
				const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
				expect(overflow, `${url} at ${viewport.width}px`).toBeLessThanOrEqual(0);
			}
		});
	}
});
