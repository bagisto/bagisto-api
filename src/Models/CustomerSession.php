<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Illuminate\Support\Carbon;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Contracts\SnakeCaseFieldsResource;
use Webkul\BagistoApi\Dto\CustomerSessionRevokeInput;
use Webkul\BagistoApi\Dto\CustomerTokenRefreshInput;
use Webkul\BagistoApi\Dto\LoginInput;
use Webkul\BagistoApi\Dto\LogoutInput;
use Webkul\BagistoApi\Dto\SocialLoginInput;
use Webkul\BagistoApi\Dto\VerifyTokenInput;
use Webkul\BagistoApi\OpenApi\CustomerAuthResponses;
use Webkul\BagistoApi\State\CustomerLogoutAllProcessor;
use Webkul\BagistoApi\State\CustomerSessionCollectionProvider;
use Webkul\BagistoApi\State\CustomerSessionProcessor;
use Webkul\BagistoApi\State\CustomerTokenRefreshProcessor;
use Webkul\BagistoApi\State\LoginProcessor;
use Webkul\BagistoApi\State\LogoutProcessor;
use Webkul\BagistoApi\State\SocialLoginProcessor;
use Webkul\BagistoApi\State\VerifyTokenProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerSession',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/customer/sessions',
            provider: CustomerSessionCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Customer Authentication'],
                summary: "List the Signed-in Customer's Active Sessions",
                description: 'Every live session of the signed-in customer, with where each was last used from: app sessions newest first, then the sessions of logins on the storefront site (`source` is `web`) when the store keeps its sessions in the database. `isCurrent` marks the session of the access token sent. A web session is listed only: it has a negative `id` and cannot be revoked here.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The live sessions, newest first.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [[
                                    'id' => 41,
                                    'source' => 'api',
                                    'name' => 'iPhone 15',
                                    'clientType' => 'mobile',
                                    'ipAddress' => '203.0.113.5',
                                    'userAgent' => 'Shop/1.0',
                                    'lastIpAddress' => '203.0.113.5',
                                    'lastUserAgent' => 'Shop/1.0',
                                    'lastUsedAt' => '2026-10-23T10:00:00+00:00',
                                    'lastChannel' => 'rest',
                                    'refreshExpiresAt' => '2026-11-22T10:00:00+00:00',
                                    'expiresAt' => '2027-01-21T10:00:00+00:00',
                                    'isCurrent' => true,
                                    'createdAt' => '2026-10-23T10:00:00+00:00',
                                    'message' => null,
                                ]],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(
                        description: 'The access token is missing, invalid or its session ended (`unauthenticated`), or it expired (`access_token_expired`).',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => CustomerAuthResponses::UNAUTHENTICATED,
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/customer/sessions/{id}',
            processor: CustomerSessionProcessor::class,
            requirements: ['id' => '-?\d+'],
            read: false,
            openapi: new Model\Operation(
                tags: ['Customer Authentication'],
                summary: 'Revoke One of My Sessions',
                description: 'Ends one live session of the signed-in customer, for example on a lost phone; its access and refresh tokens stop working at once. Revoking the current session logs it out.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Session ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 41,
                    ]),
                ],
                responses: [
                    '204' => new Model\Response(description: 'Session ended.'),
                    '401' => new Model\Response(description: 'The access token is missing, invalid or expired (`unauthenticated`, `access_token_expired`).'),
                    '404' => new Model\Response(description: 'No live session has this id. Another customer\'s session answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: CustomerSessionCollectionProvider::class,
            paginationEnabled: false,
            description: "The signed-in customer's active sessions, newest first.",
        ),
        new Mutation(
            name: 'delete',
            input: CustomerSessionRevokeInput::class,
            processor: CustomerSessionProcessor::class,
            read: false,
            description: "End one of the signed-in customer's sessions.",
        ),
        new Mutation(
            name: 'create',
            input: LoginInput::class,
            output: CustomerLogin::class,
            processor: LoginProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'Sign a customer in on the current channel and return an access and refresh token pair. An optional guestCartToken merges that guest cart into the customer cart and returns its id in cartId. Errors carry extensions.code: invalid_credentials, account_inactive, account_unverified or too_many_login_attempts.',
        ),
        new Mutation(
            name: 'createSocial',
            args: [
                'provider' => [
                    'type' => 'String',
                    'description' => 'The social provider: google, facebook, twitter, github or linkedin.',
                ],

                'accessToken' => [
                    'type' => 'String',
                    'description' => 'The provider access token.',
                ],

                'idToken' => [
                    'type' => 'String',
                    'description' => 'The provider ID token, where the provider issues one.',
                ],

                'deviceToken' => [
                    'type' => 'String',
                    'description' => 'Device token for push notifications.',
                ],
            ],
            input: SocialLoginInput::class,
            output: SocialLogin::class,
            processor: SocialLoginProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'Sign a customer in with a social provider token, registering them on first use, and return an access and refresh token pair.',
        ),
        new Mutation(
            name: 'refresh',
            args: [
                'refreshToken' => [
                    'type' => 'String',
                    'description' => 'The refresh token from the last login or refresh.',
                ],
            ],
            input: CustomerTokenRefreshInput::class,
            output: CustomerTokenRefresh::class,
            processor: CustomerTokenRefreshProcessor::class,
            description: 'Exchange a customer refresh token for a new access and refresh token. Needs the storefront key only.',
        ),
        new Mutation(
            name: 'deleteCurrent',
            args: [
                'deviceToken' => [
                    'type' => 'String',
                    'description' => 'Device token to unregister.',
                ],
            ],
            input: LogoutInput::class,
            output: CustomerLogout::class,
            processor: LogoutProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'End the session of the customer access token, logging the customer out.',
        ),
        new Mutation(
            name: 'deleteAll',
            args: [
                'deviceToken' => [
                    'type' => 'String',
                    'description' => 'Device token to unregister.',
                ],
            ],
            input: LogoutInput::class,
            output: CustomerLogoutAll::class,
            processor: CustomerLogoutAllProcessor::class,
            description: 'End every session of the signed-in customer.',
        ),
        new Mutation(
            name: 'verify',
            args: [],
            input: VerifyTokenInput::class,
            output: VerifyToken::class,
            processor: VerifyTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            description: 'Check the customer access token and return the customer and session it belongs to.',
        ),
    ],
)]
class CustomerSession implements SnakeCaseFieldsResource
{
    use AcceptsCamelCaseWrites;

