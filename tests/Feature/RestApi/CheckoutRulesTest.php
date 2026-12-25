<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Webkul\BagistoApi\Tests\RestApiTestCase;
use Webkul\Checkout\Cart as CheckoutCart;
use Webkul\Checkout\Models\Cart;
use Webkul\Customer\Models\Customer;
use Webkul\Product\Models\Product;
use Webkul\Sales\Models\Order;

class CheckoutRulesTest extends RestApiTestCase
{
    /**
     * The address.
     */
    private array $address = [
        'billingFirstName' => 'John',
        'billingLastName' => 'Doe',
        'billingEmail' => 'john@example.com',
        'billingAddress' => '123 Main St',
        'billingCity' => 'Los Angeles',
        'billingCountry' => 'IN',
        'billingState' => 'UP',
        'billingPostcode' => '201301',
        'billingPhoneNumber' => '2125551234',
        'useForShipping' => true,
    ];

    /**
     * Test cart rule for the customers group applies to a bearer request.
     */
    public function test_cart_rule_for_the_customers_group_applies_to_a_bearer_request(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->createTestProduct()['product'];
        $code = 'GROUP_'.strtoupper(uniqid());

        $ruleId = DB::table('cart_rules')->insertGetId([
            'name' => 'Group Rule '.$code,
            'description' => 'Group rule',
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

        foreach (DB::table('channels')->pluck('id') as $channelId) {
            DB::table('cart_rule_channels')->insert([
                'cart_rule_id' => $ruleId,
                'channel_id' => $channelId,
            ]);
        }

        DB::table('cart_rule_customer_groups')->insert([
            'cart_rule_id' => $ruleId,
            'customer_group_id' => $customer->customer_group_id,
        ]);

        DB::table('cart_rule_coupons')->insert([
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

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->bearerPost($customer, '/api/shop/cart/coupon', ['couponCode' => $code]);

        $cart = Cart::query()->where('customer_id', $customer->id)->where('is_active', 1)->first();

        expect($cart)->not->toBeNull();
        expect((float) $cart->discount_amount)->toBeGreaterThan(0.0);
    }

    /**
     * Checkout buys only the selected product and leaves the original basket active.
     */
    public function test_buy_now_preserves_the_customer_basket_after_checkout(): void
    {
        $this->skipUnlessCoreHasBuyNowCart();

        $customer = $this->createActiveCustomer();
        $existing = $this->createDistinctSaleableProduct();
        $buyNow = $this->createDistinctSaleableProduct();

        $this->withHeaders($this->authHeaders($customer));

        $this->postJson('/api/shop/cart/items', [
            'productId' => $existing->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $basket = Cart::query()->where('customer_id', $customer->id)->where('is_active', 1)->sole();

        $response = $this->postJson('/api/shop/cart/items', [
            'productId' => $buyNow->id,
            'quantity' => 1,
            'isBuyNow' => 1,
        ])->assertSuccessful();

        expect($response->json('redirectUri'))->toContain('buy_now=');

        $checkout = Cart::query()->where('customer_id', $customer->id)->where('is_buy_now', 1)->sole();

        expect((bool) $checkout->is_active)->toBeFalse();
        expect($checkout->items->pluck('product_id')->all())->toBe([$buyNow->id]);
        expect($basket->fresh()->items)->toHaveCount(2);

        $this->postJson('/api/shop/cart/addresses', $this->address)->assertCreated();
        $this->postJson('/api/shop/cart/shipping-methods', ['shippingMethod' => 'flatrate_flatrate'])->assertCreated();
        $this->postJson('/api/shop/cart/payment-methods', ['paymentMethod' => 'cashondelivery'])->assertCreated();
        $this->postJson('/api/shop/cart/place-order')->assertSuccessful();

        expect(Order::query()->where('cart_id', $checkout->id)->exists())->toBeTrue();
        expect((bool) $basket->refresh()->is_active)->toBeTrue();
        expect($basket->items->pluck('product_id')->all())->toBe([$existing->id]);
    }

    /**
     * A guest can use the new checkout token without losing the original basket token.
     */
    public function test_guest_buy_now_uses_a_separate_cart_token(): void
    {
        $this->skipUnlessCoreHasBuyNowCart();

        $this->seedRequiredData();

        $token = $this->publicPost('/api/shop/cart', ['createNew' => true])->json('cartToken');
        $product = $this->createDistinctSaleableProduct();

        $existing = $this->createDistinctSaleableProduct();
        $basketId = $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $existing->id,
            'quantity' => 1,
        ])->assertSuccessful()->json('id');

        $response = $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
            'isBuyNow' => 1,
        ])->assertSuccessful();

        $checkoutToken = $response->json('cartToken');

        expect($checkoutToken)->toBeString()->not->toBe($token);

        $this->guestPost($checkoutToken, '/api/shop/cart/addresses', $this->address)->assertCreated();

        $checkout = Cart::query()->where('is_buy_now', 1)->whereHas('items', fn ($query) => $query->where('product_id', $product->id))->sole();

        expect($checkout->billing_address)->not->toBeNull();
        expect((bool) $checkout->is_active)->toBeFalse();

        $this->guestPost($checkoutToken, '/api/shop/cart/shipping-methods', ['shippingMethod' => 'flatrate_flatrate'])->assertCreated();
        $this->guestPost($checkoutToken, '/api/shop/cart/payment-methods', ['paymentMethod' => 'cashondelivery'])->assertCreated();
        $this->guestPost($checkoutToken, '/api/shop/cart/place-order')->assertSuccessful();

        expect(Order::query()->where('cart_id', $checkout->id)->exists())->toBeTrue();
        expect(Cart::query()->findOrFail($basketId)->items->pluck('product_id')->all())->toBe([$existing->id]);
    }

    /**
     * Without a buy now cart in core, the customer's basket is set aside for a new cart.
     */
    public function test_buy_now_replaces_the_customer_basket_on_a_core_without_buy_now_carts(): void
    {
        $this->skipWhenCoreHasBuyNowCart();

        $customer = $this->createActiveCustomer();
        $existing = $this->createDistinctSaleableProduct();
        $buyNow = $this->createDistinctSaleableProduct();

        $this->withHeaders($this->authHeaders($customer));

        $this->postJson('/api/shop/cart/items', [
            'productId' => $existing->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $basket = Cart::query()->where('customer_id', $customer->id)->where('is_active', 1)->sole();

        $response = $this->postJson('/api/shop/cart/items', [
            'productId' => $buyNow->id,
            'quantity' => 1,
            'isBuyNow' => 1,
        ])->assertSuccessful();

        expect($response->json('redirectUri'))
            ->toEndWith(route('shop.checkout.onepage.index', [], false))
            ->not->toContain('buy_now');

        $checkout = Cart::query()->where('customer_id', $customer->id)->where('is_active', 1)->sole();

        expect($checkout->id)->not->toBe($basket->id);
        expect($checkout->items->pluck('product_id')->all())->toBe([$buyNow->id]);
        expect((bool) $basket->refresh()->is_active)->toBeFalse();
        expect($basket->items->pluck('product_id')->all())->toBe([$existing->id]);
    }

    /**
     * Without a buy now cart in core, a guest is issued a new token for a new cart.
     */
    public function test_guest_buy_now_issues_a_new_cart_token_on_a_core_without_buy_now_carts(): void
    {
        $this->skipWhenCoreHasBuyNowCart();

        $this->seedRequiredData();

        $token = $this->publicPost('/api/shop/cart', ['createNew' => true])->json('cartToken');
        $existing = $this->createDistinctSaleableProduct();
        $buyNow = $this->createDistinctSaleableProduct();

        $basketId = $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $existing->id,
            'quantity' => 1,
        ])->assertSuccessful()->json('id');

        $response = $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $buyNow->id,
            'quantity' => 1,
            'isBuyNow' => 1,
        ])->assertSuccessful();

        $checkoutToken = $response->json('cartToken');
        $basket = Cart::query()->findOrFail($basketId);
        $checkout = Cart::query()->findOrFail($response->json('id'));

        expect($checkoutToken)->toBeString()->not->toBe($token);
        expect($response->json('redirectUri'))
            ->toEndWith(route('shop.checkout.onepage.index', [], false))
            ->not->toContain('buy_now');
        expect($checkout->id)->not->toBe($basket->id);
        expect((bool) $basket->is_active)->toBeFalse();
        expect($basket->items->pluck('product_id')->all())->toBe([$existing->id]);
        expect((bool) $checkout->is_active)->toBeTrue();
        expect($checkout->items->pluck('product_id')->all())->toBe([$buyNow->id]);

        $this->guestPost($checkoutToken, '/api/shop/cart/addresses', $this->address)->assertCreated();
        $this->guestPost($checkoutToken, '/api/shop/cart/shipping-methods', ['shippingMethod' => 'flatrate_flatrate'])->assertCreated();
        $this->guestPost($checkoutToken, '/api/shop/cart/payment-methods', ['paymentMethod' => 'cashondelivery'])->assertCreated();
        $this->guestPost($checkoutToken, '/api/shop/cart/place-order')->assertSuccessful();

        expect(Order::query()->where('cart_id', $checkout->id)->exists())->toBeTrue();
    }

