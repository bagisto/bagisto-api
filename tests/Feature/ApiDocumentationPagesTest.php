<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Illuminate\Support\Facades\View;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class ApiDocumentationPagesTest extends BagistoApiTest
{
    /**
     * The pages the package serves to a browser below /api.
     */
    private const PAGES = ['/api', '/api/shop', '/api/admin', '/api/graphiql', '/api/admin/graphiql'];

    // ========================================================================
    // Views and Theme
    // ========================================================================

    /**
     * Test the documentation pages render the package's own views only, none of the admin or storefront theme.
     */
    public function test_the_documentation_pages_render_no_admin_or_storefront_view(): void
    {
        $rendered = [];

        View::composer('*', function ($view) use (&$rendered) {
            $rendered[] = $view->getName();
        });

        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }

        $themed = array_values(array_filter(
            array_unique($rendered),
            fn (string $name) => preg_match('/^(admin|shop)::/', $name) === 1,
        ));

        expect($themed)->toBe([]);

        expect(array_values(array_unique($rendered)))->each->toStartWith('webkul::api-platform.');
    }
}
