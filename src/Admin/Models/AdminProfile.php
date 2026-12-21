<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\NotExposed;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Symfony\Component\Serializer\Annotation\Groups;
use Webkul\BagistoApi\Admin\Dto\AdminAccountUpdateInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsUserDeleteSelfInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\Resolver\AdminProfileQueryResolver;
use Webkul\BagistoApi\Admin\State\AdminAccountUpdateProcessor;
use Webkul\BagistoApi\Admin\State\AdminProfileProvider;
use Webkul\BagistoApi\Admin\State\AdminSettingsUserDeleteSelfProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminAccount',
    operations: [
        new NotExposed(
            uriTemplate: '/accounts/{id}',
        ),
        new Get(
            uriTemplate: '/account',
            uriVariables: [],
            provider: AdminProfileProvider::class,
            normalizationContext: ['skip_null_values' => false],
            openapi: new Operation(
                tags: ['Admin Authentication'],
                summary: 'Get My Account',
                description: 'Returns the profile of the currently authenticated admin, with the kind of token sent (`session` for a login access token, `api_token` for an API token), its session or API token id, and when it expires (null for an API token without expiry).',
                responses: [
                    '200' => new Response(
                        description: "The authenticated admin's profile.",
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => '1',
                                    'name' => 'Example Admin',
                                    'email' => 'admin@example.com',
                                    'image' => null,
                                    'status' => '1',
                                    'roleId' => 1,
                                    'roleName' => 'Administrator',
                                    'tokenKind' => 'session',
                                    'tokenId' => 12,
                                    'tokenExpiresAt' => '2026-10-21T10:15:00+05:30',
                                    'success' => true,
                                    'message' => null,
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
            resolver: AdminProfileQueryResolver::class,
            args: [],
            description: "Read the authenticated admin's profile and the kind, id and expiry of the token in the Authorization header.",
        ),
        new Mutation(
            name: 'update',
            args: [
                'currentPassword' => ['type' => 'String', 'description' => 'Current password; required.'],
                'email' => ['type' => 'String', 'description' => 'Email address; left unchanged when omitted.'],
                'name' => ['type' => 'String', 'description' => 'Name.'],
                'password' => ['type' => 'String', 'description' => 'New password (min 6); omit to keep the current one.'],
                'passwordConfirmation' => ['type' => 'String', 'description' => 'New password again, required with password.'],
            ],
            input: AdminAccountUpdateInput::class,
            output: AdminAccountUpdate::class,
            read: false,
            processor: AdminAccountUpdateProcessor::class,
            description: "Update the signed-in admin's name, email and password; currentPassword is required. Needs a login session access token.",
        ),
        new Mutation(
            name: 'delete',
            args: [
                'password' => ['type' => 'String', 'description' => 'The calling admin\'s current password, for confirmation.'],
            ],
            input: AdminSettingsUserDeleteSelfInput::class,
            output: AdminSettingsUserDeleteSelf::class,
            read: false,
            processor: AdminSettingsUserDeleteSelfProcessor::class,
            description: 'Delete your own admin account (password-confirmed).',
        ),
    ],
)]
class AdminProfile
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(readable: true, writable: false, identifier: true)]
    #[Groups(['query'])]
    public ?string $id = null;

    /**
     * The name.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $name = null;

    /**
     * The email.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $email = null;

    /**
     * The image.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $image = null;

    /**
     * The status.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $status = null;

    /**
     * The role id.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?int $role_id = null;

    /**
     * The role name.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $role_name = null;

    /**
     * The kind of token the request was made with: session or api_token.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $token_kind = null;

    /**
     * The id of the session or API token the request was made with.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?int $token_id = null;

    /**
     * When the access token or API token expires, or null for an API token without expiry.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $token_expires_at = null;

    /**
     * The success.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['query'])]
    public ?string $message = null;
}
