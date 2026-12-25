<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\NotExposed;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Contracts\SnakeCaseFieldsResource;
use Webkul\BagistoApi\Dto\CreateGuestEuWithdrawalInput;
use Webkul\BagistoApi\State\EuWithdrawalProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'GuestEuWithdrawal',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new NotExposed(
            uriTemplate: '/guest-eu-withdrawal-records/{id}',
        ),
        new Post(
            uriTemplate: '/guest-eu-withdrawals',
            processor: EuWithdrawalProcessor::class,
            read: false,
            openapi: new Model\Operation(
                tags: ['EU Withdrawals'],
                summary: 'File a Withdrawal Declaration as a Guest',
                description: 'Records a withdrawal for a guest order, proving ownership with the order\'s increment ID and email. Idempotent. Triggers the durable-medium confirmation email. Answers `404`, without saying why, when the order and email do not match a guest order on an EU-enabled channel.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['order_increment_id', 'email'],

                                'properties' => [
                                    'order_increment_id' => [
                                        'type' => 'string',
                                        'example' => '1000123',
                                    ],

                                    'email' => [
                                        'type' => 'string',
                                        'example' => 'guest@example.com',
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
                        description: 'The created (or existing, idempotent) guest withdrawal declaration.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 9,
                                    'uuid' => 'a1c2e3f4-6b7c-4d8e-9a0b-1c2d3e4f5a6b',
                                    'orderId' => 34,
                                    'orderIncrementId' => '1000123',
                                    'isGuest' => true,
                                    'customerEmail' => 'guest@example.com',
                                    'status' => 'received',
                                    'reasonText' => 'Changed my mind.',
                                    'receivedAt' => '2026-07-20T09:30:00+00:00',
                                    'confirmationSentAt' => '2026-07-20T09:30:05+00:00',
                                    'createdAt' => '2026-07-20T09:30:00+00:00',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Mutation(name: 'create', input: CreateGuestEuWithdrawalInput::class, processor: EuWithdrawalProcessor::class),
    ],
)]
class GuestEuWithdrawal implements SnakeCaseFieldsResource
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
     * The creation time.
     */
    public ?string $created_at = null;
}
