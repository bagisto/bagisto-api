<?php

namespace Webkul\BagistoApi\Tests\Unit\Exception;

use ApiPlatform\Metadata\Exception\HttpExceptionInterface;
use ApiPlatform\Metadata\Exception\ProblemExceptionInterface;
use GraphQL\Error\ClientAware;
use Webkul\BagistoApi\Exception\OperationFailedException;
use Webkul\BagistoApi\Exception\SocialLoginException;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class ExceptionContractTest extends BagistoApiTest
{
    // ========================================================================
    // HTTP Contract
    // ========================================================================

    /**
     * Test every exception a client is answered with carries its own status and problem fields.
     * OperationFailedException means 500 and has none; SocialLoginException is caught and converted by its processor.
     */
    public function test_every_exception_answers_with_a_status_of_its_own(): void
    {
        $classes = $this->exceptionClasses();

        expect($classes)->not->toBe([]);

        foreach ($classes as $class) {
            if ($class === SocialLoginException::class) {
                continue;
            }

            expect(is_subclass_of($class, ClientAware::class))->toBeTrue($class.' is not client aware');

            if ($class === OperationFailedException::class) {
                continue;
            }

            expect(is_subclass_of($class, HttpExceptionInterface::class))->toBeTrue($class.' implements no HTTP exception interface');
            expect(is_subclass_of($class, ProblemExceptionInterface::class))->toBeTrue($class.' is no problem document');
        }
    }

    /**
     * Test the validation exception that implemented no HTTP interface is gone and nothing maps it to a status.
     */
    public function test_the_validation_exception_without_a_status_is_removed(): void
    {
        expect($this->exceptionClasses())->not->toContain('Webkul\\BagistoApi\\Exception\\ValidationException');

        foreach (['api-platform.php', 'api-platform-vendor.php'] as $config) {
            expect(str_contains((string) file_get_contents(dirname(__DIR__, 3).'/config/'.$config), 'ValidationException'))
                ->toBeFalse($config.' still maps the removed class');
        }
    }

    /**
     * The exception classes the package ships in its Exception namespace.
     *
     * @return array<int, class-string>
     */
    protected function exceptionClasses(): array
    {
        return array_map(
            fn (string $file) => 'Webkul\\BagistoApi\\Exception\\'.basename($file, '.php'),
            glob(dirname(__DIR__, 3).'/src/Exception/*.php') ?: [],
        );
    }
}
