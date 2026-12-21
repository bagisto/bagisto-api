<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\State\AdminReturnReasonProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminReturnReason',
    paginationEnabled: false,
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/rma/requests/resolution-reasons',
            provider: AdminReturnReasonProvider::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: RMA'],
                summary: 'List Active Return Reasons for a Resolution Type',
                description: 'Reasons available when creating a return, filtered by `?resolution_type=return|cancel_items`.',
                parameters: [
                    new Model\Parameter('resolution_type', 'query', 'return | cancel_items', true, schema: [
                        'type' => 'string',
                        'enum' => ['return', 'cancel_items'],
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Active reasons for the resolution type.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 2,
                                        'title' => 'Damaged product',
                                        'position' => 1,
                                    ], [
                                        'id' => 3,
                                        'title' => 'Wrong item delivered',
                                        'position' => 2,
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
            provider: AdminReturnReasonProvider::class,
            paginationType: 'cursor',
            description: 'The active return reasons offered for `resolutionType` (`return` or `cancel_items`), as a plain list (not paginated). Requires the `sales.rma.requests.create` permission; any other resolution type is an error.',
            args: [
                'resolutionType' => [
                    'type' => 'String!',
                    'description' => 'One of `return` or `cancel_items`.',
                ],
            ],
        ),
    ],
)]
class AdminReturnReason
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: true)]
    public ?int $id = null;

    /**
     * The title.
     */
    public ?string $title = null;

    /**
     * The position.
     */
    public ?int $position = null;
}
