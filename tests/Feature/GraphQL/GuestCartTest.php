<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\Checkout\Cart as CheckoutCart;
use Webkul\Checkout\Models\Cart;
use Webkul\Product\Models\Product;

class GuestCartTest extends GraphQLTestCase
{
    /**
     * A buy now checkout has its own token while the basket keeps the mirrored item.
     */
    public function test_guest_buy_now_returns_an_isolated_checkout(): void
    {
        if (! method_exists(CheckoutCart::class, 'createBuyNowCart')) {
            $this->markTestSkipped('A separate buy now cart needs a core with Cart::createBuyNowCart().');
        }

        $token = $this->getGuestCartToken();
        $product = $this->createTestProduct()['product'];

        $add = $this->graphQL(<<<'GQL'
            mutation add($productId: Int!) {
              addItemCart(input: {productId: $productId, quantity: 1, isBuyNow: 1}) {
                cart { _id cartToken redirectUri itemsCount }
              }
            }
        GQL, ['productId' => $product->id], $this->guestHeaders($token));

        expect($add->json('errors'))->toBeNull();

        $checkout = $add->json('data.addItemCart.cart');

        expect($checkout['_id'])->toBeInt();
        expect($checkout['cartToken'])->toBeString()->not->toBe($token);
        expect($checkout['redirectUri'])->toContain('buy_now=');

        $query = 'query { cart { _id itemsCount } }';
        $isolated = $this->graphQL($query, [], $this->guestHeaders($checkout['cartToken']));
        $basket = $this->graphQL($query, [], $this->guestHeaders($token));

        expect($isolated->json('errors'))->toBeNull();
        expect($basket->json('errors'))->toBeNull();
        expect($isolated->json('data.cart._id'))->toBe($checkout['_id']);
        expect($basket->json('data.cart._id'))->not->toBe($checkout['_id']);
        expect($basket->json('data.cart.itemsCount'))->toBe(1);
    }

    /**
     * Without a buy now cart in core, the basket is set aside and the guest is issued a new token.
     */
    public function test_guest_buy_now_replaces_the_basket_on_a_core_without_buy_now_carts(): void
    {
        if (method_exists(CheckoutCart::class, 'createBuyNowCart')) {
            $this->markTestSkipped('This core keeps the basket and holds buy now in a cart of its own.');
        }

        $token = $this->getGuestCartToken();
        $existing = $this->createDistinctSaleableProduct();
        $buyNow = $this->createDistinctSaleableProduct();

        $mutation = <<<'GQL'
            mutation add($productId: Int!, $isBuyNow: Int) {
              addItemCart(input: {productId: $productId, quantity: 1, isBuyNow: $isBuyNow}) {
                cart { _id cartToken redirectUri itemsCount }
              }
            }
        GQL;

        $basket = $this->graphQL($mutation, [
            'productId' => $existing->id,
            'isBuyNow' => 0,
        ], $this->guestHeaders($token));

        expect($basket->json('errors'))->toBeNull();

        $add = $this->graphQL($mutation, [
            'productId' => $buyNow->id,
            'isBuyNow' => 1,
        ], $this->guestHeaders($token));

        expect($add->json('errors'))->toBeNull();

        $checkout = $add->json('data.addItemCart.cart');
        $basketCart = Cart::query()->findOrFail($basket->json('data.addItemCart.cart._id'));
        $checkoutCart = Cart::query()->findOrFail($checkout['_id']);

        expect($checkout['cartToken'])->toBeString()->not->toBe($token);
        expect($checkout['redirectUri'])
            ->toEndWith(route('shop.checkout.onepage.index', [], false))
            ->not->toContain('buy_now');
        expect($checkoutCart->id)->not->toBe($basketCart->id);
        expect((bool) $basketCart->is_active)->toBeFalse();
        expect($basketCart->items->pluck('product_id')->all())->toBe([$existing->id]);
        expect((bool) $checkoutCart->is_active)->toBeTrue();
        expect($checkoutCart->items->pluck('product_id')->all())->toBe([$buyNow->id]);

        $read = $this->graphQL('query { cart { _id } }', [], $this->guestHeaders($checkout['cartToken']));

        expect($read->json('data.cart._id'))->toBe($checkout['_id']);
    }

