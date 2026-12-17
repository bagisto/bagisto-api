<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminPlaceOrderProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminPlaceOrder',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/carts/{id}/place-order',
            uriVariables: [
                'id' => new Link(fromClass: AdminCart::class),
            ],
            input: false,
            read: false,
            processor: AdminPlaceOrderProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Place an Order from a Draft Cart',
                description: "Finalises the given draft cart into an order. Answers `409` if a prerequisite (addresses / shipping / payment method) is missing, and `422` if the payment method is not in `['cashondelivery', 'moneytransfer']`.",
                parameters: [
                    new Model\Parameter('id', 'path', 'Draft Cart ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(required: false),
                responses: [
                    '201' => new Model\Response(
                        description: 'Order placed.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'orderId' => 1284,
                                    'incrementId' => '1000001284',
                                    'customerId' => 7,
                                    'grandTotal' => 149.99,
                                    'success' => true,
                                    'message' => 'Order placed successfully.',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
class AdminPlaceOrder
{
    use AcceptsCamelCaseWrites;

    /**
     * The order id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $order_id = null;

    /**
     * The id of the cart the order was placed from, which names it as the id of the GraphQL payload.
     */
    #[ApiProperty(readable: false, writable: false)]
    public ?int $id = null;

    /**
     * The increment id.
     */
    #[ApiProperty(writable: false)]
    public ?string $increment_id = null;

    /**
     * The customer id.
     */
    #[ApiProperty(writable: false)]
    public ?int $customer_id = null;

    /**
     * The grand total.
     */
    #[ApiProperty(writable: false)]
    public ?float $grand_total = null;

    /**
     * The success.
     */
    #[ApiProperty(writable: false)]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;
}
