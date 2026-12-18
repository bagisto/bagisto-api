<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GraphQl\Mutation;
use Webkul\BagistoApi\Dto\ResendVerificationEmailInput;
use Webkul\BagistoApi\Dto\VerifyAccountInput;
use Webkul\BagistoApi\State\ResendVerificationEmailProcessor;
use Webkul\BagistoApi\State\VerifyAccountProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerVerification',
    operations: [],
    graphQlOperations: [
        new Mutation(
            name: 'confirm',
            args: [
                'token' => ['type' => 'String!', 'description' => 'The token from the verification email.'],
            ],
            input: VerifyAccountInput::class,
            output: VerifyAccount::class,
            processor: VerifyAccountProcessor::class,
            denormalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Verify a customer account with the token from its verification email.',
        ),
        new Mutation(
            name: 'resend',
            args: [
                'email' => ['type' => 'String!', 'description' => 'The email of the customer account.'],
            ],
            input: ResendVerificationEmailInput::class,
            output: ResendVerificationEmail::class,
            processor: ResendVerificationEmailProcessor::class,
            denormalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Send the verification email of a customer account again.',
        ),
    ],
)]
class CustomerVerification {}
