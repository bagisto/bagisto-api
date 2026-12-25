<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Dto\CartData;
use Webkul\BagistoApi\Dto\CartInput;
use Webkul\BagistoApi\Dto\CheckoutAddressInput;
use Webkul\BagistoApi\Dto\CheckoutAddressOutput;
use Webkul\BagistoApi\Dto\CheckoutOrderOutput;
use Webkul\BagistoApi\Dto\CheckoutPaymentConfirmationInput;
use Webkul\BagistoApi\Dto\CheckoutPaymentConfirmationOutput;
use Webkul\BagistoApi\Dto\CheckoutPaymentMethodOutput;
use Webkul\BagistoApi\Dto\CheckoutPaymentSessionInput;
use Webkul\BagistoApi\Dto\CheckoutPaymentSessionOutput;
use Webkul\BagistoApi\Dto\CheckoutShippingMethodOutput;
use Webkul\BagistoApi\Resolver\CartQueryResolver;
use Webkul\BagistoApi\State\CartProvider;
use Webkul\BagistoApi\State\CartTokenMutationProvider;
use Webkul\BagistoApi\State\CartTokenProcessor;
use Webkul\BagistoApi\State\CheckoutPaymentConfirmationProcessor;
use Webkul\BagistoApi\State\CheckoutPaymentSessionProcessor;
use Webkul\BagistoApi\State\CheckoutProcessor;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'Cart',
    operations: [
        new Get(
            uriTemplate: '/cart',
            uriVariables: [],
            output: CartData::class,
            provider: CartProvider::class,
            normalizationContext: [
                'groups' => ['query', 'mutation'],
                'skip_null_values' => false,
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Get the Cart',
                description: 'Returns the cart of the bearer token, a customer token or a guest cart token, with its items, totals, coupon, addresses and selected shipping and payment method. The totals are recollected on every read.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The cart.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 6888,
                                    'cartToken' => null,
                                    'customerId' => 1537,
                                    'channelId' => 1,
                                    'itemsCount' => 1,

                                    'items' => [
                                        [
                                            'id' => 7765,
                                            'cartId' => 6888,
                                            'productId' => 1,
                                            'name' => "Coastal Breeze Men's Blue Zipper Hoodie",
                                            'sku' => 'COASTALBREEZEMENSHOODIE',
                                            'quantity' => 1,
                                            'price' => 100,
                                            'total' => 100,
                                            'type' => 'simple',
                                            'formattedPrice' => '$100.00',
                                            'formattedTotal' => '$100.00',
                                        ],
                                    ],

                                    'subtotal' => 100,
                                    'grandTotal' => 100,
                                    'taxAmount' => 0,
                                    'discountAmount' => 0,
                                    'couponCode' => null,
                                    'formattedSubtotal' => '$100.00',
                                    'formattedGrandTotal' => '$100.00',
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'No bearer token was sent.'),
                    '404' => new Model\Response(description: 'The signed-in customer has no cart. A missing or unknown token answers `401`.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_create',
            uriTemplate: '/cart',
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Create a Cart',
                description: 'Without an `Authorization` header, creates a guest cart and returns its `cartToken`; send it as `Authorization: Bearer <cartToken>` on every other cart call. With a customer token, returns the customer\'s active cart, creating it when there is none.',
                requestBody: new Model\RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => new \ArrayObject,
                            ],

                            'example' => new \ArrayObject,
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'The new guest cart with its token, or the customer\'s cart.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 6891,
                                    'cartToken' => '81975c94-4d61-4be8-b2f9-3562d58e646c',
                                    'customerId' => null,
                                    'channelId' => 1,
                                    'itemsCount' => 0,
                                    'items' => [],
                                    'subtotal' => 0,
                                    'grandTotal' => 0,
                                    'taxAmount' => 0,
                                    'discountAmount' => 0,
                                    'couponCode' => null,
                                    'formattedSubtotal' => '$0.00',
                                    'formattedGrandTotal' => '$0.00',
                                    'sessionToken' => '81975c94-4d61-4be8-b2f9-3562d58e646c',
                                    'isGuest' => true,
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_add_item',
            uriTemplate: '/cart/items',
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            deserialize: false,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Add a Product to the Cart',
                description: 'Adds a product to the cart of the bearer token, with its quantity and the options its product type needs.',
                requestBody: new Model\RequestBody(
                    description: 'Product to add to cart.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['productId'],

                                'properties' => [
                                    'productId' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                        'description' => 'Product ID.',
                                    ],

                                    'quantity' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                        'description' => 'Quantity, 1 when omitted.',
                                    ],

                                    'selectedConfigurableOption' => [
                                        'type' => 'integer',
                                        'description' => 'Child variant product ID (configurable products).',
                                    ],

                                    'superAttribute' => [
                                        'type' => 'object',
                                        'description' => 'Super attribute values {attributeId: optionValue} (configurable products).',
                                    ],

                                    'qty' => [
                                        'type' => 'object',
                                        'description' => 'Quantities per associated product {productId: quantity} (grouped products).',
                                    ],

                                    'bundleOptions' => [
                                        'type' => 'object',
                                        'description' => 'Bundle options {optionId: [productIds]} (bundle products).',
                                    ],

                                    'bundleOptionQty' => [
                                        'type' => 'object',
                                        'description' => 'Bundle option quantities {optionId: quantity} (bundle products, optional).',
                                    ],

                                    'links' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'description' => 'Download link IDs (downloadable products).',
                                    ],

                                    'customizableOptions' => [
                                        'type' => 'object',
                                        'description' => 'Customizable option values {optionId: value}.',
                                    ],

                                    'booking' => [
                                        'type' => 'object',
                                        'description' => 'Booking data - varies by booking type (appointment, default, table, rental, event).',
                                    ],

                                    'specialNote' => [
                                        'type' => 'string',
                                        'description' => 'Special note for table bookings.',
                                    ],

                                    'isBuyNow' => [
                                        'type' => 'integer',
                                        'enum' => [0, 1],
                                        'description' => 'Buy now flag (0 = add to cart, 1 = buy now).',
                                    ],
                                ],
                            ],

                            'examples' => [
                                'simple_product' => [
                                    'summary' => 'Add Simple Product',
                                    'description' => 'Add a simple product to cart',

                                    'value' => [
                                        'productId' => 1,
                                        'quantity' => 1,
                                    ],
                                ],

                                'virtual_product' => [
                                    'summary' => 'Add Virtual Product',
                                    'description' => 'Add a virtual product (no shipping required)',

                                    'value' => [
                                        'productId' => 61,
                                        'quantity' => 1,
                                    ],
                                ],

                                'configurable_product' => [
                                    'summary' => 'Add Configurable Product',
                                    'description' => 'Add a configurable product by selecting variant options',

                                    'value' => [
                                        'productId' => 7,
                                        'quantity' => 1,
                                        'selectedConfigurableOption' => 8,

                                        'superAttribute' => [
                                            '23' => 3,
                                            '24' => 7,
                                        ],
                                    ],
                                ],

                                'grouped_product' => [
                                    'summary' => 'Add Grouped Product',
                                    'description' => 'Add a grouped product by specifying quantities for each associated product',

                                    'value' => [
                                        'productId' => 5,
                                        'quantity' => 1,

                                        'qty' => [
                                            '1' => 2,
                                            '3' => 1,
                                            '4' => 1,
                                        ],
                                    ],
                                ],

                                'bundle_product' => [
                                    'summary' => 'Add Bundle Product',
                                    'description' => 'Add a bundle product with selected bundle options',

                                    'value' => [
                                        'productId' => 6,
                                        'quantity' => 1,

                                        'bundleOptions' => [
                                            '1' => [1],
                                            '2' => [2],
                                            '3' => [3],
                                            '4' => [4],
                                        ],
                                    ],
                                ],

                                'downloadable_product' => [
                                    'summary' => 'Add Downloadable Product',
                                    'description' => 'Add a downloadable product with selected download links',

                                    'value' => [
                                        'productId' => 62,
                                        'quantity' => 1,
                                        'links' => [1, 2],
                                    ],
                                ],

                                'appointment_booking' => [
                                    'summary' => 'Add Appointment Booking',
                                    'description' => 'Book an appointment by selecting date and time slot',

                                    'value' => [
                                        'productId' => 63,
                                        'quantity' => 1,

                                        'booking' => [
                                            'date' => '2026-04-24',
                                            'slot' => '09:00 AM - 10:00 AM',
                                        ],
                                    ],
                                ],

                                'default_booking' => [
                                    'summary' => 'Add Default Booking',
                                    'description' => 'Book a default booking slot by selecting date and time',

                                    'value' => [
                                        'productId' => 64,
                                        'quantity' => 1,

                                        'booking' => [
                                            'date' => '2026-04-24',
                                            'slot' => '12:00 PM - 01:00 PM',
                                        ],
                                    ],
                                ],

                                'table_booking' => [
                                    'summary' => 'Add Table Booking',
                                    'description' => 'Reserve a restaurant table with date, time slot and special note',

                                    'value' => [
                                        'productId' => 65,
                                        'quantity' => 1,

                                        'booking' => [
                                            'date' => '2026-04-24',
                                            'slot' => '09:00 AM - 10:30 AM',
                                            'note' => 'Window seat please',
                                        ],
                                    ],
                                ],

                                'rental_daily_booking' => [
                                    'summary' => 'Add Rental Booking (Daily)',
                                    'description' => 'Rent a product for a date range',

                                    'value' => [
                                        'productId' => 66,
                                        'quantity' => 1,

                                        'booking' => [
                                            'renting_type' => 'daily',
                                            'date_from' => '2026-04-24',
                                            'date_to' => '2026-04-26',
                                        ],
                                    ],
                                ],

                                'event_booking' => [
                                    'summary' => 'Add Event Booking',
                                    'description' => 'Book event tickets by specifying quantities per ticket type',

                                    'value' => [
                                        'productId' => 67,
                                        'quantity' => 1,

                                        'booking' => [
                                            'qty' => [
                                                '37' => 2,
                                                '38' => 1,
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Product added to cart. Returns the full cart.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 6888,
                                    'cartToken' => null,
                                    'customerId' => 1537,
                                    'channelId' => 1,
                                    'itemsCount' => 1,

                                    'items' => [
                                        [
                                            'id' => 7765,
                                            'cartId' => 6888,
                                            'productId' => 1,
                                            'name' => "Coastal Breeze Men's Blue Zipper Hoodie",
                                            'sku' => 'COASTALBREEZEMENSHOODIE',
                                            'quantity' => 1,
                                            'price' => 100,
                                            'total' => 100,
                                            'type' => 'simple',
                                            'formattedPrice' => '$100.00',
                                            'formattedTotal' => '$100.00',
                                        ],
                                    ],

                                    'subtotal' => 100,
                                    'grandTotal' => 100,
                                    'taxAmount' => 0,
                                    'discountAmount' => 0,
                                    'couponCode' => null,
                                    'formattedSubtotal' => '$100.00',
                                    'formattedGrandTotal' => '$100.00',
                                ],
                            ],
                        ]),
                    ),
                    '400' => new Model\Response(
                        description: 'The product cannot be added: it is not saleable, or the store refused the options sent.',
                    ),
                    '422' => new Model\Response(
                        description: 'The productId or the quantity is missing or invalid, or a required option is missing.',
                    ),
                ],
            ),
        ),
        new Put(
            name: 'shop_cart_update_item',
            uriTemplate: '/cart/items/{id}',
            requirements: ['id' => '\d+'],
            input: CartInput::class,
            output: CartData::class,
            read: false,
            deserialize: false,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Change the Quantity of a Cart Item',
                description: 'Sets the quantity of one item of the cart of the bearer token.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Cart item ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['quantity'],

                                'properties' => [
                                    'quantity' => [
                                        'type' => 'integer',
                                        'example' => 3,
                                        'description' => 'New quantity.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Cart item quantity updated. Returns the full cart.'),
                    '400' => new Model\Response(description: 'The item is not in the cart, or its quantity cannot be changed.'),
                    '422' => new Model\Response(description: 'The quantity is missing or invalid.'),
                ],
            ),
        ),
        new Delete(
            name: 'shop_cart_remove_item',
            uriTemplate: '/cart/items/{id}',
            requirements: ['id' => '\d+'],
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            read: false,
            deserialize: false,
            processor: CartTokenProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Remove an Item from the Cart',
                description: 'Removes one item from the cart of the bearer token and returns the cart.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Cart item ID', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Updated cart with the item removed.'),
                    '400' => new Model\Response(description: 'The item is not in the cart.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_remove_items',
            uriTemplate: '/cart/items/mass-delete',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            deserialize: false,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Remove Several Items from the Cart',
                description: 'Removes the given items from the cart of the bearer token and returns the cart.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['itemIds'],

                                'properties' => [
                                    'itemIds' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'example' => [1, 2],
                                        'description' => 'Cart item IDs to remove.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Updated cart with the items removed.'),
                    '400' => new Model\Response(description: 'An item is not in the cart.'),
                    '422' => new Model\Response(description: 'The itemIds are missing or empty.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_move_items_to_wishlist',
            uriTemplate: '/cart/items/move-to-wishlist',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Move Cart Items to the Wishlist',
                description: 'Moves the given items from the cart of the bearer token to the authenticated customer\'s wishlist. Item IDs are scoped to the current cart.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['itemIds'],

                                'properties' => [
                                    'itemIds' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'example' => [1, 2],
                                    ],

                                    'quantities' => [
                                        'type' => 'array',

                                        'items' => [
                                            'type' => 'integer',
                                            'minimum' => 1,
                                        ],

                                        'example' => [1, 2],
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'The updated cart after its items were moved.'),
                    '401' => new Model\Response(description: 'A bearer cart token is required.'),
                    '404' => new Model\Response(description: 'The cart or its items were not found.'),
                    '422' => new Model\Response(description: 'The item IDs are missing or invalid.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_apply_coupon',
            uriTemplate: '/cart/coupon',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            deserialize: false,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Apply a Coupon to the Cart',
                description: 'Applies a discount coupon code to the cart of the bearer token.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['couponCode'],

                                'properties' => [
                                    'couponCode' => [
                                        'type' => 'string',
                                        'example' => 'DISCOUNT20',
                                        'description' => 'Coupon code to apply.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Coupon applied. Returns the full cart.'),
                    '400' => new Model\Response(description: 'The coupon is invalid, inactive or not applicable to this cart.'),
                    '422' => new Model\Response(description: 'The couponCode is missing.'),
                ],
            ),
        ),
        new Delete(
            name: 'shop_cart_remove_coupon',
            uriTemplate: '/cart/coupon',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            read: false,
            deserialize: false,
            processor: CartTokenProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Remove the Coupon from the Cart',
                description: 'Removes the applied coupon code from the cart of the bearer token and returns the cart.',
                responses: [
                    '200' => new Model\Response(description: 'Coupon removed. Returns the full cart.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_merge',
            uriTemplate: '/cart/merge',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            processor: CartTokenProcessor::class,
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Merge a Guest Cart into the Customer Cart',
                description: 'Merges a guest cart into the authenticated customer\'s cart. Requires the customer bearer token and the guest cart token (`guest_cart_token`) returned when the guest cart was created; `cart_id` is optional and must match that token.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['guest_cart_token'],

                                'properties' => [
                                    'guest_cart_token' => [
                                        'type' => 'string',
                                        'description' => 'The guest cart token returned by POST /api/shop/cart.',
                                        'example' => '2f1c6f7e-5a0b-4c1e-9d0a-1b2c3d4e5f60',
                                    ],

                                    'cart_id' => [
                                        'type' => 'integer',
                                        'description' => 'Optional. The ID of the guest cart; must match the token.',
                                        'example' => 6884,
                                    ],
                                ],
                            ],

                            'example' => [
                                'guest_cart_token' => '2f1c6f7e-5a0b-4c1e-9d0a-1b2c3d4e5f60',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Guest cart merged. Returns the customer\'s updated cart.'),
                    '404' => new Model\Response(description: 'Guest cart not found, or the guest cart token is missing or does not match.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_estimate_shipping',
            uriTemplate: '/cart/estimate-shipping',
            status: 200,
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Cart'],
                summary: 'Estimate Shipping and Tax for the Cart',
                description: 'Estimates the cart of the bearer token for the given country, state, postcode and optional shipping method.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['country', 'state', 'postcode'],

                                'properties' => [
                                    'country' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'state' => [
                                        'type' => 'string',
                                        'example' => 'CA',
                                    ],

                                    'postcode' => [
                                        'type' => 'string',
                                        'example' => '90001',
                                    ],

                                    'shippingMethod' => [
                                        'type' => 'string',
                                        'example' => 'flatrate_flatrate',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Estimated cart totals and shipping information.'),
                    '401' => new Model\Response(description: 'A bearer cart token is required.'),
                    '422' => new Model\Response(description: 'The address details are incomplete.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_save_address',
            uriTemplate: '/cart/addresses',
            status: 200,
            output: CheckoutAddressOutput::class,
            deserialize: false,
            processor: CheckoutProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Save the Billing and Shipping Addresses',
                description: 'Saves the billing and shipping addresses of the cart of the bearer token. Send `useForShipping: true` to ship to the billing address, or the shipping fields for a different one.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'required' => [
                                    'billingFirstName',
                                    'billingLastName',
                                    'billingEmail',
                                    'billingAddress',
                                    'billingCity',
                                    'billingCountry',
                                    'billingState',
                                    'billingPostcode',
                                    'billingPhoneNumber',
                                ],

                                'properties' => [
                                    'billingFirstName' => [
                                        'type' => 'string',
                                        'example' => 'John',
                                    ],

                                    'billingLastName' => [
                                        'type' => 'string',
                                        'example' => 'Doe',
                                    ],

                                    'billingEmail' => [
                                        'type' => 'string',
                                        'example' => 'john@example.com',
                                    ],

                                    'billingCompanyName' => [
                                        'type' => 'string',
                                        'example' => 'Example Inc.',
                                    ],

                                    'billingVatId' => [
                                        'type' => 'string',
                                        'description' => 'Validated against the billing country.',
                                    ],

                                    'billingAddress' => [
                                        'type' => 'string',
                                        'example' => '123 Main St',
                                    ],

                                    'billingCity' => [
                                        'type' => 'string',
                                        'example' => 'New York',
                                    ],

                                    'billingCountry' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'billingState' => [
                                        'type' => 'string',
                                        'example' => 'NY',
                                    ],

                                    'billingPostcode' => [
                                        'type' => 'string',
                                        'example' => '10001',
                                    ],

                                    'billingPhoneNumber' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],

                                    'useForShipping' => [
                                        'type' => 'boolean',
                                        'example' => true,
                                    ],

                                    'shippingFirstName' => [
                                        'type' => 'string',
                                        'example' => 'John',
                                    ],

                                    'shippingLastName' => [
                                        'type' => 'string',
                                        'example' => 'Doe',
                                    ],

                                    'shippingEmail' => [
                                        'type' => 'string',
                                        'example' => 'john@example.com',
                                    ],

                                    'shippingCompanyName' => [
                                        'type' => 'string',
                                        'example' => 'Example Inc.',
                                    ],

                                    'shippingAddress' => [
                                        'type' => 'string',
                                        'example' => '123 Main St',
                                    ],

                                    'shippingCity' => [
                                        'type' => 'string',
                                        'example' => 'New York',
                                    ],

                                    'shippingCountry' => [
                                        'type' => 'string',
                                        'example' => 'US',
                                    ],

                                    'shippingState' => [
                                        'type' => 'string',
                                        'example' => 'NY',
                                    ],

                                    'shippingPostcode' => [
                                        'type' => 'string',
                                        'example' => '10001',
                                    ],

                                    'shippingPhoneNumber' => [
                                        'type' => 'string',
                                        'example' => '1234567890',
                                    ],
                                ],
                            ],

                            'example' => [
                                'billingFirstName' => 'John',
                                'billingLastName' => 'Doe',
                                'billingEmail' => 'john@example.com',
                                'billingAddress' => '123 Main St',
                                'billingCity' => 'New York',
                                'billingCountry' => 'US',
                                'billingState' => 'NY',
                                'billingPostcode' => '10001',
                                'billingPhoneNumber' => '1234567890',
                                'useForShipping' => true,
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'The saved addresses.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 5564,
                                    'cartToken' => '1536',
                                    'customerId' => 1536,
                                    'billingFirstName' => 'John',
                                    'billingLastName' => 'Doe',
                                    'billingEmail' => 'john@example.com',
                                    'billingAddress' => '123 Main St',
                                    'billingCity' => 'New York',
                                    'billingCountry' => 'US',
                                    'billingState' => 'NY',
                                    'billingPostcode' => '10001',
                                    'billingPhoneNumber' => '1234567890',
                                    'shippingFirstName' => 'John',
                                    'shippingLastName' => 'Doe',
                                    'shippingEmail' => 'john@example.com',
                                    'shippingAddress' => '123 Main St',
                                    'shippingCity' => 'New York',
                                    'shippingCountry' => 'US',
                                    'shippingState' => 'NY',
                                    'shippingPostcode' => '10001',
                                    'shippingPhoneNumber' => '1234567890',
                                    'success' => true,
                                    'message' => 'Address saved successfully',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'An address field is missing or invalid.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_set_shipping_method',
            uriTemplate: '/cart/shipping-methods',
            status: 200,
            output: CheckoutShippingMethodOutput::class,
            deserialize: false,
            processor: CheckoutProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Select the Shipping Method',
                description: 'Saves `shippingMethod` on the cart of the bearer token. The cart needs its addresses first, and the code must be one of the rates GET /api/shop/cart/shipping-methods returns; the cart totals are recalculated.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['shippingMethod'],

                                'properties' => [
                                    'shippingMethod' => [
                                        'type' => 'string',
                                        'example' => 'flatrate_flatrate',
                                    ],
                                ],
                            ],

                            'example' => [
                                'shippingMethod' => 'flatrate_flatrate',
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Shipping method saved.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => '6887',
                                    'success' => true,
                                    'message' => 'Shipping method saved successfully',
                                    'cartToken' => '1536',
                                    'shippingMethod' => 'flatrate_flatrate',
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'No addresses saved, or the shipping method is not available.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_set_payment_method',
            uriTemplate: '/cart/payment-methods',
            status: 200,
            output: CheckoutPaymentMethodOutput::class,
            deserialize: false,
            processor: CheckoutProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Select the Payment Method',
                description: 'Saves `paymentMethod` on the cart of the bearer token; it must be one of the methods GET /api/shop/cart/payment-methods returns. For a redirect gateway the answer carries `paymentGatewayUrl` and `paymentData`, which include the optional `paymentSuccessUrl`, `paymentFailureUrl` and `paymentCancelUrl`.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['paymentMethod'],

                                'properties' => [
                                    'paymentMethod' => [
                                        'type' => 'string',
                                        'example' => 'moneytransfer',
                                    ],

                                    'paymentSuccessUrl' => [
                                        'type' => 'string',
                                        'example' => 'https://myapp.com/payment/success',
                                    ],

                                    'paymentFailureUrl' => [
                                        'type' => 'string',
                                        'example' => 'https://myapp.com/payment/failure',
                                    ],

                                    'paymentCancelUrl' => [
                                        'type' => 'string',
                                        'example' => 'https://myapp.com/payment/cancel',
                                    ],
                                ],
                            ],

                            'example' => ['paymentMethod' => 'moneytransfer'],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'Payment method saved.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'success' => true,
                                    'message' => 'Payment method saved successfully',
                                    'cartToken' => '1536',
                                    'paymentMethod' => 'moneytransfer',
                                    'paymentGatewayUrl' => null,
                                    'paymentData' => null,
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'No shipping method saved, or the payment method is not available.'),
                ],
            ),
        ),
        new Post(
            name: 'shop_cart_place_order',
            uriTemplate: '/cart/place-order',
            output: CheckoutOrderOutput::class,
            deserialize: false,
            processor: CheckoutProcessor::class,
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Place the Order',
                description: 'Places an order from the cart of the bearer token. The addresses, shipping method and payment method must already be saved on the cart.',
                requestBody: new Model\RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => new \ArrayObject,
                            ],

                            'example' => new \ArrayObject,
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Order placed, or a payment redirect is required. When `redirect` is false the order exists and `orderId` is set; when it is true no order exists yet and the shopper must be sent to `redirectUrl` to pay, and the order is created once the gateway returns.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'examples' => new \ArrayObject([
                                    'Order placed (cash on delivery, money transfer)' => [
                                        'value' => [
                                            'id' => 6887,
                                            'cartToken' => '1536',
                                            'orderId' => '2609',
                                            'redirect' => false,
                                            'redirectUrl' => null,
                                            'success' => true,
                                            'message' => 'Order placed successfully',
                                        ],
                                    ],

                                    'Payment redirect required (stripe, razorpay, payu, phonepe, paypal_standard)' => [
                                        'value' => [
                                            'id' => 6887,
                                            'cartToken' => '1536',
                                            'orderId' => null,
                                            'redirect' => true,
                                            'redirectUrl' => 'https://example.com/stripe/redirect',
                                            'success' => true,
                                            'message' => 'This payment method requires the shopper to complete payment on the gateway. Send them to redirectUrl; the order is created once the gateway confirms the payment.',
                                        ],
                                    ],
                                ]),
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'The cart is not ready: addresses, shipping or payment method missing.'),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/cart/payments/initiate',
            status: 200,
            input: CheckoutPaymentSessionInput::class,
            output: CheckoutPaymentSessionOutput::class,
            processor: CheckoutPaymentSessionProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Start Payment for an Online Payment Method',
                description: 'Starts payment for the online payment method saved on the cart of the bearer token, instead of placing the order. Addresses, shipping method and payment method must already be saved. `type` says how to hand the customer to the gateway: `redirect` (open `redirectUrl`: Stripe, PhonePe, PayGlocal), `form` (POST `formFields` to `formAction`: PayU, PayPal Standard) or `sdk` (open the gateway SDK with `sdkData`: Razorpay, PayPal Smart Button). For `redirect` and `form`, open the page in a WebView and watch for `successUrl` (paid) or `failureUrl` (failed or cancelled); the gateway\'s own return places the order. Then call `POST /api/shop/cart/payments/confirm` with `reference` to read it. For `sdk`, call the same endpoint with what the SDK returned. `reference` identifies this cart\'s payment and still resolves after the order is placed. Cash on delivery and money transfer are placed with `POST /api/shop/cart/place-order` instead. Stripe also returns `sessionId`, which the confirmation still accepts.',
                requestBody: new Model\RequestBody(
                    required: false,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'paymentMethod' => [
                                        'type' => 'string',
                                        'description' => 'Optional. When sent, it must match the payment method saved on the cart.',
                                        'example' => 'razorpay',
                                    ],
                                ],
                            ],

                            'example' => new \ArrayObject,
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'What the client needs to start the payment.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'examples' => [
                                    'redirect' => [
                                        'summary' => 'Stripe, PhonePe, PayGlocal',

                                        'value' => [
                                            'success' => true,
                                            'cartId' => 12,
                                            'method' => 'stripe',
                                            'type' => 'redirect',
                                            'reference' => '12',
                                            'sessionId' => 'cs_test_a1b2c3',
                                            'redirectUrl' => 'https://checkout.stripe.com/c/pay/cs_test_a1b2c3',
                                            'formAction' => null,
                                            'formFields' => null,
                                            'sdkData' => null,
                                            'successUrl' => 'https://example.com/checkout/onepage/success',
                                            'failureUrl' => 'https://example.com/checkout/cart',
                                            'message' => 'Payment started. Hand the customer to the gateway.',
                                        ],
                                    ],

                                    'form' => [
                                        'summary' => 'PayU, PayPal Standard',

                                        'value' => [
                                            'success' => true,
                                            'cartId' => 12,
                                            'method' => 'payu',
                                            'type' => 'form',
                                            'reference' => '12',
                                            'sessionId' => null,
                                            'redirectUrl' => null,
                                            'formAction' => 'https://test.payu.in/_payment',

                                            'formFields' => [
                                                'key' => 'gtKFFx',
                                                'txnid' => '12_1730798400',
                                                'amount' => '109.00',
                                                'hash' => 'a1b2c3',
                                            ],

                                            'sdkData' => null,
                                            'successUrl' => 'https://example.com/checkout/onepage/success',
                                            'failureUrl' => 'https://example.com/checkout/cart',
                                            'message' => 'Payment started. Hand the customer to the gateway.',
                                        ],
                                    ],

                                    'razorpay' => [
                                        'summary' => 'Razorpay',

                                        'value' => [
                                            'success' => true,
                                            'cartId' => 12,
                                            'method' => 'razorpay',
                                            'type' => 'sdk',
                                            'reference' => '12',
                                            'sessionId' => null,
                                            'redirectUrl' => null,
                                            'formAction' => null,
                                            'formFields' => null,

                                            'sdkData' => [
                                                'key' => 'rzp_test_xxxxx',
                                                'amount' => 10900,
                                                'currency' => 'INR',
                                                'order_id' => 'order_P9xYz',
                                            ],

                                            'successUrl' => null,
                                            'failureUrl' => null,
                                            'message' => 'Payment started. Hand the customer to the gateway.',
                                        ],
                                    ],

                                    'paypal_smart_button' => [
                                        'summary' => 'PayPal Smart Button',

                                        'value' => [
                                            'success' => true,
                                            'cartId' => 12,
                                            'method' => 'paypal_smart_button',
                                            'type' => 'sdk',
                                            'reference' => '12',
                                            'sessionId' => null,
                                            'redirectUrl' => null,
                                            'formAction' => null,
                                            'formFields' => null,

                                            'sdkData' => [
                                                'orderId' => '5O190127TN364715T',
                                                'clientId' => 'AbCdEf-sandbox-client-id',
                                                'currency' => 'USD',
                                                'intent' => 'capture',
                                            ],

                                            'successUrl' => null,
                                            'failureUrl' => null,
                                            'message' => 'Payment started. Hand the customer to the gateway.',
                                        ],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'A bearer cart token is required.'),
                    '404' => new Model\Response(description: 'The bearer token has no active cart.'),
                    '422' => new Model\Response(description: 'The cart is not ready, its payment method is not an online gateway or is not configured, the store currency is not supported, or the gateway refused the payment.'),
                ],
            ),
        ),
        new Post(
            uriTemplate: '/cart/payments/confirm',
            status: 200,
            input: CheckoutPaymentConfirmationInput::class,
            output: CheckoutPaymentConfirmationOutput::class,
            processor: CheckoutPaymentConfirmationProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
                'skip_null_values' => false,
            ],
            openapi: new Model\Operation(
                tags: ['Checkout'],
                summary: 'Confirm a Payment and Return Its Order',
                description: 'Returns the order of a payment started with `POST /api/shop/cart/payments/initiate`, for the cart of the bearer token. Stripe, PhonePe, PayGlocal, PayU and PayPal Standard: the gateway\'s own return places the order, so once the WebView reaches `successUrl` or `failureUrl` send `reference`; the answer carries the order with `paymentStatus: success`, or `paymentStatus: pending` while no order exists yet. A PayPal Standard order is placed when PayPal returns the customer and stays `paymentStatus: pending` until PayPal\'s IPN records the payment, so repeat the call until it reports success. Stripe also accepts `sessionId`, which verifies the session and places the order when neither the webhook nor the return did. Razorpay: send the three values the Razorpay checkout returns; the signature, the Razorpay order and the payment are verified against Razorpay before the order is placed paid and invoiced. PayPal Smart Button: send `paypalOrderId` once the customer approved the payment; the PayPal order must belong to this cart and total, it is captured, and the order is placed paid and invoiced. Nothing the app reports is trusted. Repeatable: once an order exists for the cart, every call returns it and no second order is placed.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'reference' => [
                                        'type' => 'string',
                                        'example' => '12',
                                    ],

                                    'sessionId' => [
                                        'type' => 'string',
                                        'example' => 'cs_test_123',
                                    ],

                                    'razorpayOrderId' => [
                                        'type' => 'string',
                                        'example' => 'order_P9xYz',
                                    ],

                                    'razorpayPaymentId' => [
                                        'type' => 'string',
                                        'example' => 'pay_P9xZa',
                                    ],

                                    'razorpaySignature' => [
                                        'type' => 'string',
                                        'example' => '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08',
                                    ],

                                    'paypalOrderId' => [
                                        'type' => 'string',
                                        'example' => '5O190127TN364715T',
                                    ],
                                ],
                            ],

                            'examples' => [
                                'reference' => [
                                    'summary' => 'Stripe, PhonePe, PayGlocal, PayU, PayPal Standard',
                                    'value' => ['reference' => '12'],
                                ],

                                'razorpay' => [
                                    'summary' => 'Razorpay',

                                    'value' => [
                                        'razorpayOrderId' => 'order_P9xYz',
                                        'razorpayPaymentId' => 'pay_P9xZa',
                                        'razorpaySignature' => '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08',
                                    ],
                                ],

                                'paypal_smart_button' => [
                                    'summary' => 'PayPal Smart Button',
                                    'value' => ['paypalOrderId' => '5O190127TN364715T'],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(
                        description: 'The order of the payment, or no order yet.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'examples' => [
                                    'success' => [
                                        'summary' => 'Paid and placed',

                                        'value' => [
                                            'success' => true,
                                            'cartId' => 12,
                                            'orderId' => '42',
                                            'orderIncrementId' => '42',
                                            'status' => 'processing',
                                            'paymentStatus' => 'success',
                                            'message' => 'Payment confirmed and order placed.',
                                        ],
                                    ],

                                    'pending' => [
                                        'summary' => 'No order yet',

                                        'value' => [
                                            'success' => false,
                                            'cartId' => 12,
                                            'orderId' => null,
                                            'orderIncrementId' => null,
                                            'status' => null,
                                            'paymentStatus' => 'pending',
                                            'message' => 'The payment has not been completed yet. No order has been placed.',
                                        ],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'A bearer cart token is required.'),
                    '404' => new Model\Response(description: 'The reference is not a cart of the bearer token, or the bearer has no active cart. A signed-in customer naming another customer\'s cart gets `403`.'),
                    '422' => new Model\Response(description: 'The payment method needs no confirmation, a required value is missing, or the payment could not be verified.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            output: CartData::class,
            resolver: CartQueryResolver::class,
            args: [],
            description: 'The cart of the bearer token, a customer token or a guest cart token, with its totals recollected. Takes no arguments.',
        ),
        new Mutation(
            name: 'create',
            args: [],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Create a guest cart and return its token in cartToken, or, with a customer token, return the customer\'s active cart.',
        ),
        new Mutation(
            name: 'addItem',
            args: [
                'productId' => [
                    'type' => 'Int',
                    'description' => 'Product ID.',
                ],

                'quantity' => [
                    'type' => 'Int',
                    'description' => 'Quantity, 1 when omitted.',
                ],

                'selectedConfigurableOption' => [
                    'type' => 'Int',
                    'description' => 'Selected configurable option (child product ID).',
                ],

                'superAttribute' => [
                    'type' => 'Iterable',
                    'description' => 'Super attributes for configurable products.',
                ],

                'qty' => [
                    'type' => 'Iterable',
                    'description' => 'Quantities for grouped product associated products.',
                ],

                'groupedQty' => [
                    'type' => 'String',
                    'description' => 'Grouped product quantities as JSON string. For example, `{"101":2,"102":1}`.',
                ],

                'bundleOptions' => [
                    'type' => 'String',
                    'description' => 'Bundle options JSON string. For example, `{"1":[1],"2":[2]}`.',
                ],

                'bundleOptionQty' => [
                    'type' => 'String',
                    'description' => 'Bundle option quantities JSON string. For example, `{"1":1,"2":2}`.',
                ],

                'links' => [
                    'type' => 'Iterable',
                    'description' => 'Downloadable product link IDs.',
                ],

                'customizableOptions' => [
                    'type' => 'Iterable',
                    'description' => 'Customizable options.',
                ],

                'booking' => [
                    'type' => 'String',
                    'description' => 'Booking options as JSON string.',
                ],

                'specialNote' => [
                    'type' => 'String',
                    'description' => 'Booking note / special request.',
                ],

                'bookingNote' => [
                    'type' => 'String',
                    'description' => 'Deprecated: use specialNote.',
                ],

                'isBuyNow' => [
                    'type' => 'Int',
                    'description' => 'Is buy now (0 = cart, 1 = buy now).',
                ],

                'options' => [
                    'type' => 'Iterable',
                    'description' => 'Product options.',
                ],

                'additional' => [
                    'type' => 'Iterable',
                    'description' => 'Additional product data.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Add a product to the cart of the bearer token, with the options its product type needs.',
        ),
        new Mutation(
            name: 'updateItem',
            args: [
                'cartItemId' => [
                    'type' => 'Int',
                    'description' => 'Cart item ID.',
                ],

                'quantity' => [
                    'type' => 'Int',
                    'description' => 'New quantity.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Set the quantity of one item of the cart of the bearer token.',
        ),
        new Mutation(
            name: 'removeItem',
            args: [
                'cartItemId' => [
                    'type' => 'Int',
                    'description' => 'Cart item ID.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Remove one item from the cart of the bearer token.',
        ),
        new Mutation(
            name: 'removeItems',
            args: [
                'itemIds' => [
                    'type' => 'Iterable',
                    'description' => 'Cart item IDs to remove.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Remove several items from the cart of the bearer token.',
        ),
        new Mutation(
            name: 'moveItemsToWishlist',
            args: [
                'itemIds' => [
                    'type' => 'Iterable',
                    'description' => 'Cart item IDs to move.',
                ],

                'quantities' => [
                    'type' => 'Iterable',
                    'description' => 'Quantity to move for each item, in the order of itemIds.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Move items of the cart of the bearer token to the authenticated customer\'s wishlist.',
        ),
        new Mutation(
            name: 'applyCoupon',
            args: [
                'couponCode' => [
                    'type' => 'String',
                    'description' => 'Coupon code to apply.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Apply a coupon code to the cart of the bearer token.',
        ),
        new Mutation(
            name: 'removeCoupon',
            args: [],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Remove the coupon code from the cart of the bearer token.',
        ),
        new Mutation(
            name: 'merge',
            args: [
                'guestCartToken' => [
                    'type' => 'String',
                    'description' => 'Guest cart token of the cart being merged.',
                ],

                'cartId' => [
                    'type' => 'Int',
                    'description' => 'Optional. The ID of the guest cart; must match the token.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Merge a guest cart into the authenticated customer\'s cart. Needs the customer bearer token and the guest cart token in guestCartToken.',
        ),
        new Mutation(
            name: 'estimateShipping',
            args: [
                'country' => [
                    'type' => 'String',
                    'description' => 'Country code.',
                ],

                'state' => [
                    'type' => 'String',
                    'description' => 'State code.',
                ],

                'postcode' => [
                    'type' => 'String',
                    'description' => 'Postcode.',
                ],

                'shippingMethod' => [
                    'type' => 'String',
                    'description' => 'Optional shipping method code to estimate with.',
                ],
            ],
            input: CartInput::class,
            output: CartData::class,
            provider: CartTokenMutationProvider::class,
            processor: CartTokenProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Estimate the shipping methods and tax of the cart of the bearer token for an address.',
        ),
        new Mutation(
            name: 'saveAddress',
            args: [
                'billingFirstName' => [
                    'type' => 'String',
                    'description' => 'Billing first name.',
                ],

                'billingLastName' => [
                    'type' => 'String',
                    'description' => 'Billing last name.',
                ],

                'billingEmail' => [
                    'type' => 'String',
                    'description' => 'Billing email.',
                ],

                'billingCompanyName' => [
                    'type' => 'String',
                    'description' => 'Billing company name.',
                ],

                'billingVatId' => [
                    'type' => 'String',
                    'description' => 'Billing VAT id, validated against the billing country.',
                ],

                'billingAddress' => [
                    'type' => 'String',
                    'description' => 'Billing address.',
                ],

                'billingCountry' => [
                    'type' => 'String',
                    'description' => 'Billing country.',
                ],

                'billingState' => [
                    'type' => 'String',
                    'description' => 'Billing state.',
                ],

                'billingCity' => [
                    'type' => 'String',
                    'description' => 'Billing city.',
                ],

                'billingPostcode' => [
                    'type' => 'String',
                    'description' => 'Billing postcode.',
                ],

                'billingPhoneNumber' => [
                    'type' => 'String',
                    'description' => 'Billing phone number.',
                ],

                'useForShipping' => [
                    'type' => 'Boolean',
                    'description' => 'Use address for shipping.',
                ],

                'shippingFirstName' => [
                    'type' => 'String',
                    'description' => 'Shipping first name.',
                ],

                'shippingLastName' => [
                    'type' => 'String',
                    'description' => 'Shipping last name.',
                ],

                'shippingEmail' => [
                    'type' => 'String',
                    'description' => 'Shipping email.',
                ],

                'shippingCompanyName' => [
                    'type' => 'String',
                    'description' => 'Shipping company name.',
                ],

                'shippingAddress' => [
                    'type' => 'String',
                    'description' => 'Shipping address.',
                ],

                'shippingCountry' => [
                    'type' => 'String',
                    'description' => 'Shipping country.',
                ],

                'shippingState' => [
                    'type' => 'String',
                    'description' => 'Shipping state.',
                ],

                'shippingCity' => [
                    'type' => 'String',
                    'description' => 'Shipping city.',
                ],

                'shippingPostcode' => [
                    'type' => 'String',
                    'description' => 'Shipping postcode.',
                ],

                'shippingPhoneNumber' => [
                    'type' => 'String',
                    'description' => 'Shipping phone number.',
                ],
            ],
            input: CheckoutAddressInput::class,
            output: CheckoutAddressOutput::class,
            processor: CheckoutProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Save the billing and shipping addresses of the cart of the bearer token.',
        ),
        new Mutation(
            name: 'setShippingMethod',
            args: [
                'shippingMethod' => [
                    'type' => 'String',
                    'description' => 'Shipping method code.',
                ],
            ],
            input: CheckoutAddressInput::class,
            output: CheckoutShippingMethodOutput::class,
            processor: CheckoutProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Select the shipping method of the cart of the bearer token.',
        ),
        new Mutation(
            name: 'setPaymentMethod',
            args: [
                'paymentMethod' => [
                    'type' => 'String',
                    'description' => 'Payment method code.',
                ],

                'paymentSuccessUrl' => [
                    'type' => 'String',
                    'description' => 'Payment success callback URL.',
                ],

                'paymentFailureUrl' => [
                    'type' => 'String',
                    'description' => 'Payment failure callback URL.',
                ],

                'paymentCancelUrl' => [
                    'type' => 'String',
                    'description' => 'Payment cancel callback URL.',
                ],
            ],
            input: CheckoutAddressInput::class,
            output: CheckoutPaymentMethodOutput::class,
            processor: CheckoutProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Select the payment method of the cart of the bearer token.',
        ),
        new Mutation(
            name: 'placeOrder',
            args: [],
            input: CheckoutAddressInput::class,
            output: CheckoutOrderOutput::class,
            processor: CheckoutProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Place the order of the cart of the bearer token. Returns the order ID, or the redirect URL when the payment method needs one.',
        ),
        new Mutation(
            name: 'initiatePayment',
            args: [
                'paymentMethod' => [
                    'type' => 'String',
                    'description' => 'Optional. When sent, it must match the payment method saved on the cart.',
                ],
            ],
            input: CheckoutPaymentSessionInput::class,
            output: CheckoutPaymentSessionOutput::class,
            processor: CheckoutPaymentSessionProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Start payment for the online payment method of the cart of the bearer token and return how to hand the customer to the gateway.',
        ),
        new Mutation(
            name: 'confirmPayment',
            args: [
                'reference' => [
                    'type' => 'String',
                    'description' => 'The reference initiatePaymentCart returned.',
                ],

                'sessionId' => [
                    'type' => 'String',
                    'description' => 'Stripe only: the Stripe Checkout Session ID returned when the payment was started.',
                ],

                'razorpayOrderId' => [
                    'type' => 'String',
                    'description' => 'Razorpay only: razorpay_order_id from the Razorpay checkout response.',
                ],

                'razorpayPaymentId' => [
                    'type' => 'String',
                    'description' => 'Razorpay only: razorpay_payment_id from the Razorpay checkout response.',
                ],

                'razorpaySignature' => [
                    'type' => 'String',
                    'description' => 'Razorpay only: razorpay_signature from the Razorpay checkout response.',
                ],

                'paypalOrderId' => [
                    'type' => 'String',
                    'description' => 'PayPal Smart Button only: the PayPal order id the customer approved.',
                ],
            ],
            input: CheckoutPaymentConfirmationInput::class,
            output: CheckoutPaymentConfirmationOutput::class,
            processor: CheckoutPaymentConfirmationProcessor::class,
            denormalizationContext: [
                'allow_extra_attributes' => true,
                'groups' => ['mutation'],
            ],
            normalizationContext: [
                'groups' => ['mutation'],
            ],
            description: 'Return the order of a payment started with initiatePaymentCart, placing it after a verified Razorpay or PayPal Smart Button payment.',
        ),
    ]
)]
class Cart
{
    /**
     * The cart id.
     */
    #[ApiProperty(identifier: true, readable: true, writable: false)]
    public ?int $id = null;
}
