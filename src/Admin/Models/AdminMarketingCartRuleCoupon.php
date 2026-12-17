<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingCartRuleCouponCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingCartRuleCouponDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingCartRuleCouponGenerateInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingCartRuleCouponMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminMarketingCartRuleCouponCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminMarketingCartRuleCouponGenerateProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingCartRuleCouponMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingCartRuleCouponProcessor;
use Webkul\BagistoApi\Admin\State\AdminMarketingCartRuleCouponWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminMarketingCartRuleCoupon',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/marketing/cart-rules/{cart_rule_id}/coupons',
            provider: AdminMarketingCartRuleCouponCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Promotions'],
                summary: 'List Coupons for a Cart Rule',
                description: 'The coupon codes of one cart rule with their usage limits, use counts and expiry. An unknown cart rule answers `404`.',
                parameters: [
                    new Model\Parameter('cart_rule_id', 'path', 'Parent cart rule ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Coupons for the cart rule.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 22,
                                            'cartRuleId' => 47,
                                            'code' => 'SUMMER10',
                                            'usageLimit' => 100,
                                            'usagePerCustomer' => 1,
                                            'timesUsed' => 0,
                                            'type' => 1,
                                            'isPrimary' => false,
                                            'expiredAt' => '2026-12-31',
                                            'createdAt' => '2026-06-09T13:48:29+05:30',
                                            'updatedAt' => '2026-06-09T13:48:29+05:30',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
                                        'lastPage' => 1,
                                        'total' => 1,
                                        'from' => 1,
                                        'to' => 1,
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Cart rule not found.'),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/marketing/cart-rules/{cart_rule_id}/coupons',
            input: AdminMarketingCartRuleCouponCreateInput::class,
            processor: AdminMarketingCartRuleCouponProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Promotions'],
                summary: 'Create a Single Coupon Code for a Cart Rule',
                description: 'Adds one coupon code to the cart rule. `code` is required and must be unique across all coupons; `usage_limit`, `usage_per_customer` and `expired_at` are optional. An unknown cart rule answers `404`.',
                parameters: [
                    new Model\Parameter('cart_rule_id', 'path', 'Parent cart rule ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['code'],

                                'properties' => [
                                    'code' => [
                                        'type' => 'string',
                                        'example' => 'WELCOME10',
                                    ],

                                    'usage_limit' => [
                                        'type' => 'integer',
                                        'example' => 100,
                                        'nullable' => true,
                                    ],

                                    'usage_per_customer' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                        'nullable' => true,
                                    ],

                                    'expired_at' => [
                                        'type' => 'string',
                                        'format' => 'date',
                                        'nullable' => true,
                                        'example' => '2027-12-31',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Coupon created.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 22,
                                    'cartRuleId' => 47,
                                    'code' => 'SUMMER10',
                                    'usageLimit' => 100,
                                    'usagePerCustomer' => 1,
                                    'timesUsed' => 0,
                                    'type' => 1,
                                    'isPrimary' => false,
                                    'expiredAt' => '2026-12-31',
                                    'createdAt' => '2026-06-09T13:48:29+05:30',
                                    'updatedAt' => '2026-06-09T13:48:29+05:30',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Cart rule not found.'),
                    '422' => new Model\Response(description: 'Validation failed (e.g. code missing or already in use).'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/marketing/cart-rules/{cart_rule_id}/coupons/{id}',
            provider: AdminMarketingCartRuleCouponWriteProvider::class,
            processor: AdminMarketingCartRuleCouponProcessor::class,
            requirements: [
                'cart_rule_id' => '\d+',
                'id' => '\d+',
            ],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Marketing: Promotions'],
                summary: 'Delete a Coupon',
                description: 'Deletes one coupon code of the cart rule. An unknown coupon, or one of another cart rule, answers `404`.',
                parameters: [
                    new Model\Parameter('cart_rule_id', 'path', 'Parent cart rule ID', true, schema: ['type' => 'integer']),
                    new Model\Parameter('id', 'path', 'Coupon ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Coupon deleted.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'message' => 'Coupon deleted.',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Coupon not found, or it does not belong to this cart rule.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminMarketingCartRuleCouponCollectionProvider::class,
            paginationType: 'cursor',
            description: 'List coupons for a cart rule.',
            extraArgs: [
                'cartRuleId' => [
                    'type' => 'Int!',
                    'description' => 'Parent cart rule ID.',
                ],
            ],
        ),
        new Mutation(
            name: 'create',
            input: AdminMarketingCartRuleCouponCreateInput::class,
            processor: AdminMarketingCartRuleCouponProcessor::class,
            description: 'Create a single coupon for a cart rule.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminMarketingCartRuleCouponDeleteInput::class,
            processor: AdminMarketingCartRuleCouponProcessor::class,
            description: 'Delete a coupon.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'cartRuleId' => ['type' => 'Int'],
                'indices' => ['type' => 'Iterable', 'description' => 'Coupon IDs to delete.'],
            ],
            input: AdminMarketingCartRuleCouponMassDeleteInput::class,
            output: AdminMarketingCartRuleCouponMassDelete::class,
            read: false,
            processor: AdminMarketingCartRuleCouponMassDeleteProcessor::class,
            description: 'Mass-delete coupons for a cart rule.',
        ),
        new Mutation(
            name: 'generate',
            args: [
                'cartRuleId' => ['type' => 'Int'],
                'couponQty' => ['type' => 'Int', 'description' => 'How many codes to generate (1-100).'],
                'format' => ['type' => 'String', 'description' => 'One of: alphabetic, alphanumeric, numeric.'],
                'length' => ['type' => 'Int', 'description' => 'Code length between 4 and 30.'],
                'prefix' => ['type' => 'String', 'description' => 'Optional prefix.'],
                'suffix' => ['type' => 'String', 'description' => 'Optional suffix.'],
            ],
            input: AdminMarketingCartRuleCouponGenerateInput::class,
            output: AdminMarketingCartRuleCouponGenerate::class,
            read: false,
            processor: AdminMarketingCartRuleCouponGenerateProcessor::class,
            description: 'Bulk-generate coupons for a cart rule.',
        ),
    ],
)]
class AdminMarketingCartRuleCoupon
{
    use AcceptsCamelCaseWrites;

    /**
     * The id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $id = null;

    /**
     * The cart rule id.
     */
    #[ApiProperty(writable: false)]
    public ?int $cart_rule_id = null;

    /**
     * The code.
     */
    #[ApiProperty(writable: false)]
    public ?string $code = null;

    /**
     * The usage limit.
     */
    #[ApiProperty(writable: false)]
    public ?int $usage_limit = null;

    /**
     * The usage per customer.
     */
    #[ApiProperty(writable: false)]
    public ?int $usage_per_customer = null;

    /**
     * The times used.
     */
    #[ApiProperty(writable: false)]
    public ?int $times_used = null;

    /**
     * The type.
     */
    #[ApiProperty(writable: false)]
    public ?int $type = null;

    /**
     * The is primary.
     */
    #[ApiProperty(writable: false)]
    public ?bool $is_primary = null;

    /**
     * When the coupon expires.
     */
    #[ApiProperty(writable: false)]
    public ?string $expired_at = null;

    /**
     * The creation time.
     */
    #[ApiProperty(writable: false)]
    public ?string $created_at = null;

    /**
     * The last update time.
     */
    #[ApiProperty(writable: false)]
    public ?string $updated_at = null;

    /**
     * The success.
     */
    #[ApiProperty(writable: false)]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[ApiProperty(writable: false)]
    public ?string $message = null;
}
