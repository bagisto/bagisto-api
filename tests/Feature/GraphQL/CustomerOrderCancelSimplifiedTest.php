<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Illuminate\Support\Facades\Mail;
use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\Core\Models\Channel;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;
use Webkul\Sales\Models\OrderPayment;

class CustomerOrderCancelSimplifiedTest extends GraphQLTestCase
{
    /**
     * Test: Cancel a pending order successfully.
     */
    public function test_cancel_pending_order_success(): void
    {
        $testData = $this->createTestData();

        $mutation = <<<'GQL'
            mutation CancelOrder($input: cancelCustomerOrderInput!) {
                cancelCustomerOrder(input: $input) {
                    customerOrder {
                        success
                        message
                        orderId
                        status
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $testData['customer'],
            $mutation,
            ['input' => ['orderId' => $testData['order']->id]]
        );

        $response->assertJson([
            'data' => [
                'cancelCustomerOrder' => [
                    'customerOrder' => [
                        'success' => true,
                        'orderId' => $testData['order']->id,
                    ],
                ],
            ],
        ]);

        $testData['order']->refresh();
        $this->assertEquals('canceled', $testData['order']->status);
    }

    /**
     * Test: Cannot cancel non-existent order.
     */
    public function test_cannot_cancel_non_existent_order(): void
    {
        $testData = $this->createTestData();

        $mutation = <<<'GQL'
            mutation CancelOrder($input: cancelCustomerOrderInput!) {
                cancelCustomerOrder(input: $input) {
                    customerOrder {
                        success
                        message
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $testData['customer'],
            $mutation,
            ['input' => ['orderId' => 99999]]
        );

        $this->assertArrayHasKey('errors', $response->json());
    }

    /**
     * Test: Cannot cancel another customer's order.
     */
    public function test_cannot_cancel_other_customers_order(): void
    {
        $testData = $this->createTestData();
        $otherCustomer = $this->createCustomer();

        $mutation = <<<'GQL'
            mutation CancelOrder($input: cancelCustomerOrderInput!) {
                cancelCustomerOrder(input: $input) {
                    customerOrder {
                        success
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $otherCustomer,
            $mutation,
            ['input' => ['orderId' => $testData['order']->id]]
        );

        $this->assertArrayHasKey('errors', $response->json());
    }

    /**
     * Test: Unauthenticated cancel request fails.
     */
    public function test_unauthenticated_cancel_fails(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $product = $this->createBaseProduct('simple', ['sku' => 'TEST-SKU-CANCEL-SIMPLE-AUTH']);
        $this->ensureInventory($product, 10);
        $channel = Channel::first();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'customer_email' => $customer->email,
            'customer_first_name' => $customer->first_name,
            'customer_last_name' => $customer->last_name,
            'channel_id' => $channel->id,
            'status' => 'pending',
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'sku' => 'TEST-SKU-CANCEL-SIMPLE-AUTH',
            'type' => 'simple',
            'name' => 'Unauthenticated Cancel Product',
            'qty_ordered' => 1,
        ]);
        OrderPayment::factory()->create(['order_id' => $order->id]);

        $mutation = <<<'GQL'
            mutation CancelOrder($input: cancelCustomerOrderInput!) {
                cancelCustomerOrder(input: $input) {
                    customerOrder {
                        success
                    }
                }
            }
        GQL;

        $response = $this->graphQL($mutation, ['input' => ['orderId' => $order->id]]);

        $this->assertArrayHasKey('errors', $response->json());
    }

    /**
     * Test: Inline GraphQL input object is normalized correctly.
     */
    public function test_cancel_pending_order_with_inline_input_literal(): void
    {
        $testData = $this->createTestData();

        $mutation = sprintf(<<<'GQL'
            mutation {
                cancelCustomerOrder(input: { orderId: %d }) {
                    customerOrder {
                        success
                        message
                        orderId
                        status
                    }
                }
            }
        GQL, $testData['order']->id);

        $response = $this->actingAs($testData['customer'])
            ->withHeaders($this->authHeaders($testData['customer']))
            ->postJson($this->graphqlUrl, ['query' => $mutation]);

        $response->assertJsonPath('data.cancelCustomerOrder.customerOrder.success', true)
            ->assertJsonPath('data.cancelCustomerOrder.customerOrder.orderId', $testData['order']->id)
            ->assertJsonPath('data.cancelCustomerOrder.customerOrder.status', 'canceled');
    }

    /**
     * Test: Missing order ID parameter returns error.
     */
    public function test_missing_order_id_parameter(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $mutation = <<<'GQL'
            mutation CancelOrder($input: cancelCustomerOrderInput!) {
                cancelCustomerOrder(input: $input) {
                    customerOrder {
                        success
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $customer,
            $mutation,
            ['input' => []]
        );

        $this->assertArrayHasKey('errors', $response->json());
    }

    /**
     * Create test data.
     */
    private function createTestData(): array
    {
        Mail::fake();

        $this->seedRequiredData();

        $customer = $this->createCustomer();
        $channel = Channel::first();
        $product = $this->createBaseProduct('simple', ['sku' => 'TEST-SKU-CANCEL-SIMPLE-001']);
        $this->ensureInventory($product, 10);

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'customer_email' => $customer->email,
            'customer_first_name' => $customer->first_name,
            'customer_last_name' => $customer->last_name,
            'channel_id' => $channel->id,
            'status' => 'pending',
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'sku' => 'TEST-SKU-CANCEL-SIMPLE-001',
            'type' => 'simple',
            'name' => 'Test Product for Simplified Cancel',
            'qty_ordered' => 1,
        ]);

        OrderPayment::factory()->create(['order_id' => $order->id]);

        return compact('customer', 'order', 'channel', 'product');
    }
}
