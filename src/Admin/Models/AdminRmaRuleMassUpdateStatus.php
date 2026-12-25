<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminRmaRuleMassUpdateStatusInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminRmaRuleMassUpdateStatusProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminRmaRuleMassUpdateStatus',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(uriTemplate: '/rma/rules/mass-update-status', status: 200, input: AdminRmaRuleMassUpdateStatusInput::class, processor: AdminRmaRuleMassUpdateStatusProcessor::class, openapi: new Model\Operation(
            tags: ['Admin Sales: RMA'],
            summary: 'Mass Update RMA Rule Status',
            description: 'Requires the `sales.rma.rules.edit` permission.',
            requestBody: new Model\RequestBody(
                required: true,
                content: new \ArrayObject([
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'required' => ['indices', 'value'],

                            'properties' => [
                                'indices' => [
                                    'type' => 'array',
                                    'items' => ['type' => 'integer'],
                                    'example' => [3, 5],
                                ],

                                'value' => [
                                    'type' => 'integer',
                                    'enum' => [0, 1],
                                    'example' => 1,
                                ],
                            ],
                        ],
                    ],
                ]),
            ),
            responses: [
                '200' => new Model\Response(
                    description: 'The updated rule ids.',
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => [
                                'updated' => [3, 5],
                                'message' => 'Selected RMA rules updated successfully.',
                            ],
                        ],
                    ]),
                ),
            ],
        )),
    ],
    graphQlOperations: [],
)]
class AdminRmaRuleMassUpdateStatus
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true)]
    public ?int $id = 0;

    /**
     * The ids of the RMA rules whose status was updated.
     *
     * @var array<int,int>|null
     */
    public ?array $updated = null;

    /**
     * The message.
     */
    public ?string $message = null;
}
