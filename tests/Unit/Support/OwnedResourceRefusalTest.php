<?php

namespace Webkul\BagistoApi\Tests\Unit\Support;

use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class OwnedResourceRefusalTest extends BagistoApiTest
{
    // ========================================================================
    // Refusal By Owner Id
    // ========================================================================

    /**
     * Test a record another account owns is refused with 403 and the shared message.
     */
    public function test_a_record_of_another_account_is_forbidden(): void
    {
        $refusal = OwnedResourceRefusal::forOwner(7, 'Order not found', 3);

        expect($refusal)->toBeInstanceOf(AuthorizationException::class);
        expect($refusal->getStatusCode())->toBe(403);
        expect($refusal->getMessage())->toBe(__('bagistoapi::app.graphql.auth.resource-forbidden'));
    }

    /**
     * Test an owner id read from a database column as a string is compared by value.
     */
    public function test_a_numeric_string_owner_is_compared_by_value(): void
    {
        expect(OwnedResourceRefusal::ownerIsAnother('7', 3))->toBeTrue();
        expect(OwnedResourceRefusal::ownerIsAnother('3', 3))->toBeFalse();
    }

    /**
     * Test a record that does not exist, or has no owner, is refused with 404 and the caller's message.
     */
    public function test_a_missing_or_ownerless_record_is_not_found(): void
    {
        foreach ([null, '', 'guest'] as $ownerId) {
            $refusal = OwnedResourceRefusal::forOwner($ownerId, 'Order not found', 3);

            expect($refusal)->toBeInstanceOf(ResourceNotFoundException::class);
            expect($refusal->getStatusCode())->toBe(404);
            expect($refusal->getMessage())->toBe('Order not found');
        }
    }

    /**
     * Test a guest is never told that a record belongs to an account.
     */
    public function test_a_guest_is_never_told_a_record_exists(): void
    {
        expect(OwnedResourceRefusal::forOwner(7, 'Order not found', null))
            ->toBeInstanceOf(ResourceNotFoundException::class);

        expect(OwnedResourceRefusal::ownerIsAnother(7, null))->toBeFalse();
    }

    /**
     * Test the caller's own record, missed by a narrower query, stays a 404.
     */
    public function test_the_callers_own_record_is_not_found(): void
    {
        expect(OwnedResourceRefusal::forOwner(3, 'Order not found', 3))
            ->toBeInstanceOf(ResourceNotFoundException::class);
    }
}
