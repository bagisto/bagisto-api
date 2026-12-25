<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use ApiPlatform\GraphQl\Type\FieldsBuilderEnumInterface;
use ApiPlatform\GraphQl\Type\TypesContainerInterface;
use ApiPlatform\GraphQl\Type\TypesFactoryInterface;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\Resource\Factory\ResourceNameCollectionFactoryInterface;
use Webkul\BagistoApi\GraphQl\ScopedSchemaBuilder;
use Webkul\BagistoApi\Tests\GraphQLTestCase;

class ScopedSchemaBuilderTest extends GraphQLTestCase
{
    /**
     * Test storefront scoped schema exposes shop ops and hides admin ops.
     */
    public function test_storefront_scoped_schema_exposes_shop_ops_and_hides_admin_ops(): void
    {
        $fields = $this->buildScopedQueryFieldNames(false);

        expect($fields)->toContain('products');
        expect($fields)->not->toContain('adminOrders');
    }

    /**
     * Test admin scoped schema exposes admin ops and hides shop ops.
     */
    public function test_admin_scoped_schema_exposes_admin_ops_and_hides_shop_ops(): void
    {
        $fields = $this->buildScopedQueryFieldNames(true);

        expect($fields)->toContain('adminOrders');
        expect($fields)->not->toContain('products');
    }

    /**
     * Test the storefront endpoint does not know an admin query and suggests no admin name for it.
     */
    public function test_the_storefront_endpoint_does_not_know_admin_queries(): void
    {
        $message = (string) $this->graphQL('query { adminOrder { id } }')->json('errors.0.message');

        expect($message)->toContain('Cannot query field "adminOrder"')
            ->not->toContain('adminOrders')
            ->not->toContain('Did you mean "admin');
    }

    /**
     * Test the storefront endpoint suggests only storefront mutations for an unknown one.
     */
    public function test_the_storefront_endpoint_suggests_no_admin_mutation(): void
    {
        $message = (string) $this->graphQL('mutation { createCmsPage(input: {}) { clientMutationId } }')->json('errors.0.message');

        expect($message)->toContain('Cannot query field "createCmsPage"')
            ->not->toContain('Admin');
    }

    /**
     * Test the storefront endpoint does not describe an admin type through introspection.
     */
    public function test_the_storefront_endpoint_does_not_introspect_admin_types(): void
    {
        $response = $this->graphQL('query { __type(name: "AdminCustomer") { name } }');

        expect($response->json('errors'))->toBeNull();
        expect($response->json('data.__type'))->toBeNull();
    }

    /**
     * Build scoped query field names.
     */
    private function buildScopedQueryFieldNames(bool $adminScope): array
    {
        $builder = new ScopedSchemaBuilder(
            app(ResourceNameCollectionFactoryInterface::class),
            app(ResourceMetadataCollectionFactoryInterface::class),
            app(TypesFactoryInterface::class),
            app(TypesContainerInterface::class),
            app(FieldsBuilderEnumInterface::class),
            $adminScope,
        );

        return array_keys($builder->getSchema()->getQueryType()->getFields());
    }
}