    /**
     * The source of a session started by an app login.
     */
    public const SOURCE_API = 'api';

    /**
     * The source of a session started by a login on the storefront site.
     */
    public const SOURCE_WEB = 'web';

    /**
     * The session id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * Where the session was started: api for an app login, web for a login on the storefront site.
     */
    #[ApiProperty(writable: false)]
    public ?string $source = null;

    /**
     * The device name given at login.
     */
    #[ApiProperty(writable: false)]
    public ?string $name = null;

    /**
     * The kind of client: web, mobile, pos, desktop or other.
     */
    #[ApiProperty(writable: false)]
    public ?string $client_type = null;

    /**
     * The address the session was started from.
     */
    #[ApiProperty(writable: false)]
    public ?string $ip_address = null;

    /**
     * The user agent the session was started with.
     */
    #[ApiProperty(writable: false)]
    public ?string $user_agent = null;

    /**
     * The address the session was last used from.
     */
    #[ApiProperty(writable: false)]
    public ?string $last_ip_address = null;

    /**
     * The user agent the session was last used with.
     */
    #[ApiProperty(writable: false)]
    public ?string $last_user_agent = null;

    /**
     * When the session was last used, recorded at most once a minute.
     */
    #[ApiProperty(writable: false)]
    public ?string $last_used_at = null;

    /**
     * The transport the session was last used over: rest or graphql.
     */
    #[ApiProperty(writable: false)]
    public ?string $last_channel = null;

    /**
     * When the session's refresh token expires unless it is refreshed.
     */
    #[ApiProperty(writable: false)]
    public ?string $refresh_expires_at = null;

    /**
     * When the session reaches its absolute lifetime.
     */
    #[ApiProperty(writable: false)]
    public ?string $expires_at = null;

    /**
     * Whether this is the session of the access token sent.
     */
    #[ApiProperty(writable: false)]
    public ?bool $is_current = null;

    /**
     * When the session was started.
     */
    #[ApiProperty(writable: false)]
    public ?string $created_at = null;

    /**
     * The message of a revoke.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;

    /**
     * Build the read-only resource of a storefront web session.
     */
    public static function fromWebSession(object $session): self
    {
        $lastUsedAt = Carbon::createFromTimestamp((int) $session->last_activity);

        $resource = new self;

        $resource->id = -(1 + (crc32((string) $session->id) % 2147483646));
        $resource->source = self::SOURCE_WEB;
        $resource->client_type = CustomerApiSession::CLIENT_TYPE_WEB;
        $resource->ip_address = $session->ip_address;
        $resource->user_agent = $session->user_agent;
        $resource->last_ip_address = $session->ip_address;
        $resource->last_user_agent = $session->user_agent;
        $resource->last_used_at = $lastUsedAt->toIso8601String();
        $resource->expires_at = $lastUsedAt->copy()->addMinutes((int) config('session.lifetime'))->toIso8601String();
        $resource->is_current = false;

        return $resource;
    }

    /**
     * Build the resource of a stored session.
     */
    public static function fromSession(CustomerApiSession $session, ?int $currentSessionId): self
    {
        $resource = new self;

        $resource->id = (int) $session->id;
        $resource->source = self::SOURCE_API;
        $resource->name = $session->name;
        $resource->client_type = $session->client_type;
        $resource->ip_address = $session->ip_address;
        $resource->user_agent = $session->user_agent;
        $resource->last_ip_address = $session->last_ip_address;
        $resource->last_user_agent = $session->last_user_agent;
        $resource->last_used_at = $session->last_used_at?->toIso8601String();
        $resource->last_channel = $session->last_channel;
        $resource->refresh_expires_at = $session->refresh_expires_at?->toIso8601String();
        $resource->expires_at = $session->expires_at?->toIso8601String();
        $resource->is_current = $currentSessionId === (int) $session->id;
        $resource->created_at = $session->created_at?->toIso8601String();

        return $resource;
    }
}
