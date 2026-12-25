<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Contracts\SnakeCaseFieldsResource;
use Webkul\BagistoApi\Dto\CreateEuWithdrawalInput;
use Webkul\BagistoApi\State\EuWithdrawalProcessor;
use Webkul\BagistoApi\State\EuWithdrawalProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'EuWithdrawal',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/eu-withdrawals',
            provider: EuWithdrawalProvider::class,
            openapi: new Model\Operation(
                tags: ['EU Withdrawals'],
                summary: 'List the Authenticated Customer\'s EU Right-of-Withdrawal Declarations',
                description: 'Returns the customer\'s own withdrawal declarations, newest first.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The customer\'s withdrawal declarations.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 7,
                                        'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                        'orderId' => 12,
                                        'orderIncrementId' => '000000012',
                                        'isGuest' => false,
                                        'customerEmail' => 'jane@example.com',
                                        'status' => 'received',
                                        'reasonText' => 'Changed my mind.',
                                        'receivedAt' => '2026-07-20T09:00:00+00:00',
                                        'confirmationSentAt' => '2026-07-20T09:00:05+00:00',
                                        'declinedAt' => null,
                                        'declinedReason' => null,
                                        'refundedAt' => null,
                                        'refundNote' => null,
                                        'createdAt' => '2026-07-20T09:00:00+00:00',
                                        'updatedAt' => '2026-07-20T09:00:05+00:00',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/eu-withdrawals/{id}',
            requirements: ['id' => '\d+'],
            provider: EuWithdrawalProvider::class,
            openapi: new Model\Operation(
                tags: ['EU Withdrawals'],
                summary: 'Get One of the Customer\'s Withdrawal Declarations',
                description: 'Full detail of a single withdrawal owned by the authenticated customer (ownership via the underlying order). Answers `401` without a customer token, `403` for another customer\'s withdrawal and `404` for an unknown ID.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The withdrawal declaration detail.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderId' => 12,
                                    'orderIncrementId' => '000000012',
                                    'isGuest' => false,
                                    'customerEmail' => 'jane@example.com',
                                    'status' => 'received',
                                    'reasonText' => 'Changed my mind.',
                                    'receivedAt' => '2026-07-20T09:00:00+00:00',
                                    'confirmationSentAt' => '2026-07-20T09:00:05+00:00',
                                    'declinedAt' => null,
                                    'declinedReason' => null,
                                    'refundedAt' => null,
                                    'refundNote' => null,
                                    'createdAt' => '2026-07-20T09:00:00+00:00',
                                    'updatedAt' => '2026-07-20T09:00:05+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/eu-withdrawals',
            processor: EuWithdrawalProcessor::class,
            openapi: new Model\Operation(
                tags: ['EU Withdrawals'],
                summary: 'File a Withdrawal Declaration as a Customer',
                description: 'Records a withdrawal for one of the customer\'s own orders and triggers the durable-medium confirmation email. Idempotent — a second call for the same order returns the existing declaration. `401` without a customer token, `403` for another customer\'s order, `404` if there is no such order or the channel does not have EU withdrawal enabled.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['order_id'],

                                'properties' => [
                                    'order_id' => [
                                        'type' => 'integer',
                                        'example' => 12,
                                    ],

                                    'reason_text' => [
                                        'type' => 'string',
                                        'example' => 'Changed my mind.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'The created (or existing, idempotent) withdrawal declaration.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderId' => 12,
                                    'orderIncrementId' => '000000012',
                                    'isGuest' => false,
                                    'customerEmail' => 'jane@example.com',
                                    'status' => 'received',
                                    'reasonText' => 'Changed my mind.',
                                    'receivedAt' => '2026-07-20T09:00:00+00:00',
                                    'confirmationSentAt' => '2026-07-20T09:00:05+00:00',
                                    'declinedAt' => null,
                                    'declinedReason' => null,
                                    'refundedAt' => null,
                                    'refundNote' => null,
                                    'createdAt' => '2026-07-20T09:00:00+00:00',
                                    'updatedAt' => '2026-07-20T09:00:05+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            provider: EuWithdrawalProvider::class,
            description: 'One EU withdrawal declaration on an order of the authenticated customer. Another customer\'s declaration is refused and any other is not found. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: EuWithdrawalProvider::class,
            description: 'EU withdrawal declarations on the authenticated customer\'s orders, newest first. Paginate forward only: `first` (default 30, between 1 and 50) and `after`.',
            paginationType: 'cursor',
            args: [
                'first' => ['type' => 'Int'],
                'after' => ['type' => 'String'],
            ],
        ),
        new Mutation(name: 'create', input: CreateEuWithdrawalInput::class, processor: EuWithdrawalProcessor::class),
    ],
)]
class EuWithdrawal implements SnakeCaseFieldsResource
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: true)]
    public ?int $id = null;

    /**
     * The uuid.
     */
    public ?string $uuid = null;

    /**
     * The order id.
     */
    public ?int $order_id = null;

    /**
     * The order increment id.
     */
    public ?string $order_increment_id = null;

    /**
     * The is guest.
     */
    public ?bool $is_guest = null;

    /**
     * The customer email.
     */
    public ?string $customer_email = null;

    /**
     * The status.
     */
    public ?string $status = null;

    /**
     * The reason text.
     */
    public ?string $reason_text = null;

    /**
     * When the withdrawal was received.
     */
    public ?string $received_at = null;

    /**
     * When the confirmation was sent.
     */
    public ?string $confirmation_sent_at = null;

    /**
     * When the withdrawal was declined.
     */
    public ?string $declined_at = null;

    /**
     * The declined reason.
     */
    public ?string $declined_reason = null;

    /**
     * When the withdrawal was refunded.
     */
    public ?string $refunded_at = null;

    /**
     * The refund note.
     */
    public ?string $refund_note = null;

    /**
     * The creation time.
     */
    public ?string $created_at = null;

    /**
     * The last update time.
     */
    public ?string $updated_at = null;
}