    /**
     * Test guest cannot check out when guest checkout is disabled.
     */
    public function test_guest_cannot_check_out_when_guest_checkout_is_disabled(): void
    {
        $this->seedRequiredData();

        $token = $this->publicPost('/api/shop/cart', ['createNew' => true])->json('cartToken');

        $this->assertNotEmpty($token);

        $product = $this->createTestProduct()['product'];

        $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->setCoreConfig('sales.checkout.shopping_cart.allow_guest_checkout', '0');

        $response = $this->guestPost($token, '/api/shop/cart/addresses', $this->address);

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
    }

    /**
     * Test address with a missing required field is rejected.
     */
    public function test_address_with_a_missing_required_field_is_rejected(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->createTestProduct()['product'];

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $address = $this->address;
        unset($address['billingPhoneNumber']);

        $response = $this->bearerPost($customer, '/api/shop/cart/addresses', $address);

        $response->assertStatus(422);
        expect((string) $response->getContent())->toContain('billingPhoneNumber');
    }

    /**
     * Reject a street that exceeds the address column width.
     */
    public function test_address_longer_than_255_characters_is_rejected(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->createTestProduct()['product'];

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->bearerPost($customer, '/api/shop/cart/addresses', [
            ...$this->address,
            'billingAddress' => str_repeat('a', 256),
        ])->assertStatus(422);
    }

