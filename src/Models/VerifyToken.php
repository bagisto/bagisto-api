<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use Webkul\BagistoApi\State\VerifyTokenProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'VerifyToken',
    operations: [
        new Post(
            uriTemplate: '/customer/verify-token',
            status: 200,
            processor: VerifyTokenProcessor::class,
            normalizationContext: ['skip_null_values' => false],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Customer Authentication'],
                summary: 'Verify Customer Bearer Token',
                description: 'Validates the customer bearer token from the Authorization header and returns the customer details if valid.',
                requestBody: new RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => new \ArrayObject,
                            ],

                            'example' => new \ArrayObject,
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(
                        description: 'Token is valid.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1529,
                                    'firstName' => 'Api',
                                    'lastName' => 'Doc',
                                    'email' => 'john@example.com',
                                    'isValid' => true,
                                    'message' => 'Token is valid',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class VerifyToken
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: false, writable: false, readable: true, required: false)]
    public ?int $id = null;

    /**
     * The first name.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $first_name = null;

    /**
     * The last name.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $last_name = null;

    /**
     * The email.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $email = null;

    /**
     * The is valid.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?bool $is_valid = null;

    /**
     * The id of the session the access token belongs to.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?int $session_id = null;

    /**
     * When the session reaches its absolute lifetime.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $session_expires_at = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $message = null;
}
