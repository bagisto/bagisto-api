<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Event;
use Webkul\BagistoApi\Dto\DeleteAllOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Models\Wishlist;
use Webkul\BagistoApi\Support\CurrentCustomer;

class DeleteAllWishlistsProcessor implements ProcessorInterface
{
    /**
     * Process delete all wishlists operation.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return $this->handleDeleteAll()->toArray();
    }

    /**
     * Delete all wishlist items for the authenticated customer.
     */
    private function handleDeleteAll(): DeleteAllOutput
    {
        $user = CurrentCustomer::user();

        if (! $user) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        Event::dispatch('customer.wishlist.delete-all.before', $user->id);

        $deletedCount = Wishlist::where('customer_id', $user->id)->count();

        Wishlist::where('customer_id', $user->id)->delete();

        Event::dispatch('customer.wishlist.delete-all.after', $user->id);

        return new DeleteAllOutput(
            __('bagistoapi::app.graphql.wishlist.delete-all-success'),
            $deletedCount,
            $user->id
        );
    }
}
