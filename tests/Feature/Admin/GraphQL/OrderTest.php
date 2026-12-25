<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Webkul\BagistoApi\Tests\AdminApiTestCase;

class OrderTest extends AdminApiTestCase
{
    /**
     * Test orders query returns cursor collection.
     */
    public function test_orders_query_returns_cursor_collection(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
            query {
              adminOrders(first: 5) {
                edges { node { id incrementId status grandTotal customerEmail } }
                pageInfo { hasNextPage endCursor }
                totalCount
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        expect($response->json('data.adminOrders.edges'))->toBeArray();
        expect($response->json('data.adminOrders'))->toHaveKey('pageInfo');
        expect($response->json('data.adminOrders.totalCount'))->toBeInt();
    }

    /**
     * Test listing resolves non null tax and flag scalars.
     */
    public function test_listing_resolves_non_null_tax_and_flag_scalars(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
            query {
              adminOrders(first: 3) {
                edges {
                  node {
                    _id
                    isGift
                    shippingTaxAmount
                    baseShippingTaxAmount
                    shippingTaxRefunded
                    baseShippingTaxRefunded
                    subTotalInclTax
                    baseSubTotalInclTax
                    shippingAmountInclTax
                    baseShippingAmountInclTax
                  }
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);
        $response->assertOk();
        expect($response->json('errors'))->toBeNull();
    }

    /**
     * Test items resolve as a connection.
     */
    public function test_items_resolve_as_a_connection(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
            query {
              adminOrders(first: 3) {
                edges {
                  node {
                    _id
                    incrementId
                    items {
                      edges {
                        node {
                          _id
                          sku
                          name
                          qtyOrdered
                          productImage
                        }
                      }
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();

        $edges = $response->json('data.adminOrders.edges');
        expect($edges)->toBeArray();

        foreach ($edges as $edge) {
            expect($edge['node'])->toHaveKey('items');
            expect($edge['node']['items'])->toHaveKey('edges');

            foreach ($edge['node']['items']['edges'] as $itemEdge) {
                expect($itemEdge['node'])->toHaveKeys(['_id', 'sku', 'name', 'qtyOrdered', 'productImage']);
            }
        }
    }

    /**
     * Test first limits the result count.
     */
    public function test_first_limits_the_result_count(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
            query {
              adminOrders(first: 3) {
                edges { node { id } }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        expect(count($response->json('data.adminOrders.edges')))->toBeLessThanOrEqual(3);
    }

    /**
     * Test that adminOrders accepts the listing filter args declared via extraArgs, which otherwise fail
     * with "Unknown argument", and that the status filter narrows the result.
     */
    public function test_orders_query_accepts_filter_args(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
            query {
              adminOrders(first: 5, status: "processing", date_range: "this_year", grand_total_from: 0) {
                edges { node { id status } }
                totalCount
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();
        foreach ($response->json('data.adminOrders.edges') as $edge) {
            expect($edge['node']['status'])->toBe('processing');
        }
    }

    /**
     * Test that adminOrders accepts its filter arguments in camelCase and that their values reach the filter.
     */
    public function test_orders_query_accepts_camel_case_filter_args(): void
    {
        $admin = $this->createAdmin();

        $accepted = $this->adminGraphQL('query { adminOrders(first: 5, status: "processing", dateRange: "this_year", grandTotalFrom: 0) { edges { node { id status } } } }', [], $admin);

        $accepted->assertOk();
        expect($accepted->json('errors'))->toBeNull();

        foreach ($accepted->json('data.adminOrders.edges') as $edge) {
            expect($edge['node']['status'])->toBe('processing');
        }

        $narrowed = $this->adminGraphQL('query { adminOrders(first: 5, grandTotalFrom: 99999999999) { edges { node { id } } } }', [], $admin);

        expect($narrowed->json('errors'))->toBeNull();
        expect($narrowed->json('data.adminOrders.edges'))->toBe([]);
    }

    /**
     * Test orders query requires authentication.
     */
    public function test_orders_query_requires_authentication(): void
    {
        $query = <<<'GQL'
            query {
              adminOrders(first: 5) {
                edges { node { id } }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query);

        expect($response->json('errors'))->not->toBeNull();
    }
}
