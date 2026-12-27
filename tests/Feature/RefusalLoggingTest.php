<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Tests\AdminApiTestCase;

class RefusalLoggingTest extends AdminApiTestCase
{
    // ========================================================================
    // Refusals Answered to the Client
    // ========================================================================

    /**
     * Test a 401, 403, 404 and 422 answered over REST writes no error to the log.
     */
    public function test_an_expected_refusal_is_not_logged_as_an_error(): void
    {
        $this->seedRequiredData();

        $limitedAdmin = $this->createAdminWithRolePermissions(['dashboard']);

        Log::spy();

        $this->getJson('/api/shop/wishlists', $this->storefrontHeaders())->assertStatus(401);

        $this->adminGet($limitedAdmin, '/api/admin/catalog/attributes')->assertStatus(403);

        $this->getJson('/api/shop/products/99999999', $this->storefrontHeaders())->assertStatus(404);

        $this->postJson('/api/shop/contact-us', [], $this->storefrontHeaders())->assertStatus(422);

        Log::shouldNotHaveReceived('error');
    }

    /**
     * Test the handler reports none of the refusal exceptions and still reports a failure of the server.
     */
    public function test_only_a_server_failure_is_reported(): void
    {
        $handler = $this->app->make(ExceptionHandler::class);

        foreach ([
            new AuthenticationException('Refused.'),
            new AuthorizationException('Refused.'),
            new ResourceNotFoundException('Refused.'),
            new InvalidInputException('Refused.', 422),
            new InvalidInputException('Refused.', 409),
        ] as $refusal) {
            expect($handler->shouldReport($refusal))->toBeFalse($refusal::class);
        }

        expect($handler->shouldReport(new InvalidInputException('Failed.', 500)))->toBeTrue();
        expect($handler->shouldReport(new \RuntimeException('Failed.')))->toBeTrue();
    }
}
