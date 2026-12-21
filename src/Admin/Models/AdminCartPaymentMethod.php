<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCartPaymentMethodsProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCartPaymentMethod',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/carts/{id}/payment-methods',
            uriVariables: [
                'id' => new Link(fromClass: AdminCart::class),
            ],
            provider: AdminCartPaymentMethodsProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'List Supported Payment Methods for the Draft Cart',
                description: 'Returns the payment methods the store supports for the draft cart. A shipping method must already be selected on the cart; otherwise it answers `409`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Draft cart ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Supported payment methods.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'method' => 'cashondelivery',
                                            'methodTitle' => 'Cash On Delivery',
                                            'description' => '',
                                            'sort' => 1,
                                            'image' => null,
                                        ], [
                                            'method' => 'moneytransfer',
                                            'methodTitle' => 'Money Transfer',
                                            'description' => '',
                                            'sort' => 2,
                                            'image' => null,
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 2,
                                        'lastPage' => 1,
                                        'total' => 2,
                                        'from' => 1,
                                        'to' => 2,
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
            provider: AdminCartPaymentMethodsProvider::class,
            paginationType: 'cursor',
            description: 'Supported payment methods for a draft cart.',
            args: [
                'cartId' => [
                    'type' => 'Int!',
                    'description' => 'Cart ID.',
                ],
            ],
        ),
    ]
)]
class AdminCartPaymentMethod
{
    use AcceptsCamelCaseWrites;

    /**
     * The method.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?string $method = null;

    /**
     * The method title.
     */
    #[ApiProperty(writable: false)]
    public ?string $method_title = null;

    /**
     * The description.
     */
    #[ApiProperty(writable: false)]
    public ?string $description = null;

    /**
     * The sort.
     */
    #[ApiProperty(writable: false)]
    public ?int $sort = null;

    /**
     * The image.
     */
    #[ApiProperty(writable: false)]
    public ?string $image = null;
}
