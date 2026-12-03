/**
 * Header behaviour.
 *
 * - Scroll state: the header gains a glass background after 24px.
 * - Mobile menu: full-screen panel. While open, focus stays inside the
 *   header (Tab / Shift+Tab wrap), the rest of the page is inert, page
 *   scroll is locked and Escape closes it, returning focus to the toggle.
 */

const DESKTOP_QUERY = window.matchMedia('(min-width: 1024px)');
const FOCUSABLE = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

function initScrollState(header) {
	let ticking = false;

	const update = () => {
		header.classList.toggle('is-scrolled', window.scrollY > 24);
		ticking = false;
	};

	window.addEventListener(
		'scroll',
		() => {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		},
		{ passive: true }
	);
	update();
}

export function initNavigation() {
	const header = document.querySelector('[data-site-header]');
	const toggle = document.querySelector('[data-nav-toggle]');
	const nav = document.querySelector('[data-site-nav]');

	if (!header) {
		return;
	}

	initScrollState(header);

	if (!toggle || !nav) {
		return;
	}

	// Everything outside the header becomes inert while the menu is open.
	const outside = () => [...document.body.children].filter((el) => el !== header && el.tagName !== 'SCRIPT');
	const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

	const setOpen = (open, { returnFocus = false } = {}) => {
		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
		document.documentElement.classList.toggle('nav-open', open);
		outside().forEach((el) => {
			el.inert = open;
		});

		if (open) {
			nav.querySelector(FOCUSABLE)?.focus();
		} else if (returnFocus) {
			toggle.focus();
		}
	};

	toggle.addEventListener('click', () => setOpen(!isOpen(), { returnFocus: true }));

	header.addEventListener('keydown', (event) => {
		if (!isOpen()) {
			return;
		}

		if (event.key === 'Escape') {
			setOpen(false, { returnFocus: true });
			return;
		}

		if (event.key === 'Tab') {
			// Focus cycle: toggle → menu links → CTA → toggle.
			const items = [toggle, ...nav.querySelectorAll(FOCUSABLE)];
			const first = items[0];
			const last = items[items.length - 1];

			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	nav.addEventListener('click', (event) => {
		if (event.target.closest('a') && isOpen()) {
			setOpen(false);
		}
	});

	DESKTOP_QUERY.addEventListener('change', (event) => {
		if (event.matches && isOpen()) {
			setOpen(false);
		}
	});
}
