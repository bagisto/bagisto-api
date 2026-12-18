<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Webkul\BagistoApi\Resolver\BaseQueryItemResolver;
use Webkul\BagistoApi\State\CountryStateCollectionProvider;
use Webkul\BagistoApi\State\CountryStateQueryProvider;
use Webkul\Core\Models\CountryState as BaseCountryState;

#[ApiResource(
    routePrefix: '/api/shop',
    uriTemplate: '/countries/{country_id}/states',
    uriVariables: [
        'country_id' => new Link(
            fromClass: Country::class,
            fromProperty: 'states',
            identifiers: ['id']
        ),
    ],
    operations: [
        new GetCollection(
            openapi: new Operation(
                tags: ['Countries'],
                summary: 'List States for a Country',
                description: 'Returns the states of the given country. Each state\'s `translations` are IRIs.',
                responses: [
                    '200' => new Response(
                        description: 'List of states.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 1,
                                        'countryId' => 244,
                                        'countryCode' => 'US',
                                        'code' => 'AL',
                                        'defaultName' => 'Alabama',

                                        'translations' => [
                                            '/api/shop/country-state-translations/1',
                                            '/api/shop/country-state-translations/569',
                                        ],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
#[ApiResource(
    routePrefix: '/api/shop',
    uriTemplate: '/countries/{country_id}/states/{id}',
    uriVariables: [
        'country_id' => new Link(
            fromClass: Country::class,
            fromProperty: 'states',
            identifiers: ['id']
        ),
        'id' => new Link(fromClass: CountryState::class),
    ],
    operations: [
        new Get(
            provider: CountryStateQueryProvider::class,
            openapi: new Operation(
                tags: ['Countries'],
                summary: 'Get a State of a Country by ID',
                description: 'Returns one state scoped to the given country.',
                responses: [
                    '200' => new Response(
                        description: 'The state.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1,
                                    'countryId' => 244,
                                    'countryCode' => 'US',
                                    'code' => 'AL',
                                    'defaultName' => 'Alabama',

                                    'translations' => [
                                        '/api/shop/country-state-translations/1',
                                        '/api/shop/country-state-translations/569',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'State not found for this country.'),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CountryState',
    uriTemplate: '/country-states',
    operations: [
        new GetCollection(
            openapi: new Operation(
                tags: ['Countries'],
                summary: 'List All Country States',
                description: 'Returns all states across every country. Each state\'s `translations` are IRIs.',
                responses: [
                    '200' => new Response(
                        description: 'List of states.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 1,
                                        'countryId' => 244,
                                        'countryCode' => 'US',
                                        'code' => 'AL',
                                        'defaultName' => 'Alabama',

                                        'translations' => [
                                            '/api/shop/country-state-translations/1',
                                            '/api/shop/country-state-translations/569',
                                        ],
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
            provider: CountryStateCollectionProvider::class,
            description: 'The states of country `countryId` (required), ordered by ID. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 10 and is not capped, and `first: 0` returns an empty page.',
            paginationType: 'cursor',
            args: [
                'countryId' => [
                    'type' => 'Int!',
                    'description' => 'Filter states by country ID (required).',
                ],

                'first' => [
                    'type' => 'Int',
                    'description' => 'Limit results (forward pagination).',
                ],

                'last' => [
                    'type' => 'Int',
                    'description' => 'Limit results (backward pagination).',
                ],

                'after' => [
                    'type' => 'String',
                    'description' => 'Cursor for forward pagination.',
                ],

                'before' => [
                    'type' => 'String',
                    'description' => 'Cursor for backward pagination.',
                ],
            ]
        ),
    ]
)]
#[ApiResource(
    routePrefix: '/api/shop',
    uriTemplate: '/country-states/{id}',
    operations: [
        new Get(
            provider: CountryStateQueryProvider::class,
            openapi: new Operation(
                tags: ['Countries'],
                summary: 'Get a Country State by ID',
                description: 'Returns one state by its global ID.',
                responses: [
                    '200' => new Response(
                        description: 'The state.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1,
                                    'countryId' => 244,
                                    'countryCode' => 'US',
                                    'code' => 'AL',
                                    'defaultName' => 'Alabama',

                                    'translations' => [
                                        '/api/shop/country-state-translations/1',
                                        '/api/shop/country-state-translations/569',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'State not found.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: BaseQueryItemResolver::class,
            description: 'One country state. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
    ]
)]
class CountryState extends BaseCountryState {}
