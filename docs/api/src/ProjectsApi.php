<?php
/**
 * Projects — custom post type `ds_project` (wp/v2/ds_project).
 *
 * Registered in wp-content/themes/devstudio/inc/post-types/project.php
 * with show_in_rest: true; served by WP_REST_Posts_Controller.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Project',
    description: 'A portfolio project. Custom fields (client, year, URL, demo flag) are not exposed by the API.',
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true, example: 42),
        new OA\Property(property: 'date', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'date_gmt', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'guid', ref: '#/components/schemas/RenderedGuid'),
        new OA\Property(property: 'modified', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'modified_gmt', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'slug', type: 'string', example: 'nimbus-saas-analytics'),
        new OA\Property(property: 'status', type: 'string', example: 'publish'),
        new OA\Property(property: 'type', type: 'string', readOnly: true, example: 'ds_project'),
        new OA\Property(property: 'link', type: 'string', format: 'uri', readOnly: true, example: 'http://localhost/devstudio/projects/nimbus-saas-analytics/'),
        new OA\Property(property: 'title', ref: '#/components/schemas/RenderedTitle'),
        new OA\Property(property: 'content', ref: '#/components/schemas/RenderedContent'),
        new OA\Property(property: 'excerpt', ref: '#/components/schemas/RenderedExcerpt'),
        new OA\Property(property: 'featured_media', type: 'integer', description: 'Attachment ID of the featured image (0 = none).'),
        new OA\Property(property: 'template', type: 'string', readOnly: true, description: 'Always an empty string: no page templates are registered for this post type.', example: ''),
        new OA\Property(property: 'class_list', type: 'array', readOnly: true, items: new OA\Items(type: 'string')),
        new OA\Property(property: 'ds_project_category', type: 'array', description: 'Assigned project category term IDs.', items: new OA\Items(type: 'integer')),
        new OA\Property(property: 'ds_project_technology', type: 'array', description: 'Assigned technology term IDs (admin-only taxonomy without public archive pages).', items: new OA\Items(type: 'integer')),
        new OA\Property(property: 'password', type: 'string', description: '`context=edit` only.'),
        new OA\Property(property: 'permalink_template', type: 'string', readOnly: true, description: '`context=edit` only.'),
        new OA\Property(property: 'generated_slug', type: 'string', readOnly: true, description: '`context=edit` only.'),
        new OA\Property(property: '_links', ref: '#/components/schemas/Links'),
    ]
)]
#[OA\Schema(
    schema: 'ProjectInput',
    description: <<<'MD'
Writable fields for creating/updating a project. All fields are optional; send only what you want to set.
`title`, `content` and `excerpt` accept a plain string or `{ "raw": "..." }`.

`template` is intentionally **not** listed: no page templates are registered for `ds_project`, so WordPress
only accepts an empty value and rejects anything else with **400 `rest_invalid_param`** ("template is not one of .").
MD,
    properties: [
        new OA\Property(property: 'title', type: 'string', example: 'Nimbus — SaaS Analytics Platform (demo)'),
        new OA\Property(property: 'content', type: 'string', example: 'Fictional case study used as demonstration content.'),
        new OA\Property(property: 'excerpt', type: 'string', example: 'Product website and dashboard UI for a fictional analytics startup.'),
        new OA\Property(property: 'status', type: 'string', enum: ['publish', 'future', 'draft', 'pending', 'private'], description: 'Defaults to `draft` when creating.', example: 'draft'),
        new OA\Property(property: 'slug', type: 'string', description: 'Generated from the title when omitted.'),
        new OA\Property(property: 'date', type: 'string', format: 'date-time', nullable: true, description: 'Publish date (site timezone). Omit to use the current date.'),
        new OA\Property(property: 'date_gmt', type: 'string', format: 'date-time', nullable: true, description: 'Publish date (GMT). Omit to use the current date.'),
        new OA\Property(property: 'password', type: 'string', description: 'Only to password-protect the project. Omit otherwise.'),
        new OA\Property(property: 'featured_media', type: 'integer', description: 'ID of an existing media attachment (0 = none).'),
        new OA\Property(property: 'ds_project_category', type: 'array', description: 'IDs of existing project categories.', items: new OA\Items(type: 'integer')),
        new OA\Property(property: 'ds_project_technology', type: 'array', description: 'IDs of existing technologies.', items: new OA\Items(type: 'integer')),
    ],
    example: [
        'title'   => 'Nimbus — SaaS Analytics Platform (demo)',
        'content' => 'Fictional case study used as demonstration content.',
        'excerpt' => 'Product website and dashboard UI for a fictional analytics startup.',
        'status'  => 'draft',
    ]
)]
#[OA\Schema(
    schema: 'DeletedProject',
    description: 'Response of a permanent delete (`force=true`).',
    properties: [
        new OA\Property(property: 'deleted', type: 'boolean', example: true),
        new OA\Property(property: 'previous', ref: '#/components/schemas/Project'),
    ]
)]
final class ProjectsApi
{
    #[OA\Get(
        path: '/wp/v2/ds_project',
        operationId: 'listProjects',
        summary: 'List projects',
        description: 'Public. Returns published projects. Pagination totals are sent in the `X-WP-Total` and `X-WP-TotalPages` headers.',
        tags: ['Projects'],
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
            new OA\Parameter(name: 'ds_project_category', in: 'query', description: 'Limit to projects in these category term IDs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'))),
            new OA\Parameter(name: 'ds_project_category_exclude', in: 'query', description: 'Exclude projects in these category term IDs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'))),
            new OA\Parameter(name: 'ds_project_technology', in: 'query', description: 'Limit to projects using these technology term IDs.', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'))),
            new OA\Parameter(name: 'tax_relation', in: 'query', description: 'Relation between multiple taxonomy filters.', schema: new OA\Schema(type: 'string', enum: ['AND', 'OR'])),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of projects (empty array when none are published).',
                headers: [
                    new OA\Header(header: 'X-WP-Total', description: 'Total number of items.', schema: new OA\Schema(type: 'integer')),
                    new OA\Header(header: 'X-WP-TotalPages', description: 'Total number of pages.', schema: new OA\Schema(type: 'integer')),
                ],
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Project'))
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
        path: '/wp/v2/ds_project',
        operationId: 'createProject',
        summary: 'Create a project',
        description: 'Requires authentication with the `edit_posts` capability.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Projects'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProjectInput')),
        responses: [
            new OA\Response(response: 201, description: 'Project created (`context=edit` representation).', content: new OA\JsonContent(ref: '#/components/schemas/Project')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
        ]
    )]
    public function create(): void
    {
    }

    #[OA\Get(
        path: '/wp/v2/ds_project/{id}',
        operationId: 'getProject',
        summary: 'Get a project',
        description: 'Public for published projects.',
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(ref: '#/components/parameters/Context'),
            new OA\Parameter(ref: '#/components/parameters/PostPassword'),
            new OA\Parameter(name: 'excerpt_length', in: 'query', description: 'Override the default excerpt length (words).', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'The project.', content: new OA\JsonContent(ref: '#/components/schemas/Project')),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
        ]
    )]
    public function get(): void
    {
    }

    #[OA\Put(
        path: '/wp/v2/ds_project/{id}',
        operationId: 'updateProject',
        summary: 'Update a project',
        description: 'Requires authentication and permission to edit this project. WordPress registers `POST`, `PUT` and `PATCH` on this path with the same handler; `PATCH` is documented separately, `POST` behaves identically.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Projects'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProjectInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated project.', content: new OA\JsonContent(ref: '#/components/schemas/Project')),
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
        path: '/wp/v2/ds_project/{id}',
        operationId: 'patchProject',
        summary: 'Partially update a project',
        description: 'Same handler as `PUT`: only the fields sent are changed. Requires authentication and permission to edit this project.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Projects'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProjectInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated project.', content: new OA\JsonContent(ref: '#/components/schemas/Project')),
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
        path: '/wp/v2/ds_project/{id}',
        operationId: 'deleteProject',
        summary: 'Delete a project',
        description: 'Requires authentication and permission to delete this project. Without `force` the project is moved to the trash and returned; with `force=true` it is deleted permanently.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(ref: '#/components/parameters/PostForce'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Trashed project (default) or `{ deleted, previous }` when `force=true`.',
                content: new OA\JsonContent(oneOf: [
                    new OA\Schema(ref: '#/components/schemas/Project'),
                    new OA\Schema(ref: '#/components/schemas/DeletedProject'),
                ])
            ),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/PostNotFound', response: 404),
            new OA\Response(response: 410, description: 'Already in the trash and `force` not set (`rest_already_trashed`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError')),
        ]
    )]
    public function delete(): void
    {
    }
}
