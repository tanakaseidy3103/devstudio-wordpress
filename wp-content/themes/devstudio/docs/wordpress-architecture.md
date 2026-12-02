# DevStudio Theme — WordPress Architecture

> Status: **structure in place, design pending** · Theme version 0.1.0 · Last updated: 2026-12-02
> The visual layer is provisional: it uses the Design System tokens (colors, spacing, radius) but does not reproduce the final Figma layout yet.

## 1. Folder structure

```
devstudio/
├── style.css                  Theme header only (name, version, text domain)
├── functions.php              Bootstrap: constants + require inc/ files
├── index.php                  Required fallback template
├── front-page.php             Home — list of sections via get_template_part()
├── home.php                   Blog listing (Settings → Reading → Posts page)
├── page.php                   Generic pages
├── single.php                 Blog post (+ related posts)
├── archive.php                Blog categories, tags, authors and dates
├── single-ds_project.php      Single project: details, technologies, links, gallery, related projects
├── archive-ds_project.php     /projects/ (only when no Portfolio page exists, see §2)
├── taxonomy-ds_project_category.php  Category archive = portfolio listing with the category pre-selected
├── 404.php
├── screenshot.png             Placeholder preview (1200×900) — replace with a real capture
├── package.json               Dart Sass, lint and test scripts
├── playwright.config.js       E2E test configuration
│
├── inc/
│   ├── theme-setup.php        Theme supports, menus, image sizes, rewrite flush on activation
│   ├── enqueue.php            main.css + main.js (ES module), filemtime cache-busting
│   ├── helpers.php            Static content (services, process), icons, section heading, badges, related posts
│   ├── custom-post-types.php  Loads post-types/*, shared meta box helpers (nonce, capability, sanitization)
│   ├── portfolio.php          Project ordering, listing URL + /projects/ redirect, data access, schema migration
│   ├── contact-form.php       Contact Form 7 lookup by form title (no hardcoded IDs)
│   └── post-types/
│       ├── project.php        ds_project + category/technology taxonomies, "Project details" meta box, admin columns
│       └── testimonial.php    ds_testimonial + "Testimonial details" meta box
│
├── template-parts/
│   ├── sections/              home-introduction, studio-profile, service-overview, project-showcase,
│   │                          workflow-steps, testimonials, contact-invitation, portfolio-listing
│   └── components/            service-card, project-card, project-filter, empty-state,
│                              testimonial-card, blog-card
│
├── page-templates/            Assign in the page editor (Template dropdown)
│   ├── page-about.php         Template Name: About
│   ├── page-services.php      Template Name: Services
│   ├── page-portfolio.php     Template Name: Portfolio (canonical project listing)
│   └── page-contact.php       Template Name: Contact (renders the "DevStudio Contact" CF7 form)
│
└── assets/
    ├── scss/                  abstracts · base · layout · components · pages → main.scss
    ├── css/main.css           Compiled (committed so the theme works without Node)
    ├── js/main.js             Entry module (imports through the WordPress import map)
    ├── js/modules/            navigation.js, portfolio-filter.js (loaded only where needed)
    ├── js/admin/              project-gallery.js (media frame for project screenshots)
    └── images/

tests/
├── php/                       Integration tests against the local install (CLI only)
├── e2e/                       Playwright specs + fixtures.php (creates/removes tagged test data)
└── bin/lint-php.js            php -l on every theme file
```

## 2. Template hierarchy

| URL | Template |
|---|---|
| `/` | `front-page.php` |
| Posts page (e.g. `/blog/`) | `home.php` |
| Blog post | `single.php` |
| `/portfolio/` (page with the Portfolio template) | `page-templates/page-portfolio.php` — canonical project listing |
| `/projects/` | 301 → Portfolio page (`archive-ds_project.php` only if no such page exists) |
| `/projects/{slug}/` | `single-ds_project.php` |
| `/project-category/{term}/` | `taxonomy-ds_project_category.php` |
| `/category/{term}/`, tags, dates | `archive.php` |
| Page with template About/Services/Portfolio/Contact | `page-templates/page-*.php` |
| Any other page | `page.php` |
| Not found | `404.php` |
| Anything else | `index.php` |

## 3. Content model

| Type | Slug | Public URL | Supports | Meta |
|---|---|---|---|---|
| Portfolio Projects | `ds_project` | `/projects/{slug}/` | title, editor (full description), excerpt (short description), thumbnail (cover), revisions | see below |
| Project categories | `ds_project_category` (hierarchical, public) | `/project-category/{slug}/` | — | — |
| Technologies | `ds_project_technology` (tags, admin only) | none — avoids thin archive pages | — | — |
| Testimonials | `ds_testimonial` | none (`publicly_queryable: false`) | title (author), editor (quote), thumbnail (avatar) | `_ds_role`, `_ds_is_demo` (default on) |

**Project fields** ("Project details" meta box):

