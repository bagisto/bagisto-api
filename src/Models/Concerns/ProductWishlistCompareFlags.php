<?php

namespace Webkul\BagistoApi\Models\Concerns;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;
use Webkul\BagistoApi\State\ProductRelationFlagResolver;

trait ProductWishlistCompareFlags
{
    /**
     * Get is in wishlist attribute.
     */
    public function getIsInWishlistAttribute(): int
    {
        return app(ProductRelationFlagResolver::class)->isInWishlist((int) $this->id) ? 1 : 0;
    }

    /**
     * Whether the product is in the authenticated customer's wishlist on the current channel, as 1 or 0
     * (always 0 for guests), so GraphQL returns an explicit 0 rather than an empty string.
     */
    #[ApiProperty(
        writable: false,
        readable: true,
        required: false,
        schema: [
            'type' => 'integer',
            'enum' => [0, 1],
        ],
    )]
    #[Groups(['product:list'])]
    public function getIs_in_wishlist(): int
    {
        return $this->getIsInWishlistAttribute();
    }

    /**
     * Get is in compare attribute.
     */
    public function getIsInCompareAttribute(): int
    {
        return app(ProductRelationFlagResolver::class)->isInCompare((int) $this->id) ? 1 : 0;
    }

    /**
     * Whether this product is in the authenticated customer's compare list.
     * 1 = in compare list, 0 = not (always 0 for guests). Compare is not channel-scoped.
     */
    #[ApiProperty(
        writable: false,
        readable: true,
        required: false,
        schema: [
            'type' => 'integer',
            'enum' => [0, 1],
        ],
    )]
    #[Groups(['product:list'])]
    public function getIs_in_compare(): int
    {
        return $this->getIsInCompareAttribute();
    }
}
