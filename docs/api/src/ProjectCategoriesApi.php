<?php
/**
 * Project categories — taxonomy `ds_project_category` (wp/v2/ds_project_category).
 *
 * Registered in wp-content/themes/devstudio/inc/post-types/project.php
 * (hierarchical, show_in_rest: true); served by WP_REST_Terms_Controller.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProjectCategory',
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true),
        new OA\Property(property: 'count', type: 'integer', readOnly: true, description: 'Number of published projects in the category.'),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(property: 'link', type: 'string', format: 'uri', readOnly: true, example: 'http://localhost/devstudio/project-category/web-development/'),
        new OA\Property(property: 'name', type: 'string', example: 'Web Development'),
        new OA\Property(property: 'slug', type: 'string', example: 'web-development'),
        new OA\Property(property: 'taxonomy', type: 'string', readOnly: true, example: 'ds_project_category'),
        new OA\Property(property: 'parent', type: 'integer', description: 'Parent term ID (0 = top level).'),
        new OA\Property(property: 'meta', type: 'object', description: 'Registered term meta (none registered by the theme).'),
        new OA\Property(property: '_links', ref: '#/components/schemas/Links'),
    ]
)]
#[OA\Schema(
    schema: 'ProjectCategoryInput',
    description: 'Writable fields. Send only what you want to set; `name` is required when creating.',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Required when creating.', example: 'Web Development'),
        new OA\Property(property: 'description', type: 'string', example: 'Websites and web applications.'),
        new OA\Property(property: 'slug', type: 'string', description: 'Generated from the name when omitted.'),
        new OA\Property(property: 'parent', type: 'integer', description: 'ID of an existing parent category (0 = top level).'),
        new OA\Property(property: 'meta', type: 'object', description: 'Registered term meta. The theme registers none, so omit it.'),
    ],
    example: [
        'name'        => 'Web Development',
        'description' => 'Websites and web applications.',
    ]
)]
#[OA\Schema(
    schema: 'DeletedProjectCategory',
    properties: [
        new OA\Property(property: 'deleted', type: 'boolean', example: true),
        new OA\Property(property: 'previous', ref: '#/components/schemas/ProjectCategory'),
    ]
)]
final class ProjectCategoriesApi
{
    #[OA\Get(
        path: '/wp/v2/ds_project_category',
        operationId: 'listProjectCategories',
        summary: 'List project categories',
        description: 'Public.',
        tags: ['Project Categories'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Context'),
            new OA\Parameter(ref: '#/components/parameters/Page'),
            new OA\Parameter(ref: '#/components/parameters/PerPage'),
            new OA\Parameter(ref: '#/components/parameters/Search'),
            new OA\Parameter(ref: '#/components/parameters/Exclude'),
            new OA\Parameter(ref: '#/components/parameters/Include'),
            new OA\Parameter(ref: '#/components/parameters/Slug'),
            new OA\Parameter(name: 'order', in: 'query', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc'], default: 'asc')),
            new OA\Parameter(name: 'orderby', in: 'query', schema: new OA\Schema(type: 'string', enum: ['id', 'include', 'name', 'slug', 'include_slugs', 'term_group', 'description', 'count'], default: 'name')),
            new OA\Parameter(name: 'hide_empty', in: 'query', description: 'Hide terms not assigned to any project.', schema: new OA\Schema(type: 'boolean', default: false)),
            new OA\Parameter(name: 'parent', in: 'query', description: 'Limit to terms with this parent ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'post', in: 'query', description: 'Limit to terms assigned to this project ID.', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of categories.',
                headers: [
                    new OA\Header(header: 'X-WP-Total', schema: new OA\Schema(type: 'integer')),
                    new OA\Header(header: 'X-WP-TotalPages', schema: new OA\Schema(type: 'integer')),
                ],
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/ProjectCategory'))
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
        path: '/wp/v2/ds_project_category',
        operationId: 'createProjectCategory',
        summary: 'Create a project category',
        description: 'Requires authentication with the `manage_categories` capability (taxonomy default).',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Project Categories'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                allOf: [new OA\Schema(ref: '#/components/schemas/ProjectCategoryInput')],
                required: ['name']
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Category created.', content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategory')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
        ]
    )]
    public function create(): void
    {
    }

    #[OA\Get(
        path: '/wp/v2/ds_project_category/{id}',
        operationId: 'getProjectCategory',
        summary: 'Get a project category',
        tags: ['Project Categories'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(ref: '#/components/parameters/Context'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'The category.', content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategory')),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/TermNotFound', response: 404),
        ]
    )]
    public function get(): void
    {
    }

    #[OA\Put(
        path: '/wp/v2/ds_project_category/{id}',
        operationId: 'updateProjectCategory',
        summary: 'Update a project category',
        description: 'Requires authentication. WordPress registers `POST`, `PUT` and `PATCH` on this path with the same handler; `PATCH` is documented separately, `POST` behaves identically.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Project Categories'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategoryInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated category.', content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategory')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/TermNotFound', response: 404),
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Patch(
        path: '/wp/v2/ds_project_category/{id}',
        operationId: 'patchProjectCategory',
        summary: 'Partially update a project category',
        description: 'Same handler as `PUT`: only the fields sent are changed. Requires authentication.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Project Categories'],
        parameters: [new OA\Parameter(ref: '#/components/parameters/Id')],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategoryInput')),
        responses: [
            new OA\Response(response: 200, description: 'Updated category.', content: new OA\JsonContent(ref: '#/components/schemas/ProjectCategory')),
            new OA\Response(ref: '#/components/responses/BadRequest', response: 400),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/TermNotFound', response: 404),
        ]
    )]
    public function patch(): void
    {
    }

    #[OA\Delete(
        path: '/wp/v2/ds_project_category/{id}',
        operationId: 'deleteProjectCategory',
        summary: 'Delete a project category',
        description: 'Requires authentication. Terms do not support the trash: `force=true` is mandatory.',
        security: [['cookieNonce' => []], ['applicationPassword' => []]],
        tags: ['Project Categories'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Id'),
            new OA\Parameter(name: 'force', in: 'query', required: true, description: 'Must be `true`.', schema: new OA\Schema(type: 'boolean')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Category deleted.', content: new OA\JsonContent(ref: '#/components/schemas/DeletedProjectCategory')),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/Forbidden', response: 403),
            new OA\Response(ref: '#/components/responses/TermNotFound', response: 404),
            new OA\Response(response: 501, description: '`force` missing or false (`rest_trash_not_supported`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError')),
        ]
    )]
    public function delete(): void
    {
    }
}
