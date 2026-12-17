<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCustomerGdprDownloadDataProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCustomerGdprDownloadData',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/customers/{customer_id}/gdpr-download-data',
            uriVariables: [
                'customer_id' => new Link(parameterName: 'customer_id', fromClass: AdminCustomerGdprDownloadData::class, identifiers: ['id']),
            ],
            input: false,
            processor: AdminCustomerGdprDownloadDataProcessor::class,
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Customers: GDPR Requests'],
                summary: 'Download a GDPR Data Export for a Customer',
                description: 'Returns a JSON dump of every table referencing the customer\'s id (orders, addresses, reviews, wishlists, notes). No request body — the customer is identified by the path.',
                parameters: [
                    new Model\Parameter('customer_id', 'path', 'Customer ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'GDPR data export for the customer.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'customerId' => 14,
                                    'customerEmail' => 'jane@example.com',
                                    'generatedAt' => '2026-06-24T10:15:00+00:00',

                                    'data' => [
                                        'customer' => [
                                            'id' => 14,
                                            'firstName' => 'Jane',
                                            'lastName' => 'Doe',
                                            'email' => 'jane@example.com',
                                        ],

                                        'addresses' => [[
                                            'id' => 31,
                                            'city' => 'Mountain View',
                                            'country' => 'US',
                                            'postcode' => '94043',
                                        ]],
                                        'orders' => [[
                                            'id' => 1042,
                                            'incrementId' => '1042',
                                            'grandTotal' => 4000,
                                            'status' => 'completed',
                                        ]],
                                        'reviews' => [[
                                            'id' => 21,
                                            'productId' => 2358,
                                            'rating' => 5,
                                            'status' => 'approved',
                                        ]],
                                        'wishlist' => [[
                                            'id' => 88,
                                            'productId' => 2358,
                                        ]],
                                        'notes' => [[
                                            'id' => 7,
                                            'note' => 'Called the customer about delivery.',
                                        ]],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class AdminCustomerGdprDownloadData
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The customer id.
     */
    #[ApiProperty(writable: false)]
    public ?int $customer_id = null;

    /**
     * The customer email.
     */
    #[ApiProperty(writable: false)]
    public ?string $customer_email = null;

    /**
     * When it was generated.
     */
    #[ApiProperty(writable: false)]
    public ?string $generated_at = null;

    /**
     * The personal data held for the customer.
     *
     * @var array<string,mixed>|null
     */
    #[ApiProperty(writable: false)]
    public ?array $data = null;
}