    /**
     * Accept a street that fills the address column exactly.
     */
    public function test_address_of_255_characters_is_accepted(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->createTestProduct()['product'];

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->bearerPost($customer, '/api/shop/cart/addresses', [
            ...$this->address,
            'billingAddress' => str_repeat('a', 255),
        ])->assertCreated();
    }

    /**
     * Test an order from a normal checkout carries no buy now flag on its items.
     */
    public function test_a_normal_checkout_leaves_no_buy_now_flag_on_the_order_item(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $this->bearerPost($customer, '/api/shop/cart/place-order')->assertSuccessful();

        $order = Order::query()->where('customer_id', $customer->id)->latest('id')->firstOrFail();

        expect($order->items->first()->additional)->not->toHaveKey('is_buy_now');
    }

    /**
     * Test saving the address again resets the chosen shipping method.
     */
    public function test_saving_the_address_again_resets_the_chosen_shipping_method(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $cart = Cart::query()->where('customer_id', $customer->id)->where('is_active', 1)->first();

        expect($cart->shipping_method)->toBe('flatrate_flatrate');

        $this->bearerPost($customer, '/api/shop/cart/addresses', $this->address)->assertCreated();

        expect($cart->fresh()->shipping_method)->toBeNull();
    }

    /**
     * Test disabled smart button payment method is rejected.
     */
    public function test_disabled_smart_button_payment_method_is_rejected(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->createTestProduct()['product'];

        $this->setCoreConfig('sales.payment_methods.paypal_smart_button.active', '0');

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->bearerPost($customer, '/api/shop/cart/addresses', $this->address)->assertCreated();

        $this->bearerPost($customer, '/api/shop/cart/shipping-methods', [
            'shippingMethod' => 'flatrate_flatrate',
        ])->assertCreated();

        $response = $this->bearerPost($customer, '/api/shop/cart/payment-methods', [
            'paymentMethod' => 'paypal_smart_button',
        ]);

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
    }

