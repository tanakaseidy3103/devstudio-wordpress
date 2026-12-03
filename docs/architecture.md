# DevStudio — Technical Architecture

> Status: **theme structure implemented (provisional visual layer) · Figma design in progress** · Last updated: 2026-12-01
> This document describes the architecture of the custom WordPress theme `devstudio` and the decisions behind it. It is updated as the project evolves.

---

## 1. Goals

| Goal | How it is achieved |
|---|---|
| **Modular** | Each responsibility lives in its own file (`inc/`), template part (`template-parts/`) or SCSS partial. |
| **Scalable** | New pages reuse existing components; new content types are registered through one consistent pattern. |
| **Maintainable** | WordPress Coding Standards, a single prefix (`devstudio_`), a single text domain (`devstudio`), no duplicated markup. |
| **Secure** | Sanitize input, escape output, verify nonces, check capabilities, never query the database without `$wpdb->prepare()`. |
| **Lightweight** | No page builders, no jQuery, no CSS framework. Only Dart Sass as a dev dependency. |
| **Accessible** | Semantic HTML5, keyboard navigation, visible focus states, ARIA only where needed, `prefers-reduced-motion` support. |

---

## 2. Repository vs. local installation

The Git repository contains **only project code**. WordPress core lives in the same folder locally but is ignored by Git through a whitelist `.gitignore`.

```
C:\xampp\htdocs\devstudio\          ← local WordPress install (Git root)
├── wp-admin\                        ✗ ignored (WordPress core)
├── wp-includes\                     ✗ ignored (WordPress core)
├── wp-config.php                    ✗ ignored (credentials)
├── wp-content\
│   ├── plugins\                     ✗ ignored (installed through WP admin)
│   ├── uploads\                     ✗ ignored (media)
│   └── themes\
│       └── devstudio\               ✓ tracked — the custom theme
├── docs\                            ✓ tracked — documentation
│   └── api\                         ✓ tracked — OpenAPI sources + generated openapi.yaml (see §10)
├── screenshots\                     ✓ tracked — README images
├── vendor\                          ✗ ignored (Composer dev dependencies)
├── composer.json                    ✓ tracked — dev tooling (swagger-php)
├── composer.lock                    ✓ tracked — exact dev tooling versions
├── .gitattributes                   ✓ tracked
├── .gitignore                       ✓ tracked
└── README.md                        ✓ tracked
```

**Why the Git root is the WordPress root:** it keeps `docs/` and `README.md` next to the theme in a single repository, while the whitelist guarantees that nothing outside the project is committed.

---

## 3. Theme folder structure

Current structure (files that exist in the repository). The theme's own reference is
[`wp-content/themes/devstudio/docs/wordpress-architecture.md`](../wp-content/themes/devstudio/docs/wordpress-architecture.md).

