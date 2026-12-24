<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Webkul\BagistoApi\Tests\RestApiTestCase;
use Webkul\Customer\Models\CustomerAddress;

class CustomerAddressTest extends RestApiTestCase
{
    /**
     * The base url.
     */
    private string $baseUrl = '/api/shop/customer-addresses';

    // ============================================================================
    // GET Collection
    // ============================================================================

    /**
     * Test get collection returns only own addresses.
     */
    public function test_get_collection_returns_only_own_addresses(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $other = $this->createCustomer();

        $this->createAddressFor($customer, ['first_name' => 'Mine']);
        $this->createAddressFor($other, ['first_name' => 'Theirs']);

        $response = $this->authenticatedGet($customer, $this->baseUrl);

        $response->assertOk();
        $data = $response->json();
        expect($data)->toBeArray();

        foreach ($data as $address) {
            expect((int) ($address['customer_id'] ?? $customer->id))->toBe($customer->id);
        }
    }

    /**
     * Test get collection order desc returns newest first.
     */
    public function test_get_collection_order_desc_returns_newest_first(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $first = $this->createAddressFor($customer, ['first_name' => 'First']);
        $second = $this->createAddressFor($customer, ['first_name' => 'Second']);

        $defaultResponse = $this->authenticatedGet($customer, $this->baseUrl);
        $defaultResponse->assertOk();
        $defaultIds = collect($defaultResponse->json())->pluck('id')->map(fn ($v) => (int) $v)->all();
        expect($defaultIds[0])->toBe($first->id);

        $descResponse = $this->authenticatedGet($customer, $this->baseUrl.'?order=desc');
        $descResponse->assertOk();
        $descIds = collect($descResponse->json())->pluck('id')->map(fn ($v) => (int) $v)->all();
        expect($descIds[0])->toBe($second->id);

        $sortResponse = $this->authenticatedGet($customer, $this->baseUrl.'?sort=created_at-desc');
        $sortResponse->assertOk();
        $sortIds = collect($sortResponse->json())->pluck('id')->map(fn ($v) => (int) $v)->all();
        expect($sortIds[0])->toBe($second->id);
    }

    /**
     * Test get collection requires auth.
     */
    public function test_get_collection_requires_auth(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->baseUrl);

