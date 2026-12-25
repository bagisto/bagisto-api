<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminCartAddItemInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartCouponInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartRemoveItemInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartSaveAddressInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartSetPaymentMethodInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartSetShippingMethodInput;
use Webkul\BagistoApi\Admin\Dto\AdminCartUpdateItemsInput;
use Webkul\BagistoApi\Admin\Dto\AdminCreateDraftCartInput;
use Webkul\BagistoApi\Admin\Dto\AdminPlaceOrderInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminCartAddItemProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartApplyCouponProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartProvider;
use Webkul\BagistoApi\Admin\State\AdminCartRemoveCouponProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartRemoveItemProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartSaveAddressProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartSetPaymentMethodProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartSetShippingMethodProcessor;
use Webkul\BagistoApi\Admin\State\AdminCartUpdateItemsProcessor;
use Webkul\BagistoApi\Admin\State\AdminDraftCartProcessor;
use Webkul\BagistoApi\Admin\State\AdminPlaceOrderProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCart',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Get(
            uriTemplate: '/carts/{id}',
            provider: AdminCartProvider::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Get a Draft Cart',
                description: 'Returns the admin draft cart with items, totals, addresses, and selected shipping / payment.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Cart ID', true, schema: ['type' => 'integer']),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/carts/{id}/items',
            input: AdminCartAddItemInput::class,
            processor: AdminCartAddItemProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Add a Product to the Draft Cart',
                description: 'Adds the product to the cart using the shared `Cart::addProduct` flow — supports every product type. Body keys mirror the storefront add-to-cart payload (`productId`, `quantity`, plus type-specific `selectedConfigurableOption`, `superAttribute`, `bundleOptions`, `links`, `qty[]`, etc).',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => ['type' => 'object'],

                            'example' => [
                                'productId' => 142,
                                'quantity' => 1,
                            ],
                        ],
                    ]),
                ),
            ),
        ),
        new Put(
            uriTemplate: '/carts/{id}/items',
            input: AdminCartUpdateItemsInput::class,
            provider: AdminCartProvider::class,
            processor: AdminCartUpdateItemsProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Update Cart-Item Quantities',
                description: 'Bulk-update line-item quantities. `qty` is a map of cart_item_id → new quantity.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => [
                                'qty' => [
                                    '12' => 3,
                                    '13' => 1,
                                ],
                            ],
                        ],
                    ]),
                ),
            ),
        ),
        new Delete(
            uriTemplate: '/carts/{cart_id}/items/{id}',
            status: 200,
            provider: AdminCartProvider::class,
            processor: AdminCartRemoveItemProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Remove a Single Cart Item',
                description: 'Removes the cart item from the draft cart and recollects totals.',
                parameters: [
                    new Model\Parameter('cart_id', 'path', 'Cart ID', true, schema: ['type' => 'integer']),
                    new Model\Parameter('id', 'path', 'Cart item ID', true, schema: [
                        'type' => 'integer',
                        'example' => 41,
                    ]),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/carts/{id}/addresses',
            status: 200,
            input: AdminCartSaveAddressInput::class,
            processor: AdminCartSaveAddressProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Save the Billing and Shipping Addresses',
                description: 'Saves the billing (and shipping unless `billing.useForShipping` is true) addresses for the draft cart and recollects totals.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => [
                                'billing' => [
                                    'firstName' => 'Jane', 'lastName' => 'Doe',
                                    'email' => 'jane@example.com',
                                    'address' => ['12 Main St'],
                                    'city' => 'Berlin', 'country' => 'DE', 'state' => 'BE',
                                    'postcode' => '10115', 'phone' => '+4930123456',
                                    'useForShipping' => true,
                                ],
                            ],
                        ],
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/carts/{id}/coupon',
            status: 200,
            input: AdminCartCouponInput::class,
            processor: AdminCartApplyCouponProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Apply a Coupon Code',
                description: 'Applies a coupon code to the draft cart. Answers `404` if the coupon is unknown / inactive; `422` if the same coupon is already applied; `200` on success.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => ['code' => 'WELCOME10'],
                        ],
                    ]),
                ),
            ),
        ),
        new Delete(
            uriTemplate: '/carts/{id}/coupon',
            status: 200,
            input: false,
            provider: AdminCartProvider::class,
            processor: AdminCartRemoveCouponProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Remove the Applied Coupon',
                description: 'Removes the currently applied coupon (if any) from the draft cart and recollects totals.',
            ),
        ),
        new Post(
            uriTemplate: '/carts/{id}/shipping-methods',
            status: 200,
            input: AdminCartSetShippingMethodInput::class,
            processor: AdminCartSetShippingMethodProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Select a Shipping Method for the Draft Cart',
                description: 'Saves the selected shipping method on the cart and recollects totals. Requires both billing and shipping addresses to already be saved (`409` if missing).',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => ['shippingMethod' => 'flatrate_flatrate'],
                        ],
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/carts/{id}/payment-methods',
            status: 200,
            input: AdminCartSetPaymentMethodInput::class,
            processor: AdminCartSetPaymentMethodProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Sales: Order Creation'],
                summary: 'Select a Payment Method for the Draft Cart',
                description: 'Saves the selected payment method on the cart and recollects totals. Requires a shipping method to already be selected (`409` if missing).',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'example' => ['method' => 'cashondelivery'],
                        ],
                    ]),
                ),
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            provider: AdminCartProvider::class,
            description: 'Get a draft cart by ID. Use `adminCart(id: ...)` where `id` is the resource IRI `/api/admin/carts/{id}`.',
        ),
        new Mutation(
            name: 'addItem',
            input: AdminCartAddItemInput::class,
            output: self::class,
            processor: AdminCartAddItemProcessor::class,
            description: 'Add a product to a draft cart. `cartId` is the draft cart id; other keys mirror the storefront add-to-cart shape.',
        ),
        new Mutation(
            name: 'updateItems',
            input: AdminCartUpdateItemsInput::class,
            output: self::class,
            processor: AdminCartUpdateItemsProcessor::class,
            description: 'Bulk-update quantities on a draft cart.',
        ),
        new Mutation(
            name: 'removeItem',
            input: AdminCartRemoveItemInput::class,
            output: self::class,
            processor: AdminCartRemoveItemProcessor::class,
            description: 'Remove a single line item from the draft cart.',
        ),
        new Mutation(
            name: 'saveAddress',
            input: AdminCartSaveAddressInput::class,
            output: self::class,
            processor: AdminCartSaveAddressProcessor::class,
            description: 'Save billing and shipping addresses on the draft cart.',
        ),
        new Mutation(
            name: 'applyCoupon',
            input: AdminCartCouponInput::class,
            output: self::class,
            processor: AdminCartApplyCouponProcessor::class,
            description: 'Apply a coupon code to the draft cart.',
        ),
        new Mutation(
            name: 'removeCoupon',
            input: AdminCartCouponInput::class,
            output: self::class,
            processor: AdminCartRemoveCouponProcessor::class,
            description: 'Remove the applied coupon from the draft cart.',
        ),
        new Mutation(
            name: 'setShippingMethod',
            input: AdminCartSetShippingMethodInput::class,
            output: self::class,
            processor: AdminCartSetShippingMethodProcessor::class,
            description: 'Save the selected shipping method on the draft cart. Both addresses must be saved first (`409` otherwise).',
        ),
        new Mutation(
            name: 'setPaymentMethod',
            input: AdminCartSetPaymentMethodInput::class,
            output: self::class,
            processor: AdminCartSetPaymentMethodProcessor::class,
            description: 'Save the selected payment method on the draft cart. Shipping method must be selected first (`409` otherwise).',
        ),
        new Mutation(
            name: 'placeOrder',
            args: [
                'cartId' => ['type' => 'Int', 'description' => 'Draft cart ID to finalise into an order.'],
            ],
            input: AdminPlaceOrderInput::class,
            output: AdminPlaceOrder::class,
            read: false,
            processor: AdminPlaceOrderProcessor::class,
            description: 'Finalise a draft cart into an order.',
        ),
        new Mutation(
            name: 'create',
            input: AdminCreateDraftCartInput::class,
            output: AdminDraftCart::class,
            processor: AdminDraftCartProcessor::class,
            description: 'Create an empty admin draft cart for the given customer.',
        ),
    ],
)]
class AdminCart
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
    public ?int $customer_id = null;

    /**
     * The is guest.
     */
    public ?bool $is_guest = null;

    /**
     * The is active.
     */
    public ?bool $is_active = null;

    /**
     * The items count.
     */
    public ?int $items_count = null;

    /**
     * The items qty.
     */
    public ?int $items_qty = null;

    /**
     * The sub total.
     */
    public ?float $sub_total = null;

    /**
     * The formatted sub total.
     */
    public ?string $formatted_sub_total = null;

    /**
     * The grand total.
     */
    public ?float $grand_total = null;

    /**
     * The formatted grand total.
     */
    public ?string $formatted_grand_total = null;

    /**
     * The shipping amount.
     */
    public ?float $shipping_amount = null;

    /**
     * The formatted shipping amount.
     */
    public ?string $formatted_shipping_amount = null;

    /**
     * The tax total.
     */
    public ?float $tax_total = null;

    /**
     * The formatted tax total.
     */
    public ?string $formatted_tax_total = null;

    /**
     * The discount amount.
     */
    public ?float $discount_amount = null;

    /**
     * The formatted discount amount.
     */
    public ?string $formatted_discount_amount = null;

    /**
     * The coupon code.
     */
    public ?string $coupon_code = null;

    /**
     * The shipping method.
     */
    public ?string $shipping_method = null;

    /**
     * The payment method.
     */
    public ?string $payment_method = null;

    /**
     * The payment method title.
     */
    public ?string $payment_method_title = null;

    /**
     * The have stockable items.
     */
    public ?bool $have_stockable_items = null;

    /**
     * The items in the cart.
     *
     * @var array<int, array>
     */
    public array $items = [];

    /**
     * The billing address.
     */
    public ?array $billing_address = null;

    /**
     * The shipping address.
     */
    public ?array $shipping_address = null;

    /**
     * The success.
     */
    public ?bool $success = null;

    /**
     * The message.
     */
    public ?string $message = null;
}
