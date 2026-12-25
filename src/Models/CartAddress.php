<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Dto\CheckoutAddressOutput;
use Webkul\BagistoApi\Resolver\CheckoutAddressQueryResolver;
use Webkul\BagistoApi\State\CheckoutAddressProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CartAddress',
    operations: [
        new Get(
            uriTemplate: '/cart/addresses',
            uriVariables: [],
            output: CheckoutAddressOutput::class,
            provider: CheckoutAddressProvider::class,
            normalizationContext: [
                'groups' => ['query'],
                'skip_null_values' => false,
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Get the Billing and Shipping Addresses',
                description: 'Returns the billing and shipping addresses saved on the cart of the bearer token, in the shape POST /api/shop/cart/addresses saves them. A field of an address that is not saved yet is null.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The addresses of the cart.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 6887,
                                    'cartToken' => '1536',
                                    'customerId' => 1536,
                                    'billingFirstName' => 'John',
                                    'billingLastName' => 'Doe',
                                    'billingEmail' => 'john@example.com',
                                    'billingCompanyName' => null,
                                    'billingVatId' => null,
                                    'billingAddress' => '123 Main St',
                                    'billingCity' => 'New York',
                                    'billingCountry' => 'US',
                                    'billingState' => 'NY',
                                    'billingPostcode' => '10001',
                                    'billingPhoneNumber' => '1234567890',
                                    'shippingFirstName' => 'John',
                                    'shippingLastName' => 'Doe',
                                    'shippingEmail' => 'john@example.com',
                                    'shippingCompanyName' => null,
                                    'shippingAddress' => '123 Main St',
                                    'shippingCity' => 'New York',
                                    'shippingCountry' => 'US',
                                    'shippingState' => 'NY',
                                    'shippingPostcode' => '10001',
                                    'shippingPhoneNumber' => '1234567890',
                                    'success' => true,
                                    'message' => 'Address retrieved successfully',
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'No bearer token was sent.'),
                    '404' => new Model\Response(description: 'The signed-in customer has no cart. A missing or unknown token answers `401`.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            output: CheckoutAddressOutput::class,
            resolver: CheckoutAddressQueryResolver::class,
            args: [],
            description: 'The billing and shipping addresses saved on the cart of the bearer token. Takes no arguments.',
        ),
    ]
)]
class CartAddress
{
    /**
     * The cart id.
     */
    #[ApiProperty(identifier: true, readable: true, writable: false)]
    public ?int $id = null;
}
