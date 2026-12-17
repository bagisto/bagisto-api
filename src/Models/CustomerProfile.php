<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\NotExposed;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use Symfony\Component\Serializer\Annotation\Groups;
use Webkul\BagistoApi\Dto\CustomerProfileInput;
use Webkul\BagistoApi\Dto\CustomerProfileOutput;
use Webkul\BagistoApi\Resolver\CustomerQueryResolver;
use Webkul\BagistoApi\State\AuthenticatedCustomerProvider;
use Webkul\BagistoApi\State\CustomerProfileProcessor;
use Webkul\BagistoApi\State\CustomerProfileProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerProfile',
    paginationEnabled: false,
    normalizationContext: [
        'groups' => ['query'],
    ],
    operations: [
        new NotExposed(
            uriTemplate: '/customer-profiles/{id}',
        ),
        new Get(
            uriTemplate: '/customer/profile',
            uriVariables: [],
            provider: CustomerProfileProvider::class,
            normalizationContext: [
                'skip_null_values' => false,
            ],
            openapi: new Operation(
                tags: ['Customer Profile'],
                summary: 'Get the Customer Profile',
                description: 'Returns the profile of the customer the bearer token belongs to.',
                responses: [
                    '200' => new Response(
                        description: 'The customer profile.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => '1529',
                                    'firstName' => 'Api',
                                    'lastName' => 'Doc',
                                    'email' => 'john@example.com',
                                    'phone' => null,
                                    'gender' => null,
                                    'dateOfBirth' => null,
                                    'status' => '1',
                                    'subscribedToNewsLetter' => false,
                                    'isVerified' => '0',
                                    'isSuspended' => '0',
                                    'customerGroupId' => 2,
                                    'customerGroupCode' => 'general',
                                    'customerGroupName' => 'General',
                                    'image' => null,
                                    'success' => null,
                                    'message' => null,
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Response(description: 'No customer token, or an invalid or expired one.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/customer/profile',
            uriVariables: [],
            input: CustomerProfileInput::class,
            output: CustomerProfileOutput::class,
            provider: AuthenticatedCustomerProvider::class,
            processor: CustomerProfileProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Customer Profile'],
                summary: 'Update the Customer Profile',
                description: 'Updates the profile of the customer the bearer token belongs to. Send only the fields to change; `status`, `isVerified` and `isSuspended` cannot be changed by the customer.',
                requestBody: new RequestBody(
                    description: 'Customer profile fields to update. Only include the fields you want to change.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'firstName' => [
                                        'type' => 'string',
                                        'example' => 'John',
                                    ],

                                    'lastName' => [
                                        'type' => 'string',
                                        'example' => 'Doe',
                                    ],

                                    'email' => [
                                        'type' => 'string',
                                        'format' => 'email',
                                        'example' => 'john@example.com',
                                    ],

                                    'phone' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],

                                    'gender' => [
                                        'type' => 'string',
                                        'enum' => ['Male', 'Female', 'Other'],
                                        'example' => 'Male',
                                    ],

                                    'dateOfBirth' => [
                                        'type' => 'string',
                                        'format' => 'date',
                                        'example' => '1990-01-15',
                                    ],

                                    'currentPassword' => [
                                        'type' => 'string',
                                        'format' => 'password',
                                        'example' => 'OldPassword123!',
                                        'description' => 'Current password — required only when changing password.',
                                    ],

                                    'password' => [
                                        'type' => 'string',
                                        'format' => 'password',
                                        'example' => 'NewPassword123!',
                                        'description' => 'New password (requires currentPassword and confirmPassword).',
                                    ],

                                    'confirmPassword' => [
                                        'type' => 'string',
                                        'format' => 'password',
                                        'example' => 'NewPassword123!',
                                        'description' => 'Must match password.',
                                    ],

                                    'subscribedToNewsLetter' => [
                                        'type' => 'boolean',
                                        'example' => true,
                                    ],

                                    'image' => [
                                        'type' => 'string',
                                        'example' => 'data:image/jpeg;base64,...',
                                        'description' => 'Profile image as base64 encoded string.',
                                    ],

                                    'deleteImage' => [
                                        'type' => 'boolean',
                                        'example' => false,
                                        'description' => 'Set true to remove existing profile image.',
                                    ],
                                ],
                            ],

                            'example' => [
                                'firstName' => 'Api',
                                'lastName' => 'DocUpdated',
                                'phone' => '9998887777',
                            ],

                            'examples' => [
                                'update_partial_profile' => [
                                    'summary' => 'Update selected fields',

                                    'value' => [
                                        'firstName' => 'Api',
                                        'lastName' => 'DocUpdated',
                                        'phone' => '9998887777',
                                    ],
                                ],

                                'update_full_profile' => [
                                    'summary' => 'Update full profile',

                                    'value' => [
                                        'firstName' => 'John',
                                        'lastName' => 'Doe',
                                        'email' => 'john@example.com',
                                        'phone' => '1234567890',
                                        'gender' => 'Male',
                                        'dateOfBirth' => '1990-01-15',
                                        'subscribedToNewsLetter' => true,
                                        'password' => 'NewPassword123!',
                                        'confirmPassword' => 'NewPassword123!',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(
                        description: 'Customer profile updated successfully.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => '1529',
                                    '_id' => '1529',
                                    'firstName' => 'Api',
                                    'lastName' => 'DocUpdated',
                                    'email' => 'john@example.com',
                                    'phone' => '9998887777',
                                    'status' => '1',
                                    'subscribedToNewsLetter' => false,
                                    'isVerified' => 'false',
                                    'isSuspended' => 'false',
                                    'success' => true,
                                    'message' => 'Customer profile updated successfully',
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/customer/profile',
            uriVariables: [],
            status: 200,
            input: CustomerProfileInput::class,
            read: false,
            processor: CustomerProfileProcessor::class,
            openapi: new Operation(
                tags: ['Customer Profile'],
                summary: 'Delete the Customer Account',
                description: 'Deletes the account of the customer the bearer token belongs to. The current password in the body confirms the deletion. Refused while the customer has pending or processing orders.',
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['password'],

                                'properties' => [
                                    'password' => [
                                        'type' => 'string',
                                        'example' => 'current-password',
                                    ],
                                ],
                            ],

                            'example' => ['password' => 'current-password'],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(
                        description: 'Customer account deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'success' => true,
                                    'message' => 'Your account has been deleted successfully.',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Response(
                        description: 'The password is missing or incorrect, or the customer has pending or processing orders.',
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: CustomerQueryResolver::class,
            args: [],
            description: 'The profile of the customer the bearer token belongs to. Takes no arguments.',
        ),
        new Mutation(
            name: 'update',
            args: [
                'firstName' => ['type' => 'String'],
                'lastName' => ['type' => 'String'],
                'email' => ['type' => 'String'],
                'phone' => ['type' => 'String'],
                'gender' => ['type' => 'String'],
                'dateOfBirth' => ['type' => 'String', 'description' => 'Date of birth as YYYY-MM-DD.'],
                'currentPassword' => ['type' => 'String', 'description' => 'Current password, required only when changing the password.'],
                'password' => ['type' => 'String', 'description' => 'New password.'],
                'confirmPassword' => ['type' => 'String', 'description' => 'The new password again.'],
                'subscribedToNewsLetter' => ['type' => 'Boolean'],
                'image' => ['type' => 'String', 'description' => 'Profile image as a base64 data URI.'],
                'deleteImage' => ['type' => 'Boolean', 'description' => 'True to remove the profile image.'],
            ],
            input: CustomerProfileInput::class,
            output: CustomerProfileOutput::class,
            processor: CustomerProfileProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'Update the profile of the customer the bearer token belongs to. Send only the fields to change.',
        ),
        new Mutation(
            name: 'delete',
            args: [
                'password' => ['type' => 'String', 'description' => 'The current password, which confirms the deletion.'],
            ],
            input: CustomerProfileInput::class,
            processor: CustomerProfileProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'Delete the account of the customer the bearer token belongs to. Returns the deleted customer\'s id.',
        ),
    ]
)]
class CustomerProfile
{
    /**
     * The id.
     */
    #[ApiProperty(readable: true, writable: false, identifier: true)]
    #[Groups(['query'])]
    public ?string $id = null;

    /**
     * The first name.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $first_name = null;

    /**
     * The last name.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $last_name = null;

    /**
     * The email.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $email = null;

    /**
     * The phone.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $phone = null;

    /**
     * The gender.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $gender = null;

    /**
     * The date of birth.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $date_of_birth = null;

    /**
     * The status.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $status = null;

    /**
     * The subscribed to news letter.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?bool $subscribed_to_news_letter = null;

    /**
     * The is verified.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $is_verified = null;

    /**
     * The is suspended.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $is_suspended = null;

    /**
     * The id of the customer's group.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?int $customer_group_id = null;

    /**
     * The code of the customer's group.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $customer_group_code = null;

    /**
     * The name of the customer's group.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $customer_group_name = null;

    /**
     * The image.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $image = null;

    /**
     * The success.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query', 'mutation'])]
    public ?string $message = null;
}
