<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminDraftCartProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminDraftCart',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/customers/{customer_id}/draft-carts',
            uriVariables: [
                'customer_id' => new Link(parameterName: 'customer_id', fromClass: AdminDraftCart::class, identifiers: ['cart_id']),
            ],
            input: false,
            processor: AdminDraftCartProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Create an Empty Draft Cart for a Customer',
                description: 'Bootstraps an empty admin draft cart (`is_active = false`) for the given customer. The returned `cartId` is the handle the admin uses for the rest of the Create-Order flow (`POST /api/admin/carts/{id}/items`, addresses, shipping, payment, place-order).',
                parameters: [
                    new Model\Parameter('customer_id', 'path', 'Customer ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(required: false),
                responses: [
                    '201' => new Model\Response(
                        description: 'A new empty draft cart was created for the customer.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'cartId' => 412,
                                    'customerId' => 7,
                                    'success' => true,
                                    'message' => 'Draft cart created.',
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
class AdminDraftCart
{
    use AcceptsCamelCaseWrites;

    /**
     * The cart id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $cart_id = null;

    /**
     * The cart id again, which names the cart as the id of the GraphQL payload.
     */
    #[ApiProperty(readable: false, writable: false)]
    public ?int $id = null;

    /**
     * The customer id.
     */
    #[ApiProperty(writable: false)]
    public ?int $customer_id = null;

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
