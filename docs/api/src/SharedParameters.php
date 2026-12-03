<?php
/**
 * DevStudio REST API — reusable query/path parameters (components.parameters).
 *
 * Kept in its own class on purpose: swagger-php merges sibling class-level
 * attributes, so parameters, responses and schemas must not share a class.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

// ---------------------------------------------------------------------------
// Reusable parameters
// ---------------------------------------------------------------------------
#[OA\Parameter(parameter: 'Id', name: 'id', in: 'path', required: true, description: 'Unique identifier of the item.', schema: new OA\Schema(type: 'integer', minimum: 1))]
#[OA\Parameter(parameter: 'Context', name: 'context', in: 'query', description: 'Scope of the response. `edit` requires authentication with edit permission (otherwise 401 `rest_forbidden_context`).', schema: new OA\Schema(type: 'string', enum: ['view', 'embed', 'edit'], default: 'view'))]
#[OA\Parameter(parameter: 'Page', name: 'page', in: 'query', description: 'Current page of the collection.', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1))]
#[OA\Parameter(parameter: 'PerPage', name: 'per_page', in: 'query', description: 'Maximum number of items per page. Values above 100 return 400 `rest_invalid_param`.', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 10))]
#[OA\Parameter(parameter: 'Search', name: 'search', in: 'query', description: 'Limit results to those matching a string.', schema: new OA\Schema(type: 'string'))]
#[OA\Parameter(parameter: 'Exclude', name: 'exclude', in: 'query', description: 'Ensure the result set excludes specific IDs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'), default: []))]
#[OA\Parameter(parameter: 'Include', name: 'include', in: 'query', description: 'Limit the result set to specific IDs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'), default: []))]
#[OA\Parameter(parameter: 'Slug', name: 'slug', in: 'query', description: 'Limit the result set to one or more slugs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string')))]
#[OA\Parameter(parameter: 'After', name: 'after', in: 'query', description: 'Limit to items published after an ISO 8601 date.', schema: new OA\Schema(type: 'string', format: 'date-time'))]
#[OA\Parameter(parameter: 'Before', name: 'before', in: 'query', description: 'Limit to items published before an ISO 8601 date.', schema: new OA\Schema(type: 'string', format: 'date-time'))]
#[OA\Parameter(parameter: 'ModifiedAfter', name: 'modified_after', in: 'query', description: 'Limit to items modified after an ISO 8601 date.', schema: new OA\Schema(type: 'string', format: 'date-time'))]
#[OA\Parameter(parameter: 'ModifiedBefore', name: 'modified_before', in: 'query', description: 'Limit to items modified before an ISO 8601 date.', schema: new OA\Schema(type: 'string', format: 'date-time'))]
#[OA\Parameter(parameter: 'Offset', name: 'offset', in: 'query', description: 'Offset the result set by a number of items.', schema: new OA\Schema(type: 'integer'))]
#[OA\Parameter(parameter: 'SearchSemantics', name: 'search_semantics', in: 'query', description: 'How to interpret the search input.', schema: new OA\Schema(type: 'string', enum: ['exact']))]
#[OA\Parameter(parameter: 'SearchColumns', name: 'search_columns', in: 'query', description: 'Columns to search in.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string', enum: ['post_title', 'post_content', 'post_excerpt']), default: []))]
#[OA\Parameter(parameter: 'PostOrder', name: 'order', in: 'query', description: 'Sort direction.', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc'], default: 'desc'))]
#[OA\Parameter(parameter: 'PostOrderby', name: 'orderby', in: 'query', description: 'Sort collection by attribute.', schema: new OA\Schema(type: 'string', enum: ['author', 'date', 'id', 'include', 'modified', 'parent', 'relevance', 'slug', 'include_slugs', 'title'], default: 'date'))]
#[OA\Parameter(parameter: 'PostStatus', name: 'status', in: 'query', description: 'Limit to one or more statuses. Anything other than `publish` requires authentication; unauthenticated requests get 400 `rest_invalid_param`. (`flamingo-spam` is added by the Flamingo plugin.)', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string', enum: ['publish', 'future', 'draft', 'pending', 'private', 'trash', 'auto-draft', 'inherit', 'request-pending', 'request-confirmed', 'request-failed', 'request-completed', 'flamingo-spam', 'any']), default: ['publish']))]
#[OA\Parameter(parameter: 'PostForce', name: 'force', in: 'query', description: 'Bypass the trash and delete permanently. Without it the item is moved to the trash.', schema: new OA\Schema(type: 'boolean', default: false))]
#[OA\Parameter(parameter: 'PostPassword', name: 'password', in: 'query', description: 'Password for a password-protected item.', schema: new OA\Schema(type: 'string'))]
final class SharedParameters
{
}
