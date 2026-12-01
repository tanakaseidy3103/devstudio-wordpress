# DevStudio — REST API documentation (OpenAPI)

The file [`openapi.yaml`](openapi.yaml) documents the REST API endpoints exposed by the DevStudio WordPress site. It is **generated** from PHP attributes in [`src/`](src/) with [swagger-php](https://github.com/zircote/swagger-php) — do not edit the YAML by hand.

## What is documented

The DevStudio theme does not register custom REST routes. The endpoints exist because the theme registers its content types with `show_in_rest: true`, plus the Contact Form 7 submission endpoint used by the Contact page.

| Resource | Path | Operations |
|---|---|---|
| Projects (`ds_project`) | `/wp/v2/ds_project`, `/wp/v2/ds_project/{id}` | list, create, get, update (PUT/PATCH), delete |
| Project categories (`ds_project_category`) | `/wp/v2/ds_project_category`, `/wp/v2/ds_project_category/{id}` | list, create, get, update (PUT/PATCH), delete (`force=true`) |
| Testimonials (`ds_testimonial`) | `/wp/v2/ds_testimonial`, `/wp/v2/ds_testimonial/{id}` | list, create, get, update (PUT/PATCH), delete |
| Contact form | `/contact-form-7/v1/contact-forms/{id}/feedback` | submit (multipart) |

Not documented on purpose: revisions/autosaves routes, Contact Form 7 admin routes and the rest of WordPress core. Theme custom fields (`_ds_*`) are not exposed through the API.

### Verification status

- Paths, methods, query/body parameters and response schemas were compared against the live API (`OPTIONS` requests) and match.
- Public responses and error codes (400, 401, 404, Contact Form 7 statuses) were tested on the local site.
- **Not executed:** authenticated success responses (201/200 on create, update, delete) and 403 responses. They follow WordPress core behavior and were not run to avoid changing content.

## Authentication

| Method | Local XAMPP site | Notes |
|---|---|---|
| Cookie + nonce (`X-WP-Nonce`) | ✅ works | Log in, then send the `wp_rest` nonce in the `X-WP-Nonce` header with the login cookies. |
| Application Passwords (HTTP Basic) | ❌ not available | WordPress enables them only over **HTTPS** or when `WP_ENVIRONMENT_TYPE` is `local`. The local site runs over HTTP with environment type `production`. |

**`POST`, `PUT`, `PATCH` and `DELETE` on Projects, Project Categories and Testimonials require authentication.** Reading published content (`GET`) and submitting the contact form do not. Without authentication, protected operations return **401**; logged-in users without the required capability get **403**.

### Cookie + `X-WP-Nonce` workflow (local site)

1. Log in at `http://localhost/devstudio/wp-login.php` with a user that has the needed capability (`edit_posts` for projects/testimonials, `manage_categories` for categories).
2. In the same browser session, get a REST nonce:
   `GET http://localhost/devstudio/wp-admin/admin-ajax.php?action=rest-nonce` → returns the nonce as plain text.
3. Send the API request with the login cookies **and** the header `X-WP-Nonce: <nonce>`. Example from the browser console on a `http://localhost/devstudio` page:
   ```js
   const nonce = await (await fetch('/devstudio/wp-admin/admin-ajax.php?action=rest-nonce')).text();
   const res = await fetch('/devstudio/wp-json/wp/v2/ds_project?context=edit', { headers: { 'X-WP-Nonce': nonce } });
   console.log(res.status, await res.json());
   ```
4. Without a nonce, WordPress ignores the cookies and treats the request as unauthenticated (401 on protected operations). An invalid or expired nonce returns **403 `rest_cookie_invalid_nonce`**. The nonce can also be sent as the `_wpnonce` query parameter.

The hosted Swagger Editor cannot send your `localhost` cookies, so authenticated requests must be made from the browser on `http://localhost` or from an HTTP client that keeps the session cookies (Postman, Insomnia).

Application Passwords stay unavailable until the site is served over HTTPS or `WP_ENVIRONMENT_TYPE` is set to `local` — a configuration change that is intentionally not part of this documentation work.

## Notes on request bodies

- `template` is **not** part of `ProjectInput` / `TestimonialInput`: no page templates are registered for `ds_project` or `ds_testimonial`, so WordPress rejects any non-empty value with `400 rest_invalid_param` (verified). Responses still contain `template: ""`.
- Input schemas carry minimal examples (title, content, status `draft`, …) so Swagger Editor does not suggest placeholder values such as `"string"` for optional fields like `password`, `slug` or `date`.

## Contact form status vs. HTTP code

The Contact Form 7 endpoint returns **HTTP 200 for every processed submission**, including failures. Read the `status` field: `mail_sent` means `wp_mail()` accepted the message (not that it reached the inbox); `mail_failed` is the current local result because XAMPP has no SMTP configured (messages are still stored by Flamingo). Other statuses: `validation_failed`, `acceptance_missing`, `spam`, `aborted`.

## Prerequisites

- PHP **8.2+** (the project uses XAMPP's `C:\xampp\php\php.exe`, PHP 8.3)
- [Composer](https://getcomposer.org/) 2.x
- For checking the documentation against a running site: the local WordPress install at `http://localhost/devstudio` with the DevStudio theme, Contact Form 7 and the "DevStudio Contact" form

## Installation

From the project root (`C:\xampp\htdocs\devstudio`):

```bash
composer install
```

This installs swagger-php (a **dev** dependency, see `composer.json` / `composer.lock`) into `vendor/`, which is ignored by Git.

## Generating `openapi.yaml`

```bash
composer docs:api
```

The script runs:

```bash
openapi docs/api/src --bootstrap docs/api/bootstrap.php --output docs/api/openapi.yaml --format yaml
```

Equivalent command without the Composer script (Windows / XAMPP):

```powershell
C:\xampp\php\php.exe vendor/bin/openapi docs/api/src -b docs/api/bootstrap.php -o docs/api/openapi.yaml -f yaml
```

A successful run prints nothing and exits with code 0. Any `[warning]` or `[error]` line means the output must not be committed.

### How the sources are organized

| File | Contains |
|---|---|
| `src/OpenApiSpec.php` | Document root: info, server, tags, security schemes |
| `src/SharedParameters.php` | Reusable parameters (`#/components/parameters/*`) |
| `src/SharedResponses.php` | Reusable error responses (400, 401, 403, 404) |
| `src/SharedSchemas.php` | Shared schemas (`WpError`, rendered fields, links) |
| `src/ProjectsApi.php`, `src/ProjectCategoriesApi.php`, `src/TestimonialsApi.php`, `src/ContactFormApi.php` | Operations and resource schemas |
| `bootstrap.php` | Autoloader for the `DevStudio\ApiDocs` classes (swagger-php reads attributes through reflection) |

Two rules learned while building it:

1. Keep parameters, responses and schemas declared at class level in **separate classes** — swagger-php merges sibling class-level attributes and produces duplicated/invalid components otherwise.
2. When an endpoint, parameter or field changes in the theme, update the attributes and regenerate; compare with the live API (`OPTIONS /wp-json/...`) before committing.

## Viewing in Swagger Editor

1. Open <https://editor.swagger.io>.
2. **File → Import file** and select `docs/api/openapi.yaml` (or paste its content in the left panel).
3. The editor validates the document and renders the operations on the right.

**Careful with "Try it out".** Browsers treat `http://localhost` as a trusted origin, so requests sent from the hosted editor **can reach the local site and are executed**, even when the browser then blocks reading the response (CORS). In particular, the contact form endpoint creates a **real submission** stored by Flamingo (this happened during testing: an entry with Swagger's default values `"string"` / `user@example.com`). Authenticated operations will not work from the hosted editor, because it cannot send your `localhost` login cookies. For deliberate tests, use the browser console on `http://localhost` or a client such as Postman or Insomnia.

## Environment-specific values

The server URL (`http://localhost/devstudio/wp-json`) and the contact form ID (`25`) belong to the local development site. Update them in `src/OpenApiSpec.php` / `src/ContactFormApi.php` for other environments and regenerate.
