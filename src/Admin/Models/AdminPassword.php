<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GraphQl\Mutation;
use Webkul\BagistoApi\Admin\Dto\AdminForgotPasswordInput;
use Webkul\BagistoApi\Admin\Dto\AdminResetPasswordInput;
use Webkul\BagistoApi\Admin\State\AdminPasswordProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminPassword',
    normalizationContext: ['skip_null_values' => false],
    operations: [],
    graphQlOperations: [
        new Mutation(
            name: 'requestReset',
            args: [
                'email' => ['type' => 'String', 'description' => 'Admin email address.'],
            ],
            input: AdminForgotPasswordInput::class,
            output: AdminForgotPassword::class,
            read: false,
            processor: AdminPasswordProcessor::class,
            description: 'Email an admin password reset link; the answer never says whether the email exists. Reachable without a token.',
        ),
        new Mutation(
            name: 'reset',
            args: [
                'email' => ['type' => 'String', 'description' => 'Admin email address.'],
                'password' => ['type' => 'String', 'description' => 'New password (min 6).'],
                'passwordConfirmation' => ['type' => 'String', 'description' => 'New password again.'],
                'token' => ['type' => 'String', 'description' => 'The token from the reset link emailed by forgot-password.'],
            ],
            input: AdminResetPasswordInput::class,
            output: AdminResetPassword::class,
            read: false,
            processor: AdminPasswordProcessor::class,
            description: 'Reset an admin password with the emailed token; revokes every API session. Reachable without a token.',
        ),
    ],
)]
class AdminPassword {}
