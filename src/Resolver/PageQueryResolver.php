<?php

namespace Webkul\BagistoApi\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Models\Page;

class PageQueryResolver implements QueryItemResolverInterface
{
    /**
     * Create a new resolver instance.
     */
    public function __construct(protected BaseQueryItemResolver $itemResolver) {}

    /**
     * Resolve a CMS page of the current channel by `urlKey`, or by `id` as the other item queries do.
     */
    public function __invoke(?object $item, array $context): object
    {
        $urlKey = $context['args']['urlKey'] ?? null;

        if (blank($urlKey)) {
            return ($this->itemResolver)($item, $context);
        }

        return $this->findByUrlKey($urlKey)
            ?? throw new ResourceNotFoundException(__('bagistoapi::app.graphql.page.not-found'));
    }

    /**
     * The page of the current channel whose URL key is the given one.
     */
    protected function findByUrlKey(string $urlKey): ?Page
    {
        return Page::query()
            ->whereHas('channels', function ($query) {
                $query->where('channels.id', core()->getCurrentChannel()->id);
            })
            ->whereHas('translations', function ($query) use ($urlKey) {
                $query->where('url_key', $urlKey);
            })
            ->first();
    }
}
