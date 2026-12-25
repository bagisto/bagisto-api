<?php

namespace Webkul\BagistoApi\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Models\CompareItem;
use Webkul\BagistoApi\Service\GenericIdNormalizer;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;

class CompareItemQueryResolver implements QueryItemResolverInterface
{
    /**
     * Handle the invoke magic method.
     */
    public function __invoke(?object $item, array $context): object
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        $id = $context['args']['id'] ?? null;

        $numericId = $id !== null ? GenericIdNormalizer::extractNumericId($id) : null;

        if ($numericId === null) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.compare-item.not-found'));
        }

        $compareItem = CompareItem::where('id', $numericId)
            ->where('customer_id', $customer->id)
            ->first();

        if (! $compareItem) {
            throw OwnedResourceRefusal::make(CompareItem::query(), $numericId, __('bagistoapi::app.graphql.compare-item.not-found'), $customer->id);
        }

        return $compareItem;
    }
}