```
wp-content/themes/devstudio/
│
├── style.css                    # Theme header (name, version, text domain). No styles here.
├── functions.php                # Bootstrap only: defines constants and loads inc/ files.
├── screenshot.png               # 1200×900 placeholder preview (to be replaced by a real capture)
├── package.json                 # npm scripts (Dart Sass build)
├── package-lock.json
│
├── inc/                         # PHP logic — one responsibility per file
│   ├── theme-setup.php          # add_theme_support, menus, image sizes, text domain, rewrite flush
│   ├── enqueue.php              # main.css + main.js (ES module), filemtime cache-busting
│   ├── helpers.php              # Static content, icons, section heading, badges, related posts
│   ├── custom-post-types.php    # Loads post-types/*, shared meta box helpers (nonce, capability, sanitization)
│   ├── contact-form.php         # Contact Form 7 integration (form looked up by title)
│   └── post-types/
│       ├── project.php          # CPT ds_project + taxonomy ds_project_category + "Project details" meta box
│       └── testimonial.php      # CPT ds_testimonial + "Testimonial details" meta box
│
├── template-parts/              # Reusable markup, loaded with get_template_part()
│   ├── sections/                # Full-width page sections
│   │   ├── hero.php
│   │   ├── introduction.php
│   │   ├── services.php
│   │   ├── projects.php
│   │   ├── process.php
│   │   ├── testimonials.php
│   │   └── cta.php
│   └── components/              # UI building blocks
│       ├── service-card.php     # receives data through $args
│       ├── project-card.php     # uses the current post in the loop
│       ├── testimonial-card.php
│       └── blog-card.php
│
├── page-templates/              # Custom page templates (Template Name: …), assigned in the editor
│   ├── page-about.php
│   ├── page-services.php
│   ├── page-portfolio.php
│   └── page-contact.php
│
├── header.php                   # <head>, skip link, site header, primary menu
├── footer.php                   # Site footer, footer menu, wp_footer()
├── front-page.php               # Home — list of sections
├── home.php                     # Blog listing (Posts page)
├── index.php                    # Final fallback (required by WordPress), also search results
├── single.php                   # Blog post + related posts; project details branch for ds_project
├── archive.php                  # Category / tag / date archives and the /projects/ archive
├── page.php                     # Generic pages (Privacy Policy, etc.)
├── 404.php
│
├── docs/
│   └── wordpress-architecture.md
│
└── assets/
    ├── scss/                    # Source styles (compiled → assets/css/main.css)
    │   ├── abstracts/           # No CSS output: tokens and tools
    │   │   ├── _index.scss      # @forward all abstracts
    │   │   ├── _tokens.scss     # Colors, spacing, radius, fonts, shadows (from Figma variables)
    │   │   └── _breakpoints.scss# Breakpoint map, mq(), focus-ring and visually-hidden mixins
    │   ├── base/
    │   │   ├── _reset.scss
    │   │   ├── _root.scss       # Tokens exported as CSS custom properties
    │   │   └── _base.scss       # Typography, links, focus, skip link
    │   ├── layout/
    │   │   ├── _container.scss  # Container, sections, grid, section heading
    │   │   ├── _header.scss     # Sticky header + responsive navigation
    │   │   └── _footer.scss
    │   ├── components/
    │   │   ├── _buttons.scss
    │   │   ├── _badges.scss
    │   │   ├── _cards.scss
    │   │   ├── _forms.scss
    │   │   └── _contact-form.scss # Contact Form 7 layout and validation states
    │   ├── pages/
    │   │   ├── _home.scss
    │   │   └── _content.scss    # Inner pages, single, contact, pagination
    │   └── main.scss            # Entry point — only @use statements
    ├── css/
    │   └── main.css             # Compiled output (committed, see §7)
    ├── js/
    │   └── main.js              # ES module: mobile navigation + portfolio filter
    └── images/
```

**Planned, not created yet:** `inc/security.php` (hardening), `inc/seo.php` (meta, Open Graph, JSON-LD), self-hosted fonts in `assets/fonts/`, splitting `main.js` into `assets/js/modules/` when more behaviors are added (smooth scroll, scroll reveal, contact form UX), and additional SCSS partials as the Figma design is implemented.

### Changes from the initial proposal (and why)

| Change | Reason |
|---|---|
| `template-parts/sections/` + `template-parts/components/` | Separates **components** (a card) from **sections** (a full hero). Pages become a list of sections. Standard WordPress folder name. |
| `page-templates/` for About, Services, Portfolio, Contact | Templates are chosen per page in the editor; WordPress scans one sub-folder level for `Template Name` headers. |
| `inc/theme-setup.php` + `inc/custom-post-types.php` | Explicit names; the CPT loader also holds the shared meta box helpers so nonce/capability/sanitization logic is written once. |
| Meta boxes live with their post type (`inc/post-types/*.php`) | Each content type is self-contained; no separate `meta-boxes/` folder. |
| SCSS source in `assets/scss/` | All front-end sources and outputs live under `assets/`; the theme root keeps only WordPress templates. |
| `inc/helpers.php` | One file for small output helpers and filters — split later only if it grows. |
| Projects use `archive.php` / `single.php` (no `archive-ds_project.php` yet) | Fewer templates while the design is provisional; a dedicated template can be added without other changes. |
| `themes/` and `vendors/` SCSS folders removed | No vendor CSS and a single theme — empty folders add noise. |

---

## 4. WordPress template hierarchy

| URL | Template used |
|---|---|
| `/` (page "Home", static front page) | `front-page.php` |
| `/about/` | `page-templates/page-about.php` (assigned in the editor) |
| `/services/` | `page-templates/page-services.php` |
| `/portfolio/` | `page-templates/page-portfolio.php` (custom `WP_Query` + JS category filter) |
| `/contact/` | `page-templates/page-contact.php` (Contact Form 7) |
| `/blog/` | `home.php` (Settings → Reading → Posts page) |
| Blog post | `single.php` |
| `/projects/` | `archive.php` (CPT archive) |
| `/projects/{project}/` | `single.php` (project branch: details + Demo badge) |
| `/project-category/{term}/`, `/category/{term}/` | `archive.php` |
| Search results | `index.php` |
| Any other page | `page.php` |
| Not found | `404.php` |

**Composition pattern** — page templates contain almost no markup; they call sections:

