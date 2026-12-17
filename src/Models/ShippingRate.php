<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Dto\ShippingRateOutput;
use Webkul\BagistoApi\State\ShippingRatesProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'ShippingRate',
    operations: [
        new GetCollection(
            uriTemplate: '/cart/shipping-methods',
            output: ShippingRateOutput::class,
            provider: ShippingRatesProvider::class,
            paginationEnabled: false,
            normalizationContext: ['skip_null_values' => false],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Get the Available Shipping Methods',
                description: 'Returns the shipping rates available for the cart of the bearer token. The cart needs its shipping address (POST /api/shop/cart/addresses) before rates can be computed.',
                responses: [
                    '200' => new Model\Response(
                        description: 'Available shipping methods.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 'flatrate_flatrate_flatrate',
                                        'code' => 'flatrate',
                                        'label' => 'Flat Rate',
                                        'price' => 20,
                                        'formattedPrice' => '$20.00',
                                        'description' => 'Flat Rate Shipping',
                                        'method' => 'flatrate_flatrate',
                                        'methodTitle' => 'Flat Rate',
                                        'methodDescription' => 'Flat Rate Shipping',
                                        'basePrice' => 20,
                                        'baseFormattedPrice' => '$20.00',
                                        'carrier' => 'flatrate',
                                        'carrierTitle' => 'Flat Rate',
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
            output: ShippingRateOutput::class,
            provider: ShippingRatesProvider::class,
            paginationEnabled: false,
            description: 'The shipping rates available for the cart of the bearer token.',
        ),
    ]
)]
class ShippingRate {}
