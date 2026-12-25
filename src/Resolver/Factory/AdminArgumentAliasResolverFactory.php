<?php

namespace Webkul\BagistoApi\Resolver\Factory;

use ApiPlatform\GraphQl\Resolver\Factory\ResolverFactoryInterface;
use ApiPlatform\Metadata\GraphQl\Operation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\Property\Factory\PropertyMetadataFactoryInterface;
use GraphQL\Type\Definition\ResolveInfo;
use Webkul\BagistoApi\Support\GraphQlArgumentAliases;

class AdminArgumentAliasResolverFactory implements ResolverFactoryInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(protected ResolverFactoryInterface $innerFactory) {}

    /**
     * Hand the state classes of an admin operation its arguments under their snake_case names, whichever spelling was sent.
     */
    public function __invoke(
        ?string $resourceClass = null,
        ?string $rootClass = null,
        ?Operation $operation = null,
        ?PropertyMetadataFactoryInterface $propertyMetadataFactory = null
    ): callable {
        $innerResolver = ($this->innerFactory)($resourceClass, $rootClass, $operation, $propertyMetadataFactory);

        $declared = $this->declaredArguments($resourceClass, $operation);

        if ($declared === []) {
            return $innerResolver;
        }

        return fn (?array $source, array $args, $context, ResolveInfo $info) => $innerResolver(
            $source,
            GraphQlArgumentAliases::normalize($declared, $args),
            $context,
            $info,
        );
    }

    /**
     * The arguments an admin query declares, or none for a mutation or a storefront operation.
     *
     * @return array<string, mixed>
     */
    protected function declaredArguments(?string $resourceClass, ?Operation $operation): array
    {
        if (
            $resourceClass === null
            || ! $operation instanceof Query
            || ! str_contains($resourceClass, '\\Admin\\')
        ) {
            return [];
        }

        return [
            ...($operation->getArgs() ?? []),
            ...($operation->getExtraArgs() ?? []),
        ];
    }
}
