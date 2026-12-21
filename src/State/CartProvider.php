<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Webkul\BagistoApi\Dto\CartData;

class CartProvider implements ProviderInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(protected CartTokenProcessor $cartTokenProcessor) {}

    /**
     * Provide the cart of the bearer token with its totals recollected.
     */
    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): CartData {
        return $this->cartTokenProcessor->readCart($context);
    }
}
