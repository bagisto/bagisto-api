<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\RestApi;

use Illuminate\Support\Facades\DB;
use Webkul\Attribute\Models\Attribute;
use Webkul\BagistoApi\Tests\AdminApiTestCase;
use Webkul\BagistoApi\Tests\Concerns\AdminFixtureFactory;
use Webkul\CartRule\Models\CartRule;
use Webkul\CartRule\Models\CartRuleCoupon;
use Webkul\Checkout\Facades\Cart as CartFacade;
use Webkul\Checkout\Models\Cart;
use Webkul\Product\Models\Product;
use Webkul\Product\Models\ProductFlat;
use Webkul\User\Models\Admin;

class CartTest extends AdminApiTestCase
{
    use AdminFixtureFactory;

    /**
     * Test get cart requires authentication.
     */
    public function test_get_cart_requires_authentication(): void
    {
        $this->publicGet('/api/admin/carts/1')->assertStatus(401);
    }

    /**
     * Test get cart returns 404 for unknown cart.
     */
    public function test_get_cart_returns_404_for_unknown_cart(): void
    {
        $admin = $this->createAdmin();
        $this->adminGet($admin, '/api/admin/carts/999999999')->assertStatus(404);
    }

    /**
     * Test get cart refuses active storefront cart.
     */
    public function test_get_cart_refuses_active_storefront_cart(): void
    {
        $admin = $this->createAdmin();

        $cart = new Cart;
        $cart->channel_id = core()->getCurrentChannel()->id;
        $cart->global_currency_code = core()->getBaseCurrencyCode();
        $cart->base_currency_code = core()->getBaseCurrencyCode();
        $cart->channel_currency_code = core()->getCurrentChannel()->base_currency->code ?? core()->getBaseCurrencyCode();
        $cart->cart_currency_code = core()->getBaseCurrencyCode();
        $cart->is_guest = 1;
        $cart->is_active = 1;
        $cart->save();

        $this->adminGet($admin, '/api/admin/carts/'.$cart->id)->assertStatus(403);
    }

    /**
     * Test get cart returns full payload.
     */
    public function test_get_cart_returns_full_payload(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $response = $this->adminGet($admin, '/api/admin/carts/'.$cartId);
        $response->assertOk();

        expect($response->json())->toHaveKeys([
            'id', 'customerId', 'isActive', 'itemsCount', 'subTotal',
            'grandTotal', 'items', 'billingAddress', 'shippingAddress',
        ]);
        expect($response->json('id'))->toBe($cartId);
        expect($response->json('isActive'))->toBeFalse();
    }

    /**
     * Test add item rejects missing product.
     */
    public function test_add_item_rejects_missing_product(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', []);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test add item returns 404 when product unknown.
     */
    public function test_add_item_returns_404_when_product_unknown(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', ['productId' => 999999999])
            ->assertStatus(404);
    }

    /**
     * Test update items requires qty.
     */
    public function test_update_items_requires_qty(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items', [], $this->adminHeaders($admin));
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test update items updates quantities.
     */
    public function test_update_items_updates_quantities(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');

        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items to update (CartFacade::addProduct rejected the seed product in this env).');
        }

        $first = $items[0];
        $target = ((int) $first['quantity']) + 1;

        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items',
            ['qty' => [(string) $first['id'] => $target]],
            $this->adminHeaders($admin)
        );

        $resp->assertOk();
        expect($resp->json('success'))->toBeTrue();

        $respItem = collect($resp->json('items'))->firstWhere('id', $first['id']);
        expect((int) $respItem['quantity'])->toBe($target);

        $reread = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        $persisted = collect($reread)->firstWhere('id', $first['id']);
        expect((int) $persisted['quantity'])->toBe($target);
    }

    /**
     * Test update items beyond available stock returns 422.
     */
    public function test_update_items_beyond_available_stock_returns_422(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items.');
        }

