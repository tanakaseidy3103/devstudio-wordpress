/**
 * DevStudio — front-end entry (native ES module, loaded with
 * wp_enqueue_script_module). Each feature initializes only when
 * its markup exists on the page.
 */

const DESKTOP_QUERY = window.matchMedia('(min-width: 1024px)');

/**
 * Mobile navigation: toggles aria-expanded, closes on Escape,
 * on link click and when resizing to desktop.
 */
function initNavigation() {
	const toggle = document.querySelector('[data-nav-toggle]');
	const nav = document.querySelector('[data-site-nav]');

	if (!toggle || !nav) {
		return;
	}

	const setOpen = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
		document.body.classList.toggle('nav-open', open);
	};

	toggle.addEventListener('click', () => {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	nav.addEventListener('click', (event) => {
		if (event.target.closest('a')) {
			setOpen(false);
		}
	});

	DESKTOP_QUERY.addEventListener('change', (event) => {
		if (event.matches) {
			setOpen(false);
		}
	});
}

/**
 * Portfolio filter: shows/hides project cards by category class
 * (WordPress adds "ds_project_category-{slug}" through post_class()).
 */
function initPortfolioFilter() {
	const filter = document.querySelector('[data-portfolio-filter]');
	const grid = document.querySelector('[data-portfolio-grid]');

	if (!filter || !grid) {
		return;
	}

	const buttons = filter.querySelectorAll('[data-filter]');

	filter.addEventListener('click', (event) => {
		const button = event.target.closest('[data-filter]');
		if (!button) {
			return;
		}

		const value = button.dataset.filter;

		buttons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));

		grid.querySelectorAll('.project-card').forEach((card) => {
			card.hidden = value !== 'all' && !card.classList.contains(value);
		});
	});
}

initNavigation();
initPortfolioFilter();
