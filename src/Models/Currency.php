<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Webkul\BagistoApi\Resolver\BaseQueryItemResolver;
use Webkul\BagistoApi\State\CursorAwareCollectionProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    operations: [
        new Get(
            openapi: new Operation(
                tags: ['Currencies'],
                summary: 'Get a Currency by ID',
                description: 'Returns one store currency.',
                responses: [
                    '200' => new Response(
                        description: 'The currency.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1,
                                    'code' => 'USD',
                                    'name' => 'US Dollar',
                                    'symbol' => '$',
                                    'decimal' => 2,
                                    'groupSeparator' => ',',
                                    'decimalSeparator' => '.',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'Currency not found.'),
                ],
            ),
        ),
        new GetCollection(
            paginationClientItemsPerPage: true,
            openapi: new Operation(
                tags: ['Currencies'],
                summary: 'List Currencies',
                description: 'Returns all store currencies.',
                responses: [
                    '200' => new Response(
                        description: 'List of currencies.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 1,
                                        'code' => 'USD',
                                        'name' => 'US Dollar',
                                        'symbol' => '$',
                                        'decimal' => 2,
                                        'groupSeparator' => ',',
                                        'decimalSeparator' => '.',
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
        new Query(
            resolver: BaseQueryItemResolver::class,
            description: 'One currency. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: CursorAwareCollectionProvider::class,
            description: 'Every currency set up in the store, ordered by ID; the current channel\'s currencies are on the channel. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 10 and is capped at 50, and `first: 0` returns an empty page.',
        ),
    ]
)]
class Currency extends \Webkul\Core\Models\Currency
{
    /**
     * API Platform identifier.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): int
    {
        return $this->id;
    }
}
