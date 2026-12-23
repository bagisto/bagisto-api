<?php

namespace Webkul\BagistoApi\Repositories;

use Webkul\BagistoApi\Models\AttributeValue;
use Webkul\BagistoApi\Models\Product;
use Webkul\BagistoApi\Models\ProductReview;

class StorefrontProductRepository
{
    /**
     * Load the product and its detail relations within the requested storefront.
     */
    public function detail(int $id, mixed $channel): ?Product
    {
        return Product::query()->with([
            'attribute_family',
            'attribute_values',
            'categories',
            'channels',
            'images',
            'videos',
            'super_attributes.options',
            'variants' => fn ($query) => $query->without(['variants', 'super_attributes', 'attribute_family'])
                ->with(['images', 'attribute_values']),
            'booking_products',
            'bundle_options.bundle_option_products.product.images',
            'grouped_products.associated_product.images',
            'downloadable_links',
            'downloadable_samples',
            'customizable_options.customizable_option_prices',
            'related_products.images',
            'up_sells.images',
            'cross_sells.images',
            'price_indices',
        ])->reachableInStorefront($channel)->find($id);
    }

    /**
     * Save the typed value after resolving its locale and channel.
     */
    public function saveAttributeValue(AttributeValue $value): void
    {
        $value->save();
    }

    /**
     * Load only the customer's own review for editing.
     */
    public function review(int $id, int $customerId): ?ProductReview
    {
        return ProductReview::query()->where('customer_id', $customerId)->find($id);
    }

    /**
     * Distinguish a missing review from one belonging to another customer.
     */
    public function reviewExists(int $id): bool
    {
        return ProductReview::query()->whereKey($id)->exists();
    }

    /**
     * Save the review and its attachment records in one transaction.
     */
    public function saveReview(ProductReview $review, callable $saveAttachments): void
    {
        $review->getConnection()->transaction(function () use ($review, $saveAttachments) {
            $review->save();

            $saveAttachments($review);
        });
    }

    /**
     * Remove a review after its owner has been verified.
     */
    public function deleteReview(ProductReview $review): void
    {
        $review->delete();
    }
}
