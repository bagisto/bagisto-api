<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCartShippingMethodsProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCartShippingRate',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/carts/{id}/shipping-methods',
            uriVariables: [
                'id' => new Link(fromClass: AdminCart::class),
            ],
            provider: AdminCartShippingMethodsProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'List Available Shipping Rates for the Draft Cart',
                description: 'Returns the shipping rates available for the draft cart. Requires both billing and shipping addresses to already be saved — answers `409` otherwise.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Draft cart ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Available shipping rates.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'carrierCode' => 'flatrate',
                                            'carrierTitle' => 'Flat Rate',
                                            'method' => 'flatrate_flatrate',
                                            'methodTitle' => 'Fixed',
                                            'price' => 10,
                                            'formattedPrice' => '$10.00',
                                            'baseTotal' => 10,
                                            'formattedBaseTotal' => '$10.00',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 1,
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
            provider: AdminCartShippingMethodsProvider::class,
            paginationType: 'cursor',
            description: 'Available shipping rates for a draft cart.',
            args: [
                'cartId' => [
                    'type' => 'Int!',
                    'description' => 'Cart ID.',
                ],
            ],
        ),
    ]
)]
class AdminCartShippingRate
{
    use AcceptsCamelCaseWrites;

    /**
     * The method.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?string $method = null;

    /**
     * The carrier code.
     */
    #[ApiProperty(writable: false)]
    public ?string $carrier_code = null;

    /**
     * The carrier title.
     */
    #[ApiProperty(writable: false)]
    public ?string $carrier_title = null;

    /**
     * The method title.
     */
    #[ApiProperty(writable: false)]
    public ?string $method_title = null;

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
     * The base total.
     */
    #[ApiProperty(writable: false)]
    public ?float $base_total = null;

    /**
     * The formatted base total.
     */
    #[ApiProperty(writable: false)]
    public ?string $formatted_base_total = null;
}
