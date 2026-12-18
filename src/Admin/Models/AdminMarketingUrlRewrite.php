<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingUrlRewriteCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingUrlRewriteMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingUrlRewriteUpdateInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminMarketingUrlRewriteCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminMarketingUrlRewriteItemProvider;
use Webkul\BagistoApi\Admin\State\AdminMarketingUrlRewriteMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingUrlRewriteProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingUrlRewriteWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminMarketingUrlRewrite',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/marketing/url-rewrites',
            input: AdminMarketingUrlRewriteCreateInput::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Create a URL Rewrite',
                description: 'Creates a URL rewrite. `entity_type` (product, category or cms_page), `request_path`, `target_path`, `redirect_type` (301 or 302) and an existing `locale` code are required.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['entity_type', 'request_path', 'target_path', 'redirect_type', 'locale'],

                                'properties' => [
                                    'entity_type' => [
                                        'type' => 'string',
                                        'enum' => ['product', 'category', 'cms_page'],
                                        'example' => 'product',
                                    ],

                                    'request_path' => [
                                        'type' => 'string',
                                        'example' => 'old-path',
                                    ],

                                    'target_path' => [
                                        'type' => 'string',
                                        'example' => 'new-path',
                                    ],

                                    'redirect_type' => [
                                        'type' => 'string',
                                        'enum' => ['301', '302'],
                                        'example' => '301',
                                    ],

                                    'locale' => [
                                        'type' => 'string',
                                        'example' => 'en',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'URL rewrite created.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 118,
                                    'entityType' => 'cms_page',
                                    'requestPath' => 'cms-test',
                                    'targetPath' => 'testing',
                                    'redirectType' => '301',
                                    'locale' => 'en',
                                    'createdAt' => '2026-06-23T12:32:58+05:30',
                                    'updatedAt' => '2026-06-23T12:32:58+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/marketing/url-rewrites/{id}',
            input: AdminMarketingUrlRewriteUpdateInput::class,
            provider: AdminMarketingUrlRewriteWriteProvider::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Update a URL Rewrite',
                description: 'Updates the URL rewrite; the fields are validated as on create. An unknown ID answers `404`.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'entity_type' => [
                                        'type' => 'string',
                                        'enum' => ['product', 'category', 'cms_page'],
                                        'example' => 'product',
                                    ],

                                    'request_path' => [
                                        'type' => 'string',
                                        'example' => 'old-path',
                                    ],

                                    'target_path' => [
                                        'type' => 'string',
                                        'example' => 'new-path',
                                    ],

                                    'redirect_type' => [
                                        'type' => 'string',
                                        'enum' => ['301', '302'],
                                        'example' => '301',
                                    ],

                                    'locale' => [
                                        'type' => 'string',
                                        'example' => 'en',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'URL rewrite updated.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 118,
                                    'entityType' => 'cms_page',
                                    'requestPath' => 'cms-test',
                                    'targetPath' => 'testing',
                                    'redirectType' => '301',
                                    'locale' => 'en',
                                    'createdAt' => '2026-06-23T12:32:58+05:30',
                                    'updatedAt' => '2026-06-23T12:32:58+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'URL rewrite not found.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/marketing/url-rewrites/{id}',
            provider: AdminMarketingUrlRewriteWriteProvider::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            requirements: ['id' => '\d+'],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Delete a URL Rewrite',
                description: 'Deletes the URL rewrite. An unknown ID answers `404`.',
                responses: [
                    '200' => new Model\Response(
                        description: 'URL rewrite deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'message' => 'URL rewrite deleted.',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'URL rewrite not found.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/marketing/url-rewrites/{id}',
            requirements: ['id' => '\d+'],
            provider: AdminMarketingUrlRewriteItemProvider::class,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Get a URL Rewrite',
                description: 'One URL rewrite by ID with its entity type, paths, redirect type and locale. An unknown ID answers `404`.',
                responses: [
                    '200' => new Model\Response(
                        description: 'Single URL rewrite.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 118,
                                    'entityType' => 'cms_page',
                                    'requestPath' => 'cms-test',
                                    'targetPath' => 'testing',
                                    'redirectType' => '301',
                                    'locale' => 'en',
                                    'createdAt' => '2026-06-23T12:32:58+05:30',
                                    'updatedAt' => '2026-06-23T12:32:58+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'URL rewrite not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/marketing/url-rewrites',
            provider: AdminMarketingUrlRewriteCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'List URL Rewrites',
                description: 'Filters: entity_type, request_path (LIKE), redirect_type, locale. Sort: id (default desc), entity_type, locale, redirect_type.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number.', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: [
                        'type' => 'integer',
                        'example' => 10,
                    ]),
                    new Model\Parameter('entity_type', 'query', 'Entity type filter (product|category|cms_page).', false, schema: ['type' => 'string']),
                    new Model\Parameter('request_path', 'query', 'Partial match on request_path.', false, schema: ['type' => 'string']),
                    new Model\Parameter('redirect_type', 'query', 'Redirect type filter (301|302).', false, schema: ['type' => 'string']),
                    new Model\Parameter('locale', 'query', 'Locale filter.', false, schema: ['type' => 'string']),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'entity_type', 'locale', 'redirect_type'],
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Paginated list in a `{ data, meta }` envelope.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 118,
                                            'entityType' => 'cms_page',
                                            'requestPath' => 'cms-test',
                                            'targetPath' => 'testing',
                                            'redirectType' => '301',
                                            'locale' => 'en',
                                            'createdAt' => '2026-06-23T12:32:58+05:30',
                                            'updatedAt' => '2026-06-23T12:32:58+05:30',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
                                        'lastPage' => 8,
                                        'total' => 78,
                                        'from' => 1,
                                        'to' => 10,
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminMarketingUrlRewriteCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'entity_type' => ['type' => 'String'],
                'request_path' => ['type' => 'String'],
                'redirect_type' => ['type' => 'String'],
                'locale' => ['type' => 'String'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the URL rewrites with cursor pagination.',
        ),
        new Query(
            provider: AdminMarketingUrlRewriteItemProvider::class,
            description: 'Admin URL rewrite detail by id.',
        ),
        new Mutation(
            name: 'create',
            input: AdminMarketingUrlRewriteCreateInput::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            description: 'Create a URL rewrite.',
        ),
        new Mutation(
            name: 'update',
            input: AdminMarketingUrlRewriteUpdateInput::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            description: 'Update a URL rewrite.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminMarketingUrlRewriteUpdateInput::class,
            processor: AdminMarketingUrlRewriteProcessor::class,
            description: 'Delete a URL rewrite.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of URL rewrite IDs to delete.'],
            ],
            input: AdminMarketingUrlRewriteMassDeleteInput::class,
            output: AdminMarketingUrlRewriteMassDelete::class,
            read: false,
            processor: AdminMarketingUrlRewriteMassDeleteProcessor::class,
            description: 'Mass-delete a batch of URL rewrites.',
        ),
    ],
)]
class AdminMarketingUrlRewrite
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The entity type.
     */
    #[ApiProperty(writable: false)]
    public ?string $entity_type = null;

    /**
     * The request path.
     */
    #[ApiProperty(writable: false)]
    public ?string $request_path = null;

    /**
     * The target path.
     */
    #[ApiProperty(writable: false)]
    public ?string $target_path = null;

    /**
     * The redirect type.
     */
    #[ApiProperty(writable: false)]
    public ?string $redirect_type = null;

    /**
     * The locale.
     */
    #[ApiProperty(writable: false)]
    public ?string $locale = null;

    /**
     * The creation time.
     */
    #[ApiProperty(writable: false)]
    public ?string $created_at = null;

    /**
     * The last update time.
     */
    #[ApiProperty(writable: false)]
    public ?string $updated_at = null;
}
