<?php
/**
 * DevStudio REST API — shared schemas (errors, rendered fields, links).
 *
 * Kept in its own class on purpose: swagger-php merges sibling class-level
 * attributes, so parameters, responses and schemas must not share a class.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

// ---------------------------------------------------------------------------
// Shared schemas
// ---------------------------------------------------------------------------
#[OA\Schema(
    schema: 'WpError',
    description: 'Standard WordPress REST error.',
    required: ['code', 'message', 'data'],
    properties: [
        new OA\Property(property: 'code', type: 'string', example: 'rest_post_invalid_id'),
        new OA\Property(property: 'message', type: 'string', example: 'ID de post inválido.'),
        new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'status', type: 'integer', example: 404)]),
    ]
)]
#[OA\Schema(
    schema: 'RenderedTitle',
    type: 'object',
    properties: [
        new OA\Property(property: 'rendered', type: 'string', readOnly: true, description: 'HTML title for display.'),
        new OA\Property(property: 'raw', type: 'string', description: 'Title as stored in the database (`context=edit` only).'),
    ]
)]
#[OA\Schema(
    schema: 'RenderedContent',
    type: 'object',
    properties: [
        new OA\Property(property: 'rendered', type: 'string', readOnly: true, description: 'HTML content for display.'),
        new OA\Property(property: 'protected', type: 'boolean', readOnly: true, description: 'Whether the content is password protected.'),
        new OA\Property(property: 'raw', type: 'string', description: 'Content as stored (`context=edit` only).'),
        new OA\Property(property: 'block_version', type: 'integer', readOnly: true, description: 'Block format version (`context=edit` only).'),
    ]
)]
#[OA\Schema(
    schema: 'RenderedExcerpt',
    type: 'object',
    properties: [
        new OA\Property(property: 'rendered', type: 'string', readOnly: true),
        new OA\Property(property: 'protected', type: 'boolean', readOnly: true),
        new OA\Property(property: 'raw', type: 'string', description: '`context=edit` only.'),
    ]
)]
#[OA\Schema(
    schema: 'RenderedGuid',
    type: 'object',
    readOnly: true,
    properties: [
        new OA\Property(property: 'rendered', type: 'string', readOnly: true),
        new OA\Property(property: 'raw', type: 'string', readOnly: true, description: '`context=edit` only.'),
    ]
)]
#[OA\Schema(
    schema: 'Links',
    description: 'HAL-style links added by WordPress (`self`, `collection`, `about`, `wp:term`, `wp:featuredmedia`, …).',
    type: 'object',
    additionalProperties: true
)]
final class SharedSchemas
{
}
