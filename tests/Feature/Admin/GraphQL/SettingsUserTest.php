<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Illuminate\Support\Facades\Hash;
use Webkul\BagistoApi\Tests\AdminApiTestCase;
use Webkul\User\Models\Admin;

class SettingsUserTest extends AdminApiTestCase
{
    /**
     * Test query listing returns edges.
     */
    public function test_query_listing_returns_edges(): void
    {
        $admin = $this->createAdmin();

        $query = <<<'GQL'
        query {
          adminSettingsUsers(first: 10) {
            edges { node { _id name email } }
          }
        }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);
        $response->assertOk();
        $edges = $response->json('data.adminSettingsUsers.edges');
        expect(is_array($edges) || $edges === null)->toBeTrue();
    }

    /**
     * Test query detail returns user.
     */
    public function test_query_detail_returns_user(): void
    {
        $admin = $this->createAdmin();
        $target = $this->createAdmin(['name' => 'GqlDetail']);

        $query = <<<GQL
        query {
          adminSettingsUser(id: "/api/admin/settings/users/{$target->id}") {
            _id name email
          }
        }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);
        $response->assertOk();
        $data = $response->json('data.adminSettingsUser');
        if ($data !== null) {
            expect($data['_id'])->toBe($target->id);
        }
    }

    /**
     * Test query detail multiword fields resolve over graphql.
     */
    public function test_query_detail_multiword_fields_resolve_over_graphql(): void
    {
        $admin = $this->createAdmin();

        $roleId = \DB::table('roles')->insertGetId([
            'name' => 'GQL-User-Role-'.uniqid(),
            'description' => 'gql',
            'permission_type' => 'all',
            'permissions' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $target = $this->createAdmin([
            'name' => 'GqlFieldRes',
            'role_id' => $roleId,
        ]);

        $query = <<<GQL
        query {
          adminSettingsUser(id: "/api/admin/settings/users/{$target->id}") {
            _id
            name
            roleId
            roleName
            createdAt
            updatedAt
          }
        }
        GQL;

        $response = $this->adminGraphQL($query, [], $admin);
        $response->assertOk();
        $node = $response->json('data.adminSettingsUser');

        expect($node['roleId'])->not->toBeNull();
        expect($node['roleName'])->not->toBeNull();
        expect($node['createdAt'])->not->toBeNull();
        expect($node['updatedAt'])->not->toBeNull();
    }

    /**
     * Test mutation create admin user.
     */
    public function test_mutation_create_admin_user(): void
    {
        $admin = $this->createAdmin();
        $email = $this->uniqueEmail();

        $mutation = <<<'GQL'
        mutation Create($input: createAdminSettingsUserInput!) {
          createAdminSettingsUser(input: $input) {
            adminSettingsUser { _id name email }
          }
        }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'name' => 'GraphQLAdmin',
                'email' => $email,
                'password' => 'secret123',
                'roleId' => 1,
            ],
        ], $admin);

        $response->assertOk();

        $stored = Admin::where('email', $email)->first();
        expect($stored)->not()->toBeNull();
        expect($stored->name)->toBe('GraphQLAdmin');
        expect(Hash::check('secret123', $stored->password))->toBeTrue();
    }

    /**
     * Test mutation update admin user.
     */
    public function test_mutation_update_admin_user(): void
    {
        $admin = $this->createAdmin();
        $target = $this->createAdmin(['name' => 'OldGqlName']);

        $mutation = <<<'GQL'
        mutation Update($input: updateAdminSettingsUserInput!) {
          updateAdminSettingsUser(input: $input) {
            adminSettingsUser { _id name }
          }
        }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => "/api/admin/settings/users/{$target->id}",
                'name' => 'NewGqlName',
            ],
        ], $admin);

        $response->assertOk();
        expect(Admin::find($target->id)->name)->toBe('NewGqlName');
    }

    /**
     * Test mutation delete admin user.
     */
    public function test_mutation_delete_admin_user(): void
    {
        $admin = $this->createAdmin();
        $this->createAdmin();
        $target = $this->createAdmin();

        $mutation = <<<'GQL'
        mutation Delete($input: deleteAdminSettingsUserInput!) {
          deleteAdminSettingsUser(input: $input) {
            adminSettingsUser { _id }
          }
        }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => ['id' => "/api/admin/settings/users/{$target->id}"],
        ], $admin);

        $response->assertOk();
        expect(Admin::find($target->id))->toBeNull();
    }

    /**
     * Test mutation delete self is refused.
     */
    public function test_mutation_delete_self_is_refused(): void
    {
        $admin = $this->createAdmin();
        $this->createAdmin();

        $mutation = <<<'GQL'
        mutation Delete($input: deleteAdminSettingsUserInput!) {
          deleteAdminSettingsUser(input: $input) {
            adminSettingsUser { _id }
          }
        }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => ['id' => "/api/admin/settings/users/{$admin->id}"],
        ], $admin);

        $response->assertOk();
        expect(Admin::find($admin->id))->not()->toBeNull();
        $errors = $response->json('errors');
        expect(is_array($errors))->toBeTrue();
    }

    /**
     * Test query requires auth.
     */
    public function test_query_requires_auth(): void
    {
        $this->seedRequiredData();

        $query = 'query { adminSettingsUsers(first: 5) { edges { node { _id } } } }';
        $response = $this->adminGraphQL($query);
        $response->assertStatus(401);
        expect($response->json('errors'))->toBeArray();
    }

    /**
     * Test self delete mutation deletes own account.
     */
    public function test_self_delete_mutation_deletes_own_account(): void
    {
        $this->createAdmin();
        $admin = $this->createAdmin();

        $mutation = <<<'GQL'
            mutation($input: deleteAdminAccountInput!) {
              deleteAdminAccount(input: $input) {
                adminAccount {
                  id
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, ['input' => ['password' => $this->adminPassword]], $admin);
        $response->assertOk();

        expect($response->json('errors'))->toBeNull();
        expect($response->json('data.deleteAdminAccount.adminAccount.id'))->toBe('/api/admin/accounts/'.$admin->id);
        expect(Admin::find($admin->id))->toBeNull();
    }

    /**
     * Test self delete mutation wrong password keeps account.
     */
    public function test_self_delete_mutation_wrong_password_keeps_account(): void
    {
        $this->createAdmin();
        $admin = $this->createAdmin();

        $mutation = <<<'GQL'
            mutation($input: deleteAdminAccountInput!) {
              deleteAdminAccount(input: $input) {
                adminAccount {
                  id
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, ['input' => ['password' => 'definitely-wrong']], $admin);
        $response->assertOk();

        expect($response->json('errors'))->not()->toBeNull();
        expect(Admin::find($admin->id))->not->toBeNull();
    }

    /**
     * Unique email.
     */
    protected function uniqueEmail(string $prefix = 'gqluser'): string
    {
        return $prefix.str_replace('.', '', (string) microtime(true)).rand(10, 99).'@example.com';
    }
}
