<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCustomerApiSessionRevokeProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCustomerApiSessionRevoke',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Delete(
            uriTemplate: '/customers/{customer_id}/api-sessions',
            input: false,
            output: self::class,
            processor: AdminCustomerApiSessionRevokeProcessor::class,
            requirements: ['customer_id' => '\d+'],
            read: false,
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Customers: API Sessions'],
                summary: 'End Every Storefront Session of a Customer',
                description: 'Ends every live storefront session of the customer, on every device; their access and refresh tokens stop working at once and the customer has to log in again. Requires the `customers.api_sessions.delete` permission.',
                parameters: [
                    new Model\Parameter('customer_id', 'path', 'Customer ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 1529,
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: '`revoked` is how many sessions were ended.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'customerId' => 1529,
                                    'revoked' => 2,
                                    'message' => 'Sessions revoked: 2.',
                                ],
                            ],
                        ]),
                    ),
                    '403' => new Model\Response(description: 'The role lacks `customers.api_sessions.delete`.'),
                    '404' => new Model\Response(description: 'No customer has this id.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class AdminCustomerApiSessionRevoke
{
    use AcceptsCamelCaseWrites;

    /**
     * The customer whose sessions were ended.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $customer_id = null;

    /**
     * The customer id again, which names the customer as the id of the GraphQL payload.
     */
    #[ApiProperty(readable: false, writable: false)]
    public ?int $id = null;

    /**
     * How many sessions were ended.
     */
    #[ApiProperty(writable: false)]
    public ?int $revoked = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;
}
