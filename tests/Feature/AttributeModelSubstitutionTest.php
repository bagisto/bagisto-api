<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Webkul\Attribute\Contracts\Attribute as AttributeContract;
use Webkul\Attribute\Models\Attribute;
use Webkul\Attribute\Models\AttributeProxy;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\BagistoApi\Models\CoreAttribute;
use Webkul\BagistoApi\Providers\BagistoApiServiceProvider;
use Webkul\BagistoApi\Tests\BagistoApiTest;
use Webkul\BagistoApi\Tests\Fixtures\Models\TenantAttribute;

class AttributeModelSubstitutionTest extends BagistoApiTest
{
    /**
     * Put the attribute model the application booted with back.
     */
    protected function tearDown(): void
    {
        $this->app->make('concord')->registerModel(AttributeContract::class, CoreAttribute::class, false);

        parent::tearDown();
    }

    // ========================================================================
    // Default Binding
    // ========================================================================

    /**
     * Test the API attribute model stands in for core's when no package substituted one.
     */
    public function test_the_api_model_replaces_cores_own_model(): void
    {
        expect(AttributeProxy::modelClass())->toBe(CoreAttribute::class);

        $this->app->make('concord')->registerModel(AttributeContract::class, Attribute::class, false);

        $this->registerModelSubstitutions();

        expect(AttributeProxy::modelClass())->toBe(CoreAttribute::class);
    }

    // ========================================================================
    // Substituted Model
    // ========================================================================

    /**
     * Test a model another package registered through Concord is kept, in the proxy and the repository.
     */
    public function test_a_model_another_package_substituted_is_kept(): void
    {
        $this->app->make('concord')->registerModel(AttributeContract::class, TenantAttribute::class, false);

        $this->registerModelSubstitutions();

        expect(AttributeProxy::modelClass())->toBe(TenantAttribute::class);
        expect($this->app->make(AttributeContract::class))->toBeInstanceOf(TenantAttribute::class);
        expect($this->app->make(AttributeRepository::class)->getModel())->toBeInstanceOf(TenantAttribute::class);
    }

    /**
     * Run the substitution the service provider runs once the application has booted.
     */
    protected function registerModelSubstitutions(): void
    {
        $provider = $this->app->getProvider(BagistoApiServiceProvider::class);

        (fn () => $this->registerModelSubstitutions())->call($provider);
    }
}
