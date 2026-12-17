<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\BookingProduct\Models\BookingProduct;
use Webkul\BookingProduct\Models\BookingProductDefaultSlot;

class AuthParityTest extends GraphQLTestCase
{
    // ============================================================================
    // Guarded Queries Refuse An Anonymous Caller
    // ============================================================================

    /**
     * Test every customer guarded query refuses an anonymous caller.
     */
    public function test_every_customer_guarded_query_refuses_an_anonymous_caller(): void
    {
        $this->enableGdpr();

        $guarded = [
            'customerProfile' => '{ customerProfile { firstName } }',
            'customerAddresses' => '{ customerAddresses { edges { node { id } } } }',
            'customerAddress' => '{ customerAddress(id: 1) { id } }',
            'customerOrders' => '{ customerOrders { edges { node { id } } } }',
            'customerOrder' => '{ customerOrder(id: 1) { id } }',
            'customerInvoices' => '{ customerInvoices { edges { node { id } } } }',
            'customerInvoice' => '{ customerInvoice(id: 1) { id } }',
            'customerOrderShipments' => '{ customerOrderShipments { edges { node { id } } } }',
            'customerOrderShipment' => '{ customerOrderShipment(id: 1) { id } }',
            'customerOrderShipmentItems' => '{ customerOrderShipmentItems { edges { node { id } } } }',
            'customerOrderShipmentItem' => '{ customerOrderShipmentItem(id: 1) { id } }',
            'customerDownloadableProducts' => '{ customerDownloadableProducts { edges { node { id } } } }',
            'customerDownloadableProduct' => '{ customerDownloadableProduct(id: 1) { id } }',
            'customerReviews' => '{ customerReviews { edges { node { id } } } }',
            'customerReview' => '{ customerReview(id: 1) { id } }',
            'wishlists' => '{ wishlists { edges { node { id } } } }',
            'wishlist' => '{ wishlist(id: 1) { id } }',
            'gdprRequests' => '{ gdprRequests { edges { node { id } } } }',
            'gdprRequest' => '{ gdprRequest(id: 1) { id } }',
            'gdprData' => '{ gdprData { customer } }',
            'gdprDataPdf' => '{ gdprDataPdf { fileName } }',
            'customerReturns' => '{ customerReturns { edges { node { id } } } }',
            'customerReturn' => '{ customerReturn(id: 1) { id } }',
            'customerReturnMessages' => '{ customerReturnMessages { id } }',
            'returnableOrders' => '{ returnableOrders { id } }',
            'returnableItems' => '{ returnableItems { id } }',
            'euWithdrawals' => '{ euWithdrawals { edges { node { id } } } }',
            'euWithdrawal' => '{ euWithdrawal(id: 1) { id } }',
            'euWithdrawalStatus' => '{ euWithdrawalStatus { status } }',
            'compareItems' => '{ compareItems { edges { node { id } } } }',
            'compareItem' => '{ compareItem(id: 1) { id } }',
            'returnReasons' => '{ returnReasons(resolutionType: "return") { id } }',
            'returnCustomFields' => '{ returnCustomFields { id } }',
            'paymentMethods' => '{ paymentMethods { id } }',
        ];

        foreach ($guarded as $name => $selection) {
            $response = $this->graphQL($selection);

            $response->assertOk();

            expect($response->json('errors'))
                ->not->toBeNull("{$name} answered data to an anonymous caller; expected an errors[] entry");
        }
    }