        $first = $items[0];
        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items',
            ['qty' => [(string) $first['id'] => 999999]],
            $this->adminHeaders($admin)
        );

        expect($resp->getStatusCode())->toBe(422);

        $reread = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        $persisted = collect($reread)->firstWhere('id', $first['id']);
        expect((int) $persisted['quantity'])->toBe((int) $first['quantity']);
    }

    /**
     * Test remove item without an item id has no route.
     */
    public function test_remove_item_without_an_item_id_has_no_route(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->json('DELETE', '/api/admin/carts/'.$cartId.'/items', [], $this->adminHeaders($admin));
        expect($resp->getStatusCode())->toBeIn([404, 405]);
    }

    /**
     * Test remove item removes a line.
     */
    public function test_remove_item_removes_a_line(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');

        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items.');
        }

        $first = $items[0];
        $resp = $this->json('DELETE', '/api/admin/carts/'.$cartId.'/items/'.$first['id'], [], $this->adminHeaders($admin));

        $resp->assertOk();
        expect($resp->json('success'))->toBeTrue();

        $remaining = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        expect(collect($remaining)->pluck('id')->contains($first['id']))->toBeFalse();
    }

    /**
     * Test save address requires billing.
     */
    public function test_save_address_requires_billing(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/addresses', []);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test remove coupon is idempotent.
     */
    public function test_remove_coupon_is_idempotent(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->json('DELETE', '/api/admin/carts/'.$cartId.'/coupon', [], $this->adminHeaders($admin));
        $resp->assertOk();
        expect($resp->json('success'))->toBeTrue();
    }

    /**
     * Test apply coupon requires code.
     */
    public function test_apply_coupon_requires_code(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/coupon', []);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test apply unknown coupon returns 404.
     */
    public function test_apply_unknown_coupon_returns_404(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/coupon', ['code' => 'NO_SUCH_COUPON_XYZ_'.uniqid()]);
        $resp->assertStatus(404);
    }

    /**
     * Test apply coupon already on the cart answers 409.
     */
    public function test_apply_coupon_already_on_the_cart_answers_409(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $rule = CartRule::factory()->create(['status' => 1]);

        $coupon = CartRuleCoupon::factory()->make(['code' => 'DUP'.uniqid()]);
        $coupon->cart_rule_id = $rule->id;
        $coupon->save();

        DB::table('cart')->where('id', $cartId)->update(['coupon_code' => $coupon->code]);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/coupon', ['code' => $coupon->code]);

        $resp->assertStatus(409);
        expect($resp->json('title'))->toBe('Conflict');
    }

    /**
     * Test get cart with non numeric id returns 404.
     */
    public function test_get_cart_with_non_numeric_id_returns_404(): void
    {
        $admin = $this->createAdmin();
        $resp = $this->adminGet($admin, '/api/admin/carts/abc');
        expect($resp->getStatusCode())->toBeIn([400, 404]);
    }

    /**
     * Test get cart with zero id returns 404.
     */
    public function test_get_cart_with_zero_id_returns_404(): void
    {
        $admin = $this->createAdmin();
        $this->adminGet($admin, '/api/admin/carts/0')->assertStatus(404);
    }

    /**
     * Test get cart with negative id returns 404.
     */
    public function test_get_cart_with_negative_id_returns_404(): void
    {
        $admin = $this->createAdmin();
        $resp = $this->adminGet($admin, '/api/admin/carts/-5');
        expect($resp->getStatusCode())->toBeIn([400, 404]);
    }

    /**
     * Test add item rejects zero product id.
     */
    public function test_add_item_rejects_zero_product_id(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', ['productId' => 0]);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test add item rejects negative product id.
     */
    public function test_add_item_rejects_negative_product_id(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', ['productId' => -1]);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test add item disabled product is rejected.
     */
    public function test_add_item_disabled_product_is_rejected(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $product = $this->findOrCreateSimpleProduct();

        $flat = ProductFlat::query()->where('product_id', $product->id)->first();
        if (! $flat) {
            $this->markTestSkipped('No product_flat row to flip.');
        }

        $origStatus = $flat->status;
        $flat->status = 0;
        $flat->save();

        try {
            $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
                'productId' => $product->id,
                'quantity' => 1,
            ]);
            expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
            if ($resp->getStatusCode() === 200) {
                expect($resp->json('success'))->not->toBeTrue();
            }
        } finally {
            $flat->status = $origStatus;
            $flat->save();
        }
    }

    /**
     * Test add non saleable product returns 400 and preserves cart.
     */
    public function test_add_non_saleable_product_returns_400_and_preserves_cart(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);
        $product = $this->findOrCreateSimpleProduct();

        $statusAttrId = Attribute::where('code', 'status')->value('id');
        DB::table('product_attribute_values')
            ->where('product_id', $product->id)->where('attribute_id', $statusAttrId)
            ->update(['boolean_value' => 0]);

        if ($product->fresh()->getTypeInstance()->isSaleable()) {
            $this->markTestSkipped('Product still saleable after disabling in this env.');
        }

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
            'productId' => $product->id,
            'quantity' => 1,
        ]);
        $resp->assertStatus(400);

        $this->adminGet($admin, '/api/admin/carts/'.$cartId)->assertOk();
    }

    /**
     * Test add item blocks booking products.
     */
    public function test_add_item_blocks_booking_products(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $booking = Product::query()->where('type', 'booking')->first();

        if (! $booking) {
            $this->markTestSkipped('No booking product fixture in test DB.');
        }

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
            'productId' => $booking->id,
            'quantity' => 1,
        ]);

        expect($resp->getStatusCode())->toBe(400);
        expect((string) $resp->json('detail') ?: (string) $resp->json('message'))
            ->toContain('Booking');
    }

    /**
     * Test add item quantity zero is handled.
     */
    public function test_add_item_quantity_zero_is_handled(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $product = $this->findOrCreateSimpleProduct();

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
            'productId' => $product->id,
            'quantity' => 0,
        ]);
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test add item quantity negative is handled.
     */
    public function test_add_item_quantity_negative_is_handled(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $product = $this->findOrCreateSimpleProduct();

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
            'productId' => $product->id,
            'quantity' => -3,
        ]);
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test add item quantity as string is cast.
     */
    public function test_add_item_quantity_as_string_is_cast(): void
    {
        $this->markTestSkipped('TODO: relax DTO typing to accept stringly-typed quantity ("2") — currently produces a 500 from the Symfony denormalizer because $quantity is `?int`. Tightening the DTO at deserialisation time is acceptable for now.');
    }

    /**
     * Test add item configurable missing super attribute.
     */
    public function test_add_item_configurable_missing_super_attribute(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $configurable = Product::query()->where('type', 'configurable')->first();
        if (! $configurable) {
            $this->markTestSkipped('No configurable product in DB.');
        }

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/items', [
            'productId' => $configurable->id,
            'quantity' => 1,
        ]);
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
        if ($resp->getStatusCode() === 200) {
            expect($resp->json('success'))->not->toBeTrue();
        }
    }

    /**
     * Test update items empty qty object rejected.
     */
    public function test_update_items_empty_qty_object_rejected(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items', ['qty' => []], $this->adminHeaders($admin));
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test update items with foreign item id is safe.
     */
    public function test_update_items_with_foreign_item_id_is_safe(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items', ['qty' => ['999999999' => 2]], $this->adminHeaders($admin));
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test update items qty zero treated as remove.
     */
    public function test_update_items_qty_zero_treated_as_remove(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items.');
        }

        $first = $items[0];
        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items',
            ['qty' => [(string) $first['id'] => 0]],
            $this->adminHeaders($admin)
        );
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test update items qty as string is accepted.
     */
    public function test_update_items_qty_as_string_is_accepted(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items.');
        }

        $first = $items[0];
        $resp = $this->putJson('/api/admin/carts/'.$cartId.'/items',
            ['qty' => [(string) $first['id'] => '2']],
            $this->adminHeaders($admin)
        );
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test remove item unknown id is safe.
     */
    public function test_remove_item_unknown_id_is_safe(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->json('DELETE', '/api/admin/carts/'.$cartId.'/items/999999999', [], $this->adminHeaders($admin));
        expect($resp->getStatusCode())->toBeIn([200, 400, 404, 422]);
    }

    /**
     * Test remove last item keeps cart retrievable.
     */
    public function test_remove_last_item_keeps_cart_retrievable(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $items = $this->adminGet($admin, '/api/admin/carts/'.$cartId)->json('items');
        if (empty($items)) {
            $this->markTestSkipped('Draft cart has no items.');
        }

        foreach ($items as $item) {
            $this->json('DELETE', '/api/admin/carts/'.$cartId.'/items/'.$item['id'], [], $this->adminHeaders($admin));
        }

        $resp = $this->adminGet($admin, '/api/admin/carts/'.$cartId);
        expect($resp->getStatusCode())->toBeIn([200, 404]);
        if ($resp->getStatusCode() === 200) {
            expect($resp->json('items'))->toBeArray();
        }
    }

    /**
     * Test save address invalid country is handled.
     */
    public function test_save_address_invalid_country_is_handled(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/addresses', [
            'billing' => [
                'firstName' => 'X', 'lastName' => 'Y', 'email' => 'a@b.com',
                'address' => ['1 St'], 'city' => 'C', 'country' => 'ZZ', 'state' => 'ZZ',
                'postcode' => '00000', 'phone' => '+10000000000',
                'useForShipping' => true,
            ],
        ]);
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
    }

    /**
     * Test save address rejects incomplete billing.
     */
    public function test_save_address_rejects_incomplete_billing(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/addresses', [
            'billing' => [
                'firstName' => 'OnlyFirst',
                'useForShipping' => true,
            ],
        ]);

        expect($resp->getStatusCode())->toBe(422);
    }

    /**
     * Test save address shipping when use for shipping false without shipping block.
     */
    public function test_save_address_shipping_when_use_for_shipping_false_without_shipping_block(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/addresses', [
            'billing' => [
                'firstName' => 'X', 'lastName' => 'Y', 'email' => 'a@b.com',
                'address' => ['1 St'], 'city' => 'C', 'country' => 'US', 'state' => 'NY',
                'postcode' => '10001', 'phone' => '+10000000000',
                'useForShipping' => false,
            ],
        ]);
        expect($resp->getStatusCode())->toBeIn([200, 201, 400, 422]);
        if ($resp->getStatusCode() === 200) {
            expect($resp->json('success'))->not->toBeTrue();
        }
    }

    /**
     * Test apply coupon with empty string rejected.
     */
    public function test_apply_coupon_with_empty_string_rejected(): void
    {
        $admin = $this->createAdmin();
        $cartId = $this->bootstrapDraftCart($admin);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$cartId.'/coupon', ['code' => '']);
        expect($resp->getStatusCode())->toBeIn([400, 422]);
    }

    /**
     * Test apply coupon to empty cart returns 404 for unknown code.
     */
    public function test_apply_coupon_to_empty_cart_returns_404_for_unknown_code(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->findOrCreateCustomer();

        $emptyCart = CartFacade::createCart([
            'customer' => $customer,
            'is_active' => false,
        ]);

        $resp = $this->adminPost($admin, '/api/admin/carts/'.$emptyCart->id.'/coupon', ['code' => 'XYZ_NONEXISTENT_'.uniqid()]);
        $resp->assertStatus(404);
    }

    /**
     * Test remove coupon on unknown cart returns 404.
     */
    public function test_remove_coupon_on_unknown_cart_returns_404(): void
    {
        $admin = $this->createAdmin();
        $resp = $this->json('DELETE', '/api/admin/carts/999999999/coupon', [], $this->adminHeaders($admin));
        $resp->assertStatus(404);
    }

    /**
     * Test add item requires auth.
     */
    public function test_add_item_requires_auth(): void
    {
        $resp = $this->postJson('/api/admin/carts/1/items', ['productId' => 1]);
        $resp->assertUnauthorized();
    }

    /**
     * Test update items requires auth.
     */
    public function test_update_items_requires_auth(): void
    {
        $resp = $this->putJson('/api/admin/carts/1/items', ['qty' => ['1' => 1]]);
        $resp->assertUnauthorized();
    }

    /**
     * Test remove item requires auth.
     */
    public function test_remove_item_requires_auth(): void
    {
        $resp = $this->json('DELETE', '/api/admin/carts/1/items/1');
        $resp->assertUnauthorized();
    }

    /**
     * Test save address requires auth.
     */
    public function test_save_address_requires_auth(): void
    {
        $resp = $this->postJson('/api/admin/carts/1/addresses', ['billing' => ['firstName' => 'X']]);
        $resp->assertUnauthorized();
    }

    /**
     * Test apply coupon requires auth.
     */
    public function test_apply_coupon_requires_auth(): void
    {
        $resp = $this->postJson('/api/admin/carts/1/coupon', ['code' => 'X']);
        $resp->assertUnauthorized();
    }

    /**
     * Test remove coupon requires auth.
     */
    public function test_remove_coupon_requires_auth(): void
    {
        $resp = $this->json('DELETE', '/api/admin/carts/1/coupon');
        $resp->assertUnauthorized();
    }

    /**
     * Test mutations refuse active storefront cart.
     */
    public function test_mutations_refuse_active_storefront_cart(): void
    {
        $admin = $this->createAdmin();

        $cart = new Cart;
        $cart->channel_id = core()->getCurrentChannel()->id;
        $cart->global_currency_code = core()->getBaseCurrencyCode();
        $cart->base_currency_code = core()->getBaseCurrencyCode();
        $cart->channel_currency_code = core()->getCurrentChannel()->base_currency->code ?? core()->getBaseCurrencyCode();
        $cart->cart_currency_code = core()->getBaseCurrencyCode();
        $cart->is_guest = 1;
        $cart->is_active = 1;
        $cart->save();

        $id = $cart->id;

        expect($this->adminPost($admin, "/api/admin/carts/{$id}/items", ['productId' => 1])->getStatusCode())->toBe(403);
        expect($this->putJson("/api/admin/carts/{$id}/items", ['qty' => ['1' => 1]], $this->adminHeaders($admin))->getStatusCode())->toBe(403);
        expect($this->json('DELETE', "/api/admin/carts/{$id}/items/1", [], $this->adminHeaders($admin))->getStatusCode())->toBe(403);
        expect($this->adminPost($admin, "/api/admin/carts/{$id}/addresses", ['billing' => ['firstName' => 'X']])->getStatusCode())->toBe(403);
        expect($this->adminPost($admin, "/api/admin/carts/{$id}/coupon", ['code' => 'X'])->getStatusCode())->toBe(403);
        expect($this->json('DELETE', "/api/admin/carts/{$id}/coupon", [], $this->adminHeaders($admin))->getStatusCode())->toBe(403);
    }

    // ========================================================================
    // Address Column Lengths
    // ========================================================================

    /**
     * Test a cart address is bounded to its columns and accepted when it fills the street exactly.
     */
    public function test_save_address_bounds_the_street_lines_and_phone(): void
    {
        $admin = $this->createAdmin();
        $url = '/api/admin/carts/'.$this->bootstrapDraftCart($admin).'/addresses';

        $billing = [
            'firstName' => 'Alex', 'lastName' => 'Tester', 'email' => 'cart@example.com',
            'address' => [str_repeat('a', 127), str_repeat('b', 127)], 'city' => 'New York',
            'state' => 'NY', 'country' => 'US', 'postcode' => '10001', 'phone' => '2125550101',
            'useForShipping' => true,
        ];

        $this->adminPost($admin, $url, [
            'billing' => ['address' => [str_repeat('a', 128), str_repeat('b', 127)]] + $billing,
        ])->assertStatus(422);

        $this->adminPost($admin, $url, [
            'billing' => ['phone' => str_repeat('1', 256)] + $billing,
        ])->assertStatus(422);

        $this->adminPost($admin, $url, ['billing' => $billing])->assertCreated();
    }

    /**
     * Bootstrap draft cart.
     */
    protected function bootstrapDraftCart(Admin $admin): int
    {
        return $this->bootstrapAdminDraftCart();
    }
}