        $response->assertUnauthorized();
    }

    // ============================================================================
    // POST Create
    // ============================================================================

    /**
     * Test create address successfully.
     */
    public function test_create_address_successfully(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $response = $this->authenticatedPost($customer, $this->baseUrl, $this->dummyAddressInput([
            'firstName' => 'Charlie',
            'lastName' => 'Newton',
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);
        $this->assertDatabaseHas('addresses', [
            'customer_id' => $customer->id,
            'first_name' => 'Charlie',
            'last_name' => 'Newton',
            'company_name' => 'Acme Inc.',
            'vat_id' => 'GB123456789',
        ]);
    }

    /**
     * Test create address without required fields is rejected.
     */
    public function test_create_address_without_required_fields_is_rejected(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $response = $this->authenticatedPost($customer, $this->baseUrl, []);

        expect($response->getStatusCode())->toBe(400);
        $this->assertDatabaseMissing('addresses', ['customer_id' => $customer->id]);
    }

    /**
     * Test create address requires auth.
     */
    public function test_create_address_requires_auth(): void
    {
        $this->seedRequiredData();

        $response = $this->publicPost($this->baseUrl, $this->dummyAddressInput());

        $response->assertUnauthorized();
    }

    /**
     * Bug fix: company_name must round-trip through create + appear in the response.
     */
    public function test_create_address_response_carries_company_name(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $response = $this->authenticatedPost($customer, $this->baseUrl, $this->dummyAddressInput([
            'firstName' => 'Charlie',
            'companyName' => 'Acme Inc.',
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);

        $this->assertDatabaseHas('addresses', [
            'customer_id' => $customer->id,
            'first_name' => 'Charlie',
            'company_name' => 'Acme Inc.',
        ]);

        $companyName = $response->json('companyName') ?? $response->json('company_name');
        expect($companyName)->toBe('Acme Inc.');
    }

    /**
     * Test create address default unsets other defaults.
     */
    public function test_create_address_default_unsets_other_defaults(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $existing = $this->createAddressFor($customer, ['default_address' => true]);

        $response = $this->authenticatedPost($customer, $this->baseUrl, $this->dummyAddressInput([
            'firstName' => 'NewDefault',
            'defaultAddress' => true,
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);

        $this->assertDatabaseHas('addresses', [
            'id' => $existing->id,
            'default_address' => false,
        ]);
    }

    /**
     * Bug fix: PUT can replace company_name; the new value must persist and appear in the response.
     */
    public function test_update_address_response_carries_company_name(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer, ['company_name' => 'Old Co.']);

        $response = $this->authenticatedPut($customer, $this->baseUrl.'/'.$address->id, $this->dummyAddressInput([
            'addressId' => $address->id,
            'companyName' => 'Updated Corp.',
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);

        $this->assertDatabaseHas('addresses', [
            'id' => $address->id,
            'company_name' => 'Updated Corp.',
        ]);

        $companyName = $response->json('companyName') ?? $response->json('company_name');
        expect($companyName)->toBe('Updated Corp.');
    }

    // ============================================================================
    // GET Single
    // ============================================================================

    /**
     * Test get single address.
     */
    public function test_get_single_address(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer);

        $response = $this->authenticatedGet($customer, $this->baseUrl.'/'.$address->id);

        $response->assertOk();
        expect((int) $response->json('id'))->toBe($address->id);
    }

    /**
     * Test get nonexistent address returns error.
     */
    public function test_get_nonexistent_address_returns_error(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();

        $response = $this->authenticatedGet($customer, $this->baseUrl.'/999999');

        $response->assertNotFound();
    }

    // ============================================================================
    // PUT Update
    // ============================================================================

    /**
     * Test update address successfully.
     */
    public function test_update_address_successfully(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer, ['first_name' => 'Original']);

        $response = $this->authenticatedPut($customer, $this->baseUrl.'/'.$address->id, $this->dummyAddressInput([
            'addressId' => $address->id,
            'firstName' => 'Updated',
            'companyName' => 'Updated Corp.',
            'vatId' => 'DE987654321',
            'city' => 'New City',
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);
        $this->assertDatabaseHas('addresses', [
            'id' => $address->id,
            'first_name' => 'Updated',
            'company_name' => 'Updated Corp.',
            'vat_id' => 'DE987654321',
            'city' => 'New City',
        ]);
    }

    /**
     * Test update address requires auth.
     */
    public function test_update_address_requires_auth(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer);

        $response = $this->putJson($this->baseUrl.'/'.$address->id, $this->dummyAddressInput([
            'addressId' => $address->id,
            'firstName' => 'X',
        ]), $this->storefrontHeaders());

        $response->assertUnauthorized();
    }

    /**
     * Test update fails for another customers address.
     */
    public function test_update_fails_for_another_customers_address(): void
    {
        $this->seedRequiredData();
        $owner = $this->createCustomer();
        $intruder = $this->createCustomer();
        $address = $this->createAddressFor($owner, ['first_name' => 'Owner']);

        $response = $this->authenticatedPut($intruder, $this->baseUrl.'/'.$address->id, $this->dummyAddressInput([
            'addressId' => $address->id,
            'firstName' => 'Hacked',
        ]));

        $response->assertForbidden();
        $this->assertDatabaseHas('addresses', [
            'id' => $address->id,
            'first_name' => 'Owner',
        ]);
    }

    // ============================================================================
    // DELETE
    // ============================================================================

    /**
     * Test delete address successfully.
     */
    public function test_delete_address_successfully(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer);

        $response = $this->authenticatedDelete($customer, $this->baseUrl.'/'.$address->id);

        expect($response->getStatusCode())->toBeIn([200, 204]);
        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }

    /**
     * Test delete requires auth.
     */
    public function test_delete_requires_auth(): void
    {
        $this->seedRequiredData();
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer);

        $response = $this->publicDelete($this->baseUrl.'/'.$address->id);

        $response->assertUnauthorized();
        $this->assertDatabaseHas('addresses', ['id' => $address->id]);
    }

    /**
     * Test delete fails for another customers address.
     */
    public function test_delete_fails_for_another_customers_address(): void
    {
        $this->seedRequiredData();
        $owner = $this->createCustomer();
        $intruder = $this->createCustomer();
        $address = $this->createAddressFor($owner);

        $response = $this->authenticatedDelete($intruder, $this->baseUrl.'/'.$address->id);

        $response->assertForbidden();
        $this->assertDatabaseHas('addresses', ['id' => $address->id]);
    }

    // ========================================================================
    // Address Column Lengths
    // ========================================================================

    /**
     * Test a new address may fill the street column exactly, and not exceed it once the lines are joined.
     */
    public function test_create_bounds_the_joined_street_lines(): void
    {
        $customer = $this->createCustomer();

        $this->authenticatedPost($customer, $this->baseUrl, $this->dummyAddressInput([
            'address1' => str_repeat('a', 128),
            'address2' => str_repeat('b', 127),
        ]))->assertStatus(422);

        $this->assertDatabaseMissing('addresses', ['customer_id' => $customer->id]);

        $this->authenticatedPost($customer, $this->baseUrl, $this->dummyAddressInput([
            'address1' => str_repeat('a', 127),
            'address2' => str_repeat('b', 127),
        ]))->assertCreated();
    }

    /**
     * Test an update is held to the same street and city lengths.
     */
    public function test_update_bounds_the_street_lines_and_city(): void
    {
        $customer = $this->createCustomer();
        $address = $this->createAddressFor($customer);
        $url = $this->baseUrl.'/'.$address->id;

        $this->authenticatedPut($customer, $url, $this->dummyAddressInput([
            'address1' => str_repeat('a', 128),
            'address2' => str_repeat('b', 127),
        ]))->assertStatus(422);

        $this->authenticatedPut($customer, $url, $this->dummyAddressInput([
            'city' => str_repeat('c', 256),
        ]))->assertStatus(422);

        $this->assertDatabaseHas('addresses', ['id' => $address->id, 'city' => 'Old City']);

        $response = $this->authenticatedPut($customer, $url, $this->dummyAddressInput([
            'address1' => str_repeat('a', 127),
            'address2' => str_repeat('b', 127),
        ]));

        expect($response->getStatusCode())->toBeIn([200, 201]);
    }

    /**
     * Dummy address input.
     */
    private function dummyAddressInput(array $overrides = []): array
    {
        return array_merge([
            'firstName' => 'Alice',
            'lastName' => 'Tester',
            'companyName' => 'Acme Inc.',
            'vatId' => 'GB123456789',
            'email' => 'address_'.uniqid().'@example.com',
            'phone' => '5551234567',
            'address1' => '123 Test Street',
            'address2' => 'Suite 200',
            'city' => 'Test City',
            'state' => 'CA',
            'country' => 'US',
            'postcode' => '90001',
            'defaultAddress' => false,
        ], $overrides);
    }

    /**
     * Create address for.
     */
    private function createAddressFor($customer, array $overrides = []): CustomerAddress
    {
        return CustomerAddress::create(array_merge([
            'customer_id' => $customer->id,
            'address_type' => 'customer',
            'first_name' => 'Existing',
            'last_name' => 'Address',
            'email' => 'existing_'.uniqid().'@example.com',
            'phone' => '5559999999',
            'address' => '99 Existing Lane',
            'city' => 'Old City',
            'state' => 'NY',
            'country' => 'US',
            'postcode' => '10001',
        ], $overrides));
    }
}