```php
// front-page.php
get_header();

foreach ( array( 'hero', 'introduction', 'services', 'projects', 'process', 'testimonials', 'cta' ) as $section ) {
	get_template_part( 'template-parts/sections/' . $section );
}

get_footer();
```

Components receive data through the `$args` parameter of `get_template_part()` (WordPress 5.5+) — e.g. `get_template_part( 'template-parts/components/service-card', null, $service )` — or use the current post inside a loop.

---

## 5. Content model

### 5.1 Projects — `ds_project` (required)

| Property | Value |
|---|---|
| Slug / archive | `/projects/{slug}/`, archive `/projects/` (the "Portfolio" page at `/portfolio/` lists them too) |
| Supports | title, editor, excerpt, thumbnail, revisions |
| `show_in_rest` | `true` (block editor + REST API, see §10) |
| Taxonomy | `ds_project_category` (hierarchical, `/project-category/{slug}/`) |
| Meta fields | `_ds_client`, `_ds_year`, `_ds_project_url`, `_ds_is_demo` (default on) |
| Meta registration | `register_post_meta()` with type, default, `sanitize_callback`, `auth_callback`; `show_in_rest: false` (not exposed by the API) |

**Why a CPT:** projects have their own fields, archive, filtering and URLs. Using regular posts would mix them with blog articles.

**Demo content:** `_ds_is_demo` defaults to on, and cards/single pages show a *"Demo project"* badge.

### 5.2 Testimonials — `ds_testimonial`

Reused on Home and Services, so a CPT avoids hard-coding quotes. Title = author name, content = quote, featured image = avatar. Meta: `_ds_role` (role and company), `_ds_is_demo` (default on). Not publicly queryable — no individual URLs — but published testimonials are readable through the REST API. Always rendered with a *"Demo testimonial"* badge; the section is hidden when no testimonial exists.

### 5.3 Team — decision deferred

Team members appear only on the About page. **Initial approach:** a static PHP array passed to `card-team.php`. If the team grows or needs editing by non-developers, it becomes a `ds_team_member` CPT — the component does not change, only its data source.

### 5.4 Prefixing

All CPT and taxonomy slugs use the `ds_` prefix to avoid collisions with plugins. All PHP functions use `devstudio_`.

### 5.5 Theme vs. plugin

Strictly speaking, content types belong in a plugin (if the theme is switched, the content would otherwise disappear from the admin). For this portfolio project they live in the theme, **isolated in `inc/post-types/`** so they can be moved to an `mu-plugin` with no code changes. This trade-off is documented intentionally.

---

## 6. PHP conventions & security

- **Standards:** WordPress Coding Standards (checked with PHP_CodeSniffer + WPCS when available; `php -l` linting always).
- **Bootstrap:** `functions.php` only defines constants (`DEVSTUDIO_VERSION`, `DEVSTUDIO_DIR`, `DEVSTUDIO_URI`) and loads files from `inc/` via `require_once`.
- **Escaping (late):** `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()` at the point of output.
- **Sanitizing (early):** `sanitize_text_field()`, `absint()`, `esc_url_raw()` on every meta save.
- **Nonces:** `wp_nonce_field()` / `wp_verify_nonce()` on every meta box.
- **Capabilities:** `current_user_can( 'edit_post', $post_id )` before saving; skip autosaves and revisions.
- **Database:** only WordPress APIs (`WP_Query`, `get_posts`, meta API). If raw SQL is ever needed, `$wpdb->prepare()` is mandatory.
- **i18n:** all strings wrapped in `__()` / `esc_html__()` with the `devstudio` text domain.
- **Hardening (`inc/security.php`, planned):** remove the generator meta tag, disable XML-RPC, disable user enumeration through `?author=`.

---

## 7. Styling — SCSS architecture

- **Compiler:** Dart Sass (npm package `sass`), module system only — `@use` / `@forward`, **no `@import`**. Entry `assets/scss/main.scss` → output `assets/css/main.css`.
- **Design tokens:** defined once in `abstracts/_tokens.scss` (Sass maps) and exported as CSS custom properties in `base/_root.scss`, so they are available to both Sass and runtime CSS. Token names mirror the Figma variables' code syntax (e.g. Figma `color/bg/surface` → `var(--color-bg-surface)`), see [design-system.md](design-system.md).
- **Naming:** BEM (`.card`, `.card__title`, `.card--featured`).
- **Breakpoints (mobile-first):**

  | Name | Min width | Target |
  |---|---|---|
  | `sm` | 480px | Large phones |
  | `md` | 768px | Tablets |
  | `lg` | 1024px | Small laptops |
  | `xl` | 1280px | Desktop |
  | `xxl` | 1440px | Large desktop (design reference) |

