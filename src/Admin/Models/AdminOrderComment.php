<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminOrderCommentCreateInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminOrderCommentCreateProcessor;
use Webkul\BagistoApi\Admin\State\AdminOrderCommentProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminOrderComment',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/orders/{order_id}/comments',
            uriVariables: [
                'order_id' => new Link(parameterName: 'order_id', fromClass: AdminOrderComment::class, identifiers: ['id']),
            ],
            provider: AdminOrderCommentProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Orders'],
                summary: 'List Comments on an Order',
                description: 'Returns all comments newest-first in a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('order_id', 'path', 'Order ID', true, schema: ['type' => 'integer']),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/orders/{order_id}/comments',
            uriVariables: [
                'order_id' => new Link(parameterName: 'order_id', fromClass: AdminOrderComment::class, identifiers: ['id']),
            ],
            input: AdminOrderCommentCreateInput::class,
            processor: AdminOrderCommentCreateProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Orders'],
                summary: 'Add a Comment to an Order',
                description: 'Persists an order comment. When `customerNotified=true` core listeners send the customer email.',
                parameters: [
                    new Model\Parameter('order_id', 'path', 'Order ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => ['type' => 'object'],

                            'example' => [
                                'comment' => 'Customer called to confirm shipping address.',
                                'customerNotified' => true,
                            ],
                        ],
                    ]),
                ),
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminOrderCommentProvider::class,
            paginationType: 'cursor',
            description: 'Cursor-paginated list of an order\'s comments (newest first). Pass the order id as `orderId`.',
            extraArgs: ['orderId' => ['type' => 'Int!']],
        ),
        new Mutation(
            name: 'create',
            input: AdminOrderCommentCreateInput::class,
            processor: AdminOrderCommentCreateProcessor::class,
            description: 'Add a comment to an order.',
        ),
    ],
)]
class AdminOrderComment
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The order id.
     */
    #[ApiProperty(writable: false)]
    public ?int $order_id = null;

    /**
     * The comment.
     */
    #[ApiProperty(writable: false)]
    public ?string $comment = null;

    /**
     * The customer notified.
     */
    #[ApiProperty(writable: false)]
    public ?bool $customer_notified = null;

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
}
