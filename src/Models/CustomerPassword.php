<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GraphQl\Mutation;
use Webkul\BagistoApi\Dto\ForgotPasswordInput;
use Webkul\BagistoApi\Dto\ResetPasswordInput;
use Webkul\BagistoApi\State\ForgotPasswordProcessor;
use Webkul\BagistoApi\State\ResetPasswordProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerPassword',
    operations: [],
    graphQlOperations: [
        new Mutation(
            name: 'requestReset',
            args: [
                'email' => ['type' => 'String!', 'description' => 'The email of the customer account.'],
            ],
            input: ForgotPasswordInput::class,
            output: ForgotPassword::class,
            processor: ForgotPasswordProcessor::class,
            denormalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Email a password reset link to a customer of the current channel. The answer is the same whether or not the email is known.',
        ),
        new Mutation(
            name: 'reset',
            args: [
                'token' => ['type' => 'String!', 'description' => 'The token from the reset link.'],
                'email' => ['type' => 'String!', 'description' => 'The email of the customer account.'],
                'password' => ['type' => 'String!', 'description' => 'The new password.'],
                'passwordConfirmation' => ['type' => 'String', 'description' => 'The new password again.'],
            ],
            input: ResetPasswordInput::class,
            output: ResetPassword::class,
            processor: ResetPasswordProcessor::class,
            denormalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Set a new password with the token from a password reset link.',
        ),
    ],
)]
class CustomerPassword {}
