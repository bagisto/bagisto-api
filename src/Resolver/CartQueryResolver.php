<?php

namespace Webkul\BagistoApi\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Webkul\BagistoApi\Dto\CartData;
use Webkul\BagistoApi\State\CartTokenProcessor;

class CartQueryResolver implements QueryItemResolverInterface
{
    /**
     * Create a new resolver instance.
     */
    public function __construct(protected CartTokenProcessor $cartTokenProcessor) {}

    /**
     * Resolve the cart of the bearer token.
     */
    public function __invoke(?object $item, array $context): CartData
    {
        return $this->cartTokenProcessor->readCart($context);
    }
}
