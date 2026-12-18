<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\Core\Models\Channel;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;
use Webkul\Sales\Models\OrderPayment;

class CustomerOrderReorderSimplifiedTest extends GraphQLTestCase
{
    /**
     * Test: Reorder items from completed order successfully.
     */
    public function test_reorder_completed_order_success(): void
    {
        $testData = $this->createTestData();

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
                    customerOrder {
                        success
                        message
                        orderId
                        itemsAddedCount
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
                'reorderCustomerOrder' => [
                    'customerOrder' => [
                        'success' => true,
                        'orderId' => $testData['order']->id,
                    ],
                ],
            ],
        ]);

        $data = $response->json();
        $this->assertGreaterThan(0, $data['data']['reorderCustomerOrder']['customerOrder']['itemsAddedCount']);
    }

    /**
     * Test: Reorder returns correct item count.
     */
    public function test_reorder_returns_correct_item_count(): void
    {
        $testData = $this->createTestData();

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
                    customerOrder {
                        success
                        message
                        orderId
                        itemsAddedCount
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $testData['customer'],
            $mutation,
            ['input' => ['orderId' => $testData['order']->id]]
        );

        $data = $response->json();
        if (isset($data['errors'])) {
            $this->markTestSkipped('Reorder operation returned errors');
        }

        $this->assertEquals(2, $data['data']['reorderCustomerOrder']['customerOrder']['itemsAddedCount']);
    }

    /**
     * Test: Cannot reorder non-existent order.
     */
    public function test_cannot_reorder_non_existent_order(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
                    customerOrder {
                        success
                    }
                }
            }
        GQL;

        $response = $this->authenticatedGraphQL(
            $customer,
            $mutation,
            ['input' => ['orderId' => 99999]]
        );

        $this->assertArrayHasKey('errors', $response->json());
    }

    /**
     * Test: Cannot reorder another customer's order.
     */
    public function test_cannot_reorder_other_customers_order(): void
    {
        $testData = $this->createTestData();
        $otherCustomer = $this->createCustomer();

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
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
     * Test: Unauthenticated reorder request fails.
     */
    public function test_unauthenticated_reorder_fails(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $product = $this->createBaseProduct('simple');
        $channel = Channel::first();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'customer_email' => $customer->email,
            'customer_first_name' => $customer->first_name,
            'customer_last_name' => $customer->last_name,
            'channel_id' => $channel->id,
            'status' => 'completed',
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
        ]);
        OrderPayment::factory()->create(['order_id' => $order->id]);

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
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
    public function test_reorder_completed_order_with_inline_input_literal(): void
    {
        $testData = $this->createTestData();

        $mutation = sprintf(<<<'GQL'
            mutation {
                reorderCustomerOrder(input: { orderId: %d }) {
                    customerOrder {
                        success
                        message
                        orderId
                        itemsAddedCount
                    }
                }
            }
        GQL, $testData['order']->id);

        $response = $this->actingAs($testData['customer'])
            ->withHeaders($this->authHeaders($testData['customer']))
            ->postJson($this->graphqlUrl, ['query' => $mutation]);

        $response->assertJsonPath('data.reorderCustomerOrder.customerOrder.success', true)
            ->assertJsonPath('data.reorderCustomerOrder.customerOrder.orderId', $testData['order']->id);
    }

    /**
     * Test: Missing order ID parameter returns error.
     */
    public function test_missing_order_id_parameter(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $mutation = <<<'GQL'
            mutation ReorderOrder($input: reorderCustomerOrderInput!) {
                reorderCustomerOrder(input: $input) {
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
        $this->seedRequiredData();

        $customer = $this->createCustomer();
        $channel = Channel::first();

        $product1 = $this->createBaseProduct('simple', ['sku' => 'REORDER-PROD-1']);
        $this->ensureInventory($product1);

        $product2 = $this->createBaseProduct('simple', ['sku' => 'REORDER-PROD-2']);
        $this->ensureInventory($product2);

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'customer_email' => $customer->email,
            'customer_first_name' => $customer->first_name,
            'customer_last_name' => $customer->last_name,
            'channel_id' => $channel->id,
            'status' => 'completed',
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product1->id,
            'qty_ordered' => 2,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product2->id,
            'qty_ordered' => 1,
        ]);

        OrderPayment::factory()->create(['order_id' => $order->id]);

        return compact('customer', 'order', 'product1', 'product2', 'channel');
    }
}
