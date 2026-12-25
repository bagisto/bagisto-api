<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Dto\CheckoutMessageOutput;
use Webkul\BagistoApi\Resolver\CheckoutMessageQueryResolver;
use Webkul\BagistoApi\State\CheckoutMessageProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CheckoutMessage',
    operations: [
        new Get(
            uriTemplate: '/checkout-messages/{order_id}',
            requirements: ['order_id' => '\\d+'],
            output: CheckoutMessageOutput::class,
            normalizationContext: ['skip_null_values' => false],
            provider: CheckoutMessageProvider::class,
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Generate the Checkout Success Message for a Placed Order',
                description: 'Returns the AI-generated checkout success message for an order placed with the bearer token (guest cart token or customer token). Generated on demand, so placing an order never waits on Magic AI. The message is null when the Magic AI checkout-message feature is disabled or generation fails.',
                parameters: [
                    new Model\Parameter('order_id', 'path', 'Order ID returned by the checkout.', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    200 => new Model\Response(description: 'The checkout success message, or null.'),
                    401 => new Model\Response(description: 'A bearer token is required.'),
                    404 => new Model\Response(description: 'No order with this ID was placed with the bearer token. A signed-in customer asking for another customer\'s order gets `403`, a missing or unknown token `401`.'),
                    429 => new Model\Response(description: 'Too many requests.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: CheckoutMessageQueryResolver::class,
            output: CheckoutMessageOutput::class,
            args: [
                'orderId' => ['type' => 'Int!'],
            ],
            description: 'Generate the AI checkout success message for an order placed with the bearer token; null when the feature is disabled or generation fails.',
        ),
    ],
)]
class CheckoutMessage {}
