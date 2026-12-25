<?php

namespace Webkul\BagistoApi\Tests\Unit\Exception;

use Symfony\Component\HttpFoundation\Response;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class InvalidInputExceptionTest extends BagistoApiTest
{
    // ========================================================================
    // Problem Title
    // ========================================================================

    /**
     * Test the default status is 400 and its title is Bad Request.
     */
    public function test_the_default_status_is_a_bad_request(): void
    {
        $exception = new InvalidInputException('Refused.');

        expect($exception->getStatusCode())->toBe(400);
        expect($exception->getType())->toBe('/errors/400');
        expect($exception->getTitle())->toBe('Bad Request');
    }

    /**
     * Test the title is the reason phrase of the status the exception was given.
     */
    public function test_the_title_follows_the_status(): void
    {
        foreach ([409, 422, 429] as $status) {
            $exception = new InvalidInputException('Refused.', $status);

            expect($exception->getStatus())->toBe($status);
            expect($exception->getType())->toBe('/errors/'.$status);
            expect($exception->getTitle())->toBe(Response::$statusTexts[$status]);
            expect($exception->getTitle())->not->toBe('Bad Request');
        }
    }

    /**
     * Test a status without a reason phrase keeps the Bad Request title.
     */
    public function test_an_unknown_status_keeps_the_bad_request_title(): void
    {
        expect((new InvalidInputException('Refused.', 499))->getTitle())->toBe('Bad Request');
    }
}
