# DevStudio Theme — WordPress Architecture

> Status: **structure in place, design pending** · Theme version 0.1.0 · Last updated: 2026-12-01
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
├── single.php                 Blog post (+ related posts) and project fallback
├── archive.php                Categories, tags, dates and the /projects/ archive
├── 404.php
├── screenshot.png             Placeholder preview (1200×900) — replace with a real capture
├── package.json               Dart Sass scripts
│
├── inc/
│   ├── theme-setup.php        Theme supports, menus, image sizes, rewrite flush on activation
│   ├── enqueue.php            main.css + main.js (ES module), filemtime cache-busting
│   ├── helpers.php            Static content (services, process), icons, section heading, badges, related posts
│   ├── custom-post-types.php  Loads post-types/*, shared meta box helpers (nonce, capability, sanitization)
│   ├── contact-form.php       Contact Form 7 lookup by form title (no hardcoded IDs)
│   └── post-types/
│       ├── project.php        ds_project + ds_project_category + "Project details" meta box
│       └── testimonial.php    ds_testimonial + "Testimonial details" meta box
│
├── template-parts/
│   ├── sections/              home-introduction, studio-profile, service-overview, project-showcase,
│   │                          workflow-steps, testimonials, contact-invitation
│   └── components/            service-card, project-card, testimonial-card, blog-card
│
├── page-templates/            Assign in the page editor (Template dropdown)
│   ├── page-about.php         Template Name: About
│   ├── page-services.php      Template Name: Services
│   ├── page-portfolio.php     Template Name: Portfolio (WP_Query + JS category filter)
│   └── page-contact.php       Template Name: Contact (renders the "DevStudio Contact" CF7 form)
│
└── assets/
    ├── scss/                  abstracts · base · layout · components · pages → main.scss
    ├── css/main.css           Compiled (committed so the theme works without Node)
    ├── js/main.js             Navigation + portfolio filter
    └── images/
```

## 2. Template hierarchy

| URL | Template |
|---|---|
| `/` | `front-page.php` |
| Posts page (e.g. `/blog/`) | `home.php` |
| Blog post | `single.php` |
| `/projects/` | `archive.php` (CPT archive) |
| `/projects/{slug}/` | `single.php` (project branch: details + Demo badge) |
| `/project-category/{term}/`, `/category/{term}/` | `archive.php` |
| Page with template About/Services/Portfolio/Contact | `page-templates/page-*.php` |
| Any other page | `page.php` |
| Not found | `404.php` |
| Anything else | `index.php` |

## 3. Content model

| Type | Slug | Public URL | Supports | Meta |
|---|---|---|---|---|
| Projects | `ds_project` | `/projects/{slug}/`, archive `/projects/` | title, editor, thumbnail, excerpt, revisions | `_ds_client`, `_ds_year`, `_ds_project_url`, `_ds_is_demo` (default on) |
| Project categories | `ds_project_category` (hierarchical) | `/project-category/{slug}/` | — | — |
| Testimonials | `ds_testimonial` | none (`publicly_queryable: false`) | title (author), editor (quote), thumbnail (avatar) | `_ds_role`, `_ds_is_demo` (default on) |

Meta is registered with `register_post_meta()` (type, sanitize callback, auth callback). Fictional content is flagged with `_ds_is_demo` and always rendered with a **Demo** badge; the Testimonials section is hidden entirely when no testimonial exists, so the site never shows invented quotes.

## 4. Security

| Practice | Where |
|---|---|
| Escaping on output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`, `wp_kses` for SVG) | All templates and helpers |
| Nonce + `wp_verify_nonce()` | Meta boxes (`devstudio_render_meta_fields()` / `devstudio_save_meta_fields()`) |
| Capability checks | `current_user_can( 'edit_post', $id )` on save, `auth_callback` on meta |
| Autosave / revision guard | `devstudio_save_meta_fields()` |
| Sanitization by field type | `devstudio_sanitize_meta_value()` (text, url, year, checkbox) |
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

JavaScript is a native ES module loaded with `wp_enqueue_script_module()` (WordPress 6.5+): no bundler. Features initialize only when their markup exists.

## 6. Setup after activation

1. **Appearance → Menus:** create a menu and assign it to *Primary Menu* (a fallback list is shown until then) and optionally *Footer Menu*.
2. **Pages:** create About, Services, Portfolio, Contact and Blog pages; assign the matching template; set Blog as *Posts page* in Settings → Reading.
3. **Contact:** install Contact Form 7 and create a form titled exactly *DevStudio Contact*; the Contact template finds it by title. Flamingo (optional) stores submissions in the database.

## 7. Known limitations (current phase)

- Visual layer is provisional — it will be replaced section by section after the Figma design is approved.
- Fonts (Sora, Inter) are not self-hosted yet; system fonts are used as fallback.
- `screenshot.png` is a generated placeholder.
- SMTP is not configured yet, so outgoing mail depends on the server's mail setup.
