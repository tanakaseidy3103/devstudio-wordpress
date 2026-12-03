/**
 * Portfolio filter — progressive enhancement.
 *
 * Without JavaScript the category links are normal links to
 * /project-category/{slug}/ and pagination links reload the page.
 * With JavaScript the same URLs are fetched and every
 * [data-portfolio-region] (page header, personal projects, filter,
 * results) is swapped, the URL is updated with the History API,
 * and the result count is announced to screen readers.
 * Any failure falls back to a normal page load.
 */

const FILTER = '[data-portfolio-filter]';
const RESULTS = '[data-portfolio-results]';
const STATUS = '[data-portfolio-status]';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let controller = null;

/**
 * Whether a link may be loaded in place (same origin, plain left click).
 *
 * @param {MouseEvent} event
 * @param {HTMLAnchorElement} link
 */
function canEnhance(event, link) {
	return (
		event.button === 0 &&
		!event.metaKey &&
		!event.ctrlKey &&
		!event.shiftKey &&
		!event.altKey &&
		!link.target &&
		link.origin === window.location.origin
	);
}

/**
 * Fetch a listing URL and swap the filter + results.
 *
 * @param {string} url
 * @param {{push: boolean, focusResults: boolean}} options
 */
async function load(url, { push, focusResults }) {
	const results = document.querySelector(RESULTS);

	if (controller) {
		controller.abort();
	}
	controller = new AbortController();

	results.setAttribute('aria-busy', 'true');
	results.classList.add('is-loading');

	try {
		const response = await fetch(url, {
			signal: controller.signal,
			credentials: 'same-origin',
			headers: { Accept: 'text/html' },
		});

		const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
		const nextResults = doc.querySelector(RESULTS);

		// A 404 (deleted category) or unexpected markup: let the browser handle it.
		if (!response.ok || !nextResults) {
			window.location.assign(url);
			return;
		}

		// Swap each region present on both pages (header, personal, filter, results).
		document.querySelectorAll('[data-portfolio-region]').forEach((region) => {
			const next = doc.querySelector(`[data-portfolio-region="${region.dataset.portfolioRegion}"]`);
			if (next) {
				region.replaceWith(next);
			}
		});
		document.title = doc.title;

		if (push) {
			window.history.pushState({ portfolio: true }, '', response.url || url);
		}

		const status = document.querySelector(STATUS);
		if (status) {
			// Translated, pluralized text rendered by PHP (portfolio-listing.php).
			status.textContent = nextResults.dataset.status || '';
		}

		if (focusResults) {
			// Adopted into this document by replaceWith(), so it is the live node.
			nextResults.setAttribute('tabindex', '-1');
			nextResults.focus({ preventScroll: true });
			nextResults.scrollIntoView({ behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'start' });
		}
	} catch (error) {
		if (error.name !== 'AbortError') {
			window.location.assign(url);
		}
	} finally {
		results.removeAttribute('aria-busy');
		results.classList.remove('is-loading');
	}
}

export function initPortfolioFilter() {
	if (!document.querySelector(FILTER) || !document.querySelector(RESULTS) || !('fetch' in window)) {
		return;
	}

	// Event delegation: the filter and results are replaced on every swap.
	document.addEventListener('click', (event) => {
		const link = event.target.closest(`${FILTER} a, ${RESULTS} .pagination a`);

		if (!link || !canEnhance(event, link)) {
			return;
		}

		event.preventDefault();

		// Category change keeps focus on the filter; pagination moves to the results.
		const isPagination = Boolean(link.closest('.pagination'));
		const keepFocusOn = isPagination ? null : link.getAttribute('href');

		load(link.href, { push: true, focusResults: isPagination }).then(() => {
			if (keepFocusOn) {
				const same = document.querySelector(`${FILTER} a[href="${CSS.escape(keepFocusOn)}"]`);
				if (same) {
					same.focus();
				}
			}
		});
	});

	window.history.replaceState({ portfolio: true }, '');

	window.addEventListener('popstate', (event) => {
		if (event.state && event.state.portfolio) {
			load(window.location.href, { push: false, focusResults: false });
		}
	});
}
