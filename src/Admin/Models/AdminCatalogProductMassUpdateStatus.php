<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminCatalogProductMassUpdateStatusInput;
use Webkul\BagistoApi\Admin\State\AdminCatalogProductMassUpdateStatusProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCatalogProductMassUpdateStatus',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/catalog/products/mass-update-status',
            input: AdminCatalogProductMassUpdateStatusInput::class,
            processor: AdminCatalogProductMassUpdateStatusProcessor::class,
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Catalog: Products'],
                summary: 'Mass Update Catalog Product Status',
                description: 'Sets the status of a batch of products to the given value (0 or 1). Each product is updated on its own and fires `catalog.product.update.before` and `catalog.product.update.after`.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['indices', 'value'],

                                'properties' => [
                                    'indices' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'example' => [12, 18],
                                    ],

                                    'value' => [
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
                    '200' => new Model\Response(
                        description: 'Products updated.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'updated' => [12, 18],
                                    'message' => 'Products status updated successfully.',
                                ],
                            ],
                        ]),
                    ),
                    '400' => new Model\Response(description: 'Empty or malformed indices, or value not 0/1.'),
                    '401' => new Model\Response(description: 'Missing or invalid admin token.'),
                    '403' => new Model\Response(description: 'Admin role lacks catalog.products.edit.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class AdminCatalogProductMassUpdateStatus
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The ids of the products whose status was updated.
     *
     * @var int[]|null
     */
    #[ApiProperty(writable: false)]
    public ?array $updated = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;
}
