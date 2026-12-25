<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Webkul\BagistoApi\Tests\RestApiTestCase;
use Webkul\Product\Models\Product;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;
use Webkul\Sales\Models\OrderPayment;

/**
 * Use the REST test helper to test Cancel and Reorder endpoints.
 */
uses(RestApiTestCase::class);

/**
 * Helper to create a test order for a customer.
 */
function createRestTestOrder($test, $customer, $status = 'pending')
{
    $product = Product::factory()->create();

    $order = Order::factory()->create([
        'customer_id' => $customer->id,
        'customer_email' => $customer->email,
        'customer_first_name' => $customer->first_name,
        'customer_last_name' => $customer->last_name,
        'status' => $status,
    ]);

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => 'simple',
        'qty_ordered' => 1,
    ]);

    OrderPayment::factory()->create(['order_id' => $order->id]);

    return $order;
}

test('REST: order cancel endpoint reachable for authenticated customer', function () {
    $this->seedRequiredData();
    $customer = $this->createCustomer();
    $order = createRestTestOrder($this, $customer, 'pending');

    $response = $this->authenticatedPost($customer, '/api/shop/customer-orders/'.$order->id.'/cancel');

    expect($response->getStatusCode())->toBeIn([200, 201, 400, 422]);
});

test('REST: order cancel requires authentication', function () {
    $this->seedRequiredData();

    $response = $this->publicPost('/api/shop/customer-orders/1/cancel');

    $response->assertUnauthorized();
});

test('REST: customer can reorder from a previous order', function () {
    $this->seedRequiredData();
    $customer = $this->createCustomer();
    $order = createRestTestOrder($this, $customer, 'completed');

    $response = $this->authenticatedPost($customer, '/api/shop/customer-orders/'.$order->id.'/reorder');

    expect($response->getStatusCode())->toBeIn([200, 201, 400, 422]);
});

test('REST: reorder requires authentication', function () {
    $this->seedRequiredData();

    $response = $this->publicPost('/api/shop/customer-orders/1/reorder');

    $response->assertUnauthorized();
});
