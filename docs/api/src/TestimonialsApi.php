<?php
/**
 * Testimonials — custom post type `ds_testimonial` (wp/v2/ds_testimonial).
 *
 * Registered in wp-content/themes/devstudio/inc/post-types/testimonial.php
 * (public: false, publicly_queryable: false, show_in_rest: true).
 * Title = author name, content = quote.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Testimonial',
    description: 'A testimonial. `title` is the author name and `content` the quote. Role and demo flag are custom fields not exposed by the API. All testimonials on this portfolio site are fictional demo content.',
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true),
        new OA\Property(property: 'date', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'date_gmt', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'guid', ref: '#/components/schemas/RenderedGuid'),
        new OA\Property(property: 'modified', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'modified_gmt', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'status', type: 'string', example: 'publish'),
        new OA\Property(property: 'type', type: 'string', readOnly: true, example: 'ds_testimonial'),
        new OA\Property(property: 'link', type: 'string', format: 'uri', readOnly: true, description: 'Not a navigable page: the post type is not publicly queryable.'),
        new OA\Property(property: 'title', ref: '#/components/schemas/RenderedTitle'),
        new OA\Property(property: 'content', ref: '#/components/schemas/RenderedContent'),
        new OA\Property(property: 'featured_media', type: 'integer', description: 'Avatar attachment ID (0 = none).'),
        new OA\Property(property: 'template', type: 'string', readOnly: true, description: 'Always an empty string: no page templates are registered for this post type.', example: ''),
        new OA\Property(property: 'password', type: 'string', description: '`context=edit` only.'),
        new OA\Property(property: '_links', ref: '#/components/schemas/Links'),
    ]
)]
#[OA\Schema(
    schema: 'TestimonialInput',
    description: <<<'MD'
Writable fields. All fields are optional; send only what you want to set.
`title` (author name) and `content` (quote) accept a plain string or `{ "raw": "..." }`.

`template` is intentionally **not** listed: no page templates are registered for `ds_testimonial`, so WordPress
only accepts an empty value and rejects anything else with **400 `rest_invalid_param`**.
MD,
    properties: [
        new OA\Property(property: 'title', type: 'string', description: 'Author name.', example: 'Alex Morgan (fictional)'),
        new OA\Property(property: 'content', type: 'string', description: 'Quote.', example: 'Demo testimonial used as placeholder content.'),
        new OA\Property(property: 'status', type: 'string', enum: ['publish', 'future', 'draft', 'pending', 'private'], description: 'Defaults to `draft` when creating.', example: 'draft'),
        new OA\Property(property: 'slug', type: 'string', description: 'Generated from the title when omitted.'),
        new OA\Property(property: 'date', type: 'string', format: 'date-time', nullable: true, description: 'Omit to use the current date.'),
        new OA\Property(property: 'date_gmt', type: 'string', format: 'date-time', nullable: true, description: 'Omit to use the current date.'),
        new OA\Property(property: 'password', type: 'string', description: 'Only to password-protect the item. Omit otherwise.'),
        new OA\Property(property: 'featured_media', type: 'integer', description: 'ID of an existing media attachment used as avatar (0 = none).'),
    ],
    example: [
        'title'   => 'Alex Morgan (fictional)',
        'content' => 'Demo testimonial used as placeholder content.',
        'status'  => 'draft',
    ]
)]
#[OA\Schema(
    schema: 'DeletedTestimonial',
    properties: [
        new OA\Property(property: 'deleted', type: 'boolean', example: true),
        new OA\Property(property: 'previous', ref: '#/components/schemas/Testimonial'),
    ]
)]
final class TestimonialsApi
{
    #[OA\Get(
        path: '/wp/v2/ds_testimonial',
        operationId: 'listTestimonials',
        summary: 'List testimonials',
        description: 'Public: published testimonials are readable without authentication.',
        tags: ['Testimonials'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Context'),
            new OA\Parameter(ref: '#/components/parameters/Page'),
            new OA\Parameter(ref: '#/components/parameters/PerPage'),
            new OA\Parameter(ref: '#/components/parameters/Search'),
            new OA\Parameter(ref: '#/components/parameters/SearchSemantics'),
            new OA\Parameter(ref: '#/components/parameters/SearchColumns'),
            new OA\Parameter(ref: '#/components/parameters/After'),
            new OA\Parameter(ref: '#/components/parameters/Before'),
            new OA\Parameter(ref: '#/components/parameters/ModifiedAfter'),
            new OA\Parameter(ref: '#/components/parameters/ModifiedBefore'),
            new OA\Parameter(ref: '#/components/parameters/Exclude'),
            new OA\Parameter(ref: '#/components/parameters/Include'),
            new OA\Parameter(ref: '#/components/parameters/Offset'),
            new OA\Parameter(ref: '#/components/parameters/PostOrder'),
            new OA\Parameter(ref: '#/components/parameters/PostOrderby'),
            new OA\Parameter(ref: '#/components/parameters/Slug'),
            new OA\Parameter(ref: '#/components/parameters/PostStatus'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of testimonials.',
                headers: [
                    new OA\Header(header: 'X-WP-Total', schema: new OA\Schema(type: 'integer')),
                    new OA\Header(header: 'X-WP-TotalPages', schema: new OA\Schema(type: 'integer')),
                ],
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Testimonial'))
            ),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
        ]
    )]
    public function list(): void
    {
    }

    #[OA\Post(
        path: '/wp/v2/ds_testimonial',
        operationId: 'createTestimonial',
        summary: 'Create a testimonial',
        description: 'Requires authentication with the `edit_posts` capability.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Testimonials'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/TestimonialInput')),
        responses: [
            new OA\Response(response: 201, description: 'Testimonial created.', content: new OA\JsonContent(ref: '#/components/schemas/Testimonial')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
        ]
    )]
    public function create(): void
    {
    }

    #[OA\Get(
        path: '/wp/v2/ds_testimonial/{id}',
        operationId: 'getTestimonial',
        summary: 'Get a testimonial',
        tags: ['Testimonials'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(ref: '#/components/parameters/Context'),
            new OA\Parameter(ref: '#/components/parameters/PostPassword'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'The testimonial.', content: new OA\JsonContent(ref: '#/components/schemas/Testimonial')),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
        ]
    )]
    public function get(): void
    {
    }

    #[OA\Put(
        path: '/wp/v2/ds_testimonial/{id}',
        operationId: 'updateTestimonial',
        summary: 'Update a testimonial',
        description: 'Requires authentication. WordPress registers `POST`, `PUT` and `PATCH` on this path with the same handler; `PATCH` is documented separately, `POST` behaves identically.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Testimonials'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/TestimonialInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated testimonial.', content: new OA\JsonContent(ref: '#/components/schemas/Testimonial')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Patch(
        path: '/wp/v2/ds_testimonial/{id}',
        operationId: 'patchTestimonial',
        summary: 'Partially update a testimonial',
        description: 'Same handler as `PUT`: only the fields sent are changed. Requires authentication.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Testimonials'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/TestimonialInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated testimonial.', content: new OA\JsonContent(ref: '#/components/schemas/Testimonial')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
        ]
    )]
    public function patch(): void
    {
    }

    #[OA\Delete(
        path: '/wp/v2/ds_testimonial/{id}',
        operationId: 'deleteTestimonial',
        summary: 'Delete a testimonial',
        description: 'Requires authentication. Without `force` the item is trashed; with `force=true` it is deleted permanently.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Testimonials'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(ref: '#/components/parameters/PostForce'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Trashed testimonial or `{ deleted, previous }` when `force=true`.',
                content: new OA\JsonContent(oneOf: [
                    new OA\Schema(ref: '#/components/schemas/Testimonial'),
                    new OA\Schema(ref: '#/components/schemas/DeletedTestimonial'),
                ])
            ),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
            new OA\Response(response: 410, description: 'Already trashed and `force` not set (`rest_already_trashed`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError')),
        ]
    )]
    public function delete(): void
    {
    }
}
