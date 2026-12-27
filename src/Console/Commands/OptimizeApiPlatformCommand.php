<?php

namespace Webkul\BagistoApi\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\ServiceProvider;

class OptimizeApiPlatformCommand extends Command
{
    /**
     * The caches `php artisan optimize` builds, as the command and what it caches.
     */
    private const LARAVEL_CACHES = [
        'config:cache' => 'configuration',
        'event:cache' => 'event',
        'route:cache' => 'route',
        'view:cache' => 'view',
    ];

    /**
     * The signature.
     */
    protected $signature = 'bagisto-api-platform:optimize';

    /**
     * The description.
     */
    protected $description = 'Full deploy optimization for the API: clears stale caches, then rebuilds the config + route caches and pre-warms the API Platform metadata cache. Run this after every deploy, package update, or endpoint change so no request pays the per-request route rebuild or the cold-start metadata build.';

    /**
     * Handle the request.
     */
    public function handle(): int
    {
        $this->components->info('Optimizing the Bagisto API (full optimize + metadata caches)...');

        $this->call('optimize:clear');
        $this->call('bagisto-api-platform:clear-cache');

        $failed = $this->buildCaches();

        if (! $this->routesAreCached()) {
            $this->components->error('The route cache was not built. Without it, API Platform re-registers every route on every request (~0.8s slower per call). Check for a route that cannot be serialized (a closure or a duplicate route name), then re-run this command before deploying.');

            return self::FAILURE;
        }

        $this->call('bagisto-api-platform:warm-cache');

        if ($failed === []) {
            $this->components->info('Bagisto API optimized. Config, events, routes and views are cached and the metadata cache is warm.');
        } else {
            $this->components->warn(sprintf(
                'Bagisto API optimized without the %s cache. The route cache is built and the metadata cache is warm, which is what the API needs; the reason for each cache that was skipped is given above.',
                implode(', ', array_keys($failed)),
            ));
        }

        if (config('app.debug')) {
            $this->newLine();
            $this->components->warn('APP_DEBUG is currently true. For faster responses set APP_DEBUG=false in your .env (debug mode adds error-collector overhead to every request), then re-run this command.');
        }

        return self::SUCCESS;
    }

    /**
     * Build each cache `php artisan optimize` builds on its own, so one that cannot be built does not stop the rest.
     *
     * @return array<string, string> The caches that were not built, as the cache and the reason.
     */
    protected function buildCaches(): array
    {
        $failed = [];

        foreach ($this->cacheCommands() as $command => $cache) {
            try {
                $reason = $this->call($command) === self::SUCCESS ? null : "`php artisan {$command}` did not finish.";
            } catch (\Throwable $exception) {
                $reason = $exception->getMessage();
            }

            if ($reason === null) {
                continue;
            }

            $failed[$cache] = $reason;

            $this->components->error("The {$cache} cache cannot be built: {$reason} The remaining caches are still built. Run `php artisan {$command}` to see the full error.");
        }

        return $failed;
    }

    /**
     * The cache commands of the framework, then those other packages registered for `php artisan optimize`.
     *
     * @return array<string, string>
     */
    protected function cacheCommands(): array
    {
        return self::LARAVEL_CACHES + array_flip(ServiceProvider::$optimizeCommands);
    }

    /**
     * Determine whether the route cache file exists.
     */
    protected function routesAreCached(): bool
    {
        return file_exists($this->laravel->getCachedRoutesPath());
    }
}