    /**
     * Removing the last item keeps the guest token on an empty cart that can be read and refilled.
     */
    public function test_guest_token_keeps_working_after_the_cart_is_emptied(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $product = $this->createTestProduct()['product'];

        $add = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  itemsCount
                  items {
                    edges {
                      node {
                        id
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $cartItemId = $this->graphQL($add, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers)
            ->json('data.addItemCart.cart.items.edges.0.node.id');

        $this->graphQL(<<<'GQL'
            mutation removeItemCart($cartItemId: Int!) {
              removeItemCart(input: {cartItemId: $cartItemId}) {
                cart {
                  id
                }
              }
            }
        GQL, ['cartItemId' => (int) $cartItemId], $headers)->assertSuccessful();

        $read = $this->graphQL(<<<'GQL'
            query {
              cart {
                itemsCount
              }
            }
        GQL, [], $headers);

        $this->assertNull($read->json('errors'), json_encode($read->json('errors')));
        $this->assertSame(0, (int) $read->json('data.cart.itemsCount'));

        $again = $this->graphQL($add, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $this->assertNull($again->json('errors'), json_encode($again->json('errors')));
        $this->assertSame(1, (int) $again->json('data.addItemCart.cart.itemsCount'));
    }

    /**
     * Reading an empty guest cart returns it with no items and keeps it for the next read.
     */
    public function test_read_empty_cart_returns_the_cart_graphql(): void
    {
        $headers = $this->guestHeaders($this->getGuestCartToken());

        $query = <<<'GQL'
            query read {
              cart { id itemsCount items { totalCount } }
            }
        GQL;

        $read = $this->graphQL($query, [], $headers);

        expect($read->json('errors'))->toBeNull();
        expect($read->json('data.cart.itemsCount'))->toBe(0);

        $again = $this->graphQL($query, [], $headers);

        expect($again->json('errors'))->toBeNull();
        expect($again->json('data.cart.id'))->toBe($read->json('data.cart.id'));
    }

    /**
     * Test read cart returns the issued guest token not the cart id.
     */
    public function test_read_cart_returns_the_issued_guest_token_not_the_cart_id(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();

        $add = $this->graphQL(<<<'GQL'
            mutation add($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart { id cartToken }
              }
            }
        GQL, [
            'productId' => $productData['product']->id,
            'quantity' => 1,
        ], $headers);

        $add->assertSuccessful();

        $cart = $add->json('data.addItemCart.cart');

        $this->assertSame($token, $cart['cartToken']);
        $this->assertNotSame((string) $cart['id'], $cart['cartToken']);
    }

    /**
     * Add Product In Cart (Guest).
     */
    public function test_create_add_product_in_cart_as_guest(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $mutation = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  id
                  _id
                  cartToken
                  customerId
                  channelId
                  subtotal
                  baseSubtotal
                  discountAmount
                  baseDiscountAmount
                  taxAmount
                  baseTaxAmount
                  shippingAmount
                  baseShippingAmount
                  grandTotal
                  baseGrandTotal
                  formattedSubtotal
                  formattedDiscountAmount
                  formattedTaxAmount
                  formattedShippingAmount
                  formattedGrandTotal
                  couponCode
                  success
                  message
                  sessionToken
                  isGuest
                  itemsQty
                  itemsCount
                  haveStockableItems
                  items {
                    totalCount
                    pageInfo {
                      startCursor
                      endCursor
                      hasNextPage
                      hasPreviousPage
                    }
                    edges {
                      cursor
                      node {
                        id
                        cartId
                        productId
                        name
                        sku
                        quantity
                        price
                        basePrice
                        total
                        baseTotal
                        discountAmount
                        baseDiscountAmount
                        taxAmount
                        baseTaxAmount
                        type
                        formattedPrice
                        formattedTotal
                        priceInclTax
                        basePriceInclTax
                        formattedPriceInclTax
                        totalInclTax
                        baseTotalInclTax
                        formattedTotalInclTax
                        productUrlKey
                        canChangeQty
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $response->assertSuccessful();

        $data = $response->json('data.addItemCart.cart');

        $this->assertNotNull($data);
        $this->assertGreaterThan(0, (int) ($data['itemsCount'] ?? 0));
        $this->assertSame($product->id, $data['items']['edges'][0]['node']['productId'] ?? null);
        $this->assertSame(1, $data['items']['edges'][0]['node']['quantity'] ?? null);
    }

    /**
     * Applying an unknown coupon as a guest is reported as an error.
     */
    public function test_apply_unknown_coupon_as_guest_returns_error(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $addMutation = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  itemsCount
                }
              }
            }
        GQL;

        $this->graphQL($addMutation, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $couponMutation = <<<'GQL'
            mutation applyCouponCart($couponCode: String!) {
              applyCouponCart(input: {couponCode: $couponCode}) {
                cart {
                  id
                  discountAmount
                  grandTotal
                }
              }
            }
        GQL;

        $response = $this->graphQL($couponMutation, [
            'couponCode' => 'UNKNOWN_'.uniqid(),
        ], $headers);

        $response->assertSuccessful();

        $this->assertNull($response->json('data.applyCouponCart'));
        $this->assertSame(__('shop::app.checkout.coupon.invalid'), $response->json('errors.0.message'));
    }

    /**
     * Test apply coupon response carries success and message graphql.
     */
    public function test_apply_coupon_response_carries_success_and_message_graphql(): void
    {
        $code = $this->seedActiveCoupon();
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $this->graphQL(<<<'GQL'
            mutation add($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) { cart { itemsCount } }
            }
        GQL, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $mutation = <<<'GQL'
            mutation apply($couponCode: String!) {
              applyCouponCart(input: {couponCode: $couponCode}) {
                cart { id couponCode success message }
              }
            }
        GQL;

        $response = $this->graphQL($mutation, ['couponCode' => $code], $headers);
        $response->assertSuccessful();

        $data = $response->json('data.applyCouponCart.cart');
        $this->assertNotNull($data);
        $this->assertTrue($data['success'] ?? false);
        $this->assertNotEmpty($data['message'] ?? null);
        $this->assertSame($code, $data['couponCode'] ?? null);
    }

    /**
     * Test read cart returns applied coupon code graphql.
     */
    public function test_read_cart_returns_applied_coupon_code_graphql(): void
    {
        $code = $this->seedActiveCoupon();
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $this->graphQL(<<<'GQL'
            mutation add($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) { cart { itemsCount } }
            }
        GQL, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $this->graphQL(<<<'GQL'
            mutation apply($couponCode: String!) {
              applyCouponCart(input: {couponCode: $couponCode}) { cart { id } }
            }
        GQL, ['couponCode' => $code], $headers);

        $read = $this->graphQL(<<<'GQL'
            query read {
              cart { id couponCode }
            }
        GQL, [], $headers);

        $read->assertSuccessful();
        $this->assertSame($code, $read->json('data.cart.couponCode'));
    }

    /**
     * Create Simple Cart (Guest).
     */
    public function test_create_simple_cart(): void
    {
        $token = $this->getGuestCartToken();

        $this->assertNotEmpty($token);
    }

    /**
     * Remove Coupon (Guest).
     */
    public function test_remove_coupon_as_guest(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $addMutation = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  itemsCount
                }
              }
            }
        GQL;

        $this->graphQL($addMutation, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $removeCouponMutation = <<<'GQL'
            mutation removeCouponCart {
              removeCouponCart(input: {}) {
                cart {
                  id
                  discountAmount
                  grandTotal
                }
              }
            }
        GQL;

        $response = $this->graphQL($removeCouponMutation, [], $headers);

        $response->assertSuccessful();

        $data = $response->json('data.removeCouponCart.cart');
        $this->assertNotNull($data);
    }

    /**
     * Test remove coupon response carries success and message graphql.
     */
    public function test_remove_coupon_response_carries_success_and_message_graphql(): void
    {
        $code = $this->seedActiveCoupon();
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $this->graphQL(<<<'GQL'
            mutation add($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) { cart { itemsCount } }
            }
        GQL, [
            'productId' => $product->id,
            'quantity' => 1,
        ], $headers);

        $this->graphQL(<<<'GQL'
            mutation apply($couponCode: String!) {
              applyCouponCart(input: {couponCode: $couponCode}) { cart { id } }
            }
        GQL, ['couponCode' => $code], $headers);

        $response = $this->graphQL(<<<'GQL'
            mutation rm {
              removeCouponCart(input: {}) {
                cart { id success message couponCode }
              }
            }
        GQL, [], $headers);

        $response->assertSuccessful();
        $data = $response->json('data.removeCouponCart.cart');
        $this->assertNotNull($data);
        $this->assertTrue($data['success'] ?? false);
        $this->assertNotEmpty($data['message'] ?? null);
    }

    /**
     * Remove Cart Item (Guest).
     */
    public function test_remove_cart_item_as_guest(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $addMutation = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  id
                  itemsCount
                  items {
                    edges {
                      node {
                        id
                        productId
                        quantity
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $addResponse = $this->graphQL($addMutation, [
            'productId' => $product->id,
            'quantity' => 2,
        ], $headers);

        $addResponse->assertSuccessful();

        $cartItemId = $addResponse->json('data.addItemCart.cart.items.edges.0.node.id');
        $this->assertNotNull($cartItemId);

        $removeMutation = <<<'GQL'
            mutation removeItemCart($cartItemId: Int!) {
              removeItemCart(input: {cartItemId: $cartItemId}) {
                cart {
                  id
                  _id
                  cartToken
                  items {
                    totalCount
                    edges {
                      node {
                        id
                        cartId
                        productId
                        name
                        sku
                        quantity
                        price
                        basePrice
                        total
                        baseTotal
                        productUrlKey
                        canChangeQty
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($removeMutation, [
            'cartItemId' => (int) $cartItemId,
        ], $headers);

        $response->assertSuccessful();

        $data = $response->json('data.removeItemCart.cart');
        $this->assertNotNull($data);
        $this->assertLessThanOrEqual(0, (int) ($data['itemsCount'] ?? 0));
    }

    /**
     * Update Cart Item Quantity (Guest).
     */
    public function test_update_cart_item_quantity_as_guest(): void
    {
        $token = $this->getGuestCartToken();
        $headers = $this->guestHeaders($token);

        $productData = $this->createTestProduct();
        $product = $productData['product'];

        $addMutation = <<<'GQL'
            mutation addItemCart($productId: Int!, $quantity: Int!) {
              addItemCart(input: {productId: $productId, quantity: $quantity}) {
                cart {
                  items {
                    edges {
                      node {
                        id
                        productId
                        quantity
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $addResponse = $this->graphQL($addMutation, [
            'productId' => $product->id,
            'quantity' => 9,
        ], $headers);

        $addResponse->assertSuccessful();

        $cartItemId = $addResponse->json('data.addItemCart.cart.items.edges.0.node.id');
        $this->assertNotNull($cartItemId, 'cart item id is missing for update test');

        $updateMutation = <<<'GQL'
            mutation updateItemCart($cartItemId: Int!, $quantity: Int!) {
              updateItemCart(input: {cartItemId: $cartItemId, quantity: $quantity}) {
                cart {
                  id
                  _id
                  cartToken
                  customerId
                  channelId
                  subtotal
                  baseSubtotal
                  discountAmount
                  baseDiscountAmount
                  taxAmount
                  baseTaxAmount
                  shippingAmount
                  baseShippingAmount
                  grandTotal
                  baseGrandTotal
                  formattedSubtotal
                  formattedDiscountAmount
                  formattedTaxAmount
                  formattedShippingAmount
                  formattedGrandTotal
                  couponCode
                  items {
                    totalCount
                    pageInfo {
                      startCursor
                      endCursor
                      hasNextPage
                      hasPreviousPage
                    }
                    edges {
                      cursor
                      node {
                        id
                        cartId
                        productId
                        name
                        sku
                        quantity
                        price
                        basePrice
                        total
                        baseTotal
                        discountAmount
                        baseDiscountAmount
                        taxAmount
                        baseTaxAmount
                        type
                        formattedPrice
                        formattedTotal
                        priceInclTax
                        basePriceInclTax
                        formattedPriceInclTax
                        totalInclTax
                        baseTotalInclTax
                        formattedTotalInclTax
                        productUrlKey
                        canChangeQty
                      }
                    }
                  }
                  success
                  message
                  sessionToken
                  isGuest
                  itemsQty
                  itemsCount
                  haveStockableItems
                  paymentMethod
                  paymentMethodTitle
                  subTotalInclTax
                  baseSubTotalInclTax
                  formattedSubTotalInclTax
                  taxTotal
                  formattedTaxTotal
                  shippingAmountInclTax
                  baseShippingAmountInclTax
                  formattedShippingAmountInclTax
                }
              }
            }
        GQL;

        $updateResponse = $this->graphQL($updateMutation, [
            'cartItemId' => (int) $cartItemId,
            'quantity' => 1,
        ], $headers);

        $updateResponse->assertSuccessful();

        $data = $updateResponse->json('data.updateItemCart.cart');

        $this->assertNotNull($data);
        $this->assertGreaterThan(0, (int) ($data['itemsCount'] ?? 0));
        $this->assertSame($product->id, $data['items']['edges'][0]['node']['productId'] ?? null);
        $this->assertSame(1, $data['items']['edges'][0]['node']['quantity'] ?? null);
    }

    /**
     * Get guest cart token from the createCart mutation response
     * This token is used as Bearer token for subsequent operations.
     */
    private function getGuestCartToken(): string
    {
        $mutation = <<<'GQL'
            mutation createCart {
              createCart(input: {}) {
                cart {
                  id
                  _id
                  cartToken
                  customerId
                  channelId
                  itemsCount
                  subtotal
                  baseSubtotal
                  discountAmount
                  baseDiscountAmount
                  taxAmount
                  baseTaxAmount
                  shippingAmount
                  baseShippingAmount
                  grandTotal
                  baseGrandTotal
                  formattedSubtotal
                  formattedDiscountAmount
                  formattedTaxAmount
                  formattedShippingAmount
                  formattedGrandTotal
                  couponCode
                  success
                  message
                  sessionToken
                  isGuest
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);
        $response->assertSuccessful();

        $data = $response->json('data.createCart.cart');

        $this->assertNotNull($data, 'cartToken response is null');
        $this->assertTrue((bool) ($data['success'] ?? false));

        $token = $data['cartToken'] ?? null;
        $this->assertNotEmpty($token, 'guest cart token is missing');

        return $token;
    }

    /**
     * Helper method to get authorization headers with guest cart token.
     */
    private function guestHeaders(string $token): array
    {
        return [
            'Authorization' => 'Bearer '.$token,
        ];
    }

    // ============================================================================
    // Bug Fixes: CouponCode Populated, Success/Message On Apply/Remove
    // ============================================================================

    /**
     * Seed active coupon.
     */
    private function seedActiveCoupon(?string $code = null): string
    {
        $code = $code ?? ('SAVE10GQL_'.strtoupper(uniqid()));

        $ruleId = \DB::table('cart_rules')->insertGetId([
            'name' => 'Test Rule '.$code,
            'description' => 'Test',
            'coupon_type' => '1',
            'use_auto_generation' => '0',
            'usage_per_customer' => '0',
            'uses_per_coupon' => '0',
            'times_used' => 0,
            'condition_type' => '2',
            'end_other_rules' => '0',
            'uses_attribute_conditions' => '0',
            'discount_quantity' => '0',
            'discount_step' => '0',
            'apply_to_shipping' => '0',
            'free_shipping' => '0',
            'sort_order' => 0,
            'status' => '1',
            'action_type' => 'by_percent',
            'discount_amount' => 10,
            'conditions' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (\DB::table('channels')->pluck('id') as $cid) {
            \DB::table('cart_rule_channels')->insertOrIgnore([
                'cart_rule_id' => $ruleId,
                'channel_id' => $cid,
            ]);
        }
        foreach (\DB::table('customer_groups')->pluck('id') as $cgid) {
            \DB::table('cart_rule_customer_groups')->insertOrIgnore([
                'cart_rule_id' => $ruleId,
                'customer_group_id' => $cgid,
            ]);
        }

        \DB::table('cart_rule_coupons')->insert([
            'cart_rule_id' => $ruleId,
            'code' => $code,
            'usage_limit' => 0,
            'usage_per_customer' => 0,
            'times_used' => 0,
            'is_primary' => 1,
            'type' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $code;
    }

    /**
     * A saleable simple product of its own, as createTestProduct() reuses the first product already in stock.
     */
    private function createDistinctSaleableProduct(): Product
    {
        $product = $this->createBaseProduct('simple', [
            'sku' => 'GUEST-BUY-NOW-'.uniqid(),
        ]);

        $this->upsertProductAttributeValue($product->id, 'price', 17.0, null, 'default');
        $this->upsertProductAttributeValue($product->id, 'manage_stock', 0, null, 'default');
        $this->upsertProductAttributeValue($product->id, 'weight', 1.0, null, 'default');
        $this->ensureInventory($product, 50);

        return $product;
    }
}
