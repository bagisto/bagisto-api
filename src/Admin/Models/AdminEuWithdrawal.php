<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminEuWithdrawalActionInput;
use Webkul\BagistoApi\Admin\Dto\AdminEuWithdrawalDeclineInput;
use Webkul\BagistoApi\Admin\Dto\AdminEuWithdrawalMarkRefundedInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminEuWithdrawalCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminEuWithdrawalItemProvider;
use Webkul\BagistoApi\Admin\State\AdminEuWithdrawalProcessor;
use Webkul\BagistoApi\Admin\State\AdminEuWithdrawalWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminEuWithdrawal',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/eu-withdrawals',
            provider: AdminEuWithdrawalCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Sales: EU Withdrawals'],
                summary: 'List EU Right-of-Withdrawal Declarations',
                description: 'Filters: order_increment_id (LIKE), customer_email (LIKE), status (received|refunded|declined), channel_code, received_at_from/to, confirmation_sent_at_from/to. Sort: id (default desc), received_at, status. Requires the `sales.eu_withdrawals` permission.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The withdrawal declarations.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 7,
                                            'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                            'orderId' => 12,
                                            'orderIncrementId' => '000000012',
                                            'customerId' => 5,
                                            'customerName' => 'Jane Doe',
                                            'customerEmail' => 'jane@example.com',
                                            'isGuest' => false,
                                            'channelId' => 1,
                                            'channelCode' => 'default',
                                            'locale' => 'en',
                                            'reasonText' => 'Changed my mind.',
                                            'status' => 'received',
                                            'receivedAt' => '2026-07-20T09:00:00+00:00',
                                            'confirmationSentAt' => '2026-07-20T09:00:05+00:00',
                                            'finalConfirmationSentAt' => null,
                                            'confirmationError' => null,
                                            'declinedAt' => null,
                                            'declinedReason' => null,
                                            'declinedByUserId' => null,
                                            'declinedByName' => null,
                                            'refundedAt' => null,
                                            'refundedByUserId' => null,
                                            'refundedByName' => null,
                                            'refundNote' => null,
                                            'message' => null,
                                            'createdAt' => '2026-07-20T09:00:00+00:00',
                                            'updatedAt' => '2026-07-20T09:00:05+00:00',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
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
        new Get(
            uriTemplate: '/eu-withdrawals/{id}',
            requirements: ['id' => '\d+'],
            provider: AdminEuWithdrawalItemProvider::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: EU Withdrawals'],
                summary: 'Get a Withdrawal Declaration',
                description: 'One EU right-of-withdrawal declaration by ID, with the evidence the customer submitted and its timeline. An unknown ID answers `404`.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The withdrawal declaration with its full evidence timeline.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderId' => 12,
                                    'orderIncrementId' => '000000012',
                                    'customerId' => 5,
                                    'customerName' => 'Jane Doe',
                                    'customerEmail' => 'jane@example.com',
                                    'isGuest' => false,
                                    'channelId' => 1,
                                    'channelCode' => 'default',
                                    'locale' => 'en',
                                    'reasonText' => 'Changed my mind.',
                                    'status' => 'refunded',
                                    'receivedAt' => '2026-07-20T09:00:00+00:00',
                                    'confirmationSentAt' => '2026-07-20T09:00:05+00:00',
                                    'finalConfirmationSentAt' => '2026-07-21T14:00:00+00:00',
                                    'confirmationError' => null,
                                    'declinedAt' => null,
                                    'declinedReason' => null,
                                    'declinedByUserId' => null,
                                    'declinedByName' => null,
                                    'refundedAt' => '2026-07-21T14:00:00+00:00',
                                    'refundedByUserId' => 1,
                                    'refundedByName' => 'Example Admin',
                                    'refundNote' => 'Refunded via original payment method.',
                                    'message' => null,
                                    'createdAt' => '2026-07-20T09:00:00+00:00',
                                    'updatedAt' => '2026-07-21T14:00:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/eu-withdrawals/{id}/decline',
            status: 200,
            requirements: ['id' => '\d+'],
            input: AdminEuWithdrawalDeclineInput::class,
            provider: AdminEuWithdrawalWriteProvider::class,
            processor: AdminEuWithdrawalProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: EU Withdrawals'],
                summary: 'Decline a Withdrawal',
                description: 'Sets status=declined and clears any prior refund metadata. Requires the `sales.eu_withdrawals.decline` permission.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['declined_reason'],

                                'properties' => [
                                    'declined_reason' => [
                                        'type' => 'string',
                                        'example' => 'Item was a personalised good, exempt from withdrawal.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'The declined withdrawal declaration.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderIncrementId' => '000000012',
                                    'customerEmail' => 'jane@example.com',
                                    'status' => 'declined',
                                    'declinedAt' => '2026-07-21T15:00:00+00:00',
                                    'declinedReason' => 'Item was a personalised good, exempt from withdrawal.',
                                    'declinedByUserId' => 1,
                                    'declinedByName' => 'Example Admin',
                                    'refundedAt' => null,
                                    'refundNote' => null,
                                    'message' => 'Withdrawal declined.',
                                    'updatedAt' => '2026-07-21T15:00:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/eu-withdrawals/{id}/mark-refunded',
            status: 200,
            requirements: ['id' => '\d+'],
            input: AdminEuWithdrawalMarkRefundedInput::class,
            provider: AdminEuWithdrawalWriteProvider::class,
            processor: AdminEuWithdrawalProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: EU Withdrawals'],
                summary: 'Mark a Withdrawal as Refunded',
                description: 'Sets status=refunded and clears any prior decline metadata. Requires the `sales.eu_withdrawals.mark_refunded` permission.',
                requestBody: new Model\RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'refund_note' => [
                                        'type' => 'string',
                                        'example' => 'Refunded via original payment method.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'The refunded withdrawal declaration.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderIncrementId' => '000000012',
                                    'customerEmail' => 'jane@example.com',
                                    'status' => 'refunded',
                                    'declinedAt' => null,
                                    'declinedReason' => null,
                                    'refundedAt' => '2026-07-21T14:00:00+00:00',
                                    'refundedByUserId' => 1,
                                    'refundedByName' => 'Example Admin',
                                    'refundNote' => 'Refunded via original payment method.',
                                    'message' => 'Withdrawal marked as refunded.',
                                    'updatedAt' => '2026-07-21T14:00:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/eu-withdrawals/{id}/resend-confirmation',
            status: 200,
            requirements: ['id' => '\d+'],
            input: false,
            deserialize: false,
            provider: AdminEuWithdrawalWriteProvider::class,
            processor: AdminEuWithdrawalProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: EU Withdrawals'],
                summary: 'Resend the Durable-Medium Confirmation Email',
                description: 'Empty body. Re-sends the confirmation email in the declaration\'s locale. Requires the `sales.eu_withdrawals.resend_confirmation` permission.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The declaration after the confirmation email was re-sent (confirmationSentAt refreshed).',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'uuid' => 'b2f1c0de-5a2e-4d7a-9f2e-3c1a2b4d5e6f',
                                    'orderIncrementId' => '000000012',
                                    'customerEmail' => 'jane@example.com',
                                    'status' => 'received',
                                    'confirmationSentAt' => '2026-07-21T16:30:00+00:00',
                                    'confirmationError' => null,
                                    'message' => 'Confirmation email re-sent.',
                                    'updatedAt' => '2026-07-21T16:30:00+00:00',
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
            provider: AdminEuWithdrawalCollectionProvider::class,
            paginationType: 'cursor',
            description: 'EU right-of-withdrawal declarations, newest first by default. Filters: `order_increment_id` and `customer_email` (partial match), `status` (received, refunded or declined), `channel_code`, and `received_at_from`/`_to` and `confirmation_sent_at_from`/`_to` dates. Sortable by id, received_at or status. `sort` names a column (or `column-asc`/`column-desc`) and `order` is `asc` or `desc` (default `desc`). Paginate with `first` (page size, default 10, max 50; 0 or less falls back to 10) and `after` (the previous page\'s `endCursor`, sent with the same `first`); `last` and `before` are not supported. Requires the `sales.eu_withdrawals` permission.',
            args: [
                'order_increment_id' => ['type' => 'String'],
                'customer_email' => ['type' => 'String'],
                'status' => ['type' => 'String'],
                'channel_code' => ['type' => 'String'],
                'received_at_from' => ['type' => 'String'],
                'received_at_to' => ['type' => 'String'],
                'confirmation_sent_at_from' => ['type' => 'String'],
                'confirmation_sent_at_to' => ['type' => 'String'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
                'first' => ['type' => 'Int'],
                'after' => ['type' => 'String'],
            ],
        ),
        new Query(
            provider: AdminEuWithdrawalItemProvider::class,
            description: 'One withdrawal declaration with its evidence and timeline. Requires the `sales.eu_withdrawals.view` permission.',
        ),
        new Mutation(name: 'decline', input: AdminEuWithdrawalDeclineInput::class, processor: AdminEuWithdrawalProcessor::class),
        new Mutation(name: 'markRefunded', input: AdminEuWithdrawalMarkRefundedInput::class, processor: AdminEuWithdrawalProcessor::class),
        new Mutation(name: 'resendConfirmation', input: AdminEuWithdrawalActionInput::class, processor: AdminEuWithdrawalProcessor::class),
    ],
)]
class AdminEuWithdrawal
{
    use AcceptsCamelCaseWrites;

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
     * The customer id.
     */
    public ?int $customer_id = null;

    /**
     * The customer name.
     */
    public ?string $customer_name = null;

    /**
     * The customer email.
     */
    public ?string $customer_email = null;

    /**
     * The is guest.
     */
    public ?bool $is_guest = null;

    /**
     * The channel id.
     */
    public ?int $channel_id = null;

    /**
     * The channel code.
     */
    public ?string $channel_code = null;

    /**
     * The locale.
     */
    public ?string $locale = null;

    /**
     * The reason text.
     */
    public ?string $reason_text = null;

    /**
     * The status.
     */
    public ?string $status = null;

    /**
     * When the withdrawal was received.
     */
    public ?string $received_at = null;

    /**
     * When the confirmation was sent.
     */
    public ?string $confirmation_sent_at = null;

    /**
     * The final confirmation sent at.
     */
    public ?string $final_confirmation_sent_at = null;

    /**
     * The confirmation error.
     */
    public ?string $confirmation_error = null;

    /**
     * When the withdrawal was declined.
     */
    public ?string $declined_at = null;

    /**
     * The declined reason.
     */
    public ?string $declined_reason = null;

    /**
     * The declined by user id.
     */
    public ?int $declined_by_user_id = null;

    /**
     * The declined by name.
     */
    public ?string $declined_by_name = null;

    /**
     * When the withdrawal was refunded.
     */
    public ?string $refunded_at = null;

    /**
     * The refunded by user id.
     */
    public ?int $refunded_by_user_id = null;

    /**
     * The refunded by name.
     */
    public ?string $refunded_by_name = null;

    /**
     * The refund note.
     */
    public ?string $refund_note = null;

    /**
     * The message.
     */
    public ?string $message = null;

    /**
     * The creation time.
     */
    public ?string $created_at = null;

    /**
     * The last update time.
     */
    public ?string $updated_at = null;
}
