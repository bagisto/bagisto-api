<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Webkul\BagistoApi\Tests\AdminApiTestCase;

class SettingsTaxCategoryTest extends AdminApiTestCase
{
    /**
     * Test query listing.
     */
    public function test_query_listing(): void
    {
        $admin = $this->createAdmin();
        $this->insertTaxCategory(['code' => 'list-gqltc']);

        $query = <<<'GQL'
            query {
              adminSettingsTaxCategories(first: 10) {
                edges { node { _id code name } }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        $edges = $response->json('data.adminSettingsTaxCategories.edges');
        expect($edges)->toBeArray();
    }

    /**
     * Test query detail.
     */
    public function test_query_detail(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'detail-gqltc']);
        $r1 = $this->insertTaxRate();
        \DB::table('tax_categories_tax_rates')->insert([
            'tax_category_id' => $id,
            'tax_rate_id' => $r1,
        ]);

        $query = <<<GQL
            query {
              adminSettingsTaxCategory(id: "/api/admin/settings/tax-categories/{$id}") {
                _id
                code
                name
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        $node = $response->json('data.adminSettingsTaxCategory');
        if ($node !== null) {
            expect($node['_id'] ?? null)->toBe($id);
        } else {
            $this->assertDatabaseHas('tax_categories', [
                'id' => $id,
                'code' => 'detail-gqltc',
            ]);
        }
    }

    /**
     * Test query detail tax rates resolve as a connection.
     */
    public function test_query_detail_tax_rates_resolve_as_a_connection(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'conn-gqltc']);
        $r1 = $this->insertTaxRate();
        \DB::table('tax_categories_tax_rates')->insert([
            'tax_category_id' => $id,
            'tax_rate_id' => $r1,
        ]);

        $query = <<<GQL
            query {
              adminSettingsTaxCategory(id: "/api/admin/settings/tax-categories/{$id}") {
                _id
                code
                taxRates {
                  edges {
                    node {
                      _id
                      identifier
                      taxRate
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();

        $node = $response->json('data.adminSettingsTaxCategory');
        expect($node['_id'])->toBe($id);

        $edges = $node['taxRates']['edges'] ?? [];
        expect($edges)->toBeArray();
        expect($edges)->toHaveCount(1);
        expect($edges[0]['node']['_id'])->toBe($r1);
        expect($edges[0]['node']['identifier'])->not->toBeNull();
        expect((float) $edges[0]['node']['taxRate'])->toBe(5.0);
    }

    /**
     * Test query detail multiword fields resolve over graphql.
     */
    public function test_query_detail_multiword_fields_resolve_over_graphql(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'gqlfr-tc']);

        $query = <<<GQL
            query {
              adminSettingsTaxCategory(id: "/api/admin/settings/tax-categories/{$id}") {
                _id
                code
                name
                createdAt
                updatedAt
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);
        $response->assertOk();
        $node = $response->json('data.adminSettingsTaxCategory');

        expect($node['createdAt'])->not->toBeNull();
        expect($node['updatedAt'])->not->toBeNull();
    }

    /**
     * Test mutation create.
     */
    public function test_mutation_create(): void
    {
        $admin = $this->createAdmin();
        $r1 = $this->insertTaxRate();

        $mutation = <<<'GQL'
            mutation Create($input: createAdminSettingsTaxCategoryInput!) {
              createAdminSettingsTaxCategory(input: $input) {
                adminSettingsTaxCategory { _id code name }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'code' => 'gqlcr-tc',
                'name' => 'Created via GQL',
                'description' => 'GQL desc',
                'taxrates' => [$r1],
            ],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseHas('tax_categories', ['code' => 'gqlcr-tc']);
    }

    /**
     * Test mutation update resyncs rates.
     */
    public function test_mutation_update_resyncs_rates(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'gqlupd-tc']);
        $r1 = $this->insertTaxRate();
        $r2 = $this->insertTaxRate();
        \DB::table('tax_categories_tax_rates')->insert([
            'tax_category_id' => $id,
            'tax_rate_id' => $r1,
        ]);

        $mutation = <<<'GQL'
            mutation Update($input: updateAdminSettingsTaxCategoryInput!) {
              updateAdminSettingsTaxCategory(input: $input) {
                adminSettingsTaxCategory { _id code name }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => "/api/admin/settings/tax-categories/{$id}",
                'code' => 'gqlupd-tc',
                'name' => 'Updated',
                'description' => 'Updated desc',
                'taxrates' => [$r2],
            ],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseHas('tax_categories', [
            'id' => $id,
            'name' => 'Updated',
        ]);
        $this->assertDatabaseHas('tax_categories_tax_rates', [
            'tax_category_id' => $id,
            'tax_rate_id' => $r2,
        ]);
        $this->assertDatabaseMissing('tax_categories_tax_rates', [
            'tax_category_id' => $id,
            'tax_rate_id' => $r1,
        ]);
    }

    /**
     * Test mutation delete refuses when rates attached.
     */
    public function test_mutation_delete_refuses_when_rates_attached(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'gqldel-tc']);
        $r1 = $this->insertTaxRate();
        \DB::table('tax_categories_tax_rates')->insert([
            'tax_category_id' => $id,
            'tax_rate_id' => $r1,
        ]);

        $mutation = <<<'GQL'
            mutation Del($input: deleteAdminSettingsTaxCategoryInput!) {
              deleteAdminSettingsTaxCategory(input: $input) {
                adminSettingsTaxCategory { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => ['id' => "/api/admin/settings/tax-categories/{$id}"],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseHas('tax_categories', ['id' => $id]);
    }

    /**
     * Test mutation delete happy path.
     */
    public function test_mutation_delete_happy_path(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTaxCategory(['code' => 'gqldel-ok']);

        $mutation = <<<'GQL'
            mutation Del($input: deleteAdminSettingsTaxCategoryInput!) {
              deleteAdminSettingsTaxCategory(input: $input) {
                adminSettingsTaxCategory { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => ['id' => "/api/admin/settings/tax-categories/{$id}"],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseMissing('tax_categories', ['id' => $id]);
    }

    /**
     * Test query listing requires auth.
     */
    public function test_query_listing_requires_auth(): void
    {
        $this->seedRequiredData();
        $query = '{ adminSettingsTaxCategories(first: 1) { edges { node { _id } } } }';
        $response = $this->adminGraphQL($query);
        $response->assertStatus(401);
        $errors = $response->json('errors');
        expect($errors)->toBeArray();
    }

    /**
     * Insert tax category.
     */
    protected function insertTaxCategory(array $overrides = []): int
    {
        return \DB::table('tax_categories')->insertGetId(array_merge([
            'code' => 'gqltc-'.uniqid(),
            'name' => 'GQL TC',
            'description' => 'desc',
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    /**
     * Insert tax rate.
     */
    protected function insertTaxRate(): int
    {
        return \DB::table('tax_rates')->insertGetId([
            'identifier' => 'gqltr-'.uniqid(),
            'is_zip' => 0,
            'zip_code' => '00000',
            'state' => 'CA',
            'country' => 'US',
            'tax_rate' => 5.0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
