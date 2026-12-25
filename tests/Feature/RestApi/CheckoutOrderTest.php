<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Tests\RestApiTestCase;
use Webkul\Customer\Models\Customer;
use Webkul\MagicAI\Facades\MagicAI;
use Webkul\Sales\Models\Order;

class CheckoutOrderTest extends RestApiTestCase
{
    /**
     * The url.
     */
    private string $url = '/api/shop/cart/place-order';

    /**
     * Test place order requires auth.
     */
    public function test_place_order_requires_auth(): void
    {
        $this->seedRequiredData();

        $response = $this->publicPost($this->url);

        $response->assertUnauthorized();
    }

    /**
     * Test place order without cart returns error.
     */
    public function test_place_order_without_cart_returns_error(): void
    {
        $customer = $this->createAuthenticatedCustomer();

        $response = $this->authenticatedPost($customer, $this->url);

        expect($response->getStatusCode())->toBeIn([404, 422]);
    }

    /**
     * Test place order full flow.
     */
    public function test_place_order_full_flow(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer);

        $response = $this->authenticatedPost($customer, $this->url);

        expect($response->getStatusCode())->toBeIn([200, 201, 400, 422]);

        if (in_array($response->getStatusCode(), [200, 201], true)) {
            $json = $response->json();
            expect($json)->toBeArray();
        }
    }

    /**
     * Test place order with offline method creates the order.
     */
    public function test_place_order_with_offline_method_creates_the_order(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer, 'cashondelivery');

        $response = $this->authenticatedPost($customer, $this->url);

        $response->assertCreated();

        $json = $response->json();

        expect($json['redirect'])->toBeFalse();
        expect($json['redirectUrl'])->toBeNull();
        expect($json['orderId'])->not->toBeNull();

        $this->assertDatabaseHas('orders', ['id' => (int) $json['orderId']]);
    }

    /**
     * Test place order with redirect gateway returns redirect and creates no order.
     */
    public function test_place_order_with_redirect_gateway_returns_redirect_and_creates_no_order(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->enableGateway('stripe', [
            'sandbox' => '1',
            'api_test_key' => 'sk_test_x',
            'api_test_publishable_key' => 'pk_test_x',
        ]);
        $this->setPaymentMethod($customer, 'stripe');

        $ordersBefore = Order::count();

        $response = $this->authenticatedPost($customer, $this->url);

        $response->assertCreated();

        $json = $response->json();

        expect($json['redirect'])->toBeTrue();
        expect($json['redirectUrl'])->toContain('/stripe/redirect');
        expect($json['orderId'])->toBeNull();

        expect(Order::count())->toBe($ordersBefore);
    }

    /**
     * Test checkout message is generated for the placed order when the feature is enabled.
     */
    public function test_checkout_message_is_generated_for_the_placed_order_when_the_feature_is_enabled(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer);
        $this->setConfig([
            'magic_ai.general.settings.enabled' => '1',
            'magic_ai.storefront_features.checkout_message.enabled' => '1',
        ]);

        MagicAI::shouldReceive('checkoutMessage')
            ->once()
            ->andReturn('Thank you for your order.');

        $orderId = $this->authenticatedPost($customer, $this->url)
            ->assertCreated()
            ->assertJsonMissingPath('checkoutMessage')
            ->json('orderId');

        $this->authenticatedGet($customer, "/api/shop/checkout-messages/{$orderId}")
            ->assertOk()
            ->assertJsonPath('message', 'Thank you for your order.');
    }

    /**
     * The checkout message is a null message field, not an empty body, when the feature is disabled.
     */
    public function test_checkout_message_is_null_when_the_feature_is_disabled(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer);
        $this->setConfig([
            'magic_ai.storefront_features.checkout_message.enabled' => '0',
        ]);

        $orderId = $this->authenticatedPost($customer, $this->url)->assertCreated()->json('orderId');

        MagicAI::shouldReceive('checkoutMessage')->never();

        $response = $this->authenticatedGet($customer, "/api/shop/checkout-messages/{$orderId}");

        $response->assertOk();
        expect($response->json())->toBe(['message' => null]);
    }

    /**
     * Test checkout message is not given for another customers order.
     */
    public function test_checkout_message_is_not_given_for_another_customers_order(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer);

        $orderId = $this->authenticatedPost($customer, $this->url)->assertCreated()->json('orderId');

        MagicAI::shouldReceive('checkoutMessage')->never();

        $this->authenticatedGet($this->createAuthenticatedCustomer(), "/api/shop/checkout-messages/{$orderId}")
            ->assertForbidden();
    }

    /**
     * A guest cart token is free to obtain, so another's order reads as not found rather than forbidden.
     */
    public function test_checkout_message_answers_a_guest_token_not_found_for_a_customers_order(): void
    {
        $customer = $this->createAuthenticatedCustomer();
        $guestToken = $this->publicPost('/api/shop/cart', ['createNew' => true])->json('cartToken');
        $this->addProductToCart($customer);
        $this->setCheckoutAddress($customer);
        $this->setShippingMethod($customer);
        $this->setPaymentMethod($customer);

        $orderId = $this->authenticatedPost($customer, $this->url)->assertCreated()->json('orderId');

        MagicAI::shouldReceive('checkoutMessage')->never();

        $this->getJson("/api/shop/checkout-messages/{$orderId}", [
            ...$this->storefrontHeaders(),
            'Authorization' => 'Bearer '.$guestToken,
        ])->assertNotFound();
    }

    /**
     * Create authenticated customer.
     */
    private function createAuthenticatedCustomer(): Customer
    {
        $this->seedRequiredData();

        return $this->createCustomer([
            'token' => md5(uniqid((string) rand(), true)),
        ]);
    }

    /**
     * Add product to cart.
     */
    private function addProductToCart(Customer $customer): void
    {
        $product = $this->createTestProduct()['product'];

        $this->authenticatedPost($customer, '/api/shop/cart/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ])->assertSuccessful();
    }

    /**
     * Set checkout address.
     */
    private function setCheckoutAddress(Customer $customer): void
    {
        $this->authenticatedPost($customer, '/api/shop/cart/addresses', [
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
        ])->assertCreated();
    }

    /**
     * Set shipping method.
     */
    private function setShippingMethod(Customer $customer): void
    {
        $this->authenticatedPost($customer, '/api/shop/cart/shipping-methods', [
            'shippingMethod' => 'flatrate_flatrate',
        ])->assertCreated();
    }

    /**
     * Enable gateway.
     */
    private function enableGateway(string $method, array $settings): void
    {
        foreach ([
            'active' => '1',
            ...$settings,
        ] as $field => $value) {
            $code = "sales.payment_methods.{$method}.{$field}";

            DB::table('core_config')->where('code', $code)->delete();

            DB::table('core_config')->insert([
                'code' => $code,
                'value' => $value,
                'channel_code' => core()->getRequestedChannelCode(),
                'locale_code' => core()->getRequestedLocaleCode(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->forgetCoreConfigCache();
    }

    /**
     * Set payment method.
     */
    private function setPaymentMethod(Customer $customer, string $method = 'cashondelivery'): void
    {
        $this->authenticatedPost($customer, '/api/shop/cart/payment-methods', [
            'paymentMethod' => $method,
        ])->assertCreated();
    }
}
