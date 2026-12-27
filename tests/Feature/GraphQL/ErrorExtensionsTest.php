<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\Core\Models\Channel;
use Webkul\Customer\Models\Wishlist;

class ErrorExtensionsTest extends GraphQLTestCase
{
    // ========================================================================
    // Not Found
    // ========================================================================

    /**
     * Test a public record that does not exist carries the not found code and status 404.
     */
    public function test_an_unknown_public_record_carries_the_not_found_code(): void
    {
        $this->seedRequiredData();

        foreach ([
            'country' => '{ country(id: "99999999") { id } }',
            'category' => '{ category(id: "/api/shop/categories/99999999") { id } }',
            'product' => '{ product(id: "/api/shop/products/99999999") { id } }',
        ] as $field => $query) {
            $response = $this->graphQL($query);

            $response->assertOk();

            expect($response->json('data.'.$field))->toBeNull();
            expect($response->json('errors.0.extensions.code'))->toBe('not_found', $field);
            expect($response->json('errors.0.extensions.status'))->toBe(404, $field);
        }
    }

    /**
     * Test a customer record that does not exist carries the not found code and status 404.
     */
    public function test_an_unknown_customer_record_carries_the_not_found_code(): void
    {
        $this->seedRequiredData();

        $customer = $this->createCustomer();

        foreach ([
            'wishlist' => '{ wishlist(id: "/api/shop/wishlists/99999999") { _id } }',
            'customerOrder' => '{ customerOrder(id: "99999999") { _id } }',
        ] as $field => $query) {
            $response = $this->authenticatedGraphQL($customer, $query);

            $response->assertOk();

            expect($response->json('data.'.$field))->toBeNull();
            expect($response->json('errors.0.extensions.code'))->toBe('not_found', $field);
            expect($response->json('errors.0.extensions.status'))->toBe(404, $field);
        }
    }

    // ========================================================================
    // Forbidden
    // ========================================================================

    /**
     * Test the record of another customer carries the forbidden code and status 403.
     */
    public function test_the_record_of_another_customer_carries_the_forbidden_code(): void
    {
        $this->seedRequiredData();

        $owner = $this->createCustomer();

        $wishlist = Wishlist::factory()->create([
            'customer_id' => $owner->id,
            'product_id' => $this->createBaseProduct('simple')->id,
            'channel_id' => Channel::first()->id,
        ]);

        $response = $this->authenticatedGraphQL(
            $this->createCustomer(),
            '{ wishlist(id: "/api/shop/wishlists/'.$wishlist->id.'") { _id } }',
        );

        $response->assertOk();

        expect($response->json('data.wishlist'))->toBeNull();
        expect($response->json('errors.0.extensions.code'))->toBe('forbidden');
        expect($response->json('errors.0.extensions.status'))->toBe(403);
    }
}
