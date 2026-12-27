<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Webkul\BagistoApi\Console\Commands\OptimizeApiPlatformCommand;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class OptimizeCommandTest extends BagistoApiTest
{
    /**
     * The message Laravel refuses a configuration with that holds a closure.
     */
    private const UNSERIALIZABLE = 'Your configuration files could not be serialized because the value at "saas.resolver" is non-serializable.';

    // ========================================================================
    // Configuration That Cannot Be Cached
    // ========================================================================

    /**
     * Test a configuration that cannot be cached is reported by name and the other caches are still built.
     */
    public function test_a_configuration_that_cannot_be_cached_is_reported_and_the_rest_is_built(): void
    {
        [$status, $output, $called] = $this->optimize(failing: ['config:cache', 'optimize']);

        expect($status)->toBe(0);
        expect($output)->toContain('The configuration cache cannot be built')
            ->toContain('saas.resolver')
            ->toContain('optimized without the configuration cache');
        expect($called)->toContain('route:cache', 'event:cache', 'view:cache', 'bagisto-api-platform:warm-cache');
    }

    /**
     * Test every cache is built and nothing is reported when the configuration can be cached.
     */
    public function test_every_cache_is_built_when_nothing_fails(): void
    {
        [$status, $output, $called] = $this->optimize();

        expect($status)->toBe(0);
        expect($output)->toContain('Bagisto API optimized.')->not->toContain('cannot be built');
        expect($called)->toContain('config:cache', 'route:cache', 'bagisto-api-platform:warm-cache');
    }

    // ========================================================================
    // Route Cache
    // ========================================================================

    /**
     * Test the command still fails when the route cache is missing, and does not warm the metadata.
     */
    public function test_a_missing_route_cache_still_fails(): void
    {
        [$status, $output, $called] = $this->optimize(failing: ['route:cache'], routesCached: false);

        expect($status)->toBe(1);
        expect($output)->toContain('The route cache was not built.');
        expect($called)->not->toContain('bagisto-api-platform:warm-cache');
    }

    /**
     * Run the command with its sub-commands recorded and the named ones throwing, without touching a real cache.
     *
     * @return array{0: int, 1: string, 2: array<int, string>}
     */
    protected function optimize(array $failing = [], bool $routesCached = true): array
    {
        $command = new class($failing, $routesCached, self::UNSERIALIZABLE) extends OptimizeApiPlatformCommand
        {
            /**
             * The sub-commands the run called, in order.
             *
             * @var array<int, string>
             */
            public array $called = [];

            /**
             * Create the command with the sub-commands that fail and the state of the route cache.
             */
            public function __construct(private array $failing, private bool $routesCached, private string $failure)
            {
                parent::__construct();
            }

            /**
             * Record the sub-command and throw when it is one that fails.
             */
            public function call($command, array $arguments = [])
            {
                $this->called[] = $command;

                if (in_array($command, $this->failing, true)) {
                    throw new \LogicException($this->failure);
                }

                return self::SUCCESS;
            }

            /**
             * Report the route cache as the test configured it.
             */
            protected function routesAreCached(): bool
            {
                return $this->routesCached;
            }
        };

        $command->setLaravel($this->app);

        $output = new BufferedOutput;

        $status = $command->run(new ArrayInput([]), $output);

        return [$status, preg_replace('/\s+/', ' ', $output->fetch()), $command->called];
    }
}
