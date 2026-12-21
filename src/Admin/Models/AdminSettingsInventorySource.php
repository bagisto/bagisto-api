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
use Webkul\BagistoApi\Admin\Dto\AdminSettingsInventorySourceCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsInventorySourceMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsInventorySourceUpdateInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminSettingsInventorySourceCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminSettingsInventorySourceItemProvider;
use Webkul\BagistoApi\Admin\State\AdminSettingsInventorySourceMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsInventorySourceProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsInventorySourceWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminSettingsInventorySource',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/settings/inventory-sources',
            input: AdminSettingsInventorySourceCreateInput::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Inventory Sources'],
                summary: 'Create a New Inventory Source',
                description: 'Creates an inventory source. `code` (letters, digits, `_` and `-`), `name`, the contact fields and the address fields are required; `priority`, `latitude`, `longitude` and `status` (0 or 1) are optional.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['code', 'name', 'contact_name', 'contact_email', 'contact_number', 'country', 'state', 'city', 'street', 'postcode'],

                                'properties' => [
                                    'code' => [
                                        'type' => 'string',
                                        'example' => 'warehouse-1',
                                    ],

                                    'name' => [
                                        'type' => 'string',
                                        'example' => 'Warehouse 1',
                                    ],

                                    'description' => [
                                        'type' => 'string',
                                        'example' => 'Primary warehouse.',
                                    ],

                                    'contact_name' => [
                                        'type' => 'string',
                                        'example' => 'Jane Doe',
                                    ],

                                    'contact_email' => [
                                        'type' => 'string',
                                        'example' => 'jane@example.com',
                                    ],

                                    'contact_number' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],

                                    'contact_fax' => [
                                        'type' => 'string',
                                        'example' => null,
                                    ],

                                    'country' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'state' => [
                                        'type' => 'string',
                                        'example' => 'CA',
                                    ],

                                    'city' => [
                                        'type' => 'string',
                                        'example' => 'Los Angeles',
                                    ],

                                    'street' => [
                                        'type' => 'string',
                                        'example' => '123 Main St',
                                    ],

                                    'postcode' => [
                                        'type' => 'string',
                                        'example' => '90001',
                                    ],

                                    'priority' => [
                                        'type' => 'integer',
                                        'example' => 0,
                                    ],

                                    'latitude' => [
                                        'type' => 'number',
                                        'format' => 'float',
                                        'example' => 34.05,
                                    ],

                                    'longitude' => [
                                        'type' => 'number',
                                        'format' => 'float',
                                        'example' => -118.24,
                                    ],

                                    'status' => [
                                        'type' => 'integer',
                                        'enum' => [0, 1],
                                        'example' => 1,
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(description: 'Inventory source created.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/settings/inventory-sources/{id}',
            input: AdminSettingsInventorySourceUpdateInput::class,
            provider: AdminSettingsInventorySourceWriteProvider::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Settings: Inventory Sources'],
                summary: 'Update an Inventory Source',
                description: 'Updates the inventory source; the fields are validated as on create. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Inventory source ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'name' => [
                                        'type' => 'string',
                                        'example' => 'Warehouse 1 (renamed)',
                                    ],

                                    'priority' => [
                                        'type' => 'integer',
                                        'example' => 5,
                                    ],

                                    'status' => [
                                        'type' => 'integer',
                                        'enum' => [0, 1],
                                        'example' => 0,
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Inventory source updated.'),
                    '404' => new Model\Response(description: 'Inventory source not found.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/settings/inventory-sources/{id}',
            provider: AdminSettingsInventorySourceWriteProvider::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            requirements: ['id' => '\d+'],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Inventory Sources'],
                summary: 'Delete an Inventory Source',
                description: 'Deletes the inventory source. Refused with `400` for the last remaining source or one that holds product stock; an unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Inventory source ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Inventory source deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => ['message' => 'Inventory source deleted successfully.'],
                            ],
                        ]),
                    ),
                    '400' => new Model\Response(description: 'Last remaining source, or referenced by product_inventories.'),
                    '404' => new Model\Response(description: 'Inventory source not found.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/settings/inventory-sources/{id}',
            provider: AdminSettingsInventorySourceItemProvider::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Settings: Inventory Sources'],
                summary: 'Get an Inventory Source',
                description: 'One inventory source by ID with its contact details, address, priority and status. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Inventory source ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Single inventory source.'),
                    '404' => new Model\Response(description: 'Inventory source not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/settings/inventory-sources',
            provider: AdminSettingsInventorySourceCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Inventory Sources'],
                summary: 'List Inventory Sources',
                description: 'Paginated, filterable, sortable list of inventory sources. Returns a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number.', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: [
                        'type' => 'integer',
                        'example' => 10,
                    ]),
                    new Model\Parameter('code', 'query', 'Filter by code (partial match).', false, schema: ['type' => 'string']),
                    new Model\Parameter('name', 'query', 'Filter by name (partial match).', false, schema: ['type' => 'string']),
                    new Model\Parameter('status', 'query', '0 or 1.', false, schema: [
                        'type' => 'integer',
                        'enum' => [0, 1],
                    ]),
                    new Model\Parameter('country', 'query', 'Exact country code.', false, schema: ['type' => 'string']),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'code', 'name', 'priority', 'status'],
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Paginated list in a `{ data, meta }` envelope.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminSettingsInventorySourceCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'code' => ['type' => 'String'],
                'name' => ['type' => 'String'],
                'status' => ['type' => 'Int'],
                'country' => ['type' => 'String'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the inventory sources with cursor pagination.',
        ),
        new Query(
            provider: AdminSettingsInventorySourceItemProvider::class,
            description: 'Admin settings inventory-source detail by id.',
        ),
        new Mutation(
            name: 'create',
            input: AdminSettingsInventorySourceCreateInput::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            description: 'Create a new inventory source.',
        ),
        new Mutation(
            name: 'update',
            input: AdminSettingsInventorySourceUpdateInput::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            description: 'Update an inventory source.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminSettingsInventorySourceUpdateInput::class,
            processor: AdminSettingsInventorySourceProcessor::class,
            description: 'Delete an inventory source.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of inventory-source IDs to delete.'],
            ],
            input: AdminSettingsInventorySourceMassDeleteInput::class,
            output: AdminSettingsInventorySourceMassDelete::class,
            read: false,
            processor: AdminSettingsInventorySourceMassDeleteProcessor::class,
            description: 'Mass-delete a batch of inventory sources.',
        ),
    ],
)]
class AdminSettingsInventorySource
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false, example: 1)]
    public ?int $id = null;

    /**
     * The code.
     */
    #[ApiProperty(writable: false, example: 'default')]
    public ?string $code = null;

    /**
     * The name.
     */
    #[ApiProperty(writable: false, example: 'Default Warehouse')]
    public ?string $name = null;

    /**
     * The description.
     */
    #[ApiProperty(writable: false, example: 'Primary fulfilment warehouse')]
    public ?string $description = null;

    /**
     * The contact name.
     */
    #[ApiProperty(writable: false, example: 'Jane Smith')]
    public ?string $contact_name = null;

    /**
     * The contact email.
     */
    #[ApiProperty(writable: false, example: 'warehouse@example.com')]
    public ?string $contact_email = null;

    /**
     * The contact number.
     */
    #[ApiProperty(writable: false, example: '+1-555-0100')]
    public ?string $contact_number = null;

    /**
     * The contact fax.
     */
    #[ApiProperty(writable: false, example: '+1-555-0101')]
    public ?string $contact_fax = null;

    /**
     * The country.
     */
    #[ApiProperty(writable: false, example: 'US')]
    public ?string $country = null;

    /**
     * The state.
     */
    #[ApiProperty(writable: false, example: 'CA')]
    public ?string $state = null;

    /**
     * The city.
     */
    #[ApiProperty(writable: false, example: 'San Francisco')]
    public ?string $city = null;

    /**
     * The street.
     */
    #[ApiProperty(writable: false, example: '123 Market St')]
    public ?string $street = null;

    /**
     * The postcode.
     */
    #[ApiProperty(writable: false, example: '94103')]
    public ?string $postcode = null;

    /**
     * The priority.
     */
    #[ApiProperty(writable: false, example: 1)]
    public ?int $priority = null;

    /**
     * The latitude.
     */
    #[ApiProperty(writable: false, example: 37.7749)]
    public ?float $latitude = null;

    /**
     * The longitude.
     */
    #[ApiProperty(writable: false, example: -122.4194)]
    public ?float $longitude = null;

    /**
     * The status.
     */
    #[ApiProperty(writable: false, example: 1)]
    public ?int $status = null;

    /**
     * The creation time.
     */
    #[ApiProperty(writable: false, example: '2026-05-25T08:15:00+00:00')]
    public ?string $created_at = null;

    /**
     * The last update time.
     */
    #[ApiProperty(writable: false, example: '2026-05-25T08:20:00+00:00')]
    public ?string $updated_at = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false, example: 'Inventory source deleted successfully.')]
    public ?string $message = null;
}
