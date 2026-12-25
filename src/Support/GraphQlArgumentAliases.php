<?php

namespace Webkul\BagistoApi\Support;

use Illuminate\Support\Str;

class GraphQlArgumentAliases
{
    /**
     * The shape of a snake_case argument name: lowercase words joined by single underscores.
     */
    protected const SNAKE_CASE = '/^[a-z][a-z0-9]*(?:_[a-z0-9]+)+$/';

    /**
     * Declare a camelCase argument beside every snake_case one, and mark the snake_case spelling deprecated.
     *
     * @param  array<string, array<string, mixed>>  $args
     * @return array<string, array<string, mixed>>
     */
    public static function declare(array $args): array
    {
        $declared = [];

        foreach ($args as $name => $definition) {
            $alias = self::aliasOf((string) $name);

            if (
                $alias === null
                || array_key_exists($alias, $args)
            ) {
                $declared[$name] = $definition;

                continue;
            }

            $declared[$alias] = $definition;

            $declared[$name] = [
                ...$definition,
                'description' => self::deprecation($definition['description'] ?? null, $alias),
            ];
        }

        return $declared;
    }

    /**
     * Move every camelCase value to the snake_case argument the state classes read, when that one was not sent.
     * Only a pair made by declare() is treated as one argument; it is known by the notice in the description.
     *
     * @param  array<string, mixed>  $declared
     * @param  array<string, mixed>  $given
     * @return array<string, mixed>
     */
    public static function normalize(array $declared, array $given): array
    {
        foreach ($declared as $name => $definition) {
            $alias = self::aliasOf((string) $name);

            if (
                $alias === null
                || ! array_key_exists($alias, $given)
                || ! str_contains((string) ($definition['description'] ?? ''), self::notice($alias))
            ) {
                continue;
            }

            if (! array_key_exists($name, $given)) {
                $given[$name] = $given[$alias];
            }

            unset($given[$alias]);
        }

        return $given;
    }

    /**
     * The camelCase spelling of a snake_case argument, or null for any other name, `_id` included.
     */
    public static function aliasOf(string $name): ?string
    {
        return preg_match(self::SNAKE_CASE, $name) ? Str::camel($name) : null;
    }

    /**
     * The description of a deprecated snake_case argument, naming the spelling that replaces it.
     */
    protected static function deprecation(?string $description, string $alias): string
    {
        return $description ? rtrim($description).' '.self::notice($alias) : self::notice($alias);
    }

    /**
     * The notice that marks a snake_case argument as the deprecated spelling of a camelCase one.
     */
    protected static function notice(string $alias): string
    {
        return 'Deprecated: use `'.$alias.'`. The snake_case spelling is removed in v3.1.';
    }
}
