<?php

namespace Webkul\BagistoApi\Repositories;

use Webkul\BagistoApi\Models\ProductReview;

class StorefrontProductRepository
{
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
