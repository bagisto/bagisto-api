<?php

namespace Webkul\BagistoApi\Tests\Unit\OpenApi;

use ApiPlatform\OpenApi\Model\SecurityScheme;
use InvalidArgumentException;
use Webkul\BagistoApi\OpenApi\OperationAccess;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class OperationAccessTest extends BagistoApiTest
{
    // ========================================================================
    // The API's Own Paths
    // ========================================================================

    /**
     * Test the API's own storefront paths keep their access without a registration.
     */
    public function test_own_paths_keep_their_access(): void
    {
        expect(OperationAccess::shop('/products', 'GET'))->toBe(OperationAccess::PUBLIC);
        expect(OperationAccess::shop('/customer-orders/{id}', 'GET'))->toBe(OperationAccess::CUSTOMER);
        expect(OperationAccess::shop('/cart/items', 'POST'))->toBe(OperationAccess::CART);
        expect(OperationAccess::shop('/reviews', 'POST'))->toBe(OperationAccess::OPTIONAL_CUSTOMER);
        expect(OperationAccess::shop('/eu-withdrawals/guest', 'POST'))->toBe(OperationAccess::PUBLIC);
    }

    /**
     * Test the storefront document holds only the API's schemes without a registration.
     */
    public function test_own_schemes_are_the_only_ones_by_default(): void
    {
        expect(array_keys(OperationAccess::securitySchemes('shop')))->toBe(['storefrontKey', 'customerToken', 'guestCartToken']);
    }

    // ========================================================================
    // Registered Paths
    // ========================================================================

    /**
     * Test a package path, and every path below it, is documented with the registered access.
     */
    public function test_a_registered_path_covers_the_paths_below_it(): void
    {
        OperationAccess::registerShopPaths(OperationAccess::CUSTOMER, ['/seller', 'loyalty/points/']);

        expect(OperationAccess::shop('/seller', 'GET'))->toBe(OperationAccess::CUSTOMER);
        expect(OperationAccess::shop('/seller/products/{id}', 'PUT'))->toBe(OperationAccess::CUSTOMER);
        expect(OperationAccess::shop('/loyalty/points', 'GET'))->toBe(OperationAccess::CUSTOMER);
        expect(OperationAccess::shop('/sellers', 'GET'))->toBe(OperationAccess::PUBLIC);

        expect(OperationAccess::security('shop', OperationAccess::shop('/seller', 'GET')))
            ->toBe([['storefrontKey' => [], 'customerToken' => []]]);
    }

    /**
     * Test the nearest registered path decides, so a public path can sit below a protected one.
     */
    public function test_the_nearest_registered_path_wins(): void
    {
        OperationAccess::registerShopPaths(OperationAccess::CUSTOMER, ['/seller']);
        OperationAccess::registerShopPaths(OperationAccess::PUBLIC, ['/seller/profiles']);

        expect(OperationAccess::shop('/seller/profiles/{id}', 'GET'))->toBe(OperationAccess::PUBLIC);
        expect(OperationAccess::shop('/seller/orders', 'GET'))->toBe(OperationAccess::CUSTOMER);
    }

    /**
     * Test a registered operation wins over the registered path it sits below.
     */
    public function test_a_registered_operation_wins_over_its_path(): void
    {
        OperationAccess::registerShopPaths(OperationAccess::PUBLIC, ['/seller/reviews']);
        OperationAccess::registerShopOperations(OperationAccess::CUSTOMER, ['post /seller/reviews']);

        expect(OperationAccess::shop('/seller/reviews', 'POST'))->toBe(OperationAccess::CUSTOMER);
        expect(OperationAccess::shop('/seller/reviews', 'GET'))->toBe(OperationAccess::PUBLIC);
    }

    // ========================================================================
    // Package Access Levels
    // ========================================================================

    /**
     * Test a package documents its own token with an access level and a scheme of its own.
     */
    public function test_a_package_defines_its_own_access_level(): void
    {
        $scheme = new SecurityScheme(type: 'http', description: 'A till agent token.', scheme: 'bearer');

        OperationAccess::defineShopAccess('pos_agent', [['storefrontKey' => [], 'posAgentToken' => []]], ['posAgentToken' => $scheme]);

        OperationAccess::registerShopPaths('pos_agent', ['/pos']);

        expect(OperationAccess::shop('/pos/orders', 'GET'))->toBe('pos_agent');

        expect(OperationAccess::security('shop', 'pos_agent'))->toBe([['storefrontKey' => [], 'posAgentToken' => []]]);

        expect(OperationAccess::securitySchemes('shop'))
            ->toHaveKeys(['storefrontKey', 'customerToken', 'guestCartToken', 'posAgentToken']);

        expect(OperationAccess::securitySchemes('shop')['posAgentToken'])->toBe($scheme);

        expect(OperationAccess::securitySchemes('admin'))->not->toHaveKey('posAgentToken');
    }

    /**
     * Test a package cannot replace a scheme or an access level of the API.
     */
    public function test_a_package_cannot_replace_what_the_api_defines(): void
    {
        $own = OperationAccess::securitySchemes('shop')['customerToken'];

        OperationAccess::defineShopAccess('seller', [['storefrontKey' => [], 'customerToken' => []]], [
            'customerToken' => new SecurityScheme(type: 'http', description: 'Replaced.', scheme: 'bearer'),
        ]);

        expect(OperationAccess::securitySchemes('shop')['customerToken']->getDescription())->toBe($own->getDescription());

        expect(fn () => OperationAccess::defineShopAccess(OperationAccess::CUSTOMER, []))
            ->toThrow(InvalidArgumentException::class);
    }

    /**
     * Test a path cannot be registered with an access level nobody defined.
     */
    public function test_an_undefined_access_level_is_refused(): void
    {
        expect(fn () => OperationAccess::registerShopPaths('pos_agent', ['/pos']))
            ->toThrow(InvalidArgumentException::class);

        expect(fn () => OperationAccess::registerShopOperations(OperationAccess::ADMIN_TOKEN, ['GET /pos']))
            ->toThrow(InvalidArgumentException::class);
    }

    /**
     * Start every test from the API's own access map.
     */
    protected function setUp(): void
    {
        parent::setUp();

        OperationAccess::flushRegistered();
    }

    /**
     * Leave no registration behind for the tests that export the documents.
     */
    protected function tearDown(): void
    {
        OperationAccess::flushRegistered();

        parent::tearDown();
    }
}