    /**
     * Test disabled payment method is rejected at order time.
     */
    public function test_disabled_payment_method_is_rejected_at_order_time(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $this->setCoreConfig('sales.payment_methods.cashondelivery.active', '0');

        $ordersBefore = Order::count();

        $response = $this->bearerPost($customer, '/api/shop/cart/place-order');

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
        expect(Order::count())->toBe($ordersBefore);
    }

    /**
     * Test out of stock item cannot be ordered.
     */
    public function test_out_of_stock_item_cannot_be_ordered(): void
    {
        $customer = $this->createActiveCustomer();
        $product = $this->prepareCheckoutCart($customer);

        $this->ensureInventory($product, 0);

        $ordersBefore = Order::count();

        $response = $this->bearerPost($customer, '/api/shop/cart/place-order');

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
        expect(Order::count())->toBe($ordersBefore);
    }

    /**
     * Test suspended customer cannot place an order.
     */
    public function test_suspended_customer_cannot_place_an_order(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $customer->forceFill(['is_suspended' => 1])->save();

        $ordersBefore = Order::count();

        $response = $this->bearerPost($customer, '/api/shop/cart/place-order');

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
        expect(Order::count())->toBe($ordersBefore);
    }

    /**
     * Test order is placed when the minimum order amount is met.
     */
    public function test_order_is_placed_when_the_minimum_order_amount_is_met(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $this->setCoreConfig('sales.order_settings.minimum_order.enable', '1');
        $this->setCoreConfig('sales.order_settings.minimum_order.minimum_order_amount', '1');

        $ordersBefore = Order::count();

        $this->bearerPost($customer, '/api/shop/cart/place-order')->assertSuccessful();

        expect(Order::count())->toBe($ordersBefore + 1);
    }

    /**
     * Test order below the minimum order amount is rejected.
     */
    public function test_order_below_the_minimum_order_amount_is_rejected(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $this->setCoreConfig('sales.order_settings.minimum_order.enable', '1');
        $this->setCoreConfig('sales.order_settings.minimum_order.minimum_order_amount', '99999999');

        $ordersBefore = Order::count();

        $response = $this->bearerPost($customer, '/api/shop/cart/place-order');

        expect($response->getStatusCode())->not->toBeIn([200, 201]);
        expect((string) $response->getContent())->not->toContain('sub_total');
        expect(Order::count())->toBe($ordersBefore);
    }

    /**
     * Test customer order carries the account details and currencies.
     */
    public function test_customer_order_carries_the_account_details_and_currencies(): void
    {
        $customer = $this->createActiveCustomer();
        $this->prepareCheckoutCart($customer);

        $orderId = $this->bearerPost($customer, '/api/shop/cart/place-order')
            ->assertSuccessful()
            ->json('orderId');

        $order = Order::query()->find($orderId);

        expect($order)->not->toBeNull();
        expect((int) $order->is_guest)->toBe(0);
        expect($order->customer_email)->toBe($customer->email);
        expect($order->customer_first_name)->toBe($customer->first_name);
        expect($order->customer_last_name)->toBe($customer->last_name);
        expect($order->base_currency_code)->not->toBeEmpty();
        expect($order->channel_currency_code)->not->toBeEmpty();
        expect($order->order_currency_code)->not->toBeEmpty();
    }

