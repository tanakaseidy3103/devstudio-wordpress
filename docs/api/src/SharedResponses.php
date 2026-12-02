<?php
/**
 * DevStudio REST API — reusable error responses observed on the local site (components.responses).
 *
 * Kept in its own class on purpose: swagger-php merges sibling class-level
 * attributes, so parameters, responses and schemas must not share a class.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

// ---------------------------------------------------------------------------
// Reusable error responses (codes observed on the local site)
// ---------------------------------------------------------------------------
#[OA\Response(response: 'BadRequest', description: 'Invalid parameter, e.g. `per_page` > 100 or a non-public `status` without authentication (`rest_invalid_param`), or a missing required field (`rest_missing_callback_param`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError'))]
#[OA\Response(response: 'Unauthorized', description: 'Not authenticated (`rest_forbidden_context`, `rest_cannot_create`, `rest_cannot_edit`, `rest_cannot_delete`). WordPress returns 401 when no user is logged in.', content: new OA\JsonContent(ref: '#/components/schemas/WpError'))]
#[OA\Response(response: 'Forbidden', description: 'Authenticated but without the required capability — same error codes as 401; WordPress returns 403 instead of 401 when a user is logged in (`rest_authorization_required_code()`). Also returned for cookie authentication with an invalid or expired nonce (`rest_cookie_invalid_nonce`). Documented from WordPress core source; not executed against the local site.', content: new OA\JsonContent(ref: '#/components/schemas/WpError'))]
#[OA\Response(response: 'PostNotFound', description: 'No item with this ID (`rest_post_invalid_id`). Returned before the permission check, also for PUT/PATCH/DELETE.', content: new OA\JsonContent(ref: '#/components/schemas/WpError'))]
#[OA\Response(response: 'TermNotFound', description: 'No term with this ID (`rest_term_invalid`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError'))]
final class SharedResponses
{
}
