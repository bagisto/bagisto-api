<?php

namespace Webkul\BagistoApi\Models;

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
use Webkul\BagistoApi\Dto\CustomerAddressInput;
use Webkul\BagistoApi\Resolver\BaseQueryItemResolver;
use Webkul\BagistoApi\State\CustomerAddressItemProvider;
use Webkul\BagistoApi\State\CustomerAddressProvider;
use Webkul\BagistoApi\State\CustomerAddressTokenProcessor;
use Webkul\Customer\Models\CustomerAddress as CustomerAddressModel;

#[ApiResource(
    routePrefix: '/api/shop',
    uriTemplate: '/customer-addresses/{id}',
    operations: [
        new GetCollection(
            uriTemplate: '/customer-addresses',
            provider: CustomerAddressProvider::class,
            openapi: new Model\Operation(
                tags: ['Customer Addresses'],
                summary: 'Get All Customer Addresses',
                description: 'Returns all addresses of the authenticated customer.',
                responses: [
                    '200' => new Model\Response(
                        description: 'List of customer addresses.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 5563,
                                        'addressType' => 'customer',
                                        'firstName' => 'Api',
                                        'lastName' => 'Addr',
                                        'companyName' => 'Acme Inc.',
                                        'address' => '123 Main St',
                                        'city' => 'New York',
                                        'state' => 'NY',
                                        'country' => 'US',
                                        'postcode' => '10001',
                                        'email' => 'api@example.com',
                                        'phone' => '1234567890',
                                        'vatId' => 'GB123456789',
                                        'defaultAddress' => true,
                                        'useForShipping' => false,
                                        'createdAt' => '2026-07-02T11:16:28+05:30',
                                        'updatedAt' => '2026-07-02T11:16:28+05:30',
                                        'name' => 'Api Addr',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
                parameters: [
                    new Model\Parameter(
                        name: 'sort',
                        in: 'query',
                        description: 'Column to sort by: `id` (default) or `created_at`. Compound form also accepted, e.g. `created_at-desc`.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['id', 'created_at', 'id-asc', 'id-desc', 'created_at-asc', 'created_at-desc'],
                        ],
                    ),
                    new Model\Parameter(
                        name: 'order',
                        in: 'query',
                        description: 'Sort direction: `asc` (default) or `desc`. Use `desc` to show the most recently added addresses first.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['asc', 'desc'],
                        ],
                    ),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/customer-addresses/{id}',
            provider: CustomerAddressItemProvider::class,
            openapi: new Model\Operation(
                tags: ['Customer Addresses'],
                summary: 'Get a Customer Address',
                description: 'Returns a specific address by ID.',
                responses: [
                    '200' => new Model\Response(
                        description: 'A customer address.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5563,
                                    'addressType' => 'customer',
                                    'firstName' => 'Api',
                                    'lastName' => 'Addr',
                                    'companyName' => 'Acme Inc.',
                                    'address' => '123 Main St',
                                    'city' => 'New York',
                                    'state' => 'NY',
                                    'country' => 'US',
                                    'postcode' => '10001',
                                    'email' => 'api@example.com',
                                    'phone' => '1234567890',
                                    'vatId' => 'GB123456789',
                                    'defaultAddress' => true,
                                    'useForShipping' => false,
                                    'createdAt' => '2026-07-02T11:16:28+05:30',
                                    'updatedAt' => '2026-07-02T11:16:28+05:30',
                                    'name' => 'Api Addr',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/customer-addresses',
            input: CustomerAddressInput::class,
            processor: CustomerAddressTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Customer Addresses'],
                summary: 'Create a Customer Address',
                description: 'Create a new address for the authenticated customer.',
                requestBody: new Model\RequestBody(
                    description: 'Address data.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['firstName', 'lastName', 'email', 'phone', 'address1', 'city', 'state', 'postcode', 'country'],

                                'properties' => [
                                    'firstName' => [
                                        'type' => 'string',
                                        'example' => 'John',
                                    ],

                                    'lastName' => [
                                        'type' => 'string',
                                        'example' => 'Doe',
                                    ],

                                    'companyName' => [
                                        'type' => 'string',
                                        'example' => 'Acme Inc.',
                                    ],

                                    'vatId' => [
                                        'type' => 'string',
                                        'example' => 'GB123456789',
                                    ],

                                    'email' => [
                                        'type' => 'string',
                                        'format' => 'email',
                                        'example' => 'john@example.com',
                                    ],

                                    'phone' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],

                                    'address1' => [
                                        'type' => 'string',
                                        'example' => '123 Main St',
                                    ],

                                    'address2' => [
                                        'type' => 'string',
                                        'example' => 'Apt 4B',
                                    ],

                                    'city' => [
                                        'type' => 'string',
                                        'example' => 'New York',
                                    ],

                                    'state' => [
                                        'type' => 'string',
                                        'example' => 'NY',
                                    ],

                                    'postcode' => [
                                        'type' => 'string',
                                        'example' => '10001',
                                    ],

                                    'country' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'defaultAddress' => [
                                        'type' => 'boolean',
                                        'example' => true,
                                        'description' => 'Set as default address.',
                                    ],
                                ],
                            ],

                            'example' => [
                                'company_name' => 'Acme Inc.',
                                'first_name' => 'Api',
                                'last_name' => 'Addr',
                                'vat_id' => 'GB123456789',
                                'address' => '123 Main St',
                                'city' => 'New York',
                                'state' => 'NY',
                                'country' => 'US',
                                'postcode' => '10001',
                                'phone' => '1234567890',
                                'email' => 'api@example.com',
                                'default_address' => true,
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Address created.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5563,
                                    'addressId' => 5563,
                                    'firstName' => 'Api',
                                    'lastName' => 'Addr',
                                    'companyName' => 'Acme Inc.',
                                    'vatId' => 'GB123456789',
                                    'email' => 'api@example.com',
                                    'phone' => '1234567890',
                                    'address1' => null,
                                    'address2' => null,
                                    'country' => 'US',
                                    'state' => 'NY',
                                    'city' => 'New York',
                                    'postcode' => '10001',
                                    'defaultAddress' => true,
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/customer-addresses/{id}',
            input: CustomerAddressInput::class,
            processor: CustomerAddressTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Customer Addresses'],
                summary: 'Update a Customer Address',
                description: 'Update an existing address. Include addressId in the body.',
                requestBody: new Model\RequestBody(
                    description: 'Address fields to update.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'firstName' => [
                                        'type' => 'string',
                                        'example' => 'John',
                                    ],

                                    'lastName' => [
                                        'type' => 'string',
                                        'example' => 'Doe',
                                    ],

                                    'companyName' => [
                                        'type' => 'string',
                                        'example' => 'Acme Inc.',
                                    ],

                                    'vatId' => [
                                        'type' => 'string',
                                        'example' => 'GB123456789',
                                    ],

                                    'email' => [
                                        'type' => 'string',
                                        'format' => 'email',
                                        'example' => 'john@example.com',
                                    ],

                                    'phone' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],

                                    'address1' => [
                                        'type' => 'string',
                                        'example' => '456 Oak Ave',
                                    ],

                                    'address2' => [
                                        'type' => 'string',
                                        'example' => 'Suite 100',
                                    ],

                                    'city' => [
                                        'type' => 'string',
                                        'example' => 'Los Angeles',
                                    ],

                                    'state' => [
                                        'type' => 'string',
                                        'example' => 'CA',
                                    ],

                                    'postcode' => [
                                        'type' => 'string',
                                        'example' => '90001',
                                    ],

                                    'country' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'defaultAddress' => [
                                        'type' => 'boolean',
                                        'example' => false,
                                        'description' => 'Set as default address.',
                                    ],
                                ],
                            ],

                            'example' => [
                                'city' => 'Boston',
                                'phone' => '5551112222',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Address updated.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5563,
                                    'addressId' => 5563,
                                    'firstName' => 'Api',
                                    'lastName' => 'Addr',
                                    'companyName' => 'Acme Inc.',
                                    'vatId' => 'GB123456789',
                                    'email' => 'api@example.com',
                                    'phone' => '5551112222',
                                    'address1' => null,
                                    'address2' => null,
                                    'country' => 'US',
                                    'state' => 'NY',
                                    'city' => 'Boston',
                                    'postcode' => '10001',
                                    'defaultAddress' => true,
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/customer-addresses/{id}',
            processor: CustomerAddressTokenProcessor::class,
            openapi: new Model\Operation(
                tags: ['Customer Addresses'],
                summary: 'Delete a Customer Address',
                description: 'Delete an address by ID.',
                responses: [
                    '204' => new Model\Response(description: 'Address deleted.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: BaseQueryItemResolver::class,
            description: 'One saved address of the authenticated customer. Another customer\'s address is refused. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: CustomerAddressProvider::class,
            description: 'The authenticated customer\'s saved addresses. `sort` is `id` or `created_at` (or `column-asc`/`column-desc`) and `order` is `asc` (default) or `desc`. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 10 and is capped at 50, and `first: 0` returns an empty page.',
            paginationPartial: false,
            paginationType: 'cursor',
            extraArgs: [
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
        ),
        new Mutation(
            name: 'create',
            args: [
                'firstName' => ['type' => 'String'],
                'lastName' => ['type' => 'String'],
                'companyName' => ['type' => 'String'],
                'vatId' => ['type' => 'String'],
                'email' => ['type' => 'String'],
                'phone' => ['type' => 'String'],

                'address1' => [
                    'type' => 'String',
                    'description' => 'First address line.',
                ],

                'address2' => [
                    'type' => 'String',
                    'description' => 'Second address line.',
                ],

                'country' => ['type' => 'String'],
                'state' => ['type' => 'String'],
                'city' => ['type' => 'String'],
                'postcode' => ['type' => 'String'],

                'defaultAddress' => [
                    'type' => 'Boolean',
                    'description' => 'True to make it the default address.',
                ],
            ],
            input: CustomerAddressInput::class,
            output: CustomerAddressInput::class,
            processor: CustomerAddressTokenProcessor::class,
            description: 'Add an address for the authenticated customer.',
        ),
        new Mutation(
            name: 'update',
            args: [
                'addressId' => [
                    'type' => 'Int!',
                    'description' => 'The ID of the address to update.',
                ],

                'firstName' => ['type' => 'String'],
                'lastName' => ['type' => 'String'],
                'companyName' => ['type' => 'String'],
                'vatId' => ['type' => 'String'],
                'email' => ['type' => 'String'],
                'phone' => ['type' => 'String'],

                'address1' => [
                    'type' => 'String',
                    'description' => 'First address line.',
                ],

                'address2' => [
                    'type' => 'String',
                    'description' => 'Second address line.',
                ],

                'country' => ['type' => 'String'],
                'state' => ['type' => 'String'],
                'city' => ['type' => 'String'],
                'postcode' => ['type' => 'String'],

                'defaultAddress' => [
                    'type' => 'Boolean',
                    'description' => 'True to make it the default address.',
                ],
            ],
            input: CustomerAddressInput::class,
            output: CustomerAddressInput::class,
            processor: CustomerAddressTokenProcessor::class,
            description: 'Update one of the authenticated customer\'s addresses. Send only the fields to change.',
        ),
        new Mutation(
            name: 'delete',
            args: [
                'addressId' => [
                    'type' => 'Int!',
                    'description' => 'The ID of the address to delete.',
                ],
            ],
            input: CustomerAddressInput::class,
            output: CustomerAddressInput::class,
            processor: CustomerAddressTokenProcessor::class,
            description: 'Delete one of the authenticated customer\'s addresses.',
        ),
    ]
)]
class CustomerAddress extends CustomerAddressModel {}