    /**
     * Test guest order is flagged as guest with the billing details.
     */
    public function test_guest_order_is_flagged_as_guest_with_the_billing_details(): void
    {
        $this->seedRequiredData();

        $token = $this->publicPost('/api/shop/cart', ['createNew' => true])->json('cartToken');

        $this->assertNotEmpty($token);

        $product = $this->createTestProduct()['product'];

        $this->guestPost($token, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->guestPost($token, '/api/shop/cart/addresses', $this->address)->assertCreated();

        $this->guestPost($token, '/api/shop/cart/shipping-methods', [
            'shippingMethod' => 'flatrate_flatrate',
        ])->assertCreated();

        $this->guestPost($token, '/api/shop/cart/payment-methods', [
            'paymentMethod' => 'cashondelivery',
        ])->assertCreated();

        $orderId = $this->guestPost($token, '/api/shop/cart/place-order')
            ->assertSuccessful()
            ->json('orderId');

        $order = Order::query()->find($orderId);

        expect($order)->not->toBeNull();
        expect((int) $order->is_guest)->toBe(1);
        expect($order->customer_email)->toBe('john@example.com');
        expect($order->customer_first_name)->toBe('John');
        expect($order->customer_last_name)->toBe('Doe');
        expect($order->base_currency_code)->not->toBeEmpty();
    }

    /**
     * Set core config.
     */
    private function setCoreConfig(string $code, string $value): void
    {
        DB::table('core_config')->where('code', $code)->delete();

        DB::table('core_config')->insert([
            'code' => $code,
            'value' => $value,
            'channel_code' => core()->getRequestedChannelCode(),
            'locale_code' => core()->getRequestedLocaleCode(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->forgetCoreConfigCache();
    }

    /**
     * Send a request carrying only the bearer token, as a real API client does, without
     * signing the customer into the session guard first.
     */
    private function bearerPost(Customer $customer, string $url, array $data = []): TestResponse
    {
        return $this->withHeaders($this->authHeaders($customer))->postJson($url, $data);
    }

    /**
     * Guest post.
     */
    private function guestPost(string $token, string $url, array $data = []): TestResponse
    {
        return $this->withHeaders([
            ...$this->storefrontHeaders(),
            'Authorization' => 'Bearer '.$token,
        ])->postJson($url, $data);
    }

    /**
     * Create active customer.
     */
    private function createActiveCustomer(): Customer
    {
        $this->seedRequiredData();

        return $this->createCustomer([
            'token' => md5(uniqid((string) rand(), true)),
            'status' => 1,
            'is_suspended' => 0,
        ]);
    }

    /**
     * Prepare checkout cart.
     */
    private function prepareCheckoutCart(Customer $customer, string $paymentMethod = 'cashondelivery'): Product
    {
        $product = $this->createTestProduct()['product'];

        $this->bearerPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();

        $this->bearerPost($customer, '/api/shop/cart/addresses', $this->address)->assertCreated();

        $this->bearerPost($customer, '/api/shop/cart/shipping-methods', [
            'shippingMethod' => 'flatrate_flatrate',
        ])->assertCreated();

        $this->bearerPost($customer, '/api/shop/cart/payment-methods', [
            'paymentMethod' => $paymentMethod,
        ])->assertCreated();

        return $product;
    }

    /**
     * A saleable simple product of its own, as createTestProduct() reuses the first product already in stock.
     */
    private function createDistinctSaleableProduct(float $price = 17.0): Product
    {
        $product = $this->createBaseProduct('simple', [
            'sku' => 'CHECKOUT-RULES-'.uniqid(),
        ]);

        $this->upsertProductAttributeValue($product->id, 'price', $price, null, 'default');
        $this->upsertProductAttributeValue($product->id, 'manage_stock', 0, null, 'default');
        $this->upsertProductAttributeValue($product->id, 'weight', 1.0, null, 'default');
        $this->ensureInventory($product, 50);

        return $product;
    }

    /**
     * Skip on a core that has no cart of its own for buy now.
     */
    private function skipUnlessCoreHasBuyNowCart(): void
    {
        if (! method_exists(CheckoutCart::class, 'createBuyNowCart')) {
            $this->markTestSkipped('A separate buy now cart needs a core with Cart::createBuyNowCart().');
        }
    }

    /**
     * Skip on a core that holds buy now in a cart of its own.
     */
    private function skipWhenCoreHasBuyNowCart(): void
    {
        if (method_exists(CheckoutCart::class, 'createBuyNowCart')) {
            $this->markTestSkipped('This core keeps the basket and holds buy now in a cart of its own.');
        }
    }
}
