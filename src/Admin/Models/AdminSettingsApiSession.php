<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminLoginInput;
use Webkul\BagistoApi\Admin\Dto\AdminLogoutInput;
use Webkul\BagistoApi\Admin\Dto\AdminTokenRefreshInput;
use Webkul\BagistoApi\Admin\Dto\AdminTwoFactorVerifyInput;
use Webkul\BagistoApi\Admin\State\AdminLoginProcessor;
use Webkul\BagistoApi\Admin\State\AdminLogoutProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsApiSessionCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminTokenRefreshProcessor;
use Webkul\BagistoApi\Admin\State\AdminTwoFactorVerifyProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminApiSession',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/settings/api-sessions',
            provider: AdminSettingsApiSessionCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Settings: API Sessions'],
                summary: 'List Every Active Admin API Session',
                description: 'Every live login session of every admin user, newest first. Requires the `settings.api.sessions` permission.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page (1-based).', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: [
                        'type' => 'integer',
                        'example' => 10,
                    ]),
                    new Model\Parameter('admin_id', 'query', 'Filter by admin ID.', false, schema: ['type' => 'integer']),
                    new Model\Parameter('client_type', 'query', 'Filter by client type.', false, schema: [
                        'type' => 'string',
                        'enum' => AdminApiSession::CLIENT_TYPES,
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Paginated list in { data, meta } envelope.'),
                    '403' => new Model\Response(description: 'The role lacks `settings.api.sessions`.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminSettingsApiSessionCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'admin_id' => ['type' => 'Int'],
                'client_type' => ['type' => 'String'],
            ],
            description: 'Every active admin API session (cursor pagination). Requires settings.api.sessions.',
        ),
        new Mutation(
            name: 'create',
            input: AdminLoginInput::class,
            output: AdminLogin::class,
            processor: AdminLoginProcessor::class,
            description: 'Log in with email and password and get an access and refresh token, or a challengeToken for verifyTwoFactorAdminApiSession when twoFactorRequired is true. Reachable without a token.',
        ),
        new Mutation(
            name: 'verifyTwoFactor',
            args: [
                'backupCode' => ['type' => 'String', 'description' => 'One of the backup codes given when two-factor authentication was enabled; each works once. Send this or code.'],
                'challengeToken' => ['type' => 'String', 'description' => 'The challengeToken returned by the login.'],
                'code' => ['type' => 'String', 'description' => 'The 6-digit code from the authenticator app. Send this or backupCode.'],
            ],
            input: AdminTwoFactorVerifyInput::class,
            output: AdminTwoFactorVerify::class,
            read: false,
            processor: AdminTwoFactorVerifyProcessor::class,
            description: 'Finish a login that returned twoFactorRequired with an authenticator code or a backup code. Reachable without a token.',
        ),
        new Mutation(
            name: 'refresh',
            args: [
                'refreshToken' => ['type' => 'String', 'description' => 'The refresh token from the last login or refresh.'],
            ],
            input: AdminTokenRefreshInput::class,
            output: AdminTokenRefresh::class,
            read: false,
            processor: AdminTokenRefreshProcessor::class,
            description: 'Exchange a refresh token for a new access and refresh token. Reachable without a token.',
        ),
        new Mutation(
            name: 'deleteCurrent',
            args: [],
            input: AdminLogoutInput::class,
            output: AdminLogout::class,
            read: false,
            processor: AdminLogoutProcessor::class,
            description: 'Log out of the current session.',
        ),
        new Mutation(
            name: 'deleteAll',
            args: [],
            input: AdminLogoutInput::class,
            output: AdminLogoutAll::class,
            read: false,
            processor: AdminLogoutProcessor::class,
            description: 'Log out of every session of the signed-in admin.',
        ),
    ],
)]
class AdminSettingsApiSession extends AdminSessionResource {}