| Meta key | Field | Validation |
|---|---|---|
| `_ds_project_role` | Project role | text |
| `_ds_client` | Client | text |
| `_ds_status` | Status | completed / in_progress / maintained / concept (default completed) |
| `_ds_completion_date` | Completion date | strict `YYYY-MM-DD` |
| `_ds_github_url` | GitHub repository | http(s) URL on github.com |
| `_ds_project_url` | Live demo | http(s) URL (key kept from v1 for compatibility) |
| `_ds_gallery` | Screenshots | comma-separated IDs, existing images only, max 24 |
| `_ds_featured` | Featured | 0/1 |
| `_ds_is_demo` | Demo content | 0/1 (default 1) |
| `_ds_year` | Legacy (v1) | read-only fallback for the completion label |

Invalid input is rejected: the previous value is kept and the reason is shown at the top of the meta box on the next load (also in the block editor, which does not display classic admin notices).

**Ordering** (`devstudio_project_order_args()`), shared by every listing and the Home showcase: featured first → completion date (newest) → publish date. The named meta clauses need a row for both keys, so `wp_after_insert_post` stores defaults for projects created outside the meta box (REST, importers), and the schema migration (`devstudio_project_schema` option, v2) backfills existing projects without touching their values.

**Category filter:** plain links to `/project-category/{slug}/`, so it works without JavaScript. `modules/portfolio-filter.js` fetches the same URL, swaps the filter and results, updates the History API and announces the result count (text rendered by PHP with `_n()`). Modifier clicks and errors fall back to normal navigation.

Meta is registered with `register_post_meta()` (type, sanitize callback, auth callback). Fictional content is flagged with `_ds_is_demo` and always rendered with a **Demo** badge; the Testimonials section is hidden entirely when no testimonial exists, so the site never shows invented quotes.

## 4. Security

| Practice | Where |
|---|---|
| Escaping on output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`, `wp_kses` for SVG) | All templates and helpers |
| Nonce + `wp_verify_nonce()` | Meta boxes (`devstudio_render_meta_fields()` / `devstudio_save_meta_fields()`) |
| Capability checks | `current_user_can( 'edit_post', $id )` on save and in the meta `auth_callback` |
| Autosave / revision guard | `devstudio_save_meta_fields()` |
| Validation + sanitization by field type | `devstudio_validate_meta_value()` (text, url + allowed hosts, year, date, select, checkbox, gallery) |
| External links | `target="_blank"` always with `rel="noopener noreferrer"` and a screen-reader "(opens in a new tab)" |
| Test scripts | `tests/**/*.php` return 404 unless run from the CLI |
| No direct SQL | Only `WP_Query`, `get_terms`, meta API; `wp_reset_postdata()` after custom loops |
| Private data | The Contact template never prints the WordPress admin e-mail; a public address must be set through the `devstudio_contact_email` filter |
| Direct file access | Every PHP file starts with `defined( 'ABSPATH' ) || exit;` |

## 5. Front-end build

```bash
cd wp-content/themes/devstudio
npm install        # installs Dart Sass (dev only, node_modules is git-ignored)
npm run sass       # expanded build + source map
npm run watch      # rebuild on save
npm run build      # compressed production build
```

SCSS uses the module system only (`@use` / `@forward`). Tokens in `abstracts/_tokens.scss` mirror the Figma variables and are exported as CSS custom properties in `base/_root.scss`.

JavaScript is a set of native ES modules registered with `wp_register_script_module()` / `wp_enqueue_script_module()` (WordPress 6.5+): no bundler. WordPress prints an import map, so each module keeps its own cache-busting version. `@devstudio/navigation` is a static dependency (preloaded); `@devstudio/portfolio-filter` is dynamic and downloaded only on pages with a filter.

## 6. Tests

```bash
npm run lint:php   # php -l on every theme file
npm run test:php   # integration: registration, validation, nonce/capability, migration, ordering, rendering, deletion
npm run test:e2e   # Playwright: listing, filters with/without JS, pagination, single pages, empty states, overflow, admin CRUD
npm test           # all of the above
```

Requirements: the local site running (`WP_BASE_URL`, default `http://localhost/devstudio`), `php` on the PATH with the GD extension, and `npx playwright install chromium` once. Fixtures are tagged (`_ds_e2e` meta, `ds_e2e_` users) and removed after each run; the temporary admin user has an English admin locale so selectors do not depend on the site language.

## 7. Setup after activation

1. **Appearance → Menus:** create a menu and assign it to *Primary Menu* (a fallback list is shown until then) and optionally *Footer Menu*.
2. **Pages:** create About, Services, Portfolio, Contact and Blog pages; assign the matching template; set Blog as *Posts page* in Settings → Reading.
3. **Portfolio:** add projects in *Portfolio → Add Project*. The short description is the Excerpt, technologies and the category are in the editor sidebar, and the other fields are in the *Project details* box (in the block editor it is in the collapsible "Meta Boxes" pane under the content).
4. **Contact:** install Contact Form 7 and create a form titled exactly *DevStudio Contact*; the Contact template finds it by title. Flamingo (optional) stores submissions in the database.

## 8. Known limitations (current phase)

- Visual layer is provisional — it will be replaced section by section after the Figma design is approved.
- Fonts (Sora, Inter) are not self-hosted yet; system fonts are used as fallback.
- `screenshot.png` is a generated placeholder.
- Dates follow the site language (currently pt_BR), so month names on project pages are Portuguese while theme strings are English, until the site language and translations are decided.
- SMTP is not configured yet, so outgoing mail depends on the server's mail setup.
