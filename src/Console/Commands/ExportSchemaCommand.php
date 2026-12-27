<?php

declare(strict_types=1);

namespace Webkul\BagistoApi\Console\Commands;

use ApiPlatform\GraphQl\Type\FieldsBuilderEnumInterface;
use ApiPlatform\GraphQl\Type\TypesContainerInterface;
use ApiPlatform\GraphQl\Type\TypesFactoryInterface;
use ApiPlatform\Metadata\CollectionOperationInterface;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\Resource\Factory\ResourceNameCollectionFactoryInterface;
use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use GraphQL\Type\Definition\InputObjectType;
use GraphQL\Type\Definition\WrappingType;
use GraphQL\Type\Schema;
use GraphQL\Utils\SchemaPrinter;
use Illuminate\Console\Command;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Serializer\Serializer;
use Webkul\BagistoApi\GraphQl\QueryScopedSchemaBuilder;
use Webkul\BagistoApi\GraphQl\ScopedSchemaBuilder;
use Webkul\BagistoApi\OpenApi\ApiSurfaces;

class ExportSchemaCommand extends Command
{
    /**
     * Singletons rebuilt between the two surfaces so neither carries the other's resources.
     * `TypesContainerInterface` is deliberately not among them, because both schemas share it.
     */
    private const DEPS = [
        ResourceNameCollectionFactoryInterface::class,
        ResourceMetadataCollectionFactoryInterface::class,
        TypesFactoryInterface::class,
        FieldsBuilderEnumInterface::class,
    ];

    /**
     * The surfaces of the package itself, each with the prefix of its paths and the title of its document.
     */
    private const SURFACES = [
        'shop' => [
            'prefix' => '/api/shop',
            'title' => 'Bagisto Shop API',
        ],

        'admin' => [
            'prefix' => '/api/admin',
            'title' => 'Bagisto Admin API',
        ],
    ];

    /**
     * The default host constant.
     */
    private const DEFAULT_HOST = 'http://localhost:8000';

    /**
     * The storefront key placeholder constant.
     */
    private const STOREFRONT_KEY_PLACEHOLDER = '{{storefrontKey}}';

    /**
     * The storefront key prefix constant.
     */
    private const STOREFRONT_KEY_PREFIX = 'pk_storefront_';

    /**
     * The signature.
     */
    protected $signature = 'bagisto-api-platform:export-schema
        {--path= : Output directory (default: the package schema/generated folder)}
        {--transport=all : Which schemas to export — all, rest, or graphql}';

    /**
     * The description.
     */
    protected $description = 'Export the shop and admin API schemas — OpenAPI JSON (REST) and SDL (GraphQL) — split per surface, for Postman, tooling, and codegen. A surface another package registered is exported as OpenAPI JSON too.';

