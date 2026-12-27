<?php

namespace Webkul\BagistoApi\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Models\Wishlist;
use Webkul\BagistoApi\Service\GenericIdNormalizer;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;

class WishlistQueryResolver implements QueryItemResolverInterface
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

        if (
            $id === null
            || $id === ''
        ) {
            throw new BadRequestHttpException(__('bagistoapi::app.graphql.wishlist.id-required'));
        }

        $numericId = GenericIdNormalizer::extractNumericId($id);

        if ($numericId === null) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.wishlist.not-found'));
        }

        $wishlist = Wishlist::where('id', (int) $numericId)
            ->where('customer_id', $customer->id)
            ->where('channel_id', core()->getCurrentChannel()->id)
            ->with(['product', 'customer', 'channel'])
            ->first();

        if (! $wishlist) {
            if (OwnedResourceRefusal::ownedByAnother(Wishlist::query(), $numericId, $customer->id)) {
                throw OwnedResourceRefusal::forbidden();
            }

            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.wishlist.not-found'));
        }

        return $wishlist;
    }
}
