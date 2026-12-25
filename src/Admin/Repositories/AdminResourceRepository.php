<?php

namespace Webkul\BagistoApi\Admin\Repositories;

use Webkul\Attribute\Models\Attribute;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\BagistoApi\Admin\Models\AdminCatalogProduct;
use Webkul\BagistoApi\Admin\Models\AdminCustomer;
use Webkul\BagistoApi\Admin\Models\AdminMarketingCampaign;
use Webkul\BagistoApi\Admin\Models\AdminMarketingSearchTerm;
use Webkul\Product\Models\ProductImage;
use Webkul\Product\Repositories\ProductBundleOptionRepository;

class AdminResourceRepository
{
    /**
     * Load the product with the relations selected for its GraphQL response.
     */
    public function product(int $id, array $relations): ?AdminCatalogProduct
    {
        return AdminCatalogProduct::query()->with($relations)->find($id);
    }

    /**
     * Return the groups that still reference this attribute.
     */
    public function attributeGroupIds(int $attributeId): array
    {
        return app(AttributeRepository::class)->getConnection()->table('attribute_group_mappings')
            ->where('attribute_id', $attributeId)
            ->distinct()
            ->pluck('attribute_group_id')
            ->all();
    }

    /**
     * Prefer the bundle option label for the active locale.
     */
    public function bundleOptionLabel(int $id): ?string
    {
        return app(ProductBundleOptionRepository::class)->getConnection()->table('product_bundle_option_translations')
            ->where('product_bundle_option_id', $id)
            ->orderByRaw('locale = ? desc', [app()->getLocale()])
            ->value('label');
    }

    /**
     * Save an attribute label in the requested locale.
     */
    public function saveAttributeLabel(Attribute $attribute, string $locale, string $name): void
    {
        $translation = $attribute->translateOrNew($locale);
        $translation->name = $name;
        $translation->save();
    }

    /**
     * Save translated alt text for the product image.
     */
    public function saveImageAltText(ProductImage $image, string $altText): void
    {
        foreach (core()->getRequestedLocaleCodes() as $localeCode) {
            $image->translateOrNew($localeCode)->alt_text = $altText;
        }

        $image->save();
    }

    /**
     * Load the customer and group for the response.
     */
    public function customer(int $id): ?AdminCustomer
    {
        return AdminCustomer::query()->with('group')->find($id);
    }

    /**
     * Load the campaign and its audience for GraphQL.
     */
    public function campaign(int $id): ?AdminMarketingCampaign
    {
        return AdminMarketingCampaign::query()->with(['channel', 'customer_group', 'marketing_template'])->find($id);
    }

    /**
     * Load the search term and its channel for GraphQL.
     */
    public function searchTerm(int $id): ?AdminMarketingSearchTerm
    {
        return AdminMarketingSearchTerm::query()->with(['channel'])->find($id);
    }
}
