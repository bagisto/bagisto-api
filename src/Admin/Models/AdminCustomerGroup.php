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
use Webkul\BagistoApi\Admin\Dto\AdminCustomerGroupCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminCustomerGroupMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminCustomerGroupUpdateInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCustomerGroupCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminCustomerGroupItemProvider;
use Webkul\BagistoApi\Admin\State\AdminCustomerGroupMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminCustomerGroupProcessor;
use Webkul\BagistoApi\Admin\State\AdminCustomerGroupWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCustomerGroup',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/customers/groups',
            input: AdminCustomerGroupCreateInput::class,
            processor: AdminCustomerGroupProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin Customers: Groups'],
                summary: 'Create a New Customer Group',
                description: 'New groups are always created with is_user_defined=1 (system groups cannot be created via API).',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['code', 'name'],

                                'properties' => [
                                    'code' => [
                                        'type' => 'string',
                                        'example' => 'vip_buyers',
                                    ],

                                    'name' => [
                                        'type' => 'string',
                                        'example' => 'VIP Buyers',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Customer group created.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5, 'code' => 'vip_buyers', 'name' => 'VIP Buyers',
                                    'isUserDefined' => 1, 'customersCount' => null,
                                    'createdAt' => '2026-06-24T10:15:00+00:00', 'updatedAt' => '2026-06-24T10:15:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/customers/groups/{id}',
            input: AdminCustomerGroupUpdateInput::class,
            provider: AdminCustomerGroupWriteProvider::class,
            processor: AdminCustomerGroupProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Customers: Groups'],
                summary: 'Update a Customer Group',
                description: 'System groups refuse code/is_user_defined changes (`422`). Only name can be updated for system groups.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Customer group ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'code' => ['type' => 'string'],
                                    'name' => ['type' => 'string'],
                                ],
                            ],

                            'example' => [
                                'name' => 'General Customers',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Customer group updated.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5, 'code' => 'vip_buyers', 'name' => 'VIP Buyers',
                                    'isUserDefined' => 1, 'customersCount' => null,
                                    'createdAt' => '2026-05-01T09:00:00+00:00', 'updatedAt' => '2026-06-24T10:15:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'Validation failure or immutable system-group field.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/customers/groups/{id}',
            provider: AdminCustomerGroupWriteProvider::class,
            processor: AdminCustomerGroupProcessor::class,
            requirements: ['id' => '\d+'],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Customers: Groups'],
                summary: 'Delete a Customer Group',
                description: 'Refuses if the group is a system group (is_user_defined=0) or has customers attached (`400`).',
                parameters: [
                    new Model\Parameter('id', 'path', 'Customer group ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Customer group deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => ['message' => 'Customer group deleted successfully.'],
                            ],
                        ]),
                    ),
                    '400' => new Model\Response(description: 'Refused — system group or has attached customers.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/customers/groups/{id}',
            provider: AdminCustomerGroupItemProvider::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Customers: Groups'],
                summary: 'Get a Customer Group',
                description: 'One customer group by ID, with whether it is user-defined and how many customers belong to it. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Customer group ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Customer group detail (with customersCount).',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5, 'code' => 'wholesale', 'name' => 'Wholesale',
                                    'isUserDefined' => 1, 'customersCount' => 12,
                                    'createdAt' => '2026-05-01T09:00:00+00:00', 'updatedAt' => '2026-06-20T14:30:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Customer group not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/customers/groups',
            provider: AdminCustomerGroupCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Customers: Groups'],
                summary: 'List Customer Groups',
                description: 'Paginated, filterable, sortable list. Returns a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number', false, schema: ['type' => 'integer']),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('code', 'query', 'Filter by code (partial).', false, schema: ['type' => 'string']),
                    new Model\Parameter('name', 'query', 'Filter by name (partial).', false, schema: ['type' => 'string']),
                    new Model\Parameter('is_user_defined', 'query', 'Filter by system/user-defined flag (0/1).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'code', 'name'],
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Paginated customer groups in a `{ data, meta }` envelope.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 5, 'code' => 'wholesale', 'name' => 'Wholesale',
                                            'isUserDefined' => 1, 'customersCount' => null,
                                            'createdAt' => '2026-05-01T09:00:00+00:00', 'updatedAt' => '2026-06-20T14:30:00+00:00',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
                                        'lastPage' => 1,
                                        'total' => 1,
                                        'from' => 1,
                                        'to' => 1,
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
            provider: AdminCustomerGroupCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'code' => ['type' => 'String'],
                'name' => ['type' => 'String'],
                'is_user_defined' => ['type' => 'Int'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the customer groups with cursor pagination.',
        ),
        new Query(
            provider: AdminCustomerGroupItemProvider::class,
            description: 'Admin customer group detail by id.',
        ),
        new Mutation(
            name: 'create',
            input: AdminCustomerGroupCreateInput::class,
            processor: AdminCustomerGroupProcessor::class,
            description: 'Create a new customer group.',
        ),
        new Mutation(
            name: 'update',
            input: AdminCustomerGroupUpdateInput::class,
            processor: AdminCustomerGroupProcessor::class,
            description: 'Update a customer group.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminCustomerGroupUpdateInput::class,
            processor: AdminCustomerGroupProcessor::class,
            description: 'Delete a customer group.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable'],
            ],
            input: AdminCustomerGroupMassDeleteInput::class,
            output: AdminCustomerGroupMassDelete::class,
            read: false,
            processor: AdminCustomerGroupMassDeleteProcessor::class,
        ),
    ],
)]
class AdminCustomerGroup
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The code.
     */
    #[ApiProperty(writable: false)]
    public ?string $code = null;

    /**
     * The name.
     */
    #[ApiProperty(writable: false)]
    public ?string $name = null;

    /**
     * The is user defined.
     */
    #[ApiProperty(writable: false)]
    public ?int $is_user_defined = null;

    /**
     * Detail-only — null on listing rows.
     */
    #[ApiProperty(writable: false)]
    public ?int $customers_count = null;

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

    /**
     * Success signal — populated only on the delete mutation result.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;
}
