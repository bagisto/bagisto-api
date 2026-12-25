<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Webkul\BagistoApi\Dto\DeleteAllOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Models\CompareItem;
use Webkul\BagistoApi\Support\CurrentCustomer;

class DeleteAllCompareItemsProcessor implements ProcessorInterface
{
    /**
     * Process delete all compare items operation.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return $this->handleDeleteAll()->toArray();
    }

    /**
     * Delete all compare items for the authenticated customer.
     */
    private function handleDeleteAll(): DeleteAllOutput
    {
        $user = CurrentCustomer::user();

        if (! $user) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        $deletedCount = CompareItem::where('customer_id', $user->id)->count();

        CompareItem::where('customer_id', $user->id)->delete();

        return new DeleteAllOutput(
            __('bagistoapi::app.graphql.compare-item.delete-all-success'),
            $deletedCount,
            $user->id
        );
    }
}