    /**
     * Handle the request.
     */
    public function handle(): int
    {
        $path = rtrim($this->option('path') ?: dirname(__DIR__, 3).'/schema/generated', '/');

        $transport = $this->option('transport');

        File::ensureDirectoryExists($path);

        try {
            if (in_array($transport, ['all', 'rest'], true)) {
                $this->exportRest($path);
            }

            if (in_array($transport, ['all', 'graphql'], true)) {
                $this->exportGraphQl($path);
            }
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * Export the OpenAPI document of the storefront, the admin API and every surface another package registered.
     */
    private function exportRest(string $path): void
    {
        $factory = $this->laravel->make(OpenApiFactoryInterface::class);

        $normalizer = $this->laravel->make(Serializer::class);

        foreach (self::SURFACES + ApiSurfaces::registered() as $surface => $definition) {
            $spec = $normalizer->normalize(
                $factory([
                    'endpoint' => $surface,
                    'spec_version' => '3',
                ]),
                'json',
                ['spec_version' => '3'],
            );

            $spec = json_decode(json_encode($spec, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), true);

            $spec = $this->harden($spec, $definition['prefix'], $definition['title']);

            $this->guard($spec, $surface);

            $file = "{$path}/openapi-{$surface}.json";

            File::put($file, json_encode($spec, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            $this->info(sprintf(
                'Wrote %s (%d paths, %d schemas, %d tags)',
                $file,
                count($spec['paths'] ?? []),
                count($spec['components']['schemas'] ?? []),
                count($spec['tags'] ?? []),
            ));
        }
    }

    /**
     * Apply the export-only adjustments the live docs pages do not need.
     *
     * @param  array<string, mixed>  $spec
     * @return array<string, mixed>
     */
    private function harden(array $spec, string $prefix, string $title): array
    {
        $spec['info']['title'] = $title;

        $spec['servers'] = [[
            'url' => '{url}'.$prefix,
            'description' => $title,

            'variables' => [
                'url' => [
                    'default' => self::DEFAULT_HOST,
                    'description' => 'Base URL of your Bagisto installation.',
                ],
            ],
        ]];

        return $this->scrubStorefrontKey($spec, (string) config('storefront.playground_key'));
    }

    /**
     * Scrub storefront key.
     */
    private function scrubStorefrontKey(mixed $node, string $configuredKey): mixed
    {
        if (is_array($node)) {
            foreach ($node as $key => $value) {
                $node[$key] = $this->scrubStorefrontKey($value, $configuredKey);
            }

            return $node;
        }

        if (! is_string($node)) {
            return $node;
        }

        if (str_starts_with($node, self::STOREFRONT_KEY_PREFIX)) {
            return self::STOREFRONT_KEY_PLACEHOLDER;
        }

        if (
            $configuredKey !== ''
            && str_contains($node, $configuredKey)
        ) {
            return self::STOREFRONT_KEY_PLACEHOLDER;
        }

        return $node;
    }

    /**
     * Refuse to write a spec that leaks another surface, carries a credential, or references
     * a schema it does not define.
     *
     * @param  array<string, mixed>  $spec
     */
    private function guard(array $spec, string $surface): void
    {
        $schemas = $spec['components']['schemas'] ?? [];

        $reachable = $this->reachableSchemas($spec['paths'] ?? [], $schemas);

        if ($missing = array_diff($reachable, array_keys($schemas))) {
            throw new RuntimeException(sprintf(
                'openapi-%s: %d unresolved schema reference(s): %s',
                $surface,
                count($missing),
                implode(', ', array_slice($missing, 0, 5)),
            ));
        }

        if ($orphans = array_diff(array_keys($schemas), $reachable)) {
            throw new RuntimeException(sprintf(
                'openapi-%s: %d schema(s) not reachable from any path — the surface filter leaked: %s',
                $surface,
                count($orphans),
                implode(', ', array_slice($orphans, 0, 5)),
            ));
        }

        if ($surface === 'shop') {
            $foreign = array_filter(
                array_merge(array_keys($schemas), array_column($spec['tags'] ?? [], 'name')),
                fn ($name) => str_starts_with((string) $name, 'Admin'),
            );

            if ($foreign) {
                throw new RuntimeException(sprintf(
                    'openapi-shop: %d admin definition(s) leaked into the storefront spec: %s',
                    count($foreign),
                    implode(', ', array_slice(array_values($foreign), 0, 5)),
                ));
            }
        }

        if (str_contains(json_encode($spec) ?: '', self::STOREFRONT_KEY_PREFIX)) {
            throw new RuntimeException("openapi-{$surface}: a storefront key survived scrubbing — refusing to write a credential to disk.");
        }
    }

    /**
     * Transitive closure of schema names referenced from the paths.
     *
     * @param  array<string, mixed>  $paths
     * @param  array<string, mixed>  $schemas
     * @return list<string>
     */
    private function reachableSchemas(array $paths, array $schemas): array
    {
        $pending = $this->collectRefs($paths);
        $seen = [];

        while ($pending) {
            $name = array_pop($pending);

            if (isset($seen[$name])) {
                continue;
            }

            $seen[$name] = true;

            if (isset($schemas[$name])) {
                $pending = array_merge($pending, $this->collectRefs($schemas[$name]));
            }
        }

        return array_keys($seen);
    }

    /**
     * Collect the names of the component schemas a node references.
     *
     * @return list<string>
     */
    private function collectRefs(mixed $node, array &$found = []): array
    {
        if (! is_array($node)) {
            return array_keys($found);
        }

        foreach ($node as $key => $value) {
            if (
                $key === '$ref'
                && is_string($value)
                && str_starts_with($value, '#/components/schemas/')
            ) {
                $found[substr($value, strlen('#/components/schemas/'))] = true;

                continue;
            }

            $this->collectRefs($value, $found);
        }

        return array_keys($found);
    }

    /**
     * Export the GraphQL schema and operation map of each surface, printing fields in a stable order.
     */
    private function exportGraphQl(string $path): void
    {
        foreach ([
            'shop' => false,
            'admin' => true,
        ] as $surface => $adminScope) {
            $file = "{$path}/{$surface}.graphql";

            $schema = $this->buildGraphQlSchema($adminScope);

            File::put($file, SchemaPrinter::doPrint($schema, [
                'sortFields' => true,
                'sortInputFields' => true,
            ]));

            $this->info("Wrote {$file}");

            $operations = $this->graphQlOperationMap($adminScope, $schema);

            $mapFile = "{$path}/graphql-operations-{$surface}.json";

            File::put($mapFile, json_encode($operations, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            $this->info(sprintf('Wrote %s (%d operations)', $mapFile, count($operations)));
        }
    }

    /**
     * Map every root GraphQL field to the REST tag of the resource behind it.
     *
     * @return array<string, array{kind: string, tag: string, resource: string}>
     */
    private function graphQlOperationMap(bool $adminScope, Schema $schema): array
    {
        $names = $this->laravel->make(ResourceNameCollectionFactoryInterface::class);
        $metadataFactory = $this->laravel->make(ResourceMetadataCollectionFactoryInterface::class);
        $fieldsBuilder = $this->laravel->make(FieldsBuilderEnumInterface::class);

        $map = [];

        foreach ($names->create() as $resourceClass) {
            if (
                str_starts_with($resourceClass, 'ApiPlatform\\')
                || str_contains($resourceClass, '\\Admin\\') !== $adminScope
            ) {
                continue;
            }

            $map = array_merge($map, $this->resourceOperationMap($metadataFactory, $fieldsBuilder, $resourceClass, $schema));
        }

        ksort($map);

        return $map;
    }

    /**
     * Root GraphQL fields of one resource, keyed by field name.
     *
     * @return array<string, array{kind: string, tag: string, resource: string}>
     */
    private function resourceOperationMap(
        ResourceMetadataCollectionFactoryInterface $metadataFactory,
        FieldsBuilderEnumInterface $fieldsBuilder,
        string $resourceClass,
        Schema $schema
    ): array {
        try {
            $collection = $metadataFactory->create($resourceClass);
        } catch (\Throwable) {
            return [];
        }

        $tag = $this->resourceTag($metadataFactory, $collection);
        $map = [];

        foreach ($collection as $resourceMetadata) {
            foreach ($resourceMetadata->getGraphQlOperations() ?? [] as $operation) {
                $kind = match (true) {
                    $operation instanceof Mutation => 'mutation',
                    $operation instanceof Query => 'query',
                    default => null,
                };

                if ($kind === null) {
                    continue;
                }

                foreach ($this->operationFieldNames($fieldsBuilder, $resourceClass, $operation) as $field) {
                    $map[$field] = array_filter([
                        'kind' => $kind,
                        'tag' => $tag,
                        'resource' => $resourceClass,
                        'example' => $kind === 'mutation'
                            ? $this->resourceRequestExample($collection, $operation, $this->graphQlInputFields($schema, $field))
                            : null,
                    ], fn ($value) => $value !== null);
                }
            }
        }

        return $map;
    }

    /**
     * Root field names one operation adds to the schema, excluding the relay node field.
     *
     * @return list<string>
     */
    private function operationFieldNames(FieldsBuilderEnumInterface $fieldsBuilder, string $resourceClass, object $operation): array
    {
        try {
            $fields = $this->operationFields($fieldsBuilder, $resourceClass, $operation);
        } catch (\Throwable) {
            return [];
        }

        return array_values(array_filter(
            array_map('strval', array_keys($fields)),
            fn (string $field) => $field !== 'node'
        ));
    }

    /**
     * The GraphQL fields one query or mutation operation adds to the schema.
     *
     * @return array<string, mixed>
     */
    private function operationFields(FieldsBuilderEnumInterface $fieldsBuilder, string $resourceClass, object $operation): array
    {
        if ($operation instanceof Mutation) {
            return $fieldsBuilder->getMutationFields($resourceClass, $operation);
        }

        $configuration = $operation->getArgs() !== null ? ['args' => $operation->getArgs()] : [];

        return $operation instanceof CollectionOperationInterface
            ? $fieldsBuilder->getCollectionQueryFields($resourceClass, $operation, $configuration)
            : $fieldsBuilder->getItemQueryFields($resourceClass, $operation, $configuration);
    }

    /**
     * The REST request-body example whose keys best cover the mutation's input fields.
     *
     * @param  list<string>  $fields
     * @return array<string, mixed>|null
     */
    private function resourceRequestExample(iterable $collection, Mutation $mutation, array $fields): ?array
    {
        if ($fields === []) {
            return null;
        }

        $preferred = $this->preferredHttpMethod((string) $mutation->getName());

        $best = null;
        $bestScore = 0;

        foreach ($collection as $resourceMetadata) {
            foreach ($resourceMetadata->getOperations() ?? [] as $operation) {
                $example = $this->operationRequestExample($operation);

                if ($example === null) {
                    continue;
                }

                $score = count(array_intersect(array_map(fn ($key) => $this->snake((string) $key), array_keys($example)), $fields));

                if (
                    $score > 0
                    && method_exists($operation, 'getMethod')
                    && $operation->getMethod() === $preferred
                ) {
                    $score += 1000;
                }

                if ($score > $bestScore) {
                    $best = $example;
                    $bestScore = $score;
                }
            }
        }

        return $best;
    }

    /**
     * Snake_case names of the fields the GraphQL schema exposes on a mutation's input.
     *
     * @return list<string>
     */
    private function graphQlInputFields(Schema $schema, string $field): array
    {
        $mutationType = $schema->getMutationType();

        if (
            $mutationType === null
            || ! $mutationType->hasField($field)
        ) {
            return [];
        }

        $type = $mutationType->getField($field)->getArg('input')?->getType();

        if ($type instanceof WrappingType) {
            $type = $type->getInnermostType();
        }

        if (! $type instanceof InputObjectType) {
            return [];
        }

        $fields = array_map(fn (string $name) => $this->snake($name), array_keys($type->getFields()));

        return array_values(array_diff($fields, ['client_mutation_id', 'id', '_id']));
    }

    /**
     * The REST method a mutation of this name most likely mirrors.
     */
    private function preferredHttpMethod(string $name): string
    {
        return match (true) {
            str_starts_with($name, 'update') => 'PUT',
            str_starts_with($name, 'delete') => 'DELETE',
            default => 'POST',
        };
    }

    /**
     * A camelCase or snake_case name in snake_case.
     */
    private function snake(string $name): string
    {
        return strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $name));
    }

    /**
     * First non-empty request body example declared on one operation.
     *
     * @return array<string, mixed>|null
     */
    private function operationRequestExample(object $operation): ?array
    {
        if (! method_exists($operation, 'getOpenapi')) {
            return null;
        }

        $openapi = $operation->getOpenapi();

        if (
            ! is_object($openapi)
            || ! method_exists($openapi, 'getRequestBody')
        ) {
            return null;
        }

        $content = $openapi->getRequestBody()?->getContent();

        foreach ((array) ($content instanceof \ArrayObject ? $content->getArrayCopy() : $content) as $media) {
            $example = $media['example'] ?? (is_array($media['examples'] ?? null) ? (reset($media['examples'])['value'] ?? null) : null);

            $example ??= $this->propertyExamples($media['schema'] ?? null);

            if (
                is_array($example)
                && $example !== []
            ) {
                return $example;
            }
        }

        return null;
    }

    /**
     * A request body assembled from the examples on a schema's properties.
     *
     * @return array<string, mixed>|null
     */
    private function propertyExamples(mixed $schema): ?array
    {
        $schema = $schema instanceof \ArrayObject ? $schema->getArrayCopy() : $schema;

        if (! is_array($schema['properties'] ?? null)) {
            return null;
        }

        $example = [];

        foreach ($schema['properties'] as $name => $property) {
            $property = $property instanceof \ArrayObject ? $property->getArrayCopy() : $property;

            if (
                is_array($property)
                && array_key_exists('example', $property)
            ) {
                $example[$name] = $property['example'];
            }
        }

        return $example === [] ? null : $example;
    }

    /**
     * First OpenAPI tag of the resource's REST operations, else of the resources its GraphQL
     * operations return, so a GraphQL-only resource lands in the folder of its REST endpoints.
     */
    private function resourceTag(ResourceMetadataCollectionFactoryInterface $metadataFactory, iterable $collection): string
    {
        $shortName = '';

        foreach ($collection as $resourceMetadata) {
            $shortName = $shortName ?: (string) $resourceMetadata->getShortName();

            if ($tag = $this->restOperationTag($resourceMetadata->getOperations() ?? [])) {
                return $tag;
            }
        }

        foreach ($collection as $resourceMetadata) {
            foreach ($resourceMetadata->getGraphQlOperations() ?? [] as $operation) {
                $outputClass = $operation->getOutput()['class'] ?? null;

                if (
                    $outputClass === null
                    || $outputClass === $operation->getClass()
                ) {
                    continue;
                }

                try {
                    $outputCollection = $metadataFactory->create($outputClass);
                } catch (\Throwable) {
                    continue;
                }

                foreach ($outputCollection as $outputMetadata) {
                    if ($tag = $this->restOperationTag($outputMetadata->getOperations() ?? [])) {
                        return $tag;
                    }
                }
            }
        }

        return $shortName ?: 'Uncategorised';
    }

    /**
     * First OpenAPI tag declared by any of the given REST operations.
     */
    private function restOperationTag(iterable $operations): ?string
    {
        foreach ($operations as $operation) {
            $openapi = method_exists($operation, 'getOpenapi') ? $operation->getOpenapi() : null;

            if (
                is_object($openapi)
                && method_exists($openapi, 'getTags')
                && $tags = $openapi->getTags()
            ) {
                return (string) reset($tags);
            }
        }

        return null;
    }

    /**
     * Build graph ql schema.
     */
    private function buildGraphQlSchema(bool $adminScope): Schema
    {
        foreach (self::DEPS as $id) {
            Container::getInstance()->forgetInstance($id);
        }

        $builder = $adminScope
            ? new ScopedSchemaBuilder(
                $this->laravel->make(ResourceNameCollectionFactoryInterface::class),
                $this->laravel->make(ResourceMetadataCollectionFactoryInterface::class),
                $this->laravel->make(TypesFactoryInterface::class),
                $this->laravel->make(TypesContainerInterface::class),
                $this->laravel->make(FieldsBuilderEnumInterface::class),
                true,
            )
            : new QueryScopedSchemaBuilder(
                $this->laravel->make(ResourceNameCollectionFactoryInterface::class),
                $this->laravel->make(ResourceMetadataCollectionFactoryInterface::class),
                $this->laravel->make(TypesFactoryInterface::class),
                $this->laravel->make(TypesContainerInterface::class),
                $this->laravel->make(FieldsBuilderEnumInterface::class),
            );

        return $builder->getSchema();
    }
}
