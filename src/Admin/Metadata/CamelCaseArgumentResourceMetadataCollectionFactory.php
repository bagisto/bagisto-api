<?php

namespace Webkul\BagistoApi\Admin\Metadata;

use ApiPlatform\Metadata\GraphQl\Operation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\Resource\ResourceMetadataCollection;
use Webkul\BagistoApi\Support\GraphQlArgumentAliases;

class CamelCaseArgumentResourceMetadataCollectionFactory implements ResourceMetadataCollectionFactoryInterface
{
    /**
     * The collections already given their camelCase arguments, by resource class.
     *
     * @var array<string, ResourceMetadataCollection>
     */
    protected array $resolved = [];

    /**
     * Create a new instance.
     */
    public function __construct(protected ResourceMetadataCollectionFactoryInterface $decorated) {}

    /**
     * Give the GraphQL operations of an admin resource a camelCase argument beside every snake_case one.
     */
    public function create(string $resourceClass): ResourceMetadataCollection
    {
        if (! str_contains($resourceClass, '\\Admin\\')) {
            return $this->decorated->create($resourceClass);
        }

        return $this->resolved[$resourceClass] ??= $this->withAliases($resourceClass, $this->decorated->create($resourceClass));
    }

    /**
     * Rebuild the collection with the aliased GraphQL operations of each resource.
     */
    protected function withAliases(string $resourceClass, ResourceMetadataCollection $collection): ResourceMetadataCollection
    {
        $resources = [];

        foreach ($collection as $index => $resource) {
            $operations = $resource->getGraphQlOperations();

            $resources[$index] = $operations
                ? $resource->withGraphQlOperations(array_map($this->aliasOperation(...), $operations))
                : $resource;
        }

        return new ResourceMetadataCollection($resourceClass, $resources);
    }

    /**
     * Alias the declared and the extra arguments of one query; a mutation's arguments are its input fields and stay.
     */
    protected function aliasOperation(Operation $operation): Operation
    {
        if (! $operation instanceof Query) {
            return $operation;
        }

        if ($operation->getArgs()) {
            $operation = $operation->withArgs(GraphQlArgumentAliases::declare($operation->getArgs()));
        }

        if ($operation->getExtraArgs()) {
            $operation = $operation->withExtraArgs(GraphQlArgumentAliases::declare($operation->getExtraArgs()));
        }

        return $operation;
    }
}
