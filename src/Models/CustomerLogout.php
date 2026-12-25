<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Symfony\Component\Serializer\Annotation\Groups;
use Webkul\BagistoApi\Dto\LogoutInput;
use Webkul\BagistoApi\State\LogoutProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerLogout',
    operations: [
        new Post(
            uriTemplate: '/customer/logout',
            status: 200,
            input: LogoutInput::class,
            output: CustomerLogout::class,
            processor: LogoutProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Customer Authentication'],
                summary: 'Log Out of the Current Session',
                description: 'Logout the authenticated customer and revoke the bearer token.',
                requestBody: new Model\RequestBody(
                    description: 'Empty body.',
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                            ],

                            'example' => new \ArrayObject,
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Logged out successfully.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'success' => true,
                                    'message' => 'Logged out successfully',
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'No customer access token was sent, or its session has ended.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class CustomerLogout
{
    /**
     * The success.
     */
    #[ApiProperty(identifier: false, writable: false, readable: true)]
    #[Groups(['mutation'])]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false, readable: true)]
    #[Groups(['mutation'])]
    public ?string $message = null;
}
