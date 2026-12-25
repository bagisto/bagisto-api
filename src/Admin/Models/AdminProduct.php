<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminProductProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminProduct',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/products',
            provider: AdminProductProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Search Products',
                description: 'Paginated, filterable product list for admin pickers. Returns ALL statuses (disabled/draft included) unless filtered. Supports booking products. Returns slim rows in a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('per_page', 'query', 'Items per page (max 50, default 30)', false, schema: [
                        'type' => 'integer',
                        'example' => 30,
                    ]),
                    new Model\Parameter('query', 'query', 'Search term — matches product name OR SKU (partial match).', false, schema: ['type' => 'string']),
                    new Model\Parameter('sku', 'query', 'Exact SKU match.', false, schema: ['type' => 'string']),
                    new Model\Parameter('type', 'query', 'Filter by product type.', false, schema: [
                        'type' => 'string',
                        'enum' => ['simple', 'configurable', 'bundle', 'downloadable', 'grouped', 'virtual', 'booking'],
                    ]),
                    new Model\Parameter('status', 'query', 'Filter by status (0=disabled, 1=enabled).', false, schema: [
                        'type' => 'integer',
                        'enum' => [0, 1],
                    ]),
                    new Model\Parameter('categoryId', 'query', 'Filter by category ID.', false, schema: ['type' => 'integer']),
                    new Model\Parameter('channel', 'query', 'Channel code for value resolution.', false, schema: ['type' => 'string']),
                    new Model\Parameter('locale', 'query', 'Locale code for value resolution.', false, schema: ['type' => 'string']),
                    new Model\Parameter('sort', 'query', 'Sort field.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'sku', 'created_at', 'updated_at'],
                        'example' => 'created_at',
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                        'example' => 'desc',
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Paginated list of admin product rows in a `{ data, meta }` envelope.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 142,
                                            'sku' => 'SP-001',
                                            'type' => 'simple',
                                            'name' => 'Classic Watch',
                                            'status' => 1,
                                            'price' => 99.99,
                                            'formattedPrice' => '$99.99',
                                            'baseImageUrl' => 'http://localhost:8000/cache/medium/products/142/image.webp',
                                            'isSaleable' => true,
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 30,
                                        'lastPage' => 8,
                                        'total' => 231,
                                        'from' => 1,
                                        'to' => 30,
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
            provider: AdminProductProvider::class,
            paginationType: 'cursor',
            description: 'Admin product search (cursor pagination). Args: first, after, query, sku, type, status, categoryId, channel, locale.',
            extraArgs: [
                'query' => ['type' => 'String'],
                'sku' => ['type' => 'String'],
                'type' => ['type' => 'String'],
                'status' => ['type' => 'Int'],
                'categoryId' => ['type' => 'Int'],
                'channel' => ['type' => 'String'],
                'locale' => ['type' => 'String'],
            ],
        ),
    ]
)]
class AdminProduct
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The sku.
     */
    #[ApiProperty(writable: false)]
    public ?string $sku = null;

    /**
     * The type.
     */
    #[ApiProperty(writable: false)]
    public ?string $type = null;

    /**
     * The name.
     */
    #[ApiProperty(writable: false)]
    public ?string $name = null;

    /**
     * The status.
     */
    #[ApiProperty(writable: false)]
    public ?int $status = null;

    /**
     * The price.
     */
    #[ApiProperty(writable: false)]
    public ?float $price = null;

    /**
     * The formatted price.
     */
    #[ApiProperty(writable: false)]
    public ?string $formatted_price = null;

    /**
     * The base image url.
     */
    #[ApiProperty(writable: false)]
    public ?string $base_image_url = null;

    /**
     * The is saleable.
     */
    #[ApiProperty(writable: false)]
    public ?bool $is_saleable = null;
}
