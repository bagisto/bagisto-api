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
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermRestDto;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermUpdateInput;
use Webkul\BagistoApi\Admin\State\AdminMarketingSearchTermCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminMarketingSearchTermItemProvider;
use Webkul\BagistoApi\Admin\State\AdminMarketingSearchTermMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingSearchTermProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingSearchTermWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminMarketingSearchTerm',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/marketing/search-terms',
            input: AdminMarketingSearchTermCreateInput::class,
            output: AdminMarketingSearchTermRestDto::class,
            processor: AdminMarketingSearchTermProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Create a Search Term',
                description: 'Manually create a search term with an optional redirect URL for a channel and locale. Works like the Search & SEO → Search Terms create form in the admin panel.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['term', 'channel_id', 'locale'],

                                'properties' => [
                                    'term' => [
                                        'type' => 'string',
                                        'example' => 'red shirt',
                                    ],

                                    'redirect_url' => [
                                        'type' => 'string',
                                        'nullable' => true,
                                        'example' => 'https://example.com/shirts',
                                    ],

                                    'channel_id' => [
                                        'type' => 'integer',
                                        'example' => 1,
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
                        description: 'Search term created; returns the detail.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 107,
                                    'term' => 'red shirt',
                                    'results' => 0,
                                    'uses' => 0,
                                    'redirectUrl' => 'https://example.com/shirts',

                                    'channel' => [
                                        'id' => 1,
                                        'code' => 'default',
                                        'name' => 'Default',
                                    ],

                                    'locale' => 'en',
                                    'createdAt' => '2026-08-14T13:14:05+05:30',
                                    'updatedAt' => '2026-08-14T13:14:05+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/marketing/search-terms/{id}',
            input: AdminMarketingSearchTermUpdateInput::class,
            output: AdminMarketingSearchTermRestDto::class,
            provider: AdminMarketingSearchTermWriteProvider::class,
            processor: AdminMarketingSearchTermProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Update a Search Term',
                description: 'Admin can edit the term text and optional redirect URL. Counts (uses/results) are not editable.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Search term ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['term'],

                                'properties' => [
                                    'term' => [
                                        'type' => 'string',
                                        'example' => 'red shirt',
                                    ],

                                    'redirect_url' => [
                                        'type' => 'string',
                                        'nullable' => true,
                                        'example' => 'https://example.com/shirts',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Search term updated; returns the updated detail.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 106,
                                    'term' => 'Coastal Breeze QA',
                                    'results' => 1,
                                    'uses' => 3,
                                    'redirectUrl' => 'https://example.com/qa',

                                    'channel' => [
                                        'id' => 1,
                                        'code' => 'default',
                                        'name' => 'Default',
                                    ],

                                    'locale' => 'en',
                                    'createdAt' => '2026-06-03T13:14:05+05:30',
                                    'updatedAt' => '2026-06-17T12:14:07+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Search term not found.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/marketing/search-terms/{id}',
            provider: AdminMarketingSearchTermWriteProvider::class,
            processor: AdminMarketingSearchTermProcessor::class,
            requirements: ['id' => '\d+'],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Delete a Search Term',
                description: 'Deletes the search term. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Search term ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => ['message' => 'Search term deleted.'],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Not found.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/marketing/search-terms/{id}',
            provider: AdminMarketingSearchTermItemProvider::class,
            output: AdminMarketingSearchTermRestDto::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'Get a Search Term',
                description: 'One search term by ID with its channel, locale, redirect URL and use and result counts. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Search term ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Single search term.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 106,
                                    'term' => 'Coastal Breeze QA',
                                    'results' => 1,
                                    'uses' => 3,
                                    'redirectUrl' => 'https://example.com/qa',

                                    'channel' => [
                                        'id' => 1,
                                        'code' => 'default',
                                        'name' => 'Default',
                                    ],

                                    'locale' => 'en',
                                    'createdAt' => '2026-06-03T13:14:05+05:30',
                                    'updatedAt' => '2026-06-17T12:14:07+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Search term not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/marketing/search-terms',
            provider: AdminMarketingSearchTermCollectionProvider::class,
            output: AdminMarketingSearchTermRestDto::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Search & SEO'],
                summary: 'List Search Terms',
                description: 'Paginated, filterable, sortable list. Sort by uses desc for popular terms. Returns a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number', false, schema: ['type' => 'integer']),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('term', 'query', 'Term LIKE filter', false, schema: ['type' => 'string']),
                    new Model\Parameter('channel_id', 'query', 'Filter by channel id', false, schema: ['type' => 'integer']),
                    new Model\Parameter('locale', 'query', 'Filter by locale code', false, schema: ['type' => 'string']),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'term', 'uses', 'results'],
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
                                            'id' => 106,
                                            'term' => 'Coastal Breeze QA',
                                            'results' => 1,
                                            'uses' => 3,
                                            'redirectUrl' => 'https://example.com/qa',

                                            'channel' => [
                                                'id' => 1,
                                                'code' => 'default',
                                                'name' => 'Default',
                                            ],

                                            'locale' => 'en',
                                            'createdAt' => '2026-06-03T13:14:05+05:30',
                                            'updatedAt' => '2026-06-17T12:14:07+05:30',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
                                        'lastPage' => 11,
                                        'total' => 103,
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
            provider: AdminMarketingSearchTermCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'term' => ['type' => 'String'],
                'channel_id' => ['type' => 'Int'],
                'locale' => ['type' => 'String'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the search terms with cursor pagination.',
        ),
        new Query(
            provider: AdminMarketingSearchTermItemProvider::class,
            description: 'Admin search term detail by id.',
        ),
        new Mutation(
            name: 'create',
            input: AdminMarketingSearchTermCreateInput::class,
            processor: AdminMarketingSearchTermProcessor::class,
            description: 'Create a search term.',
        ),
        new Mutation(
            name: 'update',
            input: AdminMarketingSearchTermUpdateInput::class,
            processor: AdminMarketingSearchTermProcessor::class,
            description: 'Update a search term.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminMarketingSearchTermUpdateInput::class,
            processor: AdminMarketingSearchTermProcessor::class,
            description: 'Delete a search term.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of search term IDs to delete.'],
            ],
            input: AdminMarketingSearchTermMassDeleteInput::class,
            output: AdminMarketingSearchTermMassDelete::class,
            read: false,
            processor: AdminMarketingSearchTermMassDeleteProcessor::class,
            description: 'Mass-delete a batch of search terms.',
        ),
    ],
)]
class AdminMarketingSearchTerm extends EloquentModel
{
    /**
     * The table that stores the search terms.
     *
     * @var string
     */
    protected $table = 'search_terms';

    /**
     * The native types the search term attributes are cast to.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'results' => 'int',
        'uses' => 'int',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): ?int
    {
        return $this->id !== null ? (int) $this->id : null;
    }

    /**
     * Channel this term was searched in (GraphQL to-one object —
     * `channel { id _id code name }`). The belongsTo on `channel_id` consumes.
     */
    #[ApiProperty(writable: false)]
    public function channel(): BelongsTo
    {
        return $this->belongsTo(AdminMarketingChannelRef::class, 'channel_id');
    }
}
