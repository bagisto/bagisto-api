<?php

namespace Webkul\BagistoApi\Metadata;

use ApiPlatform\Metadata\GraphQl\Operation as GraphQlOperation;
use ApiPlatform\Metadata\IdentifiersExtractorInterface;
use ApiPlatform\Metadata\Operation;
use Illuminate\Database\Eloquent\Model;

class CustomIdentifiersExtractor implements IdentifiersExtractorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        private IdentifiersExtractorInterface $decorated
    ) {}

    /**
     * Get identifiers from item.
     */
    public function getIdentifiersFromItem(object $item, ?Operation $operation = null, array $context = []): array
    {
        if ($item instanceof Model) {
            $id = null;

            if (
                method_exists($item, 'getId')
                && is_callable([$item, 'getId'])
            ) {
                $id = $item->getId();
            }

            if ($id === null) {
                $id = $item->getKey();
            }

            if ($id !== null) {
                return ['id' => $id];
            }

            return [];
        }

        try {
            $identifiers = $this->decorated->getIdentifiersFromItem($item, $operation, $context);
        } catch (\Throwable) {
            $identifiers = [];
        }

        if (($identifiers['id'] ?? null) !== null) {
            return $identifiers;
        }

        $isClassMismatch = $operation?->getClass() !== null && $operation->getClass() !== $item::class;

        if (
            $isClassMismatch
            && property_exists($item, 'id')
            && $item->id !== null
        ) {
            return ['id' => $item->id];
        }

        if (
            $isClassMismatch
            && $operation instanceof GraphQlOperation
        ) {
            return $this->identifiersFromLinks($item, $operation) ?: $identifiers;
        }

        return $identifiers;
    }

    /**
     * The identifiers the operation's links name, read from an output of another class.
     */
    private function identifiersFromLinks(object $item, GraphQlOperation $operation): array
    {
        $identifiers = [];

        foreach ($operation->getLinks() ?? [] as $link) {
            $property = $link->getIdentifiers()[0] ?? null;

            if (
                $property === null
                || ! property_exists($item, $property)
                || $item->{$property} === null
            ) {
                return [];
            }

            $identifiers[$link->getParameterName() ?? $property] = $item->{$property};
        }

        return $identifiers;
    }
}
