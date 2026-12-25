<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\BagistoApi\Dto\CreateGdprRequestInput;
use Webkul\BagistoApi\Dto\DeleteGdprRequestInput;
use Webkul\BagistoApi\Dto\RevokeGdprRequestInput;
use Webkul\BagistoApi\Resolver\GdprRequestQueryResolver;
use Webkul\BagistoApi\State\GdprRequestItemProvider;
use Webkul\BagistoApi\State\GdprRequestProcessor;
use Webkul\BagistoApi\State\GdprRequestProvider;
use Webkul\GDPR\Models\GDPRDataRequest;

#[ApiResource(
    shortName: 'GdprRequest',
    routePrefix: '/api/shop',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Get(
            uriTemplate: '/gdpr-requests/{id}',
            provider: GdprRequestItemProvider::class,
            openapi: new Operation(
                tags: ['GDPR'],
                summary: 'Get One of the Customer\'s Own GDPR Data Requests',
                description: 'Returns a GDPR data request owned by the authenticated customer. Answers `401` without a customer token, `403` for another customer\'s request and `404` for an unknown ID. Requires GDPR to be enabled in admin config.',
                responses: [
                    '200' => new Response(
                        description: 'The GDPR data request.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 35,
                                    'email' => 'jane@example.com',
                                    'status' => 'pending',
                                    'type' => 'delete',
                                    'message' => 'Please delete my personal data.',
                                    'revokedAt' => null,
                                    'createdAt' => '2026-07-02T12:01:36+05:30',
                                    'updatedAt' => '2026-07-02T12:01:36+05:30',
                                    'successMessage' => null,
                                    'customer' => '/api/shop/customers/1534',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'Request not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/gdpr-requests',
            provider: GdprRequestProvider::class,
            openapi: new Operation(
                tags: ['GDPR'],
                summary: 'List the Customer\'s Own GDPR Data Requests',
                description: 'Returns every GDPR data request raised by the authenticated customer. Requires GDPR to be enabled in admin config.',
                responses: [
                    '200' => new Response(
                        description: 'List of the customer\'s GDPR data requests.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 35,
                                        'email' => 'jane@example.com',
                                        'status' => 'pending',
                                        'type' => 'delete',
                                        'message' => 'Please delete my personal data.',
                                        'revokedAt' => null,
                                        'createdAt' => '2026-07-02T12:01:36+05:30',
                                        'updatedAt' => '2026-07-02T12:01:36+05:30',
                                        'successMessage' => null,
                                        'customer' => '/api/shop/customers/1534',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
                parameters: [
                    new Parameter(
                        name: 'sort',
                        in: 'query',
                        description: 'Column to sort by: `id` (default) or `created_at`.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['id', 'created_at', 'id-asc', 'id-desc', 'created_at-asc', 'created_at-desc'],
                        ],
                    ),
                    new Parameter(
                        name: 'order',
                        in: 'query',
                        description: 'Sort direction: `asc` (default) or `desc`.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['asc', 'desc'],
                        ],
                    ),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/gdpr-requests',
            processor: GdprRequestProcessor::class,
            openapi: new Operation(
                tags: ['GDPR'],
                summary: 'Raise a GDPR Data Request',
                description: 'Raise a GDPR data request for the authenticated customer. Type must be `delete` or `update`.',
                requestBody: new RequestBody(
                    description: 'GDPR data request details.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['type', 'message'],

                                'properties' => [
                                    'type' => [
                                        'type' => 'string',
                                        'enum' => ['delete', 'update'],
                                        'example' => 'delete',
                                    ],

                                    'message' => [
                                        'type' => 'string',
                                        'example' => 'Please delete all my personal data.',
                                    ],
                                ],
                            ],

                            'example' => [
                                'type' => 'delete',
                                'message' => 'Please delete my personal data.',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Response(
                        description: 'Request raised. Starts in `pending` status.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 35,
                                    'email' => 'jane@example.com',
                                    'status' => 'pending',
                                    'type' => 'delete',
                                    'message' => 'Please delete my personal data.',
                                    'revokedAt' => null,
                                    'createdAt' => '2026-07-02T12:01:36+05:30',
                                    'updatedAt' => '2026-07-02T12:01:36+05:30',
                                    'successMessage' => 'Your GDPR data request has been raised successfully.',
                                    'customer' => '/api/shop/customers/1534',
                                ],
                            ],
                        ]),
                    ),
                    '400' => new Response(description: 'GDPR requests are disabled in the admin configuration.'),
                    '422' => new Response(description: 'The type or the message is missing or invalid.'),
                ],
            ),
        ),
        new Post(
            name: 'revoke_post',
            uriTemplate: '/gdpr-requests/{id}/revoke',
            status: 200,
            processor: GdprRequestProcessor::class,
            openapi: new Operation(
                requestBody: new RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => ['type' => 'object'],
                            'example' => new \stdClass,
                        ],
                    ]),
                ),
                tags: ['GDPR'],
                summary: 'Revoke a GDPR Data Request',
                description: 'Revoke one of the customer\'s own GDPR data requests. Allowed only while the request is pending or processing. Send an empty JSON body `{}`.',
                responses: [
                    '200' => new Response(
                        description: 'Request revoked. `status` becomes `revoked` and `revokedAt` is stamped.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 35,
                                    'email' => 'jane@example.com',
                                    'status' => 'revoked',
                                    'type' => 'delete',
                                    'message' => 'Please delete my personal data.',
                                    'revokedAt' => '2026-07-02 12:01:37',
                                    'createdAt' => '2026-07-02T12:01:36+05:30',
                                    'updatedAt' => '2026-07-02T12:01:37+05:30',
                                    'successMessage' => null,
                                    'customer' => '/api/shop/customers/1534',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Response(description: 'Request is not pending/processing, so it cannot be revoked.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/gdpr-requests/{id}',
            processor: GdprRequestProcessor::class,
            openapi: new Operation(
                tags: ['GDPR'],
                summary: 'Delete a GDPR Data Request',
                description: 'Deletes one of the customer\'s own GDPR data requests. Returns `204` No Content on success.',
                responses: [
                    '204' => new Response(description: 'Request deleted. No content.'),
                    '404' => new Response(description: 'Request not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: GdprRequestQueryResolver::class,
            description: 'One GDPR data request of the authenticated customer. Another customer\'s request is refused. Fails while GDPR is switched off in the store settings. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: GdprRequestProvider::class,
            description: 'The authenticated customer\'s GDPR data requests. `sort` is `id` or `created_at` (or `column-asc`/`column-desc`) and `order` is `asc` or `desc` (default). Fails while GDPR is switched off. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 30 and is capped at 50, and `first: 0` returns an empty page.',
            paginationType: 'cursor',
            extraArgs: [
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
        ),
        new Mutation(
            name: 'create',
            input: CreateGdprRequestInput::class,
            output: GdprRequest::class,
            processor: GdprRequestProcessor::class,
        ),
        new Mutation(
            name: 'revoke',
            input: RevokeGdprRequestInput::class,
            output: GdprRequest::class,
            processor: GdprRequestProcessor::class,
        ),
        new Mutation(
            name: 'delete',
            input: DeleteGdprRequestInput::class,
            processor: GdprRequestProcessor::class,
        ),
    ],
)]
class GdprRequest extends GDPRDataRequest
{
    /**
     * The appends.
     */
    protected $appends = ['success_message'];

    /**
     * The response message.
     */
    public ?string $responseMessage = null;

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Customer.
     */
    #[ApiProperty(writable: false, description: 'The customer who owns the request.')]
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get success message attribute.
     */
    public function getSuccessMessageAttribute(): ?string
    {
        return $this->responseMessage;
    }

    /**
     * Set response message.
     */
    public function setResponseMessage(string $message): self
    {
        $this->responseMessage = $message;

        return $this;
    }
}
