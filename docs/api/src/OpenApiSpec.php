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

**Authentication** (needed for create, update and delete, and for `context=edit`)
- **Cookie + nonce** (`cookieNonce`) — works in the local environment: log in to WordPress, then send the
  `wp_rest` nonce in the `X-WP-Nonce` header together with the login cookies.
- **Application Passwords** (`applicationPassword`) — WordPress only enables them when the site is served over
  **HTTPS** or when `WP_ENVIRONMENT_TYPE` is `local`. The local XAMPP site currently runs over HTTP with the
  environment type `production`, so Application Passwords are **not available** there (`wp_is_application_passwords_available()` returns false).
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
            description: 'Recommended for the local environment. Logged-in WordPress cookie session plus a `wp_rest` nonce (created with `wp_create_nonce( \'wp_rest\' )`, e.g. available to the block editor as `wpApiSettings.nonce`) sent in the `X-WP-Nonce` header. Without a valid nonce the request is treated as unauthenticated.'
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