- **npm scripts:**

  | Script | Purpose |
  |---|---|
  | `npm run sass` | Single expanded build with source maps |
  | `npm run watch` | Rebuild on every save during development |
  | `npm run build` | Compressed production build, no source maps |

- **Compiled CSS is committed** (`assets/css/main.css`) so the theme works right after cloning, without Node.js. Source maps (`*.map`) are ignored. `.gitattributes` marks the CSS as generated so it is collapsed in GitHub diffs.

---

## 8. JavaScript architecture

- **Vanilla ES2020+, no jQuery, no bundler.**
- Loaded as a **native ES module** with `wp_enqueue_script_module()` (WordPress 6.5+). Browsers resolve `import` statements natively; modern Chrome, Edge and Firefox all support it.
- `main.js` currently holds two features — mobile navigation and the portfolio category filter — each initialized only when its markup exists on the page. It will be split into `assets/js/modules/` when more behaviors are added.
- **Accessibility:** the mobile menu toggles `aria-expanded`, closes on `Escape` (returning focus to the toggle), on link click and when resizing to desktop. A focus trap for the open menu is planned.
- **Motion:** `prefers-reduced-motion: reduce` disables transitions and smooth scrolling globally (`base/_reset.scss`).
- **Progressive enhancement:** content is visible without JavaScript; JS only adds behavior.

---

## 9. Plugins

| Plugin | Purpose | Notes |
|---|---|---|
| Contact Form 7 **6.1.7** | Contact form ("DevStudio Contact") | Installed and active. 6.1.7 is used because CF7 6.2+ requires WordPress 7.1 (site runs 6.9.1). Validated server-side by CF7; styled by the theme. |
| Flamingo 2.6.4 | Stores form submissions in the admin | Installed and active — messages are kept even when e-mail delivery fails. |
| Akismet | Spam filtering | Shipped with WordPress, **inactive**. Spam protection for the form is still to be decided. |
| SMTP plugin *(not installed)* | E-mail delivery | XAMPP cannot send mail by default; an SMTP account or sandbox is needed. Credentials must stay out of Git. |

No page builders. No plugin is a hard dependency of the theme: if CF7 is inactive, the contact page shows a neutral fallback message (the WordPress admin e-mail is never displayed).

---

## 10. REST API & OpenAPI documentation

- The theme registers **no custom REST routes**. Its content types are registered with `show_in_rest: true`, so WordPress core exposes `/wp/v2/ds_project`, `/wp/v2/ds_project_category` and `/wp/v2/ds_testimonial`; Contact Form 7 adds `/contact-form-7/v1/contact-forms/{id}/feedback`, used by the Contact page.
- These endpoints are documented in **OpenAPI 3.0.3** at [`docs/api/openapi.yaml`](api/openapi.yaml), generated with **swagger-php** (dev dependency in `composer.json`) from PHP attributes (`OpenApi\Attributes`) in `docs/api/src/`. The attribute classes are documentation only and are never loaded by WordPress.
- Generate: `composer install` once, then `composer docs:api`. Full instructions, verification status and limitations: [`docs/api/README.md`](api/README.md).
- Authentication: cookie + `X-WP-Nonce` works locally; Application Passwords require HTTPS or `WP_ENVIRONMENT_TYPE=local` and are not available on the current local site.
- Theme meta fields (`_ds_*`) are registered with `show_in_rest: false` and are not part of API responses.

---

## 11. Git workflow

```
main ─────────────●─────────────────────────●──────▶  stable releases (tagged)
                   \                       /
develop ────────────●───●───●───●───●───●─●────────▶  integration
                     \ /     \ /     \ /
feature/*             ●       ●       ●              one branch per feature
```

- Never commit directly to `main`.
- Each feature branch starts from `develop` and is merged back with `--no-ff` (or a Pull Request).
- `develop` is merged into `main` only after testing, and the release is tagged (`v0.1.0`, `v1.0.0`…).
- Conventional Commits: `feat`, `fix`, `style`, `refactor`, `perf`, `test`, `docs`, `chore`.
- Every commit is reviewed (diff shown) and approved before it is created.

---

## 12. Roadmap

