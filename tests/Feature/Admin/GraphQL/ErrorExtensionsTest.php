<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Webkul\BagistoApi\Tests\AdminApiTestCase;

class ErrorExtensionsTest extends AdminApiTestCase
{
    /**
     * The query that reads one attribute.
     */
    private const ATTRIBUTE_QUERY = 'query($id: ID!) { adminAttribute(id: $id) { id code } }';

    // ========================================================================
    // Not Found
    // ========================================================================

    /**
     * Test a record that does not exist carries the not found code and status 404.
     */
    public function test_an_unknown_record_carries_the_not_found_code(): void
    {
        $response = $this->adminGraphQL(self::ATTRIBUTE_QUERY, ['id' => '/api/admin/catalog/attributes/99999999'], $this->createAdmin());

        $response->assertOk();

        expect($response->json('data.adminAttribute'))->toBeNull();
        expect($response->json('errors.0.extensions.code'))->toBe('not_found');
        expect($response->json('errors.0.extensions.status'))->toBe(404);
    }

    // ========================================================================
    // Forbidden
    // ========================================================================

    /**
     * Test a read the role does not allow carries the forbidden code and status 403.
     */
    public function test_a_read_without_the_permission_carries_the_forbidden_code(): void
    {
        $admin = $this->createAdminWithRolePermissions(['dashboard']);

        foreach ([
            'adminAttribute' => [self::ATTRIBUTE_QUERY, ['id' => '/api/admin/catalog/attributes/1']],
            'adminAttributes' => ['{ adminAttributes(first: 1) { edges { node { id } } } }', []],
        ] as $field => [$query, $variables]) {
            $response = $this->adminGraphQL($query, $variables, $admin);

            $response->assertOk();

            expect($response->json('data.'.$field))->toBeNull();
            expect($response->json('errors.0.extensions.code'))->toBe('forbidden', $field);
            expect($response->json('errors.0.extensions.status'))->toBe(403, $field);
        }
    }
}
