<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;

class ProductImageProcessor implements ProcessorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        private ProcessorInterface $persistProcessor
    ) {}

    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (isset($uriVariables['product_id'])) {
            $data->product_id = $uriVariables['product_id'];
        }

        $result = $this->persistProcessor->process($data, $operation, $uriVariables, $context);

        if (
            $result
            && method_exists($result, 'getKey')
        ) {
            $result->id = $result->getKey();
        }

        return $result;
    }
}
