<?php
/**
 * DevStudio REST API — document root: info, servers, tags and security schemes.
 * Reusable parameters, responses and schemas live in Shared*.php.
 *
 * These classes are documentation only: they are scanned by swagger-php
 * (`composer docs:api`, see docs/api/README.md) and never loaded by WordPress.
 *
 * Every endpoint documented here exists in the running site and was checked
 * against the live API (OPTIONS schema + real requests) on 2026-12-01.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    openapi: '3.0.3',
    info: new OA\Info(
        version: '0.1.0',
        title: 'DevStudio REST API',
        description: <<<'MD'
Endpoints exposed by the **DevStudio** WordPress site.

The DevStudio theme does **not** register custom REST routes (`register_rest_route`).
The routes below exist because the theme registers its content types with `show_in_rest: true`,
so WordPress core serves them through its standard controllers, plus the Contact Form 7
submission endpoint used by the Contact page.

**Documented**
- `ds_project` (Projects), `ds_project_category` (Project categories), `ds_testimonial` (Testimonials)
- `contact-form-7/v1/contact-forms/{id}/feedback` (contact form submission)

**Intentionally not documented** (they exist but are internal/editor features): revisions and autosaves routes,
Contact Form 7 admin routes (`/contact-forms`, `/contact-forms/{id}`, `/refill`, `/feedback/schema`), and the rest of WordPress core.

**Custom fields** (`_ds_client`, `_ds_year`, `_ds_project_url`, `_ds_role`, `_ds_is_demo`) are registered with
`show_in_rest: false`, so they are **not** part of these responses.

**Authentication**

| Operation | Authentication |
|---|---|
| `GET` (published content) | Not required |
| `GET` with `context=edit` or a non-public `status` | Required |
| `POST`, `PUT`, `PATCH`, `DELETE` on Projects, Project Categories and Testimonials | **Required** |
| `POST` contact form feedback | Not required (public form) |

- **Cookie + `X-WP-Nonce`** (`cookieNonce`) — the method that works on the local site:
  1. Log in at `http://localhost/devstudio/wp-login.php` with a user that has the needed capability
     (e.g. `edit_posts` for projects and testimonials, `manage_categories` for categories).
  2. From the same browser session, get a REST nonce: `GET /devstudio/wp-admin/admin-ajax.php?action=rest-nonce`
     returns `wp_create_nonce( 'wp_rest' )` as plain text (inside wp-admin it is also available as `wpApiSettings.nonce`).
  3. Send the request with the WordPress login cookies **and** the header `X-WP-Nonce: <nonce>`
     (or the `_wpnonce` query parameter). Without a nonce WordPress ignores the cookies and treats the request
     as unauthenticated (401 on protected operations); an invalid or expired nonce returns
     **403 `rest_cookie_invalid_nonce`**. Successful responses include a refreshed nonce in the `X-WP-Nonce` header.
  4. Cookies are only sent by the browser to the same origin, so run these requests from a page on
     `http://localhost` (e.g. the browser console while logged in) or from an HTTP client that keeps the cookies.
     The hosted Swagger Editor cannot authenticate against `localhost`.
- **Application Passwords** (`applicationPassword`) — WordPress only enables them when the site is served over
  **HTTPS** or when `WP_ENVIRONMENT_TYPE` is `local`. The local XAMPP site currently runs over **HTTP** with the
  environment type `production`, so Application Passwords are **unavailable** under its current configuration
  (`wp_is_application_passwords_available()` returns false). This documentation does not change that configuration.
- Without authentication protected operations return **401**; authenticated users without the required
  capability get **403**.

**Verification:** public (unauthenticated) responses and error codes were tested against the local site.
Authenticated success responses (201/200 on create, update, delete) and the 403 responses follow WordPress core
controller behavior and were **not executed**, to avoid creating or changing content.

**Environment-specific values:** the server URL (`http://localhost/devstudio/wp-json`) and the contact form ID (`25`)
belong to the local development site and will differ in other environments.
MD
    ),
    servers: [
        new OA\Server(url: 'http://localhost/devstudio/wp-json', description: 'Local development (XAMPP)'),
    ],
    tags: [
        new OA\Tag(name: 'Projects', description: 'Portfolio projects — custom post type `ds_project`.'),
        new OA\Tag(name: 'Project Categories', description: 'Taxonomy `ds_project_category` attached to projects.'),
        new OA\Tag(name: 'Testimonials', description: 'Custom post type `ds_testimonial`. No public page URL, but published items are readable through the API.'),
        new OA\Tag(name: 'Contact Form', description: 'Contact Form 7 submission endpoint used by the Contact page.'),
    ]
)]
#[OA\Components(
    securitySchemes: [
        new OA\SecurityScheme(
            securityScheme: 'cookieNonce',
            type: 'apiKey',
            in: 'header',
            name: 'X-WP-Nonce',
            description: 'Works on the local site. Log in to WordPress, get a nonce from `GET /wp-admin/admin-ajax.php?action=rest-nonce` (or `wpApiSettings.nonce` inside wp-admin), then send the login cookies plus the `X-WP-Nonce` header. No nonce → treated as unauthenticated (401); invalid/expired nonce → 403 `rest_cookie_invalid_nonce`. Cookies are same-origin only: send requests from `http://localhost` or a client that keeps the session cookies.'
        ),
        new OA\SecurityScheme(
            securityScheme: 'applicationPassword',
            type: 'http',
            scheme: 'basic',
            description: 'WordPress Application Password (Users → Profile → Application Passwords), sent as HTTP Basic auth (username + application password). Only available when the site uses HTTPS or `WP_ENVIRONMENT_TYPE` is `local`; NOT available on the current local XAMPP site (HTTP, environment type `production`).'
        ),
    ]
)]
final class OpenApiSpec
{
}
