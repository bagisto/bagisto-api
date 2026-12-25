<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\Serializer\Attribute\Groups;
use Webkul\BagistoApi\Dto\CartData;
use Webkul\BagistoApi\Dto\CreateWishlistInput;
use Webkul\BagistoApi\Dto\DeleteAllOutput;
use Webkul\BagistoApi\Dto\DeleteAllWishlistsInput;
use Webkul\BagistoApi\Dto\DeleteWishlistInput;
use Webkul\BagistoApi\Dto\MoveWishlistToCartInput;
use Webkul\BagistoApi\Resolver\WishlistQueryResolver;
use Webkul\BagistoApi\State\DeleteAllWishlistsProcessor;
use Webkul\BagistoApi\State\MoveWishlistToCartProcessor;
use Webkul\BagistoApi\State\WishlistItemProvider;
use Webkul\BagistoApi\State\WishlistProcessor;
use Webkul\BagistoApi\State\WishlistProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    operations: [
        new Get(
            provider: WishlistItemProvider::class,
            normalizationContext: [
                'groups' => ['wishlist:read', 'product:list'],
                'skip_null_values' => false,
            ],
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Get a Wishlist Item by ID',
                description: 'Returns one wishlist item owned by the authenticated customer, with the `product`, `customer` and `channel` embedded as IRIs.',
                responses: [
                    '200' => new Response(
                        description: 'The wishlist item.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 199,
                                    'createdAt' => '2026-07-02T11:54:46+05:30',
                                    'updatedAt' => '2026-07-02T11:54:46+05:30',
                                    'product' => '/api/shop/products/1',
                                    'customer' => '/api/shop/customers/1533',
                                    'channel' => '/api/shop/channels/1',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'Wishlist item not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
        new GetCollection(
            provider: WishlistProvider::class,
            normalizationContext: [
                'groups' => ['wishlist:read', 'product:list'],
                'skip_null_values' => false,
            ],
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'List the Customer\'s Wishlist Items',
                description: 'Returns every wishlist item for the authenticated customer in the current channel. Each row embeds `product`, `customer` and `channel` as IRIs.',
                responses: [
                    '200' => new Response(
                        description: 'List of wishlist items.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 199,
                                        'createdAt' => '2026-07-02T11:54:46+05:30',
                                        'updatedAt' => '2026-07-02T11:54:46+05:30',
                                        'product' => '/api/shop/products/1',
                                        'customer' => '/api/shop/customers/1533',
                                        'channel' => '/api/shop/channels/1',
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
                parameters: [
                    new Parameter(
                        name: 'sort',
                        in: 'query',
                        description: 'Column to sort by: `id` (default) or `created_at`. Compound form also accepted, e.g. `created_at-desc`.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['id', 'created_at', 'id-asc', 'id-desc', 'created_at-asc', 'created_at-desc'],
                        ],
                    ),
                    new Parameter(
                        name: 'order',
                        in: 'query',
                        description: 'Sort direction: `asc` (default) or `desc`. Use `desc` to show the most recently added items first.',
                        required: false,
                        schema: [
                            'type' => 'string',
                            'enum' => ['asc', 'desc'],
                        ],
                    ),
                ],
            ),
        ),
        new Post(
            processor: WishlistProcessor::class,
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Create a Wishlist Item',
                description: 'Add a product to the customer\'s wishlist.',
                requestBody: new RequestBody(
                    description: 'Wishlist item details.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['productId'],

                                'properties' => [
                                    'productId' => [
                                        'type' => 'integer',
                                        'format' => 'int64',
                                        'example' => 1,
                                    ],
                                ],
                            ],

                            'example' => [
                                'productId' => 1,
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Response(
                        description: 'Product added to wishlist.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 199,
                                    'createdAt' => '2026-07-02T11:54:46+05:30',
                                    'updatedAt' => '2026-07-02T11:54:46+05:30',
                                    'product' => '/api/shop/products/1',
                                    'customer' => '/api/shop/customers/1533',
                                    'channel' => '/api/shop/channels/1',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Response(description: 'Missing/invalid productId.'),
                ],
            ),
        ),
        new Delete(
            processor: WishlistProcessor::class,
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Remove a Wishlist Item',
                description: 'Removes the wishlist item by ID. Returns `204` No Content on success.',
                responses: [
                    '204' => new Response(description: 'Wishlist item removed. No content.'),
                    '404' => new Response(description: 'Wishlist item not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
        new Post(
            name: 'toggle_post',
            uriTemplate: '/wishlists/toggle',
            status: 200,
            processor: WishlistProcessor::class,
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Toggle a Product in Wishlist',
                description: 'Add product to wishlist if not present, or remove if already present.',
                requestBody: new RequestBody(
                    description: 'Toggle wishlist item.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['productId'],

                                'properties' => [
                                    'productId' => [
                                        'type' => 'integer',
                                        'format' => 'int64',
                                        'example' => 1,
                                    ],
                                ],
                            ],

                            'example' => [
                                'productId' => 1,
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(
                        description: 'Product toggled. `message` states whether it was added or removed.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 200,
                                    'createdAt' => '2026-07-02T11:55:12+05:30',
                                    'updatedAt' => '2026-07-02T11:55:12+05:30',
                                    'message' => 'Item Successfully Added To Wishlist',
                                    'product' => '/api/shop/products/1',
                                    'customer' => '/api/shop/customers/1533',
                                    'channel' => '/api/shop/channels/1',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Response(description: 'Missing/invalid productId.'),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/wishlists/{id}/move-to-cart',
            status: 200,
            requirements: ['id' => '\d+'],
            input: MoveWishlistToCartInput::class,
            output: CartData::class,
            read: false,
            processor: MoveWishlistToCartProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Move a Wishlist Item to the Cart',
                description: 'Moves the wishlist item into the authenticated customer\'s active cart and removes it from the wishlist. Returns the updated cart.',
                parameters: [
                    new Parameter('id', 'path', 'Wishlist item ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'quantity' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                        'description' => 'Quantity to add to cart (defaults to 1).',
                                    ],
                                ],
                            ],

                            'example' => [
                                'quantity' => 1,
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Response(description: 'Item moved to cart. Returns the updated cart.'),
                    '404' => new Response(description: 'Wishlist item not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/wishlists',
            uriVariables: [],
            status: 200,
            output: DeleteAllOutput::class,
            read: false,
            deserialize: false,
            processor: DeleteAllWishlistsProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Wishlists'],
                summary: 'Delete All Wishlist Items',
                description: 'Removes every wishlist item of the authenticated customer and returns how many were removed.',
                responses: [
                    '200' => new Response(
                        description: 'All wishlist items removed.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1533,
                                    'message' => 'All wishlist items have been removed successfully',
                                    'deletedCount' => 1,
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
            resolver: WishlistQueryResolver::class,
            description: 'One wishlist item of the authenticated customer on the current channel. Another customer\'s item is refused and any other is not found. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: WishlistProvider::class,
            description: 'The authenticated customer\'s wishlist on the current channel. `sort` is `id` or `created_at` (or `column-asc`/`column-desc`) and `order` is `asc` (default) or `desc`. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 30 and is capped at 50, and `first: 0` returns an empty page.',
            paginationType: 'cursor',
            extraArgs: [
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
        ),
        new Mutation(
            name: 'create',
            input: CreateWishlistInput::class,
            output: Wishlist::class,
            processor: WishlistProcessor::class,
        ),
        new Mutation(
            name: 'toggle',
            args: [
                'productId' => [
                    'type' => 'Int',
                    'description' => 'ID of the product to toggle in the wishlist.',
                ],
            ],
            input: CreateWishlistInput::class,
            output: Wishlist::class,
            processor: WishlistProcessor::class,
        ),
        new Mutation(
            name: 'delete',
            input: DeleteWishlistInput::class,
            processor: WishlistProcessor::class,
        ),
        new Mutation(
            name: 'moveToCart',
            args: [
                'wishlistItemId' => [
                    'type' => 'Int!',
                    'description' => 'ID of the wishlist item to move to cart.',
                ],

                'quantity' => [
                    'type' => 'Int',
                    'description' => 'Quantity of the item to add to cart (defaults to 1).',
                ],
            ],
            input: MoveWishlistToCartInput::class,
            output: CartData::class,
            processor: MoveWishlistToCartProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Move a wishlist item of the authenticated customer to their cart and return the cart.',
        ),
        new Mutation(
            name: 'deleteAll',
            args: [],
            input: DeleteAllWishlistsInput::class,
            output: DeleteAllOutput::class,
            processor: DeleteAllWishlistsProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Remove every wishlist item of the authenticated customer.',
        ),
    ],
)]
class Wishlist extends \Webkul\Customer\Models\Wishlist
{
    /**
     * Core 2.5.0 added boolean and integer casts here. The API contract keeps the plain
     * database values (0/1) that Bagisto 2.4 returned, so the subclass does not inherit them.
     */
    protected $casts = [
        'additional' => 'array',
    ];

    /**
     * The appends.
     */
    protected $appends = ['message'];

    /**
     * The response message.
     */
    public ?string $responseMessage = null;

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    #[Groups(['wishlist:read'])]
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * When the item was added, kept in the REST read group.
     */
    #[Groups(['wishlist:read'])]
    public function getCreated_at(): ?CarbonInterface
    {
        return $this->created_at;
    }

    /**
     * When the item was last changed, kept in the REST read group.
     */
    #[Groups(['wishlist:read'])]
    public function getUpdated_at(): ?CarbonInterface
    {
        return $this->updated_at;
    }

    /**
     * Get message attribute.
     */
    public function getMessageAttribute(): ?string
    {
        return $this->responseMessage;
    }

    /**
     * Set message.
     */
    public function setMessage(string $message): self
    {
        $this->responseMessage = $message;

        return $this;
    }

    /**
     * Product relationship for API.
     */
    #[ApiProperty(writable: false, description: 'Associated product.')]
    #[Groups(['wishlist:read'])]
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Customer relationship for API.
     */
    #[ApiProperty(writable: false, description: 'Customer who added the item.')]
    #[Groups(['wishlist:read'])]
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Channel relationship for API.
     */
    #[ApiProperty(writable: false, description: 'Channel where item was added.')]
    #[Groups(['wishlist:read'])]
    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class, 'channel_id');
    }
}
