<?php

namespace Webkul\BagistoApi\OpenApi;

class ApiSurfaces
{
    /**
     * The surfaces of the package itself, which no other package may register again.
     */
    protected const OWN_SURFACES = [
        'shop' => '/api/shop',
        'admin' => '/api/admin',
    ];

    /**
     * The surfaces other packages registered, by name, each with its path prefix, title and description.
     *
     * @var array<string, array{prefix: string, title: string, description: string}>
     */
    protected static array $registered = [];

    /**
     * Register the API surface of another package: its name, the prefix of its paths and the title of its document.
     */
    public static function register(string $name, string $prefix, string $title, string $description = ''): void
    {
        $prefix = '/'.trim($prefix, '/');

        if (
            isset(self::OWN_SURFACES[$name])
            || preg_match('/^[a-z][a-z0-9-]*$/', $name) !== 1
        ) {
            throw new \InvalidArgumentException(sprintf('"%s" cannot name an API surface: use lowercase letters, digits and hyphens, and neither "shop" nor "admin".', $name));
        }

        foreach (self::OWN_SURFACES as $ownPrefix) {
            if (static::covers($ownPrefix, $prefix)) {
                throw new \InvalidArgumentException(sprintf('The prefix "%s" belongs to the API and cannot be registered as a surface of its own.', $prefix));
            }
        }

        static::$registered[$name] = [
            'prefix' => $prefix,
            'title' => $title,
            'description' => $description,
        ];
    }

    /**
     * The surfaces other packages registered, by name.
     *
     * @return array<string, array{prefix: string, title: string, description: string}>
     */
    public static function registered(): array
    {
        return static::$registered;
    }

    /**
     * The registered surface of this name, or null when the name is the API's own or unknown.
     *
     * @return array{prefix: string, title: string, description: string}|null
     */
    public static function find(string $name): ?array
    {
        return static::$registered[$name] ?? null;
    }

    /**
     * The name of the registered surface a full path such as "/api/pos/orders" belongs to, or null.
     */
    public static function nameForPath(string $path): ?string
    {
        foreach (static::$registered as $name => $surface) {
            if (static::covers($surface['prefix'], $path)) {
                return $name;
            }
        }

        return null;
    }

    /**
     * Forget every surface other packages registered.
     */
    public static function flushRegistered(): void
    {
        static::$registered = [];
    }

    /**
     * Determine whether a path is the prefix itself or lies below it.
     */
    protected static function covers(string $prefix, string $path): bool
    {
        return $path === $prefix
            || str_starts_with($path, $prefix.'/');
    }
}
