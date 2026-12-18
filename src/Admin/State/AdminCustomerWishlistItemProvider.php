<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Laravel\Eloquent\Paginator;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Webkul\BagistoApi\Admin\Models\AdminCustomerWishlistItem;
use Webkul\BagistoApi\Admin\Security\AdminReadPermissions;
use Webkul\BagistoApi\Admin\State\Concerns\MapsCustomerItemProduct;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\Customer\Models\Customer;
use Webkul\Customer\Models\Wishlist;

class AdminCustomerWishlistItemProvider implements ProviderInterface
{
    use MapsCustomerItemProduct;

    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Paginator
    {
        AdminReadPermissions::authorize($operation, AdminCustomerWishlistItem::class);

        $customerId = (int) (
            $uriVariables['customer_id']
            ?? $context['args']['customerId']
            ?? request()->route('customer_id')
            ?? 0
        );

        if (
            $customerId <= 0
            || ! Customer::whereKey($customerId)->exists()
        ) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.customer.not-found'));
        }

        $rows = Wishlist::with(['product.images', 'product.inventories'])
            ->where('customer_id', $customerId)
            ->get()
            ->map(fn ($item) => $this->toDto($item))
            ->all();

        $total = count($rows);

        return new Paginator(new LengthAwarePaginator($rows, $total, max($total, 1), 1));
    }

    /**
     * To dto.
     */
    protected function toDto($wishlist): AdminCustomerWishlistItem
    {
        $product = $wishlist->product;
        $image = $product?->images?->first();

        $dto = new AdminCustomerWishlistItem;
        $dto->id = $wishlist->id;
        $dto->productId = $wishlist->product_id;
        $dto->sku = $product?->sku;
        $dto->name = $product?->name;
        $dto->price = $product ? (float) $product->price : null;
        $dto->formattedPrice = $product ? core()->formatPrice($product->price) : null;
        $dto->productImage = $image ? Storage::url($image->path) : null;

        $this->fillProductSummary($dto, $product);
        $dto->additional = is_array($wishlist->additional) ? $wishlist->additional : null;

        return $dto;
    }
}
