<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use Webkul\BagistoApi\Dto\SocialLoginInput;
use Webkul\BagistoApi\State\SocialLoginProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'SocialLogin',
    operations: [
        new Post(
            uriTemplate: '/customer/social-login',
            status: 200,
            description: 'Sign in (or sign up) with a Google, Facebook or LinkedIn token the client already holds.',
            input: SocialLoginInput::class,
            output: self::class,
            processor: SocialLoginProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Customer Authentication'],
                summary: 'Log In with a Social Account',
                description: 'Verify a provider token the app/web already obtained (Google Identity Services or a native SDK — no redirect), then sign the customer in, creating and linking the account on first sight. Returns a Bearer `token` for subsequent calls. Providers: `google`, `facebook`, `linkedin`.',
                requestBody: new RequestBody(
                    description: 'A provider and one of idToken / accessToken.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['provider'],

                                'properties' => [
                                    'provider' => [
                                        'type' => 'string',
                                        'enum' => ['google', 'facebook', 'linkedin'],
                                        'example' => 'google',
                                    ],

                                    'idToken' => [
                                        'type' => 'string',
                                        'description' => 'Google ID token (google only).',
                                        'example' => 'eyJhbGciOi…',
                                    ],

                                    'accessToken' => [
                                        'type' => 'string',
                                        'description' => 'OAuth access token (facebook / linkedin, or google).',
                                    ],

                                    'deviceToken' => [
                                        'type' => 'string',
                                        'description' => 'Optional FCM token to register push in the same call.',
                                    ],
                                ],
                            ],

                            'example' => [
                                'provider' => 'google',
                                'idToken' => 'eyJhbGciOi…',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(
                        description: 'Signed in. Store `token` as the bearer token. `isNewCustomer` marks a first-time sign-up.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1782,
                                    'token' => '1550|1LMsQ6…',
                                    'firstName' => 'Nadia',
                                    'lastName' => 'Rahman',
                                    'email' => 'nadia@example.com',
                                    'phone' => null,
                                    'isNewCustomer' => true,
                                    'success' => true,
                                    'message' => 'Signed in successfully.',
                                    'code' => null,
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Response(description: 'The provider token is invalid, was issued for another app, or carries no email (`social_token_invalid`, `social_token_audience`, `social_email_required`).'),
                    '403' => new Response(description: 'The provider is switched off or not configured (`provider_disabled`, `social_provider_not_configured`), or the account is inactive (`account_inactive`).'),
                    '422' => new Response(description: 'No token was sent (`social_token_required`), or the provider is not supported (`provider_not_supported`).'),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class SocialLogin extends CustomerAuthTokenResponse
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: false, writable: false, readable: true, required: false)]
    public ?int $id = null;

    /**
     * The id.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public ?int $_id = null;

    /**
     * The token.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $token = null;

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
     * The phone.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $phone = null;

    /**
     * The is new customer.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?bool $is_new_customer = null;

    /**
     * The success.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $message = null;

    /**
     * The code.
     */
    #[ApiProperty(writable: false, readable: true)]
    public ?string $code = null;
}
