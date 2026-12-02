/**
 * Mobile navigation: toggles aria-expanded, closes on Escape,
 * on link click and when resizing to desktop.
 */

const DESKTOP_QUERY = window.matchMedia('(min-width: 1024px)');

export function initNavigation() {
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