| # | Phase | Branch | Main deliverables | Est. commits |
|---|---|---|---|---|
| 1 | Environment inspection | — | Tools verified | — |
| 2 | Local WordPress setup | — | WordPress installed, DB user fixed | — |
| 3 | Repository & planning | `feature/project-setup` | README, `.gitignore`, `.gitattributes`, architecture | 3–4 |
| 4 | Figma design | `feature/figma-design` | Design system + Home (3 breakpoints), then other pages; `docs/design-system.md` | 6–10 |
| 5 | **Design approval** | — | Your manual review in Figma | — |
| 6 | Theme foundation | `feature/wordpress-theme` | `style.css`, `functions.php`, `inc/theme-setup.php`, `enqueue.php`, base templates | 8–10 |
| 7 | SCSS & JS architecture | `feature/scss-architecture` | Tokens, base, layout, components, npm scripts, JS modules | 10–12 |
| 8 | Header & navigation | `feature/wordpress-theme` | Responsive accessible menu | (in 6–7) |
| 9 | Home | `feature/homepage` | All Home sections | 5–7 |
| 10 | About | `feature/about-page` | Mission, vision, values, team | 3–4 |
| 11 | Services | `feature/services-page` | Service cards, benefits, CTA | 3–4 |
| 12 | Portfolio | `feature/portfolio` | CPT, taxonomy, meta box, grid, filtering, single | 6–8 |
| 13 | Blog | `feature/blog` | Listing, categories, single, related posts | 4–6 |
| 14 | Contact Form 7 | `feature/contact-form` | Form, validation, styling, mail notes | 5–7 |
| 15 | Responsive pass | `feature/responsive-design` | 1440 / 1024 / 768 / 390 fixes | 4–6 |
| 16 | SEO & performance | `feature/seo-optimization` | Meta tags, JSON-LD, image sizes, font preload | 3–5 |
| 17 | Testing | `feature/testing` | PHP lint, WPCS, accessibility & responsive checks | 3–5 |
| 18 | Documentation & release | `feature/documentation` | README, docs/, screenshots, `v1.0.0` tag | 3–5 |
| | | | **Total (estimate)** | **~66–86** |

Commit estimates are targets, not quotas — commits are only created for real, working changes.

---

## 13. Testing strategy

| Area | Tool / method |
|---|---|
| PHP syntax | `php -l` on every PHP file |
| Coding standards | PHP_CodeSniffer + WordPress Coding Standards (via Composer, dev only) |
| Runtime errors | `WP_DEBUG` + `WP_DEBUG_LOG` enabled locally |
| Responsive | Browser DevTools at 1440 / 1024 / 768 / 390 px |
| Accessibility | Keyboard-only navigation, Lighthouse, axe DevTools |
| Performance / SEO | Lighthouse |
| Contact form | Required fields, invalid email, success message, spam field, mail log |
| Browsers | Chrome, Edge, Firefox (latest) |

---

## 14. Decision log

| Date | Decision | Reason |
|---|---|---|
| 2026-12-01 | Git root = WordPress root with whitelist `.gitignore` | One repo for theme + docs, without committing core or secrets |
| 2026-12-01 | LF line endings enforced via `.gitattributes` | Consistent diffs across operating systems |
| 2026-12-01 | Projects as CPT `ds_project` | Own fields, archive, filtering and URLs |
| 2026-12-01 | Testimonials as CPT (recommended), Team deferred | Testimonials are reused on multiple pages; Team appears once |
| 2026-12-01 | CPTs in theme, isolated in `inc/post-types/` | Simplicity for a portfolio project; can move to an mu-plugin |
| 2026-12-01 | Native ES modules, no bundler | Fewer dependencies; supported by all target browsers |
| 2026-12-01 | Commit compiled CSS | Theme works immediately after cloning |
| 2026-12-01 | Theme structure: `parts/`, `assets/scss/`, `inc/helpers.php` *(superseded below)* | First agreed structure |
| 2026-12-01 | Theme implemented with `template-parts/`, `page-templates/`, `inc/theme-setup.php`, `inc/custom-post-types.php` | Structure requested for the implementation; standard WordPress folder names |
| 2026-12-01 | Dark premium visual direction, Sora + Inter, vector-only imagery | Approved direction; no AI image credits, all artwork editable |
| 2026-12-01 | Figma file limited to 3 pages | Figma Starter plan limit — Design System / Home / Pages |
| 2026-12-01 | Contact Form 7 6.1.7 + Flamingo | CF7 6.2+ requires WordPress 7.1; Flamingo keeps submissions while SMTP is not configured |
| 2026-12-01 | OpenAPI docs generated with swagger-php (Composer dev dependency) | Documentation lives next to the code as PHP attributes; `composer.json`/`composer.lock` tracked so the generation is reproducible |
