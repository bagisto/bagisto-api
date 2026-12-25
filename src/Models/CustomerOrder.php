<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use ApiPlatform\OpenApi\Model\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\BagistoApi\Dto\CancelOrderInput;
use Webkul\BagistoApi\Dto\CancelOrderOutput;
use Webkul\BagistoApi\Dto\CustomerOrder\CustomerOrderDetailDto;
use Webkul\BagistoApi\Dto\CustomerOrder\CustomerOrderListDto;
use Webkul\BagistoApi\Dto\ReorderInput;
use Webkul\BagistoApi\Dto\ReorderOutput;
use Webkul\BagistoApi\State\CancelOrderProcessor;
use Webkul\BagistoApi\State\CustomerOrderProvider;
use Webkul\BagistoApi\State\ReorderProcessor;
use Webkul\Sales\Models\RefundProxy;
use Webkul\Sales\Repositories\OrderRepository;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'CustomerOrder',
    uriTemplate: '/customer-orders',
    operations: [
        new GetCollection(
            uriTemplate: '/customer-orders',
            provider: CustomerOrderProvider::class,
            output: CustomerOrderListDto::class,
            normalizationContext: ['skip_null_values' => false],
            openapi: new Operation(
                tags: ['Customer Orders'],
                summary: 'List the Customer\'s Orders',
                description: 'Orders placed by the authenticated customer, newest first; `status` filters by exact order status. `per_page` (default 10, at most 50) and `page` select the page.',
            ),
        ),
        new Get(
            uriTemplate: '/customer-orders/{id}',
            provider: CustomerOrderProvider::class,
            output: CustomerOrderDetailDto::class,
            normalizationContext: ['skip_null_values' => false],
            openapi: new Operation(
                tags: ['Customer Orders'],
                summary: 'Get an Order of the Customer',
                description: 'One order placed by the authenticated customer, with its items, addresses, payment and shipments. Answers `401` without a customer token, `403` for another customer\'s order and `404` for an unknown ID.',
            ),
        ),
        new Post(
            uriTemplate: '/customer-orders/{id}/cancel',
            status: 200,
            requirements: ['id' => '\d+'],
            input: false,
            output: CancelOrderOutput::class,
            read: false,
            processor: CancelOrderProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Customer Orders'],
                summary: 'Cancel an Order of the Customer',
                description: 'Cancels a pending order of the authenticated customer. `success` is false when core refuses to cancel it.',
                parameters: [
                    new Parameter('id', 'path', 'Order ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Response(
                        description: 'The result of the cancellation.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 411,
                                    'success' => true,
                                    'message' => 'Order has been canceled successfully',
                                    'orderId' => 411,
                                    'status' => 'canceled',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'Order not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/customer-orders/{id}/reorder',
            status: 200,
            requirements: ['id' => '\d+'],
            input: false,
            output: ReorderOutput::class,
            read: false,
            processor: ReorderProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Operation(
                tags: ['Customer Orders'],
                summary: 'Reorder an Order of the Customer',
                description: 'Adds the items of an order of the authenticated customer to their cart, the way the storefront\'s reorder does. `itemsAddedCount` says how many were added.',
                parameters: [
                    new Parameter('id', 'path', 'Order ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Response(
                        description: 'The items added to the cart.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 411,
                                    'success' => true,
                                    'message' => '2 item(s) from your previous order have been added to your cart',
                                    'orderId' => 411,
                                    'itemsAddedCount' => 2,
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(description: 'Order not found. Another customer\'s answers `403`; a request without a customer token, `401`.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            provider: CustomerOrderProvider::class,
            description: 'One order placed by the authenticated customer, with its items, addresses, payment and shipments. Another customer\'s order is refused. Pass the IRI or the numeric ID as `id`; an unknown ID is an error.',
        ),
        new QueryCollection(
            provider: CustomerOrderProvider::class,
            description: 'Orders placed by the authenticated customer, newest first; `status` filters by exact order status. Cursor pagination: `first` takes the first N rows (after `after` when given), `last` without `before` takes the last N, and `before` takes the N rows before that cursor; N defaults to 10 and is capped at 50, and `first: 0` returns an empty page.',
            paginationType: 'cursor',
            args: [
                'status' => [
                    'type' => 'String',
                    'description' => 'Filter orders by status (pending, processing, completed, canceled, closed, fraud).',
                ],

                'first' => [
                    'type' => 'Int',
                    'description' => 'Number of items to return from the start.',
                ],

                'last' => [
                    'type' => 'Int',
                    'description' => 'Number of items to return from the end.',
                ],

                'after' => [
                    'type' => 'String',
                    'description' => 'Cursor to start pagination after.',
                ],

                'before' => [
                    'type' => 'String',
                    'description' => 'Cursor to start pagination before.',
                ],
            ],
        ),
        new Mutation(
            name: 'cancel',
            args: [
                'orderId' => [
                    'type' => 'Int!',
                    'description' => 'The ID of the order to cancel.',
                ],
            ],
            input: CancelOrderInput::class,
            output: CancelOrderOutput::class,
            processor: CancelOrderProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Cancel a pending order of the authenticated customer.',
        ),
        new Mutation(
            name: 'reorder',
            args: [
                'orderId' => [
                    'type' => 'Int!',
                    'description' => 'The ID of the order whose items to add to the cart.',
                ],
            ],
            input: ReorderInput::class,
            output: ReorderOutput::class,
            processor: ReorderProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Add the items of an order of the authenticated customer to their cart.',
        ),
    ],
)]
class CustomerOrder extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'orders';

    /**
     * The order note stays out of the API so the schema matches on every supported core.
     *
     * @var array
     */
    protected $hidden = [
        'order_note',
    ];

    /**
     * The attributes cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'increment_id' => 'string',
        'status' => 'string',
        'channel_name' => 'string',
        'is_guest' => 'boolean',
        'customer_email' => 'string',
        'customer_first_name' => 'string',
        'customer_last_name' => 'string',
        'shipping_method' => 'string',
        'shipping_title' => 'string',
        'shipping_description' => 'string',
        'coupon_code' => 'string',
        'is_gift' => 'boolean',
        'total_item_count' => 'int',
        'total_qty_ordered' => 'int',
        'base_currency_code' => 'string',
        'channel_currency_code' => 'string',
        'order_currency_code' => 'string',
        'grand_total' => 'float',
        'base_grand_total' => 'float',
        'grand_total_invoiced' => 'float',
        'base_grand_total_invoiced' => 'float',
        'grand_total_refunded' => 'float',
        'base_grand_total_refunded' => 'float',
        'sub_total' => 'float',
        'base_sub_total' => 'float',
        'sub_total_invoiced' => 'float',
        'base_sub_total_invoiced' => 'float',
        'sub_total_refunded' => 'float',
        'base_sub_total_refunded' => 'float',
        'discount_percent' => 'float',
        'discount_amount' => 'float',
        'base_discount_amount' => 'float',
        'discount_invoiced' => 'float',
        'base_discount_invoiced' => 'float',
        'discount_refunded' => 'float',
        'base_discount_refunded' => 'float',
        'tax_amount' => 'float',
        'base_tax_amount' => 'float',
        'tax_amount_invoiced' => 'float',
        'base_tax_amount_invoiced' => 'float',
        'tax_amount_refunded' => 'float',
        'base_tax_amount_refunded' => 'float',
        'shipping_amount' => 'float',
        'base_shipping_amount' => 'float',
        'shipping_invoiced' => 'float',
        'base_shipping_invoiced' => 'float',
        'shipping_refunded' => 'float',
        'base_shipping_refunded' => 'float',
        'shipping_discount_amount' => 'float',
        'base_shipping_discount_amount' => 'float',
        'shipping_tax_amount' => 'float',
        'base_shipping_tax_amount' => 'float',
        'shipping_tax_refunded' => 'float',
        'base_shipping_tax_refunded' => 'float',
        'sub_total_incl_tax' => 'float',
        'base_sub_total_incl_tax' => 'float',
        'shipping_amount_incl_tax' => 'float',
        'base_shipping_amount_incl_tax' => 'float',
        'customer_id' => 'int',
        'channel_id' => 'int',
        'applied_cart_rule_ids' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * API Platform identifier.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Whether the order holds an item the customer may not cancel, such as a booking without cancellation,
     * by core's own rule; a value the provider preloaded for the page is used as it is.
     */
    public function getHasNonCancelableBookingAttribute(?bool $value = null): bool
    {
        return $value ?? in_array((int) $this->id, static::nonCancelableOrderIds([(int) $this->id]), true);
    }

    /**
     * The ids, out of the given ones, of orders holding an item core's OrderItem::isCancelableByCustomer() refuses.
     *
     * @param  array<int, int>  $orderIds
     * @return array<int, int>
     */
    public static function nonCancelableOrderIds(array $orderIds): array
    {
        if (! $orderIds) {
            return [];
        }

        return app(OrderRepository::class)
            ->with('items.booking')
            ->findWhereIn('id', $orderIds)
            ->filter(fn ($order) => $order->items->contains(fn ($item) => ! $item->isCancelableByCustomer()))
            ->map(fn ($order) => (int) $order->id)
            ->values()
            ->all();
    }

    /**
     * Customer full name computed from first + last name.
     */
    #[ApiProperty(writable: false, description: 'Customer full name.')]
    public function getCustomerFullNameAttribute(): string
    {
        return $this->customer_first_name.' '.$this->customer_last_name;
    }

    /**
     * Get the top-level order items (excludes child items).
     */
    #[ApiProperty(writable: false)]
    public function items(): HasMany
    {
        return $this->hasMany(CustomerOrderItem::class, 'order_id')
            ->whereNull('parent_id');
    }

    /**
     * Get the order addresses (billing + shipping).
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerOrderAddress::class, 'order_id')
            ->whereIn('address_type', ['order_billing', 'order_shipping']);
    }

    /**
     * Get the payment record for the order.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(CustomerOrderPayment::class, 'order_id');
    }

    /**
     * Get the shipments for this order.
     */
    #[ApiProperty(writable: false)]
    public function shipments(): HasMany
    {
        return $this->hasMany(CustomerOrderShipment::class, 'order_id');
    }

    /**
     * Get the invoices for this order.
     */
    #[ApiProperty(writable: false)]
    public function invoices(): HasMany
    {
        return $this->hasMany(CustomerInvoice::class, 'order_id');
    }

    /**
     * Get the refunds for this order.
     */
    #[ApiProperty(writable: false)]
    public function refunds(): HasMany
    {
        return $this->hasMany(RefundProxy::modelClass(), 'order_id');
    }
}