    /**
     * Test logout mutation refuses an anonymous caller.
     */
    public function test_logout_mutation_refuses_an_anonymous_caller(): void
    {
        $mutation = <<<'GQL'
            mutation Logout {
              deleteCurrentCustomerSession(input: {}) {
                customerSession {
                  success
                  message
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);

        $response->assertOk();

        expect($response->json('data.deleteCurrentCustomerSession.customerSession.success'))->toBeFalse();
        expect($response->json('data.deleteCurrentCustomerSession.customerSession.message'))->not->toBeEmpty();
    }

    /**
     * Test gdpr request mutation refuses an anonymous caller.
     */
    public function test_gdpr_request_mutation_refuses_an_anonymous_caller(): void
    {
        $mutation = <<<'GQL'
            mutation CreateGdprRequest {
              createGdprRequest(input: {type: "delete", message: "Auth parity"}) {
                gdprRequest {
                  id
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);

        $response->assertOk();

        expect($response->json('errors'))->not->toBeNull();
    }

    /**
     * Test customer return mutation refuses an anonymous caller.
     */
    public function test_customer_return_mutation_refuses_an_anonymous_caller(): void
    {
        $mutation = <<<'GQL'
            mutation CreateCustomerReturn {
              createCustomerReturn(input: {orderId: 1}) {
                customerReturn {
                  id
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);

        $response->assertOk();

        expect($response->json('errors'))->not->toBeNull();
    }

    /**
     * Test wishlist mutation refuses an anonymous caller.
     */
    public function test_wishlist_mutation_refuses_an_anonymous_caller(): void
    {
        $mutation = <<<'GQL'
            mutation ToggleWishlist {
              createWishlist(input: {productId: 1}) {
                wishlist {
                  id
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);

        $response->assertOk();

        expect($response->json('errors'))->not->toBeNull();
    }

    /**
     * Test eu withdrawal mutation refuses an anonymous caller.
     */
    public function test_eu_withdrawal_mutation_refuses_an_anonymous_caller(): void
    {
        $mutation = <<<'GQL'
            mutation CreateEuWithdrawal {
              createEuWithdrawal(input: {orderId: 1}) {
                euWithdrawal {
                  id
                }
              }
            }
        GQL;

        $response = $this->graphQL($mutation);

        $response->assertOk();

        expect($response->json('errors'))->not->toBeNull();
    }

    // ============================================================================
    // Public Queries Answer An Anonymous Caller
    // ============================================================================

    /**
     * Test public queries answer an anonymous caller.
     */
    public function test_public_queries_answer_an_anonymous_caller(): void
    {
        $bookingProductId = $this->createDefaultBookingProduct();
        $tomorrow = Carbon::now()->addDay()->format('Y-m-d');

        $public = [
            'storeConfig' => '{ storeConfig { guestCheckoutEnabled } }',
            'categories' => '{ categories { edges { node { id } } } }',
            'treeCategories' => '{ treeCategories { id } }',
            'attributes' => '{ attributes { edges { node { id } } } }',
            'attributeOptions' => '{ attributeOptions { edges { node { id } } } }',
            'countries' => '{ countries { edges { node { id } } } }',
            'countryStates' => '{ countryStates(countryId: 1) { edges { node { id } } } }',
            'bookingSlots' => '{ bookingSlots(id: '.$bookingProductId.', date: "'.$tomorrow.'") { slotId } }',
            'theme' => '{ theme { id } }',
            'sections' => '{ sections { edges { node { id } } } }',
            'page' => '{ page(urlKey: "about-us") { id } }',
            'gdprStatus' => '{ gdprStatus { enabled } }',
            'productReviews' => '{ productReviews { edges { node { id } } } }',
            'productDownloadableLinks' => '{ productDownloadableLinks { edges { node { id } } } }',
            'productDownloadableSamples' => '{ productDownloadableSamples { edges { node { id } } } }',
        ];

        foreach ($public as $name => $selection) {
            $response = $this->graphQL($selection);

            $response->assertOk();

            expect($response->json('errors'))
                ->toBeNull("{$name} answered ".json_encode($response->json('errors')).' to an anonymous caller');
        }
    }

    /**
     * Test product query carries no customer identity.
     */
    public function test_product_query_carries_no_customer_identity(): void
    {
        $this->seedRequiredData();
        $product = $this->createBaseProduct('simple');

        $query = <<<'GQL'
            query Product($id: ID!) {
              product(id: $id) {
                id
                name
              }
            }
        GQL;

        $json = (string) $this->graphQL($query, ['id' => $product->id])->getContent();

        foreach (['customer_email', 'customer_id', 'password', 'remember_token'] as $secret) {
            expect($json)->not->toContain($secret, "product query leaked {$secret}");
        }
    }

    /**
     * Create a default-type booking product with a slot tomorrow and return its booking id.
     */
    private function createDefaultBookingProduct(): int
    {
        $product = $this->createBaseProduct('booking', [
            'sku' => 'TEST-AUTH-PARITY-BOOKING-'.uniqid(),
        ]);

        $booking = BookingProduct::query()->create([
            'product_id' => $product->id,
            'type' => 'default',
            'qty' => 100,
            'available_every_week' => 1,
        ]);

        BookingProductDefaultSlot::query()->create([
            'booking_product_id' => $booking->id,
            'booking_type' => 'many',
            'duration' => 30,
            'break_time' => 0,
            'slots' => [
                (string) Carbon::now()->addDay()->format('w') => [
                    [
                        'from' => '09:00',
                        'to' => '17:00',
                        'qty' => 10,
                        'status' => 1,
                    ],
                ],
            ],
        ]);

        return $booking->id;
    }

    /**
     * The GDPR queries gate on the core feature before authentication, so the feature must be on
     * for the refusal to come from the auth check.
     */
    private function enableGdpr(): void
    {
        DB::table('core_config')->where('code', 'general.gdpr.settings.enabled')->delete();
        DB::table('core_config')->insert([
            'code' => 'general.gdpr.settings.enabled',
            'value' => '1',
            'channel_code' => core()->getRequestedChannelCode(),
            'locale_code' => core()->getRequestedLocaleCode(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->forgetCoreConfigCache();
    }
}
