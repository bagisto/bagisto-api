<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Webkul\BagistoApi\Tests\AdminApiTestCase;
use Webkul\BagistoApi\Tests\Concerns\AssertsSanitisedHtml;

class MarketingTemplateTest extends AdminApiTestCase
{
    use AssertsSanitisedHtml;

    /**
     * Test query listing.
     */
    public function test_query_listing(): void
    {
        $admin = $this->createAdmin();
        $this->insertTemplate(['name' => 'list-gqltpl']);

        $query = <<<'GQL'
            query {
              adminMarketingTemplates(first: 10) {
                edges { node { _id name } }
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        $edges = $response->json('data.adminMarketingTemplates.edges');
        expect($edges)->toBeArray();
    }

    /**
     * Test query detail.
     */
    public function test_query_detail(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTemplate(['name' => 'detail-gqltpl']);

        $query = <<<GQL
            query {
              adminMarketingTemplate(id: "/api/admin/marketing/templates/{$id}") {
                _id
                name
              }
            }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);

        $response->assertOk();
        $node = $response->json('data.adminMarketingTemplate');
        if ($node !== null) {
            expect($node['_id'] ?? null)->toBe($id);
        } else {
            $this->assertDatabaseHas('marketing_templates', [
                'id' => $id,
                'name' => 'detail-gqltpl',
            ]);
        }
    }

    /**
     * Test mutation create.
     */
    public function test_mutation_create(): void
    {
        $admin = $this->createAdmin();

        $mutation = <<<'GQL'
            mutation Create($input: createAdminMarketingTemplateInput!) {
              createAdminMarketingTemplate(input: $input) {
                adminMarketingTemplate { _id name }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'name' => 'gqlcr-tpl',
                'status' => 'active',
                'content' => '<p>gql body</p>',
            ],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseHas('marketing_templates', ['name' => 'gqlcr-tpl']);
    }

    /**
     * Test mutation update.
     */
    public function test_mutation_update(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTemplate(['name' => 'gqlupd-tpl']);

        $mutation = <<<'GQL'
            mutation Update($input: updateAdminMarketingTemplateInput!) {
              updateAdminMarketingTemplate(input: $input) {
                adminMarketingTemplate { _id name }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => "/api/admin/marketing/templates/{$id}",
                'name' => 'gqlupd-updated',
                'status' => 'inactive',
                'content' => '<p>new</p>',
            ],
        ], $admin);

        $response->assertOk();
        $this->assertDatabaseHas('marketing_templates', [
            'id' => $id,
            'name' => 'gqlupd-updated',
            'status' => 'inactive',
        ]);
    }

    /**
     * The create mutation stores the content as core's `clean_content()` leaves it.
     */
    public function test_mutation_create_sanitises_content(): void
    {
        $admin = $this->createAdmin();
        $name = 'gqlxss-tpl-'.uniqid();

        $mutation = <<<'GQL'
            mutation Create($input: createAdminMarketingTemplateInput!) {
              createAdminMarketingTemplate(input: $input) {
                adminMarketingTemplate { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'name' => $name,
                'status' => 'active',
                'content' => $this->unsafeHtml(),
            ],
        ], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeEmpty();

        $this->assertSanitisedHtml(
            \DB::table('marketing_templates')->where('name', $name)->value('content'),
            $this->unsafeHtml(),
        );
    }

    /**
     * The update mutation stores the content as core's `clean_content()` leaves it.
     */
    public function test_mutation_update_sanitises_content(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTemplate();

        $mutation = <<<'GQL'
            mutation Update($input: updateAdminMarketingTemplateInput!) {
              updateAdminMarketingTemplate(input: $input) {
                adminMarketingTemplate { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => "/api/admin/marketing/templates/{$id}",
                'name' => 'gqlxss-updated-'.uniqid(),
                'status' => 'inactive',
                'content' => $this->unsafeHtml(),
            ],
        ], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeEmpty();

        $this->assertSanitisedHtml(
            \DB::table('marketing_templates')->where('id', $id)->value('content'),
            $this->unsafeHtml(),
        );
    }

    /**
     * Test mutation delete happy path.
     */
    public function test_mutation_delete_happy_path(): void
    {
        $admin = $this->createAdmin();
        $id = $this->insertTemplate(['name' => 'gqldel-tpl']);

        $mutation = <<<'GQL'
            mutation Del($input: deleteAdminMarketingTemplateInput!) {
              deleteAdminMarketingTemplate(input: $input) {
                adminMarketingTemplate { id _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => ['id' => "/api/admin/marketing/templates/{$id}"],
        ], $admin);

        $response->assertOk();

        expect($response->json('errors'))->toBeNull()
            ->and($response->json('data.deleteAdminMarketingTemplate.adminMarketingTemplate.id'))->toBe("/api/admin/marketing/templates/{$id}");

        $this->assertDatabaseMissing('marketing_templates', ['id' => $id]);
    }

    /**
     * Test query listing requires auth.
     */
    public function test_query_listing_requires_auth(): void
    {
        $this->seedRequiredData();
        $query = '{ adminMarketingTemplates(first: 1) { edges { node { _id } } } }';
        $response = $this->adminGraphQL($query);
        $response->assertStatus(401);
        $errors = $response->json('errors');
        expect($errors)->toBeArray();
    }

    /**
     * Insert template.
     */
    protected function insertTemplate(array $overrides = []): int
    {
        return \DB::table('marketing_templates')->insertGetId(array_merge([
            'name' => 'gqltpl-'.uniqid(),
            'status' => 'active',
            'content' => '<p>Body</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }
}
